<?php
$doAccountingInBill = false;
function getInvoicedAmount($accountId, $currencyId, $conversionRate) {
    global $adb;
    $result = $adb->pquery('SELECT total, conversion_rate, currency_id '
            . ' FROM vtiger_invoice INNER JOIN vtiger_crmentity '
            . ' WHERE invoicestatus NOT IN (?,?) AND accountid=?'
            . ' AND crmid = invoiceid AND vtiger_crmentity.deleted=0', ['Cancel', 'Credit Invoice', $accountId]);
    $rowCount = $adb->num_rows($result);
    $totalValueSum = 0;
    for ($i = 0; $i < $rowCount; ++$i) {
        $dataRow = $adb->fetchByAssoc($result, $i);

        $total = $dataRow['total'];
        $invoiceConversionRate = $dataRow['conversion_rate'];
        $invoiceCurrencyId = $dataRow['currency_id'];

        if ($invoiceCurrencyId === $currencyId) {
            $totalValue = $total;
        } else {
            $totalValue = $total * $conversionRate / $invoiceConversionRate;
        }
        $totalValueSum = $totalValueSum + $totalValue;
    }
    return $totalValueSum;
}

function getInvoicedAmountWithCredit($accountId, $currencyId, $conversionRate) {
    global $adb;
    $result = $adb->pquery('SELECT total, conversion_rate, currency_id '
            . ' FROM vtiger_invoice INNER JOIN vtiger_crmentity '
            . ' WHERE invoicestatus NOT IN (?) AND accountid=?'
            . ' AND crmid = invoiceid AND vtiger_crmentity.deleted=0', ['Cancel', $accountId]);
    $rowCount = $adb->num_rows($result);
    $totalValueSum = 0;
    for ($i = 0; $i < $rowCount; ++$i) {
        $dataRow = $adb->fetchByAssoc($result, $i);

        $total = $dataRow['total'];
        $invoiceConversionRate = $dataRow['conversion_rate'];
        $invoiceCurrencyId = $dataRow['currency_id'];

        if ($invoiceCurrencyId === $currencyId) {
            $totalValue = $total;
        } else {
            $totalValue = $total * $conversionRate / $invoiceConversionRate;
        }
        $totalValueSum = $totalValueSum + $totalValue;
    }
    return $totalValueSum;
}

function getTotaPaid($accountId) {
    global $adb;
    $getTotalSql = ' SELECT SUM(payment_paid) as paid '
            . ' FROM `vtiger_payments` '
            . ' INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_payments.paymentsid'
            . ' INNER JOIN vtiger_paymentscf ON vtiger_paymentscf.paymentsid = vtiger_payments.paymentsid'
            . ' where related_to= ? and deleted = ?';
    $prjquery = $adb->pquery($getTotalSql, array($accountId, 0));
    $totalPaid = $adb->query_result($prjquery, 0, 'paid');

    return $totalPaid;
}

function getInwardTotalPaid($accountId) {
    global $adb;
    $getTotalSql = ' SELECT SUM(payment_paid) as paid '
            . ' FROM `vtiger_payments` '
            . ' INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_payments.paymentsid'
            . ' INNER JOIN vtiger_paymentscf ON vtiger_paymentscf.paymentsid = vtiger_payments.paymentsid'
            . ' where related_to= ? and pay_type = ? and deleted = ?';
    $prjquery = $adb->pquery($getTotalSql, array($accountId, 'Payment Recieved', 0));
    $totalPaid = $adb->query_result($prjquery, 0, 'paid');

    return $totalPaid;
}

function getOutWardTotalPaid($accountId) {
    global $adb;
    $getTotalSql = ' SELECT SUM(payment_paid) as paid '
            . ' FROM `vtiger_payments` '
            . ' INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_payments.paymentsid'
            . ' INNER JOIN vtiger_paymentscf ON vtiger_paymentscf.paymentsid = vtiger_payments.paymentsid'
            . ' where related_to= ? and pay_type = ? and deleted = ?';
    $prjquery = $adb->pquery($getTotalSql, array($accountId, 'Payment Paid', 0));
    $totalPaid = $adb->query_result($prjquery, 0, 'paid');

    return $totalPaid;
}

function getAllBalances($accOrVenId,$currencyId,$conversionRate) {

    $balance = getBalance($accOrVenId, $currencyId, $conversionRate);
    if ($balance > 0) {
        $debitbalance = $balance;
        $creditbalance = 0;
    } else {
        $debitbalance = 0;
        $creditbalance = -1 * $balance;
    }
    $invoice=getInvoicedAmountWithCredit($accOrVenId,$currencyId,$conversionRate);
    $payment=getTotaPaid($accOrVenId);
    $balance = $balance;
    return array('invoicetotal'=>$invoice,'paymenttotal'=>$payment,'balance'=>$balance);
}

