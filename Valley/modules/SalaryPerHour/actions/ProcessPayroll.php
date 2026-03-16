<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class SalaryPerHour_ProcessPayroll_Action extends Vtiger_Action_Controller {
    
    function checkPermission(Vtiger_Request $request) {
        $moduleName = $request->getModule();
        $moduleModel = Vtiger_Module_Model::getInstance($moduleName);
        
        $currentUserPrivilegesModel = Users_Privileges_Model::getCurrentUserPrivilegesModel();
        if(!$currentUserPrivilegesModel->hasModulePermission($moduleName)) {
            throw new AppException(vtranslate('LBL_PERMISSION_DENIED'));
        }
    }
    
    public function process(Vtiger_Request $request) {
        global $adb;
        $response = new Vtiger_Response();
        
        try {
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');
            
            if(empty($startDate) || empty($endDate)) {
                throw new Exception(vtranslate('LBL_MISSING_DATE_RANGE'));
            }
            
            // Process payroll for the given date range
            require_once 'modules/SalaryPerHour/PayrollProcessor.php';
            $processor = new PayrollProcessor($startDate, $endDate);
            $result = $processor->processPayroll();
            
            if(!$result['success']) {
                throw new Exception($result['error']);
            }
            
            // Return success response with result data
            $response->setResult(array(
                'success' => true,
                'payroll_period' => $result['payroll_period'],
                'payroll_period_start' => $startDate,
                'payroll_period_end' => $endDate,
                'total_employees' => $result['total_employees'],
                'total_amount' => $result['total_amount'],
            ));
        } catch(Exception $e) {
            $response->setError($e->getMessage());
        }
        
        $response->emit();
    }
}