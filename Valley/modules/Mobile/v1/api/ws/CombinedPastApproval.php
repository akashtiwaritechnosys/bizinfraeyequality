<?php 

include_once dirname(__FILE__) . '/models/Alert.php';
include_once dirname(__FILE__) . '/models/SearchFilter.php';
include_once dirname(__FILE__) . '/models/Paging.php';

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


// class Mobile_WS_CombinedPastApprovals extends Mobile_WS_Controller {
    
//     function process(Mobile_API_Request $request) {
//         global $current_user, $adb, $site_URL;
        
//         $response = new Mobile_API_Response();
        
//         try {
//             $tabFilter = $request->get('tab_filter', 'past'); 
//             $filterId = $request->get('filterid');
            
//             $page = intval($request->get('page', 1));
//             if($page < 1) $page = 1;
            
//             // Always sort by modifiedtime in descending order
//             $orderBy = 'modifiedtime';
//             $sortOrder = 'DESC';
            
//             $currentUserRole = $this->getCurrentUserRole();

//             $combinedRecords = array();
            
//             if ($currentUserRole === 'Security Supervisor' || $currentUserRole == 'Owner' || $currentUserRole == 'Tenant' || $currentUserRole == 'Facility Manager') {
                
//                 $pageLimit = 20;
                
//                 try {
//                     $pagingModel = new Vtiger_Paging_Model();
//                     $pageLimit = intval($pagingModel->getPageLimit());
//                     if ($pageLimit <= 0) {
//                         $pageLimit = 20; 
//                     }
//                 } catch (Exception $e) {
//                     // Fallback to default if error
//                 }
                
//                 $startIndex = ($page - 1) * $pageLimit;
                
//                 // Get user's location details for filtering Guest and Delivery records (only for Owner/Tenant)
//                 $ownerDetails = null;
//                 if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant') {
//                     $ownerDetails = $this->getOwnerDetails($current_user->id);
                    
//                     // Check if user has valid owner details for Guest and Delivery filtering
//                     if (empty($ownerDetails['block_id']) || empty($ownerDetails['society_id'])) {
//                         // Still allow processing but with limited results for Guest/Delivery
//                         $ownerDetails = null;
//                     }
//                 }
                
//                 // 1. Fetch accepted GuestApproval records with block and society names
//                 $guestQuery = "SELECT 
//                     ga.guestapprovalid as id,
//                     'Guest' as user_type,
//                     ga.guest_name,
//                     ga.guest_mobile,
//                     ga.guest_vehicle_no,
//                     ga.resident_role,
//                     ga.guest_block,
//                     ga.guest_society,
//                     sb.blockname as block,
//                     p.platname as flat_number,
//                     ga.guest_approval_status,
//                     c.createdtime,
//                     c.modifiedtime,
//                     '' as doc_url
//                 FROM vtiger_guestapproval ga
//                 JOIN vtiger_crmentity c ON ga.guestapprovalid = c.crmid
//                 LEFT JOIN vtiger_socblocks sb ON ga.guest_block = sb.socblocksid
//                 LEFT JOIN vtiger_plat p ON ga.guest_society = p.platid
//                 WHERE (ga.guest_approval_status = 'Accepted' OR ga.guest_approval_status = 'Rejected')";
                
//                 // Add location filter for Owner/Tenant
//                 if ($ownerDetails) {
//                     $guestQuery .= " AND ga.guest_block = '" . $ownerDetails['block_id'] . "' AND ga.guest_society = '" . $ownerDetails['society_id'] . "' AND ga.resident_role = '" . $currentUserRole . "'";
//                 }
                
//                 $guestQuery .= " ORDER BY c.modifiedtime DESC";
                
//                 $guestResult = $adb->pquery($guestQuery, array());
//                 if ($guestResult === false) {
//                     throw new Exception("Database error in Guest Approval query: " . $adb->database->error);
//                 }
                
//                 while ($row = $adb->fetch_array($guestResult)) {
//                     // Store original unformatted modifiedtime for sorting
//                     $row['original_modifiedtime'] = $row['modifiedtime'];
                    
//                     // Format the date/time fields for display
//                     $row['createdtime'] = $this->formatDateTime($row['createdtime']);
//                     $row['modifiedtime'] = $this->formatDateTime($row['modifiedtime']);
                    
//                     // Get image URL if available
//                     $imageUrl = $this->getAttachmentUrl($row['id'], 'GuestApproval');
//                     if ($imageUrl) {
//                         $row['doc_url'] = $imageUrl;
//                     }
//                     $cleanRow = $this->removeNumericKeys($row);
//                     $combinedRecords[] = $cleanRow;
//                 }
                
//                 // 2. Fetch accepted DeliveryApproval records with block and society names
//                 $deliveryQuery = "SELECT 
//                     da.deliveryapprovalid as id,
//                     'Delivery Person' as user_type,
//                     da.deliver_name,
//                     da.deliver_mobile,
//                     da.deliver_vehicleno,
//                     da.delivery_rel_block,
//                     da.delivery_rel_society,
//                     sb.blockname as block,
//                     p.platname as flat_number,
//                     da.approval_status,
//                     da.deliver_company,
//                     da.resident_role,
//                     da.person_in,
//                     da.delivery_gate,
//                     c.createdtime,
//                     c.modifiedtime,
//                     '' as doc_url,
//                     io.inout_allow_in_time,
//                     io.inout_allow_out_time
//                 FROM vtiger_deliveryapproval da
//                 JOIN vtiger_crmentity c ON da.deliveryapprovalid = c.crmid
//                 LEFT JOIN vtiger_socblocks sb ON da.delivery_rel_block = sb.socblocksid
//                 LEFT JOIN vtiger_plat p ON da.delivery_rel_society = p.platid
//                 LEFT JOIN vtiger_inout io ON da.deliveryapprovalid = io.deliveryapprovalid
//                 WHERE (
//                     (da.approval_status = 'Rejected') OR
//                     ((da.approval_status = 'Accepted' OR da.approval_status = 'Delivered At Gate') AND 
//                     ((da.person_in = '0' AND io.inout_allow_in_time IS NOT NULL AND io.inout_allow_out_time IS NOT NULL) OR
//                     da.delivery_gate = '1'))
//                 )";
                
//                 // Add location filter for Owner/Tenant
//                 if ($ownerDetails) {
//                     $deliveryQuery .= " AND da.delivery_rel_block = '" . $ownerDetails['block_id'] . "' AND da.delivery_rel_society = '" . $ownerDetails['society_id'] . "' AND da.resident_role = '" . $currentUserRole . "'";
//                 }
                
//                 $deliveryQuery .= " ORDER BY c.modifiedtime DESC";

//                 $deliveryResult = $adb->pquery($deliveryQuery, array());
//                 if ($deliveryResult === false) {
//                     throw new Exception("Database error in Delivery Approval query: " . $adb->database->error);
//                 }

//                 while ($row = $adb->fetch_array($deliveryResult)) {
//                     // Store original unformatted modifiedtime for sorting
//                     $row['original_modifiedtime'] = $row['modifiedtime'];
                    
//                     // Format the date/time fields for display
//                     $row['createdtime'] = $this->formatDateTime($row['createdtime']);
//                     $row['modifiedtime'] = $this->formatDateTime($row['modifiedtime']);
                    
//                     if (!empty($row['inout_allow_in_time'])) {
//                         $row['inout_allow_in_time'] = $this->formatTimeOnly($row['inout_allow_in_time']);
//                     }
//                     if (!empty($row['inout_allow_out_time'])) {
//                         $row['inout_allow_out_time'] = $this->formatTimeOnly($row['inout_allow_out_time']);
//                     }

//                     // Get image URL if available
//                     $imageUrl = $this->getAttachmentUrl($row['id'], 'DeliveryApproval');
//                     if ($imageUrl) {
//                         $row['doc_url'] = $imageUrl;
//                     }
//                     $cleanRow = $this->removeNumericKeys($row);
//                     $combinedRecords[] = $cleanRow;
//                 }
                
