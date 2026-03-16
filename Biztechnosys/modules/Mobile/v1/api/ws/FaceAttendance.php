<?php

// class Mobile_WS_FaceAttendance extends Mobile_WS_Controller {

//     private const MIDDLEWARE_ENDPOINT = 'http://216.48.190.195:5001';
//     private const CONNECTION_TIMEOUT = 30;
//     private const REQUEST_TIMEOUT = 60;

//     function process(Mobile_API_Request $request) {
//         global $adb, $site_URL;

//         try {
//             $response = new Mobile_API_Response();
//             $current_user = $this->getActiveUser();

//             if (!$current_user) {
//                 throw new Exception('Invalid user credentials', 401);
//             }

//             $capturedImage = $_FILES['captured_image'] ?? null;
//             if (!$capturedImage || !isset($capturedImage['tmp_name'])) {
//                 throw new Exception('No image captured');
//             }
            
//             $capturedVideo = $_FILES['captured_video'] ?? null;
//             if (!$capturedVideo || !isset($capturedVideo['tmp_name'])) {
//                 throw new Exception('No video captured');
//             }

//             $capturedImageUrl = $site_URL . $this->uploadImage($capturedImage);
//             $capturedVideoUrl = $site_URL . $this->uploadImage($capturedVideo);

//             try {
//                 $matchResult = $this->verifyFaceMatch($capturedVideoUrl, $capturedImageUrl);
                
//                 if ($matchResult['marked']) {
//                     // Extract employee ID from middleware response
//                     $employeeId = $this->extractEmployeeIdFromResponse($matchResult['response']);
                    
//                     if (!empty($employeeId)) {
//                         // Fetch employee details
//                         $employeeDetails = $this->getEmployeeDetails($employeeId);
                        
//                         // Fetch employee attendance details
//                         $attendanceDetails = $this->getEmployeeAttendance($employeeDetails['serviceengineerid']) ;
                        
//                         $response->setResult([
//                             'success' => true,
//                             'message' => 'Attendance Marked',
//                             'employee' => $employeeDetails,
//                             'attendance' => $attendanceDetails 
//                         ]);
//                     } else {
//                         $response->setResult([
//                             'success' => true,
//                             'message' => 'Attendance Marked',
//                             'note' => 'Employee ID could not be extracted from response'
//                         ]);
//                     }
//                 } else {
//                     // Handle specific error messages
//                     $errorMessage = $matchResult['error'] ?? 'Face recognition failed';
//                     if (strpos($errorMessage, '500') !== false || strpos($errorMessage, 'No face recognised') !== false) {
//                         $response->setError(412, 'No face recognised in the image');
//                     } else {
//                         $response->setError(412, $errorMessage);
//                     }
//                 }
//             } catch (Exception $e) {
//                 if ($e->getCode() == 500 || strpos($e->getMessage(), '500') !== false) {
//                     $response->setError(412, 'No face recognised in the image');
//                 } else {
//                     throw $e;
//                 }
//             }

//         } catch (Exception $e) {
//             $response->setError($e->getCode() ?: 500, $e->getMessage());
//         }
//         $response->setApiSucessMessage('Face recognised Successfully');
//         return $response;
//     }

//     private function verifyFaceMatch($capturedVideoUrl, $capturedImageUrl) {
//         if (!filter_var($capturedVideoUrl, FILTER_VALIDATE_URL)) {
//             throw new Exception('Invalid registered image URL: ' . $capturedVideoUrl);
//         }
        
//         if (!filter_var($capturedImageUrl, FILTER_VALIDATE_URL)) {
//             throw new Exception('Invalid captured image URL: ' . $capturedImageUrl);
//         }
        
//         $url = "http://216.48.190.195:5001/mark?url2=".$capturedImageUrl.'&video='.$capturedVideoUrl;
//         // print_r($url);exit;

//         try {
//             $curl = curl_init();
            
//             curl_setopt_array($curl, array(
//                 CURLOPT_URL => $url,
//                 CURLOPT_TIMEOUT => 0,
//                 CURLOPT_RETURNTRANSFER => true,
//                 CURLOPT_FOLLOWLOCATION => true,
//                 CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//                 CURLOPT_CUSTOMREQUEST => 'GET',
//             ));

//             $response = curl_exec($curl);
//             // var_dump($response);die;
//             $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
//             $curlError = curl_errno($curl);
//             $curlErrorMessage = curl_error($curl);

//             curl_close($curl);

//             if ($curlError) {
//                 throw new Exception("Connection failed: $curlErrorMessage", 500);
//             }

//             if ($httpCode === 500) {
//                 return ['marked' => false, 'error' => 'No face recognised in the image'];
//             }

//             if ($httpCode !== 200) {
//                 throw new Exception("HTTP Error: Received status code $httpCode", $httpCode);
//             }

//             if (stripos($response, "Marked") !== false) {
//                 return ['marked' => true, 'response' => $response];
//             }
            
//             return ['marked' => false, 'error' => 'Attendance Marking failed: ' . $response];
            
//         } catch (Exception $e) {
//             return $this->verifyFaceMatchCurl($capturedVideoUrl, $capturedImageUrl);
//         }
//     }

//     private function verifyFaceMatchCurl($capturedVideoUrl, $capturedImageUrl) {
//         $encodedUrl1 = urlencode($capturedVideoUrl);
//         $encodedUrl2 = urlencode($capturedImageUrl);
        
//         $url = sprintf('%s/?url2=%s&video=%s', 
//             self::MIDDLEWARE_ENDPOINT,
//             $encodedUrl1,
//             $encodedUrl2
//         );
        
//         $curl = curl_init();
        
//         curl_setopt_array($curl, [
//             CURLOPT_URL => $url,
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_FOLLOWLOCATION => true,
//             CURLOPT_MAXREDIRS => 5,
//             CURLOPT_TIMEOUT => self::REQUEST_TIMEOUT,
//             CURLOPT_CONNECTTIMEOUT => self::CONNECTION_TIMEOUT,
//             CURLOPT_SSL_VERIFYPEER => false,
//             CURLOPT_SSL_VERIFYHOST => false,
//             CURLOPT_HTTPHEADER => [
//                 'Accept: */*',
//                 'User-Agent: curl',
//                 'Connection: keep-alive'
//             ]
//         ]);
        
//         $response = curl_exec($curl);
//         $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
//         $curlError = curl_errno($curl);
//         $curlErrorMessage = curl_error($curl);
        
//         curl_close($curl);
        
//         if ($curlError) {
//             throw new Exception(sprintf(
//                 "Connection failed (Error #%d): %s", 
//                 $curlError,
//                 $curlErrorMessage
//             ), 500);
//         }

//         if ($httpCode === 500) {
//             return ['marked' => false, 'error' => 'No face recognised in the image'];
//         }

//         if ($httpCode !== 200) {
//             throw new Exception(sprintf(
//                 "HTTP Error: Received status code %d\nResponse: %s",
//                 $httpCode,
//                 $response
//             ), $httpCode);
//         }
        
//         if (stripos($response, "marked") !== false) {
//             return ['marked' => true, 'response' => $response];
//         }
        
//         return ['marked' => false, 'error' => 'Face recognition failed: ' . $response];
//     }

//     private function extractEmployeeIdFromResponse($response) {

//         if (preg_match('/Employee ID: ([A-Za-z0-9]+)/', $response, $matches)) {
//             return $matches[1]; 
//         }
//         return null;
//     }

//     private function getEmployeeDetails($employeeId) {
//         global $adb;
        
//         $query = "SELECT * FROM vtiger_serviceengineer 
//                  WHERE badge_no = ?";
//         $result = $adb->pquery($query, array($employeeId));
        
//         if ($adb->num_rows($result) == 0) {
//             throw new Exception('Employee not found with ID: ' . $employeeId);
//         }
        
//         // Fetch employee data
//         $employee = array();
//         $employee['serviceengineerid'] = '36x'.$adb->query_result($result, 0, 'serviceengineerid');
//         $employee['name'] = $adb->query_result($result, 0, 'service_engineer_name');
//         $employee['email'] = $adb->query_result($result, 0, 'email');
//         $employee['phone'] = $adb->query_result($result, 0, 'phone');
//         $employee['role'] = $adb->query_result($result, 0, 'sub_service_manager_role');
//         $employee['badge_no'] = $adb->query_result($result, 0, 'badge_no');
        
//         return $employee;
//     }
    

//     private function getEmployeeAttendance($serviceEngineerCrmId) {
//         global $adb;
        
