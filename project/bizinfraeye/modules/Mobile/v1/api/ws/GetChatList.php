<?php

class Mobile_WS_getChatList extends Mobile_WS_Controller {

    protected static $userURLCache = array(); 

    function process(Mobile_API_Request $request) {
        $adb = PearDatabase::getInstance();
        $current_user = Users_Record_Model::getCurrentUserModel();
        
        try {
            $currentUserId = $current_user->getId();
            $limit = $request->get('limit', 20);
            $moduleFilter = $request->get('module', null);
            // $relatedToFilter = $request->get('related_to', null); 

            $whereConditions = array();
            $params = array();
            
            // Base conditions
            $whereConditions[] = "m.is_private = 1";
            $whereConditions[] = "m.parent_comments = 0";
            $whereConditions[] = "(m.userid = ? OR m.receiverid = ?)";
            $params[] = $currentUserId;
            $params[] = $currentUserId;
            
            // Add module filter if provided
            if ($moduleFilter) {
                $whereConditions[] = "rc.setype = ?";
                $whereConditions[] = "rc.deleted = 0";
                $params[] = $moduleFilter;
            }
            
            
            // Build the main query
            $query = "SELECT 
                CASE 
                    WHEN m.userid = ? THEN m.receiverid 
                    ELSE m.userid 
                END as other_user_id,
                CASE 
                    WHEN m.userid = ? THEN CONCAT(u2.first_name, ' ', u2.last_name)
                    ELSE CONCAT(u1.first_name, ' ', u1.last_name)
                END as other_user_name,
                MAX(c.createdtime) as last_message_time,
                MAX(m.modcommentsid) as last_message_id,
                COUNT(CASE WHEN ms.status IN (1, 2) AND m.receiverid = ? THEN 1 END) as unread_count,
                m.related_to as related_record_id
                FROM vtiger_modcomments m
                INNER JOIN vtiger_crmentity c ON m.modcommentsid = c.crmid
                LEFT JOIN vtiger_crmentity rc ON m.related_to = rc.crmid
                LEFT JOIN vtiger_message_status ms ON m.modcommentsid = ms.message_id
                LEFT JOIN vtiger_users u1 ON m.userid = u1.id
                LEFT JOIN vtiger_users u2 ON m.receiverid = u2.id
                WHERE " . implode(' AND ', $whereConditions) . "
                GROUP BY other_user_id, other_user_name, related_record_id
                ORDER BY last_message_time DESC
                LIMIT ?";
            
            // Add the user ID parameters for the CASE statements and unread count
            array_unshift($params, $currentUserId, $currentUserId, $currentUserId);
            // Add limit parameter
            $params[] = $limit;
            
            $result = $adb->pquery($query, $params);
            $conversations = array();
            
            if ($result) {
                $rowCount = $adb->num_rows($result);
                for ($i = 0; $i < $rowCount; $i++) {
                    $rowData = $adb->query_result_rowdata($result, $i);
                    
                    $lastMessageData = $this->getLastMessageContent($adb, $rowData['last_message_id']);
                    $relatedDetails = $this->getRelatedRecordDetails($adb, $rowData['last_message_id']);
                    
                    $conversations[] = array(
                        'other_user_id' => $rowData['other_user_id'],
                        'other_user_name' => $rowData['other_user_name'],
                        'last_message' => $lastMessageData['content'],
                        'last_message_time' => $rowData['last_message_time'],
                        'last_message_id' => '28x'.$rowData['last_message_id'],
                        'unread_count' => (int)$rowData['unread_count'],
                        'related_record' => $relatedDetails,
                        'sender_image' => $this->getUserImageDetails($rowData['other_user_id']),
                        'is_media' => $lastMessageData['is_media'], 
                        'media_type' => $lastMessageData['media_type'] 
                    );
                }
            }
            
            $response = new Mobile_API_Response();
            $response->setResult(array(
                'conversations' => $conversations,
                'filter_applied' => array(
                    'module' => $moduleFilter ? $moduleFilter : 'all',
                    // 'related_to' => $relatedToFilter ? $relatedToFilter : 'all'
                )
            ));
            
            $filterMessages = array();
            if ($moduleFilter) {
                $filterMessages[] = "module '{$moduleFilter}'";
            }
            // if ($relatedToFilter) {
            //     $filterMessages[] = "related record '{$relatedToFilter}'";
            // }
            
            $message = !empty($filterMessages) ? 
                "Chat list filtered by " . implode(' and ', $filterMessages) . " retrieved successfully" : 
                'Chat list retrieved successfully';
            
            $response->setApiSucessMessage($message);
            
        } catch (Exception $e) {
            $response = new Mobile_API_Response();
            $response->setError($e->getCode(), $e->getMessage());
        }
        
        return $response;
    }
    
