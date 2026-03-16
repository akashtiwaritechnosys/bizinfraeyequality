<?php
require_once("modules/com_vtiger_workflow/include.inc");
require_once("modules/com_vtiger_workflow/tasks/VTEntityMethodTask.inc");
require_once("modules/com_vtiger_workflow/VTEntityMethodManager.inc");
require_once("include/database/PearDatabase.php");
$adb = PearDatabase::getInstance();
$emm = new VTEntityMethodManager($adb);
require_once 'vtlib/Vtiger/Module.php';
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


$moduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
$blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('serviceengineer_no', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'serviceengineer_no';
        $fieldInstance->column = 'serviceengineer_no';
        $fieldInstance->uitype = 4;
        $fieldInstance->table = 'vtiger_serviceengineer';
        $fieldInstance->label = 'Employee Number';
        $fieldInstance->readonly = 0;
        $fieldInstance->presence = 0;
        $fieldInstance->typeofdata = 'N~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->quickcreate = 1;
        $fieldInstance->displaytype = 1;
        $fieldInstance->masseditable = 0;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present ---  in serviceengineer_no ServiceEngineer Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_ITEM_DETAILS in HelpDesk -- <br>";
}

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
$blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $moduleInstance);

if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('sub_service_manager_role', $moduleInstance);
    
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'sub_service_manager_role';
        $fieldInstance->label = 'Role';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'sub_service_manager_role'; 
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '2'; 
        $fieldInstance->typeofdata = 'V~O'; 
        $fieldInstance->columntype = 'VARCHAR(255)'; 
        $fieldInstance->displaytype = '1'; 
        $blockInstance->addField($fieldInstance);

        // Set picklist values for Role
        $fieldInstance->setPicklistValues(array('Treasury', 'Vice President', 'President'));

        echo "Picklist field 'Role' created successfully with values 'President' and 'Vice President'.<br>";
    } else {
        echo "Field 'sub_service_manager_role' already exists in ServiceEngineer Module.<br>";

        // Update picklist values for Role
        $fieldInstance->setPicklistValues(array('Treasury', 'Vice President'));
        echo "Picklist values updated to include 'Vice President' and 'Treasury'.<br>";
    }
} else {
    echo "Block 'LBL_USERLOGIN_ROLE' does not exist.<br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;


$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Poll');
$blockInstance = Vtiger_Block::getInstance('Poll Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('pollstart_date', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'pollstart_date';
        $fieldInstance->label = 'Choose Start Date';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'pollstart_date';
        $fieldInstance->uitype = '5';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'D~O';
        $fieldInstance->columntype = 'DATE';
        $fieldInstance->displaytype = '1';
        $blockInstance->addField($fieldInstance);
        
    } else {
        echo "field is already Present --- pollstart_date in Poll Module --- <br>";
    }
} else {
    echo "Block does not exits ---  Poll Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Poll');
$blockInstance = Vtiger_Block::getInstance('Poll Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('pollend_date', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'pollend_date';
        $fieldInstance->label = 'Choose end Date';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'pollend_date';
        $fieldInstance->uitype = '5';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'D~O';
        $fieldInstance->columntype = 'DATE';
        $fieldInstance->displaytype = '1';
        $blockInstance->addField($fieldInstance);
        
    } else {
        echo "field is already Present --- pollend_date in Poll Module --- <br>";
    }
} else {
    echo "Block does not exits ---  Poll Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;


