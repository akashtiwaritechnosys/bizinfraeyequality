<?php

class Mobile_WS_GetMobileNumber extends Mobile_WS_Controller {
    
    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();

        try {
            $module = $request->get('module');
            
            if (empty($module)) {
                return $this->sendError($response, 'Module  is required');
            }

            if ($module !== 'Resident') {
                return $this->sendError($response, 'Invalid module specified');
            }

            $selectedBlock = $request->get('select_block');
            if (empty($selectedBlock)) {
                return $this->sendError($response, 'Block selection is required');
            }

            $records = $this->getResidentRecords($selectedBlock);

            $response->setResult(array(
                'records' => $records,
                'total_records' => count($records),
                'selected_block' => $selectedBlock
            ));
            $response->setApiSucessMessage('Successfully fetched resident data');
            
        } catch (Exception $e) {
            return $this->sendError($response, 'An error occurred: ' . $e->getMessage());
        }

        return $response;
    }

    private function getResidentRecords($selectedBlock) {
        global $adb;
        
        $records = array();
    
        $query = "SELECT r.*, c.deleted 
                 FROM vtiger_resident r 
                 INNER JOIN vtiger_crmentity c ON c.crmid = r.residentid 
                 WHERE r.society LIKE ? AND c.deleted = 0
                 ORDER BY r.resident_name ASC";
        
        $result = $adb->pquery($query, array($selectedBlock . '-%'));
        
        if (!$result) {
            throw new Exception("Database query failed");
        }

        while ($row = $adb->fetch_array($result)) {
            $records[] = $this->formatResidentRecord($row);
        }

        return $records;
    }

    private function formatResidentRecord($row) {
        return array(
            'id' => $row['residentid'],
            'resident_name' => htmlspecialchars($row['resident_name']),
            'mobile' => $row['mobile'],
            'society' => htmlspecialchars($row['society']),
            'select_block' => htmlspecialchars($row['select_block']),
            'type_resident' => htmlspecialchars($row['type_resident']),
            'call_link' => !empty($row['mobile']) ? 'tel:' . $row['mobile'] : null,
            'created_time' => $row['createdtime'] ?? null,
            'modified_time' => $row['modifiedtime'] ?? null
        );
    }

    private function sendError($response, $message, $code = 1501) {
        $response->setError($code, $message);
        return $response;
    }

}