<?php

// function getFirrebaseAcessToken($keyFilePath) {
//     $key = json_decode(file_get_contents($keyFilePath), true);

//     $header = [
//         'alg' => 'RS256',
//         'typ' => 'JWT'
//     ];
    
//     $time = time();
//     $claim = [
//         'iss' => $key['client_email'],
//         'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
//         'aud' => $key['token_uri'],
//         'exp' => $time + 3600,
//         'iat' => $time
//     ];

//     $base64_header = rtrim(strtr(base64_encode(json_encode($header)), '+/', '-_'), '=');
//     $base64_claim = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');

//     $key_data = openssl_pkey_get_private($key['private_key']);
//     openssl_sign(
//         $base64_header . '.' . $base64_claim,
//         $signature,
//         $key_data,
//         'SHA256'
//     );
//     $base64_signature = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
    
//     $jwt = $base64_header . '.' . $base64_claim . '.' . $base64_signature;
    
//     $ch = curl_init();
//     curl_setopt($ch, CURLOPT_URL, $key['token_uri']);
//     curl_setopt($ch, CURLOPT_POST, true);
//     curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
//         'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
//         'assertion' => $jwt
//     ]));
    
//     $response = curl_exec($ch);
//     curl_close($ch);
    
//     $data = json_decode($response, true);
//     if (isset($data['access_token'])) {
//         return $data['access_token'];
//     } else {
//         error_log('Failed to get Firebase access token: ' . $response);
//         return null;
//     }
// }

// function SendEmpNotificationToDevice($fcmToken, $title, $body, $employeeData, $accessToken) {
//     $firebase_api_url = 'https://fcm.googleapis.com/v1/projects/biz-infra-eye/messages:send';

//     $notificationData = array(
//         "message" => array(
//             "token" => $fcmToken,
//             "data" => array(
//                 "custom_title" => $title,
//                 "custom_body" => $body,
//                 "sound" => "notification_ring",
//                 "vibration" => "true",
//                 "priority" => "high",
//                 "playSound" => "true",
//                 "is_critical" => "0",
//                 "autoDismissible" => "true",
//                 "category" => "info",
//                 "noti_type" => "employee_registration",
//                 "record_id" => $employeeData['record_id'],
//                 "badge_no" => $employeeData['badge_no'],
//                 "service_engineer_name" => $employeeData['service_engineer_name'],
//                 "sub_service_manager_role" => $employeeData['sub_service_manager_role'],
//                 "phone" => $employeeData['phone'],
//                 "email" => $employeeData['email']
//             )
//         )
//     );

//     $jsonData = json_encode($notificationData);
//     // print_r($jsonData);die();

//     $ch = curl_init();
//     curl_setopt($ch, CURLOPT_URL, $firebase_api_url);
//     curl_setopt($ch, CURLOPT_POST, true);
//     curl_setopt($ch, CURLOPT_HTTPHEADER, array(
//         'Authorization: Bearer ' . $accessToken,
//         'Content-Type: application/json',
//     ));
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
    
//     $result = curl_exec($ch);

//     if ($result === false) {
//         error_log('FCM Curl Error: ' . curl_error($ch));
//         curl_close($ch);
//         return false;
//     }
    
//     curl_close($ch);
    
//     return true;
// }

// function getUserDeviceId($userId) {
//     global $adb;
//     $sql = 'SELECT deviceid FROM vtiger_mobilenotifiaction WHERE userid=?';
//     $result = $adb->pquery($sql, array($userId));

//     $deviceIds = [];
//     while ($row = $adb->fetch_array($result)) {
//         $deviceIds[] = $row['deviceid'];
//     }
    
//     return $deviceIds;
// }

// function SendEmpNotification($entityData) {
//     // print_r("Hiiii");die();
//     global $adb, $root_directory;
    
//     try {

//         $recordInfo = $entityData->data;
//         $id = $recordInfo['id'];
        
