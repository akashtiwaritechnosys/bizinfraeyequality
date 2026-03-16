<?php
class Mobile_WS_GetInfraEmpProfileInfo extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        global $adb;
        $response = new Mobile_API_Response();
        $current_user = $this->getActiveUser(); 
        
        $userName = $current_user->user_name;

        // Check if the username is available
        if (empty($userName)) {
            $response->setError(102, 'User name not available or user not authenticated.');
            return $response;
        }

        $sql = 'SELECT infraemployeeid FROM vtiger_infraemployee 
                INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_infraemployee.infraemployeeid 
                WHERE (vtiger_infraemployee.badge_no = ? OR vtiger_infraemployee.infraemp_email = ?) 
                AND vtiger_crmentity.deleted = 0 
                ORDER BY infraemployeeid DESC LIMIT 1';
                
        $sqlResult = $adb->pquery($sql, array($userName, $userName));

        if ($adb->num_rows($sqlResult) == 0) {
            $response->setError(100, 'InfraEmployee profile not found for the given user.');
            return $response;
        }

        // Fetch the InfraEmployee ID from the query result
        $dataRow = $adb->fetchByAssoc($sqlResult);
        $infraEmployeeId = $dataRow['infraemployeeid'];

        // Retrieve InfraEmployee profile information
        $recordModel = Vtiger_Record_Model::getInstanceById($infraEmployeeId, 'InfraEmployee');
        $data = $recordModel->getData();

        if (empty($data)) {
            $response->setError(100, 'InfraEmployee profile data is empty or could not be retrieved.');
            return $response;
        }

        // Fetch user's image details
        $recordModel = Vtiger_Record_Model::getInstanceById($current_user->id, 'Users');
        $imageObject = $recordModel->getImageDetails();
        $imageArray = $imageObject[0];
        $imageName = $imageArray['url'];

        // Prepare additional profile information
        $additionalInfo = [
            'infraemp_mobile' => $data['infraemp_mobile'],
            'infraemp_email' => $data['infraemp_email'],
            'infraemp_role' => $data['infraemp_role'],
            'badge_no' => $data['badge_no'],
            'infraemp_name' => $data['infraemp_name'],
            'infraemp_city' => $data['infraemp_city'],
            'infraemp_district' => $data['infraemp_district'],
            'infraemp_address' => $data['infraemp_address'],
            'infraemp_pincode' => $data['infraemp_pincode'],
            'infraemp_state' => $data['infraemp_state'],
            'infraemp_week_off' => $data['infraemp_week_off'],
            'infraemp_starttime' => $data['infraemp_starttime'],
            'infraemp_endtime' => $data['infraemp_endtime']
        ];

        // Set success response with InfraEmployee profile data
        $response->setApiSucessMessage('Successfully fetched InfraEmployee profile data');
        
        // Remove sensitive information
        unset($data['infraemp_password']);
        
        // Add image name to the response
        $additionalInfo['imagename'] = $imageName;

        $response->setResult(array(
            'profileInfo' => $additionalInfo
        ));

        return $response;
    }
}
?>