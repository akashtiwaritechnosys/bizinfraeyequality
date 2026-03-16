<?php
/***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

include_once 'modules/Vtiger/CRMEntity.php';

class ServiceEngineer extends Vtiger_CRMEntity {
	var $table_name = 'vtiger_serviceengineer';
	var $table_index= 'serviceengineerid';

	/**
	 * Mandatory table for supporting custom fields.
	 */
	var $customFieldTable = Array('vtiger_serviceengineercf', 'serviceengineerid');

	/**
	 * Mandatory for Saving, Include tables related to this module.
	 */
	var $tab_name = Array('vtiger_crmentity', 'vtiger_serviceengineer', 'vtiger_serviceengineercf');

	/**
	 * Mandatory for Saving, Include tablename and tablekey columnname here.
	 */
	var $tab_name_index = Array(
		'vtiger_crmentity' => 'crmid',
		'vtiger_serviceengineer' => 'serviceengineerid',
		'vtiger_serviceengineercf'=>'serviceengineerid');

	/**
	 * Mandatory for Listing (Related listview)
	 */
	var $list_fields = Array (

	);
	var $list_fields_name = Array (

	);

	// Make the field link to detail view
	var $list_link_field = 'service_engineer_name';

	// For Popup listview and UI type support
	var $search_fields = Array(

	);
	var $search_fields_name = Array (

	);

	// For Popup window record selection
	var $popup_fields = Array ('service_engineer_name');

	// For Alphabetical search
	var $def_basicsearch_col = 'service_engineer_name';

	// Column value to use on detail view record text display
	var $def_detailview_recname = 'service_engineer_name';

	// Used when enabling/disabling the mandatory fields for the module.
	// Refers to vtiger_field.fieldname values.
	var $mandatory_fields = Array('service_engineer_name','assigned_user_id');

	var $default_order_by = 'service_engineer_name';
	var $default_sort_order='ASC';

	function ServiceEngineer() {
		$this->log =LoggerManager::getLogger('ServiceEngineer');
		$this->db = PearDatabase::getInstance();
		$this->column_fields = getColumnFields('ServiceEngineer');
	}
	
	/**
	 * Override the save method to include badge_no generation.
	 */
	public function save($mode = '') {

		$this->syncUserStatus();
		// Call the parent save method to perform the usual saving process
		parent::save($mode);

		// Generate and set the badge_no if it's a new record
		// if ($this->id && empty($this->column_fields['badge_no'])) { // Use $this->id to check if it's a new record
		// 	$this->generateBadgeNo();
		// }
		if ($this->id && empty($this->column_fields['user_password']) && empty($this->column_fields['confirm_password'])) { // Use $this->id to check if it's a new record
			$this->generatePassword();
		}
	}

	/**
	 * Generate and set the badge number for the service engineer.
	 */
	// protected function generateBadgeNo() {
	// 	// Generate the badge number based on the record ID
	// 	$badgeNo = 'Infra' . $this->id;

	// 	// Update the badge_no field in the database
	// 	$this->db->pquery("UPDATE vtiger_serviceengineer SET badge_no = ? WHERE serviceengineerid = ?", array($badgeNo, $this->id));

	// 	// Set the badge_no in the column fields to reflect the change
	// 	$this->column_fields['badge_no'] = $badgeNo;
	// }
	/**
     * Generate and set the password for the service engineer.
     */
    protected function generatePassword() {
        // Generate the password based on the record ID
        $password = 'Infra' . $this->id;
    
        // Update the user_password and confirm_password fields in the database
        $this->db->pquery(
            "UPDATE vtiger_serviceengineer SET user_password = ?, confirm_password = ? WHERE serviceengineerid = ?", 
            array($password, $password, $this->id)
        );
    
        // Set the user_password and confirm_password in the column fields to reflect the change
        $this->column_fields['user_password'] = $password;
        $this->column_fields['confirm_password'] = $password;
    }

	/**
	* Invoked when special actions are performed on the module.
	* @param String Module name
	* @param String Event Type
	*/
	function vtlib_handler($moduleName, $eventType) {
 		if($eventType == 'module.postinstall') {
 			//Enable ModTracker for the module
 			static::enableModTracker($moduleName);
			//Create Related Lists
			static::createRelatedLists();
		} else if($eventType == 'module.disabled') {
			// Handle actions before this module is being uninstalled.
		} else if($eventType == 'module.preuninstall') {
			// Handle actions when this module is about to be deleted.
		} else if($eventType == 'module.preupdate') {
			// Handle actions before this module is updated.
		} else if($eventType == 'module.postupdate') {
			//Create Related Lists
			static::createRelatedLists();
		}
 	}
	
	/**
	 * Enable ModTracker for the module
	 */
	public static function enableModTracker($moduleName)
	{
		include_once 'vtlib/Vtiger/Module.php';
		include_once 'modules/ModTracker/ModTracker.php';
			
		//Enable ModTracker for the module
		$moduleInstance = Vtiger_Module::getInstance($moduleName);
		ModTracker::enableTrackingForModule($moduleInstance->getId());
	}
	
	protected static function createRelatedLists()
	{
		include_once('vtlib/Vtiger/Module.php');	

	}

	  /**
     * Sync the status of the service engineer with their user account
     */
    protected function syncUserStatus() {
        global $adb;
       
        $serviceEngineerStatus = $this->column_fields['serv_eng_pre_status'];
        $badgeNo = $this->column_fields['badge_no'];
       
        // Only proceed if status is set to Active or Inactive
        if ($serviceEngineerStatus == 'Active' || $serviceEngineerStatus == 'Inactive') {
            // Find user with this badge number
            $userQuery = "SELECT id FROM vtiger_users WHERE user_name = ?";
            $userResult = $adb->pquery($userQuery, array($badgeNo));
           
            if ($adb->num_rows($userResult) > 0) {
                $userId = $adb->query_result($userResult, 0, 'id');
               
                // Update user status based on service engineer status
                $userStatus = ($serviceEngineerStatus == 'Active') ? 'Active' : 'Inactive';
               
                $updateQuery = "UPDATE vtiger_users SET status = ? WHERE id = ?";
                $adb->pquery($updateQuery, array($userStatus, $userId));
            }
        }
    }

}