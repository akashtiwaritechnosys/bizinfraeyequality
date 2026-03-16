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
            
            if (!$userData) {
                $response->setError(100, 'User not found');
                return $response;
            }
            
            $username = $userData['user_name'];
            $userType = $userData['type'];

            // Handle user creation/retrieval for vtiger_users table
            $current_user = CRMEntity::getInstance('Users');
            $current_user->column_fields['user_name'] = $username;
            $current_user->id = $current_user->retrieve_user_id($username);
            
            // If user doesn't exist in vtiger_users, create a basic entry or handle appropriately
            if (!$current_user->id) {
                // For employees without email, we'll use a fallback approach
                if ($userType === 'Employee') {
                    // Use serviceengineerid as user ID for JWT generation
                    $current_user->id = $userData['serviceengineerid'] ?? $userData['usercreatedid'];
                    $current_user->column_fields['user_name'] = $username;
                    $current_user->user_password = 'default_password'; // You might want to set this properly
                } else {
                    // For owners, try to retrieve or create user
                    $current_user->id = $userData['ownerid'] ?? $userData['usercreatedid'];
                    $current_user->column_fields['user_name'] = $username;
                    $current_user->user_password = 'default_password';
                }
            } else {
                $current_user->retrieveCurrentUserInfoFromFile($current_user->id);
            }
            
            $this->setActiveUser($current_user);

            // Generate JWT token
            require __DIR__ . DIRECTORY_SEPARATOR . 'autoload.php';
            $key = "ONSGVGFDKNBXVDAWTYSVSCDX" . ($current_user->user_password ?? 'default_password') . $current_user->column_fields['user_name'];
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
                'password' => null,
                'useruniqeid' => $current_user->id,
                'timestamp' => (new DateTime())->getTimestamp(),
                'message' => 'You Have Logged in Successfully',
            ]);
        
            // Fetch user image details
            $imageUrl = $this->getUserImageDetails($current_user->id);
            $result['imagename'] = $imageUrl;
        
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

            if ($httpCode == 200 && stripos($response, 'Submitted') !== false) {
                return true;
            }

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

    // function getUserDataByMobile($mobileNumber) {
    //     global $adb;
        
    //     // First try to get Owner data
    //     $ownerSql = "SELECT o.ownerid, o.owntenant_email AS email, o.approval_status, 'Owner' AS type,
    //                         COALESCE(u.user_name, CONCAT('owner_', o.ownerid)) AS user_name
    //                  FROM vtiger_owner o
    //                  LEFT JOIN vtiger_users u ON u.email1 = o.owntenant_email
    //                  INNER JOIN vtiger_crmentity c ON c.crmid = o.ownerid
    //                  WHERE o.owntenant_mobile = ? AND c.deleted = 0
    //                  ORDER BY o.ownerid DESC LIMIT 1";
        
    //     $result = $adb->pquery($ownerSql, array($mobileNumber));
        
    //     if ($adb->num_rows($result) > 0) {
    //         return $adb->fetchByAssoc($result);
    //     }
        
    //     // If no Owner found, try ServiceEngineer
    //     $employeeSql = "SELECT se.serviceengineerid, se.email AS email, se.approval_status, 'Employee' AS type,
    //                           COALESCE(u.user_name, se.badge_no, CONCAT('emp_', se.serviceengineerid)) AS user_name
    //                    FROM vtiger_serviceengineer se
    //                    LEFT JOIN vtiger_users u ON u.email1 = se.email
    //                    INNER JOIN vtiger_crmentity c ON c.crmid = se.serviceengineerid
    //                    WHERE se.phone = ? AND c.deleted = 0
    //                    ORDER BY se.serviceengineerid DESC LIMIT 1";
        
    //     $result = $adb->pquery($employeeSql, array($mobileNumber));
        
    //     return $adb->num_rows($result) > 0 ? $adb->fetchByAssoc($result) : false;
    // }

    function getUserDataByMobile($mobileNumber) {
        global $adb;

        // Try Owner first
        $ownerSql = "SELECT o.ownerid, o.owntenant_email AS email, o.approval_status, 'Owner' AS type,
                            COALESCE(u.user_name, CONCAT('owner_', o.ownerid)) AS user_name
                    FROM vtiger_owner o
                    LEFT JOIN vtiger_users u ON u.email1 = o.owntenant_email
                    INNER JOIN vtiger_crmentity c ON c.crmid = o.ownerid
                    WHERE o.owntenant_mobile = ? AND c.deleted = 0
                    ORDER BY o.ownerid DESC LIMIT 1";

        $result = $adb->pquery($ownerSql, array($mobileNumber));

        if ($adb->num_rows($result) > 0) {
            return $adb->fetchByAssoc($result);
        }

        // Try Service Engineer
        $employeeSql = "SELECT se.serviceengineerid, se.email AS email, se.approval_status, 'Employee' AS type,
                            COALESCE(se.badge_no, CONCAT('emp_', se.serviceengineerid)) AS user_name
                        FROM vtiger_serviceengineer se
                        INNER JOIN vtiger_crmentity c ON c.crmid = se.serviceengineerid
                        WHERE se.phone = ? AND c.deleted = 0
                        ORDER BY se.serviceengineerid DESC LIMIT 1";

        $result = $adb->pquery($employeeSql, array($mobileNumber));

        if ($adb->num_rows($result) > 0) {
            $data = $adb->fetchByAssoc($result);
            
            // Ensure user_name is unique even without email
            if (empty($data['user_name'])) {
                $data['user_name'] = 'emp_' . $data['serviceengineerid'];
            }

            return $data;
        }

        return false;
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
        global $adb;
        
        // Updated query to handle cases where badge_no might be null
        $sql = 'SELECT serviceengineerid, phone, sub_service_manager_role, badge_no
                FROM vtiger_serviceengineer
                INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_serviceengineer.serviceengineerid
                WHERE (badge_no = ? OR serviceengineerid = ?) AND vtiger_crmentity.deleted = 0
                ORDER BY serviceengineerid DESC LIMIT 1';
        
        // Extract numeric ID if username is in format like 'emp_123'
        $numericId = preg_match('/emp_(\d+)/', $username, $matches) ? $matches[1] : null;
        
        $sqlResult = $adb->pquery($sql, array($username, $numericId));
        
        if ($adb->num_rows($sqlResult) == 0) {
            // Fallback: search by phone number
            $sql = 'SELECT serviceengineerid, phone, sub_service_manager_role, badge_no
                    FROM vtiger_serviceengineer
                    INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_serviceengineer.serviceengineerid
                    WHERE phone = ? AND vtiger_crmentity.deleted = 0
                    ORDER BY serviceengineerid DESC LIMIT 1';
            $sqlResult = $adb->pquery($sql, array($username));
        }
        
        $dataRow = $adb->fetchByAssoc($sqlResult, 0);
        
        if (!$dataRow) {
            return array();
        }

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
/**new */