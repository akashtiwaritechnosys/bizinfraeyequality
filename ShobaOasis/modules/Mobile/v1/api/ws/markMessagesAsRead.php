<?php

// class Mobile_WS_markMessagesAsRead extends Mobile_WS_Controller {

//     function process(Mobile_API_Request $request) {
//         $adb = PearDatabase::getInstance();
//         $current_user = Users_Record_Model::getCurrentUserModel();
        
//         try {
//             // Ensure timezone consistency between PHP and MySQL
//             $this->ensureTimezoneConsistency();
            
//             $currentUserId = $current_user->getId();
//             $otherUserId = $request->get('other_user_id');
//             $messageIds = $request->get('message_ids', array());
            
//             if (empty($otherUserId)) {
//                 throw new Exception('Other user ID is required');
//             }
            
//             // If specific message IDs provided, mark only those
//             if (!empty($messageIds)) {
//                 $placeholders = str_repeat('?,', count($messageIds) - 1) . '?';
//                 $updateQuery = "UPDATE vtiger_message_status ms
//                     INNER JOIN vtiger_modcomments m ON ms.message_id = m.modcommentsid
//                     SET ms.status = 3, ms.read_time = NOW()
//                     WHERE m.receiverid = ? 
//                     AND ms.message_id IN ($placeholders)
//                     AND ms.status IN (1, 2)";
                
//                 $params = array_merge(array($currentUserId), $messageIds);
//             } else {
//                 // Mark all unread messages from the other user as read
//                 $updateQuery = "UPDATE vtiger_message_status ms
//                     INNER JOIN vtiger_modcomments m ON ms.message_id = m.modcommentsid
//                     SET ms.status = 3, ms.read_time = NOW()
//                     WHERE m.receiverid = ? 
//                     AND m.userid = ? 
//                     AND ms.status IN (1, 2)";
                
//                 $params = array($currentUserId, $otherUserId);
//             }
            
//             $result = $adb->pquery($updateQuery, $params);
//             $affectedRows = $adb->getAffectedRowCount($result);
            
//             $response = new Mobile_API_Response();
//             $response->setResult(array(
//                 'marked_count' => $affectedRows,
//                 'timestamp' => date('Y-m-d H:i:s') // Now this will be in IST
//             ));
//             $response->setApiSucessMessage('Messages marked as read');
            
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
//             $adb->pquery("SET time_zone = '+05:30'", array()); // IST timezone
//         } catch (Exception $e) {
//             error_log("Failed to set MySQL timezone: " . $e->getMessage());
//         }
//     }
// }



