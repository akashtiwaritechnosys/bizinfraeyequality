<?php

// class Attendance_Detail_View extends Vtiger_Detail_View {
    
//     public function preProcess(Vtiger_Request $request, $display = true) {
//         parent::preProcess($request, $display);
        
//     }
    
//     public function process(Vtiger_Request $request) {
//         $recordId = $request->get('record');
//         $moduleName = $request->getModule();
        
//         // Get the record model
//         $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
        
//         // Calculate additional data
//         $breakRecordsCount = $this->getBreakRecordsCount($recordId);
        
//         // Assign to viewer
//         $viewer = $this->getViewer($request);
//         $viewer->assign('BREAK_RECORDS_COUNT', $breakRecordsCount);
        
//         parent::process($request);
//     }
    
//     private function getBreakRecordsCount($attendanceId) {
//         $db = PearDatabase::getInstance();
//         $query = "SELECT COUNT(*) as count FROM vtiger_breakinout 
//                   WHERE attendanceid = ? AND break_in_time IS NOT NULL";
//         $result = $db->pquery($query, array($attendanceId));
        
//         if ($db->num_rows($result) > 0) {
//             $row = $db->fetchByAssoc($result);
//             return $row['count'];
//         }
//         return 0;
//     }
    
// }


class Attendance_Detail_View extends Vtiger_Detail_View {
    
    public function preProcess(Vtiger_Request $request, $display = true) {
        parent::preProcess($request, $display);
        
        // Add custom CSS/JS for attendance calculations
        $viewer = $this->getViewer($request);
        $viewer->assign('ATTENDANCE_CALCULATIONS_ENABLED', true);
    }
    
    public function process(Vtiger_Request $request) {
        $recordId = $request->get('record');
        $moduleName = $request->getModule();
        
        // Get the record model
        $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
        
        if ($recordModel) {
            // Calculate additional data
            $breakRecordsCount = $this->getBreakRecordsCount($recordId);
            $breakRecords = $this->getDetailedBreakRecords($recordId);
            $shortageHours = $recordModel->calculateShortageHours();
            $attendanceStatus = $recordModel->calculateAttendanceStatus();
            $efficiency = $this->calculateEfficiencyPercentage($recordModel);
            
            // Assign to viewer
            $viewer = $this->getViewer($request);
            $viewer->assign('BREAK_RECORDS_COUNT', $breakRecordsCount);
            $viewer->assign('BREAK_RECORDS', $breakRecords);
            $viewer->assign('SHORTAGE_HOURS', $shortageHours);
            $viewer->assign('ATTENDANCE_STATUS', $attendanceStatus);
            $viewer->assign('EFFICIENCY_PERCENTAGE', $efficiency);
            
            // Add working hours breakdown
            $workingHoursBreakdown = $this->getWorkingHoursBreakdown($recordModel);
            $viewer->assign('WORKING_HOURS_BREAKDOWN', $workingHoursBreakdown);
        }
        
        parent::process($request);
    }
    
    private function getBreakRecordsCount($attendanceId) {
        $db = PearDatabase::getInstance();
        $query = "SELECT COUNT(*) as count FROM vtiger_breakinout 
                  WHERE attendanceid = ? AND break_in_time IS NOT NULL";
        $result = $db->pquery($query, array($attendanceId));
        
        if ($db->num_rows($result) > 0) {
            $row = $db->fetchByAssoc($result);
            return $row['count'];
        }
        return 0;
    }
    
    private function getDetailedBreakRecords($attendanceId) {
        $db = PearDatabase::getInstance();
        $query = "SELECT break_in_time, break_out_time, break_date 
                  FROM vtiger_breakinout 
                  WHERE attendanceid = ? 
                  ORDER BY break_date, break_out_time";
        $result = $db->pquery($query, array($attendanceId));
        
        $breakRecords = array();
        $breakNumber = 1;
        
        while ($row = $db->fetchByAssoc($result)) {
            $breakDuration = '00:00:00';
            
            if (!empty($row['break_in_time']) && !empty($row['break_out_time'])) {
                $breakInTime = strtotime($row['break_date'] . ' ' . $row['break_in_time']);
                $breakOutTime = strtotime($row['break_date'] . ' ' . $row['break_out_time']);
                
                if ($breakOutTime > $breakInTime) {
                    $duration = $breakOutTime - $breakInTime;
                    $breakDuration = $this->formatSecondsToTime($duration);
                }
            }
            
            $breakRecords[] = array(
                'break_number' => $breakNumber++,
                'break_out_time' => $row['break_out_time'],
                'break_in_time' => $row['break_in_time'],
                'break_date' => $row['break_date'],
                'duration' => $breakDuration
            );
        }
        
        return $breakRecords;
    }
    
    private function calculateEfficiencyPercentage($recordModel) {
        $totalWorkedHours = $recordModel->calculateTotalWorkedHours();
        $signInTime = $recordModel->get('atten_signintime');
        $signOutTime = $recordModel->get('atten_signouttime');
        
        if (empty($totalWorkedHours) || empty($signInTime) || empty($signOutTime)) {
            return '0%';
        }
        
        $signInDateTime = strtotime($recordModel->get('atten_signin') . ' ' . $signInTime);
        $signOutDateTime = strtotime($recordModel->get('atten_signoutdate') . ' ' . $signOutTime);
        
        if ($signOutDateTime <= $signInDateTime) {
            return '0%';
        }
        
        $totalOfficeSeconds = $signOutDateTime - $signInDateTime;
        $workedSeconds = $this->timeToSeconds($totalWorkedHours);
        
        if ($totalOfficeSeconds > 0) {
            $efficiency = ($workedSeconds / $totalOfficeSeconds) * 100;
            return number_format($efficiency, 1) . '%';
        }
        
        return '0%';
    }
    
    private function getWorkingHoursBreakdown($recordModel) {
        $signInTime = $recordModel->get('atten_signintime');
        $signOutTime = $recordModel->get('atten_signouttime');
        $signInDate = $recordModel->get('atten_signin');
        $signOutDate = $recordModel->get('atten_signoutdate');
        
        $totalWorkedHours = $recordModel->calculateTotalWorkedHours();
        $totalBreakHours = $recordModel->calculateTotalBreakHours();
        $shortageHours = $recordModel->calculateShortageHours();
        
        $breakdown = array();
        
        if (!empty($signInTime) && !empty($signOutTime)) {
            $signInDateTime = strtotime($signInDate . ' ' . $signInTime);
            $signOutDateTime = strtotime($signOutDate . ' ' . $signOutTime);
            
            if ($signOutDateTime > $signInDateTime) {
                $totalOfficeTime = $signOutDateTime - $signInDateTime;
                $totalOfficeTimeFormatted = $this->formatSecondsToTime($totalOfficeTime);
                
                $breakdown = array(
                    'total_office_time' => $totalOfficeTimeFormatted,
                    'total_worked_hours' => $totalWorkedHours,
                    'total_break_hours' => $totalBreakHours,
                    'shortage_hours' => $shortageHours,
                    'standard_hours' => '09:00:00'
                );
            }
        }
        
        return $breakdown;
    }
    
    private function timeToSeconds($time) {
        if (empty($time)) return 0;
        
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
?>