//         // Extract the numeric ID from the CRM ID format (e.g., '36x123' -> 123)
//         $serviceEngineerId = intval(str_replace('36x', '', $serviceEngineerCrmId));
        
//         // Query to get the attendance records for the employee
//         $query = "SELECT 
//                     attendanceid, 
//                     DATE_FORMAT(atten_signin, '%Y-%m-%d') as signin_date,
//                     atten_signintime, 
//                     atten_breakintime, 
//                     atten_breakouttime, 
//                     DATE_FORMAT(atten_signoutdate, '%Y-%m-%d') as signout_date, 
//                     atten_signouttime, 
//                     atten_workedhour, 
//                     atten_no
//                   FROM vtiger_attendance 
//                   WHERE serviceengineerid = ? 
//                   ORDER BY atten_signin DESC, atten_signintime DESC 
//                   LIMIT 10";
                  
//         $result = $adb->pquery($query, array($serviceEngineerId));
        
//         $attendanceRecords = array();
        
//         $numRows = $adb->num_rows($result);
//         for ($i = 0; $i < $numRows; $i++) {
//             $record = array();
//             $record['attendanceid'] = "72x".$adb->query_result($result, $i, 'attendanceid');
//             $record['signin_date'] = $adb->query_result($result, $i, 'signin_date');
//             $record['signin_time'] = $adb->query_result($result, $i, 'atten_signintime');
//             $record['breakin_time'] = $adb->query_result($result, $i, 'atten_breakintime');
//             $record['breakout_time'] = $adb->query_result($result, $i, 'atten_breakouttime');
//             $record['signout_date'] = $adb->query_result($result, $i, 'signout_date');
//             $record['signout_time'] = $adb->query_result($result, $i, 'atten_signouttime');
//             $record['worked_hours'] = $adb->query_result($result, $i, 'atten_workedhour');
            
//             // Calculate current status
//             $record['status'] = $this->calculateAttendanceStatus($record);
            
//             $attendanceRecords[] = $record;
//         }
        
//         return $attendanceRecords;
//     }
    
//     private function calculateAttendanceStatus($record) {
//         $currentDate = date('Y-m-d');
//         $currentTime = date('H:i:s');
        
//         // Check if the record is for today
//         if ($record['signin_date'] == $currentDate) {
//             // If signout time exists, the day is completed
//             if (!empty($record['signout_time']) && $record['signout_time'] != '00:00:00') {
//                 return 'Completed';
//             }
            
//             // Check if on break
//             if (!empty($record['breakin_time']) && $record['breakin_time'] != '00:00:00' && 
//                 (empty($record['breakout_time']) || $record['breakout_time'] == '00:00:00')) {
//                 return 'On Break';
//             }
            
//             // Otherwise, working
//             return 'Working';
//         } else {
//             // For past days
//             if (!empty($record['signout_time']) && $record['signout_time'] != '00:00:00') {
//                 return 'Completed';
//             } else {
//                 return 'Incomplete';
//             }
//         }
//     }
    
//     private function uploadImage($file) {
//         global $root_directory;
//         $baseDir = $root_directory.'storage/';
//         $subDir = date('Y/F/\w\e\e\kW/');
//         $uploadDir = $baseDir . $subDir;

//         if (!file_exists($uploadDir) && !mkdir($uploadDir, 0755, true)) {
//             throw new Exception('Failed to create upload directory: ' . $uploadDir);
//         }

//         $originalFileName = $file['name'];
//         $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);
//         $hashedFileName = md5(uniqid()) . '.' . $fileExtension;
//         $uploadPath = $uploadDir . $hashedFileName;

//         if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
//             throw new Exception('Failed to upload image');
//         }

//         $relativePath = 'storage/' . $subDir;
//         $publicUrl =  $relativePath . $hashedFileName;

//         return $publicUrl;
//     }

//     function requireLogin() {
//         return true;
//     }
// }

/* latest working */
// class Mobile_WS_FaceAttendance extends Mobile_WS_Controller {

//     private const MIDDLEWARE_ENDPOINT = 'http://216.48.190.195:5001';
//     private const CONNECTION_TIMEOUT = 30;
//     private const REQUEST_TIMEOUT = 60;

//     function process(Mobile_API_Request $request) {
//         global $adb, $site_URL;

//         try {
//             $response = new Mobile_API_Response();
//             $current_user = $this->getActiveUser();

//             if (!$current_user) {
//                 throw new Exception('Invalid user credentials', 401);
//             }

//             $capturedImage = $_FILES['captured_image'] ?? null;
//             if (!$capturedImage || !isset($capturedImage['tmp_name'])) {
//                 throw new Exception('No image captured');
//             }
            
//             $capturedVideo = $_FILES['captured_video'] ?? null;
//             if (!$capturedVideo || !isset($capturedVideo['tmp_name'])) {
//                 throw new Exception('No video captured');
//             }

//             $capturedImageUrl = $site_URL . $this->uploadImage($capturedImage);
//             $capturedVideoUrl = $site_URL . $this->uploadImage($capturedVideo);

//             try {
//                 $matchResult = $this->verifyFaceMatch($capturedVideoUrl, $capturedImageUrl);
                
//                 if ($matchResult['marked']) {
//                     // Extract employee ID from middleware response
//                     $employeeId = $this->extractEmployeeIdFromResponse($matchResult['response']);
                    
//                     if (!empty($employeeId)) {
//                         // Fetch employee details
//                         $employeeDetails = $this->getEmployeeDetails($employeeId);
                        
//                         // Fetch employee attendance details
//                         $attendanceDetails = $this->getEmployeeAttendance($employeeDetails['serviceengineerid']);
                        
//                         $response->setResult([
//                             'success' => true,
//                             'message' => 'Attendance Marked',
//                             'employee' => $employeeDetails,
//                             'attendance' => $attendanceDetails ? $attendanceDetails : null
//                         ]);
//                     } else {
//                         $response->setResult([
//                             'success' => true,
//                             'message' => 'Attendance Marked',
//                             'note' => 'Employee ID could not be extracted from response'
//                         ]);
//                     }
//                 } else {
//                     // Handle specific error messages
//                     $errorMessage = $matchResult['error'] ?? 'Face recognition failed';
//                     if (strpos($errorMessage, '500') !== false || strpos($errorMessage, 'No face recognised') !== false) {
//                         $response->setError(412, 'No face recognised in the image');
//                     } else {
//                         $response->setError(412, $errorMessage);
//                     }
//                 }
//             } catch (Exception $e) {
//                 if ($e->getCode() == 500 || strpos($e->getMessage(), '500') !== false) {
//                     $response->setError(412, 'No face recognised in the image');
//                 } else {
//                     throw $e;
//                 }
//             }

//         } catch (Exception $e) {
//             $response->setError($e->getCode() ?: 500, $e->getMessage());
//         }
//         $response->setApiSucessMessage('Face recognised Successfully');
//         return $response;
//     }

//     private function verifyFaceMatch($capturedVideoUrl, $capturedImageUrl) {
//         if (!filter_var($capturedVideoUrl, FILTER_VALIDATE_URL)) {
//             throw new Exception('Invalid registered image URL: ' . $capturedVideoUrl);
//         }
        
//         if (!filter_var($capturedImageUrl, FILTER_VALIDATE_URL)) {
//             throw new Exception('Invalid captured image URL: ' . $capturedImageUrl);
//         }
        
//         $url = "http://216.48.190.195:5001/mark?url2=".$capturedImageUrl.'&video='.$capturedVideoUrl;
//         // print_r($url);exit;

//         try {
//             $curl = curl_init();
            
//             curl_setopt_array($curl, array(
//                 CURLOPT_URL => $url,
//                 CURLOPT_TIMEOUT => 0,
//                 CURLOPT_RETURNTRANSFER => true,
//                 CURLOPT_FOLLOWLOCATION => true,
//                 CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//                 CURLOPT_CUSTOMREQUEST => 'GET',
//             ));

//             $response = curl_exec($curl);
//             // var_dump($response);die;
//             $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
//             $curlError = curl_errno($curl);
//             $curlErrorMessage = curl_error($curl);

//             curl_close($curl);

//             if ($curlError) {
//                 throw new Exception("Connection failed: $curlErrorMessage", 500);
//             }

//             if ($httpCode === 500) {
//                 return ['marked' => false, 'error' => 'No face recognised in the image'];
//             }

//             if ($httpCode !== 200) {
//                 throw new Exception("HTTP Error: Received status code $httpCode", $httpCode);
//             }

//             if (stripos($response, "Marked") !== false) {
//                 return ['marked' => true, 'response' => $response];
//             }
            
