<?php

class Attendance_Record_Model extends Vtiger_Record_Model {
    
    /**
     * Get service engineer details for this attendance record
     * @return array
     */
    private function getServiceEngineerDetails() {
        global $log;
        $employeeId = $this->get('serviceengineerid'); 
        $db = PearDatabase::getInstance();
        
        $query = "SELECT emp_starttime, emp_endtime, emp_weakoff FROM vtiger_serviceengineer WHERE serviceengineerid = ?";
        $result = $db->pquery($query, array($employeeId));
        
        if ($db->num_rows($result) > 0) {
            $row = $db->fetchByAssoc($result);
            $log->debug("Debug: Service Engineer Details - Start: " . $row['emp_starttime'] . ", End: " . $row['emp_endtime'] . ", Week Off: " . $row['emp_weakoff']);
            return $row;
        }
        
        // Default values if not found
        $log->debug("Debug: Using default shift timings");
        return array(
            'emp_starttime' => '10:00:00',
            'emp_endtime' => '19:00:00',
            'emp_weakoff' => 'Sunday'
        );
    }
    
    /**
     * Calculate total break hours for an attendance record
     * @return string formatted time (HH:MM:SS)
     */
    public function calculateTotalBreakHours() {
        global $log;
        $attendanceId = $this->getId();
        $db = PearDatabase::getInstance();
        
        $log->debug("Debug: Calculating break hours for attendance ID: " . $attendanceId);
        
        // Only count completed breaks (both break_in_time and break_out_time present)
        $query = "SELECT break_in_time, break_out_time, break_date FROM vtiger_breakinout 
                  WHERE attendanceid = ? 
                  AND break_in_time IS NOT NULL 
                  AND break_out_time IS NOT NULL
                  AND break_in_time != ''
                  AND break_out_time != ''
                  ORDER BY break_date, break_out_time";
        
        $result = $db->pquery($query, array($attendanceId));
        $totalBreakSeconds = 0;
        
        $log->debug("Debug: Found " . $db->num_rows($result) . " completed break records");
        
        while ($row = $db->fetchByAssoc($result)) {
            $log->debug("Debug: Processing break - In: " . $row['break_in_time'] . ", Out: " . $row['break_out_time'] . ", Date: " . $row['break_date']);
            
            $breakDate = $row['break_date'] ? $row['break_date'] : date('Y-m-d');
            $breakOutTime = strtotime($breakDate . ' ' . $row['break_out_time']);
            $breakInTime = strtotime($breakDate . ' ' . $row['break_in_time']);
            
            $log->debug("Debug: Parsed timestamps - Out: " . $breakOutTime . " (" . date('Y-m-d H:i:s', $breakOutTime) . ")");
            $log->debug("Debug: Parsed timestamps - In: " . $breakInTime . " (" . date('Y-m-d H:i:s', $breakInTime) . ")");
            
            // Calculate break duration (break_in_time - break_out_time)
            // break_out_time is when break starts, break_in_time is when break ends
            if ($breakInTime > $breakOutTime) {
                $breakDuration = $breakInTime - $breakOutTime;
                $totalBreakSeconds += $breakDuration;
                $log->debug("Valid break: " . date('H:i:s', $breakOutTime) . " - " . date('H:i:s', $breakInTime) . " = " . $this->formatSecondsToTime($breakDuration));
            } else {
                $log->debug("Invalid break detected: break_in_time is not after break_out_time");
            }
        }
        
        $log->debug("Debug: Total break seconds: " . $totalBreakSeconds);
        $formattedTime = $this->formatSecondsToTime($totalBreakSeconds);
        $log->debug("Debug: Formatted break time: " . $formattedTime);
        
        return $formattedTime;
    }
    
