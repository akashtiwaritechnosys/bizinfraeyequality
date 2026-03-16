<?php
include_once dirname(__FILE__) . '/models/Alert.php';
include_once dirname(__FILE__) . '/models/SearchFilter.php';
include_once dirname(__FILE__) . '/models/Paging.php';

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
class Mobile_WS_ListModuleRecords extends Mobile_WS_Controller
{
	function isCalendarModule($module)
	{
		return ($module == 'Events' || $module == 'Calendar');
	}

	function getSearchFilterModel($module, $search)
	{
		return Mobile_WS_SearchFilterModel::modelWithCriterias($module, Zend_JSON::decode($search));
	}

	function getPagingModel(Mobile_API_Request $request)
	{
		$page = $request->get('page', 0);
		return Mobile_WS_PagingModel::modelWithPageStart($page);
	}

	function fetchUserNameById($userId)
	{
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

	function getOwnerIdFromUserId($userId)
	{
		global $adb;

		$query = "SELECT o.ownerid 
				  FROM vtiger_owner o 
				  INNER JOIN vtiger_users u ON o.badge_no = u.user_name 
				  WHERE u.id = ?";

		$result = $adb->pquery($query, array($userId));

		if ($result && $adb->num_rows($result) > 0) {
			return $adb->query_result($result, 0, 'ownerid');
		}
		return null;
	}

	function getOwnerDetails($userId)
	{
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

	function getAcceptedByInfo($recordId, $module)
	{
		global $adb;

		$acceptedBy = '';
		$acceptedDate = '';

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
		}

		return [
			'accepted_by' => $acceptedBy,
			'accepted_date' => $acceptedDate,
			'accepted_by_id' => $modifiedBy ?? ''
		];
	}

	// private function updateAmenitiesStatusInline(&$record)
	// {
	// 	global $adb;

	// 	try {
	// 		$currentTime = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
	// 		$currentDay = strtolower($currentTime->format('l'));
	// 		$currentTimeStr = $currentTime->format('H:i:s');

	// 		$amenitiesSql = "SELECT 
	// 			amenities_startingtime, 
	// 			amenities_endingtime, 
	// 			amenetites_available_days
	// 		FROM vtiger_amenities 
	// 		WHERE amenitiesid = ?";

	// 		$amenitiesResult = $adb->pquery($amenitiesSql, array($record['amenitiesid']));

	// 		$record['amenetites_status'] = 'Closed';

	// 		if ($adb->num_rows($amenitiesResult) > 0) {
	// 			$startTime = $adb->query_result($amenitiesResult, 0, 'amenities_startingtime');
	// 			$endTime = $adb->query_result($amenitiesResult, 0, 'amenities_endingtime');
	// 			$availableDays = $adb->query_result($amenitiesResult, 0, 'amenetites_available_days');

	// 			$startTime24h = $startTime;
	// 			$endTime24h = $endTime;

	// 			// Convert to 12-hour format for the record
	// 			if (!empty($startTime)) {
	// 				$startDateTime = DateTime::createFromFormat('H:i:s', $startTime);
	// 				if ($startDateTime) {
	// 					$record['amenities_startingtime'] = $startDateTime->format('h:i A');
	// 				}
	// 			}

	// 			if (!empty($endTime)) {
	// 				$endDateTime = DateTime::createFromFormat('H:i:s', $endTime);
	// 				if ($endDateTime) {
	// 					$record['amenities_endingtime'] = $endDateTime->format('h:i A');
	// 				}
	// 			}

	// 			$availableDays = str_replace(' |##| ', ',', $availableDays);
	// 			$availableDaysArray = array_map('trim', explode(',', strtolower($availableDays)));

	// 			$isDayAvailable = in_array($currentDay, $availableDaysArray);

	// 			if ($isDayAvailable && !empty($startTime24h) && !empty($endTime24h)) {
	// 				$startDateTime = DateTime::createFromFormat('H:i:s', $startTime24h);
	// 				$endDateTime = DateTime::createFromFormat('H:i:s', $endTime24h);
	// 				$currentDateTime = DateTime::createFromFormat('H:i:s', $currentTimeStr);

	// 				if ($endDateTime < $startDateTime) {
	// 					if ($currentDateTime <= $endDateTime || $currentDateTime >= $startDateTime) {
	// 						$record['amenetites_status'] = 'Open';
	// 					}
	// 				} else {
	// 					if ($currentDateTime >= $startDateTime && $currentDateTime <= $endDateTime) {
	// 						$record['amenetites_status'] = 'Open';
	// 					}
	// 				}
	// 			}
	// 		}
	// 	} catch (Exception $e) {
	// 		error_log("Amenities status update error: " . $e->getMessage());
	// 	}

	// 	return $record;
	// }

	private function updateAmenitiesStatusInline(&$record)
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

			$amenitiesResult = $adb->pquery($amenitiesSql, array($record['amenitiesid']));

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

	private function getHelperAvailableSlots($helperId)
	{
		global $adb, $current_user;

		$timeSlotsQuery = "SELECT domhelp_timeslot FROM vtiger_domestichelp WHERE domestichelpid = ?";
		$timeSlotsResult = $adb->pquery($timeSlotsQuery, [$helperId]);

		$allTimeSlots = [];

		if ($timeSlotsResult && $adb->num_rows($timeSlotsResult) > 0) {
			$helperTimeslots = $adb->query_result($timeSlotsResult, 0, 'domhelp_timeslot');

			if (!empty($helperTimeslots)) {
				$timeslotArray = explode('|##|', $helperTimeslots);
				foreach ($timeslotArray as $slot) {
					$slot = trim($slot);
					if (!empty($slot)) {
						$allTimeSlots[] = $slot;
					}
				}
			}
		}

		// If no time slots found, return empty response
		if (empty($allTimeSlots)) {
			return [
				'available_slots' => [],
				'total_active_slots' => 0,
				'booking_details' => []
			];
		}

		$ownerId = $this->getOwnerIdFromUserId($current_user->id);

		// Get all active bookings for this helper with user details
		$bookingsQuery = "SELECT hfr.booking_timeslot, hfr.owner_id, o.owntenant_name, o.owntenant_mobile,
								hfr.flat_number, hfr.block_number, u.id as user_id, u.user_name, o.badge_no
						FROM vtiger_helper_flat_relation hfr
						LEFT JOIN vtiger_owner o ON hfr.owner_id = o.ownerid
						LEFT JOIN vtiger_users u ON o.badge_no = u.user_name
						WHERE hfr.helper_id = ? AND hfr.status = 1";
		$bookingsResult = $adb->pquery($bookingsQuery, [$helperId]);

		// Parse all booked time slots
		$bookedSlots = [];
		$bookingDetails = [];
		$totalActiveBookings = 0;

		while ($booking = $adb->fetch_array($bookingsResult)) {
			$timeslotString = $booking['booking_timeslot'];
			$ownerIdFromBooking = $booking['owner_id'];
			$userIdFromBooking = $booking['user_id'];

			$individualSlots = [];

			// FIXED: Check for |##| separator first (without spaces), then with spaces, then comma
			if (strpos($timeslotString, '|##|') !== false) {
				$individualSlots = explode('|##|', $timeslotString);
			} else if (strpos($timeslotString, ' |##| ') !== false) {
				$individualSlots = explode(' |##| ', $timeslotString);
			} else if (strpos($timeslotString, ',') !== false) {
				$individualSlots = explode(',', $timeslotString);
			} else {
				$individualSlots = [$timeslotString];
			}

			foreach ($individualSlots as $slot) {
				$slot = trim($slot);
				if (!empty($slot)) {
					if (!isset($bookedSlots[$slot])) {
						$bookedSlots[$slot] = [];
					}

					$bookedSlots[$slot][] = [
						'owner_id' => $userIdFromBooking ?: $ownerIdFromBooking,
						'owner_name' => $booking['owntenant_name'] ?: 'Unknown',
						'mobile' => $booking['owntenant_mobile'] ?: '',
						'flat' => $booking['flat_number'] ?: '',
						'block' => $booking['block_number'] ?: ''
					];
				}
			}
			$bookingDetails[] = [
				'owner_id' => $userIdFromBooking ?: $ownerIdFromBooking,
				'flat' => $booking['flat_number'] ?: '',
				'block' => $booking['block_number'] ?: '',
				'owner' => $booking['owntenant_name'] ?: 'Unknown',
				'mobile' => $booking['owntenant_mobile'] ?: '',
				'timeslot' => $timeslotString
			];

			$totalActiveBookings++;
		}

		$availableSlots = [];
		foreach ($allTimeSlots as $index => $timeSlot) {
			$isBooked = isset($bookedSlots[$timeSlot]);

			$availableSlots[] = [
				'id' => $index + 1,
				'time_slot' => $timeSlot,
				'available' => !$isBooked,
				'booked_by' => $isBooked ? $bookedSlots[$timeSlot] : [],
				'booking_count' => $isBooked ? count($bookedSlots[$timeSlot]) : 0
			];
		}

		return [
			'available_slots' => $availableSlots,
			'total_active_bookings' => $totalActiveBookings,
			'booking_details' => $bookingDetails
		];
	}

	function process(Mobile_API_Request $request)
	{
		global $current_user, $adb;

		$module = $request->get('module');
		$filterId = $request->get('filterid');
		$page = $request->get('page', '1');
		$orderBy = $request->getForSql('orderBy');
		$sortOrder = $request->getForSql('sortOrder');
		$tabFilter = $tabFilter = $request->get('tab_filter', 'pending');
		$selected_date = $request->get('selected_date');

		// Get current user's role
		$currentUserRole = $this->getCurrentUserRole();
		$ownerDetails = null;

		// Only fetch owner details if user is Owner/Tenant
		if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant') {
			$ownerDetails = $this->getOwnerDetails($current_user->id);

			// Log owner details for debugging
			error_log("Owner Details for user {$current_user->id}: " . error_log($ownerDetails, true));
		}


		$moduleModel = Vtiger_Module_Model::getInstance($module);
		$headerFieldModels = $moduleModel->getHeaderViewFieldsList();

		$headerFields = array();
		$fields = array();
		$headerFieldColsMap = array();

		$nameFields = $moduleModel->getNameFields();
		$listViewGeneralisedModules = [
			'ServiceOrders',
			'StockTransferOrders',
			'Invoice',
			'DeliveryNotes',
			'Visitors',
			'ReturnSaleOrders',
			'BankGuarantee',
			'Equipment',
			'EquipmentAvailability',
			'ServiceReports',
			'RecommissioningReports',
			'Documents',
			'HelpDesk',
			'Notice',
			'WaterTank',
			'EmergencyDir',
			'Users',
			'ServiceEngineer',
			'Inout',
			'DomesticHelp',
			'GatePass',
			'CustomerCare',
			'PaymentDetail',
			'Resident',
			'BuyAndSell',
			'Poll',
			'Scanner',
			'Patrolling',
			'GuardDir',
			'Booking',
			'Amenities',
			'InfraEmployee',
			'Vendors',
			'GuestApproval',
			'DeliveryApproval',
			'SosAlert'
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

		if ($module == 'SosAlert') {
			// Add required SOS fields to header
			$sosRequiredFields = ['sos_status', 'assigned_user_id', 'modifiedby'];

			foreach ($sosRequiredFields as $requiredField) {
				if (!in_array($requiredField, $headerFields)) {
					$headerFields[] = $requiredField;

					// Add to fields array as well
					if ($requiredField == 'modifiedby') {
						// modifiedby is a system field, handle separately
						$fields[] = array(
							'name' => $requiredField,
							'label' => 'Modified By',
							'fieldType' => 'reference',
							'referesTo' => array('Users')
						);
					} else {
						$fieldModel = $moduleModel->getField($requiredField);
						if ($fieldModel) {
							$fieldType = $fieldModel->getFieldDataType();
							if ($fieldType == 'reference') {
								$fields[] = array(
									'name' => $requiredField,
									'label' => vtranslate($fieldModel->get('label'), $module),
									'fieldType' => $fieldType,
									'referesTo' => $fieldModel->getReferenceList()
								);
							} else {
								$fields[] = array(
									'name' => $requiredField,
									'label' => vtranslate($fieldModel->get('label'), $module),
									'fieldType' => $fieldType
								);
							}
						}
					}
				}
			}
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


		if ($module == 'Patrolling') {
			global $site_URL;
			$selectedDate = isset($_REQUEST['selected_date']) ? $_REQUEST['selected_date'] : null;

			// Convert format from '15 May 2025' to 'Y-m-d' if needed
			if ($selectedDate) {
				$dateObj = DateTime::createFromFormat('d M Y', $selectedDate);
				if ($dateObj) {
					$selectedDate = $dateObj->format('Y-m-d');
				}
			}

			$page = isset($page) ? (int)$page : 1;
			$pageLimit = isset($pageLimit) ? (int)$pageLimit : 10;
			$offset = ($page - 1) * $pageLimit;

			// Build WHERE clause
			$conditions = "vtiger_crmentity.deleted = 0";
			$params = array();

			if (!empty($selectedDate)) {
				$conditions .= " AND vtiger_patrolling.patrol_date = ?";
				$params[] = $selectedDate;
			}

			$getpollidQuery = "SELECT vtiger_patrolling.*, vtiger_crmentity.modifiedtime 
							FROM vtiger_patrolling 
							INNER JOIN vtiger_crmentity ON vtiger_patrolling.patrollingid = vtiger_crmentity.crmid 
							WHERE $conditions 
							ORDER BY vtiger_crmentity.modifiedtime DESC 
							LIMIT $pageLimit OFFSET $offset";

			$result = $adb->pquery($getpollidQuery, $params);

			$countQuery = "SELECT COUNT(*) AS total 
						FROM vtiger_patrolling 
						INNER JOIN vtiger_crmentity ON vtiger_patrolling.patrollingid = vtiger_crmentity.crmid 
						WHERE $conditions";

			$countResult = $adb->pquery($countQuery, $params);
			$totalCount = $adb->query_result($countResult, 0, 'total');
			$moreRecords = (($page * $pageLimit) < $totalCount);

			$records = array();
			if ($adb->num_rows($result) > 0) {
				while ($row = $adb->fetch_array($result)) {
					$record = array();
					$patrollingId = $row['patrollingid'];

					$record['Patrollingid'] = '156x' . $patrollingId;
					$record['patrolling_id'] = $row['patrolling_id'];

					// Format times
					$start = DateTime::createFromFormat('H:i:s', $row['starttime']);
					$end = DateTime::createFromFormat('H:i:s', $row['endtime']);
					$record['StartTime'] = $start ? $start->format('h:i A') : '';
					$record['EndTime'] = $end ? $end->format('h:i A') : '';

					$record['patrol_date'] = date('d M Y', strtotime($row['patrol_date']));
					$record['patrol_guard'] = $row['guarddirid'];
					$record['patrolling_status'] = $row['patrolling_status'];
					$record['patrolling_route'] = $row['patrolling_route'];
					$record['patrol_duration'] = $row['patrol_duration'];

					$record['patrol_pic'] = $row['patrol_pic'];

					$attachmentResult = $adb->pquery(
						'SELECT attachmentsid FROM vtiger_seattachmentsrel WHERE crmid = ?',
						array($patrollingId)
					);

					$attachments = array();
					if ($adb->num_rows($attachmentResult) > 0) {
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

								// Check if this is a patrol image
								if (stripos($subject, 'patrol_pic') !== false) {
									$doc_url = $site_URL . '/' . $path . $attachmentsid . '_' . $storedname;
									$attachments[] = $doc_url;

									if (empty($record['patrol_pic'])) {
										$record['patrol_pic'] = $doc_url;
									}
								}
							}
						}
					}


					$records[] = $record;
				}
			}

			$response = new Mobile_API_Response();
			$response->setResult(array(
				'records' => $records,
				'selectedFilter' => $filterId,
				'records_per_page' => $pageLimit,
				'moreRecords' => $moreRecords,
				'orderBy' => 'modifiedtime',
				'sortOrder' => 'DESC',
				'page' => $page
			));

			$response->setApiSucessMessage('Successfully Fetched Data');
			return $response;
		}

		// if ($module == 'Poll') {
		// 	global $adb;
		// 	// $getpollidQuery = "SELECT * FROM vtiger_poll INNER JOIN vtiger_crmentity  ON vtiger_poll.pollid =  vtiger_crmentity.crmid WHERE deleted = 0 ORDER BY vtiger_crmentity.modifiedtime DESC";
		// 	// $params = array();
		// 	// $result = $adb->pquery($getpollidQuery, $params);


		// 	$page = isset($page) ? (int)$page : 1;
		// 	$pageLimit = isset($pageLimit) ? (int)$pageLimit : 10;
		// 	$offset = ($page - 1) * $pageLimit;

		// 	// Main paginated query
		// 	$getpollidQuery = "SELECT * FROM vtiger_poll 
		// 						INNER JOIN vtiger_crmentity ON vtiger_poll.pollid = vtiger_crmentity.crmid 
		// 						WHERE vtiger_crmentity.deleted = 0 
		// 						ORDER BY vtiger_crmentity.modifiedtime DESC 
		// 						LIMIT $pageLimit OFFSET $offset";

		// 	$result = $adb->pquery($getpollidQuery, array());
		// 	// print_r($result);die();

		// 	// Count total records for "moreRecords"
		// 	$countQuery = "SELECT COUNT(*) AS total FROM vtiger_poll 
		// 					INNER JOIN vtiger_crmentity ON vtiger_poll.pollid = vtiger_crmentity.crmid 
		// 					WHERE vtiger_crmentity.deleted = 0";

		// 	$countResult = $adb->pquery($countQuery, array());
		// 	$totalCount = $adb->query_result($countResult, 0, 'total');
		// 	$moreRecords = (($page * $pageLimit) < $totalCount);


		// 	$records = array();
		// 	if ($adb->num_rows($result) > 0) {
		// 		while ($row = $adb->fetch_array($result)) {
		// 			$record = array();

		// 			// Set the module-specific ID format
		// 			$record['pollid'] = '118x' . $row['pollid'];

		// 			// Add other fields
		// 			$record['poll_no'] = $row['poll_no'];
		// 			$record['poll_topic'] = $row['poll_topic'];
		// 			$record['poll_description'] = $row['poll_description'];
		// 			$record['poll_type'] = $row['poll_type'];
		// 			$record['poll_status'] = $row['poll_status'];
		// 			$startdate = $row['pollstart_date'];
		// 			$enddate = $row['pollend_date'];
		// 			$date1 = $startdate; // Original date
		// 			$date2 = $enddate;
		// 			$formattedDate1 = date('d M Y', strtotime($date1)); // Convert format
		// 			$formattedDate2 = date('d M Y', strtotime($date2));
		// 			// echo $formattedDate1;
		// 			// echo $formattedDate2;
		// 			$record['pollstart_date'] = $formattedDate1;
		// 			$record['pollend_date'] = $formattedDate2;
		// 			$record['start_time'] = $row['poll_image_starttime'];
		// 			$record['end_time'] = $row['poll_image_endtime'];
		// 			$record['like_count'] = $row['like_count'];
		// 			$record['poll_image_uploadchk'] = $row['poll_image_uploadchk'];

		// 			// Add to records array
		// 			$records[] = $record;
		// 		}
		// 	}

		// 	$response = new Mobile_API_Response();
		// 	$response->setResult(array(
		// 		'records' => $records,
		// 		'selectedFilter' => $filterId,
		// 		'records_per_page' => $pageLimit,
		// 		'moreRecords' => $moreRecords,
		// 		'orderBy' => 'modifiedtime',
		// 		'sortOrder' => 'DESC',
		// 		'page' => $page
		// 	));

		// 	$response->setApiSucessMessage('Successfully Fetched Data');
		// 	return $response;
		// }

		if ($module == 'Poll') {
			global $adb;
			
			// Get current user role
			$currentUserRole = $this->getCurrentUserRole();
			
			$page = isset($page) ? (int)$page : 1;
			$pageLimit = isset($pageLimit) ? (int)$pageLimit : 10;
			$offset = ($page - 1) * $pageLimit;

			// Build WHERE clause based on user role
			$whereClause = "WHERE vtiger_crmentity.deleted = 0";
			$params = array();
			
			// If user is tenant, exclude election type polls
			if (strtolower($currentUserRole) == 'tenant') {
				$whereClause .= " AND vtiger_poll.poll_type != ?";
				$params[] = 'election';
			}

			// Main paginated query
			$getpollidQuery = "SELECT * FROM vtiger_poll 
								INNER JOIN vtiger_crmentity ON vtiger_poll.pollid = vtiger_crmentity.crmid 
								$whereClause
								ORDER BY vtiger_crmentity.modifiedtime DESC 
								LIMIT $pageLimit OFFSET $offset";

			$result = $adb->pquery($getpollidQuery, $params);

			// Count total records for "moreRecords" with same filter
			$countQuery = "SELECT COUNT(*) AS total FROM vtiger_poll 
							INNER JOIN vtiger_crmentity ON vtiger_poll.pollid = vtiger_crmentity.crmid 
							$whereClause";

			$countResult = $adb->pquery($countQuery, $params);
			$totalCount = $adb->query_result($countResult, 0, 'total');
			$moreRecords = (($page * $pageLimit) < $totalCount);

			$records = array();
			if ($adb->num_rows($result) > 0) {
				while ($row = $adb->fetch_array($result)) {
					$record = array();

					// Set the module-specific ID format
					$record['pollid'] = '118x' . $row['pollid'];

					// Add other fields
					$record['poll_no'] = $row['poll_no'];
					$record['poll_topic'] = $row['poll_topic'];
					$record['poll_description'] = $row['poll_description'];
					$record['poll_type'] = $row['poll_type'];
					$record['poll_status'] = $row['poll_status'];
					$startdate = $row['pollstart_date'];
					$enddate = $row['pollend_date'];
					$date1 = $startdate; // Original date
					$date2 = $enddate;
					$formattedDate1 = date('d M Y', strtotime($date1)); // Convert format
					$formattedDate2 = date('d M Y', strtotime($date2));
					$record['pollstart_date'] = $formattedDate1;
					$record['pollend_date'] = $formattedDate2;
					$record['start_time'] = $row['poll_image_starttime'];
					$record['end_time'] = $row['poll_image_endtime'];
					$record['like_count'] = $row['like_count'];
					$record['poll_image_uploadchk'] = $row['poll_image_uploadchk'];

					// Add to records array
					$records[] = $record;
				}
			}

			$response = new Mobile_API_Response();
			$response->setResult(array(
				'records' => $records,
				'selectedFilter' => $filterId,
				'records_per_page' => $pageLimit,
				'moreRecords' => $moreRecords,
				'orderBy' => 'modifiedtime',
				'sortOrder' => 'DESC',
				'page' => $page
			));

			$response->setApiSucessMessage('Successfully Fetched Data');
			return $response;
		}

		if ($module == 'GuardDir') {
			global $adb, $current_user;

			if (empty($filterId)) {
				$customView = new CustomView($module);
				$filterId = $customView->getViewId($module);
			}

			$today = date('Y-m-d');

			$guardQuery = "SELECT gd.guarddirid, gd.guarddir_name, gd.guarddir_mobile, gd.badge_no, gd.guard_block, gd.no_of_patrolling, cr.createdtime 
						FROM vtiger_guarddir gd 
						INNER JOIN vtiger_crmentity cr ON cr.crmid = gd.guarddirid 
						WHERE cr.deleted = 0 
						ORDER BY cr.createdtime DESC";
			$guardResult = $adb->pquery($guardQuery, array());

			$records = array();
			while ($guardRow = $adb->fetch_array($guardResult)) {
				$guarddirId = $guardRow['guarddirid'];
				$guardName = $guardRow['guarddir_name'];
				$guardMobile = $guardRow['guarddir_mobile'];
				$guardBadge = $guardRow['badge_no'];
				$guardBlock = $guardRow['guard_block'];

				// Get patrol count for today
				$patrolQuery = "SELECT COUNT(patrollingid) as patrol_count 
								FROM vtiger_patrolling 
								INNER JOIN vtiger_crmentity  cr ON cr.crmid = vtiger_patrolling.patrollingid
								WHERE guarddirid = ? AND patrol_date = ? AND cr.deleted = 0";
				$patrolResult = $adb->pquery($patrolQuery, array($guarddirId, $today));
				$todayPatrolCount = 0;

				if ($adb->num_rows($patrolResult) > 0) {
					$todayPatrolCount = $adb->query_result($patrolResult, 0, 'patrol_count');
				}

				// Get latest patrol details for duration
				$latestPatrolQuery = "SELECT patrol_duration 
									FROM vtiger_patrolling 
									WHERE guarddirid = ? 
									ORDER BY patrol_date DESC, endtime DESC 
									LIMIT 1";
				$latestPatrolResult = $adb->pquery($latestPatrolQuery, array($guarddirId));

				$lastPatrolDuration = '0 mins';

				if ($adb->num_rows($latestPatrolResult) > 0) {
					$lastPatrolDuration = $adb->query_result($latestPatrolResult, 0, 'patrol_duration') ?: '0 mins';
				}

				// Get current record's patrolling status based on createdtime
				$currentPatrolStatusQuery = "SELECT patrolling_status 
											FROM vtiger_patrolling INNER JOIN vtiger_crmentity cr ON cr.crmid = vtiger_patrolling.patrollingid
											WHERE guarddirid = ? 
											ORDER BY createdtime DESC 
											LIMIT 1";
				$currentPatrolStatusResult = $adb->pquery($currentPatrolStatusQuery, array($guarddirId));

				$patrolStatus = '';
				if ($adb->num_rows($currentPatrolStatusResult) > 0) {
					$patrolStatus = $adb->query_result($currentPatrolStatusResult, 0, 'patrolling_status');
				}
				// print_r($patrolStatus);die;

				// Get login status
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
					'guarddir_mobile' => $guardMobile ?: 'Not available',
					'guard_block' => $guardBlock ?: 'Common Area',
					'message' => "Send Message",
					'today_patrols' => $todayPatrolCount,
					'last_patrol_duration' => $lastPatrolDuration,
					'status' => $patrolStatus
				);

				$records[] = $record;
			}

			$pagingModel = new Vtiger_Paging_Model();
			$pageLimit = $pagingModel->getPageLimit();

			$moreRecords = false;
			if (count($records) > $pageLimit) {
				$moreRecords = true;
				array_pop($records);
			}

			$response = new Mobile_API_Response();
			$response->setResult(array(
				'records' => $records,
				'selectedFilter' => $filterId,
				'records_per_page' => $pageLimit,
				'moreRecords' => $moreRecords,
				'orderBy' => $orderBy,
				'sortOrder' => $sortOrder,
				'page' => $page ?: '1'
			));
			$response->setApiSucessMessage('Successfully Fetched Patrol Data');
			return $response;
		}

