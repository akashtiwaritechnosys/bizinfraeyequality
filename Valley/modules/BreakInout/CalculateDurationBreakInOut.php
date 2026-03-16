<?php

include_once('include/utils/GeneralConfigUtils.php');

// Main function to calculate and update duration in the InOut module
function CalculateDurationBreakInOut($entityData) {

    $recordInfo = $entityData->{'data'};

    $id = $recordInfo['id'];
    $id = explode('x', $id)[1];

    $allowIn = $recordInfo['break_in_time']; // Time the user was allowed in
    $allowOut = $recordInfo['break_out_time']; // Time the user was allowed out

    UpdateDurationInOut($id, $allowIn, $allowOut);
}

// Function to calculate duration and update in database
function UpdateDurationInOut($id, $allowIn, $allowOut) {

    // Convert allowin and allowout to DateTime objects
    $startTime = DateTime::createFromFormat('H:i:s', $allowIn); // Expected format: HH:mm:ss
    $endTime = DateTime::createFromFormat('H:i:s', $allowOut); // Expected format: HH:mm:ss

    if ($startTime && $endTime) {
        // Calculate duration
        $duration = $startTime->diff($endTime);
        $hours = $duration->h;
        $minutes = $duration->i;

        // Format duration text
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

        // Save the calculated duration in the database
        InsertDurationInDatabase($id, $durationText);
    } else {
        // Handle invalid time format
        InsertDurationInDatabase($id, "Invalid time format");
    }
}

// Function to update the duration in the database
function InsertDurationInDatabase($id, $durationText) {
    global $adb;

    $query = "UPDATE vtiger_breakinout SET break_duration = ? WHERE breakinoutid = ?";
    $adb->pquery($query, array($durationText, $id));
}

?>
