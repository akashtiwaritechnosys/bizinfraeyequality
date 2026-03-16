<?php

class PayrollProcessor {
    private $db;
    private $startDate;
    private $endDate;
    private $payrollPeriod;
    private $payrollData = [];
    private $totalAmount = 0;
    private $current_user;
 
    public function __construct($startDate, $endDate) {
        global $adb, $current_user;
        $this->db = $adb;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->payrollPeriod = date('F Y', strtotime($startDate));
        $this->current_user = $current_user;
    }
    
    /**
     * Process payroll for all employees
     * @return array Payroll processing results
     */
    public function processPayroll() {
        try {
            // Get all active employees
            $employees = $this->getActiveEmployees();
            
            if (empty($employees)) {
                throw new Exception("No active employees found");
            }
            
            foreach ($employees as $employee) {
                $employeePayroll = $this->calculateEmployeePayroll($employee);
                // print_r($employeePayroll);die();
                $this->payrollData[] = $employeePayroll;
                $this->totalAmount += $employeePayroll['monthly_salary'];
                
                // Save calculated salary to salaryperhour module
                $this->saveSalaryRecord($employeePayroll);
            }
            
            // Create payroll history record
            $this->createPayrollHistory();
            
            return [
                'success' => true,
                'total_employees' => count($employees),
                'total_amount' => round($this->totalAmount, 2), // Round to 2 decimal places
                'payroll_period' => $this->payrollPeriod,
                'payroll_data' => $this->payrollData
            ];
        } catch (Exception $e) {
            // Return error response instead of throwing exception
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Get all active employees
     * @return array List of active employees
     */
    private function getActiveEmployees() {
        $query = "SELECT 
                    serviceengineerid, 
                    service_engineer_name,
                    emp_starttime,
                    emp_endtime,
                    emp_weakoff,
                    emp_salary,
                    emp_paymenttype
                FROM vtiger_serviceengineer ";
        
        $result = $this->db->pquery($query, []);
        $employees = [];
        
        while ($row = $this->db->fetch_array($result)) {
            $employees[] = $row;
        }
        
        return $employees;
    }
    
    //Calculate payroll for a single employee
    private function calculateEmployeePayroll($employee) {
        $engineerId = $employee['serviceengineerid'];
        $engineerName = $employee['service_engineer_name'];
        
        $paymentType = !empty($employee['emp_paymenttype']) ? $employee['emp_paymenttype'] : 'Monthly Wise';
        $monthlySalary = !empty($employee['emp_salary']) ? floatval($employee['emp_salary']) : 0;
        
        if ($monthlySalary <= 0) {
            return [
                'employee_id' => $engineerId,
                'employee_name' => $engineerName,
                'status' => 'Error',
                'message' => 'No salary defined for employee',
                'total_amount' => 0
            ];
        }
        
        // Get attendance records for the period
        $attendanceRecords = $this->getEmployeeAttendance($engineerId);
        
        // Calculate total days worked, total hours, and overtime
        $daysInMonth = $this->getDaysInMonth();
        $totalDaysWorked = 0;
        $totalHoursWorked = 0;
        $totalOvertimeHours = 0;
        $weekOffDays = $this->getWeekOffDays($employee['emp_weakoff']);
        
        foreach ($attendanceRecords as $record) {
            // Skip if no sign-in or sign-out
            if (empty($record['atten_signin']) || empty($record['atten_signoutdate'])) {
                continue;
            }
            
            $dayOfWeek = date('l', strtotime($record['atten_signin']));
            $isWeekOff = in_array($dayOfWeek, $weekOffDays);
            
            // Calculate hours worked
            $signInTime = strtotime($record['atten_signin'] . ' ' . $record['atten_signintime']);
            $signOutTime = strtotime($record['atten_signoutdate'] . ' ' . $record['atten_signouttime']);
            
            // Account for break time if available
            $breakTime = 0;
            if (!empty($record['atten_breakintime']) && !empty($record['atten_breakouttime'])) {
                $breakInTime = strtotime($record['atten_signin'] . ' ' . $record['atten_breakintime']);
                $breakOutTime = strtotime($record['atten_signin'] . ' ' . $record['atten_breakouttime']);
                $breakTime = ($breakOutTime - $breakInTime) / 3600; // Convert to hours
            }
            
            // Calculate total hours worked
            $hoursWorked = ($signOutTime - $signInTime) / 3600 - $breakTime; // Convert to hours
            
            // Standard shift hours for this employee
            $shiftHours = $this->calculateShiftHours($employee['emp_starttime'], $employee['emp_endtime']);
            
            // Handle overnight shifts that span two days
            if ($hoursWorked < 0 || $hoursWorked > 24) {
                // Adjustment for overnight shifts
                $hoursWorked = $this->calculateOvernightHours(
                    $record['atten_signin'], 
                    $record['atten_signintime'], 
                    $record['atten_signoutdate'], 
                    $record['atten_signouttime']
                );
            }
            
            // Calculate overtime
            $overtimeHours = $hoursWorked > $shiftHours ? $hoursWorked - $shiftHours : 0;
            
            // Special rule: first hour of overtime doesn't count for payment
            if ($overtimeHours > 0) {
                $overtimeHours = max(0, $overtimeHours - 1);
            }
            
            // Special rule: if overtime is 4+ hours, it counts as half day salary
            $halfDayCount = 0;
            if ($overtimeHours >= 4) {
                $halfDayCount = floor($overtimeHours / 4);
                $overtimeHours = $overtimeHours % 4;
            }
            
            // Track days worked (including half days for overtime)
            if (!$isWeekOff) {
                $totalDaysWorked += 1;
            }
            $totalDaysWorked += $halfDayCount * 0.5;
            
            // Track hours
            $totalHoursWorked += $hoursWorked;
            $totalOvertimeHours += $overtimeHours;
            
            // Add half-day equivalent hours for significant overtime
            $totalOvertimeHours += $halfDayCount * $shiftHours / 2;
        }
        
        // Calculate daily and hourly rates
        $dailyRate = $monthlySalary / $daysInMonth;
        $hourlyRate = $dailyRate / $shiftHours;
        
        // Calculate payment based on payment type
        $regularPay = 0;
        $overtimePay = 0;
        
        if ($paymentType == 'Monthly Wise') {
            // Monthly payment: Salary based on days worked
            $regularPay = $dailyRate * $totalDaysWorked;
            $overtimePay = $hourlyRate * $totalOvertimeHours;
        } else {
            // Hourly payment: Salary based on hours worked
            $regularPay = $hourlyRate * $totalHoursWorked;
            $overtimePay = $hourlyRate * $totalOvertimeHours;
        }
        
        $totalAmount = $regularPay + $overtimePay;
        
        // Round all money values to 2 decimal places
        return [
            'employee_id' => $engineerId,
            'employee_name' => $engineerName,
            'payment_type' => $paymentType,
            'monthly_salary' => round($monthlySalary, 2),
            'hourly_rate' => round($hourlyRate, 2),
            'daily_rate' => round($dailyRate, 2), 
            'days_in_month' => $daysInMonth,
            'days_worked' => round($totalDaysWorked, 2),
            'hours_worked' => round($totalHoursWorked, 2), 
            'overtime_hours' => round($totalOvertimeHours, 2),
            'regular_pay' => round($regularPay, 2),
            'overtime_pay' => round($overtimePay, 2),
            'total_amount' => round($totalAmount, 2),
            'status' => 'Calculated',
            'payroll_period' => $this->payrollPeriod,
            'shiftstart_time' => $employee['emp_starttime'],
            'shiftend_time' => $employee['emp_endtime'],
            'week_off' => $employee['emp_weakoff']
        ];
    }
    
    /**
     * Calculate shift hours between start and end time
     * @param string $startTime Start time (HH:MM format)
     * @param string $endTime End time (HH:MM format)
     * @return float Hours in the shift
     */
    private function calculateShiftHours($startTime, $endTime) {
        if (empty($startTime) || empty($endTime)) {
            return 8.0; // Default to 8 hours if no times are specified
        }
        
        $start = strtotime("2000-01-01 $startTime");
        $end = strtotime("2000-01-01 $endTime");
        
        // Handle overnight shifts
        if ($end <= $start) {
            $end = strtotime("2000-01-02 $endTime");
        }
        
        return ($end - $start) / 3600;
    }
    
    //Calculate hours worked for overnight shift
    private function calculateOvernightHours($signInDate, $signInTime, $signOutDate, $signOutTime) {
        $signIn = strtotime("$signInDate $signInTime");
        $signOut = strtotime("$signOutDate $signOutTime");
        
        // Ensure sign-out is after sign-in
        if ($signOut <= $signIn) {
            // This implies an overnight shift crossing midnight
            $dayDiff = (strtotime($signOutDate) - strtotime($signInDate)) / 86400;
            if ($dayDiff == 0) {
                // Same day in database but actually next day
                $signOut = strtotime("$signOutDate +1 day $signOutTime");
            }
        }
        
        return ($signOut - $signIn) / 3600;
    }
    
    private function getWeekOffDays($weekOff) {
        if (empty($weekOff)) {
            return ['Sunday'];
        }
        
        return explode(',', $weekOff);
    }
    
    private function getDaysInMonth() {
        return date('t', strtotime($this->startDate));
    }
    
    // Get employee attendance for the payroll period
    private function getEmployeeAttendance($engineerId) {
        $query = "SELECT 
                    attendanceid,
                    atten_signin,
                    atten_signintime,
                    atten_breakintime,
                    atten_breakouttime,
                    atten_signoutdate,
                    atten_signouttime,
                    atten_workedhour
                FROM vtiger_attendance
                WHERE serviceengineerid = ?
                AND atten_signin BETWEEN ? AND ?
                ORDER BY atten_signin ASC";
        
        $result = $this->db->pquery($query, [$engineerId, $this->startDate, $this->endDate]);
        $records = [];
        
        while ($row = $this->db->fetch_array($result)) {
            $records[] = $row;
        }
        
        return $records;
    }
    
    private function saveSalaryRecord($payrollData) {
        global $current_user;
        
        // Generate unique payment number
        $paymentNo = 'PAY-' . date('Ymd') . '-' . $payrollData['employee_id'];
        
        try {
            // Prepare record data
            $recordModel = Vtiger_Record_Model::getCleanInstance('SalaryPerHour');
            $recordModel->set('mode', '');
            $recordModel->set('salarypay_no', $paymentNo);
            $recordModel->set('employee_name', $payrollData['employee_name']);
            $recordModel->set('shiftstart_time', $payrollData['shiftstart_time']);
            $recordModel->set('shiftend_time', $payrollData['shiftend_time']);
            $recordModel->set('week_off', $payrollData['week_off']);
            $recordModel->set('payment_type', $payrollData['payment_type']);
            $recordModel->set('start_date', $this->startDate);
            $recordModel->set('end_date', $this->endDate);
            $recordModel->set('no_of_days_work', round($payrollData['days_worked'], 2));
            
            // Store values for both payment types (UI will show/hide based on payment_type)
            $recordModel->set('total_hours_work', round($payrollData['hours_worked'], 2));
            $recordModel->set('overtime_hours', round($payrollData['overtime_hours'], 2));
            $recordModel->set('overtime_amount', round($payrollData['overtime_pay'], 2));
            $recordModel->set('salary_per_hour', round($payrollData['hourly_rate'], 2));
            $recordModel->set('salary_per_day', round($payrollData['daily_rate'], 2));
            $recordModel->set('salary_monthly', round($payrollData['monthly_salary'], 2));
            $recordModel->set('serviceengineerid', $payrollData['employee_id']);
            $recordModel->set('salary_amount', round($payrollData['total_amount'], 2));
            $recordModel->set('assigned_user_id', $current_user->id);
            
            // Save the record
            $recordModel->save();
        } catch (Exception $e) {
            throw new Exception('Error saving salary record: ' . $e->getMessage());
        }
    }
    
    /**
     * Create payroll history record
     */
    private function createPayrollHistory(){
        try {
            $query = "INSERT INTO vtiger_payroll_history
                        (payroll_period_start, payroll_period_end, process_date, 
                         processed_by, total_employees, total_amount,status)
                      VALUES (?, ?, ?, ?, ?, ?,?)";
            
            global $current_user;
            $this->db->pquery($query, [
                $this->startDate,
                $this->endDate,
                date('Y-m-d H:i:s'),
                $current_user->id,
                count($this->payrollData),
                round($this->totalAmount, 2), // Round to 2 decimal places
                'Completed'
            ]);
        } catch (Exception $e) {
            // Log error but continue process
            error_log('Error creating payroll history: ' . $e->getMessage());
        }
    }
}