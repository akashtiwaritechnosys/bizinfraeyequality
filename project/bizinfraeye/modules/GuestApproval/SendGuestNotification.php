<?php
/**
 * Custom function to send push notifications for Guest Approval module
 */

function getUserDeviceeId($userId) {
   global $adb;
    $sql = 'SELECT deviceid FROM vtiger_mobilenotifiaction WHERE userid=? AND is_active=1 AND deviceid IS NOT NULL AND deviceid != ""';
    $result = $adb->pquery($sql, array($userId));

    $deviceIds = [];
    while ($row = $adb->fetch_array($result)) {
        $deviceIds[] = $row['deviceid'];
    }
    
    return $deviceIds;
}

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

/**
 * Send push notification to a device
 */
function sendPushNotificationToDevice($fcmToken, $title, $body, $guestData, $accessToken) {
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
                "locked" => "true",
                "is_critical" => "1",
                "autoDismissible" => "false",
                "category" => "call",
                "noti_type" => "guest_approval",
                "fullScreenIntent" => "true",
                "action_1" => "ACCEPT",
                "action_1_label" => "ACCEPT",
                "action_2" => "DENY",
                "action_2_label" => "DENY",
                "record_id" => (string)"98x".$guestData['guestapprovalid'],
                "guest_name" => $guestData['guest_name'],
                "guest_mobile" => $guestData['guest_mobile'],
                "guest_vehicle_no" => $guestData['guest_vehicle_no'],
                "block" => "96x".$guestData['guest_block'],
                "society_no" => "97x".$guestData['guest_society'],
                "resident_role" => $guestData['resident_role'],
                "resident_name" => $guestData['resident_name'],
                "assigned_user_id" => $guestData['smcreatorid']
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
    
    // print_r('FCM Response: ' . $result);
    
    return true;
}


function sendSimpleNotificationToDevice($fcmToken, $title, $body, $guestData, $accessToken) {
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
                "noti_type" => "guest_approval_update",
                "record_id" => (string)"98x".$guestData['guestapprovalid'],
                "guest_name" => $guestData['guest_name'],
                "guest_mobile" => $guestData['guest_mobile'],
                "guest_vehicle_no" => $guestData['guest_vehicle_no'],
                "block" => "96x".$guestData['guest_block'],
                "society_no" => "97x".$guestData['guest_society'],
                "resident_role" => $guestData['resident_role'],
                "approval_status" => $guestData['guest_approval_status'],
                "assigned_user_id" => $guestData['smcreatorid']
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


function getUsersByRole($roleName,$block,$societyNo) {
    global $adb;
    $userIds = array();
    $query = "SELECT vtiger_users.id, vtiger_owner.owntenant_name, vtiger_owner.owntenant_role
          FROM vtiger_users
          JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid
          JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid
          JOIN vtiger_owner ON vtiger_users.email1 = vtiger_owner.owntenant_email
          WHERE vtiger_role.rolename = ? 
          AND vtiger_owner.related_block = ?
          AND vtiger_owner.related_flat = ?";

    $result = $adb->pquery($query, array($roleName, $block, $societyNo));
    // print_r($result);

    
    while ($row = $adb->fetch_array($result)) {
        $userIds[] = $row['id'];
    }
    
    return $userIds;
}

/**
 * Get security supervisor users for the society
 */
function getSecuritySupervisorsRole($societyNo) {
    global $adb;
    $userIds = array();
    $query = "SELECT vtiger_users.id
          FROM vtiger_users
          JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid
          JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid
          WHERE vtiger_role.rolename = 'Security Supervisor' ";

    $result = $adb->pquery($query, array());
    
    while ($row = $adb->fetch_array($result)) {
        $userIds[] = $row['id'];
    }
    
    return $userIds;
}


function SendGuestNotification($entityData) {
    global $adb, $root_directory;

    try {

        $recordInfo = $entityData->{'data'};
        $id = $recordInfo['id'];
        $id = explode('x', $id);
        $id = $id[1];
            
        
        require_once $root_directory . 'vendor/autoload.php';
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';

        $query = "SELECT ga.*,c.smcreatorid FROM vtiger_guestapproval ga
                 INNER JOIN vtiger_crmentity c ON c.crmid = ga.guestapprovalid 
                 WHERE ga.guestapprovalid = ?";

        $result = $adb->pquery($query, array($id));

        if ($adb->num_rows($result) <= 0) {
            error_log("Guest approval record not found: $id");
            return false;
        }
        
        $guestData = $adb->fetch_array($result);
        
        if ($guestData['guest_approval_status'] !== 'Pending') {
            if ($guestData['guest_approval_status'] === 'Accepted' || $guestData['guest_approval_status'] === 'Rejected') {
                return NotifySecuritySupervisors($guestData);
            }
            
            error_log("Guest approval status is not 'Waiting for Approval'.");
            return false;
        }

        $role = $guestData['resident_role'];
        $guestName = $guestData['guest_name'];
        $blockNo = $guestData['guest_block'];
        $societyNo = $guestData['guest_society'];

        $userIds = getUsersByRole($role,$blockNo,$societyNo);

        if (empty($userIds)) {
            error_log("No users found with role: " . $guestData['resident_role']);
            return false;
        }
        
        // Get access token for Firebase
        $accessToken = getFirebaseAccessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }

        $title = "Guest Approval Request";
        $body = "New guest $guestName is waiting for your approval.";
        
        $successCount = 0;
        $totalDevices = 0;
        
        // Send notification to each user's devices
        foreach ($userIds as $userId) {
            $deviceIds = getUserDeviceeId($userId);
            // print_r($deviceIds);

            $totalDevices += count($deviceIds);
            
            foreach ($deviceIds as $deviceId) {
                if (sendPushNotificationToDevice($deviceId, $title, $body, $guestData, $accessToken)) {
                    $successCount++;
                }
            }
        }
        
        // var_dump("Guest approval notification sent: $successCount out of $totalDevices devices");die();
        
        return ($successCount > 0);
        
    } catch (Exception $e) {
        error_log("Error sending guest approval notification: " . $e->getMessage());
        return false;
    }
}

/**
 * send notifications to security supervisors when guest is approved/rejected
 */
function NotifySecuritySupervisors($guestData) {
    global $root_directory;
    
    try {
        require_once $root_directory . 'vendor/autoload.php';
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        
        $societyNo = $guestData['guest_society'];
        $guestName = $guestData['guest_name'];
        $status = $guestData['guest_approval_status'];
        $ownerName = $guestData['resident_name'];
        $ownerRole = $guestData['resident_role'];
        
        $supervisorIds = getSecuritySupervisorsRole($societyNo);
        
        if (empty($supervisorIds)) {
            error_log("No security supervisors found for society: $societyNo");
            return false;
        }
        
        $accessToken = getFirebaseAccessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }
        
        $title = "Guest Approval Update";
        $body = "Guest $guestName has been $status by $ownerName($ownerRole).";
        
        $successCount = 0;
        $totalDevices = 0;
        
        // Send notification to each supervisor's devices
        foreach ($supervisorIds as $supervisorId) {
            $deviceIds = getUserDeviceeId($supervisorId);
            $totalDevices += count($deviceIds);
            
            foreach ($deviceIds as $deviceId) {
                if (sendSimpleNotificationToDevice($deviceId, $title, $body, $guestData, $accessToken)) {
                    $successCount++;
                }
            }
        }
        
        return ($successCount > 0);
        
    } catch (Exception $e) {
        error_log("Error sending notification to security supervisors: " . $e->getMessage());
        return false;
    }
}
?>