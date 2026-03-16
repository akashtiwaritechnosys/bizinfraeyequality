<?php

class Mobile_WS_RatingAndFeedback extends Mobile_WS_Controller {
    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();

        // Get module and recordId
        $module = $request->get('module');
        $recordId = $request->get('record');

        // Validate inputs
        if (empty($module)) {
            $response->setError(100, "Module is missing");
            return $response;
        }
        if (empty($recordId)) {
            $response->setError(100, "Record ID is missing");
            return $response;
        }
        if (strpos($recordId, 'x') === false) {
            $response->setError(100, "Invalid Record ID format");
            return $response;
        }

        // Extract Record ID
        $recordId = explode('x', $recordId)[1];

        // Validate record existence
        if (!isRecordExists($recordId)) {
            $response->setError(100, "Record does not exist");
            return $response;
        }

        // Get current user information
        global $current_user;
        $currentUserId = $current_user->id;

        // Fetch record model
        $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $module);

        if (!$recordModel) {
            $response->setError(100, "Unable to load record model");
            return $response;
        }

        // Check module-specific logic
        if ($module === 'HelpDesk') {
            $creatorId = $recordModel->get('smcreatorid');
            if ($currentUserId != $creatorId) {
                $response->setError(100, "You are not allowed to rate this ticket");
                return $response;
            }

            $rating = $request->get('rating');
            if (empty($rating)) {
                $response->setError(100, "Rating is required");
                return $response;
            }

            // Update the record
            $recordModel->set('mode', 'edit');
            $recordModel->set('tic_rating', $rating);
            $recordModel->save();

        } elseif ($module === 'DomesticHelp') {
            // Validate user role for DomesticHelp module
            $adb = PearDatabase::getInstance();
            $query = "SELECT vtiger_role.rolename
                      FROM vtiger_role
                      JOIN vtiger_user2role ON vtiger_user2role.roleid = vtiger_role.roleid
                      WHERE vtiger_user2role.userid = ?";
            $result = $adb->pquery($query, [$currentUserId]);

            if (!$result || $adb->num_rows($result) == 0) {
                $response->setError(100, "Unable to determine user role");
                return $response;
            }

            $role = $adb->query_result($result, 0, 'rolename');

            if ($role !== 'Owner' && $role !== 'Tenant') {
                $response->setError(100, "Only Owners or Tenants can rate");
                return $response;
            }

            $rating = $request->get('rating');
            if (empty($rating)) {
                $response->setError(100, "Rating is required");
                return $response;
            }

            // Update the record
            $recordModel->set('mode', 'edit');
            $recordModel->set('domhelp_rating', $rating);
            $recordModel->save();
        } else {
            $response->setError(100, "Unsupported module");
            return $response;
        }

        // Return success response
        $responseObject = ['message' => 'Rating updated successfully'];
        $response->setApiSucessMessage('Rating updated successfully');
        $response->setResult($responseObject);
        return $response;
    }
}