//         $numericId = explode('x', $id);
//         $numericId = isset($numericId[1]) ? $numericId[1] : $id;

//         // Get Facility Manager users
//         $query = "SELECT vtiger_users.id      
//                  FROM vtiger_users     
//                  JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid     
//                  JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid     
//                  WHERE vtiger_role.rolename = 'Facility Manager'";

//         $result = $adb->pquery($query, array());

//         if ($adb->num_rows($result) <= 0) {
//             error_log("No users found with Facility Manager role");
//             return false;
//         }

//         // Get Firebase access token
//         $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        
//         $accessToken = getFirrebaseAcessToken($keyFilePath);
//         if (!$accessToken) {
//             error_log("Failed to get Firebase access token");
//             return false;
//         }

//         // Prepare notification data using the data from entityData
//         $title = "New Employee Registered Need Approval";
//         $body = "New employee " . $recordInfo['service_engineer_name'] . " needs approval";
        
//         $employeePayload = array(
//             'record_id' => $recordInfo['id'],
//             'service_engineer_name' => $recordInfo['service_engineer_name'],
//             'sub_service_manager_role' => $recordInfo['sub_service_manager_role'],
//             'badge_no' => $recordInfo['badge_no'],
//             'phone' => $recordInfo['phone'],
//             'email' => isset($recordInfo['email']) ? $recordInfo['email'] : '',
//             'approval_status' => $recordInfo['approval_status'],
//             'assigned_user_id' => $recordInfo['assigned_user_id']
//         );

//         $successCount = 0;
//         $totalDevices = 0;

//         // Send notification to all Facility Manager users
//         while ($row = $adb->fetch_array($result)) {
//             $user_id = $row['id'];
//             $deviceIds = getUserDeviceId($user_id);
            
//             if (!empty($deviceIds)) {
//                 $totalDevices += count($deviceIds);
                
//                 foreach ($deviceIds as $deviceId) {
//                     if (SendEmpNotificationToDevice($deviceId, $title, $body, $employeePayload, $accessToken)) {
//                         $successCount++;
//                     }
//                 }
//             }
//         }

//         // var_dump("Employee notification sent: $successCount out of $totalDevices devices");die();
//         return ($successCount > 0);
        
//     } catch (Exception $e) {
//         error_log("Error sending employee notification: " . $e->getMessage());
//         return false;
//     }
// }

// ?>


<?php

function getFirrebaseAcessToken($keyFilePath) {
    $key = json_decode(file_get_contents($keyFilePath), true);

    $header = [
        'alg' => 'RS256',
        'typ' => 'JWT'
    ];
    
    $time = time();
    $claim = [
        'iss' => $key['client_email'],
        'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
        'aud' => $key['token_uri'],
        'exp' => $time + 3600,
        'iat' => $time
    ];

    $base64_header = rtrim(strtr(base64_encode(json_encode($header)), '+/', '-_'), '=');
    $base64_claim = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');

    $key_data = openssl_pkey_get_private($key['private_key']);
    openssl_sign(
        $base64_header . '.' . $base64_claim,
        $signature,
        $key_data,
        'SHA256'
    );
    $base64_signature = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
    
    $jwt = $base64_header . '.' . $base64_claim . '.' . $base64_signature;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $key['token_uri']);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion' => $jwt
    ]));
    
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    if (isset($data['access_token'])) {
        return $data['access_token'];
    } else {
        error_log('Failed to get Firebase access token: ' . $response);
        return null;
    }
}

/**
 * Get facility manager users
 */
function getFacilityManagerUsers() {
    global $adb;
    $userIds = array();
    $query = "SELECT vtiger_users.id
              FROM vtiger_users
              JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid
              JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid
              WHERE vtiger_role.rolename = 'Facility Manager'";

    $result = $adb->pquery($query, array());
    
    while ($row = $adb->fetch_array($result)) {
        $userIds[] = $row['id'];
    }
    
    return $userIds;
}

