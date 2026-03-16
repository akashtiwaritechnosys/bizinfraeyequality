<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
class Mobile_WS_getAppVersionName extends Mobile_WS_Controller {

    function requireLogin() {
        return false;
    }

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $response->setApiSucessMessage('Successfully Fetched Data');
        $responseObject = [];
        
        global $currentAppVersion,$minRequiredVersion;

        $responseObject['latestAppVersion'] = $currentAppVersion;
        
        $oldAppVer = $request->get('currentAppVersion');
        $responseObject['currentAppVersion'] = $oldAppVer;
        
        // Check if force update is required
        $forceUpdate = version_compare($oldAppVer, $minRequiredVersion, '<');
        $responseObject['forceUpdate'] = $forceUpdate;
        
        if ($forceUpdate) {
            $responseObject['updateMessage'] = "App Needs To Be Updated. Latest App Version Is - $currentAppVersion, Your Current Version Is - $oldAppVer";
        }  else {
            $responseObject['updateMessage'] = "Your app is up to date (version $currentAppVersion).";
        }
        
        $response->setResult($responseObject);
        return $response;
    }
}