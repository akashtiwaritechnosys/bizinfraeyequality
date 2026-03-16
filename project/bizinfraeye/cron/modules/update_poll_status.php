<?php
/**
 * Poll Status Update Cron Script for vTiger CRM 7.4
 * This script updates expired polls to inactive status
 * Run this script via cron every hour or as needed
 */

// Include vTiger configuration
chdir(dirname(__FILE__) . '/../');
include_once(dirname(__FILE__) . '/../../config.inc.php');
include_once(dirname(__FILE__) . '/../../include/database/PearDatabase.php');

// Initialize database connection
$adb = PearDatabase::getInstance();

// Get current date and time
$currentDate = date('Y-m-d');
$currentTime = date('H:i:s');

try {
    // Log start of process
    error_log("Poll status update cron started at " . date('Y-m-d H:i:s'));
    
    // Update polls where end date has completely passed
    $expiredQuery = "UPDATE vtiger_poll 
                     SET poll_status = '0' 
                     WHERE pollend_date < ? 
                     AND poll_status = '1'";
    
    $expiredResult = $adb->pquery($expiredQuery, array($currentDate));
    $expiredCount = $adb->getAffectedRowCount($expiredResult);
    
    // Update polls ending today but time has passed
    $todayExpiredQuery = "UPDATE vtiger_poll 
                          SET poll_status = '0' 
                          WHERE pollend_date = ? 
                          AND poll_end_timing IS NOT NULL 
                          AND poll_end_timing < ? 
                          AND poll_status = '1'";
    
    $todayExpiredResult = $adb->pquery($todayExpiredQuery, array($currentDate, $currentTime));
    $todayExpiredCount = $adb->getAffectedRowCount($todayExpiredResult);
    
    // Update polls ending today with no end time specified (assume end of day)
    $noTimeQuery = "UPDATE vtiger_poll 
                    SET poll_status = '0' 
                    WHERE pollend_date < ? 
                    AND (poll_end_timing IS NULL OR poll_end_timing = '') 
                    AND poll_status = '1'";
    
    $noTimeResult = $adb->pquery($noTimeQuery, array($currentDate));
    $noTimeCount = $adb->getAffectedRowCount($noTimeResult);
    
    $totalUpdated = $expiredCount + $todayExpiredCount + $noTimeCount;
    
    // Log results
    error_log("Poll status update completed: {$totalUpdated} polls updated to inactive status");
    
    // Optional: Send notification email to admin
    if ($totalUpdated > 0) {
        $message = "Poll Status Update Report\n";
        $message .= "Date: " . date('Y-m-d H:i:s') . "\n";
        $message .= "Total polls updated: {$totalUpdated}\n";
        $message .= "- Expired by date: {$expiredCount}\n";
        $message .= "- Expired by time today: {$todayExpiredCount}\n";
        $message .= "- Expired (no time specified): {$noTimeCount}\n";
        
        // Uncomment to send email notification
        // mail('admin@yourcompany.com', 'vTiger Poll Status Update', $message);
    }
    
    echo "Success: {$totalUpdated} polls updated\n";
    
} catch (Exception $e) {
    error_log("Error in poll status update cron: " . $e->getMessage());
    echo "Error: " . $e->getMessage() . "\n";
}

// Optional: Clean up old logs or perform maintenance
// You can add additional maintenance tasks here

?>