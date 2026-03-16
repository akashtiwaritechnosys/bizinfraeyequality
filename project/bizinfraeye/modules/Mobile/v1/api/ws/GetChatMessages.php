<?php

include_once dirname(__FILE__) . '/models/SearchFilter.php';
include_once dirname(__FILE__) . '/models/Paging.php';

class Mobile_WS_getChatMessages extends Mobile_WS_Controller {

    private static $userDetailsCache = array();
    private static $userURLCache = array();

    function getSearchFilterModel($module, $search) {
        return Mobile_WS_SearchFilterModel::modelWithCriterias($module, Zend_JSON::decode($search));
    }

    function getPagingModel(Mobile_API_Request $request) {
        $page = $request->get('page', 0);
        return Mobile_WS_PagingModel::modelWithPageStart($page);
    }

    function process(Mobile_API_Request $request) {
        $adb = PearDatabase::getInstance();
        $current_user = Users_Record_Model::getCurrentUserModel();
        
        try {
            $this->ensureTimezoneConsistency();
            
            $currentUserId = $current_user->getId();
            $otherUserId = $request->get('other_user_id');
            $relatedToId = $request->get('related_to'); 
            
            $page = 1;
            if ($request->has('page')) {
                $page = $request->get('page');
            } else if (isset($_REQUEST['page'])) {
                $page = $_REQUEST['page'];
            } else if (isset($_POST['page'])) {
                $page = $_POST['page'];
            }
            
            $page = intval($page);
            if ($page < 1) $page = 1;
            
            if (empty($otherUserId)) {
                throw new Exception('Other user ID is required');
            }

            $actualRelatedToId = null;
            if (!empty($relatedToId)) {
                if (strpos($relatedToId, 'x') !== false) {

                    $parts = explode('x', $relatedToId);
                    if (count($parts) == 2 && is_numeric($parts[0]) && is_numeric($parts[1])) {
                        $actualRelatedToId = intval($parts[1]);
                    } else {
                        $response = new Mobile_API_Response();
                        $response->setError(100, 'Invalid related_to format.');
                        return $response;
                    }
                } else {
                    $response = new Mobile_API_Response();
                    $response->setError(100, 'related_to must be in webservice format');
                    return $response;
                }
            }

            $pageLimit = 50; 
            $startIndex = ($page - 1) * $pageLimit;
            
            $whereConditions = array();
            $params = array();
            
            $whereConditions[] = "c.deleted = 0";
            $whereConditions[] = "m.is_private = 1";
            $whereConditions[] = "m.parent_comments = 0";
            $whereConditions[] = "((m.userid = ? AND m.receiverid = ?) OR (m.userid = ? AND m.receiverid = ?))";
            
            $params[] = $currentUserId;
            $params[] = $otherUserId;
            $params[] = $otherUserId;
            $params[] = $currentUserId;
            
            if (!empty($actualRelatedToId)) {
                $whereConditions[] = "m.related_to = ?";
                $params[] = $actualRelatedToId;
            }
            
            $whereClause = "WHERE " . implode(" AND ", $whereConditions);

            // Note: We order by createdtime DESC in query, then reverse the array to show oldest first
            $whereQuery = "SELECT 
                m.modcommentsid,
                m.commentcontent,
                m.related_to,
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
                " . $whereClause . "
                ORDER BY c.createdtime DESC 
                LIMIT " . $startIndex . ", " . ($pageLimit + 1);
            
            $result = $adb->pquery($whereQuery, $params);
            
            $messages = array();
            $lastMessageId = null;
            
            if ($result && $adb->num_rows($result) > 0) {
                $rowCount = $adb->num_rows($result);
                
                for ($i = 0; $i < $rowCount; $i++) {
                    $rowData = $adb->query_result_rowdata($result, $i);
                    
                    if (!$rowData || !isset($rowData['modcommentsid'])) {
                        continue;
                    }
                    
                    // Store the last message ID for related details
                    if ($i == 0) {
                        $lastMessageId = $rowData['modcommentsid'];
                    }
                    
                    $decodedContent = $this->decodeMessageContent($rowData['commentcontent']);
                    
                    // Get receiver details (image and mobile)
                    // $receiverDetails = $this->getUserDetails($rowData['receiverid']);
                    
                    $message = array(
                        'message_id' => "28x".$rowData['modcommentsid'],
                        'content' => $decodedContent,
                        'related_to' => $rowData['related_to'],
                        'sender_id' => (int)$rowData['sender_id'],
                        'receiver_id' => (int)$rowData['receiverid'],
                        'sender_name' => $rowData['sender_name'] ?? '',
                        'receiver_name' => $rowData['receiver_name'] ?? '',
                        // 'receiver_image' => $receiverDetails['image'] ?? null,
                        // 'receiver_mobile' => $receiverDetails['mobile'] ?? null,
                        'created_time' => $rowData['createdtime'],
                        'modified_time' => $rowData['modifiedtime'],
                        'status' => $this->getMessageStatusText($rowData['message_status']),
                        'sent_time' => $rowData['sent_time'],
                        'delivered_time' => $rowData['delivered_time'],
                        'read_time' => $rowData['read_time'],
                        'is_sender' => ((int)$rowData['sender_id'] == (int)$currentUserId),
                        'formatted_time' => Vtiger_Util_Helper::formatDateDiffInStrings($rowData['createdtime']),
                        'attachments' => $this->getMessageAttachments($rowData['modcommentsid']),
                    );
                    
                    $messages[] = $message;
                }
            }
            
            $moreMessages = false;
            if (count($messages) > $pageLimit) {
                $moreMessages = true;
                array_pop($messages); 
            }
           
            // Modified logic: Get related details based on messages or request parameter
            $relatedDetails = $this->getRelatedRecordDetails($adb, $lastMessageId, $actualRelatedToId);
            
            $otherUserDetails = $this->getUserDetails($otherUserId);
            
            $response = new Mobile_API_Response();
            $responseData = array(
                'messages' => array_reverse($messages), // Reverse to show oldest first
                'has_more' => $moreMessages,
                'total_count' => count($messages),
                'current_user_id' => $currentUserId,
                'other_user_id' => $otherUserId,
                'reciever_details' => array(
                    'image' => $otherUserDetails['image'] ?? null,
                    'mobile' => $otherUserDetails['mobile'] ?? null,
                    'name' => $otherUserDetails['name'] ?? ''
                ),
                'related_to' => $actualRelatedToId, 
                'related_details' => $relatedDetails, 
                'page' => $page,
                'messages_per_page' => $pageLimit
            );
            
            $response->setResult($responseData);
            $response->setApiSucessMessage('Messages retrieved successfully');
            
        } catch (Exception $e) {
            error_log("Exception occurred: " . $e->getMessage());
            $response = new Mobile_API_Response();
            $response->setError($e->getCode(), $e->getMessage());
        }
        
        return $response;
    }

