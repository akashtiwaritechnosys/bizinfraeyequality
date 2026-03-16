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

$MODULENAME = 'Scanner';

$moduleInstance = new Vtiger_Module();
$moduleInstance->name = $MODULENAME;
$moduleInstance->label = 'Scanner';
$moduleInstance->parent = "Tools";
$moduleInstance->save();

// Schema Setup
$moduleInstance->initTables();

// Webservice Setup
$moduleInstance->initWebservice();

// Field Setup
$block1 = new Vtiger_Block();
$block1->label = 'Scanned Locations Information';
$moduleInstance->addBlock($block1);

// Add fields to the module

$field1 = new Vtiger_Field();
$field1->name = 'device_longitude';
$field1->table = $moduleInstance->basetable;
$field1->label = 'Device Longitude';
$field1->column = $field1->name;
$field1->columntype = 'VARCHAR(255)';
$field1->uitype = 1;
$field1->displaytype = 1;
$field1->presence = 2;
$field1->typeofdata = 'V~M';
$block1->addField($field1);

$field2 = new Vtiger_Field();
$field2->name = 'device_latitude';
$field2->table = $moduleInstance->basetable;
$field2->label = 'Device Latitude';
$field2->column = $field2->name;
$field2->columntype = 'VARCHAR(255)';
$field2->uitype = 1;
$field2->displaytype = 1;
$field2->presence = 2;
$field2->typeofdata = 'V~M';
$block1->addField($field2);

// Setting entity identifier only once — use 'devicelongitude' or any unique field
$moduleInstance->setEntityIdentifier($field1);

$field3 = new Vtiger_Field();
$field3->name = 'scanned_longitude';
$field3->table = $moduleInstance->basetable;
$field3->label = 'Scanned Longitude';
$field3->column = $field3->name;
$field3->columntype = 'VARCHAR(255)';
$field3->uitype = 1;
$field3->displaytype = 1;
$field3->presence = 2;
$field3->typeofdata = 'V~O';
$block1->addField($field3);

$field4 = new Vtiger_Field();
$field4->name = 'scanned_latitude';
$field4->table = $moduleInstance->basetable;
$field4->label = 'Scanned Latitude';
$field4->column = $field4->name;
$field4->columntype = 'VARCHAR(255)';
$field4->uitype = 1;
$field4->displaytype = 1;
$field4->presence = 2;
$field4->typeofdata = 'V~O';
$block1->addField($field4);

$field5 = new Vtiger_Field();
$field5->name = 'scanned_time';
$field5->table = $moduleInstance->basetable;
$field5->label = 'Scanned Time';
$field5->column = $field5->name;
$field5->columntype = 'VARCHAR(255)';
$field5->uitype = 2;
$field5->displaytype = 1;
$field5->presence = 2;
$field5->typeofdata = 'V~O';
$block1->addField($field5);

$field6 = new Vtiger_Field();
$field6->name = 'scanned_date';
$field6->table = $moduleInstance->basetable;
$field6->label = 'Scanned Date';
$field6->column = $field6->name;
$field6->columntype = 'VARCHAR(255)';
$field6->uitype = 5;
$field6->displaytype = 1;
$field6->presence = 2;
$field6->typeofdata = 'V~O';
$block1->addField($field6);

$field7 = new Vtiger_Field();
$field7->name = 'location_name';
$field7->table = $moduleInstance->basetable;
$field7->label = 'Location Name';
$field7->column = $field7->name;
$field7->columntype = 'VARCHAR(255)';
$field7->uitype = 1;
$field7->displaytype = 1;
$field7->presence = 2;
$field7->typeofdata = 'V~M';
$block1->addField($field7);

$field8 = new Vtiger_Field();
$field8->name = 'assigned_user_id';
$field8->label = 'Assigned To';
$field8->table = 'vtiger_crmentity';
$field8->column = 'smownerid';
$field8->uitype = 53;
$field8->displaytype = 1;
$field8->presence = 2;
$field8->typeofdata = 'V~M';
$block1->addField($field8);

$field9 = new Vtiger_Field();
$field9->name = 'createdtime';
$field9->label = 'Created Time';
$field9->table = 'vtiger_crmentity';
$field9->column = 'createdtime';
$field9->displaytype = 2;
$field9->uitype = 70;
$field9->typeofdata = 'D~O';
$block1->addField($field9);

$field10 = new Vtiger_Field();
$field10->name = 'modifiedtime';
$field10->label = 'Modified Time';
$field10->table = 'vtiger_crmentity';
$field10->column = 'modifiedtime';
$field10->displaytype = 2;
$field10->uitype = 70;
$field10->typeofdata = 'D~O';
$block1->addField($field10);

// Filter Setup
$filter1 = new Vtiger_Filter();
$filter1->name = 'All';
$filter1->isdefault = true;
$moduleInstance->addFilter($filter1);

// Retrieve field instances (without trailing spaces!)
$field1Instance = Vtiger_Field::getInstance('device_longitude', $moduleInstance);
$field2Instance = Vtiger_Field::getInstance('device_latitude', $moduleInstance);
$field3Instance = Vtiger_Field::getInstance('scanned_longitude', $moduleInstance);
$field4Instance = Vtiger_Field::getInstance('scanned_latitude', $moduleInstance);
$field5Instance = Vtiger_Field::getInstance('scanned_date', $moduleInstance);
$field6Instance = Vtiger_Field::getInstance('scanned_time', $moduleInstance);
$field7Instance = Vtiger_Field::getInstance('location_name', $moduleInstance);
$field8Instance = Vtiger_Field::getInstance('assigned_user_id', $moduleInstance);

// Add fields to the filter
if ($field1Instance) $filter1->addField($field1Instance, 1);
if ($field2Instance) $filter1->addField($field2Instance, 2);
if ($field3Instance) $filter1->addField($field3Instance, 3);
if ($field4Instance) $filter1->addField($field4Instance, 4);
if ($field5Instance) $filter1->addField($field5Instance, 5);
if ($field6Instance) $filter1->addField($field6Instance, 6);
if ($field7Instance) $filter1->addField($field7Instance, 7);
if ($field8Instance) $filter1->addField($field8Instance, 8);

// Save the filter
$filter1->save();

// Set sharing access
$moduleInstance->setDefaultSharing('Private');

// Enable and Disable available tools
$moduleInstance->enableTools(['Import', 'Export']);
$moduleInstance->disableTools('Merge');

echo $moduleInstance->name . " is Created";

?>