<?php
vimport('~~/include/Webservices/ConvertLead.php');

class Leads_SaveConvertLead_View extends Vtiger_View_Controller {

    public function requiresPermission(\Vtiger_Request $request) {
        $permissions = parent::requiresPermission($request);
        $permissions[] = array('module_parameter' => 'module', 'action' => 'DetailView', 'record_parameter' => 'record');
        $permissions[] = array('module_parameter' => 'module', 'action' => 'ConvertLead', 'record_parameter' => 'record');
        return $permissions;
    }

    public function process(Vtiger_Request $request) {
        $recordId = $request->get('record');
        $modules = $request->get('modules');
        $assignId = $request->get('assigned_user_id');
        $currentUser = Users_Record_Model::getCurrentUserModel();
        
        $entityValues = array();
        $entityValues['transferRelatedRecordsTo'] = $request->get('transferModule');
        $entityValues['assignedTo'] = vtws_getWebserviceEntityId(vtws_getOwnerType($assignId), $assignId);
        $entityValues['leadId'] = vtws_getWebserviceEntityId($request->getModule(), $recordId);
        
        $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $request->getModule());
        $convertLeadFields = $recordModel->getConvertLeadFields();
    
        // Fetch required Lead information
        $leadEmail = $recordModel->get('email'); // Assuming 'email' is the correct field
        $leadname = $recordModel->get('firstname');
        $phone = $recordModel->get('phone');
    
        // // Create Super Admin if required
        // if (!empty($leadEmail)) {
        //     $this->createSuperAdmin($leadEmail, $recordId, $leadname, $phone);
        // }
    
        // Restrict to Accounts only
        $availableModules = array('Accounts'); // Only include Accounts
    
        foreach ($availableModules as $module) {
            if (vtlib_isModuleActive($module) && in_array($module, $modules)) {
                $entityValues['entities'][$module]['create'] = true;
                $entityValues['entities'][$module]['name'] = $module;
                $entityValues['entities'][$module]['source'] = 'CRM';
    
                foreach ($convertLeadFields[$module] as $fieldModel) {
                    $fieldName = $fieldModel->getName();
                    $fieldValue = $request->get($fieldName);
    
                    // Handle field value conversions
                    if ($fieldModel->getFieldDataType() === 'currency') {
                        if ($fieldModel->get('uitype') == 72) {
                            $fieldValue = Vtiger_Currency_UIType::convertToDBFormat($fieldValue, null, true);
                        } else {
                            $fieldValue = Vtiger_Currency_UIType::convertToDBFormat($fieldValue);
                        }
                    } elseif ($fieldModel->getFieldDataType() === 'date') {
                        $fieldValue = DateTimeField::convertToDBFormat($fieldValue);
                    } elseif ($fieldModel->getFieldDataType() === 'reference' && $fieldValue) {
                        if ($fieldModel->get('uitype') == 77) {
                            $fieldValue = vtws_getWebserviceEntityId(vtws_getOwnerType($fieldValue), $fieldValue);
                        } else {
                            $ids = vtws_getIdComponents($fieldValue);
                            if (count($ids) === 1) {
                                $fieldValue = vtws_getWebserviceEntityId(getSalesEntityType($fieldValue), $fieldValue);
                            }
                        }
                    }
                    $entityValues['entities'][$module][$fieldName] = $fieldValue;
                }
            }
        }
    
        try {
            $result = vtws_convertlead($entityValues, $currentUser);
        } catch (Exception $e) {
            $this->showError($request, $e);
            exit;
        }
    
        if (!empty($result['Accounts'])) {
            $accountIdComponents = vtws_getIdComponents($result['Accounts']);
            $accountId = $accountIdComponents[1];
            exec('sh autocreate.sh');
            header("Location: index.php?view=Detail&module=Accounts&record=$accountId");
        } else {
            $this->showError($request);
            exit;
        }
    }
    

    // public function createSuperAdmin($email, $recordId, $leadname, $phone) {
    
    //     $moduleName = 'ServiceEngineer';
    //     $recordModel = Vtiger_Record_Model::getCleanInstance($moduleName);
    
    //     // Super Admin details
    //     // $username = preg_replace('/\s+/', '', $email);
    //     $password = 'bizsuper' . $recordId; // Generate password with prefix
    //     $role = 'Super Admin';
    //     $approvalStatus = 'Accepted';
    
    //     // Set ServiceEngineer field values
    //     // $recordModel->set('username', $username);
    //     $recordModel->set('service_engineer_name', $leadname);
    //     // print_r($leadname); 
    //     // die();
    //     $recordModel->set('phone', $phone);
    //     $recordModel->set('email', $email);
    //     $recordModel->set('user_password', $password);
    //     $recordModel->set('confirm_password', $password);
    //     $recordModel->set('approval_status', $approvalStatus);
    //     $recordModel->set('sub_service_manager_role', $role);
    
    //     try {
    //         $recordModel->save();
    //             // Fetch the saved record to get badge_no
    //         $savedRecordId = $recordModel->getId(); // Get the ID of the saved record
    //         $savedRecordModel = Vtiger_Record_Model::getInstanceById($savedRecordId, $moduleName);
    //     //    echo "<pre>"; print_r($savedRecordModel); exit; die();

    //         $badgeNo = $savedRecordModel->get('badge_no');
            
    //     } catch (Exception $e) {
    //         echo 'Error creating Super Admin in ServiceEngineer: ' . $e->getMessage();
    //     }
    
    //     // Add corresponding user in Users module
    //     $userModel = Vtiger_Record_Model::getCleanInstance('Users');
    
    //     // Set Users field values
    //     $userModel->set('user_name', $badgeNo);
    //     $userModel->set('first_name', $leadname);
    //     $userModel->set('last_name', ''); // If you have a separate last name field, set it
    //     $userModel->set('phone_mobile', $phone);
    //     $userModel->set('email1', $email);
    //     $userModel->set('user_password', $password);
    //     $userModel->set('confirm_password', $password);
    //     $userModel->set('roleid', 'H353'); // Replace 'H2' with the appropriate role ID
    //     $userModel->set('status', 'Active');
    
    //     try {
    //         $userModel->save();
    //     } catch (Exception $e) {
    //         echo 'Error creating Super Admin in Users: ' . $e->getMessage();
    //     }
    // }
    

    public function showError($request, $exception = false) {
        $viewer = $this->getViewer($request);
        $moduleName = $request->getModule();
        $isDuplicatesFailure = false;

        if ($exception) {
            $viewer->assign('EXCEPTION', $exception->getMessage());
            if ($exception instanceof DuplicateException) {
                $isDuplicatesFailure = true;
                $viewer->assign('EXCEPTION', $exception->getDuplicationMessage());
            }
        }

        $viewer->assign('IS_DUPLICATES_FAILURE', $isDuplicatesFailure);
        $viewer->assign('MODULE', $moduleName);
        $viewer->view('ConvertLeadError.tpl', $moduleName);
    }

    public function validateRequest(Vtiger_Request $request) {
        $request->validateWriteAccess();
    }
}
