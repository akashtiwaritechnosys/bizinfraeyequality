<?php
include_once 'include/Webservices/Retrieve.php';

class Mobile_WS_AddToFlat extends Mobile_WS_Controller {

    public function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        global $adb, $current_user;

        try {
            // Get helper record ID from request
            $helperId = $request->get('helper_id');
            if (!$helperId) {
                throw new Exception('Helper ID is required');
            }

            // Step 1: Fetch the username of the logged-in user
            $userName = $current_user->user_name;

            // Step 2: Fetch related block and society from vtiger_owner using badge_no
            $ownerQuery = "SELECT related_block, related_flat, ownerid 
                          FROM vtiger_owner 
                          WHERE badge_no = ?";
            $ownerResult = $adb->pquery($ownerQuery, [$userName]);
            if (!$ownerResult || $adb->num_rows($ownerResult) === 0) {
                throw new Exception('Owner details not found');
            }
            $blockId = $adb->query_result($ownerResult, 0, 'related_block');
            $societyId = $adb->query_result($ownerResult, 0, 'related_flat');
            $ownerId = $adb->query_result($ownerResult, 0, 'ownerid');

            // Step 3: Verify helper record exists
            $helperQuery = "SELECT domestichelpid 
                           FROM vtiger_domestichelp 
                           WHERE domestichelpid = ?";
            $helperResult = $adb->pquery($helperQuery, [$helperId]);
            if (!$helperResult || $adb->num_rows($helperResult) === 0) {
                throw new Exception('Helper record not found');
            }

            // Step 4: Fetch block name from vtiger_socblocks
            $blockQuery = "SELECT blockname FROM vtiger_socblocks WHERE socblocksid = ?";
            $blockResult = $adb->pquery($blockQuery, [$blockId]);
            $blockName = ($blockResult && $adb->num_rows($blockResult) > 0) 
                         ? $adb->query_result($blockResult, 0, 'blockname') 
                         : 'Unknown Block';

            // Step 5: Fetch society name from vtiger_plat
            $societyQuery = "SELECT platname FROM vtiger_plat WHERE platid = ?";
            $societyResult = $adb->pquery($societyQuery, [$societyId]);
            $societyName = ($societyResult && $adb->num_rows($societyResult) > 0) 
                           ? $adb->query_result($societyResult, 0, 'platname') 
                           : 'Unknown Society';

            // Step 6: Check if relationship already exists
            $checkRelationQuery = "SELECT id FROM vtiger_helper_flat_relation 
                                 WHERE helper_id = ? AND owner_id = ? AND status = 1";
            $checkResult = $adb->pquery($checkRelationQuery, [$helperId, $ownerId]);
            
            if ($checkResult && $adb->num_rows($checkResult) > 0) {
                throw new Exception('Helper is already added to your flat');
            }

            // Step 7: Insert new helper-flat relationship
            $insertQuery = "INSERT INTO vtiger_helper_flat_relation 
                          (helper_id, block_number,flat_number, owner_id) 
                          VALUES (?, ?, ?, ?)";
            $insertResult = $adb->pquery($insertQuery, [
                $helperId,
                $blockName,
                $societyName, 
                $ownerId
            ]);

            if (!$insertResult) {
                throw new Exception('Failed to add helper to flat');
            }

            // Step 8: Update the main helper record's addtoflat status
            $updateQuery = "UPDATE vtiger_domestichelp 
                          SET addtoflat = '1' 
                          WHERE domestichelpid = ?";
            $adb->pquery($updateQuery, [$helperId]);

            // Step 9: Prepare success response
            $response->setResult([
                'statuscode' => 0,
                'statusMessage' => 'Helper successfully added to flat',
                'helper_id' => $helperId,
                'block_name' => $blockName,
                'society_name' => $societyName,
            ]);
            return $response;

        } catch (Exception $e) {
            error_log("AddToFlat Error: " . $e->getMessage());

            $errorResponse = new Mobile_API_Response();
            $errorResponse->setResult([
                'statuscode' => 1,
                'statusMessage' => $e->getMessage()
            ]);
            return $errorResponse;
        }
    }
}
?>