<?php

class SalaryPerHour_CalculateSalary_Action extends Vtiger_Action_Controller {

    public function requiresPermission(Vtiger_Request $request) {
        $permissions = parent::requiresPermission($request);
        $permissions[] = array('module_parameter' => 'module', 'action' => 'EditView');
        return $permissions;
    }

    public function process(Vtiger_Request $request) {
        $response = new Vtiger_Response();

        try {
            $paymentType = $request->get('payment_type');
            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');
            $weekOff = $request->get('week_off');
            $engineerId = $request->get('serviceengineerid');

            // Get attendance data
            $attendanceData = $this->getAttendanceData($engineerId, $startDate, $endDate);

            // Calculate total working days (excluding week offs)
            $totalDays = $this->calculateWorkingDays($startDate, $endDate, $weekOff);

            // Calculate overtime hours
            $overtimeHours = $this->calculateOvertimeHours($attendanceData, $weekOff);

            $result = array();
            $result['overtime_hours'] = $overtimeHours;

            if ($paymentType === 'Monthly Wise') {
                $salaryMonthly = (float)$request->get('salary_monthly');
                $daysWork = (float)$request->get('no_of_days_work');

                $perDaySalary = $salaryMonthly / $this->getDaysInMonth($startDate);
                $salaryAmount = $perDaySalary * $daysWork;

                $halfDayEquivalentHours = 4;
                $overtimeAmount = 0;
                if ($overtimeHours >= $halfDayEquivalentHours) {
                    $overtimeDays = floor($overtimeHours / $halfDayEquivalentHours);
                    $overtimeAmount = $perDaySalary * 0.5 * $overtimeDays;
                }

                $result['salary_amount'] = number_format($salaryAmount, 2, '.', '');
                $result['overtime_amount'] = number_format($overtimeAmount, 2, '.', '');
                $result['total_amount'] = number_format($salaryAmount + $overtimeAmount, 2, '.', '');

            } elseif ($paymentType === 'Hourly Based') {
                $salaryPerHour = (float)$request->get('salary_per_hour');
                $hoursWork = (float)$request->get('hours_work');

                $salaryAmount = $salaryPerHour * $hoursWork;

                $overtimeAmount = 0;
                if ($overtimeHours > 1) {
                    $overtimeAmount = $salaryPerHour * ($overtimeHours - 1);
                }

                $result['salary_amount'] = number_format($salaryAmount, 2, '.', '');
                $result['overtime_amount'] = number_format($overtimeAmount, 2, '.', '');
                $result['total_amount'] = number_format($salaryAmount + $overtimeAmount, 2, '.', '');
            }

            $response->setResult($result);

        } catch (Exception $e) {
            $response->setError($e->getMessage());
        }

        $response->emit();
    }

    private function getAttendanceData($engineerId, $startDate, $endDate) {
        global $adb;

        $query = "SELECT date, atten_signintime, atten_signouttime 
                  FROM vtiger_attendance 
                  WHERE serviceengineerid = ? AND date BETWEEN ? AND ?";
        $result = $adb->pquery($query, array($engineerId, $startDate, $endDate));

        $attendanceData = array();
        if ($result && $adb->num_rows($result) > 0) {
            while ($row = $adb->fetch_array($result)) {
                $attendanceData[] = array(
                    'date' => $row['date'],
                    'check_in' => $row['atten_signintime'],
                    'check_out' => $row['atten_signouttime']
                );
            }
        }

        return $attendanceData;
    }

    private function calculateWorkingDays($startDate, $endDate, $weekOff) {
        $start = DateTime::createFromFormat('d/m/Y', $startDate);
        $end = DateTime::createFromFormat('d/m/Y', $endDate);
        
        // Check if conversion failed
        if (!$start || !$end) {
            throw new Exception("Invalid date format: Start or End date.");
        }
        $end->modify('+1 day'); // Include end date
        $interval = new DateInterval('P1D');
        $period = new DatePeriod($start, $interval, $end);

        $workingDays = 0;
        foreach ($period as $day) {
            $dayOfWeek = $day->format('l'); // Monday, Tuesday, etc.
            if (strcasecmp($dayOfWeek, $weekOff) !== 0) {
                $workingDays++;
            }
        }

        return $workingDays;
    }

    private function calculateOvertimeHours($attendanceData, $weekOff) {
        $overtimeHours = 0;

        foreach ($attendanceData as $record) {
            if (empty($record['check_in']) || empty($record['check_out'])) continue;

            $date = DateTime::createFromFormat('Y-m-d', $record['date']);
            $dayOfWeek = $date->format('l');

            $checkIn = new DateTime($record['check_in']);
            $checkOut = new DateTime($record['check_out']);
            $hours = ($checkOut->getTimestamp() - $checkIn->getTimestamp()) / 3600;

            if (strcasecmp($dayOfWeek, $weekOff) === 0) {
                $overtimeHours += $hours;
            } else {
                if ($hours > 8) {
                    $overtimeHours += ($hours - 8);
                }
            }
        }

        return round($overtimeHours, 2);
    }

    private function getDaysInMonth($date) {
        $dateObj = new DateTime($date);
        return (int)$dateObj->format('t');
    }
}