    /**
     * Get user details including image and mobile number
     */
    private function getUserDetails($userId) {
        if (empty($userId)) {
            return array('image' => null, 'mobile' => null, 'name' => '');
        }
        
        // Check cache first
        if (isset(self::$userDetailsCache[$userId])) {
            return self::$userDetailsCache[$userId];
        }
        
        $adb = PearDatabase::getInstance();
        $userDetails = array('image' => null, 'mobile' => null, 'name' => '');
        
        // Get user basic details
        $query = "SELECT first_name, last_name, phone_mobile FROM vtiger_users WHERE id = ? AND deleted = 0";
        $result = $adb->pquery($query, array($userId));
        
        if ($result && $adb->num_rows($result) > 0) {
            $firstName = $adb->query_result($result, 0, 'first_name');
            $lastName = $adb->query_result($result, 0, 'last_name');
            $mobile = $adb->query_result($result, 0, 'phone_mobile');
            
            $userDetails['name'] = trim($firstName . ' ' . $lastName);
            $userDetails['mobile'] = $mobile;
        }
        
        // Get user image
        $userDetails['image'] = $this->getUserImageDetails($userId);
        
        // Cache the result
        self::$userDetailsCache[$userId] = $userDetails;
        
        return $userDetails;
    }
        
    /**
     * Get user image details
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
     * Simplified message content decoding - only handle HTML entities and basic URL encoding
     */
    private function decodeMessageContent($content) {
        if (empty($content)) {
            return $content;
        }
        
        // Only decode HTML entities - this is the most common encoding issue
        $decoded = html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        // Only try URL decoding if content contains % and looks like it's URL encoded
        if (strpos($content, '%') !== false && preg_match('/%[0-9A-Fa-f]{2}/', $content)) {
            $urlDecoded = urldecode($decoded);
            if (mb_check_encoding($urlDecoded, 'UTF-8')) {
                $decoded = $urlDecoded;
            }
        }
        
        // Trim whitespace and control characters
        $decoded = trim($decoded);
        
        // Remove control characters except newlines and tabs
        $decoded = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $decoded);
        
