<?php
// class Mobile_WS_GetOwnerProfileInfo extends Mobile_WS_Controller {

//     function process(Mobile_API_Request $request) {
//         global $adb;
//         $response = new Mobile_API_Response();
//         $current_user = $this->getActiveUser(); 
        
//         $userName = $current_user->user_name;

//         // Check if the username is available
//         if (empty($userName)) {
//             $response->setError(102, 'User name not available or user not authenticated.');
//             return $response;
//         }

//         $sql = 'SELECT ownerid FROM vtiger_owner 
//                 INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_owner.ownerid 
//                 WHERE vtiger_owner.badge_no = ? AND vtiger_crmentity.deleted = 0 
//                 ORDER BY ownerid DESC LIMIT 1';
                
//         $sqlResult = $adb->pquery($sql, array($userName));
//         //  print_r($sqlResult);die();

//         if ($adb->num_rows($sqlResult) == 0) {
//             $response->setError(100, 'Owner profile not found for the given user.');
//             return $response;
//         }

//         // Fetch the owner ID from the query result
//         $dataRow = $adb->fetchByAssoc($sqlResult);
//         $ownerId = $dataRow['ownerid'];

//         // Retrieve owner profile information
//         $recordModel = Vtiger_Record_Model::getInstanceById($ownerId, 'Owner');
//         $data = $recordModel->getData();

//         if (empty($data)) {
//             $response->setError(100, 'Owner profile data is empty or could not be retrieved.');
//             return $response;
//         }
//          $recordModel = Vtiger_Record_Model::getInstanceById($current_user->id, 'Users');
//         $imageObject = $recordModel->getImageDetails();
//         $imageArray = $imageObject[0];
//         $imageName = $imageArray['url'];

//         // // Fetch owner's image details if available
//         // $imageObject = $recordModel->getImageDetails();
//         // $imageArray = !empty($imageObject) ? $imageObject[0] : null;
//         // $imageName = $imageArray ? $imageArray['url'] : '';

//         // Set success response with owner profile data
//         $response->setApiSucessMessage('Successfully fetched owner profile data');
//         unset($data['owntenant_password']);  // Remove sensitive data
//         $data['imagename'] = $imageName;
//         $response->setResult(array('profileInfo' => $data));

//         return $response;
//     }
// }

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include_once 'modules/Mobile/v1/api/ws/Users/GetProfileInfo.php';

class Mobile_WS_GetOwnerProfileInfo extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        // Redirect to the new merged controller
        $mergedController = new Mobile_WS_GetProfileInfo();
        return $mergedController->process($request);
    }
}
?>
