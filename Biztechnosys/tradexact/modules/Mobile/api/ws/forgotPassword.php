<?php

require_once 'includes/main/WebUI.php';
require_once 'include/utils/utils.php';
require_once 'include/utils/VtlibUtils.php';
require_once 'modules/Vtiger/helpers/ShortURL.php';
require_once 'vtlib/Vtiger/Mailer.php';

class Mobile_WS_forgotPassword extends Mobile_WS_Controller {

    function requireLogin() {
        return false;
    }

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $_REQUEST['username'] = $request->get('username');
        $_REQUEST['emailId'] = $request->get('emailId');
        global $adb;
        $numberoftimes = date("YmdH");
        $sql = " select count(*) as 'count' from vtiger_shorturls "
                . " where numberoftimes = ?";
        $result = $adb->pquery($sql, array($numberoftimes));
        $dataRow = $adb->fetchByAssoc($result, 0);
        $numberOfattempts = (int) $dataRow['count'];
        if ($numberOfattempts > 4) {
            $res['result'] = false;
            $res['message'] = "Number of Password Reset Attempt is Exceeded";
            $response->setResult($res);
            return $response;
        } 
        if (!empty($_REQUEST['username']) && !empty($_REQUEST['emailId'])) {
            $username = vtlib_purify($_REQUEST['username']);
            $result = $adb->pquery('select email1,id from vtiger_users where user_name= ? ', array($username));
            if ($adb->num_rows($result) > 0) {
                $email = $adb->query_result($result, 0, 'email1');
                $id = $adb->query_result($result, 0, 'id');
            }

            if (vtlib_purify($_REQUEST['emailId']) == $email) {
                $time = time();
                $options = array(
                    'handler_path' => 'modules/Users/handlers/ForgotPassword.php',
                    'handler_class' => 'Users_ForgotPassword_Handler',
                    'handler_function' => 'changePassword',
                    'handler_data' => array(
                        'username' => $username,
                        'email' => $email,
                        'time' => $time,
                        'id' => $id,
                        'hash' => md5($username . $time)
                    ),
                    'onetime' => 0
                );
                $trackURL = Vtiger_ShortURL_Helper::generateURLMobile($options);
                $content = 'Dear Customer,<br><br> 
                You recently requested a password reset for your CRM Account.<br> 
                To create a new password, Here is your OTP ' . $trackURL . '
                <br><br> 
                This request was made on ' . date("Y-m-d H:i:s") . ' and will expire in next 24 hours.<br><br> 
                Regards,<br> 
                CRM Support Team.<br>';

                $subject = 'CRM: Password Reset';

                $mail = new Vtiger_Mailer();
                $mail->IsHTML();
                $mail->Body = $content;
                $mail->Subject = $subject;
                $mail->AddAddress($email);

                $status = $mail->Send(true);
                if ($status === 1 || $status === true) {
                    $products['result'] = true;
                    $products['message'] = "OTP has sent to registered email";
                    $result = $adb->pquery('update vtiger_shorturls set numberoftimes = ? where uid= ? ', array($numberoftimes, $trackURL));
                    $response->setResult($products);
                    return $response;
                } else {
                    $products['result'] = false;
                    $products['message'] = "Not Able to send email";
                    $response->setResult($products);
                    return $response;
                }
            } else {
                $products['result'] = false;
                $products['message'] = "Username or Email is invalid";
                $response->setResult($products);
                return $response;
            }
        } else {
            $products['result'] = false;
            $products['message'] = "Username or Email is required to send OTP";
            $response->setResult($products);
            return $response;
        }
    }

}