    /**
     * Get user profile image - copied from getChatMessages class
     */
    private function getUserImageDetails($recordId) {
        if (empty($recordId)) {
            return NULL;
        }
        
        global $site_URL;
        $db = PearDatabase::getInstance();
        $url = NULL;
        
        if (!isset(self::$userURLCache[$recordId])) {
            $query = "SELECT vtiger_attachments.attachmentsid, vtiger_attachments.path, 
                    vtiger_attachments.name, vtiger_attachments.storedname FROM vtiger_attachments
                    LEFT JOIN vtiger_salesmanattachmentsrel 
                    ON vtiger_salesmanattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid
                    WHERE vtiger_salesmanattachmentsrel.smid=? ORDER BY attachmentsid DESC LIMIT 1";
            
            $result = $db->pquery($query, array($recordId));
            
            if ($db->num_rows($result) > 0) {
                $storedname = $db->query_result($result, 0, 'storedname');
                $imagePath = $db->query_result($result, 0, 'path');
                $imageId = $db->query_result($result, 0, 'attachmentsid');
                
                if (!empty($imagePath)) {
                    $url = $site_URL . $imagePath . $imageId . '_' . $storedname;
                }
            }
            
            self::$userURLCache[$recordId] = $url;
        }
        
        return self::$userURLCache[$recordId];
    }
    
    /**
     *  method to get the actual last message content by message ID, decode it, and detect media
     */
    private function getLastMessageContent($adb, $messageId) {
        $query = "SELECT commentcontent FROM vtiger_modcomments WHERE modcommentsid = ?";
        $result = $adb->pquery($query, array($messageId));
        
        $messageData = array(
            'content' => '',
            'is_media' => false,
            'media_type' => null
        );
        
        if ($result && $adb->num_rows($result) > 0) {
            $content = $adb->query_result($result, 0, 'commentcontent');
            
            $decodedContent = html_entity_decode($content, ENT_QUOTES, 'UTF-8');

            $attachmentData = $this->checkMessageAttachments($adb, $messageId);
            
            if ($attachmentData['has_attachment']) {
                $messageData['is_media'] = true;
                $messageData['media_type'] = $attachmentData['media_type'];
                
                // Set appropriate display text based on media type
                switch ($attachmentData['media_type']) {
                    case 'image':
                        $messageData['content'] = '📷 Image';
                        break;
                    case 'video':
                        $messageData['content'] = '🎥 Video';
                        break;
                    case 'audio':
                        $messageData['content'] = '🎵 Audio';
                        break;
                    case 'document':
                        $messageData['content'] = '📄 Document';
                        break;
                    default:
                        $messageData['content'] = '📎 Media';
                        break;
                }
            } else {
                // Regular text message
                $messageData['content'] = $decodedContent;
                $messageData['is_media'] = false;
            }
        }
        
        return $messageData;
    }
    
    /**
     * Check if a message has attachments and determine media type
     */
    private function checkMessageAttachments($adb, $messageId) {
        $attachmentQuery = "SELECT 
            va.attachmentsid, 
            va.name, 
            va.type 
            FROM vtiger_attachments va
            INNER JOIN vtiger_seattachmentsrel vsar ON va.attachmentsid = vsar.attachmentsid
            WHERE vsar.crmid = ?";
        
        $attachmentResult = $adb->pquery($attachmentQuery, array($messageId));
        
        $attachmentData = array(
            'has_attachment' => false,
            'media_type' => null
        );
        
        if ($attachmentResult && $adb->num_rows($attachmentResult) > 0) {
            $attachmentData['has_attachment'] = true;
            
            // Get the first attachment's type to determine media type
            $fileName = $adb->query_result($attachmentResult, 0, 'name');
            $mimeType = $adb->query_result($attachmentResult, 0, 'type');
            
            // Determine media type based on MIME type or file extension
            $attachmentData['media_type'] = $this->determineMediaType($fileName, $mimeType);
        }
        
        return $attachmentData;
    }
    
    /**
     * Determine media type based on file name and MIME type
     */
    private function determineMediaType($fileName, $mimeType) {
        // Check MIME type first
        if (!empty($mimeType)) {
            if (strpos($mimeType, 'image/') === 0) {
                return 'image';
            } elseif (strpos($mimeType, 'video/') === 0) {
                return 'video';
            } elseif (strpos($mimeType, 'audio/') === 0) {
                return 'audio';
            }
        }
        
        // Fallback to file extension
        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        // Image extensions
        $imageExtensions = array('jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg');
        if (in_array($extension, $imageExtensions)) {
            return 'image';
        }
        
        // Video extensions
        $videoExtensions = array('mp4', 'avi', 'mov', 'wmv', 'flv', 'webm', 'mkv', '3gp');
        if (in_array($extension, $videoExtensions)) {
            return 'video';
        }
        
        // Audio extensions
        $audioExtensions = array('mp3', 'wav', 'ogg', 'aac', 'm4a', 'flac', 'wma');
        if (in_array($extension, $audioExtensions)) {
            return 'audio';
        }
        
        // Document extensions
        $documentExtensions = array('pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt');
        if (in_array($extension, $documentExtensions)) {
            return 'document';
        }
        
        // Default to generic media
        return 'file';
    }
 
