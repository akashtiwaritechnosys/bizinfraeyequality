<?php
class Mobile_WS_GetPicklist extends Mobile_WS_Controller {

    function requireLogin() {
        return true;  // Require login since access token is involved
    }

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();

        // Fetch the required dynamic parameters
        $moduleName = $request->get('module');         // Dynamic module name
        $fieldName = $request->get('field');           // Single field name
        $accessToken = $request->get('access_token');  // Access token for authentication
        $userUniqueId = $request->get('useruniqueid'); // User's unique ID

        // Check if the module and field exist
        if (empty($moduleName)) {
            $response->setError(102, 'Module name is required');
            return $response;
        }
        if (empty($fieldName)) {
            $response->setError(103, 'Field name is required');
            return $response;
        }

        // Trim any spaces in the field name
        $fieldName = trim($fieldName);

        // Fetch picklist values for the field
        $picklistData = Vtiger_Util_Helper::getPickListValues($fieldName, $moduleName);
        
        if (empty($picklistData)) {
            $fieldListPicklist[$fieldName] = [];  // Set empty if no picklist data is found
        } else {
            $pickList = [];
            foreach ($picklistData as $value) {
                if (!empty($value)) {
                    array_push($pickList, array($fieldName => decode_html($value)));
                }
            }
            $fieldListPicklist[$fieldName] = $pickList;
        }

        $response->setApiSucessMessage('Successfully Fetched Data');
        $response->setResult($fieldListPicklist);
        return $response;
    }

}
