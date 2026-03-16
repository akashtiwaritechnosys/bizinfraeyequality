<?php

function updateSalesOrderGeneratedAFterInvoice($entityData) {
    global $adb;
    $data = $entityData->{'data'};
    $salesOrderId = $data['salesorder_id'];
    $recordId = explode('x', $salesOrderId);
    $salesOrderId = $recordId[1];
    $updateSO = 'update vtiger_salesorder set is_invoice_geted = ?, sostatus = ?'
            . ' where salesorderid = ?';
    $adb->pquery($updateSO, array(1,'Billed' ,$salesOrderId));
}
