<?php

/**
 * Get facility manager users
 */
function getManagersRole() {
    global $adb;
    $userIds = array();
    $query = "SELECT vtiger_users.id
              FROM vtiger_users
              JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid
              JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid
              WHERE vtiger_role.rolename = 'Facility Manager' 
              AND vtiger_users.status = 'Active'";

    $result = $adb->pquery($query, array());
    
    while ($row = $adb->fetch_array($result)) {
        $userIds[] = $row['id'];
    }
    
    return $userIds;
}

/**
 * Get security supervisor users
 */
function getSecuritysRole() {
    global $adb;
    $userIds = array();
    $query = "SELECT vtiger_users.id
              FROM vtiger_users
              JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid
              JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid
              WHERE vtiger_role.rolename = 'Security Supervisor' 
              AND vtiger_users.status = 'Active'";

    $result = $adb->pquery($query, array());
    
    while ($row = $adb->fetch_array($result)) {
        $userIds[] = $row['id'];
    }
    
    return $userIds;
}

/**
 * Get user device IDs for push notifications
 */
function gettUserDevicceId($userId) {
    global $adb;
    $sql = 'SELECT deviceid FROM vtiger_mobilenotifiaction 
            WHERE userid=? AND is_active=1 AND deviceid IS NOT NULL AND deviceid != ""';
    $result = $adb->pquery($sql, array($userId));

    $deviceIds = [];
    while ($row = $adb->fetch_array($result)) {
        $deviceIds[] = $row['deviceid'];
    }
    
    return $deviceIds;
}

/**
 * Get Firebase access token
 */
function gettFirebbaseeAccessToken($keyFilePath) {
    if (!file_exists($keyFilePath)) {
        error_log("Firebase key file not found: " . $keyFilePath);
        return null;
    }

    $key = json_decode(file_get_contents($keyFilePath), true);
    if (!$key) {
        error_log("Invalid Firebase key file format");
        return null;
    }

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
    if (!$key_data) {
        error_log("Failed to load private key");
        return null;
    }

    $signatureSuccess = openssl_sign(
        $base64_header . '.' . $base64_claim,
        $signature,
        $key_data,
        'SHA256'
    );

    if (!$signatureSuccess) {
        error_log("Failed to sign JWT");
        return null;
    }

    $base64_signature = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
    $jwt = $base64_header . '.' . $base64_claim . '.' . $base64_signature;
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $key['token_uri']);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion' => $jwt
    ]));
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response === false || $httpCode !== 200) {
        error_log('Failed to get Firebase access token. HTTP Code: ' . $httpCode . ', Response: ' . $response);
        return null;
    }
    
    $data = json_decode($response, true);
    if (isset($data['access_token'])) {
        return $data['access_token'];
    } else {
        error_log('Failed to get Firebase access token: ' . $response);
        return null;
    }
}

/**
 * Check if notification has already been sent for specific inout record
 * Modified to use inout record ID instead of date-based checking
 */
function hasHelpNotificationBeenSent($inoutId, $notificationType) {
    global $adb;

    // Check if a notification tracking table exists, if not create it
    $checkTableQuery = "SHOW TABLES LIKE 'vtiger_inout_notifications'";
    $tableResult = $adb->pquery($checkTableQuery, array());
    
    if ($adb->num_rows($tableResult) == 0) {
        // Create the tracking table if it doesn't exist
        $createTableQuery = "CREATE TABLE vtiger_inout_notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            inout_id INT NOT NULL,
            domestichelp_id INT NOT NULL,
            notification_type VARCHAR(50) NOT NULL,
            sent_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_notification (inout_id, notification_type)
        )";
        $adb->pquery($createTableQuery, array());
    }
    
    // Check if notification has been sent for this specific inout record
    $query = "SELECT id FROM vtiger_inout_notifications 
              WHERE inout_id = ? AND notification_type = ?";
    $result = $adb->pquery($query, array($inoutId, $notificationType));
    
    return ($adb->num_rows($result) > 0);
}

/**
 * Record that notification has been sent for specific inout record
 */
function recordHelpNotificationSent($inoutId, $domesticHelpId, $notificationType) {
    global $adb;
    
    $query = "INSERT INTO vtiger_inout_notifications (inout_id, domestichelp_id, notification_type, sent_time) 
              VALUES (?, ?, ?, NOW())
              ON DUPLICATE KEY UPDATE sent_time = NOW()";
    
    $adb->pquery($query, array($inoutId, $domesticHelpId, $notificationType));
}

/**
 * Send push notification via Firebase
 */
