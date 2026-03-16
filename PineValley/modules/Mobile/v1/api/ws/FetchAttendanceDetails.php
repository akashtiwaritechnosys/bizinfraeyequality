<?php
include_once 'include/Webservices/Retrieve.php';

// class Mobile_WS_FetchAttendanceDetails extends Mobile_WS_Controller {
    
//     private $ALLOWED_LUNCH_DURATION = 60; // in minutes

//     public function process(Mobile_API_Request $request) {
//         $response = new Mobile_API_Response();
//         global $adb;
        
//         try {
//             $recordid = $request->get('recordid');
//             $selected_date = $request->get('selected_date') ?: date('Y-m-d');
//             $current_user_role = $this->getCurrentUserRole();

//             // Check if user is supervisor
//             if ($this->isSupervisorRole($current_user_role)) {
//                 throw new Exception('Access denied for supervisor role');
//             }

//             if (empty($recordid)) {
//                 throw new Exception('Missing required parameter: recordid');
//             }

//             $recordParts = explode('x', $recordid);
//             if (count($recordParts) !== 2) {
//                 throw new Exception('Invalid recordid format');
//             }
//             $entityId = $recordParts[1];

//             // First fetch employee shift timings
//             $shiftQuery = "SELECT 
//                             emp_starttime,
//                             emp_endtime
//                           FROM vtiger_serviceengineer
//                           WHERE serviceengineerid = ?";

//             $shiftResult = $adb->pquery($shiftQuery, [$entityId]);
//             if (!$shiftResult || $adb->num_rows($shiftResult) === 0) {
//                 throw new Exception("Employee shift details not found");
//             }

//             $shiftRow = $adb->fetch_array($shiftResult);
//             $empStartTime = $shiftRow['emp_starttime'];
//             $empEndTime = $shiftRow['emp_endtime'];

//             // Fetch attendance records
//             $query = "SELECT 
//                         a.attendanceid,
//                         a.atten_signin,
//                         a.atten_signintime,
//                         a.atten_signoutdate,
//                         a.atten_signouttime
//                     FROM vtiger_attendance a
//                     INNER JOIN vtiger_crmentity ce ON ce.crmid = a.attendanceid
//                     WHERE 
//                         ce.deleted = 0 AND 
//                         a.serviceengineerid = ? AND 
//                         a.atten_signin = ?
//                     ORDER BY a.atten_signintime ASC";

//             $result = $adb->pquery($query, [$entityId, $selected_date]);

//             if (!$result) {
//                 throw new Exception("Database query failed");
//             }

//             $attendanceDetails = [];
//             while ($row = $adb->fetch_array($result)) {
//                 // Convert times to timestamps for calculations
//                 $shiftStartTimestamp = strtotime($selected_date . ' ' . $empStartTime);
//                 $shiftEndTimestamp = strtotime($selected_date . ' ' . $empEndTime);
                
//                 $signInTimestamp = strtotime($row['atten_signin'] . ' ' . $row['atten_signintime']);
//                 $signOutTimestamp = !empty($row['atten_signouttime']) ? 
//                     strtotime($row['atten_signoutdate'] . ' ' . $row['atten_signouttime']) : null;
                
              
//                 // Fetch break records for this attendance
//                 $breakDetails = $this->getBreakDetails($row['attendanceid'], $row['atten_signin']);
                
//                 // Calculate times and shortages
//                 $timeCalculations = $this->calculateWorkingTime(
//                     $signInTimestamp,
//                     $signOutTimestamp,
//                     $breakDetails,
//                     $shiftStartTimestamp,
//                     $shiftEndTimestamp
//                 );

//                 $attendanceDetails[] = [
//                     'attendance_id' => $recordParts[0] . 'x' . $row['attendanceid'],
//                     'sign_in_time' => date('h:i A', $signInTimestamp),
//                     'sign_out_time' => $signOutTimestamp ? date('h:i A', $signOutTimestamp) : '',
//                     'shift_start_time' => date('h:i A', $shiftStartTimestamp),
//                     'shift_end_time' => date('h:i A', $shiftEndTimestamp),
//                     'actual_worked_hours' => $this->formatDuration($timeCalculations['actual_work_minutes']),
//                     'shortage_hours' => $this->formatDuration($timeCalculations['total_shortage_minutes']),
//                     'overtime_hours' => $this->formatDuration($timeCalculations['overtime_minutes']),
//                     'break_details' => $breakDetails,
//                     'total_break_duration' => $this->formatDuration($timeCalculations['total_break_duration']),
//                     'shortage_details' => $timeCalculations['shortage_details'],
//                     'overtime_details' => $timeCalculations['overtime_details']
//                 ];
//             }