		if ($module == 'DomesticHelp') {
			global $current_user, $adb, $site_URL;

			// Process search_params if provided
			$searchConditions = "";
			$searchParams = array();

			if (!empty($request->get('search_params'))) {
				$searchParamsJson = json_decode($request->get('search_params'));
				if (empty($searchParamsJson)) {
					$searchParamsJson = [];
				}
				if (empty($searchParamsJson) && !empty($request->get('search_params'))) {
					$response = new Mobile_API_Response();
					$response->setError(100, "Invalid search_params Format ");
					return $response;
				}

				$whereConditions = array();
				foreach ($searchParamsJson as $searchParam) {
					if (is_array($searchParam) && count($searchParam) >= 3) {
						$fieldName = $searchParam[0];
						$operator = $searchParam[1];
						$value = $searchParam[2];

						$fieldMapping = array(
							'domhelp_type' => 'dh.domhelp_type'
						);

						if (isset($fieldMapping[$fieldName])) {
							$dbField = $fieldMapping[$fieldName];

							switch ($operator) {
								case 'e': // equals
									$whereConditions[] = "$dbField = ?";
									$searchParams[] = $value;
									break;
							}
						}
					}
				}

				if (!empty($whereConditions)) {
					$searchConditions = " AND " . implode(" AND ", $whereConditions);
				}
			}

			$baseQuery = "SELECT DISTINCT 
								dh.*,
								ce.createdtime,
								ce.modifiedtime,
								GROUP_CONCAT(DISTINCT CONCAT(sb.blockname, ':', sf.platname) SEPARATOR '||') as service_locations
							FROM vtiger_domestichelp dh
							INNER JOIN vtiger_crmentity ce ON ce.crmid = dh.domestichelpid";

			if (empty($filterId)) {
				$customView = new CustomView($module);
				$filterId = $customView->getViewId($module);
			}

			// Get current user's role and details
			$roleId = $current_user->roleid;
			$roleQuery = "SELECT rolename FROM vtiger_role WHERE roleid = ?";
			$roleResult = $adb->pquery($roleQuery, array($roleId));

			if (!$roleResult || $adb->num_rows($roleResult) == 0) {
				error_log("Error: Role not found for Role ID: $roleId");
				return new Mobile_API_Response(['error' => 'Role information not found']);
			}

			$roleName = $adb->query_result($roleResult, 0, 'rolename');

			// Handle listing for Owner/Tenant
			if ($roleName === 'Owner' || $roleName === 'Tenant') {

				$ownerId = $this->getOwnerIdFromUserId($current_user->id);

				if (!$ownerId) {
					error_log("Error: Owner ID not found for User ID: " . $current_user->id);
					return new Mobile_API_Response(['error' => 'Owner information not found']);
				}

				// Get view type from request (default: all_services)
				$viewType = $request->get('view_type', 'all_services');
				$records = array();

				if ($viewType === 'my_services') {
					// Query for my services 
					$helperQuery = "
						SELECT DISTINCT 
							dh.*,
							ce.createdtime,
							ce.modifiedtime,
							GROUP_CONCAT(DISTINCT CONCAT(sb.blockname, ':', sf.platname) SEPARATOR '||') as service_locations
						FROM vtiger_domestichelp dh
						INNER JOIN vtiger_crmentity ce ON ce.crmid = dh.domestichelpid
						INNER JOIN vtiger_helper_flat_relation hfr ON dh.domestichelpid = hfr.helper_id
						LEFT JOIN vtiger_socblocks sb ON hfr.block_number = sb.blockname
						LEFT JOIN vtiger_plat sf ON hfr.flat_number = sf.platname
						WHERE hfr.status = 1 
							AND ce.deleted = 0
							AND dh.domhelp_approval_status = 'Accepted'
							AND hfr.owner_id = ?"
						. $searchConditions . "
						GROUP BY dh.domestichelpid
						ORDER BY ce.modifiedtime DESC";
					$params = array_merge(array($ownerId), $searchParams);
				} else {
					// Query for all services 
					$helperQuery = "
						SELECT DISTINCT 
							dh.*,
							ce.createdtime,
							ce.modifiedtime,
							GROUP_CONCAT(DISTINCT CONCAT(sb.blockname, ':', sf.platname) SEPARATOR '||') as service_locations,
							MAX(CASE WHEN hfr.owner_id = ? THEN 1 ELSE 0 END) as is_added
						FROM vtiger_domestichelp dh
						INNER JOIN vtiger_crmentity ce ON ce.crmid = dh.domestichelpid
						LEFT JOIN vtiger_helper_flat_relation hfr ON dh.domestichelpid = hfr.helper_id AND hfr.status = 1
						LEFT JOIN vtiger_socblocks sb ON hfr.block_number = sb.blockname
						LEFT JOIN vtiger_plat sf ON hfr.flat_number = sf.platname
						WHERE ce.deleted = 0 
							AND dh.domhelp_approval_status = 'Accepted'"
						. $searchConditions . "
						GROUP BY dh.domestichelpid
						ORDER BY ce.createdtime DESC";
					$params = array_merge(array($ownerId), $searchParams);
				}
			} else if ((strtolower($roleName) === 'security supervisor') || $roleName === 'Facility Manager') {
				// Security Supervisor can see all domestic helps regardless of approval status
				$helperQuery = $baseQuery . "
					LEFT JOIN vtiger_helper_flat_relation hfr ON dh.domestichelpid = hfr.helper_id AND hfr.status = 1
					LEFT JOIN vtiger_socblocks sb ON hfr.block_number = sb.blockname
					LEFT JOIN vtiger_plat sf ON hfr.flat_number = sf.platname
					WHERE ce.deleted = 0
					AND dh.domhelp_approval_status IN ('Accepted', 'Pending')"
					. $searchConditions . "
					GROUP BY dh.domestichelpid
					ORDER BY ce.createdtime DESC";
				$params = $searchParams;
			} else {
				// Query for other roles - show all approved domestic helps
				$helperQuery = $baseQuery . "
					LEFT JOIN vtiger_helper_flat_relation hfr ON dh.domestichelpid = hfr.helper_id AND hfr.status = 1
					LEFT JOIN vtiger_socblocks sb ON hfr.block_number = sb.blockname
					LEFT JOIN vtiger_plat sf ON hfr.flat_number = sf.platname
					WHERE ce.deleted = 0 
						AND dh.domhelp_approval_status = 'Accepted'"
					. $searchConditions . "
					GROUP BY dh.domestichelpid
					ORDER BY ce.createdtime DESC";
				$params = $searchParams;
			}

			// Process the results
			$helperResult = $adb->pquery($helperQuery, $params);
			if (!$helperResult) {
				error_log("Error executing helper query: " . $adb->database->ErrorMsg());
				return new Mobile_API_Response(['error' => 'Database error occurred']);
			}

			$records = array();
			while ($row = $adb->fetch_array($helperResult)) {
				$helperId = $row['domestichelpid'];

				// Skip non-accepted records for non-privileged roles
				if (
					(strtolower($roleName) !== 'security supervisor' && $roleName !== 'Facility Manager') &&
					(!isset($row['domhelp_approval_status']) || $row['domhelp_approval_status'] != 'Accepted')
				) {
					continue;
				}

				$serviceLocations = array();
				if (!empty($row['service_locations'])) {
					$locations = explode('||', $row['service_locations']);
					$userLocations = array();
					$otherLocations = array();

					// Get current user's block information if helper is added
					$userBlock = null;
					if ((bool)$row['is_added'] && $ownerId) {
						// Get user's block from helper_flat_relation
						$userBlockQuery = "SELECT hfr.block_number 
										FROM vtiger_helper_flat_relation hfr
										LEFT JOIN vtiger_owner o ON hfr.owner_id = o.ownerid
										LEFT JOIN vtiger_users u ON o.badge_no = u.user_name
										WHERE hfr.helper_id = ? AND u.id = ? AND hfr.status = 1 
										LIMIT 1";
						$userBlockResult = $adb->pquery($userBlockQuery, array($helperId, $current_user->id));

						if ($userBlockResult && $adb->num_rows($userBlockResult) > 0) {
							$userBlock = $adb->query_result($userBlockResult, 0, 'block_number');
						}
					}

					foreach ($locations as $location) {
						list($block, $flat) = explode(':', $location);
						$locationArray = array(
							'block' => $block,
							'flat' => $flat
						);

						// If helper is added and this location matches user's block, prioritize it
						if ($userBlock && $block === $userBlock) {
							$userLocations[] = $locationArray;
						} else {
							$otherLocations[] = $locationArray;
						}
					}

					$serviceLocations = array_merge($userLocations, $otherLocations);
				}

				// Get attachments
				$attachmentResult = $adb->pquery(
					'SELECT attachmentsid FROM vtiger_seattachmentsrel WHERE crmid = ?',
					array($helperId)
				);

				$attachments = array();
				if ($adb->num_rows($attachmentResult) > 0) {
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

							if (stripos($subject, 'domhelp_pic') !== false) {
								$doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
								$attachments[] = $doc_url;
							}
						}
					}
				}

