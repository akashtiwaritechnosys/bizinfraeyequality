<?php
 
class Mobile_WS_getCInstanceURL extends Mobile_WS_Controller {
 
    function requireLogin() {
        return false;
    }
 
    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $cCode = $request->get('cCode');
        if (empty($cCode)) {
            $response->setError(1501, "cCode is not specified.");
            return $response;
        }
        global $adb;
        $products = [];
        
        // Using BINARY keyword to make the comparison case-sensitive
        $sql = " select soceity_baseurl from vtiger_account "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_account.accountid "
                . " where BINARY vtiger_account.soceity_accountname = ? and vtiger_crmentity.deleted = 0";
 
        $result = $adb->pquery($sql, array($cCode));
       
        $url = '';
        while ($row = $adb->fetchByAssoc($result)) {
            $url = rtrim($row['soceity_baseurl'], '/') . "/modules/Mobile/";
        }
        if (empty($url)) {
            $response->setError(1501, "Soceity Code is Incorrect.");
            return $response;
        }
        $products['url'] = $url;
        $response->setResult($products);
        $response->setApiSucessMessage("URL Fetched Successfully");
        return $response;
    }
 
}