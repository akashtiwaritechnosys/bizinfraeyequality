<?php
class Mobile_WS_GetModuleRecordCounts extends Mobile_WS_Controller {
    
    private function getOwnerDetails($userId) {
        global $adb;
        
        // Fetch the username for the given userId
        $userQuery = "SELECT user_name,CONCAT(first_name, ' ', last_name) AS name FROM vtiger_users WHERE id = ?";
        $userResult = $adb->pquery($userQuery, array($userId));
        
        if ($adb->num_rows($userResult) > 0) {
            $userName = $adb->query_result($userResult, 0, 'user_name');
            $ownerName = $adb->query_result($userResult, 0, 'name');
            
            $ownerQuery = "SELECT 
                            sb.blockname as block_name,
                            sf.platname as flat_number,
                            ac.accountname as society_name
                           FROM vtiger_owner o
                           LEFT JOIN vtiger_socblocks sb ON o.related_block = sb.socblocksid
                           LEFT JOIN vtiger_account ac ON o.related_society = ac.accountid
                           LEFT JOIN vtiger_plat sf ON o.related_flat = sf.platid
                           WHERE o.badge_no = ?";
            
            $ownerResult = $adb->pquery($ownerQuery, array($userName));
            
            if ($adb->num_rows($ownerResult) > 0) {
                return array(
                    'owner_name' => $ownerName,
                    'block' => $adb->query_result($ownerResult, 0, 'block_name'),
                    'soceity_no' => $adb->query_result($ownerResult, 0, 'flat_number'),  
                    'society_name' => $adb->query_result($ownerResult, 0, 'society_name')
                );
            }
        }
        
        return array('block' => '', 'soceity_no' => '', 'society_name' => '');
    }

    private function getAttachments($recordId) {
        global $adb, $site_URL;
        
        $attachments = [];
        $result = $adb->pquery('SELECT attachmentsid FROM vtiger_seattachmentsrel WHERE crmid = ?', array($recordId));
        
        if ($adb->num_rows($result) > 0) {
            for ($i = 0; $i < $adb->num_rows($result); $i++) {
                $attachmentsid = $adb->query_result($result, $i, 'attachmentsid');
                
                $attachmentResult = $adb->pquery(
                    'SELECT path, storedname, subject FROM vtiger_attachments WHERE attachmentsid = ?',
                    array($attachmentsid)
                );
                
                if ($adb->num_rows($attachmentResult) > 0) {
                    $path = $adb->query_result($attachmentResult, 0, 'path');
                    $storedname = $adb->query_result($attachmentResult, 0, 'storedname');
                    $subject = $adb->query_result($attachmentResult, 0, 'subject');
                    
                    if (stripos($subject, 'gatepass_attachment') !== false) {
                        $doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
                        $attachments[] = $doc_url;
                    }
                }
            }
        }
        
        return $attachments;
    }

    private function isOwner($userName) {
        global $adb;
        
        $ownerQuery = "SELECT COUNT(*) as count FROM vtiger_owner WHERE badge_no = ?";
        $result = $adb->pquery($ownerQuery, array($userName));
        
        return ($adb->query_result($result, 0, 'count') > 0);
    }

    public function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();

        $module = $request->get('module');
        $ticType = $request->get('tic_type');
        $domestichelpid = $request->get('domestichelpid');
        $relatedid = $request->get('related_to');
        $userId = $request->get('user_id'); // Get user ID for read status

       if (!empty($domestichelpid)) {
        $domestichelpid = preg_replace('/^\d+x/', '', $domestichelpid); 
       }
        if(!empty($relatedid)){ 
            $relatedid = preg_replace('/^\d+x/', '', $relatedid);
        }

        if (empty($module)) {
            $response->setError(100, "Module name is missing");
            return $response;
        }

        global $adb, $current_user;

        // Handle HelpDesk module
        // if ($module === 'HelpDesk') {
        //     // Fetch total count for HelpDesk
        //     $totalCountQuery = "SELECT COUNT(*) AS totalcount 
        //                         FROM vtiger_crmentity c
        //                         LEFT JOIN vtiger_troubletickets t ON c.crmid = t.ticketid
        //                         WHERE c.setype = ? AND c.deleted = 0";
        //     $totalParams = array($module);

        //     if (!empty($ticType)) {
        //         $totalCountQuery .= " AND t.tic_type = ?";
        //         $totalParams[] = $ticType;
        //     }

