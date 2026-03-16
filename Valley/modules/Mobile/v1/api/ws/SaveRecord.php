<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
include_once dirname(__FILE__) . '/FetchRecordWithGrouping.php';

include_once 'include/Webservices/Create.php';
include_once 'include/Webservices/Update.php';
include_once 'modules/HelpDesk/SendHelpDeskNotification.php';
include_once 'modules/WaterTank/SendNotificationWaterTank.php';
include_once 'modules/Notice/SendNoticeNotification.php';
include_once 'modules/GuestApproval/SendGuestNotification.php';
include_once 'modules/DeliveryApproval/SendDeliveryNotification.php';
include_once 'modules/DomesticHelp//SendDomesticHelpNotification.php';
include_once 'modules/Inout/SendInoutNotification.php';



class Mobile_WS_SaveRecord extends Mobile_WS_FetchRecordWithGrouping
{
    
    protected $recordValues = false;

    // Avoid retrieve and return the value obtained after Create or Update
    protected function processRetrieve(Mobile_API_Request $request)
    {
        return $this->recordValues;
    }

    function getJsonParsError()
    {
        $error = '';
        switch (json_last_error()) {
            case JSON_ERROR_NONE:
                $error = 'No errors';
                break;
            case JSON_ERROR_DEPTH:
                $error = 'Maximum stack depth exceeded';
                break;
            case JSON_ERROR_STATE_MISMATCH:
                $error = 'Underflow or the modes mismatch';
                break;
            case JSON_ERROR_CTRL_CHAR:
                $error = 'Unexpected control character found';
                break;
            case JSON_ERROR_SYNTAX:
                $error = 'Syntax error, malformed JSON';
                break;
            case JSON_ERROR_UTF8:
                $error = 'Malformed UTF-8 characters, possibly incorrectly encoded';
                break;
            default:
                $error = 'Unknown error';
                break;
        }
        return $error;
    }

    function getAllDateFieldsInModule($module)
    {
        $current_user = $this->getActiveUser();
        $dateFields = [];
        $describeInfo = vtws_describe($module, $current_user);
        foreach ($describeInfo['fields'] as $key => $value) {
            if ($value['type']['name'] ==  'date') {
                array_push($dateFields, $value['name']);
            }
        }
        return $dateFields;
    }

    function getEditableFieldsInLineItem($module)
    {
        $current_user = $this->getActiveUser();
        $moduleFieldGroups = Mobile_WS_Utils::gatherModuleFieldGroupInfo($module);
        $describeInfo = vtws_describe($module, $current_user);
        $fields = array();
        foreach ($moduleFieldGroups as $blocklabel => $fieldgroups) {
            if ($blocklabel == 'Item Details') {
                foreach ($fieldgroups as $fieldname => $fieldinfo) {
                    foreach ($describeInfo['fields'] as $key => $value) {
                        if ($value['name'] ==  $fieldname) {
                            if ($value['editable'] == true) {
                                $fields[] = $fieldname;
                                break;
                            }
                        }
                    }
                }
                break;
            }
        }
        return $fields;
    }

    function getAllTimeFieldsInModule($module)
    {
        $current_user = $this->getActiveUser();
        $timeFields = [];
        $describeInfo = vtws_describe($module, $current_user);
        foreach ($describeInfo['fields'] as $key => $value) {
            if ($value['type']['name'] == 'time') {
                array_push($timeFields, $value['name']);
            }
        }
        return $timeFields;
    }

    function formatTimeValue($timeFields)
    {
        if (empty($timeFields)) return '';

        // Handle both formats: "1:30 PM" and "01:30 PM"
        $formats = ['g:i A', 'h:i A', 'H:i:s', 'g.i A', 'h.i A'];

        $datetime = null;
        foreach ($formats as $format) {
            $datetime = DateTime::createFromFormat($format, $timeFields);
            if ($datetime) break;
        }

        if (!$datetime) {
            // If none of the formats work, try cleaning the input
            $timeFields = str_replace('.', ':', $timeFields);
            foreach ($formats as $format) {
                $datetime = DateTime::createFromFormat($format, $timeFields);
                if ($datetime) break;
            }
        }

        if (!$datetime) {
            // Log or handle invalid time format
            return $timeFields; // Return as-is if format is invalid
        }

        return $datetime->format('H:i:s');
    }

    private function getFacilityManagerId()
    {
        global $adb;

        // Query to get the facility manager's user ID based on role
        $query = "SELECT vtiger_users.id 
                 FROM vtiger_users 
                 INNER JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid
                 INNER JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid
                 WHERE vtiger_role.rolename = 'Facility Manager'
                 AND vtiger_users.status = 'Active'
                 LIMIT 1";

        $result = $adb->pquery($query, array());
        if ($adb->num_rows($result) > 0) {
            return $adb->query_result($result, 0, 'id');
        }
        return false;
    }

