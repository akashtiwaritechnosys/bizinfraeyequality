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

class Mobile_WS_VerifiedOTP extends Mobile_WS_Controller {

    function requireLogin() {
        return false;
    }

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $id = $request->get('uid');
        $otp = $request->get('otp');

        // Validate the UID and OTP
        $status = Vtiger_ShortURL_Helper::handleForgotPasswordMobile(vtlib_purify($id));
        if ($status == true) {
            $shortURLModel = Vtiger_ShortURL_Helper::getInstance($id);
            // $userId = $shortURLModel->handler_data['id'];
            $otpFromDataBase = $shortURLModel->handler_data['otp'];

            // Check if OTP matches
            if ($otp == $otpFromDataBase) {
                $sentTime = $shortURLModel->handler_data['time'];
                $now = strtotime("Now");

                // Check if OTP is expired
                if ($now > $sentTime) {
                    // Return expired OTP response
                    $response->setResult(['value' => 'false']);
                    $response->setError(0, 'OTP expired');  // Set status code to 0
                    $response->setApiSucessMessage('OTP expired'); // Set status message
                    return $response;
                } else {
                    // Successful OTP verification
                    $responseObject = [
                        'value' => 'true',
                        'message' => 'OTP Verified',
                        // 'userId' => $userId
                    ];
                    $response->setApiSucessMessage('OTP has been verified successfully');
                    $response->setResult($responseObject);
                    return $response;
                }
            } else {
                // Invalid OTP response
                $response->setResult(['value' => 'false']);
                $response->setError(100, 'OTP Invalid');
                $response->setApiSucessMessage('OTP Invalid');
                return $response;
            }
        } else {
            $response->setResult(['value' => 'false']);
            $response->setError(100, 'UID Invalid');  
            $response->setApiSucessMessage('UID Invalid'); 
            return $response;
        }
    }
}
