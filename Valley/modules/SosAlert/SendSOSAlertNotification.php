<?php


/**
 * Improved Custom functions to send push notifications for SOS Alert module
 * Implements role-based notification system as per requirements
 */

// function getUserByRoleName($roleName) {
//     global $adb;
//     $userIds = array();
    
//     $query = "SELECT vtiger_users.id
//           FROM vtiger_users
//           JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid
//           JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid
//           WHERE vtiger_role.rolename = ? AND vtiger_users.status = 'Active'";

//     $result = $adb->pquery($query, array($roleName));
    
//     while ($row = $adb->fetch_array($result)) {
//         $userIds[] = $row['id'];
//     }
    
//     return $userIds;
// }

// function getUserrsDevicIds($userId) {
//    global $adb;
//     $sql = 'SELECT deviceid FROM vtiger_mobilenotifiaction WHERE userid=? AND is_active=1 AND deviceid IS NOT NULL AND deviceid != ""';
//     $result = $adb->pquery($sql, array($userId));

//     $deviceIds = [];
//     while ($row = $adb->fetch_array($result)) {
//         $deviceIds[] = $row['deviceid'];
//     }
    
//     return $deviceIds;
// }

// function getFirrebaseAccessToken($keyFilePath) {
//     $key = json_decode(file_get_contents($keyFilePath), true);

//     $header = [
//         'alg' => 'RS256',
//         'typ' => 'JWT'
//     ];
    
//     $time = time();
//     $claim = [
//         'iss' => $key['client_email'],
//         'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
//         'aud' => $key['token_uri'],
//         'exp' => $time + 3600,
//         'iat' => $time
//     ];

//     $base64_header = rtrim(strtr(base64_encode(json_encode($header)), '+/', '-_'), '=');
//     $base64_claim = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');

//     $key_data = openssl_pkey_get_private($key['private_key']);
//     openssl_sign(
//         $base64_header . '.' . $base64_claim,
//         $signature,
//         $key_data,
//         'SHA256'
//     );
//     $base64_signature = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
    
//     $jwt = $base64_header . '.' . $base64_claim . '.' . $base64_signature;
    
//     $ch = curl_init();
//     curl_setopt($ch, CURLOPT_URL, $key['token_uri']);
//     curl_setopt($ch, CURLOPT_POST, true);
//     curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
//         'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
//         'assertion' => $jwt
//     ]));
    
//     $response = curl_exec($ch);
//     curl_close($ch);
    
//     $data = json_decode($response, true);
//     if (isset($data['access_token'])) {
//         return $data['access_token'];
//     } else {
//         error_log('Failed to get Firebase access token: ' . $response);
//         return null;
//     }
// }

// /**
//  * Get user role name by user ID
//  */
// function getUserRoleName($userId) {
//     global $adb;
//     $result = $adb->pquery("SELECT roleid FROM vtiger_user2role WHERE userid = ?", array($userId));
// 		if ($adb->num_rows($result) > 0) {
// 			$roleId = $adb->query_result($result, 0, 'roleid');
// 			// Assuming the role name can be derived from the role ID
// 			$roleResult = $adb->pquery("SELECT rolename FROM vtiger_role WHERE roleid = ?", array($roleId));
// 			if ($adb->num_rows($roleResult) > 0) {
// 				return $adb->query_result($roleResult, 0, 'rolename');
// 			}
// 		}
// 	return null;
// }

// /**
//  * Get user's first name by user ID
//  */
// function getUserFirstName($userId) {

// 	global $adb;

// 	if (is_numeric($userId)) {
// 		$query = "SELECT CONCAT(first_name, ' ', last_name) AS name FROM vtiger_users WHERE id = ?";
// 		$result = $adb->pquery($query, [$userId]);
// 		if ($adb->num_rows($result) > 0) {
// 			$userName = $adb->query_result($result, 0, 'name');
// 		} else {
// 			$query = "SELECT groupname AS name FROM vtiger_groups WHERE groupid = ?";
// 			$result = $adb->pquery($query, [$userId]);
// 			if ($adb->num_rows($result) > 0) {
// 				$userName = $adb->query_result($result, 0, 'name');
// 			}
// 		}
// 	}
// 	return $userName;
// }

// /**
//  * Send SOS notification with Accept action to specific roles
//  */
// function sendSOSNotificationToDevice($fcmToken, $title, $body, $sosData, $accessToken) {
//     $firebase_api_url = 'https://fcm.googleapis.com/v1/projects/biz-infra-eye/messages:send';

