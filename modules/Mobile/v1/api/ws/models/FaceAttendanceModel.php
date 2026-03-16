<?php
class Mobile_WS_FaceAttendanceModel {
    public function processAttendance($employeeId, $employeeName, $type = 'IN') {
        global $adb;
        
        $currentDate = date('Y-m-d');
        $currentTime = date('H:i:s');
        $attenNo = 'ATT' . date('Ymd') . rand(1000, 9999);
        
        // Check existing attendance
        $result = $adb->pquery(
            "SELECT attendanceid, atten_signintime FROM vtiger_attendance 
             WHERE emp_name = ? AND atten_signin = ?", 
            array($employeeName, $currentDate)
        );
        
        if ($adb->num_rows($result) > 0) {
            // Sign out process
            $row = $adb->fetchByAssoc($result);
            $signInTime = $row['atten_signintime'];
            
            // Calculate worked hours
            $signIn = strtotime($signInTime);
            $signOut = strtotime($currentTime);
            $workedHours = sprintf(
                "%02d:%02d", 
                floor(($signOut - $signIn) / 3600),
                floor(($signOut - $signIn) % 3600 / 60)
            );
            
            $adb->pquery(
                "UPDATE vtiger_attendance 
                 SET atten_signoutdate = ?, atten_signouttime = ?, atten_workedhour = ? 
                 WHERE attendanceid = ?",
                array($currentDate, $currentTime, $workedHours, $row['attendanceid'])
            );
            
            return array(
                'success' => true,
                'message' => 'Sign out recorded successfully',
                'type' => 'OUT'
            );
        } else {
            // Sign in process
            $adb->pquery(
                "INSERT INTO vtiger_attendance 
                 (emp_name, atten_signin, atten_signintime, atten_no) 
                 VALUES (?, ?, ?, ?)",
                array($employeeName, $currentDate, $currentTime, $attenNo)
            );
            
            return array(
                'success' => true,
                'message' => 'Sign in recorded successfully',
                'type' => 'IN'
            );
        }
    }
}