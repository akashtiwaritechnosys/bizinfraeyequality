<?php
class Booking_ConfirmOrCancel_Action extends Vtiger_IndexAjax_View {

	public function requiresPermission(\Vtiger_Request $request) {
		$permissions = parent::requiresPermission($request);
		$permissions[] = array('module_parameter' => 'source_module', 'action' => 'DetailView', 'record_parameter' => 'record');
		return $permissions;
	}

	public function process(Vtiger_Request $request) {
        $record = $request->get('record');
        $sourceModule = $request->get('source_module');
        $statusValue = $request->get('confStatus');
        $response = new Vtiger_Response();
        $recordModel = Vtiger_Record_Model::getInstanceById($record, $sourceModule);
        
        if (!empty($recordModel)) {
            $recordModel->set('mode', 'edit');
            global $ajaxEditingInSEmod;
            $ajaxEditingInSEmod = true;
            $recordModel->set('booking_approval_status', $statusValue);
            
            if ($statusValue == 'Cancelled') {
                // Get the Cancellation reason from the request
                $cancellationReason = $request->get('cancellationReason');
                
                // Uncomment and modify this line to properly decode the double-encoded value
                $cancellationReason = urldecode(urldecode($cancellationReason));
                
                // Add debugging to verify the value
                error_log("Decoded Cancellation reason: " . $cancellationReason);
                
                // Check if empty and return with error message
                if (empty($cancellationReason)) {
                    $response->setResult(array('success' => false, 'message' => 'Cancellation Reason Is Empty'));
                    $response->emit();
                    return;
                }
                
                // Set the Cancellation reason
                $recordModel->set('cancellation_reason', $cancellationReason);
            }
            
            // Save the record
            $recordModel->save();
            
            if ($statusValue == 'Cancelled') {
                    // Force update the Cancellation reason directly to ensure it's saved
                    global $adb;
                    $adb->pquery(
                        "UPDATE vtiger_booking SET cancellation_reason = ? WHERE bookingid = ?", 
                        array($cancellationReason, $record)
                    );
                $response->setResult(array('success' => true, 'message' => 'Successfully Rejected'));
            } else {
                $response->setResult(array('success' => true, 'message' => 'Successfully Approved'));
            }
        } else {
            $response->setResult(array('success' => false, 'message' => 'Not Able To Approve Or Reject'));
        }
        
        $response->emit();
    }
}