//     $notificationData = array(
//         "message" => array(
//             "token" => $fcmToken,
//             "data" => array(
//                 "custom_title" => $title,
//                 "custom_body" => $body,
//                 "sound" => "emergency_alarm",
//                 "vibration" => "true",
//                 "priority" => "high",
//                 "playSound" => "true",
//                 "locked" => "true",
//                 "is_critical" => "1",
//                 "autoDismissible" => "false",
//                 "category" => "emergency",
//                 "noti_type" => "sos_alert",
//                 "fullScreenIntent" => "true",
//                 "action_1" => "ACCEPT",
//                 "action_1_label" => "ACCEPT",
//                 "action_2" => "RESPOND",
//                 "action_2_label" => "RESPOND",
//                 "record_id" => (string)"144x".$sosData['sosalertid'],
//                 "sos_type" => $sosData['sos_type'],
//                 "sos_owner_name" => $sosData['sos_ownername'],
//                 "blockid" => "96x".$sosData['sos_related_block'],
//                 "block" => $sosData['block'],
//                 "soceity_no" => $sosData['flat'],
//                 "society_no_id" => "97x".$sosData['sos_related_flat'],
//                 "assigned_user_id" => $sosData['smcreatorid'],
//                 "creator_role" => $sosData['creator_role'] ?? 'Unknown'
//             )
//         )
//     );
    
//     $jsonData = json_encode($notificationData);
//     // print_r($jsonData);die();

//     $ch = curl_init();
//     curl_setopt($ch, CURLOPT_URL, $firebase_api_url);
//     curl_setopt($ch, CURLOPT_POST, true);
//     curl_setopt($ch, CURLOPT_HTTPHEADER, array(
//         'Authorization: Bearer ' . $accessToken,
//         'Content-Type: application/json',
//     ));
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
    
//     $result = curl_exec($ch);

//     if ($result === false) {
//         error_log('FCM Curl Error: ' . curl_error($ch));
//         curl_close($ch);
//         return false;
//     }
    
//     curl_close($ch);
    
//     return true;
// }

// /**
//  * Send acknowledgment notification to SOS owner/tenant
//  */
// function sendSOSAcknowledgmentNotification($fcmToken, $title, $body, $sosData, $accessToken) {
//     $firebase_api_url = 'https://fcm.googleapis.com/v1/projects/biz-infra-eye/messages:send';

//     $notificationData = array(
//         "message" => array(
//             "token" => $fcmToken,
//             "data" => array(
//                 "custom_title" => $title,
//                 "custom_body" => $body,
//                 "sound" => "notification_ring",
//                 "vibration" => "true",
//                 "priority" => "high",
//                 "playSound" => "true",
//                 "is_critical" => "1",
//                 "autoDismissible" => "true",
//                 "category" => "info",
//                 "noti_type" => "sos_acknowledgment",
//                 "record_id" => (string)"144x".$sosData['sosalertid'],
//                 "sos_type" => $sosData['sos_type'],
//                 "sos_owner_name" => $sosData['sos_ownername'],
//                 "blockid" => "96x".$sosData['sos_related_block'],
//                 "block" => $sosData['block'],
//                 "soceity_no" => $sosData['flat'],
//                 "society_no_id" => "97x".$sosData['sos_related_flat'],
//                 "assigned_user_id" => $sosData['smcreatorid'],
//                 "sos_status" => $sosData['sos_status'],
//                 "creator_role" => $sosData['creator_role'] ?? 'Unknown'
//             )
//         )
//     );
    
//     $jsonData = json_encode($notificationData);

//     $ch = curl_init();
//     curl_setopt($ch, CURLOPT_URL, $firebase_api_url);
//     curl_setopt($ch, CURLOPT_POST, true);
//     curl_setopt($ch, CURLOPT_HTTPHEADER, array(
//         'Authorization: Bearer ' . $accessToken,
//         'Content-Type: application/json',
//     ));
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
//     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
    
//     $result = curl_exec($ch);

//     if ($result === false) {
//         error_log('FCM Curl Error: ' . curl_error($ch));
//         curl_close($ch);
//         return false;
//     }
    
//     curl_close($ch);
    
//     return true;
// }

// /**
//  * Get SOS owner/tenant user ID by creator ID
//  */
// function getSOSOwnerUserId($creatorId) {
//     global $adb;
    
//     $query = "SELECT id FROM vtiger_users WHERE id = ?";
//     $result = $adb->pquery($query, array($creatorId));
    
//     if ($adb->num_rows($result) > 0) {
//         $row = $adb->fetch_array($result);
//         return $row['id'];
//     }
    
//     return null;
// }

// /**
//  * Check if SOS notification has already been sent for this status change
//  */
// function hasSOSNotificationBeenSent($sosId, $notificationType) {
//     global $adb;
    
//     // Check if a notification tracking table exists, if not create it
//     $checkTableQuery = "SHOW TABLES LIKE 'vtiger_sos_notifications'";
//     $tableResult = $adb->pquery($checkTableQuery, array());
    