//             return ['marked' => false, 'error' => 'Attendance Marking failed: ' . $response];
            
//         } catch (Exception $e) {
//             return $this->verifyFaceMatchCurl($capturedVideoUrl, $capturedImageUrl);
//         }
//     }

//     private function verifyFaceMatchCurl($capturedVideoUrl, $capturedImageUrl) {
//         $encodedUrl1 = urlencode($capturedVideoUrl);
//         $encodedUrl2 = urlencode($capturedImageUrl);
        
//         $url = sprintf('%s/?url2=%s&video=%s', 
//             self::MIDDLEWARE_ENDPOINT,
//             $encodedUrl1,
//             $encodedUrl2
//         );
        
//         $curl = curl_init();
        
//         curl_setopt_array($curl, [
//             CURLOPT_URL => $url,
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_FOLLOWLOCATION => true,
//             CURLOPT_MAXREDIRS => 5,
//             CURLOPT_TIMEOUT => self::REQUEST_TIMEOUT,
//             CURLOPT_CONNECTTIMEOUT => self::CONNECTION_TIMEOUT,
//             CURLOPT_SSL_VERIFYPEER => false,
//             CURLOPT_SSL_VERIFYHOST => false,
//             CURLOPT_HTTPHEADER => [
//                 'Accept: */*',
//                 'User-Agent: curl',
//                 'Connection: keep-alive'
//             ]
//         ]);
        
//         $response = curl_exec($curl);
//         $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
//         $curlError = curl_errno($curl);
//         $curlErrorMessage = curl_error($curl);
        
//         curl_close($curl);
        
//         if ($curlError) {
//             throw new Exception(sprintf(
//                 "Connection failed (Error #%d): %s", 
//                 $curlError,
//                 $curlErrorMessage
//             ), 500);
//         }

//         if ($httpCode === 500) {
//             return ['marked' => false, 'error' => 'No face recognised in the image'];
//         }

//         if ($httpCode !== 200) {
//             throw new Exception(sprintf(
//                 "HTTP Error: Received status code %d\nResponse: %s",
//                 $httpCode,
//                 $response
//             ), $httpCode);
//         }
        
//         if (stripos($response, "marked") !== false) {
//             return ['marked' => true, 'response' => $response];
//         }
        
//         return ['marked' => false, 'error' => 'Face recognition failed: ' . $response];
//     }

//     private function extractEmployeeIdFromResponse($response) {
//         if (preg_match('/Employee ID: ([A-Za-z0-9]+)/', $response, $matches)) {
//             return $matches[1]; 
//         }
//         return null;
//     }

//     private function getEmployeeDetails($employeeId) {
//         global $adb;
        
//         $query = "SELECT * FROM vtiger_serviceengineer 
//                  WHERE badge_no = ?";
//         $result = $adb->pquery($query, array($employeeId));
        
//         if ($adb->num_rows($result) == 0) {
//             throw new Exception('Employee not found with ID: ' . $employeeId);
//         }
        
//         // Fetch employee data
//         $employee = array();
//         $employee['serviceengineerid'] = '36x'.$adb->query_result($result, 0, 'serviceengineerid');
//         $employee['name'] = $adb->query_result($result, 0, 'service_engineer_name');
//         $employee['email'] = $adb->query_result($result, 0, 'email');
//         $employee['phone'] = $adb->query_result($result, 0, 'phone');
//         $employee['role'] = $adb->query_result($result, 0, 'sub_service_manager_role');
//         $employee['badge_no'] = $adb->query_result($result, 0, 'badge_no');
        
//         return $employee;
//     }
    
//     private function getEmployeeAttendance($serviceEngineerCrmId) {
//         global $adb;
        
//         // Extract the numeric ID from the CRM ID format (e.g., '36x123' -> 123)
//         $serviceEngineerId = intval(str_replace('36x', '', $serviceEngineerCrmId));
        
//         // Query to get the attendance records for the employee
//         $query = "SELECT 
//                     attendanceid, 
//                     DATE_FORMAT(atten_signin, '%Y-%m-%d') as signin_date,
//                     atten_signintime, 
//                     DATE_FORMAT(atten_signoutdate, '%Y-%m-%d') as signout_date, 
//                     atten_signouttime, 
//                     atten_no
//                   FROM vtiger_attendance 
//                   WHERE serviceengineerid = ? 
//                   ORDER BY atten_signin DESC, atten_signintime DESC 
//                   LIMIT 10";
                  
//         $result = $adb->pquery($query, array($serviceEngineerId));
        
//         $numRows = $adb->num_rows($result);
        
//         // Return null if no attendance records found
//         if ($numRows == 0) {
//             return null;
//         }
        
//         $attendanceRecords = array();
        
//         for ($i = 0; $i < $numRows; $i++) {
//             $attendanceId = $adb->query_result($result, $i, 'attendanceid');
//             $signinDate = $adb->query_result($result, $i, 'signin_date');
            
//             $record = array();
//             $record['attendanceid'] = "72x" . $attendanceId;
//             $record['signin_date'] = $signinDate;
//             $record['signin_time'] = $adb->query_result($result, $i, 'atten_signintime');
//             $record['signout_date'] = $adb->query_result($result, $i, 'signout_date');
//             $record['signout_time'] = $adb->query_result($result, $i, 'atten_signouttime');
            
//             // Get break details for this attendance record
//             $breakDetails = $this->getBreakDetails($attendanceId, $signinDate);
//             $record['break_details'] = $breakDetails ?: null;
            
//             // Calculate current status based on attendance and break records
//             $record['status'] = $this->calculateAttendanceStatus($record, $breakDetails);
            
//             $attendanceRecords[] = $record;
//         }
        
//         return !empty($attendanceRecords) ? $attendanceRecords : null;
//     }
    
//     /**
//      * Get break details for a specific attendance record
//      */
//     private function getBreakDetails($attendanceId, $breakDate) {
//         global $adb;
        
//         $query = "SELECT 
//                     breakinoutid, 
//                     break_in_time, 
//                     break_out_time, 
//                     break_duration, 
//                     break_no
//                   FROM vtiger_breakinout
//                   INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = breakinoutid
//                   WHERE vtiger_crmentity.deleted = 0
//                   AND attendanceid = ? 
//                   AND break_date = ?
//                   ORDER BY break_in_time ASC";
                  
//         $result = $adb->pquery($query, array($attendanceId, $breakDate));
//         $numRows = $adb->num_rows($result);
        
//         if ($numRows == 0) {
//             return null;
//         }
        
//         $breakRecords = array();
        
//         for ($i = 0; $i < $numRows; $i++) {
//             $breakRecord = array();
//             $breakRecord['breakinoutid'] = '166x'.$adb->query_result($result, $i, 'breakinoutid');
//             $breakRecord['break_no'] = $adb->query_result($result, $i, 'break_no');
//             $breakRecord['break_in_time'] = $adb->query_result($result, $i, 'break_in_time');
//             $breakRecord['break_out_time'] = $adb->query_result($result, $i, 'break_out_time');
//             $breakRecord['break_duration'] = $adb->query_result($result, $i, 'break_duration');
            
//             $breakRecords[] = $breakRecord;
//         }
        
//         return $breakRecords;
//     }
    
//     /**
//      * Calculate attendance status considering multiple breaks
//      */
//     private function calculateAttendanceStatus($record, $breakDetails = null) {
//         $currentDate = date('Y-m-d');
//         $currentTime = date('H:i:s');
        
//         // Check if the record is for today
//         if ($record['signin_date'] == $currentDate) {
//             // If signout time exists, the day is completed
//             if (!empty($record['signout_time']) && $record['signout_time'] != '00:00:00') {
//                 return 'Completed';
//             }
            
//             // Check if on break (if there's an active break with in_time but no out_time)
//             if ($breakDetails) {
//                 foreach ($breakDetails as $break) {
//                     if (!empty($break['break_in_time']) && 
//                         (empty($break['break_out_time']) || $break['break_out_time'] == '00:00:00')) {
//                         return 'On Break';
//                     }
//                 }
//             }
            
//             // Otherwise, working
//             return 'Working';
//         } else {
//             // For past days
//             if (!empty($record['signout_time']) && $record['signout_time'] != '00:00:00') {
//                 return 'Completed';
//             } else {
//                 return 'Incomplete';
//             }
//         }
//     }
    
//     private function uploadImage($file) {
//         global $root_directory;
//         $baseDir = $root_directory.'storage/';
//         $subDir = date('Y/F/\w\e\e\kW/');
//         $uploadDir = $baseDir . $subDir;

