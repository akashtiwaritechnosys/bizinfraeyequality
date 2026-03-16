<?php

class ServiceEngineer_Module_Model extends Vtiger_Module_Model {

    // public function getModuleBasicLinks() {
    //     return array();
    // }
    public function isMassEditEnabled() {
        return false;
    }

    public function isMassDeleteEnabled() {
        return false;
    }
    
	/**
	 * Function to check whether the module is summary view supported
	 * @return <Boolean> - true/false
	 */
	public function isSummaryViewSupported() {
		return false;
	}
}
