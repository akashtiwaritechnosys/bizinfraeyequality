<?php
/**
 * Custom functions to send push notifications for SOS Alert module
 */

function getUserByRoleName($roleName) {
    global $adb;
    $userIds = array();
    
    $query = "SELECT vtiger_users.id
          FROM vtiger_users
          JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid
          JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid
          WHERE vtiger_role.rolename = ?";

    $result = $adb->pquery($query, array($roleName));
    
    while ($row = $adb->fetch_array($result)) {
        $userIds[] = $row['id'];
    }
    
    return $userIds;
}


function getUserrsDevicIds($userId) {
   global $adb;
    $sql = 'SELECT deviceid FROM vtiger_mobilenotifiaction WHERE userid=? AND is_active=1 AND deviceid IS NOT NULL AND deviceid != ""';
    $result = $adb->pquery($sql, array($userId));

    $deviceIds = [];
    while ($row = $adb->fetch_array($result)) {
        $deviceIds[] = $row['deviceid'];
    }
    
    return $deviceIds;
}

function getFirrebaseAccessToken($keyFilePath) {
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


function sendSOSNotificationToDevice($fcmToken, $title, $body, $sosData, $accessToken) {
    $firebase_api_url = 'https://fcm.googleapis.com/v1/projects/biz-infra-eye/messages:send';

    $notificationData = array(
        "message" => array(
            "token" => $fcmToken,
            "data" => array(
                "custom_title" => $title,
                "custom_body" => $body,
                "sound" => "emergency_alarm",
                "vibration" => "true",
                "priority" => "high",
                "playSound" => "true",
                "locked" => "true",
                "is_critical" => "1",
                "autoDismissible" => "false",
                "category" => "emergency",
                "noti_type" => "sos_alert",
                "fullScreenIntent" => "true",
                "action_1" => "RESPOND",
                "action_1_label" => "RESPOND",
                "record_id" => (string)"144x".$sosData['sosalertid'],
                "sos_type" => $sosData['sos_type'],
                "sos_owner_name" => $sosData['sos_ownername'],
                "blockid" => "96x".$sosData['sos_related_block'],
                "block" => $sosData['block'],
                "soceity_no" => $sosData['flat'],
                "society_no_id" => "97x".$sosData['sos_related_flat'],
                "assigned_user_id" => $sosData['smcreatorid']
            )
        )
    );
    
    $jsonData = json_encode($notificationData);
    // print_r($jsonData);exit();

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


function SendSOSAlertNotification($entityData) {
    global $adb, $root_directory;

    try {
        $recordInfo = $entityData->{'data'};
        $id = $recordInfo['id'];
        $id = explode('x', $id);
        $id = $id[1];
            
        require_once $root_directory . 'vendor/autoload.php';
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';

        // Get SOS alert details
        $query = "SELECT sa.*, 
        c.smcreatorid, 
        sb.blockname AS block, 
        sf.platname AS flat 
        FROM vtiger_sosalert sa
        INNER JOIN vtiger_crmentity c ON c.crmid = sa.sosalertid 
        LEFT JOIN vtiger_socblocks sb ON sa.sos_related_block = sb.socblocksid
        LEFT JOIN vtiger_plat sf ON sa.sos_related_flat = sf.platid
        WHERE sa.sosalertid = ?";

        $result = $adb->pquery($query, array($id));

        if ($adb->num_rows($result) <= 0) {
            error_log("SOS alert record not found: $id");
            return false;
        }
        
        $sosData = $adb->fetch_array($result);
        
        $sosOwnerName = $sosData['sos_ownername'];
        $sosType = $sosData['sos_type'];
        $blockNo = $sosData['sos_related_block'];
        $flatNo = $sosData['sos_related_flat'];

        // Get all users with the required roles
        $facilityManagers = getUserByRoleName('Facility Manager');
        $securitySupervisors = getUserByRoleName('Security Supervisor');
        $superAdmins = getUserByRoleName('Super Admin');
        
        // Combine all user IDs and remove duplicates
        $allUserIds = array_unique(array_merge($facilityManagers, $securitySupervisors, $superAdmins));

        if (empty($allUserIds)) {
            error_log("No users found with required roles for SOS notification");
            return false;
        }
        
        // Get access token for Firebase
        $accessToken = getFirrebaseAccessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }

        $title = "⚠️ EMERGENCY SOS ALERT ⚠️";
        $body = "$sosOwnerName has triggered a $sosType alert. Immediate assistance required!";
        
        $successCount = 0;
        $totalDevices = 0;
        
        // Send notification to each user's devices
        foreach ($allUserIds as $userId) {
            $deviceIds = getUserrsDevicIds($userId);
            $totalDevices += count($deviceIds);
            
            foreach ($deviceIds as $deviceId) {
                if (sendSOSNotificationToDevice($deviceId, $title, $body, $sosData, $accessToken)) {
                    $successCount++;
                }
            }
        }
        
        // var_dump("SOS alert notification sent: $successCount out of $totalDevices devices");die();
        
        return ($successCount > 0);
        
    } catch (Exception $e) {
        error_log("Error sending SOS alert notification: " . $e->getMessage());
        return false;
    }
}

?>