//         if (!file_exists($uploadDir) && !mkdir($uploadDir, 0755, true)) {
//             throw new Exception('Failed to create upload directory: ' . $uploadDir);
//         }

//         $originalFileName = $file['name'];
//         $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);
//         $hashedFileName = md5(uniqid()) . '.' . $fileExtension;
//         $uploadPath = $uploadDir . $hashedFileName;

//         if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
//             throw new Exception('Failed to upload image');
//         }

//         $relativePath = 'storage/' . $subDir;
//         $publicUrl =  $relativePath . $hashedFileName;

//         return $publicUrl;
//     }

//     function requireLogin() {
//         return true;
//     }
// }


// class Mobile_WS_FaceAttendance extends Mobile_WS_Controller {

//     private const MIDDLEWARE_ENDPOINT = 'http://216.48.190.195:5001';
//     private const CONNECTION_TIMEOUT = 30;
//     private const REQUEST_TIMEOUT = 60;

//     function process(Mobile_API_Request $request) {
//         global $adb, $site_URL;

//         try {
//             $response = new Mobile_API_Response();
//             $current_user = $this->getActiveUser();

//             if (!$current_user) {
//                 throw new Exception('Invalid user credentials', 401);
//             }

//             $capturedImage = $_FILES['captured_image'] ?? null;
//             if (!$capturedImage || !isset($capturedImage['tmp_name'])) {
//                 throw new Exception('No image captured');
//             }

//             $capturedImageUrl = $site_URL . $this->uploadImage($capturedImage);

//             try {
//                 $matchResult = $this->verifyFaceMatch($capturedImageUrl);
                
//                 if ($matchResult['marked']) {
//                     // Extract employee ID from middleware response
//                     $employeeId = $this->extractEmployeeIdFromResponse($matchResult['response']);
                    
//                     if (!empty($employeeId)) {
//                         // Fetch employee details
//                         $employeeDetails = $this->getEmployeeDetails($employeeId);
                        
//                         // Fetch employee attendance details
//                         $attendanceDetails = $this->getEmployeeAttendance($employeeDetails['serviceengineerid']);
                        
//                         $response->setResult([
//                             'success' => true,
//                             'message' => 'Attendance Marked',
//                             'employee' => $employeeDetails,
//                             'attendance' => $attendanceDetails ? $attendanceDetails : null
//                         ]);
//                     } else {
//                         $response->setResult([
//                             'success' => true,
//                             'message' => 'Attendance Marked',
//                             'note' => 'Employee ID could not be extracted from response'
//                         ]);
//                     }
//                 } else {
//                     // Handle specific error messages
//                     $errorMessage = $matchResult['error'] ?? 'Face recognition failed';
//                     if (strpos($errorMessage, '500') !== false || strpos($errorMessage, 'No face recognised') !== false) {
//                         $response->setError(412, 'No face recognised in the image');
//                     } else {
//                         $response->setError(412, $errorMessage);
//                     }
//                 }
//             } catch (Exception $e) {
//                 if ($e->getCode() == 500 || strpos($e->getMessage(), '500') !== false) {
//                     $response->setError(412, 'No face recognised in the image');
//                 } else {
//                     throw $e;
//                 }
//             }

//         } catch (Exception $e) {
//             $response->setError($e->getCode() ?: 500, $e->getMessage());
//         }
//         $response->setApiSucessMessage('Face recognised Successfully');
//         return $response;
//     }

//     private function verifyFaceMatch($capturedImageUrl) {
//         if (!filter_var($capturedImageUrl, FILTER_VALIDATE_URL)) {
//             throw new Exception('Invalid captured image URL: ' . $capturedImageUrl);
//         }
        
//         $url = "http://216.48.190.195:5001/mark?url2=" . urlencode($capturedImageUrl);

//         try {
//             $curl = curl_init();
            
//             curl_setopt_array($curl, array(
//                 CURLOPT_URL => $url,
//                 CURLOPT_TIMEOUT => 0,
//                 CURLOPT_RETURNTRANSFER => true,
//                 CURLOPT_FOLLOWLOCATION => true,
//                 CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//                 CURLOPT_CUSTOMREQUEST => 'GET',
//             ));

//             $response = curl_exec($curl);
//             $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
//             $curlError = curl_errno($curl);
//             $curlErrorMessage = curl_error($curl);

//             curl_close($curl);

//             if ($curlError) {
//                 throw new Exception("Connection failed: $curlErrorMessage", 500);
//             }

//             if ($httpCode === 500) {
//                 return ['marked' => false, 'error' => 'No face recognised in the image'];
//             }

//             if ($httpCode !== 200) {
//                 throw new Exception("HTTP Error: Received status code $httpCode", $httpCode);
//             }

//             if (stripos($response, "Marked") !== false) {
//                 return ['marked' => true, 'response' => $response];
//             }
            
//             return ['marked' => false, 'error' => 'Attendance Marking failed: ' . $response];
            
//         } catch (Exception $e) {
//             return $this->verifyFaceMatchCurl($capturedImageUrl);
//         }
//     }

//     private function verifyFaceMatchCurl($capturedImageUrl) {
//         $encodedUrl = urlencode($capturedImageUrl);
        
//         $url = sprintf('%s/mark?url2=%s', 
//             self::MIDDLEWARE_ENDPOINT,
//             $encodedUrl
//         );
        
//         $curl = curl_init();
        
//         curl_setopt_array($curl, [
//             CURLOPT_URL => $url,
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_FOLLOWLOCATION => true,
//             CURLOPT_MAXREDIRS => 5,
//             CURLOPT_TIMEOUT => self::REQUEST_TIMEOUT,
//             CURLOPT_CONNECTTIMEOUT => self::CONNECTION_TIMEOUT,
//             CURLOPT_SSL_VERIFYPEER => false,
//             CURLOPT_SSL_VERIFYHOST => false,
//             CURLOPT_HTTPHEADER => [
//                 'Accept: */*',
//                 'User-Agent: curl',
//                 'Connection: keep-alive'
//             ]
//         ]);
        
//         $response = curl_exec($curl);
//         $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
//         $curlError = curl_errno($curl);
//         $curlErrorMessage = curl_error($curl);
        
//         curl_close($curl);
        
//         if ($curlError) {
//             throw new Exception(sprintf(
//                 "Connection failed (Error #%d): %s", 
//                 $curlError,
//                 $curlErrorMessage
//             ), 500);
//         }

//         if ($httpCode === 500) {
//             return ['marked' => false, 'error' => 'No face recognised in the image'];
//         }

//         if ($httpCode !== 200) {
//             throw new Exception(sprintf(
//                 "HTTP Error: Received status code %d\nResponse: %s",
//                 $httpCode,
//                 $response
//             ), $httpCode);
//         }
        
//         if (stripos($response, "marked") !== false) {
//             return ['marked' => true, 'response' => $response];
//         }
        
//         return ['marked' => false, 'error' => 'Face recognition failed: ' . $response];
//     }

//     private function extractEmployeeIdFromResponse($response) {
//         if (preg_match('/Employee ID: ([A-Za-z0-9]+)/', $response, $matches)) {
//             return $matches[1]; 
//         }
//         return null;
//     }

//     private function getEmployeeDetails($employeeId) {
//         global $adb;
        
//         $query = "SELECT * FROM vtiger_serviceengineer 
//                  WHERE badge_no = ?";
//         $result = $adb->pquery($query, array($employeeId));
        
//         if ($adb->num_rows($result) == 0) {
//             throw new Exception('Employee not found with ID: ' . $employeeId);
//         }
        
//         // Fetch employee data
//         $employee = array();
//         $employee['serviceengineerid'] = '36x'.$adb->query_result($result, 0, 'serviceengineerid');
//         $employee['name'] = $adb->query_result($result, 0, 'service_engineer_name');
//         $employee['email'] = $adb->query_result($result, 0, 'email');
//         $employee['phone'] = $adb->query_result($result, 0, 'phone');
//         $employee['role'] = $adb->query_result($result, 0, 'sub_service_manager_role');
//         $employee['badge_no'] = $adb->query_result($result, 0, 'badge_no');
        
//         return $employee;
//     }
    
//     private function getEmployeeAttendance($serviceEngineerCrmId) {
//         global $adb;
        
//         // Extract the numeric ID from the CRM ID format (e.g., '36x123' -> 123)
//         $serviceEngineerId = intval(str_replace('36x', '', $serviceEngineerCrmId));
        
