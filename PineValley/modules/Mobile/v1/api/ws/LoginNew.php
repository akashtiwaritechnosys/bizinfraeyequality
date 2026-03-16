<?php
//  error_reporting(E_ALL);
// ini_set('display_errors', 1);

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
 
// class Mobile_WS_LoginNew extends Mobile_WS_Controller {
 
//     function requireLogin() {
//         return false;
//     }
 
//     function process(Mobile_API_Request $request) {
//         global $adb;
//         $response = new Mobile_API_Response();
 
//         $email = $request->get('email_or_username'); // Treat input only as email
//         $password = $request->get('password');
 
//         if (empty($email)) {
//             $response->setError(1501, 'Email is Missing');
//             return $response;
//         }
       
 
//        // Check if email exists in modules and users
//        $existsInModules = $this->checkEmailExistsInModules($email);
//        $existsInUsers = $this->checkEmailExistsInUsers($email);

//        if ($existsInModules && !$existsInUsers) {
//            $response->setError(1501, 'User Verification is Pending');
//            return $response;
//        }

//        if (!$existsInModules) {
//            $response->setError(1501, 'You are Not Registered');
//            return $response;
//        }

//        // Identify User Type (Owner or Employee)
//        $userData = $this->getUserDataByEmail($email);
//        if (!$userData) {
//            $response->setError(1501, 'User Not Found');
//            return $response;
//        }

//        if (empty($password)) {
//         $response->setError(1501, 'Password is Missing');
//         return $response;
//     }
//         $username = $userData['user_name'];
//         $userType = $userData['type']; // 'Owner' or 'Employee'
 
//         $current_user = CRMEntity::getInstance('Users');
//         $current_user->column_fields['user_name'] = $username;
 
//         if (vtlib_isModuleActive('Mobile') === false) {
//             $response->setError(1501, 'Service Not Available');
//             return $response;
//         }
 
//         // Check User's Approval Status
//         if ($userData['approval_status'] == 'Rejected') {
//             $response->setError(1501, 'User Verification Rejected. Please Sign Up Again.');
//             return $response;
//         }
 
//         // Verify Password
//         if (!$current_user->do_Login($password)) {
//             $response->setError(1210, 'Invalid Credentials');
//             return $response;
//         }
 
//         $current_user->id = $current_user->retrieve_user_id($username);
//         $current_user->retrieveCurrentUserInfoFromFile($current_user->id);
//         $this->setActiveUser($current_user);
 
//         // JWT Token Generation
//         require __DIR__ . DIRECTORY_SEPARATOR . 'autoload.php';
//         $key = "ONSGVGFDKNBXVDAWTYSVSCDX" . $current_user->user_password . $current_user->user_name;
//         $payload = ['userid' => $current_user->id];
//         $jwt = JWT::encode($payload, $key, 'HS256');
 
//         // Retrieve Profile Data
//         $profileData = [];
//         if ($userType === 'Owner') {
//             $profileData = $this->getOwnerProfileData($email);
//         } else if ($userType === 'Employee') {
//             $profileData = $this->getEmployeeProfileData($username);
//         }
//         $societyInfo = $this->getSocietyAddress();
        
//         // Prepare result
//          $result = array_merge($profileData, $societyInfo, [
//             'assign_user_id' => $current_user->id,
//             'access_token' => $jwt,
//             'username' => $username,
//             'password' => $password,
//             'useruniqeid' => $current_user->id,
//             'timestamp' => (new DateTime())->getTimestamp(),
//             'message' => 'You Have Logged in Successfully',
//         ]);
 
//         $imageUrl = $this->getUserImageDetails($current_user->id); // Use assign_user_id here
//         $result['imagename'] = $imageUrl; // Add the image URL to the result
//         $response->setApiSucessMessage('Successfully Logged In');
//         $response->setResult($result);
//         $this->postProcess($response);
 
//         return $response;
//     }
 
//     private function checkEmailExistsInModules($email) {
//         global $adb;
//         $sql = "
//             SELECT 1
//             FROM (
//                 SELECT owntenant_email as email FROM vtiger_owner
//                 UNION
//                 SELECT email FROM vtiger_serviceengineer
//             ) combined
//             WHERE email = ?";
        
