<?php
// class Mobile_WS_GetProfileInfo extends Mobile_WS_Controller {

//     function process(Mobile_API_Request $request) {
//         global $adb;
//         $response = new Mobile_API_Response();
//         $current_user = $this->getActiveUser();
//         $userEmail = $current_user->email1;
        
//         $sql = 'select serviceengineerid from vtiger_serviceengineer ' .
//             ' inner join vtiger_crmentity on vtiger_crmentity.crmid = vtiger_serviceengineer.serviceengineerid' .
//             ' where email= ? and vtiger_crmentity.deleted= 0 ORDER BY serviceengineerid DESC LIMIT 1';
//         $sqlResult = $adb->pquery($sql, array($userEmail));
//         $dataRow = $adb->fetchByAssoc($sqlResult, 0);
//         $employeeId = $dataRow['serviceengineerid'];

//         $recordModel = Vtiger_Record_Model::getInstanceById($employeeId, 'ServiceEngineer');
//         $data = $recordModel->getData();

//         if (empty($dataRow)) {
//             $response->setError(100, 'Error In Finding The Profile Information');
//             return $response;
//         } else {

//             $recordModel = Vtiger_Record_Model::getInstanceById($current_user->id, 'Users');
//             $imageObject = $recordModel->getImageDetails();
//             $imageArray = $imageObject[0];
//             $imageName = $imageArray['url'];
            
//             $response->setApiSucessMessage('Successfully Fetched Data');
//             unset($data['confirm_password']);
//             unset($data['user_password']);
//             $data['imagename'] = $imageName;
//             $data['date_of_birth'] = Vtiger_Date_UIType::getDisplayDateValue($data['date_of_birth']);
//             $data['date_of_joining'] = Vtiger_Date_UIType::getDisplayDateValue($data['date_of_joining']);
//             $response->setResult(array('profileInfo' => $data));
//             return $response;
//         }
//     }
// }

// class Mobile_WS_GetProfileInfo extends Mobile_WS_Controller {

//     function process(Mobile_API_Request $request) {
//         global $adb;
//         $response = new Mobile_API_Response();
//         $current_user = $this->getActiveUser();
//         $userEmail = $current_user->email1;
        
//         $sql = 'select serviceengineerid from vtiger_serviceengineer ' .
//             ' inner join vtiger_crmentity on vtiger_crmentity.crmid = vtiger_serviceengineer.serviceengineerid' .
//             ' where email= ? and vtiger_crmentity.deleted= 0 ORDER BY serviceengineerid DESC LIMIT 1';
//         $sqlResult = $adb->pquery($sql, array($userEmail));
//         // print_r($sqlResult);die();
//         $dataRow = $adb->fetchByAssoc($sqlResult, 0);
//         $employeeId = $dataRow['serviceengineerid'];

//         $recordModel = Vtiger_Record_Model::getInstanceById($employeeId, 'ServiceEngineer');
//         $data = $recordModel->getData();

//         if (empty($dataRow)) {
//             $response->setError(100, 'Error In Finding The Profile Information');
//             return $response;
//         } else {

//             $recordModel = Vtiger_Record_Model::getInstanceById($current_user->id, 'Users');
//             $imageObject = $recordModel->getImageDetails();
//             $imageArray = $imageObject[0];
//             $imageName = $imageArray['url'];
            
//             // Get society address information
//             $societyAddress = $this->getSocietyAddress();
            
//             $response->setApiSucessMessage('Successfully Fetched Data');
//             unset($data['confirm_password']);
//             unset($data['user_password']);
//             $data['imagename'] = $imageName;
//             $data['date_of_birth'] = Vtiger_Date_UIType::getDisplayDateValue($data['date_of_birth']);
//             $data['date_of_joining'] = Vtiger_Date_UIType::getDisplayDateValue($data['date_of_joining']);
            
//             // Add society address to profile data
//             $data['society_address'] = $societyAddress['address'];
//             $data['society_pincode'] = $societyAddress['soc_pincode'];
//             $data['society_city'] = $societyAddress['soc_city'];
//             $data['society_district'] = $societyAddress['soc_district'];
//             $data['society_state'] = $societyAddress['soc_state'];
//             $data['qrcodeid'] = $societyAddress['qrcodeid'];
            
//             $response->setResult(array('profileInfo' => $data));
//             return $response;
//         }
//     }
    
//     /**
//      * Get society address information
//      */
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
//                 'qrcodeid' => '105x'.($row['qrcodeid'] ?? ''),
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
// }

