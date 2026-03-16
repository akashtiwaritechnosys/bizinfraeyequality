<?php

function getFirebaseAcessToken($keyFilePath) {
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


function SendHelpDeskNotificationToDevice($fcmToken, $title, $body, $ticketData, $accessToken) {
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
                "noti_type" => "ticket_create",
                "record_id" => $ticketData['record_id'],
                "ticket_no" => $ticketData['ticket_no'],
                "tic_description" => $ticketData['tic_description'],
                "tic_pin_location" => $ticketData['tic_pin_location'],
                "ticket_type" => $ticketData['ticket_type'],
                "created_by" => $ticketData['created_by']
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


function getUsrDeviceIds($userId) {
     global $adb;
    $sql = 'SELECT deviceid FROM vtiger_mobilenotifiaction WHERE userid=? AND is_active=1 AND deviceid IS NOT NULL AND deviceid != ""';
    $result = $adb->pquery($sql, array($userId));

    $deviceIds = [];
    while ($row = $adb->fetch_array($result)) {
        $deviceIds[] = $row['deviceid'];
    }
    
    return $deviceIds;
}


function SendHelpDeskNotification($entityData) {
    global $adb, $root_directory;
    
    try {
        // Handle different entity data structures
        if (is_object($entityData) && isset($entityData->data)) {
            $recordInfo = $entityData->data;
        } elseif (is_array($entityData)) {
            $recordInfo = $entityData;
        } else {
            error_log("Invalid entity data structure for HelpDesk notification");
            return false;
        }
        
        $id = $recordInfo['id'];
        $id = explode('x', $id);
        $id = $id[1];

        // Get ticket details
        $ticketQuery = "SELECT n.*, c.smcreatorid, u.last_name as created_by_name 
                       FROM vtiger_troubletickets n
                       INNER JOIN vtiger_crmentity c ON c.crmid = n.ticketid 
                       LEFT JOIN vtiger_users u ON u.id = c.smcreatorid
                       WHERE n.ticketid = ?";
        
        $ticketResult = $adb->pquery($ticketQuery, array($id));
        
        if ($adb->num_rows($ticketResult) <= 0) {
            error_log("Ticket record not found: $id");
            return false;
        }
        
        $ticketData = $adb->fetch_array($ticketResult);
        
        // Remove the debug statement that was blocking execution
        // print_r($ticketData);die(); // REMOVE THIS LINE

        $query = "SELECT vtiger_users.id      
                 FROM vtiger_users     
                 JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid     
                 JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid     
                 WHERE vtiger_role.rolename = 'Facility Manager' 
                 AND vtiger_users.status = 'Active'";

        $result = $adb->pquery($query, array());

        if ($adb->num_rows($result) <= 0) {
            error_log("No users found with Facility Manager roles");
            return false;
        }

        // Get Firebase access token
        require_once $root_directory . 'vendor/autoload.php';
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        
        $accessToken = getFirebaseAcessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }

        // Prepare notification data
        $title = "New Ticket Raised";
        $body = "New Ticket - " . (isset($ticketData['tic_description']) ? $ticketData['tic_description'] : 'New ticket has been posted');
        
        $ticketPayload = array(
            'record_id' => "17x" . $id, 
            'tic_description' => isset($ticketData['tic_description']) ? $ticketData['tic_description'] : '',
            'tic_pin_location' => isset($ticketData['tic_pin_location']) ? $ticketData['tic_pin_location'] : '',
            'ticket_type' => isset($ticketData['tic_type']) ? $ticketData['tic_type'] : '',
            'ticket_no' => isset($ticketData['ticket_no']) ? $ticketData['ticket_no'] : '',
            'created_by' => isset($ticketData['created_by_name']) ? $ticketData['created_by_name'] : 'Admin'
        );

        $successCount = 0;
        $totalDevices = 0;

        // Send notification to all facility managers
        while ($row = $adb->fetch_array($result)) {
            $user_id = $row['id'];
            $deviceIds = getUsrDeviceIds($user_id);
            
            if (!empty($deviceIds)) {
                $totalDevices += count($deviceIds);
                
                foreach ($deviceIds as $deviceId) {
                    if (SendHelpDeskNotificationToDevice($deviceId, $title, $body, $ticketPayload, $accessToken)) {
                        $successCount++;
                    }
                }
            }
        }

        error_log("HelpDesk notification sent: $successCount out of $totalDevices devices");
        return ($successCount > 0);
        
    } catch (Exception $e) {
        error_log("Error sending HelpDesk notification: " . $e->getMessage());
        return false;
    }
}
?>
