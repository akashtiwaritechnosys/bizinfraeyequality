<?php

include_once('include/utils/GeneralConfigUtils.php');

function CalculateWatertankStatus($entityData) {
   
    $recordInfo = $entityData->{'data'};

    $id = $recordInfo['id'];
    $id = explode('x', $id)[1];

    $wtStatus = $recordInfo['wt_statusinfo'];
    $wtChooseDate = $recordInfo['wtchoose_date'];
    $wtEndDate = $recordInfo['wtend_date'];
    $wtApprovalStatus = $recordInfo['wt_approval_status'];
    
    UpdateWatertankStatus($id, $wtChooseDate, $wtEndDate,$wtApprovalStatus);
}

function UpdateWatertankStatus($id, $wtChooseDate, $wtEndDate, $wtApprovalStatus) {
   
    $wtChooseDate = date_create($wtChooseDate);
    $wtChooseDate = date_format($wtChooseDate, "Y-m-d");

    $wtEndDate = date_create($wtEndDate);
    $wtEndDate = date_format($wtEndDate, "Y-m-d");

    $currentDate = date("Y-m-d");
    // echo $wtApprovalStatus;
    // $currentDate = new DateTime();
if($wtApprovalStatus == 'Accepted') {
    if ($wtChooseDate > $currentDate) {
        $wtStatus = "Initiated";
    } elseif ($wtChooseDate <= $currentDate && $wtEndDate >= $currentDate) {
        $wtStatus = "Ongoing";
    } elseif ($wtEndDate < $currentDate) {
        $wtStatus = "Expired";
    }
}
else{
    $wtStatus = "Approval pending";
}

    InsertDatabaseIN($wtStatus, $id);
}

function InsertDatabaseIN($wtStatus, $id) {
   
    global $adb;
    $query = "UPDATE vtiger_watertank SET wt_statusinfo = ? WHERE watertankid = ?";
    $adb->pquery($query, array($wtStatus, $id));
}

?>
