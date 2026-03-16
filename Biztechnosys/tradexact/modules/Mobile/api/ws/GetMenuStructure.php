<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/
include_once dirname(__FILE__ , 4).'\Settings\MenuEditor\models\module.php';
class Mobile_WS_GetMenuStructure extends Mobile_WS_Controller {
	
	function process(Mobile_API_Request $request) {
		$groupings = Settings_MenuEditor_Module_Model::getAllVisibleModules();
		foreach($groupings as $key => $value){
			foreach($value as $key2 => $moduleInfo){
				$groupings[$key][$key2]->{'title'} = vtranslate($moduleInfo->{'label'},$key2);
				$groupings[$key][$key2]->{'url'} = '/'.strtolower($moduleInfo->{'label'});
				$groupings[$key][$key2]->{'icon'} = 'aica_'.strtolower($moduleInfo->{'label'});
			}
		}
		$quotesAndServoices = [];
		$toArray = [];
		foreach ($groupings as $key => $value){

			if($key == 'MARKETING' || $key == 'SALES' || $key == 'INVENTORY' || $key == 'SUPPORT' || $key == 'SETTINGS'){
					if($key == 'SALES'){
						foreach($value as $key2 => $value2){
							if($value2->{'name'} == 'Quotes' || $value2->{'name'} == 'Services'){
								array_push($quotesAndServoices,$value2);
								continue;
							}
						}
					}
			    	continue;
			}
			$toArray1 = [];
			$arr = [];
			foreach($value as $key2 => $value2){

				if($value2->{'name'} == 'Quotes' || $value2->{'name'} == 'Services'){
					array_push($quotesAndServoices,$value2);
					continue;
				}
				if( $value2->{'name'} == 'Services'){
					array_push($quotesAndServoices,$value2);
					continue;
				}
				array_push($arr,$value2);
			}
            $toArray1['menu'] = $arr;
			$toArray1['menuname'] = $key;
			$toArray1['iconName'] = $this->getGroupingIconName($key);
			array_push($toArray,$toArray1);
        }
		
	
		$toArray1 = [];
		$toArray1['menu'] = $quotesAndServoices;
		$toArray1['menuname'] = "SETTINGS";
		$toArray1['iconName'] = $this->getGroupingIconName('SETTINGS');
		array_push($toArray,$toArray1);

		$resp['structure'] = $toArray;
		$response = new Mobile_API_Response();
		$response->setResult($resp);
        return $response;
	}

	function getGroupingIconName($group){

		switch($group){
			case 'PROJECT':
				return 'c-sidebar-nav-icon fas fa-sticky-note';
			case 'TOOLS' :
				return 'c-sidebar-nav-icon fas fa-tools';
			case 'SETTINGS' :
				return 'c-sidebar-nav-icon fas fa-users';
		}
		return '';

	}

}