<?php

// class Mobile_WS_registerDeviceIdWithCRM extends Mobile_WS_Controller {

//     function process(Mobile_API_Request $request) {
//         $response = new Mobile_API_Response();
//         $userId = $request->get('useruniqueid');
//         $deviceId = $request->get('deviceId');
//         $responseObject = [];
//         if (empty($deviceId) || empty($userId)) {
//             $responseObject['message'] = 'userid or deviceId is missing';
//             $response->setError(1401, $responseObject);
//             return $response;
//         }
//         global $adb;
//         $sql = " select *  from vtiger_mobilenotifiaction where vtiger_mobilenotifiaction.userid = ?";
//         $result = $adb->pquery($sql, array($userId));
//         $no_of_rows = $adb->num_rows($result);
//         if ($no_of_rows > 0) {
//             $upSql = " Update vtiger_mobilenotifiaction set deviceid = ? where userId = ?  ";
//             $adb->pquery($upSql, array($deviceId, $userId));
//             $responseObject['message'] = "DeviceId is For User is Updated";
//         } else {
//             $inSql = " insert into vtiger_mobilenotifiaction(userid,deviceid) values (?,?)";
//             $adb->pquery($inSql, array($userId, $deviceId));
//             $responseObject['message'] = "Device is registered with CRM";
//         }

//         $response->setResult($responseObject);
//         return $response;
//     }

// }



class Mobile_WS_registerDeviceIdWithCRM extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $userId = $request->get('useruniqueid');
        $deviceId = $request->get('deviceId');
        $deviceType = $request->get('deviceType'); // iOS, Android, Web
        $deviceName = $request->get('deviceName'); // Optional: iPhone 13, Samsung Galaxy, etc.
        
        $responseObject = [];
        
        if (empty($deviceId) || empty($userId)) {
            $responseObject['message'] = 'userid or deviceId is missing';
            $response->setError(1401, $responseObject);
            return $response;
        }
        
        global $adb;
        
        // Check if this specific device is already registered
        $checkSql = "SELECT id, is_active FROM vtiger_mobilenotifiaction 
                     WHERE userid = ? AND deviceid = ?";
        $checkResult = $adb->pquery($checkSql, array($userId, $deviceId));
        $existingDevice = $adb->num_rows($checkResult);
        
        if ($existingDevice > 0) {
            // Device exists, just activate it and update timestamp
            $deviceRow = $adb->fetch_array($checkResult);
            $updateSql = "UPDATE vtiger_mobilenotifiaction 
                         SET is_active = 1, last_login = NOW(), device_type = ?, device_name = ?
                         WHERE userid = ? AND deviceid = ?";
            $adb->pquery($updateSql, array($deviceType, $deviceName, $userId, $deviceId));
            
            $responseObject['message'] = "Device reactivated successfully";
            $responseObject['action'] = 'updated';
        } else {
            // New device, insert new record
            $insertSql = "INSERT INTO vtiger_mobilenotifiaction 
                         (userid, deviceid, device_type, device_name, is_active, created_date, last_login) 
                         VALUES (?, ?, ?, ?, 1, NOW(), NOW())";
            $adb->pquery($insertSql, array($userId, $deviceId, $deviceType, $deviceName));
            
        }
        
        // Get total active devices for this user
        $countSql = "SELECT COUNT(*) as total FROM vtiger_mobilenotifiaction 
                     WHERE userid = ? AND is_active = 1";
        $countResult = $adb->pquery($countSql, array($userId));
        $countRow = $adb->fetch_array($countResult);
        
        $responseObject['total_active_devices'] = $countRow['total'];
        $responseObject['user_id'] = $userId;
        $responseObject['device_id'] = $deviceId;
        
        $response->setResult($responseObject);
        $response->setApiSucessMessage('Device is registered with CRM');
        return $response;
    }
}