    /**
     * Calculate total worked hours based on business logic cases
     * @return string formatted time (HH:MM:SS)
     */
    public function calculateTotalWorkedHours() {
        global $log;
        $signInTime = $this->get('atten_signintime');
        $signOutTime = $this->get('atten_signouttime');
        $signInDate = $this->get('atten_signin');
        $signOutDate = $this->get('atten_signoutdate');
        
        $log->debug("Debug: Sign in - Date: " . $signInDate . ", Time: " . $signInTime);
        $log->debug("Debug: Sign out - Date: " . $signOutDate . ", Time: " . $signOutTime);
        
        // Get service engineer details for dynamic shift timings
        $engineerDetails = $this->getServiceEngineerDetails();
        
        // Get break records for this attendance
        $breakRecords = $this->getBreakRecords();
        $hasBreakOut = false;
        $hasBreakIn = false;
        $lastBreakOut = null;
        $lastBreakIn = null;
        $hasIncompleteBreak = false;
        $incompleteBreakOutTime = null;
        
        foreach ($breakRecords as $break) {
            if (!empty($break['break_out_time'])) {
                $hasBreakOut = true;
                $lastBreakOut = $break['break_out_time'];
                
                // Check if this break out has no corresponding break in (incomplete break)
                if (empty($break['break_in_time'])) {
                    $hasIncompleteBreak = true;
                    $incompleteBreakOutTime = $break['break_out_time'];
                }
            }
            if (!empty($break['break_in_time'])) {
                $hasBreakIn = true;
                $lastBreakIn = $break['break_in_time'];
            }
        }
        
        $log->debug("Debug: Has break out: " . ($hasBreakOut ? 'Yes' : 'No'));
        $log->debug("Debug: Has break in: " . ($hasBreakIn ? 'Yes' : 'No'));
        $log->debug("Debug: Has incomplete break: " . ($hasIncompleteBreak ? 'Yes' : 'No'));
        $log->debug("Debug: Last break out: " . $lastBreakOut);
        $log->debug("Debug: Last break in: " . $lastBreakIn);
        $log->debug("Debug: Incomplete break out time: " . $incompleteBreakOutTime);
        
        // Case 1: If sign in done missed break out and break in then total hour will be count 0
        if (!empty($signInTime) && !$hasBreakOut && !$hasBreakIn) {
            $log->debug("Debug: Case 1 - Sign in done, no breaks");
            return '00:00:00';
        }
        
        // Case 4 (Special): If user goes for lunch and doesn't come back - break out time becomes sign out time
        if (!empty($signInTime) && $hasIncompleteBreak && empty($signOutTime)) {
            $log->debug("Debug: Case 4 Special - User went for break and didn't return");
            $signInDateTime = strtotime($signInDate . ' ' . $signInTime);
            $effectiveSignOutDateTime = strtotime($signInDate . ' ' . $incompleteBreakOutTime);
            
            if ($signInDateTime < $effectiveSignOutDateTime) {
                // Calculate work time up to the incomplete break out time
                $workSeconds = $effectiveSignOutDateTime - $signInDateTime;
                
                // Subtract only completed break times (not the incomplete one)
                $totalBreakTime = $this->calculateTotalBreakHours();
                $totalBreakSeconds = $this->timeToSeconds($totalBreakTime);
                
                $totalSeconds = max(0, $workSeconds - $totalBreakSeconds);
                $log->debug("Debug: Case 4 Special result: " . $this->formatSecondsToTime($totalSeconds));
                return $this->formatSecondsToTime($totalSeconds);
            }
            return '00:00:00';
        }
        
        // Case 2: If sign in done break out done missed break in and sign out then total hour should be from sign to break out time
        if (!empty($signInTime) && $hasBreakOut && !$hasBreakIn && empty($signOutTime)) {
            $log->debug("Debug: Case 2 - Sign in to break out");
            $signInDateTime = strtotime($signInDate . ' ' . $signInTime);
            $breakOutDateTime = strtotime($signInDate . ' ' . $lastBreakOut);
            
            if ($signInDateTime < $breakOutDateTime) {
                $totalSeconds = $breakOutDateTime - $signInDateTime;
                $log->debug("Debug: Case 2 result: " . $this->formatSecondsToTime($totalSeconds));
                return $this->formatSecondsToTime($totalSeconds);
            }
            return '00:00:00';
        }
        
        // Case 3: If sign in, break out, break in done missed sign out then total hour should be from sign in to break in - total break hours
        if (!empty($signInTime) && $hasBreakOut && $hasBreakIn && empty($signOutTime)) {
            $log->debug("Debug: Case 3 - Sign in to last break in");
            $signInDateTime = strtotime($signInDate . ' ' . $signInTime);
            $breakInDateTime = strtotime($signInDate . ' ' . $lastBreakIn);
            
            if ($signInDateTime < $breakInDateTime) {
                $totalShiftSeconds = $breakInDateTime - $signInDateTime;
                
                // Subtract completed break hours
                $totalBreakTime = $this->calculateTotalBreakHours();
                $totalBreakSeconds = $this->timeToSeconds($totalBreakTime);
                
                $totalSeconds = max(0, $totalShiftSeconds - $totalBreakSeconds);
                $log->debug("Debug: Case 3 result: " . $this->formatSecondsToTime($totalSeconds));
                return $this->formatSecondsToTime($totalSeconds);
            }
            return '00:00:00';
        }
        
        // Case 4: Normal calculation with all times present
        if (!empty($signInTime) && !empty($signOutTime)) {
            $log->debug("Debug: Case 4 - Normal calculation with sign out");
            $signInDateTime = strtotime($signInDate . ' ' . $signInTime);
            $signOutDateTime = strtotime($signOutDate . ' ' . $signOutTime);
            
            if ($signOutDateTime <= $signInDateTime) {
                return '00:00:00';
            }
            
            $totalShiftSeconds = $signOutDateTime - $signInDateTime;
            $log->debug("Debug: Total shift seconds: " . $totalShiftSeconds . " (" . $this->formatSecondsToTime($totalShiftSeconds) . ")");
            
            // Subtract total break hours
            $totalBreakTime = $this->calculateTotalBreakHours();
            $totalBreakSeconds = $this->timeToSeconds($totalBreakTime);
            
            $log->debug("Debug: Total break seconds to subtract: " . $totalBreakSeconds . " (" . $totalBreakTime . ")");
            
            $actualWorkSeconds = max(0, $totalShiftSeconds - $totalBreakSeconds);
            $log->debug("Debug: Actual work seconds: " . $actualWorkSeconds . " (" . $this->formatSecondsToTime($actualWorkSeconds) . ")");
            
            return $this->formatSecondsToTime($actualWorkSeconds);
        }
        
        // Case 5: Auto sign out handled by cron job - this case should not occur in normal flow
        // If it does occur, we'll calculate based on current time as fallback
        if (!empty($signInTime) && empty($signOutTime)) {
            $log->debug("Debug: Case 5 - Missing sign out (should be handled by cron)");
            return '00:00:00'; // Return 0 as cron should handle this
        }
        
        return '00:00:00';
    }
    