        return $decoded;
    }
    
    private function getMessageStatusText($status) {
        switch ($status) {
            case 1: return 'sent';
            case 2: return 'delivered';
            case 3: return 'read';
            default: return 'pending';
        }
    }
    

    // private function getMessageAttachments($messageId) {
    //     global $site_URL;
    //     $db = PearDatabase::getInstance();
    //     $attachmentDetails = array();
        
    //     if ($messageId) {

    //         $sql = "SELECT vtiger_attachments.*, vtiger_crmentity.setype FROM vtiger_attachments
    //             INNER JOIN vtiger_seattachmentsrel ON vtiger_seattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid
    //             INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_attachments.attachmentsid
    //             WHERE TRIM(vtiger_crmentity.setype) = 'ModComments Attachment' 
    //             AND vtiger_seattachmentsrel.crmid = ? 
    //             AND vtiger_crmentity.deleted = 0";
            
    //         $result = $db->pquery($sql, array($messageId));
    //         $count = $db->num_rows($result);
            
    //         $attachmentIds = array();
    //         $attachmentPaths = array();
    //         $storedNames = array();
    //         $attachmentNames = array();
    //         $attachmentUrls = array();
    //         $fieldNames = array();
    //         $descriptions = array();
            
    //         for ($i = 0; $i < $count; $i++) {
    //             $attachmentId = $db->query_result($result, $i, 'attachmentsid');
    //             $attachmentName = $db->query_result($result, $i, 'name');
                
    //             $attachmentIds[] = $attachmentId;
    //             $attachmentPaths[] = $db->query_result($result, $i, 'path');
    //             $storedNames[] = $db->query_result($result, $i, 'storedname');
    //             $attachmentNames[] = $attachmentName;
    //             $fieldNames[] = $db->query_result($result, $i, 'subject');
    //             $descriptions[] = $db->query_result($result, $i, 'description');
                
    //             $url = \Vtiger_Functions::getFilePublicURL($attachmentId, $attachmentName);
    //             $attachmentUrls[] = $url;
    //         }
            
    //         if (is_array($attachmentNames) && count($attachmentNames) > 0) {
    //             $countOfAttachments = count($attachmentNames);
    //             for ($j = 0; $j < $countOfAttachments; $j++) {
    //                 $attachmentDetails[] = array(
    //                     'id' => $attachmentIds[$j],
    //                     'name' => $attachmentNames[$j],
    //                     'url' => $site_URL. $attachmentUrls[$j],
    //                     'type' => $this->getAttachmentType($attachmentNames[$j]),
    //                     'size' => $this->getAttachmentSize($attachmentPaths[$j], $storedNames[$j])
    //                 );
    //             }
    //         }
    //     }
        
    //     return $attachmentDetails;
    // }

    private function getMessageAttachments($messageId) {
        global $site_URL;
        $db = PearDatabase::getInstance();
        $attachmentDetails = array();
        
        if ($messageId) {

            $sql = "SELECT vtiger_attachments.*, vtiger_crmentity.setype FROM vtiger_attachments
                INNER JOIN vtiger_seattachmentsrel ON vtiger_seattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid
                INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_attachments.attachmentsid
                WHERE TRIM(vtiger_crmentity.setype) = 'ModComments Attachment' 
                AND vtiger_seattachmentsrel.crmid = ? 
                AND vtiger_crmentity.deleted = 0";
            
            $result = $db->pquery($sql, array($messageId));
            $count = $db->num_rows($result);
            
            for ($i = 0; $i < $count; $i++) {
                $attachmentId = $db->query_result($result, $i, 'attachmentsid');
                $attachmentName = $db->query_result($result, $i, 'name');
                $attachmentPath = $db->query_result($result, $i, 'path');
                $storedName = $db->query_result($result, $i, 'storedname');
                
                // Build URL using the same pattern as getUserImageDetails
                $url = '';
                if (!empty($attachmentPath)) {
                    // If path ends with '/', append the filename pattern
                    if (substr($attachmentPath, -1) === '/') {
                        $url = $site_URL . $attachmentPath . $attachmentId . '_' . $storedName;
                    } else {
                        // If path doesn't end with '/', it might already include the filename
                        $url = $site_URL . $attachmentPath;
                    }
                }
                
                $attachmentDetails[] = array(
                    'id' => $attachmentId,
                    'name' => $attachmentName,
                    'url' => $url,
                    'type' => $this->getAttachmentType($attachmentName),
                    'size' => $this->getAttachmentSize($attachmentPath, $storedName)
                );
            }
        }
        
        return $attachmentDetails;
    }

    private function getAttachmentType($filename) {
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $imageTypes = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
        $documentTypes = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
        
        if (in_array($extension, $imageTypes)) {
            return 'image';
        } elseif (in_array($extension, $documentTypes)) {
            return 'document';
        } else {
            return 'file';
        }
    }

    private function getAttachmentSize($path, $storedName) {
        $fullPath = $path;
        if (file_exists($fullPath)) {
            return filesize($fullPath);
        }
        return null;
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


    private function getRelatedRecordDetails($adb, $lastMessageId = null, $requestRelatedToId = null) {
        $relatedTo = null;
        
        if (!empty($lastMessageId)) {
            $relatedQuery = "SELECT related_to FROM vtiger_modcomments WHERE modcommentsid = ?";
            $relatedResult = $adb->pquery($relatedQuery, array($lastMessageId));
            
            if ($relatedResult && $adb->num_rows($relatedResult) > 0) {
                $relatedTo = $adb->query_result($relatedResult, 0, 'related_to');
            }
        }
        
        if (empty($relatedTo) && !empty($requestRelatedToId)) {
            $relatedTo = $requestRelatedToId;
        }
        
        if (empty($relatedTo)) {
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
                'category' => $rowData['buysell_category'],
                'buysell_issold' => $rowData['buysell_issold']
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
                'title' => $rowData['tic_description'],
                'ticket_no' => $rowData['ticket_no'],
                'category' => $rowData['tic_category'],
                'ticket_type' => $rowData['tic_type']
            );
        }
        
        return null;
    }
}
?>