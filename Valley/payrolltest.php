<?php
/**
 * Test Script for Payroll Processing System
 * This script simulates attendance data and tests the payroll calculation
 */

 require_once('includes/main/WebUI.php'); // or adjust the path as needed


// Class to simulate attendance records for testing
class PayrollTester {
    private $db;
    private $employeeId;
    private $startDate;
    private $endDate;
    
    /**
     * Initialize PayrollTester
     * @param int $employeeId The ID of the employee to test
     * @param string $startDate Start date of test period (Y-m-d)
     * @param string $endDate End date of test period (Y-m-d)
     */
    public function __construct($employeeId, $startDate, $endDate) {
        global $adb;
        $this->db = $adb;
        $this->employeeId = $employeeId;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }
    
    /**
     * Create simulated attendance records for testing
     * @param array $employeeShift Employee shift details
     * @param array $weekOffDays Week off days
     * @return bool Success status
     */
    public function createTestAttendanceRecords($employeeShift, $weekOffDays) {
        // Generate attendance data for the date range
        $currentDate = new DateTime($this->startDate);
        $lastDate = new DateTime($this->endDate);
        $records = [];
        
        // Convert week off days to lowercase for comparison
        $weekOffDays = array_map('strtolower', $weekOffDays);
        
        // Default shift times if not provided
        $shiftStartTime = !empty($employeeShift['start_time']) ? $employeeShift['start_time'] : '09:00:00';
        $shiftEndTime = !empty($employeeShift['end_time']) ? $employeeShift['end_time'] : '17:00:00';
        
        while ($currentDate <= $lastDate) {
            $currentDateStr = $currentDate->format('Y-m-d');
            $dayOfWeek = strtolower($currentDate->format('l'));
            
            // Skip week off days
            if (in_array($dayOfWeek, $weekOffDays)) {
                $currentDate->modify('+1 day');
                continue;
            }
            
            // Create varied sign-in and sign-out times
            // Sometimes early, sometimes late, sometimes with overtime
            $randVariation = rand(-30, 60); // -30 to +60 minutes variation
            $signInHour = date('H:i:s', strtotime($shiftStartTime) + ($randVariation * 60));
            
            // Random overtime of 0-120 minutes for some days
            $overtime = rand(0, 120);
            $signOutHour = date('H:i:s', strtotime($shiftEndTime) + ($overtime * 60));
            
            // Sometimes add break times (70% of the time)
            $hasBreak = (rand(1, 10) <= 7);
            $breakInTime = null;
            $breakOutTime = null;
            
            if ($hasBreak) {
                // Break typically around lunch time
                $breakInTime = date('H:i:s', strtotime('12:00:00') + (rand(-30, 30) * 60));
                // Break duration between 30 and 60 minutes
                $breakDuration = rand(30, 60);
                $breakOutTime = date('H:i:s', strtotime($breakInTime) + ($breakDuration * 60));
            }
            
            // Calculate hours worked (for reference)
            $signInTimestamp = strtotime($currentDateStr . ' ' . $signInHour);
            $signOutTimestamp = strtotime($currentDateStr . ' ' . $signOutHour);
            $workedHours = ($signOutTimestamp - $signInTimestamp) / 3600;
            
            // Account for break
            if ($hasBreak) {
                $breakInTimestamp = strtotime($currentDateStr . ' ' . $breakInTime);
                $breakOutTimestamp = strtotime($currentDateStr . ' ' . $breakOutTime);
                $breakHours = ($breakOutTimestamp - $breakInTimestamp) / 3600;
                $workedHours -= $breakHours;
            }
            
            // Format worked hours to 2 decimal places
            $workedHours = number_format($workedHours, 2);
            
            // Create record array
            $record = [
                'date' => $currentDateStr,
                'signin_time' => $signInHour,
                'signout_time' => $signOutHour,
                'signout_date' => $currentDateStr, // Usually same as sign-in date
                'break_in' => $breakInTime,
                'break_out' => $breakOutTime,
                'worked_hours' => $workedHours
            ];
            
            // Special case: Random overnight shift (1 in 20 chance)
            if (rand(1, 20) == 1) {
                // Next day sign-out
                $nextDay = clone $currentDate;
                $nextDay->modify('+1 day');
                $record['signout_date'] = $nextDay->format('Y-m-d');
                $record['signout_time'] = date('H:i:s', strtotime('01:00:00') + (rand(-30, 30) * 60));
                
                // Recalculate hours for overnight shift
                $signOutTimestamp = strtotime($record['signout_date'] . ' ' . $record['signout_time']);
                $workedHours = ($signOutTimestamp - $signInTimestamp) / 3600;
                if ($hasBreak) {
                    $workedHours -= $breakHours;
                }
                $record['worked_hours'] = number_format($workedHours, 2);
            }
            
            $records[] = $record;
            $currentDate->modify('+1 day');
        }
        
        // Insert attendance records into database
        return $this->insertAttendanceRecords($records);
    }
    
