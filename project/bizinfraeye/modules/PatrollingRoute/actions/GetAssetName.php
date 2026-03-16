<?php

require_once('include/utils/GeneralUtils.php');
class PatrollingRoute_GetAssetName_Action extends Vtiger_Action_Controller {
    
	public function requiresPermission(\Vtiger_Request $request) {
		$permissions = parent::requiresPermission($request);
		$permissions[] = array('module_parameter' => 'source_module', 'action' => 'DetailView', 'record_parameter' => 'record');
		$permissions = [];
		return $permissions;
	}
 
	public function process(Vtiger_Request $request) {
		global $adb;
		$record = $request->get('record');
		$sourceModule = 'Assets';
		$response = new Vtiger_Response();
		$recordModel = Vtiger_Record_Model::getInstanceById($record, $sourceModule);
		$data = $recordModel->getData();		
		$response->setResult(array('success' => true, 'data' => array_map('decode_html', $data)));
        $response->emit();
    }
}
?>