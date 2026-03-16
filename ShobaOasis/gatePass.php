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

$MODULENAME = 'GatePass';

$moduleInstance = new Vtiger_Module();
$moduleInstance->name = $MODULENAME;
$moduleInstance->label = 'GatePass';
$moduleInstance->parent = "SUPPORT";
$moduleInstance->save();

// Schema Setup
$moduleInstance->initTables();

// Webservice Setup
$moduleInstance->initWebservice();

// Field Setup
$block1 = new Vtiger_Block();
$block1->label = 'Gate Pass Information';
$moduleInstance->addBlock($block1);

// Add fields to the module

$field0 = new Vtiger_Field();
$field0->name = 'gatepass_no';
$field0->table = $moduleInstance->basetable;
$field0->label = 'Gatepass No';
$field0->column = $field1->name;
$field0->columntype = 'VARCHAR(255)';
$field0->uitype = 4;
$field0->displaytype = 1;
$field0->presence = 0;
$field0->typeofdata = 'V~O';
$block1->addField($field0);
$moduleInstance->setEntityIdentifier($field0);

$field1 = new Vtiger_Field();
$field1->name = 'gatepass_havegiven';
$field1->table = $moduleInstance->basetable;
$field1->label = 'I have given to ';
$field1->column = $field1->name;
$field1->columntype = 'VARCHAR(255)';
$field1->uitype = 33;
$field1->displaytype = 1;
$field1->presence = 2;
$field1->typeofdata = 'V~M';
$picklistValues = ['Cash','Food','Clothes','Parcel'];
$field1->setPicklistValues($picklistValues);
$block1->addField($field1);

$field2 = new Vtiger_Field();
$field2->name = 'gatepass_description';
$field2->table = $moduleInstance->basetable;
$field2->label = 'Description';
$field2->column = $field2->name;
$field2->columntype = 'VARCHAR(255)';
$field2->uitype = 1;
$field2->displaytype = 1;
$field2->presence = 2;
$field2->typeofdata = 'V~O';
$block1->addField($field2);

$field3 = new Vtiger_Field();
$field3->name = 'gatepass_attachment'; 
$field3->table = $moduleInstance->basetable;
$field3->label = 'Upload Attachment';
$field3->column = $field3->name;
$field3->columntype = 'VARCHAR(255)';
$field3->uitype = 69; 
$field3->displaytype = 1; 
$field3->presence = 2; 
$field3->typeofdata = 'V~M'; 
$block1->addField($field3);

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
$field1Instance = Vtiger_Field::getInstance('gatepass_havegiven', $moduleInstance);
$field2Instance = Vtiger_Field::getInstance('gatepass_description', $moduleInstance);
$field3Instance = Vtiger_Field::getInstance('gatepass_attachment', $moduleInstance);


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


// Save the filter
$filter1->save();

/** Set sharing access of this module */
$moduleInstance->setDefaultSharing('Private'); 
/** Enable and Disable available tools */
$moduleInstance->enableTools(Array('Import', 'Export'));
$moduleInstance->disableTools('Merge');;

echo $moduleInstance->name . " is Created";

?>