//         // Query to get the attendance records for the employee
//         $query = "SELECT 
//                     attendanceid, 
//                     DATE_FORMAT(atten_signin, '%Y-%m-%d') as signin_date,
//                     atten_signintime, 
//                     DATE_FORMAT(atten_signoutdate, '%Y-%m-%d') as signout_date, 
//                     atten_signouttime, 
//                     atten_no
//                   FROM vtiger_attendance 
//                   WHERE serviceengineerid = ? 
//                   ORDER BY atten_signin DESC, atten_signintime DESC 
//                   LIMIT 10";
                  
//         $result = $adb->pquery($query, array($serviceEngineerId));
        
//         $numRows = $adb->num_rows($result);
        
//         // Return null if no attendance records found
//         if ($numRows == 0) {
//             return null;
//         }
        
//         $attendanceRecords = array();
        
//         for ($i = 0; $i < $numRows; $i++) {
//             $attendanceId = $adb->query_result($result, $i, 'attendanceid');
//             $signinDate = $adb->query_result($result, $i, 'signin_date');
            
//             $record = array();
//             $record['attendanceid'] = "72x" . $attendanceId;
//             $record['signin_date'] = $signinDate;
//             $record['signin_time'] = $adb->query_result($result, $i, 'atten_signintime');
//             $record['signout_date'] = $adb->query_result($result, $i, 'signout_date');
//             $record['signout_time'] = $adb->query_result($result, $i, 'atten_signouttime');
            
//             // Get break details for this attendance record
//             $breakDetails = $this->getBreakDetails($attendanceId, $signinDate);
//             $record['break_details'] = $breakDetails ?: null;
            
//             // Calculate current status based on attendance and break records
//             $record['status'] = $this->calculateAttendanceStatus($record, $breakDetails);
            
//             $attendanceRecords[] = $record;
//         }
        
//         return !empty($attendanceRecords) ? $attendanceRecords : null;
//     }
    
//     /**
//      * Get break details for a specific attendance record
//      */
//     private function getBreakDetails($attendanceId, $breakDate) {
//         global $adb;
        
//         $query = "SELECT 
//                     breakinoutid, 
//                     break_in_time, 
//                     break_out_time, 
//                     break_duration, 
//                     break_no
//                   FROM vtiger_breakinout
//                   INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = breakinoutid
//                   WHERE vtiger_crmentity.deleted = 0
//                   AND attendanceid = ? 
//                   AND break_date = ?
//                   ORDER BY break_in_time ASC";
                  
//         $result = $adb->pquery($query, array($attendanceId, $breakDate));
//         $numRows = $adb->num_rows($result);
        
//         if ($numRows == 0) {
//             return null;
//         }
        
//         $breakRecords = array();
        
//         for ($i = 0; $i < $numRows; $i++) {
//             $breakRecord = array();
//             $breakRecord['breakinoutid'] = '166x'.$adb->query_result($result, $i, 'breakinoutid');
//             $breakRecord['break_no'] = $adb->query_result($result, $i, 'break_no');
//             $breakRecord['break_in_time'] = $adb->query_result($result, $i, 'break_in_time');
//             $breakRecord['break_out_time'] = $adb->query_result($result, $i, 'break_out_time');
//             $breakRecord['break_duration'] = $adb->query_result($result, $i, 'break_duration');
            
//             $breakRecords[] = $breakRecord;
//         }
        
//         return $breakRecords;
//     }
    
//     /**
//      * Calculate attendance status considering multiple breaks
//      */
//     private function calculateAttendanceStatus($record, $breakDetails = null) {
//         $currentDate = date('Y-m-d');
//         $currentTime = date('H:i:s');
        
//         // Check if the record is for today
//         if ($record['signin_date'] == $currentDate) {
//             // If signout time exists, the day is completed
//             if (!empty($record['signout_time']) && $record['signout_time'] != '00:00:00') {
//                 return 'Completed';
//             }
            
//             // Check if on break (if there's an active break with in_time but no out_time)
//             if ($breakDetails) {
//                 foreach ($breakDetails as $break) {
//                     if (!empty($break['break_in_time']) && 
//                         (empty($break['break_out_time']) || $break['break_out_time'] == '00:00:00')) {
//                         return 'On Break';
//                     }
//                 }
//             }
            
//             // Otherwise, working
//             return 'Working';
//         } else {
//             // For past days
//             if (!empty($record['signout_time']) && $record['signout_time'] != '00:00:00') {
//                 return 'Completed';
//             } else {
//                 return 'Incomplete';
//             }
//         }
//     }
    
//     private function uploadImage($file) {
//         global $root_directory;
//         $baseDir = $root_directory.'storage/';
//         $subDir = date('Y/F/\w\e\e\kW/');
//         $uploadDir = $baseDir . $subDir;

//         if (!file_exists($uploadDir) && !mkdir($uploadDir, 0755, true)) {
//             throw new Exception('Failed to create upload directory: ' . $uploadDir);
//         }

//         $originalFileName = $file['name'];
//         $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);
//         $hashedFileName = md5(uniqid()) . '.' . $fileExtension;
//         $uploadPath = $uploadDir . $hashedFileName;

//         if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
//             throw new Exception('Failed to upload image');
//         }

//         $relativePath = 'storage/' . $subDir;
//         $publicUrl =  $relativePath . $hashedFileName;

//         return $publicUrl;
//     }

//     function requireLogin() {
//         return true;
//     }
// }

// class Mobile_WS_FaceAttendance extends Mobile_WS_Controller {

//     private const MIDDLEWARE_ENDPOINT = 'http://216.48.190.195:5001';
//     private const CONNECTION_TIMEOUT = 30;
//     private const REQUEST_TIMEOUT = 60;

//     function process(Mobile_API_Request $request) {
//         global $adb, $site_URL;

//         try {
//             $response = new Mobile_API_Response();
//             $current_user = $this->getActiveUser();

//             if (!$current_user) {
//                 throw new Exception('Invalid user credentials', 401);
//             }

//             $capturedImage = $_FILES['captured_image'] ?? null;
//             if (!$capturedImage || !isset($capturedImage['tmp_name'])) {
//                 throw new Exception('No image captured');
//             }

//             $capturedImageUrl = $site_URL . $this->uploadImage($capturedImage);

//             try {
//                 $matchResult = $this->verifyFaceMatch($capturedImageUrl);
                
//                 if ($matchResult['marked']) {
//                     // Extract employee ID from middleware response
//                     $employeeId = $this->extractEmployeeIdFromResponse($matchResult['response']);
                    
//                     if (!empty($employeeId)) {
//                         // Fetch employee details
//                         $employeeDetails = $this->getEmployeeDetails($employeeId);
                        
//                         // Fetch employee attendance details
//                         $attendanceDetails = $this->getEmployeeAttendance($employeeDetails['serviceengineerid']);
                        
//                         $response->setResult([
//                             'success' => true,
//                             'message' => 'Attendance Marked',
//                             'employee' => $employeeDetails,
//                             'attendance' => $attendanceDetails ? $attendanceDetails : null
//                         ]);
//                     } else {
//                         $response->setResult([
//                             'success' => true,
//                             'message' => 'Attendance Marked',
//                             'note' => 'Employee ID could not be extracted from response'
//                         ]);
//                     }
//                 } else {
//                     // Handle specific error messages including pending status
//                     $errorMessage = $matchResult['error'] ?? 'Face recognition failed';
//                     $errorCode = $matchResult['error_code'] ?? 412;
                    
//                     // Check for pending status
//                     if ($matchResult['is_pending']) {
//                         $response->setError(202, $matchResult['pending_message']);
//                     } 
//                     // Handle face recognition errors
//                     else if (strpos($errorMessage, '500') !== false || 
//                              strpos($errorMessage, 'No face recognised') !== false) {
//                         $response->setError(412, 'No face recognised in the image');
//                     } 
//                     // Handle HTTP 403 errors
//                     else if ($errorCode == 403) {
//                         $response->setError(403, 'Access denied. Please check your permissions - user verification is pending');
//                     }
//                     // Handle other errors
//                     else {
//                         $response->setError($errorCode, $errorMessage);
//                     }
//                 }
//             } catch (Exception $e) {
//                 if ($e->getCode() == 500 || strpos($e->getMessage(), '500') !== false) {
//                     $response->setError(412, 'No face recognised in the image');
//                 } else {
//                     throw $e;
//                 }
//             }

//         } catch (Exception $e) {
//             $response->setError($e->getCode() ?: 500, $e->getMessage());
//         }
        
