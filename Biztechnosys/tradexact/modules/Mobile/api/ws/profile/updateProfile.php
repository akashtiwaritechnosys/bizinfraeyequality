<?php

class Mobile_WS_updateProfile extends Mobile_WS_Controller {
    function process(Mobile_API_Request $request) {
        global $current_user;
        $response = new Mobile_API_Response();
        $recordId = $current_user->id;
        $recordModel = Vtiger_Record_Model::getInstanceById($recordId, 'Users');
        if ($recordModel) {
            $recordModel->set('mode', 'edit');
            $recordModel->set('first_name', $request->get('first_name'));
            $recordModel->set('last_name', $request->get('last_name'));
            $recordModel->set('address_street', $request->get('address_street'));
            $recordModel->save();
            $products['message'] = "User Profile Is Updated Successfully";
            $products['userDetails'] = $this->getUserDetailsForProfile($recordId);
            $response->setResult($products);
            return $response;
        } else {
            $products['message'] = "Not able to update user Profile";
            $response->setResult($products);
            return $response;
        }
    }
    
    function getUserDetailsForProfile($recordId){
        $userDetails = [];
        $recordModel = Vtiger_Record_Model::getInstanceById($recordId, 'Users');
        $imageObject = $recordModel->getImageDetails();
        $imageArray = $imageObject[0];
        $imageName = $imageArray['url'];
        $userDetails['imagename'] = $imageName;
        $userDetails['first_name'] = $recordModel->get('first_name');
        $userDetails['address_street'] = $recordModel->get('address_street');
        $userDetails['last_name'] = $recordModel->get('last_name');
        $userDetails['user_name'] = $recordModel->get('user_name');
        $userDetails['email1'] = $recordModel->get('email1');
        $userDetails['phone_work'] = $recordModel->get('phone_work');
        return $userDetails;
    }

}
