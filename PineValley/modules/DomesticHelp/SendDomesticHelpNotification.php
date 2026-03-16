<?php

/**
 * Get owner/tenant users for a specific domestic help based on helper_flat_relation
 */
function getOwnersTenantsForDomesticHelp($domesticHelpId) {
    global $adb;
    $userIds = array();
    
    // Get all owners/tenants related to this domestic help through the junction table
    $query = "SELECT DISTINCT hfr.owner_id, vo.owntenant_email, vo.owntenant_role
              FROM vtiger_helper_flat_relation hfr
              INNER JOIN vtiger_owner vo ON hfr.owner_id = vo.ownerid
              WHERE hfr.helper_id = ? AND hfr.status = 1";
    
    $result = $adb->pquery($query, array($domesticHelpId));
    
    while ($row = $adb->fetch_array($result)) {
        // Get user ID from email
        $userQuery = "SELECT vu.id FROM vtiger_users vu 
                      WHERE vu.email1 = ? AND vu.status = 'Active'";
        $userResult = $adb->pquery($userQuery, array($row['owntenant_email']));
        
        if ($adb->num_rows($userResult) > 0) {
            $userId = $adb->query_result($userResult, 0, 'id');
            $userIds[] = $userId;
        }
    }
    
    return array_unique($userIds);
}

/**
 * Get facility manager users
 */
