<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

class Accounts_GetStatement_View extends Vtiger_Index_View {

	public function requiresPermission(\Vtiger_Request $request) {
		$permissions = parent::requiresPermission($request);
		$permissions[] = array('module_parameter' => 'module', 'action' => 'DetailView', 'record_parameter' => 'record');
		$permissions[] = array('module_parameter' => 'module', 'action' => 'GetStatement', 'record_parameter' => 'record');
		return $permissions;
	}

	function process(Vtiger_Request $request) {
		global $adb;
		$currentUserPriviligeModel = Users_Privileges_Model::getCurrentUserPrivilegesModel();

		$viewer = $this->getViewer($request);
		$recordId = $request->get('record');
		$fromdate = $request->get('fromdate');
		$todate = $request->get('todate');
		$fdate=date('Y-m-d',strtotime($fromdate));
        $tdate=date('Y-m-d',strtotime($todate));
		$moduleName = $request->getModule();

		$squery=$adb->pquery("SELECT trans_date,transactions,trans_related_to,details,payment_recieved,balance,invoice_raised FROM vtiger_accountstatements where related_to='$recordId'");
		/*$squery=$adb->pquery("SELECT trans_date,transactions,trans_related_to,details,payment_recieved,balance,invoice_raised FROM vtiger_accountstatements where related_to='$recordId' AND trans_date between '$fdate' and '$tdate'");*/
        $totalrow=$adb->num_rows($squery);

        if($totalrow <= 0)
        {
        	$msg="No Data Found...!!!";
        }
      

		$recordModel = Vtiger_Record_Model::getInstanceById($recordId);
        $imageDetails = $recordModel->getImageDetails();
        if(count($imageDetails)) {
            $imageAttachmentId = $imageDetails[0]['id'];
            $viewer->assign('IMAGE_ATTACHMENT_ID', $imageAttachmentId);
        }
		$moduleModel = $recordModel->getModule();
		
		$viewer->assign('MODULE', $moduleName);
		$viewer->assign('USER_MODEL', Users_Record_Model::getCurrentUserModel());
		$viewer->assign('CURRENT_USER_PRIVILEGE', $currentUserPriviligeModel);
		$viewer->assign('RECORD', $recordModel);
		$viewer->assign('MSG', $msg);
		
		$viewer->view('GetStatement.tpl', $moduleName);
	}
}