//     if ($adb->num_rows($tableResult) == 0) {
//         // Create the tracking table if it doesn't exist
//         $createTableQuery = "CREATE TABLE vtiger_sos_notifications (
//             id INT AUTO_INCREMENT PRIMARY KEY,
//             sos_id INT NOT NULL,
//             notification_type VARCHAR(50) NOT NULL,
//             sent_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
//             UNIQUE KEY unique_sos_notification (sos_id, notification_type)
//         )";
//         $adb->pquery($createTableQuery, array());
//     }
    
//     // Check if notification has been sent
//     $query = "SELECT id FROM vtiger_sos_notifications 
//               WHERE sos_id = ? AND notification_type = ?";
//     $result = $adb->pquery($query, array($sosId, $notificationType));
    
//     return ($adb->num_rows($result) > 0);
// }

// /**
//  * Record that SOS notification has been sent
//  */
// function recordSOSNotificationSent($sosId, $notificationType) {
//     global $adb;
    
//     $query = "INSERT INTO vtiger_sos_notifications (sos_id, notification_type) 
//               VALUES (?, ?) 
//               ON DUPLICATE KEY UPDATE sent_time = CURRENT_TIMESTAMP";
//     $adb->pquery($query, array($sosId, $notificationType));
// }

// /**
//  * IMPROVED: Role-based SOS notification system
//  * Implements the cascading notification system as per requirements
//  */
// function SendSOSAlertNotification($entityData) {
//     global $adb, $root_directory;
//     $notificationsSent = false;

//     try {
//         $recordInfo = $entityData->{'data'};
//         $id = $recordInfo['id'];
//         $id = explode('x', $id);
//         $id = $id[1];
            
//         require_once $root_directory . 'vendor/autoload.php';
//         $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';

//         // Get SOS alert details with creator role
//         $query = "SELECT sa.*,
//         c.smcreatorid, c.modifiedby,
//         sac.accepted_by_userid,
//         sb.blockname AS block, 
//         sf.platname AS flat,
//         r.rolename AS creator_role
//         FROM vtiger_sosalert sa
//         INNER JOIN vtiger_crmentity c ON c.crmid = sa.sosalertid 
//         LEFT JOIN vtiger_sosalert_acceptance sac  ON sa.sosalertid = sac.sosalertid
//         LEFT JOIN vtiger_socblocks sb ON sa.sos_related_block = sb.socblocksid
//         LEFT JOIN vtiger_plat sf ON sa.sos_related_flat = sf.platid
//         LEFT JOIN vtiger_user2role u2r ON c.smcreatorid = u2r.userid
//         LEFT JOIN vtiger_role r ON u2r.roleid = r.roleid
//         WHERE sa.sosalertid = ?";


//         $result = $adb->pquery($query, array($id));

//         if ($adb->num_rows($result) <= 0) {
//             error_log("SOS alert record not found: $id");
//             return false;
//         }
        
//         $sosData = $adb->fetch_array($result);
//         // print_r($sosData);die();
//         $sosOwnerName = $sosData['sos_ownername'];
//         $sosType = $sosData['sos_type'];
//         $creatorRole = $sosData['creator_role'];
        
//         // Get Firebase access token
//         $accessToken = getFirrebaseAccessToken($keyFilePath);
//         if (!$accessToken) {
//             error_log("Failed to get Firebase access token");
//             return false;
//         }

//         // SCENARIO 1: Owner/Tenant triggers SOS -> Send to Facility Manager, Supervisor, and Admin
//         if ($sosData['sos_status'] === 'Not Accepted' || empty($sosData['sos_status'])) {
//             $notificationType = 'owner_tenant_trigger';
            
//             if (!hasSOSNotificationBeenSent($sosData['sosalertid'], $notificationType)) {
//                 // Get target users for this scenario
//                 $facilityManagers = getUserByRoleName('Facility Manager');
//                 $securitySupervisors = getUserByRoleName('Security Supervisor');
//                 $superAdmins = getUserByRoleName('Super Admin');
                
//                 $targetUsers = array_unique(array_merge($facilityManagers, $securitySupervisors, $superAdmins));
                
//                 $title = "⚠️ EMERGENCY SOS ALERT ⚠️";
//                 $body = "$sosOwnerName ($creatorRole) has triggered a $sosType alert. Immediate assistance required!";
                
//                 $successCount = 0;
//                 foreach ($targetUsers as $userId) {
//                     $deviceIds = getUserrsDevicIds($userId);
//                     foreach ($deviceIds as $deviceId) {
//                         if (sendSOSNotificationToDevice($deviceId, $title, $body, $sosData, $accessToken)) {
//                             $successCount++;
//                         }
//                     }
//                 }
                
//                 if ($successCount > 0) {
//                     recordSOSNotificationSent($sosData['sosalertid'], $notificationType);
//                     $notificationsSent = true;
//                     // var_dump("Scenario 1: Owner/Tenant SOS sent to $successCount devices");die();
//                 }
//             }
//         }

