<?php

function getUserDeviceIdss($userId) {
    global $adb;
    $sql = 'SELECT deviceid FROM vtiger_mobilenotifiaction WHERE userid=? AND is_active=1 AND deviceid IS NOT NULL AND deviceid != ""';
    $result = $adb->pquery($sql, array($userId));

    $deviceIds = [];
    while ($row = $adb->fetch_array($result)) {
        $deviceIds[] = $row['deviceid'];
    }
    
    return $deviceIds;
}

function getFirebaseAcessTokken($keyFilePath) {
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

function SendWaterTankNotificationToDevice($fcmToken, $title, $body, $vendorData, $accessToken) {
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
                "noti_type" => "watertank_approved", 
                "record_id" => $vendorData['record_id'],
                "supplier_name" => $vendorData['supplier_name'],
                "contact_number" => $vendorData['contact_number'],
                "approval_status" => $vendorData['approval_status'],
                "approved_date" => $vendorData['approved_date']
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

// FIXED: This function now sends notification AFTER approval to Security Supervisors
function SendWaterTankNotification($entityData) {
    global $adb, $root_directory;
    
    try {
        $recordInfo = $entityData->{'data'};
        $id = $recordInfo['id'];
        $id = explode('x', $id);
        $id = $id[1];

        // FIXED: Get water tank vendor details for APPROVED records only
        $vendorQuery = "SELECT w.*, c.smcreatorid, c.modifiedtime, u.last_name as created_by_name 
                       FROM vtiger_watertank w
                       INNER JOIN vtiger_crmentity c ON c.crmid = w.watertankid 
                       LEFT JOIN vtiger_users u ON u.id = c.smcreatorid
                       WHERE w.watertankid = ? AND w.wt_approval_status = 'Accepted'";
        
        $vendorResult = $adb->pquery($vendorQuery, array($id));
        
        if ($adb->num_rows($vendorResult) <= 0) {
            error_log("Water tank vendor record not found or not approved: $id");
            return false;
        }
        
        $vendorData = $adb->fetch_array($vendorResult);

        // FIXED: Query for Security Supervisor role instead of Facility Manager
        $query = "SELECT vtiger_users.id, vtiger_users.user_name      
                 FROM vtiger_users     
                 JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid     
                 JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid     
                 WHERE vtiger_role.rolename = 'Security Supervisor'
                 AND vtiger_users.status = 'Active'";

        $result = $adb->pquery($query, array());

        if ($adb->num_rows($result) <= 0) {
            error_log("No Security Supervisor found for water tank approval notification");
            return false;
        }

        // Get Firebase access token
        require_once $root_directory . 'vendor/autoload.php';
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        
        $accessToken = getFirebaseAcessTokken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }

        // FIXED: Updated notification content for approved vendor
        $title = "New Vendor Registered";
        $body = "Water tank vendor - ". (isset($vendorData['wtsuplier_name']) ? $vendorData['wtsuplier_name'] : 'Water Tank Supplier') ."has been approved and registered by Facility Manager " ;
        
        $vendorPayload = array(
            'record_id' => "72x" . $id, 
            'supplier_name' => isset($vendorData['wtsuplier_name']) ? $vendorData['wtsuplier_name'] : '',
            'contact_number' => isset($vendorData['wtcontact_number']) ? $vendorData['wtcontact_number'] : '',
            'approval_status' => 'Accepted',
            'approved_date' => $vendorData['modifiedtime'] ?? date('Y-m-d H:i:s'),
            'capacity' => isset($vendorData['wtcapacity']) ? $vendorData['wtcapacity'] : '',
            'start_date' => isset($vendorData['wtchoose_date']) ? $vendorData['wtchoose_date'] : '',
            'end_date' => isset($vendorData['wtend_date']) ? $vendorData['wtend_date'] : ''
        );

        $successCount = 0;
        $totalDevices = 0;

        // Send notification to all Security Supervisors
        while ($row = $adb->fetch_array($result)) {
            $user_id = $row['id'];
            $deviceIds = getUserDeviceIdss($user_id);
            
            if (!empty($deviceIds)) {
                $totalDevices += count($deviceIds);
                
                foreach ($deviceIds as $deviceId) {
                    if (SendWaterTankNotificationToDevice($deviceId, $title, $body, $vendorPayload, $accessToken)) {
                        $successCount++;
                    }
                }
            }
        }

        error_log("Water tank vendor registration notification sent to Security Supervisors: $successCount out of $totalDevices devices");
        return ($successCount > 0);
        
    } catch (Exception $e) {
        error_log("Error sending water tank vendor registration notification: " . $e->getMessage());
        return false;
    }
}


?>
