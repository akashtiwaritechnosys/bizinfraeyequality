<?php

// Change to VTiger root directory
chdir(dirname(__FILE__) . '/../');

require_once('include/utils/utils.php');
require_once('include/logging.php');
require_once('include/utils/CommonUtils.php');
require_once('include/utils/VTCacheUtils.php');
require_once('include/utils/GeneralConfigUtils.php');
require_once('config.php');
require_once('include/Webservices/Relation.php');
require_once('vtlib/Vtiger/Module.php');
require_once('includes/main/WebUI.php');

// Global variables
global $adb, $log;
$adb = PearDatabase::getInstance();

class UpdateAttendanceCalculations {
    
    private $db;
    private $log;
    
    public function __construct() {
        global $adb, $log;
        $this->db = $adb;
        $this->log = $log;
    }
    
    public function process() {
        $this->log->debug("Starting Attendance Calculations Update Process\n");
        echo "Starting Attendance Calculations Update Process\n";
        
        try {
            // Get all attendance records that need updating
            $query = "SELECT attendanceid FROM vtiger_attendance 
                      WHERE atten_signin = CURDATE() 
                      OR atten_signoutdate = CURDATE()
                      OR (total_break_hours IS NULL OR total_break_hours = '' OR total_break_hours = '00:00:00')
                      OR (total_worked_hours IS NULL OR total_worked_hours = '' OR total_worked_hours = '00:00:00')";
            
            $result = $this->db->pquery($query);
            $totalRecords = $this->db->num_rows($result);
            
            $this->log->debug("Found {$totalRecords} attendance records to process\n");
            echo "Found {$totalRecords} attendance records to process\n";
            
            $processed = 0;
            $updated = 0;
            $errors = 0;
            
            while ($row = $this->db->fetchByAssoc($result)) {
                $attendanceId = $row['attendanceid'];
                $processed++;
                
                echo "Processing record {$processed}/{$totalRecords} - Attendance ID: {$attendanceId}\n";
                
                if ($this->updateSingleAttendance($attendanceId)) {
                    $updated++;
                } else {
                    $errors++;
                }
            }
            
            echo "\nProcess completed:\n";
            echo "- Total processed: {$processed}\n";
            echo "- Successfully updated: {$updated}\n";
            echo "- Errors: {$errors}\n";
            
            $this->log->debug("Attendance update process completed. Processed: {$processed}, Updated: {$updated}, Errors: {$errors}\n");
            
        } catch (Exception $e) {
            $this->log->error("Error in attendance update process: " . $e->getMessage() . "\n");
            echo "Error in attendance update process: " . $e->getMessage() . "\n";
        }
    }
    
    private function updateSingleAttendance($attendanceId) {
        try {
            // Calculate break hours directly from database
            $totalBreakHours = $this->calculateTotalBreakHours($attendanceId);
            
            // Calculate worked hours directly from database
            $totalWorkedHours = $this->calculateTotalWorkedHours($attendanceId, $totalBreakHours);
            
            // Update the database
            $updateQuery = "UPDATE vtiger_attendance 
                           SET total_break_hours = ?, total_worked_hours = ? 
                           WHERE attendanceid = ?";
            
            $updateResult = $this->db->pquery($updateQuery, array($totalBreakHours, $totalWorkedHours, $attendanceId));
            
            if ($updateResult) {
                echo "  ✓ Updated - Break: {$totalBreakHours}, Worked: {$totalWorkedHours}\n";
                $this->log->debug("Attendance ID {$attendanceId} updated - Break: {$totalBreakHours}, Worked: {$totalWorkedHours}\n");
                return true;
            } else {
                echo "  ✗ Failed to update database\n";
                $this->log->error("Failed to update attendance ID {$attendanceId}\n");
                return false;
            }
            
        } catch (Exception $e) {
            echo "  ✗ Error: " . $e->getMessage() . "\n";
            $this->log->error("Error updating attendance ID {$attendanceId}: " . $e->getMessage() . "\n");
            return false;
        }
    }
    