//         // SCENARIO 2: Supervisor triggers SOS -> Send to Facility Manager and Admin
//         $triggerUserRole = getUserRoleName($sosData['smcreatorid']);
//         if ($triggerUserRole === 'Security Supervisor') {
//             $notificationType = 'supervisor_trigger';
            
//             if (!hasSOSNotificationBeenSent($sosData['sosalertid'], $notificationType)) {
//                 // Get target users for this scenario
//                 $facilityManagers = getUserByRoleName('Facility Manager');
//                 $superAdmins = getUserByRoleName('Super Admin');
                
//                 $targetUsers = array_unique(array_merge($facilityManagers, $superAdmins));
                
//                 $title = "🚨 SUPERVISOR SOS ALERT 🚨";
//                 $body = "$sosOwnerName (Supervisor) has triggered a $sosType alert. Manager attention required!";
                
//                 $successCount = 0;
//                 foreach ($targetUsers as $userId) {
//                     $deviceIds = getUserrsDevicIds($userId);
//                     foreach ($deviceIds as $deviceId) {
//                         if (sendSOSNotificationToDevice($deviceId, $title, $body, $sosData, $accessToken)) {
//                             $successCount++;
//                         }
//                     }
//                 }
                
//                 if ($successCount > 0) {
//                     recordSOSNotificationSent($sosData['sosalertid'], $notificationType);
//                     $notificationsSent = true;
//                     error_log("Scenario 2: Supervisor SOS sent to $successCount devices");
//                 }
//             }
//         }

//         // SCENARIO 3: Facility Manager triggers SOS -> Send to Supervisor and Admin
//         if ($triggerUserRole === 'Facility Manager') {
//             $notificationType = 'facility_manager_trigger';
            
//             if (!hasSOSNotificationBeenSent($sosData['sosalertid'], $notificationType)) {
//                 // Get target users for this scenario
//                 $securitySupervisors = getUserByRoleName('Security Supervisor');
//                 $superAdmins = getUserByRoleName('Super Admin');
                
//                 $targetUsers = array_unique(array_merge($securitySupervisors, $superAdmins));
                
//                 $title = "🚨 FACILITY MANAGER SOS ALERT 🚨";
//                 $body = "$sosOwnerName (Facility Manager) has triggered a $sosType alert. Immediate escalation required!";
                
//                 $successCount = 0;
//                 foreach ($targetUsers as $userId) {
//                     $deviceIds = getUserrsDevicIds($userId);
//                     foreach ($deviceIds as $deviceId) {
//                         if (sendSOSNotificationToDevice($deviceId, $title, $body, $sosData, $accessToken)) {
//                             $successCount++;
//                         }
//                     }
//                 }
                
//                 if ($successCount > 0) {
//                     recordSOSNotificationSent($sosData['sosalertid'], $notificationType);
//                     $notificationsSent = true;
//                     error_log("Scenario 3: Facility Manager SOS sent to $successCount devices");
//                 }
//             }
//         }

//         // SCENARIO 4: Admin triggers SOS -> Send to Supervisor and Facility Manager
//         if ($triggerUserRole === 'Super Admin') {
//             $notificationType = 'admin_trigger';
            
//             if (!hasSOSNotificationBeenSent($sosData['sosalertid'], $notificationType)) {
//                 // Get target users for this scenario
//                 $securitySupervisors = getUserByRoleName('Security Supervisor');
//                 $facilityManagers = getUserByRoleName('Facility Manager');
                
//                 $targetUsers = array_unique(array_merge($securitySupervisors, $facilityManagers));
                
//                 $title = "🚨 ADMIN SOS ALERT 🚨";
//                 $body = "$sosOwnerName (Admin) has triggered a $sosType alert. All hands assistance required!";
                
//                 $successCount = 0;
//                 foreach ($targetUsers as $userId) {
//                     $deviceIds = getUserrsDevicIds($userId);
//                     foreach ($deviceIds as $deviceId) {
//                         if (sendSOSNotificationToDevice($deviceId, $title, $body, $sosData, $accessToken)) {
//                             $successCount++;
//                         }
//                     }
//                 }
                
//                 if ($successCount > 0) {
//                     recordSOSNotificationSent($sosData['sosalertid'], $notificationType);
//                     $notificationsSent = true;
//                     error_log("Scenario 4: Admin SOS sent to $successCount devices");
//                 }
//             }
//         }

//         // ACKNOWLEDGMENT NOTIFICATION: When SOS is accepted
//         if ($sosData['sos_status'] === 'Accepted') {
//             $notificationType = 'acknowledgment_notification';
            
//             if (!hasSOSNotificationBeenSent($sosData['sosalertid'], $notificationType)) {
//                 // Get the SOS owner/creator user ID
//                 $ownerUserId = getSOSOwnerUserId($sosData['smcreatorid']);
                