    /**
     * Calculate shortage hours with balancing logic similar to API
     * @return string formatted time (HH:MM:SS)
     */
    public function calculateShortageHours() {
        global $log;
        $standardWorkHours = 9 * 3600; // 9 hours in seconds
        $standardLunchHours = 1 * 3600; // 1 hour standard lunch in seconds

        $signInTime = $this->get('atten_signintime');
        $signOutTime = $this->get('atten_signouttime');
        $signInDate = $this->get('atten_signin');
        $signOutDate = $this->get('atten_signoutdate');

        // Get service engineer details
        $engineerDetails = $this->getServiceEngineerDetails();

        // Handle fallback dates
        if (empty($signInDate)) {
            $signInDate = !empty($signOutDate) ? $signOutDate : date('Y-m-d');
        }
        if (empty($signOutDate)) {
            $signOutDate = $signInDate;
        }

        // Calculate actual worked time and break time
        $workedTime = $this->calculateTotalWorkedHours();
        $workedSeconds = $this->timeToSeconds($workedTime);

        $breakTime = $this->calculateTotalBreakHours();
        $breakSeconds = $this->timeToSeconds($breakTime);

        $log->debug("Debug: Worked seconds: " . $workedSeconds . " (" . $workedTime . ")");
        $log->debug("Debug: Break seconds: " . $breakSeconds . " (" . $breakTime . ")");

        // Step 1: If worked >= 9 hours, no shortage (balanced work logic)
        if ($workedSeconds >= $standardWorkHours) {
            $log->debug("Debug: Balanced work hours met (" . $workedTime . "), no shortage.");
            return '00:00:00';
        }

        $shortageSeconds = 0;
        $overtimeSeconds = 0;

        // Step 2: Calculate individual shortage components
        $lateSeconds = 0;
        $earlyLeaveSeconds = 0;
        $excessBreakSeconds = 0;

        // Late arrival shortage
        if (!empty($signInTime)) {
            $standardSignInTime = strtotime($signInDate . ' ' . $engineerDetails['emp_starttime']);
            $actualSignInTime = strtotime($signInDate . ' ' . $signInTime);
            if ($actualSignInTime > $standardSignInTime) {
                $lateSeconds = $actualSignInTime - $standardSignInTime;
                $log->debug("Debug: Late arrival: " . $this->formatSecondsToTime($lateSeconds));
            }
        }

        // Early leave shortage
        if (!empty($signOutTime)) {
            $standardSignOutTime = strtotime($signOutDate . ' ' . $engineerDetails['emp_endtime']);
            $actualSignOutTime = strtotime($signOutDate . ' ' . $signOutTime);
            if ($actualSignOutTime < $standardSignOutTime) {
                $earlyLeaveSeconds = $standardSignOutTime - $actualSignOutTime;
                $log->debug("Debug: Early leave: " . $this->formatSecondsToTime($earlyLeaveSeconds));
            } elseif ($actualSignOutTime > $standardSignOutTime) {
                $overtimeSeconds = $actualSignOutTime - $standardSignOutTime;
                $log->debug("Debug: Overtime: " . $this->formatSecondsToTime($overtimeSeconds));
            }
        }

        // Excess break shortage
        if ($breakSeconds > $standardLunchHours) {
            $excessBreakSeconds = $breakSeconds - $standardLunchHours;
            $log->debug("Debug: Excess break: " . $this->formatSecondsToTime($excessBreakSeconds));
        }

        // Calculate total shortage before balancing
        $totalShortageSeconds = $lateSeconds + $earlyLeaveSeconds + $excessBreakSeconds;
        $log->debug("Debug: Total shortage before balancing: " . $this->formatSecondsToTime($totalShortageSeconds));

        // Step 3: Balance shortage with overtime (API logic)
        if ($totalShortageSeconds > 0 && $overtimeSeconds > 0) {
            if ($totalShortageSeconds == $overtimeSeconds) {
                // Perfect balance
                $totalShortageSeconds = 0;
                $log->debug("Debug: Perfect balance - shortage and overtime cancelled out");
            } elseif ($totalShortageSeconds > $overtimeSeconds) {
                // Partial compensation
                $totalShortageSeconds -= $overtimeSeconds;
                $log->debug("Debug: Partial compensation - shortage reduced by overtime: " . $this->formatSecondsToTime($overtimeSeconds));
            } else {
                // Shortage fully compensated
                $totalShortageSeconds = 0;
                $log->debug("Debug: Shortage fully compensated by overtime");
            }
        }

        $log->debug("Debug: Final shortage after balancing: " . $this->formatSecondsToTime($totalShortageSeconds));
        return $this->formatSecondsToTime($totalShortageSeconds);
    }

