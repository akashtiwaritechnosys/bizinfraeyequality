<?php
include_once('include/utils/GeneralConfigUtils.php');
/**
 * Custom function to generate a transaction ID.
 */
function ProcessRefund($entity) {
    global $adb;

    $recordInfo = $entity->getData();
    $recordId = explode('x', $recordInfo['id'])[1];
    $moduleName = $entity->getModuleName();

    if ($moduleName != 'Booking') return;

    // Get approval status
    $result = $adb->pquery("SELECT transaction_status FROM vtiger_booking WHERE bookingid = ?", [$recordId]);
    $transactionStatus = $adb->query_result($result, 0, 'transaction_status');

    // Check if attachment exists for this record
    $attachmentCheck = $adb->pquery(
        "SELECT a.attachmentsid FROM vtiger_attachments a
        INNER JOIN vtiger_seattachmentsrel r ON a.attachmentsid = r.attachmentsid
        WHERE r.crmid = ? AND a.subject = ?",
        [$recordId, 'booking_refundpic']
    );

    if ($transactionStatus == 'Refund in Progress' && $adb->num_rows($attachmentCheck) > 0) {

        $entity->set('booking_status', 'Refund Completed');
        $entity->set('transaction_status', 'Refunded');

        $adb->pquery(
            "UPDATE vtiger_booking SET  booking_status = ?,transaction_status = ? WHERE bookingid = ?",
            ['Refund Completed', 'Refunded', $recordId]
        );
    }

    return;
}
