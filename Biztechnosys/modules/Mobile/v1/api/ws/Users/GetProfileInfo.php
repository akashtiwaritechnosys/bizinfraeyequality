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

class Mobile_WS_GetProfileInfo extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        global $adb;
        $response = new Mobile_API_Response();
        $current_user = $this->getActiveUser();
        $userEmail = $current_user->email1;
        
        $sql = 'select serviceengineerid from vtiger_serviceengineer ' .
            ' inner join vtiger_crmentity on vtiger_crmentity.crmid = vtiger_serviceengineer.serviceengineerid' .
            ' where email= ? and vtiger_crmentity.deleted= 0 ORDER BY serviceengineerid DESC LIMIT 1';
        $sqlResult = $adb->pquery($sql, array($userEmail));
        $dataRow = $adb->fetchByAssoc($sqlResult, 0);
        $employeeId = $dataRow['serviceengineerid'];

        $recordModel = Vtiger_Record_Model::getInstanceById($employeeId, 'ServiceEngineer');
        $data = $recordModel->getData();

        if (empty($dataRow)) {
            $response->setError(100, 'Error In Finding The Profile Information');
            return $response;
        } else {

            $recordModel = Vtiger_Record_Model::getInstanceById($current_user->id, 'Users');
            $imageObject = $recordModel->getImageDetails();
            $imageArray = $imageObject[0];
            $imageName = $imageArray['url'];
            
            // Get society address information
            $societyAddress = $this->getSocietyAddress();
            
            $response->setApiSucessMessage('Successfully Fetched Data');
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
            
            $response->setResult(array('profileInfo' => $data));
            return $response;
        }
    }
    
    /**
     * Get society address information
     */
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
                'qrcodeid' => '105x'.($row['qrcodeid'] ?? ''),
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
}