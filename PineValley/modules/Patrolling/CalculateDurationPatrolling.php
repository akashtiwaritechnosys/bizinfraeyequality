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
    // Validate input parameters
    if (empty($starttime) || empty($endtime)) {
        InsertDurationInPatrolling($id, "Missing time data");
        return;
    }

    // Create DateTime objects from time strings
    $startTime = DateTime::createFromFormat('H:i:s', $starttime);
    $endTime = DateTime::createFromFormat('H:i:s', $endtime);

    // Check if DateTime objects were created successfully
    if (!$startTime || !$endTime) {
        InsertDurationInPatrolling($id, "Invalid time format");
        return;
    }

    // Handle midnight wrap-around (when patrol crosses midnight)
    if ($startTime > $endTime) {
        $endTime->modify('+1 day');
    }

    // Calculate the difference
    $duration = $startTime->diff($endTime);
    
    // Extract hours, minutes, and seconds
    $hours = $duration->h;
    $minutes = $duration->i;
    $seconds = $duration->s;

    // Round up minutes if seconds >= 30
    if ($seconds >= 30) {
        $minutes++;
        if ($minutes >= 60) {
            $hours++;
            $minutes = 0;
        }
    }

    // Format duration text
    $durationText = formatDurationText($hours, $minutes);
    
    // Log the calculation for debugging (optional)
    error_log("Patrolling Duration Calculation - ID: $id, Start: $starttime, End: $endtime, Duration: $durationText");

    InsertDurationInPatrolling($id, $durationText);
}

// Helper function to format duration text consistently
function formatDurationText($hours, $minutes) {
    $durationText = '';
    
    if ($hours > 0) {
        $durationText .= "{$hours} hr";
        if ($hours > 1) {
            $durationText .= "s"; // Plural for hours
        }
        $durationText .= " ";
    }
    
    if ($minutes > 0) {
        $durationText .= "{$minutes} min";
        if ($minutes > 1) {
            $durationText .= "s"; // Plural for minutes
        }
    }
    
    // Handle edge case where duration is 0
    if (empty(trim($durationText))) {
        $durationText = "0 mins";
    }
    
    return trim($durationText);
}

// Function to update the duration in the database
function InsertDurationInPatrolling($id, $durationText) {
    global $adb;

    try {
        $query = "UPDATE vtiger_patrolling SET patrol_duration = ? WHERE patrollingid = ?";
        $result = $adb->pquery($query, array($durationText, $id));
        
        if (!$result) {
            error_log("Failed to update patrolling duration for ID: $id");
        }
    } catch (Exception $e) {
        error_log("Error updating patrolling duration: " . $e->getMessage());
    }
}

// Alternative function with more detailed time calculation (includes seconds in output)
function UpdateDurationPatrollingDetailed($id, $starttime, $endtime) {
    if (empty($starttime) || empty($endtime)) {
        InsertDurationInPatrolling($id, "Missing time data");
        return;
    }

    $startTime = DateTime::createFromFormat('H:i:s', $starttime);
    $endTime = DateTime::createFromFormat('H:i:s', $endtime);

    if (!$startTime || !$endTime) {
        InsertDurationInPatrolling($id, "Invalid time format");
        return;
    }

    if ($startTime > $endTime) {
        $endTime->modify('+1 day');
    }

    $duration = $startTime->diff($endTime);
    
    $hours = $duration->h;
    $minutes = $duration->i;
    $seconds = $duration->s;

    $durationText = '';
    if ($hours > 0) {
        $durationText .= "{$hours} hr ";
    }
    if ($minutes > 0) {
        $durationText .= "{$minutes} min ";
    }
    if ($seconds > 0) {
        $durationText .= "{$seconds} sec";
    }
    if (empty(trim($durationText))) {
        $durationText = "0 sec";
    }

    InsertDurationInPatrolling($id, trim($durationText));
}

?>