        //     $totalCountResult = $adb->pquery($totalCountQuery, $totalParams);

        //     if (!$totalCountResult) {
        //         $errorMessage = $adb->database->ErrorMsg();
        //         $response->setError(102, "Failed to fetch total count from database: " . $errorMessage);
        //         return $response;
        //     }

        //     $totalCount = $adb->query_result($totalCountResult, 0, 'totalcount');

        //     // Fetch today's count
        //     $newRecordCountQuery = "SELECT COUNT(*) AS newcount 
        //                             FROM vtiger_crmentity c
        //                             LEFT JOIN vtiger_troubletickets t ON c.crmid = t.ticketid
        //                             WHERE c.setype = ? 
        //                             AND DATE(c.createdtime) = CURDATE() 
        //                             AND c.deleted = 0";
        //     $newParams = array($module);

        //     if (!empty($ticType)) {
        //         $newRecordCountQuery .= " AND t.tic_type = ?";
        //         $newParams[] = $ticType;
        //     }

        //     $newRecordCountResult = $adb->pquery($newRecordCountQuery, $newParams);

        //     if (!$newRecordCountResult) {
        //         $errorMessage = $adb->database->ErrorMsg();
        //         $response->setError(102, "Failed to fetch data from database: " . $errorMessage);
        //         return $response;
        //     }

        //     $newRecordCount = $adb->query_result($newRecordCountResult, 0, 'newcount');

        //     // Get unread count for notification badge
        //     $unreadCountQuery = "SELECT COUNT(*) AS unreadcount 
        //                         FROM vtiger_crmentity c
        //                         LEFT JOIN vtiger_troubletickets t ON c.crmid = t.ticketid
        //                         WHERE c.setype = ? 
        //                         AND c.deleted = 0
        //                         AND (t.tic_isread = 0 OR t.tic_isread IS NULL)";
        //     $unreadParams = array($module);

        //     if (!empty($ticType)) {
        //         $unreadCountQuery .= " AND t.tic_type = ?";
        //         $unreadParams[] = $ticType;
        //     }

        //     // If user ID is provided, filter by assigned user
        //     if (!empty($userId)) {
        //         $unreadCountQuery .= " AND (c.smownerid = ? OR t.reporter_id = ?)";
        //         $unreadParams[] = $userId;
        //         $unreadParams[] = $userId;
        //     }

        //     $unreadCountResult = $adb->pquery($unreadCountQuery, $unreadParams);

        //     if (!$unreadCountResult) {
        //         $errorMessage = $adb->database->ErrorMsg();
        //         $response->setError(102, "Failed to fetch unread count from database: " . $errorMessage);
        //         return $response;
        //     }

        //     $unreadCount = $adb->query_result($unreadCountResult, 0, 'unreadcount');

        //     // Set response
        //     $resultData = array(
        //         'module' => $module,
        //         'total_count' => $totalCount,
        //         'new_count' => $newRecordCount,
        //         'unread_count' => $unreadCount
        //     );

