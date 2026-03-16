<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
// class Mobile_WS_getAppVersionName extends Mobile_WS_Controller {

//     function requireLogin() {
//         return false;
//     }

//     function process(Mobile_API_Request $request) {
//         $response = new Mobile_API_Response();
//         $response->setApiSucessMessage('Successfully Fetched Data');
//         $responseObject = [];
        
//         global $currentAppVersion,$minRequiredVersion;

//         $responseObject['latestAppVersion'] = $currentAppVersion;
        
//         $oldAppVer = $request->get('currentAppVersion');
//         $responseObject['currentAppVersion'] = $oldAppVer;
        
//         // Check if force update is required
//         $forceUpdate = version_compare($oldAppVer, $minRequiredVersion, '<');
//         $responseObject['forceUpdate'] = $forceUpdate;
        
//         if ($forceUpdate) {
//             $responseObject['updateMessage'] = "App Needs To Be Updated. Latest App Version Is - $currentAppVersion, Your Current Version Is - $oldAppVer";
//         }  else {
//             $responseObject['updateMessage'] = "Your app is up to date (version $currentAppVersion).";
//         }
        
//         $response->setResult($responseObject);
//         return $response;
//     }
// }


/* Platform Based Segregation to update app version*/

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

        global $currentAppVersion, $minRequiredVersion, $hasBreakingChanges;
        global $currentAppVersion_Android, $minRequiredVersion_Android;
        global $currentAppVersion_iOS, $minRequiredVersion_iOS;

        // 👉 Get OS Type (android/ios) from request
        $osType = strtolower(trim($request->get('platform'))); // optional input

        // 👉 Switch to platform-specific version if OS type is provided
        if ($osType === 'android') {
            $currentAppVersion = $currentAppVersion_Android;
            $minRequiredVersion = $minRequiredVersion_Android;
        } elseif ($osType === 'ios') {
            $currentAppVersion = $currentAppVersion_iOS;
            $minRequiredVersion = $minRequiredVersion_iOS;
        }

        $responseObject['latestAppVersion'] = $currentAppVersion;

        $oldAppVer = $request->get('currentAppVersion');
        $responseObject['currentAppVersion'] = $oldAppVer;

        // 👇 Compatibility check logic (unchanged)
        $versionUpdateNeeded = version_compare($oldAppVer, $currentAppVersion, '<');
        $versionForceUpdate = version_compare($oldAppVer, $minRequiredVersion, '<');
        $forceUpdate = $versionForceUpdate || (isset($hasBreakingChanges) && $hasBreakingChanges === true);
        
        $responseObject['forceUpdate'] = $forceUpdate;

        if ($forceUpdate) {
            if ($hasBreakingChanges && !$versionForceUpdate) {
                $responseObject['updateMessage'] = "Critical update required due to important changes. Your app must be updated to continue.";
            } else {
                $responseObject['updateMessage'] = "⚠️ A critical update ($currentAppVersion) is required! You're using an outdated version ($oldAppVer). Please update now to continue using the app.";
            }
        } elseif ($versionUpdateNeeded) {
            $responseObject['updateMessage'] = "🚀 A newer version ($currentAppVersion) is available! You're currently using version $oldAppVer. Update now to enjoy the latest features and improvements!";
        } else {
            $responseObject['updateMessage'] = "Your app is up to date (version $currentAppVersion).";
        }

        $response->setResult($responseObject);
        return $response;
    }
}
/* END - Platform Based Segregation to update app version*/