     function calculateDistance($lat1, $lon1, $lat2, $lon2) {
            // Earth's radius in meters
            $radius = 6371000;
            
            // Convert latitude and longitude from degrees to radians
            $lat1 = deg2rad($lat1);
            $lon1 = deg2rad($lon1);
            $lat2 = deg2rad($lat2);
            $lon2 = deg2rad($lon2);
            
            // Haversine formula
            $dlat = $lat2 - $lat1;
            $dlon = $lon2 - $lon1;
            $a = sin($dlat/2) * sin($dlat/2) + cos($lat1) * cos($lat2) * sin($dlon/2) * sin($dlon/2);
            $c = 2 * atan2(sqrt($a), sqrt(1-$a));
            $distance = $radius * $c;
            
            return $distance;
    }

    
    private function getPatrolRouteDetails($patrollingId) {
        global $adb;
        
        // Get the route ID from the patrolling record
        $query = "SELECT patrolling_route FROM vtiger_patrolling WHERE patrollingid = ?";
        $result = $adb->pquery($query, array($patrollingId));
        
        if ($adb->num_rows($result) == 0) {
            return false;
        }
        
        $routeId = $adb->query_result($result, 0, 'patrolling_route');
        
        // Get the route schedule (locations in sequential order)
        $scheduleQuery = "SELECT * FROM vtiger_pm_schedule WHERE id = ? ORDER BY lineitem_id";
        $scheduleResult = $adb->pquery($scheduleQuery, array($routeId));
        
        $routeLocations = array();
        while ($row = $adb->fetchByAssoc($scheduleResult)) {
            $routeLocations[] = $row;
        }
        
        return $routeLocations;
    }

    private function getNextExpectedLocation($patrollingId, $currentUserId) {
        global $adb;
        
        // Get all scanned locations for this patrol by the current user
        $query = "SELECT location_name FROM vtiger_scanner s
                INNER JOIN vtiger_crmentity ce ON s.scannerid = ce.crmid
                WHERE s.patrollingid = ? AND ce.smownerid = ?
                ORDER BY s.scanned_date, s.scanned_time";
        $result = $adb->pquery($query, array($patrollingId, $currentUserId));
        
        $scannedLocations = array();
        while ($row = $adb->fetchByAssoc($result)) {
            $scannedLocations[] = $row['location_name'];
        }
        
        return $scannedLocations;
    }

    function trackSosAlertAcceptance($sosAlertId, $userId, $status = 'Accepted') {
        global $adb;
        
        // Remove the 'x' prefix if present
        $cleanSosAlertId = is_string($sosAlertId) && strpos($sosAlertId, 'x') !== false 
            ? explode('x', $sosAlertId)[1] 
            : $sosAlertId;
        
        // Check if this user has already accepted this alert
        $checkQuery = "SELECT id FROM vtiger_sosalert_acceptance 
                    WHERE sosalertid = ? AND accepted_by_userid = ?";
        $checkResult = $adb->pquery($checkQuery, array($cleanSosAlertId, $userId));
        
        if ($adb->num_rows($checkResult) == 0) {
            // Insert new acceptance record
            $insertQuery = "INSERT INTO vtiger_sosalert_acceptance 
                        (sosalertid, accepted_by_userid, acceptance_status, accepted_at) 
                        VALUES (?, ?, ?, NOW())";
            $adb->pquery($insertQuery, array($cleanSosAlertId, $userId, $status));
            
            error_log("SOS Debug - Tracked acceptance: User $userId accepted SOS $cleanSosAlertId");
        } else {
            // Update existing record
            $updateQuery = "UPDATE vtiger_sosalert_acceptance 
                        SET acceptance_status = ?, accepted_at = NOW() 
                        WHERE sosalertid = ? AND accepted_by_userid = ?";
            $adb->pquery($updateQuery, array($status, $cleanSosAlertId, $userId));
            
            error_log("SOS Debug - Updated acceptance: User $userId updated SOS $cleanSosAlertId");
        }
    }