//             // Prepare response
//             if (empty($attendanceDetails)) {
//                 $response->setResult([
//                     'statuscode' => 2,
//                     'statusMessage' => 'No attendance records found for selected date',
//                     'attendance_details' => [],
//                     'shift_timings' => [
//                         'start_time' => date('h:i A', strtotime($empStartTime)),
//                         'end_time' => date('h:i A', strtotime($empEndTime))
//                     ]
//                 ]);
//             } else {
//                 $response->setResult([
//                     'statuscode' => 0,
//                     'statusMessage' => 'Success',
//                     'attendance_details' => $attendanceDetails,
//                     'shift_timings' => [
//                         'start_time' => date('h:i A', strtotime($empStartTime)),
//                         'end_time' => date('h:i A', strtotime($empEndTime))
//                     ]
//                 ]);
//             }
//             $response->setApiSucessMessage('Attendance Detail for this employee fetched Successfully');
//             return $response;

//         } catch (Exception $e) {
//             error_log("FetchServiceEngineerAttendance Error: " . $e->getMessage());
            
//             $errorResponse = new Mobile_API_Response();
//             $errorResponse->setResult([
//                 'statuscode' => 1,
//                 'statusMessage' => $e->getMessage(),
//                 'attendance_details' => []
//             ]);
//             return $errorResponse;
//         }
//     }

//     /**
//      * Get all break details for an attendance record
//      * 
//      * @param int $attendanceId
//      * @param string $attendanceDate
//      * @return array
//      */
//     private function getBreakDetails($attendanceId, $attendanceDate) {
//         global $adb;
        
//         $breaks = [];
        
//         $query = "SELECT 
//                     breakinoutid,
//                     break_in_time,
//                     break_out_time,
//                     break_duration,
//                     break_no
//                   FROM vtiger_breakinout
//                   INNER JOIN vtiger_crmentity ce ON ce.crmid = breakinoutid
//                   WHERE 
//                     ce.deleted = 0 AND 
//                     attendanceid = ? AND 
//                     break_date = ?
//                   ORDER BY break_in_time ASC";
                  
//         $result = $adb->pquery($query, [$attendanceId, $attendanceDate]);
        
//         if (!$result) {
//             return $breaks;
//         }
        
//         while ($row = $adb->fetch_array($result)) {
//             $breakInTimestamp = !empty($row['break_in_time']) ? 
//                 strtotime($attendanceDate . ' ' . $row['break_in_time']) : null;
//             $breakOutTimestamp = !empty($row['break_out_time']) ? 
//                 strtotime($attendanceDate . ' ' . $row['break_out_time']) : null;
            
//             $breaks[] = [
//                 'break_id' => '166x'.$row['breakinoutid'],
//                 'break_no' => $row['break_no'],
//                 'break_in_time' => $breakInTimestamp ? date('h:i A', $breakInTimestamp) : '',
//                 'break_out_time' => $breakOutTimestamp ? date('h:i A', $breakOutTimestamp) : '',
//                 'break_duration' => $row['break_duration']
//             ];
//         }
        
//         return $breaks;
//     }

//     /**
//      * Calculate working time with multiple breaks
//      */
//     private function calculateWorkingTime($signInTime, $signOutTime, $breakDetails, $shiftStartTime, $shiftEndTime) {
//         $lateMinutes = 0;
//         $earlyLeaveMinutes = 0;
//         $totalBreakDuration = 0;
//         $excessBreakMinutes = 0;
//         $totalShortageMinutes = 0;
//         $overtimeMinutes = 0;
//         $shortageDetails = [];
//         $overtimeDetails = [];
        
//         // Expected work duration in minutes (excluding lunch break)
//         $expectedWorkMinutes = (($shiftEndTime - $shiftStartTime) / 60) - $this->ALLOWED_LUNCH_DURATION;

//         // Calculate late arrival
//         if ($signInTime > $shiftStartTime) {
//             $lateMinutes = floor(($signInTime - $shiftStartTime) / 60);
//             if ($lateMinutes > 0) {
//                 $shortageDetails[] = "Late arrival: {$lateMinutes} minutes";
//                 $totalShortageMinutes += $lateMinutes;
//             }
//         }

//         // Calculate early departure or overtime
//         if ($signOutTime) {
//             if ($signOutTime < $shiftEndTime) {
//                 $earlyLeaveMinutes = floor(($shiftEndTime - $signOutTime) / 60);
//                 if ($earlyLeaveMinutes > 0) {
//                     $shortageDetails[] = "Early departure: {$earlyLeaveMinutes} minutes";
//                     $totalShortageMinutes += $earlyLeaveMinutes;
//                 }
//             } else if ($signOutTime > $shiftEndTime) {
//                 // Calculate overtime
//                 $overtimeMinutes = floor(($signOutTime - $shiftEndTime) / 60);
//                 if ($overtimeMinutes > 0) {
//                     $overtimeDetails[] = "Worked extra: {$overtimeMinutes} minutes beyond shift";
//                 }
//             }
//         }