//         // Only set success message if the response was actually successful
//         if (!$response->hasError()) {
//             $response->setApiSucessMessage('Face recognised Successfully');
//         }
        
//         return $response;
//     }

//     private function verifyFaceMatch($capturedImageUrl) {
//         if (!filter_var($capturedImageUrl, FILTER_VALIDATE_URL)) {
//             throw new Exception('Invalid captured image URL: ' . $capturedImageUrl);
//         }
        
//         $url = "http://216.48.190.195:5001/mark?url2=" . urlencode($capturedImageUrl);

//         try {
//             $curl = curl_init();
            
//             curl_setopt_array($curl, array(
//                 CURLOPT_URL => $url,
//                 CURLOPT_TIMEOUT => 0,
//                 CURLOPT_RETURNTRANSFER => true,
//                 CURLOPT_FOLLOWLOCATION => true,
//                 CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//                 CURLOPT_CUSTOMREQUEST => 'GET',
//             ));

//             $response = curl_exec($curl);
//             $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
//             $curlError = curl_errno($curl);
//             $curlErrorMessage = curl_error($curl);

//             curl_close($curl);

//             if ($curlError) {
//                 throw new Exception("Connection failed: $curlErrorMessage", 500);
//             }

//             // Handle different HTTP status codes
//             if ($httpCode === 500) {
//                 return ['marked' => false, 'error' => 'No face recognised in the image', 'error_code' => 500, 'is_pending' => false];
//             }

//             if ($httpCode === 403) {
//                 return ['marked' => false, 'error' => 'Access denied. Please check your permissions.', 'error_code' => 403, 'is_pending' => false];
//             }

//             if ($httpCode !== 200) {
//                 return ['marked' => false, 'error' => "HTTP Error: Received status code $httpCode", 'error_code' => $httpCode, 'is_pending' => false];
//             }

//             // Check for successful marking
//             if (stripos($response, "Marked") !== false) {
//                 return ['marked' => true, 'response' => $response, 'is_pending' => false];
//             }
            
//             // Check for pending status
//             if (stripos($response, "Pending") !== false) {
//                 return [
//                     'marked' => false, 
//                     'error' => $response, 
//                     'error_code' => 202,
//                     'is_pending' => true,
//                     'pending_message' => 'Attendance marking is currently pending. Please try again in a few moments or contact support if the issue persists.'
//                 ];
//             }
            
//             return ['marked' => false, 'error' => 'Attendance Marking failed: ' . $response, 'error_code' => 412, 'is_pending' => false];
            
//         } catch (Exception $e) {
//             return $this->verifyFaceMatchCurl($capturedImageUrl);
//         }
//     }

//     private function verifyFaceMatchCurl($capturedImageUrl) {
//         $encodedUrl = urlencode($capturedImageUrl);
        
//         $url = sprintf('%s/mark?url2=%s', 
//             self::MIDDLEWARE_ENDPOINT,
//             $encodedUrl
//         );
        
//         $curl = curl_init();
        
//         curl_setopt_array($curl, [
//             CURLOPT_URL => $url,
//             CURLOPT_RETURNTRANSFER => true,
//             CURLOPT_FOLLOWLOCATION => true,
//             CURLOPT_MAXREDIRS => 5,
//             CURLOPT_TIMEOUT => self::REQUEST_TIMEOUT,
//             CURLOPT_CONNECTTIMEOUT => self::CONNECTION_TIMEOUT,
//             CURLOPT_SSL_VERIFYPEER => false,
//             CURLOPT_SSL_VERIFYHOST => false,
//             CURLOPT_HTTPHEADER => [
//                 'Accept: */*',
//                 'User-Agent: curl',
//                 'Connection: keep-alive'
//             ]
//         ]);
        
//         $response = curl_exec($curl);
//         $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
//         $curlError = curl_errno($curl);
//         $curlErrorMessage = curl_error($curl);
        
//         curl_close($curl);
        
//         if ($curlError) {
//             throw new Exception(sprintf(
//                 "Connection failed (Error #%d): %s", 
//                 $curlError,
//                 $curlErrorMessage
//             ), 500);
//         }

//         // Handle different HTTP status codes
//         if ($httpCode === 500) {
//             return ['marked' => false, 'error' => 'No face recognised in the image', 'error_code' => 500, 'is_pending' => false];
//         }

//         if ($httpCode === 403) {
//             return ['marked' => false, 'error' => 'Access denied. Please check your permissions.', 'error_code' => 403, 'is_pending' => false];
//         }

//         if ($httpCode !== 200) {
//             return ['marked' => false, 'error' => "HTTP Error: Received status code $httpCode. Response: $response", 'error_code' => $httpCode, 'is_pending' => false];
//         }
        
//         // Check for successful marking
//         if (stripos($response, "marked") !== false) {
//             return ['marked' => true, 'response' => $response, 'is_pending' => false];
//         }
        
//         // Check for pending status
//         if (stripos($response, "pending") !== false) {
//             return [
//                 'marked' => false, 
//                 'error' => $response, 
//                 'error_code' => 202,
//                 'is_pending' => true,
//                 'pending_message' => 'Attendance marking is currently pending. This may be due to system processing delays. Please wait a moment and try again, or contact support if the issue continues.'
//             ];
//         }
        
//         return ['marked' => false, 'error' => 'Face recognition failed: ' . $response, 'error_code' => 412, 'is_pending' => false];
//     }

//     private function extractEmployeeIdFromResponse($response) {
//         if (preg_match('/Employee ID: ([A-Za-z0-9]+)/', $response, $matches)) {
//             return $matches[1]; 
//         }
//         return null;
//     }

//     private function getEmployeeDetails($employeeId) {
//         global $adb;
        
//         $query = "SELECT * FROM vtiger_serviceengineer 
//                  WHERE badge_no = ?";
//         $result = $adb->pquery($query, array($employeeId));
        
//         if ($adb->num_rows($result) == 0) {
//             throw new Exception('Employee not found with ID: ' . $employeeId);
//         }
        
//         // Fetch employee data
//         $employee = array();
//         $employee['serviceengineerid'] = '36x'.$adb->query_result($result, 0, 'serviceengineerid');
//         $employee['name'] = $adb->query_result($result, 0, 'service_engineer_name');
//         $employee['email'] = $adb->query_result($result, 0, 'email');
//         $employee['phone'] = $adb->query_result($result, 0, 'phone');
//         $employee['role'] = $adb->query_result($result, 0, 'sub_service_manager_role');
//         $employee['badge_no'] = $adb->query_result($result, 0, 'badge_no');
        
//         return $employee;
//     }
    
//     private function getEmployeeAttendance($serviceEngineerCrmId) {
//         global $adb;

//         // Extract numeric ID from CRM ID format (e.g., '36x123' -> 123)
//         $serviceEngineerId = intval(str_replace('36x', '', $serviceEngineerCrmId));
//         $today = date('Y-m-d');

//         // Only fetch today's attendance record
//         $query = "SELECT 
//                     attendanceid, 
//                     DATE_FORMAT(atten_signin, '%Y-%m-%d') as signin_date,
//                     atten_signintime, 
//                     DATE_FORMAT(atten_signoutdate, '%Y-%m-%d') as signout_date, 
//                     atten_signouttime, 
//                     atten_no
//                 FROM vtiger_attendance 
//                 WHERE serviceengineerid = ? 
//                 AND DATE(atten_signin) = ?
//                 ORDER BY atten_signintime DESC
//                 LIMIT 1";

//         $result = $adb->pquery($query, array($serviceEngineerId, $today));
//         $numRows = $adb->num_rows($result);

//         if ($numRows == 0) {
//             return null;
//         }

//         $attendanceRecords = [];

//         for ($i = 0; $i < $numRows; $i++) {
//             $attendanceId = $adb->query_result($result, $i, 'attendanceid');
//             $signinDate = $adb->query_result($result, $i, 'signin_date');

//             $record = [];
//             $record['attendanceid'] = "72x" . $attendanceId;
//             $record['signin_date'] = $signinDate;
//             $record['signin_time'] = $adb->query_result($result, $i, 'atten_signintime');
//             $record['signout_date'] = $adb->query_result($result, $i, 'signout_date');
//             $record['signout_time'] = $adb->query_result($result, $i, 'atten_signouttime');

//             // Get today's break details
//             $breakDetails = $this->getBreakDetails($attendanceId, $signinDate);
//             $record['break_details'] = $breakDetails ?: null;

//             // Determine attendance status
//             $record['status'] = $this->calculateAttendanceStatus($record, $breakDetails);

//             $attendanceRecords[] = $record;
//         }

