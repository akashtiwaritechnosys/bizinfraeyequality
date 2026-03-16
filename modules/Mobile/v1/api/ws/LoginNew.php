<?php
//  error_reporting(E_ALL);
// ini_set('display_errors', 1);

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
 
class Mobile_WS_LoginNew extends Mobile_WS_Controller {
 
      function requireLogin() {
        return false;
    }
 
    function process(Mobile_API_Request $request) {
        global $adb;
        $response = new Mobile_API_Response();
 
        $email = $request->get('email_or_username'); // Treat input only as email
        $password = $request->get('password');
 
        if (empty($email)) {
            $response->setError(1501, 'Email is Missing');
            return $response;
        }
       
 
       // Check if email exists in modules and users
       $existsInModules = $this->checkEmailExistsInModules($email);
       $existsInUsers = $this->checkEmailExistsInUsers($email);

       if ($existsInModules && !$existsInUsers) {
           $response->setError(1501, 'User Verification is Pending');
           return $response;
       }

       if (!$existsInModules) {
           $response->setError(1501, 'You are Not Registered');
           return $response;
       }

       // Identify User Type (Owner or Employee)
       $userData = $this->getUserDataByEmail($email);
       if (!$userData) {
           $response->setError(1501, 'User Not Found');
           return $response;
       }

       if (empty($password)) {
        $response->setError(1501, 'Password is Missing');
        return $response;
    }
        $username = $userData['user_name'];
        $userType = $userData['type']; // 'Owner' or 'Employee'
 
        $current_user = CRMEntity::getInstance('Users');
        $current_user->column_fields['user_name'] = $username;
 
        if (vtlib_isModuleActive('Mobile') === false) {
            $response->setError(1501, 'Service Not Available');
            return $response;
        }
 
        // Check User's Approval Status
        if ($userData['approval_status'] == 'Rejected') {
            $response->setError(1501, 'User Verification Rejected. Please Sign Up Again.');
            return $response;
        }
 
        // Verify Password
        if (!$current_user->doLogin($password)) {
            $response->setError(1210, 'Invalid Credentials');
            return $response;
        }
 
        $current_user->id = $current_user->retrieve_user_id($username);
        $current_user->retrieveCurrentUserInfoFromFile($current_user->id);
        $this->setActiveUser($current_user);
 
        // JWT Token Generation
        require __DIR__ . DIRECTORY_SEPARATOR . 'autoload.php';
        $key = "ONSGVGFDKNBXVDAWTYSVSCDX" . $current_user->user_password . $current_user->user_name;
        $payload = ['userid' => $current_user->id];
        $jwt = JWT::encode($payload, $key, 'HS256');
 
        // Retrieve Profile Data
        $profileData = [];
        if ($userType === 'Owner') {
            $profileData = $this->getOwnerProfileData($email);
        } else if ($userType === 'Employee') {
            $profileData = $this->getEmployeeProfileData($username);
        } else if ($userType === 'InfraEmployee') {
            $profileData = $this->getInfraEmployeeProfileData($username);
        }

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
 
        $imageUrl = $this->getUserImageDetails($current_user->id); // Use assign_user_id here
        $result['imagename'] = $imageUrl; // Add the image URL to the result
        $response->setApiSucessMessage('Successfully Logged In');
        $response->setResult($result);
        $this->postProcess($response);
 
        return $response;
    }
 
    private function checkEmailExistsInModules($email) {
        global $adb;
        $sql = "
            SELECT 1
            FROM (
                SELECT owntenant_email as email FROM vtiger_owner
                UNION
                SELECT email FROM vtiger_serviceengineer
                UNION
                SELECT infraemp_email AS email FROM vtiger_infraemployee
            ) combined
            WHERE email = ?";
        
        $result = $adb->pquery($sql, array($email));
        // print_r($result);exit;
        return $adb->num_rows($result) > 0;
    }

    private function checkEmailExistsInUsers($email) {
        global $adb;
        $sql = "SELECT 1 FROM vtiger_users WHERE email1 = ?";
        $result = $adb->pquery($sql, array($email));
        return $adb->num_rows($result) > 0;
    }

    function getUserDataByEmail($email) {
        global $adb;

        $sql = "
            SELECT u.user_name, o.owntenant_email AS email, o.approval_status, 'Owner' AS type
            FROM vtiger_owner o
            INNER JOIN vtiger_users u ON u.email1 = o.owntenant_email
            WHERE o.owntenant_email = ?
            UNION
            SELECT u.user_name, se.email AS email, se.approval_status, 'Employee' AS type
            FROM vtiger_serviceengineer se
            INNER JOIN vtiger_users u ON u.email1 = se.email
            WHERE se.email = ?
            UNION
            SELECT u.user_name, ie.infraemp_email AS email, ie.infraemp_approval_status AS approval_status, 'InfraEmployee' AS type
            FROM vtiger_infraemployee ie
            INNER JOIN vtiger_users u ON u.email1 = ie.infraemp_email
            WHERE ie.infraemp_email = ?";
        $result = $adb->pquery($sql, [$email, $email, $email]);
        return $adb->num_rows($result) > 0 ? $adb->fetchByAssoc($result) : false;
    }