        //     $response->setResult($resultData);
        //     $response->setApiSucessMessage('Successfully Fetched Data');
        //     return $response;
        // }
        if ($module === 'HelpDesk') {
                // Get current user ID and role
                $currentUserId = $current_user->id;
                
                // Check if current user is owner/tenant (apply filtering) or admin/facility manager (show all)
                $isOwnerOrTenant = $this->isOwner($current_user->user_name);
                
                
                // Fetch total count for HelpDesk
                $totalCountQuery = "SELECT COUNT(*) AS totalcount 
                                    FROM vtiger_crmentity c
                                    LEFT JOIN vtiger_troubletickets t ON c.crmid = t.ticketid
                                    WHERE c.setype = ? AND c.deleted = 0";
                $totalParams = array($module);
                
                // Add user filter only for owner/tenant users
                if ($isOwnerOrTenant) {
                    $totalCountQuery .= " AND c.smcreatorid = ?";
                    $totalParams[] = $currentUserId;
                }

                if (!empty($ticType)) {
                    $totalCountQuery .= " AND t.tic_type = ?";
                    $totalParams[] = $ticType;
                }

                $totalCountResult = $adb->pquery($totalCountQuery, $totalParams);

                if (!$totalCountResult) {
                    $errorMessage = $adb->database->ErrorMsg();
                    $response->setError(102, "Failed to fetch total count from database: " . $errorMessage);
                    return $response;
                }

                $totalCount = $adb->query_result($totalCountResult, 0, 'totalcount');

                // Fetch today's count
                $newRecordCountQuery = "SELECT COUNT(*) AS newcount 
                                        FROM vtiger_crmentity c
                                        LEFT JOIN vtiger_troubletickets t ON c.crmid = t.ticketid
                                        WHERE c.setype = ? 
                                        AND DATE(c.createdtime) = CURDATE() 
                                        AND c.deleted = 0";
                $newParams = array($module);
                
                // Add user filter only for owner/tenant users
                if ($isOwnerOrTenant) {
                    $newRecordCountQuery .= " AND c.smcreatorid = ?";
                    $newParams[] = $currentUserId;
                }

                if (!empty($ticType)) {
                    $newRecordCountQuery .= " AND t.tic_type = ?";
                    $newParams[] = $ticType;
                }

                $newRecordCountResult = $adb->pquery($newRecordCountQuery, $newParams);

                if (!$newRecordCountResult) {
                    $errorMessage = $adb->database->ErrorMsg();
                    $response->setError(102, "Failed to fetch data from database: " . $errorMessage);
                    return $response;
                }

                $newRecordCount = $adb->query_result($newRecordCountResult, 0, 'newcount');

                // Get unread count for notification badge
                $unreadCountQuery = "SELECT COUNT(*) AS unreadcount 
                                    FROM vtiger_crmentity c
                                    LEFT JOIN vtiger_troubletickets t ON c.crmid = t.ticketid
                                    WHERE c.setype = ? 
                                    AND c.deleted = 0
                                    AND (t.tic_isread = 0 OR t.tic_isread IS NULL)";
                $unreadParams = array($module);
                
                // Add user filter only for owner/tenant users
                if ($isOwnerOrTenant) {
                    $unreadCountQuery .= " AND c.smcreatorid = ?";
                    $unreadParams[] = $currentUserId;
                }

                if (!empty($ticType)) {
                    $unreadCountQuery .= " AND t.tic_type = ?";
                    $unreadParams[] = $ticType;
                }

                $unreadCountResult = $adb->pquery($unreadCountQuery, $unreadParams);

                if (!$unreadCountResult) {
                    $errorMessage = $adb->database->ErrorMsg();
                    $response->setError(102, "Failed to fetch unread count from database: " . $errorMessage);
                    return $response;
                }

                $unreadCount = $adb->query_result($unreadCountResult, 0, 'unreadcount');

                // Set response
                $resultData = array(
                    'module' => $module,
                    'total_count' => $totalCount,
                    'new_count' => $newRecordCount,
                    'unread_count' => $unreadCount,
                    'is_filtered' => $isOwnerOrTenant // Indicates if results are filtered by user
                );

                $response->setResult($resultData);
                $response->setApiSucessMessage('Successfully Fetched Data');
                return $response;
            }

        // Handle Notice module
        else if ($module === 'Notice') {
            // Fetch total count for Notice
            $totalCountQuery = "SELECT COUNT(*) AS totalcount 
                                FROM vtiger_crmentity c
                                LEFT JOIN vtiger_notice n ON c.crmid = n.noticeid
                                WHERE c.setype = ? AND c.deleted = 0";
            $totalParams = array($module);

            $totalCountResult = $adb->pquery($totalCountQuery, $totalParams);

            if (!$totalCountResult) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(102, "Failed to fetch total count from database: " . $errorMessage);
                return $response;
            }

            $totalCount = $adb->query_result($totalCountResult, 0, 'totalcount');

            // Fetch today's count
            $newRecordCountQuery = "SELECT COUNT(*) AS newcount 
                                    FROM vtiger_crmentity c
                                    LEFT JOIN vtiger_notice n ON c.crmid = n.noticeid
                                    WHERE c.setype = ? 
                                    AND DATE(c.createdtime) = CURDATE() 
                                    AND c.deleted = 0";
            $newParams = array($module);

            $newRecordCountResult = $adb->pquery($newRecordCountQuery, $newParams);

