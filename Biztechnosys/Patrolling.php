<?php

// Turn on error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once 'vtlib/Vtiger/Module.php';
include_once 'vtlib/Vtiger/Field.php';
include_once 'vtlib/Vtiger/Filter.php';
include_once 'vtlib/Vtiger/Package.php';
include_once 'includes/main/WebUI.php';

include_once 'include/Webservices/Utils.php';

$Vtiger_Utils_Log = true;

$MODULENAME = 'Patrolling';

$moduleInstance = new Vtiger_Module();
$moduleInstance->name = $MODULENAME;
$moduleInstance->label = 'Patrolling';
$moduleInstance->parent = "Tools";
$moduleInstance->save();

// Schema Setup
$moduleInstance->initTables();

// Webservice Setup
$moduleInstance->initWebservice();

// Field Setup
$block1 = new Vtiger_Block();
$block1->label = 'Patrolling Information';
$moduleInstance->addBlock($block1);

// Add fields to the module

$field1 = new Vtiger_Field();
$field1->name = 'patrol_duration';
$field1->table = $moduleInstance->basetable;
$field1->label = 'Duration';
$field1->column = $field1->name;
$field1->columntype = 'VARCHAR(255)';
$field1->uitype = 2;
$field1->displaytype = 2;
$field1->presence = 2;
$field1->typeofdata = 'T~O';
$block1->addField($field1);
$moduleInstance->setEntityIdentifier($field1);

$field2 = new Vtiger_Field();
$field2->name = 'patrol_date';
$field2->table = $moduleInstance->basetable;
$field2->label = 'Date';
$field2->column = $field2->name;
$field2->columntype = 'DATE';
$field2->uitype = 5;
$field2->displaytype = 1;
$field2->presence = 2;
$field2->typeofdata = 'D~O';
$block1->addField($field2);

$field3 = new Vtiger_Field();
$field3->name = 'starttime';
$field3->table = $moduleInstance->basetable;
$field3->label = 'Start Time';
$field3->column = $field3->name;
$field3->columntype = 'TIME';
$field3->uitype = 14;
$field3->displaytype = 1;
$field3->presence = 2;
$field3->typeofdata = 'T~O';
$block1->addField($field3);

$field4 = new Vtiger_Field();
$field4->name = 'endtime';
$field4->table = $moduleInstance->basetable;
$field4->label = 'End Time';
$field4->column = $field4->name;
$field4->columntype = 'TIME';
$field4->uitype = 14;
$field4->displaytype = 1;
$field4->presence = 2;
$field4->typeofdata = 'T~O';
$block1->addField($field4);

$field = new Vtiger_Field();
$field->name = 'assigned_user_id';
$field->label = 'Assigned To';
$field->table = 'vtiger_crmentity';
$field->column = 'smownerid';
$field->uitype = 53;
$field->displaytype = 1;
$field->presence = 2;
$field->typeofdata = 'V~M';
$block1->addField($field);

$field = new Vtiger_Field();
$field->name = 'createdtime';
$field->label = 'Created Time';
$field->table = 'vtiger_crmentity';
$field->column = 'createdtime';
$field->displaytype = 2;
$field->uitype = 70;
$field->typeofdata = 'D~O';
$block1->addField($field);

$field = new Vtiger_Field();
$field->name = 'modifiedtime';
$field->label = 'Modified Time';
$field->table = 'vtiger_crmentity';
$field->column = 'modifiedtime';
$field->displaytype = 2;
$field->uitype = 70;
$field->typeofdata = 'D~O';
$block1->addField($field);

// Filter Setup
$filter1 = new Vtiger_Filter();
$filter1->name = 'All';
$filter1->isdefault = true;
$moduleInstance->addFilter($filter1);

// Retrieve field instances
$field1Instance = Vtiger_Field::getInstance('patrol_duration', $moduleInstance);
$field2Instance = Vtiger_Field::getInstance('patrol_date', $moduleInstance);
$field3Instance = Vtiger_Field::getInstance('starttime', $moduleInstance);
// Add fields to the filter
if ($field1Instance) {
    $filter1->addField($field1Instance,1);
}

if ($field2Instance) {
    $filter1->addField($field2Instance,2);
}

if ($field3Instance) {
    $filter1->addField($field3Instance,3);
}

if ($field4Instance) {
    $filter1->addField($field4Instance,4);
}

if ($field5Instance) {
    $filter1->addField($field5Instance,5);
}

if ($field6Instance) {
    $filter1->addField($field6Instance,6);
}

if ($field7Instance) {
    $filter1->addField($field7Instance,7);
}

if ($field8Instance) {
    $filter1->addField($field8Instance,8);
}

// Save the filter
$filter1->save();

/** Set sharing access of this module */
$module->setDefaultSharing('Private'); 
/** Enable and Disable available tools */
$module->enableTools(Array('Import', 'Export'));
$module->disableTools('Merge');

echo $moduleInstance->name . " is Created";

?>
