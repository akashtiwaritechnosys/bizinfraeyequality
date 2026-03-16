<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

// class ServiceEngineer_DeleteAjax_Action extends Vtiger_Delete_Action {

// 	public function process(Vtiger_Request $request) {
// 		$moduleName = $request->getModule();
// 		$recordId = $request->get('record');

// 		$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
// 		$recordModel->delete();

// 		$cvId = $request->get('viewname');
// 		deleteRecordFromDetailViewNavigationRecords($recordId, $cvId, $moduleName);
// 		$response = new Vtiger_Response();
// 		$response->setResult(array('viewname'=>$cvId, 'module'=>$moduleName));
// 		$response->emit();
// 	}
// }


class ServiceEngineer_DeleteAjax_Action extends Vtiger_Delete_Action {

	private const MIDDLEWARE_ENDPOINT = 'http://216.48.190.195:5001';
	private const CONNECTION_TIMEOUT = 30;
	private const REQUEST_TIMEOUT = 60;

	public function process(Vtiger_Request $request) {
		$moduleName = $request->getModule();
		$recordId = $request->get('record');

		$recordModel = Vtiger_Record_Model::getInstanceById($recordId, $moduleName);
		
		// Get employee ID (badge_no) before deleting the record
		$employeeId = $recordModel->get('badge_no');
		
		// Delete the record from CRM
		$recordModel->delete();

		$cvId = $request->get('viewname');
		deleteRecordFromDetailViewNavigationRecords($recordId, $cvId, $moduleName);

		// Call middleware API to delete face data if employee ID exists
		if (!empty($employeeId)) {
			try {
				$middlewareResult = $this->deleteFaceFromMiddleware($employeeId);
				
				if (!$middlewareResult['success']) {
					// Log the error but don't fail the main delete operation
					error_log("Middleware face deletion failed for employee ID: $employeeId. Error: " . $middlewareResult['error']);
				}
			} catch (Exception $e) {
				// Log the error but don't fail the main delete operation
				error_log("Exception during middleware face deletion for employee ID: $employeeId. Error: " . $e->getMessage());
			}
		}

		$response = new Vtiger_Response();
		$response->setResult(array('viewname'=>$cvId, 'module'=>$moduleName));
		$response->emit();
	}
	
	/**
	 * Delete face data from middleware
	 */
	private function deleteFaceFromMiddleware($employeeId) {
		$url = sprintf('%s/delete?emp_id=%s', 
			self::MIDDLEWARE_ENDPOINT,
			urlencode($employeeId)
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
		if (stripos($response, 'success') !== false || stripos($response, 'deleted') !== false || $httpCode == 200) {
			return ['success' => true, 'response' => $response];
		}
		
		return [
			'success' => false,
			'error' => 'Middleware deletion failed: ' . $response
		];
	}
}