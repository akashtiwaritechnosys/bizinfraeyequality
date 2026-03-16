<?php
session_start();
//  error_reporting(E_ALL);
// ini_set('display_errors', 1);

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
 
class Mobile_WS_OwnerLogin extends Mobile_WS_Controller {
	private static $userURLCache = [];
	function requireLogin() {
        return false;
    }

    function process(Mobile_API_Request $request) {
        global $adb;
        $response = new Mobile_API_Response();
    
        $mobileNumber = $request->get('mobile_number'); // Mobile Number
        $otp = $request->get('otp'); // OTP
    
        if (empty($mobileNumber)) {
            $response->setError(1501, 'Mobile Number is Missing');
            return $response;
        }
    
        $existsInModules = $this->checkMobileNumberExistsInModules($mobileNumber);
        $existsInUsers = $this->checkMobileNumberExistsInUsers($mobileNumber);
    
        if ($existsInModules && !$existsInUsers) {
            $response->setError(1501, 'User Verification is Pending');
            return $response;
        }
    
        if (!$existsInModules) {
            $response->setError(1501, 'You are Not Registered');
            return $response;
        }
   
        if (empty($otp)) {
            $otp = $this->generateOTP($mobileNumber);
            $response->setError(1501, 'OTP is Missing');
            return $response;
        }
    
        // Check if mobile number exists in the system
        $userData = $this->getUserDataByMobile($mobileNumber);
        if (!$userData) {
            $response->setError(1501, 'User Not Found');
            return $response;
        }
    
        // Verify OTP
        $otpValid = $this->verifyOTP($mobileNumber, $otp);
        if (!$otpValid) {
            $response->setError(1501, 'Invalid OTP');
            return $response;
        }
   
        $username = $userData['user_name'];
        $userType = $userData['type']; 
    
        $current_user = CRMEntity::getInstance('Users');
        $current_user->column_fields['user_name'] = $username;

        if ($userData['approval_status'] == 'Rejected') {
            $response->setError(1501, 'User Verification Rejected. Please Sign Up Again.');
            return $response;
        }

        $current_user->id = $current_user->retrieve_user_id($username);
        $current_user->retrieveCurrentUserInfoFromFile($current_user->id);
        $this->setActiveUser($current_user);

        require __DIR__ . DIRECTORY_SEPARATOR . 'autoload.php';
        $key = "ONSGVGFDKNBXVDAWTYSVSCDX" . $current_user->user_password . $current_user->user_name;
        $payload = ['userid' => $current_user->id];
        $jwt = JWT::encode($payload, $key, 'HS256');
    
        $profileData = ($userType === 'Owner') ? 
                       $this->getOwnerProfileData($mobileNumber) : 
                       $this->getEmployeeProfileData($username);
    
        $societyInfo = $this->getSocietyAddress();

        $result = array_merge($profileData, $societyInfo, [
            'assign_user_id' => $current_user->id,
            'access_token' => $jwt,
            'username' => $username,
            'useruniqeid' => $current_user->id,
            'timestamp' => (new DateTime())->getTimestamp(),
            'message' => 'You Have Logged in Successfully',
        ]);
    
        $imageUrl = $this->getUserImageDetails($current_user->id);
        $result['imagename'] = $imageUrl;
    
        $response->setApiSucessMessage('Successfully Logged In');
        $response->setResult($result);
        $this->postProcess($response);
    
        return $response;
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

    private function checkMobileNumberExistsInUsers($mobileNumber) {
        global $adb;
        $sql = "SELECT 1 FROM vtiger_users WHERE phone_mobile = ?";
        $result = $adb->pquery($sql, array($mobileNumber));
        return $adb->num_rows($result) > 0;
    }
	public function getUserImageDetails($recordId) {
        if (empty($recordId)) {
            return NULL;
        }
        global $site_URL_NonHttp;
        $db = PearDatabase::getInstance();
        $url = NULL;
        if (!self::$userURLCache[$recordId]) {
            $query = "SELECT vtiger_attachments.attachmentsid, vtiger_attachments.path,
                    vtiger_attachments.name, vtiger_attachments.storedname FROM vtiger_attachments
                    LEFT JOIN vtiger_salesmanattachmentsrel
                    ON vtiger_salesmanattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid
                    WHERE vtiger_salesmanattachmentsrel.smid=? order by attachmentsid desc limit 1";
            $result = $db->pquery($query, array($recordId));
            // print_r($result); exit;
            $storedname = $db->query_result($result, 0, 'storedname');
            $imagePath = $db->query_result($result, 0, 'path');
            $imageId = $db->query_result($result, 0, 'attachmentsid');
            $url = $site_URL_NonHttp . $imagePath. $imageId .'_'.$storedname;
            self::$userURLCache[$recordId] = $url;
            if (empty($imagePath)) {
                self::$userURLCache[$recordId] = NULL;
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
            WHERE se.phone = ?";
        $result = $adb->pquery($sql, [$mobileNumber, $mobileNumber]);
        return $adb->num_rows($result) > 0 ? $adb->fetchByAssoc($result) : false;
    }
	function getOwnerProfileData($mobileNumber) {
        global $adb;
        $sql = 'SELECT ownerid, owntenant_mobile, owntenant_email, owntenant_role, related_society, related_block, related_flat
                FROM vtiger_owner
                INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_owner.ownerid
                WHERE owntenant_mobile = ? AND vtiger_crmentity.deleted = 0
                ORDER BY ownerid DESC LIMIT 1';
        $sqlResult = $adb->pquery($sql, [$mobileNumber]);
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
    
        return [
            'usercreatedid' => $dataRow['ownerid'],
            'usermobilenumber' => $dataRow['owntenant_mobile'],
            'useremail' => $dataRow['owntenant_email'],
            'userRole' => $dataRow['owntenant_role'],
            'profileInfo' => $profileData,
            'imagename' => $this->getUserImageDetails($dataRow['ownerid']),
        ];
    }
 
    function getEmployeeProfileData($username) {
              
        global $adb;
        $sql = 'SELECT serviceengineerid, phone, sub_service_manager_role
                FROM vtiger_serviceengineer
                INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_serviceengineer.serviceengineerid
                WHERE (badge_no = ? OR phone = ?) AND vtiger_crmentity.deleted = 0
                ORDER BY serviceengineerid DESC LIMIT 1';
        $sqlResult = $adb->pquery($sql, [$username,$mobileNumber]);
        // print_r($sqlResult); exit;
        $dataRow = $adb->fetchByAssoc($sqlResult, 0);
   
        $recordModel = Vtiger_Record_Model::getInstanceById($dataRow['serviceengineerid'], 'ServiceEngineer');
        $emData = $recordModel->getData();
        unset($emData['confirm_password'], $emData['user_password']);
 
        $date = new DateTime();
        $role = $dataRow['sub_service_manager_role'] ?: 'None';
     
        return [
            'usercreatedid' => $dataRow['serviceengineerid'],
            'usermobilenumber' => $dataRow['phone'],
            'userRole' => $role,
            'profileInfo' => $emData,
            'timestamp' => $date->getTimestamp(),
            'imagename' => $this->getUserImageDetails($dataRow['serviceengineerid']),
        ];
    }
	function getRelatedNames($societyId, $blockId, $flatId) {
        global $adb;

        $relatedNames = [
            'societyName' => null,
            'blockName' => null,
            'Society No' => null
        ];

        if (!empty($societyId)) {
            $sql = "SELECT accountname FROM vtiger_account WHERE accountid = ?";
            $result = $adb->pquery($sql, [$societyId]);
            if ($adb->num_rows($result) > 0) {
                $relatedNames['societyName'] = $adb->query_result($result, 0, 'accountname');
            }
            // print_r($result); exit;
        }

        if (!empty($blockId)) {
            $sql = "SELECT blockname FROM vtiger_socblocks WHERE socblocksid = ?";
            $result = $adb->pquery($sql, [$blockId]);
            if ($adb->num_rows($result) > 0) {
                $relatedNames['blockName'] = $adb->query_result($result, 0, 'blockname');
            }
        }

        if (!empty($flatId)) {
            $sql = "SELECT platname FROM vtiger_plat WHERE platid = ?";
            $result = $adb->pquery($sql, [$flatId]);
            if ($adb->num_rows($result) > 0) {
                $relatedNames['Society No'] = $adb->query_result($result, 0, 'platname');
            }
            // print_r($result); exit;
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
        
        $sqlResult = $adb->pquery($sql, []);
    
        if ($sqlResult && $adb->num_rows($sqlResult) > 0) {
            $row = $adb->fetch_array($sqlResult);
    
            return [
                'address' => $row['address'] ?? '',
                'soc_pincode' => $row['soc_pincode'] ?? '',
                'soc_city' => $row['soc_city'] ?? '',
                'soc_district' => $row['soc_district'] ?? '',
                'soc_state' => $row['soc_state'] ?? '',
                'qrcodeid' => '105x'.$row['qrcodeid'] ?? '',
            ];
        }
    
        return [
            'address' => '',
            'soc_pincode' => '',
            'soc_city' => '',
            'soc_district' => '',
            'soc_state' => '',
            'qrcodeid' => '',
        ];
    }
    
      
    function postProcess(Mobile_API_Response $response) {
        return $response;
    }


    function generateOTP($mobileNumber) {
        session_start(); 
        $sessionKey = 'otp_' . $mobileNumber;
        if (isset($_SESSION[$sessionKey])) {
            unset($_SESSION[$sessionKey]);
        }
        $otp = rand(100000, 999999); 
        $_SESSION[$sessionKey] = $otp; 

        // var_dump($_SESSION); // Debugging session content
        $res = $this->sendOTPToMobile($mobileNumber, $otp);
    
        return $otp; 
    }
    
    function sendOTPToMobile($mobileNumber, $otp) {
		$apiUrl = "https://onlysms.co.in/api/sms.aspx";
        $params = [
            'GSMID' => 'BZTINF',
            'PEID' => '1701173331130180744',
            'UNICODE' => 'TEXT',
            'TEMPID' => '1707173694843413345',
            'Message' => $otp . " is your OTP/Verification code for Signup and is valid for 5 minutes. Do not share this with anyone BZTINF.",
            'UserPass' => 'Biz909@',
            'UserID' => 'biztechotp',
            'MobileNo' => $mobileNumber
        ];
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params)); 
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
        $response = curl_exec($ch);
		// print_r($response); exit; die();
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
    
        if ($httpCode == 200 && strpos($response, "Success") !== false) {
            return true; 
        } else {
            return false; 
        }
    }

    
    function verifyOTP($mobileNumber, $otp) {
    session_start(); 
    
    $sessionKey = 'otp_' . $mobileNumber;
    // var_dump($_SESSION); 

    if (isset($_SESSION[$sessionKey])) {
        if ($_SESSION[$sessionKey] == $otp) {
            // unset($_SESSION[$sessionKey]); // Clear OTP after successful verification
            return true;
        } 
        // else {
        //     echo "OTP Mismatch!";
        // }
    } 
    // else {
    //     echo "OTP not found in session!";
    // }

    return false;
}

    
    
}

 