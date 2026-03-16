<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
include_once 'include/Webservices/Delete.php';

class Mobile_WS_CancelRecords extends Mobile_WS_Controller {
    function process(Mobile_API_Request $request) {
        global $current_user;
        $current_user = $this->getActiveUser();
        $records = $request->get('records');
        
        if (empty($records)) {
            $records = array($request->get('record'));
        } else {
            $records = Zend_Json::decode($records);
        }
        
        // Initialize canceled array with the new structure
        $canceled = array(
            'result' => false,
            'recordid' => ''
        );

        // Since we're expecting a single record response, we'll take the first record
        $record = reset($records);
        try {
            $recordModel = Vtiger_Record_Model::getInstanceById($record);

            // Check if the record exists
            if ($recordModel) {
                // Update the 'wt_statusinfo' field in the 'vtiger_watertank' table
                $db = PearDatabase::getInstance();
                $query = "UPDATE vtiger_watertank SET wt_statusinfo = ? WHERE watertankid = ?";
                $params = array('Canceled', $record); // 'Canceled' is the new status, and $record is the ID

                // Execute the query to update the record status
                $db->pquery($query, $params);

                // Mark result as successful
                $canceled['result'] = true;
            }
        } catch(Exception $e) {
            $canceled['result'] = false;
        }
        
        $canceled['recordid'] = $record;
        $response = new Mobile_API_Response();
        $response->setResult(array('canceled' => $canceled)); // Updated to use 'canceled'
        $response->setApiSucessMessage('Record Canceled Successfully'); // Updated message
        return $response;
    }
}
