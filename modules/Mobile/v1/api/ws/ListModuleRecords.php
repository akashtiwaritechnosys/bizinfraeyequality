<?php
include_once dirname(__FILE__) . '/models/Alert.php';
include_once dirname(__FILE__) . '/models/SearchFilter.php';
include_once dirname(__FILE__) . '/models/Paging.php';
include_once('include/utils/GeneralUtils.php');
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
class Mobile_WS_ListModuleRecords extends Mobile_WS_Controller {

	function isCalendarModule($module) {
		return ($module == 'Events' || $module == 'Calendar');
	}

	function getSearchFilterModel($module, $search) {
		return Mobile_WS_SearchFilterModel::modelWithCriterias($module, Zend_JSON::decode($search));
	}

	function getPagingModel(Mobile_API_Request $request) {
		$page = $request->get('page', 0);
		return Mobile_WS_PagingModel::modelWithPageStart($page);
	}
	
	 function fetchUserNameById($userId) {
        global $adb;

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
    
    
    
	function getOwnerDetails($userId) {
			global $adb;
			
			//  fetch the username for the given userId
			$userQuery = "SELECT user_name FROM vtiger_users WHERE id = ?";
			$userResult = $adb->pquery($userQuery, array($userId));
			
			if ($adb->num_rows($userResult) > 0) {
				$userName = $adb->query_result($userResult, 0, 'user_name');
				
				// use username to fetch owner details and join with socblocks and account tables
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
						'block' => $adb->query_result($ownerResult, 0, 'block_name'),
						'society' => $adb->query_result($ownerResult, 0, 'flat_number'),
						'society_name' => $adb->query_result($ownerResult, 0, 'society_name')
					);
				}
			}
			
