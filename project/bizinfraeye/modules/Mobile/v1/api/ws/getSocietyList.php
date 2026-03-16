<?php
class Mobile_WS_getSocietyList extends Mobile_WS_Controller {

    // No login required
    function requireLogin() {
        return false; // Login is not required
    }

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();

        // Fetch the required dynamic parameters
        $moduleName = $request->get('module'); // Module name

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

        // Fetch filtered data dynamically for Accounts module
        $filteredData = $this->getAccountsData();

        if (!$filteredData) {
            $response->setError('No data found', 404); // Use appropriate error code
            return $response;
        }

        // Set the response data with filtered results
        $response->setResult([
            'accounts_data' => $filteredData
        ]);

        return $response;
    }

    private function getAccountsData() {
        global $adb;

        // Correct table name for the Accounts module
        $tableName = 'vtiger_account';
        $crmentityTable = 'vtiger_crmentity';

        // Base query for Accounts module
        $query = "SELECT 
                    vtiger_account.accountid AS account_id, 
                    vtiger_account.accountname AS account_name, 
                    vtiger_account.website AS website, 
                    vtiger_account.phone AS phone, 
                    vtiger_crmentity.createdtime AS created_time
                  FROM $tableName
                  INNER JOIN $crmentityTable ON vtiger_account.accountid = vtiger_crmentity.crmid
                  WHERE vtiger_crmentity.deleted = 0";

        // Execute the query
        $result = $adb->pquery($query, []);

        if (!$result || $adb->num_rows($result) == 0) {
            return null;
        }

        // Prepare the data
        $accountsData = [];
        while ($row = $adb->fetch_array($result)) {
            $accountDetails = [
                "id" => $row['account_id'],
                "Society_name" => $row['account_name'],
                "phone" => $row['phone'],
                "created_time" => $row['created_time'],
            ];
            $accountsData[] = $accountDetails;
        }

        return $accountsData;
    }

    // Validate module existence
    private function isValidModule($moduleName) {
        // Add Accounts module to the list of valid modules
        $validModules = ['Accounts']; // Only 'Accounts' module is valid here
        return in_array($moduleName, $validModules);
    }
}
?>
