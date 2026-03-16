<?php

// class Mobile_WS_sendChatMessage extends Mobile_WS_Controller {

//     function process(Mobile_API_Request $request) {
//         $adb = PearDatabase::getInstance();
//         $current_user = Users_Record_Model::getCurrentUserModel();
        
//         try {
//             // Set timezone at the start of the process
//             $this->ensureTimezoneConsistency();
            
//             $senderId = $current_user->getId();
//             $receiverId = $request->get('receiver_id');
//             $messageContent = $request->get('message_content');
//             $chatType = $request->get('chat_type', 'private');
//             $relatedTo = $request->get('related_to', 0);
            
//             // Validate required fields
//             if (empty($receiverId) || empty($messageContent)) {
//                 throw new Exception('Receiver ID and message content are required');
//             }
            
//             // Generate unique ID for VTiger
//             $messageId = $this->generateVtigerId();
            
//             // Get current timestamp once and use consistently
//             $currentTimestamp = $this->getCurrentTimestamp();
            
//             // First insert into crmentity table
//             $this->insertIntoCrmEntity($messageId, $senderId, 'ModComments', $currentTimestamp);
            
//             // Then insert message into modcomments table
//             $insertQuery = "INSERT INTO vtiger_modcomments 
//                 (modcommentsid, commentcontent, related_to, parent_comments, customer, userid, is_private, receiverid) 
//                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
//             $params = array(
//                 $messageId,
//                 $messageContent,
//                 $relatedTo,
//                 0,
//                 0,
//                 $senderId,
//                 1,
//                 $receiverId
//             );
            
//             $result = $adb->pquery($insertQuery, $params);
            
//             if (!$result) {
//                 throw new Exception('Failed to insert message into database');
//             }
            
//             // Insert message status with consistent timestamp
//             $this->insertMessageStatus($messageId, $currentTimestamp);
            
//             // Trigger real-time notification with consistent timestamp
//             $this->triggerRealTimeNotification($messageId, $senderId, $receiverId, $messageContent, $currentTimestamp);
            
//             $response = new Mobile_API_Response();
//             $response->setResult(array(
//                 'message_id' => $messageId,
//                 'status' => 'sent',
//                 'timestamp' => $currentTimestamp
//             ));
//             $response->setApiSucessMessage('Message sent successfully');
            
//         } catch (Exception $e) {
//             $response = new Mobile_API_Response();
//             $response->setError($e->getCode(), $e->getMessage());
//         }
        
//         return $response;
//     }
    

//     private function ensureTimezoneConsistency() {
//         $adb = PearDatabase::getInstance();
        
//         date_default_timezone_set('Asia/Kolkata'); 
        
//         try {
//             $adb->pquery("SET time_zone = '+05:30'", array()); 
//         } catch (Exception $e) {
//             error_log("Failed to set MySQL timezone: " . $e->getMessage());
//         }
//     }
    
//     /**
//      * Get current timestamp in consistent format
//      */
//     private function getCurrentTimestamp() {
//         return date('Y-m-d H:i:s');
//     }
    
//     private function generateVtigerId() {
//         $adb = PearDatabase::getInstance();
        
//         $seqQuery = "SELECT id FROM vtiger_crmentity_seq";
//         $seqResult = $adb->pquery($seqQuery);
        
//         if ($seqResult && $adb->num_rows($seqResult) > 0) {
//             $currentId = $adb->query_result($seqResult, 0, 'id');
//             $nextId = $currentId + 1;
            
//             $updateSeqQuery = "UPDATE vtiger_crmentity_seq SET id = ?";
//             $adb->pquery($updateSeqQuery, array($nextId));
            
//             return $nextId;
//         } else {
//             $maxIdQuery = "SELECT MAX(crmid) as max_id FROM vtiger_crmentity";
//             $maxResult = $adb->pquery($maxIdQuery);
//             $maxId = $adb->query_result($maxResult, 0, 'max_id');
//             $nextId = ($maxId ? $maxId + 1 : 1);
            
//             $adb->pquery("INSERT INTO vtiger_crmentity_seq (id) VALUES (?) ON DUPLICATE KEY UPDATE id = ?", 
//                         array($nextId, $nextId));
            
//             return $nextId;
//         }
//     }
    
