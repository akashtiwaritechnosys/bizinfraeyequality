<?php
include_once 'vtlib/Vtiger/Module.php';
include_once "include/utils/VtlibUtils.php";
include_once "include/utils/CommonUtils.php";
include_once "includes/Loader.php";
include_once 'includes/runtime/BaseModel.php';
include_once "includes/http/Request.php";
include_once "include/Webservices/Custom/ChangePassword.php";
include_once "include/Webservices/Utils.php";
include_once "includes/runtime/EntryPoint.php";
include_once "modules/vtiger/helpers/ShortURL.php";
vimport('includes.runtime.EntryPoint');
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Mobile_WS_DoOTPLogin extends Mobile_WS_Controller {
    private static $userURLCache = [];

    function requireLogin() {
        return false;
    }

    function process(Mobile_API_Request $request) {
        global $adb;
        $response = new Mobile_API_Response();

        try {
            // Verify OTP
            $trackingId = $request->get('tracking_url');
            $otp = $request->get('otp');
            if (empty($trackingId)) {
                $response->setResult(array(
                    'statuscode' => 0,
                    'statusMessage' => 'Tracking URL is missing',
                    'data' => array()
                ));
                return $response;
            }


            global $handlerData;
            $status = true;
            $shortURLModel = Vtiger_ShortURL_Helper::getInstance(vtlib_purify($trackingId));
            // $shortURLModel = Vtiger_ShortURL_Helper::getInstance($trackingId);
            if (!$shortURLModel) {
                $status = 'Invalid tracking URL';
            }
            $handlerData = $shortURLModel->handler_data;
            if (empty($handlerData)) {
                $status = 'Invalid OTP data';
            }

            if ($otp != $handlerData['otp']) {
                $status = 'Invalid OTP';
            }

            if (time() > $handlerData['time']) {
                $status = 'OTP has expired';
            }



            if ($status !== true) {
                $response->setError(100, $status);
                return $response;
            }

            // Proceed with login after successful OTP verification
            $mobileNumber = $handlerData['mobile'];
            $userData = $this->getUserDataByMobile($mobileNumber);
            $username = $userData['user_name'];
            $userType = $userData['type'];

            $current_user = CRMEntity::getInstance('Users');
            $current_user->column_fields['user_name'] = $username;
            $current_user->id = $current_user->retrieve_user_id($username);
            $current_user->retrieveCurrentUserInfoFromFile($current_user->id);
            $this->setActiveUser($current_user);

            // Generate JWT token
            require __DIR__ . DIRECTORY_SEPARATOR . 'autoload.php';
            $key = "ONSGVGFDKNBXVDAWTYSVSCDX" . $current_user->user_password . $current_user->user_name;
            $payload = ['userid' => $current_user->id];
            $jwt = JWT::encode($payload, $key, 'HS256');

            // Get profile data based on user type
            $profileData = ($userType === 'Owner') ?
                $this->getOwnerProfileData($mobileNumber) :
                $this->getEmployeeProfileData($username);

            $societyInfo = $this->getSocietyAddress();

    
                // Prepare result
                $result = array_merge($profileData, $societyInfo, [
                    'assign_user_id' => $current_user->id,
                    'access_token' => $jwt,
                    'username' => $username,
                    'password' => $password,
                    'useruniqeid' => $current_user->id,
                    'timestamp' => (new DateTime())->getTimestamp(),
                    'message' => 'You Have Logged in Successfully',
                ]);
            
                // Fetch user image details
                $imageUrl = $this->getUserImageDetails($current_user->id);
                $result['imagename'] = $imageUrl; // Add image URL to result
            
                // Set success message and response data
                $response->setApiSucessMessage('Successfully Logged In');
                $response->setResult($result);
            
                // Post-process the response
                $this->postProcess($response);
            
                return $response;
            } catch (Exception $e) {
                $response->setApiErrorMessage('Login Error: ' . $e->getMessage());
                $response->setResult([]);
                return $response;
            }
            
    }

    private function generateShortURL($handler_data) {
        $options = array(
            'handler_path' => 'modules/Users/handlers/ForgotPassword.php',
            'handler_class' => 'Users_ForgotPassword_Handler',
            'handler_function' => 'changePassword',
            'onetime' => 1,
            'handler_data' => $handler_data
        );
        // print_r($handler_data); exit;
        return Vtiger_ShortURL_Helper::generateURLMobile($options);
    }

    function sendOTPToMobile($mobileNumber, $generatedOTP) {
        try {
            $apiUrl = "https://onlysms.co.in/api/sms.aspx";
            $params = [
                'GSMID' => 'BZTINF',
                'PEID' => '1701173331130180744',
                'UNICODE' => 'TEXT',
                'TEMPID' => '1707173694843413345',
                'Message' => $generatedOTP . " is your OTP/Verification code for Signup and is valid for 5 minutes. Do not share this with anyone BZTINF.",
                'UserPass' => 'Biz909@',
                'UserID' => 'biztechotp',
                'MobileNo' => $mobileNumber
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $apiUrl . '?' . http_build_query($params));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 20);
            curl_setopt($ch, CURLOPT_HTTPGET, true);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if (curl_errno($ch)) {
                error_log('Curl error: ' . curl_error($ch));
                curl_close($ch);
                return false;
            }

            curl_close($ch);

            error_log('SMS API Response: ' . $response);
            error_log('HTTP Code: ' . $httpCode);

            // Check if response contains "Submitted" anywhere in the string
            if ($httpCode == 200 && stripos($response, 'Submitted') !== false) {
                return true;
            }

            // Log failed response for debugging
            error_log('SMS sending failed. Response: ' . $response);
            error_log('Request params: ' . json_encode($params));

            return false;
        } catch (Exception $e) {
            error_log('SMS sending error: ' . $e->getMessage());
            return false;
        }
    }

    private function verifyOTP($trackingId, $otp) {
        global $handlerData;
        //   $status = Vtiger_ShortURL_Helper::handleForgotPasswordMobile(vtlib_purify($trackingId));
        $shortURLModel = Vtiger_ShortURL_Helper::getInstance($trackingId);
        if (!$shortURLModel) {
            return 'Invalid tracking URL';
        }
        $handlerData = $shortURLModel->handler_data;
        if (empty($handlerData)) {
            return 'Invalid OTP data';
        }

        if ($otp != $handlerData['otp']) {
            return 'Invalid OTP';
        }

        // if (time() > $handlerData['time']) {
        //     return 'OTP has expired';
        // }

        return true;
    }

    private function getMobileNumber($trackingId) {
        global $handlerData;
        $status = Vtiger_ShortURL_Helper::handleForgotPasswordMobile(vtlib_purify($trackingId));

        $shortURLModel = Vtiger_ShortURL_Helper::getInstance($trackingId);
        if (!$shortURLModel) {
            return 'Invalid tracking URL';
        }
        $handlerData = $shortURLModel->handler_data;
        return $handlerData['mobile'];
    }

    private function checkMobileNumberExistsInModules($mobileNumber) {
        global $adb;
        $sql = "
            SELECT 1
            FROM (
                SELECT owntenant_mobile as phone FROM vtiger_owner
                UNION
                SELECT phone FROM vtiger_serviceengineer
            ) combined
            WHERE phone = ?";

        $result = $adb->pquery($sql, array($mobileNumber));
        return $adb->num_rows($result) > 0;
    }

    public function getUserImageDetails($recordId) {
        if (empty($recordId)) {
            return NULL;
        }
        global $site_URL_NonHttp;
        $db = PearDatabase::getInstance();

        if (!isset(self::$userURLCache[$recordId])) {
            $query = "SELECT vtiger_attachments.attachmentsid, vtiger_attachments.path,
                    vtiger_attachments.name, vtiger_attachments.storedname FROM vtiger_attachments
                    LEFT JOIN vtiger_salesmanattachmentsrel
                    ON vtiger_salesmanattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid
                    WHERE vtiger_salesmanattachmentsrel.smid=? order by attachmentsid desc limit 1";
            $result = $db->pquery($query, array($recordId));

            $storedname = $db->query_result($result, 0, 'storedname');
            $imagePath = $db->query_result($result, 0, 'path');
            $imageId = $db->query_result($result, 0, 'attachmentsid');

            if (empty($imagePath)) {
                self::$userURLCache[$recordId] = NULL;
            } else {
                self::$userURLCache[$recordId] = $site_URL_NonHttp . $imagePath . $imageId . '_' . $storedname;
            }
        }

        return self::$userURLCache[$recordId];
    }

    function getUserDataByMobile($mobileNumber) {
        global $adb;
        $sql = "
            SELECT u.user_name, o.owntenant_email AS email, o.approval_status, 'Owner' AS type
            FROM vtiger_owner o
            INNER JOIN vtiger_users u ON u.email1 = o.owntenant_email
            WHERE o.owntenant_mobile = ?
            UNION
            SELECT u.user_name, se.email AS email, se.approval_status, 'Employee' AS type
            FROM vtiger_serviceengineer se
            INNER JOIN vtiger_users u ON u.email1 = se.email
            WHERE se.phone = ?
            UNION
            SELECT u.user_name, ie.infraemp_email AS email, ie.infraemp_approval_status, 'InfraEmployee' AS type
            FROM vtiger_infraemployee ie
            INNER JOIN vtiger_users u ON u.email1 = ie.infraemp_email
            WHERE ie.infraemp_mobile = ?";
        $result = $adb->pquery($sql, array($mobileNumber, $mobileNumber, $mobileNumber));
        return $adb->num_rows($result) > 0 ? $adb->fetchByAssoc($result) : false;
    }

    function getOwnerProfileData($mobileNumber) {
        global $adb;
        $sql = 'SELECT ownerid, owntenant_mobile, owntenant_email, owntenant_role, related_society, related_block, related_flat
                FROM vtiger_owner
                INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_owner.ownerid
                WHERE owntenant_mobile = ? AND vtiger_crmentity.deleted = 0
                ORDER BY ownerid DESC LIMIT 1';
        $sqlResult = $adb->pquery($sql, array($mobileNumber));
        $dataRow = $adb->fetchByAssoc($sqlResult, 0);

        $recordModel = Vtiger_Record_Model::getInstanceById($dataRow['ownerid'], 'Owner');
        $emData = $recordModel->getData();
        unset($emData['confirm_password'], $emData['user_password']);

        $relatedNames = $this->getRelatedNames(
            $dataRow['related_society'],
            $dataRow['related_block'],
            $dataRow['related_flat']
        );

        $profileData = array_merge($emData, $relatedNames);

        return array(
            'usercreatedid' => $dataRow['ownerid'],
            'usermobilenumber' => $dataRow['owntenant_mobile'],
            'useremail' => $dataRow['owntenant_email'],
            'userRole' => $dataRow['owntenant_role'],
            'profileInfo' => $profileData,
            'imagename' => $this->getUserImageDetails($dataRow['ownerid'])
        );
    }

    function getEmployeeProfileData($username) {
        // Check for both ServiceEngineer and InfraEmployee
        global $adb;
        
        // Try ServiceEngineer first
        $sqlSE = 'SELECT serviceengineerid, phone, sub_service_manager_role
                FROM vtiger_serviceengineer
                INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_serviceengineer.serviceengineerid
                WHERE badge_no = ? AND vtiger_crmentity.deleted = 0
                ORDER BY serviceengineerid DESC LIMIT 1';
        $sqlResultSE = $adb->pquery($sqlSE, array($username));
        
        if ($adb->num_rows($sqlResultSE) > 0) {
            $dataRow = $adb->fetchByAssoc($sqlResultSE, 0);

            $recordModel = Vtiger_Record_Model::getInstanceById($dataRow['serviceengineerid'], 'ServiceEngineer');
            $emData = $recordModel->getData();
            unset($emData['confirm_password'], $emData['user_password']);

            $date = new DateTime();
            $role = $dataRow['sub_service_manager_role'] ?: 'None';

            return array(
                'usercreatedid' => $dataRow['serviceengineerid'],
                'usermobilenumber' => $dataRow['phone'],
                'userRole' => $role,
                'profileInfo' => $emData,
                'timestamp' => $date->getTimestamp(),
                'imagename' => $this->getUserImageDetails($dataRow['serviceengineerid'])
            );
        }
        
        // If not ServiceEngineer, try InfraEmployee
        $sqlIE = 'SELECT infraemployeeid, infraemp_mobile, infraemp_role
                FROM vtiger_infraemployee
                INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_infraemployee.infraemployeeid
                WHERE badge_no = ? AND vtiger_crmentity.deleted = 0
                ORDER BY infraemployeeid DESC LIMIT 1';
        $sqlResultIE = $adb->pquery($sqlIE, array($username));
        
        if ($adb->num_rows($sqlResultIE) > 0) {
            $dataRow = $adb->fetchByAssoc($sqlResultIE, 0);

            $recordModel = Vtiger_Record_Model::getInstanceById($dataRow['infraemployeeid'], 'InfraEmployee');
            $emData = $recordModel->getData();
            unset($emData['confirm_password'], $emData['infraemp_password']);

            $date = new DateTime();
            $role = $dataRow['infraemp_role'] ?: 'None';

            return array(
                'usercreatedid' => $dataRow['infraemployeeid'],
                'usermobilenumber' => $dataRow['infraemp_mobile'],
                'userRole' => $role,
                'profileInfo' => $emData,
                'timestamp' => $date->getTimestamp(),
                'imagename' => $this->getUserImageDetails($dataRow['infraemployeeid'])
            );
        }
        
        return false;
    }

    private function getInfraEmployeeProfileData($mobileNumber) {
        global $adb;
        $sql = 'SELECT infraemployeeid, infraemp_mobile, infraemp_email, infraemp_role, infraemp_city, infraemp_district, infraemp_state
                FROM vtiger_infraemployee
                INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_infraemployee.infraemployeeid
                WHERE infraemp_mobile = ? AND vtiger_crmentity.deleted = 0
                ORDER BY infraemployeeid DESC LIMIT 1';
        $sqlResult = $adb->pquery($sql, array($mobileNumber));
        $dataRow = $adb->fetchByAssoc($sqlResult, 0);

        $recordModel = Vtiger_Record_Model::getInstanceById($dataRow['infraemployeeid'], 'InfraEmployee');
        $emData = $recordModel->getData();
        unset($emData['confirm_password'], $emData['infraemp_password']);

        $date = new DateTime();
        $role = $dataRow['infraemp_role'] ?: 'None';

        return array(
            'usercreatedid' => $dataRow['infraemployeeid'],
            'usermobilenumber' => $dataRow['infraemp_mobile'],
            'userRole' => $role,
            'userEmail' => $dataRow['infraemp_email'],
            'profileInfo' => $emData,
            'timestamp' => $date->getTimestamp(),
            'location' => [
                'city' => $dataRow['infraemp_city'],
                'district' => $dataRow['infraemp_district'],
                'state' => $dataRow['infraemp_state']
            ],
            'imagename' => $this->getUserImageDetails($dataRow['infraemployeeid'])
        );
    }

    function getRelatedNames($societyId, $blockId, $flatId) {
        global $adb;

        $relatedNames = array(
            'societyName' => null,
            'blockName' => null,
            'Society No' => null
        );

        if (!empty($societyId)) {
            $sql = "SELECT accountname FROM vtiger_account WHERE accountid = ?";
            $result = $adb->pquery($sql, array($societyId));
            if ($adb->num_rows($result) > 0) {
                $relatedNames['societyName'] = $adb->query_result($result, 0, 'accountname');
            }
        }

        if (!empty($blockId)) {
            $sql = "SELECT blockname FROM vtiger_socblocks WHERE socblocksid = ?";
            $result = $adb->pquery($sql, array($blockId));
            if ($adb->num_rows($result) > 0) {
                $relatedNames['blockName'] = $adb->query_result($result, 0, 'blockname');
            }
        }

        if (!empty($flatId)) {
            $sql = "SELECT platname FROM vtiger_plat WHERE platid = ?";
            $result = $adb->pquery($sql, array($flatId));
            if ($adb->num_rows($result) > 0) {
                $relatedNames['Society No'] = $adb->query_result($result, 0, 'platname');
            }
        }

        return $relatedNames;
    }

    function getSocietyAddress() {
        global $adb;

        $sql = 'SELECT a.address, a.soc_pincode, a.soc_city, a.soc_district, a.soc_state, q.qrcodeid 
                FROM vtiger_account a
                INNER JOIN vtiger_qrcode q ON q.accountid = a.accountid 
                ORDER BY a.accountid DESC 
                LIMIT 1';

        $sqlResult = $adb->pquery($sql, array());

        if ($sqlResult && $adb->num_rows($sqlResult) > 0) {
            $row = $adb->fetch_array($sqlResult);

            return array(
                'address' => $row['address'] ?? '',
                'soc_pincode' => $row['soc_pincode'] ?? '',
                'soc_city' => $row['soc_city'] ?? '',
                'soc_district' => $row['soc_district'] ?? '',
                'soc_state' => $row['soc_state'] ?? '',
                'qrcodeid' => '105x' . ($row['qrcodeid'] ?? '')
            );
        }

        return array(
            'address' => '',
            'soc_pincode' => '',
            'soc_city' => '',
            'soc_district' => '',
            'soc_state' => '',
            'qrcodeid' => ''
        );
    }

    function postProcess(Mobile_API_Response $response) {
        return $response;
    }
}
