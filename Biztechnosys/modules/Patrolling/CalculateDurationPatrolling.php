<?php

include_once('include/utils/GeneralConfigUtils.php');

// Main function to calculate and update duration in the Patrolling module
function CalculateDurationPatrolling($entityData) {

    $recordInfo = $entityData->{'data'};

    $id = $recordInfo['id'];
    $id = explode('x', $id)[1];

    $starttime = $recordInfo['starttime']; // Patrolling start time
    $endtime = $recordInfo['endtime'];     // Patrolling end time

    UpdateDurationPatrolling($id, $starttime, $endtime);
}

// Function to calculate duration and update in database
function UpdateDurationPatrolling($id, $starttime, $endtime) {

    $startTime = DateTime::createFromFormat('H:i:s', $starttime);
    $endTime = DateTime::createFromFormat('H:i:s', $endtime);

    if ($startTime && $endTime) {

        // Handle midnight wrap-around
        if ($startTime > $endTime) {
            $endTime->modify('+1 day');
        }

        $duration = $startTime->diff($endTime);
        $hours = $duration->h;
        $minutes = $duration->i;

        $durationText = '';
        if ($hours > 0) {
            $durationText .= "{$hours} hr ";
        }
        if ($minutes > 0) {
            $durationText .= "{$minutes} min";
        }
        if (empty($durationText)) {
            $durationText = "0 min";
        }

        InsertDurationInPatrolling($id, trim($durationText));
    } else {
        InsertDurationInPatrolling($id, "Invalid time format");
    }
}

// Function to update the duration in the database
function InsertDurationInPatrolling($id, $durationText) {
    global $adb;

    $query = "UPDATE vtiger_patrolling SET patrol_duration = ? WHERE patrollingid = ?";
    $adb->pquery($query, array($durationText, $id));
}

?>