//                 // 3. Fetch checked-in Visitors records with creator's block and society
//                 $visitorQuery = "SELECT 
//                     v.visitorsid as id,
//                     'Visitor' as user_type,
//                     v.visitor_name,
//                     v.visitor_mobile,
//                     v.todays_date,
//                     v.visitor_startingtime, 
//                     v.visitor_valid,
//                     v.visitor_in,
//                     c.createdtime,
//                     c.modifiedtime,
//                     c.smcreatorid,
//                     c.smownerid
//                 FROM vtiger_visitors v
//                 JOIN vtiger_crmentity c ON v.visitorsid = c.crmid
//                 WHERE v.visitor_in = '1'
//                 ORDER BY c.modifiedtime DESC";
                
//                 $visitorResult = $adb->pquery($visitorQuery, array());
//                 if ($visitorResult === false) {
//                     throw new Exception("Database error in Visitors query: " . $adb->database->error);
//                 }
                
//                 while ($row = $adb->fetch_array($visitorResult)) {
//                     // For Owner/Tenant, filter based on name matching instead of location
//                     if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant') {
//                         $currentUserName = strtolower(trim($this->fetchUserNameById($current_user->id)));
//                         $nameFound = false;
                        
//                         // Check against created_by (ticket creator)
//                         $createdBy = $this->fetchUserNameById($row['smcreatorid']);
//                         $createdByName = strtolower(trim($createdBy));
                        
//                         // Check against assigned person
//                         $assignedPerson = $this->fetchUserNameById($row['smownerid']);
//                         $assignedPersonName = strtolower(trim($assignedPerson));
                        
//                         // Flexible matching logic
//                         if (
//                             $createdByName === $currentUserName ||
//                             $assignedPersonName === $currentUserName ||
//                             strpos($createdByName, $currentUserName) !== false ||
//                             strpos($currentUserName, $createdByName) !== false ||
//                             strpos($assignedPersonName, $currentUserName) !== false ||
//                             strpos($currentUserName, $assignedPersonName) !== false
//                         ) {
//                             $nameFound = true;
//                         } else {
//                             // First name matching logic
//                             $userFirstName = explode(' ', $currentUserName)[0];
//                             $createdByFirstName = explode(' ', $createdByName)[0];
//                             $assignedFirstName = explode(' ', $assignedPersonName)[0];
                            
//                             if (
//                                 ($userFirstName === $createdByFirstName && strlen($userFirstName) > 2) ||
//                                 ($userFirstName === $assignedFirstName && strlen($userFirstName) > 2)
//                             ) {
//                                 $nameFound = true;
//                             }
//                         }
                        
//                         if (!$nameFound) {
//                             continue;
//                         }
//                     }
                    
//                     // Store original unformatted modifiedtime for sorting
//                     $row['original_modifiedtime'] = $row['modifiedtime'];
                    
//                     // Format the date/time fields for display
//                     $row['createdtime'] = $this->formatDateTime($row['createdtime']);
//                     $row['modifiedtime'] = $this->formatDateTime($row['modifiedtime']);
                    
//                     // Get creator's block and society details
//                     if (isset($row['smcreatorid'])) {
//                         $createdBy = $this->fetchUserNameById($row['smcreatorid']);
//                         $row['assigned_person'] = trim($createdBy);
//                     }
                    
//                     if (isset($row['smownerid'])) {
//                         $visitorOwnerDetails = $this->getOwnerDetails($row['smownerid']);
//                         $row['block'] = $visitorOwnerDetails['block_name'];
//                         $row['flat_number'] = $visitorOwnerDetails['flat_number'];
//                         $row['society_name'] = $visitorOwnerDetails['society_name'];
//                     }
                    
//                     $imageUrl = $this->getAttachmentUrl($row['id'], 'Visitors');
//                     if ($imageUrl) {
//                         $row['doc_url'] = $imageUrl;
//                     }
                    
//                     $cleanRow = $this->removeNumericKeys($row);
//                     $combinedRecords[] = $cleanRow;
//                 }
                
//                 // Sort all records by modifiedtime descending (newest first)
//                 usort($combinedRecords, function($a, $b) {
//                     // Use original_modifiedtime if available, otherwise fall back to formatted modifiedtime
//                     $timeA = isset($a['original_modifiedtime']) ? strtotime($a['original_modifiedtime']) : strtotime($a['modifiedtime']);
//                     $timeB = isset($b['original_modifiedtime']) ? strtotime($b['original_modifiedtime']) : strtotime($b['modifiedtime']);
                    
//                     // Sort descending (newest first)
//                     return $timeB - $timeA;
//                 });
                
//                 // Clean up by removing the original_modifiedtime field which was only used for sorting
//                 foreach ($combinedRecords as $key => $record) {
//                     if (isset($combinedRecords[$key]['original_modifiedtime'])) {
//                         unset($combinedRecords[$key]['original_modifiedtime']);
//                     }
//                 }
                
//                 // Total count before pagination
//                 $totalCount = count($combinedRecords);
                
//                 // Apply pagination
//                 $paginatedRecords = array_slice($combinedRecords, $startIndex, $pageLimit);
                
//                 // Determine if there are more records
//                 $moreRecords = ($totalCount > ($startIndex + $pageLimit));
                
//                 $response->setResult(array(
//                     'records' => $paginatedRecords,
//                     'selectedFilter' => $filterId,
//                     'records_per_page' => $pageLimit,
//                     'page' => $page,
//                     'more_records' => $moreRecords,
//                     'total_count' => $totalCount,
//                     'orderBy' => $orderBy,
//                     'sortOrder' => $sortOrder,
//                 ));
                
//                 $response->setApiSucessMessage('Successfully fetched past approved records');
//             } else {
//                 $response->setError(403, 'Only Security Supervisor, Owner, Tenant, or Facility Manager role can access this data');
//             }
//         } catch (Exception $e) {
//             $response->setError(500, 'An error occurred: ' . $e->getMessage());
//         }
        
//         return $response;
//     }    

//     function getAttachmentUrl($recordId, $module) {
//         global $adb, $site_URL;
        
//         try {
//             if (empty($recordId)) {
//                 return null;
//             }
            
//             $result = $adb->pquery(
//                 'SELECT a.attachmentsid, a.path, a.storedname 
//                  FROM vtiger_seattachmentsrel r 
//                  JOIN vtiger_attachments a ON r.attachmentsid = a.attachmentsid 
//                  WHERE r.crmid = ?', 
//                 array($recordId)
//             );
            
//             if ($result && $adb->num_rows($result) > 0) {
//                 $path = $adb->query_result($result, 0, 'path');
//                 $storedname = $adb->query_result($result, 0, 'storedname');
//                 $attachmentsid = $adb->query_result($result, 0, 'attachmentsid');
                
//                 if (!empty($path) && !empty($storedname) && !empty($attachmentsid)) {
//                     return $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
//                 }
//             }
//         } catch (Exception $e) {
//             // Log the error but continue execution
//             error_log('Error getting attachment URL: ' . $e->getMessage());
//         }
        
//         return null;
//     }

//     private function removeNumericKeys($array) {
//         if (!is_array($array)) {
//             return $array;
//         }
        
//         $result = array();
//         foreach ($array as $key => $value) {
//             if (!is_numeric($key)) {
//                 $result[$key] = $value;
//             }
//         }
//         return $result;
//     }

//     protected function getCurrentUserRole() {
//         global $current_user, $adb;
    
//         try {
//             if (empty($current_user) || empty($current_user->id)) {
//                 return null;
//             }
            
//             $userId = $current_user->id;
//             $result = $adb->pquery("SELECT roleid FROM vtiger_user2role WHERE userid = ?", array($userId));
            
//             if ($result && $adb->num_rows($result) > 0) {
//                 $roleId = $adb->query_result($result, 0, 'roleid');
                
//                 // Get the role name from the role ID
//                 $roleResult = $adb->pquery("SELECT rolename FROM vtiger_role WHERE roleid = ?", array($roleId));
//                 if ($roleResult && $adb->num_rows($roleResult) > 0) {
//                     return $adb->query_result($roleResult, 0, 'rolename');
//                 }
//             }
//         } catch (Exception $e) {
//             error_log('Error getting user role: ' . $e->getMessage());
//         }
        
//         return null;
//     }
    
//     function fetchUserNameById($userId) {
//         global $adb;

//         if (is_numeric($userId)) {
//             $query = "SELECT CONCAT(first_name, ' ', last_name) AS name FROM vtiger_users WHERE id = ?";
//             $result = $adb->pquery($query, [$userId]);
//             if ($adb->num_rows($result) > 0) {
//                 $userName = $adb->query_result($result, 0, 'name');
//             } else {
//                 $query = "SELECT groupname AS name FROM vtiger_groups WHERE groupid = ?";
//                 $result = $adb->pquery($query, [$userId]);
//                 if ($adb->num_rows($result) > 0) {
//                     $userName = $adb->query_result($result, 0, 'name');
//                 }
//             }
//         }
//         return $userName;
//     }
    