            if (!$newRecordCountResult) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(102, "Failed to fetch data from database: " . $errorMessage);
                return $response;
            }

            $newRecordCount = $adb->query_result($newRecordCountResult, 0, 'newcount');

            // Get unread count for notification badge
            $unreadCountQuery = "SELECT COUNT(*) AS unreadcount 
                                FROM vtiger_crmentity c
                                LEFT JOIN vtiger_notice n ON c.crmid = n.noticeid
                                WHERE c.setype = ? 
                                AND c.deleted = 0
                                AND (n.notice_isread = 0 OR n.notice_isread IS NULL)";
            $unreadParams = array($module);

            // If user ID is provided, add related conditions
            if (!empty($userId)) {
                // For Notice module, filter by relevant user criteria
                // This is a placeholder - adjust according to your actual Notice module's structure
                $unreadCountQuery .= " AND (c.smownerid = ? OR n.recipient_id = ?)";
                $unreadParams[] = $userId;
                $unreadParams[] = $userId;
            }

            $unreadCountResult = $adb->pquery($unreadCountQuery, $unreadParams);

            if (!$unreadCountResult) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(102, "Failed to fetch unread count from database: " . $errorMessage);
                return $response;
            }

            $unreadCount = $adb->query_result($unreadCountResult, 0, 'unreadcount');

            // Set response
            $resultData = array(
                'module' => $module,
                'total_count' => $totalCount,
                'new_count' => $newRecordCount,
                'unread_count' => $unreadCount
            );

            $response->setResult($resultData);
            $response->setApiSucessMessage('Successfully Fetched Data');
            return $response;
        }

       else if ($module === 'ModComments') {
            // Get current user ID
            $currentUserId = $current_user->id;
            
            // Fetch total count for ModComments
            $totalCountQuery = "SELECT COUNT(*) AS totalcount 
                                FROM vtiger_crmentity c
                                LEFT JOIN vtiger_modcomments mc ON c.crmid = mc.modcommentsid
                                WHERE c.setype = ? AND c.smcreatorid != ? and mc.receiverid = ? AND c.deleted = 0";
            $totalParams = array($module,$currentUserId,$currentUserId);

            $totalCountResult = $adb->pquery($totalCountQuery, $totalParams);

            if (!$totalCountResult) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(102, "Failed to fetch total count from database: " . $errorMessage);
                return $response;
            }

            $totalCount = $adb->query_result($totalCountResult, 0, 'totalcount');

            // Fetch today's count
            $newRecordCountQuery = "SELECT COUNT(*) AS newcount 
                                    FROM vtiger_crmentity c
                                    LEFT JOIN vtiger_modcomments mc ON c.crmid = mc.modcommentsid
                                    WHERE c.setype = ? AND c.smcreatorid != ? and mc.receiverid = ?
                                    AND DATE(c.createdtime) = CURDATE() 
                                    AND c.deleted = 0";
            $newParams = array($module,$currentUserId,$currentUserId);

            $newRecordCountResult = $adb->pquery($newRecordCountQuery, $newParams);

            if (!$newRecordCountResult) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(102, "Failed to fetch data from database: " . $errorMessage);
                return $response;
            }

            $newRecordCount = $adb->query_result($newRecordCountResult, 0, 'newcount');

            // Count unread conversations (chat threads) for current user
            // A conversation is considered unread if:
            // 1. Current user is either sender (userid) or receiver (receiverid)
            // 2. There's at least one message in the conversation that current user hasn't read
            // 3. The unread message is not sent by current user
            
            $unreadConversationsQuery = "
                SELECT COUNT(DISTINCT 
                    CASE 
                        WHEN mc.userid = ? THEN mc.receiverid 
                        ELSE mc.userid 
                    END
                ) AS unread_conversations_count
                FROM vtiger_crmentity c
                LEFT JOIN vtiger_modcomments mc ON c.crmid = mc.modcommentsid
                LEFT JOIN vtiger_message_status ms ON (mc.modcommentsid = ms.message_id)
                WHERE c.setype = ? 
                AND c.deleted = 0
                AND (mc.userid = ? OR mc.receiverid = ?)
                AND c.smcreatorid != ?
                AND (
                    ms.read_time IS NULL 
                    OR ms.read_time = '0000-00-00 00:00:00' 
                    OR ms.read_time = ''
                )
                AND EXISTS (
                    SELECT 1 
                    FROM vtiger_modcomments mc2 
                    LEFT JOIN vtiger_crmentity c2 ON mc2.modcommentsid = c2.crmid
                    WHERE c2.deleted = 0
                    AND (
                        (mc.userid = ? AND mc2.receiverid = ? AND mc2.userid = mc.receiverid) 
                        OR 
                        (mc.receiverid = ? AND mc2.userid = ? AND mc2.receiverid = mc.userid)
                    )
                    AND c2.smcreatorid != ?
                    AND NOT EXISTS (
                        SELECT 1 
                        FROM vtiger_message_status ms2 
                        WHERE ms2.message_id = mc2.modcommentsid 
                        AND ms2.read_time IS NOT NULL 
                        AND ms2.read_time != '0000-00-00 00:00:00' 
                        AND ms2.read_time != ''
                    )
                )";
            
            $unreadParams = array(
                $currentUserId,  // For CASE statement
                $module,         // Module name
                $currentUserId,  // userid check
                $currentUserId,  // receiverid check  
                $currentUserId,  // exclude messages created by current user
                $currentUserId,  // EXISTS clause - userid match 1
                $currentUserId,  // EXISTS clause - receiverid match 1
                $currentUserId,  // EXISTS clause - receiverid match 2
                $currentUserId,  // EXISTS clause - userid match 2
                $currentUserId   // EXISTS clause - exclude messages created by current user
            );

            $unreadCountResult = $adb->pquery($unreadConversationsQuery, $unreadParams);

            if (!$unreadCountResult) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(102, "Failed to fetch unread conversations count from database: " . $errorMessage);
                return $response;
            }

            $unreadConversationsCount = $adb->query_result($unreadCountResult, 0, 'unread_conversations_count');

            // Alternative simpler approach - Count distinct conversation partners with unread messages
            $simpleUnreadQuery = "
                SELECT COUNT(DISTINCT conversation_partner) AS unread_count
                FROM (
                    SELECT 
                        CASE 
                            WHEN mc.userid = ? THEN mc.receiverid 
                            ELSE mc.userid 
                        END AS conversation_partner
                    FROM vtiger_crmentity c
                    LEFT JOIN vtiger_modcomments mc ON c.crmid = mc.modcommentsid
                    LEFT JOIN vtiger_message_status ms ON mc.modcommentsid = ms.message_id
                    WHERE c.setype = ? 
                    AND c.deleted = 0
                    AND (mc.userid = ? OR mc.receiverid = ?)
                    AND c.smcreatorid != ?
                    AND (ms.read_time IS NULL OR ms.read_time = '0000-00-00 00:00:00' OR ms.read_time = '')
                ) AS conversations";
            
            $simpleParams = array($currentUserId, $module, $currentUserId, $currentUserId, $currentUserId);
            
            $simpleUnreadResult = $adb->pquery($simpleUnreadQuery, $simpleParams);
            
            if (!$simpleUnreadResult) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(102, "Failed to fetch simple unread count from database: " . $errorMessage);
                return $response;
            }
            
            $simpleUnreadCount = $adb->query_result($simpleUnreadResult, 0, 'unread_count');

            // Set response
            $resultData = array(
                'module' => $module,
                'total_count' => $totalCount,
                'new_count' => $newRecordCount,
                'unread_conversations_count' => $simpleUnreadCount, // Using simpler approach
                'user_id' => $currentUserId
            );

            $response->setResult($resultData);
            $response->setApiSucessMessage('Successfully Fetched Data');
            return $response;
        }
            // Handle GatePass module (keeping original functionality)
        else if ($module == 'GatePass') {
            // Check if current user is an owner
            $isOwner = $this->isOwner($current_user->user_name);
            
            $totalCountQueryGate = "
                SELECT 
                    COUNT(*) AS totalcount,
                    SUM(CASE WHEN t.gatepass_isverify = 0 THEN 1 ELSE 0 END) AS unverified_count
                FROM vtiger_crmentity c
                LEFT JOIN vtiger_gatepass t ON c.crmid = t.gatepassid
                WHERE c.setype = ? AND c.deleted = 0";
            
            $totalParams = array($module);
            
            if (!empty($domestichelpid)) {
                $totalCountQueryGate .= " AND t.domestichelpid = ?";
                $totalParams[] = $domestichelpid;
            }
            
            $totalCountResult = $adb->pquery($totalCountQueryGate, $totalParams);
            
            if (!$totalCountResult) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(102, "Failed to fetch total count from database: " . $errorMessage);
                return $response;
            }
            
            $totalCount = $adb->query_result($totalCountResult, 0, 'totalcount');
            $unverifiedCount = $adb->query_result($totalCountResult, 0, 'unverified_count');

            // Modify gatepass list query based on user type
            $gatepassListQuery = "
                SELECT 
                    t.gatepassid,
                    t.gatepass_no,
                    t.gatepass_isverify,
                    t.gatepass_havegiven,
                    t.gatepass_description,
                    t.gatepass_attachment,   
                    t.domestichelpid,
                    dh.domhelp_name,
                    c.createdtime,
                    c.smcreatorid
                FROM vtiger_crmentity c
                LEFT JOIN vtiger_gatepass t ON c.crmid = t.gatepassid
                LEFT JOIN vtiger_domestichelp dh ON t.domestichelpid = dh.domestichelpid
                WHERE c.setype = ? AND c.deleted = 0";
            
            $listParams = array($module);

            // For owners, show both verified and unverified passes
            if ($isOwner) {
                if (!empty($domestichelpid)) {
                    $gatepassListQuery .= " AND t.domestichelpid = ?";
                    $listParams[] = $domestichelpid;
                }
            } else {
                // For non-owners, show only unverified passes
                $gatepassListQuery .= " AND t.gatepass_isverify = 0";
                if (!empty($domestichelpid)) {
                    $gatepassListQuery .= " AND t.domestichelpid = ?";
                    $listParams[] = $domestichelpid;
                }
            }

            $gatepassListQuery .= " ORDER BY c.createdtime DESC";
            
            $gatepassListResult = $adb->pquery($gatepassListQuery, $listParams);
            
            if (!$gatepassListResult) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(102, "Failed to fetch gatepass list: " . $errorMessage);
                return $response;
            }

            $gatepassList = array();
            while ($row = $adb->fetch_array($gatepassListResult)) {
                $ownerDetails = $this->getOwnerDetails($row['smcreatorid']); 
                $attachments = $this->getAttachments($row['gatepassid']);
                $createdtime = $this->formatDateTime($row['createdtime']);
                
                $gatepassList[] = array(
                    'gatepass_id' => "99x".$row['gatepassid'],
                    'gatepass_no' => $row['gatepass_no'],
                    'gatepass_havegiven' => $row['gatepass_havegiven'],
                    'gatepass_description' => $row['gatepass_description'],
                    'gatepass_attachment' => $attachments,
                    'is_verified' => $row['gatepass_isverify'],
                    'domestichelpid' => "93x".$row['domestichelpid'],
                    'helper_name' => $row['domhelp_name'],
                    'owner_name' => $ownerDetails['owner_name'],
                    'owner_block' => $ownerDetails['block'],
                    'owner_flat' => $ownerDetails['soceity_no'],
                    'owner_society' => $ownerDetails['society_name'],
                    'assigned_user_id'=> $row['smcreatorid'],
                    'created_time' => $createdtime
                );
            }
            
            $response->setResult(array(
                'module' => $module,
                'totalcount' => $totalCount,
                'unverified_count' => $unverifiedCount,
                'gatepass_list' => $gatepassList
            ));
            $response->setApiSucessMessage('Successfully Fetched Data');
            return $response;
        }
        // Default case for other modules
        else {
            $newRecordCountQuery = "SELECT COUNT(*) AS newcount FROM vtiger_crmentity WHERE setype = ? AND DATE(createdtime) = CURDATE()";
            $params = array($module);
            
            $newRecordCountResult = $adb->pquery($newRecordCountQuery, $params);

            if (!$newRecordCountResult) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(102, "Failed to fetch data from database: " . $errorMessage);
                return $response;
            }

            $newRecordCount = $adb->query_result($newRecordCountResult, 0, 'newcount');

            // Set response
            $resultData = array(
                'module' => $module,
                'new_count' => $newRecordCount
            );

            $response->setApiSucessMessage('Successfully Fetched Data');
            $response->setResult($resultData);

            return $response;
        }
    }
    
    private function formatDateTime($value) {
        if (empty($value)) {
            return '';
        }
        
        try {
            $date = DateTime::createFromFormat('Y-m-d H:i:s', $value);
            if (!$date) {
                $date = DateTime::createFromFormat('d/m/Y h:i A', $value);
            }
            
            if ($date) {
                $date->setTimezone(new DateTimeZone('UTC'));
                $date->setTimezone(new DateTimeZone('Asia/Kolkata'));
                
                // Format the date
                return $date->format('d M Y | h:i A');
            }
            return $value;
        } catch (Exception $e) {
            error_log("Date parsing error: " . $e->getMessage());
            return $value;
        }
    }
}