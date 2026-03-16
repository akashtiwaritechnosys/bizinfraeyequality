<?php
class Mobile_WS_FilterFlat extends Mobile_WS_Controller {

    // No login required
    function requireLogin() {
        return false; // Login is not required
    }

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();

        // Fetch the required dynamic parameters
        $moduleName = $request->get('module'); // Module name
        $societyId = $request->get('society_id'); // Society ID filter
        $blockId = $request->get('block_id'); // Block ID filter

        // Validate input parameters
        if (empty($moduleName)) {
            $response->setError('Invalid input parameters', 400); // Use appropriate error code
            return $response;
        }

        // Validate module existence
        if (!$this->isValidModule($moduleName)) {
            $response->setError('Invalid module name', 400); // Use appropriate error code
            return $response;
        }

        // Fetch filtered data dynamically for Plat module
        $filteredData = $this->getFilteredData($societyId, $blockId);

        if (!$filteredData) {
            $response->setError('No data found', 404); // Use appropriate error code
            return $response;
        }

        // Set the response data with filtered results
        $response->setApiSucessMessage('Successfully Fetched Data');
        $response->setResult([
            'filtered_data' => $filteredData
        ]);

        return $response;
    }

    private function getFilteredData($societyId, $blockId) {
        global $adb;

        // Correct table name for Plat module
        $tableName = 'vtiger_plat';  // Directly set for Plat module

        // Base query for Plat module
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

        // Execute the query
        $result = $adb->pquery($query, $params);

        if (!$result || $adb->num_rows($result) == 0) {
            return null;
        }

        // Prepare the grouped data
        $groupedData = [];
        while ($row = $adb->fetch_array($result)) {
            $recordIds = explode(',', $row['record_ids']);
            $records = $this->getFullDetailsByIds($tableName, $recordIds);

            $groupData = [
                "society_name" => $row['society_name'], // Society name
                "block_name" => $row['block_name'],     // Block name
                "count" => (string)$row['count'],       // Count of records
                "records" => $records,                  // Individual records without the count field
            ];

            $groupedData[] = $groupData;
        }

        return $groupedData;
    }

    private function getFullDetailsByIds($tableName, array $recordIds) {
        global $adb;

        $placeholders = implode(',', array_fill(0, count($recordIds), '?'));

        $query = "SELECT * FROM $tableName WHERE platid IN ($placeholders)";
        $result = $adb->pquery($query, $recordIds);

        $records = [];
        while ($row = $adb->fetch_array($result)) {
            // Remove numeric keys from the fetched row
            $filteredRow = [];
            foreach ($row as $key => $value) {
                if (!is_numeric($key)) {
                    $filteredRow[$key] = $value;
                }
            }
            $records[] = $filteredRow; // Only include associative keys
        }

        return $records;
    }

    // Validate module existence
    private function isValidModule($moduleName) {
        // Optionally check against a list of valid modules
        $validModules = ['Plat']; // Only 'Plat' module is valid here
        return in_array($moduleName, $validModules);
    }
}

?>
