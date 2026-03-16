<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
include_once 'include/Webservices/Retrieve.php';
include_once dirname(__FILE__) . '/../FetchRecord.php';
include_once 'include/Webservices/DescribeObject.php';
include_once('include/utils/GeneralUtils.php');
include_once('include/utils/GeneralConfigUtils.php');
class Mobile_WS_GetRecordDetail extends Mobile_WS_FetchRecord
{

	private $_cachedDescribeInfo = false;
	private $_cachedDescribeFieldInfo = false;

	protected function cacheDescribeInfo($describeInfo)
	{
		$this->_cachedDescribeInfo = $describeInfo;
		$this->_cachedDescribeFieldInfo = array();
		if (!empty($describeInfo['fields'])) {
			foreach ($describeInfo['fields'] as $describeFieldInfo) {
				$this->_cachedDescribeFieldInfo[$describeFieldInfo['name']] = $describeFieldInfo;
			}
		}
	}

	protected function cachedDescribeInfo()
	{
		return $this->_cachedDescribeInfo;
	}

	protected function cachedDescribeFieldInfo($fieldname)
	{
		if ($this->_cachedDescribeFieldInfo !== false) {
			if (isset($this->_cachedDescribeFieldInfo[$fieldname])) {
				return $this->_cachedDescribeFieldInfo[$fieldname];
			}
		}
		return false;
	}

