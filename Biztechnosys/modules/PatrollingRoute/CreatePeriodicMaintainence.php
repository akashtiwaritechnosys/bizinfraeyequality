<?php
function CreatePeriodicMaintainence($entityData) {
    global $adb;
    global $log;
    $recordInfo = $entityData->{'data'};
    $id = $recordInfo['id'];
    $id = explode('x', $id);
    $id = $id[1];
    $equipmentId = $recordInfo['equipment_id'];
    $equipmentId = explode('x', $equipmentId);
    $equipmentId = $equipmentId[1];
    $account_id = $recordInfo['account_id'];
    $account_id = explode('x', $account_id);
    $account_id = $account_id[1];
    // Get equipment and account details
    // $equipmentDetails = getDetailedEquipmentInfo($equipmentId, $account_id);
    require_once('modules/PMRecords/PMRecords.php');
    require_once('modules/Users/Users.php');
    require_once('include/utils/GeneralUtils.php');
    $lines = getLineItemDependentCReation($id);
    $allAssets = getAllLineItemsOfAssets($id);
    foreach($allAssets as $asset){
        foreach ($lines as $SerialNumber) {
            $focus = new PMRecords();
            $focus->id = '';
            $focus->mode = '';
            $focus->column_fields['subject'] = 'PREVENTIVE MAINTENANCE SERVICE';
            $focus->column_fields['pm_id'] = $id;
            $focus->column_fields['pm_date'] = $SerialNumber;
            $focus->column_fields['asset_id'] = $asset;
            $focus->save("PMRecords");
        }
    }
}

function getDetailedEquipmentInfo($equipmentId, $accountId) {
    global $adb;

    $sql = "SELECT 
        e.equipmentid,
        e.productname,
        e.model_number,
        e.eq_run_war_st,
        e.warrenty_period,
        ecf.*,
        a.accountaddressid,
        a.bill_street,
        a.bill_city,
        a.bill_state,
        a.bill_code,
        a.bill_country,
        acc.account_district,
        acc.email1 AS account_email,
        acc.phone AS account_phone
        FROM vtiger_equipment e
        INNER JOIN vtiger_equipmentcf ecf ON e.equipmentid = ecf.equipmentid
        INNER JOIN vtiger_crmentity ce ON e.equipmentid = ce.crmid
        INNER JOIN vtiger_account acc ON acc.accountid = ?
        INNER JOIN vtiger_accountbillads a ON a.accountaddressid = acc.accountid
        WHERE e.equipmentid = ?
        AND ce.deleted = 0";

    // Add error logging
    try {
        $result = $adb->pquery($sql, array($accountId, $equipmentId));

        if ($result && $adb->num_rows($result) > 0) {
            $equipmentData = $adb->fetch_array($result);
            // Decode HTML entities in the data
            return array_map('decode_html', $equipmentData);
        } else {
            error_log("No results found for equipmentId: $equipmentId and accountId: $accountId");
            return null;
        }
    } catch (Exception $e) {
        error_log("Error in getDetailedEquipmentInfo: " . $e->getMessage());
        return null;
    }
}

function getLineItemDependentCReation($lineitem_id) {
    global $log, $adb;
    $sql = "SELECT schedule_date FROM `vtiger_pm_schedule_actual_schedule`
	where id = ?";
    $result = $adb->pquery($sql, array($lineitem_id));
    $dependent = [];
    while ($row = $adb->fetch_array($result)) {
        array_push(
            $dependent,
            $row['schedule_date']
        );
    }
    $log->debug("Exiting getLineItemDependent method ...");
    return $dependent;
}

function getAllLineItemsOfAssets($lineitem_id) {
    global $log, $adb;
    $sql = "SELECT asset_id_line FROM `vtiger_pm_schedule`
	where id = ?";
    $result = $adb->pquery($sql, array($lineitem_id));
    $dependent = [];
    while ($row = $adb->fetch_array($result)) {
        array_push(
            $dependent,
            $row['asset_id_line']
        );
    }
    $log->debug("Exiting getLineItemDependent method ...");
    return $dependent;
}
