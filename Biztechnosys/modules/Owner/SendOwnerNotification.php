<?php

function getFirbaseAcesToken($keyFilePath) {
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

function SendOwnerNotificationToDevice($fcmToken, $title, $body, $ownerData, $accessToken) {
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
                "is_critical" => "1",
                "autoDismissible" => "true",
                "category" => "info",
                "noti_type" => "owner_registration",
                "record_id" => $ownerData['record_id'],
                "owntenant_name" => $ownerData['owntenant_name'],
                "owntenant_role" => $ownerData['owntenant_role'],
                "owntenant_mobile" => $ownerData['owntenant_mobile'],
                "owntenant_email" => $ownerData['owntenant_email']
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

function SendOwnerNotification($entityData) {
    global $adb, $root_directory;
    
    try {

        $recordInfo = $entityData->data;
        $id = $recordInfo['id'];
        
        $numericId = explode('x', $id);
        $numericId = isset($numericId[1]) ? $numericId[1] : $id;

        // Get Facility Manager users
        $query = "SELECT vtiger_users.id      
                 FROM vtiger_users     
                 JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid     
                 JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid     
                 WHERE vtiger_role.rolename = 'Facility Manager'";

        $result = $adb->pquery($query, array());

        if ($adb->num_rows($result) <= 0) {
            error_log("No users found with Facility Manager role");
            return false;
        }

        // Get Firebase access token
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        
        $accessToken = getFirbaseAcesToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }

        // Prepare notification data using the data from entityData
        $title = "New Owner Registered Need Approval";
        $body = "New Owner " . $recordInfo['owntenant_name'] . " needs approval";
        
        $ownerPayload = array(
            'record_id' => $recordInfo['id'],
            'owntenant_name' => $recordInfo['owntenant_name'],
            'owntenant_role' => $recordInfo['owntenant_role'],
            'owntenant_mobile' => $recordInfo['owntenant_mobile'],
            'owntenant_email' => isset($recordInfo['owntenant_email']) ? $recordInfo['owntenant_email'] : '',
            'approval_status' => $recordInfo['approval_status']
        );
        // print_r($OwnerPayload);die();

        $successCount = 0;
        $totalDevices = 0;

        // Send notification to all Facility Manager users
        while ($row = $adb->fetch_array($result)) {
            $user_id = $row['id'];
            $deviceIds = getUserDeviceId($user_id);
            
            if (!empty($deviceIds)) {
                $totalDevices += count($deviceIds);
                
                foreach ($deviceIds as $deviceId) {
                    if (SendOwnerNotificationToDevice($deviceId, $title, $body, $ownerPayload, $accessToken)) {
                        $successCount++;
                    }
                }
            }
        }

        // var_dump("Owner notification sent: $successCount out of $totalDevices devices");die();
        return ($successCount > 0);
        
    } catch (Exception $e) {
        error_log("Error sending Owner notification: " . $e->getMessage());
        return false;
    }
}

?>