    function insertAcceptanceRecord($module, $recordId, $userId, $previousStatus = null, $notes = null) {
        global $adb;
        
        $tableName = ($module === 'DeliveryApproval') ? 'vtiger_deliveryapproval_acceptance' : 'vtiger_guestapproval_acceptance';
        $recordField = ($module === 'DeliveryApproval') ? 'deliveryapprovalid' : 'guestapprovalid';
        
        // Remove the 'x' prefix if present in recordId
        $cleanRecordId = is_string($recordId) && strpos($recordId, 'x') !== false 
            ? explode('x', $recordId)[1] 
            : $recordId;
        
        // Check if acceptance record already exists
        $checkQuery = "SELECT id FROM {$tableName} WHERE {$recordField} = ? AND accepted_by_userid = ?";
        $checkResult = $adb->pquery($checkQuery, array($cleanRecordId, $userId));
        
        if ($adb->num_rows($checkResult) == 0) {
            // Insert new acceptance record
            $insertQuery = "
                INSERT INTO {$tableName} 
                ({$recordField}, accepted_by_userid, acceptance_status, accepted_at, previous_status, notes) 
                VALUES (?, ?, 'Accepted', NOW(), ?, ?)
            ";
            
            $insertResult = $adb->pquery($insertQuery, array($cleanRecordId, $userId, $previousStatus, $notes));
            
            if ($insertResult) {
                error_log("$module - Acceptance record inserted for record $cleanRecordId by user $userId");
                return true;
            } else {
                error_log("$module - Failed to insert acceptance record for record $cleanRecordId by user $userId");
                return false;
            }
        } else {
            error_log("$module - Acceptance record already exists for record $cleanRecordId by user $userId");
            return true;
        }
    }
    function process(Mobile_API_Request $request)
    {
        global $current_user, $adb; 
        $current_user = $this->getActiveUser();

        $module = $request->get('module');
        //  print_r($module);
        $recordid = $request->get('record');
        // print_r($recordid);
        $valuesJSONString =  $request->get('values');

        // print_r($valuesJSONString);die();


        $values = "";
        if (!empty($valuesJSONString) && is_string($valuesJSONString)) {
            $values = Zend_Json::decode($valuesJSONString);
            // print_r($values);die();
        } else {
            $values = $valuesJSONString;
        }

        if ($module == 'HelpDesk' && empty($recordid)) {
            $facilityManagerId = $this->getFacilityManagerId();
            if ($facilityManagerId) {
                $values['assigned_user_id'] = $facilityManagerId;
            }
        }

        // if (isset($values['assigned_user_id'])) {
        //     $values['assigned_user_id'] = '19x' . $values['assigned_user_id'];
        // }

        if ($module == 'Attendance') {
            $timeFields = ['atten_signintime', 'atten_breakintime', 'atten_breakouttime', 'atten_signouttime'];
            foreach ($timeFields as $timeField) {
                if (isset($values[$timeField])) {
                    $values[$timeField] = $this->formatTimeValue($values[$timeField]);
                }
            }
        }

        if ($module == 'Gatepass') {
            if (isset($values['domestichelpid']) && !empty($values['domestichelpid'])) {
                $domesticHelpId = $values['domestichelpid'];
                $query = "SELECT domestichelpid FROM vtiger_domestichelp WHERE domhelp_no = ?";
                $result = $adb->pquery($query, array($domesticHelpId));

                if ($adb->num_rows($result) == 0) {
                    $response = new Mobile_API_Response();
                    $response->setError(1501, "Domestic Help record not found.");
                    return $response;
                }
            } else {
                $response = new Mobile_API_Response();
                $response->setError(1502, "Domestic Help ID is required for Gatepass creation.");
                return $response;
            }
        }


        if ($module == 'Resident') {
            //  Only admin can create the directory
            if ($current_user->is_admin != 'on') {
                $response = new Mobile_API_Response();
                $response->setError(1501, "Only admin can create the directory.");
                return $response;
            }

            $mobileNumber = $values['mobile'];
            // print_r($mobileNumber);exit;
            $query = "SELECT id FROM vtiger_users WHERE phone_mobile = ?";
            $result = $adb->pquery($query, array($mobileNumber));

            if ($adb->num_rows($result) == 0) {
                $response = new Mobile_API_Response();
                $response->setError(1501, "Person is not available in the society.");
                return $response;
            }

            $residentQuery = "SELECT residentid FROM vtiger_resident WHERE mobile = ?";
            $residentResult = $adb->pquery($residentQuery, array($mobileNumber));

            if ($adb->num_rows($residentResult) > 0) {
                $response = new Mobile_API_Response();
                $response->setError(1502, "This mobile number is already registered. It must be unique.");
                return $response;
            }

            if (in_array($values['select_block'], ['A', 'B', 'C', 'D'])) {
                if (empty($values['society']) || empty($values['type_resident'])) {
                    $response = new Mobile_API_Response();
                    $response->setError(1501, "Society number and resident type must be selected.");
                    return $response;
                }
            }

            $block = $values['select_block'];
            $flat = $values['society']; // Assuming flat_number is sent in the request

            // Validate flat numbers (A-101, A-102, A-103 for block A)
            $validFlats = [
                'A' => ['A-101'],
                'B' => ['B-202'],
                'C' => ['C-303'],
                'D' => ['D-501']
            ];

            if (!in_array($flat, $validFlats[$block])) {
                $response = new Mobile_API_Response();
                $response->setError(1501, "Invalid flat number selected for block $block.");
                return $response;
            }
        }
        if ($module == 'DeliveryApproval' && $module  == 'GuestApproval') {
            $query = "SELECT roleid FROM vtiger_user2role WHERE userid = ?";
            $result = $adb->pquery($query, array($current_user->id));

            if ($adb->num_rows($result) > 0) {
                $roleId = $adb->query_result($result, 0, 'roleid');
                $roleQuery = "SELECT rolename FROM vtiger_role WHERE roleid = ?";
                $roleResult = $adb->pquery($roleQuery, array($roleId));

                if ($adb->num_rows($roleResult) > 0) {
                    $roleName = $adb->query_result($roleResult, 0, 'rolename');
                    if ($roleName !== 'Security Supervisor') {
                        $response = new Mobile_API_Response();
                        $response->setError(1501, "Only users with the 'Security Supervisor' role can create delivery approvals.");
                        return $response;
                    }
                } else {
                    $response = new Mobile_API_Response();
                    $response->setError(1501, "User role information not found.");
                    return $response;
                }
            }
        }



        if ($module == 'EmergencyDir') {
            $mobileNumber = $values['emergencydir_mobile'];

            $emergencyDirQuery = "SELECT emergencydirid FROM vtiger_emergencydir WHERE emergencydir_mobile = ?";
            $emergencyDirResult = $adb->pquery($emergencyDirQuery, array($mobileNumber));

            if ($adb->num_rows($emergencyDirResult) > 0) {
                $response = new Mobile_API_Response();
                $response->setError(1502, "This mobile number is already registered in EmergencyDir. It must be unique.");
                return $response;
            }
        }


        if ($module == 'Scanner') {
            $deviceLatitude = isset($values['device_latitude']) ? $values['device_latitude'] : null;
            $deviceLongitude = isset($values['device_longitude']) ? $values['device_longitude'] : null;
            $scannedLatitude = isset($values['scanned_latitude']) ? $values['scanned_latitude'] : null;
            $scannedLongitude = isset($values['scanned_longitude']) ? $values['scanned_longitude'] : null;
            $locationName = isset($values['location_name']) ? $values['location_name'] : null;
            $patrollingId = isset($values['patrollingid']) ? $values['patrollingid'] : null;
            
            if (empty($deviceLatitude) || empty($deviceLongitude) || empty($scannedLatitude) || empty($scannedLongitude)) {
                $response = new Mobile_API_Response();
                $response->setError(1503, "All location coordinates (device and scanned) are required.");
                return $response;
            }
            
            if (empty($patrollingId)) {
                $response = new Mobile_API_Response();
                $response->setError(1506, "Patrol ID is required for scanner validation.");
                return $response;
            }
            
            if (empty($locationName)) {
                $response = new Mobile_API_Response();
                $response->setError(1507, "Location name is required for scanner validation.");
                return $response;
            }
            
            // Convert patrolling ID to numeric format
            $numericPatrolId = preg_replace('/^156x/', '', $patrollingId);
            
            // Check if the user has already scanned this scanner in the current patrol
            $query = "SELECT scannerid FROM vtiger_scanner s
                    INNER JOIN vtiger_crmentity ce ON s.scannerid = ce.crmid
                    WHERE s.patrollingid = ? 
                    AND s.location_name = ? 
                    AND ce.smownerid = ?";
            $result = $adb->pquery($query, array($numericPatrolId, $locationName, $current_user->id));
            
            if ($adb->num_rows($result) > 0) {
                $response = new Mobile_API_Response();
                $response->setError(1505, "You have already scanned this location in the current patrol. Please proceed to the next location.");
                return $response;
            }
            
            // Get the predefined route for this patrol
            $routeLocations = $this->getPatrolRouteDetails($numericPatrolId);
            
            if ($routeLocations === false || empty($routeLocations)) {
                $response = new Mobile_API_Response();
                $response->setError(1508, "No route defined for this patrol. Please contact your supervisor.");
                return $response;
            }
            
            // Get already scanned locations by this user for this patrol
            $scannedLocations = $this->getNextExpectedLocation($numericPatrolId, $current_user->id);
            
            // Determine the next expected location based on the route sequence
            $nextExpectedIndex = count($scannedLocations);
            
            if ($nextExpectedIndex >= count($routeLocations)) {
                $response = new Mobile_API_Response();
                $response->setError(1509, "All locations in this patrol route have been completed.");
                return $response;
            }
            
            $expectedLocation = $routeLocations[$nextExpectedIndex];
            
            // Check if the user is trying to scan the correct location in sequence
            if ($locationName !== $expectedLocation['location_name']) {
                $response = new Mobile_API_Response();
                $errorMessage = "Wrong location sequence. Expected location: '" . $expectedLocation['location_name'] . "', but you're trying to scan: '" . $locationName . "'. ";
                
                // Provide helpful information about the route sequence
                if ($nextExpectedIndex > 0) {
                    $errorMessage .= "You have completed " . $nextExpectedIndex . " out of " . count($routeLocations) . " locations. ";
                }
                
                $errorMessage .= "Please scan locations in the correct order.";
                
                $response->setError(1510, $errorMessage);
                return $response;
            }
            
            // Validate location coordinates against the predefined coordinates
            $expectedLat = number_format((float)$expectedLocation['lat'], 3, '.', '');
            $expectedLong = number_format((float)$expectedLocation['longitude'], 3, '.', '');
            
            // Format coordinates to 3 decimal places for comparison
            $deviceLatFormatted = number_format((float)$deviceLatitude, 3, '.', '');
            $deviceLongFormatted = number_format((float)$deviceLongitude, 3, '.', '');
            $scannedLatFormatted = number_format((float)$scannedLatitude, 3, '.', '');
            $scannedLongFormatted = number_format((float)$scannedLongitude, 3, '.', '');
            
            // Calculate distance from expected location
            $distance = $this->calculateDistance(
                floatval($deviceLatitude), 
                floatval($deviceLongitude), 
                floatval($expectedLocation['lat']), 
                floatval($expectedLocation['longitude'])
            );
            
            $values['scanner_distance'] = number_format($distance, 2);
            
            // Define distance threshold (in meters)
            $threshold = 20;
            
            // Check if coordinates match expected location coordinates
            $coordinatesMatch = ($scannedLatFormatted == $expectedLat && $scannedLongFormatted == $expectedLong);
            $withinThreshold = ($distance <= $threshold);
            
            if (!$coordinatesMatch || !$withinThreshold) {
                $response = new Mobile_API_Response();
                $errorMessage = "Location mismatch for '" . $locationName . "'. ";
                
                if (!$coordinatesMatch) {
                    $errorMessage .= "Expected coordinates (Lat: $expectedLat, Long: $expectedLong) don't match scanned coordinates (Lat: $scannedLatFormatted, Long: $scannedLongFormatted). ";
                }
                
                if (!$withinThreshold) {
                    $errorMessage .= "You must be within $threshold meters of the expected location. Current distance: " . number_format($distance, 2) . " meters.";
                }
                
                $response->setError(1511, $errorMessage);
                return $response;
            }
            
            // Set scan date and time if not provided
            if (!isset($values['scanned_date'])) {
                $values['scanned_date'] = date('Y-m-d');
            }
            if (!isset($values['scanned_time'])) {
                $values['scanned_time'] = date('H:i:s');
            }
            
            // Add progress information to the response
            $completedCount = $nextExpectedIndex + 1;
            $totalCount = count($routeLocations);
            $progressMessage = "Location '$locationName' scanned successfully. Progress: $completedCount/$totalCount locations completed.";
            
            if ($completedCount < $totalCount) {
                $nextLocation = $routeLocations[$completedCount]['location_name'];
                $progressMessage .= " Next location: '$nextLocation'.";
            } else {
                $progressMessage .= " Patrol route completed!";
            }
            
            $values['patrol_progress'] = $progressMessage;
        }

        if (
            $module == 'FailedParts' || $module == 'ServiceReports'
            || $module == 'ServiceOrders' || $module == 'StockTransferOrders'
            || $module == 'ReturnSaleOrders' || $module == 'SalesOrder'
            || $module == 'RecommissioningReports'
        ) {
            global $iGLineItems;
            $iGLineItems = $values['LineItems'];
            global $moduleNameForLine, $actionFromMobileApis;
            $actionFromMobileApis = true;
            vglobal('NODELETEOFLINEITEMS', true);
            vglobal('EDITABLEFIELDSLINE', $this->getEditableFieldsInLineItem($module));
            $moduleNameForLine = $module;
        }
        if (
            $module == 'ServiceReports' || $module == 'ServiceOrders' ||
            $module == 'StockTransferOrders' || $module == 'SalesOrder' ||
            $module == 'RecommissioningReports'
        ) {
            vglobal('NODELETEOFLINEITEMS', false);
        }
        $response = new Mobile_API_Response();
        $jsonParseError = json_last_error();
        if (!empty($jsonParseError)) {
            $error = $this->getJsonParsError($jsonParseError);
            $response->setError(1501, $error);
            return $response;
        }
        if (empty($values)) {
            $response->setError(1501, "Values cannot be empty!");
            return $response;
        }
        //      if($module != "Visitors"){
        if (isset($values['assigned_user_id'])) {
            $values['assigned_user_id'] = '19x' . $values['assigned_user_id'];
            // print_r($values['assigned_user_id']);;die();
        }
        //      }
        try {

            if (vtws_recordExists($recordid)) {
                // Retrieve or Initalize
                if (!empty($recordid) && !$this->isTemplateRecordRequest($request)) {
                    $this->recordValues = vtws_retrieve($recordid, $current_user);
                } else {
                    $this->recordValues = array();
                }
                $dateFields = $this->getAllDateFieldsInModule($module);
                $timeFields = $this->getAllTimeFieldsInModule($module);
                // Set the modified values
                foreach ($values as $name => $value) {
                    $this->recordValues[$name] = $value;
                    if (in_array($name, $dateFields)) {
                        if (strpos($value, "/") !== false) {
                            $date = new DateTimeField($value);
                            $this->recordValues[$name] = $date::__convertToDBFormat($value, 'dd/mm/yyyy');
                        }
                    }
                    if (($module == 'Inout' || $module == 'Attendance' || $module == 'PaymentDetail' || $module == 'GatePass' ||  $module == 'BreakInout' ) && in_array($name, $timeFields)) {
                        $this->recordValues[$name] = $this->formatTimeValue($value);
                    }
                    if ($module == 'Poll') {
                        $timeFields = ['poll_image_starttime', 'poll_image_endtime']; 
                        foreach ($timeFields as $timeField) {
                            if (isset($values[$timeField])) {
                                $values[$timeField] = $this->formatTimeValue($values[$timeField]);
                            }
                        }
                    }
                }
                // Update or Create
                if (isset($this->recordValues['id'])) {
                    global $IGRecordMode;
                    $IGRecordMode = 'Edit';

                    if ($module == 'ServiceReports' || $module == 'RecommissioningReports') {
                        $idOfRecord = explode('x', $this->recordValues['id']);
                        $idOfRecord = $idOfRecord[1];
                        include_once('include/utils/GeneralUtils.php');
                        $dataArr = getSingleColumnValue(array(
                            'table' => 'vtiger_servicereports',
                            'columnId' => 'servicereportsid',
                            'idValue' => $idOfRecord,
                            'expectedColValue' => 'is_submitted'
                        ));
                        $isSubmitted = $dataArr[0]['is_submitted'];

                        $ticketId = explode('x', $this->recordValues['ticket_id']);
                        $ticketId = $ticketId[1];
                        $dataArr = getSingleColumnValue(array(
                            'table' => 'vtiger_troubletickets',
                            'columnId' => 'ticketid',
                            'idValue' => $ticketId,
                            'expectedColValue' => 'external_app_num'
                        ));
                        $externalNumApp = $dataArr[0]['external_app_num'];
                        if ($isSubmitted == '1' && !empty($externalNumApp)) {
                            $response->setError(1501, 'Service Report Is Already Submitted');
                            return $response;
                        }
                    }
                    $this->recordValues = vtws_update($this->recordValues, $current_user);
                    // print_r($recordvalues);exit;

                    if ($module == 'SosAlert') {
                        // Check if status is being updated to 'Accepted'
                        if (isset($values['sos_status']) && 
                            (trim($values['sos_status']) == 'Accepted' || trim($values['sos_status']) == ' Accepted')) {
                            
                            // Track this user's acceptance
                            $this->trackSosAlertAcceptance($this->recordValues['id'], $current_user->id, 'Accepted');
                            error_log("SOS Debug - Acceptance tracked for user: " . $current_user->id . 
                                    " on record: " . $this->recordValues['id']);
                        }
                    }
                    if ($module == 'DeliveryApproval' || $module == 'GuestApproval') {
                        // Determine the correct status field name based on module
                        $statusFieldName = ($module == 'DeliveryApproval') ? 'approval_status' : 'guest_approval_status';
                        
                        // Check if status is being updated to 'Accepted'
                        if (isset($values[$statusFieldName]) && 
                            (trim($values[$statusFieldName]) == 'Accepted' || trim($values[$statusFieldName]) == ' Accepted')) {
                            
                            // Get the record ID (remove webservice prefix if present)
                            $recordIdForAcceptance = isset($this->recordValues['id']) ? $this->recordValues['id'] : null;
                            if ($recordIdForAcceptance) {
                                $cleanRecordId = is_string($recordIdForAcceptance) && strpos($recordIdForAcceptance, 'x') !== false 
                                    ? explode('x', $recordIdForAcceptance)[1] 
                                    : $recordIdForAcceptance;
                                
                                // Track this user's acceptance
                                $this->insertAcceptanceRecord($module, $cleanRecordId, $current_user->id, 'Accepted');
                                error_log("$module Debug - Acceptance tracked for user: " . $current_user->id . 
                                        " on record: " . $cleanRecordId);
                            }
                        }
                    }
                    if ($module == 'ServiceReports' || $module == 'RecommissioningReports') {
                        saveInventoryProductDetailsFromMobile(
                            $values['LineItemsAnother'],
                            $module,
                            $this->recordValues['id'],
                            $this->recordValues
                        );
                    }
                    $reportType = $this->recordValues['sr_ticket_type'];
                    if (($module == 'ServiceReports' || $module == 'RecommissioningReports') && ($reportType == 'PRE-DELIVERY' || $reportType == 'ERECTION AND COMMISSIONING')) {
                        saveInventoryProductDetailsFromMobileMASN($values['LineItemsMASN'], $module, $this->recordValues['id']);
                    }
                    if ($module == 'Equipment') {
                        saveContractsAvalibiltyValues($values['ContractsAvalibiltyValues'], $module, $this->recordValues['id']);
                    }
                } else {
                    if ($module == 'Calendar') {
                        if (!empty($this->recordValues['eventstatus']) && $this->recordValues['activitytype'] != 'Task') {
                            $module = 'Events';
                        }
                    }
                    
                    $this->recordValues['source'] = 'MOBILE';
                    $this->recordValues = vtws_create($module, $this->recordValues, $current_user);

                    if ($module == 'ServiceReports' || $module == 'RecommissioningReports') {
                        saveInventoryProductDetailsFromMobile($values['LineItemsAnother'], $module, $this->recordValues['id'], $this->recordValues);
                    }
                    $reportType = $this->recordValues['sr_ticket_type'];
                    if (($module == 'ServiceReports' || $module == 'RecommissioningReports') && ($reportType == 'PRE-DELIVERY' || $reportType == 'ERECTION AND COMMISSIONING')) {
                        saveInventoryProductDetailsFromMobileMASN($values['LineItemsMASN'], $module, $this->recordValues['id']);
                    }
                    if ($module == 'ServiceReports') {
                        global $adb;
                        $createdIdTickId = explode('x', $this->recordValues['ticket_id']);
                        $createdIdTickId = $createdIdTickId[1];
                        $query = "UPDATE vtiger_troubletickets SET status = ? WHERE ticketid=?";
                        $adb->pquery($query, array('In Progress', $createdIdTickId));
                    }
                                        
                    if ($module == 'HelpDesk') {
                        $this->recordValues['ticketstatus'] = 'Created';
                        $this->recordValues['source'] = 'MOBILE';
                        
                        // Create the record first
                        // $this->recordValues = vtws_create($module, $this->recordValues, $current_user);
                        
                        // Prepare entity data for notification
                        $entityData = new stdClass();
                        $entityData->data = $this->recordValues;
                        
                        // Send notification after record creation
                        SendHelpDeskNotification($entityData);
                    }
                }
                // Update the record id
                $request->set('record', $this->recordValues['id']);
                // Gather response with full details
                // $response = parent::process($request);
                $data = [];
                $data['id'] = $this->recordValues['id'];
                if ($module == 'Inout') {
                    if (empty($recordid)) {
                        $message = 'Successfully Allow In';
                    } else {
                        $message = 'Successfully Allow Out';
                    }
                } 
                if ($module == 'Attendance') {
                    if (empty($recordid)) {
                        // New record - default to sign in
                        $message = 'Successfully Signed In';
                    } else {
                        // Determine what time field was updated
                        if (isset($values['atten_signintime'])) {
                            $message = 'Successfully Signed In';
                        } elseif (isset($values['atten_breakintime'])) {
                            $message = 'Successfully Clocked Break Out';
                        } elseif (isset($values['atten_breakouttime'])) {
                            $message = 'Successfully Clocked Break In';
                        } elseif (isset($values['atten_signouttime'])) {
                            $message = 'Successfully Signed Out';
                        } else {
                            // Default fallback if no specific time field was updated
                            $message = 'Successfully Updated Attendance Record';
                        }
                    }
                }
                if ($module == 'BreakInout') {
                    if (empty($recordid)) {
                        // New record - default to sign in
                        $message = 'Successfully  Break Out';
                    } else {
                        // Determine what time field was updated
                        if (isset($values['break_out_time'])) {
                            $message = 'Successfully Break Out';
                        } elseif (isset($values['break_in_time'])) {
                            $message = 'Successfully Break In';
                        } else {
                            // Default fallback if no specific time field was updated
                            $message = 'Successfully Updated Attendance Record';
                        }
                    }
                }else {
                    if (empty($recordid)) {
                        $message = 'Successfully Created The Record';
                    } else {
                        $message = 'Successfully Updated The Record';
                    }
                }
                $data['message'] = $message;
                $date = new DateTime();
                $data['timestamp'] = $date->getTimestamp();
                $data['usercreatedid'] = $current_user->id;
                $data['useruniqeid'] = $current_user->id;
                global $hasSAPErrors, $ErrorMessage, $SAPDetailError;
                if (
                    $module == 'ServiceReports' || $module == 'ServiceOrders'
                    || $module == 'StockTransferOrders' || $module == 'SalesOrder'
                    || $module == 'RecommissioningReports'
                ) {
                    $data['hasSAPSyncErrors'] = $hasSAPErrors;
                    if ($hasSAPErrors == true) {
                        $response->setError(1501, $SAPDetailError);
                        $response->setErrorCreatedId($data['id']);
                        return $response;
                        // $data['message'] = $ErrorMessage;
                        // $data['DetailedErrorMessage'] = $SAPDetailError;
                    }
                }
                // if ($module == 'HelpDesk') {
                //  $this->CalculateAmountInWords($this->recordValues);
                // }
                $response->setApiSucessMessage($message);
                $response->setResult($data);
                return $response;
            } else {
                $response->setError("RECORD_NOT_FOUND", "Record does not exist");
                return $response;
            }
        } catch (DuplicateException $e) {
            $response->setError($e->getCode(), $e->getMessage());
        } catch (Exception $e) {
            $response->setError($e->getCode(), $e->getMessage());
        }
        return $response;
    }

