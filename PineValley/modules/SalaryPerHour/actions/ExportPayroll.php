<?php

class SalaryPerHour_ExportPayroll_Action extends Vtiger_Action_Controller {
    
    function checkPermission(Vtiger_Request $request) {
        $moduleName = $request->getModule();
        $recordId = $request->get('record');
        
        $currentUserPrivilegesModel = Users_Privileges_Model::getCurrentUserPrivilegesModel();
        if(!$currentUserPrivilegesModel->hasModulePermission($moduleName)) {
            throw new AppException(vtranslate('LBL_PERMISSION_DENIED'));
        }
    }
    
    function process(Vtiger_Request $request) {
        $moduleName = $request->getModule();
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        // Get payroll data
        $payrollData = $this->getPayrollData($startDate, $endDate);
        
        // Generate Excel file
        $this->exportToExcel($payrollData, $startDate, $endDate);
    }
    
    /**
     * Get payroll data for export
     * @param string $startDate Start date (Y-m-d)
     * @param string $endDate End date (Y-m-d)
     * @return array Payroll data
     */
    private function getPayrollData($startDate, $endDate) {
        global $adb;
        
        $query = "SELECT 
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
                e.emp_starttime,
                e.emp_endtime,
                e.emp_weakoff,
                e.badge_no,
                e.designaion
            FROM vtiger_salaryperhour s
            JOIN vtiger_serviceengineer e ON s.serviceengineerid = e.serviceengineerid
            WHERE s.start_date = ? AND s.end_date = ?
            AND s.payment_status = 'Processed'
            ORDER BY s.employee_name ASC";
            
        $result = $adb->pquery($query, [$startDate, $endDate]);
        $records = [];
        
        while ($row = $adb->fetch_array($result)) {
            // Calculate regular pay
            $regularPay = $row['salary_amount'] - $row['overtime_amount'];
            
            $records[] = [
                'Payment No' => $row['salarypay_no'],
                'Employee Name' => $row['employee_name'],
                'Badge No' => $row['badge_no'],
                'Designation' => $row['designaion'],
                'Payment Type' => $row['payment_type'],
                'Shift Timing' => $row['emp_starttime'] . ' - ' . $row['emp_endtime'],
                'Week Off' => $row['emp_weakoff'],
                'Period Start' => $row['start_date'],
                'Period End' => $row['end_date'],
                'Days Worked' => $row['no_of_days_work'],
                'Hours Worked' => $row['total_hours_work'],
                'Overtime Hours' => $row['overtime_hours'],
                'Regular Pay' => number_format($regularPay, 2),
                'Overtime Pay' => number_format($row['overtime_amount'], 2),
                'Total Amount' => number_format($row['salary_amount'], 2)
            ];
        }
        
        return $records;
    }
    
    /**
     * Export payroll data to Excel
     * @param array $payrollData Payroll data
     * @param string $startDate Start date (Y-m-d)
     * @param string $endDate End date (Y-m-d)
     */
    private function exportToExcel($payrollData, $startDate, $endDate) {
        // Set headers for Excel download
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="Payroll_' . $startDate . '_to_' . $endDate . '.xls"');
        header('Cache-Control: max-age=0');
        
        // Create table header
        echo '<table border="1">';
        echo '<tr><th colspan="15">Payroll Report: ' . $startDate . ' to ' . $endDate . '</th></tr>';
        
        // Create column headers
        if (!empty($payrollData)) {
            echo '<tr>';
            foreach (array_keys($payrollData[0]) as $header) {
                echo '<th>' . $header . '</th>';
            }
            echo '</tr>';
            
            // Add data rows
            foreach ($payrollData as $row) {
                echo '<tr>';
                foreach ($row as $value) {
                    echo '<td>' . $value . '</td>';
                }
                echo '</tr>';
            }
            
            // Add summary row
            echo '<tr>';
            echo '<td colspan="12" align="right"><strong>Grand Total</strong></td>';
            
            // Calculate totals
            $totalRegularPay = 0;
            $totalOvertimePay = 0;
            $totalAmount = 0;
            
            foreach ($payrollData as $row) {
                $totalRegularPay += (float)str_replace(',', '', $row['Regular Pay']);
                $totalOvertimePay += (float)str_replace(',', '', $row['Overtime Pay']);
                $totalAmount += (float)str_replace(',', '', $row['Total Amount']);
            }
            
            echo '<td><strong>' . number_format($totalRegularPay, 2) . '</strong></td>';
            echo '<td><strong>' . number_format($totalOvertimePay, 2) . '</strong></td>';
            echo '<td><strong>' . number_format($totalAmount, 2) . '</strong></td>';
            echo '</tr>';
        } else {
            echo '<tr><td colspan="15">No records found</td></tr>';
        }
        
        echo '</table>';
        exit;
    }
}