    /**
     * Insert generated attendance records into the database
     * @param array $records Attendance records to insert
     * @return bool Success status
     */
    private function insertAttendanceRecords($records) {
        global $current_user;
        
        try {
            // Begin transaction
            $this->db->startTransaction();
            
            foreach ($records as $record) {
                // Generate a unique attendance ID
                $attendanceId = $this->db->getUniqueID('vtiger_attendance');
                
                // Insert into crmentity
                $entitySql = "INSERT INTO vtiger_crmentity 
                              (crmid, smcreatorid, smownerid, modifiedby, setype, createdtime, modifiedtime)
                              VALUES (?, ?, ?, ?, ?, ?, ?)";
                              
                $now = date('Y-m-d H:i:s');
                $this->db->pquery($entitySql, [
                    $attendanceId,
                    $current_user->id,
                    $current_user->id,
                    $current_user->id,
                    'Attendance',
                    $now,
                    $now
                ]);
                
                // Insert into attendance table
                $attendanceSql = "INSERT INTO vtiger_attendance 
                                  (attendanceid, serviceengineerid, atten_signin, atten_signintime, 
                                   atten_breakintime, atten_breakouttime, atten_signoutdate, 
                                   atten_signouttime, atten_workedhour)
                                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                                  
                $this->db->pquery($attendanceSql, [
                    $attendanceId,
                    $this->employeeId,
                    $record['date'],
                    $record['signin_time'],
                    $record['break_in'],
                    $record['break_out'],
                    $record['signout_date'],
                    $record['signout_time'],
                    $record['worked_hours']
                ]);
            }
            
            // Commit transaction
            $this->db->completeTransaction();
            echo "Successfully created " . count($records) . " test attendance records for employee ID " . $this->employeeId . "\n";
            return true;
        } catch (Exception $e) {
            // Rollback on error
            $this->db->rollbackTransaction();
            echo "Error creating test attendance records: " . $e->getMessage() . "\n";
            return false;
        }
    }
    
    /**
     * Get employee shift information
     * @return array Employee shift details
     */
    public function getEmployeeShift() {
        $query = "SELECT 
                    emp_starttime as start_time,
                    emp_endtime as end_time,
                    emp_weakoff as week_off
                  FROM vtiger_serviceengineer
                  WHERE serviceengineerid = ?";
                  
        $result = $this->db->pquery($query, [$this->employeeId]);
        
        if ($this->db->num_rows($result) > 0) {
            $row = $this->db->fetch_array($result);
            
            // Convert week off to array
            $weekOff = !empty($row['week_off']) ? explode(',', $row['week_off']) : ['Sunday'];
            
            return [
                'start_time' => $row['start_time'],
                'end_time' => $row['end_time'],
                'week_off' => $weekOff
            ];
        }
        
        // Default values if no record found
        return [
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'week_off' => ['Sunday']
        ];
    }
    
    /**
     * Clean up test attendance records
     * @return bool Success status
     */
    public function cleanupTestRecords() {
        try {
            // Get all attendance IDs for this employee in the date range
            $query = "SELECT attendanceid FROM vtiger_attendance 
                      WHERE serviceengineerid = ? 
                      AND atten_signin BETWEEN ? AND ?";
                      
            $result = $this->db->pquery($query, [$this->employeeId, $this->startDate, $this->endDate]);
            
            $attendanceIds = [];
            while ($row = $this->db->fetch_array($result)) {
                $attendanceIds[] = $row['attendanceid'];
            }
            
            if (empty($attendanceIds)) {
                echo "No test records found to clean up.\n";
                return true;
            }
            
            // Begin transaction
            $this->db->startTransaction();
            
            // Delete from vtiger_attendance
            $placeholders = implode(',', array_fill(0, count($attendanceIds), '?'));
            $deleteSql = "DELETE FROM vtiger_attendance WHERE attendanceid IN ($placeholders)";
            $this->db->pquery($deleteSql, $attendanceIds);
            
            // Delete from crmentity
            $deleteSql = "DELETE FROM vtiger_crmentity WHERE crmid IN ($placeholders)";
            $this->db->pquery($deleteSql, $attendanceIds);
            
            // Commit transaction
            $this->db->completeTransaction();
            
            echo "Successfully cleaned up " . count($attendanceIds) . " test attendance records.\n";
            return true;
        } catch (Exception $e) {
            // Rollback on error
            $this->db->rollbackTransaction();
            echo "Error cleaning up test records: " . $e->getMessage() . "\n";
            return false;
        }
    }
    
