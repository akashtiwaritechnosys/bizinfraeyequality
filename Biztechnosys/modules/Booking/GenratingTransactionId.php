<?php
include_once('include/utils/GeneralConfigUtils.php');
/**
 * Custom function to generate a transaction ID.
 */
function GenratingTransactionId($entity) {
    global $adb;

    $recordInfo = $entity->getData();
    $recordId = explode('x', $recordInfo['id'])[1];
    $moduleName = $entity->getModuleName();

    if ($moduleName != 'Booking') return;

    // Get approval status
    $result = $adb->pquery("SELECT booking_approval_status FROM vtiger_booking WHERE bookingid = ?", [$recordId]);
    $approvalStatus = $adb->query_result($result, 0, 'booking_approval_status');

    // Check if attachment exists for this record
    $attachmentCheck = $adb->pquery(
        "SELECT a.attachmentsid FROM vtiger_attachments a
        INNER JOIN vtiger_seattachmentsrel r ON a.attachmentsid = r.attachmentsid
        WHERE r.crmid = ? AND a.subject = ?",
        [$recordId, 'booking_paymentpic']
    );

    if ($approvalStatus == 'Accepted' && $adb->num_rows($attachmentCheck) > 0) {
        // Get latest transaction ID
        $transRes = $adb->pquery("SELECT MAX(CAST(transactionid AS UNSIGNED)) AS max_id FROM vtiger_booking");
        $maxId = $adb->query_result($transRes, 0, 'max_id');
        $nextId = $maxId ? str_pad((int)$maxId + 1, 3, '0', STR_PAD_LEFT) : '001';

        // Set and update
        $entity->set('transactionid', $nextId);
        $entity->set('transaction_status', 'Paid');
        $entity->set('booking_status', 'Payment Completed');

        $adb->pquery(
            "UPDATE vtiger_booking SET transactionid = ?, transaction_status = ?, booking_status = ? WHERE bookingid = ?",
            [$nextId, 'Paid', 'Payment Completed', $recordId]
        );
    }

    return;
}