/**
 * Get security supervisor users
 */
function getSecuritySupervisorUsers() {
    global $adb;
    $userIds = array();
    $query = "SELECT vtiger_users.id
              FROM vtiger_users
              JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid
              JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid
              WHERE vtiger_role.rolename = 'Security Supervisor'";

    $result = $adb->pquery($query, array());
    
    while ($row = $adb->fetch_array($result)) {
        $userIds[] = $row['id'];
    }
    
    return $userIds;
}

/**
 * Get super admin users
 */
function getSuperAdminUsers() {
    global $adb;
    $userIds = array();
    $query = "SELECT vtiger_users.id
              FROM vtiger_users
              JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid
              JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid
              WHERE vtiger_role.rolename = 'Super Admin'";

    $result = $adb->pquery($query, array());
    
    while ($row = $adb->fetch_array($result)) {
        $userIds[] = $row['id'];
    }
    
    return $userIds;
}

function getUserDeviceId($userId) {
    global $adb;
    $sql = 'SELECT deviceid FROM vtiger_mobilenotifiaction WHERE userid=? AND is_active=1 AND deviceid IS NOT NULL AND deviceid != ""';
    $result = $adb->pquery($sql, array($userId));

    $deviceIds = [];
    while ($row = $adb->fetch_array($result)) {
        $deviceIds[] = $row['deviceid'];
    }
    
    return $deviceIds;
}

/**
 * Check if employee notification has already been sent for this status change
 */
function hasEmployeeNotificationBeenSent($employeeId, $notificationType) {
    global $adb;
    
    // Check if a notification tracking table exists, if not create it
    $checkTableQuery = "SHOW TABLES LIKE 'vtiger_employee_notifications'";
    $tableResult = $adb->pquery($checkTableQuery, array());
    
    if ($adb->num_rows($tableResult) == 0) {
        // Create the tracking table if it doesn't exist
        $createTableQuery = "CREATE TABLE vtiger_employee_notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id INT NOT NULL,
            notification_type VARCHAR(50) NOT NULL,
            sent_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_notification (employee_id, notification_type)
        )";
        $adb->pquery($createTableQuery, array());
    }
    
    // Check if notification has been sent
    $query = "SELECT id FROM vtiger_employee_notifications 
              WHERE employee_id = ? AND notification_type = ?";
    $result = $adb->pquery($query, array($employeeId, $notificationType));
    
    return ($adb->num_rows($result) > 0);
}

/**
 * Record that employee notification has been sent
 */
function recordEmployeeNotificationSent($employeeId, $notificationType) {
    global $adb;
    
    $query = "INSERT INTO vtiger_employee_notifications (employee_id, notification_type) 
              VALUES (?, ?) 
              ON DUPLICATE KEY UPDATE sent_time = CURRENT_TIMESTAMP";
    $adb->pquery($query, array($employeeId, $notificationType));
}

/**
 * Send employee notification to device
 */
function SendEmpNotificationToDevice($fcmToken, $title, $body, $employeeData, $accessToken) {
    $firebase_api_url = 'https://fcm.googleapis.com/v1/projects/biz-infra-eye/messages:send';

    $notificationData = array(
        "message" => array(
            "token" => $fcmToken,
            "data" => array(
                "custom_title" => $title,
                "custom_body" => $body,
                "sound" => "notification_ring",
                "vibration" => "true",
                "priority" => "high",
                "playSound" => "true",
                "is_critical" => "0",
                "autoDismissible" => "true",
                "category" => "info",
                "noti_type" => "employee_registration",
                "record_id" => $employeeData['record_id'],
                "badge_no" => $employeeData['badge_no'],
                "service_engineer_name" => $employeeData['service_engineer_name'],
                "sub_service_manager_role" => $employeeData['sub_service_manager_role'],
                "phone" => $employeeData['phone'],
                "email" => $employeeData['email'],
                "approval_status" => $employeeData['approval_status']
            )
        )
    );

    $jsonData = json_encode($notificationData);
    // print_r($jsonData);die();

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $firebase_api_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Authorization: Bearer ' . $accessToken,
        'Content-Type: application/json',
    ));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
    
    $result = curl_exec($ch);

    if ($result === false) {
        error_log('FCM Curl Error: ' . curl_error($ch));
        curl_close($ch);
        return false;
    }
    
    curl_close($ch);
    
    return true;
}

