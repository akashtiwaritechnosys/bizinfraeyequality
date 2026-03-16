<?php
class Owner_SaveConvertToEmployee_View extends Vtiger_View_Controller {

    public function requiresPermission(\Vtiger_Request $request) {
        $permissions = parent::requiresPermission($request);
        $permissions[] = array('module_parameter' => 'module', 'action' => 'DetailView', 'record_parameter' => 'record');
        $permissions[] = array('module_parameter' => 'module', 'action' => 'ConvertToEmployee', 'record_parameter' => 'record');
        return $permissions;
    }

    public function process(Vtiger_Request $request) {
        $recordId = $request->get('record');
        $selectedRole = $request->get('selected_role');
        $assignId = $request->get('assigned_user_id');
        $currentUser = Users_Record_Model::getCurrentUserModel();
        
        $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $request->getModule());
        
        // Check if owner is already converted
        if($recordModel->isOwnerConverted()) {
            $this->showError($request, new Exception('Owner is already converted to employee'));
            return;
        }
        
        // Check if owner is accepted
        if($recordModel->get('approval_status') !== 'Accepted') {
            $this->showError($request, new Exception('Owner must be approved before converting to employee'));
            return;
        }
        
        try {
            // Create ServiceEngineer record
            $serviceEngineerId = $this->createServiceEngineer($request, $recordModel, $selectedRole);
            
            // Update existing user role instead of creating new user
            $this->updateUserRole($recordModel, $selectedRole);
            
            // Update Owner record with new role
            $this->updateOwnerRole($recordModel, $selectedRole);
            
            // Redirect to ServiceEngineer detail view
            header("Location: index.php?view=Detail&module=ServiceEngineer&record=$serviceEngineerId");
            
        } catch (Exception $e) {
            $this->showError($request, $e);
            return;
        }
    }
    
    private function createServiceEngineer($request, $ownerRecordModel, $selectedRole) {
        $moduleName = 'ServiceEngineer';
        $recordModel = Vtiger_Record_Model::getCleanInstance($moduleName);
        
        // Get role name from role ID
        $db = PearDatabase::getInstance();
        $roleQuery = "SELECT rolename FROM vtiger_role WHERE roleid = ?";
        $roleResult = $db->pquery($roleQuery, array($selectedRole));
        $roleName = $db->query_result($roleResult, 0, 'rolename');
        
        // Generate password
        $password = 'emp' . $ownerRecordModel->getId();
        
        // Set ServiceEngineer field values from request and owner data
        $convertFields = $ownerRecordModel->getConvertToEmployeeFields();
        
        foreach($convertFields['ServiceEngineer'] as $fieldModel) {
            $fieldName = $fieldModel->getName();
            $fieldValue = $request->get($fieldName);
            
            // Use default values if not provided
            if(empty($fieldValue)) {
                if($fieldName == 'service_engineer_name') {
                    $fieldValue = $ownerRecordModel->get('owntenant_name');
                } elseif($fieldName == 'email') {
                    $fieldValue = $ownerRecordModel->get('owntenant_email');
                } elseif($fieldName == 'phone') {
                    $fieldValue = $ownerRecordModel->get('owntenant_mobile');
                } elseif($fieldName == 'user_password') {
                    $fieldValue = $password;
                } elseif($fieldName == 'confirm_password') {
                    $fieldValue = $password;
                } elseif($fieldName == 'sub_service_manager_role') {
                    $fieldValue = $roleName;
                } elseif($fieldName == 'approval_status') {
                    $fieldValue = 'Accepted';
                } elseif($fieldName == 'emp_society') {
                    $fieldValue = $ownerRecordModel->get('society_name');
                } elseif($fieldName == 'emp_block') {
                    $fieldValue = $ownerRecordModel->get('select_block');
                } elseif($fieldName == 'date_of_joining') {
                    $fieldValue = date('Y-m-d');
                } elseif($fieldName == 'designaion') {
                    $fieldValue = $roleName;
                }
            }
            
            if(!empty($fieldValue)) {
                $recordModel->set($fieldName, $fieldValue);
            }
        }
        
        $recordModel->save();
        return $recordModel->getId();
    }
    
    private function updateUserRole($ownerRecordModel, $selectedRole) {
        // Get existing user by badge_no or email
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
            throw new Exception('Associated user not found for this owner');
        }
    }
    
    private function updateOwnerRole($ownerRecordModel, $selectedRole) {
        // Get role name from role ID
        $db = PearDatabase::getInstance();
        $roleQuery = "SELECT rolename FROM vtiger_role WHERE roleid = ?";
        $roleResult = $db->pquery($roleQuery, array($selectedRole));
        $roleName = $db->query_result($roleResult, 0, 'rolename');
        
        // Update owner record
        $ownerRecordModel->set('owntenant_role', $roleName);
        $ownerRecordModel->save();
    }

    public function showError($request, $exception = false) {
        $viewer = $this->getViewer($request);
        $moduleName = $request->getModule();

        if ($exception) {
            $viewer->assign('EXCEPTION', $exception->getMessage());
        }

        $viewer->assign('MODULE', $moduleName);
        $viewer->view('ConvertToEmployeeError.tpl', $moduleName);
    }

    public function validateRequest(Vtiger_Request $request) {
        $request->validateWriteAccess();
    }
}