    function getInfraEmployeeProfileData($username) {
        global $adb;
        $sql = 'SELECT infraemployeeid, infraemp_mobile, infraemp_email, infraemp_role, 
                       infraemp_no, infraemp_name, badge_no,
                       infraemp_city, infraemp_district, infraemp_address, 
                       infraemp_pincode, infraemp_state
                FROM vtiger_infraemployee
                INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_infraemployee.infraemployeeid
                WHERE (badge_no = ? OR infraemp_email = ?) AND vtiger_crmentity.deleted = 0
                ORDER BY infraemployeeid DESC LIMIT 1';
        $sqlResult = $adb->pquery($sql, [$username, $username]);
        $dataRow = $adb->fetchByAssoc($sqlResult, 0);
       
        $recordModel = Vtiger_Record_Model::getInstanceById($dataRow['infraemployeeid'], 'InfraEmployee');
        $emData = $recordModel->getData();
        unset($emData['confirm_password'], $emData['user_password']);
 
        $date = new DateTime();
        $role = $dataRow['infraemp_role'] ?: 'None';
     
        return [
            'usercreatedid' => $dataRow['infraemployeeid'],
            'usermobilenumber' => $dataRow['infraemp_mobile'],
            'userRole' => $role,
            'userEmail' => $dataRow['infraemp_email'],
            'profileInfo' => [
                'name' => $dataRow['infraemp_name'],
                'badge_no' => $dataRow['badge_no'],
                'city' => $dataRow['infraemp_city'],
                'district' => $dataRow['infraemp_district'],
                'address' => $dataRow['infraemp_address'],
                'pincode' => $dataRow['infraemp_pincode'],
                'state' => $dataRow['infraemp_state']
            ],
            'timestamp' => $date->getTimestamp(),
            'imagename' => $this->getUserImageDetails($dataRow['infraemployeeid']),
        ];
    }
    protected static $userURLCache = array();
 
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
 
    function getOwnerProfileData($email) {
        global $adb;
        $sql = 'SELECT ownerid, owntenant_mobile, owntenant_email, owntenant_role, related_society, related_block, related_flat
                FROM vtiger_owner
                INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_owner.ownerid
                WHERE owntenant_email = ? AND vtiger_crmentity.deleted = 0
                ORDER BY ownerid DESC LIMIT 1';
        $sqlResult = $adb->pquery($sql, [$email]);
        $dataRow = $adb->fetchByAssoc($sqlResult, 0);
    
        // Fetch additional owner data
        $recordModel = Vtiger_Record_Model::getInstanceById($dataRow['ownerid'], 'Owner');
        $emData = $recordModel->getData();
        unset($emData['confirm_password'], $emData['user_password']);
    
        // Get related names (society, block, flat)
        $relatedNames = $this->getRelatedNames(
            $dataRow['related_society'],
            $dataRow['related_block'],
            $dataRow['related_flat']
        );
    
        // Merge related names with profile data
        $profileData = array_merge($emData, $relatedNames);
    
        // Return the final response with names instead of IDs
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
                WHERE (badge_no = ? OR email = ?) AND vtiger_crmentity.deleted = 0
                ORDER BY serviceengineerid DESC LIMIT 1';
        $sqlResult = $adb->pquery($sql, [$username,$username]);
        // print_r($sqlResult); exit;
        $dataRow = $adb->fetchByAssoc($sqlResult, 0);
       
        // Get additional employee data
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

        // Get society name
        if (!empty($societyId)) {
            $sql = "SELECT accountname FROM vtiger_account WHERE accountid = ?";
            $result = $adb->pquery($sql, [$societyId]);
            if ($adb->num_rows($result) > 0) {
                $relatedNames['societyName'] = $adb->query_result($result, 0, 'accountname');
            }
            // print_r($result); exit;
        }

        // Get block name
        if (!empty($blockId)) {
            $sql = "SELECT blockname FROM vtiger_socblocks WHERE socblocksid = ?";
            $result = $adb->pquery($sql, [$blockId]);
            if ($adb->num_rows($result) > 0) {
                $relatedNames['blockName'] = $adb->query_result($result, 0, 'blockname');
            }
        }

        // Get flat name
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
}
 