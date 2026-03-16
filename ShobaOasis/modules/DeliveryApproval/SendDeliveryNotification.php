<?php

/**
 * Custom function to send push notifications for delivery Approval module
 */

function getUserDeviceeIdd($userId) {
    // global $adb;
    // $sql = 'SELECT deviceid FROM vtiger_mobilenotifiaction WHERE userid=?';
    // $result = $adb->pquery($sql, array($userId));

    // $deviceIds = [];
    // while ($row = $adb->fetch_array($result)) {
    //     $deviceIds[] = $row['deviceid'];
    // }
    
    // return $deviceIds;

    global $adb;
    $sql = 'SELECT deviceid FROM vtiger_mobilenotifiaction WHERE userid=? AND is_active=1 AND deviceid IS NOT NULL AND deviceid != ""';
    $result = $adb->pquery($sql, array($userId));

    $deviceIds = [];
    while ($row = $adb->fetch_array($result)) {
        $deviceIds[] = $row['deviceid'];
    }
    
    return $deviceIds;
}

function getFirebaseeAccessToken($keyFilePath) {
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
 * Send push notification to a device with action buttons (for owners/tenants)
 */
function sendPushNotificationToDevices($fcmToken, $title, $body, $deliveryData, $accessToken) {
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
                "noti_type" => "delivery_approval",
                "fullScreenIntent" => "true",
                "action_1" => "ACCEPT",
                "action_1_label" => "ACCEPT",
                "action_2" => "DENY",
                "action_2_label" => "DENY",
                "action_3" => "DELIVERY AT GATE",
                "action_3_label" => "DELIVERY AT GATE",
                "record_id" => (string)"101x".$deliveryData['deliveryapprovalid'],
                "deliver_name" => $deliveryData['deliver_name'],
                "deliver_mobile" => $deliveryData['deliver_mobile'],
                "deliver_vehicleno" => $deliveryData['deliver_vehicleno'],
                "deliver_company" => $deliveryData['deliver_company'],
                "block" => "96x".$deliveryData['delivery_rel_block'],
                "society_no" => "97x".$deliveryData['delivery_rel_society'],
                "resident_role" => $deliveryData['resident_role'],
                "assigned_user_id" => $deliveryData['smcreatorid']
            )
        )
    );
    
    $jsonData = json_encode($notificationData);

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
 * Send simple notification without action buttons (for supervisors and exit notifications)
 */
function sendSimpleNotificationToDevices($fcmToken, $title, $body, $deliveryData, $accessToken) {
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
                "noti_type" => "delivery_approval_update",
                "record_id" => (string)"101x".$deliveryData['deliveryapprovalid'],
                "deliver_name" => $deliveryData['deliver_name'],
                "deliver_mobile" => $deliveryData['deliver_mobile'],
                "deliver_vehicleno" => $deliveryData['deliver_vehicleno'],
                "deliver_company" => $deliveryData['deliver_company'],
                "block" => "96x".$deliveryData['delivery_rel_block'],
                "society_no" => "97x".$deliveryData['delivery_rel_society'],
                "resident_role" => $deliveryData['resident_role'],
                "delivery_gate" => $deliveryData['delivery_gate'],
                "approval_status" => $deliveryData['approval_status'],
                "assigned_user_id" => $deliveryData['smcreatorid']
            )
        )
    );

    $jsonData = json_encode($notificationData);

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
 * Get users by role name, block and society number
 */
function getUserByRole($roleName, $block, $societyNo) {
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
    
    while ($row = $adb->fetch_array($result)) {
        $userIds[] = $row['id'];
    }
    
    return $userIds;
}

/**
 * Get security supervisor users
 */
function getSecuritySupervisorRole() {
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
 * Check if notification has already been sent for this status change
 * This prevents multiple notifications for the same status
 */
function hasNotificationBeenSent($deliveryId, $notificationType) {
    global $adb;
    
    // Check if a notification tracking table exists, if not create it
    $checkTableQuery = "SHOW TABLES LIKE 'vtiger_delivery_notifications'";
    $tableResult = $adb->pquery($checkTableQuery, array());
    
    if ($adb->num_rows($tableResult) == 0) {
        // Create the tracking table if it doesn't exist
        $createTableQuery = "CREATE TABLE vtiger_delivery_notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            delivery_id INT NOT NULL,
            notification_type VARCHAR(50) NOT NULL,
            sent_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_notification (delivery_id, notification_type)
        )";
        $adb->pquery($createTableQuery, array());
    }
    
    // Check if notification has been sent
    $query = "SELECT id FROM vtiger_delivery_notifications 
              WHERE delivery_id = ? AND notification_type = ?";
    $result = $adb->pquery($query, array($deliveryId, $notificationType));
    
    return ($adb->num_rows($result) > 0);
}

