<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
include_once 'include/Webservices/Retrieve.php';
include_once dirname(__FILE__) . '/../FetchRecord.php';
include_once 'include/Webservices/DescribeObject.php';
include_once('include/utils/GeneralUtils.php');
include_once('include/utils/GeneralConfigUtils.php');
class Mobile_WS_GetRecordDetail extends Mobile_WS_FetchRecord {

	private $_cachedDescribeInfo = false;
	private $_cachedDescribeFieldInfo = false;

	protected function cacheDescribeInfo($describeInfo) {
		$this->_cachedDescribeInfo = $describeInfo;
		$this->_cachedDescribeFieldInfo = array();
		if (!empty($describeInfo['fields'])) {
			foreach ($describeInfo['fields'] as $describeFieldInfo) {
				$this->_cachedDescribeFieldInfo[$describeFieldInfo['name']] = $describeFieldInfo;
			}
		}
	}

	protected function cachedDescribeInfo() {
		return $this->_cachedDescribeInfo;
	}

	protected function cachedDescribeFieldInfo($fieldname) {
		if ($this->_cachedDescribeFieldInfo !== false) {
			if (isset($this->_cachedDescribeFieldInfo[$fieldname])) {
				return $this->_cachedDescribeFieldInfo[$fieldname];
			}
		}
		return false;
	}

	protected function cachedEntityFieldnames($module) {
		$describeInfo = $this->cachedDescribeInfo();
		$labelFields = $describeInfo['labelFields'];
		switch ($module) {
			case 'HelpDesk':
				$labelFields = 'ticket_title';
				break;
			case 'Documents':
				$labelFields = 'notes_title';
				break;
		}
		return explode(',', $labelFields);
	}

	protected function isTemplateRecordRequest(Mobile_API_Request $request) {
		$recordid = $request->get('record');
		return (preg_match("/([0-9]+)x0/", $recordid));
	}

	protected function processRetrieve(Mobile_API_Request $request) {
		$recordid = $request->get('record');

		// Create a template record for use 
		if ($this->isTemplateRecordRequest($request)) {
			$current_user = $this->getActiveUser();

			$module = $this->detectModuleName($recordid);
			$describeInfo = vtws_describe($module, $current_user);
			Mobile_WS_Utils::fixDescribeFieldInfo($module, $describeInfo);

			$this->cacheDescribeInfo($describeInfo);

			$templateRecord = array();
			foreach ($describeInfo['fields'] as $describeField) {
				$templateFieldValue = '';
				if (isset($describeField['type']) && isset($describeField['type']['defaultValue'])) {
					$templateFieldValue = $describeField['type']['defaultValue'];
				} else if (isset($describeField['default'])) {
					$templateFieldValue = $describeField['default'];
				}
				$templateRecord[$describeField['name']] = $templateFieldValue;
			}
			if (isset($templateRecord['assigned_user_id'])) {
				$templateRecord['assigned_user_id'] = sprintf("%sx%s", Mobile_WS_Utils::getEntityModuleWSId('Users'), $current_user->id);
			}
			// Reset the record id
			$templateRecord['id'] = $recordid;

			return $templateRecord;
		}

		// Or else delgate the action to parent
		return parent::processRetrieve($request);
	}

	function process(Mobile_API_Request $request) {
		global $isControlFromMobileApi, $adb;
		$isControlFromMobileApi = true;
		$module = $request->get('module');
		if ($module === 'HelpDesk' || $module === 'Notice') {
			$userUniqueId = $request->get('useruniqueid'); // Get user ID
			$record = $request->get('record'); 
			
			// Ensure $record is a string and split it correctly
			$recordIdArray = explode("x", $record); 
		
				$recordId = $recordIdArray[1]; // Extract actual record ID
				
		
				// Insert the record_id and useruniqueid into record_views table
				$insertQuery = "INSERT INTO record_views (record_id, userid) VALUES (?, ?)";
				$adb->pquery($insertQuery, array($recordId, $userUniqueId));
			
		}
		
		if ($module == 'ServiceReports' || $module == 'RecommissioningReports') {
			vglobal('IGMODULE', $module);
			vglobal('VIEWABLEFIELDSLINE', $this->geAllowedFieldsInLineItem($module, 'Shortages Or Damages'));
		}
		if ($module == 'ServiceOrders' || $module == 'SalesOrder' || $module == 'FailedParts' || $module == 'ReturnSaleOrders') {
			vglobal('IGMODULE', $module);
			vglobal('VIEWABLEFIELDSLINE', $this->geAllowedFieldsInLineItem($module, 'Item Details'));
		}
		$response = parent::process($request);
		return $this->processWithGrouping($request, $response);
	}

