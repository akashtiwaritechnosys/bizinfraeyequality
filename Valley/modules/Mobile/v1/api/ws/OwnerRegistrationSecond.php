<?php
class Mobile_WS_OwnerRegistration_Second extends Mobile_WS_Controller {
    function requireLogin() {
        return false;  
    }

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        // print_r("jhhj");
        $societyName = $_POST['society_name'] ?? '';
        $selectBlock = $_POST['select_block'] ?? '';
        $societyNo = $_POST['select_society_no'] ?? '';
        $ownerRole = $_POST['owntenant_role'] ?? '';
        $ownerResiding = $_POST['owntenant_type_residing'] ?? '';
        $recordId = $_POST['record_id'] ?? '';

       
        if (empty($societyName) || empty($selectBlock) || empty($societyNo) || empty($ownerRole) || empty($ownerResiding) || empty($recordId)) {
            $response->setError(400, 'Missing required fields');
            return $response;
        }

        try {
             // Initialize current user with a default admin user if not set
            global $current_user;
if (!$current_user || !$current_user->id) {
    $current_user = CRMEntity::getInstance('Users');
    $current_user->id = 1;
    $current_user->is_admin = 'on';
}


            $recordModel = Vtiger_Record_Model::getInstanceById($recordId, 'Owner');

            if (!$recordModel->getId()) {
                $response->setError(404, 'Record not found with ID: ' . $recordId);
                return $response;
            }

            $recordModel->set('mode', 'edit');


            $recordModel->set('society_name', $societyName);
            $recordModel->set('select_block', $selectBlock);
            $recordModel->set('select_society_no', $societyNo);
            $recordModel->set('owntenant_role', $ownerRole);
            $recordModel->set('owntenant_type_residing', $ownerResiding);
            

          
            $recordModel->save();
            
        
            $updatedRecordModel = Vtiger_Record_Model::getInstanceById($recordId, 'Owner');

          
            $savedData = array(
                'society_name' => $updatedRecordModel->get('society_name'),
                'select_block' => $updatedRecordModel->get('select_block'),
                'select_society_no' => $updatedRecordModel->get('select_society_no'),
                'owntenant_role' => $updatedRecordModel->get('owntenant_role'),
                'owntenant_type_residing' => $updatedRecordModel->get('owntenant_type_residing')
            );

            $response->setResult(array(
                'record' => $savedData,
                'message' => 'Successfully updated owner information'
            ));
            $response->setApiSucessMessage('Successfully updated owner information');
            return $response;

        } catch (Exception $e) {
       
            $response->setError(500, 'Error processing request: ' . $e->getMessage());
            return $response;
        }
    }
}
?>