<?php 

// class Mobile_WS_chatSSE extends Mobile_WS_Controller {

//     function process(Mobile_API_Request $request) {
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
//         ignore_user_abort(false); // Change to false to detect disconnections
        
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
//                         $this->sendSSEMessage('chat-notification', $notification['data'], $notification['id']);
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
            
//             // Shorter sleep for better responsiveness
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
//         echo "data: " . json_encode($data) . "\n\n";
        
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
//             // Table doesn't exist, create it or return demo data
//             error_log("SSE: vtiger_chat_notifications table not found");
//             return $this->getDemoNotifications($lastEventId);
//         }
        
//         $query = "SELECT id, notification_data, created_at 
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
//                     $notifications[] = array(
//                         'id' => $rowData['id'],
//                         'data' => json_decode($rowData['notification_data'], true),
//                         'created_at' => $rowData['created_at']
//                     );
//                 }
//             }
            
//             return $notifications;
            
//         } catch (Exception $e) {
//             error_log("SSE Database Error: " . $e->getMessage());
//             return array();
//         }
//     }
    
//     private function getDemoNotifications($lastEventId) {
//         // Return demo notifications for testing
//         static $demoCounter = 0;
//         $demoCounter++;
        
//         if ($demoCounter % 15 == 0) { // Send demo every 15 seconds
//             return array(
//                 array(
//                     'id' => time(),
//                     'data' => array(
//                         'type' => 'demo_message',
//                         'message' => 'This is a demo notification #' . $demoCounter,
//                         'timestamp' => date('c'),
//                         'from' => 'System'
//                     ),
//                     'created_at' => date('Y-m-d H:i:s')
//                 )
//             );
//         }
        
//         return array();
//     }
    
//     private function markNotificationAsSent($notificationId) {
//         $adb = PearDatabase::getInstance();
        
//         try {
//             $updateQuery = "UPDATE vtiger_chat_notifications 
//                             SET is_sent = 1 
//                             WHERE id = ?";
            
//             $adb->pquery($updateQuery, array($notificationId));
//         } catch (Exception $e) {
//             error_log("SSE: Error marking notification as sent: " . $e->getMessage());
//         }
//     }
    
//     // Method to create the notifications table if it doesn't exist
//     private function createNotificationsTable() {
//         $adb = PearDatabase::getInstance();
        
//         $createTableQuery = "
//             CREATE TABLE IF NOT EXISTS vtiger_chat_notifications (
//                 id INT AUTO_INCREMENT PRIMARY KEY,
//                 user_id INT NOT NULL,
//                 notification_data TEXT NOT NULL,
//                 is_sent TINYINT DEFAULT 0,
//                 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
//                 INDEX idx_user_sent (user_id, is_sent),
//                 INDEX idx_created (created_at)
//             )";
        
//         try {
//             $adb->pquery($createTableQuery, array());
//             return true;
//         } catch (Exception $e) {
//             error_log("SSE: Error creating notifications table: " . $e->getMessage());
//             return false;
//         }
//     }
// }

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
                // Check for new notifications
                $notifications = $this->getNewNotifications($userId, $lastEventId);
                
                
                if (!empty($notifications)) {
                    foreach ($notifications as $notification) {
                        $this->sendSSEMessage('chat-notification', $notification['data'], $notification['id']);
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
        
        // First check if table exists
        $checkTable = "SHOW TABLES LIKE 'vtiger_chat_notifications'";
        $tableResult = $adb->pquery($checkTable, array());
        
        if ($adb->num_rows($tableResult) == 0) {
            // Table doesn't exist, create it
            $this->createNotificationsTable();
        }
        
        $query = "SELECT id, user_id, notification_data, created_at 
                  FROM vtiger_chat_notifications 
                  WHERE user_id = ? 
                  AND id > ? 
                  AND is_sent = 0
                  ORDER BY id ASC 
                  LIMIT 10";
        
        try {
            $result = $adb->pquery($query, array($userId, $lastEventId));
            $notifications = array();
            
            if ($result) {
                $rowCount = $adb->num_rows($result);
                for ($i = 0; $i < $rowCount; $i++) {
                    $rowData = $adb->query_result_rowdata($result, $i);
                    $notifications[] = array(
                        'id' => $rowData['id'],
                        'data' => json_decode($rowData['notification_data'], true),
                        'created_at' => $rowData['created_at']
                    );
                }
            }
            
            return $notifications;
            
        } catch (Exception $e) {
            error_log("SSE Database Error: " . $e->getMessage());
            return array();
        }
    }
    
    private function markNotificationAsSent($notificationId) {
        $adb = PearDatabase::getInstance();
        
        try {
            $updateQuery = "UPDATE vtiger_chat_notifications 
                            SET is_sent = 1 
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
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                is_sent TINYINT DEFAULT 0,
                INDEX idx_user_sent (user_id, is_sent),
                INDEX idx_created (created_at)
            )";
        
        try {
            $adb->pquery($createTableQuery, array());
            return true;
        } catch (Exception $e) {
            error_log("SSE: Error creating notifications table: " . $e->getMessage());
            return false;
        }
    }
}

