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

class Owner extends Vtiger_CRMEntity {
	var $table_name = 'vtiger_owner';
	var $table_index= 'ownerid';

	/**
	 * Mandatory table for supporting custom fields.
	 */
	var $customFieldTable = Array('vtiger_ownercf', 'ownerid');

	/**
	 * Mandatory for Saving, Include tables related to this module.
	 */
	var $tab_name = Array('vtiger_crmentity', 'vtiger_owner', 'vtiger_ownercf');

	/**
	 * Mandatory for Saving, Include tablename and tablekey columnname here.
	 */
	var $tab_name_index = Array(
		'vtiger_crmentity' => 'crmid',
		'vtiger_owner' => 'ownerid',
		'vtiger_ownercf'=>'ownerid');

	/**
	 * Mandatory for Listing (Related listview)
	 */
	var $list_fields = Array (
		/* Format: Field Label => Array(tablename, columnname) */
		// tablename should not have prefix 'vtiger_'
		'Name' => Array('owner', 'owntenant_name'),
		'Assigned To' => Array('crmentity','smownerid')
	);
	var $list_fields_name = Array (
		/* Format: Field Label => fieldname */
		'Name' => 'owntenant_name',
		'Assigned To' => 'assigned_user_id',
	);

	// Make the field link to detail view
	var $list_link_field = 'owntenant_name';

	// For Popup listview and UI type support
	var $search_fields = Array(
		/* Format: Field Label => Array(tablename, columnname) */
		// tablename should not have prefix 'vtiger_'
		'Name' => Array('owner', 'owntenant_name'),
		'Assigned To' => Array('vtiger_crmentity','assigned_user_id'),
	);
	var $search_fields_name = Array (
		/* Format: Field Label => fieldname */
		'Name' => 'owntenant_name',
		'Assigned To' => 'assigned_user_id',
	);

	// For Popup window record selection
	var $popup_fields = Array ('owntenant_name');

	// For Alphabetical search
	var $def_basicsearch_col = 'owntenant_name';

	// Column value to use on detail view record text display
	var $def_detailview_recname = 'owntenant_name';

	// Used when enabling/disabling the mandatory fields for the module.
	// Refers to vtiger_field.fieldname values.
	var $mandatory_fields = Array('owntenant_name','assigned_user_id');

	var $default_order_by = 'owntenant_name';
	var $default_sort_order='ASC';

	/**
	 * Override the save method to include badge_no generation.
	 */
	public function save($mode = '') {
		// Call the parent save method to perform the usual saving process
		parent::save($mode);

		 // Sync with user status if this record has a status value
        $this->syncUserStatus();

		// Generate and set the badge_no if it's a new record
		if ($this->id && empty($this->column_fields['badge_no'])) { // Use $this->id to check if it's a new record
			$this->generateBadgeNo();
		}
		if($this->id && empty($this->column_fields['owntenant_password']))
		{
			$this->generatePassword();
		}
	}

	 /**
     * Sync the status of the service engineer with their user account
     */
    protected function syncUserStatus() {
        global $adb;
       
        $ownerStatus = $this->column_fields['owntenant_status'];
        $badgeNo = $this->column_fields['badge_no'];
       
        // Only proceed if status is set to Active or Inactive
        if ($ownerStatus == 'Active' || $ownerStatus == 'Inactive') {
            // Find user with this badge number
            $userQuery = "SELECT id FROM vtiger_users WHERE user_name = ?";
            $userResult = $adb->pquery($userQuery, array($badgeNo));
           
            if ($adb->num_rows($userResult) > 0) {
                $userId = $adb->query_result($userResult, 0, 'id');
               
                // Update user status based on service engineer status
                $userStatus = ($ownerStatus == 'Active') ? 'Active' : 'Inactive';
               
                $updateQuery = "UPDATE vtiger_users SET status = ? WHERE id = ?";
                $adb->pquery($updateQuery, array($userStatus, $userId));
            }
        }
    }
	/**
	 * Generate and set the badge number for the service engineer.
	 */
	protected function generateBadgeNo() {
		// Generate the badge number based on the record ID
		$badgeNo = 'Owntenant' . $this->id;

		// Update the badge_no field in the database
		$this->db->pquery("UPDATE vtiger_owner SET badge_no = ? WHERE ownerid = ?", array($badgeNo, $this->id));

		// Set the badge_no in the column fields to reflect the change
		$this->column_fields['badge_no'] = $badgeNo;
	}
	protected function generatePassword() {
		// Generate the badge number based on the record ID
		$password = 'RES' . $this->id;

		// Update the badge_no field in the database
		$this->db->pquery("UPDATE vtiger_owner SET owntenant_password = ? WHERE ownerid = ?", array($password, $this->id));

		// Set the badge_no in the column fields to reflect the change
		$this->column_fields['owntenant_password'] = $password;
	}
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