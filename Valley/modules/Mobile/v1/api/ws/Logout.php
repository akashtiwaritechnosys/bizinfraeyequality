<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
// class Mobile_WS_Logout extends Mobile_WS_Controller {

// 	function process(Mobile_API_Request $request) {
// 		Mobile_API_Session::destroy();
		
// 		$response = new Mobile_API_Response();
// 		$result = array( 'logout' => true );
// 		$response->setResult($result);
// 		return $response;
// 	}
	
// }


// class Mobile_WS_Logout extends Mobile_WS_Controller {
//     function process(Mobile_API_Request $request) {
//         $response = new Mobile_API_Response();
//         $result = array();
        
//         $userId = Mobile_API_Session::get('userid');
//         $deviceId = $request->get('deviceid'); 
        
//         if (empty($userId)) {
//             $userUniqueId = $request->get('useruniqueid');
//             if (!empty($userUniqueId)) {
//                 $userId = $userUniqueId;
//             }
//         }
        
//         // Clear only the specific device ID, not all devices
//         if (!empty($userId) && !empty($deviceId)) {
//             $deviceCleared = $this->clearSpecificDevice($userId, $deviceId);
//             if ($deviceCleared) {
//                 $result['message'] = "Device logged out successfully";
//             } else {
//                 $result['message'] = "Device not found or already logged out";
//             }
//         } else {
//             $result['message'] = "User ID or Device ID not found";
//         }
        
//         // Destroy only the current session
//         Mobile_API_Session::destroy();
        
//         $result['logout'] = true;
//         $response->setResult($result);
//         $response->setApiSucessMessage('Successfully Logged Out');
//         return $response;
//     }
    
//     // Clear only the specific device that's logging out
//     private function clearSpecificDevice($userId, $deviceId) {
//         global $adb;
        
//         try {
//             // Check if this specific device exists
//             $checkSql = "SELECT id FROM vtiger_mobilenotifiaction WHERE userid = ? AND deviceid = ?";
//             $checkResult = $adb->pquery($checkSql, array($userId, $deviceId));
            
//             if ($adb->num_rows($checkResult) > 0) {
//                 // Delete only this device record
//                 $deleteSql = "DELETE FROM vtiger_mobilenotifiaction WHERE userid = ? AND deviceid = ?";
//                 $adb->pquery($deleteSql, array($userId, $deviceId));
                
//                 return true;
//             }
//         } catch (Exception $e) {
//             error_log("Error clearing specific device during logout: " . $e->getMessage());
//         }
        
//         return false;
//     }
// }

class Mobile_WS_Logout extends Mobile_WS_Controller {
    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $result = array();
        
        $userId = Mobile_API_Session::get('userid');
        $currentDeviceId = $request->get('deviceid');
        
        if (empty($userId)) {
            $userUniqueId = $request->get('useruniqueid');
            if (!empty($userUniqueId)) {
                $userId = $userUniqueId;
            }
        }
        
        // Clear only the current device ID, not all devices
        if (!empty($userId) && !empty($currentDeviceId)) {
            $deviceCleared = $this->clearSpecificDeviceId($userId, $currentDeviceId);
            if ($deviceCleared) {
                $result['message'] = "Device logged out successfully";
            } else {
                $result['message'] = "No device found to clear";
            }
        } else {
            $result['message'] = "User ID or Device ID not found";
        }
        
        // Destroy the session
        Mobile_API_Session::destroy();
        
        // Set logout status
        $result['logout'] = true;
        
        $response->setResult($result);
        $response->setApiSucessMessage('Successfully Logged Out');
        return $response;
    }
    
    // Clear specific device ID instead of all devices
    private function clearSpecificDeviceId($userId, $deviceId) {
        global $adb;
        
        try {
            // Check if this specific device is registered
            $checkSql = "SELECT id FROM vtiger_mobilenotifiaction WHERE userid = ? AND deviceid = ? AND is_active = 1";
            $checkResult = $adb->pquery($checkSql, array($userId, $deviceId));
            
            if ($adb->num_rows($checkResult) > 0) {
                // Update only this device to inactive and set logout time
                $updateSql = "UPDATE vtiger_mobilenotifiaction SET 
                             is_active = 0, 
                             last_logout = NOW() 
                             WHERE userid = ? AND deviceid = ?";
                $adb->pquery($updateSql, array($userId, $deviceId));
                
                return true;
            }
        } catch (Exception $e) {
            error_log("Error clearing specific device ID during logout: " . $e->getMessage());
        }
        
        return false;
    }
}

?>