function getBalance($accOrVenId, $currencyId, $conversionRate) {
//    global $log;
    $invoicedAmount = getInvoicedAmountWithCredit($accOrVenId, $currencyId, $conversionRate);
//    $log->debug("*****invoicedAmount**********$invoicedAmount********");
    $creditInvoicedAmount = getCreditInvoicedAmount($accOrVenId, $currencyId, $conversionRate);
//    $log->debug("*****creditInvoicedAmount**********$creditInvoicedAmount********");
    $billedAmount = getPurchasedAmount($accOrVenId, $currencyId, $conversionRate);
//    $log->debug("*****OutWard Pay**********". abs(getOutWardTotalPaid($accOrVenId)) ."********");
//    $log->debug("*****Debit Pay**********". abs(getDebitNotesAmount($accOrVenId)) ."********");
    $debits = $invoicedAmount + abs(getOutWardTotalPaid($accOrVenId)) + abs(getDebitNotesAmount($accOrVenId, $currencyId, $conversionRate));
//    $log->debug("*****debits**********$debits********");
    $credits = abs(getInwardTotalPaid($accOrVenId)) + abs($creditInvoicedAmount) + abs($billedAmount);
//    $log->debug("*****credits**********$credits********");
    $balance = $debits - $credits;
//    $log->debug("*****balance**********$balance********");
    return $balance;
}

function getBalanceVendor($accOrVenId, $currencyId, $conversionRate) {
    $invoicedAmount = getPurchasedAmount($accOrVenId, $currencyId, $conversionRate);
    $creditInvoicedAmount = getCreditInvoicedAmount($accOrVenId, $currencyId, $conversionRate);
    $balance = $invoicedAmount - abs(getTotaPaid($accOrVenId)) - $creditInvoicedAmount;
    return $balance;
}

function getPurchasedAmount($vendorId, $currencyId, $conversionRate) {
    global $adb, $doAccountingInBill;
    if ($doAccountingInBill == true) {
        $sql = 'SELECT total, conversion_rate, currency_id '
                . 'FROM vtiger_bills INNER JOIN vtiger_crmentity '
                . 'WHERE creditnote_status NOT IN (?) AND account_id = ?'
                . ' AND crmid = billsid AND vtiger_crmentity.deleted=0';
        $result = $adb->pquery($sql, ['Canceled', $vendorId]);
        $rowCount = $adb->num_rows($result);
        $totalValueSum = 0;
        for ($i = 0; $i < $rowCount; ++$i) {
            $dataRow = $adb->fetchByAssoc($result, $i);
            $total = $dataRow['total'];
            $invoiceConversionRate = $dataRow['conversion_rate'];
            $invoiceCurrencyId = $dataRow['currency_id'];
            if ($invoiceCurrencyId === $currencyId) {
                $totalValue = $total;
            } else {
                $totalValue = $total * $conversionRate / $invoiceConversionRate;
            }
            $totalValueSum = $totalValueSum + $totalValue;
        }
        return $totalValueSum;
    } else {
        global $adb;
        $sql = 'SELECT total, conversion_rate, currency_id '
                . 'FROM vtiger_purchaseorder INNER JOIN vtiger_crmentity '
                . 'WHERE postatus NOT IN (?) AND vendorid = ?'
                . ' AND crmid = purchaseorderid AND vtiger_crmentity.deleted=0';
        $result = $adb->pquery($sql, ['Cancelled', $vendorId]);
        $rowCount = $adb->num_rows($result);
        $totalValueSum = 0;
        for ($i = 0; $i < $rowCount; ++$i) {
            $dataRow = $adb->fetchByAssoc($result, $i);
            $total = $dataRow['total'];
            $invoiceConversionRate = $dataRow['conversion_rate'];
            $invoiceCurrencyId = $dataRow['currency_id'];
            if ($invoiceCurrencyId === $currencyId) {
                $totalValue = $total;
            } else {
                $totalValue = $total * $conversionRate / $invoiceConversionRate;
            }
            $totalValueSum = $totalValueSum + $totalValue;
        }
        return $totalValueSum;
    }
}

function updateFieldOFTheAccount($accountId, $totalRecivable) {
    $accountInstance = Vtiger_Record_Model::getInstanceById($accountId);
    $accountInstance->set('mode', 'edit');
    if ($totalRecivable > 0) {
        $accountInstance->set('acc_recievable', $totalRecivable);
        $accountInstance->set('acc_credits', 0);
    } else {
        $accountInstance->set('acc_recievable', 0);
        $accountInstance->set('acc_credits', -1 * $totalRecivable);
    }
    $accountInstance->save();
}

