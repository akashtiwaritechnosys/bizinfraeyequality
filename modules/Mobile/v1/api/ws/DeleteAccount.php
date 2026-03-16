<?php
   include_once 'include/Webservices/Delete.php';

   class Mobile_WS_DeleteAccount extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        global $adb;

        $userName = $request->get('user_name');
        if (empty($userName)) {
            $response->setError(100, "Invalid request. Username is required.");
            return $response;
        }

        $adb->startTransaction();

        try {
            $sqlUser = 'SELECT id FROM vtiger_users WHERE user_name = ?';
            $resultUser = $adb->pquery($sqlUser, array($userName));
            if ($adb->num_rows($resultUser) == 0) {
                $response->setError(404, "User not found.");
                return $response;
            }

            $userId = $adb->query_result($resultUser, 0, 'id');

            $sqlServiceEngineer = 'SELECT serviceengineerid FROM vtiger_serviceengineer WHERE badge_no = ?';
            $resultServiceEngineer = $adb->pquery($sqlServiceEngineer, array($userName));

            if ($adb->num_rows($resultServiceEngineer) > 0) {
                $serviceEngineerId = $adb->query_result($resultServiceEngineer, 0, 'serviceengineerid');
                $sqlDeleteServiceEngineer = 'DELETE FROM vtiger_serviceengineer WHERE serviceengineerid = ?';
                $adb->pquery($sqlDeleteServiceEngineer, array($serviceEngineerId));
            }

            $sqlOwner = 'SELECT ownerid FROM vtiger_owner WHERE owntenant_name = ?';
            $resultOwner = $adb->pquery($sqlOwner, array($userName));

            if ($adb->num_rows($resultOwner) > 0) {
                $ownerId = $adb->query_result($resultOwner, 0, 'ownerid');
                $sqlDeleteOwner = 'DELETE FROM vtiger_owner WHERE ownerid = ?';
                $adb->pquery($sqlDeleteOwner, array($ownerId));
            }

            // Check and delete InfraEmployee record
            $sqlInfraEmployee = 'SELECT infraemployeeid FROM vtiger_infraemployee WHERE infraemp_name = ?';
            $resultInfraEmployee = $adb->pquery($sqlInfraEmployee, array($userName));

            if ($adb->num_rows($resultInfraEmployee) > 0) {
                $infraEmployeeId = $adb->query_result($resultInfraEmployee, 0, 'infraemployeeid');
                $sqlDeleteInfraEmployee = 'DELETE FROM vtiger_infraemployee WHERE infraemployeeid = ?';
                $adb->pquery($sqlDeleteInfraEmployee, array($infraEmployeeId));
            }

            $sqlDeleteUser = 'DELETE FROM vtiger_users WHERE id = ?';
            $adb->pquery($sqlDeleteUser, array($userId));

            $adb->completeTransaction();

            session_destroy();  

            $response->setApiSucessMessage('Your account has been deleted successfully.');
            $response->setResult([
                "user_name" => $userName,
                "user_id" => $userId,
                "message" => "Your account has been deleted successfully."
            ]);
        } catch (Exception $e) {
            $adb->rollbackTransaction();
            $response->setError(1501, 'Error deleting account: ' . $e->getMessage());
        }

        return $response;
    }
}