    // public function calculateAttendanceStatus() {
    //     global $log;
    //     $signInTime = $this->get('atten_signintime');
    //     $signOutTime = $this->get('atten_signouttime');
    //     $totalWorkedTime = $this->calculateTotalWorkedHours();
    //     $totalWorkedSeconds = $this->timeToSeconds($totalWorkedTime);
        
    //     $log->debug("Debug: Calculating attendance status");
    //     $log->debug("- Sign in time: " . $signInTime);
    //     $log->debug("- Sign out time: " . $signOutTime);
    //     $log->debug("- Total worked hours: " . $totalWorkedTime);
    //     $log->debug("- Total worked seconds: " . $totalWorkedSeconds);
        
    //     $engineerDetails = $this->getServiceEngineerDetails();
    //     $weekOffDay = $engineerDetails['emp_weakoff'];
    //     $log->debug("week off " . $weekOffDay);
        
    //     // Case 4: If sign in is marked on week off days then attendance status should be WO/P
    //     if ($weekOffDay) {
    //         if (!empty($signInTime)) {
    //             $log->debug("Debug: Week off but present");
    //             return 'WO/P'; // Week off but present
    //         }
    //         $log->debug("Debug: Week off");
    //         return 'WO'; // Week off
    //     }
        
    //     // Case 1: If there is no sign in time marking considered as A - Absent
    //     if (empty($signInTime)) {
    //         $log->debug("Debug: No sign in - Absent");
    //         return 'A'; // Absent
    //     }
        
