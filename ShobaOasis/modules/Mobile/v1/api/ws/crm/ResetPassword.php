<?php
// include_once 'vtlib/Vtiger/Module.php';
// include_once "include/utils/VtlibUtils.php";
// include_once "include/utils/CommonUtils.php";
// include_once "includes/Loader.php";
// include_once 'includes/runtime/BaseModel.php';
// include_once "includes/http/Request.php";
// include_once "include/Webservices/Custom/ChangePassword.php";
// include_once "include/Webservices/Utils.php";
// include_once "includes/runtime/EntryPoint.php";
// vimport('includes.runtime.EntryPoint');

// class Mobile_WS_ResetPassword extends Mobile_WS_Controller {

//     function requireLogin() {
//         return false;
//     }

//     function process(Mobile_API_Request $request) {
//         $response = new Mobile_API_Response();
//         $id = $request->get('uid');
//         $otp = $request->get('otp');
//         $newPassword = $request->get('newPassword');
//         $repeatnewPassword = $request->get('repeatnewPassword');
//         // if (empty($newPassword) || empty($repeatnewPassword)) {
//         //     $response->setError(100, 'NewPassword Or RepeatnewPassword Is Missing');
//         //     return $response;
//         // }
//         if ($newPassword != $repeatnewPassword) {
//             $response->setError(100, 'NewPassword And RepeatnewPassword Is Mot Matching');
//             return $response;
//         }
//         $status = Vtiger_ShortURL_Helper::handleForgotPasswordMobile(vtlib_purify($id));
//         if ($status == true) {
//             $response = new Mobile_API_Response();
//             $shortURLModel = Vtiger_ShortURL_Helper::getInstance($id);
//             $userId = $shortURLModel->handler_data['id'];
//             $otpFromDataBase = $shortURLModel->handler_data['otp'];
//             if ($otp == $otpFromDataBase) {
//                 $sentTime = $shortURLModel->handler_data['time'];
//                 $now = strtotime("Now");
//                 if ($now >  $sentTime) {
//                     $response->setError(100, "OTP is Expired");
//                     return $response;
//                 } else {
//                     $user = Users::getActiveAdminUser();
//                     $wsUserId = vtws_getWebserviceEntityId('Users', $userId);
//                     $result = vtws_changePassword($wsUserId, '', $newPassword, $repeatnewPassword, $user);
//                     if ($result['message'] == 'Your Password Updated Successfully') {
//                         $responseObject['message'] = 'Your Password Updated Successfully';
//                         $response->setApiSucessMessage('Your Password Updated Successfully');
//                         $response->setResult($responseObject);
//                         $shortURLModel->delete();
//                         return $response;
//                     } else {
//                         $response->setError(100,$result);
//                         return $response;
//                     }
//                 }
//             } else {
//                 $response->setError(100, 'OTP Is Invalid');
//                 return $response;
//             }
//         } else {
//             $response->setError(100, 'UID Is Invalid');
//             return $response;
//         }
//     }
// }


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

class Mobile_WS_ResetPassword extends Mobile_WS_Controller {

    function requireLogin() {
        return false;
    }

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        
        try {
            $id = vtlib_purify($request->get('uid'));
            $otp = vtlib_purify($request->get('otp'));
            $newPassword = vtlib_purify($request->get('newPassword'));
            $repeatnewPassword = vtlib_purify($request->get('repeatnewPassword'));
            
            // First validate required fields
            if (empty($id)) {
                $response->setError(100, 'UID Is Missing');
                return $response;
            }
            
            if (empty($otp)) {
                $response->setError(100, 'OTP Is Missing');
                return $response;
            }
            
            // Validate UID first
            $status = Vtiger_ShortURL_Helper::handleForgotPasswordMobile($id);
            if ($status !== true) {
                $response->setError(100, 'UID Is Invalid or Expired');
                return $response;
            }
            
            // Get shortURL model and validate OTP
            $shortURLModel = Vtiger_ShortURL_Helper::getInstance($id);
            
            if (!$shortURLModel || !isset($shortURLModel->handler_data)) {
                $response->setError(100, 'Invalid reset token');
                return $response;
            }
            
            $userId = $shortURLModel->handler_data['id'];
            $otpFromDataBase = $shortURLModel->handler_data['otp'];
            
            // Validate OTP
            if ($otp != $otpFromDataBase) {
                $response->setError(100, 'OTP Is Invalid');
                return $response;
            }
            
            // Check OTP expiration (assuming expiration time is stored in handler_data)
            if (isset($shortURLModel->handler_data['expiry_time'])) {
                $expiryTime = $shortURLModel->handler_data['expiry_time'];
                $now = time();
                if ($now > $expiryTime) {
                    $response->setError(100, "OTP has expired");
                    return $response;
                }
            }
            
            // Stage 1: If only validating OTP (first cURL request)
            if (empty($newPassword) && empty($repeatnewPassword)) {
                $responseObject = array(
                    'message' => 'OTP validated successfully. You can now proceed to reset your password.',
                    'uid' => $id,
                    'status' => 'otp_validated'
                );
                $response->setResult($responseObject);
                return $response;
            }
            
            // Stage 2: Complete password reset (second cURL request with passwords)
            if (empty($newPassword) || empty($repeatnewPassword)) {
                $response->setError(100, 'Both newPassword and repeatnewPassword are required for password reset');
                return $response;
            }
            
            // Validate password matching
            if ($newPassword !== $repeatnewPassword) {
                $response->setError(100, 'New Password and Confirm Password do not match');
                return $response;
            }
            
            // Validate password strength (optional)
            // if (strlen($newPassword) < 10) {
            //     $response->setError(100, 'Password must be at least 8-10 characters long');
            //     return $response;
            // }
            
            // Validate user exists and is active
            $userModel = Users_Record_Model::getInstanceById($userId, 'Users');
            if (!$userModel || $userModel->get('status') !== 'Active') {
                $response->setError(100, 'User account is not active');
                return $response;
            }
            
            // All validations passed, now change the password
            $user = Users::getActiveAdminUser();
            $wsUserId = vtws_getWebserviceEntityId('Users', $userId);
            
            // Change password using webservice
            $result = vtws_changePassword($wsUserId, '', $newPassword, $repeatnewPassword, $user);
            
            // Check if password change was successful
            if (is_array($result) && isset($result['message']) && 
                $result['message'] == 'Your Password Updated Successfully') {
                
                $responseObject = array(
                    'message' => 'Your Password Updated Successfully',
                    'status' => 'success'
                );
                $response->setResult($responseObject);
                $response->setApiSucessMessage('Your Password Updated Successfully');
                // Delete the reset token after successful password change
                $shortURLModel->delete();
                
                return $response;
                
            } else {
                // Log the actual error for debugging
                error_log('Password change failed: ' . print_r($result, true));
                
                $errorMessage = 'Failed to change password';
                if (is_array($result) && isset($result['message'])) {
                    $errorMessage = $result['message'];
                } elseif (is_string($result)) {
                    $errorMessage = $result;
                }
                
                $response->setError(100, $errorMessage);
                return $response;
            }
            
        } catch (Exception $e) {
            error_log('ResetPassword Exception: ' . $e->getMessage());
            $response->setError(500, 'Internal server error occurred');
            return $response;
        }
    }
}