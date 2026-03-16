<?php

require_once('include/utils/AccountingUtils.php');

function InvoiceAccountRecievableCalculate($entityData) {
    if ($_REQUEST['action'] == 'InvoiceAjax' || $_REQUEST['ajxaction'] == 'DETAILVIEW' ||
            $_REQUEST['action'] == 'MassEditSave' || $_REQUEST['action'] == 'ProcessDuplicates' || $_REQUEST['action'] == 'SaveAjax') {
        return;
    }
    global $adb;
    $data = $entityData->{'data'};
    $recordIdWithwebserviceFormat = $data['account_id'];
    $accOrVenId = explode('x', $recordIdWithwebserviceFormat);
    $accOrVenId = $accOrVenId[1];
    if (!empty($accOrVenId)) {
        $recordIdWithwebserviceFormat = $data['id'];
        $recordId = explode('x', $recordIdWithwebserviceFormat);
        $recordId = $recordId[1];

        // user pre fetching
        $current_user = Users_Record_Model::getCurrentUserModel();
        $currencyId = $current_user->column_fields["currency_id"];
        $currencyResult = $adb->pquery('SELECT currency_code, conversion_rate FROM vtiger_currency_info WHERE id=?', [$currencyId]);
        $dataaa = $adb->fetchByAssoc($currencyResult);
        $conversionRate = $dataaa['conversion_rate'];
        // user pre fetching ends
        $balance = getBalance($accOrVenId, $currencyId, $conversionRate);
        updateFieldOFTheAccount($accOrVenId, $balance);
        $displayDate = '';
        if (empty($data['invoicedate'])) {
            $displayDate = ' ';
        } else {
            $date = new DateTimeField($data['invoicedate']);
            $displayDate = $date->getDisplayDate();
        }
        $desc = 'Invoice NO: ' . $data['invoice_no'] . ' Invoice Date : ' . $displayDate;
        generalisedInsertIntoAccountingState($recordId, $accOrVenId, (float) $data['hdnGrandTotal'], 0, $balance, 'Sales', $desc);
    }
}