//         // Calculate total break duration and identify incomplete breaks
//         foreach ($breakDetails as $break) {
//             if (!empty($break['break_in_timestamp']) && !empty($break['break_out_timestamp'])) {
//                 $breakDuration = floor(($break['break_out_timestamp'] - $break['break_in_timestamp']) / 60);
//                 $totalBreakDuration += $breakDuration;
//             } elseif (!empty($break['break_in_timestamp']) && empty($break['break_out_timestamp']) && $signOutTime) {
//                 // If no break out time is recorded, consider until sign out as break
//                 $breakDuration = floor(($signOutTime - $break['break_in_timestamp']) / 60);
//                 $totalBreakDuration += $breakDuration;
//                 $shortageDetails[] = "No return after break #{$break['break_no']}: {$breakDuration} minutes";
//                 $totalShortageMinutes += $breakDuration;
//             }
//         }

//         // Check if total break duration exceeds allowed lunch duration
//         if ($totalBreakDuration > $this->ALLOWED_LUNCH_DURATION) {
//             $excessBreakMinutes = $totalBreakDuration - $this->ALLOWED_LUNCH_DURATION;
//             $shortageDetails[] = "Extended breaks: {$excessBreakMinutes} minutes (total: {$totalBreakDuration} min)";
//             $totalShortageMinutes += $excessBreakMinutes;
//         }

//         // Calculate actual work minutes
//         $totalMinutes = $signOutTime ? floor(($signOutTime - $signInTime) / 60) : 0;
//         $actualWorkMinutes = $totalMinutes - $totalBreakDuration;

//         return [
//             'actual_work_minutes' => $actualWorkMinutes,
//             'total_break_duration' => $totalBreakDuration,
//             'total_shortage_minutes' => $totalShortageMinutes,
//             'overtime_minutes' => $overtimeMinutes,
//             'shortage_details' => $shortageDetails,
//             'overtime_details' => $overtimeDetails
//         ];
//     }

//     private function formatDuration($minutes) {
//         $hours = floor($minutes / 60);
//         $remainingMinutes = $minutes % 60;
//         return sprintf('%02d:%02d', $hours, $remainingMinutes);
//     }

//     private function getCurrentUserRole() {
//         global $current_user;
//         return $current_user->roleid;
//     }

//     private function isSupervisorRole($roleId) {
//         $supervisorRoleId = 'H357'; 
//         return $roleId === $supervisorRoleId;
//     }
// }


// class Mobile_WS_FetchAttendanceDetails extends Mobile_WS_Controller {
    
//     private $ALLOWED_LUNCH_DURATION = 60; // in minutes

//     public function process(Mobile_API_Request $request) {
//         $response = new Mobile_API_Response();
//         global $adb;
        
//         try {
//             $recordid = $request->get('recordid');
//             $selected_date = $request->get('selected_date') ?: date('Y-m-d');
//             $current_user_role = $this->getCurrentUserRole();

//             // Check if user is supervisor
//             if ($this->isSupervisorRole($current_user_role)) {
//                 throw new Exception('Access denied for supervisor role');
//             }

//             if (empty($recordid)) {
//                 throw new Exception('Missing required parameter: recordid');
//             }

//             $recordParts = explode('x', $recordid);
//             if (count($recordParts) !== 2) {
//                 throw new Exception('Invalid recordid format');
//             }
//             $entityId = $recordParts[1];

//             // First fetch employee shift timings
//             $shiftQuery = "SELECT 
//                             emp_starttime,
//                             emp_endtime
//                           FROM vtiger_serviceengineer
//                           WHERE serviceengineerid = ?";

//             $shiftResult = $adb->pquery($shiftQuery, [$entityId]);
//             if (!$shiftResult || $adb->num_rows($shiftResult) === 0) {
//                 throw new Exception("Employee shift details not found");
//             }

//             $shiftRow = $adb->fetch_array($shiftResult);
//             $empStartTime = $shiftRow['emp_starttime'];
//             $empEndTime = $shiftRow['emp_endtime'];

//             // Fetch attendance records
//             $query = "SELECT 
//                         a.attendanceid,
//                         a.atten_signin,
//                         a.atten_signintime,
//                         a.atten_signoutdate,
//                         a.atten_signouttime,
//                         a.total_break_hours
//                     FROM vtiger_attendance a
//                     INNER JOIN vtiger_crmentity ce ON ce.crmid = a.attendanceid
//                     WHERE 
//                         ce.deleted = 0 AND 
//                         a.serviceengineerid = ? AND 
//                         a.atten_signin = ?
//                     ORDER BY a.atten_signintime ASC";

//             $result = $adb->pquery($query, [$entityId, $selected_date]);

//             if (!$result) {
//                 throw new Exception("Database query failed");
//             }

//             $attendanceDetails = [];
//             while ($row = $adb->fetch_array($result)) {
//                 // Convert times to timestamps for calculations
//                 $shiftStartTimestamp = strtotime($selected_date . ' ' . $empStartTime);
//                 $shiftEndTimestamp = strtotime($selected_date . ' ' . $empEndTime);
                
//                 $signInTimestamp = strtotime($row['atten_signin'] . ' ' . $row['atten_signintime']);
//                 $signOutTimestamp = !empty($row['atten_signouttime']) ? 
//                     strtotime($row['atten_signoutdate'] . ' ' . $row['atten_signouttime']) : null;
                
              
//                 // Fetch break records for this attendance
//                 $breakDetails = $this->getBreakDetails($row['attendanceid'], $row['atten_signin']);
                
