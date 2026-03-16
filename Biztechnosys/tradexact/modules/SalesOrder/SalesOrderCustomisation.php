<?php

function handleSalesOrderCustomisation($entityData) {
    $date = date("dmY");
    global $adb;
    $updateSO = 'SELECT count(*) as count FROM `vtiger_crmentity`'
            . ' where DATE(createdtime) = CURDATE() AND setype = "SalesOrder" AND deleted = 0';
    $result = $adb->pquery($updateSO, array());
    $dataRow = $adb->fetchByAssoc($result, 0);
    $numberOfSOCreated = '';
    if(!empty($dataRow)){
        $numberOfSOCreated = (int)$dataRow['count'];
        if($numberOfSOCreated < 10 ){
            $numberOfSOCreated = '0' .$numberOfSOCreated;
        }
    } else {
        $numberOfSOCreated = '01';
    }
    $finalOrderSequence = $date.$numberOfSOCreated;
    $data = $entityData->{'data'};
    $recordIdWithwebserviceFormat = $data['id'];
    $recordId = explode('x',$recordIdWithwebserviceFormat);
    $recordId = $recordId[1];
    $updateSO = 'update vtiger_salesorder set custsalesordername = ? where salesorderid = ?';
    $adb->pquery($updateSO, array($finalOrderSequence,$recordId));
}