    /**
     * Clean up salary records generated during testing
     * @return bool Success status
     */
    public function cleanupSalaryRecords() {
        try {
            // Get all salary record IDs for this employee in the date range
            $query = "SELECT salaryhourlyid FROM vtiger_salaryperhour 
                      WHERE serviceengineerid = ? 
                      AND start_date = ? AND end_date = ?";
                      
            $result = $this->db->pquery($query, [$this->employeeId, $this->startDate, $this->endDate]);
            
            $salaryIds = [];
            while ($row = $this->db->fetch_array($result)) {
                $salaryIds[] = $row['salaryhourlyid'];
            }
            
            if (empty($salaryIds)) {
                echo "No salary records found to clean up.\n";
                return true;
            }
            
            // Begin transaction
            $this->db->startTransaction();
            
            // Delete from vtiger_salaryperhour
            $placeholders = implode(',', array_fill(0, count($salaryIds), '?'));
            $deleteSql = "DELETE FROM vtiger_salaryperhour WHERE salaryhourlyid IN ($placeholders)";
            $this->db->pquery($deleteSql, $salaryIds);
            
            // Delete from crmentity
            $deleteSql = "DELETE FROM vtiger_crmentity WHERE crmid IN ($placeholders)";
            $this->db->pquery($deleteSql, $salaryIds);
            
            // Commit transaction
            $this->db->completeTransaction();
            
            echo "Successfully cleaned up " . count($salaryIds) . " test salary records.\n";
            return true;
        } catch (Exception $e) {
            // Rollback on error
            $this->db->rollbackTransaction();
            echo "Error cleaning up salary records: " . $e->getMessage() . "\n";
            return false;
        }
    }
}

// Initialize the script
echo "VTiger Payroll Test Script\n";
echo "=========================\n";

// Parameters for testing
$employeeId = '647537'; // Replace with your actual employee ID from screenshot
$startDate = '2025-05-01'; // Start of May 2025
$endDate = '2025-05-31';   // End of May 2025

// Create test instance
$tester = new PayrollTester($employeeId, $startDate, $endDate);

// Get employee shift information
$employeeShift = $tester->getEmployeeShift($employeeId);
echo "Employee Shift: " . $employeeShift['start_time'] . " - " . $employeeShift['end_time'] . "\n";
echo "Week Off Days: " . implode(", ", $employeeShift['week_off']) . "\n\n";

// Ask for confirmation
echo "This will create test attendance records for employee ID $employeeId.\n";
echo "Do you want to continue? (y/n): ";
$handle = fopen("php://stdin", "r");
$line = fgets($handle);
if(trim($line) != 'y'){
    echo "Operation cancelled.\n";
    exit;
}

// Clean up any existing test records first
echo "Cleaning up any existing test records...\n";
$tester->cleanupTestRecords();
$tester->cleanupSalaryRecords();

// Create test attendance records
echo "Creating test attendance records...\n";
$tester->createTestAttendanceRecords($employeeShift, $employeeShift['week_off']);

// Now run the payroll process
echo "\nRunning payroll process...\n";

// Include the PayrollProcessor class
require_once('modules/SalaryPerHour/classes/PayrollProcessor.php');

try {
    // Create payroll processor instance
    $processor = new PayrollProcessor($startDate, $endDate);
    
    // Process payroll
    $result = $processor->processPayroll();
    
    // Display results
    echo "Payroll processed successfully!\n";
    echo "Total employees processed: " . $result['total_employees'] . "\n";
    echo "Total payroll amount: " . $result['total_amount'] . "\n";
    echo "Payroll period: " . $result['payroll_period'] . "\n\n";
    
    // Show detailed results for our employee
    foreach ($result['payroll_data'] as $employeeData) {
        if ($employeeData['employee_id'] == $employeeId) {
            echo "Detailed results for employee: " . $employeeData['employee_name'] . "\n";
            echo "----------------------------------------\n";
            echo "Payment type: " . $employeeData['payment_type'] . "\n";
            echo "Monthly salary: " . $employeeData['monthly_salary'] . "\n";
            echo "Hourly rate: " . $employeeData['hourly_rate'] . "\n";
            echo "Days in month: " . $employeeData['days_in_month'] . "\n";
            echo "Days worked: " . $employeeData['days_worked'] . "\n";
            echo "Hours worked: " . $employeeData['hours_worked'] . "\n";
            echo "Overtime hours: " . $employeeData['overtime_hours'] . "\n";
            echo "Regular pay: " . $employeeData['regular_pay'] . "\n";
            echo "Overtime pay: " . $employeeData['overtime_pay'] . "\n";
            echo "Total amount: " . $employeeData['total_amount'] . "\n";
            break;
        }
    }
    
    // Ask if user wants to clean up the test data
    echo "\nDo you want to clean up the test data? (y/n): ";
    $line = fgets($handle);
    if(trim($line) == 'y'){
        echo "Cleaning up test data...\n";
        $tester->cleanupTestRecords();
        $tester->cleanupSalaryRecords();
        echo "Test data cleaned up successfully.\n";
    } else {
        echo "Test data has been kept for review.\n";
    }
    
} catch (Exception $e) {
    echo "Error processing payroll: " . $e->getMessage() . "\n";
}

fclose($handle);
echo "\nTest script completed.\n";