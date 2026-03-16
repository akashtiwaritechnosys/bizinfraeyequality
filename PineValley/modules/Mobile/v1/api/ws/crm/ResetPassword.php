<?php

include_once 'vtlib/Vtiger/Module.php';
include_once 'include/utils/VtlibUtils.php';
include_once 'include/utils/CommonUtils.php';
include_once 'includes/Loader.php';
include_once 'includes/runtime/BaseModel.php';
include_once 'includes/http/Request.php';
include_once 'include/Webservices/Utils.php';
include_once 'include/Webservices/Custom/ChangePassword.php';
include_once 'includes/runtime/EntryPoint.php';
vimport('includes.runtime.EntryPoint');

class Mobile_WS_ResetPassword extends Mobile_WS_Controller
{
    function requireLogin()
    {
        return false;
    }

    function process(Mobile_API_Request $request)
    {
        $response = new Mobile_API_Response();
        global $adb;

        try {
            $id = vtlib_purify($request->get('uid'));
            $otp = vtlib_purify($request->get('otp'));
            $newPassword = vtlib_purify($request->get('newPassword'));
            $repeatnewPassword = vtlib_purify($request->get('repeatnewPassword'));

            if (empty($id)) {
                $response->setError(100, 'UID is missing');
                return $response;
            }

            if (empty($otp)) {
                $response->setError(100, 'OTP is missing');
                return $response;
            }

            // Validate UID
            $status = Vtiger_ShortURL_Helper::handleForgotPasswordMobile($id);
            if ($status !== true) {
                $response->setError(100, 'Invalid or expired UID');
                return $response;
            }

            // Get handler data
            $shortURLModel = Vtiger_ShortURL_Helper::getInstance($id);
            if (!$shortURLModel || !isset($shortURLModel->handler_data)) {
                $response->setError(100, 'Reset token is invalid');
                return $response;
            }

            $userId = $shortURLModel->handler_data['id'];
            $otpFromDB = $shortURLModel->handler_data['otp'];

            if ($otp !== $otpFromDB) {
                $response->setError(100, 'OTP is invalid');
                return $response;
            }

            // Optional: OTP expiration
            if (isset($shortURLModel->handler_data['expiry_time'])) {
                $now = time();
                $expiryTime = $shortURLModel->handler_data['expiry_time'];
                if ($now > $expiryTime) {
                    $response->setError(100, 'OTP has expired');
                    return $response;
                }
            }

            // Stage 1: OTP validation only
            if (empty($newPassword) && empty($repeatnewPassword)) {
                $response->setResult([
                    'message' => 'OTP is valid',
                    'status' => 'otp_validated',
                    'uid' => $id
                ]);
                return $response;
            }

            // Stage 2: Password change
            if (empty($newPassword) || empty($repeatnewPassword)) {
                $response->setError(100, 'New password or repeat password is missing');
                return $response;
            }

            if ($newPassword !== $repeatnewPassword) {
                $response->setError(100, 'Passwords do not match');
                return $response;
            }

            // Optional: Check password strength
            if (strlen($newPassword) < 8) {
                $response->setError(100, 'Password must be at least 8 characters long');
                return $response;
            }

            // Get user
            $userModel = Users_Record_Model::getInstanceById($userId, 'Users');
            if (!$userModel || $userModel->get('status') !== 'Active') {
                $response->setError(100, 'User account is not active');
                return $response;
            }

            $adminUser = Users::getActiveAdminUser();
            $wsUserId = vtws_getWebserviceEntityId('Users', $userId);

            $result = vtws_changePassword($wsUserId, '', $newPassword, $repeatnewPassword, $adminUser);

            if (is_array($result) && isset($result['message']) && $result['message'] === 'Your Password Updated Successfully') {
                // Sync passwords to custom tables
                $userQuery = $adb->pquery("SELECT email1 FROM vtiger_users WHERE id = ?", [$userId]);
                if ($adb->num_rows($userQuery)) {
                    $email = $adb->query_result($userQuery, 0, 'email1');

                    // BCRYPT hash (used only if your login validates with password_verify())
                    $bcryptHash = password_hash($newPassword, PASSWORD_BCRYPT);

                    // Update vtiger_owner
                    $adb->pquery("UPDATE vtiger_owner SET owntenant_password = ? WHERE owntenant_email = ?", [$bcryptHash, $email]);

                    // Update vtiger_serviceengineer
                    $adb->pquery("UPDATE vtiger_serviceengineer SET user_password = ? WHERE email = ?", [$bcryptHash, $email]);
                }

                // Clear OTP token
                $shortURLModel->delete();

                $response->setResult([
                    'message' => 'Your password has been updated successfully',
                    'status' => 'success'
                ]);
                return $response;
            } else {
                error_log("Password change error: " . print_r($result, true));
                $errorMessage = is_array($result) && isset($result['message']) ? $result['message'] : 'Failed to change password';
                $response->setError(100, $errorMessage);
                return $response;
            }

        } catch (Exception $e) {
            error_log('ResetPassword Exception: ' . $e->getMessage());
            $response->setError(500, 'Internal Server Error');
            return $response;
        }
    }
}