/**
 * Record that notification has been sent
 */
function recordNotificationSent($deliveryId, $notificationType) {
    global $adb;
    
    $query = "INSERT INTO vtiger_delivery_notifications (delivery_id, notification_type) 
              VALUES (?, ?) 
              ON DUPLICATE KEY UPDATE sent_time = CURRENT_TIMESTAMP";
    $adb->pquery($query, array($deliveryId, $notificationType));
}

/**
 * Notify owner when delivery person leaves the society
 */
function notifyOwnerForDeliveryExit($deliveryData) {
    global $root_directory;
    
    try {
        // Don't send notification if it's not an approved delivery
        if ($deliveryData['approval_status'] !== 'Accepted') {
            return false;
        }
        
        require_once $root_directory . 'vendor/autoload.php';
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        
        $role = $deliveryData['resident_role'];
        $deliverName = $deliveryData['deliver_name'];
        $deliverCompany = $deliveryData['deliver_company'];
        $blockNo = $deliveryData['delivery_rel_block'];
        $societyNo = $deliveryData['delivery_rel_society'];
        
        // Check if this notification has already been sent
        $notificationType = 'exit_notification';
        if (hasNotificationBeenSent($deliveryData['deliveryapprovalid'], $notificationType)) {
            error_log("Exit notification already sent for delivery ID: " . $deliveryData['deliveryapprovalid']);
            return false;
        }
        
        $userIds = getUserByRole($role, $blockNo, $societyNo);
        
        if (empty($userIds)) {
            error_log("No users found with role: " . $role);
            return false;
        }
        
        // Get access token for Firebase
        $accessToken = getFirebaseeAccessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }
        
        $title = "Delivery Person Left";
        $body = "Delivery person $deliverName from $deliverCompany has left the society.";
        
        $successCount = 0;
        $totalDevices = 0;
        
        // Send notification to each owner's devices
        foreach ($userIds as $userId) {
            $deviceIds = getUserDeviceeIdd($userId);
            $totalDevices += count($deviceIds);
            
            foreach ($deviceIds as $deviceId) {
                if (sendSimpleNotificationToDevices($deviceId, $title, $body, $deliveryData, $accessToken)) {
                    $successCount++;
                }
            }
        }
        
        if ($successCount > 0) {
            recordNotificationSent($deliveryData['deliveryapprovalid'], $notificationType);
            return true;
        }
        
        return false;
        
    } catch (Exception $e) {
        error_log("Error sending delivery exit notification: " . $e->getMessage());
        return false;
    }
}

/**
 * Notify security supervisor when delivery is approved/rejected
 */
function notifySecuritySupervisor($deliveryData) {
    global $root_directory;
    
    try {
        // Check if this status notification has already been sent
        $notificationType = 'status_notification_' . $deliveryData['approval_status'];
        if (hasNotificationBeenSent($deliveryData['deliveryapprovalid'], $notificationType)) {
            error_log("Status notification already sent for delivery ID: " . $deliveryData['deliveryapprovalid']);
            return false;
        }
        
        require_once $root_directory . 'vendor/autoload.php';
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        
        $deliverName = $deliveryData['deliver_name'];
        $status = $deliveryData['approval_status'];
        $deliverCompany = $deliveryData['deliver_company'];
        $ownerName = $deliveryData['resident_name'];
        $ownerRole = $deliveryData['resident_role'];
        
        // Get security supervisors
        $supervisorIds = getSecuritySupervisorRole();
        
        if (empty($supervisorIds)) {
            error_log("No security supervisors found");
            return false;
        }
        
        // Get access token for Firebase
        $accessToken = getFirebaseeAccessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }
        
        $title = "Delivery Approval Update";
        $body = "Delivery by $deliverName from $deliverCompany has been $status by $ownerName($ownerRole).";
        
        $successCount = 0;
        $totalDevices = 0;
        
        // Send notification to each supervisor's devices
        foreach ($supervisorIds as $supervisorId) {
            $deviceIds = getUserDeviceeIdd($supervisorId);
            $totalDevices += count($deviceIds);
            
            foreach ($deviceIds as $deviceId) {
                if (sendSimpleNotificationToDevices($deviceId, $title, $body, $deliveryData, $accessToken)) {
                    $successCount++;
                }
            }
        }
        
        if ($successCount > 0) {
            recordNotificationSent($deliveryData['deliveryapprovalid'], $notificationType);
            return true;
        }
        
        return false;
        
    } catch (Exception $e) {
        error_log("Error sending notification to security supervisors: " . $e->getMessage());
        return false;
    }
}

