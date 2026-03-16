<?php

// Turn on error reporting for debugging
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

include_once 'vtlib/Vtiger/Module.php';
include_once 'vtlib/Vtiger/Field.php';
include_once 'vtlib/Vtiger/Filter.php';
include_once 'vtlib/Vtiger/Package.php';
include_once 'includes/main/WebUI.php';

include_once 'include/Webservices/Utils.php';

$Vtiger_Utils_Log = true;

$MODULENAME = 'Poll';

$moduleInstance = new Vtiger_Module();
$moduleInstance->name = $MODULENAME;
$moduleInstance->label = 'Poll';
$moduleInstance->parent = "SALES";
$moduleInstance->save();

// Schema Setup
$moduleInstance->initTables();

// Webservice Setup
$moduleInstance->initWebservice();

// Field Setup
$block1 = new Vtiger_Block();
$block1->label = 'Poll Information';
$moduleInstance->addBlock($block1);

$field11 = new Vtiger_Field();
$field11->name = 'poll_no';
$field11->label = 'Poll Id';
$field11->table = $moduleInstance->basetable; 
$field11->column = $field11->name;
$field11->columntype = 'VARCHAR(100)';
$field11->uitype = 4;
$field11->typeofdata = 'V~O';
$block1->addField($field11);

// Add fields to the module

$field1 = new Vtiger_Field();
$field1->name = 'poll_topic';
$field1->table = $moduleInstance->basetable;
$field1->label = 'Poll Topic';
$field1->column = $field1->name;
$field1->columntype = 'VARCHAR(255)';
$field1->uitype = 1;
$field1->displaytype = 1;
$field1->presence = 2;
$field1->typeofdata = 'V~M';
$block1->addField($field1);
$moduleInstance->setEntityIdentifier($field1);

$field2 = new Vtiger_Field();
$field2->name = 'poll_description';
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
$field3->name = 'poll_type'; 
$field3->table = $moduleInstance->basetable;
$field3->label = 'Poll Type';
$field3->column = $field3->name;
$field3->columntype = 'VARCHAR(255)';
$field3->uitype = 15; 
$field3->displaytype = 1; 
$field3->presence = 2; 
$field3->typeofdata = 'V~O'; 

$picklistValues = ['Normal', 'Election']; 
$field3->setPicklistValues($picklistValues);
$block1->addField($field3);

$field4 = new Vtiger_Field();
$field4->name = 'poll_status';
$field4->table = $moduleInstance->basetable;
$field4->label = 'Poll Status';
$field4->column = $field4->name;
$field4->columntype = 'VARCHAR(255)';
$field4->uitype = 56; // Date uitype
$field4->displaytype = 1;
$field4->presence = 2;
$field4->typeofdata = 'V~O';
$block1->addField($field4);

$field6 = new Vtiger_Field();
$field6->name = 'poll_uploadpic'; 
$field6->table = $moduleInstance->basetable;
$field6->label = 'Upload Image';
$field6->column = $field6->name;
$field6->columntype = 'VARCHAR(255)';
$field6->uitype = 69; 
$field6->displaytype = 1; 
$field6->presence = 2; 
$field6->typeofdata = 'V~O'; 
$block1->addField($field6);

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
$field1Instance = Vtiger_Field::getInstance('polltopic', $moduleInstance);
$field2Instance = Vtiger_Field::getInstance('description', $moduleInstance);
$field3Instance = Vtiger_Field::getInstance('poll_type', $moduleInstance);
$field4Instance = Vtiger_Field::getInstance('poll_status', $moduleInstance);
$field5Instance = Vtiger_Field::getInstance('poll_uploadpic', $moduleInstance);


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