//         $result = $adb->pquery($sql, array($email));
//         return $adb->num_rows($result) > 0;
//     }

//     private function checkEmailExistsInUsers($email) {
//         global $adb;
//         $sql = "SELECT 1 FROM vtiger_users WHERE email1 = ?";
//         $result = $adb->pquery($sql, array($email));
//         return $adb->num_rows($result) > 0;
//     }
//     function getUserDataByEmail($email) {
//         global $adb;
//         // Query both tables to find the user by email
//         $sql = "
//             SELECT u.user_name, o.owntenant_email AS email, o.approval_status, 'Owner' AS type
//             FROM vtiger_owner o
//             INNER JOIN vtiger_users u ON u.email1 = o.owntenant_email
//             WHERE o.owntenant_email = ?
//             UNION
//             SELECT u.user_name, se.email AS email, se.approval_status, 'Employee' AS type
//             FROM vtiger_serviceengineer se
//             INNER JOIN vtiger_users u ON u.email1 = se.email
//             WHERE se.email = ?";
//         $result = $adb->pquery($sql, [$email, $email]);
//         return $adb->num_rows($result) > 0 ? $adb->fetchByAssoc($result) : false;
//     }
//     protected static $userURLCache = array();
 
//     public function getUserImageDetails($recordId) {
//         if (empty($recordId)) {
//             return NULL;
//         }
//         global $site_URL_NonHttp;
//         $db = PearDatabase::getInstance();
//         $url = NULL;
//         if (!self::$userURLCache[$recordId]) {
//             $query = "SELECT vtiger_attachments.attachmentsid, vtiger_attachments.path,
//                     vtiger_attachments.name, vtiger_attachments.storedname FROM vtiger_attachments
//                     LEFT JOIN vtiger_salesmanattachmentsrel
//                     ON vtiger_salesmanattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid
//                     WHERE vtiger_salesmanattachmentsrel.smid=? order by attachmentsid desc limit 1";
//             $result = $db->pquery($query, array($recordId));
//             // print_r($result); exit;
//             $storedname = $db->query_result($result, 0, 'storedname');
//             $imagePath = $db->query_result($result, 0, 'path');
//             $imageId = $db->query_result($result, 0, 'attachmentsid');
//             $url = $site_URL_NonHttp . $imagePath. $imageId .'_'.$storedname;
//             self::$userURLCache[$recordId] = $url;
//             if (empty($imagePath)) {
//                 self::$userURLCache[$recordId] = NULL;
//             }
//         }
//         return self::$userURLCache[$recordId];
//     }
 
//     function getOwnerProfileData($email) {
//         global $adb;
//         $sql = 'SELECT ownerid, owntenant_mobile, owntenant_email, owntenant_role, related_society, related_block, related_flat
//                 FROM vtiger_owner
//                 INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_owner.ownerid
//                 WHERE owntenant_email = ? AND vtiger_crmentity.deleted = 0
//                 ORDER BY ownerid DESC LIMIT 1';
//         $sqlResult = $adb->pquery($sql, [$email]);
//         $dataRow = $adb->fetchByAssoc($sqlResult, 0);
    
//         $recordModel = Vtiger_Record_Model::getInstanceById($dataRow['ownerid'], 'Owner');
//         $emData = $recordModel->getData();
//         unset($emData['confirm_password'], $emData['user_password']);
    
//         $societyModuleWSId = Mobile_WS_Utils::getEntityModuleWSId('Accounts');
//         $blockModuleWSId = Mobile_WS_Utils::getEntityModuleWSId('SocBlocks');
//         $flatModuleWSId = Mobile_WS_Utils::getEntityModuleWSId('Plat');
        
//         $originalSocietyId = $dataRow['related_society'];
//         $originalBlockId = $dataRow['related_block'];
//         $originalFlatId = $dataRow['related_flat'];
        
//         if (!empty($dataRow['related_society'])) {
//             $dataRow['related_society'] = $societyModuleWSId . 'x' . $dataRow['related_society'];
//         }
//         if (!empty($dataRow['related_block'])) {
//             $dataRow['related_block'] = $blockModuleWSId . 'x' . $dataRow['related_block'];
//         }
//         if (!empty($dataRow['related_flat'])) {
//             $dataRow['related_flat'] = $flatModuleWSId . 'x' . $dataRow['related_flat'];
//         }
    
