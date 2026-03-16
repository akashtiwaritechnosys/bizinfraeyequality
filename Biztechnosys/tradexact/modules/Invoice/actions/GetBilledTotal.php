<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/
class Invoice_GetBilledTotal_Action extends Vtiger_Action_Controller{

    public function process(Vtiger_Request $request) {

        global $adb;
        $SoId=$_GET['salesorder_id'];
        
        $DealerId = $request->get('account_id');
        if(isset($SoId))
        {
            $grandTotal = $request->get('grandTotal');
        }
        else
        {
            $grandTotal = 0;
        }
        $result = $adb->pquery("SELECT creditlimit FROM `vtiger_account` where accountid=".$DealerId);
        $CreditLimit = $adb->query_result($result,0,'creditlimit');
        $result = $adb->pquery("SELECT SUM(total) as Total FROM `vtiger_salesorder` where sostatus='Billed' and accountid=".$DealerId);
        $SoBilledTotal = $adb->query_result($result,0,'total');
        $SoTotal = $SoBilledTotal + $grandTotal;
        $response = new Vtiger_Response();
        $response->setResult(array('success' => true, 'SoTotal' => $SoTotal, 'CreditLimit' => $CreditLimit));
        $response->emit();
    }
}