    //     // Case 5: If user is signed in but no marking of break out, break in and sign out then attendance status should be A - Absent
    //     $breakRecords = $this->getBreakRecords();
    //     $hasBreakOut = false;
    //     $hasBreakIn = false;
        
    //     foreach ($breakRecords as $break) {
    //         if (!empty($break['break_out_time'])) {
    //             $hasBreakOut = true;
    //         }
    //         if (!empty($break['break_in_time'])) {
    //             $hasBreakIn = true;
    //         }
    //     }
        
    //     if (!empty($signInTime) && !$hasBreakOut && !$hasBreakIn && empty($signOutTime)) {
    //         $log->debug("Debug: Signed in but no other markings - Absent");
    //         return 'A'; // Absent
    //     }
        
    //     // Case 2: If worked hours is less than 4 hours then attendance status should be PA - Partial Attendance
    //     if ($totalWorkedSeconds < (4 * 3600)) {
    //         $log->debug("Debug: Less than 4 hours worked - Partial Attendance");
    //         return 'PA'; // Partial Attendance
    //     }
        
    //     // Case 7: FIXED - If worked hours is equal to 4 hours then attendance status should be HD - Half Day
    //     if ($totalWorkedSeconds == (4 * 3600)) {
    //         $log->debug("Debug: Exactly 4 hours worked - Half Day");
    //         return 'HD'; // Half day
    //     }
        
    //     // Case 3: If worked hours is greater than 4 hours then attendance status should be P - Present
    //     if ($totalWorkedSeconds > (4 * 3600)) {
    //         $log->debug("Debug: More than 4 hours worked - Present");
    //         return 'P'; // Present
    //     }
        
    //     // Default case 6: Once signed in, status will be P - Present
    //     $log->debug("Debug: Default - Present");
    //     return 'P'; // Present
    // }
    