				// Get helper's current status from inout table with additional details
				$inoutQuery = "
						SELECT vi.*, vc.createdtime, vc.modifiedtime, vu.user_name as created_user_id 
						FROM vtiger_inout vi 
						INNER JOIN vtiger_crmentity vc ON vc.crmid = vi.inoutid 
						LEFT JOIN vtiger_users vu ON vu.id = vc.smcreatorid 
						WHERE vc.deleted = 0 
							AND vi.domestichelpid = ? 
							AND vi.inout_date = CURDATE()
						ORDER BY vi.inout_date DESC, vi.inout_allow_in_time DESC";

				$inoutResult = $adb->pquery($inoutQuery, array($helperId));
				$inoutDetails = array();

				while ($inoutRow = $adb->fetch_array($inoutResult)) {
					$inoutRecord = array(
						'inout_id' => '95x' . $inoutRow['inoutid'],
						'inout_allow_in_time' => $inoutRow['inout_allow_in_time'] ? date('h:i A', strtotime($inoutRow['inout_allow_in_time'])) : null,
						'inout_allow_out_time' => $inoutRow['inout_allow_out_time'] ? date('h:i A', strtotime($inoutRow['inout_allow_out_time'])) : null
					);
					$inoutDetails[] = $inoutRecord;
				}

