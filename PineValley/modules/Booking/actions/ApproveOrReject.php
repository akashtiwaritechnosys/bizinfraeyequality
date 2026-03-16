<?php
class Booking_ApproveOrReject_Action extends Vtiger_IndexAjax_View {

	public function requiresPermission(\Vtiger_Request $request) {
		$permissions = parent::requiresPermission($request);
		$permissions[] = array('module_parameter' => 'source_module', 'action' => 'DetailView', 'record_parameter' => 'record');
		return $permissions;
	}

	public function process(Vtiger_Request $request) {
        $record = $request->get('record');
        $sourceModule = $request->get('source_module');
        $statusValue = $request->get('apStatus');
        $response = new Vtiger_Response();
        $recordModel = Vtiger_Record_Model::getInstanceById($record, $sourceModule);
        
        if (!empty($recordModel)) {
            $recordModel->set('mode', 'edit');
            global $ajaxEditingInSEmod;
            $ajaxEditingInSEmod = true;
            $recordModel->set('booking_approval_status', $statusValue);
            
            if ($statusValue == 'Rejected') {
                // Get the rejection reason from the request
                $rejectionReason = $request->get('rejectionReason');
                
                // Uncomment and modify this line to properly decode the double-encoded value
                $rejectionReason = urldecode(urldecode($rejectionReason));
                
                // Add debugging to verify the value
                error_log("Decoded rejection reason: " . $rejectionReason);
                
                // Check if empty and return with error message
                if (empty($rejectionReason)) {
                    $response->setResult(array('success' => false, 'message' => 'Rejection Reason Is Empty'));
                    $response->emit();
                    return;
                }
                
                // Set the rejection reason
                $recordModel->set('rejection_reason', $rejectionReason);
            }
            
            // Save the record
            $recordModel->save();
            
            if ($statusValue == 'Rejected') {
                    // Force update the rejection reason directly to ensure it's saved
                    global $adb;
                    $adb->pquery(
                        "UPDATE vtiger_booking SET rejection_reason = ? WHERE bookingid = ?", 
                        array($rejectionReason, $record)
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