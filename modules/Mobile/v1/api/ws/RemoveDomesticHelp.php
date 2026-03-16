<?php

class Mobile_WS_RemoveDomesticHelp extends Mobile_WS_Controller {
    
    function process(Mobile_API_Request $request) {
        global $current_user, $adb;
        
        $response = new Mobile_API_Response();
        $domesticHelpId = null;
        
        try {
            $current_user = $this->getActiveUser();

            if (!$current_user) {
                throw new Exception('User not authenticated', 401);
            }
            
            $domesticHelpId = $request->get('domestichelpid');
            if (empty($domesticHelpId)) {
                throw new Exception('Domestic help ID is required', 400);
            }
            
            // Verify if the logged-in user is an owner or tenant
            $userSql = "SELECT ownerid, related_society, related_block, related_flat, owntenant_role 
                       FROM vtiger_owner 
                       WHERE owntenant_email = ? 
                       AND owntenant_role IN ('Owner', 'Tenant') 
                       AND approval_status = 'Accepted'";
            
            $userResult = $adb->pquery($userSql, array($current_user->email1));
            
            if ($adb->num_rows($userResult) == 0) {
                throw new Exception('Only approved owners or tenants can remove domestic help', 403);
            }
            
            $userData = $adb->fetch_array($userResult);
            
            // Verify if the domestic help exists
            $helperSql = "SELECT dh.domestichelpid 
                         FROM vtiger_domestichelp dh 
                         INNER JOIN vtiger_crmentity ce ON ce.crmid = dh.domestichelpid 
                         WHERE dh.domestichelpid = ? 
                         AND ce.deleted = 0";
            
            $helperResult = $adb->pquery($helperSql, array($domesticHelpId));
            
            if ($adb->num_rows($helperResult) == 0) {
                throw new Exception('Domestic help record not found or already removed', 404);
            }
            
            // Check if the helper is associated with the current owner/tenant's flat
            $relationCheckSql = "SELECT id 
                                FROM vtiger_helper_flat_relation 
                                WHERE helper_id = ? 
                                AND owner_id = ? 
                                AND status = 1";
            
            $relationResult = $adb->pquery($relationCheckSql, array($domesticHelpId, $userData['ownerid']));
            
            if ($adb->num_rows($relationResult) == 0) {
                throw new Exception('This domestic help is not associated with your flat', 404);
            }
            
            // Start transaction to ensure both updates succeed or fail together
            $adb->startTransaction();
            
            try {
                // Update the add_to_flat status to 0 in the domestichelp table
                $updateSql = "UPDATE vtiger_domestichelp 
                             SET addtoflat = 0 
                             WHERE domestichelpid = ?";
                
                $adb->pquery($updateSql, array($domesticHelpId));
                
                // Update the relationship status to 0 in the helper_flat_relation table
                $updateRelationSql = "UPDATE vtiger_helper_flat_relation 
                                     SET status = 0 
                                     WHERE helper_id = ? 
                                     AND owner_id = ?";
                
                $adb->pquery($updateRelationSql, array($domesticHelpId, $userData['ownerid']));
                
                // Complete the transaction
                $adb->completeTransaction();
                
                // Prepare success response
                $result = array(
                    'success' => true,
                    'domestichelpid' => $domesticHelpId,
                    'message' => 'Domestic help removed successfully',
                    'removed_by' => $userData['owntenant_role']
                );
                
                $response->setResult($result);
                $response->setApiSucessMessage('Helper record removed from this owner flat Successfully');
                
            } catch (Exception $e) {
                $adb->rollbackTransaction();
                throw $e;
            }
            
        } catch (Exception $e) {
            $result = array(
                'success' => false,
                'domestichelpid' => $domesticHelpId ?? '',
                'error' => $e->getMessage()
            );
            
            $response->setError($e->getCode(), $e->getMessage());
            $response->setResult($result);
        }
        
        return $response;
    }
    
    function requireLogin() {
        return true;
    }
}