//                 if ($ownerUserId) {
//                     // Determine who accepted the SOS
//                     $acceptedByUserId = null;
//                     if (isset($recordInfo['assigned_user_id'])) {
//                         $acceptedByUserId = $recordInfo['assigned_user_id'];
//                     } elseif (!empty($sosData['accepted_by_userid'])) {
//                         $acceptedByUserId = $sosData['accepted_by_userid'];
//                     }
                    
//                     if ($acceptedByUserId) {
//                         $acceptorName = getUserFirstName($acceptedByUserId);
//                         $acceptorRole = getUserRoleName($acceptedByUserId);
                        
//                         $title = "✅ SOS Alert Acknowledged";
//                         $body = "Your SOS alert has been accepted by $acceptorName ($acceptorRole). Help is on the way!";
                        
//                         $successCount = 0;
//                         $deviceIds = getUserrsDevicIds($ownerUserId);
                        
//                         foreach ($deviceIds as $deviceId) {
//                             if (sendSOSAcknowledgmentNotification($deviceId, $title, $body, $sosData, $accessToken)) {
//                                 $successCount++;
//                             }
//                         }
                        
//                         if ($successCount > 0) {
//                             recordSOSNotificationSent($sosData['sosalertid'], $notificationType);
//                             $notificationsSent = true;
//                             error_log("Acknowledgment notification sent to SOS owner");
//                         }
//                     }
//                 }
//             }
//         }
        
//         return $notificationsSent;
        
//     } catch (Exception $e) {
//         error_log("Error in improved SOS alert notification: " . $e->getMessage());
//         return false;
//     }
// }



/**
 * Fixed Custom functions to send push notifications for SOS Alert module
 * Issues Fixed:
 * 1. SOS creator will not receive notifications for their own SOS
 * 2. Proper acceptor role and name in acknowledgment notifications
 */