/**
 * Notify facility managers when new employee is registered and needs approval
 */
function notifyFacilityManagerForEmployeeApproval($employeeData) {
    global $root_directory;
    
    try {
        // Only send if status is "Pending"
        if ($employeeData['approval_status'] !== 'Pending') {
            return false;
        }
        
        $employeeName = $employeeData['service_engineer_name'];
        $employeeRole = $employeeData['sub_service_manager_role'];
        
        // Check if this notification has already been sent
        $numericId = explode('x', $employeeData['id']);
        $numericId = isset($numericId[1]) ? $numericId[1] : $employeeData['id'];
        $notificationType = 'approval_request';
        
        if (hasEmployeeNotificationBeenSent($numericId, $notificationType)) {
            error_log("Approval notification already sent for employee ID: " . $numericId);
            return false;
        }
        
        $facilityManagerIds = getFacilityManagerUsers();
        
        if (empty($facilityManagerIds)) {
            error_log("No facility managers found");
            return false;
        }
        
        // Get Firebase access token
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        $accessToken = getFirrebaseAcessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }
        
        $title = "New Employee Registered Need Approval";
        $body = "New employee $employeeName ($employeeRole) needs approval";
        
        $employeePayload = array(
            'record_id' => $employeeData['id'],
            'service_engineer_name' => $employeeData['service_engineer_name'],
            'sub_service_manager_role' => $employeeData['sub_service_manager_role'],
            'badge_no' => $employeeData['badge_no'],
            'phone' => $employeeData['phone'],
            'email' => isset($employeeData['email']) ? $employeeData['email'] : '',
            'approval_status' => $employeeData['approval_status']
        );
        
        $successCount = 0;
        $totalDevices = 0;
        
        // Send notification to each facility manager's devices
        foreach ($facilityManagerIds as $managerId) {
            $deviceIds = getUserDeviceId($managerId);
            $totalDevices += count($deviceIds);
            
            foreach ($deviceIds as $deviceId) {
                if (SendEmpNotificationToDevice($deviceId, $title, $body, $employeePayload, $accessToken)) {
                    $successCount++;
                }
            }
        }
        
        if ($successCount > 0) {
            recordEmployeeNotificationSent($numericId, $notificationType);
            return true;
        }
        
        return false;
        
    } catch (Exception $e) {
        error_log("Error sending employee approval notification: " . $e->getMessage());
        return false;
    }
}

/**
 * Notify security supervisors, facility managers and super admins when employee is Accepted/Rejected
 */
