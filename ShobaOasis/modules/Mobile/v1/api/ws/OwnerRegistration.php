<?php
include_once 'include/Webservices/DescribeObject.php';
include_once('include/utils/GeneralUtils.php');
include_once 'modules/Owner/SendOwnerNotification.php';
class Mobile_WS_OwnerRegistration extends Mobile_WS_Controller {

    function requireLogin() {
        return false;  
    }

    function process(Mobile_API_Request $request) {
        global $current_user,$adb; 
        $current_user = $this->getActiveUser();

        $ownerName = vtlib_purify($request->get('owntenant_name'));
        $ownerMobile = vtlib_purify($request->get('owntenant_mobile'));
        $ownerEmail = vtlib_purify($request->get('owntenant_email'));
        // $ownerPass = vtlib_purify($request->get('owntenant_password'));
        
        //second registraion fileds 
        $societyName = vtlib_purify($request->get('related_society'));
        $selectBlock = vtlib_purify($request->get('related_block'));
        $societyNo = vtlib_purify($request->get('related_flat'));
        $ownerRole = vtlib_purify($request->get('owntenant_role'));
        $ownerResiding = vtlib_purify($request->get('owntenant_type_residing'));

        $response = new Mobile_API_Response();

        if (empty($ownerName) || empty($ownerMobile) || empty($ownerEmail)) {
            $response->setError(400, 'All fields are required');
            return $response;
        }
 
        // $query = "SELECT ownerid FROM vtiger_owner WHERE owntenant_name = ?";
        // $params = array($ownerName);
        // $result = $adb->pquery($query, $params);

        // if ($adb->num_rows($result) > 0) {
        //     $response->setError(400, 'User Name already registered');
        //     return $response;
        // }
        
        $query = "SELECT ownerid FROM vtiger_owner WHERE owntenant_mobile = ?";
        $params = array($ownerMobile);
        $result = $adb->pquery($query, $params);

        if ($adb->num_rows($result) > 0) {
            $response->setError(400, 'Mobile number already registered');
            return $response;
        }

        $query = "SELECT ownerid FROM vtiger_owner WHERE owntenant_email = ?";
        $params = array($ownerEmail);
        $result = $adb->pquery($query, $params);

        if ($adb->num_rows($result) > 0) {
            $response->setError(400, 'Email already registered');
            return $response;
        }

        // Create a new record instance for the Owner module
        $recordModel = Vtiger_Record_Model::getCleanInstance('Owner');
        $recordModel->set('owntenant_name', $ownerName);
        $recordModel->set('assigned_user_id', 1);
        $recordModel->set('owntenant_mobile', $ownerMobile);
        $recordModel->set('owntenant_email', $ownerEmail);
        // $recordModel->set('owntenant_password', $ownerPass);
        $recordModel->set('related_society', $societyName);
        $recordModel->set('related_block', $selectBlock);
        $recordModel->set('related_flat', $societyNo);
        $recordModel->set('owntenant_role', $ownerRole);
        $recordModel->set('owntenant_type_residing', $ownerResiding);
    

        try {
            $recordModel->save();
            $recordId = $recordModel->getId();

            if (!$recordId) {
                $response->setError(500, 'Failed to register owner: Record ID not found.');
                return $response;
            }
        } catch (Exception $e) {
            error_log('Error saving record: ' . $e->getMessage());
            $response->setError(500, 'Error saving record: ' . $e->getMessage());
            return $response;
        }

        $savedRecord = Vtiger_Record_Model::getInstanceById($recordId, 'Owner');
        $savedData = array(
            'owntenant_name' => $savedRecord->get('owntenant_name'),
            'owntenant_mobile' => $savedRecord->get('owntenant_mobile'),
            'owntenant_email' => $savedRecord->get('owntenant_email'),
            // 'owntenant_password' => $savedRecord->get('owntenant_password'),
            'society_name' => $savedRecord->get('related_society'),
            'select_block' => $savedRecord->get('related_block'),
            'select_society_no' => $savedRecord->get('related_flat'),
            'owntenant_role' => $savedRecord->get('owntenant_role'),
            'owntenant_type_residing' => $savedRecord->get('owntenant_type_residing'),
            'recordId' => $recordId
        );

        $entityData = new stdClass();
            $entityData->data = array(
                'id' => "74x".$recordId,
                'owntenant_name' => $recordModel->get('owntenant_name'),
                'owntenant_role' => $recordModel->get('owntenant_role'),
                'owntenant_mobile' => $recordModel->get('owntenant_mobile'),
                'owntenant_email' => $recordModel->get('owntenant_email'),
                'society_name' => $recordModel->get('related_society'),
                'select_block' => $recordModel->get('related_block'),
                'select_society_no' => $recordModel->get('related_flat'),
                'owntenant_type_residing' => $recordModel->get('owntenant_type_residing'),
                'approval_status' => 'Pending'
            );
            // print_r($entityData);die();
            try {
                SendOwnerNotification($entityData);
            } catch (Exception $e) {
                error_log("Failed to send push notification: " . $e->getMessage());
            }

        // Set success response
        $response->setResult(array(
            'record' => $savedData,
            'message' => 'Successfully registered owner'
        ));

        return $response;
    }
}
?>