    private function calculateTotalBreakHours($attendanceId) {
        $query = "SELECT break_in_time, break_out_time, break_date 
                  FROM vtiger_breakinout 
                  WHERE attendanceid = ? 
                  AND break_in_time IS NOT NULL 
                  AND break_out_time IS NOT NULL
                  AND break_in_time != ''
                  AND break_out_time != ''";
        
        $result = $this->db->pquery($query, array($attendanceId));
        $totalBreakSeconds = 0;
        
        while ($row = $this->db->fetchByAssoc($result)) {
            $breakDate = $row['break_date'] ? $row['break_date'] : date('Y-m-d');
            $breakInTime = strtotime($breakDate . ' ' . $row['break_in_time']);
            $breakOutTime = strtotime($breakDate . ' ' . $row['break_out_time']);
            
            // Only add if break out time is after break in time
            if ($breakInTime > $breakOutTime) {
                $breakDuration = $breakInTime - $breakOutTime;
                $totalBreakSeconds += $breakDuration;
            } else {
                echo "    Warning: Invalid break times for attendance {$attendanceId} - In: {$row['break_in_time']}, Out: {$row['break_out_time']}\n";
                $this->log->debug("Invalid break times for attendance {$attendanceId} - In: {$row['break_in_time']}, Out: {$row['break_out_time']}\n");
            }
        }
        
        return $this->formatSecondsToTime($totalBreakSeconds);
    }
    
    private function calculateTotalWorkedHours($attendanceId, $totalBreakHours) {
        // Get attendance details
        $query = "SELECT atten_signintime, atten_signouttime, atten_signin, atten_signoutdate 
                  FROM vtiger_attendance 
                  WHERE attendanceid = ?";
        
        $result = $this->db->pquery($query, array($attendanceId));
        
        if ($this->db->num_rows($result) == 0) {
            return '00:00:00';
        }
        
        $row = $this->db->fetchByAssoc($result);
        $signInTime = $row['atten_signintime'];
        $signOutTime = $row['atten_signouttime'];
        $signInDate = $row['atten_signin'];
        $signOutDate = $row['atten_signoutdate'];
        
        if (empty($signInTime) || empty($signOutTime)) {
            return '00:00:00';
        }
        
        // Calculate total work time
        $signInDateTime = strtotime($signInDate . ' ' . $signInTime);
        $signOutDateTime = strtotime($signOutDate . ' ' . $signOutTime);
        
        if ($signOutDateTime <= $signInDateTime) {
            return '00:00:00';
        }
        
        $totalWorkSeconds = $signOutDateTime - $signInDateTime;
        $totalBreakSeconds = $this->timeToSeconds($totalBreakHours);
        
        $actualWorkSeconds = max(0, $totalWorkSeconds - $totalBreakSeconds);
        
        return $this->formatSecondsToTime($actualWorkSeconds);
    }
    
    private function timeToSeconds($time) {
        $parts = explode(':', $time);
        $hours = isset($parts[0]) ? (int)$parts[0] : 0;
        $minutes = isset($parts[1]) ? (int)$parts[1] : 0;
        $seconds = isset($parts[2]) ? (int)$parts[2] : 0;
        
        return ($hours * 3600) + ($minutes * 60) + $seconds;
    }
    
    private function formatSecondsToTime($seconds) {
        if ($seconds < 0) {
            $seconds = 0;
        }
        
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $remainingSeconds = $seconds % 60;
        
        return sprintf('%02d:%02d:%02d', $hours, $minutes, $remainingSeconds);
    }
}

// Execute the update process
try {
    echo "=== Attendance Calculations Update Script ===\n";
    echo "Starting at: " . date('Y-m-d H:i:s') . "\n\n";
    
    $updater = new UpdateAttendanceCalculations();
    $updater->process();
    
    echo "\nScript completed at: " . date('Y-m-d H:i:s') . "\n";
    echo "=== End of Script ===\n";
    
} catch (Exception $e) {
    echo "Fatal error: " . $e->getMessage() . "\n";
    if (isset($log)) {
        $log->error("Fatal error in attendance update script: " . $e->getMessage() . "\n");
    }
}

?>