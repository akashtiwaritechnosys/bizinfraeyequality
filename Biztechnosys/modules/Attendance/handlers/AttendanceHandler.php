<?php

// class AttendanceHandler extends VTEventHandler {
   
//     public function handleEvent($eventName, $entityData) {
//         if ($eventName == 'vtiger.entity.aftersave') {
//             $moduleName = $entityData->getModuleName();
           
//             // Update attendance when breakinout records are modified
//             if ($moduleName == 'BreakInout') {
//                 $attendanceId = $entityData->get('attendanceid');
//                 error_log("Debug: BreakInout saved for attendance ID: " . $attendanceId);
//                 if ($attendanceId) {
//                     $this->updateAttendanceCalculations($attendanceId);
//                 }
//             }
           
//             // Update attendance when attendance record is saved
//             if ($moduleName == 'Attendance') {
//                 $attendanceId = $entityData->getId();
//                 error_log("Debug: Attendance saved with ID: " . $attendanceId);
//                 $this->updateAttendanceCalculations($attendanceId);
//             }
//         }
//     }
   
//     private function updateAttendanceCalculations($attendanceId) {
//         error_log("Debug: Updating calculations for attendance ID: " . $attendanceId);
        
//         $attendanceModel = Vtiger_Record_Model::getInstanceById($attendanceId, 'Attendance');
       
//         if ($attendanceModel) {
//             $totalBreakHours = $attendanceModel->calculateTotalBreakHours();
//             $totalWorkedHours = $attendanceModel->calculateTotalWorkedHours();
           
//             error_log("Debug: Calculated break hours: " . $totalBreakHours);
//             error_log("Debug: Calculated worked hours: " . $totalWorkedHours);
            
//             // Update the database directly to avoid infinite loops
//             $db = PearDatabase::getInstance();
//             $query = "UPDATE vtiger_attendance
//                       SET total_break_hours = ?, total_worked_hours = ?
//                       WHERE attendanceid = ?";
           
//             $result = $db->pquery($query, array($totalBreakHours, $totalWorkedHours, $attendanceId));
//             error_log("Debug: Database update result: " . ($result ? "Success" : "Failed"));
//         } else {
//             error_log("Debug: Could not load attendance model for ID: " . $attendanceId);
//         }
//     }
// }


class AttendanceHandler extends VTEventHandler {
   
    public function handleEvent($eventName, $entityData) {
        if ($eventName == 'vtiger.entity.aftersave') {
            $moduleName = $entityData->getModuleName();
           
            // Update attendance when breakinout records are modified
            if ($moduleName == 'BreakInout') {
                $attendanceId = $entityData->get('attendanceid');
                error_log("Debug: BreakInout saved for attendance ID: " . $attendanceId);
                if ($attendanceId) {
                    $this->updateAttendanceCalculations($attendanceId);
                }
            }
           
            // Update attendance when attendance record is saved
            if ($moduleName == 'Attendance') {
                $attendanceId = $entityData->getId();
                error_log("Debug: Attendance saved with ID: " . $attendanceId);
                $this->updateAttendanceCalculations($attendanceId);
            }
        }
        
        // Handle auto sign-out for missed sign-out cases
        if ($eventName == 'vtiger.entity.beforesave') {
            $moduleName = $entityData->getModuleName();
            
            if ($moduleName == 'Attendance') {
                $this->handleAutoSignOut($entityData);
            }
        }
    }
   
    private function updateAttendanceCalculations($attendanceId) {
        error_log("Debug: Updating calculations for attendance ID: " . $attendanceId);
        
        $attendanceModel = Vtiger_Record_Model::getInstanceById($attendanceId, 'Attendance');
       
        if ($attendanceModel) {
            $totalBreakHours = $attendanceModel->calculateTotalBreakHours();
            $totalWorkedHours = $attendanceModel->calculateTotalWorkedHours();
            $shortageHours = $attendanceModel->calculateShortageHours();
            $attendanceStatus = $attendanceModel->calculateAttendanceStatus();
           
            error_log("Debug: Calculated break hours: " . $totalBreakHours);
            error_log("Debug: Calculated worked hours: " . $totalWorkedHours);
            error_log("Debug: Calculated shortage hours: " . $shortageHours);
            error_log("Debug: Calculated attendance status: " . $attendanceStatus);
            
            // Update the database directly to avoid infinite loops
            $db = PearDatabase::getInstance();
            $query = "UPDATE vtiger_attendance 
                      SET total_break_hours = ?, total_worked_hours = ?, shortage_hours = ?, attendance_status = ?
                      WHERE attendanceid = ?";
           
            $result = $db->pquery($query, array($totalBreakHours, $totalWorkedHours, $shortageHours, $attendanceStatus, $attendanceId));
            error_log("Debug: Database update result: " . ($result ? "Success" : "Failed"));
            
        } else {
            error_log("Debug: Could not load attendance model for ID: " . $attendanceId);
        }
    }
    
    /**
     * Handle auto sign-out for missed sign-out cases (Case 5)
     */
    private function handleAutoSignOut($entityData) {
        $signInTime = $entityData->get('atten_signintime');
        $signOutTime = $entityData->get('atten_signouttime');
        $signInDate = $entityData->get('atten_signin');
        $serviceEngineerId = $entityData->get('serviceengineerid');
        
        // If sign-in exists but sign-out is missing, auto-set sign-out time
        if (!empty($signInTime) && empty($signOutTime)) {
            // Get employee shift end time
            $shiftEndTime = $this->getEmployeeShiftEndTime($serviceEngineerId);
            
            $currentTime = date('H:i:s');
            $shiftEndTimeWithBuffer = date('H:i:s', strtotime($shiftEndTime) + (10 * 60)); // Add 10 min buffer
            
            // Check if current time is past shift end time with buffer
            if (strtotime($currentTime) >= strtotime($shiftEndTimeWithBuffer)) {
                $entityData->set('atten_signouttime', $shiftEndTimeWithBuffer);
                $entityData->set('atten_signoutdate', $signInDate);
                error_log("Debug: Auto sign-out applied for attendance ID: " . $entityData->getId());
            }
        }
    }
    
    /**
     * Get employee shift end time
     * @param int $serviceEngineerId
     * @return string
     */
    private function getEmployeeShiftEndTime($serviceEngineerId) {
        $db = PearDatabase::getInstance();
        $query = "SELECT emp_endtime FROM vtiger_serviceengineer WHERE serviceengineerid = ?";
        $result = $db->pquery($query, array($serviceEngineerId));
        
        if ($db->num_rows($result) > 0) {
            $row = $db->fetchByAssoc($result);
            return $row['emp_endtime'];
        }
        
        return '19:00:00'; // Default 7 PM
    }
}


?>