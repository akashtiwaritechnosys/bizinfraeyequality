<?php
/**
 * Payroll Results View
 * File: modules/SalaryPerHour/views/PayrollResults.php
 */
class SalaryPerHour_PayrollResults_View extends Vtiger_Index_View {
    
    function checkPermission(Vtiger_Request $request) {
        $moduleName = $request->getModule();
        $moduleModel = Vtiger_Module_Model::getInstance($moduleName);
        
        $currentUserPrivilegesModel = Users_Privileges_Model::getCurrentUserPrivilegesModel();
        if(!$currentUserPrivilegesModel->hasModulePermission($moduleName)) {
            throw new AppException(vtranslate('LBL_PERMISSION_DENIED'));
        }
    }
    
    function preProcess(Vtiger_Request $request, $display = true) {
        parent::preProcess($request, false);
        
        $viewer = $this->getViewer($request);
        $moduleName = $request->getModule();
        
        $viewer->assign('MODULE', $moduleName);
        $viewer->assign('MODULE_MODEL', Vtiger_Module_Model::getInstance($moduleName));
        $viewer->assign('CURRENT_USER_MODEL', Users_Record_Model::getCurrentUserModel());
        
        if ($display) {
            $this->preProcessDisplay($request);
        }
    }
    
    function preProcessTplName(Vtiger_Request $request) {
        return 'PayrollResultsPreProcess.tpl';
    }
    
    function process(Vtiger_Request $request) {
        $moduleName = $request->getModule();
        $viewer = $this->getViewer($request);
        
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        // Fetch payroll results
        $payrollResults = $this->getPayrollResults($startDate, $endDate);
        
        $viewer->assign('MODULE', $moduleName);
        $viewer->assign('START_DATE', $startDate);
        $viewer->assign('END_DATE', $endDate);
        $viewer->assign('PAYROLL_RESULTS', $payrollResults);
        
        $viewer->view('PayrollResults.tpl', $moduleName);
    }
    
    /**
     * Get payroll results
     * @param string $startDate Start date (Y-m-d)
     * @param string $endDate End date (Y-m-d)
     * @return array Payroll results
     */
    private function getPayrollResults($startDate, $endDate) {
        global $adb;
        
        $query = "SELECT 
                s.salaryperhourid, 
                s.salarypay_no,
                s.employee_name,
                s.payment_type,
                s.start_date,
                s.end_date,
                s.no_of_days_work,
                s.total_hours_work,
                s.overtime_hours,
                s.overtime_amount,
                s.salary_per_hour,
                s.salary_monthly,
                s.salary_amount,
                s.payment_status,
                s.payment_date,
                e.serviceengineerid,
                e.service_engineer_name,
                e.emp_starttime,
                e.emp_endtime,
                e.emp_weakoff
            FROM vtiger_salaryperhour s
            JOIN vtiger_serviceengineer e ON s.serviceengineerid = e.serviceengineerid
            WHERE s.start_date = ? AND s.end_date = ?
            AND s.payment_status = 'Processed'
            ORDER BY s.employee_name ASC";
            
        $result = $adb->pquery($query, [$startDate, $endDate]);
        $records = [];
        
        while ($row = $adb->fetch_array($result)) {
            $records[] = $row;
        }
        
        return $records;
    }
    
    function postProcess(Vtiger_Request $request) {
        $viewer = $this->getViewer($request);
        $moduleName = $request->getModule();
        
        $viewer->view('PayrollResultsPostProcess.tpl', $moduleName);
        parent::postProcess($request);
    }
}