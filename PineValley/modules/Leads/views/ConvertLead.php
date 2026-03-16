<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Leads_ConvertLead_View extends Vtiger_Index_View {

    public function requiresPermission(\Vtiger_Request $request) {
        $permissions = parent::requiresPermission($request);
        $permissions[] = array('module_parameter' => 'module', 'action' => 'DetailView', 'record_parameter' => 'record');
        $permissions[] = array('module_parameter' => 'module', 'action' => 'ConvertLead', 'record_parameter' => 'record');
        return $permissions;
    }

    function process(Vtiger_Request $request) {
        $currentUserPriviligeModel = Users_Privileges_Model::getCurrentUserPrivilegesModel();

        $viewer = $this->getViewer($request);
        $recordId = $request->get('record');
        $moduleName = $request->getModule();

        $recordModel = Vtiger_Record_Model::getInstanceById($recordId);
        $imageDetails = $recordModel->getImageDetails();
        if(count($imageDetails)) {
            $imageAttachmentId = $imageDetails[0]['id'];
            $viewer->assign('IMAGE_ATTACHMENT_ID', $imageAttachmentId);
        }
        $moduleModel = $recordModel->getModule();

        // Fetch Convert Lead Fields and filter to only include Accounts
        $convertLeadFields = $recordModel->getConvertLeadFields();
        if (isset($convertLeadFields['Accounts'])) {
            foreach ($convertLeadFields['Accounts'] as $key => $fieldModel) {
                $fieldName = $fieldModel->get('name');
                if (in_array($fieldName, ['saled_date', 'product_subcategory','product_category'])) {
                    unset($convertLeadFields['Accounts'][$key]);
                }
            }
        }
        if (isset($convertLeadFields['Contacts'])) {
            unset($convertLeadFields['Contacts']);
        }
        if (isset($convertLeadFields['Potentials'])) {
            unset($convertLeadFields['Potentials']);
        }

        $viewer->assign('MODULE', $moduleName);
        $viewer->assign('USER_MODEL', Users_Record_Model::getCurrentUserModel());
        $viewer->assign('CURRENT_USER_PRIVILEGE', $currentUserPriviligeModel);
        $viewer->assign('RECORD', $recordModel);
        $viewer->assign('CONVERT_LEAD_FIELDS', $convertLeadFields);

        // Assign "Assigned To" Field for Accounts
        $assignedToFieldModel = $moduleModel->getField('assigned_user_id');
        $assignedToFieldModel->set('fieldvalue', $recordModel->get('assigned_user_id'));
        $viewer->assign('ASSIGN_TO', $assignedToFieldModel);

        // Assign Account Field Model
        $potentialModuleModel = Vtiger_Module_Model::getInstance('Potentials');
        $accountField = Vtiger_Field_Model::getInstance('related_to', $potentialModuleModel);
        $viewer->assign('ACCOUNT_FIELD_MODEL', $accountField);

        // Remove Contact and Contact Account Field Assignments
        $viewer->assign('CONTACT_FIELD_MODEL', null);
        $viewer->assign('CONTACT_ACCOUNT_FIELD_MODEL', null);

        // Render View
        $viewer->view('ConvertLead.tpl', $moduleName);
    }
}