function sendHelpNotification($notificationData, $accessToken) {
    $firebase_api_url = 'https://fcm.googleapis.com/v1/projects/biz-infra-eye/messages:send';

    $payload = array(
        "message" => array(
            "token" => $notificationData['fcmToken'],
            "data" => array(
                "custom_title" => $notificationData['title'],
                "custom_body" => $notificationData['body'],
                "sound" => "notification_ring",
                "vibration" => "true",
                "priority" => "high",
                "playSound" => "true",
                "is_critical" => "0",
                "autoDismissible" => "true",
                "category" => "info",
                "noti_type" => "domestichelp_update",
                "record_id" => (string)"95x" . $notificationData['inoutid'],
                "domestichelp_id" => (string)"93x" . $notificationData['domestichelpid'],
                "domhelp_name" => $notificationData['domhelp_name'],
                "domhelp_number" => $notificationData['domhelp_number'] ?? '',
                "domhelp_type" => $notificationData['domhelp_type'],
                "entry_time" => $notificationData['entry_time'] ?? '',
                "exit_time" => $notificationData['exit_time'] ?? '',
                "assigned_user_id" => $notificationData['smcreatorid'] ?? ''
            )
        )
    );

    $jsonData = json_encode($payload);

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
    
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    // Log the response for debugging
    error_log("FCM Response - HTTP Code: $httpCode, Response: $result");
    
    return ($httpCode >= 200 && $httpCode < 300);
}

/**
 * Notify supervisors when domestic help enters society
 * Modified to allow multiple entries per day
 */
function notifyForHelperEntry($inoutData) {
    global $root_directory;
    
    try {
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        
        $domhelpName = $inoutData['domhelp_name'] ?? 'Unknown Helper';
        $domhelpType = $inoutData['domhelp_type'] ?? 'Helper';
        $domesticHelpId = $inoutData['domestichelpid'];
        $inoutId = $inoutData['inoutid'];
        $entryTime = $inoutData['inout_allow_in_time'];
        
        // Check if notification already sent for this specific inout record
        $notificationType = 'entry_notification';
        if (hasHelpNotificationBeenSent($inoutId, $notificationType)) {
            error_log("Entry notification already sent for inout ID: " . $inoutId);
            return false;
        }
        
        // Get Firebase access token
        $accessToken = gettFirebbaseeAccessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token for entry notification");
            return false;
        }
        
        $title = "Domestic Help Entered";
        $body = "$domhelpType $domhelpName has entered the society at " . date('h:i A', strtotime($entryTime)) . ".";
        
        $successCount = 0;
        $totalAttempts = 0;
        
        // Get facility manager user IDs
        $facilityManagerIds = getManagersRole();
        
        // Also get security supervisor IDs if needed
        $securitySupervisorIds = getSecuritysRole();
        
        // Combine both roles for notifications
        $allManagerIds = array_merge($facilityManagerIds, $securitySupervisorIds);
        $allManagerIds = array_unique($allManagerIds); // Remove duplicates
        
        if (empty($allManagerIds)) {
            error_log("No managers found to notify for domestic help entry");
            return false;
        }
        
        // Send notifications
        foreach ($allManagerIds as $userId) {
            $deviceIds = gettUserDevicceId($userId);
            
            foreach ($deviceIds as $deviceId) {
                $notificationData = array_merge($inoutData, [
                    'fcmToken' => $deviceId,
                    'title' => $title,
                    'body' => $body,
                    'entry_time' => $entryTime
                ]);
                
                $totalAttempts++;
                if (sendHelpNotification($notificationData, $accessToken)) {
                    $successCount++;
                }
            }
        }
        
        if ($successCount > 0) {
            recordHelpNotificationSent($inoutId, $domesticHelpId, $notificationType);
            error_log("Entry notification sent successfully. Success: $successCount/$totalAttempts");
            return true;
        }
        
        error_log("Failed to send entry notification. Success: $successCount/$totalAttempts");
        return false;
        
    } catch (Exception $e) {
        error_log("Error sending domestic help entry notification: " . $e->getMessage());
        return false;
    }
}

/**
 * Notify supervisors when domestic help exits society
 * Modified to allow multiple exits per day
 */
