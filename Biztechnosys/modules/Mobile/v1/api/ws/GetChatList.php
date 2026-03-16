<?php
class Mobile_WS_getChatList extends Mobile_WS_Controller {

    protected static $userURLCache = array(); // Add this for caching user images

    function process(Mobile_API_Request $request) {
        $adb = PearDatabase::getInstance();
        $current_user = Users_Record_Model::getCurrentUserModel();
        
        try {
            $currentUserId = $current_user->getId();
            $limit = $request->get('limit', 20);
            $moduleFilter = $request->get('module', null);
            
            // Get conversation list - simplified approach
            if ($moduleFilter) {
                // Query with module filter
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
                    COUNT(CASE WHEN ms.status IN (1, 2) AND m.receiverid = ? THEN 1 END) as unread_count
                    FROM vtiger_modcomments m
                    INNER JOIN vtiger_crmentity c ON m.modcommentsid = c.crmid
                    LEFT JOIN vtiger_crmentity rc ON m.related_to = rc.crmid
                    LEFT JOIN vtiger_message_status ms ON m.modcommentsid = ms.message_id
                    LEFT JOIN vtiger_users u1 ON m.userid = u1.id
                    LEFT JOIN vtiger_users u2 ON m.receiverid = u2.id
                    WHERE m.is_private = 1 
                    AND m.parent_comments = 0
                    AND (m.userid = ? OR m.receiverid = ?)
                    AND rc.setype = ?
                    AND rc.deleted = 0
                    GROUP BY other_user_id, other_user_name
                    ORDER BY last_message_time DESC
                    LIMIT ?";
                
                $params = array(
                    $currentUserId, $currentUserId, $currentUserId,
                    $currentUserId, $currentUserId, $moduleFilter, $limit
                );
            } else {
                // Original query without module filter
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
                    COUNT(CASE WHEN ms.status IN (1, 2) AND m.receiverid = ? THEN 1 END) as unread_count
                    FROM vtiger_modcomments m
                    INNER JOIN vtiger_crmentity c ON m.modcommentsid = c.crmid
                    LEFT JOIN vtiger_message_status ms ON m.modcommentsid = ms.message_id
                    LEFT JOIN vtiger_users u1 ON m.userid = u1.id
                    LEFT JOIN vtiger_users u2 ON m.receiverid = u2.id
                    WHERE m.is_private = 1 
                    AND m.parent_comments = 0
                    AND (m.userid = ? OR m.receiverid = ?)
                    GROUP BY other_user_id, other_user_name
                    ORDER BY last_message_time DESC
                    LIMIT ?";
                
                $params = array(
                    $currentUserId, $currentUserId, $currentUserId,
                    $currentUserId, $currentUserId, $limit
                );
            }
            
            $result = $adb->pquery($query, $params);
            $conversations = array();
            
            if ($result) {
                $rowCount = $adb->num_rows($result);
                for ($i = 0; $i < $rowCount; $i++) {
                    $rowData = $adb->query_result_rowdata($result, $i);
                    
                    // Get the actual last message content
                    $lastMessage = $this->getLastMessageContent($adb, $rowData['last_message_id']);
                    $relatedDetails = $this->getRelatedRecordDetails($adb, $rowData['last_message_id']);
                    
                    $conversations[] = array(
                        'other_user_id' => $rowData['other_user_id'],
                        'other_user_name' => $rowData['other_user_name'],
                        'last_message' => $lastMessage,
                        'last_message_time' => $rowData['last_message_time'],
                        'last_message_id' => $rowData['last_message_id'],
                        'unread_count' => (int)$rowData['unread_count'],
                        'related_record' => $relatedDetails,
                        'sender_image' => $this->getUserImageDetails($rowData['other_user_id']) // Add sender image here
                    );
                }
            }
            
            $response = new Mobile_API_Response();
            $response->setResult(array(
                'conversations' => $conversations,
                'filter_applied' => $moduleFilter ? $moduleFilter : 'all'
            ));
            
            $message = $moduleFilter ? 
                "Chat list for module '{$moduleFilter}' retrieved successfully" : 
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
     * Get the actual last message content by message ID and decode it
     */
    private function getLastMessageContent($adb, $messageId) {
        $query = "SELECT commentcontent FROM vtiger_modcomments WHERE modcommentsid = ?";
        $result = $adb->pquery($query, array($messageId));
        
        if ($result && $adb->num_rows($result) > 0) {
            $content = $adb->query_result($result, 0, 'commentcontent');
            // Decode HTML entities
            return html_entity_decode($content, ENT_QUOTES, 'UTF-8');
        }
        
        return '';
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