class Mobile_WS_GetProfileInfo extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        global $adb;
        $response = new Mobile_API_Response();
        $current_user = $this->getActiveUser();
        
        // Get user details
        $userName = $current_user->user_name;
        $userEmail = $current_user->email1;
        $userId = $current_user->id;

        // Check if the user data is available
        if (empty($userName) && empty($userEmail)) {
            $response->setError(102, 'User name or email not available or user not authenticated.');
            return $response;
        }

        // Try to get Owner profile first
        $ownerProfile = $this->getOwnerProfile($userName, $userEmail, $userId);
        
        if ($ownerProfile['found']) {
            $response->setApiSucessMessage('Successfully fetched owner profile data');
            $response->setResult(array('profileInfo' => $ownerProfile['data']));
            return $response;
        }

        // If Owner profile not found, try ServiceEngineer profile
        $serviceProfile = $this->getServiceEngineerProfile($userEmail, $userId);
        
        if ($serviceProfile['found']) {
            $response->setApiSucessMessage('Successfully fetched service engineer profile data');
            $response->setResult(array('profileInfo' => $serviceProfile['data']));
            return $response;
        }

        // If neither profile found, return error
        $response->setError(100, 'Profile not found for the given user.');
        return $response;
    }

    /**
     * Get Owner profile information
     */
    private function getOwnerProfile($userName, $userEmail, $userId) {
        global $adb;
        
        $ownerId = null;
        $profileData = array();

        // Method 1: Try to find by badge_no matching user_name
        if (!empty($userName)) {
            $sql = 'SELECT ownerid FROM vtiger_owner 
                    INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_owner.ownerid 
                    WHERE vtiger_owner.badge_no = ? AND vtiger_crmentity.deleted = 0 
                    ORDER BY ownerid DESC LIMIT 1';
            
            $sqlResult = $adb->pquery($sql, array($userName));
            
            if ($adb->num_rows($sqlResult) > 0) {
                $dataRow = $adb->fetchByAssoc($sqlResult);
                $ownerId = $dataRow['ownerid'];
            }
        }

        // Method 2: If not found by badge_no, try to find by email
        if (!$ownerId && !empty($userEmail)) {
            $sql = 'SELECT ownerid FROM vtiger_owner 
                    INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_owner.ownerid 
                    WHERE vtiger_owner.owntenant_email = ? AND vtiger_crmentity.deleted = 0 
                    ORDER BY ownerid DESC LIMIT 1';
            
            $sqlResult = $adb->pquery($sql, array($userEmail));
            
            if ($adb->num_rows($sqlResult) > 0) {
                $dataRow = $adb->fetchByAssoc($sqlResult);
                $ownerId = $dataRow['ownerid'];
            }
        }

        // Method 3: If still not found, try to find by user_name in owntenant_name field
        if (!$ownerId && !empty($userName)) {
            $sql = 'SELECT ownerid FROM vtiger_owner 
                    INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_owner.ownerid 
                    WHERE vtiger_owner.owntenant_name = ? AND vtiger_crmentity.deleted = 0 
                    ORDER BY ownerid DESC LIMIT 1';
            
            $sqlResult = $adb->pquery($sql, array($userName));
            
            if ($adb->num_rows($sqlResult) > 0) {
                $dataRow = $adb->fetchByAssoc($sqlResult);
                $ownerId = $dataRow['ownerid'];
            }
        }

        // Method 4: Check if user has admin roles (SuperAdmin, Treasury, President) and get latest owner record
        if (!$ownerId) {
            $userRoleInfo = $this->getUserRoleInfo($userId);
            if ($this->isAdminRole($userRoleInfo)) {
                $sql = 'SELECT ownerid FROM vtiger_owner 
                        INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_owner.ownerid 
                        WHERE vtiger_crmentity.deleted = 0 
                        ORDER BY ownerid DESC LIMIT 1';
                
                $sqlResult = $adb->pquery($sql, array());
                
                if ($adb->num_rows($sqlResult) > 0) {
                    $dataRow = $adb->fetchByAssoc($sqlResult);
                    $ownerId = $dataRow['ownerid'];
                }
            }
        }

        if ($ownerId) {
            try {
                // Retrieve owner profile information
                $recordModel = Vtiger_Record_Model::getInstanceById($ownerId, 'Owner');
                $data = $recordModel->getData();

                if (!empty($data)) {
                    // Get user image
                    $imageName = $this->getUserImage($userId);
                    
                    // Remove sensitive data
                    unset($data['owntenant_password']);
                    $data['imagename'] = $imageName;
                    
                    return array('found' => true, 'data' => $data);
                }
            } catch (Exception $e) {
                // Log error if needed
                error_log("Error fetching owner profile: " . $e->getMessage());
            }
        }

        return array('found' => false, 'data' => array());
    }

    /**
     * Get ServiceEngineer profile information
     */
    private function getServiceEngineerProfile($userEmail, $userId) {
        global $adb;
        
        if (empty($userEmail)) {
            return array('found' => false, 'data' => array());
        }

        $sql = 'SELECT serviceengineerid FROM vtiger_serviceengineer 
                INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_serviceengineer.serviceengineerid 
                WHERE email = ? AND vtiger_crmentity.deleted = 0 
                ORDER BY serviceengineerid DESC LIMIT 1';
                
        $sqlResult = $adb->pquery($sql, array($userEmail));

        if ($adb->num_rows($sqlResult) > 0) {
            $dataRow = $adb->fetchByAssoc($sqlResult);
            $employeeId = $dataRow['serviceengineerid'];

            try {
                $recordModel = Vtiger_Record_Model::getInstanceById($employeeId, 'ServiceEngineer');
                $data = $recordModel->getData();

                if (!empty($data)) {
                    // Get user image
                    $imageName = $this->getUserImage($userId);
                    
                    // Get society address information
                    $societyAddress = $this->getSocietyAddress();
                    
                    // Remove sensitive data
                    unset($data['confirm_password']);
                    unset($data['user_password']);
                    
                    $data['imagename'] = $imageName;
                    $data['date_of_birth'] = Vtiger_Date_UIType::getDisplayDateValue($data['date_of_birth']);
                    $data['date_of_joining'] = Vtiger_Date_UIType::getDisplayDateValue($data['date_of_joining']);
                    
                    // Add society address to profile data
                    $data['society_address'] = $societyAddress['address'];
                    $data['society_pincode'] = $societyAddress['soc_pincode'];
                    $data['society_city'] = $societyAddress['soc_city'];
                    $data['society_district'] = $societyAddress['soc_district'];
                    $data['society_state'] = $societyAddress['soc_state'];
                    $data['qrcodeid'] = $societyAddress['qrcodeid'];
                    
                    return array('found' => true, 'data' => $data);
                }
            } catch (Exception $e) {
                // Log error if needed
                error_log("Error fetching service engineer profile: " . $e->getMessage());
            }
        }

        return array('found' => false, 'data' => array());
    }

    /**
     * Get user image
     */
    private function getUserImage($userId) {
        try {
            $recordModel = Vtiger_Record_Model::getInstanceById($userId, 'Users');
            $imageObject = $recordModel->getImageDetails();
            
            if (!empty($imageObject) && is_array($imageObject) && isset($imageObject[0]['url'])) {
                return $imageObject[0]['url'];
            }
        } catch (Exception $e) {
            // Log error if needed
            error_log("Error fetching user image: " . $e->getMessage());
        }
        
        return '';
    }

    /**
     * Get user role information
     */
    private function getUserRoleInfo($userId) {
        global $adb;
        
        $sql = 'SELECT r.rolename, r.roleid 
                FROM vtiger_role r 
                INNER JOIN vtiger_user2role ur ON ur.roleid = r.roleid 
                WHERE ur.userid = ?';
                
        $result = $adb->pquery($sql, array($userId));
        
        if ($adb->num_rows($result) > 0) {
            return $adb->fetchByAssoc($result);
        }
        
        return array();
    }

    /**
     * Check if user has admin role
     */
    private function isAdminRole($roleInfo) {
        if (empty($roleInfo) || !isset($roleInfo['rolename'])) {
            return false;
        }
        
        $adminRoles = array('SuperAdmin', 'Treasury', 'President', 'Administrator');
        $userRole = strtolower(trim($roleInfo['rolename']));
        
        foreach ($adminRoles as $adminRole) {
            if (strpos($userRole, strtolower($adminRole)) !== false) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Get society address information
     */
    private function getSocietyAddress() {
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
                'qrcodeid' => '105x'.($row['qrcodeid'] ?? ''),
            );
        }

        return array(
            'address' => '',
            'soc_pincode' => '',
            'soc_city' => '',
            'soc_district' => '',
            'soc_state' => '',
            'qrcodeid' => '',
        );
    }
}