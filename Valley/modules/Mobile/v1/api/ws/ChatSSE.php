<?php 

class Mobile_WS_chatSSE extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        global $log;
        $current_user = Users_Record_Model::getCurrentUserModel();
        $userId = $current_user->getId();
        
        // Set headers for SSE
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Headers: Cache-Control, Last-Event-ID');
        header('X-Accel-Buffering: no'); // Disable nginx buffering
        
        // Prevent script timeout and handle disconnections
        set_time_limit(0);
        ignore_user_abort(false); // Change to false to detect disconnections
        
        // Send initial connection message immediately
        $this->sendSSEMessage('connected', array(
            'status' => 'connected',
            'user_id' => $userId,
            'timestamp' => date('c'),
            'message' => 'SSE connection established successfully'
        ));
        
        $lastEventId = isset($_SERVER['HTTP_LAST_EVENT_ID']) ? 
            intval($_SERVER['HTTP_LAST_EVENT_ID']) : 0;
        
        $startTime = time();
        $heartbeatCounter = 0;
        
        while (true) {
            // Check if client disconnected
            if (connection_aborted()) {
                error_log("SSE: Client disconnected for user ID: $userId");
                break;
            }
            
            // Send heartbeat every 30 seconds
            if ((time() - $startTime) % 30 == 0) {
                $heartbeatCounter++;
                $this->sendSSEMessage('heartbeat', array(
                    'beat' => $heartbeatCounter,
                    'timestamp' => date('c'),
                    'uptime' => time() - $startTime
                ));
            }
            
            try {
                // Check for new notifications (both chat messages and read receipts)
                $notifications = $this->getNewNotifications($userId, $lastEventId);
                
                if (!empty($notifications)) {
                    foreach ($notifications as $notification) {
                        // Debug logging
                        error_log("SSE: Processing notification ID: " . $notification['id'] . 
                                 ", Type: " . $notification['type'] . 
                                 ", Data: " . print_r($notification['data'], true));
                        
                        // Send different event types based on notification type
                        $eventType = $notification['type'] === 'read_receipt' ? 'read-receipt' : 'chat-notification';
                        
                        $this->sendSSEMessage($eventType, $notification['data'], $notification['id']);
                        $lastEventId = $notification['id'];
                        $this->markNotificationAsSent($notification['id']);
                    }
                } else {
                    // Send periodic "no new messages" to keep connection alive
                    if ((time() - $startTime) % 10 == 0) {
                        $this->sendSSEMessage('status', array(
                            'message' => 'No new notifications',
                            'timestamp' => date('c'),
                            'last_check' => $lastEventId
                        ));
                    }
                }
                
            } catch (Exception $e) {
                error_log("SSE Error: " . $e->getMessage());
                $this->sendSSEMessage('error', array(
                    'error' => $e->getMessage(),
                    'timestamp' => date('c')
                ));
            }
            
            // Shorter sleep for better responsiveness
            sleep(1);
            
            // Safety: Break after 5 minutes to prevent infinite loops
            if ((time() - $startTime) > 300) {
                $this->sendSSEMessage('timeout', array(
                    'message' => 'Connection timeout, please reconnect',
                    'timestamp' => date('c')
                ));
                break;
            }
        }
    }
    
    private function sendSSEMessage($event, $data, $id = null) {
        if ($id) {
            echo "id: {$id}\n";
        }
        echo "event: {$event}\n";
        echo "data: " . json_encode($data) . "\n\n";
        
        // Force immediate output
        if (ob_get_level()) {
            ob_flush();
        }
        flush();
    }
    
    private function getNewNotifications($userId, $lastEventId) {
        $adb = PearDatabase::getInstance();
        
        $checkTable = "SHOW TABLES LIKE 'vtiger_chat_notifications'";
        $tableResult = $adb->pquery($checkTable, []);

        if ($adb->num_rows($tableResult) == 0) {
            $this->createNotificationsTable();
        }

        $query = "SELECT id, user_id, notification_data, notification_type, created_at 
                FROM vtiger_chat_notifications 
                WHERE user_id = ? 
                AND id > ? 
                AND is_sent = 0
                ORDER BY id ASC 
                LIMIT 10";

        try {
            $result = $adb->pquery($query, [$userId, $lastEventId]);
            $notifications = [];

            if ($result) {
                $rowCount = $adb->num_rows($result);
                for ($i = 0; $i < $rowCount; $i++) {
                    $rowData = $adb->query_result_rowdata($result, $i);
                    $notificationType = $rowData['notification_type'];

                    error_log("SSE: Raw notification_data for ID " . $rowData['id'] . ": " . $rowData['notification_data']);

                    $decodedData = null;

                    if (!empty($rowData['notification_data'])) {
                        $cleanJson = trim($rowData['notification_data']);
                        $cleanJson = html_entity_decode($cleanJson, ENT_QUOTES, 'UTF-8');

                        $decodedData = json_decode($cleanJson, true);

                        if (json_last_error() !== JSON_ERROR_NONE) {
                            error_log("SSE: JSON decode error for notification ID " . $rowData['id'] . ": " . json_last_error_msg());
                            error_log("SSE: Problematic JSON after HTML decode: " . $cleanJson);

                            $cleanJson = str_replace(["\r\n", "\r", "\n"], "", $cleanJson);
                            $cleanJson = str_replace("\\", "\\\\", $cleanJson);

                            $decodedData = json_decode($cleanJson, true);

                            if (json_last_error() !== JSON_ERROR_NONE) {
                                error_log("SSE: Still unable to decode JSON after cleaning");
                                $decodedData = [
                                    'error' => 'JSON decode failed',
                                    'raw_data' => $rowData['notification_data'],
                                    'type' => $notificationType
                                ];
                            }
                        }
                    } else {
                        error_log("SSE: Empty notification_data for ID " . $rowData['id']);
                        $decodedData = [
                            'error' => 'Empty notification data',
                            'type' => $notificationType
                        ];
                    }

                    // Attachments for chat_message type
                  if ($rowData['notification_type'] === 'chat_message' && !empty($decodedData['message_id'])) { 
                    global $site_URL;
                        $recordId = $decodedData['message_id'];
                        $idParts = explode('x', $recordId);
                        $crmid = end($idParts);

                        $attachmentQuery = "SELECT a.attachmentsid, a.name, a.path, a.storedname, a.type
                                            FROM vtiger_attachments a
                                            INNER JOIN vtiger_seattachmentsrel rel ON a.attachmentsid = rel.attachmentsid
                                            WHERE rel.crmid = ?";
                        $attResult = $adb->pquery($attachmentQuery, [$crmid]);

                        $attachments = [];
                        while ($attRow = $adb->fetch_array($attResult)) {
                            $filepath = $site_URL.$attRow['path'];
                            $attachments[] = [
                                'name' => $attRow['name'],
                                'url' => $filepath,
                                'type' => $attRow['type']
                            ];
                        }

                        $decodedData['attachments'] = $attachments;
                    }

                    $notifications[] = [
                        'id' => $rowData['id'],
                        'type' => $notificationType,
                        'data' => $decodedData,
                        'created_at' => $rowData['created_at']
                    ];
                }
            }

            return $notifications;
        } catch (Exception $e) {
            error_log("SSE Database Error: " . $e->getMessage());
            return [];
        }
    }

    
    private function markNotificationAsSent($notificationId) {
        $adb = PearDatabase::getInstance();
        
        try {
            $updateQuery = "UPDATE vtiger_chat_notifications 
                            SET is_sent = 1, delivered_at = NOW() 
                            WHERE id = ?";
            
            $adb->pquery($updateQuery, array($notificationId));
        } catch (Exception $e) {
            error_log("SSE: Error marking notification as sent: " . $e->getMessage());
        }
    }
    
    // Method to create the notifications table if it doesn't exist
    private function createNotificationsTable() {
        $adb = PearDatabase::getInstance();
        
        $createTableQuery = "
            CREATE TABLE IF NOT EXISTS vtiger_chat_notifications (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                notification_data TEXT NOT NULL,
                notification_type ENUM('chat_message', 'read_receipt') DEFAULT 'chat_message',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                is_sent TINYINT DEFAULT 0,
                delivered_at TIMESTAMP NULL,
                INDEX idx_user_sent (user_id, is_sent),
                INDEX idx_created (created_at),
                INDEX idx_type (notification_type)
            )";
        
        try {
            $adb->pquery($createTableQuery, array());
            return true;
        } catch (Exception $e) {
            error_log("SSE: Error creating notifications table: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Method to mark a message as read and send read receipt to sender
     * This should be called when receiver reads the message
     */
    public function markMessageAsRead($messageId, $senderId, $receiverId) {
        $adb = PearDatabase::getInstance();
        
        try {
            // Create read receipt notification for the sender
            $readReceiptData = array(
                'message_id' => $messageId,
                'read_by' => $receiverId,
                'read_at' => date('c'),
                'type' => 'read_receipt'
            );
            
            $jsonData = json_encode($readReceiptData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_QUOT | JSON_HEX_APOS);
            
            if ($jsonData === false) {
                error_log("Error encoding read receipt data to JSON: " . json_last_error_msg());
                return false;
            }
            
            // Debug logging
            error_log("SSE: Inserting read receipt JSON: " . $jsonData);
            
            $insertQuery = "INSERT INTO vtiger_chat_notifications 
                           (user_id, notification_data, notification_type, created_at, is_sent) 
                           VALUES (?, ?, 'read_receipt', NOW(), 0)";
            
            $adb->pquery($insertQuery, array($senderId, $jsonData));
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error creating read receipt: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Method to send a chat message notification
     * This should be called when a message is sent
     */
    public function sendChatNotification($receiverId, $messageData) {
        $adb = PearDatabase::getInstance();
        
        try {
            $notificationData = array_merge($messageData, array(
                'type' => 'chat_message',
                'timestamp' => date('c')
            ));
            
            // Ensure proper JSON encoding without HTML encoding
            $jsonData = json_encode($notificationData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_QUOT | JSON_HEX_APOS);
            
            if ($jsonData === false) {
                error_log("Error encoding chat notification data to JSON: " . json_last_error_msg());
                return false;
            }
            
            // Debug logging
            error_log("SSE: Inserting chat notification JSON: " . $jsonData);
            
            $insertQuery = "INSERT INTO vtiger_chat_notifications 
                           (user_id, notification_data, notification_type, created_at, is_sent) 
                           VALUES (?, ?, 'chat_message', NOW(), 0)";
            
            $adb->pquery($insertQuery, array($receiverId, $jsonData));
            
            return true;
            
        } catch (Exception $e) {
            error_log("Error sending chat notification: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Method to get message read status for sender
     * This can be used to check if messages have been read
     */
    public function getMessageReadStatus($messageId, $senderId) {
        $adb = PearDatabase::getInstance();
        
        try {
            $query = "SELECT * FROM vtiger_chat_notifications 
                     WHERE user_id = ? 
                     AND notification_type = 'read_receipt' 
                     AND JSON_EXTRACT(notification_data, '$.message_id') = ?
                     ORDER BY created_at DESC 
                     LIMIT 1";
            
            $result = $adb->pquery($query, array($senderId, $messageId));
            
            if ($result && $adb->num_rows($result) > 0) {
                $rowData = $adb->query_result_rowdata($result, 0);
                $decodedData = json_decode($rowData['notification_data'], true);
                
                if (json_last_error() !== JSON_ERROR_NONE) {
                    error_log("Error decoding read status JSON: " . json_last_error_msg());
                    return null;
                }
                
                return $decodedData;
            }
            
            return null;
            
        } catch (Exception $e) {
            error_log("Error getting message read status: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Debug method to test SSE functionality
     */
    public function testSSEData($userId) {
        $adb = PearDatabase::getInstance();
        
        $query = "SELECT id, user_id, notification_data, notification_type, created_at 
                  FROM vtiger_chat_notifications 
                  WHERE user_id = ? 
                  ORDER BY id DESC 
                  LIMIT 5";
        
        $result = $adb->pquery($query, array($userId));
        
        if ($result) {
            $rowCount = $adb->num_rows($result);
            echo "Found $rowCount notifications for user $userId:\n";
            
            for ($i = 0; $i < $rowCount; $i++) {
                $rowData = $adb->query_result_rowdata($result, $i);
                echo "ID: " . $rowData['id'] . "\n";
                echo "Type: " . $rowData['notification_type'] . "\n";
                echo "Raw Data: " . $rowData['notification_data'] . "\n";
                
                $decoded = json_decode($rowData['notification_data'], true);
                echo "Decoded: " . print_r($decoded, true) . "\n";
                echo "JSON Error: " . json_last_error_msg() . "\n";
                echo "---\n";
            }
        }
    }
}



// class Mobile_WS_chatSSE extends Mobile_WS_Controller {

//     function process(Mobile_API_Request $request) {
//         global $log;
//         $current_user = Users_Record_Model::getCurrentUserModel();
//         $userId = $current_user->getId();
        
//         // Set headers for SSE
//         header('Content-Type: text/event-stream');
//         header('Cache-Control: no-cache');
//         header('Connection: keep-alive');
//         header('Access-Control-Allow-Origin: *');
//         header('Access-Control-Allow-Headers: Cache-Control, Last-Event-ID');
//         header('X-Accel-Buffering: no'); // Disable nginx buffering
        
//         // Prevent script timeout and handle disconnections
//         set_time_limit(0);
//         ignore_user_abort(false);
        
//         // Send initial connection message immediately
//         $this->sendSSEMessage('connected', array(
//             'status' => 'connected',
//             'user_id' => $userId,
//             'timestamp' => date('c'),
//             'message' => 'SSE connection established successfully'
//         ));
        
//         $lastEventId = isset($_SERVER['HTTP_LAST_EVENT_ID']) ? 
//             intval($_SERVER['HTTP_LAST_EVENT_ID']) : 0;
        
//         $startTime = time();
//         $heartbeatCounter = 0;
        
//         while (true) {
//             // Check if client disconnected
//             if (connection_aborted()) {
//                 error_log("SSE: Client disconnected for user ID: $userId");
//                 break;
//             }
            
//             // Send heartbeat every 30 seconds
//             if ((time() - $startTime) % 30 == 0) {
//                 $heartbeatCounter++;
//                 $this->sendSSEMessage('heartbeat', array(
//                     'beat' => $heartbeatCounter,
//                     'timestamp' => date('c'),
//                     'uptime' => time() - $startTime
//                 ));
//             }
            
//             try {
//                 // Check for new notifications
//                 $notifications = $this->getNewNotifications($userId, $lastEventId);
                
//                 if (!empty($notifications)) {
//                     foreach ($notifications as $notification) {
//                         // Debug logging
//                         error_log("SSE: Processing notification ID: " . $notification['id'] . 
//                                  ", Type: " . $notification['type']);
                        
//                         // Send different event types based on notification type
//                         $eventType = $notification['type'] === 'read_receipt' ? 'read-receipt' : 'chat-message';
                        
//                         $this->sendSSEMessage($eventType, $notification['data'], $notification['id']);
//                         $lastEventId = $notification['id'];
//                         $this->markNotificationAsSent($notification['id']);
//                     }
//                 } else {
//                     // Send periodic "no new messages" to keep connection alive
//                     if ((time() - $startTime) % 10 == 0) {
//                         $this->sendSSEMessage('status', array(
//                             'message' => 'No new notifications',
//                             'timestamp' => date('c'),
//                             'last_check' => $lastEventId
//                         ));
//                     }
//                 }
                
//             } catch (Exception $e) {
//                 error_log("SSE Error: " . $e->getMessage());
//                 $this->sendSSEMessage('error', array(
//                     'error' => $e->getMessage(),
//                     'timestamp' => date('c')
//                 ));
//             }
            
//             sleep(1);
            
//             // Safety: Break after 5 minutes to prevent infinite loops
//             if ((time() - $startTime) > 300) {
//                 $this->sendSSEMessage('timeout', array(
//                     'message' => 'Connection timeout, please reconnect',
//                     'timestamp' => date('c')
//                 ));
//                 break;
//             }
//         }
//     }
    
//     private function sendSSEMessage($event, $data, $id = null) {
//         if ($id) {
//             echo "id: {$id}\n";
//         }
//         echo "event: {$event}\n";
//         echo "data: " . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n\n";
        
//         // Force immediate output
//         if (ob_get_level()) {
//             ob_flush();
//         }
//         flush();
//     }
    
//     private function getNewNotifications($userId, $lastEventId) {
//         $adb = PearDatabase::getInstance();
        
//         // First check if table exists
//         $checkTable = "SHOW TABLES LIKE 'vtiger_chat_notifications'";
//         $tableResult = $adb->pquery($checkTable, array());
        
//         if ($adb->num_rows($tableResult) == 0) {
//             $this->createNotificationsTable();
//         }
        
//         $query = "SELECT id, user_id, notification_data, notification_type, created_at 
//                   FROM vtiger_chat_notifications 
//                   WHERE user_id = ? 
//                   AND id > ? 
//                   AND is_sent = 0
//                   ORDER BY id ASC 
//                   LIMIT 10";
        
//         try {
//             $result = $adb->pquery($query, array($userId, $lastEventId));
//             $notifications = array();
            
//             if ($result) {
//                 $rowCount = $adb->num_rows($result);
//                 for ($i = 0; $i < $rowCount; $i++) {
//                     $rowData = $adb->query_result_rowdata($result, $i);
                    
//                     // Improved JSON decoding with better error handling
//                     $decodedData = $this->decodeNotificationData($rowData['notification_data'], $rowData['id']);
                    
//                     if ($decodedData) {
//                         $notifications[] = array(
//                             'id' => $rowData['id'],
//                             'type' => $rowData['notification_type'],
//                             'data' => $decodedData,
//                             'created_at' => $rowData['created_at']
//                         );
//                     }
//                 }
//             }
            
//             return $notifications;
            
//         } catch (Exception $e) {
//             error_log("SSE Database Error: " . $e->getMessage());
//             return array();
//         }
//     }
    
//     private function decodeNotificationData($jsonString, $notificationId) {
//         if (empty($jsonString)) {
//             error_log("SSE: Empty notification_data for ID $notificationId");
//             return null;
//         }
        
//         // Clean the JSON string step by step
//         $cleanJson = trim($jsonString);
        
//         // First, decode HTML entities (fixes &quot; issue)
//         $cleanJson = html_entity_decode($cleanJson, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
//         // Remove any control characters
//         $cleanJson = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $cleanJson);
        
//         // Try to decode
//         $decodedData = json_decode($cleanJson, true);
        
//         if (json_last_error() !== JSON_ERROR_NONE) {
//             error_log("SSE: JSON decode error for notification ID $notificationId: " . json_last_error_msg());
//             error_log("SSE: Problematic JSON: " . $cleanJson);
            
//             // Try additional cleaning for common issues
//             $cleanJson = str_replace(["\r\n", "\r", "\n", "\t"], "", $cleanJson);
//             $cleanJson = preg_replace('/\s+/', ' ', $cleanJson);
            
//             $decodedData = json_decode($cleanJson, true);
            
//             if (json_last_error() !== JSON_ERROR_NONE) {
//                 error_log("SSE: Still unable to decode JSON after cleaning");
//                 return null;
//             }
//         }
        
//         return $decodedData;
//     }
    
//     private function markNotificationAsSent($notificationId) {
//         $adb = PearDatabase::getInstance();
        
//         try {
//             $updateQuery = "UPDATE vtiger_chat_notifications 
//                             SET is_sent = 1, delivered_at = NOW() 
//                             WHERE id = ?";
            
//             $adb->pquery($updateQuery, array($notificationId));
//         } catch (Exception $e) {
//             error_log("SSE: Error marking notification as sent: " . $e->getMessage());
//         }
//     }
    
//     private function createNotificationsTable() {
//         $adb = PearDatabase::getInstance();
        
//         $createTableQuery = "
//             CREATE TABLE IF NOT EXISTS vtiger_chat_notifications (
//                 id INT AUTO_INCREMENT PRIMARY KEY,
//                 user_id INT NOT NULL,
//                 notification_data LONGTEXT NOT NULL,
//                 notification_type ENUM('chat_message', 'read_receipt') DEFAULT 'chat_message',
//                 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
//                 is_sent TINYINT DEFAULT 0,
//                 delivered_at TIMESTAMP NULL,
//                 INDEX idx_user_sent (user_id, is_sent),
//                 INDEX idx_created (created_at),
//                 INDEX idx_type (notification_type)
//             )";
        
//         try {
//             $adb->pquery($createTableQuery, array());
//             return true;
//         } catch (Exception $e) {
//             error_log("SSE: Error creating notifications table: " . $e->getMessage());
//             return false;
//         }
//     }
    
//     /**
//      * Get attachment data for a message
//      */
//     private function getMessageAttachments($messageId) {
//         $adb = PearDatabase::getInstance();
//         $attachments = array();
        
//         try {
//             // Extract the actual ID from the full ID (e.g., "28x2471651" -> "2471651")
//             $actualMessageId = substr($messageId, strpos($messageId, 'x') + 1);
            
//             // Query to get attachments related to this message
//             $attachmentQuery = "SELECT a.attachmentsid, a.name, a.description, a.type, a.path, a.storedname, a.subject
//                                FROM vtiger_attachments a
//                                INNER JOIN vtiger_seattachmentsrel r ON a.attachmentsid = r.attachmentsid
//                                WHERE r.crmid = ?";
            
//             $result = $adb->pquery($attachmentQuery, array($actualMessageId));
            
//             if ($result && $adb->num_rows($result) > 0) {
//                 $rowCount = $adb->num_rows($result);
//                 for ($i = 0; $i < $rowCount; $i++) {
//                     $attachmentData = $adb->query_result_rowdata($result, $i);
                    
//                     // Build attachment URL (adjust this based on your file serving setup)
//                     $attachmentUrl = $this->buildAttachmentUrl($attachmentData);
                    
//                     $attachments[] = array(
//                         'id' => $attachmentData['attachmentsid'],
//                         'name' => $attachmentData['name'],
//                         'original_name' => $attachmentData['name'],
//                         'stored_name' => $attachmentData['storedname'],
//                         'type' => $attachmentData['type'],
//                         'path' => $attachmentData['path'],
//                         'url' => $attachmentUrl,
//                         'description' => $attachmentData['description'],
//                         'subject' => $attachmentData['subject'],
//                         'size' => $this->getFileSize($attachmentData['path'], $attachmentData['storedname'])
//                     );
//                 }
//             }
            
//             return $attachments;
            
//         } catch (Exception $e) {
//             error_log("Error getting message attachments: " . $e->getMessage());
//             return array();
//         }
//     }
    
//     /**
//      * Build attachment URL based on your file serving setup
//      */
//     private function buildAttachmentUrl($attachmentData) {
//         global $site_URL;
//         // Adjust this based on your actual file serving setup
//         $baseUrl = $site_URL;
        
//         if (!empty($attachmentData['path']) && !empty($attachmentData['storedname'])) {
//             return $baseUrl . 'storage/' . $attachmentData['path'] . '/' . $attachmentData['storedname'];
//         } elseif (!empty($attachmentData['storedname'])) {
//             return $baseUrl . 'storage/' . $attachmentData['storedname'];
//         }
        
//         return null;
//     }
    
//     /**
//      * Get file size if possible
//      */
//     private function getFileSize($path, $storedname) {
//         try {
//             $fullPath = '';
//             if (!empty($path) && !empty($storedname)) {
//                 $fullPath = $path . '/' . $storedname;
//             } elseif (!empty($storedname)) {
//                 $fullPath = 'storage/' . $storedname;
//             }
            
//             if (file_exists($fullPath)) {
//                 return filesize($fullPath);
//             }
//         } catch (Exception $e) {
//             // Ignore file size errors
//         }
        
//         return null;
//     }
    
//     /**
//      * Send a chat message notification with proper data structure including attachments
//      */
//     public function sendChatNotification($receiverId, $messageData) {
//         $adb = PearDatabase::getInstance();
        
//         try {
//             // Get attachments for this message
//             $attachments = array();
//             if (isset($messageData['message_id']) && !empty($messageData['message_id'])) {
//                 $attachments = $this->getMessageAttachments($messageData['message_id']);
//             }
            
//             // Ensure all required fields are present
//             $notificationData = array(
//                 'message_id' => isset($messageData['message_id']) ? $messageData['message_id'] : null,
//                 'sender_id' => isset($messageData['sender_id']) ? $messageData['sender_id'] : null,
//                 'receiver_id' => $receiverId,
//                 'sender_name' => isset($messageData['sender_name']) ? $messageData['sender_name'] : '',
//                 'message_content' => isset($messageData['message_content']) ? $messageData['message_content'] : '',
//                 'timestamp' => date('c'),
//                 'notification_type' => 'chat_message',
                
//                 // Attachment data - now properly populated
//                 'attachments' => $attachments,
//                 'has_attachments' => !empty($attachments),
//                 'attachment_count' => count($attachments),
                
//                 // Legacy attachment fields for backward compatibility
//                 'attachment_url' => !empty($attachments) ? $attachments[0]['url'] : null,
//                 'attachment_type' => !empty($attachments) ? $attachments[0]['type'] : null,
//                 'attachment_name' => !empty($attachments) ? $attachments[0]['name'] : null,
//                 'is_uploading' => isset($messageData['is_uploading']) ? $messageData['is_uploading'] : false,
                
//                 // Additional metadata
//                 'created_time' => isset($messageData['created_time']) ? $messageData['created_time'] : date('Y-m-d H:i:s'),
//                 'modified_time' => isset($messageData['modified_time']) ? $messageData['modified_time'] : date('Y-m-d H:i:s'),
//                 'status' => isset($messageData['status']) ? $messageData['status'] : 'sent',
//                 'is_sender' => false,
//                 'formatted_time' => date('H:i'),
//                 'has_error' => false
//             );
            
//             // Use proper JSON encoding to prevent HTML entities
//             $jsonData = json_encode($notificationData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            
//             if ($jsonData === false) {
//                 error_log("Error encoding chat notification data to JSON: " . json_last_error_msg());
//                 return false;
//             }
            
//             error_log("SSE: Inserting chat notification JSON with attachments: " . $jsonData);
            
//             $insertQuery = "INSERT INTO vtiger_chat_notifications 
//                            (user_id, notification_data, notification_type, created_at, is_sent) 
//                            VALUES (?, ?, 'chat_message', NOW(), 0)";
            
//             $adb->pquery($insertQuery, array($receiverId, $jsonData));
            
//             return true;
            
//         } catch (Exception $e) {
//             error_log("Error sending chat notification: " . $e->getMessage());
//             return false;
//         }
//     }
    
//     /**
//      * Mark message as read and send read receipt
//      */
//     public function markMessageAsRead($messageId, $senderId, $receiverId) {
//         $adb = PearDatabase::getInstance();
        
//         try {
//             $readReceiptData = array(
//                 'message_id' => $messageId,
//                 'read_by' => $receiverId,
//                 'read_by_name' => $this->getUserName($receiverId),
//                 'read_at' => date('c'),
//                 'timestamp' => date('c'),
//                 'type' => 'read_receipt'
//             );
            
//             $jsonData = json_encode($readReceiptData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            
//             if ($jsonData === false) {
//                 error_log("Error encoding read receipt data to JSON: " . json_last_error_msg());
//                 return false;
//             }
            
//             $insertQuery = "INSERT INTO vtiger_chat_notifications 
//                            (user_id, notification_data, notification_type, created_at, is_sent) 
//                            VALUES (?, ?, 'read_receipt', NOW(), 0)";
            
//             $adb->pquery($insertQuery, array($senderId, $jsonData));
            
//             return true;
            
//         } catch (Exception $e) {
//             error_log("Error creating read receipt: " . $e->getMessage());
//             return false;
//         }
//     }
    
//     /**
//      * Helper method to get user name
//      */
//     private function getUserName($userId) {
//         try {
//             $user = Users_Record_Model::getInstanceById($userId, 'Users');
//             return $user ? $user->getName() : 'Unknown User';
//         } catch (Exception $e) {
//             return 'Unknown User';
//         }
//     }
    
//     /**
//      * Get message read status for sender
//      */
//     public function getMessageReadStatus($messageId, $senderId) {
//         $adb = PearDatabase::getInstance();
        
//         try {
//             $query = "SELECT notification_data FROM vtiger_chat_notifications 
//                      WHERE user_id = ? 
//                      AND notification_type = 'read_receipt' 
//                      AND JSON_EXTRACT(notification_data, '$.message_id') = ?
//                      ORDER BY created_at DESC 
//                      LIMIT 1";
            
//             $result = $adb->pquery($query, array($senderId, $messageId));
            
//             if ($result && $adb->num_rows($result) > 0) {
//                 $rowData = $adb->query_result_rowdata($result, 0);
//                 return $this->decodeNotificationData($rowData['notification_data'], 'read_status');
//             }
            
//             return null;
            
//         } catch (Exception $e) {
//             error_log("Error getting message read status: " . $e->getMessage());
//             return null;
//         }
//     }
    
//     /**
//      * Clean up old notifications (optional - run periodically)
//      */
//     public function cleanupOldNotifications($daysOld = 7) {
//         $adb = PearDatabase::getInstance();
        
//         try {
//             $cleanupQuery = "DELETE FROM vtiger_chat_notifications 
//                             WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY) 
//                             AND is_sent = 1";
            
//             $adb->pquery($cleanupQuery, array($daysOld));
            
//         } catch (Exception $e) {
//             error_log("Error cleaning up old notifications: " . $e->getMessage());
//         }
//     }
    
//     /**
//      * Debug method to test SSE functionality
//      */
//     public function testSSEData($userId) {
//         $adb = PearDatabase::getInstance();
        
//         $query = "SELECT id, user_id, notification_data, notification_type, created_at, is_sent
//                   FROM vtiger_chat_notifications 
//                   WHERE user_id = ? 
//                   ORDER BY id DESC 
//                   LIMIT 5";
        
//         $result = $adb->pquery($query, array($userId));
        
//         if ($result) {
//             $rowCount = $adb->num_rows($result);
//             echo "Found $rowCount notifications for user $userId:\n";
            
//             for ($i = 0; $i < $rowCount; $i++) {
//                 $rowData = $adb->query_result_rowdata($result, $i);
//                 echo "ID: " . $rowData['id'] . "\n";
//                 echo "Type: " . $rowData['notification_type'] . "\n";
//                 echo "Is Sent: " . $rowData['is_sent'] . "\n";
//                 echo "Raw Data: " . $rowData['notification_data'] . "\n";
                
//                 $decoded = $this->decodeNotificationData($rowData['notification_data'], $rowData['id']);
//                 echo "Decoded: " . print_r($decoded, true) . "\n";
//                 echo "---\n";
//             }
//         }
//     }
    
//     /**
//      * Method to trigger notification when attachment is uploaded
//      * Call this after attachment upload is complete
//      */
//     public function triggerAttachmentNotification($messageId, $senderId, $receiverId) {
//         // Get the message data
//         $messageData = $this->getMessageData($messageId);
        
//         if ($messageData) {
//             // Send notification with updated attachment data
//             $this->sendChatNotification($receiverId, array(
//                 'message_id' => $messageId,
//                 'sender_id' => $senderId,
//                 'sender_name' => $this->getUserName($senderId),
//                 'message_content' => $messageData['message_content'],
//                 'created_time' => $messageData['created_time'],
//                 'modified_time' => $messageData['modified_time'],
//                 'status' => 'sent',
//                 'is_uploading' => false
//             ));
//         }
//     }
    
//     /**
//      * Get message data from vtiger_modcomments
//      */
//     private function getMessageData($messageId) {
//         $adb = PearDatabase::getInstance();
        
//         try {
//             // Extract the actual ID from the full ID (e.g., "28x2471651" -> "2471651")
//             $actualMessageId = substr($messageId, strpos($messageId, 'x') + 1);
            
//             $query = "SELECT modcommentsid, commentcontent, userid, receiverid, createdtime, modifiedtime
//                      FROM vtiger_modcomments 
//                      WHERE modcommentsid = ?";
            
//             $result = $adb->pquery($query, array($actualMessageId));
            
//             if ($result && $adb->num_rows($result) > 0) {
//                 $rowData = $adb->query_result_rowdata($result, 0);
//                 return array(
//                     'message_id' => $messageId,
//                     'message_content' => $rowData['commentcontent'],
//                     'sender_id' => $rowData['userid'],
//                     'receiver_id' => $rowData['receiverid'],
//                     'created_time' => $rowData['createdtime'],
//                     'modified_time' => $rowData['modifiedtime']
//                 );
//             }
            
//             return null;
            
//         } catch (Exception $e) {
//             error_log("Error getting message data: " . $e->getMessage());
//             return null;
//         }
//     }
// }

