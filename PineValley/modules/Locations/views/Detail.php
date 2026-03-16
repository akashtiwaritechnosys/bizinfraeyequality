<?php

class Locations_Detail_View extends Vtiger_Detail_View
{

	function __construct()
	{
		parent::__construct();
	}

	public function showModuleDetailView(Vtiger_Request $request)
	{
		$recordId = $request->get('record');
		$moduleName = $request->getModule();

		// Getting model to reuse it in parent 
		if (!$this->record) {
			// echo "sgsgs";
			// exit;
			$this->record = Vtiger_DetailView_Model::getInstance($moduleName, $recordId);
		}
		$recordModel = $this->record->getRecord();
		// echo "<pre>";
		// print_r($recordModel);
		// exit;
		$viewer = $this->getViewer($request);
		$viewer->assign('IMAGE_DETAILS', $recordModel->getImageDetails());
		// echo "<pre>";
		// print_r($recordModel->getImageDetails());
		// exit;


		return parent::showModuleDetailView($request);
	}
}
