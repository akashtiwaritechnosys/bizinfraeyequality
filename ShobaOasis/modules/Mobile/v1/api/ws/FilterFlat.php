<?php
class Mobile_WS_FilterFlat extends Mobile_WS_Controller {

    function requireLogin() {
        return false; 
    }

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();

        $moduleName = $request->get('module'); 
        $societyId = $request->get('society_id'); 
        $blockId = $request->get('block_id'); 

        if (empty($moduleName)) {
            $response->setError('Invalid input parameters', 400); 
            return $response;
        }

        // Validate module existence
        if (!$this->isValidModule($moduleName)) {
            $response->setError('Invalid module name', 400); 
            return $response;
        }

        $filteredData = $this->getFilteredData($moduleName, $societyId, $blockId);

        if (!$filteredData) {
            $response->setError('No data found', 404); 
            return $response;
        }

        $response->setApiSucessMessage('Successfully Fetched Data');
        $response->setResult([
            'filtered_data' => $filteredData
        ]);

        return $response;
    }

    private function getFilteredData($moduleName, $societyId, $blockId) {
        global $adb;

        $tableName = 'vtiger_plat';  

        $query = "SELECT 
                    vtiger_account.accountname AS society_name, 
                    vtiger_socblocks.blockname AS block_name, 
                    COUNT(vtiger_plat.platid) AS count,
                    GROUP_CONCAT(vtiger_plat.platid) AS record_ids
                  FROM $tableName
                  INNER JOIN vtiger_crmentity ON vtiger_plat.platid = vtiger_crmentity.crmid
                  LEFT JOIN vtiger_account ON vtiger_account.accountid = vtiger_plat.related_society
                  LEFT JOIN vtiger_socblocks ON vtiger_socblocks.socblocksid = vtiger_plat.related_block
                  WHERE vtiger_crmentity.deleted = 0";

        $params = [];

        // Add filter conditions for society and block using IDs
        if ($societyId) {
            $query .= " AND vtiger_plat.related_society = ?";
            $params[] = $societyId;
        }

        if ($blockId) {
            $query .= " AND vtiger_plat.related_block = ?";
            $params[] = $blockId;
        }

        $query .= " GROUP BY vtiger_account.accountname, vtiger_socblocks.blockname";

        $result = $adb->pquery($query, $params);

        if (!$result || $adb->num_rows($result) == 0) {
            return null;
        }

        $groupedData = [];
        while ($row = $adb->fetch_array($result)) {
            $recordIds = explode(',', $row['record_ids']);
            $records = $this->getFullDetailsByIds($tableName, $moduleName, $recordIds);

            $groupData = [
                "society_name" => $row['society_name'], 
                "block_name" => $row['block_name'],    
                "count" => (string)$row['count'],       
                "records" => $records,                 
            ];

            $groupedData[] = $groupData;
        }

        return $groupedData;
    }

    private function getFullDetailsByIds($tableName, $moduleName, array $recordIds) {
        global $adb;

        $placeholders = implode(',', array_fill(0, count($recordIds), '?'));

        $idField = strtolower($moduleName) . 'id';
        $query = "SELECT * FROM $tableName WHERE $idField IN ($placeholders)";
        $result = $adb->pquery($query, $recordIds);
        
        $moduleWSIdPrefix = Mobile_WS_Utils::getEntityModuleWSId($moduleName);

        $records = [];
        while ($row = $adb->fetch_array($result)) {
            $filteredRow = [];
            foreach ($row as $key => $value) {
                if (!is_numeric($key)) {
                    if ($key === $idField) {
                    
                        $filteredRow['id'] = $moduleWSIdPrefix . 'x' . $value;
                        $filteredRow[$key] = $value;
                    } else {
                        $filteredRow[$key] = $value;
                    }
                }
            }
            $records[] = $filteredRow; 
        }

        return $records;
    }

    private function isValidModule($moduleName) {
        $validModules = ['Plat']; 
        return in_array($moduleName, $validModules);
    }
}
?>