<?php
include_once 'include/Webservices/Retrieve.php';

class Mobile_WS_FetchAttendanceDetails extends Mobile_WS_Controller {
    
    private $ALLOWED_LUNCH_DURATION = 60; // in minutes

    public function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        global $adb;
        
        try {
            $recordid = $request->get('recordid');
            $selected_date = $request->get('selected_date') ?: date('Y-m-d');
            $current_user_role = $this->getCurrentUserRole();

            // Check if user is supervisor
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

            // First fetch employee shift timings
            $shiftQuery = "SELECT 
                            emp_starttime,
                            emp_endtime
                          FROM vtiger_serviceengineer
                          WHERE serviceengineerid = ?";

            $shiftResult = $adb->pquery($shiftQuery, [$entityId]);
            if (!$shiftResult || $adb->num_rows($shiftResult) === 0) {
                throw new Exception("Employee shift details not found");
            }

            $shiftRow = $adb->fetch_array($shiftResult);
            $empStartTime = $shiftRow['emp_starttime'];
            $empEndTime = $shiftRow['emp_endtime'];

            // Fetch attendance records
            $query = "SELECT 
                        a.attendanceid,
                        a.atten_signin,
                        a.atten_signintime,
                        a.atten_breakintime,
                        a.atten_breakouttime,
                        a.atten_signoutdate,
                        a.atten_signouttime,
                        a.atten_workedhour
                    FROM vtiger_attendance a
                    INNER JOIN vtiger_crmentity ce ON ce.crmid = a.attendanceid
                    WHERE 
                        ce.deleted = 0 AND 
                        a.serviceengineerid = ? AND 
                        a.atten_signin = ?
                    ORDER BY a.atten_signintime ASC";

            $result = $adb->pquery($query, [$entityId, $selected_date]);

            if (!$result) {
                throw new Exception("Database query failed");
            }

            $attendanceDetails = [];
            while ($row = $adb->fetch_array($result)) {
                // Convert times to timestamps for calculations
                $shiftStartTimestamp = strtotime($selected_date . ' ' . $empStartTime);
                $shiftEndTimestamp = strtotime($selected_date . ' ' . $empEndTime);
                
                $signInTimestamp = strtotime($row['atten_signin'] . ' ' . $row['atten_signintime']);
                $breakInTimestamp = !empty($row['atten_breakintime']) ? 
                    strtotime($row['atten_signin'] . ' ' . $row['atten_breakintime']) : null;
                $breakOutTimestamp = !empty($row['atten_breakouttime']) ? 
                    strtotime($row['atten_signin'] . ' ' . $row['atten_breakouttime']) : null;
                
                $signOutTimestamp = !empty($row['atten_signouttime']) ? 
                    strtotime($row['atten_signoutdate'] . ' ' . $row['atten_signouttime']) : null;
    
                // Calculate times and shortages
                $timeCalculations = $this->calculateWorkingTime(
                    $signInTimestamp,
                    $signOutTimestamp,
                    $breakInTimestamp,
                    $breakOutTimestamp,
                    $shiftStartTimestamp,
                    $shiftEndTimestamp
                );
    
                $attendanceDetails[] = [
                    'attendance_id' => $recordParts[0] . 'x' . $row['attendanceid'],
                    'sign_in_time' => date('h:i A', $signInTimestamp),
                    'sign_out_time' => $signOutTimestamp ? date('h:i A', $signOutTimestamp) : '',
                    'break_in_time' => $breakInTimestamp ? date('h:i A', $breakInTimestamp) : '',
                    'break_out_time' => $breakOutTimestamp ? date('h:i A', $breakOutTimestamp) : '',
                    'shift_start_time' => date('h:i A', $shiftStartTimestamp),
                    'shift_end_time' => date('h:i A', $shiftEndTimestamp),
                    'actual_worked_hours' => $this->formatDuration($timeCalculations['actual_work_minutes']),
                    'shortage_hours' => $this->formatDuration($timeCalculations['total_shortage_minutes']),
                    'overtime_hours' => $this->formatDuration($timeCalculations['overtime_minutes']),
                    'break_duration' => $this->formatDuration($timeCalculations['break_duration']),
                    'shortage_details' => $timeCalculations['shortage_details'],
                    'overtime_details' => $timeCalculations['overtime_details']
                ];
            }

            // Prepare response
            if (empty($attendanceDetails)) {
                $response->setResult([
                    'statuscode' => 2,
                    'statusMessage' => 'No attendance records found for selected date',
                    'attendance_details' => [],
                    'shift_timings' => [
                        'start_time' => date('h:i A', strtotime($empStartTime)),
                        'end_time' => date('h:i A', strtotime($empEndTime))
                    ]
                ]);
            } else {
                $response->setResult([
                    'statuscode' => 0,
                    'statusMessage' => 'Success',
                    'attendance_details' => $attendanceDetails,
                    'shift_timings' => [
                        'start_time' => date('h:i A', strtotime($empStartTime)),
                        'end_time' => date('h:i A', strtotime($empEndTime))
                    ]
                ]);
            }
            $response->setApiSucessMessage('Attendance Detail for this employee fetched Successfully');
            return $response;

        } catch (Exception $e) {
            error_log("FetchServiceEngineerAttendance Error: " . $e->getMessage());
            
            $errorResponse = new Mobile_API_Response();
            $errorResponse->setResult([
                'statuscode' => 1,
                'statusMessage' => $e->getMessage(),
                'attendance_details' => []
            ]);
            return $errorResponse;
        }
    }

    private function calculateWorkingTime($signInTime, $signOutTime, $breakInTime, $breakOutTime, $shiftStartTime, $shiftEndTime) {
        $lateMinutes = 0;
        $earlyLeaveMinutes = 0;
        $breakDuration = 0;
        $excessBreakMinutes = 0;
        $totalShortageMinutes = 0;
        $overtimeMinutes = 0;
        $shortageDetails = [];
        $overtimeDetails = [];
        
        // Expected work duration in minutes (excluding lunch break)
        $expectedWorkMinutes = (($shiftEndTime - $shiftStartTime) / 60) - $this->ALLOWED_LUNCH_DURATION;

        // Calculate late arrival
        if ($signInTime > $shiftStartTime) {
            $lateMinutes = floor(($signInTime - $shiftStartTime) / 60);
            if ($lateMinutes > 0) {
                $shortageDetails[] = "Late arrival: {$lateMinutes} minutes";
                $totalShortageMinutes += $lateMinutes;
            }
        }

        // Calculate early departure or overtime
        if ($signOutTime) {
            if ($signOutTime < $shiftEndTime) {
                $earlyLeaveMinutes = floor(($shiftEndTime - $signOutTime) / 60);
                if ($earlyLeaveMinutes > 0) {
                    $shortageDetails[] = "Early departure: {$earlyLeaveMinutes} minutes";
                    $totalShortageMinutes += $earlyLeaveMinutes;
                }
            } else if ($signOutTime > $shiftEndTime) {
                // Calculate overtime
                $overtimeMinutes = floor(($signOutTime - $shiftEndTime) / 60);
                if ($overtimeMinutes > 0) {
                    $overtimeDetails[] = "Worked extra: {$overtimeMinutes} minutes beyond shift";
                }
            }
        }

        // Calculate break duration
        if ($breakInTime && $breakOutTime) {
            $breakDuration = floor(($breakOutTime - $breakInTime) / 60);
            if ($breakDuration > $this->ALLOWED_LUNCH_DURATION) {
                $excessBreakMinutes = $breakDuration - $this->ALLOWED_LUNCH_DURATION;
                $shortageDetails[] = "Extended break: {$excessBreakMinutes} minutes";
                $totalShortageMinutes += $excessBreakMinutes;
            }
        } elseif ($breakInTime && !$breakOutTime && $signOutTime) {
            // If no break out time is recorded, consider until sign out as break
            $breakDuration = floor(($signOutTime - $breakInTime) / 60);
            $totalShortageMinutes += $breakDuration;
            $shortageDetails[] = "No return after break: {$breakDuration} minutes";
        }

        // Calculate actual work minutes
        $totalMinutes = $signOutTime ? floor(($signOutTime - $signInTime) / 60) : 0;
        $actualWorkMinutes = $totalMinutes - min($breakDuration, $this->ALLOWED_LUNCH_DURATION);

        return [
            'actual_work_minutes' => $actualWorkMinutes,
            'break_duration' => $breakDuration,
            'total_shortage_minutes' => $totalShortageMinutes,
            'overtime_minutes' => $overtimeMinutes,
            'shortage_details' => $shortageDetails,
            'overtime_details' => $overtimeDetails
        ];
    }

    private function formatDuration($minutes) {
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        return sprintf('%02d:%02d', $hours, $remainingMinutes);
    }

    private function getCurrentUserRole() {
        global $current_user;
        return $current_user->roleid;
    }

    private function isSupervisorRole($roleId) {
        $supervisorRoleId = 'H357'; 
        return $roleId === $supervisorRoleId;
    }
}
?>