    private function getRelatedRecordDetails($adb, $lastMessageId) {
        if (!$lastMessageId) {
            return null;
        }
        
        $relatedQuery = "SELECT related_to FROM vtiger_modcomments WHERE modcommentsid = ?";
        $relatedResult = $adb->pquery($relatedQuery, array($lastMessageId));
        
        if (!$relatedResult || $adb->num_rows($relatedResult) == 0) {
            return null;
        }
        
        $relatedTo = $adb->query_result($relatedResult, 0, 'related_to');
        
        if (!$relatedTo) {
            return null;
        }
        
        $moduleDetails = $this->getModuleByRecordId($adb, $relatedTo);
        
        if (!$moduleDetails) {
            return null;
        }
        
        // Fetch record details based on module type
        switch ($moduleDetails['module']) {
            case 'BuyAndSell':
                return $this->getBuyAndSellDetails($adb, $relatedTo);
            case 'HelpDesk':
                return $this->getTroubleTicketDetails($adb, $relatedTo);
            default:
                return array(
                    'module' => $moduleDetails['module'],
                    'record_id' => $relatedTo,
                    'title' => 'Unknown Record'
                );
        }
    }
    
    /**
     * Determine module type by checking vtiger_crmentity
     */
    private function getModuleByRecordId($adb, $recordId) {
        $query = "SELECT setype FROM vtiger_crmentity WHERE crmid = ? AND deleted = 0";
        $result = $adb->pquery($query, array($recordId));
        
        if ($result && $adb->num_rows($result) > 0) {
            $setype = $adb->query_result($result, 0, 'setype');
            return array('module' => $setype);
        }
        
        return null;
    }
    
    public function getAvailableModules($adb, $currentUserId) {
        $query = "SELECT DISTINCT rc.setype as module_name, COUNT(*) as conversation_count
                  FROM vtiger_modcomments m
                  INNER JOIN vtiger_crmentity c ON m.modcommentsid = c.crmid
                  LEFT JOIN vtiger_crmentity rc ON m.related_to = rc.crmid
                  WHERE m.is_private = 1 
                  AND m.parent_comments = 0
                  AND (m.userid = ? OR m.receiverid = ?)
                  AND rc.setype IS NOT NULL
                  AND rc.deleted = 0
                  GROUP BY rc.setype
                  ORDER BY conversation_count DESC";
        
        $result = $adb->pquery($query, array($currentUserId, $currentUserId));
        $modules = array();
        
        if ($result) {
            $rowCount = $adb->num_rows($result);
            for ($i = 0; $i < $rowCount; $i++) {
                $rowData = $adb->query_result_rowdata($result, $i);
                $modules[] = array(
                    'module_name' => $rowData['module_name'],
                    'conversation_count' => (int)$rowData['conversation_count']
                );
            }
        }
        
        return $modules;
    }
    
    /**
     * Get BuyAndSell record details
     */
    private function getBuyAndSellDetails($adb, $recordId) {
        $query = "SELECT 
            buysell_no,
            buysell_title,
            buysell_category,
            buysell_cost,
            buysell_selltype,
            buysell_issold,
            buysell_uploadpic
            FROM vtiger_buyandsell 
            WHERE buyandsellid = ?";
        
        $result = $adb->pquery($query, array($recordId));
        
        if ($result && $adb->num_rows($result) > 0) {
            $rowData = $adb->query_result_rowdata($result, 0);
            return array(
                'record_id' => "110x".$recordId,
                'title' => $rowData['buysell_title'],
                'buysell_no' => $rowData['buysell_no'],
                'category' => $rowData['buysell_category']
            );
        }
        
        return null;
    }
    
    /**
     * Get Trouble Ticket details
     */
    private function getTroubleTicketDetails($adb, $recordId) {
        $query = "SELECT 
            ticket_no,
            tic_category,
            tic_type,
            tic_description
            FROM vtiger_troubletickets 
            WHERE ticketid = ?";
        
        $result = $adb->pquery($query, array($recordId));
        
        if ($result && $adb->num_rows($result) > 0) {
            $rowData = $adb->query_result_rowdata($result, 0);
            return array(
                'record_id' => "17x".$recordId,
                'ticket_no' => $rowData['ticket_no'],
                'category' => $rowData['tic_category'],
                'ticket_type' => $rowData['tic_type'],
                'description' => $rowData['tic_description']
            );
        }
        
        return null;
    }
}