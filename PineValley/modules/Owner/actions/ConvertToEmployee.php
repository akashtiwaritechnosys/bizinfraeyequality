<?php
class Owner_ConvertToEmployeeAction_Action extends Vtiger_Action_Controller {

    public function requiresPermission(\Vtiger_Request $request) {
        $permissions = parent::requiresPermission($request);
        $permissions[] = array('module_parameter' => 'module', 'action' => 'DetailView', 'record_parameter' => 'record');
        $permissions[] = array('module_parameter' => 'module', 'action' => 'ConvertToEmployee', 'record_parameter' => 'record');
        return $permissions;
    }

    public function checkPermission(Vtiger_Request $request) {
        $moduleName = $request->getModule();
        $recordId = $request->get('record');
        
        $currentUserPrivilegesModel = Users_Privileges_Model::getCurrentUserPrivilegesModel();
        if(!$currentUserPrivilegesModel->hasModulePermission($moduleName)) {
            throw new AppException(vtranslate('LBL_PERMISSION_DENIED'));
        }
        
        if(!Users_Privileges_Model::isPermitted($moduleName, 'ConvertToEmployee', $recordId)) {
            throw new AppException(vtranslate('LBL_PERMISSION_DENIED'));
        }
    }

    public function process(Vtiger_Request $request) {
        $recordId = $request->get('record');
        $selectedRole = $request->get('selected_role');
        $modules = $request->get('modules');
        
        // Parse modules if it's JSON string
        if(is_string($modules)) {
            $modules = json_decode($modules, true);
        }
        
        if(!is_array($modules)) {
            $modules = array();
        }
        
        $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $request->getModule());
        
        $response = new Vtiger_Response();
        
        try {
            // Validate inputs
            if(empty($selectedRole)) {
                throw new Exception('Please select a role');
            }
            
            if(empty($modules) || !in_array('ServiceEngineer', $modules)) {
                throw new Exception('ServiceEngineer module must be selected');
            }
            
            // Check if owner is already converted
            if($recordModel->isOwnerConverted()) {
                throw new Exception('Owner is already converted to employee');
            }
            
            // Check if owner is accepted
            if($recordModel->get('approval_status') !== 'Accepted') {
                throw new Exception('Owner must be approved before converting to employee');
            }
            
            // Create ServiceEngineer record
            $serviceEngineerId = $this->createServiceEngineer($request, $recordModel, $selectedRole);
            
            // Update existing user role
            $this->updateUserRole($recordModel, $selectedRole);
            
            // Update Owner record with new role
            $this->updateOwnerRole($recordModel, $selectedRole);
            
            $response->setResult(array(
                'success' => true,
                'message' => 'Owner successfully converted to employee',
                'serviceEngineerId' => $serviceEngineerId,
                'redirectUrl' => "index.php?view=Detail&module=ServiceEngineer&record=$serviceEngineerId"
            ));
            
        } catch (Exception $e) {
            error_log("Convert to Employee Error: " . $e->getMessage());
            $response->setError($e->getMessage());
        }
        
