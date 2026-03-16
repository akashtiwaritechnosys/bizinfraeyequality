<?php
include_once('include/utils/GeneralConfigUtils.php');
/**
 * Custom function to update amenities status based on operating hours.
 */
function UpdateAmenitiesStatus($entity) {
    global $adb;

    $recordInfo = $entity->getData();

    $id = $recordInfo['id'];
    $id = explode('x', $id)[1]; 
    $moduleName = $entity->getModuleName();

    if ($moduleName != 'Amenities') {
        return;
    }

    $openingTime = $recordInfo['amenities_startingtime'];  
    $closingTime = $recordInfo['amenities_endingtime'];  

    if (empty($openingTime) || empty($closingTime)) {
        return;
    }
    
    // Get current time
    $currentTime = date('H:i:s');
    
    // Convert times to comparable format (seconds since midnight)
    $currentSeconds = timeToSeconds($currentTime);
    $openingSeconds = timeToSeconds($openingTime);
    $closingSeconds = timeToSeconds($closingTime);
    
    $status = ($currentSeconds >= $openingSeconds && $currentSeconds <= $closingSeconds) ? 'Open' : 'Closed';
    
    $entity->set('amenities_status', $status);
    
    $adb->pquery("UPDATE vtiger_amenities SET amenities_status = ? WHERE amenitiesid = ?", 
                array($status, $id));

    return;
}

/**
 * Helper function to convert time string to seconds since midnight
 */
function timeToSeconds($time) {
    $parts = explode(':', $time);
    
    $hours = isset($parts[0]) ? intval($parts[0]) : 0;
    $minutes = isset($parts[1]) ? intval($parts[1]) : 0;
    $seconds = isset($parts[2]) ? intval($parts[2]) : 0;
    
    return $hours * 3600 + $minutes * 60 + $seconds;
}
?>