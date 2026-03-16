<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class SalaryPerHour_ListView_Model extends Vtiger_ListView_Model {

    public function getListViewLinks($linkParams) {
		include_once('vtlib/Vtiger/Module.php');
        $links = parent::getListViewLinks($linkParams);
        $currentUserModel = Users_Privileges_Model::getCurrentUserPrivilegesModel();
        $moduleModel = Vtiger_Module_Model::getInstance('SalaryPerHour');
        
       if($currentUserModel->hasModulePermission($moduleModel->getId(), 'EditView') && 
   $currentUserModel->hasModulePermission($moduleModel->getId(), 'ProcessPayroll')) {
            $linkModelList = [
                Vtiger_Link_Model::getInstanceFromValues([
                    'linktype' => 'LISTVIEWBASIC',
                    'linklabel' => 'LBL_PROCESS_PAYROLL',
                    'linkurl' => 'javascript:SalaryPerHour_List_Js.triggerProcessPayroll("index.php?module='.$this->getModule()->getName().'&view=ProcessPayroll","SalaryPerHour");',
                    'linkicon' => ''
                ])
            ];
            
            foreach($linkModelList as $linkModel) {
                $links['LISTVIEWBASIC'][] = $linkModel;
            }
        }

        
        return $links;
    }

    public function getListViewRecords($linkParams) {
		include_once('vtlib/Vtiger/Module.php');
        $links = parent::getListViewLinks($linkParams);
        $currentUserModel = Users_Privileges_Model::getCurrentUserPrivilegesModel();
        $moduleModel = Vtiger_Module_Model::getInstance('SalaryPerHour');
        
       if($currentUserModel->hasModulePermission($moduleModel->getId(), 'EditView') && 
   $currentUserModel->hasModulePermission($moduleModel->getId(), 'ProcessPayroll')) {
            $linkModelList = [
                Vtiger_Link_Model::getInstanceFromValues([
                    'linktype' => 'LISTVIEWBASIC',
                    'linklabel' => 'LBL_PROCESS_PAYROLL',
                    'linkurl' => 'javascript:SalaryPerHour_List_Js.processPayrollSubmit("index.php?module='.$this->getModule()->getName().'&view=ProcessPayrollAction","SalaryPerHour");',
                    'linkicon' => ''
                ])
            ];
            
            foreach($linkModelList as $linkModel) {
                $links['LISTVIEWBASIC'][] = $linkModel;
            }
        }

        
        return $links;
    }

	
}

?>