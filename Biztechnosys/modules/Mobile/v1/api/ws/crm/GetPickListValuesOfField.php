<?php
class Mobile_WS_GetPickListValuesOfField extends Mobile_WS_Controller {
    function requireLogin() {
        return false;  
    }
    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $field = $request->get('field');
        $dependentFieldVal = $request->get('dependentFieldVal');

        if (empty($field)) {
            $response->setError(100, 'Field Name Is Missing');
            return $response;
        }

        // Check if the field has dependent values
        $dependent = $this->IsDependentField($field, $dependentFieldVal);
        $pickList = [];
        $responseFieldName = $field; 

        if ($dependent !== false) {
            $dependentData = json_decode(decode_html($dependent), true);
            $responseFieldName = $this->getDependentFieldName($field); 

            foreach ($dependentData as $targetValue) {
                array_push($pickList, array($responseFieldName => decode_html($targetValue)));
            }
        } else {
            $picklistvaluesmap = getAllPickListValues($field);
            foreach ($picklistvaluesmap as $targetValue) {
                array_push($pickList, array($responseFieldName => decode_html($targetValue)));
            }
        }

        $fieldListPicklist[$responseFieldName] = $pickList;
        $response->setApiSucessMessage('Successfully Fetched Data');
        $response->setResult($fieldListPicklist);
        return $response;
    }

    function IsDependentField($fieldName, $sourcevalue) {
        global $adb;
        $sql = "SELECT * FROM `vtiger_picklist_dependency` WHERE sourcefield = ?";
        $sqlResult = $adb->pquery($sql, array($fieldName));
        $num_rows = $adb->num_rows($sqlResult);

        if ($num_rows > 0) {
            while ($row = $adb->fetch_array($sqlResult)) {
                if ($row['sourcevalue'] == $sourcevalue) {
                    return $row['targetvalues']; 
                }
            }
        }
        return false;
    }

  
    function getDependentFieldName($fieldName) {
        global $adb;
        $sql = "SELECT targetfield FROM `vtiger_picklist_dependency` WHERE sourcefield = ? LIMIT 1";
        $result = $adb->pquery($sql, array($fieldName));

        if ($adb->num_rows($result) > 0) {
            $row = $adb->fetch_array($result);
            return $row['targetfield']; 
        }
        return $fieldName; 
    }
}