class Mobile_WS_markMessagesAsRead extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $adb = PearDatabase::getInstance();
        $current_user = Users_Record_Model::getCurrentUserModel();
        
        try {
            // Ensure timezone consistency between PHP and MySQL
            $this->ensureTimezoneConsistency();
            
            $currentUserId = $current_user->getId();
            $otherUserId = $request->get('other_user_id');
            $messageIds = $request->get('message_ids', array());
            
            if (empty($otherUserId)) {
                throw new Exception('Other user ID is required');
            }
            
            // If specific message IDs provided, mark only those
            if (!empty($messageIds)) {
                $placeholders = str_repeat('?,', count($messageIds) - 1) . '?';
                $updateQuery = "UPDATE vtiger_message_status ms
                    INNER JOIN vtiger_modcomments m ON ms.message_id = m.modcommentsid
                    SET ms.status = 3, ms.read_time = NOW()
                    WHERE m.receiverid = ? 
                    AND ms.message_id IN ($placeholders)
                    AND ms.status IN (1, 2)";
                
                $params = array_merge(array($currentUserId), $messageIds);
                $result = $adb->pquery($updateQuery, $params);
                
                // Send read receipts for specific messages
                $this->sendReadReceiptsForMessages($messageIds, $currentUserId, $otherUserId);
                
            } else {
                // Get all unread message IDs first for read receipts
                $selectQuery = "SELECT ms.message_id
                    FROM vtiger_message_status ms
                    INNER JOIN vtiger_modcomments m ON ms.message_id = m.modcommentsid
                    WHERE m.receiverid = ? 
                    AND m.userid = ? 
                    AND ms.status IN (1, 2)";
                
                $selectResult = $adb->pquery($selectQuery, array($currentUserId, $otherUserId));
                $readMessageIds = array();
                
                while ($row = $adb->fetch_array($selectResult)) {
                    $readMessageIds[] = $row['message_id'];
                }
                
                // Mark all unread messages from the other user as read
                $updateQuery = "UPDATE vtiger_message_status ms
                    INNER JOIN vtiger_modcomments m ON ms.message_id = m.modcommentsid
                    SET ms.status = 3, ms.read_time = NOW()
                    WHERE m.receiverid = ? 
                    AND m.userid = ? 
                    AND ms.status IN (1, 2)";
                
                $params = array($currentUserId, $otherUserId);
                $result = $adb->pquery($updateQuery, $params);
                
                // Send read receipts for all read messages
                if (!empty($readMessageIds)) {
                    $this->sendReadReceiptsForMessages($readMessageIds, $currentUserId, $otherUserId);
                }
            }
            
            $affectedRows = $adb->getAffectedRowCount($result);
            
            $response = new Mobile_API_Response();
            $response->setResult(array(
                'marked_count' => $affectedRows,
                'timestamp' => date('Y-m-d H:i:s') // Now this will be in IST
            ));
            $response->setApiSucessMessage('Messages marked as read');
            
        } catch (Exception $e) {
            $response = new Mobile_API_Response();
            $response->setError($e->getCode(), $e->getMessage());
        }
        
        return $response;
    }
    
    /**
     * Send read receipts for multiple messages
     */
    private function sendReadReceiptsForMessages($messageIds, $readerId, $senderId) {
        if (empty($messageIds)) {
            return;
        }
        
        $adb = PearDatabase::getInstance();
        $currentTimestamp = date('Y-m-d H:i:s');
        
        // Ensure notifications table exists
        $this->ensureNotificationsTableExists();
        
        try {
            // Create read receipt notifications for each message
            foreach ($messageIds as $messageId) {
                $readReceiptData = array(
                    'type' => 'read_receipt',
                    'message_id' => '28x'.$messageId,
                    'read_by' => $readerId,
                    'read_at' => $currentTimestamp,
                    'notification_type' => 'read_receipt'
                );
                
                $insertQuery = "INSERT INTO vtiger_chat_notifications 
                               (user_id, notification_data, notification_type, created_at, is_sent) 
                               VALUES (?, ?, 'read_receipt', ?, 0)";
                
                $params = array(
                    $senderId,
                    json_encode($readReceiptData),
                    $currentTimestamp
                );
                
                $adb->pquery($insertQuery, $params);
            }
            
            error_log("Read receipts sent for " . count($messageIds) . " messages to user $senderId");
            
        } catch (Exception $e) {
            error_log("Error sending read receipts: " . $e->getMessage());
        }
    }
    
    /**
     * Ensure notifications table exists with proper structure
     */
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
            } catch (Exception $e) {
                error_log("Error creating notifications table: " . $e->getMessage());
            }
        } else {
            // Check if notification_type column exists, if not add it
            $checkColumn = "SHOW COLUMNS FROM vtiger_chat_notifications LIKE 'notification_type'";
            $columnResult = $adb->pquery($checkColumn, array());
            
            if ($adb->num_rows($columnResult) == 0) {
                try {
                    $addColumnQuery = "ALTER TABLE vtiger_chat_notifications 
                                      ADD COLUMN notification_type ENUM('chat_message', 'read_receipt') DEFAULT 'chat_message' AFTER notification_data";
                    $adb->pquery($addColumnQuery, array());
                    
                    // Add index for the new column
                    $addIndexQuery = "ALTER TABLE vtiger_chat_notifications ADD INDEX idx_type (notification_type)";
                    $adb->pquery($addIndexQuery, array());
                    
                } catch (Exception $e) {
                    error_log("Error adding notification_type column: " . $e->getMessage());
                }
            }
        }
    }
    
    private function ensureTimezoneConsistency() {
        $adb = PearDatabase::getInstance();
        
        date_default_timezone_set('Asia/Kolkata'); 

        try {
            $adb->pquery("SET time_zone = '+05:30'", array()); // IST timezone
        } catch (Exception $e) {
            error_log("Failed to set MySQL timezone: " . $e->getMessage());
        }
    }
}