//     // Updated getOwnerDetails function to return both IDs and names
//     function getOwnerDetails($userId) {
//         global $adb;
        
//         $userQuery = "SELECT user_name FROM vtiger_users WHERE id = ?";
//         $userResult = $adb->pquery($userQuery, array($userId));
        
//         if ($adb->num_rows($userResult) > 0) {
//             $userName = $adb->query_result($userResult, 0, 'user_name');
            
//             $ownerQuery = "SELECT 
//                             o.related_block as block_id,
//                             o.related_flat as society_id,
//                             sb.blockname as block_name,
//                             sf.platname as flat_number,
//                             ac.accountname as society_name
//                            FROM vtiger_owner o
//                            LEFT JOIN vtiger_socblocks sb ON o.related_block = sb.socblocksid
//                            LEFT JOIN vtiger_account ac ON o.related_society = ac.accountid
//                            LEFT JOIN vtiger_plat sf ON o.related_flat = sf.platid
//                            WHERE o.badge_no = ?";
            
//             $ownerResult = $adb->pquery($ownerQuery, array($userName));
            
//             if ($adb->num_rows($ownerResult) > 0) {
//                 return array(
//                     'block_id' => $adb->query_result($ownerResult, 0, 'block_id'),
//                     'society_id' => $adb->query_result($ownerResult, 0, 'society_id'),
//                     'block_name' => $adb->query_result($ownerResult, 0, 'block_name'),
//                     'flat_number' => $adb->query_result($ownerResult, 0, 'flat_number'),
//                     'society_name' => $adb->query_result($ownerResult, 0, 'society_name')
//                 );
//             }
//         }
        
//         return array(
//             'block_id' => '', 
//             'society_id' => '', 
//             'block_name' => '', 
//             'flat_number' => '', 
//             'society_name' => ''
//         );
//     }

//     private function formatDateTime($value)
//     {
//         if (empty($value)) {
//             return '';
//         }

//         try {
//             $date = DateTime::createFromFormat('Y-m-d H:i:s', $value);
//             if (!$date) {
//                 $date = DateTime::createFromFormat('d/m/Y h:i A', $value);
//             }

//             if ($date) {
//                 $date->setTimezone(new DateTimeZone('UTC'));

//                 $date->setTimezone(new DateTimeZone('Asia/Kolkata'));

//                 return $date->format('d M Y | h:i A');
//             }
//             return $value;
//         } catch (Exception $e) {
//             error_log("Date parsing error: " . $e->getMessage());
//             return $value;
//         }
//     }

//     private function formatTimeOnly($timeString) {
//         if (empty($timeString)) {
//             return '';
//         }
        
//         try {
//             // Try to parse as 24-hour time format
//             $time = DateTime::createFromFormat('H:i:s', $timeString);
//             if (!$time) {
//                 $time = DateTime::createFromFormat('H:i', $timeString);
//             }
            
//             if ($time) {
//                 return $time->format('h:i A'); // 12-hour format with AM/PM
//             }
//             return $timeString;
//         } catch (Exception $e) {
//             error_log("Time parsing error: " . $e->getMessage());
//             return $timeString;
//         }
//     }
// }

/* Latest code */

// class Mobile_WS_CombinedPastApprovals extends Mobile_WS_Controller {
    
//     function process(Mobile_API_Request $request) {
//         global $current_user, $adb, $site_URL;
        
//         $response = new Mobile_API_Response();
        
//         try {
//             $tabFilter = $request->get('tab_filter', 'past'); 
//             $filterId = $request->get('filterid');
            
//             $page = intval($request->get('page', 1));
//             if($page < 1) $page = 1;
            
//             // Always sort by modifiedtime in descending order
//             $orderBy = 'modifiedtime';
//             $sortOrder = 'DESC';
            
//             $currentUserRole = $this->getCurrentUserRole();

//             $combinedRecords = array();
            
//             if ($currentUserRole === 'Security Supervisor' || $currentUserRole == 'Owner' || $currentUserRole == 'Tenant' || $currentUserRole == 'Facility Manager') {
                
//                 $pageLimit = 20;
                
//                 try {
//                     $pagingModel = new Vtiger_Paging_Model();
//                     $pageLimit = intval($pagingModel->getPageLimit());
//                     if ($pageLimit <= 0) {
//                         $pageLimit = 20; 
//                     }
//                 } catch (Exception $e) {
//                     // Fallback to default if error
//                 }
                
//                 $startIndex = ($page - 1) * $pageLimit;
                
//                 // Get user's location details for filtering Guest and Delivery records (only for Owner/Tenant)
//                 $ownerDetails = null;
//                 if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant') {
//                     $ownerDetails = $this->getOwnerDetails($current_user->id);
                    
//                     // Check if user has valid owner details for Guest and Delivery filtering
//                     if (empty($ownerDetails['block_id']) || empty($ownerDetails['society_id'])) {
//                         // Still allow processing but with limited results for Guest/Delivery
//                         $ownerDetails = null;
//                     }
//                 }
                
//                 // 1. Fetch accepted GuestApproval records with block and society names
//                 $guestQuery = "SELECT 
//                     ga.guestapprovalid as id,
//                     'Guest' as user_type,
//                     ga.guest_name,
//                     ga.guest_mobile,
//                     ga.guest_vehicle_no,
//                     ga.resident_role,
//                     ga.guest_block,
//                     ga.guest_society,
//                     sb.blockname as block,
//                     p.platname as flat_number,
//                     ga.guest_approval_status,
//                     c.createdtime,
//                     c.modifiedtime,
//                     c.modifiedby,
//                     '' as doc_url
//                 FROM vtiger_guestapproval ga
//                 JOIN vtiger_crmentity c ON ga.guestapprovalid = c.crmid
//                 LEFT JOIN vtiger_socblocks sb ON ga.guest_block = sb.socblocksid
//                 LEFT JOIN vtiger_plat p ON ga.guest_society = p.platid
//                 WHERE (ga.guest_approval_status = 'Accepted' OR ga.guest_approval_status = 'Rejected')";
                
//                 // Add location filter for Owner/Tenant
//                 if ($ownerDetails) {
//                     $guestQuery .= " AND ga.guest_block = '" . $ownerDetails['block_id'] . "' AND ga.guest_society = '" . $ownerDetails['society_id'] . "' AND ga.resident_role = '" . $currentUserRole . "'";
//                 }
                
//                 $guestQuery .= " ORDER BY c.modifiedtime DESC";
                
//                 $guestResult = $adb->pquery($guestQuery, array());
//                 if ($guestResult === false) {
//                     throw new Exception("Database error in Guest Approval query: " . $adb->database->error);
//                 }
                
//                 while ($row = $adb->fetch_array($guestResult)) {
//                     // Store original unformatted modifiedtime for sorting
//                     $row['original_modifiedtime'] = $row['modifiedtime'];
                    
//                     // Format the date/time fields for display
//                     $row['createdtime'] = $this->formatDateTime($row['createdtime']);
//                     $row['modifiedtime'] = $this->formatDateTime($row['modifiedtime']);
                    
//                     // Get accepted/rejected by information
//                     $approvalInfo = $this->getAcceptedByInfo($row['id'], 'GuestApproval');
//                     if ($row['guest_approval_status'] === 'Accepted') {
//                         $row['accepted_by'] = $approvalInfo['accepted_by'];
//                         $row['accepted_date'] = $approvalInfo['accepted_date'];
//                         $row['accepted_by_id'] = $approvalInfo['accepted_by_id'];
//                     } elseif ($row['guest_approval_status'] === 'Rejected') {
//                         $row['rejected_by'] = $approvalInfo['accepted_by'];
//                         $row['rejected_date'] = $approvalInfo['accepted_date'];
//                         $row['rejected_by_id'] = $approvalInfo['accepted_by_id'];
//                     }
                    
//                     // Get image URL if available
//                     $imageUrl = $this->getAttachmentUrl($row['id'], 'GuestApproval');
//                     if ($imageUrl) {
//                         $row['doc_url'] = $imageUrl;
//                     }
//                     $cleanRow = $this->removeNumericKeys($row);
//                     $combinedRecords[] = $cleanRow;
//                 }
                
