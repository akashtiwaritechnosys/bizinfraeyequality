<?php

require_once('include/utils/AccountingUtils.php');

function AccountingAfterInvoiceCancelation($entityData) {
    global $adb;
    $recordInfo = $entityData->{'data'};

    // user pre fetching
    $current_user = Users_Record_Model::getCurrentUserModel();
    $currencyId = $current_user->column_fields["currency_id"];
    $currencyResult = $adb->pquery('SELECT currency_code, conversion_rate FROM vtiger_currency_info WHERE id=?', [$currencyId]);
    $dataaa = $adb->fetchByAssoc($currencyResult);
    $conversionRate = $dataaa['conversion_rate'];
    // user pre fetching ends

    $accOrVenId = $recordInfo['account_id'];
    $accOrVenId = explode('x', $accOrVenId);
    $accOrVenId = $accOrVenId[1];
    if (!empty($accOrVenId)) {
        $balance = getBalance($accOrVenId, $currencyId, $conversionRate);
        updateFieldOFTheAccount($accOrVenId, $balance);
        $creditedAmount = (float) $recordInfo['hdnGrandTotal'];

        $recordId = $recordInfo['id'];
        $recordId = explode('x', $recordId);
        $recordId = $recordId[1];
        $desc = 'Invoice Cancelled , Invoice Number : ' . $data['invoice_no'];
        generalisedInsertIntoAccountingState($recordId, $accOrVenId, 0, $creditedAmount, $balance, 'Invoice Cancelled', $desc);
    }
}