    function CalculateAmountInWords($entityData)
    {
        if (
            $_REQUEST['action'] == 'HelpDeskAjax' || $_REQUEST['ajxaction'] == 'DETAILVIEW' ||
            $_REQUEST['action'] == 'MassEditSave' || $_REQUEST['action'] == 'ProcessDuplicates' || $_REQUEST['action'] == 'SaveAjax'
        ) {
            return;
        }
        global $adb;
        $data = $entityData;
        $recordIdWithwebserviceFormat = $data['id'];
        $recordId = explode('x', $recordIdWithwebserviceFormat);
        $recordId = $recordId[1];
        $num = (float) $data['hdnGrandTotal'];
        $amountInWords = getIndianCurrency($num);

        $updateSO = 'update vtiger_troubletickets set amount_in_words = ? where ticketid = ?';
        $adb->pquery($updateSO, array($amountInWords, $recordId));
    }

    function getIndianCurrency($number)
    {
        $decimal = round($number - ($no = floor($number)), 2) * 100;
        $hundred = null;
        $digits_length = strlen($no);
        $i = 0;
        $str = array();
        $words = array(
            0 => '',
            1 => 'One',
            2 => 'Two',
            3 => 'Three',
            4 => 'Four',
            5 => 'Five',
            6 => 'Six',
            7 => 'Seven',
            8 => 'Eight',
            9 => 'Nine',
            10 => 'Ten',
            11 => 'Eleven',
            12 => 'Twelve',
            13 => 'Thirteen',
            14 => 'Fourteen',
            15 => 'Fifteen',
            16 => 'Sixteen',
            17 => 'Seventeen',
            18 => 'Eighteen',
            19 => 'Nineteen',
            20 => 'Twenty',
            30 => 'Thirty',
            40 => 'Forty',
            50 => 'Fifty',
            60 => 'Sixty',
            70 => 'Seventy',
            80 => 'Eighty',
            90 => 'Ninety'
        );
        $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
        while ($i < $digits_length) {
            $divider = ($i == 2) ? 10 : 100;
            $number = floor($no % $divider);
            $no = floor($no / $divider);
            $i += $divider == 10 ? 1 : 2;
            if ($number) {
                $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                $str[] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural . ' ' . $hundred : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural . ' ' . $hundred;
            } else
                $str[] = null;
        }
        $Rupees = implode('', array_reverse($str));
        $paise = ($decimal > 0) ? " " . ($words[$decimal / 10] . " " . $words[$decimal % 10]) . ' Paise' : '';
        //    return ($Rupees ? $Rupees . 'Rupees ' : '') .'AND'. $paise;
        return ($Rupees ? 'Rupees ' . $Rupees . ' Only' : '');
    }
}