//                 // Calculate times and shortages
//                 $timeCalculations = $this->calculateWorkingTime(
//                     $signInTimestamp,
//                     $signOutTimestamp,
//                     $breakDetails,
//                     $shiftStartTimestamp,
//                     $shiftEndTimestamp
//                 );

//                 $attendanceDetails[] = [
//                     'attendance_id' => $recordParts[0] . 'x' . $row['attendanceid'],
//                     'sign_in_time' => date('h:i A', $signInTimestamp),
//                     'sign_out_time' => $signOutTimestamp ? date('h:i A', $signOutTimestamp) : '',
//                     'shift_start_time' => date('h:i A', $shiftStartTimestamp),
//                     'shift_end_time' => date('h:i A', $shiftEndTimestamp),
//                     'actual_worked_hours' => $this->formatDuration($timeCalculations['actual_work_minutes']),
//                     'shortage_hours' => $this->formatDurationWithNullCheck($timeCalculations['total_shortage_minutes']),
//                     'overtime_hours' => $this->formatDurationWithNullCheck($timeCalculations['overtime_minutes']),
//                     'break_details' => $breakDetails,
//                     'total_break_duration' => $this->formatDurationWithNullCheck($row['total_break_hours']),
//                     'shortage_details' => $timeCalculations['shortage_details'],
//                     'overtime_details' => $timeCalculations['overtime_details']
//                 ];
//             }

//             // Prepare response
//             if (empty($attendanceDetails)) {
//                 $response->setResult([
//                     'statuscode' => 2,
//                     'statusMessage' => 'No attendance records found for selected date',
//                     'attendance_details' => [],
//                     'shift_timings' => [
//                         'start_time' => date('h:i A', strtotime($empStartTime)),
//                         'end_time' => date('h:i A', strtotime($empEndTime))
//                     ]
//                 ]);
//             } else {
//                 $response->setResult([
//                     'statuscode' => 0,
//                     'statusMessage' => 'Success',
//                     'attendance_details' => $attendanceDetails,
//                     'shift_timings' => [
//                         'start_time' => date('h:i A', strtotime($empStartTime)),
//                         'end_time' => date('h:i A', strtotime($empEndTime))
//                     ]
//                 ]);
//             }
//             $response->setApiSucessMessage('Attendance Detail for this employee fetched Successfully');
//             return $response;

//         } catch (Exception $e) {
//             error_log("FetchServiceEngineerAttendance Error: " . $e->getMessage());
            
//             $errorResponse = new Mobile_API_Response();
//             $errorResponse->setResult([
//                 'statuscode' => 1,
//                 'statusMessage' => $e->getMessage(),
//                 'attendance_details' => []
//             ]);
//             return $errorResponse;
//         }
//     }

//     /**
//      * Get all break details for an attendance record
//      * 
//      * @param int $attendanceId
//      * @param string $attendanceDate
//      * @return array
//      */
//     private function getBreakDetails($attendanceId, $attendanceDate) {
//         global $adb;
        
//         $breaks = [];
        
//         $query = "SELECT 
//                     breakinoutid,
//                     break_in_time,
//                     break_out_time,
//                     break_duration,
//                     break_no
//                   FROM vtiger_breakinout
//                   INNER JOIN vtiger_crmentity ce ON ce.crmid = breakinoutid
//                   WHERE 
//                     ce.deleted = 0 AND 
//                     attendanceid = ? AND 
//                     break_date = ?
//                   ORDER BY break_in_time ASC";
                  
//         $result = $adb->pquery($query, [$attendanceId, $attendanceDate]);
        
//         if (!$result) {
//             return $breaks;
//         }
        
//         while ($row = $adb->fetch_array($result)) {
//             $breakInTimestamp = !empty($row['break_in_time']) ? 
//                 strtotime($attendanceDate . ' ' . $row['break_in_time']) : null;
//             $breakOutTimestamp = !empty($row['break_out_time']) ? 
//                 strtotime($attendanceDate . ' ' . $row['break_out_time']) : null;
            
//             $breaks[] = [
//                 'break_id' => '166x'.$row['breakinoutid'],
//                 'break_no' => $row['break_no'],
//                 'break_in_time' => $breakInTimestamp ? date('h:i A', $breakInTimestamp) : '',
//                 'break_out_time' => $breakOutTimestamp ? date('h:i A', $breakOutTimestamp) : '',
//                 'break_duration' => $row['break_duration']
//             ];
//         }
        
//         return $breaks;
//     }

//     /**
//      * Calculate working time with multiple breaks
//      */
//     // private function calculateWorkingTime($signInTime, $signOutTime, $breakDetails, $shiftStartTime, $shiftEndTime) {
//     //     $lateMinutes = 0;
//     //     $earlyLeaveMinutes = 0;
//     //     $totalBreakDuration = 0;
//     //     $excessBreakMinutes = 0;
//     //     $totalShortageMinutes = 0;
//     //     $overtimeMinutes = 0;
//     //     $shortageDetails = [];
//     //     $overtimeDetails = [];
        