function getManagerRole() {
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
function getSecurityRole() {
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

function getUserrDeviceIdd($userId) {
    global $adb;
        $sql = 'SELECT deviceid FROM vtiger_mobilenotifiaction WHERE userid=? AND is_active=1 AND deviceid IS NOT NULL AND deviceid != ""';
        $result = $adb->pquery($sql, array($userId));

        $deviceIds = [];
        while ($row = $adb->fetch_array($result)) {
            $deviceIds[] = $row['deviceid'];
        }
        
        return $deviceIds;
}

function gettFirebaseeAccessToken($keyFilePath) {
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
 * Notify security supervisors when domestic help is Accepted/rejected by facility manager
 */
function notifySecuritySupervisorForDomesticHelp($domesticHelpData) {
    global $root_directory;
    
    try {
        // Only send for Accepted or rejected status
        if (!in_array($domesticHelpData['domhelp_approval_status'], ['Accepted', 'Rejected'])) {
            return false;
        }
        
        require_once $root_directory . 'vendor/autoload.php';
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        
        $domhelpName = $domesticHelpData['domhelp_name'];
        $domhelpType = $domesticHelpData['domhelp_type'];
        $status = strtolower($domesticHelpData['domhelp_approval_status']);
        
        // Check if this notification has already been sent
        $notificationType = 'supervisor_status_' . $status;
        if (hasDomesticHelpNotificationBeenSent($domesticHelpData['domestichelpid'], $notificationType)) {
            error_log("Security supervisor status notification already sent for domestic help ID: " . $domesticHelpData['domestichelpid']);
            return false;
        }
        
        $securitySupervisorIds = getSecurityRole();
        
        if (empty($securitySupervisorIds)) {
            error_log("No security supervisors found");
            return false;
        }
        
        // Get access token for Firebase
        $accessToken = gettFirebaseeAccessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }
        
        $title = "Domestic Help Status Update";
        $body = "$domhelpType $domhelpName has been $status by the facility manager.";
        
        $successCount = 0;
        $totalDevices = 0;
        
        // Send notification to each security supervisor's devices
        foreach ($securitySupervisorIds as $supervisorId) {
            $deviceIds = getUserrDeviceIdd($supervisorId);
            $totalDevices += count($deviceIds);
            
            foreach ($deviceIds as $deviceId) {
                $notificationData = array_merge($domesticHelpData, [
                    'fcmToken' => $deviceId,
                    'title' => $title,
                    'body' => $body
                ]);
                // print_r($notificationData);die();
                
                if (sendDomesticHelpApprovalNotification($notificationData, $accessToken)) {
                    $successCount++;
                }
            }
        }
        
        if ($successCount > 0) {
            recordDomesticHelpNotificationSent($domesticHelpData['domestichelpid'], $notificationType);
            return true;
        }
        
        return false;
        
    } catch (Exception $e) {
        error_log("Error sending notification to security supervisors: " . $e->getMessage());
        return false;
    }
}

/**
 * Check if domestic help notification has already been sent for this status change
 */
function hasDomesticHelpNotificationBeenSent($domesticHelpId, $notificationType) {
    global $adb;
    
    // Check if a notification tracking table exists, if not create it
    $checkTableQuery = "SHOW TABLES LIKE 'vtiger_domestichelp_notifications'";
    $tableResult = $adb->pquery($checkTableQuery, array());
    
    if ($adb->num_rows($tableResult) == 0) {
        // Create the tracking table if it doesn't exist
        $createTableQuery = "CREATE TABLE vtiger_domestichelp_notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            domestichelp_id INT NOT NULL,
            notification_type VARCHAR(50) NOT NULL,
            sent_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_notification (domestichelp_id, notification_type)
        )";
        $adb->pquery($createTableQuery, array());
    }
    
    // Check if notification has been sent
    $query = "SELECT id FROM vtiger_domestichelp_notifications 
              WHERE domestichelp_id = ? AND notification_type = ?";
    $result = $adb->pquery($query, array($domesticHelpId, $notificationType));
    
    return ($adb->num_rows($result) > 0);
}

/**
 * Record that domestic help notification has been sent
 */
function recordDomesticHelpNotificationSent($domesticHelpId, $notificationType) {
    global $adb;
    
    $query = "INSERT INTO vtiger_domestichelp_notifications (domestichelp_id, notification_type) 
              VALUES (?, ?) 
              ON DUPLICATE KEY UPDATE sent_time = CURRENT_TIMESTAMP";
    $adb->pquery($query, array($domesticHelpId, $notificationType));
}

/**
 * Send push notification for domestic help approval request to facility managers (no action buttons)
 */
function sendDomesticHelpApprovalNotification($domesticHelpData, $accessToken) {
    $firebase_api_url = 'https://fcm.googleapis.com/v1/projects/biz-infra-eye/messages:send';

    $notificationData = array(
        "message" => array(
            "token" => $domesticHelpData['fcmToken'],
            "data" => array(
                "custom_title" => $domesticHelpData['title'],
                "custom_body" => $domesticHelpData['body'],
                "sound" => "notification_ring",
                "vibration" => "true",
                "priority" => "high",
                "playSound" => "true",
                "is_critical" => "0",
                "autoDismissible" => "true",
                "category" => "info",
                "noti_type" => "domestichelp_approval_request",
                "record_id" => (string)"93x".$domesticHelpData['domestichelpid'],
                "domhelp_name" => $domesticHelpData['domhelp_name'],
                "domhelp_number" => $domesticHelpData['domhelp_number'],
                "domhelp_type" => $domesticHelpData['domhelp_type'],
                "domhelp_approval_status" => $domesticHelpData['domhelp_approval_status'],
                "assigned_user_id" => $domesticHelpData['smcreatorid']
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
 * Notify facility managers when domestic help is created and needs approval
 */
function notifyFacilityManagerForApproval($domesticHelpData) {
    global $root_directory;
    
    try {
        // Only send if status is "Pending"
        if ($domesticHelpData['domhelp_approval_status'] !== 'Pending') {
            return false;
        }
        
        require_once $root_directory . 'vendor/autoload.php';
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        
        $domhelpName = $domesticHelpData['domhelp_name'];
        $domhelpType = $domesticHelpData['domhelp_type'];
        
        // Check if this notification has already been sent
        $notificationType = 'approval_request';
        if (hasDomesticHelpNotificationBeenSent($domesticHelpData['domestichelpid'], $notificationType)) {
            error_log("Approval notification already sent for domestic help ID: " . $domesticHelpData['domestichelpid']);
            return false;
        }
        
        $facilityManagerIds = getManagerRole();
        
        if (empty($facilityManagerIds)) {
            error_log("No facility managers found");
            return false;
        }
        
        // Get access token for Firebase
        $accessToken = gettFirebaseeAccessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }
        
        $title = "Domestic Help Approval Required";
        $body = "$domhelpType $domhelpName added and needs approval.";
        
        $successCount = 0;
        $totalDevices = 0;
        
        // Send notification to each facility manager's devices
        foreach ($facilityManagerIds as $managerId) {
            $deviceIds = getUserrDeviceIdd($managerId);
            $totalDevices += count($deviceIds);
            
            foreach ($deviceIds as $deviceId) {
                $notificationData = array_merge($domesticHelpData, [
                    'fcmToken' => $deviceId,
                    'title' => $title,
                    'body' => $body
                ]);
                
                if (sendDomesticHelpApprovalNotification($notificationData, $accessToken)) {
                    $successCount++;
                }
            }
        }
        
        if ($successCount > 0) {
            recordDomesticHelpNotificationSent($domesticHelpData['domestichelpid'], $notificationType);
            return true;
        }
        
        return false;
        
    } catch (Exception $e) {
        error_log("Error sending domestic help approval notification: " . $e->getMessage());
        return false;
    }
}

/**
 * Main function for sending domestic help notifications
 */
function SendDomesticHelpNotification($entityData) {
    global $adb, $root_directory;
    $notificationsSent = false;

    try {
        $recordInfo = $entityData->{'data'};
        $id = $recordInfo['id'];
        $id = explode('x', $id);
        $id = $id[1];
        
        // Query to get domestic help data with inout information
        $query = "SELECT dh.*, c.smcreatorid, io.inout_allow_in_time, io.inout_allow_out_time 
                  FROM vtiger_domestichelp dh
                  INNER JOIN vtiger_crmentity c ON c.crmid = dh.domestichelpid 
                  LEFT JOIN vtiger_inout io ON dh.domestichelpid = io.domestichelpid
                  WHERE dh.domestichelpid = ?";

        $result = $adb->pquery($query, array($id));

        if ($adb->num_rows($result) <= 0) {
            error_log("Domestic help record not found: $id");
            return false;
        }
        
        $domesticHelpData = $adb->fetch_array($result);
        // print_r($domesticHelpData);die();
        
        // CONDITION 1: Domestic help created and needs approval
        if ($domesticHelpData['domhelp_approval_status'] === 'Pending') {
            $approvalNotificationSent = notifyFacilityManagerForApproval($domesticHelpData);
            $notificationsSent = $approvalNotificationSent || $notificationsSent;
        }
        
        // CONDITION 2: Domestic help Accepted/rejected by facility manager - notify security supervisor
        if (in_array($domesticHelpData['domhelp_approval_status'], ['Accepted', 'Rejected'])) {
            $supervisorNotificationSent = notifySecuritySupervisorForDomesticHelp($domesticHelpData);
            $notificationsSent = $supervisorNotificationSent || $notificationsSent;
        }
        
        return $notificationsSent;
        
    } catch (Exception $e) {
        error_log("Error in SendDomesticHelpNotification: " . $e->getMessage());
        return false;
    }
}

?>