	protected function processWithGrouping(Mobile_API_Request $request, $response) {
		$isTemplateRecord = $this->isTemplateRecordRequest($request);
		$result = $response->getResult();
		$resultRecord = $result['record'];
		$module = $this->detectModuleName($resultRecord['id']);
	

		// if ($module == 'HelpDesk') {
		// 	$modifiedRecord = $this->transformRecordWithOutGrouping($resultRecord, $module, $isTemplateRecord);
		// } else 
		if ($module == 'ServiceReports' || $module == 'RecommissioningReports') {
			$modifiedRecord = $this->transformRecordWithOutGroupingServiceReport($resultRecord, $module, $isTemplateRecord);
		} else {
			$modifiedRecord = $this->transformRecordWithOutGroupingNonDependent($resultRecord, $module, $isTemplateRecord, $resultRecord['id']);
		}
		$modifiedRecord['CurrentRecordId'] = $resultRecord['id'];
		if ($module == 'HelpDesk') {
			$recordId = explode("x", $resultRecord['id']);
			// $dataArray = IGalreadyReportGenerated($recordId[1]);
			// if ($dataArray['reportedGenerated'] == true) {
			// 	$generatedRepoId = $dataArray['generatedServiceRepId'];
			// 	$generatedRepoId = explode("x", $generatedRepoId);
			// 	$generatedRepoId = $generatedRepoId[1];
			$dataTableVal = getSingleColumnValue(array(
				'table' => 'vtiger_inventorychargesrel',
				'columnId' => 'recordid',
				'idValue' => $recordId[1],
				'expectedColValue' => 'charges'
			));

			$dataTableValTaxInfo = getSingleColumnValue(array(
				'table' => 'vtiger_inventoryproductrel',
				'columnId' => 'id',
				'idValue' => $recordId[1],
				'expectedColValue' => 'tax1'
			));

			// 	$dataArrayRR = [];
			// 	if ($dataArray['is_recommisionreport'] == '1') {
			// 		$dataArrayRR = IGalreadyRecomisioningReportGenerated($recordId[1]);
			// 	}
			// 	$response->setResult(array(
			// 		'record' => $modifiedRecord, 'isServiceReportGenerated' => true,
			// 		'generatedServiceRepId' => $dataArray['generatedServiceRepId'],
			// 		'is_submitted' => $dataTableVal[0]['is_submitted'],
			// 		'is_recommisionreport' => $dataArray['is_recommisionreport'],
			// 		'generatedRRRepId' => $dataArrayRR['generatedRRRepId']
			// 	));
			// } else {
			$charges = json_decode(decode_html($dataTableVal[0]['charges']));
			$inArrayFormat = [];
			foreach ($charges as $charge) {
				array_push($inArrayFormat, $charge);
			}
			$modifiedRecord['charges'] = $inArrayFormat;
			$modifiedRecord['tax1'] = $dataTableValTaxInfo[0]['tax1'];
			$response->setResult(array(
				'record' => $modifiedRecord,
			));
			// }
		} else if ($module == 'ServiceReports' || $module == 'RecommissioningReports') {
			$recordId = explode("x", $modifiedRecord['id_ticket_id']);
			$dataArray = IGalreadyServiceOrderGenerated($recordId[1]);

			$dataArr = getSingleColumnValue(array(
				'table' => 'vtiger_troubletickets',
				'columnId' => 'ticketid',
				'idValue' => $recordId[1],
				'expectedColValue' => 'external_app_num'
			));
			$modifiedRecord['external_app_num'] = $dataArr[0]['external_app_num'];
//          if ($module == 'Notice') {
//     // Special handling for createdtime and modifiedtime
//     $dateFields = ['createdtime', 'modifiedtime'];

//     foreach ($dateFields as $dateField) {
//         if (isset($resultRecord[$dateField])) {
//             $dateString = $resultRecord[$dateField];

//             // Try multiple date formats to ensure compatibility
//             $formats = [
//                 'd/m/Y h:i A',  // Original format
//                 'Y-m-d H:i:s',  // MySQL datetime format
//                 'Y-m-d h:i A',  // Another possible format
//                 'd-m-Y H:i:s',  // Common European format
//                 'm/d/Y h:i A'   // US format with AM/PM
//             ];

//             $formattedDate = null;
//             foreach ($formats as $format) {
//                 $date = DateTime::createFromFormat($format, $dateString);
//                 if ($date) {
//                     $formattedDate = $date->format('d M Y h:i A'); // Desired output format
//                     break;
//                 }
//             }

//             // Update the record with the formatted date or fallback to the original string
//             $resultRecord[$dateField] = $formattedDate ?: $dateString;
//         }
//     }

//     // After formatting, assign it back to the modifiedRecord
//     $modifiedRecord = array_merge($resultRecord, $modifiedRecord);
// }

                    // If no format matches, use the original date string
			if ($dataArray['orderGenerated'] == true) {
				$response->setResult(array(
					'record' => $modifiedRecord, 'orderGenerated' => true,
					'generatedServiceOrderId' => $dataArray['generatedServiceOrderId']
				));
			} else {
				$response->setResult(array('record' => $modifiedRecord, 'orderGenerated' => false));
			}
		} else if ($module == 'FailedParts') {
			//add values from service request into failed parts details api purvesh
			$recordId = explode("x", $resultRecord['id']);
			$dataArray = GetPOFields($recordId[1]);
			$Date = explode(" ", $dataArray['createdtime']);
			$pono = str_replace(' ', '', $dataArray['external_app_num']);

			$modifiedRecord['po'] = $pono;
			$modifiedRecord['podate'] = $Date[0];
			$response->setResult(array('record' => $modifiedRecord));
		} else {
			$response->setResult(array('record' => $modifiedRecord));
		}
		$response->setApiSucessMessage('Successfully Fetched Data');
		return $response;
	}
// Function to check if a passcode already exists for a domestichelpid
protected function getExistingPasscode($domesticHelpId) {
    global $adb;

    $query = "SELECT passcode, qrcode, created_at FROM vtiger_passcode WHERE domestichelpid = ?";
    $result = $adb->pquery($query, [$domesticHelpId]);

    if ($adb->num_rows($result) > 0) {
        return [
            'passcode' => $adb->query_result($result, 0, 'passcode'),
            'qrcode' => $adb->query_result($result, 0, 'qrcode'),
            'created_at' => $adb->query_result($result, 0, 'created_at')
        ];
    }
    return false;
}

// Function to insert a new passcode
protected function insertPasscode($data) {
    global $adb;

    $sql = "INSERT INTO vtiger_passcode (passcode, domestichelpid, created_at, expires_at) VALUES (?, ?, ?, ?)";
    $adb->pquery($sql, [
        $data['passcode'], 
        $data['domestichelpid'], 
        $data['created_at'], 
        $data['expires_at']
    ]);
}
	protected function transformRecordWithOutGrouping($resultRecord, $module, $isTemplateRecord = false) {
		global $site_URL_NonHttp;
		$current_user = $this->getActiveUser();
		$moduleFieldGroups = Mobile_WS_Utils::gatherModuleFieldGroupInfo($module);
		$fields = array();
		$tiketType = $resultRecord['ticket_type'];
		$purposeValue = $resultRecord['purpose'];
		$dependecyFieldList = getFieldsOfCategoryGeneralised($tiketType, $purposeValue);
		foreach ($moduleFieldGroups as $blocklabel => $fieldgroups) {
			foreach ($fieldgroups as $fieldname => $fieldinfo) {
				if (isset($resultRecord[$fieldname]) && in_array($fieldname, $dependecyFieldList)) {
					$field = array(
						'name'  => $fieldname,
						'value' => $resultRecord[$fieldname],
						'label' => $fieldinfo['label'],
						'uitype' => $fieldinfo['uitype']
					);
					if ($isTemplateRecord) {
						$describeFieldInfo = $this->cachedDescribeFieldInfo($fieldname);
						if ($describeFieldInfo) {
							foreach ($describeFieldInfo as $k => $v) {
								if (isset($field[$k])) continue;
								$field[$k] = $v;
							}
						}
					}
					if ($field['uitype'] == '53') {
						$field['type']['defaultValue'] = array('value' => "19x{$current_user->id}", 'label' => $current_user->column_fields['last_name']);
					} else if ($field['uitype'] == "5") {
						$field['value'] = Vtiger_Date_UIType::getDisplayDateValue($field['value']);
					} else if ($field['uitype'] == "33") {
						$field['value'] = str_replace('|##|', ',', $field['value']);
					} else if ($field['uitype'] == '117') {
						$field['type']['defaultValue'] = $field['value'];
					} else if ($field['name'] == 'terms_conditions' && in_array($module, array('Quotes', 'Invoice', 'SalesOrder', 'PurchaseOrder'))) {
						$field['type']['defaultValue'] = $field['value'];
					} else if ($field['name'] == 'visibility' && in_array($module, array('Calendar', 'Events'))) {
						$field['type']['defaultValue'] = $field['value'];
					} else if ($field['type']['name'] != 'reference') {
						$field['type']['defaultValue'] = $field['default'];
					}
					if ($field['uitype'] == '10' || $field['uitype'] == '52' || $field['uitype'] == '53') {
						$fields[$field['name']] = $field['value']['label'];
						$fields[$field['name'] . '_id'] = $field['value']['value'];
					} else {
						$fields[$field['name']] = $field['value'];
					}
					if ($field['uitype'] == '69') {
						// die("hdhd");
						$recordId = explode('x', $resultRecord['id']);
						$recordId = $recordId[1];
						$attachments = [];
						$imageDetails = getImageDetailsInUtils($recordId. $module);
					
						foreach ($imageDetails as $imageDetail) {
				// 			print_r($imageDetail);  
							$attachment = [];
							$attachment['urlpath'] = $site_URL_NonHttp . $imageDetail['url'];
							$attachment['loadimage'] = '';
							$attachment['name'] = $imageDetail['name'];
							$attachment['attachmentsid'] = $imageDetail['id'];  
							array_push($attachments, $attachment);
						}
						
						$fields[$field['name']] = $attachments;
						print_r($attachments);exit;
					}
				}
			}
		}
		return $fields;
	}

