<?php

require_once('include/utils/AccountingUtils.php');

function AccountingCalculationsInDebitNotes($entityData) {
    global $adb;
    $paymentRecordInfo = $entityData->{'data'};

    $invoiceId = $paymentRecordInfo['billsid'];
    $invoiceId = explode('x', $invoiceId);
    $invoiceId = $invoiceId[1];
    $oldValue = $_REQUEST['action'];
    $_REQUEST['action'] = 'BillsAjax';
    if (!empty($invoiceId)) {
        $relatedRecordInstance = Vtiger_Record_Model::getInstanceById($invoiceId, 'Bills');
        $relatedRecordInstance->set('mode', 'edit');
        $relatedRecordInstance->set('invoicestatus', 'Debit Bill');
        $relatedRecordInstance->save();
    }
    $_REQUEST['action'] = $oldValue;

    // user pre fetching
    $current_user = Users_Record_Model::getCurrentUserModel();
    $currencyId = $current_user->column_fields["currency_id"];
    $currencyResult = $adb->pquery('SELECT currency_code, conversion_rate FROM vtiger_currency_info WHERE id=?', [$currencyId]);
    $dataaa = $adb->fetchByAssoc($currencyResult);
    $conversionRate = $dataaa['conversion_rate'];
    // user pre fetching ends
    
    $accOrVenId = $paymentRecordInfo['account_id'];
    $accOrVenId = explode('x', $accOrVenId);
    $accOrVenId = $accOrVenId[1];
    
    $balance = getBalance($accOrVenId,$currencyId, $conversionRate);
    updateFieldOFTheVendor($accOrVenId,$balance);
    $creditedAmount = (float) $paymentRecordInfo['hdnGrandTotal'];
    if($creditedAmount == 0){
        $creditedAmount = $paymentRecordInfo['debit_amt'];
    }
    $recordId = $paymentRecordInfo['id'];
    $recordId = explode('x', $recordId);
    $recordId = $recordId[1];
    
    $desc = 'DebitNotes No: '.$paymentRecordInfo['creditnote_no'].' Remarks : '.$paymentRecordInfo['terms_conditions'];
    generalisedInsertIntoAccountingState($recordId, $accOrVenId, $creditedAmount,0, $balance,'Debit Note',$desc);
}