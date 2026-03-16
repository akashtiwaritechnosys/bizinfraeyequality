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

$MODULENAME = 'SocietyRegistrationForm';

$moduleInstance = new Vtiger_Module();
$moduleInstance->name = $MODULENAME;
$moduleInstance->label = 'Society Registration Form';
$moduleInstance->parent = "Sales";
$moduleInstance->save();

// Schema Setup
$moduleInstance->initTables();

// Webservice Setup
$moduleInstance->initWebservice();

// Field Setup
$block1 = new Vtiger_Block();
$block1->label = 'Society Registration Form Information';
$moduleInstance->addBlock($block1);

// Add fields to the module

$field1 = new Vtiger_Field();
$field1->name = 'societyname';
$field1->table = $moduleInstance->basetable;
$field1->label = 'Society Name';
$field1->column = $field1->name;
$field1->columntype = 'VARCHAR(255)';
$field1->uitype = 1;
$field1->displaytype = 1;
$field1->presence = 2;
$field1->typeofdata = 'V~M';
$block1->addField($field1);
$moduleInstance->setEntityIdentifier($field1);

$field2 = new Vtiger_Field();
$field2->name = 'username';
$field2->table = $moduleInstance->basetable;
$field2->label = 'User Name';
$field2->column = $field2->name;
$field2->columntype = 'VARCHAR(255)';
$field2->uitype = 1;
$field2->displaytype = 1;
$field2->presence = 2;
$field2->typeofdata = 'V~O';
$block1->addField($field2);

$field3 = new Vtiger_Field();
$field3->name = 'designation'; 
$field3->table = $moduleInstance->basetable;
$field3->label = 'Designation';
$field3->column = $field3->name;
$field3->columntype = 'VARCHAR(255)';
$field3->uitype = 15; 
$field3->displaytype = 1; 
$field3->presence = 2; 
$field3->typeofdata = 'V~O'; 

$picklistValues = ['Treasury', 'President', 'Vice President','Secretary','Facility Manager']; 
$field3->setPicklistValues($picklistValues);
$block1->addField($field3);

$field4 = new Vtiger_Field();
$field4->name = 'contactnumber';
$field4->table = $moduleInstance->basetable;
$field4->label = 'Contact Number';
$field4->column = $field4->name;
$field4->columntype = 'VARCHAR(255)';
$field4->uitype = 11;
$field4->displaytype = 1;
$field4->presence = 2;
$field4->typeofdata = 'V~O';
$block1->addField($field4);

$field5 = new Vtiger_Field();
$field5->name = 'pincode';
$field5->table = $moduleInstance->basetable;
$field5->label = 'Pincode';
$field5->column = $field5->name;
$field5->columntype = 'VARCHAR(255)';
$field5->uitype = 1;
$field5->displaytype = 1;
$field5->presence = 2;
$field5->typeofdata = 'V~O';
$block1->addField($field5);

$field6 = new Vtiger_Field();
$field6->name = 'city';
$field6->table = $moduleInstance->basetable;
$field6->label = 'City';
$field6->column = $field6->name;
$field6->columntype = 'VARCHAR(255)';
$field6->uitype = 1;
$field6->displaytype = 1;
$field6->presence = 2;
$field6->typeofdata = 'V~O';
$block1->addField($field6);

$field7 = new Vtiger_Field();
$field7->name = 'district';
$field7->table = $moduleInstance->basetable;
$field7->label = 'District';
$field7->column = $field7->name;
$field7->columntype = 'VARCHAR(255)';
$field7->uitype = 1; // Date uitype
$field7->displaytype = 1;
$field7->presence = 2;
$field7->typeofdata = 'V~O';
$block1->addField($field7);

$field8 = new Vtiger_Field();
$field8->name = 'state';
$field8->table = $moduleInstance->basetable;
$field8->label = 'State';
$field8->column = $field8->name;
$field8->columntype = 'VARCHAR(255)';
$field8->uitype = 1; // Date uitype
$field8->displaytype = 1;
$field8->presence = 2;
$field8->typeofdata = 'V~O';
$block1->addField($field8);

$field9 = new Vtiger_Field();
$field9->name = 'address';
$field9->table = $moduleInstance->basetable;
$field9->label = 'Address';
$field9->column = $field9->name;
$field9->columntype = 'VARCHAR(255)';
$field9->uitype = 21; // Date uitype
$field9->displaytype = 1;
$field9->presence = 2;
$field9->typeofdata = 'V~O';
$block1->addField($field9);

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
$field1Instance = Vtiger_Field::getInstance('societyname', $moduleInstance);
$field2Instance = Vtiger_Field::getInstance('username', $moduleInstance);
$field3Instance = Vtiger_Field::getInstance('designation', $moduleInstance);
$field4Instance = Vtiger_Field::getInstance('contactnumber', $moduleInstance);
$field5Instance = Vtiger_Field::getInstance('pincode', $moduleInstance);
$field6Instance = Vtiger_Field::getInstance('city', $moduleInstance);
$field7Instance = Vtiger_Field::getInstance('district', $moduleInstance);
$field8Instance = Vtiger_Field::getInstance('state', $moduleInstance);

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