//     private function insertIntoCrmEntity($crmId, $userId, $setype, $timestamp) {
//         $adb = PearDatabase::getInstance();
        
//         $insertQuery = "INSERT INTO vtiger_crmentity 
//             (crmid, smcreatorid, smownerid, modifiedby, setype, description, createdtime, modifiedtime, 
//              viewedtime, status, version, presence, deleted, label) 
//             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
//         $params = array(
//             $crmId, $userId, $userId, $userId, $setype, '',
//             $timestamp, $timestamp, NULL, NULL, 0, 1, 0, 'Chat Message'
//         );
        
//         $result = $adb->pquery($insertQuery, $params);
        
//         if (!$result) {
//             throw new Exception('Failed to insert into crmentity table');
//         }
        
//         return $result;
//     }
    
//     private function insertMessageStatus($messageId, $timestamp) {
//         $adb = PearDatabase::getInstance();
        
//         $checkTable = "SHOW TABLES LIKE 'vtiger_message_status'";
//         $tableResult = $adb->pquery($checkTable, array());
        
//         if ($adb->num_rows($tableResult) == 0) {
//             $this->createMessageStatusTable();
//         }
        
//         $insertQuery = "INSERT INTO vtiger_message_status 
//             (message_id, status, sent_time, created_at, updated_at) 
//             VALUES (?, ?, ?, ?, ?)";
        
//         $params = array($messageId, 1, $timestamp, $timestamp, $timestamp);
//         $result = $adb->pquery($insertQuery, $params);
        
//         if (!$result) {
//             error_log("Failed to insert message status for message ID: " . $messageId);
//         }
        
//         return $result;
//     }
    
//     private function createMessageStatusTable() {
//         $adb = PearDatabase::getInstance();
        
//         $createTableQuery = "
//             CREATE TABLE IF NOT EXISTS vtiger_message_status (
//                 id INT AUTO_INCREMENT PRIMARY KEY,
//                 message_id INT NOT NULL,
//                 status TINYINT DEFAULT 1,
//                 sent_time TIMESTAMP NULL,
//                 delivered_time TIMESTAMP NULL,
//                 read_time TIMESTAMP NULL,
//                 created_at TIMESTAMP NULL,
//                 updated_at TIMESTAMP NULL,
//                 INDEX idx_message_id (message_id)
//             )";
        
//         try {
//             $adb->pquery($createTableQuery, array());
//             return true;
//         } catch (Exception $e) {
//             error_log("Error creating message status table: " . $e->getMessage());
//             return false;
//         }
//     }
    
//     private function triggerRealTimeNotification($messageId, $senderId, $receiverId, $content, $timestamp) {
//         $notificationData = array(
//             'type' => 'new_message',
//             'message_id' => $messageId,
//             'sender_id' => $senderId,
//             'receiver_id' => $receiverId,
//             'content' => $content,
//             'timestamp' => $timestamp
//         );
        
//         $this->storeNotificationForSSE($receiverId, $notificationData, $timestamp);
//     }
    
//     private function storeNotificationForSSE($userId, $data, $timestamp) {
//         $adb = PearDatabase::getInstance();
        
//         $this->ensureNotificationsTableExists();
        
//         $insertQuery = "INSERT INTO vtiger_chat_notifications 
//             (user_id, notification_data, created_at, is_sent) 
//             VALUES (?, ?, ?, ?)";
        
//         $params = array(
//             $userId,
//             json_encode($data),
//             $timestamp,
//             0
//         );
        
//         try {
//             $adb->pquery($insertQuery, $params);
//         } catch (Exception $e) {
//             error_log("Error storing notification for SSE: " . $e->getMessage());
//         }
//     }
    
//     private function ensureNotificationsTableExists() {
//         $adb = PearDatabase::getInstance();
        
//         $checkTable = "SHOW TABLES LIKE 'vtiger_chat_notifications'";
//         $tableResult = $adb->pquery($checkTable, array());
        
