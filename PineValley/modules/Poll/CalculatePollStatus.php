<?php

include_once('include/utils/GeneralConfigUtils.php');

function CalculatePollStatus($entityData)
{
    $recordInfo = $entityData->{'data'};

    $id = $recordInfo['id'];
    $id = explode('x', $id)[1];

    $pollType = $recordInfo['poll_type'];
    $pollStartDate = $recordInfo['pollstart_date'];
    $pollEndDate = $recordInfo['pollend_date'];
    $pollStartTiming = $recordInfo['poll_image_starttime'];
    $pollEndTiming = $recordInfo['poll_image_endtime'];

    // Calculate the appropriate poll status
    $pollStatus = UpdatePollStatus($id, $pollType, $pollStartDate, $pollEndDate, $pollStartTiming, $pollEndTiming);
    
    // Update the database with the calculated status
    InsertDatabaseIN($pollStatus, $id);
    
    // // NEW: Mark this poll for cron monitoring by setting last_status_check
    // markPollForCronMonitoring($id);
}

function UpdatePollStatus($id, $pollType, $pollStartDate, $pollEndDate, $pollStartTiming, $pollEndTiming)
{
    // Set timezone to Asia/Kolkata to ensure consistent datetime handling
    date_default_timezone_set('Asia/Kolkata');
    

    // Format start date and time with timezone handling
    $pollStartDateObj = date_create($pollStartDate, new DateTimeZone('Asia/Kolkata'));
    $pollStartDate = date_format($pollStartDateObj, "Y-m-d");

    // Format end date and time with timezone handling
    $pollEndDateObj = date_create($pollEndDate, new DateTimeZone('Asia/Kolkata'));
    $pollEndDate = date_format($pollEndDateObj, "Y-m-d");

    // Get current date and time in Asia/Kolkata timezone
    $currentDateTime = date("Y-m-d H:i:s");


    $pollStatus = 'Upcoming'; // Default to Upcoming

    // Check poll type and calculate status accordingly
    if (strtolower($pollType) == 'normal') {
        $pollStatus = calculateNormalPollStatus($pollStartDate, $pollEndDate, $currentDateTime);
    } elseif (strtolower($pollType) == 'election') {
        $pollStatus = calculateElectionPollStatus($pollStartDate, $pollEndDate, $pollStartTiming, $pollEndTiming, $currentDateTime);
    }

    return $pollStatus;
}

function calculateNormalPollStatus($pollStartDate, $pollEndDate, $currentDateTime)
{
    // For normal polls, only consider dates
    $pollStartDateTime = $pollStartDate . ' 00:00:00';

    // If start and end dates are the same, end at 11:59 PM
    if ($pollStartDate == $pollEndDate) {
        $pollEndDateTime = $pollEndDate . ' 23:59:59';
    } else {
        $pollEndDateTime = $pollEndDate . ' 23:59:59';
    }

    // Convert to timestamps for comparison
    $startTimestamp = strtotime($pollStartDateTime);
    $endTimestamp = strtotime($pollEndDateTime);
    $currentTimestamp = strtotime($currentDateTime);

    // Determine status based on current time
    if ($currentTimestamp < $startTimestamp) {
        return 'Upcoming';
    } elseif ($currentTimestamp >= $startTimestamp && $currentTimestamp <= $endTimestamp) {
        return 'Started';
    } else {
        return 'Ended';
    }
}

function calculateElectionPollStatus($pollStartDate, $pollEndDate, $pollStartTiming, $pollEndTiming, $currentDateTime)
{
    
    // Handle empty timing values - set defaults
    if (empty($pollStartTiming) || $pollStartTiming == '' || $pollStartTiming == null) {
        $pollStartTiming = '00:00:00';
    }
    if (empty($pollEndTiming) || $pollEndTiming == '' || $pollEndTiming == null) {
        $pollEndTiming = '23:59:59';
    }

    if (strlen($pollStartTiming) == 5) { 
        $pollStartTiming .= ':00';
    }
    if (strlen($pollEndTiming) == 5) {
        $pollEndTiming .= ':00';
    }


    $pollStartDateTime = $pollStartDate . ' ' . $pollStartTiming;
    
    // Combine poll end date and time
    $pollEndDateTime = $pollEndDate . ' ' . $pollEndTiming;

    // Convert to timestamps for comparison
    $startTimestamp = strtotime($pollStartDateTime);
    $endTimestamp = strtotime($pollEndDateTime);
    $currentTimestamp = strtotime($currentDateTime);


    // Validate timestamps
    if ($startTimestamp === false || $endTimestamp === false || $currentTimestamp === false) {
        return 'Upcoming'; // Default to upcoming if there's an error
    }

    // Determine status based on current time
    if ($currentTimestamp < $startTimestamp) {

        return 'Upcoming';
    } elseif ($currentTimestamp >= $startTimestamp && $currentTimestamp <= $endTimestamp) {

        return 'Started';
    } else {

        return 'Ended';
    }
}

function InsertDatabaseIN($pollStatus, $id)
{
    global $adb;
    
    // Update the poll status in the database
    $updateQuery = "UPDATE vtiger_poll SET poll_status = ? WHERE pollid = ?";
    $result = $adb->pquery($updateQuery, array($pollStatus, $id));
    

    return $result;
}

// NEW FUNCTION: Mark poll for cron monitoring
function markPollForCronMonitoring($pollId)
{
    global $adb;
    
    // Add or update a timestamp to track when this poll was last checked
    // This helps cron job identify which polls need monitoring
    $currentTime = date('Y-m-d H:i:s');
    
    // First check if the column exists, if not, this will just fail silently
    $updateQuery = "UPDATE vtiger_poll SET last_status_check = ? WHERE pollid = ?";
    $result = $adb->pquery($updateQuery, array($currentTime, $pollId));
    
    // If the above fails because column doesn't exist, we can use an alternative approach
    // by maintaining a separate tracking table or using existing fields
}