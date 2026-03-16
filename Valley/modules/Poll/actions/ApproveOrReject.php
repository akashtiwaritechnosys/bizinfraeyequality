<?php
class Poll_ApproveOrReject_Action extends Vtiger_IndexAjax_View {

    public function requiresPermission(Vtiger_Request $request) {
        $permissions = parent::requiresPermission($request);
        $permissions[] = array('module_parameter' => 'source_module', 'action' => 'DetailView', 'record_parameter' => 'record');
        return $permissions;
    }

    public function process(Vtiger_Request $request) {
        global $adb;
        $record = $request->get('record');
        $sourceModule = $request->get('source_module');
        $userId = Users_Record_Model::getCurrentUserModel()->getId(); // Get current user ID
        $response = new Vtiger_Response();

        // Check if the user has already liked this poll
        $checkQuery = "SELECT id FROM vtiger_poll_likes WHERE poll_id = ? AND user_id = ?";
        $checkResult = $adb->pquery($checkQuery, array($record, $userId));

        if ($adb->num_rows($checkResult) > 0) {
            $response->setResult(array('success' => false, 'message' => 'You have already liked this poll.'));
        } else {
            // Insert like record
            $insertQuery = "INSERT INTO vtiger_poll_likes (poll_id, user_id) VALUES (?, ?)";
            $insertResult = $adb->pquery($insertQuery, array($record, $userId));

            if ($insertResult) {
                // Update like count in poll module
                $updateQuery = "UPDATE vtiger_poll SET like_count = like_count + 1 WHERE pollid = ?";
                $updateResult = $adb->pquery($updateQuery, array($record));

                if ($updateResult) {
                    $response->setResult(array('success' => true, 'message' => 'Liked successfully!'));
                } else {
                    $error = $adb->database->ErrorMsg();
                    error_log("Failed to update like count for poll ID $record: $error");
                    $response->setResult(array('success' => false, 'message' => 'Failed to update like count.'));
                }
            } else {
                $error = $adb->database->ErrorMsg();
                error_log("Failed to insert like record for poll ID $record and user ID $userId: $error");
                $response->setResult(array('success' => false, 'message' => 'Failed to record like.'));
            }
        }
        $response->emit();
    }
}