			return array('block' => '', 'society' => '', 'society_name' => '');
	}
    private function applyLocationFilter($listViewEntries, $request) {
        // Only apply location filter for Vendors module
        $module = $request->get('module');
        if ($module !== 'Vendors') {
            return $listViewEntries;
        }
        
        // Get location parameters
        $latitude = $request->get('latitude');
        $longitude = $request->get('longitude');
        $radius = $request->get('radius', 10); // Default 10km
        
        // If location parameters are not provided, return original list
        if (empty($latitude) || empty($longitude) || !is_numeric($latitude) || !is_numeric($longitude)) {
            return $listViewEntries;
        }
        
        // Filter entries based on location
        $filteredEntries = array();
        $db = PearDatabase::getInstance();
        
        foreach ($listViewEntries as $entry) {
            $data = $entry->getRawData();
            $vendorId = $data['vendorid'];
            
            // Calculate distance using Haversine formula
            $sql = "SELECT 
                    (
                        6371 * acos(
                            cos(radians(?)) * 
                            cos(radians(vendor_latitude)) * 
                            cos(radians(vendor_longitude) - radians(?)) + 
                            sin(radians(?)) * 
                            sin(radians(vendor_latitude))
                        )
                    ) AS distance
                FROM vtiger_vendor
                WHERE vendorid = ?
                AND vendor_latitude IS NOT NULL 
                AND vendor_longitude IS NOT NULL";
            
            $params = array($latitude, $longitude, $latitude, $vendorId);
            $result = $db->pquery($sql, $params);
            
            if ($db->num_rows($result) > 0) {
                $distance = $db->query_result($result, 0, 'distance');
                
                // Only include vendors within the specified radius
                if ($distance <= $radius) {
                    // Add distance to the entry's raw data
                    $data['distance'] = number_format($distance, 2);
                    $entry->setData($data);
                    $filteredEntries[] = $entry;
                }
            }
        }
        
        return $filteredEntries;
    }

	function process(Mobile_API_Request $request) {
		global $current_user, $adb;
	    
		$module = $request->get('module');
		$filterId = $request->get('filterid');
		$page = $request->get('page', '1');
		$orderBy = $request->getForSql('orderBy');
		$sortOrder = $request->getForSql('sortOrder');

		 // Get current user's role
		 $currentUserRole = $this->getCurrentUserRole();
		 $ownerDetails = null;
		 
		 // Only fetch owner details if user is Owner/Tenant
		 if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant') {
			 $ownerDetails = $this->getOwnerDetails($current_user->id);
			 
			 // Log owner details for debugging
			 error_log("Owner Details for user {$current_user->id}: " . print_r($ownerDetails, true));
		 }


		$moduleModel = Vtiger_Module_Model::getInstance($module);
		$headerFieldModels = $moduleModel->getHeaderViewFieldsList();

		$headerFields = array();
		$fields = array();
		$headerFieldColsMap = array();

		$nameFields = $moduleModel->getNameFields();
		$listViewGeneralisedModules = [
			'ServiceOrders', 'StockTransferOrders',
			'Invoice', 'DeliveryNotes', 
			'ReturnSaleOrders', 'BankGuarantee', 'Equipment',
			'EquipmentAvailability', 'ServiceReports', 'RecommissioningReports',
			'Documents', 'HelpDesk','Guard','Notice','WaterTank','EmergencyDir','Users','ServiceEngineer','Inout','DomesticHelp','GatePass','DeliveryApproval','CustomerCare','PaymentDetail','Resident','BuyAndSell','Poll',
			'Amenities', 'InfraEmployee', 'Vendors','Announcements',
		];
		if (in_array($module, $listViewGeneralisedModules)) {
			$headerFieldStatusValue = 'All';
			$nameFields = $this->getConfiguredStatusFields($headerFieldStatusValue, $module);
		}
			
		
		if (is_string($nameFields)) {
			$nameFieldModel = $moduleModel->getField($nameFields);
			$headerFields[] = $nameFields;
			$fields = array('name' => $nameFieldModel->get('name'), 'label' => vtranslate($nameFieldModel->get('label'), $module), 'fieldType' => $nameFieldModel->getFieldDataType());
		} else if (is_array($nameFields)) {
			foreach ($nameFields as $nameField) {
				$nameFieldModel = $moduleModel->getField($nameField);
				if (empty($nameFieldModel)) {
					$fields[] = array(
						'name' => $nameField,
					);
					$headerFields[] = $nameField;
					continue;
				}
				$headerFields[] = $nameField;
				$fieldType = $nameFieldModel->getFieldDataType();
				if ($fieldType == 'reference') {
					$fields[] = array(
						'name' => $nameFieldModel->get('name'),
						'label' => vtranslate($nameFieldModel->get('label'), $module),
						'fieldType' => $nameFieldModel->getFieldDataType(),
						'referesTo' => $nameFieldModel->getReferenceList()
					);
				} else {
					$fields[] = array(
						'name' => $nameFieldModel->get('name'),
						'label' => vtranslate($nameFieldModel->get('label'), $module),
						'fieldType' => $nameFieldModel->getFieldDataType()
					);
				}
			}
		}

		foreach ($headerFieldModels as $fieldName => $fieldModel) {
			$headerFields[] = $fieldName;
			$fieldType = $fieldModel->getFieldDataType();
			if ($fieldType == 'reference') {
				$fields[] = array(
					'name' => $fieldName,
					'label' => vtranslate($fieldModel->get('label'), $module),
					'fieldType' => $fieldType,
					'referesTo' => $fieldModel->getReferenceList()
				);
			} else {
				$fields[] = array(
					'name' => $fieldName,
					'label' => vtranslate($fieldModel->get('label'), $module),
					'fieldType' => $fieldType,
				);
			}
			$headerFieldColsMap[$fieldModel->get('column')] = $fieldName;
		}
		
		if ($module == 'Resident') {
			global $adb;
			$selectedBlock = $request->get('select_block');
			
			// Base query with joins to get block and flat names
			$query = "SELECT r.*, 
					  sb.blockname as block_name,
					  sf.platname as flat_number,
					  c.createdtime, c.smownerid 
					  FROM vtiger_resident r
					  INNER JOIN vtiger_crmentity c ON c.crmid = r.residentid
					  LEFT JOIN vtiger_socblocks sb ON r.relate_block = sb.socblocksid 
					  LEFT JOIN vtiger_plat sf ON r.relate_flat = sf.platid 
					  WHERE c.deleted = 0";
			
			// Add block filter if specified
			$params = array();
			if (!empty($selectedBlock)) {
				$query .= " AND sb.blockname = ?";
				$params[] = $selectedBlock;
			}
			
			// Add ordering
			$query .= " ORDER BY c.createdtime DESC";
			
			$result = $adb->pquery($query, $params);
			
			$records = array();
			if ($adb->num_rows($result) > 0) {
				while ($row = $adb->fetch_array($result)) {
					$record = array();
					
					// Set the module-specific ID format
					$record['id'] = '87x' . $row['residentid'];
					
					// Add other fields
					$record['resident_name'] = $row['resident_name'];
					$record['mobile'] = $row['mobile'];
					$record['type_resident'] = $row['type_resident'];
					$record['resident_no'] = $row['resident_no'];
					
					// Use block and flat names instead of IDs
					$record['block'] = $row['block_name'];
					$record['soceity_number'] = $row['flat_number'];
					$record['residentid'] = $row['residentid'];
					
					// Add to records array
					$records[] = $record;
				}
			}
			$response = new Mobile_API_Response();
			$response->setResult(array(
				'records' => $records,
				'selectedFilter' => $filterId,
				'records_per_page' => $pageLimit,
				'moreRecords' => false,
				'orderBy' => $orderBy,
				'sortOrder' => $sortOrder,
				'page' => $page
			));
			$response->setApiSucessMessage('Successfully Fetched Data');
			return $response;
		}
		
		if ($module == 'GuardDir') {
			global $adb, $current_user;
		
			// Get the default Custom View ID for GuardDir module
			if (empty($filterId)) {
				$customView = new CustomView($module);
				$filterId = $customView->getViewId($module);
			}
		
			$guardQuery = "SELECT gd.guarddirid, gd.guarddir_name, gd.guarddir_mobile, cr.createdtime FROM vtiger_guarddir gd 
						   INNER JOIN vtiger_crmentity cr ON cr.crmid = gd.guarddirid WHERE cr.deleted = 0 
						   ORDER BY cr.createdtime DESC;";
			$guardResult = $adb->pquery($guardQuery, array());
			
			$records = array();
			while ($guardRow = $adb->fetch_array($guardResult)) {
				$guarddirId = $guardRow['guarddirid'];
				$guardName = $guardRow['guarddir_name'];
				$guardMobile = $guardRow['guarddir_mobile'];
		
				$loginQuery = "SELECT status FROM vtiger_loginhistory WHERE user_name = ? ORDER BY login_time DESC LIMIT 1";
				$loginResult = $adb->pquery($loginQuery, array($current_user->user_name));
		
				if ($adb->num_rows($loginResult) > 0) {
					$loginStatus = $adb->query_result($loginResult, 0, 'status');
				} else {
					$loginStatus = 'Signed off';
				}
				
				$record = array(
					'id' => "89x" . $guarddirId,
					'guarddir_name' => $guardName,
					'phone' => $guardMobile ?: 'Not available',
					'message' => "Send Message"
				);
		
				$records[] = $record;
			}
		
			// Get the default page limit
			$pagingModel = new Vtiger_Paging_Model();
			$pageLimit = $pagingModel->getPageLimit();
		
			// Calculate if there are more records
			$moreRecords = false;
			if (count($records) > $pageLimit) {
				$moreRecords = true;
				array_pop($records);
			}
		
			$response = new Mobile_API_Response();
			$response->setResult(array(
				'records' => $records,
				'selectedFilter' => $filterId,                 // Now using the proper filter ID
				'records_per_page' => $pageLimit,
				'moreRecords' => $moreRecords,
				'orderBy' => $orderBy,
				'sortOrder' => $sortOrder,
				'page' => $page ?: '1'
			));
			$response->setApiSucessMessage('Successfully Fetched Data');
			return $response;
		}

        if ($module == 'DomesticHelp') {
           global $current_user, $adb;

            // Fetch role ID of the current user
            $roleId = $current_user->roleid;
            
            // Query to get the role name
            $roleQuery = "SELECT rolename FROM vtiger_role WHERE roleid = ?";
            $roleResult = $adb->pquery($roleQuery, array($roleId));
            
            // Fetch role name
            if ($adb->num_rows($roleResult) > 0) {
                $roleName = $adb->query_result($roleResult, 0, 'rolename');
            } else {
                echo "Role not found for Role ID: $roleId";
            }
        
            foreach ($listViewEntries as $index => $listViewEntryModel) {
                $data = $listViewEntryModel->getRawData();
        
                if (strtolower($roleName) != 'Security Supervisor' && 
                    (!isset($data['domhelp_approval_status']) || $data['domhelp_approval_status'] != 'Accepted')) {
                    unset($listViewEntries[$index]);
                    continue;
                }
            }
		}
		
		if ($module == 'HelpDesk') $headerFieldColsMap['title'] = 'ticket_title';
		if ($module == 'Documents') $headerFieldColsMap['title'] = 'notes_title';
		global $fetchinFormMobile;
		$fetchinFormMobile = true;
		$listViewModel = Vtiger_ListView_Model::getInstance($module, $filterId, $headerFields);

		if (!empty($sortOrder)) {
			$listViewModel->set('orderby', $orderBy);
			$listViewModel->set('sortorder', $sortOrder);
		}
		if (!empty($request->get('search_key'))) {
			$listViewModel->set('search_key', $request->get('search_key'));
			$listViewModel->set('search_value', $request->get('search_value'));
			$listViewModel->set('operator', $request->get('operator'));
		}

		$response = new Mobile_API_Response();
		if (!empty($request->get('search_params'))) {
			$searchParams = json_decode($request->get('search_params'));
			if (empty($searchParams)) {
				$searchParams = [];
			}
			if(empty($searchParams) && !empty($request->get('search_params'))){
				$response->setError(100, "Invalid search_params Format ");
            	return $response;
			}
			$searchParams = array($searchParams);
			$transformedSearchParams = $this->transferListSearchParamsToFilterCondition($searchParams, $listViewModel->getModule());
			$listViewModel->set('search_params', $transformedSearchParams);
		}

		$listViewModel->set('searchAllFieldsValue', $request->get('searchAllFieldsValue'));

		$pagingModel = new Vtiger_Paging_Model();
		$pageLimit = $pagingModel->getPageLimit();
		$pagingModel->set('page', $page);
		$pagingModel->set('limit', $pageLimit);
		$listViewEntries = $listViewModel->getListViewEntries($pagingModel);
		error_log(print_r($listViewEntries, true));

		if (empty($filterId)) {
			$customView = new CustomView($module);
			$filterId = $customView->getViewId($module);
		}

        if ($module === 'Vendors') {
            $listViewEntries = $this->applyLocationFilter($listViewEntries, $request);
        }

		if ($listViewEntries) {
			$moduleWSID = Mobile_WS_Utils::getEntityModuleWSId($module);
			$dateFields = $this->getDateFields($fields);
			$referenceFieldsWithCode = $this->getReferenceFields($fields);
			$referenceFields = array_keys($referenceFieldsWithCode);
			$multiPicklistFields = $this->getMultiPickListFields($fields);
			$focusObj = CRMEntity::getInstance($module);
			$moduleIdColumn = $focusObj->table_index;
			global $site_URL,$adb,$current_user;

			// Get current user's role and owner details
			$currentUserRole = $this->getCurrentUserRole();
			  $ownerDetails = null;
			  if ($currentUserRole === 'Owner') {
				  $ownerDetails = $this->getOwnerDetails($current_user->id);
				  if (empty($ownerDetails['block']) || empty($ownerDetails['society']) || empty($ownerDetails['society_name'])) {
					  // Log warning for debugging
					  error_log("Owner details incomplete for user ID: " . $current_user->id);
				  }
			}
			$currentUserId = $current_user -> id;

		    foreach ($listViewEntries as $index => $listViewEntryModel) {
		    
				$data = $listViewEntryModel->getRawData();
				 if ((isset($data['posterapproval_status']) && $data['posterapproval_status'] === 'Rejected') || 
                    (isset($data['domhelp_approval_status']) && $data['domhelp_approval_status'] === 'Rejected') || (isset($data['wt_approval_status']) && $data['wt_approval_status'] === 'Rejected')) {
                    continue;
                }


                $visitorDateTime = DateTime::createFromFormat(
                    'Y-m-d H:i:s', 
                    $data['todays_date'] . ' ' . $data['visitor_startingtime']
                );
                
                $utcTimezone = new DateTimeZone('UTC');
                $timezone = new DateTimeZone('Asia/Kolkata');
                $currentDateTime = new DateTime("now", $timezone);
                
                if ($visitorDateTime) {
                    $expiryTime = clone $visitorDateTime;
                    $expiryTime->setTimezone($utcTimezone);
                    $expiryTime->modify('-5 hours -30 minutes');
                    $expiryTime->setTimezone($timezone);
                    $expiryTime->modify('+1 hour');  // Add 1 hour to visitor's starting time
                        
                    // if ($currentDateTime > $expiryTime) {
                    //     echo "Visitor {$data['visitor_name']} (ID: {$data['id']}) has expired.\n";
                    // } else {
                    //     echo "Visitor {$data['visitor_name']} (ID: {$data['id']}) is still valid.\n";
                    // }
                     // Check if current time is greater than expiry time (expired)
                    if ($currentDateTime > $expiryTime) {
                        continue;  // Skip expired records
                    }
                }
                   
				$id = $data[$moduleIdColumn];

				// if (($module === 'Visitors' || $module === 'HelpDesk') && $currentUserRole === 'Owner') {
				// 	// Get record's location details based on smcreatorid
				// 	$locationQuery = "SELECT 
				// 			sb.blockname AS block_name,
				// 			sf.platname AS flat_number,
				// 			ac.accountname AS society_name,ce.smownerid
				// 		FROM vtiger_crmentity ce
				// 		INNER JOIN vtiger_owner o ON o.badge_no = (
				// 			SELECT user_name FROM vtiger_users WHERE id = ce.smcreatorid
				// 		)
				// 		LEFT JOIN vtiger_socblocks sb ON o.related_block = sb.socblocksid 
				// 		LEFT JOIN vtiger_plat sf ON o.related_flat = sf.platid
				// 		LEFT JOIN vtiger_account ac ON o.related_society = ac.accountid
				// 		WHERE ce.crmid = ?
				// 		AND (
				// 			(ce.smcreatorid = ? AND ? = 'Owner') -- Owner can only see their own records
				// 			OR ? <> 'Owner' -- Non-owners can see all records
				// 		)";
				
				// 	$locationResult = $adb->pquery($locationQuery, array($id, $currentUserId, $currentUserRole, $currentUserRole));
		
				// 	if ($adb->num_rows($locationResult) > 0) {
				// 		$recordBlock = $adb->query_result($locationResult, 0, 'block_name');
				// 		$recordFlat = $adb->query_result($locationResult, 0, 'flat_number');
				// 		$recordSociety = $adb->query_result($locationResult, 0, 'society_name');
		
				// 		// Skip record if location doesn't match owner's location
				// 		if ($recordBlock !== $ownerDetails['block'] || 
				// 			$recordFlat !== $ownerDetails['society'] || 
				// 			$recordSociety !== $ownerDetails['society_name']) {
				// 			continue;
				// 		}
				// 	}
				// }
				// 	// Process PaymentDetail separately
				// 	if ($module === 'PaymentDetail' && $currentUserRole === 'Owner') {
				// 		$locationQuery = "SELECT 
				// 			sb.blockname as block_name,
				// 			sf.platname as flat_number,
				// 			ac.accountname as society_name
				// 			FROM vtiger_paymentdetail pd
				// 			LEFT JOIN vtiger_socblocks sb ON pd.related_block = sb.socblocksid 
				// 			LEFT JOIN vtiger_plat sf ON pd.related_plat = sf.platid
				// 			LEFT JOIN vtiger_account ac ON pd.related_soceity = ac.accountid
				// 			WHERE pd.paymentdetailid = ?";
						
				// 		$locationResult = $adb->pquery($locationQuery, array($id));
						
				// 		if ($adb->num_rows($locationResult) > 0) {
				// 			$recordBlock = $adb->query_result($locationResult, 0, 'block_name');
				// 			$recordFlat = $adb->query_result($locationResult, 0, 'flat_number');
				// 			$recordSociety = $adb->query_result($locationResult, 0, 'society_name');
							
				// 			if ($recordBlock !== $ownerDetails['block'] || 
				// 				$recordFlat !== $ownerDetails['society'] || 
				// 				$recordSociety !== $ownerDetails['society_name']) {
				// 				continue;
				// 			}
				// 		}
				// 	}
				if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant' && 
				in_array($module, ['PaymentDetail', 'Visitors', 'HelpDesk'])) {
					
					// Get record's location details
					$locationQuery = "";
					$locationParams = array($id);

					if ($module === 'PaymentDetail') {
						$locationQuery = "SELECT 
							sb.blockname as block_name,
							sf.platname as flat_number,
							ac.accountname as society_name
							FROM vtiger_paymentdetail pd
							LEFT JOIN vtiger_socblocks sb ON pd.related_block = sb.socblocksid 
							LEFT JOIN vtiger_plat sf ON pd.related_plat = sf.platid
							LEFT JOIN vtiger_account ac ON pd.related_soceity = ac.accountid
							WHERE pd.paymentdetailid = ?";
					} else {
						// For both Visitors and HelpDesk
						$locationQuery = "SELECT 
							sb.blockname AS block_name,
							sf.platname AS flat_number,
							ac.accountname AS society_name
							FROM vtiger_crmentity ce
							INNER JOIN vtiger_owner o ON o.badge_no = (
								SELECT user_name FROM vtiger_users WHERE id = ce.smcreatorid
							)
							LEFT JOIN vtiger_socblocks sb ON o.related_block = sb.socblocksid 
							LEFT JOIN vtiger_plat sf ON o.related_flat = sf.platid
							LEFT JOIN vtiger_account ac ON o.related_society = ac.accountid
							WHERE ce.crmid = ?";
					}

					$locationResult = $adb->pquery($locationQuery, $locationParams);

					if ($adb->num_rows($locationResult) > 0) {
						$recordBlock = $adb->query_result($locationResult, 0, 'block_name');
						$recordFlat = $adb->query_result($locationResult, 0, 'flat_number');
						$recordSociety = $adb->query_result($locationResult, 0, 'society_name');

						// Skip record if location doesn't match owner's location
						if ($recordBlock !== $ownerDetails['block'] || 
							$recordFlat !== $ownerDetails['society'] || 
							$recordSociety !== $ownerDetails['society_name']) {
							continue;
						}
					}
				}
				if ($module == 'PaymentDetail') {
					$record = $this->processPaymentDetailRecord($data, $id, $moduleWSID, $site_URL, $adb);
					if ($record) {
						$records[] = $record;
					}
					continue;
				}

				if($module == "HelpDesk"){
					$assignedPerson = $this->fetchUserNameById($data['smownerid']);
					$data['assigned_person'] = trim($assignedPerson);
					$createdBy = $this->fetchUserNameById($data['smcreatorid']);
					$data['created_by'] = trim($createdBy);
				}
				if($module == "Visitors"  ){
    				$assignedPerson = $this->fetchUserNameById($data['smownerid']);
    				$data['assigned_person'] = trim($assignedPerson);
    			    
    			    $ownerDetails = $this->getOwnerDetails($data['smownerid']);
                    $data['owner_block'] = $ownerDetails['block'];
                    $data['owner_flat'] = $ownerDetails['society'];
                    $data['owner_soceity'] = $ownerDetails['society_name'];
				}

				if ($module == "GatePass") {
					$domestichelpId = $request->get('domestichelpid');

					if (!empty($domestichelpId) && strpos($domestichelpId, 'x') !== false) {
						$parts = explode('x', $domestichelpId);
						$domestichelpId = $parts[1]; 
					}

					if (!empty($domestichelpId) && $data['domestichelpid'] != $domestichelpId) {
						continue;
					}
				
					// Check if the current user is an owner
					$currentUserRole = $this->getCurrentUserRole(); 
				
					if ($currentUserRole === 'Owner') {
					
			
					} else {
						if (!isset($data['gatepass_isverify']) || $data['gatepass_isverify'] !== '1') {
							continue;
						}
					}
				
					// Get creator details if not already available
					if (!isset($data['smcreatorid']) || !isset($data['createdtime'])) {
						$creatorResult = $adb->pquery(
							"SELECT smcreatorid, smownerid, createdtime FROM vtiger_crmentity WHERE crmid = ?",
							array($id)
						);
						if ($creatorResult && $adb->num_rows($creatorResult) > 0) {
							$data['smcreatorid'] = $adb->query_result($creatorResult, 0, 'smcreatorid');
							$data['createdtime'] = $adb->query_result($creatorResult, 0, 'createdtime');
						}
					}
				
					// Get owner details
					if (isset($data['smcreatorid'])) {
						$createdBy = $this->fetchUserNameById($data['smcreatorid']);
						$data['owner_name'] = trim($createdBy);
					}
				
					$ownerDetails = $this->getOwnerDetails($data['smownerid']);
					$data['owner_block'] = $ownerDetails['block'];
					$data['owner_flat'] = $ownerDetails['society'];
					$data['owner_soceity'] = $ownerDetails['society_name'];

				
					$record = array('id' => $moduleWSID . 'x' . $id);
					

					$record['doc_url'] = null; 

					$gatepassAttachmentQuery = "SELECT va.attachmentsid, va.path, va.storedname 
											   FROM vtiger_seattachmentsrel vsr 
											   INNER JOIN vtiger_attachments va ON va.attachmentsid = vsr.attachmentsid 
											   WHERE vsr.crmid = ? 
											   AND va.subject LIKE '%gatepass_attachment%'";
					
					$gatepassAttachmentResult = $adb->pquery($gatepassAttachmentQuery, array($id));
					
					if ($adb->num_rows($gatepassAttachmentResult) > 0) {
						$gatepassAttachments = array();
						while ($attachmentRow = $adb->fetch_array($gatepassAttachmentResult)) {
							$attachmentUrl = $site_URL . '/' . $attachmentRow['path'] . '/' . 
											$attachmentRow['attachmentsid'] . '_' . $attachmentRow['storedname'];
							$gatepassAttachments[] = $attachmentUrl;
						}
						if (!empty($gatepassAttachments)) {
							$record['doc_url'] = $gatepassAttachments;
						}
					}

					foreach ($data as $i => $value) {
						if (is_string($i)) {
							if (isset($headerFieldColsMap[$i])) {
								$i = $headerFieldColsMap[$i];
							}
							$record[$i] = decode_html($value);
							
							// Handle date fields
							if (in_array($i, $dateFields) && !empty($record[$i])) {
								$record[$i] = $this->formatDateToStandard($record[$i]);
							}
							// Handle reference fields
							else if (in_array($i, $referenceFields)) {
								if (!empty($value)) {
									$record[$i] = Vtiger_Functions::getCRMRecordLabel($value);
									$record[$i . '_idofreference'] = $referenceFieldsWithCode[$i] . 'x' . $value;
									$record[$i . '_Label'] = $record[$i];
								} else {
									$record[$i] = "";
									$record[$i . '_idofreference'] = "";
								}
							}
							// Handle multi-picklist fields
							else if (in_array($i, $multiPicklistFields) && !empty($record[$i])) {
								$record[$i] = str_replace('|##|', ',', $record[$i]);
							}
						}
					}
					
					$records[] = $record;
					continue;
				}

				if ($module == 'Announcements') {
					$record = array('id' => $moduleWSID . 'x' . $id);
					
					$record['doc_url'] = null; 

					// Modified query - removed subject condition since subject is empty
					$attachmentQuery = "SELECT va.attachmentsid, va.path, va.storedname, va.name, va.subject
									FROM vtiger_seattachmentsrel vsr 
									INNER JOIN vtiger_attachments va ON va.attachmentsid = vsr.attachmentsid 
									WHERE vsr.crmid = ?";
					
					$attachmentResult = $adb->pquery($attachmentQuery, array($id));
					
					if ($adb->num_rows($attachmentResult) > 0) {
						$attachments = array();
						while ($attachmentRow = $adb->fetch_array($attachmentResult)) {
							
							// Check if subject contains 'annos_file' OR if subject is empty (fallback)
							$subject = $attachmentRow['subject'];
							$fileName = $attachmentRow['name'];
							
							if (stripos($subject, 'annos_file') !== false || 
								empty($subject) || 
								stripos($fileName, 'announce') !== false) {
								
								$attachmentUrl = $site_URL . '/' . $attachmentRow['path'] . '/' . 
												$attachmentRow['attachmentsid'] . '_' . $attachmentRow['storedname'];
								$attachments[] = $attachmentUrl;
							}
						}
						if (!empty($attachments)) {
							// Return single URL (first attachment) instead of array for consistency
							$record['doc_url'] = $attachments[0];
						}
					}

					foreach ($data as $i => $value) {
						if (is_string($i)) {
							if (isset($headerFieldColsMap[$i])) {
								$i = $headerFieldColsMap[$i];
							}
							$record[$i] = decode_html($value);
							
							// Handle date fields
							if (in_array($i, $dateFields) && !empty($record[$i])) {
								$record[$i] = $this->formatDateToStandard($record[$i]);
							}
							// Handle reference fields
							else if (in_array($i, $referenceFields)) {
								if (!empty($value)) {
									$record[$i] = Vtiger_Functions::getCRMRecordLabel($value);
									$record[$i . '_idofreference'] = $referenceFieldsWithCode[$i] . 'x' . $value;
									$record[$i . '_Label'] = $record[$i];
								} else {
									$record[$i] = "";
									$record[$i . '_idofreference'] = "";
								}
							}
							// Handle multi-picklist fields
							else if (in_array($i, $multiPicklistFields) && !empty($record[$i])) {
								$record[$i] = str_replace('|##|', ',', $record[$i]);
							}
							// Handle created/modified time formatting
							else if($i == 'createdtime' || $i == 'modifiedtime'){
								$dateString = $listViewEntryModel->get($i);
								$date = DateTime::createFromFormat('d/m/Y h:i A', $dateString);
								if ($date) {
									$formattedDate = $date->format('d M Y | h:i A');
									$record[$i] = $formattedDate;
								}
							}
						}
					}
					
					$records[] = $record;
					continue;
				}

				// Query to get all attachments for the record
				$result = $adb->pquery('SELECT attachmentsid FROM vtiger_seattachmentsrel WHERE crmid = ?', array($id));
				
				$attachments = []; // Store multiple attachment URLs here
				
				if ($adb->num_rows($result) > 0) {
					for ($i = 0; $i < $adb->num_rows($result); $i++) {
						$attachmentsid = $adb->query_result($result, $i, 'attachmentsid');
						
						// Query to get attachment details for each attachmentsid
						$attachmentResult = $adb->pquery(
							'SELECT path, storedname, subject FROM vtiger_attachments WHERE attachmentsid = ?',
							array($attachmentsid)
						);

						
						if ($adb->num_rows($attachmentResult) > 0) {
							$path = $adb->query_result($attachmentResult, 0, 'path');
							$storedname = $adb->query_result($attachmentResult, 0, 'storedname');
							$subject = $adb->query_result($attachmentResult, 0, 'subject');
							
							if($module == 'Notice'){
							// Check if the subject matches "advertisement"
								if (stripos($subject, 'advertisement') !== false) {
									// Build the URL for the advertisement attachment
									$doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
									$attachments[] = $doc_url; // Add only advertisement URLs to the array
								}
							}
							if($module == 'ServiceEngineer'){
									if (stripos($subject, 'emp_imagefile') !== false) {
										$doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
										$attachments[] = $doc_url; 
									}
								}
							if($module == 'BuyAndSell'){
									if (stripos($subject, 'buysell_uploadpic') !== false) {
										$doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
										$attachments[] = $doc_url; 
									}
							}
							else{
								$doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
									$attachments[] = $doc_url; // Add only advertisement URLs to the array
							}
						}
					}
				}
				
				$recordID =  $data[$moduleIdColumn];
                $record = array('id' => $moduleWSID . 'x' . $recordID);

				if ($module == 'DomesticHelp') {
					// Get inout details for this domestic help
					$inoutQuery = "
						SELECT vi.*, vc.createdtime, vc.modifiedtime, vu.user_name as created_user_id 
						FROM vtiger_inout vi 
						INNER JOIN vtiger_crmentity vc ON vc.crmid = vi.inoutid 
						LEFT JOIN vtiger_users vu ON vu.id = vc.smcreatorid 
						WHERE vc.deleted = 0 
						AND vi.domestichelpid = ? 
						AND vi.inout_date = CURDATE()
						ORDER BY vi.inout_date DESC, vi.inout_allow_in_time DESC";
			
					$inoutResult = $adb->pquery($inoutQuery, array($id));
					$inoutDetails = array();
			
					while ($row = $adb->fetch_array($inoutResult)) {
						$inAllowInTime = $row['inout_allow_in_time'] ? 
							date('h:i A', strtotime($row['inout_allow_in_time'])) : null;
						$inAllowOutTime = $row['inout_allow_out_time'] ? 
							date('h:i A', strtotime($row['inout_allow_out_time'])) : null;
			
						$inoutRecord = array(
							'inout_id' => '95x' . $row['inoutid'],
							// 'inout_date' => $row['inout_date'],
							'inout_allow_in_time' => $inAllowInTime,
							'inout_allow_out_time' => $inAllowOutTime,
							// 'created_user_id' => $row['created_user_id'],
							// 'created_time' => $row['createdtime'],
							// 'modified_time' => $row['modifiedtime']
						);
			
						$inoutDetails[] = $inoutRecord;
					}
					$record['inout_details'] = $inoutDetails;
					
				}

                // Fetch QR code and passcode based on watertankid or visitorsid
                $passcodeResult = $adb->pquery(
                    'SELECT qrcode, passcode FROM vtiger_passcode WHERE watertankid = ? OR visitorsid = ?',
                    array($id, $id)  
                );
                
                if ($adb->num_rows($passcodeResult) > 0) {
                    $record['qrcode'] = $adb->query_result($passcodeResult, 0, 'qrcode');
                    $record['passcode'] = $adb->query_result($passcodeResult, 0, 'passcode');
                }
                // else {
                //     $record['qrcode'] = null;
                //     $record['passcode'] = null;
                // }
				foreach ($data as $i => $value) {
					if (is_string($i)) {
						if (isset($headerFieldColsMap[$i])) {
							$i = $headerFieldColsMap[$i];
						}
						$record[$i] = decode_html($value);
						if (in_array($i, $referenceFields)) {
							if (!empty($value)) {
								$record[$i] = Vtiger_Functions::getCRMRecordLabel($value);
								$record[$i . '_idofreference'] = $referenceFieldsWithCode[$i] . 'x' . $value;
								$record[$i . '_Label'] = $record[$i];
							} else {
								$record[$i] = "";
								$record[$i . '_idofreference'] = "";
							}
						} else if (in_array($i, $dateFields) && !empty($record[$i])) {
							$record[$i] =  $this->formatDateToStandard($record[$i]);
						} else if (in_array($i, $multiPicklistFields) && !empty($record[$i])) {
							$record[$i] = str_replace('|##|', ',', $record[$i]);
						} else if ($i == 'is_submitted') {
							if ($record[$i] == '1') {
								$record['report_status'] = 'Submitted';
								$record['report_url'] = $site_URL_NonHttp . "modules/Mobile/v1/DownloadPDFReport?module=PDFMaker&source_module=ServiceReports&action=IndexAjax&record=$recordID&mode=getPreviewContent&language=en_us&generate_type=attachment&igtempid=1&access_token=".$request->get('access_token')."&useruniqueid=".$request->get('useruniqueid');
							} else {
								$record['report_status'] = 'In Progress';
								$record['report_url'] = NULL;
							}
							if ($data['is_recommisionreport'] == '1') {
								$record['report_status'] = 'Closed : Recommissioning Is Pending';
							}
						} 
						else if ($i == 'watertankid' || $i == 'notesid' || $i == 'noticeid' || $i == 'domestichelpid' || $i == 'advnoticeid' || $i == 'serviceengineerid' || $i == 'paymentdetailid' || $i =='buyandsellid' || $i == 'announcementsid') {  
                        	$id = isset($data['watertankid']) ? $data['watertankid'] : 
								(isset($data['notesid']) ? $data['notesid'] : 
								(isset($data['noticeid']) ? $data['noticeid'] : 
								(isset($data['advnoticeid']) ? $data['advnoticeid'] : 
								(isset($data['domestichelpid']) ? $data['domestichelpid'] : 
								(isset($data['serviceengineerid']) ? $data['serviceengineerid'] : 
								(isset($data['paymentdetailid']) ? $data['paymentdetailid'] :
								(isset($data['buyandsellid']) ? $data['buyandsellid'] :
								(isset($data['announcementsid']) ? $data['announcementsid'] :null))))))));
								// (isset($data['gatepassid']) ? $data['gatepassid'] : 
                    
							if ($id !== null&& !empty($path) && !empty($storedname) && !empty($attachmentsid)) {
								$record['doc_url'] = $site_URL . $path . $attachmentsid . '_' . $storedname;
							}
							else {
								$record['doc_url'] = null;

							}
                    	}

						// 					else if ($i == 'watertankid' || $i == 'notesid' || $i == 'noticeid' || $i == 'domestichelpid' || $i == 'advnoticeid' ) {
						// 		$id = isset($data['watertankid']) ? $data['watertankid'] : 
						// 			  (isset($data['notesid']) ? $data['notesid'] : 
						// 			  (isset($data['noticeid']) ? $data['noticeid']:
						// 			  (isset($data['advnoticeid']) ? $data['advnoticeid'] : $data['domestichelpid']));
						// 		$record['doc_url'] = $site_URL . '' . $path . '' . $attachmentsid . '_' . $storedname;
						// 	}
						else if($i == 'createdtime' || $i == 'modifiedtime'){
							$dateString = $listViewEntryModel->get($i);
							$date = DateTime::createFromFormat('d/m/Y h:i A', $dateString);
								if ($date) {
									$formattedDate = $date->format('d M Y | h:i A');
									$record[$i] = $formattedDate;
								}
						}
						// else if (in_array($i, $dateFields) && !empty($record[$i])) {
						// 	// print_r($dateFields); exit;
						// 	$record[$i] = $this->formatDateToStandard($record[$i]);
						// }
					}
				}
				$records[] = $record;
			}
		}

		$moreRecords = false;
		if ((count($listViewEntries) + 1) > $pageLimit) {
			$moreRecords = true;
			// array_pop($records);
		}

		if (empty($records)) {
			$records = array();
		}
		$response->setResult(array(
			'records' => $records,
			// 'headers' => $fields,
			'selectedFilter' => $filterId,
			'records_per_page' => $pageLimit,
			// 'nameFields' => $nameFields,
			'moreRecords' => $moreRecords,
			'orderBy' => $orderBy,
			'sortOrder' => $sortOrder,
			'page' => $page
		));
		$response->setApiSucessMessage('Successfully Fetched Data');
		return $response;
	}

	public function transferListSearchParamsToFilterCondition($listSearchParams, $moduleModel) {
		return Vtiger_Util_Helper::transferListSearchParamsToFilterCondition($listSearchParams, $moduleModel);
	}

	function getDateFields($headerFields) {
		
		$dateFields = [];
		foreach ($headerFields as $index => $headerField) {
			if ($headerField['fieldType'] == 'date') {
				array_push($dateFields, $headerField['name']);
			}
		}
		return $dateFields;
	}
	function formatDateToStandard($dateValue) {
		if (empty($dateValue)) {
			return '';
		}
	
		$inputFormats = [
			'Y-m-d H:i:s',
			'Y-m-d',
			'd/m/Y h:i A',
			'd/m/Y',
			'Y/m/d',
			'd-m-Y',
			'Y/m/d H:i:s'
		];
	
		foreach ($inputFormats as $format) {
			$date = DateTime::createFromFormat($format, $dateValue);
			if ($date !== false) {
				return $date->format('d M Y'); 
			}
		}
	
		return $dateValue; 
	}

	function getReferenceFields($headerFields) {
		$fields = [];
		foreach ($headerFields as $index => $headerField) {
			if ($headerField['fieldType'] == 'reference') {
				$fields[$headerField['name']] = Mobile_WS_Utils::getEntityModuleWSId($headerField['referesTo'][0]);
			}
		}
		return $fields;
	}

	function getMultiPickListFields($headerFields) {
		$fields = [];
		foreach ($headerFields as $index => $headerField) {
			if ($headerField['fieldType'] == 'multipicklist') {
				array_push($fields, $headerField['name']);
			}
		}
		return $fields;
	}

	function getConfiguredStatusFields($statusFilterName, $moduleName) {
		global $adb;
		$sql = "SELECT columnname FROM vtiger_customview inner join vtiger_cvcolumnlist " .
			"on vtiger_cvcolumnlist.cvid = vtiger_customview.cvid " .
			"where vtiger_customview.viewname = ? and vtiger_customview.userid = 1 
			and vtiger_customview.entitytype = ? 
			ORDER BY vtiger_cvcolumnlist.columnindex ASC";
		$result = $adb->pquery($sql, array($statusFilterName, $moduleName));
		$columns = [];
		while ($row = $adb->fetch_array($result)) {
			$columnname = $row['columnname'];
			$columnname = explode(':', $columnname);
			array_push($columns, $columnname[2]);
		}
		return $columns;
	}

	function processSearchRecordLabelForCalendar(Mobile_API_Request $request, $pagingModel = false) {
		$current_user = $this->getActiveUser();

		// Fetch both Calendar (Todo) and Event information
		$moreMetaFields = array('date_start', 'time_start', 'activitytype', 'location');
		$eventsRecords = $this->fetchRecordLabelsForModule('Events', $current_user, $moreMetaFields, false, $pagingModel);
		$calendarRecords = $this->fetchRecordLabelsForModule('Calendar', $current_user, $moreMetaFields, false, $pagingModel);

		// Merge the Calendar & Events information
		$records = array_merge($eventsRecords, $calendarRecords);

		$modifiedRecords = array();
		foreach ($records as $record) {
			$modifiedRecord = array();
			$modifiedRecord['id'] = $record['id'];
			unset($record['id']);
			$modifiedRecord['eventstartdate'] = $record['date_start'];
			unset($record['date_start']);
			$modifiedRecord['eventstarttime'] = $record['time_start'];
			unset($record['time_start']);
			$modifiedRecord['eventtype'] = $record['activitytype'];
			unset($record['activitytype']);
			$modifiedRecord['eventlocation'] = $record['location'];
			unset($record['location']);

			$modifiedRecord['label'] = implode(' ', array_values($record));

			$modifiedRecords[] = $modifiedRecord;
		}

		$response = new Mobile_API_Response();
		$response->setResult(array('records' => $modifiedRecords, 'module' => 'Calendar'));

		return $response;
	}

	function fetchRecordLabelsForModule($module, $user, $morefields = array(), $filterOrAlertInstance = false, $pagingModel = false) {
		if ($this->isCalendarModule($module)) {
			$fieldnames = Mobile_WS_Utils::getEntityFieldnames('Calendar');
		} else {
			$fieldnames = Mobile_WS_Utils::getEntityFieldnames($module);
		}

		if (!empty($morefields)) {
			foreach ($morefields as $fieldname) $fieldnames[] = $fieldname;
		}

		if ($filterOrAlertInstance === false) {
			$filterOrAlertInstance = Mobile_WS_SearchFilterModel::modelWithCriterias($module);
			$filterOrAlertInstance->setUser($user);
		}

		return $this->queryToSelectFilteredRecords($module, $fieldnames, $filterOrAlertInstance, $pagingModel);
	}

	function queryToSelectFilteredRecords($module, $fieldnames, $filterOrAlertInstance, $pagingModel) {

		if ($filterOrAlertInstance instanceof Mobile_WS_SearchFilterModel) {
			return $filterOrAlertInstance->execute($fieldnames, $pagingModel);
		}

		global $adb;

		$moduleWSId = Mobile_WS_Utils::getEntityModuleWSId($module);
		$columnByFieldNames = Mobile_WS_Utils::getModuleColumnTableByFieldNames($module, $fieldnames);

		// Build select clause similar to Webservice query
		$selectColumnClause = "CONCAT('{$moduleWSId}','x',vtiger_crmentity.crmid) as id,";
		foreach ($columnByFieldNames as $fieldname => $fieldinfo) {
			$selectColumnClause .= sprintf("%s.%s as %s,", $fieldinfo['table'], $fieldinfo['column'], $fieldname);
		}
		$selectColumnClause = rtrim($selectColumnClause, ',');

		$query = $filterOrAlertInstance->query();
		$query = preg_replace("/SELECT.*FROM(.*)/i", "SELECT $selectColumnClause FROM $1", $query);

		if ($pagingModel !== false) {
			$query .= sprintf(" LIMIT %s, %s", $pagingModel->currentCount(), $pagingModel->limit());
		}

		$prequeryResult = $adb->pquery($query, $filterOrAlertInstance->queryParameters());
		return new SqlResultIterator($adb, $prequeryResult);
	}
	protected function getCurrentUserRole() {
		global $current_user, $adb;
	
		$userId = $current_user->id;
		$result = $adb->pquery("SELECT roleid FROM vtiger_user2role WHERE userid = ?", array($userId));
		if ($adb->num_rows($result) > 0) {
			$roleId = $adb->query_result($result, 0, 'roleid');
			// Assuming the role name can be derived from the role ID
			$roleResult = $adb->pquery("SELECT rolename FROM vtiger_role WHERE roleid = ?", array($roleId));
			if ($adb->num_rows($roleResult) > 0) {
				return $adb->query_result($roleResult, 0, 'rolename');
			}
		}
		return null;
	}

	private function processPaymentDetailRecord($data, $id, $moduleWSID, $site_URL, $adb) {
		$record = array('id' => $moduleWSID . 'x' . $id);
		
		$record['payfor_month'] = $data['payfor_month'];
		$record['payee_name'] = $data['payee_name'];
		$record['payment_amount'] = $data['payment_amount'];
		$record['payment_status'] = $data['payment_status'];
		$record['transactionid'] = $data['transactionid'];
		
		// Get related location details
		$relatedQuery = "SELECT 
			sb.blockname as block_name,
			sf.platname as flat_number,
			ac.accountname as society_name
			FROM vtiger_paymentdetail pd
			LEFT JOIN vtiger_socblocks sb ON pd.related_block = sb.socblocksid 
			LEFT JOIN vtiger_plat sf ON pd.related_plat = sf.platid
			LEFT JOIN vtiger_account ac ON pd.related_soceity = ac.accountid
			WHERE pd.paymentdetailid = ?";
			
		$relatedResult = $adb->pquery($relatedQuery, array($id));
		
		if ($relatedResult && $adb->num_rows($relatedResult) > 0) {
			$record['related_soceity'] = $adb->query_result($relatedResult, 0, 'society_name');
			$record['related_block'] = $adb->query_result($relatedResult, 0, 'block_name');
			$record['related_plat'] = $adb->query_result($relatedResult, 0, 'flat_number');
		}
		
		// Format dates
		if (isset($data['createdtime'])) {
			$createdDateTime = new DateTime($data['createdtime']);
			$record['createdtime'] = $createdDateTime->format('d M Y | h:i A');
		}
		if (isset($data['modifiedtime'])) {
			$modifiedDateTime = new DateTime($data['modifiedtime']);
			$record['modifiedtime'] = $modifiedDateTime->format('d M Y | h:i A');
		}
		
		$record['paymentdetailid'] = $id;

		$attachmentResult = $adb->pquery(
			'SELECT attachmentsid FROM vtiger_seattachmentsrel WHERE crmid = ?', 
			array($id)
		);
		
		if ($adb->num_rows($attachmentResult) > 0) {
			$attachments = array();
			
			for ($i = 0; $i < $adb->num_rows($attachmentResult); $i++) {
				$attachmentsid = $adb->query_result($attachmentResult, $i, 'attachmentsid');
				
				$attachmentDetailsResult = $adb->pquery(
					'SELECT path, storedname, subject FROM vtiger_attachments WHERE attachmentsid = ?',
					array($attachmentsid)
				);
				
				if ($adb->num_rows($attachmentDetailsResult) > 0) {
					$path = $adb->query_result($attachmentDetailsResult, 0, 'path');
					$storedname = $adb->query_result($attachmentDetailsResult, 0, 'storedname');
					$subject = $adb->query_result($attachmentDetailsResult, 0, 'subject');
					
					if (stripos($subject, 'pay_uploadpic') !== false) {
						$doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
						$attachments[] = $doc_url;
					}
				}
			}
			
			$record['doc_url'] = !empty($attachments) ? $attachments : null;
		}
		
		return $record;
	}
	
	
}