//                 // 2. Fetch accepted DeliveryApproval records with block and society names
//                 $deliveryQuery = "SELECT 
//                     da.deliveryapprovalid as id,
//                     'Delivery Person' as user_type,
//                     da.deliver_name,
//                     da.deliver_mobile,
//                     da.deliver_vehicleno,
//                     da.delivery_rel_block,
//                     da.delivery_rel_society,
//                     sb.blockname as block,
//                     p.platname as flat_number,
//                     da.approval_status,
//                     da.deliver_company,
//                     da.resident_role,
//                     da.person_in,
//                     da.delivery_gate,
//                     c.createdtime,
//                     c.modifiedtime,
//                     c.modifiedby,
//                     '' as doc_url,
//                     io.inout_allow_in_time,
//                     io.inout_allow_out_time
//                 FROM vtiger_deliveryapproval da
//                 JOIN vtiger_crmentity c ON da.deliveryapprovalid = c.crmid
//                 LEFT JOIN vtiger_socblocks sb ON da.delivery_rel_block = sb.socblocksid
//                 LEFT JOIN vtiger_plat p ON da.delivery_rel_society = p.platid
//                 LEFT JOIN vtiger_inout io ON da.deliveryapprovalid = io.deliveryapprovalid
//                 WHERE (
//                     (da.approval_status = 'Rejected') OR
//                     ((da.approval_status = 'Accepted' OR da.approval_status = 'Delivered At Gate') AND 
//                     ((da.person_in = '0' AND io.inout_allow_in_time IS NOT NULL AND io.inout_allow_out_time IS NOT NULL) OR
//                     da.delivery_gate = '1'))
//                 )";
                
//                 // Add location filter for Owner/Tenant
//                 if ($ownerDetails) {
//                     $deliveryQuery .= " AND da.delivery_rel_block = '" . $ownerDetails['block_id'] . "' AND da.delivery_rel_society = '" . $ownerDetails['society_id'] . "' AND da.resident_role = '" . $currentUserRole . "'";
//                 }
                
//                 $deliveryQuery .= " ORDER BY c.modifiedtime DESC";

//                 $deliveryResult = $adb->pquery($deliveryQuery, array());
//                 if ($deliveryResult === false) {
//                     throw new Exception("Database error in Delivery Approval query: " . $adb->database->error);
//                 }

//                 while ($row = $adb->fetch_array($deliveryResult)) {
//                     // Store original unformatted modifiedtime for sorting
//                     $row['original_modifiedtime'] = $row['modifiedtime'];
                    
//                     // Format the date/time fields for display
//                     $row['createdtime'] = $this->formatDateTime($row['createdtime']);
//                     $row['modifiedtime'] = $this->formatDateTime($row['modifiedtime']);
                    
//                     if (!empty($row['inout_allow_in_time'])) {
//                         $row['inout_allow_in_time'] = $this->formatTimeOnly($row['inout_allow_in_time']);
//                     }
//                     if (!empty($row['inout_allow_out_time'])) {
//                         $row['inout_allow_out_time'] = $this->formatTimeOnly($row['inout_allow_out_time']);
//                     }

//                     // Get accepted/rejected by information
//                     $approvalInfo = $this->getAcceptedByInfo($row['id'], 'DeliveryApproval');
//                     if ($row['approval_status'] === 'Accepted' || $row['approval_status'] === 'Delivered At Gate') {
//                         $row['accepted_by'] = $approvalInfo['accepted_by'];
//                         $row['accepted_date'] = $approvalInfo['accepted_date'];
//                         $row['accepted_by_id'] = $approvalInfo['accepted_by_id'];
//                     } elseif ($row['approval_status'] === 'Rejected') {
//                         $row['rejected_by'] = $approvalInfo['accepted_by'];
//                         $row['rejected_date'] = $approvalInfo['accepted_date'];
//                         $row['rejected_by_id'] = $approvalInfo['accepted_by_id'];
//                     }

//                     // Get image URL if available
//                     $imageUrl = $this->getAttachmentUrl($row['id'], 'DeliveryApproval');
//                     if ($imageUrl) {
//                         $row['doc_url'] = $imageUrl;
//                     }
//                     $cleanRow = $this->removeNumericKeys($row);
//                     $combinedRecords[] = $cleanRow;
//                 }
                
//                 // 3. Fetch checked-in Visitors records with creator's block and society
//                 $visitorQuery = "SELECT 
//                     v.visitorsid as id,
//                     'Visitor' as user_type,
//                     v.visitor_name,
//                     v.visitor_mobile,
//                     v.todays_date,
//                     v.visitor_startingtime, 
//                     v.visitor_valid,
//                     v.visitor_in,
//                     c.createdtime,
//                     c.modifiedtime,
//                     c.smcreatorid,
//                     c.smownerid
//                 FROM vtiger_visitors v
//                 JOIN vtiger_crmentity c ON v.visitorsid = c.crmid
//                 WHERE v.visitor_in = '1'
//                 ORDER BY c.modifiedtime DESC";
                
//                 $visitorResult = $adb->pquery($visitorQuery, array());
//                 if ($visitorResult === false) {
//                     throw new Exception("Database error in Visitors query: " . $adb->database->error);
//                 }
                
//                 while ($row = $adb->fetch_array($visitorResult)) {
//                     // For Owner/Tenant, filter based on name matching instead of location
//                     if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant') {
//                         $currentUserName = strtolower(trim($this->fetchUserNameById($current_user->id)));
//                         $nameFound = false;
                        
//                         // Check against created_by (ticket creator)
//                         $createdBy = $this->fetchUserNameById($row['smcreatorid']);
//                         $createdByName = strtolower(trim($createdBy));
                        
//                         // Check against assigned person
//                         $assignedPerson = $this->fetchUserNameById($row['smownerid']);
//                         $assignedPersonName = strtolower(trim($assignedPerson));
                        
//                         // Flexible matching logic
//                         if (
//                             $createdByName === $currentUserName ||
//                             $assignedPersonName === $currentUserName ||
//                             strpos($createdByName, $currentUserName) !== false ||
//                             strpos($currentUserName, $createdByName) !== false ||
//                             strpos($assignedPersonName, $currentUserName) !== false ||
//                             strpos($currentUserName, $assignedPersonName) !== false
//                         ) {
//                             $nameFound = true;
//                         } else {
//                             // First name matching logic
//                             $userFirstName = explode(' ', $currentUserName)[0];
//                             $createdByFirstName = explode(' ', $createdByName)[0];
//                             $assignedFirstName = explode(' ', $assignedPersonName)[0];
                            
//                             if (
//                                 ($userFirstName === $createdByFirstName && strlen($userFirstName) > 2) ||
//                                 ($userFirstName === $assignedFirstName && strlen($userFirstName) > 2)
//                             ) {
//                                 $nameFound = true;
//                             }
//                         }
                        
//                         if (!$nameFound) {
//                             continue;
//                         }
//                     }
                    
//                     // Store original unformatted modifiedtime for sorting
//                     $row['original_modifiedtime'] = $row['modifiedtime'];
                    
//                     // Format the date/time fields for display
//                     $row['createdtime'] = $this->formatDateTime($row['createdtime']);
//                     $row['modifiedtime'] = $this->formatDateTime($row['modifiedtime']);
                    
//                     // Get creator's block and society details
//                     if (isset($row['smcreatorid'])) {
//                         $createdBy = $this->fetchUserNameById($row['smcreatorid']);
//                         $row['assigned_person'] = trim($createdBy);
//                     }
                    
//                     if (isset($row['smownerid'])) {
//                         $visitorOwnerDetails = $this->getOwnerDetails($row['smownerid']);
//                         $row['block'] = $visitorOwnerDetails['block_name'];
//                         $row['flat_number'] = $visitorOwnerDetails['flat_number'];
//                         $row['society_name'] = $visitorOwnerDetails['society_name'];
//                     }
                    
//                     $imageUrl = $this->getAttachmentUrl($row['id'], 'Visitors');
//                     if ($imageUrl) {
//                         $row['doc_url'] = $imageUrl;
//                     }
                    
//                     $cleanRow = $this->removeNumericKeys($row);
//                     $combinedRecords[] = $cleanRow;
//                 }
                