	protected function transformRecordWithOutGroupingServiceReport($resultRecord, $module, $isTemplateRecord = false) {
		global $site_URL_NonHttp;
		$current_user = $this->getActiveUser();
		$moduleFieldGroups = Mobile_WS_Utils::gatherModuleFieldGroupInfo($module);
		$fields = array();
		$tiketType = $resultRecord['sr_ticket_type'];
		$purposeValue = $resultRecord['tck_det_purpose'];
		$dependecyFieldList = getFieldsOfCategoryGeneralisedServiceReport($tiketType, $purposeValue);
		foreach ($moduleFieldGroups as $blocklabel => $fieldgroups) {
			foreach ($fieldgroups as $fieldname => $fieldinfo) {
				if (isset($resultRecord[$fieldname]) && in_array($fieldname, $dependecyFieldList)) {
					$field = array(
						'name'  => $fieldname,
						'value' => $resultRecord[$fieldname],
						'label' => $fieldinfo['label'],
						'uitype' => $fieldinfo['uitype']
					);
					if ($field['uitype'] == '53') {
						$field['type']['defaultValue'] = array('value' => "19x{$current_user->id}", 'label' => $current_user->column_fields['last_name']);
					} else if ($field['uitype'] == "5") {
						$field['value'] = Vtiger_Date_UIType::getDisplayDateValue($field['value']);
					} else if ($field['uitype'] == "33") {
						$field['value'] = str_replace('|##|', ',', $field['value']);
					} else if ($field['uitype'] == '117') {
						$field['type']['defaultValue'] = $field['value'];
					} else if ($field['name'] == 'terms_conditions' && in_array($module, array('Quotes', 'Invoice', 'SalesOrder', 'PurchaseOrder'))) {
						$field['type']['defaultValue'] = $field['value'];
					} else if ($field['name'] == 'visibility' && in_array($module, array('Calendar', 'Events'))) {
						$field['type']['defaultValue'] = $field['value'];
					} else if ($field['type']['name'] != 'reference') {
						$field['type']['defaultValue'] = $field['default'];
					}
					if ($field['uitype'] == '10' || $field['uitype'] == '52' || $field['uitype'] == '53') {
						$fields[$field['name']] = $field['value']['value'];
						$fields[$field['name'] . '_Label'] = $field['value']['label'];
						$fields['id_' . $field['name']] = $field['value']['value'];
					} else {
						$fields[$field['name']] = $field['value'];
					}
					if ($field['uitype'] == '69') {
						die("dd");
						$recordId = explode('x', $resultRecord['id']);
						$recordId = $recordId[1];
						$attachments = [];
						$imageDetails = getImageDetailsInUtilsServiceReports($recordId, $field['name']);
						// print_r($imageDetails);die();

						foreach ($imageDetails as $imageDetail) {
				// 			print_r($imageDetail);  // Debug: Check if attachmentsid is present
							$attachment = [];
							$attachment['urlpath'] = $site_URL_NonHttp . $imageDetail['url'];	
							$attachment['loadimage'] = '';
							$attachment['name'] = $imageDetail['name'];
							$attachment['attachmentsid'] = $imageDetail['id'];
							// print_r($attachment);die();  // Add attachment ID here
							array_push($attachments, $attachment);
						}
						
						$fields[$field['name']] = $attachments;
					}
				}
			}
		}

		if (isset($resultRecord['LineItems'])) {
			$fields['LineItems'] = $resultRecord['LineItems'];
		}
		if (isset($resultRecord['LineItemsAnother'])) {
			$fields['LineItemsAnother'] = $resultRecord['LineItemsAnother'];
		}
		if ($tiketType == 'PRE-DELIVERY' || $tiketType == 'ERECTION AND COMMISSIONING') {
			$IgRecord = $resultRecord['id'];
			$recordId = explode("x", $IgRecord);
			$recordId = $recordId[1];
			vglobal('VIEWABLEFIELDSLINE', $this->geAllowedFieldsInLineItem($module, 'Major Aggregates Sl.No.'));
			$fields['LineItemsMASN'] = IGgetAllLineItemsOtherForParent($recordId);
		}
		if ($module == 'RecommissioningReports') {
			$fields['is_recommisionreport'] = '1';
		}
		return $fields;
	}