				$availabilityInfo = $this->getHelperAvailableSlots($helperId);

				// Build the record
				$record = array(
					'id' => '93x' . $helperId,
					'domhelp_name' => $row['domhelp_name'],
					'domhelp_number' => $row['domhelp_number'],
					'domhelp_type' => $row['domhelp_type'],
					'domhelp_no' => $row['domhelp_no'],
					'domhelp_approval_status' => $row['domhelp_approval_status'],
					'service_locations' => $serviceLocations,
					'inout_details' => $inoutDetails,
					'is_added' => (bool)$row['is_added'],
					'createdtime' => $this->formatDateTime($row['createdtime']),
					'modifiedtime' => $this->formatDateTime($row['modifiedtime']),
					'domestichelpid' => $helperId,
					'doc_url' => !empty($attachments) ? $attachments : null,
					'time_slots' => $availabilityInfo['available_slots'],
					'total_active_bookings' => $availabilityInfo['total_active_bookings'],
					'booking_details' => $availabilityInfo['booking_details']
				);

				$records[] = $record;
			}

			$pagingModel = new Vtiger_Paging_Model();
			$pageLimit = $pagingModel->getPageLimit();

			$moreRecords = false;
			if (count($records) > $pageLimit) {
				$moreRecords = true;
				array_pop($records);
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
		$records = array();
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
			if (empty($searchParams) && !empty($request->get('search_params'))) {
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
		error_log(error_log($listViewEntries, true));

		if (empty($filterId)) {
			$customView = new CustomView($module);
			$filterId = $customView->getViewId($module);
		}


		if ($listViewEntries) {
			$moduleWSID = Mobile_WS_Utils::getEntityModuleWSId($module);
			$dateFields = $this->getDateFields($fields);
			$referenceFieldsWithCode = $this->getReferenceFields($fields);
			$referenceFields = array_keys($referenceFieldsWithCode);
			$multiPicklistFields = $this->getMultiPickListFields($fields);
			$focusObj = CRMEntity::getInstance($module);
			$moduleIdColumn = $focusObj->table_index;
			global $site_URL, $adb, $current_user;

			// Get current user's role and owner details
			$currentUserRole = $this->getCurrentUserRole();
			$ownerDetails = null;
			if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant') {
				$ownerDetails = $this->getOwnerDetails($current_user->id);
				// print_r($ownerDetails);die();
				if (empty($ownerDetails['block']) || empty($ownerDetails['society']) || empty($ownerDetails['society_name'])) {
					// Log warning for debugging
					error_log("Owner details incomplete for user ID: " . $current_user->id);
				}
			}
			$currentUserId = $current_user->id;

			foreach ($listViewEntries as $index => $listViewEntryModel) {

				$data = $listViewEntryModel->getRawData();
				if ((isset($data['posterapproval_status']) && $data['posterapproval_status'] === 'Rejected') ||
					(isset($data['domhelp_approval_status']) && $data['domhelp_approval_status'] === 'Rejected') || (isset($data['wt_approval_status']) && $data['wt_approval_status'] === 'Rejected')
				) {
					continue;
				}

				if ($module == 'DeliveryApproval') {
					if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant') {
						$ownerDetails = $this->getOwnerDetails($current_user->id);
						// print_r($ownerDetails);die();

						// Check if user has valid owner details
						if (empty($ownerDetails['block_id']) || empty($ownerDetails['society_id'])) {
							continue;
						}

						$locationMatch = false;

						// Check if delivery record matches user's location
						if (isset($data['delivery_rel_block']) && isset($data['delivery_rel_society'])) {

							$recordBlock = trim($data['delivery_rel_block']);
							$recordSociety = trim($data['delivery_rel_society']);
							$recordRole = $data['resident_role'];

							if (
								$recordBlock === $ownerDetails['block_id'] &&
								$recordSociety === $ownerDetails['society_id'] && $recordRole === $currentUserRole
							) {
								$locationMatch = true;
							}
						}

						if (!$locationMatch) {
							continue;
						}
					}

					if (
						isset($data['approval_status']) &&
						($data['approval_status'] === 'Delivered At Gate' || $data['approval_status'] === 'Rejected')
					) {
						continue;
					}

					if (
						isset($data['approval_status']) &&
						!in_array($data['approval_status'], ['Pending', 'Accepted'])
					) {
						continue;
					}

					if (isset($data['delivery_gate']) && $data['delivery_gate'] != '0') {
						continue;
					}

					$recordId = $data[$moduleIdColumn];

					// Check if inout details exist with BOTH allow_in_time AND allow_out_time
					$inoutQuery = "
					SELECT vi.*
					FROM vtiger_inout vi
					INNER JOIN vtiger_crmentity vc ON vc.crmid = vi.inoutid
					WHERE vc.deleted = 0
						AND vi.deliveryapprovalid = ?
						AND vi.inout_date = CURDATE()
						AND vi.inout_allow_in_time IS NOT NULL
						AND vi.inout_allow_out_time IS NOT NULL";

					$inoutResult = $adb->pquery($inoutQuery, array($recordId));

					// If inout records exist with BOTH allow_in_time AND allow_out_time, skip this record
					if ($adb->num_rows($inoutResult) > 0) {
						continue;
					}
				}

				if ($module == 'GuestApproval') {
					// Existing Security Supervisor filtering
					if ($currentUserRole === 'Security Supervisor' && $module === 'GuestApproval') {
						$approvalStatus = isset($data['guest_approval_status']) ? $data['guest_approval_status'] : '';

						if (
							($tabFilter === 'pending' && $approvalStatus !== 'Pending') ||
							($tabFilter === 'past' && $approvalStatus !== 'Accepted') ||
							($tabFilter === 'denied' && $approvalStatus !== 'Rejected')
						) {
							continue;
						}
					}

					// Owner/Tenant role filtering for GuestApproval
					if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant') {
						$ownerDetails = $this->getOwnerDetails($current_user->id);
						// print_r($ownerDetails);die();

						// Check if user has valid owner details
						if (empty($ownerDetails['block_id']) || empty($ownerDetails['society_id'])) {
							continue; // Skip if owner details are incomplete
						}

						$locationMatch = false;

						// Check if guest record matches user's location
						if (isset($data['guest_block']) && isset($data['guest_society'])) {
							$recordBlock = trim($data['guest_block']);
							$recordSociety = trim($data['guest_society']);
							$recordRole = $data['resident_role'];

							// Match block and society
							if (
								$recordBlock === $ownerDetails['block_id'] &&
								$recordSociety === $ownerDetails['society_id'] && $recordRole === $currentUserRole
							) {
								$locationMatch = true;
							}
						}

						// Skip record if location doesn't match
						if (!$locationMatch) {
							continue;
						}
					}
				}

				$id = $data[$moduleIdColumn];

				if ($module == 'Amenities') {
					$viewType = $request->get('view_type', 'all_bookings');

					// If my_bookings view is selected, only show records created by current user
					if ($viewType === 'my_bookings') {
						if (!isset($data['smcreatorid'])) {
							$creatorResult = $adb->pquery(
								"SELECT smcreatorid FROM vtiger_crmentity WHERE crmid = ?",
								array($id)
							);
							if ($creatorResult && $adb->num_rows($creatorResult) > 0) {
								$data['smcreatorid'] = $adb->query_result($creatorResult, 0, 'smcreatorid');
							}
						}

						// Skip if not created by current user
						if (!isset($data['smcreatorid']) || $data['smcreatorid'] != $currentUserId) {
							continue;
						}
					}

					// Get QR code ID using the same approach as getSocietyAddress()
					$qrcodesql = 'SELECT a.accountid, q.qrcodeid FROM vtiger_account a
								  INNER JOIN vtiger_qrcode q ON q.accountid = a.accountid 
								  ORDER BY a.accountid DESC 
								  LIMIT 1';

					$sqlResult = $adb->pquery($qrcodesql, []);
					if ($sqlResult && $adb->num_rows($sqlResult) > 0) {
						$qrcode = $adb->query_result($sqlResult, 0, 'qrcodeid');

						$data['qrcodeid'] = '105x' . $qrcode;
					}

					$this->updateAmenitiesStatusInline($data);
				}

				if ($module == 'SosAlert') {
					// Owner/Tenant role filtering for SOS Alert
					if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant') {
						$skipRecord = true;

						// Check if owner details are available
						if (!empty($ownerDetails)) {
							// Match by block and flat
							if (!empty($data['sos_related_block']) && !empty($data['sos_related_flat'])) {
								$sosBlock = trim($data['sos_related_block']);
								$sosFlat = trim($data['sos_related_flat']);
								$userBlock = trim($ownerDetails['block_id']);
								$userFlat = trim($ownerDetails['society_id']); // This seems to be flat ID based on your structure

								// Allow access if same block and flat
								if ($sosBlock === $userBlock && $sosFlat === $userFlat) {
									$skipRecord = false;
									error_log("SOS Alert Access Granted - Same Block/Flat: Block($sosBlock==$userBlock), Flat($sosFlat==$userFlat)");
								}
								// // Alternative: Allow access if same block (for block-level visibility)
								// else if ($sosBlock === $userBlock) {
								// 	$skipRecord = false;
								// 	error_log("SOS Alert Access Granted - Same Block: Block($sosBlock==$userBlock)");
								// }
							}

							// Additional check: Allow access if SOS was raised by the same user
							if ($skipRecord && !empty($data['sos_ownername'])) {
								$currentUserName = strtolower(trim($this->fetchUserNameById($currentUserId)));
								$sosOwnerName = strtolower(trim($data['sos_ownername']));

								// Flexible matching similar to PaymentDetail
								if (
									$sosOwnerName === $currentUserName ||
									strpos($sosOwnerName, $currentUserName) !== false ||
									strpos($currentUserName, $sosOwnerName) !== false
								) {
									$skipRecord = false;
									error_log("SOS Alert Access Granted - Same Owner: $sosOwnerName matches $currentUserName");
								} else {
									// Try first name matching
									$userFirstName = explode(' ', $currentUserName)[0];
									$sosFirstName = explode(' ', $sosOwnerName)[0];
									if ($userFirstName === $sosFirstName && strlen($userFirstName) > 2) {
										$skipRecord = false;
										error_log("SOS Alert Access Granted - First Name Match: $userFirstName");
									}
								}
							}
						}

						// Skip this record if access is not granted
						if ($skipRecord) {
							error_log("SOS Alert Access Denied for user ID: $currentUserId, SOS ID: $id");
							continue;
						}
					}
				}

				if ($module == 'PaymentDetail') {
					// Owner role filtering
					if ($currentUserRole === 'Owner') {
						$currentUserName = strtolower(trim($this->fetchUserNameById($currentUserId)));
						$nameFound = false;

						if (isset($data['payee_name']) && !empty($data['payee_name'])) {
							$payeeName = strtolower(trim($data['payee_name']));

							// Flexible matching for Owner role
							if (
								$payeeName === $currentUserName ||
								strpos($payeeName, $currentUserName) !== false ||
								strpos($currentUserName, $payeeName) !== false
							) {
								$nameFound = true;
							} else {
								$userFirstName = explode(' ', $currentUserName)[0];
								$payeeFirstName = explode(' ', $payeeName)[0];
								if ($userFirstName === $payeeFirstName && strlen($userFirstName) > 2) {
									$nameFound = true;
								}
							}
						}

						if (!$nameFound) {
							continue;
						}
					}

					// Tenant role filtering
					if ($currentUserRole === 'Tenant') {
						$currentUserName = strtolower(trim($this->fetchUserNameById($currentUserId)));
						$nameFound = false;

						if (isset($data['payee_name']) && !empty($data['payee_name'])) {
							$payeeName = strtolower(trim($data['payee_name']));

							// Matching logic for Tenant role
							if (
								$payeeName === $currentUserName ||
								strpos($payeeName, $currentUserName) !== false ||
								strpos($currentUserName, $payeeName) !== false
							) {
								$nameFound = true;
							}
						}

						if (!$nameFound) {
							continue;
						}
					}

					// Process records that passed the filter (or all records for other roles)
					$record = $this->processPaymentDetailRecord($data, $id, $moduleWSID, $site_URL, $adb);
					if ($record) {
						$records[] = $record;
					}
					continue;
				}

				if ($module == 'Visitors') {
					if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant') {
						$currentUserName = strtolower(trim($this->fetchUserNameById($currentUserId)));
						$nameFound = false;

						// Check against created_by (ticket creator)
						$createdBy = $this->fetchUserNameById($data['smcreatorid']);
						$createdByName = strtolower(trim($createdBy));

						// Check against assigned person
						$assignedPerson = $this->fetchUserNameById($data['smownerid']);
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

					$record = $this->processVisitorRecord($data, $id, $moduleWSID, $site_URL, $adb);
					if ($record) {
						$records[] = $record;
					}
					continue;
				}

				if ($module == "HelpDesk") {
					// Role-based filtering for HelpDesk
					if ($currentUserRole === 'Owner' || $currentUserRole === 'Tenant') {
						$currentUserName = strtolower(trim($this->fetchUserNameById($currentUserId)));
						$nameFound = false;

						// Check against created_by (ticket creator)
						$createdBy = $this->fetchUserNameById($data['smcreatorid']);
						$createdByName = strtolower(trim($createdBy));

						// Check against assigned person
						$assignedPerson = $this->fetchUserNameById($data['smownerid']);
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

					// Set the assigned person and created by data
					$assignedPerson = $this->fetchUserNameById($data['smownerid']);
					$data['assigned_person'] = trim($assignedPerson);
					$createdBy = $this->fetchUserNameById($data['smcreatorid']);
					$data['created_by'] = trim($createdBy);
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

					if ($currentUserRole === 'Owner' || $currentUserRole === "Tenant") {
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
							$data['createdtime'] = $this->formatDateTime($adb->query_result($creatorResult, 0, 'createdtime'));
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

							if ($module == 'Notice') {
								// Check if the subject matches "advertisement"
								if (stripos($subject, 'advertisement') !== false) {
									// Build the URL for the advertisement attachment
									$doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
									$attachments[] = $doc_url; // Add only advertisement URLs to the array
								}
							} elseif ($module == 'ServiceEngineer') {
								if (stripos($subject, 'emp_imagefile') !== false) {
									$doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
									$attachments[] = $doc_url;
								}
							} elseif ($module == 'BuyAndSell') {
								if (stripos($subject, 'buysell_uploadpic') !== false) {
									$doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
									$attachments[] = $doc_url;
								}
							} elseif ($module == 'DeliveryApproval') {
								if (stripos($subject, 'deliver_pic') !== false) {
									$doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
									$attachments[] = $doc_url;
								}
							} elseif ($module == 'GuestApproval') {
								if (stripos($subject, 'guest_take_photo') !== false) {
									$doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
									$attachments[] = $doc_url;
								}
							}
						}
					}
				}

				$recordID =  $data[$moduleIdColumn];
				$record = array('id' => $moduleWSID . 'x' . $recordID);


				if ($module === 'DeliveryApproval' || $module === 'GuestApproval') {
					$statusField = ($module === 'DeliveryApproval') ? 'approval_status' : 'guest_approval_status';
					$recordIdField = ($module === 'DeliveryApproval') ? 'deliveryapprovalid' : 'guestapprovalid';
					$acceptanceTable = ($module === 'DeliveryApproval') ? 'vtiger_deliveryapproval_acceptance' : 'vtiger_guestapproval_acceptance';

					// Initialize acceptance info
					$record['accepted_by'] = '';
					$record['accepted_date'] = '';
					$record['accepted_by_id'] = '';
					$record['accepted_by_role'] = '';
					$record['accepted_by_mobile'] = '';

					// Only fetch accepted by info if status is 'Accepted'
					if (isset($data[$statusField]) && $data[$statusField] === 'Accepted') {

						$currentRecordId = $data[$recordIdField];

						// First, try to get from acceptance table (most reliable)
						$acceptanceQuery = "
							SELECT DISTINCT 
								aa.accepted_by_userid,
								aa.accepted_at,
								aa.acceptance_status,
								u.last_name,
								u.user_name,
								u.phone_mobile,
								r.rolename,
								o.owntenant_name,
								o.owntenant_mobile,
								o.owntenant_role
							FROM {$acceptanceTable} aa
							INNER JOIN vtiger_users u ON aa.accepted_by_userid = u.id
							LEFT JOIN vtiger_user2role ur ON u.id = ur.userid
							LEFT JOIN vtiger_role r ON ur.roleid = r.roleid
							LEFT JOIN vtiger_owner o ON u.user_name = o.badge_no
							WHERE aa.{$recordIdField} = ?
							AND aa.acceptance_status = 'Accepted'
							AND u.status = 'Active'
							ORDER BY aa.accepted_at DESC
							LIMIT 1
						";

						// FIXED: Use the correct record ID variable
						$acceptanceResult = $adb->pquery($acceptanceQuery, array($currentRecordId));
						// print_r($acceptanceResult);die();

						if ($adb->num_rows($acceptanceResult) > 0) {
							// Found in acceptance table
							$acceptedBy = $adb->query_result($acceptanceResult, 0, 'last_name') ?: $adb->query_result($acceptanceResult, 0, 'user_name');
							$acceptedDate = $adb->query_result($acceptanceResult, 0, 'accepted_at');
							$acceptedById = $adb->query_result($acceptanceResult, 0, 'accepted_by_userid');
							$acceptedByRole = $adb->query_result($acceptanceResult, 0, 'rolename');
							$acceptedByMobile = $adb->query_result($acceptanceResult, 0, 'phone_mobile');

							// Check if user is Owner/Tenant - use owner table data
							$ownerName = $adb->query_result($acceptanceResult, 0, 'owntenant_name');
							$ownerMobile = $adb->query_result($acceptanceResult, 0, 'owntenant_mobile');
							$ownerRole = $adb->query_result($acceptanceResult, 0, 'owntenant_role');

							if (!empty($ownerName)) {
								$acceptedBy = $ownerName;
								$acceptedByRole = $ownerRole;
								$acceptedByMobile = $ownerMobile;
							}

							$record['accepted_by'] = $acceptedBy;
							$record['accepted_date'] = $this->formatDateTime($acceptedDate);
							$record['accepted_by_id'] = $acceptedById;
							$record['accepted_by_role'] = $acceptedByRole ?: 'User';
							$record['accepted_by_mobile'] = $acceptedByMobile;

							error_log("$module Debug - Found acceptance record: $acceptedBy ($acceptedByRole) at $acceptedDate");
						}
					}
				}

				if ($module == 'SosAlert') {
					$acceptedByRoles = [];
					$acceptedByUsers = [];


					// 1. Get the creator mobile and role from vtiger_owner using sos_ownername
					if (!empty($data['sos_ownername'])) {
						$creatorQuery = "
							SELECT o.owntenant_mobile, o.owntenant_role,u.id
							FROM vtiger_owner o
							INNER JOIN vtiger_users u ON u.user_name = o.badge_no
							WHERE o.owntenant_name = ?
							LIMIT 1
						";
						$creatorResult = $adb->pquery($creatorQuery, array($data['sos_ownername']));
						if ($adb->num_rows($creatorResult) > 0) {
							$creatorMobile = $adb->query_result($creatorResult, 0, 'owntenant_mobile');
							$creatorRole = $adb->query_result($creatorResult, 0, 'owntenant_role');
							$creatorid = $adb->query_result($creatorResult, 0, 'id');
							$record['creator_mobile'] = $creatorMobile;
							$record['creator_role'] = $creatorRole;
							$record['creatorid'] = $creatorid;
							error_log("SOS Debug - Creator: " . $data['sos_ownername'] . " (Role: $creatorRole, Mobile: $creatorMobile)");
						} else {
							$record['creator_mobile'] = null;
							$record['creator_role'] = null;
							$record['creatorid'] = $creatorid;
							error_log("SOS Debug - Creator not found in owner table: " . $data['sos_ownername']);
						}
					}

					// 2. Get ALL acceptors from vtiger_sosalert_acceptance table
					$acceptanceQuery = "
						SELECT DISTINCT 
							sa.accepted_by_userid,
							sa.acceptance_status,
							sa.accepted_at,
							u.last_name,
							u.user_name,
							u.phone_mobile,
							r.rolename
						FROM vtiger_sosalert_acceptance sa
						INNER JOIN vtiger_users u ON sa.accepted_by_userid = u.id
						INNER JOIN vtiger_user2role ur ON u.id = ur.userid
						INNER JOIN vtiger_role r ON ur.roleid = r.roleid
						WHERE sa.sosalertid = ?
						AND sa.acceptance_status = 'Accepted'
						AND u.status = 'Active'
						AND (
							r.rolename LIKE '%Facility%Manager%' 
							OR r.rolename LIKE '%Security%Supervisor%'
							OR r.rolename LIKE '%Manager%'
							OR r.rolename LIKE '%Supervisor%'
							OR r.rolename LIKE '%Admin%'
						)
						ORDER BY sa.accepted_at ASC LIMIT 1
					";

					$acceptanceResult = $adb->pquery($acceptanceQuery, array($id));
					error_log("SOS Debug - Acceptance query rows: " . $adb->num_rows($acceptanceResult));

					if ($adb->num_rows($acceptanceResult) > 0) {
						for ($i = 0; $i < $adb->num_rows($acceptanceResult); $i++) {
							$userId = $adb->query_result($acceptanceResult, $i, 'accepted_by_userid');
							$lastName = $adb->query_result($acceptanceResult, $i, 'last_name');
							$userName = $adb->query_result($acceptanceResult, $i, 'user_name');
							$roleName = $adb->query_result($acceptanceResult, $i, 'rolename');
							$mobile = $adb->query_result($acceptanceResult, $i, 'phone_mobile');
							$acceptedAt = $adb->query_result($acceptanceResult, $i, 'accepted_at');

							error_log("SOS Debug - Found acceptor: $userName ($roleName) at $acceptedAt");

							// Add unique roles to the roles array
							if (!in_array($roleName, $acceptedByRoles)) {
								$acceptedByRoles[] = $roleName;
							}

							// Add user details
							$acceptedByUsers[] = array(
								'user_id' => $userId,
								'user_name' => $lastName ?: $userName,
								'role' => $roleName,
								'phone' => $mobile,
								'accepted_at' => $acceptedAt
							);
						}

						// Set acceptor mobile from the first acceptor (earliest acceptance)
						if (!empty($acceptedByUsers)) {
							$record['acceptor_mobile'] = $acceptedByUsers[0]['phone'];
							$record['acceptor_name'] = $acceptedByUsers[0]['user_name'];
							$record['acceptor_id'] = $acceptedByUsers[0]['user_id'];
						}
					} else {
						// Fallback: Check if there are any acceptances without role filtering
						$fallbackQuery = "
							SELECT DISTINCT 
								sa.accepted_by_userid,
								sa.acceptance_status,
								sa.accepted_at,
								u.last_name,
								u.user_name,
								u.phone_mobile
							FROM vtiger_sosalert_acceptance sa
							INNER JOIN vtiger_users u ON sa.accepted_by_userid = u.id
							WHERE sa.sosalertid = ?
							AND sa.acceptance_status = 'Accepted'
							AND u.status = 'Active'
							ORDER BY sa.accepted_at ASC LIMIT 1
						";

						$fallbackResult = $adb->pquery($fallbackQuery, array($id));
						error_log("SOS Debug - Fallback query rows: " . $adb->num_rows($fallbackResult));

						if ($adb->num_rows($fallbackResult) > 0) {
							for ($i = 0; $i < $adb->num_rows($fallbackResult); $i++) {
								$userId = $adb->query_result($fallbackResult, $i, 'accepted_by_userid');
								$lastName = $adb->query_result($fallbackResult, $i, 'last_name');
								$userName = $adb->query_result($fallbackResult, $i, 'user_name');
								$mobile = $adb->query_result($fallbackResult, $i, 'phone_mobile');
								$acceptedAt = $adb->query_result($fallbackResult, $i, 'accepted_at');

								error_log("SOS Debug - Fallback acceptor: $userName at $acceptedAt");

								$acceptedByRoles[] = 'User';
								$acceptedByUsers[] = array(
									'user_id' => $userId,
									'user_name' => $lastName ?: $userName,
									'role' => 'User',
									'phone' => $mobile,
									'accepted_at' => $acceptedAt
								);
							}

							if (!empty($acceptedByUsers)) {
								$record['acceptor_mobile'] = $acceptedByUsers[0]['phone'];
								$record['acceptor_name'] = $acceptedByUsers[0]['user_name'];
								$record['acceptor_id'] = $acceptedByUsers[0]['user_id'];
							}
						}
					}

					// 3. Additional logic: If sos_status is "Accepted" but no acceptance records found,
					// try to get info from modifiedby as backup
					if (trim($data['sos_status']) == 'Accepted' && empty($acceptedByUsers)) {
						error_log("SOS Debug - Status is Accepted but no acceptance records found, checking modifiedby");

						$modifiedByQuery = "
							SELECT modifiedby
							FROM vtiger_crmentity
							WHERE crmid = ?
							AND setype = 'SosAlert'
							LIMIT 1
						";
						$modifiedByResult = $adb->pquery($modifiedByQuery, array($id));

						if ($adb->num_rows($modifiedByResult) > 0) {
							$modifiedBy = $adb->query_result($modifiedByResult, 0, 'modifiedby');
							error_log("SOS Debug - ModifiedBy User ID: " . $modifiedBy);

							if (!empty($modifiedBy)) {
								$backupUserQuery = "
									SELECT DISTINCT u.id, u.last_name, u.user_name, r.rolename, u.phone_mobile
									FROM vtiger_users u
									INNER JOIN vtiger_user2role ur ON u.id = ur.userid
									INNER JOIN vtiger_role r ON ur.roleid = r.roleid
									WHERE u.id = ?
									AND u.status = 'Active'
								";
								$backupUserResult = $adb->pquery($backupUserQuery, array($modifiedBy));

								if ($adb->num_rows($backupUserResult) > 0) {
									$userId = $adb->query_result($backupUserResult, 0, 'id');
									$lastName = $adb->query_result($backupUserResult, 0, 'last_name');
									$userName = $adb->query_result($backupUserResult, 0, 'user_name');
									$roleName = $adb->query_result($backupUserResult, 0, 'rolename');
									$mobile = $adb->query_result($backupUserResult, 0, 'phone_mobile');

									error_log("SOS Debug - Backup user found: $userName ($roleName)");

									$acceptedByRoles[] = $roleName;
									$acceptedByUsers[] = array(
										'user_id' => $userId,
										'user_name' => $lastName ?: $userName,
										'role' => $roleName,
										'phone' => $mobile,
										'accepted_at' => null
									);

									$record['acceptor_mobile'] = $mobile;
								}
							}
						}
					}

					// Add the role and user info to the record
					$record['accepted_by_roles'] = !empty($acceptedByRoles) ? implode(', ', $acceptedByRoles) : null;
					$record['total_accepted_roles'] = count($acceptedByRoles);

					// Debug output
					error_log("SOS Debug - Final acceptedByUsers count: " . count($acceptedByUsers));
					error_log("SOS Debug - Final acceptedByRoles: " . implode(', ', $acceptedByRoles));
					if (!empty($acceptedByUsers)) {
						error_log("SOS Debug - First acceptor: " . json_encode($acceptedByUsers[0]));
					}
				}

				if ($module === 'ServiceEngineer') {
					$recordId = $data[$moduleIdColumn];

					$selectedDate = isset($_REQUEST['selected_date']) ? $_REQUEST['selected_date'] : date('Y-m-d');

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
						$signOutTime = $row['atten_signouttime'] ? date('h:i A', strtotime($row['atten_signouttime'])) : null;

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
						if (!empty($breakDetails)) {
							$totalBreakDuration = 0;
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

						$attendanceDetails[] = $attendanceRecord;
					}


					$record['attendance_details'] = $attendanceDetails;
				}


				if ($module === 'DeliveryApproval') {
					$recordId = $data[$moduleIdColumn];


					// Get helper's current status from inout table with additional details
					$inoutQuery = "
					SELECT vi.*, vc.createdtime, vc.modifiedtime, vu.user_name as created_user_id 
					FROM vtiger_inout vi 
					INNER JOIN vtiger_crmentity vc ON vc.crmid = vi.inoutid 
					LEFT JOIN vtiger_users vu ON vu.id = vc.smcreatorid 
					WHERE vc.deleted = 0 
						AND vi.deliveryapprovalid = ? 
						AND vi.inout_date = CURDATE()
					ORDER BY vi.inout_date DESC, vi.inout_allow_in_time DESC";

					$inoutResult = $adb->pquery($inoutQuery, array($recordId));
					$inoutDetails = array();

					while ($inoutRow = $adb->fetch_array($inoutResult)) {
						$inoutRecord = array(
							'inout_id' => '95x' . $inoutRow['inoutid'],
							'inout_allow_in_time' => $inoutRow['inout_allow_in_time'] ? date('h:i A', strtotime($inoutRow['inout_allow_in_time'])) : null,
							'inout_allow_out_time' => $inoutRow['inout_allow_out_time'] ? date('h:i A', strtotime($inoutRow['inout_allow_out_time'])) : null
						);

						$inoutDetails[] = $inoutRecord;
					}

					// Assign inout details to the record
					$record['inout_details'] = $inoutDetails;
				}

				// Fetch QR code and passcode based on watertankid or visitorsid
				$passcodeResult = $adb->pquery(
					'SELECT qrcode, passcode FROM vtiger_passcode WHERE watertankid = ? ',
					array($id)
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

						// Ensure sos_status is properly handled
						if ($i == 'sos_status') {
							$record['sos_status'] = decode_html($value);
						}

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
						} else if ($i == 'createdtime' || $i == 'modifiedtime') {
							$record[$i] = $this->formatDateTime($value);
						} else if (in_array($i, $multiPicklistFields) && !empty($record[$i])) {
							$record[$i] = str_replace('|##|', ',', $record[$i]);
						} else if ($i == 'is_submitted') {
							if ($record[$i] == '1') {
								$record['report_status'] = 'Submitted';
								$record['report_url'] = $site_URL_NonHttp . "modules/Mobile/v1/DownloadPDFReport?module=PDFMaker&source_module=ServiceReports&action=IndexAjax&record=$recordID&mode=getPreviewContent&language=en_us&generate_type=attachment&igtempid=1&access_token=" . $request->get('access_token') . "&useruniqueid=" . $request->get('useruniqueid');
							} else {
								$record['report_status'] = 'In Progress';
								$record['report_url'] = NULL;
							}
							if ($data['is_recommisionreport'] == '1') {
								$record['report_status'] = 'Closed : Recommissioning Is Pending';
							}
						} else if ($i == 'watertankid' || $i == 'notesid' || $i == 'noticeid' || $i == 'domestichelpid' || $i == 'advnoticeid' || $i == 'serviceengineerid' || $i == 'paymentdetailid' || $i == 'buyandsellid' || $i == 'deliveryapprovalid' || $i == 'guestapprovalid' || $i == 'patrollingid') {
							$id = isset($data['watertankid']) ? $data['watertankid'] : (isset($data['notesid']) ? $data['notesid'] : (isset($data['noticeid']) ? $data['noticeid'] : (isset($data['advnoticeid']) ? $data['advnoticeid'] : (isset($data['domestichelpid']) ? $data['domestichelpid'] : (isset($data['paymentdetailid']) ? $data['paymentdetailid'] : (isset($data['buyandsellid']) ? $data['buyandsellid'] : (isset($data['serviceengineerid']) ? $data['serviceengineerid'] : (isset($data['deliveryapprovalid']) ? $data['deliveryapprovalid'] : (isset($data['guestapprovalid']) ? $data['guestapprovalid'] : (isset($data['patrollingid']) ? $data['patrollingid']  : null))))))))));
							// (isset($data['gatepassid']) ? $data['gatepassid'] : 

							if ($id !== null && !empty($path) && !empty($storedname) && !empty($attachmentsid)) {
								$record['doc_url'] = $site_URL . $path . $attachmentsid . '_' . $storedname;
							} else {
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
						else if ($i == 'createdtime' || $i == 'modifiedtime') {
							$dateString = $listViewEntryModel->get($i);
							$date = DateTime::createFromFormat('d/m/Y h:i A', $dateString);
							if ($date) {
								$formattedDate = $date->format('d M Y | h:i A');
								$record[$i] = $formattedDate;
							}
						}
						// else if (in_array($i, $dateFields) && !empty($record[$i])) {
						// 	// error_log($dateFields); exit;
						// 	$record[$i] = $this->formatDateToStandard($record[$i]);
						// }
					}
				}

				// Add this inside the foreach ($data as $i => $value) loop or after it
				if ($module == 'Amenities') {
					// Add QR code information to the record if available
					if (isset($data['qrcodeid'])) {
						$record['qrcodeid'] = $data['qrcodeid'];
					}
					if (isset($data['qrcode_no'])) {
						$record['qrcode_no'] = $data['qrcode_no'];
					}
					if (isset($data['qrcode_pic']) && !empty($data['qrcode_pic'])) {
						// If there's a path for the QR code image, construct the full URL
						$record['qrcode_pic_url'] = $site_URL . '/storage/qrcode/' . $data['qrcode_pic'];
						$record['qrcode_pic'] = $data['qrcode_pic'];
					}
				}

				if ($module == 'ServiceEngineer') {
					// Find the emp_imagefile attachment from the attachments array
					$empImageAttachment = null;
					foreach ($attachments as $attachment) {
						$empImageAttachment = $attachment;
						break;
					}
					$record['doc_url'] = $empImageAttachment;
				} else {
					if ($id !== null && !empty($attachments)) {
						$record['doc_url'] = $attachments[0];
					} else {
						$record['doc_url'] = null;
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
			$records = ($module == "Amenities") ? array() : null;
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

	public function transferListSearchParamsToFilterCondition($listSearchParams, $moduleModel)
	{
		return Vtiger_Util_Helper::transferListSearchParamsToFilterCondition($listSearchParams, $moduleModel);
	}

	function getDateFields($headerFields)
	{

		$dateFields = [];
		foreach ($headerFields as $index => $headerField) {
			if ($headerField['fieldType'] == 'date') {
				array_push($dateFields, $headerField['name']);
			}
		}
		return $dateFields;
	}
	function formatDateToStandard($dateValue)
	{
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

	function getReferenceFields($headerFields)
	{
		$fields = [];
		foreach ($headerFields as $index => $headerField) {
			if ($headerField['fieldType'] == 'reference') {
				$fields[$headerField['name']] = Mobile_WS_Utils::getEntityModuleWSId($headerField['referesTo'][0]);
			}
		}
		return $fields;
	}

	function getMultiPickListFields($headerFields)
	{
		$fields = [];
		foreach ($headerFields as $index => $headerField) {
			if ($headerField['fieldType'] == 'multipicklist') {
				array_push($fields, $headerField['name']);
			}
		}
		return $fields;
	}

	function getConfiguredStatusFields($statusFilterName, $moduleName)
	{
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

	function processSearchRecordLabelForCalendar(Mobile_API_Request $request, $pagingModel = false)
	{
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

	function fetchRecordLabelsForModule($module, $user, $morefields = array(), $filterOrAlertInstance = false, $pagingModel = false)
	{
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

	function queryToSelectFilteredRecords($module, $fieldnames, $filterOrAlertInstance, $pagingModel)
	{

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
	protected function getCurrentUserRole()
	{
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

	private function processVisitorRecord($data, $id, $moduleWSID, $site_URL, $adb)
	{
		$record = array('id' => $moduleWSID . 'x' . $id);

		$record['visitor_name'] = $data['visitor_name'];
		$record['visitor_mobile'] = $data['visitor_mobile'];
		$record['visitor_valid'] = $data['visitor_valid'];
		$record['visitor_in'] = $data['visitor_in'];
		if (!empty($data['visitor_startingtime'])) {
			$record['visitor_startingtime'] = $this->formatDateTime($data['visitor_startingtime']);
		}
		if (!empty($data['todays_date'])) {
			$record['todays_date'] = $this->formatDateTime($data['todays_date']);
		}
		if (!empty($data['createdtime'])) {
			$record['createdtime'] = $this->formatDateTime($data['createdtime']);
		}


		// Get creator and owner details if not already available
		if (!isset($data['smcreatorid']) || !isset($data['createdtime']) || !isset($data['smownerid'])) {
			$creatorResult = $adb->pquery(
				"SELECT smcreatorid, smownerid, createdtime FROM vtiger_crmentity WHERE crmid = ?",
				array($id)
			);
			if ($creatorResult && $adb->num_rows($creatorResult) > 0) {
				$data['smcreatorid'] = $adb->query_result($creatorResult, 0, 'smcreatorid');
				$data['smownerid'] = $adb->query_result($creatorResult, 0, 'smownerid');
				// $data['createdtime'] = $this->formatDateTime($adb->query_result($creatorResult, 0, 'createdtime'));
			}
			$record['creator_id'] = $data['smownerid'];
		}

		// Initialize default values
		$record['assigned_person'] = '';
		$record['assigned_user_role'] = '';

		// Get creator name and role
		if (isset($data['smcreatorid']) && !empty($data['smcreatorid'])) {
			$createdBy = $this->fetchUserNameById($data['smcreatorid']);
			$record['assigned_person'] = trim($createdBy);

			// Get user role
			$query = "SELECT r.rolename 
					FROM vtiger_users u 
					LEFT JOIN vtiger_user2role ur ON u.id = ur.userid 
					LEFT JOIN vtiger_role r ON ur.roleid = r.roleid 
					WHERE u.id = ?";
			$userNameResult = $adb->pquery($query, array($data['smcreatorid']));

			if ($userNameResult && $adb->num_rows($userNameResult) > 0) {
				$userRole = $adb->query_result($userNameResult, 0, 'rolename');
				$record['assigned_user_role'] = $userRole ? $userRole : '';
			}
		}

		// Get owner details
		if (isset($data['smownerid'])) {
			$ownerDetails = $this->getOwnerDetails($data['smownerid']);
			$record['owner_block'] = $ownerDetails['block'];
			$record['owner_flat'] = $ownerDetails['society'];
			$record['owner_society'] = $ownerDetails['society_name'];
		} else {
			// Default empty values if owner ID is not available
			$record['owner_block'] = '';
			$record['owner_flat'] = '';
			$record['owner_society'] = '';
		}

		// Get QR code and passcode
		$passcodeResult = $adb->pquery(
			'SELECT qrcode, passcode FROM vtiger_passcode WHERE visitorsid = ?',
			array($id)
		);

		if ($passcodeResult && $adb->num_rows($passcodeResult) > 0) {
			$record['qrcode'] = $adb->query_result($passcodeResult, 0, 'qrcode');
			$record['passcode'] = $adb->query_result($passcodeResult, 0, 'passcode');
		}

		return $record;
	}

	private function processPaymentDetailRecord($data, $id, $moduleWSID, $site_URL, $adb)
	{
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
						ac.accountname as society_name,
						ce.createdtime,
						ce.modifiedtime
						FROM vtiger_paymentdetail pd
						LEFT JOIN vtiger_socblocks sb ON pd.related_block = sb.socblocksid 
						LEFT JOIN vtiger_plat sf ON pd.related_plat = sf.platid
						LEFT JOIN vtiger_account ac ON pd.related_soceity = ac.accountid
						LEFT JOIN vtiger_crmentity ce ON ce.crmid = pd.paymentdetailid
						WHERE pd.paymentdetailid = ?";

		$relatedResult = $adb->pquery($relatedQuery, array($id));

		if ($relatedResult && $adb->num_rows($relatedResult) > 0) {
			$record['related_soceity'] = $adb->query_result($relatedResult, 0, 'society_name');
			$record['related_block'] = $adb->query_result($relatedResult, 0, 'block_name');
			$record['related_plat'] = $adb->query_result($relatedResult, 0, 'flat_number');

			$record['createdtime'] = $this->formatDateTime($adb->query_result($relatedResult, 0, 'createdtime'));
			$record['modifiedtime'] = $this->formatDateTime($adb->query_result($relatedResult, 0, 'modifiedtime'));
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
