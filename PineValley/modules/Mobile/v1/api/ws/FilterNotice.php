<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// class Mobile_WS_FilterNotice extends Mobile_WS_Controller {

//     function requireLogin() {
//         return true;  // Require login since access token is involved
//     }

//     function process(Mobile_API_Request $request) {
//         $response = new Mobile_API_Response();

//         // Fetch the required dynamic parameters
//         $moduleName = $request->get('module');                   
//         $accessToken = $request->get('access_token');  
//         $userUniqueId = $request->get('useruniqueid'); 
//         $noticeType = $request->get('notice_type'); // Get the notice_type from the request

//         // Validate input parameters
//         if (empty($moduleName) || empty($accessToken) || empty($userUniqueId)) {
//             $response->setError('Invalid input parameters', 400); // Use appropriate error code
//             return $response;
//         }

//         // Proceed if the module is 'Notice'
//         if ($moduleName === 'Notice') {
//             // Fetch notice types with optional filtering by notice_type
//             $noticeTypeData = $this->getNoticeTypeData($noticeType);

//             if (!$noticeTypeData) {
//                 $response->setError('No notices found', 404); // Use appropriate error code
//                 return $response;
//             }

//             // Set the response data with notice types and their full details
//             $response->setResult([
//                 'notice_data' => $noticeTypeData
//             ]);
//         } else {
//             $response->setError('Invalid module name', 400); // Use appropriate error code
//         }

//         return $response;
//     }

//     private function getNoticeTypeData($noticeType = null) {
//         global $adb;

//         // Base query to fetch notice data
//         $query = "SELECT vtiger_notice.notice_type, 
//                          COUNT(*) AS count, 
//                          GROUP_CONCAT(vtiger_notice.noticeid) AS notice_ids,
//                          GROUP_CONCAT(vtiger_notice.notice_sub SEPARATOR '|') AS titles
//                   FROM vtiger_notice
//                   INNER JOIN vtiger_crmentity ON vtiger_notice.noticeid = vtiger_crmentity.crmid
//                   WHERE vtiger_crmentity.deleted = 0";

//         $params = [];

//         // Filter by notice type if provided
//         if ($noticeType) {
//             $query .= " AND vtiger_notice.notice_type = ?";
//             $params[] = $noticeType;
//         }

//         $query .= " GROUP BY vtiger_notice.notice_type";

//         $result = $adb->pquery($query, $params);

//         if (!$result || $adb->num_rows($result) == 0) {
//             return null; // Return null if no records found
//         }

//         $noticeTypeData = [];

//         while ($row = $adb->fetch_array($result)) {
//             // Fetch full details for each notice type based on the notice IDs
//             $fullDetails = $this->getFullDetailsByIds(explode(',', $row['notice_ids']));

//             $noticeTypeData[] = [
//                 'notice_type' => $row['notice_type'],
//                 // 'count' => (string) $row['count'], // Convert count to string
//                 'notices' => $fullDetails
//             ];
//         }

//         return $noticeTypeData;
//     }

//     // Fetch full details of notices by their IDs
//     private function getFullDetailsByIds(array $noticeIds) {
//         global $adb;

//         $placeholders = implode(',', array_fill(0, count($noticeIds), '?'));

//         $query = "SELECT *
//                   FROM vtiger_notice
//                   WHERE noticeid IN ($placeholders)";

//         $result = $adb->pquery($query, $noticeIds);

//         $notices = [];
//         while ($row = $adb->fetch_array($result)) {
//             $notices[] = [
//                 'noticeid' => $row['noticeid'],
//                 'notice_type' => $row['notice_type'],
//                 'notice_sub' => $row['notice_sub'],
//                 'notice_description' => $row['notice_description'],
//                 'notice_share' => $row['notice_share'],
//                 'notice_imgurl' => $row['notice_imgurl'],
//                 'notice_produrl' => $row['notice_produrl'],
//                 'notice_attachment' => $row['notice_attachment'],
//                 'notice_no' => $row['notice_no']
//             ];
//         }