//         $relatedNames = $this->getRelatedNames(
//             $originalSocietyId,
//             $originalBlockId,
//             $originalFlatId
//         );
    
  
//         $emData['related_society'] = $dataRow['related_society'];
//         $emData['related_block'] = $dataRow['related_block'];
//         $emData['related_flat'] = $dataRow['related_flat'];
        
//         // Merge related names with profile data
//         $profileData = array_merge($emData, $relatedNames);
    
//         return [
//             'usercreatedid' => $dataRow['ownerid'],
//             'usermobilenumber' => $dataRow['owntenant_mobile'],
//             'useremail' => $dataRow['owntenant_email'],
//             'userRole' => $dataRow['owntenant_role'],
//             'profileInfo' => $profileData,
//             'imagename' => $this->getUserImageDetails($dataRow['ownerid']),
//         ];
//     }
 
//     function getEmployeeProfileData($username) {
              
//         global $adb;
//         $sql = 'SELECT serviceengineerid, phone, sub_service_manager_role
//                 FROM vtiger_serviceengineer
//                 INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_serviceengineer.serviceengineerid
//                 WHERE (badge_no = ? OR email = ?) AND vtiger_crmentity.deleted = 0
//                 ORDER BY serviceengineerid DESC LIMIT 1';
//         $sqlResult = $adb->pquery($sql, [$username,$username]);
//         // print_r($sqlResult); exit;
//         $dataRow = $adb->fetchByAssoc($sqlResult, 0);
       
//         // Get additional employee data
//         $recordModel = Vtiger_Record_Model::getInstanceById($dataRow['serviceengineerid'], 'ServiceEngineer');
//         $emData = $recordModel->getData();
//         unset($emData['confirm_password'], $emData['user_password']);
 
//         $date = new DateTime();
//         $role = $dataRow['sub_service_manager_role'] ?: 'None';
        
//         // Check if the user is a security supervisor and add guarddirid if needed
//         $result = [
//             'usercreatedid' => $dataRow['serviceengineerid'],
//             'usermobilenumber' => $dataRow['phone'],
//             'userRole' => $role,
//             'profileInfo' => $emData,
//             'timestamp' => $date->getTimestamp(),
//             'imagename' => $this->getUserImageDetails($dataRow['serviceengineerid']),
//         ];
        
//         // Add guarddirid for security supervisor role
//         if (strpos(strtolower($role), 'security supervisor') !== false) {
//             // Get guarddirid for this supervisor using badge_no instead of serviceengineerid
//             $guarddirid = $this->getGuarddirIdForSupervisor($username); // Using username which contains badge_no
            
//             if ($guarddirid) {
//                 // Format guarddirid with moduleWSId
//                 $guarddirModuleWSId = Mobile_WS_Utils::getEntityModuleWSId('GuardDir');
//                 $result['guarddirid'] = $guarddirModuleWSId . 'x' . $guarddirid;
//             }
//         }
        
//         return $result;
//     }
    
//     function getRelatedNames($societyId, $blockId, $flatId) {
//         global $adb;
    
//         $relatedNames = [
//             'societyName' => null,
//             'blockName' => null,
//             'Society No' => null
//         ];
    
//         // Get society name
//         if (!empty($societyId)) {
//             $cleanSocietyId = preg_replace('/^\d+x/', '', $societyId);
            
//             $sql = "SELECT accountname FROM vtiger_account WHERE accountid = ?";
//             $result = $adb->pquery($sql, [$cleanSocietyId]);
//             if ($adb->num_rows($result) > 0) {
//                 $relatedNames['societyName'] = $adb->query_result($result, 0, 'accountname');
//             }
//         }
    
//         // Get block name
//         if (!empty($blockId)) {
//             $cleanBlockId = preg_replace('/^\d+x/', '', $blockId);
            
//             $sql = "SELECT blockname FROM vtiger_socblocks WHERE socblocksid = ?";
//             $result = $adb->pquery($sql, [$cleanBlockId]);
//             if ($adb->num_rows($result) > 0) {
//                 $relatedNames['blockName'] = $adb->query_result($result, 0, 'blockname');
//             }
//         }
    
