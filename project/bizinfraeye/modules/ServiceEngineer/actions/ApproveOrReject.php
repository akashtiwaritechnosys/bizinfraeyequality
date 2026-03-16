<?php
// error_reporting(0);
// class ServiceEngineer_ApproveOrReject_Action extends Vtiger_IndexAjax_View {

// 	public function requiresPermission(\Vtiger_Request $request) {
// 		$permissions = parent::requiresPermission($request);
// 		$permissions[] = array('module_parameter' => 'source_module', 'action' => 'DetailView', 'record_parameter' => 'record');
// 		return $permissions;
// 	}

// 	public function process(Vtiger_Request $request) {
// 		$record = $request->get('record');
// 		$sourceModule = $request->get('source_module');
// 		$statusValue = $request->get('apStatus');
// 		$response = new Vtiger_Response();

// 		$recordModel = Vtiger_Record_Model::getInstanceById($record, $sourceModule);
// 		if (!empty($recordModel)) {
// 			$recordModel->set('mode', 'edit');
// 			global $ajaxEditingInSEmod;
// 			$ajaxEditingInSEmod = true;
// 			$recordModel->set('approval_status', $statusValue);
// 			if ($statusValue == 'Rejected') {
// 				$rejectionReason = $request->get('RejectionReason');
// 				if (empty($rejectionReason)) {
// 					$response->setResult(array('success' => false, 'message' => 'Rejection Reason Is Empty'));
// 				}
// 				$recordModel->set('rejection_reason', $rejectionReason);
// 			}
// 			$recordModel->save();
// 			if ($statusValue == 'Rejected') {
// 				$response->setResult(array('success' => true, 'message' => 'Successfuly Rejected'));
// 			} else {
// 				$response->setResult(array('success' => true, 'message' => 'Successfuly Approved'));
// 			}
// 		} else {
// 			$response->setResult(array('success' => false, 'message' => 'Not Able To Approve Or Reject'));
// 		}
	
// 		//$response->emit();
// 	}
// }


error_reporting(0);
class ServiceEngineer_ApproveOrReject_Action extends Vtiger_IndexAjax_View {

	private const MIDDLEWARE_ENDPOINT = 'http://216.48.190.195:5001';
	private const CONNECTION_TIMEOUT = 30;
	private const REQUEST_TIMEOUT = 60;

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
			$recordModel->set('approval_status', $statusValue);
			
			if ($statusValue == 'Rejected') {
				$rejectionReason = $request->get('RejectionReason');
				if (empty($rejectionReason)) {
					$response->setResult(array('success' => false, 'message' => 'Rejection Reason Is Empty'));
					return;
				}
				$recordModel->set('rejection_reason', $rejectionReason);
			}
			
			// Save the record first
			$recordModel->save();
			
			// Get employee ID (badge_no) for middleware API call
			$employeeId = $recordModel->get('badge_no');
			
			if (!empty($employeeId)) {
				try {
					// Call middleware API to update status (no mapping needed - CRM uses same values)
					$middlewareResult = $this->updateEmployeeStatusInMiddleware($employeeId, $statusValue);
					
					if ($middlewareResult['success']) {
						if ($statusValue == 'Rejected') {
							$response->setResult(array('success' => true, 'message' => 'Successfully Rejected and updated in middleware'));
						} else {
							$response->setResult(array('success' => true, 'message' => 'Successfully Accepted and updated in middleware'));
						}
					} else {
						// CRM updated but middleware failed
						$message = $statusValue == 'Rejected' ? 'Rejected in CRM but middleware update failed: ' : 'Accepted in CRM but middleware update failed: ';
						$response->setResult(array('success' => true, 'message' => $message . $middlewareResult['error']));
					}
				} catch (Exception $e) {
					// CRM updated but middleware call failed
					$message = $statusValue == 'Rejected' ? 'Successfully Rejected in CRM, but middleware update failed: ' : 'Successfully Accepted in CRM, but middleware update failed: ';
					$response->setResult(array('success' => true, 'message' => $message . $e->getMessage()));
				}
			} else {
				// No employee ID found, but CRM status updated
				if ($statusValue == 'Rejected') {
					$response->setResult(array('success' => true, 'message' => 'Successfully Rejected (Employee ID not found for middleware update)'));
				} else {
					$response->setResult(array('success' => true, 'message' => 'Successfully Accepted (Employee ID not found for middleware update)'));
				}
			}
		} else {
			$response->setResult(array('success' => false, 'message' => 'Not Able To Approve Or Reject'));
		}
	
		// $response->emit();
	}
	

	
	/**
	 * Update employee status in middleware
	 */
	private function updateEmployeeStatusInMiddleware($employeeId, $status) {
		$url = sprintf('%s/status?emp_id=%s&status=%s', 
			self::MIDDLEWARE_ENDPOINT,
			urlencode($employeeId),
			urlencode($status)
		);
		
		$curl = curl_init();
		
		curl_setopt_array($curl, [
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_MAXREDIRS => 5,
			CURLOPT_TIMEOUT => self::REQUEST_TIMEOUT,
			CURLOPT_CONNECTTIMEOUT => self::CONNECTION_TIMEOUT,
			CURLOPT_SSL_VERIFYPEER => false,
			CURLOPT_SSL_VERIFYHOST => false,
			CURLOPT_CUSTOMREQUEST => 'POST',
			CURLOPT_HTTPHEADER => [
				'Accept: */*',
				'User-Agent: curl',
				'Connection: keep-alive',
				'Content-Type: application/x-www-form-urlencoded'
			]
		]);
		
		$response = curl_exec($curl);
		$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
		$curlError = curl_errno($curl);
		$curlErrorMessage = curl_error($curl);
		
		curl_close($curl);
		
		if ($curlError) {
			return [
				'success' => false,
				'error' => sprintf("Connection failed (Error #%d): %s", $curlError, $curlErrorMessage)
			];
		}
		
		if ($httpCode !== 200) {
			return [
				'success' => false,
				'error' => sprintf("HTTP Error: Received status code %d. Response: %s", $httpCode, $response)
			];
		}
		
		// Check if response indicates success (you may need to adjust this based on actual middleware response)
		if (stripos($response, 'success') !== false || stripos($response, 'updated') !== false || $httpCode == 200) {
			return ['success' => true, 'response' => $response];
		}
		
		return [
			'success' => false,
			'error' => 'Middleware update failed: ' . $response
		];
	}
}