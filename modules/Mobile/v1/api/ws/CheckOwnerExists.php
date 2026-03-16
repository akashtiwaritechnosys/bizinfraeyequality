<?php
include_once('include/utils/GeneralUtils.php');

class Mobile_WS_CheckOwnerExists extends Mobile_WS_Controller {
    
    function requireLogin() {
        return false;  
    }
    
    function process(Mobile_API_Request $request) {
        global $adb;
        $response = new Mobile_API_Response();
        
        // Get and sanitize input parameters
        $ownerName = $request->has('owntenant_name') ? vtlib_purify($request->get('owntenant_name')) : null;
        $ownerMobile = $request->has('owntenant_mobile') ? vtlib_purify($request->get('owntenant_mobile')) : null;
        $ownerEmail = $request->has('owntenant_email') ? vtlib_purify($request->get('owntenant_email')) : null;
    
        if (empty($ownerMobile) && empty($ownerEmail)) {
            $response->setError(400, 'Please provide at least one parameter: owntenant_mobile or owntenant_email');
            return $response;
        }
    
        $mobileExists = false;
        $emailExists = false;
        
        // Check mobile number existence
        if (!empty($ownerMobile)) {
            $mobileQuery = "SELECT ownerid FROM vtiger_owner WHERE owntenant_mobile = ?";
            $mobileResult = $adb->pquery($mobileQuery, array($ownerMobile));
            
            if ($mobileResult && $adb->num_rows($mobileResult) > 0) {
                $mobileExists = true;
            }
        }
    
        // Check email existence
        if (!empty($ownerEmail)) {
            $emailQuery = "SELECT ownerid FROM vtiger_owner WHERE owntenant_email = ?";
            $emailResult = $adb->pquery($emailQuery, array($ownerEmail));
            
            if ($emailResult && $adb->num_rows($emailResult) > 0) {
                $emailExists = true;
            }
        }
    
        // Return appropriate error message based on what exists
        if ($mobileExists && $emailExists) {
            $response->setError(400, 'Mobile number and email are already registered');
            return $response;
        } elseif ($mobileExists) {
            $response->setError(400, 'Mobile number already registered');
            return $response;
        } elseif ($emailExists) {
            $response->setError(400, 'Email already registered');
            return $response;
        }
        
        // If we reach here, both mobile and email are available
        $response->setResult(array(
            'success' => true
        ));
        $response->setApiSucessMessage('Mobile and email are available for registration');
        return $response;
    }
}