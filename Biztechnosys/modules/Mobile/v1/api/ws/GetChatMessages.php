<?php
class Mobile_WS_getChatMessages extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $adb = PearDatabase::getInstance();
        $current_user = Users_Record_Model::getCurrentUserModel();
        
        try {
            // Ensure timezone consistency between PHP and MySQL
            $this->ensureTimezoneConsistency();
            
            $currentUserId = $current_user->getId();
            $otherUserId = $request->get('other_user_id');
            $lastMessageId = $request->get('last_message_id', 0);
            $limit = $request->get('limit', 50);
            
            if (empty($otherUserId)) {
                throw new Exception('Other user ID is required');
            }
            
            // Query to get chat messages between two users
            $whereQuery = "SELECT 
                m.modcommentsid,
                m.commentcontent,
                m.userid as sender_id,
                m.receiverid,
                c.createdtime,
                c.modifiedtime,
                ms.status as message_status,
                ms.sent_time,
                ms.delivered_time,
                ms.read_time,
                CONCAT(u1.first_name, ' ', u1.last_name) as sender_name,
                CONCAT(u2.first_name, ' ', u2.last_name) as receiver_name
                FROM vtiger_modcomments m
                INNER JOIN vtiger_crmentity c ON m.modcommentsid = c.crmid
                LEFT JOIN vtiger_message_status ms ON m.modcommentsid = ms.message_id
                LEFT JOIN vtiger_users u1 ON m.userid = u1.id
                LEFT JOIN vtiger_users u2 ON m.receiverid = u2.id
                WHERE m.is_private = 1 
                AND m.parent_comments = 0 
                AND ((m.userid = ? AND m.receiverid = ?) OR (m.userid = ? AND m.receiverid = ?))
                AND m.modcommentsid > ?
                ORDER BY c.createdtime DESC 
                LIMIT ?";
            
            $params = array(
                $currentUserId, $otherUserId, 
                $otherUserId, $currentUserId,
                $lastMessageId,
                $limit
            );
            
            $result = $adb->pquery($whereQuery, $params);
            $messages = array();
            
            if ($result) {
                $rowCount = $adb->num_rows($result);
                for ($i = 0; $i < $rowCount; $i++) {
                    $rowData = $adb->query_result_rowdata($result, $i);
                    
                    // Decode message content if it's encoded
                    $decodedContent = $this->decodeMessageContent($rowData['commentcontent']);
                    
                    $messages[] = array(
                        'message_id' => "28x".$rowData['modcommentsid'],
                        'content' => $decodedContent,
                        'sender_id' => $rowData['sender_id'],
                        'receiver_id' => $rowData['receiverid'],
                        'sender_name' => $rowData['sender_name'],
                        'receiver_name' => $rowData['receiver_name'],
                        'created_time' => $rowData['createdtime'],
                        'modified_time' => $rowData['modifiedtime'],
                        'status' => $this->getMessageStatusText($rowData['message_status']),
                        'sent_time' => $rowData['sent_time'],
                        'delivered_time' => $rowData['delivered_time'],
                        'read_time' => $rowData['read_time'],
                        'is_sender' => ($rowData['sender_id'] == $currentUserId),
                        'formatted_time' => Vtiger_Util_Helper::formatDateDiffInStrings($rowData['createdtime']),
                        'attachments' => $this->getMessageAttachments($rowData['modcommentsid']),
                    );
                }
            }
            
            // Mark messages as delivered if current user is receiver
            // $this->markMessagesAsDelivered($currentUserId, $otherUserId);
            
            $response = new Mobile_API_Response();
            $response->setResult(array(
                'messages' => array_reverse($messages), // Reverse to show oldest first
                'has_more' => count($messages) == $limit
            ));
            $response->setApiSucessMessage('Messages retrieved successfully');
            
        } catch (Exception $e) {
            $response = new Mobile_API_Response();
            $response->setError($e->getCode(), $e->getMessage());
        }
        
        return $response;
    }
    
    /**
     * Decode message content if it's encoded
     */
    private function decodeMessageContent($content) {
        if (empty($content)) {
            return $content;
        }
        
        $decoded = html_entity_decode($content, ENT_QUOTES, 'UTF-8');
        
        // Check if content is URL encoded
        if (urldecode($content) !== $content) {
            $decoded = urldecode($decoded);
        }
        
        // Check if content is base64 encoded (optional, if you're using base64)
        if (base64_encode(base64_decode($content, true)) === $content) {
            $decoded = base64_decode($content);
        }
        
        // Additional check for double encoding
        $temp = $decoded;
        $doubleDecoded = html_entity_decode($temp, ENT_QUOTES, 'UTF-8');
        if ($doubleDecoded !== $temp) {
            $decoded = $doubleDecoded;
        }
        
        return trim($decoded);
    }
    
    private function getMessageStatusText($status) {
        switch ($status) {
            case 1: return 'sent';
            case 2: return 'delivered';
            case 3: return 'read';
            default: return 'pending';
        }
    }
    
    private function markMessagesAsDelivered($currentUserId, $otherUserId) {
        $adb = PearDatabase::getInstance();
        
        // Update message status to delivered for messages sent to current user
        $updateQuery = "UPDATE vtiger_message_status ms
            INNER JOIN vtiger_modcomments m ON ms.message_id = m.modcommentsid
            SET ms.status = 2, ms.delivered_time = NOW()
            WHERE m.receiverid = ? 
            AND m.userid = ? 
            AND ms.status = 1 
            AND ms.delivered_time IS NULL";
        
        $params = array($currentUserId, $otherUserId);
        $adb->pquery($updateQuery, $params);
    }
    
    /**
     * Get attachments for a specific message 
     */
    private function getMessageAttachments($messageId) {
        global $site_URL_NonHttp;
        $db = PearDatabase::getInstance();
        $attachmentDetails = array();
        
        if ($messageId) {
            $sql = "SELECT vtiger_attachments.*, vtiger_crmentity.setype FROM vtiger_attachments
                INNER JOIN vtiger_seattachmentsrel ON vtiger_seattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid
                INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_attachments.attachmentsid
                WHERE vtiger_crmentity.setype In ('ModComments Attachment') AND vtiger_seattachmentsrel.crmid = ?";
            
            $result = $db->pquery($sql, array($messageId));
            $count = $db->num_rows($result);
            
            $attachmentIds = array();
            $attachmentPaths = array();
            $storedNames = array();
            $attachmentNames = array();
            $attachmentUrls = array();
            $fieldNames = array();
            $descriptions = array();
            
            for ($i = 0; $i < $count; $i++) {
                $attachmentId = $db->query_result($result, $i, 'attachmentsid');
                $attachmentName = $db->query_result($result, $i, 'name');
                
                $attachmentIds[] = $attachmentId;
                $attachmentPaths[] = $db->query_result($result, $i, 'path');
                $storedNames[] = $db->query_result($result, $i, 'storedname');
                $attachmentNames[] = $attachmentName;
                $fieldNames[] = $db->query_result($result, $i, 'subject');
                $descriptions[] = $db->query_result($result, $i, 'description');
                
                // Get public URL for the attachment
                $url = \Vtiger_Functions::getFilePublicURL($attachmentId, $attachmentName);
                $attachmentUrls[] = $url;
            }
            
            if (is_array($attachmentNames) && count($attachmentNames) > 0) {
                $countOfAttachments = count($attachmentNames);
                for ($j = 0; $j < $countOfAttachments; $j++) {
                    $attachmentDetails[] = array(
                        'id' => $attachmentIds[$j],
                        'name' => $attachmentNames[$j],
                        'url' => $site_URL_NonHttp . $attachmentUrls[$j],
                        // 'type' => $this->getFileType($attachmentNames[$j]),
                        // 'size' => $this->getFileSize($attachmentIds[$j]),
                        // 'field_name' => $fieldNames[$j],
                        // 'description' => $descriptions[$j]
                    );
                }
            }
        }
        
        return $attachmentDetails;
    }
    
    
    /**
     * Helper function to determine file type based on extension
     */
    private function getFileType($fileName) {
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        $imageExtensions = array('jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg');
        $videoExtensions = array('mp4', 'avi', 'mov', 'wmv', 'flv', 'webm', '3gp');
        $audioExtensions = array('mp3', 'wav', 'ogg', 'aac', 'flac', 'm4a');
        $documentExtensions = array('pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt');
        
        if (in_array($extension, $imageExtensions)) {
            return 'image';
        } elseif (in_array($extension, $videoExtensions)) {
            return 'video';
        } elseif (in_array($extension, $audioExtensions)) {
            return 'audio';
        } elseif (in_array($extension, $documentExtensions)) {
            return 'document';
        } else {
            return 'file';
        }
    }
    
    /**
     * Helper function to get file size
     */
    private function getFileSize($attachmentId) {
        $db = PearDatabase::getInstance();
        
        $query = "SELECT vtiger_attachments.path, vtiger_attachments.storedname 
                 FROM vtiger_attachments WHERE attachmentsid = ?";
        $result = $db->pquery($query, array($attachmentId));
        
        if ($db->num_rows($result) > 0) {
            $path = $db->query_result($result, 0, 'path');
            $storedname = $db->query_result($result, 0, 'storedname');
            $fullPath = $path . $attachmentId . '_' . $storedname;
            
            if (file_exists($fullPath)) {
                return filesize($fullPath);
            }
        }
        
        return 0;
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
}