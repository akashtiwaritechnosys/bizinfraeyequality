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

class PatrollingRoute extends Vtiger_CRMEntity {
	var $table_name = 'vtiger_patrollingroute';
	var $table_index = 'patrollingrouteid';

	/**
	 * Mandatory table for supporting custom fields.
	 */
	var $customFieldTable = array('vtiger_patrollingroutecf', 'patrollingrouteid');

	/**
	 * Mandatory for Saving, Include tables related to this module.
	 */
	var $tab_name = array(
		'vtiger_crmentity',
		'vtiger_pm_schedule',
		'vtiger_patrollingroute',
		'vtiger_patrollingroutecf'
	);

	/**
	 * Mandatory for Saving, Include tablename and tablekey columnname here.
	 */
	var $tab_name_index = array(
		'vtiger_crmentity' => 'crmid',
		'vtiger_pm_schedule' => 'id',
		'vtiger_patrollingroute' => 'patrollingrouteid',
		'vtiger_patrollingroutecf' => 'patrollingrouteid'
	);

	/**
	 * Mandatory for Listing (Related listview)
	 */
	var $list_fields = array(
		/* Format: Field Label => Array(tablename, columnname) */
		// tablename should not have prefix 'vtiger_'
		'Route No' => array('patrollingroute', 'route_no'),
		'Assigned To' => array('crmentity', 'smownerid')
	);
	var $list_fields_name = array(
		/* Format: Field Label => fieldname */
		'Route No' => 'route_no',
		'Assigned To' => 'assigned_user_id',
	);

	// Make the field link to detail view
	var $list_link_field = 'route_no';

	// For Popup listview and UI type support
	var $search_fields = array(
		/* Format: Field Label => Array(tablename, columnname) */
		// tablename should not have prefix 'vtiger_'
		'Route No' => array('patrollingroute', 'route_no'),
		'Assigned To' => array('vtiger_crmentity', 'assigned_user_id'),
	);
	var $search_fields_name = array(
		/* Format: Field Label => fieldname */
		'Route No' => 'route_no',
		'Assigned To' => 'assigned_user_id',
	);

	// For Popup window record selection
	var $popup_fields = array('route_no');

	// For Alphabetical search
	var $def_basicsearch_col = 'route_no';

	// Column value to use on detail view record text display
	var $def_detailview_recname = 'route_no';

	// Used when enabling/disabling the mandatory fields for the module.
	// Refers to vtiger_field.fieldname values.
	var $mandatory_fields = array('route_no', 'assigned_user_id');

	var $default_order_by = 'route_no';
	var $default_sort_order = 'ASC';

	/**
	 * Invoked when special actions are performed on the module.
	 * @param String Module name
	 * @param String Event Type
	 */
	function vtlib_handler($moduleName, $eventType) {
		global $adb;
		if ($eventType == 'module.postinstall') {
			// TODO Handle actions after this module is installed.
		} else if ($eventType == 'module.disabled') {
			// TODO Handle actions before this module is being uninstalled.
		} else if ($eventType == 'module.preuninstall') {
			// TODO Handle actions when this module is about to be deleted.
		} else if ($eventType == 'module.preupdate') {
			// TODO Handle actions before this module is updated.
		} else if ($eventType == 'module.postupdate') {
			// TODO Handle actions after this module is updated.
		}
	}

	function save_module($module) {
		global $onlyFromWeb;
		$onlyFromWeb = true;
		$total_year_cont = $this->column_fields['no_of_installments'];
		include_once('include/utils/IgClassUtils.php');
		IgClassUtils::saveLineDetailsEquipment1(
			$total_year_cont,
			$this->id,
			'PatrollingRoute'
		);
	}

	function insertIntoEntityTable($table_name, $module, $fileid = '') {
		//Ignore relation table insertions while saving of the record
		if ($table_name == 'vtiger_pm_schedule' || $table_name == 'vtiger_pm_schedule_actual_schedule') {
			return;
		}
		parent::insertIntoEntityTable($table_name, $module, $fileid);
	}
}