	protected function cachedEntityFieldnames($module)
	{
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

	protected function isTemplateRecordRequest(Mobile_API_Request $request)
	{
		$recordid = $request->get('record');
		return (preg_match("/([0-9]+)x0/", $recordid));
	}

	protected function processRetrieve(Mobile_API_Request $request)
	{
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

	function process(Mobile_API_Request $request)
	{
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

	protected function processWithGrouping(Mobile_API_Request $request, $response)
	{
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
		} else if ($module == 'Scanner') {
			$record = $request->get('record');

			$recordIdArray = explode("x", $record);

			$recordId = $recordIdArray[1]; // Extra
			$scanRecordModel = Vtiger_Record_Model::getInstanceById($recordId, "Scanner");
			// echo "<pre>";
			// print_r($empRecordModel);
			// exit;

			if ($recordId) {
				$scannerid = $scanRecordModel->get('record_id');
				$device_longitude = $scanRecordModel->get('device_longitude');
				$device_latitude = $scanRecordModel->get('device_latitude');
				$scanned_longitude = $scanRecordModel->get('scanned_longitude');
				$scanned_latitude = $scanRecordModel->get('scanned_latitude');
				$scan_patrolling = $scanRecordModel->get('scanned_time');
				$patrol_end_timing = $scanRecordModel->get('patrol_end_timing');
			}
			//if ($scanned_latitude == $device_latitude && $scanned_longitude == $device_longitude) {
			$deviceLat = $device_latitude;
			$deviceLon = $device_longitude;
			$scannedLat = $scanned_latitude;
			$scannedLon = $scanned_longitude;

			$startTime = $scan_patrolling; // scanned_time
			$endTime = $patrol_end_timing;   // patrol_end_timing

			// Distance in KM
			$scanner_distance = $this->haversineDistance($deviceLat, $deviceLon, $scannedLat, $scannedLon);
			$scanner_distance = round($scanner_distance, 2); // 12.35

			// Duration in HH:MM:SS
			$scanner_duration = $this->calculateDuration($startTime, $endTime);

			$scannerIdParts = explode('x', $scannerid);
			$numericScannerId = isset($scannerIdParts[1]) ? $scannerIdParts[1] : $scannerid;

			global $adb;
			// echo $numericScannerId;
			// exit;
			$updateQuery = "UPDATE vtiger_scanner SET scanner_status = ?, scanner_distance = ?, scanner_duration = ? WHERE scannerid = ?";

			$adb->pquery($updateQuery, array('Completed', $scanner_distance, $scanner_duration, $numericScannerId));

			$record['device_longitude'] = $modifiedRecord['scanned_longitude2'];
			$record['device_latitude'] = $modifiedRecord['scanned_latitude2'];

			$modifiedRecord['scanned_longitude2'] = $modifiedRecord['device_longitude'];
			unset($modifiedRecord['device_longitude']);

			$modifiedRecord['scanned_latitude2'] = $modifiedRecord['device_latitude'];
			unset($modifiedRecord['device_latitude']);

			$modifiedRecord['scanner_duration'] = $scanner_duration;
			$modifiedRecord['scanner_distance'] = $scanner_distance;
			$modifiedRecord['scanner_status'] = "Completed";
			//}
			$response->setResult(array('record' => $modifiedRecord));

			// echo "Distance: " . $scanner_distance . " KM\n";
			// echo "Duration: " . $scanner_duration . "\n";
		} 
		else if ($module == 'ServiceReports' || $module == 'RecommissioningReports') {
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
					'record' => $modifiedRecord,
					'orderGenerated' => true,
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

	function haversineDistance($lat1, $lon1, $lat2, $lon2, $unit = 'K')
	{
		$earthRadius = 6371; // Kilometers. Use 3959 for miles

		$dLat = deg2rad($lat2 - $lat1);
		$dLon = deg2rad($lon2 - $lon1);

		$a = sin($dLat / 2) * sin($dLat / 2) +
			cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
			sin($dLon / 2) * sin($dLon / 2);

		$c = 2 * atan2(sqrt($a), sqrt(1 - $a));
		$distance = $earthRadius * $c;

		return $distance; // in Kilometers
	}

	function calculateDuration($startTime, $endTime)
	{
		$start = strtotime($startTime);
		$end = strtotime($endTime);

		$durationInSeconds = $end - $start;

		$hours = floor($durationInSeconds / 3600);
		$minutes = floor(($durationInSeconds % 3600) / 60);
		$seconds = $durationInSeconds % 60;

		return sprintf("%02d:%02d:%02d", $hours, $minutes, $seconds);
	}



	// Function to check if a passcode already exists for a domestichelpid
	protected function getExistingPasscode($domesticHelpId)
	{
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
	protected function insertPasscode($data)
	{
		global $adb;

		$sql = "INSERT INTO vtiger_passcode (passcode, domestichelpid, created_at, expires_at) VALUES (?, ?, ?, ?)";
		$adb->pquery($sql, [
			$data['passcode'],
			$data['domestichelpid'],
			$data['created_at'],
			$data['expires_at']
		]);
	}
	protected function transformRecordWithOutGrouping($resultRecord, $module, $isTemplateRecord = false)
	{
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
						$imageDetails = getImageDetailsInUtils($recordId . $module);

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
						// print_r($attachments);
						// exit;
					}
				}
			}
		}
		return $fields;
	}

	protected function transformRecordWithOutGroupingServiceReport($resultRecord, $module, $isTemplateRecord = false)
	{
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

	
	private function updateAmenitiesStatus($recordId)
	{
		global $adb;

		try {
			$currentTime = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
			$currentDay = strtolower($currentTime->format('l'));
			$currentTimeStr = $currentTime->format('H:i:s');

			$amenitiesSql = "SELECT 
				amenities_startingtime, 
				amenities_endingtime, 
				amenetites_available_days,
				amenetites_status
			FROM vtiger_amenities 
			WHERE amenitiesid = ?";

			$amenitiesResult = $adb->pquery($amenitiesSql, array($recordId));

			if ($adb->num_rows($amenitiesResult) > 0) {
				$dbStatus = $adb->query_result($amenitiesResult, 0, 'amenetites_status');
				
				// If status is already 'Closed' in database, don't update it dynamically
				if ($dbStatus === 'Closed') {
					$record['amenetites_status'] = 'Closed';
					
					// Still format the time fields for display
					$startTime = $adb->query_result($amenitiesResult, 0, 'amenities_startingtime');
					$endTime = $adb->query_result($amenitiesResult, 0, 'amenities_endingtime');
					
					if (!empty($startTime)) {
						$startDateTime = DateTime::createFromFormat('H:i:s', $startTime);
						if ($startDateTime) {
							$record['amenities_startingtime'] = $startDateTime->format('h:i A');
						}
					}

					if (!empty($endTime)) {
						$endDateTime = DateTime::createFromFormat('H:i:s', $endTime);
						if ($endDateTime) {
							$record['amenities_endingtime'] = $endDateTime->format('h:i A');
						}
					}
					
					return $record;
				}

				// If we reach here, status is not 'Closed', so proceed with dynamic calculation
				$startTime = $adb->query_result($amenitiesResult, 0, 'amenities_startingtime');
				$endTime = $adb->query_result($amenitiesResult, 0, 'amenities_endingtime');
				$availableDays = $adb->query_result($amenitiesResult, 0, 'amenetites_available_days');

				// Start with 'Closed' as default for dynamic calculation
				$record['amenetites_status'] = 'Closed';

				$startTime24h = $startTime;
				$endTime24h = $endTime;

				// Convert to 12-hour format for the record
				if (!empty($startTime)) {
					$startDateTime = DateTime::createFromFormat('H:i:s', $startTime);
					if ($startDateTime) {
						$record['amenities_startingtime'] = $startDateTime->format('h:i A');
					}
				}

				if (!empty($endTime)) {
					$endDateTime = DateTime::createFromFormat('H:i:s', $endTime);
					if ($endDateTime) {
						$record['amenities_endingtime'] = $endDateTime->format('h:i A');
					}
				}

				$availableDays = str_replace(' |##| ', ',', $availableDays);
				$availableDaysArray = array_map('trim', explode(',', strtolower($availableDays)));

				$isDayAvailable = in_array($currentDay, $availableDaysArray);

				// Dynamic status calculation (only when DB status is not 'Closed')
				if ($isDayAvailable && !empty($startTime24h) && !empty($endTime24h)) {
					$startDateTime = DateTime::createFromFormat('H:i:s', $startTime24h);
					$endDateTime = DateTime::createFromFormat('H:i:s', $endTime24h);
					$currentDateTime = DateTime::createFromFormat('H:i:s', $currentTimeStr);

					if ($endDateTime < $startDateTime) {
						if ($currentDateTime <= $endDateTime || $currentDateTime >= $startDateTime) {
							$record['amenetites_status'] = 'Open';
						}
					} else {
						if ($currentDateTime >= $startDateTime && $currentDateTime <= $endDateTime) {
							$record['amenetites_status'] = 'Open';
						}
					}
				}
			} else {
				// If no amenities record found, keep it closed
				$record['amenetites_status'] = 'Closed';
			}
		} catch (Exception $e) {
			error_log("Amenities status update error: " . $e->getMessage());
			// In case of error, maintain existing status or set to closed
			if (!isset($record['amenetites_status'])) {
				$record['amenetites_status'] = 'Closed';
			}
		}

		return $record;
	}
	
	// Helper function to format duration in HH:MM format
	function formatDuration($minutes) {
		$hours = floor($minutes / 60);
		$remainingMinutes = $minutes % 60;
		return sprintf('%02d:%02d', $hours, $remainingMinutes);
	}
	protected function transformRecordWithOutGroupingNonDependent($resultRecord, $module, $isTemplateRecord = false, $IgRecord)
	{

		global $site_URL_NonHttp, $adb;
		$current_user = $this->getActiveUser();
		$moduleFieldGroups = Mobile_WS_Utils::gatherModuleFieldGroupInfo($module);
		$fields = array();
		 $serverTimezone = new DateTimeZone('UTC'); // Assuming server timezone is UTC
		$targetTimezone = new DateTimeZone('Asia/Kolkata'); // Change to your desired timezone

		// List of date fields to format
		$dateFields = ['createdtime', 'modifiedtime','scanned_date'];

		foreach ($dateFields as $dateField) {
			if (isset($resultRecord[$dateField])) {
				$dateString = $resultRecord[$dateField];

				// Parse the date using the server timezone
				$dateObj = DateTime::createFromFormat('Y-m-d H:i:s', $dateString, $serverTimezone);
				if ($dateObj) {
					// Convert to the target timezone without subtracting hours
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

		 if ($module === 'HelpDesk' && isset($resultRecord['smcreatorid'])) {
			$creatorId = $resultRecord['smcreatorid'];
			
			// Handle case where smcreatorid is an array with value and label
			if (is_array($creatorId) && isset($creatorId['value'])) {
				$creatorIdValue = $creatorId['value'];
			} else {
				$creatorIdValue = $creatorId;
			}
			
			// Extract user ID from the format like "19x1400"
			if (strpos($creatorIdValue, 'x') !== false) {
				$creatorIdParts = explode('x', $creatorIdValue);
				$userId = isset($creatorIdParts[1]) ? $creatorIdParts[1] : null;
			} else {
				$userId = $creatorIdValue;
			}
			
			if (!empty($userId)) {
				// print_r($userId);die();
				$creatorRole = $this->getUserRole($userId);
				$fields['creator_role'] = $creatorRole;
			}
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
						$field['value'] = preg_replace('/\s*,\s*/', ', ', $field['value']);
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
						if ($module == 'HelpDesk') {
							$imageDetails = getImageDetailsInUtilsHelpDesk($recordId, $field['name']);
						} elseif ($module == 'WaterTank') {
							$imageDetails = getImageDetailsInUtilsWaterTank($recordId, $field['name']);
						} elseif ($module == 'Notice') {
							$imageDetails = getImageDetailsInUtilsNotice($recordId, $field['name']);
						} elseif ($module == 'ServiceEngineer') {
							$imageDetails = getImageDetailsInUtilsEmployee($recordId, $field['name']);
						} elseif ($module == 'DomesticHelp') {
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
						} else {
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
					} else if ($field['uitype'] == '5') {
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
		if ($module === 'Poll') {
			$pollId = explode('x', $resultRecord['id']);
			$pollId = $pollId[1];

			global $adb, $current_user, $site_URL;

			// Get the current logged-in user ID
			$currentUserId = $current_user->id;
			$pollQuery = "SELECT * FROM vtiger_poll WHERE pollid = ?";
			$pollResult = $adb->pquery($pollQuery, array($pollId));
			$uploadImagechk = $adb->query_result($pollResult, 0, 'poll_image_uploadchk');
			$polltype = $adb->query_result($pollResult, 0, 'poll_type');
			$pollstarttime = $adb->query_result($pollResult, 0, 'poll_image_starttime');
			$pollendtime = $adb->query_result($pollResult, 0, 'poll_image_endtime');

			if ($polltype == 'Normal') {
				// Check if the current user has liked this poll and what their choice was
				$userLikeQuery = "SELECT checkbox,user_id FROM vtiger_poll_likes WHERE poll_id = ? AND user_id = ?";
				$userLikeResult = $adb->pquery($userLikeQuery, array($pollId, $currentUserId));
				
				$userHasLiked = false;
				$userChoice = null;
				$userCheckCount = 0;
				$userUncheckCount = 0;
				
				if ($adb->num_rows($userLikeResult) > 0) {
					$userHasLiked = true;
					$userChoice = $adb->query_result($userLikeResult, 0, 'checkbox');
					$userId = $adb->query_result($userLikeResult, 0, 'user_id');
					
					// Set the check or uncheck count based on user's choice
					if ($userChoice == 1) {
						$userCheckCount = 1;
					} else {
						$userUncheckCount = 1;
					}
				}
				
				// Get overall like counts for reference/admin purposes
				$overallCountCheck = $this->getLikeCountForcheckbox($pollId);
				$overallCountUncheck = $this->getLikeCountForuncheckcheckbox($pollId);
				
				// Add user-specific information for normal polls
				$likeImages[] = array(
					'user_id' => $userId,
					'check_count' => $userCheckCount,              // User-specific check count
					'unchecked_count' => $userUncheckCount,        // User-specific uncheck count
					'overall_check_count' => $overallCountCheck,   // Overall check count (admin view)
					'overall_uncheck_count' => $overallCountUncheck // Overall uncheck count (admin view)
				);
				
				$fields['likeData'] = $likeImages;
				$fields['user_has_liked'] = $userHasLiked;

			} elseif ($polltype == 'Election') {
				// For election-type polls - show overall counts for each image
				$pollQuery = "SELECT image_name FROM vtiger_poll_images WHERE poll_id = ?";
				$pollResult = $adb->pquery($pollQuery, array($pollId));
				
				$imageNames = [];
				$numRows = $adb->num_rows($pollResult);
				
				// Get all image names from all rows
				for ($i = 0; $i < $numRows; $i++) {
					$imageName = $adb->query_result($pollResult, $i, 'image_name');
					if (!empty($imageName)) {
						$imageNames[] = $imageName;
					}
				}

				$eachImages = [];
				$userImageLikeCounts = [];
				
				// Check if current user has voted
				$userImageLikeQuery = "
				SELECT 
					l.user_id, 
					u.user_name, 
					l.image_id, 
					a.name AS image_name,
					CONCAT(a.path, a.attachmentsid, '_', a.name) AS image_path
				FROM vtiger_poll_likes l
				INNER JOIN vtiger_users u ON l.user_id = u.id
				INNER JOIN vtiger_attachments a ON l.image_id = a.attachmentsid
				WHERE l.poll_id = ? AND l.user_id = ?
				";

				$result = $adb->pquery($userImageLikeQuery, array($pollId, $currentUserId));

				$likesData = [];
				$userHasLiked = false;
				$userChoice = null;

				while ($row = $adb->fetch_array($result)) {
					$userHasLiked = true;
					$userChoice = $row['image_id'];
					
					$likesData[] = array(
						'user_id' => $row['user_id'],
						'user_name' => $row['user_name'],
						'image_id' => $row['image_id'],
						'image_name' => $row['image_name'],
						'url' => $site_URL . $row["image_path"]
					);
				}

				foreach ($imageNames as $imageName) {
					// Get corresponding attachment
					$attachmentQuery = "SELECT a.attachmentsid FROM vtiger_attachments a 
										INNER JOIN vtiger_seattachmentsrel sa ON a.attachmentsid = sa.attachmentsid 
										WHERE sa.crmid = ? AND a.name = ?";
					$attachmentResult = $adb->pquery($attachmentQuery, array($pollId, $imageName));

					$rowCount = $adb->num_rows($attachmentResult);

					if ($rowCount > 0) {
						for ($i = 0; $i < $rowCount; $i++) {
							$attachmentId = $adb->query_result($attachmentResult, $i, 'attachmentsid');
							
							// Get overall like count for this specific image in election
							$overallLikeCount = $this->getLikeCountForImage($pollId, $attachmentId);
							
							// For election, show overall counts (not user-specific)
							$eachImages[] = array(
								'image_name' => $imageName,
								'attachment_id' => $attachmentId,
								'like_count' => $overallLikeCount,  // Overall count for election
								'overall_like_count' => $overallLikeCount // Same as like_count for election
							);
						}
					}
				}

				$fields['likeData'] = $likesData;
				$fields['likecount_ForAll_Images'] = $eachImages;
				$fields['start_time'] = date('h:iA', strtotime($pollstarttime));
				$fields['end_time'] = date('h:iA', strtotime($pollendtime));
				$fields['user_has_liked'] = $userHasLiked;
				$fields['user_choice'] = $userChoice;
				
			} else {
				// For polls with images (existing logic)
				// Check if current user has liked this poll with images
				$userImageLikeQuery = "
				SELECT 
					l.user_id, 
					u.user_name, 
					l.image_id, 
					a.name AS image_name,
					CONCAT(a.path, a.attachmentsid, '_', a.name) AS image_path
				FROM vtiger_poll_likes l
				INNER JOIN vtiger_users u ON l.user_id = u.id
				INNER JOIN vtiger_attachments a ON l.image_id = a.attachmentsid
				WHERE l.poll_id = ? AND l.user_id = ?
				";

				$result = $adb->pquery($userImageLikeQuery, array($pollId, $currentUserId));

				$likesData = [];
				$userHasLiked = false;
				$userChoice = null;

				while ($row = $adb->fetch_array($result)) {
					$userHasLiked = true;
					$userChoice = $row['image_id'];
					
					$likesData[] = array(
						'user_id' => $row['user_id'],
						'user_name' => $row['user_name'],
						'image_id' => $row['image_id'],
						'image_name' => $row['image_name'],
						'url' => $site_URL . $row["image_path"]
					);
				}

				$pollQuery = "SELECT image_name FROM vtiger_poll_images WHERE poll_id = ?";
				$pollResult = $adb->pquery($pollQuery, array($pollId));
				
				$imageNames = [];
				$numRows = $adb->num_rows($pollResult);
				
				// Get all image names from all rows
				for ($i = 0; $i < $numRows; $i++) {
					$imageName = $adb->query_result($pollResult, $i, 'image_name');
					if (!empty($imageName)) {
						$imageNames[] = $imageName;
					}
				}

				$eachImages = [];
				$userImageLikeCounts = [];

				foreach ($imageNames as $imageName) {
					// Get corresponding attachment
					$attachmentQuery = "SELECT a.attachmentsid FROM vtiger_attachments a 
										INNER JOIN vtiger_seattachmentsrel sa ON a.attachmentsid = sa.attachmentsid 
										WHERE sa.crmid = ? AND a.name = ?";
					$attachmentResult = $adb->pquery($attachmentQuery, array($pollId, $imageName));

					$rowCount = $adb->num_rows($attachmentResult);

					if ($rowCount > 0) {
						for ($i = 0; $i < $rowCount; $i++) {
							$attachmentId = $adb->query_result($attachmentResult, $i, 'attachmentsid');
							
							// Get overall like count (for admin)
							$overallLikeCount = $this->getLikeCountForImage($pollId, $attachmentId);
							
							// Get user-specific like count (0 or 1)
							$userLikeCount = ($userChoice == $attachmentId) ? 1 : 0;
							
							$eachImages[] = array(
								'image_name' => $imageName,
								'attachment_id' => $attachmentId,
								'like_count' => $userLikeCount,  // User-specific count
								'overall_like_count' => $overallLikeCount // Overall count (for admin)
							);
							
							// Also store user-specific like count in separate array
							$userImageLikeCounts[$attachmentId] = $userLikeCount;
						}
					}
				}

				$fields['likeData'] = $likesData;
				$fields['likecount_ForAll_Images'] = $eachImages;
				$fields['user_image_likes'] = $userImageLikeCounts; // User-specific image likes
				$fields['start_time'] = date('h:iA', strtotime($pollstarttime));
				$fields['end_time'] = date('h:iA', strtotime($pollendtime));
				$fields['user_has_liked'] = $userHasLiked;
				$fields['user_choice'] = $userChoice;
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

			// Define allowed lunch duration in minutes
			$ALLOWED_LUNCH_DURATION = 60;

			while ($row = $adb->fetch_array($result)) {
				// Format times to 12-hour format with AM/PM
				$signInTime = $row['atten_signintime'] ? date('h:i A', strtotime($row['atten_signintime'])) : null;
				$signOutTime = $row['atten_signouttime'] ? date('h:i A', strtotime($row['atten_signouttime'])) : null;

				// Convert to timestamps for calculations
				$signInTimestamp = strtotime($row['atten_signin'] . ' ' . $row['atten_signintime']);
				$signOutTimestamp = !empty($row['atten_signouttime']) ? 
					strtotime($row['atten_signoutdate'] . ' ' . $row['atten_signouttime']) : null;

				// Convert shift times to timestamps for the same day
				$shiftStartTimestamp = strtotime($row['atten_signin'] . ' ' . $startTime);
				$shiftEndTimestamp = strtotime($row['atten_signin'] . ' ' . $endTime);

				$attendanceRecord = array(
					'attendance_id' => '72x' . $row['attendanceid'],
					'signin_date' => $row['atten_signin'],
					'signin_time' => $signInTime,
					'signout_date' => $row['atten_signoutdate'],
					'signout_time' => $signOutTime,
				);

				// Fetch break details from breakinout module
				$breakQuery = "SELECT 
					bo.breakinoutid,
					bo.break_in_time,
					bo.break_out_time,
					bo.break_duration,
					bo.break_no
				FROM vtiger_breakinout bo
				INNER JOIN vtiger_crmentity bc ON bc.crmid = bo.breakinoutid
				WHERE bc.deleted = 0
				AND bo.attendanceid = ?
				AND bo.break_date = ?
				ORDER BY bo.break_in_time ASC";

				$breakResult = $adb->pquery($breakQuery, array($row['attendanceid'], $row['atten_signin']));
				$breakDetails = array();

				while ($breakRow = $adb->fetch_array($breakResult)) {
					// Format break times to 12-hour format with AM/PM
					$breakInTime = $breakRow['break_in_time'] ? date('h:i A', strtotime($breakRow['break_in_time'])) : null;
					$breakOutTime = $breakRow['break_out_time'] ? date('h:i A', strtotime($breakRow['break_out_time'])) : null;

					$breakDetails[] = array(
						'break_id' => $breakRow['breakinoutid'],
						'break_in_time' => $breakInTime,
						'break_out_time' => $breakOutTime,
						'break_duration' => $breakRow['break_duration']
					);
				}

				// Add break details to attendance record
				$attendanceRecord['break_details'] = $breakDetails;

				// Calculate total break duration
				$totalBreakDuration = 0;
				if (!empty($breakDetails)) {
					$breakDurations = array_column($breakDetails, 'break_duration');
					
					foreach ($breakDurations as $duration) {
						if (!empty($duration)) {
							// Convert duration string (HH:MM) to minutes
							list($hours, $minutes) = explode(':', $duration);
							$totalBreakDuration += ($hours * 60) + $minutes;
						}
					}
					
					// Format total break duration back to HH:MM format
					$totalBreakHours = floor($totalBreakDuration / 60);
					$totalBreakMinutes = $totalBreakDuration % 60;
					$attendanceRecord['total_break_duration'] = sprintf('%02d:%02d', $totalBreakHours, $totalBreakMinutes);
				} else {
					$attendanceRecord['total_break_duration'] = '00:00';
				}

				// Calculate shortage hours and overtime hours
				$shortageMinutes = 0;
				$overtimeMinutes = 0;
				$shortageDetails = [];
				$overtimeDetails = [];

				// Calculate late arrival
				if ($signInTimestamp > $shiftStartTimestamp) {
					$lateMinutes = floor(($signInTimestamp - $shiftStartTimestamp) / 60);
					if ($lateMinutes > 0) {
						$shortageDetails[] = "Late arrival: {$lateMinutes} minutes";
						$shortageMinutes += $lateMinutes;
					}
				}

				// Calculate early departure or overtime
				if ($signOutTimestamp) {
					if ($signOutTimestamp < $shiftEndTimestamp) {
						$earlyLeaveMinutes = floor(($shiftEndTimestamp - $signOutTimestamp) / 60);
						if ($earlyLeaveMinutes > 0) {
							$shortageDetails[] = "Early departure: {$earlyLeaveMinutes} minutes";
							$shortageMinutes += $earlyLeaveMinutes;
						}
					} else if ($signOutTimestamp > $shiftEndTimestamp) {
						// Calculate overtime
						$overtimeMinutes = floor(($signOutTimestamp - $shiftEndTimestamp) / 60);
						if ($overtimeMinutes > 0) {
							$overtimeDetails[] = "Worked extra: {$overtimeMinutes} minutes beyond shift";
						}
					}
				}

				// Check for incomplete breaks
				foreach ($breakDetails as $break) {
					if (!empty($break['break_in_time']) && empty($break['break_out_time']) && $signOutTimestamp) {
						$breakInTime = strtotime($row['atten_signin'] . ' ' . str_replace(' ', '', str_replace(['AM', 'PM'], '', $break['break_in_time'])));
						$incompleteBreakMinutes = floor(($signOutTimestamp - $breakInTime) / 60);
						$shortageDetails[] = "Incomplete break: {$incompleteBreakMinutes} minutes";
						$shortageMinutes += $incompleteBreakMinutes;
					}
				}

				// Check if total break duration exceeds allowed lunch duration
				if ($totalBreakDuration > $ALLOWED_LUNCH_DURATION) {
					$excessBreakMinutes = $totalBreakDuration - $ALLOWED_LUNCH_DURATION;
					$shortageDetails[] = "Extended breaks: {$excessBreakMinutes} minutes";
					$shortageMinutes += $excessBreakMinutes;
				}

				// Add shortage and overtime hours to attendance record
				$attendanceRecord['shortage_hours'] = $this->formatDuration($shortageMinutes);
				$attendanceRecord['overtime_hours'] = $this->formatDuration($overtimeMinutes);
				$attendanceRecord['shortage_details'] = $shortageDetails;
				$attendanceRecord['overtime_details'] = $overtimeDetails;

				// // Calculate actual work minutes
				// $totalMinutes = $signOutTimestamp ? floor(($signOutTimestamp - $signInTimestamp) / 60) : 0;
				// $actualWorkMinutes = $totalMinutes - $totalBreakDuration;
				// $attendanceRecord['actual_worked_hours'] = $this->formatDuration($actualWorkMinutes);

				$attendanceDetails[] = $attendanceRecord;
			}

			$fields['attendance_details'] = $attendanceDetails;
		}
		if ($module === 'Amenities') {
			$IgRecord = $resultRecord['id'];
			$recordId = explode("x", $IgRecord);
			$recordId = $recordId[1];
			$resultRecord = $this->updateAmenitiesStatus($recordId);

			// Add the updated status to fields
			$fields['amenetites_status'] = $resultRecord['amenetites_status'];

			// Apply formatted time values if available
			if (isset($resultRecord['amenities_startingtime'])) {
				$fields['amenities_startingtime'] = $resultRecord['amenities_startingtime'];
			}

			if (isset($resultRecord['amenities_endingtime'])) {
				$fields['amenities_endingtime'] = $resultRecord['amenities_endingtime'];
			}
		}


		if ($module === 'Patrolling') {
			$recordId = explode('x', $resultRecord['id']);
			$recordId = $recordId[1];
			
			// Set up timezone objects
			$serverTimezone = new DateTimeZone('UTC'); 
			$targetTimezone = new DateTimeZone('Asia/Kolkata');
			$query = "SELECT 
				vs.*,
				vc.createdtime,
				vc.modifiedtime
			FROM vtiger_scanner vs
			INNER JOIN vtiger_crmentity vc ON vc.crmid = vs.scannerid
			WHERE vc.deleted = 0 AND vs.patrollingid = ?
			ORDER BY vs.scanned_date ASC, vs.scanned_time ASC";
			
			$result = $adb->pquery($query, array($recordId));
			$scannerDetails = array();
			
			while ($row = $adb->fetch_array($result)) {
				// Format scanned_time to 12-hour format with AM/PM
				$scannedTime = $row['scanned_time'] ? date('h:i A', strtotime($row['scanned_time'])) : null;
				
				// Format scanned_date using createFromFormat
				$formattedScannedDate = $row['scanned_date'];
				if ($row['scanned_date']) {
					// Combine date and time for proper timezone conversion
					$dateTimeString = $row['scanned_date'] . ' ' . ($row['scanned_time'] ?: '00:00:00');
					$dateObj = DateTime::createFromFormat('Y-m-d H:i:s', $dateTimeString, $serverTimezone);
					
					if ($dateObj) {
						// Convert to the target timezone
						$dateObj->setTimezone($targetTimezone);
						// Format the date
						$formattedScannedDate = $dateObj->format('d M Y');
					}
				}

				$scannerRecord = array(
					'scanner_id' => "152x".$row['scannerid'],
					'location_name' => $row['location_name'],
					'device_latitude' => $row['device_latitude'],
					'device_longitude' => $row['device_longitude'],
					'scanned_latitude' => $row['scanned_latitude'],
					'scanned_longitude' => $row['scanned_longitude'],
					'scanned_date' => $formattedScannedDate,
					'scanned_time' => $scannedTime
				);
				
				$scannerDetails[] = $scannerRecord;
			}
			
			$fields['scanned_locations'] = $scannerDetails;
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
		// if ($module == 'Visitors') {
		// 	// Extract assigned user ID
		// 	$assignedUserId = $resultRecord['assigned_user_id'];
		// 	$userId = $assignedUserId['value'];
		// 	$userIdParts = explode('x', $userId);
		// 	$userId = isset($userIdParts[1]) ? $userIdParts[1] : '';
		// 	// echo "Extracted User ID: " . $userId . "\n";  

		// 	// Query to fetch the username of the assigned user
		// 	$query = "SELECT user_name FROM vtiger_users WHERE id = ?";
		// 	$userNameResult = $adb->pquery($query, [$userId]);

		// 	if ($adb->num_rows($userNameResult) > 0) {
		// 		$userName = $adb->query_result($userNameResult, 0, 'user_name');

		// 		// Query to fetch the owner's society, block, and flat details
		// 		$ownerQuery = "SELECT 
        //                         sb.blockname as block_name,
        //                         sf.platname as flat_number,
        //                         ac.accountname as society_name
        //                        FROM vtiger_owner o
        //                        LEFT JOIN vtiger_socblocks sb ON o.related_block = sb.socblocksid
        //                        LEFT JOIN vtiger_account ac ON o.related_society = ac.accountid
        //                        LEFT JOIN vtiger_plat sf ON o.related_flat = sf.platid
        //                        WHERE o.badge_no = ?";

		// 		$ownerResult = $adb->pquery($ownerQuery, array($userName));

		// 		// Check if any results were found
		// 		if ($adb->num_rows($ownerResult) > 0) {
		// 			// Fetch society, block, and flat details
		// 			$societyName = $adb->query_result($ownerResult, 0, 'society_name');
		// 			$block = $adb->query_result($ownerResult, 0, 'block_name');
		// 			$flat = $adb->query_result($ownerResult, 0, 'flat_number');

		// 			// Handle the fetched data (e.g., assigning to fields)
		// 			$fields['owner_society'] = $societyName;
		// 			$fields['owner_block'] = $block;
		// 			$fields['owner_flat'] = $flat;
		// 		}
		// 	} else {
		// 		echo "User not found with ID: " . $userId . "\n";
		// 	}
		// }
		if ($module == 'Visitors') {
			// Extract assigned user ID
			$assignedUserId = $resultRecord['assigned_user_id'];
			$userId = $assignedUserId['value'];
			$userIdParts = explode('x', $userId);
			$userId = isset($userIdParts[1]) ? $userIdParts[1] : '';
			// echo "Extracted User ID: " . $userId . "\n";

			// Query to fetch the username and role of the assigned user
			$query = "SELECT u.user_name, r.rolename 
					FROM vtiger_users u 
					LEFT JOIN vtiger_user2role ur ON u.id = ur.userid 
					LEFT JOIN vtiger_role r ON ur.roleid = r.roleid 
					WHERE u.id = ?";
			$userNameResult = $adb->pquery($query, [$userId]);

			if ($adb->num_rows($userNameResult) > 0) {
				$userName = $adb->query_result($userNameResult, 0, 'user_name');
				$userRole = $adb->query_result($userNameResult, 0, 'rolename');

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
					$fields['assigned_user_role'] = $userRole; // Added user role
				}
			} else {
				echo "User not found with ID: " . $userId . "\n";
			}
		}

		 // Handle Buy and Sell module sender image
    if ( $module == 'BuyAndSell') {
        // Try to get creator ID from smcreatorid first, then fallback to assigned_user_id
        $creatorId = null;
        
        if (isset($resultRecord['assigned_user_id'])) {
            // Fallback to assigned_user_id if smcreatorid is not available
            $assignedUserId = $resultRecord['assigned_user_id'];
            if (is_array($assignedUserId) && isset($assignedUserId['value'])) {
                $userId = $assignedUserId['value'];
                if (strpos($userId, 'x') !== false) {
                    $userIdParts = explode('x', $userId);
                    $creatorId = isset($userIdParts[1]) ? $userIdParts[1] : null;
                } else {
                    $creatorId = $userId;
                }
            } else if (!is_array($assignedUserId)) {
                // Handle case where assigned_user_id is a direct value
                if (strpos($assignedUserId, 'x') !== false) {
                    $userIdParts = explode('x', $assignedUserId);
                    $creatorId = isset($userIdParts[1]) ? $userIdParts[1] : null;
                } else {
                    $creatorId = $assignedUserId;
                }
            }
        }
        
        // Get sender image URL using the provided function
        if (!empty($creatorId)) {
            $senderImageUrl = $this->getUserImageDetails($creatorId);
            $fields['creator_image'] = $senderImageUrl ? $senderImageUrl : null;
        } else {
            $fields['creator_image'] = null;
        }
    }
		return $fields;
	}


	function getUserRole($userId) {
		if (empty($userId)) {
			return null;
		}
		
		global $adb;
		$role = null;
		
		$query = "SELECT vtiger_role.rolename 
				FROM vtiger_user2role 
				LEFT JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid 
				WHERE vtiger_user2role.userid = ?";
		
		$result = $adb->pquery($query, array($userId));
		
		if ($adb->num_rows($result) > 0) {
			$role = $adb->query_result($result, 0, 'rolename');
		}
		
		return $role;
	}
	
	// Fixed function to get like count for images
	function getLikeCountForImage($pollId, $attachmentId)
	{
		global $adb;
		// Query the vtiger_poll_likes table to count likes for this specific image
		$query = "SELECT COUNT(*) AS like_count FROM vtiger_poll_likes WHERE poll_id = ? AND image_id = ?";
		$result = $adb->pquery($query, array($pollId, $attachmentId));

		return $adb->query_result($result, 0, 'like_count');
	}

	private function getLikeCountForcheckbox($pollId)
	{
		global $adb;
		// For checkbox polls, count likes where checkbox = 1
		$query = "SELECT COUNT(*) AS like_count FROM vtiger_poll_likes WHERE poll_id = ? AND checkbox = ?";
		$result = $adb->pquery($query, array($pollId, 1));

		return $adb->query_result($result, 0, 'like_count');
	}

	private function getLikeCountForuncheckcheckbox($pollId)
	{
		global $adb;
		// For checkbox polls, count likes where checkbox = 0
		$query = "SELECT COUNT(*) AS like_count FROM vtiger_poll_likes WHERE poll_id = ? AND checkbox = ?";
		$result = $adb->pquery($query, array($pollId, 0));

		return $adb->query_result($result, 0, 'like_count');
	}

	private static $userURLCache = array();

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
			
			// Ensure we only pass the recordId as a single parameter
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

}