//                 // Sort all records by modifiedtime descending (newest first)
//                 usort($combinedRecords, function($a, $b) {
//                     // Use original_modifiedtime if available, otherwise fall back to formatted modifiedtime
//                     $timeA = isset($a['original_modifiedtime']) ? strtotime($a['original_modifiedtime']) : strtotime($a['modifiedtime']);
//                     $timeB = isset($b['original_modifiedtime']) ? strtotime($b['original_modifiedtime']) : strtotime($b['modifiedtime']);
                    
//                     // Sort descending (newest first)
//                     return $timeB - $timeA;
//                 });
                
//                 // Clean up by removing the original_modifiedtime field which was only used for sorting
//                 foreach ($combinedRecords as $key => $record) {
//                     if (isset($combinedRecords[$key]['original_modifiedtime'])) {
//                         unset($combinedRecords[$key]['original_modifiedtime']);
//                     }
//                 }
                
//                 // Total count before pagination
//                 $totalCount = count($combinedRecords);
                
//                 // Apply pagination
//                 $paginatedRecords = array_slice($combinedRecords, $startIndex, $pageLimit);
                
//                 // Determine if there are more records
//                 $moreRecords = ($totalCount > ($startIndex + $pageLimit));
                
//                 $response->setResult(array(
//                     'records' => $paginatedRecords,
//                     'selectedFilter' => $filterId,
//                     'records_per_page' => $pageLimit,
//                     'page' => $page,
//                     'more_records' => $moreRecords,
//                     'total_count' => $totalCount,
//                     'orderBy' => $orderBy,
//                     'sortOrder' => $sortOrder,
//                 ));
                
//                 $response->setApiSucessMessage('Successfully fetched past approved records');
//             } else {
//                 $response->setError(403, 'Only Security Supervisor, Owner, Tenant, or Facility Manager role can access this data');
//             }
//         } catch (Exception $e) {
//             $response->setError(500, 'An error occurred: ' . $e->getMessage());
//         }
        
//         return $response;
//     }    

//     function getAttachmentUrl($recordId, $module) {
//         global $adb, $site_URL;
        
//         try {
//             if (empty($recordId)) {
//                 return null;
//             }
            
//             $result = $adb->pquery(
//                 'SELECT a.attachmentsid, a.path, a.storedname 
//                  FROM vtiger_seattachmentsrel r 
//                  JOIN vtiger_attachments a ON r.attachmentsid = a.attachmentsid 
//                  WHERE r.crmid = ?', 
//                 array($recordId)
//             );
            
//             if ($result && $adb->num_rows($result) > 0) {
//                 $path = $adb->query_result($result, 0, 'path');
//                 $storedname = $adb->query_result($result, 0, 'storedname');
//                 $attachmentsid = $adb->query_result($result, 0, 'attachmentsid');
                
//                 if (!empty($path) && !empty($storedname) && !empty($attachmentsid)) {
//                     return $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
//                 }
//             }
//         } catch (Exception $e) {
//             // Log the error but continue execution
//             error_log('Error getting attachment URL: ' . $e->getMessage());
//         }
        
//         return null;
//     }

//     // New function to get accepted/rejected by information
//     function getAcceptedByInfo($recordId, $module) {
//         global $adb;
        
//         $acceptedBy = '';
//         $acceptedDate = '';
//         $acceptedById = '';
        
//         // Query to get modifiedby and modifiedtime from vtiger_crmentity
//         $query = "SELECT modifiedby, modifiedtime FROM vtiger_crmentity WHERE crmid = ? AND deleted = 0";
//         $result = $adb->pquery($query, [$recordId]);
        
//         if ($adb->num_rows($result) > 0) {
//             $modifiedBy = $adb->query_result($result, 0, 'modifiedby');
//             $modifiedTime = $adb->query_result($result, 0, 'modifiedtime');
            
//             // Get user name
//             $acceptedBy = $this->fetchUserNameById($modifiedBy);
            
//             // Format the date
//             if (!empty($modifiedTime)) {
//                 $acceptedDate = $this->formatDateTime($modifiedTime);
//             }
            
//             $acceptedById = $modifiedBy;
//         }
        
//         return [
//             'accepted_by' => $acceptedBy,
//             'accepted_date' => $acceptedDate,
//             'accepted_by_id' => $acceptedById
//         ];
//     }

//     private function removeNumericKeys($array) {
//         if (!is_array($array)) {
//             return $array;
//         }
        
//         $result = array();
//         foreach ($array as $key => $value) {
//             if (!is_numeric($key)) {
//                 $result[$key] = $value;
//             }
//         }
//         return $result;
//     }

//     protected function getCurrentUserRole() {
//         global $current_user, $adb;
    
//         try {
//             if (empty($current_user) || empty($current_user->id)) {
//                 return null;
//             }
            
//             $userId = $current_user->id;
//             $result = $adb->pquery("SELECT roleid FROM vtiger_user2role WHERE userid = ?", array($userId));
            
//             if ($result && $adb->num_rows($result) > 0) {
//                 $roleId = $adb->query_result($result, 0, 'roleid');
                
//                 // Get the role name from the role ID
//                 $roleResult = $adb->pquery("SELECT rolename FROM vtiger_role WHERE roleid = ?", array($roleId));
//                 if ($roleResult && $adb->num_rows($roleResult) > 0) {
//                     return $adb->query_result($roleResult, 0, 'rolename');
//                 }
//             }
//         } catch (Exception $e) {
//             error_log('Error getting user role: ' . $e->getMessage());
//         }
        
//         return null;
//     }
    
//     function fetchUserNameById($userId) {
//         global $adb;

//         $userName = '';
//         if (is_numeric($userId)) {
//             $query = "SELECT CONCAT(first_name, ' ', last_name) AS name FROM vtiger_users WHERE id = ?";
//             $result = $adb->pquery($query, [$userId]);
//             if ($adb->num_rows($result) > 0) {
//                 $userName = $adb->query_result($result, 0, 'name');
//             } else {
//                 $query = "SELECT groupname AS name FROM vtiger_groups WHERE groupid = ?";
//                 $result = $adb->pquery($query, [$userId]);
//                 if ($adb->num_rows($result) > 0) {
//                     $userName = $adb->query_result($result, 0, 'name');
//                 }
//             }
//         }
//         return $userName;
//     }
    
//     // Updated getOwnerDetails function to return both IDs and names
//     function getOwnerDetails($userId) {
//         global $adb;
        
//         $userQuery = "SELECT user_name FROM vtiger_users WHERE id = ?";
//         $userResult = $adb->pquery($userQuery, array($userId));
        
//         if ($adb->num_rows($userResult) > 0) {
//             $userName = $adb->query_result($userResult, 0, 'user_name');
            
//             $ownerQuery = "SELECT 
//                             o.related_block as block_id,
//                             o.related_flat as society_id,
//                             sb.blockname as block_name,
//                             sf.platname as flat_number,
//                             ac.accountname as society_name
//                            FROM vtiger_owner o
//                            LEFT JOIN vtiger_socblocks sb ON o.related_block = sb.socblocksid
//                            LEFT JOIN vtiger_account ac ON o.related_society = ac.accountid
//                            LEFT JOIN vtiger_plat sf ON o.related_flat = sf.platid
//                            WHERE o.badge_no = ?";
            
//             $ownerResult = $adb->pquery($ownerQuery, array($userName));
            
//             if ($adb->num_rows($ownerResult) > 0) {
//                 return array(
//                     'block_id' => $adb->query_result($ownerResult, 0, 'block_id'),
//                     'society_id' => $adb->query_result($ownerResult, 0, 'society_id'),
//                     'block_name' => $adb->query_result($ownerResult, 0, 'block_name'),
//                     'flat_number' => $adb->query_result($ownerResult, 0, 'flat_number'),
//                     'society_name' => $adb->query_result($ownerResult, 0, 'society_name')
//                 );
//             }
//         }
        
//         return array(
//             'block_id' => '', 
//             'society_id' => '', 
//             'block_name' => '', 
//             'flat_number' => '', 
//             'society_name' => ''
//         );
//     }

//     private function formatDateTime($value)
//     {
//         if (empty($value)) {
//             return '';
//         }

//         try {
//             $date = DateTime::createFromFormat('Y-m-d H:i:s', $value);
//             if (!$date) {
//                 $date = DateTime::createFromFormat('d/m/Y h:i A', $value);
//             }