//         return !empty($attendanceRecords) ? $attendanceRecords : null;
//     }
    
//     /**
//      * Get break details for a specific attendance record
//      */
//     private function getBreakDetails($attendanceId, $breakDate) {
//         global $adb;
        
//         $query = "SELECT 
//                     breakinoutid, 
//                     break_in_time, 
//                     break_out_time, 
//                     break_duration, 
//                     break_no
//                   FROM vtiger_breakinout
//                   INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = breakinoutid
//                   WHERE vtiger_crmentity.deleted = 0
//                   AND attendanceid = ? 
//                   AND break_date = ?
//                   ORDER BY break_in_time ASC";
                  
//         $result = $adb->pquery($query, array($attendanceId, $breakDate));
//         $numRows = $adb->num_rows($result);
        
//         if ($numRows == 0) {
//             return null;
//         }
        
//         $breakRecords = array();
        
//         for ($i = 0; $i < $numRows; $i++) {
//             $breakRecord = array();
//             $breakRecord['breakinoutid'] = '165x'.$adb->query_result($result, $i, 'breakinoutid');
//             $breakRecord['break_no'] = $adb->query_result($result, $i, 'break_no');
//             $breakRecord['break_in_time'] = $adb->query_result($result, $i, 'break_in_time');
//             $breakRecord['break_out_time'] = $adb->query_result($result, $i, 'break_out_time');
//             $breakRecord['break_duration'] = $adb->query_result($result, $i, 'break_duration');
            
//             $breakRecords[] = $breakRecord;
//         }
        
//         return $breakRecords;
//     }
    
//     /**
//      * Calculate attendance status considering multiple breaks
//      */
//     private function calculateAttendanceStatus($record, $breakDetails = null) {
//         $currentDate = date('Y-m-d');
//         $currentTime = date('H:i:s');
        
//         // Check if the record is for today
//         if ($record['signin_date'] == $currentDate) {
//             // If signout time exists, the day is completed
//             if (!empty($record['signout_time']) && $record['signout_time'] != '00:00:00') {
//                 return 'Completed';
//             }
            
//             // Check if on break (if there's an active break with in_time but no out_time)
//             if ($breakDetails) {
//                 foreach ($breakDetails as $break) {
//                     if (!empty($break['break_in_time']) && 
//                         (empty($break['break_out_time']) || $break['break_out_time'] == '00:00:00')) {
//                         return 'On Break';
//                     }
//                 }
//             }
            
//             // Otherwise, working
//             return 'Working';
//         } else {
//             // For past days
//             if (!empty($record['signout_time']) && $record['signout_time'] != '00:00:00') {
//                 return 'Completed';
//             } else {
//                 return 'Incomplete';
//             }
//         }
//     }
    
//     private function uploadImage($file) {
//         global $root_directory;
//         $baseDir = $root_directory.'storage/';
//         $subDir = date('Y/F/\w\e\e\kW/');
//         $uploadDir = $baseDir . $subDir;

//         if (!file_exists($uploadDir) && !mkdir($uploadDir, 0755, true)) {
//             throw new Exception('Failed to create upload directory: ' . $uploadDir);
//         }

//         $originalFileName = $file['name'];
//         $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);
//         $hashedFileName = md5(uniqid()) . '.' . $fileExtension;
//         $uploadPath = $uploadDir . $hashedFileName;

//         if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
//             throw new Exception('Failed to upload image');
//         }

//         $relativePath = 'storage/' . $subDir;
//         $publicUrl =  $relativePath . $hashedFileName;

//         return $publicUrl;
//     }

//     function requireLogin() {
//         return true;
//     }
// }



class Mobile_WS_FaceAttendance extends Mobile_WS_Controller {

    private const MIDDLEWARE_ENDPOINT = 'http://216.48.190.195:5001';
    private const CONNECTION_TIMEOUT = 30;
    private const REQUEST_TIMEOUT = 60;

    function process(Mobile_API_Request $request) {
        global $adb, $site_URL;

        try {
            $response = new Mobile_API_Response();
            $current_user = $this->getActiveUser();

            if (!$current_user) {
                throw new Exception('Invalid user credentials', 401);
            }

            $capturedImage = $_FILES['captured_image'] ?? null;
            if (!$capturedImage || !isset($capturedImage['tmp_name'])) {
                throw new Exception('No image captured');
            }

            $capturedImageUrl = $site_URL . $this->uploadImage($capturedImage);

            try {
                $matchResult = $this->verifyFaceMatch($capturedImageUrl);
                
                if ($matchResult['marked']) {
                    // Extract employee ID from middleware response
                    $employeeId = $this->extractEmployeeIdFromResponse($matchResult['response']);
                    
                    if (!empty($employeeId)) {
                        // Fetch employee details
                        $employeeDetails = $this->getEmployeeDetails($employeeId);
                        
                        // Fetch employee attendance details
                        $attendanceDetails = $this->getEmployeeAttendance($employeeDetails['serviceengineerid']);
                        
                        $response->setResult([
                            'success' => true,
                            'message' => 'Attendance Marked',
                            'employee' => $employeeDetails,
                            'attendance' => $attendanceDetails ? $attendanceDetails : null
                        ]);
                    } else {
                        $response->setResult([
                            'success' => true,
                            'message' => 'Attendance Marked',
                            'note' => 'Employee ID could not be extracted from response'
                        ]);
                    }
                } else {
                    // Handle specific error messages including pending status
                    $errorMessage = $matchResult['error'] ?? 'Face recognition failed';
                    $errorCode = $matchResult['error_code'] ?? 412;
                    
                    // Check for pending status
                    if ($matchResult['is_pending']) {
                        $response->setError(202, $matchResult['pending_message']);
                    } 
                    // Handle face recognition errors
                    else if (strpos($errorMessage, '500') !== false || 
                             strpos($errorMessage, 'No face recognised') !== false) {
                        $response->setError(412, 'No face recognised in the image');
                    } 
                    // Handle HTTP 403 errors
                    else if ($errorCode == 403) {
                        $response->setError(403, 'Access denied. Please check your permissions - user verification is pending');
                    }
                    // Handle other errors
                    else {
                        $response->setError($errorCode, $errorMessage);
                    }
                }
            } catch (Exception $e) {
                if ($e->getCode() == 500 || strpos($e->getMessage(), '500') !== false) {
                    $response->setError(412, 'No face recognised in the image');
                } else {
                    throw $e;
                }
            }

        } catch (Exception $e) {
            $response->setError($e->getCode() ?: 500, $e->getMessage());
        }
        
        // Only set success message if the response was actually successful
        if (!$response->hasError()) {
            $response->setApiSucessMessage('Face recognised Successfully');
        }
        
        return $response;
    }

    private function verifyFaceMatch($capturedImageUrl) {
        if (!filter_var($capturedImageUrl, FILTER_VALIDATE_URL)) {
            throw new Exception('Invalid captured image URL: ' . $capturedImageUrl);
        }
        
        $url = "http://216.48.190.195:5001/mark?url2=" . urlencode($capturedImageUrl);

        try {
            $curl = curl_init();
            
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
            ));

            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $curlError = curl_errno($curl);
            $curlErrorMessage = curl_error($curl);

            curl_close($curl);

            if ($curlError) {
                throw new Exception("Connection failed: $curlErrorMessage", 500);
            }

            // Handle different HTTP status codes
            if ($httpCode === 500) {
                return ['marked' => false, 'error' => 'No face recognised in the image', 'error_code' => 500, 'is_pending' => false];
            }

            if ($httpCode === 403) {
                return ['marked' => false, 'error' => 'Access denied. Please check your permissions.', 'error_code' => 403, 'is_pending' => false];
            }

            if ($httpCode !== 200) {
                return ['marked' => false, 'error' => "HTTP Error: Received status code $httpCode", 'error_code' => $httpCode, 'is_pending' => false];
            }

            // Check for successful marking
            if (stripos($response, "Marked") !== false) {
                return ['marked' => true, 'response' => $response, 'is_pending' => false];
            }
            
            // Check for pending status
            if (stripos($response, "Pending") !== false) {
                return [
                    'marked' => false, 
                    'error' => $response, 
                    'error_code' => 202,
                    'is_pending' => true,
                    'pending_message' => 'Attendance marking is currently pending. Please try again in a few moments or contact support if the issue persists.'
                ];
            }
            