function updateFieldOFTheVendor($venId, $totalRecivable) {
    $vendorInstance = Vtiger_Record_Model::getInstanceById($venId);
    $moduleName = $vendorInstance->getModuleName();
    $vendorInstance->set('mode', 'edit');
    if ($moduleName == 'Vendors') {
        if ($totalRecivable > 0) {
            $vendorInstance->set('ven_payables', $totalRecivable);
            $vendorInstance->set('ven_credits', 0);
        } else {
            $vendorInstance->set('ven_payables', 0);
            $vendorInstance->set('ven_credits', -1 * $totalRecivable);
        }
    } else {
        if ($totalRecivable > 0) {
            $vendorInstance->set('acc_recievable', $totalRecivable);
            $vendorInstance->set('acc_credits', 0);
        } else {
            $vendorInstance->set('acc_recievable', 0);
            $vendorInstance->set('acc_credits', -1 * $totalRecivable);
        }
    }
    $vendorInstance->save();
}

function getCreditInvoicedAmount($accountId, $currencyId, $conversionRate) {
    global $adb;
    $result = $adb->pquery('SELECT cred_amt,total, conversion_rate, currency_id '
            . ' FROM vtiger_creditnotes INNER JOIN vtiger_crmentity '
            . ' WHERE  account_id=?'
            . ' AND crmid = creditnotesid AND vtiger_crmentity.deleted=0 AND creditnote_status != "Cancelled" ', [$accountId]);
    $rowCount = $adb->num_rows($result);
    $totalValueSum = 0;
    for ($i = 0; $i < $rowCount; ++$i) {
        $dataRow = $adb->fetchByAssoc($result, $i);
        $total = (float) $dataRow['total'];
        if ($total == 0) {
            $totalValue = $dataRow['cred_amt'];
        } else {
            $invoiceConversionRate = $dataRow['conversion_rate'];
            $invoiceCurrencyId = $dataRow['currency_id'];
            if ($invoiceCurrencyId === $currencyId) {
                $totalValue = $total;
            } else {
                $totalValue = $total * $conversionRate / $invoiceConversionRate;
            }
        }
        $totalValueSum = $totalValueSum + $totalValue;
    }

    return $totalValueSum;
}

function getDebitNotesAmount($accountId, $currencyId, $conversionRate) {
    global $adb;
    $result = $adb->pquery('SELECT total, conversion_rate, currency_id,debit_amt '
            . ' FROM vtiger_debitnotes INNER JOIN vtiger_crmentity '
            . ' WHERE  account_id=?'
            . ' AND crmid = debitnotesid AND creditnote_status != "Canceled" AND vtiger_crmentity.deleted=0', [$accountId]);
    $rowCount = $adb->num_rows($result);
    $totalValueSum = 0;
    for ($i = 0; $i < $rowCount; ++$i) {
        $dataRow = $adb->fetchByAssoc($result, $i);
        $total = (float) $dataRow['total'];
        if ($total == 0) {
            $totalValue = $dataRow['debit_amt'];
        } else {
            $invoiceConversionRate = $dataRow['conversion_rate'];
            $invoiceCurrencyId = $dataRow['currency_id'];
            if ($invoiceCurrencyId === $currencyId) {
                $totalValue = $total;
            } else {
                $totalValue = $total * $conversionRate / $invoiceConversionRate;
            }
        }
        $totalValueSum = $totalValueSum + $totalValue;
    }
    return $totalValueSum;
}

function generalisedInsertIntoAccountingState($billId, $relatedTo, $debits, $credits, $accountRecievable, $trans, $details) {
    global $adb;
    $result = $adb->pquery('SELECT trans_related_to from vtiger_accountstatements '
            . 'where trans_related_to = ?', [$billId]);
    $rowCount = $adb->num_rows($result);
    if ($rowCount > 0) {
        if ($trans == 'Invoice Cancelled') {
            $focus = CRMEntity::getInstance('AccountStatements');
            $focus->column_fields['transactions'] = $trans;
            $focus->column_fields['trans_related_to'] = $billId;
            $focus->column_fields['trans_date'] = date('Y-m-d');
            $focus->column_fields['related_to'] = $relatedTo;
            $focus->column_fields['assigned_user_id'] = 1;
            $focus->column_fields['invoice_raised'] = $debits;
            $focus->column_fields['payment_recieved'] = $credits;
            $focus->column_fields['balance'] = $accountRecievable;
            $focus->column_fields['details'] = $details;
            $focus->save("AccountStatements");
        }
    } else {
        $focus = CRMEntity::getInstance('AccountStatements');
        $focus->column_fields['transactions'] = $trans;
        $focus->column_fields['trans_related_to'] = $billId;
        $focus->column_fields['trans_date'] = date('Y-m-d');
        $focus->column_fields['related_to'] = $relatedTo;
        $focus->column_fields['assigned_user_id'] = 1;
        $focus->column_fields['invoice_raised'] = $debits;
        $focus->column_fields['payment_recieved'] = $credits;
        $focus->column_fields['balance'] = $accountRecievable;
        $focus->column_fields['details'] = $details;
        $focus->save("AccountStatements");
    }
}