//             if ($date) {
//                 $date->setTimezone(new DateTimeZone('UTC'));

//                 $date->setTimezone(new DateTimeZone('Asia/Kolkata'));

//                 return $date->format('d M Y | h:i A');
//             }
//             return $value;
//         } catch (Exception $e) {
//             error_log("Date parsing error: " . $e->getMessage());
//             return $value;
//         }
//     }

//     private function formatTimeOnly($timeString) {
//         if (empty($timeString)) {
//             return '';
//         }
        
//         try {
//             // Try to parse as 24-hour time format
//             $time = DateTime::createFromFormat('H:i:s', $timeString);
//             if (!$time) {
//                 $time = DateTime::createFromFormat('H:i', $timeString);
//             }
            
//             if ($time) {
//                 return $time->format('h:i A'); // 12-hour format with AM/PM
//             }
//             return $timeString;
//         } catch (Exception $e) {
//             error_log("Time parsing error: " . $e->getMessage());
//             return $timeString;
//         }
//     }
// }


class Mobile_WS_CombinedPastApprovals extends Mobile_WS_Controller {
    
    function process(Mobile_API_Request $request) {
        global $current_user, $adb, $site_URL;
        
        $response = new Mobile_API_Response();
        
        try {
            $tabFilter = $request->get('tab_filter', 'past'); 
            $filterId = $request->get('filterid');
            
            $page = intval($request->get('page', 1));
            if($page < 1) $page = 1;
            
            // Always sort by modifiedtime in descending order
            $orderBy = 'modifiedtime';
            $sortOrder = 'DESC';
            
            $currentUserRole = $this->getCurrentUserRole();

            $combinedRecords = array();
            
            if ($currentUserRole === 'Security Supervisor' || $currentUserRole == 'Owner' || $currentUserRole == 'Tenant' || $currentUserRole == 'Facility Manager') {
                
                $pageLimit = 20;
                
                try {
                    $pagingModel = new Vtiger_Paging_Model();
                    $pageLimit = intval($pagingModel->getPageLimit());
                    if ($pageLimit <= 0) {
                        $pageLimit = 20; 
                    }
                } catch (Exception $e) {
                    // Fallback to default if error
                }
                
                $startIndex = ($page - 1) * $pageLimit;
                
                // Get user's location details for filtering Guest and Delivery records (only for Owner/Tenant)
                $ownerDetails = null;
                if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant') {
                    $ownerDetails = $this->getOwnerDetails($current_user->id);
                    
                    // Check if user has valid owner details for Guest and Delivery filtering
                    if (empty($ownerDetails['block_id']) || empty($ownerDetails['society_id'])) {
                        // Still allow processing but with limited results for Guest/Delivery
                        $ownerDetails = null;
                    }
                }
                
                // 1. Fetch accepted GuestApproval records with block and society names
                $guestQuery = "SELECT 
                    ga.guestapprovalid as id,
                    'Guest' as user_type,
                    ga.guest_name,
                    ga.guest_mobile,
                    ga.guest_vehicle_no,
                    ga.resident_role,
                    ga.resident_name,
                    ga.guest_block,
                    ga.guest_society,
                    sb.blockname as block,
                    p.platname as flat_number,
                    ga.guest_approval_status,
                    c.createdtime,
                    c.modifiedtime,
                    c.modifiedby,
                    '' as doc_url,
                    gaa.accepted_by_userid,
                    gaa.acceptance_status,
                    gaa.accepted_at,
                    gaa.notes as acceptance_notes
                FROM vtiger_guestapproval ga
                JOIN vtiger_crmentity c ON ga.guestapprovalid = c.crmid
                LEFT JOIN vtiger_socblocks sb ON ga.guest_block = sb.socblocksid
                LEFT JOIN vtiger_plat p ON ga.guest_society = p.platid
                LEFT JOIN vtiger_guestapproval_acceptance gaa ON ga.guestapprovalid = gaa.guestapprovalid
                WHERE (ga.guest_approval_status = 'Accepted' OR ga.guest_approval_status = 'Rejected')";
                
                // Add location filter for Owner/Tenant
                if ($ownerDetails) {
                    $guestQuery .= " AND ga.guest_block = '" . $ownerDetails['block_id'] . "' AND ga.guest_society = '" . $ownerDetails['society_id'] . "' AND ga.resident_role = '" . $currentUserRole . "'";
                }
                
                $guestQuery .= " ORDER BY c.modifiedtime DESC";
                
                $guestResult = $adb->pquery($guestQuery, array());
                if ($guestResult === false) {
                    throw new Exception("Database error in Guest Approval query: " . $adb->database->error);
                }
                
                while ($row = $adb->fetch_array($guestResult)) {
                    // Store original unformatted modifiedtime for sorting
                    $row['original_modifiedtime'] = $row['modifiedtime'];
                    
                    // Format the date/time fields for display
                    $row['createdtime'] = $this->formatDateTime($row['createdtime']);
                    $row['modifiedtime'] = $this->formatDateTime($row['modifiedtime']);
                    
                    // Get accepted/rejected by information from acceptance table
                    if (!empty($row['accepted_by_userid'])) {
                        $acceptorName = $this->fetchUserNameById($row['accepted_by_userid']);
                        $acceptedAt = !empty($row['accepted_at']) ? $this->formatDateTime($row['accepted_at']) : '';
                        
                        if ($row['guest_approval_status'] === 'Accepted') {
                            $row['accepted_by'] = $acceptorName;
                            $row['accepted_date'] = $acceptedAt;
                            $row['accepted_by_id'] = $row['accepted_by_userid'];
                        } elseif ($row['guest_approval_status'] === 'Rejected') {
                            $row['rejected_by'] = $acceptorName;
                            $row['rejected_date'] = $acceptedAt;
                            $row['rejected_by_id'] = $row['accepted_by_userid'];
                        }
                        
                        // Add acceptance notes if available
                        if (!empty($row['acceptance_notes'])) {
                            $row['acceptance_notes'] = $row['acceptance_notes'];
                        }
                    } else {
                        // Fallback to old method if no acceptance record found
                        $approvalInfo = $this->getAcceptedByInfo($row['id'], 'GuestApproval');
                        if ($row['guest_approval_status'] === 'Accepted') {
                            $row['accepted_by'] = $approvalInfo['accepted_by'];
                            $row['accepted_date'] = $approvalInfo['accepted_date'];
                            $row['accepted_by_id'] = $approvalInfo['accepted_by_id'];
                        } elseif ($row['guest_approval_status'] === 'Rejected') {
                            $row['rejected_by'] = $approvalInfo['accepted_by'];
                            $row['rejected_date'] = $approvalInfo['accepted_date'];
                            $row['rejected_by_id'] = $approvalInfo['accepted_by_id'];
                        }
                    }
                    
                    // Get image URL if available
                    $imageUrl = $this->getAttachmentUrl($row['id'], 'GuestApproval');
                    if ($imageUrl) {
                        $row['doc_url'] = $imageUrl;
                    }
                    $cleanRow = $this->removeNumericKeys($row);
                    $combinedRecords[] = $cleanRow;
                }
                
                // 2. Fetch accepted DeliveryApproval records with block and society names
                $deliveryQuery = "SELECT 
                    da.deliveryapprovalid as id,
                    'Delivery Person' as user_type,
                    da.deliver_name,
                    da.deliver_mobile,
                    da.deliver_vehicleno,
                    da.delivery_rel_block,
                    da.delivery_rel_society,
                    da.resident_name,
                    sb.blockname as block,
                    p.platname as flat_number,
                    da.approval_status,
                    da.deliver_company,
                    da.resident_role,
                    da.person_in,
                    da.delivery_gate,
                    c.createdtime,
                    c.modifiedtime,
                    c.modifiedby,
                    '' as doc_url,
                    io.inout_allow_in_time,
                    io.inout_allow_out_time,
                    daa.accepted_by_userid,
                    daa.acceptance_status,
                    daa.accepted_at,
                    daa.notes as acceptance_notes
                FROM vtiger_deliveryapproval da
                JOIN vtiger_crmentity c ON da.deliveryapprovalid = c.crmid
                LEFT JOIN vtiger_socblocks sb ON da.delivery_rel_block = sb.socblocksid
                LEFT JOIN vtiger_plat p ON da.delivery_rel_society = p.platid
                LEFT JOIN vtiger_inout io ON da.deliveryapprovalid = io.deliveryapprovalid
                LEFT JOIN vtiger_deliveryapproval_acceptance daa ON da.deliveryapprovalid = daa.deliveryapprovalid
                WHERE (
                    (da.approval_status = 'Rejected') OR
                    ((da.approval_status = 'Accepted' OR da.approval_status = 'Delivered At Gate') AND 
                    ((da.person_in = '0' AND io.inout_allow_in_time IS NOT NULL AND io.inout_allow_out_time IS NOT NULL) OR
                    da.delivery_gate = '1'))
                )";
                
                // Add location filter for Owner/Tenant
                if ($ownerDetails) {
                    $deliveryQuery .= " AND da.delivery_rel_block = '" . $ownerDetails['block_id'] . "' AND da.delivery_rel_society = '" . $ownerDetails['society_id'] . "' AND da.resident_role = '" . $currentUserRole . "'";
                }
                
                $deliveryQuery .= " ORDER BY c.modifiedtime DESC";

                $deliveryResult = $adb->pquery($deliveryQuery, array());
                if ($deliveryResult === false) {
                    throw new Exception("Database error in Delivery Approval query: " . $adb->database->error);
                }

                while ($row = $adb->fetch_array($deliveryResult)) {
                    // Store original unformatted modifiedtime for sorting
                    $row['original_modifiedtime'] = $row['modifiedtime'];
                    
                    // Format the date/time fields for display
                    $row['createdtime'] = $this->formatDateTime($row['createdtime']);
                    $row['modifiedtime'] = $this->formatDateTime($row['modifiedtime']);
                    
                    if (!empty($row['inout_allow_in_time'])) {
                        $row['inout_allow_in_time'] = $this->formatTimeOnly($row['inout_allow_in_time']);
                    }
                    if (!empty($row['inout_allow_out_time'])) {
                        $row['inout_allow_out_time'] = $this->formatTimeOnly($row['inout_allow_out_time']);
                    }

                    // Get accepted/rejected by information from acceptance table
                    if (!empty($row['accepted_by_userid'])) {
                        $acceptorName = $this->fetchUserNameById($row['accepted_by_userid']);
                        $acceptedAt = !empty($row['accepted_at']) ? $this->formatDateTime($row['accepted_at']) : '';
                        
                        if ($row['approval_status'] === 'Accepted' || $row['approval_status'] === 'Delivered At Gate') {
                            $row['accepted_by'] = $acceptorName;
                            $row['accepted_date'] = $acceptedAt;
                            $row['accepted_by_id'] = $row['accepted_by_userid'];
                        } elseif ($row['approval_status'] === 'Rejected') {
                            $row['rejected_by'] = $acceptorName;
                            $row['rejected_date'] = $acceptedAt;
                            $row['rejected_by_id'] = $row['accepted_by_userid'];
                        }
                        
                        // Add acceptance notes if available
                        if (!empty($row['acceptance_notes'])) {
                            $row['acceptance_notes'] = $row['acceptance_notes'];
                        }
                    } else {
                        // Fallback to old method if no acceptance record found
                        $approvalInfo = $this->getAcceptedByInfo($row['id'], 'DeliveryApproval');
                        if ($row['approval_status'] === 'Accepted' || $row['approval_status'] === 'Delivered At Gate') {
                            $row['accepted_by'] = $approvalInfo['accepted_by'];
                            $row['accepted_date'] = $approvalInfo['accepted_date'];
                            $row['accepted_by_id'] = $approvalInfo['accepted_by_id'];
                        } elseif ($row['approval_status'] === 'Rejected') {
                            $row['rejected_by'] = $approvalInfo['accepted_by'];
                            $row['rejected_date'] = $approvalInfo['accepted_date'];
                            $row['rejected_by_id'] = $approvalInfo['accepted_by_id'];
                        }
                    }

                    // Get image URL if available
                    $imageUrl = $this->getAttachmentUrl($row['id'], 'DeliveryApproval');
                    if ($imageUrl) {
                        $row['doc_url'] = $imageUrl;
                    }
                    $cleanRow = $this->removeNumericKeys($row);
                    $combinedRecords[] = $cleanRow;
                }
                
                // 3. Fetch checked-in Visitors records with creator's block and society
               $visitorQuery = "SELECT 
                    v.visitorsid as id,
                    'Visitor' as user_type,
                    v.visitor_name,
                    v.visitor_mobile,
                    v.todays_date,
                    v.visitor_startingtime, 
                    v.visitor_valid,
                    v.visitor_in,
                    c.createdtime,
                    c.modifiedtime,
                    c.smcreatorid,
                    c.smownerid
                FROM vtiger_visitors v
                JOIN vtiger_crmentity c ON v.visitorsid = c.crmid
                WHERE v.visitor_in = '1'
                ORDER BY c.modifiedtime DESC";

                $visitorResult = $adb->pquery($visitorQuery, array());
                if ($visitorResult === false) {
                    throw new Exception("Database error in Visitors query: " . $adb->database->error);
                }

                while ($row = $adb->fetch_array($visitorResult)) {
                    // For Owner/Tenant, filter based on name matching instead of location
                    if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant') {
                        $currentUserName = strtolower(trim($this->fetchUserNameById($current_user->id)));
                        $nameFound = false;
                        
                        // Check against created_by (ticket creator)
                        $createdBy = $this->fetchUserNameById($row['smcreatorid']);
                        $createdByName = strtolower(trim($createdBy));
                        
                        // Check against assigned person
                        $assignedPerson = $this->fetchUserNameById($row['smownerid']);
                        $assignedPersonName = strtolower(trim($assignedPerson));
                        
                        // Flexible matching logic
                        if (
                            $createdByName === $currentUserName ||
                            $assignedPersonName === $currentUserName ||
                            strpos($createdByName, $currentUserName) !== false ||
                            strpos($currentUserName, $createdByName) !== false ||
                            strpos($assignedPersonName, $currentUserName) !== false ||
                            strpos($currentUserName, $assignedPersonName) !== false
                        ) {
                            $nameFound = true;
                        } else {
                            // First name matching logic
                            $userFirstName = explode(' ', $currentUserName)[0];
                            $createdByFirstName = explode(' ', $createdByName)[0];
                            $assignedFirstName = explode(' ', $assignedPersonName)[0];
                            
                            if (
                                ($userFirstName === $createdByFirstName && strlen($userFirstName) > 2) ||
                                ($userFirstName === $assignedFirstName && strlen($userFirstName) > 2)
                            ) {
                                $nameFound = true;
                            }
                        }
                        
                        if (!$nameFound) {
                            continue;
                        }
                    }
                    
                    // Store original unformatted modifiedtime for sorting
                    $row['original_modifiedtime'] = $row['modifiedtime'];
                    
                    // Format the date/time fields for display
                    $row['createdtime'] = $this->formatDateTime($row['createdtime']);
                    $row['modifiedtime'] = $this->formatDateTime($row['modifiedtime']);
                    
                    // Get creator's block and society details
                    if (isset($row['smcreatorid'])) {
                        $createdBy = $this->fetchUserNameById($row['smcreatorid']);
                        $row['assigned_person'] = trim($createdBy);
                    }
                    
                    // Get assigned person details and role
                    if (isset($row['smownerid'])) {
                        $visitorOwnerDetails = $this->getOwnerDetails($row['smownerid']);
                        $row['block'] = $visitorOwnerDetails['block_name'];
                        $row['flat_number'] = $visitorOwnerDetails['flat_number'];
                        $row['society_name'] = $visitorOwnerDetails['society_name'];
                        
                        // Get the assigned user's role
                        $assignedUserRole = $this->getUserRoleById($row['smownerid']);
                        $row['assigned_user_role'] = $assignedUserRole;
                    }
                    
                    $imageUrl = $this->getAttachmentUrl($row['id'], 'Visitors');
                    if ($imageUrl) {
                        $row['doc_url'] = $imageUrl;
                    }
                    
                    $cleanRow = $this->removeNumericKeys($row);
                    $combinedRecords[] = $cleanRow;
                }
                
                // Sort all records by modifiedtime descending (newest first)
                usort($combinedRecords, function($a, $b) {
                    // Use original_modifiedtime if available, otherwise fall back to formatted modifiedtime
                    $timeA = isset($a['original_modifiedtime']) ? strtotime($a['original_modifiedtime']) : strtotime($a['modifiedtime']);
                    $timeB = isset($b['original_modifiedtime']) ? strtotime($b['original_modifiedtime']) : strtotime($b['modifiedtime']);
                    
                    // Sort descending (newest first)
                    return $timeB - $timeA;
                });
                
                // Clean up by removing the original_modifiedtime field which was only used for sorting
                foreach ($combinedRecords as $key => $record) {
                    if (isset($combinedRecords[$key]['original_modifiedtime'])) {
                        unset($combinedRecords[$key]['original_modifiedtime']);
                    }
                }
                
                // Total count before pagination
                $totalCount = count($combinedRecords);
                
                // Apply pagination
                $paginatedRecords = array_slice($combinedRecords, $startIndex, $pageLimit);
                
                // Determine if there are more records
                $moreRecords = ($totalCount > ($startIndex + $pageLimit));
                
                $response->setResult(array(
                    'records' => $paginatedRecords,
                    'selectedFilter' => $filterId,
                    'records_per_page' => $pageLimit,
                    'page' => $page,
                    'more_records' => $moreRecords,
                    'total_count' => $totalCount,
                    'orderBy' => $orderBy,
                    'sortOrder' => $sortOrder,
                ));
                
                $response->setApiSucessMessage('Successfully fetched past approved records');
            } else {
                $response->setError(403, 'Only Security Supervisor, Owner, Tenant, or Facility Manager role can access this data');
            }
        } catch (Exception $e) {
            $response->setError(500, 'An error occurred: ' . $e->getMessage());
        }
        
        return $response;
    }    

    function getAttachmentUrl($recordId, $module) {
        global $adb, $site_URL;
        
        try {
            if (empty($recordId)) {
                return null;
            }
            
            $result = $adb->pquery(
                'SELECT a.attachmentsid, a.path, a.storedname 
                 FROM vtiger_seattachmentsrel r 
                 JOIN vtiger_attachments a ON r.attachmentsid = a.attachmentsid 
                 WHERE r.crmid = ?', 
                array($recordId)
            );
            
            if ($result && $adb->num_rows($result) > 0) {
                $path = $adb->query_result($result, 0, 'path');
                $storedname = $adb->query_result($result, 0, 'storedname');
                $attachmentsid = $adb->query_result($result, 0, 'attachmentsid');
                
                if (!empty($path) && !empty($storedname) && !empty($attachmentsid)) {
                    return $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
                }
            }
        } catch (Exception $e) {
            // Log the error but continue execution
            error_log('Error getting attachment URL: ' . $e->getMessage());
        }
        
        return null;
    }

    // Updated function to get accepted/rejected by information (kept as fallback)
    function getAcceptedByInfo($recordId, $module) {
        global $adb;
        
        $acceptedBy = '';
        $acceptedDate = '';
        $acceptedById = '';
        
        // Query to get modifiedby and modifiedtime from vtiger_crmentity
        $query = "SELECT modifiedby, modifiedtime FROM vtiger_crmentity WHERE crmid = ? AND deleted = 0";
        $result = $adb->pquery($query, [$recordId]);
        
        if ($adb->num_rows($result) > 0) {
            $modifiedBy = $adb->query_result($result, 0, 'modifiedby');
            $modifiedTime = $adb->query_result($result, 0, 'modifiedtime');
            
            // Get user name
            $acceptedBy = $this->fetchUserNameById($modifiedBy);
            
            // Format the date
            if (!empty($modifiedTime)) {
                $acceptedDate = $this->formatDateTime($modifiedTime);
            }
            
            $acceptedById = $modifiedBy;
        }
        
        return [
            'accepted_by' => $acceptedBy,
            'accepted_date' => $acceptedDate,
            'accepted_by_id' => $acceptedById
        ];
    }

    private function removeNumericKeys($array) {
        if (!is_array($array)) {
            return $array;
        }
        
        $result = array();
        foreach ($array as $key => $value) {
            if (!is_numeric($key)) {
                $result[$key] = $value;
            }
        }
        return $result;
    }

    protected function getCurrentUserRole() {
        global $current_user, $adb;
    
        try {
            if (empty($current_user) || empty($current_user->id)) {
                return null;
            }
            
            $userId = $current_user->id;
            $result = $adb->pquery("SELECT roleid FROM vtiger_user2role WHERE userid = ?", array($userId));
            
            if ($result && $adb->num_rows($result) > 0) {
                $roleId = $adb->query_result($result, 0, 'roleid');
                
                // Get the role name from the role ID
                $roleResult = $adb->pquery("SELECT rolename FROM vtiger_role WHERE roleid = ?", array($roleId));
                if ($roleResult && $adb->num_rows($roleResult) > 0) {
                    return $adb->query_result($roleResult, 0, 'rolename');
                }
            }
        } catch (Exception $e) {
            error_log('Error getting user role: ' . $e->getMessage());
        }
        
        return null;
    }
    
    function fetchUserNameById($userId) {
        global $adb;

        $userName = '';
        if (is_numeric($userId)) {
            $query = "SELECT CONCAT(first_name, ' ', last_name) AS name FROM vtiger_users WHERE id = ?";
            $result = $adb->pquery($query, [$userId]);
            if ($adb->num_rows($result) > 0) {
                $userName = $adb->query_result($result, 0, 'name');
            } else {
                $query = "SELECT groupname AS name FROM vtiger_groups WHERE groupid = ?";
                $result = $adb->pquery($query, [$userId]);
                if ($adb->num_rows($result) > 0) {
                    $userName = $adb->query_result($result, 0, 'name');
                }
            }
        }
        return $userName;
    }
    
    // Updated getOwnerDetails function to return both IDs and names
    function getOwnerDetails($userId) {
        global $adb;
        
        $userQuery = "SELECT user_name FROM vtiger_users WHERE id = ?";
        $userResult = $adb->pquery($userQuery, array($userId));
        
        if ($adb->num_rows($userResult) > 0) {
            $userName = $adb->query_result($userResult, 0, 'user_name');
            
            $ownerQuery = "SELECT 
                            o.related_block as block_id,
                            o.related_flat as society_id,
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
                    'block_id' => $adb->query_result($ownerResult, 0, 'block_id'),
                    'society_id' => $adb->query_result($ownerResult, 0, 'society_id'),
                    'block_name' => $adb->query_result($ownerResult, 0, 'block_name'),
                    'flat_number' => $adb->query_result($ownerResult, 0, 'flat_number'),
                    'society_name' => $adb->query_result($ownerResult, 0, 'society_name')
                );
            }
        }
        
        return array(
            'block_id' => '', 
            'society_id' => '', 
            'block_name' => '', 
            'flat_number' => '', 
            'society_name' => ''
        );
    }

    private function formatDateTime($value)
    {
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

                return $date->format('d M Y | h:i A');
            }
            return $value;
        } catch (Exception $e) {
            error_log("Date parsing error: " . $e->getMessage());
            return $value;
        }
    }

    private function formatTimeOnly($timeString) {
        if (empty($timeString)) {
            return '';
        }
        
        try {
            // Try to parse as 24-hour time format
            $time = DateTime::createFromFormat('H:i:s', $timeString);
            if (!$time) {
                $time = DateTime::createFromFormat('H:i', $timeString);
            }
            
            if ($time) {
                return $time->format('h:i A'); // 12-hour format with AM/PM
            }
            return $timeString;
        } catch (Exception $e) {
            error_log("Time parsing error: " . $e->getMessage());
            return $timeString;
        }
    }

    protected function getUserRoleById($userId) {
        global $adb;

        try {
            if (empty($userId) || !is_numeric($userId)) {
                return '';
            }
            
            $result = $adb->pquery("SELECT roleid FROM vtiger_user2role WHERE userid = ?", array($userId));
            
            if ($result && $adb->num_rows($result) > 0) {
                $roleId = $adb->query_result($result, 0, 'roleid');
                
                // Get the role name from the role ID
                $roleResult = $adb->pquery("SELECT rolename FROM vtiger_role WHERE roleid = ?", array($roleId));
                if ($roleResult && $adb->num_rows($roleResult) > 0) {
                    return $adb->query_result($roleResult, 0, 'rolename');
                }
            }
        } catch (Exception $e) {
            error_log('Error getting user role by ID: ' . $e->getMessage());
        }
        
        return '';
    }
}


?>