//         if ($adb->num_rows($tableResult) == 0) {
//             $createTableQuery = "
//                 CREATE TABLE IF NOT EXISTS vtiger_chat_notifications (
//                     id INT AUTO_INCREMENT PRIMARY KEY,
//                     user_id INT NOT NULL,
//                     notification_data TEXT NOT NULL,
//                     created_at TIMESTAMP NULL,
//                     is_sent TINYINT DEFAULT 0,
//                     delivered_at TIMESTAMP NULL,
//                     INDEX idx_user_sent (user_id, is_sent),
//                     INDEX idx_created (created_at)
//                 )";
            
//             try {
//                 $adb->pquery($createTableQuery, array());
//             } catch (Exception $e) {
//                 error_log("Error creating notifications table: " . $e->getMessage());
//             }
//         }
//     }
// }



class Mobile_WS_sendChatMessage extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $adb = PearDatabase::getInstance();
        $current_user = Users_Record_Model::getCurrentUserModel();
        
        try {
            // Set timezone at the start of the process
            $this->ensureTimezoneConsistency();
            
            $senderId = $current_user->getId();
            $receiverId = $request->get('receiver_id');
            $messageContent = $request->get('message_content','Attachment');
            $chatType = $request->get('chat_type', 'private');
            $relatedTo = $request->get('related_to', 0);
            
            // Validate required fields
            if (empty($receiverId) || empty($messageContent)) {
                throw new Exception('Receiver ID and message content are required');
            }
            
            // Generate unique ID for VTiger
            $messageId = $this->generateVtigerId();
            
            // Get current timestamp once and use consistently
            $currentTimestamp = $this->getCurrentTimestamp();
            
            // First insert into crmentity table
            $this->insertIntoCrmEntity($messageId, $senderId, 'ModComments', $currentTimestamp);
            
            // Then insert message into modcomments table
            $insertQuery = "INSERT INTO vtiger_modcomments 
                (modcommentsid, commentcontent, related_to, parent_comments, customer, userid, is_private, receiverid) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $params = array(
                $messageId,
                $messageContent,
                $relatedTo,
                0,
                0,
                $senderId,
                1,
                $receiverId
            );
            
            $result = $adb->pquery($insertQuery, $params);
            
            if (!$result) {
                throw new Exception('Failed to insert message into database');
            }
            
            // Insert message status with consistent timestamp
            $this->insertMessageStatus($messageId, $currentTimestamp);
            
            // Trigger real-time notification with consistent timestamp
            $this->triggerRealTimeNotification($messageId, $senderId, $receiverId, $messageContent, $currentTimestamp);
            
            // Send push notification after successful message insertion
            $this->sendPushNotification($messageId, $senderId, $receiverId, $messageContent, $currentTimestamp);
            
            $response = new Mobile_API_Response();
            $response->setResult(array(
                'message_id' => $messageId,
                'status' => 'sent',
                'timestamp' => $currentTimestamp
            ));
            $response->setApiSucessMessage('Message sent successfully');
            
        } catch (Exception $e) {
            $response = new Mobile_API_Response();
            $response->setError($e->getCode(), $e->getMessage());
        }
        
        return $response;
    }
    
    /**
     * Send push notification to receiver
     */
    private function sendPushNotification($messageId, $senderId, $receiverId, $messageContent, $timestamp) {
        try {
            global $root_directory;
            
            // Get sender information
            $senderInfo = $this->getSenderInfo($senderId);
            $senderName = $senderInfo['last_name'] ?? 'Unknown User';
            
            // Prepare notification data
            $notificationData = array(
                'message_id' => $messageId,
                'sender_id' => $senderId,
                'receiver_id' => $receiverId,
                'message_content' => $messageContent,
                'sender_name' => $senderName,
                'timestamp' => $timestamp
            );
            
            // Load Firebase credentials
            require_once $root_directory . 'vendor/autoload.php';
            $keyFilePath = $root_directory . 'vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json';
            
            $accessToken = $this->getFirebaseAccessToken($keyFilePath);
            if (!$accessToken) {
                error_log("Failed to get Firebase access token for message: " . $messageId);
                return false;
            }
            
            // Get receiver's device IDs
            $deviceIds = $this->getUserDeviceId($receiverId);
            
            if (empty($deviceIds)) {
                error_log("No device IDs found for receiver: " . $receiverId);
                return false;
            }
            
            $title = "New Message from " . $senderName;
            $body = substr($messageContent, 0, 100) . (strlen($messageContent) > 100 ? '...' : '');
            
            $chatPayload = [
                'record_id' => $messageId,
                'message_content' => $messageContent,
                'related_to' => '',
                'senderid' => $senderId,
                'receiverid' => $receiverId,
                'created_by' => $senderName,
                'timestamp' => $timestamp
            ];
            
            $successCount = 0;
            $totalDevices = count($deviceIds);
            
            foreach ($deviceIds as $deviceId) {
                if ($this->sendChatNotificationToDevice($deviceId, $title, $body, $chatPayload, $accessToken)) {
                    $successCount++;
                }
            }
            
            // Update message delivery status if at least one notification was sent
            if ($successCount > 0) {
                $this->updateMessageDeliveryStatus($messageId);
                error_log("Push notification sent successfully: $successCount out of $totalDevices devices for message: $messageId");
                return true;
            }
            
            error_log("Failed to send push notification for message: $messageId");
            return false;
            
        } catch (Exception $e) {
            error_log("Error sending push notification for message $messageId: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get sender information
     */
    private function getSenderInfo($senderId) {
        $adb = PearDatabase::getInstance();
        
        $query = "SELECT id, first_name, last_name, user_name FROM vtiger_users WHERE id = ?";
        $result = $adb->pquery($query, [$senderId]);
        
        if ($adb->num_rows($result) > 0) {
            return $adb->fetch_array($result);
        }
        
        return array();
    }
    
    /**
     * Get Firebase access token
     */
    private function getFirebaseAccessToken($keyFilePath) {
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
     * Send notification to specific device
     */
    private function sendChatNotificationToDevice($fcmToken, $title, $body, $chatData, $accessToken) {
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
                    "record_id" => "28x". $chatData['record_id'],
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

        $response = json_decode($result, true);
        curl_close($ch);

        // Check if the notification was sent successfully
        if (isset($response['name'])) {
            return true;
        } else {
            error_log('FCM Error Response: ' . $result);
            return false;
        }
    }
    
    /**
     * Get user device IDs
     */
    private function getUserDeviceId($userId) {
        $adb = PearDatabase::getInstance();
        $sql = 'SELECT deviceid FROM vtiger_mobilenotifiaction WHERE userid=? AND is_active=1 AND deviceid IS NOT NULL AND deviceid != ""';
        $result = $adb->pquery($sql, [$userId]);

        $deviceIds = [];
        while ($row = $adb->fetch_array($result)) {
            $deviceIds[] = $row['deviceid'];
        }

        return $deviceIds;
    }
    
    /**
     * Update message delivery status
     */
    private function updateMessageDeliveryStatus($messageId) {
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

    private function ensureTimezoneConsistency() {
        $adb = PearDatabase::getInstance();
        
        date_default_timezone_set('Asia/Kolkata'); 
        
        try {
            $adb->pquery("SET time_zone = '+05:30'", array()); 
        } catch (Exception $e) {
            error_log("Failed to set MySQL timezone: " . $e->getMessage());
        }
    }
    
    /**
     * Get current timestamp in consistent format
     */
    private function getCurrentTimestamp() {
        return date('Y-m-d H:i:s');
    }
    
    private function generateVtigerId() {
        $adb = PearDatabase::getInstance();
        
        $seqQuery = "SELECT id FROM vtiger_crmentity_seq";
        $seqResult = $adb->pquery($seqQuery);
        
        if ($seqResult && $adb->num_rows($seqResult) > 0) {
            $currentId = $adb->query_result($seqResult, 0, 'id');
            $nextId = $currentId + 1;
            
            $updateSeqQuery = "UPDATE vtiger_crmentity_seq SET id = ?";
            $adb->pquery($updateSeqQuery, array($nextId));
            
            return $nextId;
        } else {
            $maxIdQuery = "SELECT MAX(crmid) as max_id FROM vtiger_crmentity";
            $maxResult = $adb->pquery($maxIdQuery);
            $maxId = $adb->query_result($maxResult, 0, 'max_id');
            $nextId = ($maxId ? $maxId + 1 : 1);
            
            $adb->pquery("INSERT INTO vtiger_crmentity_seq (id) VALUES (?) ON DUPLICATE KEY UPDATE id = ?", 
                        array($nextId, $nextId));
            
            return $nextId;
        }
    }
    
    private function insertIntoCrmEntity($crmId, $userId, $setype, $timestamp) {
        $adb = PearDatabase::getInstance();
        
        $insertQuery = "INSERT INTO vtiger_crmentity 
            (crmid, smcreatorid, smownerid, modifiedby, setype, description, createdtime, modifiedtime, 
             viewedtime, status, version, presence, deleted, label) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $params = array(
            $crmId, $userId, $userId, $userId, $setype, '',
            $timestamp, $timestamp, NULL, NULL, 0, 1, 0, 'Chat Message'
        );
        
        $result = $adb->pquery($insertQuery, $params);
        
        if (!$result) {
            throw new Exception('Failed to insert into crmentity table');
        }
        
        return $result;
    }
    
    private function insertMessageStatus($messageId, $timestamp) {
        $adb = PearDatabase::getInstance();
        
        $checkTable = "SHOW TABLES LIKE 'vtiger_message_status'";
        $tableResult = $adb->pquery($checkTable, array());
        
        if ($adb->num_rows($tableResult) == 0) {
            $this->createMessageStatusTable();
        }
        
        $insertQuery = "INSERT INTO vtiger_message_status 
            (message_id, status, sent_time, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?)";
        
        $params = array($messageId, 1, $timestamp, $timestamp, $timestamp);
        $result = $adb->pquery($insertQuery, $params);
        
        if (!$result) {
            error_log("Failed to insert message status for message ID: " . $messageId);
        }
        
        return $result;
    }
    
    private function createMessageStatusTable() {
        $adb = PearDatabase::getInstance();
        
        $createTableQuery = "
            CREATE TABLE IF NOT EXISTS vtiger_message_status (
                id INT AUTO_INCREMENT PRIMARY KEY,
                message_id INT NOT NULL,
                status TINYINT DEFAULT 1,
                sent_time TIMESTAMP NULL,
                delivered_time TIMESTAMP NULL,
                read_time TIMESTAMP NULL,
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL,
                INDEX idx_message_id (message_id)
            )";
        
        try {
            $adb->pquery($createTableQuery, array());
            return true;
        } catch (Exception $e) {
            error_log("Error creating message status table: " . $e->getMessage());
            return false;
        }
    }
    
    private function triggerRealTimeNotification($messageId, $senderId, $receiverId, $content, $timestamp) {
        $notificationData = array(
            'type' => 'new_message',
            'message_id' => $messageId,
            'sender_id' => $senderId,
            'receiver_id' => $receiverId,
            'content' => $content,
            'timestamp' => $timestamp
        );
        
        $this->storeNotificationForSSE($receiverId, $notificationData, $timestamp);
    }
    
    private function storeNotificationForSSE($userId, $data, $timestamp) {
        $adb = PearDatabase::getInstance();
        
        $this->ensureNotificationsTableExists();
        
        $insertQuery = "INSERT INTO vtiger_chat_notifications 
            (user_id, notification_data, created_at, is_sent) 
            VALUES (?, ?, ?, ?)";
        
        $params = array(
            $userId,
            json_encode($data),
            $timestamp,
            0
        );
        
        try {
            $adb->pquery($insertQuery, $params);
        } catch (Exception $e) {
            error_log("Error storing notification for SSE: " . $e->getMessage());
        }
    }
    
    private function ensureNotificationsTableExists() {
        $adb = PearDatabase::getInstance();
        
        $checkTable = "SHOW TABLES LIKE 'vtiger_chat_notifications'";
        $tableResult = $adb->pquery($checkTable, array());
        
        if ($adb->num_rows($tableResult) == 0) {
            $createTableQuery = "
                CREATE TABLE IF NOT EXISTS vtiger_chat_notifications (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_id INT NOT NULL,
                    notification_data TEXT NOT NULL,
                    created_at TIMESTAMP NULL,
                    is_sent TINYINT DEFAULT 0,
                    delivered_at TIMESTAMP NULL,
                    INDEX idx_user_sent (user_id, is_sent),
                    INDEX idx_created (created_at)
                )";
            
            try {
                $adb->pquery($createTableQuery, array());
            } catch (Exception $e) {
                error_log("Error creating notifications table: " . $e->getMessage());
            }
        }
    }
}
?>