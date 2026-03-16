<?php

class ServiceEngineer_GetServiceEngineerRecordExistingWithMobile_Action extends Vtiger_IndexAjax_View {
    public function requiresPermission(\Vtiger_Request $request) {
        return [];
    }
    public function process(Vtiger_Request $request) {
        global $adb;
        
        $phone = $request->get('phone');
        $result = $adb->pquery('select phone from vtiger_serviceengineer INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid=vtiger_serviceengineer.serviceengineerid 
        WHERE vtiger_serviceengineer.phone = '.$phone.' AND vtiger_crmentity.deleted=0');
        
        if ($adb->num_rows($result) > 0) {
            $resultvalue = 'true';
        }else{
            $resultvalue = 'false';
        }
   
        $response = new Vtiger_Response();
        $response->setResult(array('success' => true, 'data' => $resultvalue));
        $response->emit();
    }
}