//         // Get flat name
//         if (!empty($flatId)) {
//             $cleanFlatId = preg_replace('/^\d+x/', '', $flatId);
            
//             $sql = "SELECT platname FROM vtiger_plat WHERE platid = ?";
//             $result = $adb->pquery($sql, [$cleanFlatId]);
//             if ($adb->num_rows($result) > 0) {
//                 $relatedNames['Society No'] = $adb->query_result($result, 0, 'platname');
//             }
//         }
    
//         return $relatedNames;
//     }

//     function getSocietyAddress() {
//         global $adb;
        
//         $sql = 'SELECT a.address, a.soc_pincode, a.soc_city, a.soc_district, a.soc_state, q.qrcodeid 
//                 FROM vtiger_account a
//                 INNER JOIN vtiger_qrcode q ON q.accountid = a.accountid 
//                 ORDER BY a.accountid DESC 
//                 LIMIT 1';
        
//         $sqlResult = $adb->pquery($sql, []);
    
//         if ($sqlResult && $adb->num_rows($sqlResult) > 0) {
//             $row = $adb->fetch_array($sqlResult);
    
//             return [
//                 'address' => $row['address'] ?? '',
//                 'soc_pincode' => $row['soc_pincode'] ?? '',
//                 'soc_city' => $row['soc_city'] ?? '',
//                 'soc_district' => $row['soc_district'] ?? '',
//                 'soc_state' => $row['soc_state'] ?? '',
//                 'qrcodeid' => '105x'.$row['qrcodeid'] ?? '',
//             ];
//         }
    
//         return [
//             'address' => '',
//             'soc_pincode' => '',
//             'soc_city' => '',
//             'soc_district' => '',
//             'soc_state' => '',
//             'qrcodeid' => '',
//         ];
//     }
    
//     function getEntityWithWSID($recordId, $moduleName) {
//         if (empty($recordId)) {
//             return null;
//         }
        
//         // Get WebService ID for the module
//         $moduleWSId = Mobile_WS_Utils::getEntityModuleWSId($moduleName);
        
//         // Format and return the ID
//         return $moduleWSId . 'x' . $recordId;
//     }
    
//     function getGuarddirIdForSupervisor($badge_no) {
//         global $adb;
        
//         $sql = "SELECT guarddirid FROM vtiger_guarddir WHERE badge_no = ?";
//         $result = $adb->pquery($sql, array($badge_no));
        
//         if ($adb->num_rows($result) > 0) {
//             return $adb->query_result($result, 0, 'guarddirid');
//         }
        