            return ['marked' => false, 'error' => 'Attendance Marking failed: ' . $response, 'error_code' => 412, 'is_pending' => false];
            
        } catch (Exception $e) {
            return $this->verifyFaceMatchCurl($capturedImageUrl);
        }
    }

    private function verifyFaceMatchCurl($capturedImageUrl) {
        $encodedUrl = urlencode($capturedImageUrl);
        
        $url = sprintf('%s/mark?url2=%s', 
            self::MIDDLEWARE_ENDPOINT,
            $encodedUrl
        );
        
        $curl = curl_init();
        
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_TIMEOUT => self::REQUEST_TIMEOUT,
            CURLOPT_CONNECTTIMEOUT => self::CONNECTION_TIMEOUT,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER => [
                'Accept: */*',
                'User-Agent: curl',
                'Connection: keep-alive'
            ]
        ]);
        
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_errno($curl);
        $curlErrorMessage = curl_error($curl);
        
        curl_close($curl);
        
        if ($curlError) {
            throw new Exception(sprintf(
                "Connection failed (Error #%d): %s", 
                $curlError,
                $curlErrorMessage
            ), 500);
        }

        // Handle different HTTP status codes
        if ($httpCode === 500) {
            return ['marked' => false, 'error' => 'No face recognised in the image', 'error_code' => 500, 'is_pending' => false];
        }

        if ($httpCode === 403) {
            return ['marked' => false, 'error' => 'Access denied. Please check your permissions.', 'error_code' => 403, 'is_pending' => false];
        }

        if ($httpCode !== 200) {
            return ['marked' => false, 'error' => "HTTP Error: Received status code $httpCode. Response: $response", 'error_code' => $httpCode, 'is_pending' => false];
        }
        
        // Check for successful marking
        if (stripos($response, "marked") !== false) {
            return ['marked' => true, 'response' => $response, 'is_pending' => false];
        }
        
        // Check for pending status
        if (stripos($response, "pending") !== false) {
            return [
                'marked' => false, 
                'error' => $response, 
                'error_code' => 202,
                'is_pending' => true,
                'pending_message' => 'Attendance marking is currently pending. This may be due to system processing delays. Please wait a moment and try again, or contact support if the issue continues.'
            ];
        }
        
        return ['marked' => false, 'error' => 'Face recognition failed: ' . $response, 'error_code' => 412, 'is_pending' => false];
    }

    private function extractEmployeeIdFromResponse($response) {
        if (preg_match('/Employee ID: ([A-Za-z0-9]+)/', $response, $matches)) {
            return $matches[1]; 
        }
        return null;
    }

    private function getEmployeeDetails($employeeId) {
        global $adb;
        
        $query = "SELECT * FROM vtiger_serviceengineer 
                 WHERE badge_no = ?";
        $result = $adb->pquery($query, array($employeeId));
        
        if ($adb->num_rows($result) == 0) {
            throw new Exception('Employee not found');
        }
        
        // Fetch employee data
        $employee = array();
        $employee['serviceengineerid'] = '36x'.$adb->query_result($result, 0, 'serviceengineerid');
        $employee['name'] = $adb->query_result($result, 0, 'service_engineer_name');
        $employee['email'] = $adb->query_result($result, 0, 'email');
        $employee['phone'] = $adb->query_result($result, 0, 'phone');
        $employee['role'] = $adb->query_result($result, 0, 'sub_service_manager_role');
        $employee['badge_no'] = $adb->query_result($result, 0, 'badge_no');
        
        return $employee;
    }
    
    private function getEmployeeAttendance($serviceEngineerCrmId) {
        global $adb;

        // Extract numeric ID from CRM ID format (e.g., '36x123' -> 123)
        $serviceEngineerId = intval(str_replace('36x', '', $serviceEngineerCrmId));
        $today = date('Y-m-d');

        // Only fetch today's attendance record
        $query = "SELECT 
                    attendanceid, 
                    DATE_FORMAT(atten_signin, '%Y-%m-%d') as signin_date,
                    atten_signintime, 
                    DATE_FORMAT(atten_signoutdate, '%Y-%m-%d') as signout_date, 
                    atten_signouttime, 
                    atten_no
                FROM vtiger_attendance 
                WHERE serviceengineerid = ? 
                AND DATE(atten_signin) = ?
                ORDER BY atten_signintime DESC
                LIMIT 1";

        $result = $adb->pquery($query, array($serviceEngineerId, $today));
        $numRows = $adb->num_rows($result);

        if ($numRows == 0) {
            return null;
        }

        $attendanceRecords = [];

        for ($i = 0; $i < $numRows; $i++) {
            $attendanceId = $adb->query_result($result, $i, 'attendanceid');
            $signinDate = $adb->query_result($result, $i, 'signin_date');

            $record = [];
            $record['attendanceid'] = "72x" . $attendanceId;
            $record['signin_date'] = $signinDate;
            $record['signin_time'] = $adb->query_result($result, $i, 'atten_signintime');
            $record['signout_date'] = $adb->query_result($result, $i, 'signout_date');
            $record['signout_time'] = $adb->query_result($result, $i, 'atten_signouttime');

            // Get today's break details
            $breakDetails = $this->getBreakDetails($attendanceId, $signinDate);
            $record['break_details'] = $breakDetails ?: null;

            // Determine attendance status
            $record['status'] = $this->calculateAttendanceStatus($record, $breakDetails);

            $attendanceRecords[] = $record;
        }

        return !empty($attendanceRecords) ? $attendanceRecords : null;
    }

    /**
     * Get break details for a specific attendance record
     */
    private function getBreakDetails($attendanceId, $breakDate) {
        global $adb;
        
        $query = "SELECT 
                    breakinoutid, 
                    break_in_time, 
                    break_out_time, 
                    break_duration, 
                    break_no
                  FROM vtiger_breakinout
                  INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = breakinoutid
                  WHERE vtiger_crmentity.deleted = 0
                  AND attendanceid = ? 
                  AND break_date = ?
                  ORDER BY break_in_time ASC";
                  
        $result = $adb->pquery($query, array($attendanceId, $breakDate));
        $numRows = $adb->num_rows($result);
        
        if ($numRows == 0) {
            return null;
        }
        
        $breakRecords = array();
        
        for ($i = 0; $i < $numRows; $i++) {
            $breakRecord = array();
            $breakRecord['breakinoutid'] = '165x'.$adb->query_result($result, $i, 'breakinoutid');
            $breakRecord['break_no'] = $adb->query_result($result, $i, 'break_no');
            $breakRecord['break_in_time'] = $adb->query_result($result, $i, 'break_in_time');
            $breakRecord['break_out_time'] = $adb->query_result($result, $i, 'break_out_time');
            $breakRecord['break_duration'] = $adb->query_result($result, $i, 'break_duration');
            
            $breakRecords[] = $breakRecord;
        }
        
        return $breakRecords;
    }
    
    /**
     * Calculate attendance status considering multiple breaks
     */
    private function calculateAttendanceStatus($record, $breakDetails = null) {
        $currentDate = date('Y-m-d');
        $currentTime = date('H:i:s');
        
        // Check if the record is for today
        if ($record['signin_date'] == $currentDate) {
            // If signout time exists, the day is completed
            if (!empty($record['signout_time']) && $record['signout_time'] != '00:00:00') {
                return 'Completed';
            }
            
            // Check if on break (if there's an active break with in_time but no out_time)
            if ($breakDetails) {
                foreach ($breakDetails as $break) {
                    if (!empty($break['break_in_time']) && 
                        (empty($break['break_out_time']) || $break['break_out_time'] == '00:00:00')) {
                        return 'On Break';
                    }
                }
            }
            
            // Otherwise, working
            return 'Working';
        } else {
            // For past days
            if (!empty($record['signout_time']) && $record['signout_time'] != '00:00:00') {
                return 'Completed';
            } else {
                return 'Incomplete';
            }
        }
    }
    
    private function uploadImage($file) {
        global $root_directory;
        $baseDir = $root_directory.'storage/';
        $subDir = date('Y/F/\w\e\e\kW/');
        $uploadDir = $baseDir . $subDir;

        if (!file_exists($uploadDir) && !mkdir($uploadDir, 0755, true)) {
            throw new Exception('Failed to create upload directory: ' . $uploadDir);
        }

        $originalFileName = $file['name'];
        $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);
        $hashedFileName = md5(uniqid()) . '.' . $fileExtension;
        $uploadPath = $uploadDir . $hashedFileName;

        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            throw new Exception('Failed to upload image');
        }

        $relativePath = 'storage/' . $subDir;
        $publicUrl =  $relativePath . $hashedFileName;

        return $publicUrl;
    }

    function requireLogin() {
        return true;
    }
}