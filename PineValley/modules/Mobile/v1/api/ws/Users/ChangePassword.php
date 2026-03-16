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

// class Mobile_WS_ChangePassword extends Mobile_WS_Controller {

//     function requireLogin() {
//         return false;
//     }

//     function process(Mobile_API_Request $request) {
//         $response = new Mobile_API_Response();

//         $userId = $request->get('useruniqueid');
//         $newPassword = $request->get('newPassword'); 
//         $confirmPassword = $request->get('confirmPassword'); 

//         if (empty($newPassword) || empty($confirmPassword)) {
//             $response->setError(100, 'New Password, or Confirm Password is Missing');
//             return $response;
//         }

//         if ($newPassword != $confirmPassword) {
//             $response->setError(100, 'New Password and Confirm Password do not match');
//             return $response;
//         }

//         // Fetch the user based on user ID
//         $user = Users::getActiveAdminUser();
//         if (!$user) {
//             $response->setError(100, 'User not found');
//             return $response;
//         }

//         // Get the web service user ID
//         $wsUserId = vtws_getWebserviceEntityId('Users', $userId);
//         if (!$wsUserId) {
//             $response->setError(100, 'Webservice User ID not found');
//             return $response;
//         }

//         $newUser = new Users();
//         $newUser->retrieve_entity_info($userId, 'Users');
        
//         $result = vtws_changePassword($wsUserId, '', $newPassword, $confirmPassword, $user);
//         // Check the result of the password change
//         if (isset($result['message']) && $result['message'] == 'Your Password Updated Successfully') {
//             $responseObject['message'] = 'Your Password Updated Successfully';
//             $response->setApiSucessMessage('Your Password change Successfully');
//             $response->setResult($responseObject);
//             return $response;
//         } else {
//             $response->setError(100, 'Unable to change password: ' . json_encode($result));
//             return $response;
//         }
//     }
// }


class Mobile_WS_ChangePassword extends Mobile_WS_Controller {

    function requireLogin() {
        return false;
    }

    function process(Mobile_API_Request $request) {
        global $adb;
        $response = new Mobile_API_Response();

        $userId = $request->get('useruniqueid');
        $newPassword = $request->get('newPassword'); 
        $confirmPassword = $request->get('confirmPassword'); 

        if (empty($newPassword) || empty($confirmPassword)) {
            $response->setError(100, 'New Password or Confirm Password is Missing');
            return $response;
        }

        if ($newPassword != $confirmPassword) {
            $response->setError(100, 'New Password and Confirm Password do not match');
            return $response;
        }

        // Get the admin user
        $adminUser = Users::getActiveAdminUser();
        if (!$adminUser) {
            $response->setError(100, 'Admin User not found');
            return $response;
        }

        // Get the web service ID
        $wsUserId = vtws_getWebserviceEntityId('Users', $userId);
        if (!$wsUserId) {
            $response->setError(100, 'Webservice User ID not found');
            return $response;
        }

        // Change password using core vtiger API
        $result = vtws_changePassword($wsUserId, '', $newPassword, $confirmPassword, $adminUser);

        if (isset($result['message']) && $result['message'] == 'Your Password Updated Successfully') {

            // Get the email from vtiger_users
            $userQuery = $adb->pquery("SELECT email1 FROM vtiger_users WHERE id = ?", [$userId]);
            if ($adb->num_rows($userQuery)) {
                $email = $adb->query_result($userQuery, 0, 'email1');
                $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

                // Update password in vtiger_owner
                $adb->pquery(
                    "UPDATE vtiger_owner SET owntenant_password = ? WHERE  owntenant_email = ?",
                    [$newPassword, $email]
                );

                // Update password in vtiger_serviceengineer
                $adb->pquery(
                    "UPDATE vtiger_serviceengineer SET user_password = ? WHERE email = ?",
                    [$newPassword, $email]
                );
            }

            $responseObject['message'] = 'Your Password Updated Successfully';
            $response->setApiSucessMessage('Your Password changed Successfully');
            $response->setResult($responseObject);
            return $response;

        } else {
            $response->setError(100, 'Unable to change password: ' . json_encode($result));
            return $response;
        }
    }
}

