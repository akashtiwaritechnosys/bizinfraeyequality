<?php

// class Attendance_GetAttendanceCalculations_Action extends Vtiger_Action_Controller {
    
//     public function checkPermission(Vtiger_Request $request) {
//         $moduleName = $request->getModule();
//         $moduleModel = Vtiger_Module_Model::getInstance($moduleName);
        
//         $currentUserPrivilegesModel = Users_Privileges_Model::getCurrentUserPrivilegesModel();
//         if (!$currentUserPrivilegesModel->hasModulePermission($moduleModel->getId())) {
//             throw new AppException(vtranslate('LBL_PERMISSION_DENIED'));
//         }
//     }
    
//     public function process(Vtiger_Request $request) {
//         $recordId = $request->get('record');
//         $moduleName = $request->getModule();
        
//         $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
        
//         if ($recordModel) {
//             // Force recalculation
//             $totalBreakHours = $recordModel->calculateTotalBreakHours();
//             $totalWorkedHours = $recordModel->calculateTotalWorkedHours();
            
//             // Update database
//             $db = PearDatabase::getInstance();
//             $query = "UPDATE vtiger_attendance 
//                       SET total_break_hours = ?, total_worked_hours = ? 
//                       WHERE attendanceid = ?";
//             $db->pquery($query, array($totalBreakHours, $totalWorkedHours, $recordId));
            
//             // Get additional data
//             $breakCount = $this->getBreakRecordsCount($recordId);
//             $efficiency = $this->calculateEfficiencyPercentage($recordModel);
            
//             $response = array(
//                 'total_break_hours' => $totalBreakHours,
//                 'total_worked_hours' => $totalWorkedHours,
//                 'break_count' => $breakCount,
//                 'efficiency' => $efficiency
//             );
            
//             $result = array('success' => true, 'data' => $response);
//         } else {
//             $result = array('success' => false, 'message' => 'Record not found');
//         }
        
//         $response = new Vtiger_Response();
//         $response->setResult($result);
//         $response->emit();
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
    
//     private function calculateEfficiencyPercentage($recordModel) {
//         $totalWorkedHours = $recordModel->get('total_worked_hours');
//         $signInTime = $recordModel->get('atten_signintime');
//         $signOutTime = $recordModel->get('atten_signouttime');
        
//         if (empty($totalWorkedHours) || empty($signInTime) || empty($signOutTime)) {
//             return '0%';
//         }
        
//         $signInDateTime = strtotime($recordModel->get('atten_signin') . ' ' . $signInTime);
//         $signOutDateTime = strtotime($recordModel->get('atten_signoutdate') . ' ' . $signOutTime);
        
//         if ($signOutDateTime <= $signInDateTime) {
//             return '0%';
//         }
        
//         $totalOfficeSeconds = $signOutDateTime - $signInDateTime;
//         $workedSeconds = $this->timeToSeconds($totalWorkedHours);
        
//         if ($totalOfficeSeconds > 0) {
//             $efficiency = ($workedSeconds / $totalOfficeSeconds) * 100;
//             return number_format($efficiency, 1) . '%';
//         }
        
//         return '0%';
//     }
    
//     private function timeToSeconds($time) {
//         if (empty($time)) return 0;
        
//         $parts = explode(':', $time);
//         return ($parts[0] * 3600) + ($parts[1] * 60) + $parts[2];
//     }
// }


class Attendance_GetAttendanceCalculations_Action extends Vtiger_Action_Controller {
    
    public function checkPermission(Vtiger_Request $request) {
        $moduleName = $request->getModule();
        $moduleModel = Vtiger_Module_Model::getInstance($moduleName);
        
        $currentUserPrivilegesModel = Users_Privileges_Model::getCurrentUserPrivilegesModel();
        if (!$currentUserPrivilegesModel->hasModulePermission($moduleModel->getId())) {
            throw new AppException(vtranslate('LBL_PERMISSION_DENIED'));
        }

        // Check if user has supervisor role - supervisors cannot access detail page
        if ($this->isSupervisorRole()) {
            throw new AppException(vtranslate('LBL_PERMISSION_DENIED'));
        }
    }
    
    public function process(Vtiger_Request $request) {
        $recordId = $request->get('record');
        $moduleName = $request->getModule();
        
        $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
        
        if ($recordModel) {
            // Force recalculation
            $totalBreakHours = $recordModel->calculateTotalBreakHours();
            $totalWorkedHours = $recordModel->calculateTotalWorkedHours();
            $shortageHours = $recordModel->calculateShortageHours();
            $attendanceStatus = $recordModel->calculateAttendanceStatus();
            
            // Update database
            $db = PearDatabase::getInstance();
            $query = "UPDATE vtiger_attendance 
                      SET total_break_hours = ?, total_worked_hours = ? 
                      WHERE attendanceid = ?";
            $db->pquery($query, array($totalBreakHours, $totalWorkedHours, $recordId));
            
            // Get additional data
            $breakCount = $this->getBreakRecordsCount($recordId);
            $efficiency = $this->calculateEfficiencyPercentage($recordModel);
            $breakRecords = $this->getDetailedBreakRecords($recordId);
            
            $response = array(
                'total_break_hours' => $totalBreakHours,
                'total_worked_hours' => $totalWorkedHours,
                'shortage_hours' => $shortageHours,
                'attendance_status' => $attendanceStatus,
                'break_count' => $breakCount,
                'efficiency' => $efficiency,
                'break_records' => $breakRecords
            );
            
            $result = array('success' => true, 'data' => $response);
        } else {
            $result = array('success' => false, 'message' => 'Record not found');
        }
        
        $response = new Vtiger_Response();
        $response->setResult($result);
        $response->emit();
    }

     /**
     * Check if current user has supervisor role
     * @return boolean
     */
    private function isSupervisorRole() {
        $currentUser = Users_Record_Model::getCurrentUserModel();
        $userRole = $currentUser->get('roleid');
        
        // Get role name
        $db = PearDatabase::getInstance();
        $query = "SELECT rolename FROM vtiger_role WHERE roleid = ?";
        $result = $db->pquery($query, array($userRole));
        
        if ($db->num_rows($result) > 0) {
            $row = $db->fetchByAssoc($result);
            $roleName = strtolower($row['rolename']);
            
            // Check if role contains 'supervisor'
            return strpos($roleName, 'supervisor') !== false;
        }
        
        return false;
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
        while ($row = $db->fetchByAssoc($result)) {
            $breakRecords[] = $row;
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
    
    private function timeToSeconds($time) {
        if (empty($time)) return 0;
        
        $parts = explode(':', $time);
        $hours = isset($parts[0]) ? (int)$parts[0] : 0;
        $minutes = isset($parts[1]) ? (int)$parts[1] : 0;
        $seconds = isset($parts[2]) ? (int)$parts[2] : 0;
        
        return ($hours * 3600) + ($minutes * 60) + $seconds;
    }
}

?>