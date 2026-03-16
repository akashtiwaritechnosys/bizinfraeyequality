<?php
class Mobile_WS_FilterBlock extends Mobile_WS_Controller {

    // No login required
    function requireLogin() {
        return false; // Login is not required
    }

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();

        // Fetch the required dynamic parameters
        $moduleName = $request->get('module'); // Module name
        $filterField = $request->get('filter_field'); // Field to filter on
        $filterValue = $request->get('filter_value'); // Value to filter

        // Validate input parameters
        if (empty($moduleName) || empty($filterField)) {
            $response->setError('Invalid input parameters', 400); // Use appropriate error code
            return $response;
        }

        // Validate module existence
        if (!$this->isValidModule($moduleName)) {
            $response->setError('Invalid module name', 400); // Use appropriate error code
            return $response;
        }

        // Fetch filtered data dynamically
        $filteredData = $this->getFilteredData($moduleName, $filterField, $filterValue);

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

    private function getFilteredData($moduleName, $filterField, $filterValue) {
        global $adb;

        // Correct the table mapping for SocBlocks module
        $tableName = $this->getTableNameForModule($moduleName);

        if (!$tableName) {
            return null;
        }

        // Query now uses the correct table and field for filtering, joining vtiger_account to fetch accountname
        $query = "SELECT 
                    vtiger_account.accountname AS society_name, 
                    COUNT($tableName.{$moduleName}id) AS count,
                    GROUP_CONCAT($tableName.{$moduleName}id) AS record_ids
                  FROM $tableName
                  INNER JOIN vtiger_crmentity ON $tableName.{$moduleName}id = vtiger_crmentity.crmid
                  LEFT JOIN vtiger_account ON vtiger_account.accountid = $tableName.related_society
                  WHERE vtiger_crmentity.deleted = 0";

        $params = [];

        // Use the provided filter value (filter by related_society ID)
        if ($filterValue) {
            $query .= " AND $tableName.related_society = ?";
            $params[] = $filterValue;
        }

        $query .= " GROUP BY vtiger_account.accountname";

        $result = $adb->pquery($query, $params);

        if (!$result || $adb->num_rows($result) == 0) {
            return null;
        }

        $groupedData = [];
        while ($row = $adb->fetch_array($result)) {
            $recordIds = explode(',', $row['record_ids']);
            $records = $this->getFullDetailsByIds($tableName, $moduleName, $recordIds);

            $groupedData[] = [
                "society_name" => $row['society_name'], // Now it returns the society name
                "count" => (string)$row['count'], // Keep count at this level
                "records" => $records // Individual records without the count field
            ];
        }

        return $groupedData;
    }

    private function getFullDetailsByIds($tableName, $moduleName, array $recordIds) {
        global $adb;

        $placeholders = implode(',', array_fill(0, count($recordIds), '?'));

        $query = "SELECT * FROM $tableName WHERE {$moduleName}id IN ($placeholders)";
        $result = $adb->pquery($query, $recordIds);

        // Get the WebService ID prefix for this module
        $moduleWSIdPrefix = Mobile_WS_Utils::getEntityModuleWSId($moduleName);

        $records = [];
        while ($row = $adb->fetch_array($result)) {
            // Remove numeric keys from the fetched row
            $filteredRow = [];
            foreach ($row as $key => $value) {
                if (!is_numeric($key)) {
                    // Transform the ID field to the WebService ID format (modulewsid)
                    if ($key === strtolower($moduleName) . 'id') {
                        // Get the WebService ID format using the dynamic prefix
                        $filteredRow['id'] = $moduleWSIdPrefix . 'x' . $value;
                        // Keep the original ID field too
                        $filteredRow[$key] = $value;
                    } else {
                        $filteredRow[$key] = $value;
                    }
                }
            }
            $records[] = $filteredRow; // Only include associative keys
        }

        return $records;
    }

    // Correct table name for module SocBlocks
    private function getTableNameForModule($moduleName) {
        // Map module to table name, update with correct name
        $moduleTableMap = [
            'SocBlocks' => 'vtiger_socblocks',  // Corrected table name
            'Plat' => 'vtiger_plat',
        ];

        return $moduleTableMap[$moduleName] ?? null;
    }

    // Validate module existence
    private function isValidModule($moduleName) {
        // Optionally check against a list of valid modules
        $validModules = ['SocBlocks', 'Plat']; // Add other module names if required
        return in_array($moduleName, $validModules);
    }
}
?>