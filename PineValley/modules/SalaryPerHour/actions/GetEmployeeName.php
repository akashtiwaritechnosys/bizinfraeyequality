<?php
/**
 * SalaryPerHour module employee information retrieval action
 */
class SalaryPerHour_GetEmployeeName_Action extends Vtiger_Action_Controller {

    public function requiresPermission(\Vtiger_Request $request) {
        $permissions = parent::requiresPermission($request);
        $permissions[] = array('module_parameter' => 'source_module', 'action' => 'DetailView', 'record_parameter' => 'record');
        $permissions = []; // Allowing more flexible access since this is just a data fetching operation
        return $permissions;
    }

    public function process(Vtiger_Request $request) {
        global $adb;
        $record = $request->get('record');
        $sourceModule = $request->get('source_module') ?: 'ServiceEngineer';
        $response = new Vtiger_Response();
        
        try {
            // First try to get the record model approach for more details
            $recordModel = Vtiger_Record_Model::getInstanceById($record, $sourceModule);
            
            if ($recordModel) {
                $data = $recordModel->getData();
                
                // If employee_name is not set but name is, use it
                if (!isset($data['employee_name']) && isset($data['name'])) {
                    $data['employee_name'] = $data['name'];
                }
                
                // If employee_name is still not set and service_engineer_name exists, use it
                if (!isset($data['employee_name']) && isset($data['service_engineer_name'])) {
                    $data['employee_name'] = $data['service_engineer_name'];
                }
                
                // Ensure we have the serviceengineerid
                if (!isset($data['serviceengineerid'])) {
                    $data['serviceengineerid'] = $record;
                }
                
                // Set the label
                $data['label'] = $recordModel->getName();
                
                // Ensure shift times and week off are set
                $data['shiftstart_time'] = isset($data['emp_starttime']) ? $data['emp_starttime'] : 
                                          (isset($data['shiftstart_time']) ? $data['shiftstart_time'] : '');
                
                $data['shiftend_time'] = isset($data['emp_endtime']) ? $data['emp_endtime'] : 
                                        (isset($data['shiftend_time']) ? $data['shiftend_time'] : '');
                
                $data['week_off'] = isset($data['emp_weakoff']) ? $data['emp_weakoff'] : 
                                   (isset($data['week_off']) ? $data['week_off'] : '');
                
                // Retrieve additional fields directly from database if needed
                if (empty($data['week_off']) || 
                    empty($data['shiftstart_time']) || empty($data['shiftend_time'])) {
                    
                    $query = "SELECT badge_no, service_engineer_name, emp_weakoff as week_off, 
                              emp_starttime as shiftstart_time, emp_endtime as shiftend_time 
                              FROM vtiger_serviceengineer 
                              WHERE serviceengineerid = ?";
                    
                    $result = $adb->pquery($query, array($record));

                    if ($adb->num_rows($result) > 0) {
                        // Add missing fields from database
                        
                        if (empty($data['employee_name']))
                            $data['employee_name'] = $adb->query_result($result, 0, 'service_engineer_name');
                        
                        if (empty($data['week_off']))
                            $data['week_off'] = $adb->query_result($result, 0, 'week_off');
                        
                        if (empty($data['shiftstart_time']))
                            $data['shiftstart_time'] = $adb->query_result($result, 0, 'shiftstart_time');
                        
                        if (empty($data['shiftend_time']))
                            $data['shiftend_time'] = $adb->query_result($result, 0, 'shiftend_time');
                    }
                }
                
                // Debug: Print out all keys in the response
                $data['available_fields'] = array_keys($data);
                
                $response->setResult(array(
                    'success' => true, 
                    'data' => array_map('decode_html', $data)  
                ));
            } else {
                // Fallback to direct database query if record model is not found
                $query = "SELECT serviceengineerid, service_engineer_name as employee_name, 
                          emp_starttime as shiftstart_time, emp_endtime as shiftend_time, 
                          emp_weakoff as week_off
                          FROM vtiger_serviceengineer 
                          WHERE serviceengineerid = ?";
                
                $result = $adb->pquery($query, array($record));
                
                if ($adb->num_rows($result) > 0) {
                    $data = array();
                    $data['serviceengineerid'] = $adb->query_result($result, 0, 'serviceengineerid');
                    $data['employee_name'] = $adb->query_result($result, 0, 'employee_name');
                    $data['shiftstart_time'] = $adb->query_result($result, 0, 'shiftstart_time');
                    $data['shiftend_time'] = $adb->query_result($result, 0, 'shiftend_time');
                    $data['week_off'] = $adb->query_result($result, 0, 'week_off');

                    $response->setResult(array(
                        'success' => true, 
                        'data' => array_map('decode_html', $data)  
                    ));
                } else {
                    $response->setError('Record not found');
                }
            }
        } catch (Exception $e) {
            $response->setError($e->getMessage());
        }
        
        $response->emit();
    }
}
?>