<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
include_once dirname(__FILE__) . '/FetchRecordWithGrouping.php';

include_once 'include/Webservices/Create.php';
include_once 'include/Webservices/Update.php';
include_once 'modules/HelpDesk/SendNotification.php';
include_once 'modules/Notice/SendNotification.php';
include_once 'modules/DomesticHelp/SendNotification.php';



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
    // function formatTimeValue($timeFields) {
    //     if (empty($timeFields)) return '';

    //     // Convert time to 24-hour format for database storage
    //     $datetime = DateTime::createFromFormat('H:i A', $timeFields);
    //     if (!$datetime) {
    //         // Log or handle invalid time format
    //         return $timeFields; // Return as-is if format is invalid
    //     }
    //     return $datetime->format('H:i:s');
    // }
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

        // Format in 24-hour time ensuring PM times are correctly handled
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


    function process(Mobile_API_Request $request)
    {
        global $current_user, $adb; // Required for vtws_update API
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
        } else {
            $values = $valuesJSONString; // Either empty or already decoded.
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
        if ($module == 'DeliveryApproval' || $module  == 'GuestApproval') {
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


        //      if ($module == 'GuardDir') {
        //          $mobileNumber =  $values['guarddir_mobile'];

        //          $query = "SELECT id FROM vtiger_users WHERE phone_mobile = ?";
        //          $result = $adb->pquery($query, array($mobileNumber));

        //          if ($adb->num_rows($result) == 0) {
        //              $response = new Mobile_API_Response();
        //              $response->setError(1501, "Person is not available in the society.");
        //              return $response;
        //          }
        //          if ($module == 'GuardDir') {
        //              $guardDirQuery = "SELECT guarddirid FROM vtiger_guarddir WHERE guarddir_mobile = ?";
        //              $guardDirResult = $adb->pquery($guardDirQuery, array($mobileNumber));

        //              if ($adb->num_rows($guardDirResult) > 0) {
        //                  $response = new Mobile_API_Response();
        //                  $response->setError(1502, "This mobile number is already registered in GuardDir. It must be unique.");
        //                  return $response;
        //              }
        //          }

        //      }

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
                    if (($module == 'Inout' || $module == 'Attendance' || $module == 'PaymentDetail' || $module == 'GatePass') && in_array($name, $timeFields)) {
                        $this->recordValues[$name] = $this->formatTimeValue($value);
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
                    if ($module == 'Notice') {
                        SendNoticeNotification($entityData);
                    }
                    if ($module == 'DomesticHelp') {
                        SendDomesticHelpNotification($entityData);
                    }
                    if ($module == 'HelpDesk') {

                        $this->recordValues['ticketstatus'] = 'Created';
                        // Send notification to facility manager
                        SendNotification($entityData);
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
                } else {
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
