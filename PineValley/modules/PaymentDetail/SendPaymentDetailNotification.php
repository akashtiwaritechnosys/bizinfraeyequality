<?php



function gettFirbasseAccessToken($keyFilePath) {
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
function sendPaymentNotificationToDevice($fcmToken, $title, $body, $paymentData, $accessToken) {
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
                "category" => "payment",
                "noti_type" => "payment_create",
                "record_id" => $paymentData['record_id'],
                "payee_name" => $paymentData['payee_name'],
                "payment_amount" => $paymentData['payment_amount'],
                "payfor_month" => $paymentData['payfor_month'],
                "payment_status" => $paymentData['payment_status'],
                "block_name" => $paymentData['block_name'],
                "plat_name" => $paymentData['plat_name'],
                "payment_no" => $paymentData['payment_no']
            )
        )
    );

    $jsonData = json_encode($notificationData);
    print_r($jsonData);die();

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

function getUsrDeviceId($userId) {
    global $adb;
    $sql = 'SELECT deviceid FROM vtiger_mobilenotifiaction WHERE userid=? AND is_active=1 AND deviceid IS NOT NULL AND deviceid != ""';
    $result = $adb->pquery($sql, array($userId));

    $deviceIds = [];
    while ($row = $adb->fetch_array($result)) {
        $deviceIds[] = $row['deviceid'];
    }
    
    return $deviceIds;
}

function getSpecificUserByPayeeNameBlockPlat($payeeName, $blockId, $platId) {
    global $adb;
    
    
    $sql = "SELECT DISTINCT u.id, u.first_name, u.last_name, u.email1, r.rolename
            FROM vtiger_users u
            JOIN vtiger_user2role ur ON u.id = ur.userid
            JOIN vtiger_role r ON ur.roleid = r.roleid
            join 
            WHERE r.rolename IN ('Owner', 'Tenant') 
            AND u.status = 'Active'
            AND (CONCAT(u.first_name, ' ', u.last_name) = ? 
                 OR CONCAT(u.first_name, ' ', u.last_name) LIKE ?
                 OR u.email1 = ?)";
    
    
    $params = array($payeeName, '%' . $payeeName . '%', $payeeName);
    
    // If you have user-block-plat mapping, add these conditions:
    $params[] = $blockId;
    $params[] = $platId;
    
    $result = $adb->pquery($sql, $params);
    
    $matchedUsers = [];
    while ($row = $adb->fetch_array($result)) {
        $matchedUsers[] = $row;
    }
    
    return $matchedUsers;
}

function SendPaymentDetailNotification($entityData) {
    global $adb, $root_directory;
    
    try {
        $recordInfo = $entityData->{'data'};
        $id = $recordInfo['id'];
        $id = explode('x', $id);
        $id = $id[1];

        // Get payment details with related block and plat information
        $paymentQuery = "SELECT pd.*, c.smcreatorid, u.first_name as created_by_name,
                                sb.blockname, p.platname
                        FROM vtiger_paymentdetail pd
                        INNER JOIN vtiger_crmentity c ON c.crmid = pd.paymentdetailid 
                        LEFT JOIN vtiger_users u ON u.id = c.smcreatorid
                        LEFT JOIN vtiger_socblocks sb ON sb.socblocksid = pd.related_block
                        LEFT JOIN vtiger_plat p ON p.platid = pd.related_plat
                        WHERE pd.paymentdetailid = ?";
        
        $paymentResult = $adb->pquery($paymentQuery, array($id));
        
        if ($adb->num_rows($paymentResult) <= 0) {
            error_log("Payment record not found: $id");
            return false;
        }
        
        $paymentData = $adb->fetch_array($paymentResult);
        // print_r($paymentData);die();
        
        // Get Firebase access token
        require_once $root_directory . 'vendor/autoload.php';
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
        
        $accessToken = gettFirbasseAccessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }

        // Prepare notification data
        $title = "New Bill Created";
        $body = "A new bill of ₹" . number_format($paymentData['payment_amount'], 2) . 
                " for " . $paymentData['payfor_month'] . 
                " has been created for " . $paymentData['blockname'] . 
                " - " . $paymentData['platname'];
        
        $paymentPayload = array(
            'record_id' => "101x" . $id, // Replace XXX with actual module ID
            'payee_name' => isset($paymentData['payee_name']) ? $paymentData['payee_name'] : '',
            'payment_amount' => isset($paymentData['payment_amount']) ? $paymentData['payment_amount'] : '0.00',
            'payfor_month' => isset($paymentData['payfor_month']) ? $paymentData['payfor_month'] : '',
            'payment_status' => isset($paymentData['payment_status']) ? $paymentData['payment_status'] : '',
            'block_name' => isset($paymentData['blockname']) ? $paymentData['blockname'] : '',
            'plat_name' => isset($paymentData['platname']) ? $paymentData['platname'] : '',
            'payment_no' => isset($paymentData['paymentdetail_no']) ? $paymentData['paymentdetail_no'] : ''
        );

        $successCount = 0;
        $totalDevices = 0;

        // Find specific user (Owner or Tenant) based on exact criteria
        // $specificUsers = getSpecificUserByPayeeNameBlockPlat(
        //     $paymentData['payee_name'], 
        //     $paymentData['related_block'], 
        //     $paymentData['related_plat']
        // );

        
        // if (empty($specificUsers)) {
        //     error_log("No matching user found for payee: " . $paymentData['payee_name'] . 
        //              ", Block ID: " . $paymentData['related_block'] . 
        //              ", Plat ID: " . $paymentData['related_plat']);
        //     return false;
        // }
        
        // // Send notification only to the matched specific users
        // foreach ($specificUsers as $user) {
            $deviceIds = getUsrDeviceId($user['id']);
            
            if (!empty($deviceIds)) {
                $totalDevices += count($deviceIds);
                
                // Customize notification body based on user role
                $roleBasedBody = "A new bill of ₹" . number_format($paymentData['payment_amount'], 2) . 
                                " for " . $paymentData['payfor_month'] . 
                                " has been created for you at " . $paymentData['blockname'] . 
                                " - " . $paymentData['platname'];
                
                foreach ($deviceIds as $deviceId) {
                    if (sendPaymentNotificationToDevice($deviceId, $title, $roleBasedBody, $paymentPayload, $accessToken)) {
                        $successCount++;
                    }
                }
            }
        // }

        error_log("Payment notification sent to specific user: $successCount out of $totalDevices devices for payee: " . $paymentData['payee_name']);
        return ($successCount > 0);
        
    } catch (Exception $e) {
        error_log("Error sending payment notification: " . $e->getMessage());
        return false;
    }
}

?>