function notifyForHelperExit($inoutData) {
    global $root_directory;
    
    try {
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        
        $domhelpName = $inoutData['domhelp_name'] ?? 'Unknown Helper';
        $domhelpType = $inoutData['domhelp_type'] ?? 'Helper';
        $domesticHelpId = $inoutData['domestichelpid'];
        $inoutId = $inoutData['inoutid'];
        $exitTime = $inoutData['inout_allow_out_time'];
        
        // Check if notification already sent for this specific inout record
        $notificationType = 'exit_notification';
        if (hasHelpNotificationBeenSent($inoutId, $notificationType)) {
            error_log("Exit notification already sent for inout ID: " . $inoutId);
            return false;
        }
        
        // Get Firebase access token
        $accessToken = gettFirebbaseeAccessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token for exit notification");
            return false;
        }
        
        $title = "Domestic Help Left";
        $body = "$domhelpType $domhelpName has left the society at " . date('h:i A', strtotime($exitTime)) . ".";
        
        $successCount = 0;
        $totalAttempts = 0;
        
        // Get facility manager user IDs
        $facilityManagerIds = getManagersRole();
        
        // Also get security supervisor IDs if needed
        $securitySupervisorIds = getSecuritysRole();
        
        // Combine both roles for notifications
        $allManagerIds = array_merge($facilityManagerIds, $securitySupervisorIds);
        $allManagerIds = array_unique($allManagerIds); // Remove duplicates
        
        if (empty($allManagerIds)) {
            error_log("No managers found to notify for domestic help exit");
            return false;
        }
        
        // Send notifications
        foreach ($allManagerIds as $userId) {
            $deviceIds = gettUserDevicceId($userId);
            
            foreach ($deviceIds as $deviceId) {
                $notificationData = array_merge($inoutData, [
                    'fcmToken' => $deviceId,
                    'title' => $title,
                    'body' => $body,
                    'exit_time' => $exitTime
                ]);
                
                $totalAttempts++;
                if (sendHelpNotification($notificationData, $accessToken)) {
                    $successCount++;
                }
            }
        }
        
        if ($successCount > 0) {
            recordHelpNotificationSent($inoutId, $domesticHelpId, $notificationType);
            error_log("Exit notification sent successfully. Success: $successCount/$totalAttempts");
            return true;
        }
        
        error_log("Failed to send exit notification. Success: $successCount/$totalAttempts");
        return false;
        
    } catch (Exception $e) {
        error_log("Error sending domestic help exit notification: " . $e->getMessage());
        return false;
    }
}

function SendInoutNotification($entityData) {
    global $adb;
    
    try {
        $recordInfo = $entityData->{'data'};
        $id = $recordInfo['id'];
        $id = explode('x', $id);
        $id = $id[1];
        
        error_log("Processing notification for inout ID: " . $id);
        
        sleep(1);
        
        // Enhanced query with better error handling
        $query = "SELECT dh.*, c.smcreatorid, io.inoutid, io.inout_date, io.inout_allow_in_time, io.inout_allow_out_time 
                  FROM vtiger_inout io
                  INNER JOIN vtiger_crmentity c ON c.crmid = io.inoutid
                  LEFT JOIN vtiger_domestichelp dh ON dh.domestichelpid = io.domestichelpid
                  WHERE io.inoutid = ? AND c.deleted = 0";

        $result = $adb->pquery($query, array($id));

        if ($adb->num_rows($result) <= 0) {
            error_log("Inout record not found or deleted: $id");
            return false;
        }
        
        $inoutData = $adb->fetch_array($result);
        
        error_log("Inout data retrieved: " . print_r($inoutData, true));
        
        if (empty($inoutData['domestichelpid'])) {
            error_log("No domestic help associated with inout record: $id");
            return false;
        }
        
        $notificationsSent = false;
        
        // Helper entering society (has entry time)
        if (!empty($inoutData['inout_allow_in_time'])) {
            error_log("Processing entry notification for domestic help ID: " . $inoutData['domestichelpid']);
            $entryNotificationSent = notifyForHelperEntry($inoutData);
            $notificationsSent = $entryNotificationSent || $notificationsSent;
        }
        
        // Helper leaving society (has exit time)
        if (!empty($inoutData['inout_allow_out_time'])) {
            error_log("Processing exit notification for domestic help ID: " . $inoutData['domestichelpid']);
            $exitNotificationSent = notifyForHelperExit($inoutData);
            $notificationsSent = $exitNotificationSent || $notificationsSent;
        }
        
        if (!$notificationsSent) {
            error_log("No notifications sent. Entry time: " . ($inoutData['inout_allow_in_time'] ?? 'null') . 
                     ", Exit time: " . ($inoutData['inout_allow_out_time'] ?? 'null'));
        }
        
        return $notificationsSent;
        
    } catch (Exception $e) {
        error_log("Error in SendInoutNotification: " . $e->getMessage());
        error_log("Stack trace: " . $e->getTraceAsString());
        return false;
    }
}

?>