<?php
include_once('include/utils/GeneralConfigUtils.php');
/**
 * Custom function to generate a transaction ID.
 */
function GenratingTransactionId($entity) {
       global $adb;

    // Get the record info from the entity
    $recordInfo = $entity->getData();

    // Extract the record ID and module name
    $id = $recordInfo['id'];
    $id = explode('x', $id)[1]; // Extract the numeric ID
    $moduleName = $entity->getModuleName();

    // Ensure this is for the correct module (PaymentDetail)
    if ($moduleName != 'PaymentDetail') {
        return;
    }

    // Check if 'pay_uploadpic' field is not empty
    // $payUploadPic = $recordInfo['pay_uploadpic'];
    // if (!empty($payUploadPic)) {
        // Generate the transaction ID only if 'pay_uploadpic' is not empty
        // Fetch the highest transaction ID
        $result = $adb->pquery("SELECT MAX(CAST(transactionid AS UNSIGNED)) AS max_id FROM vtiger_paymentdetail");
        $maxId = $adb->query_result($result, 0, 'max_id');

        // If there is no existing transaction ID, set it to '001'
        $nextId = $maxId ? str_pad((int)$maxId + 1, 3, '0', STR_PAD_LEFT) : '001';

        // Set the generated transaction ID in the current record's column fields
        $entity->set('transactionid', $nextId);

        // Update payment status to 'Paid' if 'pay_uploadpic' is not empty
        $entity->set('payment_status', 'Paid');

        // Update the database record with the new transaction ID and payment status
        $adb->pquery("UPDATE vtiger_paymentdetail SET transactionid = ?, payment_status = ? WHERE paymentdetailid = ?", array($nextId, 'Paid', $id));
    // }

    // Optionally, you can save the entity here if needed (not always required in workflows)
    // $entity->save();

    return;
}
?>