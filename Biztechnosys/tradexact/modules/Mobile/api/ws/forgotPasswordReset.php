<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
include_once 'vtlib/Vtiger/Module.php';
include_once "include/utils/VtlibUtils.php";
include_once "include/utils/CommonUtils.php";
include_once "includes/Loader.php";
include_once 'includes/runtime/BaseModel.php';
//include_once 'includes/runtime/Viewer.php';
include_once "includes/http/Request.php";
include_once "include/Webservices/Custom/ChangePassword.php";
include_once "include/Webservices/Utils.php";
include_once "includes/runtime/EntryPoint.php";
vimport('includes.runtime.EntryPoint');

class Mobile_WS_forgotPasswordReset extends Mobile_WS_Controller {

    function requireLogin() {
        return false;
    }

    function process(Mobile_API_Request $request) {
        global $log,$adb;
       
        $response = new Mobile_API_Response();
        $id = $request->get('id');
        $newPassword = $request->get('newPassword');
        $oldPassword = $request->get('oldPassword');
        $status = Vtiger_ShortURL_Helper::handleForgotPasswordMobile(vtlib_purify($id));
        $data = '';
        if ($status == true) {
            $response = new Mobile_API_Response();
            $products['result'] = true;
            $shortURLModel = Vtiger_ShortURL_Helper::getMobileInstance($id);
            $userId = intval($shortURLModel->handler_data['id']);
            $rs = $adb->pquery('SELECT * FROM vtiger_shorturls WHERE uid=?', array($id));
    		if ($rs && $adb->num_rows($rs)) {
    			$row = $adb->fetch_array($rs);
    			$data = json_decode(decode_html($row['handler_data']), true);
    		}
            $userId = $data['id'];
            $log->debug("Entering jiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiii(".json_encode($data).") method ...");
            $user = Users::getActiveAdminUser();
            $wsUserId = '19x'.$userId ; //vtws_getWebserviceEntityId('Users', $userId);
           	$log->debug("Entering kiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiii(".$wsUserId.") method ...");
            $a = vtws_changePassword($wsUserId, '', $newPassword , $oldPassword , $user);
            $products['result'] = true;
            $products['message'] = $a;
            $response->setResult($products);
            return $response;
        } else {
            $products['result'] = false;
            $products['message'] = "OTP is Invalid";
            $response->setResult($products);
            return $response;
        }
    }

}