//         return null;
//     }
//     function postProcess(Mobile_API_Response $response) {
//         return $response;
//     }
// }

 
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

        // Check if email exists in modules and users with case-sensitive validation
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

        // Identify User Type (Owner or Employee) with case-sensitive check
        $userData = $this->getUserDataByEmail($email);
        if (!$userData) {
            $response->setError(1501, 'User Not Found'); // Case-sensitive email not found
            return $response;
        }

         // Check if user status is inactive
        $statusCheck = $this->checkUserStatus($email, $userData['type']);
        if (!$statusCheck['active']) {
            $response->setError(1501, 'User is Inactive');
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
 
        // Verify Password with case-sensitive validation
        if (!$this->validatePassword($email, $password, $userType)) {
            $response->setError(1210, 'Invalid Credentials');
            return $response;
        }

        // Standard vtiger authentication
        if (!$current_user->do_Login($password)) {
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
 
    /**
     * Case-sensitive email check in modules
     */
    private function checkEmailExistsInModules($email) {
        global $adb;
        $sql = "
            SELECT 1
            FROM (
                SELECT owntenant_email as email FROM vtiger_owner
                UNION
                SELECT email FROM vtiger_serviceengineer
            ) combined
            WHERE BINARY email = ?";
        
        $result = $adb->pquery($sql, array($email));
        return $adb->num_rows($result) > 0;
    }

    /**
     * Case-sensitive email check in users table
     */
    private function checkEmailExistsInUsers($email) {
        global $adb;
        $sql = "SELECT 1 FROM vtiger_users WHERE BINARY email1 = ?";
        $result = $adb->pquery($sql, array($email));
        return $adb->num_rows($result) > 0;
    }

    /**
     * Get user data with case-sensitive email matching
     */
    function getUserDataByEmail($email) {
        global $adb;
        // Query both tables to find the user by email with case-sensitive matching
        $sql = "
            SELECT u.user_name, o.owntenant_email AS email, o.approval_status, 'Owner' AS type
            FROM vtiger_owner o
            INNER JOIN vtiger_users u ON BINARY u.email1 = BINARY o.owntenant_email
            WHERE BINARY o.owntenant_email = ?
            UNION
            SELECT u.user_name, se.email AS email, se.approval_status, 'Employee' AS type
            FROM vtiger_serviceengineer se
            INNER JOIN vtiger_users u ON BINARY u.email1 = BINARY se.email
            WHERE BINARY se.email = ?";
        $result = $adb->pquery($sql, [$email, $email]);
        return $adb->num_rows($result) > 0 ? $adb->fetchByAssoc($result) : false;
    }

    /**
     * Check user status (active/inactive)
     */
    private function checkUserStatus($email, $userType) {
        global $adb;
        
        if ($userType === 'Owner') {
            $sql = "SELECT owntenant_status FROM vtiger_owner WHERE BINARY owntenant_email = ?";
            $result = $adb->pquery($sql, [$email]);
            
            if ($adb->num_rows($result) > 0) {
                $status = $adb->query_result($result, 0, 'owntenant_status');
                return ['active' => (strtolower($status) !== 'inactive')];
            }
        } else if ($userType === 'Employee') {
            // For ServiceEngineer, we can check serv_eng_pre_status or approval_status
            $sql = "SELECT serv_eng_pre_status, approval_status FROM vtiger_serviceengineer WHERE BINARY email = ?";
            $result = $adb->pquery($sql, [$email]);
            
            if ($adb->num_rows($result) > 0) {
                $status = $adb->query_result($result, 0, 'serv_eng_pre_status');
                // You can adjust this logic based on your specific status field requirements
                return ['active' => (strtolower($status) !== 'inactive')];
            }
        }
        
        return ['active' => true]; // Default to active if status not found
    }

    /**
     * Case-sensitive password validation
     */
    private function validatePassword($email, $password, $userType) {
        global $adb;
        
        if ($userType === 'Owner') {
            $sql = "SELECT owntenant_password FROM vtiger_owner WHERE BINARY owntenant_email = ?";
            $result = $adb->pquery($sql, [$email]);
            
            if ($adb->num_rows($result) > 0) {
                $storedPassword = $adb->query_result($result, 0, 'owntenant_password');
                // For hashed passwords, use password_verify; for plain text, use strict comparison
                if (password_get_info($storedPassword)['algo'] !== null) {
                    return password_verify($password, $storedPassword);
                } else {
                    return $password === $storedPassword; // Case-sensitive exact match
                }
            }
        } else if ($userType === 'Employee') {
            $sql = "SELECT user_password FROM vtiger_serviceengineer WHERE BINARY email = ?";
            $result = $adb->pquery($sql, [$email]);
            
            if ($adb->num_rows($result) > 0) {
                $storedPassword = $adb->query_result($result, 0, 'user_password');
                // For hashed passwords, use password_verify; for plain text, use strict comparison
                if (password_get_info($storedPassword)['algo'] !== null) {
                    return password_verify($password, $storedPassword);
                } else {
                    return $password === $storedPassword; // Case-sensitive exact match
                }
            }
        }
        
        return false;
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
                WHERE BINARY owntenant_email = ? AND vtiger_crmentity.deleted = 0
                ORDER BY ownerid DESC LIMIT 1';
        $sqlResult = $adb->pquery($sql, [$email]);
        $dataRow = $adb->fetchByAssoc($sqlResult, 0);
    
        $recordModel = Vtiger_Record_Model::getInstanceById($dataRow['ownerid'], 'Owner');
        $emData = $recordModel->getData();
        unset($emData['confirm_password'], $emData['user_password']);
    
        $societyModuleWSId = Mobile_WS_Utils::getEntityModuleWSId('Accounts');
        $blockModuleWSId = Mobile_WS_Utils::getEntityModuleWSId('SocBlocks');
        $flatModuleWSId = Mobile_WS_Utils::getEntityModuleWSId('Plat');
        
        $originalSocietyId = $dataRow['related_society'];
        $originalBlockId = $dataRow['related_block'];
        $originalFlatId = $dataRow['related_flat'];
        
        if (!empty($dataRow['related_society'])) {
            $dataRow['related_society'] = $societyModuleWSId . 'x' . $dataRow['related_society'];
        }
        if (!empty($dataRow['related_block'])) {
            $dataRow['related_block'] = $blockModuleWSId . 'x' . $dataRow['related_block'];
        }
        if (!empty($dataRow['related_flat'])) {
            $dataRow['related_flat'] = $flatModuleWSId . 'x' . $dataRow['related_flat'];
        }
    
        $relatedNames = $this->getRelatedNames(
            $originalSocietyId,
            $originalBlockId,
            $originalFlatId
        );
    
  
        $emData['related_society'] = $dataRow['related_society'];
        $emData['related_block'] = $dataRow['related_block'];
        $emData['related_flat'] = $dataRow['related_flat'];
        
        // Merge related names with profile data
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
                WHERE (BINARY badge_no = ? OR BINARY email = ?) AND vtiger_crmentity.deleted = 0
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
        
        // Check if the user is a security supervisor and add guarddirid if needed
        $result = [
            'usercreatedid' => $dataRow['serviceengineerid'],
            'usermobilenumber' => $dataRow['phone'],
            'userRole' => $role,
            'profileInfo' => $emData,
            'timestamp' => $date->getTimestamp(),
            'imagename' => $this->getUserImageDetails($dataRow['serviceengineerid']),
        ];
        
        // Add guarddirid for security supervisor role
        if (strpos(strtolower($role), 'security supervisor') !== false) {
            // Get guarddirid for this supervisor using badge_no instead of serviceengineerid
            $guarddirid = $this->getGuarddirIdForSupervisor($username); // Using username which contains badge_no
            
            if ($guarddirid) {
                // Format guarddirid with moduleWSId
                $guarddirModuleWSId = Mobile_WS_Utils::getEntityModuleWSId('GuardDir');
                $result['guarddirid'] = $guarddirModuleWSId . 'x' . $guarddirid;
            }
        }
        
        return $result;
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
            $cleanSocietyId = preg_replace('/^\d+x/', '', $societyId);
            
            $sql = "SELECT accountname FROM vtiger_account WHERE accountid = ?";
            $result = $adb->pquery($sql, [$cleanSocietyId]);
            if ($adb->num_rows($result) > 0) {
                $relatedNames['societyName'] = $adb->query_result($result, 0, 'accountname');
            }
        }
    
        // Get block name
        if (!empty($blockId)) {
            $cleanBlockId = preg_replace('/^\d+x/', '', $blockId);
            
            $sql = "SELECT blockname FROM vtiger_socblocks WHERE socblocksid = ?";
            $result = $adb->pquery($sql, [$cleanBlockId]);
            if ($adb->num_rows($result) > 0) {
                $relatedNames['blockName'] = $adb->query_result($result, 0, 'blockname');
            }
        }
    
        // Get flat name
        if (!empty($flatId)) {
            $cleanFlatId = preg_replace('/^\d+x/', '', $flatId);
            
            $sql = "SELECT platname FROM vtiger_plat WHERE platid = ?";
            $result = $adb->pquery($sql, [$cleanFlatId]);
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
    
    function getEntityWithWSID($recordId, $moduleName) {
        if (empty($recordId)) {
            return null;
        }
        
        // Get WebService ID for the module
        $moduleWSId = Mobile_WS_Utils::getEntityModuleWSId($moduleName);
        
        // Format and return the ID
        return $moduleWSId . 'x' . $recordId;
    }
    
    function getGuarddirIdForSupervisor($badge_no) {
        global $adb;
        
        $sql = "SELECT guarddirid FROM vtiger_guarddir WHERE BINARY badge_no = ?";
        $result = $adb->pquery($sql, array($badge_no));
        
        if ($adb->num_rows($result) > 0) {
            return $adb->query_result($result, 0, 'guarddirid');
        }
        
        return null;
    }
    
    function postProcess(Mobile_API_Response $response) {
        return $response;
    }
}