<?php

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
            } else {
                // Mark all unread messages from the other user as read
                $updateQuery = "UPDATE vtiger_message_status ms
                    INNER JOIN vtiger_modcomments m ON ms.message_id = m.modcommentsid
                    SET ms.status = 3, ms.read_time = NOW()
                    WHERE m.receiverid = ? 
                    AND m.userid = ? 
                    AND ms.status IN (1, 2)";
                
                $params = array($currentUserId, $otherUserId);
            }
            
            $result = $adb->pquery($updateQuery, $params);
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