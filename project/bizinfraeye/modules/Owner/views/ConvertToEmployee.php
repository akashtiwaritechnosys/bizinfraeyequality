<?php
class Owner_ConvertToEmployee_View extends Vtiger_Index_View {

    public function requiresPermission(\Vtiger_Request $request) {
        $permissions = parent::requiresPermission($request);
        $permissions[] = array('module_parameter' => 'module', 'action' => 'DetailView', 'record_parameter' => 'record');
        $permissions[] = array('module_parameter' => 'module', 'action' => 'ConvertToEmployee', 'record_parameter' => 'record');
        return $permissions;
    }

    function checkPermission(Vtiger_Request $request) {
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

    function process(Vtiger_Request $request) {
        $currentUserPrivilegeModel = Users_Privileges_Model::getCurrentUserPrivilegesModel();

        $viewer = $this->getViewer($request);
        $recordId = $request->get('record');
        $moduleName = $request->getModule();

        $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
        $moduleModel = $recordModel->getModule();

        // Check if owner is already converted
        if($recordModel->isOwnerConverted()) {
            $viewer->assign('CONVERT_ERROR', 'Owner is already converted to employee');
            $viewer->view('ConvertToEmployeeError.tpl', $moduleName);
            return;
        }

        // Check approval status
        if($recordModel->get('approval_status') !== 'Accepted') {
            $viewer->assign('CONVERT_ERROR', 'Owner must be approved before converting to employee');
            $viewer->view('ConvertToEmployeeError.tpl', $moduleName);
            return;
        }

        // Fetch Convert to Employee Fields
        $convertToEmployeeFields = $recordModel->getConvertToEmployeeFields();
        
        // Debug: Check if fields are being fetched
        error_log("Convert fields: " . print_r($convertToEmployeeFields, true));

        // Get available roles
        $availableRoles = $recordModel->getAvailableRoles();
        
        // Debug: Check if roles are being fetched
        error_log("Available roles: " . print_r($availableRoles, true));

        $viewer->assign('MODULE', $moduleName);
        $viewer->assign('USER_MODEL', Users_Record_Model::getCurrentUserModel());
        $viewer->assign('CURRENT_USER_PRIVILEGE', $currentUserPrivilegeModel);
        $viewer->assign('RECORD', $recordModel);
        $viewer->assign('CONVERT_TO_EMPLOYEE_FIELDS', $convertToEmployeeFields);
        $viewer->assign('AVAILABLE_ROLES', $availableRoles);

        // Assign "Assigned To" Field
        $assignedToFieldModel = $moduleModel->getField('assigned_user_id');
        if($assignedToFieldModel) {
            $assignedToFieldModel->set('fieldvalue', $recordModel->get('assigned_user_id'));
            $viewer->assign('ASSIGN_TO', $assignedToFieldModel);
        }

        // Render View
        $viewer->view('ConvertToEmployee.tpl', $moduleName);
    }

    public function validateRequest(Vtiger_Request $request) {
        $request->validateReadAccess();
    }
}