<?php
include_once 'vtlib/Vtiger/Module.php';
include_once "include/utils/VtlibUtils.php";
include_once "include/utils/CommonUtils.php";
include_once "includes/Loader.php";
include_once 'includes/runtime/BaseModel.php';
include_once "includes/http/Request.php";
include_once "include/Webservices/Custom/ChangePassword.php";
include_once "include/Webservices/Utils.php";
include_once "includes/runtime/EntryPoint.php";
vimport('includes.runtime.EntryPoint');

class Mobile_WS_ChangePassword extends Mobile_WS_Controller {

    function requireLogin() {
        return false;
    }

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();

        $userId = $request->get('useruniqueid');
        $newPassword = $request->get('newPassword'); 
        $confirmPassword = $request->get('confirmPassword'); 

        if (empty($newPassword) || empty($confirmPassword)) {
            $response->setError(100, 'New Password, or Confirm Password is Missing');
            return $response;
        }

        if ($newPassword != $confirmPassword) {
            $response->setError(100, 'New Password and Confirm Password do not match');
            return $response;
        }

        // Fetch the user based on user ID
        $user = Users::getActiveAdminUser();
        if (!$user) {
            $response->setError(100, 'User not found');
            return $response;
        }

        // Get the web service user ID
        $wsUserId = vtws_getWebserviceEntityId('Users', $userId);
        if (!$wsUserId) {
            $response->setError(100, 'Webservice User ID not found');
            return $response;
        }

        $newUser = new Users();
        $newUser->retrieve_entity_info($userId, 'Users');
        
        $result = vtws_changePassword($wsUserId, '', $newPassword, $confirmPassword, $user);
        // print_r($result);exit();

        // Check the result of the password change
        if (isset($result['message']) && $result['message'] == 'Your Password Updated Successfully') {
            $responseObject['message'] = 'Your Password Updated Successfully';
            $response->setApiSucessMessage('Your Password change Successfully');
            $response->setResult($responseObject);
            return $response;
        } else {
            $response->setError(100, 'Unable to change password: ' . json_encode($result));
            return $response;
        }
    }
}