    public function calculateAttendanceStatus() {
        global $log;
        $signInTime = $this->get('atten_signintime');
        $signOutTime = $this->get('atten_signouttime');
        $totalWorkedTime = $this->calculateTotalWorkedHours();
        $totalWorkedSeconds = $this->timeToSeconds($totalWorkedTime);
        
        $log->debug("Debug: Calculating attendance status");
        $log->debug("- Sign in time: " . $signInTime);
        $log->debug("- Sign out time: " . $signOutTime);
        $log->debug("- Total worked hours: " . $totalWorkedTime);
        $log->debug("- Total worked seconds: " . $totalWorkedSeconds);
        
        // Check if the attendance date is a week off day
        $isWeekOff = $this->isWeekOffDay();
        $log->debug("- Is week off day: " . ($isWeekOff ? 'Yes' : 'No'));
        
        // Case 4: If sign in is marked on week off days then attendance status should be WO/P
        if ($isWeekOff) {
            if (!empty($signInTime)) {
                $log->debug("Debug: Week off but present");
                return 'WO/P'; // Week off but present
            }
            $log->debug("Debug: Week off");
            return 'WO'; // Week off
        }
        
        // Case 1: If there is no sign in time marking considered as A - Absent
        if (empty($signInTime)) {
            $log->debug("Debug: No sign in - Absent");
            return 'A'; // Absent
        }
        
        // Case 5: If user is signed in but no marking of break out, break in and sign out then attendance status should be A - Absent
        $breakRecords = $this->getBreakRecords();
        $hasBreakOut = false;
        $hasBreakIn = false;
        
        foreach ($breakRecords as $break) {
            if (!empty($break['break_out_time'])) {
                $hasBreakOut = true;
            }
            if (!empty($break['break_in_time'])) {
                $hasBreakIn = true;
            }
        }
        
        if (!empty($signInTime) && !$hasBreakOut && !$hasBreakIn && empty($signOutTime)) {
            $log->debug("Debug: Signed in but no other markings - Absent");
            return 'A'; // Absent
        }
        
        // Case 2: If worked hours is less than 4 hours then attendance status should be PA - Partial Attendance
        if ($totalWorkedSeconds < (4 * 3600)) {
            $log->debug("Debug: Less than 4 hours worked - Partial Attendance");
            return 'PA'; // Partial Attendance
        }
        
        // Case 7: FIXED - If worked hours is equal to 4 hours then attendance status should be HD - Half Day
        if ($totalWorkedSeconds == (4 * 3600)) {
            $log->debug("Debug: Exactly 4 hours worked - Half Day");
            return 'HD'; // Half day
        }
        
        // Case 3: If worked hours is greater than 4 hours then attendance status should be P - Present
        if ($totalWorkedSeconds > (4 * 3600)) {
            $log->debug("Debug: More than 4 hours worked - Present");
            return 'P'; // Present
        }
        
        // Default case 6: Once signed in, status will be P - Present
        $log->debug("Debug: Default - Present");
        return 'P'; // Present
    }
    /**
     * Get break records for this attendance
     * @return array
     */
    private function getBreakRecords() {
        $attendanceId = $this->getId();
        $db = PearDatabase::getInstance();
        
        $query = "SELECT break_in_time, break_out_time, break_date FROM vtiger_breakinout 
                  WHERE attendanceid = ? ORDER BY break_date, break_out_time";
        
        $result = $db->pquery($query, array($attendanceId));
        $breakRecords = array();
        
        while ($row = $db->fetchByAssoc($result)) {
            $breakRecords[] = $row;
        }
        
        return $breakRecords;
    }
    
    /**
     * Check if the attendance date is a week off day based on service engineer settings
     * @return boolean
     */
    private function isWeekOffDay() {
        $attendanceDate = $this->get('atten_signin');
        $dayOfWeek = date('l', strtotime($attendanceDate)); // Get day name (e.g., "Sunday")
        
        // Get service engineer details
        $engineerDetails = $this->getServiceEngineerDetails();
        $weekOffDay = $engineerDetails['emp_weakoff'];
        
        // Handle empty or null week off settings
        if (empty($weekOffDay)) {
            return false;
        }
        
        // Split by delimiter to handle multiple week off days
        $weekOffDays = explode('|##|', $weekOffDay);
        
        // Check if current day matches any of the week off days
        foreach ($weekOffDays as $weekOffDayItem) {
            $weekOffDayItem = trim($weekOffDayItem); // Remove any extra spaces
            if (strtolower($dayOfWeek) == strtolower($weekOffDayItem)) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Convert time string to seconds
     * @param string $time (HH:MM:SS format)
     * @return int seconds
     */
    private function timeToSeconds($time) {
        if (empty($time)) return 0;
        
        $parts = explode(':', $time);
        $hours = isset($parts[0]) ? (int)$parts[0] : 0;
        $minutes = isset($parts[1]) ? (int)$parts[1] : 0;
        $seconds = isset($parts[2]) ? (int)$parts[2] : 0;
        
        return ($hours * 3600) + ($minutes * 60) + $seconds;
    }
    
    /**
     * Format seconds to time string
     * @param int $seconds
     * @return string (HH:MM:SS format)
     */
    private function formatSecondsToTime($seconds) {
        if ($seconds < 0) {
            $seconds = 0;
        }
        
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $remainingSeconds = $seconds % 60;
        
        return sprintf('%02d:%02d:%02d', $hours, $minutes, $remainingSeconds);
    }
    
    /**
     * Override save method to auto-calculate hours
     */
    public function save() {
        // Calculate and set the calculated fields before saving
        $this->set('total_break_hours', $this->calculateTotalBreakHours());
        $this->set('total_worked_hours', $this->calculateTotalWorkedHours());
        $this->set('shortage_hours', $this->calculateShortageHours());
        $this->set('attendance_status', $this->calculateAttendanceStatus());
        
        return parent::save();
    }
}


?>