//         return $notices;
//     }
// }



class Mobile_WS_FilterNotice extends Mobile_WS_Controller {

    function requireLogin() {
        return true;  // Require login since access token is involved
    }

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();

        // Fetch the required dynamic parameters
        $moduleName = $request->get('module');                   
        $accessToken = $request->get('access_token');  
        $userUniqueId = $request->get('useruniqueid'); 
        $filterField = $request->get('filter_field'); // Field to filter on
        $filterValue = $request->get('filter_value'); // Value to filter

        // Validate input parameters
        if (empty($moduleName) || empty($accessToken) || empty($userUniqueId) || empty($filterField)) {
            $response->setError('Invalid input parameters', 400); // Use appropriate error code
            return $response;
        }

        // Validate module existence (optional)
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
        $response->setResult([
            'filtered_data' => $filteredData
        ]);

        return $response;
    }

    private function getFilteredData($moduleName, $filterField, $filterValue) {
        global $adb;

        // Get the table name for the module dynamically
        $tableName = $this->getTableNameForModule($moduleName);
        if (!$tableName) {
            return null;
        }

        $query = "SELECT 
                    $tableName.$filterField AS filter_field,
                    COUNT($tableName.{$moduleName}id) AS count,
                    GROUP_CONCAT($tableName.{$moduleName}id) AS record_ids
                  FROM $tableName
                  INNER JOIN vtiger_crmentity ON $tableName.{$moduleName}id = vtiger_crmentity.crmid
                  WHERE vtiger_crmentity.deleted = 0";

        $params = [];
        if ($filterValue) {
            $query .= " AND $tableName.$filterField = ?";
            $params[] = $filterValue;
        }

        $query .= " GROUP BY $tableName.$filterField";

        // Execute the query
        $result = $adb->pquery($query, $params);

        // Check if results exist
        if (!$result || $adb->num_rows($result) == 0) {
            return null;
        }

        $groupedData = [];
        while ($row = $adb->fetch_array($result)) {
            $recordIds = explode(',', $row['record_ids']);
            $records = $this->getFullDetailsByIds($tableName, $moduleName, $recordIds);

            

            // Add image details to the response
            $groupedData[] = [
                "filter_field" => $row['filter_field'],
                "count" => (string)$row['count'], // Keep count as a string
                "records" => $records // Include the individual records
            ];
        }

        return $groupedData;
    }

    private function getFullDetailsByIds($tableName, $moduleName, array $recordIds) {
        global $adb;

        $placeholders = implode(',', array_fill(0, count($recordIds), '?'));

        $query = "SELECT * FROM $tableName WHERE {$moduleName}id IN ($placeholders)";
        $result = $adb->pquery($query, $recordIds);

        $records = [];
        while ($row = $adb->fetch_array($result)) {
            // Remove numeric keys from the fetched row and only keep associative keys
            $filteredRow = [];
            foreach ($row as $key => $value) {
                if (!is_numeric($key)) {
                    $filteredRow[$key] = $value;
                }
            }
            $records[] = $filteredRow;
        }

        return $records;
    }

    // Get the table name for a given module
    private function getTableNameForModule($moduleName) {
        // Map module to table name
        $moduleTableMap = [
            'Notice' => 'vtiger_notice',
            'DomesticHelp' => 'vtiger_domestichelp',
            'ServiceEngineer' => 'vtiger_serviceengineer',
            'HelpDesk' => 'vtiger_helpdesk'
            // Add other module mappings as needed
        ];

        return $moduleTableMap[$moduleName] ?? null;
    }

    // Validate module existence
    private function isValidModule($moduleName) {
        // Check against a list of valid modules
        $validModules = ['Notice', 'DomesticHelp', 'ServiceEngineer', 'HelpDesk']; // Add other valid module names
        return in_array($moduleName, $validModules);
    }
}


?>