//     //     // Expected work duration in minutes (excluding lunch break)
//     //     $expectedWorkMinutes = (($shiftEndTime - $shiftStartTime) / 60) - $this->ALLOWED_LUNCH_DURATION;

//     //     // Calculate late arrival
//     //     if ($signInTime > $shiftStartTime) {
//     //         $lateMinutes = floor(($signInTime - $shiftStartTime) / 60);
//     //         if ($lateMinutes > 0) {
//     //             $shortageDetails[] = "Late arrival: {$lateMinutes} minutes";
//     //             $totalShortageMinutes += $lateMinutes;
//     //         }
//     //     }

//     //     // Calculate early departure or overtime
//     //     if ($signOutTime) {
//     //         if ($signOutTime < $shiftEndTime) {
//     //             $earlyLeaveMinutes = floor(($shiftEndTime - $signOutTime) / 60);
//     //             if ($earlyLeaveMinutes > 0) {
//     //                 $shortageDetails[] = "Early departure: {$earlyLeaveMinutes} minutes";
//     //                 $totalShortageMinutes += $earlyLeaveMinutes;
//     //             }
//     //         } else if ($signOutTime > $shiftEndTime) {
//     //             // Calculate overtime
//     //             $overtimeMinutes = floor(($signOutTime - $shiftEndTime) / 60);
//     //             if ($overtimeMinutes > 0) {
//     //                 $overtimeDetails[] = "Worked extra: {$overtimeMinutes} minutes beyond shift";
//     //             }
//     //         }
//     //     }

//     //     // Calculate total break duration and identify incomplete breaks
//     //     foreach ($breakDetails as $break) {
//     //         if (!empty($break['break_in_timestamp']) && !empty($break['break_out_timestamp'])) {
//     //             $breakDuration = floor(($break['break_out_timestamp'] - $break['break_in_timestamp']) / 60);
//     //             $totalBreakDuration += $breakDuration;
//     //         } elseif (!empty($break['break_in_timestamp']) && empty($break['break_out_timestamp']) && $signOutTime) {
//     //             // If no break out time is recorded, consider until sign out as break
//     //             $breakDuration = floor(($signOutTime - $break['break_in_timestamp']) / 60);
//     //             $totalBreakDuration += $breakDuration;
//     //             $shortageDetails[] = "No return after break #{$break['break_no']}: {$breakDuration} minutes";
//     //             $totalShortageMinutes += $breakDuration;
//     //         }
//     //     }

//     //     // Check if total break duration exceeds allowed lunch duration
//     //     if ($totalBreakDuration > $this->ALLOWED_LUNCH_DURATION) {
//     //         $excessBreakMinutes = $totalBreakDuration - $this->ALLOWED_LUNCH_DURATION;
//     //         $shortageDetails[] = "Extended breaks: {$excessBreakMinutes} minutes (total: {$totalBreakDuration} min)";
//     //         $totalShortageMinutes += $excessBreakMinutes;
//     //     }

//     //     // Calculate actual work minutes
//     //     $totalMinutes = $signOutTime ? floor(($signOutTime - $signInTime) / 60) : 0;
//     //     $actualWorkMinutes = $totalMinutes - $totalBreakDuration;

//     //     return [
//     //         'actual_work_minutes' => $actualWorkMinutes,
//     //         'total_break_duration' => $totalBreakDuration,
//     //         'total_shortage_minutes' => $totalShortageMinutes,
//     //         'overtime_minutes' => $overtimeMinutes,
//     //         'shortage_details' => $shortageDetails,
//     //         'overtime_details' => $overtimeDetails
//     //     ];
//     // }

 
//     private function calculateWorkingTime($signInTime, $signOutTime, $breakDetails, $shiftStartTime, $shiftEndTime) {
//         $lateMinutes = 0;
//         $earlyLeaveMinutes = 0;
//         $totalBreakDuration = 0;
//         $excessBreakMinutes = 0;
//         $totalShortageMinutes = 0;
//         $overtimeMinutes = 0;
//         $shortageDetails = [];
//         $overtimeDetails = [];
        
//         // Expected work duration in minutes (excluding lunch break)
//         $expectedWorkMinutes = (($shiftEndTime - $shiftStartTime) / 60) - $this->ALLOWED_LUNCH_DURATION;

//         // Calculate late arrival
//         if ($signInTime > $shiftStartTime) {
//             $lateMinutes = floor(($signInTime - $shiftStartTime) / 60);
//             if ($lateMinutes > 0) {
//                 $shortageDetails[] = "Late arrival: {$lateMinutes} minutes";
//             }
//         }

