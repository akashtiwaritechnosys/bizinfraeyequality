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

$MODULENAME = 'DomesticHelp';

$moduleInstance = new Vtiger_Module();
$moduleInstance->name = $MODULENAME;
$moduleInstance->label = 'DomesticHelp';
$moduleInstance->parent = "SALES";
$moduleInstance->save();

// Schema Setup
$moduleInstance->initTables();

// Webservice Setup
$moduleInstance->initWebservice();

// Field Setup
$block1 = new Vtiger_Block();
$block1->label = 'Domastic Helper Information';
$moduleInstance->addBlock($block1);

$field0 = new Vtiger_Field();
$field0->name = 'domhelp_type'; 
$field0->table = $moduleInstance->basetable;
$field0->label = 'Type Of Domestic';
$field0->column = $field0->name;
$field0->columntype = 'VARCHAR(255)';
$field0->uitype = 15; 
$field0->displaytype = 1; 
$field0->presence = 2; 
$field0->typeofdata = 'V~O'; 

$picklistValues = ['Maid', 'Cook']; 
$field0->setPicklistValues($picklistValues);
$block1->addField($field0);

// Add fields to the module
$field1 = new Vtiger_Field();
$field1->name = 'domhelp_name';
$field1->table = $moduleInstance->basetable;
$field1->label = 'Name';
$field1->column = $field1->name;
$field1->columntype = 'VARCHAR(255)';
$field1->uitype = 1;
$field1->displaytype = 1;
$field1->presence = 2;
$field1->typeofdata = 'V~M';
$block1->addField($field1);

$field2 = new Vtiger_Field();
$field2->name = 'domhelp_number';
$field2->table = $moduleInstance->basetable;
$field2->label = 'Mobile Number';
$field2->column = $field2->name;
$field2->columntype = 'VARCHAR(30)';
$field2->uitype = 11;
$field2->displaytype = 1;
$field2->presence = 2;
$field2->typeofdata = 'V~M';
$block1->addField($field2);

$field3 = new Vtiger_Field();
$field3->name = 'domhelp_doc_type'; 
$field3->table = $moduleInstance->basetable;
$field3->label = 'Document Type';
$field3->column = $field3->name;
$field3->columntype = 'VARCHAR(255)';
$field3->uitype = 15; 
$field3->displaytype = 1; 
$field3->presence = 2; 
$field3->typeofdata = 'V~M'; 

$picklistValues = ['Aadhaar Card', 'PAN Card', 'Voter ID', 'Driving Licence']; 
$field3->setPicklistValues($picklistValues);
$block1->addField($field3);

$field4 = new Vtiger_Field();
$field4->name = 'domhelp_docnumber';
$field4->table = $moduleInstance->basetable;
$field4->label = 'Document Number';
$field4->column = $field4->name;
$field4->columntype = 'VARCHAR(255)';
$field4->uitype = 1;
$field4->displaytype = 1;
$field4->presence = 2;
$field4->typeofdata = 'V~M';
$block1->addField($field4);

$field5 = new Vtiger_Field();
$field5->name = 'domhelp_doc_upload';
$field5->table = $moduleInstance->basetable;
$field5->label = 'Upload Document';
$field5->column = $field5->name;
$field5->columntype = 'VARCHAR(255)';
$field5->uitype = 69; 
$field5->displaytype = 1; 
$field5->presence = 2; 
$field5->typeofdata = 'V~M'; 
$block1->addField($field5);

$field6 = new Vtiger_Field();
$field6->name = 'domhelp_pic'; 
$field6->table = $moduleInstance->basetable;
$field6->label = 'Take Photo Of Person';
$field6->column = $field6->name;
$field6->columntype = 'VARCHAR(255)';
$field6->uitype = 69; 
$field6->displaytype = 1; 
$field6->presence = 2; 
$field6->typeofdata = 'V~M'; 
$block1->addField($field6);

$field7 = new Vtiger_Field();
$field7->name = 'domhelp_vehicleno';
$field7->table = $moduleInstance->basetable;
$field7->label = 'Vehicle Number';
$field7->column = $field7->name;
$field7->columntype = 'VARCHAR(30)';
$field7->uitype = 1;
$field7->displaytype = 1;
$field7->presence = 2;
$field7->typeofdata = 'V~M';
$block1->addField($field7);