        $response->emit();
    }
    
    private function createServiceEngineer($request, $ownerRecordModel, $selectedRole) {
        $moduleName = 'ServiceEngineer';
        $recordModel = Vtiger_Record_Model::getCleanInstance($moduleName);
        
        // Get role name from role ID
        $db = PearDatabase::getInstance();
        $roleQuery = "SELECT rolename FROM vtiger_role WHERE roleid = ?";
        $roleResult = $db->pquery($roleQuery, array($selectedRole));
        $roleName = '';
        if($db->num_rows($roleResult) > 0) {
            $roleName = $db->query_result($roleResult, 0, 'rolename');
        }
        
        // Generate password
        $password = 'emp' . $ownerRecordModel->getId();
        
        // Set ServiceEngineer field values from request and owner data
        $fieldMappings = array(
            'service_engineer_name' => $ownerRecordModel->get('owntenant_name'),
            'email' => $ownerRecordModel->get('owntenant_email'),
            'phone' => $ownerRecordModel->get('owntenant_mobile'),
            'user_password' => $password,
            'confirm_password' => $password,
            'sub_service_manager_role' => $roleName,
            'approval_status' => 'Accepted',
            'emp_society' => $ownerRecordModel->get('society_name'),
            'emp_block' => $ownerRecordModel->get('select_block'),
            'date_of_joining' => date('Y-m-d'),
            'designaion' => $roleName
        );
        
        // Set field values from request or default mappings
        foreach($fieldMappings as $fieldName => $defaultValue) {
            $fieldValue = $request->get($fieldName);
            if(empty($fieldValue)) {
                $fieldValue = $defaultValue;
            }
            
            if(!empty($fieldValue)) {
                $recordModel->set($fieldName, $fieldValue);
            }
        }
        
        // Set additional fields from request
        $additionalFields = array('emp_salary', 'emp_paymenttype');
        foreach($additionalFields as $fieldName) {
            $fieldValue = $request->get($fieldName);
            if(!empty($fieldValue)) {
                $recordModel->set($fieldName, $fieldValue);
            }
        }
        
        $recordModel->save();
        return $recordModel->getId();
    }
    
    private function updateUserRole($ownerRecordModel, $selectedRole) {
        $badgeNo = $ownerRecordModel->get('badge_no');
        $email = $ownerRecordModel->get('owntenant_email');
        
        $db = PearDatabase::getInstance();
        
        // Try to find user by badge_no first, then by email
        if(!empty($badgeNo)) {
            $userQuery = "SELECT id FROM vtiger_users WHERE user_name = ? AND deleted = 0";
            $userResult = $db->pquery($userQuery, array($badgeNo));
        } else {
            $userQuery = "SELECT id FROM vtiger_users WHERE email1 = ? AND deleted = 0";
            $userResult = $db->pquery($userQuery, array($email));
        }
        
        if($db->num_rows($userResult) > 0) {
            $userId = $db->query_result($userResult, 0, 'id');
            
            // Update user role
            $updateQuery = "UPDATE vtiger_user2role SET roleid = ? WHERE userid = ?";
            $db->pquery($updateQuery, array($selectedRole, $userId));
            
            return $userId;
        } else {
            // Create new user if not exists
            return $this->createUser($ownerRecordModel, $selectedRole);
        }
    }
    
    private function createUser($ownerRecordModel, $selectedRole) {
        $userModel = Users_Record_Model::getCleanInstance('Users');
        
        $password = 'emp' . $ownerRecordModel->getId();
        $badgeNo = $ownerRecordModel->get('badge_no');
        $userName = !empty($badgeNo) ? $badgeNo : 'user_' . $ownerRecordModel->getId();
        
        $userModel->set('user_name', $userName);
        $userModel->set('first_name', $ownerRecordModel->get('owntenant_name'));
        $userModel->set('email1', $ownerRecordModel->get('owntenant_email'));
        $userModel->set('user_password', $password);
        $userModel->set('confirm_password', $password);
        $userModel->set('roleid', $selectedRole);
        $userModel->set('is_admin', 'off');
        $userModel->set('status', 'Active');
        
        $userModel->save();
        return $userModel->getId();
    }
    
    private function updateOwnerRole($ownerRecordModel, $selectedRole) {
        $db = PearDatabase::getInstance();
        $roleQuery = "SELECT rolename FROM vtiger_role WHERE roleid = ?";
        $roleResult = $db->pquery($roleQuery, array($selectedRole));
        $roleName = '';
        if($db->num_rows($roleResult) > 0) {
            $roleName = $db->query_result($roleResult, 0, 'rolename');
        }
        
        $ownerRecordModel->set('owntenant_role', $roleName);
        $ownerRecordModel->save();
    }

    public function validateRequest(Vtiger_Request $request) {
        $request->validateWriteAccess();
    }
}