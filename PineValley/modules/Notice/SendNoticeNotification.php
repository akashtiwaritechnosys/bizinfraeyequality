<?php

function getFirbaseAccessToken($keyFilePath) {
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


function sendNoticeNotificationToDevice($fcmToken, $title, $body, $noticeData, $accessToken) {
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
                "noti_type" => "notice_create",
                "record_id" => $noticeData['record_id'],
                "notice_sub" => $noticeData['notice_sub'],
                "notice_description" => $noticeData['notice_description'],
                "created_by" => $noticeData['created_by'],
                "notice_type" => $noticeData['notice_type']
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

function SendNoticeNotification($entityData) {
    global $adb, $root_directory;
    
    try {
        $recordInfo = $entityData->{'data'};
        $id = $recordInfo['id'];
        $id = explode('x', $id);
        $id = $id[1];

        // Get notice details
        $noticeQuery = "SELECT n.*, c.smcreatorid, u.first_name as created_by_name 
                       FROM vtiger_notice n
                       INNER JOIN vtiger_crmentity c ON c.crmid = n.noticeid 
                       LEFT JOIN vtiger_users u ON u.id = c.smcreatorid
                       WHERE n.noticeid = ?";
        
        $noticeResult = $adb->pquery($noticeQuery, array($id));
    
        
        if ($adb->num_rows($noticeResult) <= 0) {
            error_log("Notice record not found: $id");
            return false;
        }
        
        $noticeData = $adb->fetch_array($noticeResult);
        // print_r($noticeData);die();
        // Get all users with Owner and Tenant roles
        $query = "SELECT vtiger_users.id      
                 FROM vtiger_users     
                 JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid     
                 JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid     
                 WHERE vtiger_role.rolename IN ('Owner','Tenant')";

        $result = $adb->pquery($query, array());

        if ($adb->num_rows($result) <= 0) {
            error_log("No users found with Owner/Tenant roles");
            return false;
        }

        // Get Firebase access token
        require_once $root_directory . 'vendor/autoload.php';
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        
        $accessToken = getFirbaseAccessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }

        $noticesub = (isset($noticeData['notice_sub']) ? $noticeData['notice_sub']: 'New notice has been posted');

        // Prepare notification data
        $title = "New Notice Created";
        $body = $noticesub;
        
         
        $noticePayload = array(
            'record_id' => "146x" . $id, 
            'notice_sub' => isset($noticeData['notice_sub']) ? $noticeData['notice_sub'] : '',
            'notice_description' => isset($noticeData['notice_description']) ? $noticeData['notice_description'] : '',
            'notice_type' => isset($noticeData['notice_type']) ? $noticeData['notice_type'] : '',
            'created_by' => isset($noticeData['created_by_name']) ? $noticeData['created_by_name'] : 'Admin'
        );

        $successCount = 0;
        $totalDevices = 0;

        // Send notification to all users
        while ($row = $adb->fetch_array($result)) {
            $user_id = $row['id'];
            $deviceIds = getUserDeviceId($user_id);
            
            if (!empty($deviceIds)) {
                $totalDevices += count($deviceIds);
                
                foreach ($deviceIds as $deviceId) {
                    if (sendNoticeNotificationToDevice($deviceId, $title, $body, $noticePayload, $accessToken)) {
                        $successCount++;
                    }
                }
            }
        }

        // var_dump("Notice notification sent: $successCount out of $totalDevices devices");die();
        return ($successCount > 0);
        
    } catch (Exception $e) {
        error_log("Error sending notice notification: " . $e->getMessage());
        return false;
    }
}

?>