<?php

require_once('include/utils/AccountingUtils.php');

function AccountingCalculationsInPo($entityData) {
    global $doAccountingInBill;
    if($doAccountingInBill == true){
        return;
    }
   
    global $adb;
    $data = $entityData->{'data'};
    $vendorId = $data['vendorid'];
    $vendorId = explode('x', $vendorId);
    $vendorId = $vendorId[1];

    $billId = $data['id'];
    $billId = explode('x', $billId);
    $billId = $billId[1];

    // user pre fetching
    $current_user = Users_Record_Model::getCurrentUserModel();
    $currencyId = $current_user->column_fields["currency_id"];
    $currencyResult = $adb->pquery('SELECT currency_code, conversion_rate FROM vtiger_currency_info WHERE id=?', [$currencyId]);
    $dataaa = $adb->fetchByAssoc($currencyResult);
    $conversionRate = $dataaa['conversion_rate'];
    // user pre fetching ends

    $totalRecivableForOrg = getBalance($vendorId, $currencyId, $conversionRate);
    updateFieldOFTheVendor($vendorId, $totalRecivableForOrg);
    $desc = 'PurchaseOrder NO: '.$data['purchaseorder_no'];
    generalisedInsertIntoAccountingState($billId, $vendorId, 0, (float) $data['hdnGrandTotal'], $totalRecivableForOrg, 'PurchaseOrder',$desc);
}
