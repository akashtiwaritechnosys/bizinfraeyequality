<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

include_once 'modules/Vtiger/CRMEntity.php';

class PaymentDetail extends Vtiger_CRMEntity {
	var $table_name = 'vtiger_paymentdetail';
	var $table_index= 'paymentdetailid';

	/**
	 * Mandatory table for supporting custom fields.
	 */
	var $customFieldTable = Array('vtiger_paymentdetailcf', 'paymentdetailid');

	/**
	 * Mandatory for Saving, Include tables related to this module.
	 */
	var $tab_name = Array('vtiger_crmentity', 'vtiger_paymentdetail', 'vtiger_paymentdetailcf');

	/**
	 * Mandatory for Saving, Include tablename and tablekey columnname here.
	 */
	var $tab_name_index = Array(
		'vtiger_crmentity' => 'crmid',
		'vtiger_paymentdetail' => 'paymentdetailid',
		'vtiger_paymentdetailcf'=>'paymentdetailid');

	/**
	 * Mandatory for Listing (Related listview)
	 */
	var $list_fields = Array (
		/* Format: Field Label => Array(tablename, columnname) */
		// tablename should not have prefix 'vtiger_'
		'Month' => Array('paymentdetail', 'payfor_month'),
		'Assigned To' => Array('crmentity','smownerid')
	);
	var $list_fields_name = Array (
		/* Format: Field Label => fieldname */
		'Month' => 'payfor_month',
		'Assigned To' => 'assigned_user_id',
	);

	// Make the field link to detail view
	var $list_link_field = 'payfor_month';

	// For Popup listview and UI type support
	var $search_fields = Array(
		/* Format: Field Label => Array(tablename, columnname) */
		// tablename should not have prefix 'vtiger_'
		'Month' => Array('paymentdetail', 'payfor_month'),
		'Assigned To' => Array('vtiger_crmentity','assigned_user_id'),
	);
	var $search_fields_name = Array (
		/* Format: Field Label => fieldname */
		'Month' => 'payfor_month',
		'Assigned To' => 'assigned_user_id',
	);

	// For Popup window record selection
	var $popup_fields = Array ('payfor_month');

	// For Alphabetical search
	var $def_basicsearch_col = 'payfor_month';

	// Column value to use on detail view record text display
	var $def_detailview_recname = 'payfor_month';

	// Used when enabling/disabling the mandatory fields for the module.
	// Refers to vtiger_field.fieldname values.
	var $mandatory_fields = Array('payfor_month','assigned_user_id');

	var $default_order_by = 'payfor_month';
	var $default_sort_order='ASC';
    // public function save($mode = '') {
    //     // Generate transactionid before saving if it's an update and transactionid is empty
    //     if ($this->id && empty($this->column_fields['transactionid'])) {
    //         $this->generateTransactionId();
    //     }

    //     // Call the parent save method to perform the usual saving process
    //     parent::save($mode);
    // }
    
    // /**
    //  * Generate and set the transaction ID for the record.
    //  */
    // protected function generateTransactionId() {
    //     // Fetch the highest transaction ID from the database
    //     $result = $this->db->pquery("SELECT MAX(CAST(transactionid AS UNSIGNED)) AS max_id FROM vtiger_paymentdetail");
    //     $maxId = $this->db->query_result($result, 0, 'max_id');
    
    //     // Generate the next transaction ID
    //     $nextId = str_pad((int)$maxId + 1, 3, '0', STR_PAD_LEFT);
    
    //     // Set the new transaction ID in the column fields and update the database
    //     $this->db->pquery("UPDATE vtiger_paymentdetail SET transactionid = ? WHERE paymentdetailid = ?", array($nextId, $this->id));
    //     $this->column_fields['transactionid'] = $nextId;
    // }



	/**
	* Invoked when special actions are performed on the module.
	* @param String Module name
	* @param String Event Type
	*/
	function vtlib_handler($moduleName, $eventType) {
		global $adb;
 		if($eventType == 'module.postinstall') {
			// TODO Handle actions after this module is installed.
		} else if($eventType == 'module.disabled') {
			// TODO Handle actions before this module is being uninstalled.
		} else if($eventType == 'module.preuninstall') {
			// TODO Handle actions when this module is about to be deleted.
		} else if($eventType == 'module.preupdate') {
			// TODO Handle actions before this module is updated.
		} else if($eventType == 'module.postupdate') {
			// TODO Handle actions after this module is updated.
		}
 	}
}