/**
 * Main function for sending delivery notifications
 */
function SendDeliveryNotification($entityData) {
    global $adb, $root_directory;
    $notificationsSent = false;

    try {
        $recordInfo = $entityData->{'data'};
        $id = $recordInfo['id'];
        $id = explode('x', $id);
        $id = $id[1];
            
        require_once $root_directory . 'vendor/autoload.php';
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';

        $query = "SELECT da.*, c.smcreatorid,io.inout_allow_in_time,
                    io.inout_allow_out_time FROM vtiger_deliveryapproval da
                 INNER JOIN vtiger_crmentity c ON c.crmid = da.deliveryapprovalid 
                 LEFT JOIN vtiger_inout io ON da.deliveryapprovalid = io.deliveryapprovalid
                 WHERE da.deliveryapprovalid = ?";

        $result = $adb->pquery($query, array($id));

        if ($adb->num_rows($result) <= 0) {
            error_log("Delivery approval record not found: $id");
            return false;
        }
        
        $deliveryData = $adb->fetch_array($result);
        

        if (isset($recordInfo['person_in']) && $recordInfo['person_in'] == '0' && 
        $deliveryData['inout_allow_in_time'] != '' && $deliveryData['inout_allow_out_time'] != '') {
        $exitNotificationSent = notifyOwnerForDeliveryExit($deliveryData);
        $notificationsSent = $exitNotificationSent || $notificationsSent;
        }
        
        // CONDITION 2: For status changes that need security supervisor notification
        if ($deliveryData['approval_status'] === 'Accepted' || 
            $deliveryData['approval_status'] === 'Rejected' || 
            $deliveryData['approval_status'] === 'Delivered At Gate') {
            $supervisorNotificationSent = notifySecuritySupervisor($deliveryData);
            $notificationsSent = $supervisorNotificationSent || $notificationsSent;
        }
    
        
        // If it's not a status that needs notification and it's not a pending approval, just return
        if ($deliveryData['approval_status'] !== 'Pending') {
            error_log("Delivery approval status is not 'Pending' and doesn't need notification.");
            return false;
        }

        // CONDITION 1: Below is for sending priority notifications to owners/tenants
        $role = $deliveryData['resident_role'];
        $deliverName = $deliveryData['deliver_name'];
        $deliverCompany = $deliveryData['deliver_company'];
        $blockNo = $deliveryData['delivery_rel_block'];
        $societyNo = $deliveryData['delivery_rel_society'];

        // Check if initial notification has already been sent
        $notificationType = 'initial_notification';
        if (hasNotificationBeenSent($deliveryData['deliveryapprovalid'], $notificationType)) {
            error_log("Initial notification already sent for delivery ID: " . $deliveryData['deliveryapprovalid']);
            return false;
        }

        $userIds = getUserByRole($role, $blockNo, $societyNo);

        if (empty($userIds)) {
            error_log("No users found with role: " . $deliveryData['resident_role']);
            return false;
        }
        
        // Get access token for Firebase
        $accessToken = getFirebaseeAccessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }

        $title = "Delivery Approval Request";
        $body = "New delivery by $deliverName from $deliverCompany is waiting for your approval.";
        
        $successCount = 0;
        $totalDevices = 0;
        
        // Send notification to each user's devices
        foreach ($userIds as $userId) {
            $deviceIds = getUserDeviceeIdd($userId);
            // print_r($deviceIds);exit();
            $totalDevices += count($deviceIds);
            
            foreach ($deviceIds as $deviceId) {
                if (sendPushNotificationToDevices($deviceId, $title, $body, $deliveryData, $accessToken)) {
                    $successCount++;
                }
            }
        }
        
        if ($successCount > 0) {
            recordNotificationSent($deliveryData['deliveryapprovalid'], $notificationType);
            return true;
        }
        
        return $notificationsSent;
        
    } catch (Exception $e) {
        error_log("Error sending delivery approval notification: " . $e->getMessage());
        return false;
    }
}

?>