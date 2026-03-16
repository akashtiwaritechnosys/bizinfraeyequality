<?php

include_once 'vtlib/Vtiger/Module.php';
include_once 'vtlib/Vtiger/Package.php';
include_once 'includes/main/WebUI.php';

include_once 'include/Webservices/Utils.php';

$Vtiger_Utils_Log = true;

$MODULENAME = 'ADVNotice';

$moduleInstance = new Vtiger_Module();
$moduleInstance->name = $MODULENAME;
$moduleInstance->parent = "Sales";
$moduleInstance->save();

// Schema Setup
$moduleInstance->initTables();

// Webservice Setup
$moduleInstance->initWebservice();

// Field Setup
$block1 = new Vtiger_Block();
$block1->label = 'ADV Notice Board';
$moduleInstance->addBlock($block1);

// Add fields to the module
$field9 = new Vtiger_Field();
$field9->name = 'advnotice_type'; 
$field9->table = $moduleInstance->basetable;
$field9->label = 'Notice Type';
$field9->column = $field9->name;
$field9->columntype = 'VARCHAR(255)';
$field9->uitype = 15; 
$field9->displaytype = 1; 
$field9->presence = 2; 
$field9->typeofdata = 'V~M'; 

$picklistValues = ['Society', 'Events', 'Commercial', 'Emergency']; 
$field9->setPicklistValues($picklistValues);
$block1->addField($field9);

$field1 = new Vtiger_Field();
$field1->name = 'advnotice_sub';
$field1->table = $moduleInstance->basetable;
$field1->label = 'Subject';
$field1->column = $field1->name;
$field1->columntype = 'VARCHAR(255)';
$field1->uitype = 1;
$field1->displaytype = 1;
$field1->presence = 2;
$field1->typeofdata = 'V~M';
$block1->addField($field1);

$field2 = new Vtiger_Field();
$field2->name = 'advnotice_description';
$field2->table = $moduleInstance->basetable;
$field2->label = 'Notice Description';
$field2->column = $field2->name;
$field2->columntype = 'VARCHAR(255)';
$field2->uitype = 11;
$field2->displaytype = 1;
$field2->presence = 2;
$field2->typeofdata = 'V~M';
$block1->addField($field2);


$field3 = new Vtiger_Field();
$field3->name = 'advnotice_share'; 
$field3->table = $moduleInstance->basetable;
$field3->label = 'Choose Whom To Share With';
$field3->column = $field3->name;
$field3->columntype = 'VARCHAR(255)';
$field3->uitype = 33; 
$field3->displaytype = 1; 
$field3->presence = 2; 
$field3->typeofdata = 'V~O'; 

$picklistValues = ['All Residents', 'Owner', 'Residing Owner', 'Tenant']; 
$field3->setPicklistValues($picklistValues);
$block1->addField($field3);

$field4 = new Vtiger_Field();
$field4->name = 'advnotice_produrl';
$field4->table = $moduleInstance->basetable;
$field4->label = 'Product URL';
$field4->column = $field4->name;
$field4->columntype = 'VARCHAR(255)';
$field4->uitype = 17;
$field4->displaytype = 1;
$field4->presence = 2;
$field4->typeofdata = 'V~O';
$block1->addField($field4);


$field5 = new Vtiger_Field();
$field5->name = 'advnotice_imageurl'; 
$field5->table = $moduleInstance->basetable;
$field5->label = 'Image URL';
$field5->column = $field5->name;
$field5->columntype = 'VARCHAR(255)';
$field5->uitype = 17; 
$field5->displaytype = 1; 
$field5->presence = 2; 
$field5->typeofdata = 'V~O'; 
$block1->addField($field5);

$field1 = new Vtiger_Field();
$field1->name = 'advnotice_no';
$field1->label = 'Adv Notice No';
$field1->table = $module->basetable; 
$field1->column = $field1->name;
$field1->columntype = 'VARCHAR(100)';
$field1->uitype = 4;
$field1->typeofdata = 'V~O';
$block1->addField($field1);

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

// Sharing Access Setup
$moduleInstance->setDefaultSharing('Public');

$targetpath = 'modules/' . $moduleInstance->name;

if (!is_file($targetpath)) {
    mkdir($targetpath);

    $templatepath = 'vtlib/ModuleDir/6.0.0';

    $moduleFileContents = file_get_contents($templatepath . '/ModuleName.php');
    $replacevars = array(
        'ModuleName' => $moduleInstance->name,
        '<modulename>' => strtolower($moduleInstance->name),
        '<entityfieldlabel>' => $field1->label,
        '<entitycolumn>' => $field1->column,
        '<entityfieldname>' => $field1->name
    );

    foreach ($replacevars as $key => $value) {
        $moduleFileContents = str_replace($key, $value, $moduleFileContents);
    }
    file_put_contents($targetpath . '/' . $moduleInstance->name . '.php', $moduleFileContents);
}

if (!file_exists('languages/en_us/ModuleName.php')) {
    $ModuleLanguageContents = file_get_contents($templatepath . '/languages/en_us/ModuleName.php');

    $replaceparams = array(
        'Module Name' => $moduleInstance->name,
        'Custom' => $moduleInstance->name,
        'ModuleBlock' => $moduleInstance->name,
        'ModuleFieldLabel Text' => $field1->label
    );

    foreach ($replaceparams as $key => $value) {
        $ModuleLanguageContents = str_replace($key, $value, $ModuleLanguageContents);
    }

    $languagePath = 'languages/en_us';
    file_put_contents($languagePath . '/' . $moduleInstance->name . '.php', $ModuleLanguageContents);
}

Settings_MenuEditor_Module_Model::addModuleToApp($moduleInstance->name, $moduleInstance->parent);

echo $moduleInstance->name . " is Created";

?>