	protected function transformRecordWithOutGroupingNonDependent($resultRecord, $module, $isTemplateRecord = false, $IgRecord) {
	 
		global $site_URL_NonHttp,$adb;
		$current_user = $this->getActiveUser();
		$moduleFieldGroups = Mobile_WS_Utils::gatherModuleFieldGroupInfo($module);
		$fields = array();
        $serverTimezone = new DateTimeZone('UTC'); // Assuming server timezone is UTC
        $targetTimezone = new DateTimeZone('Asia/Kolkata'); // Change to your desired timezone
    
        // List of date fields to format
        $dateFields = ['createdtime', 'modifiedtime'];
    
        foreach ($dateFields as $dateField) {
            if (isset($resultRecord[$dateField])) {
                $dateString = $resultRecord[$dateField];
    
                // Parse the date using the server timezone
                $dateObj = DateTime::createFromFormat('Y-m-d H:i:s', $dateString, $serverTimezone);
                if ($dateObj) {
					// Subtract 6 hours
					$dateObj->sub(new DateInterval('PT6H'));
				
					// Convert to the target timezone
					$dateObj->setTimezone($targetTimezone);
				
					// Format the date
					$resultRecord[$dateField] = $dateObj->format('d M Y | h:i A');
				}
            }
        }

		if ($module === 'ServiceEngineer') {
			$recordId = explode('x', $resultRecord['id']);
			$fields['serviceengineer_id'] = $recordId[1];
		}
		
		foreach ($moduleFieldGroups as $blocklabel => $fieldgroups) {
			foreach ($fieldgroups as $fieldname => $fieldinfo) {
				if (isset($resultRecord[$fieldname])) {
					$field = array(
						'name'  => $fieldname,
						'value' => $resultRecord[$fieldname],
						'label' => $fieldinfo['label'],
						'uitype' => $fieldinfo['uitype']
					);

					if ($isTemplateRecord) {
						$describeFieldInfo = $this->cachedDescribeFieldInfo($fieldname);
						if ($describeFieldInfo) {
							foreach ($describeFieldInfo as $k => $v) {
								if (isset($field[$k])) continue;
								$field[$k] = $v;
							}
						}
					}
					if ($field['uitype'] == '53') {
						$field['type']['defaultValue'] = array('value' => "19x{$current_user->id}", 'label' => $current_user->column_fields['last_name']);
					} else if ($field['uitype'] == "5") {
						$field['value'] = Vtiger_Date_UIType::getDisplayDateValue($field['value']);
					} else if ($field['uitype'] == "33") {
						$field['value'] = str_replace('|##|', ',', $field['value']);
					} else if ($field['uitype'] == '117') {
						$field['type']['defaultValue'] = $field['value'];
					} else if ($field['name'] == 'terms_conditions' && in_array($module, array('Quotes', 'Invoice', 'SalesOrder', 'PurchaseOrder'))) {
						$field['type']['defaultValue'] = $field['value'];
					} else if ($field['name'] == 'visibility' && in_array($module, array('Calendar', 'Events'))) {
						$field['type']['defaultValue'] = $field['value'];
					} else if ($field['type']['name'] != 'reference') {
						$field['type']['defaultValue'] = $field['default'];
					}
					 if ($module === 'Visitors' && $field['name'] === 'assigned_user_id') {
                        if ($field['uitype'] == '10' || $field['uitype'] == '52' || $field['uitype'] == '53') {
                            $fields[$field['name'] . 'Label'] = $field['value']['label'];
                            // Remove '19x' prefix for assigned_user_id
                            $userId = explode('x', $field['value']['value']);
                            $fields[$field['name']] = $userId[1];
                        }
                    } else {
    					if ($field['uitype'] == '10' || $field['uitype'] == '52' || $field['uitype'] == '53') {
    						$fields[$field['name'] . 'Label'] = $field['value']['label'];
    						$fields[$field['name']] = $field['value']['value'];
    					} else {
    						$fields[$field['name']] = $field['value'];
    					}
					}
					if ($field['uitype'] == '69') {
						$recordId = explode('x', $resultRecord['id']);
						$recordId = $recordId[1];
						$attachments = [];
						// if ($module == 'HelpDesk' && ($fieldname == 'tic_uploadimage' || $fieldname == 'tic_voicerecord')) {
						// 	// Special handling for HelpDesk module's file fields
						// 	$imageDetails = getImageDetailsInUtils($recordId, $module, $fieldname);
							
						// 	foreach ($imageDetails as $fileDetail) {
						// 		$attachment = [];
						// 		$attachment['urlpath'] = $site_URL_NonHttp . $fileDetail['url'];
						// 		$attachment['loadimage'] = '';
						// 		$attachment['name'] = $fileDetail['name'];
						// 		$attachment['attachmentsid'] = $fileDetail['id'];
								
						// 		// Add file type information
						// 		$fileExtension = strtolower(pathinfo($fileDetail['name'], PATHINFO_EXTENSION));
						// 		if ($fieldname == 'tic_voicerecord' && in_array($fileExtension, ['aac', 'mp3', 'wav'])) {
						// 			$attachment['type'] = 'audio';
						// 		} elseif ($fieldname == 'tic_uploadimage' && in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif'])) {
						// 			$attachment['type'] = 'image';
						// 		} else {
						// 			$attachment['type'] = 'other';
						// 		}
								
						// 		array_push($attachments, $attachment);
						// 	}
						if ($module == 'HelpDesk')
						{
						$imageDetails = getImageDetailsInUtilsHelpDesk($recordId, $field['name']);
						}
						elseif ($module == 'WaterTank')
						{
						$imageDetails = getImageDetailsInUtilsWaterTank($recordId, $field['name']);
						}
						elseif ($module == 'Notice')
						{
						$imageDetails = getImageDetailsInUtilsNotice($recordId, $field['name']);
						}
						elseif ($module == 'Announcements')
						{
						$imageDetails = getImageDetailsInUtilsAnnouncement($recordId, $field['name']);
						}
						elseif ($module == 'ServiceEngineer')
						{
						$imageDetails = getImageDetailsInUtilsEmployee($recordId, $field['name']);
						}
						elseif ($module == 'DomesticHelp') {
                            // Fetch image details for DomesticHelp
                            $imageDetails = getImageDetailsInUtilsDomesticHelp($recordId, $field['name']);
                            
                            // Extract DomesticHelp ID from the record ID
                           if (strpos($recordId, 'x') !== false) {
                                    $recordIdParts = explode("x", $recordId);
                                    $domesticHelpId = isset($recordIdParts[1]) ? $recordIdParts[1] : null;
                                } else {
                                    // If no 'x', assume the record ID itself is the domesticHelpId
                                    $domesticHelpId = $recordId;
                                }
                            // Validate input
                            if (empty($domesticHelpId)) {
                                throw new Exception('Domestic Help ID is required');
                            }
                        
                            // Check if a passcode already exists for the DomesticHelp ID
                            $existingPasscode = $this->getExistingPasscode($domesticHelpId);
                            if ($existingPasscode) {
                                $responseObject = $existingPasscode;
                            } else {
                                // Generate a new 6-digit passcode
                                $passcode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
                        
                                // Prepare data for insertion
                                $data = [
                                    'passcode' => $passcode,
                                    'domestichelpid' => $domesticHelpId,
                                    'created_at' => date('Y-m-d H:i:s'),
                                    'expires_at' => null, // Add expiration logic if needed
                                ];
                        
                                // Insert the new passcode
                                try {
                                    $this->insertPasscode($data);
                                } catch (Exception $e) {
                                    throw new Exception('Failed to insert passcode: ' . $e->getMessage());
                                }
                        
                                // Prepare the response object
                                $responseObject = [
                                    'passcode' => $passcode,
                                    'created_at' => $data['created_at'],
                                ];
                            }
                        
                            // Add passcode details to the result record
                            $resultRecord['passcode_details'] = $responseObject;
                        
                            // Continue processing
                            $fields['passcode_details'] = $responseObject;
                        }

						else
						{
						$imageDetails = getImageDetailsInUtils($recordId, $module);
						}
						foreach ($imageDetails as $imageDetail) {
				// 			print_r($imageDetail);  // Debug: Check if attachmentsid is present
							$attachment = [];
							$attachment['urlpath'] = $site_URL_NonHttp . $imageDetail['url'];
							$attachment['loadimage'] = '';
							$attachment['name'] = $imageDetail['name'];
							$attachment['attachmentsid'] = $imageDetail['id'];  // Add attachment ID here
							array_push($attachments, $attachment);
						}
						
						$fields[$field['name']] = $attachments;
					} else if ($field['uitype'] == '72') {
						$fields[$field['name']] = CurrencyField::convertToUserFormat($field['value'], null, true);
					}
					else if ($field['uitype'] == '5') {
                        $dateString = $resultRecord[$fieldname];
                        $dateObj = DateTime::createFromFormat('Y-m-d', $dateString, $serverTimezone);
                        if ($dateObj) {
                            $dateObj->setTimezone($targetTimezone);
                            $fields[$field['name']] = $dateObj->format('d M Y');
                        }
                    }
				}
			}
		}
  
		if (in_array($module, array('WaterTank', 'DomesticHelp', 'Visitors'))) {
			$recordId = explode('x', $resultRecord['id']);
			$recordId = $recordId[1];
		
			// Get selected_date from the request, default to today's date
			$selectedDate = isset($_REQUEST['selected_date']) ? $_REQUEST['selected_date'] : date('Y-m-d');
		
			// Base query structure
			$query = "SELECT 
				vi.*,
				vc.createdtime,
				vc.modifiedtime,
				vu.user_name as created_user_id
			FROM vtiger_inout vi
			INNER JOIN vtiger_crmentity vc ON vc.crmid = vi.inoutid
			LEFT JOIN vtiger_users vu ON vu.id = vc.smcreatorid
			WHERE vc.deleted = 0 AND vi.inout_date = ?";
		
			// Add module-specific conditions
			if ($module === 'WaterTank') {
				$query .= " AND vi.watertankid = ?";
			} elseif ($module === 'DomesticHelp') {
				$query .= " AND vi.domestichelpid = ?";
		
				// Join with domestichelp table to get additional info
				$query = str_replace(
					"FROM vtiger_inout vi",
					"FROM vtiger_inout vi 
					LEFT JOIN vtiger_domestichelp vd ON vd.domestichelpid = vi.domestichelpid",
					$query
				);
		
				// Add domestichelp specific fields
				$query = str_replace(
					"SELECT vi.*",
					"SELECT vi.*, 
					vd.domhelp_type,
					vd.domhelp_name,
					vd.domhelp_timeslot,
					vd.domhelp_approval_status",
					$query
				);
			} elseif ($module === 'Visitors') {
				$query .= " AND vi.visitorsid = ?";
		
				// Join with visitors table to get additional info
				$query = str_replace(
					"FROM vtiger_inout vi",
					"FROM vtiger_inout vi 
					LEFT JOIN vtiger_visitors vv ON vv.visitorsid = vi.visitorsid",
					$query
				);
		
				// Add visitors specific fields
				$query = str_replace(
					"SELECT vi.*",
					"SELECT vi.*, 
					vv.visitor_name,
					vv.visitor_purpose,
					vv.visitor_checkin_time,
					vv.visitor_checkout_time",
					$query
				);
			}
		
			$query .= " ORDER BY vi.inout_date DESC, vi.inout_allow_in_time DESC";
		
			// Prepare query parameters
			$queryParams = array($selectedDate, $recordId);
		
			$result = $adb->pquery($query, $queryParams);
			$inoutDetails = array();
		
			while ($row = $adb->fetch_array($result)) {
			    $inAllowInTime =  $row['inout_allow_in_time'] ? date('h:i A', strtotime($row['inout_allow_in_time'])) : null;
                $inAllowOutTime =  $row['inout_allow_out_time'] ? date('h:i A', strtotime($row['inout_allow_out_time'])) : null;
                
				$inoutRecord = array(
					'inout_id' => '95x' . $row['inoutid'],
					'inout_date' => $row['inout_date'],
					'inout_allow_in_time' => $inAllowInTime,
					'inout_allow_out_time' => $inAllowOutTime,
				);
		
				$inoutDetails[] = $inoutRecord;
			}
		
			$fields['inout_details'] = $inoutDetails;
			 // Add service locations for DomesticHelp module
			 if ($module === 'DomesticHelp') {
				$locationQuery = "
				SELECT 
					GROUP_CONCAT(DISTINCT CONCAT(sb.blockname, ':', sf.platname) SEPARATOR '||') as service_locations
				FROM vtiger_helper_flat_relation hfr
				LEFT JOIN vtiger_socblocks sb ON hfr.block_number = sb.blockname
				LEFT JOIN vtiger_plat sf ON hfr.flat_number = sf.platname
				WHERE hfr.helper_id = ? 
				AND hfr.status = 1";
			
			$locationResult = $adb->pquery($locationQuery, array($recordId));
			$serviceLocations = array();
			
			// Process the query result correctly
			if ($locationRow = $adb->fetch_array($locationResult)) {
				// Get service locations as array
				if (!empty($locationRow['service_locations'])) {
					$locations = explode('||', $locationRow['service_locations']);
					foreach ($locations as $location) {
						list($block, $flat) = explode(':', $location);
						$serviceLocations[] = array(
							'block' => $block,
							'flat' => $flat
						);
					}
				}
			}

			$fields['service_locations'] = $serviceLocations;
			}
		}
		
		if ($module === 'ServiceEngineer') {
			$recordId = explode('x', $resultRecord['id']);
			$recordId = $recordId[1];
			
			// Get selected_date from the request, default to today's date
			$selectedDate = isset($_REQUEST['selected_date']) ? $_REQUEST['selected_date'] : date('Y-m-d');
		
			// First, get the shift timings from vtiger_serviceengineer
			$shiftQuery = "SELECT 
				emp_starttime,
				emp_endtime 
			FROM vtiger_serviceengineer 
			WHERE serviceengineerid = ?";
			
			$shiftResult = $adb->pquery($shiftQuery, array($recordId));
			
			if ($adb->num_rows($shiftResult) > 0) {
				$startTime = $adb->query_result($shiftResult, 0, 'emp_starttime');
				$endTime = $adb->query_result($shiftResult, 0, 'emp_endtime');
				
				// Calculate total hours
				if ($startTime && $endTime) {
					$start = strtotime($startTime);
					$end = strtotime($endTime);
					
					// Calculate difference in seconds and convert to hours
					$diffSeconds = $end - $start;
					$totalHours = $diffSeconds / 3600; // Convert seconds to hours
					
					// Format to 2 decimal places
					$totalHours = number_format($totalHours, 2);
					
					// Add to fields array
					$fields['total_working_hours'] = $totalHours;
				}
			}
			
			// Query to fetch attendance details for ServiceEngineer
			$query = "SELECT 
				va.*,
				vc.createdtime,
				vc.modifiedtime,
				vu.user_name as created_user_id
			FROM vtiger_attendance va
			INNER JOIN vtiger_crmentity vc ON vc.crmid = va.attendanceid
			LEFT JOIN vtiger_users vu ON vu.id = vc.smcreatorid
			LEFT JOIN vtiger_serviceengineer vse ON vse.serviceengineerid = va.serviceengineerid
			WHERE vc.deleted = 0 
			AND va.atten_signin = ?
			AND va.serviceengineerid = ?
			ORDER BY va.atten_signin DESC, va.atten_signintime DESC";
	
			$result = $adb->pquery($query, array($selectedDate, $recordId));
			$attendanceDetails = array();
	
			while ($row = $adb->fetch_array($result)) {
				// Format times to 12-hour format with AM/PM
				$signInTime = $row['atten_signintime'] ? date('h:i A', strtotime($row['atten_signintime'])) : null;
				$breakInTime = $row['atten_breakintime'] ? date('h:i A', strtotime($row['atten_breakintime'])) : null;
				$breakOutTime = $row['atten_breakouttime'] ? date('h:i A', strtotime($row['atten_breakouttime'])) : null;
				$signOutTime = $row['atten_signouttime'] ? date('h:i A', strtotime($row['atten_signouttime'])) : null;
	
				$attendanceRecord = array(
					'attendance_id' => '72x' . $row['attendanceid'],
					'signin_date' => $row['atten_signin'],
					'signin_time' => $signInTime,
					'break_in_time' => $breakInTime,
					'break_out_time' => $breakOutTime,
					'signout_date' => $row['atten_signoutdate'],
					'signout_time' => $signOutTime,
				);
	
				$attendanceDetails[] = $attendanceRecord;
			}
	
			$fields['attendance_details'] = $attendanceDetails;
		}

		
		if ($module == 'SalesOrder') {
			if (isset($resultRecord['LineItems'])) {
				$lineItems = $resultRecord['LineItems'];
				$moduleWSID = Mobile_WS_Utils::getEntityModuleWSId('ReturnSaleOrders');
				vglobal('VIEWABLEFIELDSLINE', $this->geAllowedFieldsInLineItem('ReturnSaleOrders', 'Item Details'));
				foreach ($lineItems as $key => $lineItem) {
					$lineitemId = $lineItem['lineitem_id'];
					$records = getAllRSOWithParentId($lineitemId);
					$fullRecordDetail = [];
					foreach ($records as $record) {
						$record = vtws_retrieve($moduleWSID . 'x' . $record, $current_user);
						unset($record['LineItems_FinalDetails']);
						foreach ($record['LineItems'] as $key1 => $lineItemRSO) {
							array_push($fullRecordDetail, $lineItemRSO);
						}
					}
					$lineItems[$key]['RSODetails'] = $fullRecordDetail;
				}
				$fields['LineItems'] = $lineItems;
			}
		} else if ($module == 'Equipment') {
			$recordId = explode("x", $IgRecord);
			$relatedLines = getAllLineItemsForEquipment($recordId[1], 'Equipment');
			$relatedProductsAnother = [];
			$noOfYearsOfContract = (int) $resultRecord['total_year_cont'] + 1;
			for ($i = 1; $i < $noOfYearsOfContract; $i++) {
				array_push($relatedProductsAnother, array(
					'daadcp_contra_lable'  => "$i year Contract",
					'daadcp_avail_sl_no' => $i,
					'daadcp_avail_percent' => empty($relatedLines[$i - 1]['daadcp_avail_percent']) ? 0 : $relatedLines[$i - 1]['daadcp_avail_percent'],
					'daadcp_avail_mon_percent' => empty($relatedLines[$i - 1]['daadcp_avail_mon_percent']) ? 0 : $relatedLines[$i - 1]['daadcp_avail_mon_percent']
				));
			}
			$fields['ContractsAvalibiltyValues'] = $relatedProductsAnother;
		} else {
			if (isset($resultRecord['LineItems'])) {
				$lineItems = $resultRecord['LineItems'];
				$fields['LineItems'] = $lineItems;
			}
		}
        if ($module == 'Visitors') {
        // Extract assigned user ID
        $assignedUserId = $resultRecord['assigned_user_id'];
        $userId = $assignedUserId['value'];  
        $userIdParts = explode('x', $userId);
        $userId = isset($userIdParts[1]) ? $userIdParts[1] : '';
        // echo "Extracted User ID: " . $userId . "\n";  
    
        // Query to fetch the username of the assigned user
        $query = "SELECT user_name FROM vtiger_users WHERE id = ?";
        $userNameResult = $adb->pquery($query, [$userId]);
        
            if ($adb->num_rows($userNameResult) > 0) {
                $userName = $adb->query_result($userNameResult, 0, 'user_name');
        
                // Query to fetch the owner's society, block, and flat details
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
        
                // Check if any results were found
                if ($adb->num_rows($ownerResult) > 0) {
                    // Fetch society, block, and flat details
                    $societyName = $adb->query_result($ownerResult, 0, 'society_name');
                    $block = $adb->query_result($ownerResult, 0, 'block_name');
                    $flat = $adb->query_result($ownerResult, 0, 'flat_number');
            
                    // Handle the fetched data (e.g., assigning to fields)
                    $fields['owner_society'] = $societyName;
                    $fields['owner_block'] = $block;
                    $fields['owner_flat'] = $flat;
                }
            } else {
                echo "User not found with ID: " . $userId . "\n";
            }
        }
		return $fields;
	}
	
}