//         // Calculate early departure or overtime
//         if ($signOutTime) {
//             if ($signOutTime < $shiftEndTime) {
//                 $earlyLeaveMinutes = floor(($shiftEndTime - $signOutTime) / 60);
//                 if ($earlyLeaveMinutes > 0) {
//                     $shortageDetails[] = "Early departure: {$earlyLeaveMinutes} minutes";
//                 }
//             } else if ($signOutTime > $shiftEndTime) {
//                 // Calculate overtime
//                 $overtimeMinutes = floor(($signOutTime - $shiftEndTime) / 60);
//                 if ($overtimeMinutes > 0) {
//                     $overtimeDetails[] = "Worked extra: {$overtimeMinutes} minutes beyond shift";
//                 }
//             }
//         }

//         // Calculate total break duration and identify incomplete breaks
//         foreach ($breakDetails as $break) {
//             if (!empty($break['break_in_timestamp']) && !empty($break['break_out_timestamp'])) {
//                 $breakDuration = floor(($break['break_out_timestamp'] - $break['break_in_timestamp']) / 60);
//                 $totalBreakDuration += $breakDuration;
//             } elseif (!empty($break['break_in_timestamp']) && empty($break['break_out_timestamp']) && $signOutTime) {
//                 // If no break out time is recorded, consider until sign out as break
//                 $breakDuration = floor(($signOutTime - $break['break_in_timestamp']) / 60);
//                 $totalBreakDuration += $breakDuration;
//                 $shortageDetails[] = "No return after break #{$break['break_no']}: {$breakDuration} minutes";
//             }
//         }

//         // Check if total break duration exceeds allowed lunch duration
//         if ($totalBreakDuration > $this->ALLOWED_LUNCH_DURATION) {
//             $excessBreakMinutes = $totalBreakDuration - $this->ALLOWED_LUNCH_DURATION;
//             $shortageDetails[] = "Extended breaks: {$excessBreakMinutes} minutes (total: {$totalBreakDuration} min)";
//         }

//         // Calculate total shortage minutes (late arrival + early departure + extended breaks + incomplete breaks)
//         $totalShortageMinutes = $lateMinutes + $earlyLeaveMinutes + $excessBreakMinutes;
        
//         // Add incomplete break time to shortage
//         foreach ($breakDetails as $break) {
//             if (!empty($break['break_in_timestamp']) && empty($break['break_out_timestamp']) && $signOutTime) {
//                 $breakDuration = floor(($signOutTime - $break['break_in_timestamp']) / 60);
//                 $totalShortageMinutes += $breakDuration;
//             }
//         }

//         // BALANCING LOGIC: If both shortage and overtime exist, balance them out
//         if ($totalShortageMinutes > 0 && $overtimeMinutes > 0) {
//             if ($totalShortageMinutes == $overtimeMinutes) {
//                 // Perfect balance - both become null
//                 $totalShortageMinutes = 0;
//                 $overtimeMinutes = 0;
//                 $shortageDetails = ["Balanced: Late arrival/early departure compensated by overtime"];
//                 $overtimeDetails = ["Balanced: Overtime compensated late arrival/early departure"];
//             } else if ($totalShortageMinutes > $overtimeMinutes) {
//                 // More shortage than overtime
//                 $totalShortageMinutes -= $overtimeMinutes;
//                 $overtimeMinutes = 0;
//                 $shortageDetails[] = "Partially balanced: {$overtimeMinutes} minutes overtime compensated shortage";
//                 $overtimeDetails = ["Fully compensated shortage"];
//             } else {
//                 // More overtime than shortage
//                 $overtimeMinutes -= $totalShortageMinutes;
//                 $totalShortageMinutes = 0;
//                 $overtimeDetails[] = "Partially balanced: {$totalShortageMinutes} minutes shortage compensated";
//                 $shortageDetails = ["Fully compensated by overtime"];
//             }
//         }

//         // Calculate actual work minutes
//         $totalMinutes = $signOutTime ? floor(($signOutTime - $signInTime) / 60) : 0;
//         $actualWorkMinutes = $totalMinutes - $totalBreakDuration;

//         return [
//             'actual_work_minutes' => $actualWorkMinutes,
//             'total_break_duration' => $totalBreakDuration,
//             'total_shortage_minutes' => $totalShortageMinutes,
//             'overtime_minutes' => $overtimeMinutes,
//             'shortage_details' => $shortageDetails,
//             'overtime_details' => $overtimeDetails
//         ];
//     }


//     private function formatDuration($minutes) {
//         $hours = floor($minutes / 60);
//         $remainingMinutes = $minutes % 60;
//         return sprintf('%02d:%02d', $hours, $remainingMinutes);
//     }

//     /**
//      * Format duration with null check - returns null if minutes is 0
//      */
//     private function formatDurationWithNullCheck($minutes) {
//         if ($minutes == 0) {
//             return null;
//         }
//         return $this->formatDuration($minutes);
//     }

//     private function getCurrentUserRole() {
//         global $current_user;
//         return $current_user->roleid;
//     }

//     private function isSupervisorRole($roleId) {
//         $supervisorRoleId = 'H357'; 
//         return $roleId === $supervisorRoleId;
//     }
// }


class Mobile_WS_FetchAttendanceDetails extends Mobile_WS_Controller {

