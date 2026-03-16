<?php

include_once('include/utils/GeneralConfigUtils.php');

// Main function to calculate and update duration in the InOut module
function UpdateCountField($entityData) {

    $recordInfo = $entityData->{'data'};

    $id = $recordInfo['id'];
    $id = explode('x', $id)[1]; // Extract the record ID

    $start = $recordInfo['annostart_date']; // Start date
    $end = $recordInfo['aend_date']; // End date

    if (!empty($start) && !empty($end)) {
        $startDateTime = new DateTime($start);
        $endDateTime = new DateTime($end);
        $currentDate = new DateTime(); // Get the current date (only date, no time)

        // Convert dates to strings for comparison (YYYY-MM-DD format)
        $currentDateString = $currentDate->format('Y-m-d');
        $endDateString = $endDateTime->format('Y-m-d');

        // Calculate the difference in days (inclusive of start and end dates)
        $interval = $startDateTime->diff($endDateTime);
        $numberOfDays = $interval->days + 1; // Add 1 to include both start and end dates

        // Update the announcements_count field
        UpdateCount($id, $numberOfDays);

        // Update the active status dynamically based on the current date and end date
        if ($currentDateString > $endDateString) {
            // Mark as inactive if the current date is strictly after the end date
            MarkAsInactive($id);
        } else {
            // Mark as active if the current date is before or equal to the end date
            MarkAsActive($id);
        }
    } else {
        // Log or handle missing start or end date
        error_log("Start date or end date is missing for record ID: $id");
    }
}

// Function to update the announcements_count field
function UpdateCount($id, $numberOfDays) {
    global $adb;

    try {
        // Update the announcements_count field in the database
        $adb->pquery(
            "UPDATE vtiger_announcements SET anno_count = ? WHERE announcementsid = ?",
            [$numberOfDays, $id]
        );
    } catch (Exception $e) {
        error_log("Error updating anno_count for record ID $id: " . $e->getMessage());
    }
}

// Function to mark the record as inactive
function MarkAsInactive($id) {
    global $adb;

    try {
        // Update the annos_active field in the database to 0 (inactive)
        $adb->pquery(
            "UPDATE vtiger_announcements SET annos_active = ? WHERE announcementsid = ?",
            [0, $id]
        );
    } catch (Exception $e) {
        error_log("Error marking record ID $id as inactive: " . $e->getMessage());
    }
}

// Function to mark the record as active
function MarkAsActive($id) {
    global $adb;

    try {
        // Update the annos_active field in the database to 1 (active)
        $adb->pquery(
            "UPDATE vtiger_announcements SET annos_active = ? WHERE announcementsid = ?",
            [1, $id]
        );
    } catch (Exception $e) {
        error_log("Error marking record ID $id as active: " . $e->getMessage());
    }
}

?>
