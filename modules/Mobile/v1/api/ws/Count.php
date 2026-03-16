<?php
class Mobile_WS_GetModuleRecordCounts extends Mobile_WS_Controller {
    
    /**
     * Get owner details for a given user ID
     * @param int $userId
     * @return array
     */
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

     /**
     * Get attachments for a record
     * @param int $recordId
     * @return array
     */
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

    /**
     * Process the API request
     * @param Mobile_API_Request $request
     * @return Mobile_API_Response
     */
    public function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();

        $module = $request->get('module');
        $ticType = $request->get('tic_type');
        $domestichelpid = $request->get('domestichelpid');

        if (!empty($domestichelpid)) {
            $domestichelpid = preg_replace('/^\d+x/', '', $domestichelpid); 
        }

        if (empty($module)) {
            $response->setError(100, "Module name is missing");
            return $response;
        }

        global $adb,$current_user;

        $newRecordCountQuery = "SELECT COUNT(*) AS newcount FROM vtiger_crmentity WHERE setype = ? AND DATE(createdtime) = CURDATE()";
        $params = array($module);
        
        // if ($module == 'GatePass') {
            
        //     $totalCountQueryGate = "
        //         SELECT 
        //             COUNT(*) AS totalcount,
        //             SUM(CASE WHEN t.gatepass_isverify = 0 THEN 1 ELSE 0 END) AS unverified_count
        //         FROM vtiger_crmentity c
        //         LEFT JOIN vtiger_gatepass t ON c.crmid = t.gatepassid
        //         WHERE c.setype = ? AND c.deleted = 0"; 
        //     $totalParams = array($module);
           
        //     if (!empty($domestichelpid)) {
        //         $totalCountQueryGate .= " AND t.domestichelpid = ?";
        //         $totalParams[] = $domestichelpid;
        //     }
           
        //     $totalCountResult = $adb->pquery($totalCountQueryGate, $totalParams);
        // //    print_r($totalCountResult);exit;
        //     if (!$totalCountResult) {
        //         $errorMessage = $adb->database->ErrorMsg();
        //         $response->setError(102, "Failed to fetch total count from database: " . $errorMessage);
        //         return $response;
        //     }
           
        //     $totalCount = $adb->query_result($totalCountResult, 0, 'totalcount');
        //     $unverifiedCount = $adb->query_result($totalCountResult, 0, 'unverified_count');

        //     $gatepassListQuery = "
        //         SELECT 
        //             t.gatepassid,
        //             t.gatepass_no,
        //             t.gatepass_isverify,
        //             t. gatepass_havegiven,
        //             t.gatepass_description,
        //             t.gatepass_attachment,   
        //             t.domestichelpid,
        //             dh.domhelp_name,
        //             c.createdtime,
        //             c.smcreatorid
        //         FROM vtiger_crmentity c
        //         LEFT JOIN vtiger_gatepass t ON c.crmid = t.gatepassid
        //         LEFT JOIN vtiger_domestichelp dh ON t.domestichelpid = dh.domestichelpid
        //         WHERE c.setype = ? AND c.deleted = 0 AND t.gatepass_isverify = 0"; 
            
        //     $listParams = array($module);
            
        //     if (!empty($domestichelpid)) {
        //         $gatepassListQuery .= " AND t.domestichelpid = ?";
        //         $listParams[] = $domestichelpid;
        //     }

        //     $gatepassListQuery .= " ORDER BY c.createdtime DESC";
            
        //     $gatepassListResult = $adb->pquery($gatepassListQuery, $listParams);
            
        //     if (!$gatepassListResult) {
        //         $errorMessage = $adb->database->ErrorMsg();
        //         $response->setError(102, "Failed to fetch gatepass list: " . $errorMessage);
        //         return $response;
        //     }

        //     $gatepassList = array();
        //     while ($row = $adb->fetch_array($gatepassListResult)) {
        //         $ownerDetails = $this->getOwnerDetails($row['smcreatorid']); 
        //         $attachments = $this->getAttachments($row['gatepassid']);
                
        //         $gatepassList[] = array(
        //             'gatepass_id' => "99x".$row['gatepassid'],
        //             'gatepass_no' => $row['gatepass_no'],
        //             'gatepass_havegiven' => $row['gatepass_havegiven'],
        //             'gatepass_description' => $row['gatepass_description'],
        //             'gatepass_attachment' => $attachments,
        //             'is_verified' => $row['gatepass_isverify'],
        //             'domestichelpid' => "93x".$row['domestichelpid'],
        //             'helper_name' => $row['domhelp_name'],
        //             'owner_name' => $ownerDetails['owner_name'],
        //             'owner_block' => $ownerDetails['block'],
        //             'owner_flat' => $ownerDetails['soceity_no'],
        //             'owner_society' => $ownerDetails['society_name'],
        //             'created_time' => $row['createdtime']
        //         );
        //     }
           
        //     $response->setResult(array(
        //         'module' => $module,
        //         'totalcount' => $totalCount,
        //         'unverified_count' => $unverifiedCount,
        //         'gatepass_list' => $gatepassList
        //     ));
        //     $response->setApiSucessMessage('Successfully Fetched Data');
        //     return $response;
        // }
        if ($module == 'GatePass') {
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
                'gatepass_list' => $gatepassList,
                // 'is_owner' => $isOwner
            ));
            $response->setApiSucessMessage('Successfully Fetched Data');
            return $response;
        }
        if ($module === 'HelpDesk') {
            // Fetch total count for HelpDesk
            $totalCountQuery = "SELECT COUNT(*) AS totalcount 
                                FROM vtiger_crmentity c
                                LEFT JOIN vtiger_troubletickets t ON c.crmid = t.ticketid
                                WHERE c.setype = ? AND c.deleted = 0"; // Added deleted check
            $totalParams = array($module);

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
            $params = array($module);

            if (!empty($ticType)) {
                $newRecordCountQuery .= " AND t.tic_type = ?";
                $params[] = $ticType;
            }
        }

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
            'new_count' => $newRecordCount,
        );

        if ($module === 'HelpDesk') {
            $resultData['total_count'] = $totalCount;
        }

        $response->setApiSucessMessage('Successfully Fetched Data');
        $response->setResult($resultData);

        return $response;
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