function notifyStakeholdersForEmployeeStatus($employeeData) {
    global $root_directory;
    
    try {
        // Only send for Accepted or Rejected status
        if (!in_array($employeeData['approval_status'], ['Accepted', 'Rejected'])) {
            return false;
        }
        
        $employeeName = $employeeData['service_engineer_name'];
        $employeeRole = $employeeData['sub_service_manager_role'];
        $approvalstatus = strtolower($employeeData['approval_status']);

        if($approvalstatus == 'accepted'){
            $status = 'enrolled';
        }
        else{
            $status = 'rejected';
        }
        
        // Check if this notification has already been sent
        $numericId = explode('x', $employeeData['id']);
        $numericId = isset($numericId[1]) ? $numericId[1] : $employeeData['id'];
        $notificationType = 'status_update_' . $status;
        
        if (hasEmployeeNotificationBeenSent($numericId, $notificationType)) {
            error_log("Status notification already sent for employee ID: " . $numericId);
            return false;
        }
        
        // Get all stakeholder user IDs
        $securitySupervisorIds = getSecuritySupervisorUsers();
        $facilityManagerIds = getFacilityManagerUsers();
        $superAdminIds = getSuperAdminUsers();
        
        // Combine all user IDs
        $allUserIds = array_merge($securitySupervisorIds, $facilityManagerIds, $superAdminIds);
        
        if (empty($allUserIds)) {
            error_log("No stakeholders found to notify");
            return false;
        }
        
        // Get Firebase access token
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        $accessToken = getFirrebaseAcessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }
        
        $title = "Employee Status Update";
        $body = "Employee $employeeName ($employeeRole) has been $status by the facility manager.";
        
        $employeePayload = array(
            'record_id' => $employeeData['id'],
            'service_engineer_name' => $employeeData['service_engineer_name'],
            'sub_service_manager_role' => $employeeData['sub_service_manager_role'],
            'badge_no' => $employeeData['badge_no'],
            'phone' => $employeeData['phone'],
            'email' => isset($employeeData['email']) ? $employeeData['email'] : '',
            'approval_status' => $employeeData['approval_status']
        );
        
        $successCount = 0;
        $totalDevices = 0;
        
        // Send notification to all stakeholders' devices
        foreach ($allUserIds as $userId) {
            $deviceIds = getUserDeviceId($userId);
            $totalDevices += count($deviceIds);
            
            foreach ($deviceIds as $deviceId) {
                if (SendEmpNotificationToDevice($deviceId, $title, $body, $employeePayload, $accessToken)) {
                    $successCount++;
                }
            }
        }
        
        if ($successCount > 0) {
            recordEmployeeNotificationSent($numericId, $notificationType);
            return true;
        }
        
        return false;
        
    } catch (Exception $e) {
        error_log("Error sending employee status notification: " . $e->getMessage());
        return false;
    }
}

/**
 * Main function for sending employee notifications - Enhanced version
 */
function SendEmpNotification($entityData) {
    global $adb, $root_directory;
    
    try {
        $recordInfo = $entityData->data;
        $id = $recordInfo['id'];
        
        $numericId = explode('x', $id);
        $numericId = isset($numericId[1]) ? $numericId[1] : $id;

        // Prepare employee data for notifications
        $employeeData = array(
            'id' => $recordInfo['id'],
            'service_engineer_name' => $recordInfo['service_engineer_name'],
            'sub_service_manager_role' => $recordInfo['sub_service_manager_role'],
            'badge_no' => $recordInfo['badge_no'],
            'phone' => $recordInfo['phone'],
            'email' => isset($recordInfo['email']) ? $recordInfo['email'] : '',
            'approval_status' => $recordInfo['approval_status'],
            'assigned_user_id' => $recordInfo['assigned_user_id']
        );

        $notificationsSent = false;

        // SCENARIO 1: New employee registered and needs approval (notify facility managers)
        if ($employeeData['approval_status'] === 'Pending') {
            $approvalNotificationSent = notifyFacilityManagerForEmployeeApproval($employeeData);
            $notificationsSent = $approvalNotificationSent || $notificationsSent;
        }
        
        // SCENARIO 2: Employee accepted/rejected by facility manager 
        // (notify security supervisors, facility managers, and super admins)
        if (in_array($employeeData['approval_status'], ['Accepted', 'Rejected'])) {
            $statusNotificationSent = notifyStakeholdersForEmployeeStatus($employeeData);
            $notificationsSent = $statusNotificationSent || $notificationsSent;
        }

        return $notificationsSent;
        
    } catch (Exception $e) {
        error_log("Error in SendEmpNotification: " . $e->getMessage());
        return false;
    }
}

?>