    private $ALLOWED_LUNCH_DURATION = 60; // in minutes

    public function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        global $adb;

        try {
            $recordid = $request->get('recordid');
            $selected_date = $request->get('selected_date') ?: date('Y-m-d');
            $current_user_role = $this->getCurrentUserRole();

            if ($this->isSupervisorRole($current_user_role)) {
                throw new Exception('Access denied for supervisor role');
            }

            if (empty($recordid)) {
                throw new Exception('Missing required parameter: recordid');
            }

            $recordParts = explode('x', $recordid);
            if (count($recordParts) !== 2) {
                throw new Exception('Invalid recordid format');
            }
            $entityId = $recordParts[1];

            $shiftQuery = "SELECT emp_starttime, emp_endtime, emp_weakoff FROM vtiger_serviceengineer WHERE serviceengineerid = ?";
            $shiftResult = $adb->pquery($shiftQuery, [$entityId]);
            if (!$shiftResult || $adb->num_rows($shiftResult) === 0) {
                throw new Exception("Employee shift details not found");
            }

            $shiftRow = $adb->fetch_array($shiftResult);
            $empStartTime = $shiftRow['emp_starttime'];
            $empEndTime = $shiftRow['emp_endtime'];
            $empWeekOff = $shiftRow['emp_weakoff'];

            $query = "SELECT attendanceid, atten_signin, atten_signintime, atten_signoutdate, atten_signouttime, total_break_hours
                      FROM vtiger_attendance a
                      INNER JOIN vtiger_crmentity ce ON ce.crmid = a.attendanceid
                      WHERE ce.deleted = 0 AND a.serviceengineerid = ? AND a.atten_signin = ?
                      ORDER BY a.atten_signintime ASC";

            $result = $adb->pquery($query, [$entityId, $selected_date]);

            $attendanceDetails = [];
            while ($row = $adb->fetch_array($result)) {
                $shiftStartTimestamp = strtotime($selected_date . ' ' . $empStartTime);
                $shiftEndTimestamp = strtotime($selected_date . ' ' . $empEndTime);
                $signInTimestamp = strtotime($row['atten_signin'] . ' ' . $row['atten_signintime']);

                $signOutTimestamp = !empty($row['atten_signouttime'])
                    ? strtotime($row['atten_signoutdate'] . ' ' . $row['atten_signouttime'])
                    : (time() > ($shiftEndTimestamp + 600) ? $shiftEndTimestamp + 600 : null); // Auto sign out

                $breakDetails = $this->getBreakDetails($row['attendanceid'], $row['atten_signin']);

                $timeCalculations = $this->calculateWorkingTime(
                    $signInTimestamp, $signOutTimestamp,
                    $breakDetails, $shiftStartTimestamp, $shiftEndTimestamp
                );

                // Determine attendance status
                $dayOfWeek = date('w', strtotime($selected_date));
                $actualWorkMinutes = $timeCalculations['actual_work_minutes'];
                $status = 'P';
                if (empty($signInTimestamp)) {
                    $status = 'A';
                } elseif (strpos($empWeekOff, $dayOfWeek) !== false) {
                    $status = $actualWorkMinutes > 0 ? 'WO/P' : 'WO';
                }

                $attendanceDetails[] = [
                    'attendance_id' => $recordParts[0] . 'x' . $row['attendanceid'],
                    'sign_in_time' => date('h:i A', $signInTimestamp),
                    'sign_out_time' => $signOutTimestamp ? date('h:i A', $signOutTimestamp) : '',
                    'shift_start_time' => date('h:i A', $shiftStartTimestamp),
                    'shift_end_time' => date('h:i A', $shiftEndTimestamp),
                    'actual_worked_hours' => $this->formatDuration($actualWorkMinutes),
                    'shortage_hours' => $this->formatDurationWithNullCheck($timeCalculations['total_shortage_minutes']),
                    'overtime_hours' => $this->formatDurationWithNullCheck($timeCalculations['overtime_minutes']),
                    'break_details' => $breakDetails,
                    'total_break_duration' => $this->formatDurationWithNullCheck($row['total_break_hours']),
                    'shortage_details' => $timeCalculations['shortage_details'],
                    'overtime_details' => $timeCalculations['overtime_details'],
                    'attendance_status' => $status
                ];
            }

            $response->setResult([
                'statuscode' => empty($attendanceDetails) ? 2 : 0,
                'statusMessage' => empty($attendanceDetails) ? 'No attendance records found' : 'Success',
                'attendance_details' => $attendanceDetails,
                'shift_timings' => [
                    'start_time' => date('h:i A', strtotime($empStartTime)),
                    'end_time' => date('h:i A', strtotime($empEndTime))
                ]
            ]);
            $response->setApiSucessMessage('Attendance details fetched successfully');
            return $response;

        } catch (Exception $e) {
            $errorResponse = new Mobile_API_Response();
            $errorResponse->setResult([
                'statuscode' => 1,
                'statusMessage' => $e->getMessage(),
                'attendance_details' => []
            ]);
            return $errorResponse;
        }
    }

    private function getBreakDetails($attendanceId, $attendanceDate) {
        global $adb;
        $breaks = [];
        $query = "SELECT breakinoutid, break_in_time, break_out_time, break_duration, break_no
                  FROM vtiger_breakinout
                  INNER JOIN vtiger_crmentity ce ON ce.crmid = breakinoutid
                  WHERE ce.deleted = 0 AND attendanceid = ? AND break_date = ?
                  ORDER BY break_in_time ASC";

        $result = $adb->pquery($query, [$attendanceId, $attendanceDate]);

        while ($row = $adb->fetch_array($result)) {
            $breakInTimestamp = !empty($row['break_in_time']) ? strtotime($attendanceDate . ' ' . $row['break_in_time']) : null;
            $breakOutTimestamp = !empty($row['break_out_time']) ? strtotime($attendanceDate . ' ' . $row['break_out_time']) : null;

            $breaks[] = [
                'break_id' => '166x' . $row['breakinoutid'],
                'break_no' => $row['break_no'],
                'break_in_time' => $breakInTimestamp ? date('h:i A', $breakInTimestamp) : '',
                'break_out_time' => $breakOutTimestamp ? date('h:i A', $breakOutTimestamp) : '',
                'break_duration' => $row['break_duration'],
                'break_in_timestamp' => $breakInTimestamp,
                'break_out_timestamp' => $breakOutTimestamp
            ];
        }

        return $breaks;
    }

    private function calculateWorkingTime($signInTime, $signOutTime, $breakDetails, $shiftStartTime, $shiftEndTime) {
        $late = $earlyLeave = $totalBreak = $excessBreak = $shortage = $overtime = 0;
        $shortageDetails = [];
        $overtimeDetails = [];

        $expectedMinutes = (($shiftEndTime - $shiftStartTime) / 60) - $this->ALLOWED_LUNCH_DURATION;

        if ($signInTime > $shiftStartTime) {
            $late = floor(($signInTime - $shiftStartTime) / 60);
            $shortageDetails[] = "Late arrival: {$late} minutes";
        }

        if ($signOutTime) {
            if ($signOutTime < $shiftEndTime) {
                $earlyLeave = floor(($shiftEndTime - $signOutTime) / 60);
                $shortageDetails[] = "Early leave: {$earlyLeave} minutes";
            } elseif ($signOutTime > $shiftEndTime) {
                $overtime = floor(($signOutTime - $shiftEndTime) / 60);
                $overtimeDetails[] = "Extra work: {$overtime} minutes";
            }
        }

        foreach ($breakDetails as $break) {
            if (!empty($break['break_in_timestamp']) && !empty($break['break_out_timestamp'])) {
                $duration = floor(($break['break_out_timestamp'] - $break['break_in_timestamp']) / 60);
                $totalBreak += $duration;
            } elseif (!empty($break['break_in_timestamp']) && empty($break['break_out_timestamp']) && $signOutTime) {
                $duration = floor(($signOutTime - $break['break_in_timestamp']) / 60);
                $totalBreak += $duration;
                $shortageDetails[] = "No return after break #{$break['break_no']}: {$duration} minutes";
            }
        }

        if ($totalBreak > $this->ALLOWED_LUNCH_DURATION) {
            $excessBreak = $totalBreak - $this->ALLOWED_LUNCH_DURATION;
            $shortageDetails[] = "Excess break: {$excessBreak} minutes";
        }

        $shortage = $late + $earlyLeave + $excessBreak;

        if ($shortage > 0 && $overtime > 0) {
            if ($shortage === $overtime) {
                $shortage = $overtime = 0;
                $shortageDetails = ["Balanced shortage by overtime"];
                $overtimeDetails = ["Balanced overtime by shortage"];
            } elseif ($shortage > $overtime) {
                $shortage -= $overtime;
                $shortageDetails[] = "Partially compensated: {$overtime} minutes";
                $overtime = 0;
            } else {
                $overtime -= $shortage;
                $overtimeDetails[] = "Partially compensated: {$shortage} minutes";
                $shortage = 0;
            }
        }

        $workedMinutes = $signOutTime ? floor(($signOutTime - $signInTime) / 60) - $totalBreak : 0;

        return [
            'actual_work_minutes' => $workedMinutes,
            'total_break_duration' => $totalBreak,
            'total_shortage_minutes' => $shortage,
            'overtime_minutes' => $overtime,
            'shortage_details' => $shortageDetails,
            'overtime_details' => $overtimeDetails
        ];
    }

    private function formatDuration($minutes) {
        return sprintf('%02d:%02d', floor($minutes / 60), $minutes % 60);
    }

    private function formatDurationWithNullCheck($minutes) {
        return ($minutes == 0) ? null : $this->formatDuration($minutes);
    }

    private function getCurrentUserRole() {
        global $current_user;
        return $current_user->roleid;
    }

    private function isSupervisorRole($roleId) {
        return $roleId === 'H357'; // Supervisor Role
    }
}


?>