$field8 = new Vtiger_Field();
$field8->name = 'domhelp_timeslot'; 
$field8->table = $moduleInstance->basetable;
$field8->label = 'Time Slot';
$field8->column = $field8->name;
$field8->columntype = 'VARCHAR(255)';
$field8->uitype = 33; 
$field8->displaytype = 1; 
$field8->presence = 2; 
$field8->typeofdata = 'V~M'; 

$picklistValues = ['5-6 AM', '6-7 AM', '7-8 AM', '8-9 AM']; 
$field8->setPicklistValues($picklistValues);
$block1->addField($field8);

$field9 = new Vtiger_Field();
$field9->name = 'domhelp_block'; 
$field9->table = $moduleInstance->basetable;
$field9->label = 'Block';
$field9->column = $field9->name;
$field9->columntype = 'VARCHAR(255)';
$field9->uitype = 15; 
$field9->displaytype = 1; 
$field9->presence = 2; 
$field9->typeofdata = 'V~O'; 

$picklistValues = ['A', 'B', 'C', 'D']; 
$field9->setPicklistValues($picklistValues);
$block1->addField($field9);

$field10 = new Vtiger_Field();
$field10->name = 'domhelp_society'; 
$field10->table = $moduleInstance->basetable;
$field10->label = 'Society No';
$field10->column = $field10->name;
$field10->columntype = 'VARCHAR(255)';
$field10->uitype = 15; 
$field10->displaytype = 1; 
$field10->presence = 2; 
$field10->typeofdata = 'V~O'; 

$picklistValues = ['A-101', 'B-101', 'C-101', 'D-101']; 
$field10->setPicklistValues($picklistValues);
$block1->addField($field10);

$field11 = new Vtiger_Field();
$field11->name = 'domhelp_no';
$field11->label = 'Domestic Helper No';
$field11->table = $moduleInstance->basetable; 
$field11->column = $field11->name;
$field11->columntype = 'VARCHAR(100)';
$field11->uitype = 4;
$field11->typeofdata = 'V~O';
$block1->addField($field11);

$field12 = new Vtiger_Field();
$field12->name = 'assigned_user_id';
$field12->label = 'Assigned To';
$field12->table = 'vtiger_crmentity';
$field12->column = 'smownerid';
$field12->uitype = 53;
$field12->displaytype = 1;
$field12->presence = 2;
$field12->typeofdata = 'V~M';
$block1->addField($field12);

$field13 = new Vtiger_Field();
$field13->name = 'createdtime';
$field13->label = 'Created Time';
$field13->table = 'vtiger_crmentity';
$field13->column = 'createdtime';
$field13->displaytype = 2;
$field13->uitype = 70;
$field13->typeofdata = 'D~O';
$block1->addField($field13);

$field14 = new Vtiger_Field();
$field14->name = 'modifiedtime';
$field14->label = 'Modified Time';
$field14->table = 'vtiger_crmentity';
$field14->column = 'modifiedtime';
$field14->displaytype = 2;
$field14->uitype = 70;
$field14->typeofdata = 'D~O';
$block1->addField($field14);


// Filter Setup
$filter1 = new Vtiger_Filter();
$filter1->name = 'All';
$filter1->isdefault = true;
$moduleInstance->addFilter($filter1);

// Retrieve field instances
$field1Instance = Vtiger_Field::getInstance('domhelp_name', $moduleInstance);
$field2Instance = Vtiger_Field::getInstance('domhelp_number', $moduleInstance);
$field3Instance = Vtiger_Field::getInstance('domhelp_society', $moduleInstance);
$field4Instance = Vtiger_Field::getInstance('domhelp_block', $moduleInstance);
$field5Instance = Vtiger_Field::getInstance('domhelp_timeslot', $moduleInstance);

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

// Save the filter
$filter1->save();

/** Set sharing access of this module */
$moduleInstance->setDefaultSharing('Private'); 
/** Enable and Disable available tools */
$moduleInstance->enableTools(Array('Import', 'Export'));
$moduleInstance->disableTools('Merge');;

echo $moduleInstance->name . " is Created";

?>

