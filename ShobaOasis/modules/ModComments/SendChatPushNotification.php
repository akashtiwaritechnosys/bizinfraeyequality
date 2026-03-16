<?php

function getFirebaseAccessToken($keyFilePath) {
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

function sendChatNotificationToDevice($fcmToken, $title, $body, $chatData, $accessToken) {
    $firebase_api_url = 'https://fcm.googleapis.com/v1/projects/biz-infra-eye/messages:send';

    $notificationData = [
        "message" => [
            "token" => $fcmToken,
            "data" => [
                "custom_title" => $title,
                "custom_body" => $body,
                "sound" => "notification_ring",
                "vibration" => "true",
                "priority" => "high",
                "playSound" => "true",
                "is_critical" => "0",
                "autoDismissible" => "true",
                "category" => "info",
                "noti_type" => "chat_message",
                "record_id" => $chatData['record_id'],
                "related_to" => $chatData['related_to'],
                "senderid" => $chatData['senderid'],
                "sender_name" => $chatData['created_by'],
                "receiverid" => $chatData['receiverid'],
                "message_content" => $chatData['message_content'],
                "timestamp" => $chatData['timestamp'] ?? ''
            ]
        ]
    ];

    $jsonData = json_encode($notificationData);
    var_dump($jsonData);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $firebase_api_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $accessToken,
        'Content-Type: application/json',
    ]);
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
    $result = $adb->pquery($sql, [$userId]);

    $deviceIds = [];
    while ($row = $adb->fetch_array($result)) {
        $deviceIds[] = $row['deviceid'];
    }

    return $deviceIds;
}

function updateMessageDeliveryStatus($messageId) {
    $adb = PearDatabase::getInstance();

    $updateQuery = "UPDATE vtiger_message_status 
                    SET status = 2, delivered_time = NOW(), updated_at = NOW() 
                    WHERE message_id = ? AND status = 1";

    $result = $adb->pquery($updateQuery, [$messageId]);

    if (!$result) {
        error_log("Failed to update delivery status for message ID: $messageId");
    }

    return $result;
}

function SendChatPushNotification($notificationData) {
    global $adb, $root_directory;

    try {
        $recordInfo = $notificationData;
        // $id = explode('x', $recordInfo['message_id'])[1];
        $messageId = $recordInfo['message_id']; // required later

        // Get chat details
        $chatQuery = "SELECT m.*, c.smcreatorid,ms.*, u.last_name as sender_name 
                      FROM vtiger_modcomments m
                      INNER JOIN vtiger_crmentity c ON c.crmid = m.modcommentsid 
                      INNER JOIN vtiger_message_status ms ON ms.message_id = m.modcommentsid 
                      LEFT JOIN vtiger_users u ON u.id = m.userid
                      WHERE m.modcommentsid = ?";

        $chatResult = $adb->pquery($chatQuery, [$messageId]);

        if ($adb->num_rows($chatResult) <= 0) {
            error_log("chat record not found: $messageId");
            return false;
        }

        $chatData = $adb->fetch_array($chatResult);

        // // Get all users with Owner and Tenant roles
        // $query = "SELECT vtiger_users.id      
        //           FROM vtiger_users     
        //           JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid     
        //           JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid     
        //           WHERE vtiger_role.rolename IN ('Owner','Tenant')";

        // $result = $adb->pquery($query, []);

        // if ($adb->num_rows($result) <= 0) {
        //     error_log("No users found with Owner/Tenant roles");
        //     return false;
        // }

        // Load Firebase credentials
        require_once $root_directory . 'vendor/autoload.php';
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';

        $accessToken = getFirebaseAccessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }

        $chatsub = $chatData['commentcontent'] ?? 'New chat has been posted';

        $title = "New Message Received";
        $body = $chatsub;

        $chatPayload = [
            'record_id' => "64x" . $id,
            'message_content' => $chatData['commentcontent'] ?? '',
            'related_to' => $chatData['related_to'] ?? '',
            'is_private' => $chatData['is_private'] ?? '',
            'senderid' => $chatData['senderid'] ?? '',
            'receiverid' => $chatData['receiverid'] ?? '',
            'created_by' => $chatData['sender_name'] ?? 'Admin',
            'timestamp' => $chatData['createdtime'] ?? ''
        ];

        $successCount = 0;
        $totalDevices = 0;

        while ($row = $adb->fetch_array($result)) {
            $user_id = $row['id'];
            $deviceIds = getUserDeviceId($user_id);

            if (!empty($deviceIds)) {
                $totalDevices += count($deviceIds);

                foreach ($deviceIds as $deviceId) {
                    if (sendChatNotificationToDevice($deviceId, $title, $body, $chatPayload, $accessToken)) {
                        $successCount++;
                    }
                }
            }
        }

        if ($successCount > 0) {
            updateMessageDeliveryStatus($id);
             var_dump("Notice notification sent: $successCount out of $totalDevices devices");die();
            return true;
        }

        return false;

    } catch (Exception $e) {
        error_log("Error sending chat notification: " . $e->getMessage());
        return false;
    }
}
?>