function getUserByRoleName($roleName) {
    global $adb;
    $userIds = array();
    
    $query = "SELECT vtiger_users.id
          FROM vtiger_users
          JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid
          JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid
          WHERE vtiger_role.rolename = ? AND vtiger_users.status = 'Active'";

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

/**
 * Get user role name by user ID
 */
function getUserRoleName($userId) {
    global $adb;
    $result = $adb->pquery("SELECT roleid FROM vtiger_user2role WHERE userid = ?", array($userId));
    if ($adb->num_rows($result) > 0) {
        $roleId = $adb->query_result($result, 0, 'roleid');
        $roleResult = $adb->pquery("SELECT rolename FROM vtiger_role WHERE roleid = ?", array($roleId));
        if ($adb->num_rows($roleResult) > 0) {
            return $adb->query_result($roleResult, 0, 'rolename');
        }
    }
    return 'Unknown';
}

/**
 * Get user's full name by user ID
 */
function getUsrFullName($userId) {
    global $adb;

    if (is_numeric($userId)) {
        $query = "SELECT CONCAT(first_name, ' ', last_name) AS name FROM vtiger_users WHERE id = ?";
        $result = $adb->pquery($query, [$userId]);
        if ($adb->num_rows($result) > 0) {
            return $adb->query_result($result, 0, 'name');
        } else {
            $query = "SELECT groupname AS name FROM vtiger_groups WHERE groupid = ?";
            $result = $adb->pquery($query, [$userId]);
            if ($adb->num_rows($result) > 0) {
                return $adb->query_result($result, 0, 'name');
            }
        }
    }
    return 'Unknown User';
}

/**
 * FIXED: Get the actual user who accepted the SOS
 */
function getSOSAcceptorDetails($sosId) {
    global $adb;
    
    // First check if there's a specific acceptance table
    $query = "SELECT accepted_by_userid FROM vtiger_sosalert_acceptance WHERE sosalertid = ? ORDER BY id DESC LIMIT 1";
    $result = $adb->pquery($query, array($sosId));
    
    if ($adb->num_rows($result) > 0) {
        $acceptorId = $adb->query_result($result, 0, 'accepted_by_userid');
        if ($acceptorId) {
            return array(
                'id' => $acceptorId,
                'name' => getUsrFullName($acceptorId),
                'role' => getUserRoleName($acceptorId)
            );
        }
    }
    
    // Fallback: check modifiedby from crmentity
    $query = "SELECT c.modifiedby FROM vtiger_crmentity c 
              INNER JOIN vtiger_sosalert sa ON c.crmid = sa.sosalertid 
              WHERE sa.sosalertid = ? AND sa.sos_status = 'Accepted'";
    $result = $adb->pquery($query, array($sosId));
    
    if ($adb->num_rows($result) > 0) {
        $acceptorId = $adb->query_result($result, 0, 'modifiedby');
        if ($acceptorId) {
            return array(
                'id' => $acceptorId,
                'name' => getUsrFullName($acceptorId),
                'role' => getUserRoleName($acceptorId)
            );
        }
    }
    
    return array(
        'id' => null,
        'name' => 'System',
        'role' => 'System'
    );
}

/**
 * Send SOS notification with Accept action to specific roles
 * FIXED: Exclude creator from receiving notifications
 */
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
                "action_1" => "ACCEPT",
                "action_1_label" => "ACCEPT",
                "action_2" => "RESPOND",
                "action_2_label" => "RESPOND",
                "record_id" => (string)"144x".$sosData['sosalertid'],
                "sos_type" => $sosData['sos_type'],
                "sos_owner_name" => $sosData['sos_ownername'],
                "blockid" => "96x".$sosData['sos_related_block'],
                "block" => $sosData['block'],
                "soceity_no" => $sosData['flat'],
                "society_no_id" => "97x".$sosData['sos_related_flat'],
                "assigned_user_id" => $sosData['smcreatorid'],
                "creator_role" => $sosData['creator_role'] ?? 'Unknown'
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
 * FIXED: Send acknowledgment notification with proper acceptor details
 */
function sendSOSAcknowledgmentNotification($fcmToken, $title, $body, $sosData, $accessToken, $acceptorDetails) {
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
                "noti_type" => "sos_acknowledgment",
                "record_id" => (string)"144x".$sosData['sosalertid'],
                "sos_type" => $sosData['sos_type'],
                "sos_owner_name" => $sosData['sos_ownername'],
                "blockid" => "96x".$sosData['sos_related_block'],
                "block" => $sosData['block'],
                "soceity_no" => $sosData['flat'],
                "society_no_id" => "97x".$sosData['sos_related_flat'],
                "assigned_user_id" => $sosData['smcreatorid'],
                "sos_status" => $sosData['sos_status'],
                "creator_role" => $sosData['creator_role'] ?? 'Unknown',
                // FIXED: Add acceptor details
                "acceptor_name" => $acceptorDetails['name'],
                "acceptor_role" => $acceptorDetails['role'],
                "acceptor_id" => $acceptorDetails['id']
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
 * Get SOS owner/tenant user ID by creator ID
 */
function getSOSOwnerUserId($creatorId) {
    global $adb;
    
    $query = "SELECT id FROM vtiger_users WHERE id = ?";
    $result = $adb->pquery($query, array($creatorId));
    
    if ($adb->num_rows($result) > 0) {
        $row = $adb->fetch_array($result);
        return $row['id'];
    }
    
    return null;
}

/**
 * Check if SOS notification has already been sent for this status change
 */
function hasSOSNotificationBeenSent($sosId, $notificationType) {
    global $adb;
    
    // Check if a notification tracking table exists, if not create it
    $checkTableQuery = "SHOW TABLES LIKE 'vtiger_sos_notifications'";
    $tableResult = $adb->pquery($checkTableQuery, array());
    
    if ($adb->num_rows($tableResult) == 0) {
        // Create the tracking table if it doesn't exist
        $createTableQuery = "CREATE TABLE vtiger_sos_notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            sos_id INT NOT NULL,
            notification_type VARCHAR(50) NOT NULL,
            sent_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_sos_notification (sos_id, notification_type)
        )";
        $adb->pquery($createTableQuery, array());
    }
    
    // Check if notification has been sent
    $query = "SELECT id FROM vtiger_sos_notifications 
              WHERE sos_id = ? AND notification_type = ?";
    $result = $adb->pquery($query, array($sosId, $notificationType));
    
    return ($adb->num_rows($result) > 0);
}

/**
 * Record that SOS notification has been sent
 */
function recordSOSNotificationSent($sosId, $notificationType) {
    global $adb;
    
    $query = "INSERT INTO vtiger_sos_notifications (sos_id, notification_type) 
              VALUES (?, ?) 
              ON DUPLICATE KEY UPDATE sent_time = CURRENT_TIMESTAMP";
    $adb->pquery($query, array($sosId, $notificationType));
}

/**
 * FIXED: Role-based SOS notification system with exclusion of creator
 */
function SendSOSAlertNotification($entityData) {
    global $adb, $root_directory;
    $notificationsSent = false;

    try {
        $recordInfo = $entityData->{'data'};
        $id = $recordInfo['id'];
        $id = explode('x', $id);
        $id = $id[1];
            
        require_once $root_directory . 'vendor/autoload.php';
        $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';

        // Get SOS alert details with creator role
        $query = "SELECT sa.*,
        c.smcreatorid, c.modifiedby,
        sac.accepted_by_userid,
        sb.blockname AS block, 
        sf.platname AS flat,
        r.rolename AS creator_role
        FROM vtiger_sosalert sa
        INNER JOIN vtiger_crmentity c ON c.crmid = sa.sosalertid 
        LEFT JOIN vtiger_sosalert_acceptance sac ON sa.sosalertid = sac.sosalertid
        LEFT JOIN vtiger_socblocks sb ON sa.sos_related_block = sb.socblocksid
        LEFT JOIN vtiger_plat sf ON sa.sos_related_flat = sf.platid
        LEFT JOIN vtiger_user2role u2r ON c.smcreatorid = u2r.userid
        LEFT JOIN vtiger_role r ON u2r.roleid = r.roleid
        WHERE sa.sosalertid = ?";

        $result = $adb->pquery($query, array($id));

        if ($adb->num_rows($result) <= 0) {
            error_log("SOS alert record not found: $id");
            return false;
        }
        
        $sosData = $adb->fetch_array($result);
        $sosOwnerName = $sosData['sos_ownername'];
        $sosType = $sosData['sos_type'];
        $creatorRole = $sosData['creator_role'];
        $creatorId = $sosData['smcreatorid']; // FIXED: Store creator ID to exclude from notifications
        
        // Get Firebase access token
        $accessToken = getFirrebaseAccessToken($keyFilePath);
        if (!$accessToken) {
            error_log("Failed to get Firebase access token");
            return false;
        }

        // Get the role of the user who triggered the SOS
        $triggerUserRole = getUserRoleName($sosData['smcreatorid']);

        // SCENARIO 1: Owner/Tenant triggers SOS -> Send to Facility Manager, Supervisor, and Admin
        if (($sosData['sos_status'] === 'Not Accepted' || empty($sosData['sos_status'])) && 
            ($triggerUserRole === 'Owner' || $triggerUserRole === 'Tenant' || !in_array($triggerUserRole, ['Facility Manager', 'Security Supervisor', 'Super Admin']))) {
            
            $notificationType = 'owner_tenant_trigger';
            
            if (!hasSOSNotificationBeenSent($sosData['sosalertid'], $notificationType)) {
                // Get target users for this scenario
                $facilityManagers = getUserByRoleName('Facility Manager');
                $securitySupervisors = getUserByRoleName('Security Supervisor');
                $superAdmins = getUserByRoleName('Super Admin');
                
                $targetUsers = array_unique(array_merge($facilityManagers, $securitySupervisors, $superAdmins));
                
                // FIXED: Exclude creator from receiving notifications
                $targetUsers = array_filter($targetUsers, function($userId) use ($creatorId) {
                    return $userId != $creatorId;
                });
                
                $title = "⚠️ EMERGENCY SOS ALERT ⚠️";
                $body = "$sosOwnerName ($creatorRole) has triggered a $sosType alert. Immediate assistance required!";
                
                $successCount = 0;
                foreach ($targetUsers as $userId) {
                    $deviceIds = getUserrsDevicIds($userId);
                    foreach ($deviceIds as $deviceId) {
                        if (sendSOSNotificationToDevice($deviceId, $title, $body, $sosData, $accessToken)) {
                            $successCount++;
                        }
                    }
                }
                
                if ($successCount > 0) {
                    recordSOSNotificationSent($sosData['sosalertid'], $notificationType);
                    $notificationsSent = true;
                    error_log("Scenario 1: Owner/Tenant SOS sent to $successCount devices (excluding creator)");
                }
            }
        }

        // SCENARIO 2: Supervisor triggers SOS -> Send to Facility Manager and Admin (excluding creator)
        if ($triggerUserRole === 'Security Supervisor') {
            $notificationType = 'supervisor_trigger';
            
            if (!hasSOSNotificationBeenSent($sosData['sosalertid'], $notificationType)) {
                // Get target users for this scenario
                $facilityManagers = getUserByRoleName('Facility Manager');
                $superAdmins = getUserByRoleName('Super Admin');
                
                $targetUsers = array_unique(array_merge($facilityManagers, $superAdmins));
                
                // FIXED: Exclude creator from receiving notifications
                $targetUsers = array_filter($targetUsers, function($userId) use ($creatorId) {
                    return $userId != $creatorId;
                });
                
                $title = "🚨 SUPERVISOR SOS ALERT 🚨";
                $body = "$sosOwnerName (Supervisor) has triggered a $sosType alert. Manager attention required!";
                
                $successCount = 0;
                foreach ($targetUsers as $userId) {
                    $deviceIds = getUserrsDevicIds($userId);
                    foreach ($deviceIds as $deviceId) {
                        if (sendSOSNotificationToDevice($deviceId, $title, $body, $sosData, $accessToken)) {
                            $successCount++;
                        }
                    }
                }
                
                if ($successCount > 0) {
                    recordSOSNotificationSent($sosData['sosalertid'], $notificationType);
                    $notificationsSent = true;
                    error_log("Scenario 2: Supervisor SOS sent to $successCount devices (excluding creator)");
                }
            }
        }

        // SCENARIO 3: Facility Manager triggers SOS -> Send to Supervisor and Admin (excluding creator)
        if ($triggerUserRole === 'Facility Manager') {
            $notificationType = 'facility_manager_trigger';
            
            if (!hasSOSNotificationBeenSent($sosData['sosalertid'], $notificationType)) {
                // Get target users for this scenario
                $securitySupervisors = getUserByRoleName('Security Supervisor');
                $superAdmins = getUserByRoleName('Super Admin');
                
                $targetUsers = array_unique(array_merge($securitySupervisors, $superAdmins));
                
                // FIXED: Exclude creator from receiving notifications
                $targetUsers = array_filter($targetUsers, function($userId) use ($creatorId) {
                    return $userId != $creatorId;
                });
                
                $title = "🚨 FACILITY MANAGER SOS ALERT 🚨";
                $body = "$sosOwnerName (Facility Manager) has triggered a $sosType alert. Immediate escalation required!";
                
                $successCount = 0;
                foreach ($targetUsers as $userId) {
                    $deviceIds = getUserrsDevicIds($userId);
                    foreach ($deviceIds as $deviceId) {
                        if (sendSOSNotificationToDevice($deviceId, $title, $body, $sosData, $accessToken)) {
                            $successCount++;
                        }
                    }
                }
                
                if ($successCount > 0) {
                    recordSOSNotificationSent($sosData['sosalertid'], $notificationType);
                    $notificationsSent = true;
                    error_log("Scenario 3: Facility Manager SOS sent to $successCount devices (excluding creator)");
                }
            }
        }

        // SCENARIO 4: Admin triggers SOS -> Send to Supervisor and Facility Manager (excluding creator)
        if ($triggerUserRole === 'Super Admin') {
            $notificationType = 'admin_trigger';
            
            if (!hasSOSNotificationBeenSent($sosData['sosalertid'], $notificationType)) {
                // Get target users for this scenario
                $securitySupervisors = getUserByRoleName('Security Supervisor');
                $facilityManagers = getUserByRoleName('Facility Manager');
                
                $targetUsers = array_unique(array_merge($securitySupervisors, $facilityManagers));
                
                // FIXED: Exclude creator from receiving notifications
                $targetUsers = array_filter($targetUsers, function($userId) use ($creatorId) {
                    return $userId != $creatorId;
                });
                
                $title = "🚨 ADMIN SOS ALERT 🚨";
                $body = "$sosOwnerName (Admin) has triggered a $sosType alert. All hands assistance required!";
                
                $successCount = 0;
                foreach ($targetUsers as $userId) {
                    $deviceIds = getUserrsDevicIds($userId);
                    foreach ($deviceIds as $deviceId) {
                        if (sendSOSNotificationToDevice($deviceId, $title, $body, $sosData, $accessToken)) {
                            $successCount++;
                        }
                    }
                }
                
                if ($successCount > 0) {
                    recordSOSNotificationSent($sosData['sosalertid'], $notificationType);
                    $notificationsSent = true;
                    error_log("Scenario 4: Admin SOS sent to $successCount devices (excluding creator)");
                }
            }
        }

        // ACKNOWLEDGMENT NOTIFICATION: When SOS is accepted
        if ($sosData['sos_status'] === 'Accepted') {
            $notificationType = 'acknowledgment_notification';
            
            if (!hasSOSNotificationBeenSent($sosData['sosalertid'], $notificationType)) {
                // Get the SOS owner/creator user ID
                $ownerUserId = getSOSOwnerUserId($sosData['smcreatorid']);
                
                if ($ownerUserId) {
                    // FIXED: Get proper acceptor details
                    $acceptorDetails = getSOSAcceptorDetails($sosData['sosalertid']);
                    
                    $title = "✅ SOS Alert Acknowledged";
                    $body = "Your SOS alert has been accepted by {$acceptorDetails['name']} ({$acceptorDetails['role']}). Help is on the way!";
                    
                    $successCount = 0;
                    $deviceIds = getUserrsDevicIds($ownerUserId);
                    
                    foreach ($deviceIds as $deviceId) {
                        if (sendSOSAcknowledgmentNotification($deviceId, $title, $body, $sosData, $accessToken, $acceptorDetails)) {
                            $successCount++;
                        }
                    }
                    
                    if ($successCount > 0) {
                        recordSOSNotificationSent($sosData['sosalertid'], $notificationType);
                        $notificationsSent = true;
                        error_log("FIXED: Acknowledgment notification sent to SOS owner with acceptor details: {$acceptorDetails['name']} ({$acceptorDetails['role']})");
                    }
                }
            }
        }
        
        return $notificationsSent;
        
    } catch (Exception $e) {
        error_log("Error in fixed SOS alert notification: " . $e->getMessage());
        return false;
    }
}


?>