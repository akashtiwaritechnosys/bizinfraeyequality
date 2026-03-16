<?php

include_once 'vtlib/Vtiger/Module.php';
include_once 'vtlib/Vtiger/Package.php';
include_once 'includes/main/WebUI.php';

include_once 'include/Webservices/Utils.php';

$Vtiger_Utils_Log = true;

$MODULENAME = 'GuestApproval';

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
$block1->label = 'LBL_' . strtoupper($moduleInstance->name) . '_INFORMATION';
$moduleInstance->addBlock($block1);

// Add fields to the module


$field0 = new Vtiger_Field();
$field0->name = 'guest_no';
$field0->table = $moduleInstance->basetable;
$field0->label = 'Guest No';
$field0->column = 'guest_no';
$field0->columntype = 'VARCHAR(255)';
$field0->uitype = 4;
$field0->displaytype = 1;
$field0->presence = 0;
$field0->typeofdata = 'V~O';
$block1->addField($field0);

$field1 = new Vtiger_Field();
$field1->name = 'guest_mobile';
$field1->table = $moduleInstance->basetable; 
$field1->label = 'Mobile Number';
$field1->column = $field1->name;
$field1->columntype = 'VARCHAR(20)';
$field1->uitype = 11; 
$field1->displaytype = 1;
$field1->presence = 2; 
$field1->typeofdata = 'V~M'; 
$block1->addField($field1);

// Define Visitor Name Field (Alphabet, Mandatory)
$field2 = new Vtiger_Field();
$field2->name = 'guest_name';
$field2->table = $moduleInstance->basetable;
$field2->label = 'Visitor Name';
$field2->column = $field2->name;
$field2->columntype = 'VARCHAR(255)';
$field2->uitype = 1; 
$field2->displaytype = 1; 
$field2->presence = 2; 
$field2->typeofdata = 'V~M'; 
$block1->addField($field2);

// Define Vehicle Number Field (Alphanumeric, Optional)
$field3 = new Vtiger_Field();
$field3->name = 'guest_vehicle_no';
$field3->table = $moduleInstance->basetable;
$field3->label = 'Vehicle Number';
$field3->column = $field3->name;
$field3->columntype = 'VARCHAR(50)';
$field3->uitype = 1;
$field3->displaytype = 1; 
$field3->presence = 0; 
$field3->typeofdata = 'V~O'; 
$block1->addField($field3);

// Define Date Field (Calendar, Mandatory)
$field4 = new Vtiger_Field();
$field4->name = 'guest_date';
$field4->table = $moduleInstance->basetable;
$field4->label = 'Date';
$field4->column = $field4->name;
$field4->columntype = 'DATE';
$field4->uitype = 5;
$field4->displaytype = 1; 
$field4->presence = 2; 
$field4->typeofdata = 'D~M'; 
$block1->addField($field4);

// Define Time Field (Clock, Mandatory)
$field5 = new Vtiger_Field();
$field5->name = 'guest_time';
$field5->table = $moduleInstance->basetable;
$field5->label = 'Time';
$field5->column = $field5->name;
$field5->columntype = 'TIME';
$field5->uitype = 14; 
$field5->displaytype = 1; 
$field5->presence = 2;
$field5->typeofdata = 'T~M'; 
$block1->addField($field5);

// Define Block Field (Picklist, Mandatory)


// Define Block Field (Picklist, Mandatory)
$field6 = new Vtiger_Field();
$field6->name = 'block';
$field6->table = $moduleInstance->basetable;
$field6->label = 'Block';
$field6->column = $field6->name;
$field6->columntype = 'VARCHAR(10)';
$field6->uitype = 15; // Picklist
$field6->displaytype = 1; // Visible in UI
$field6->presence = 2; // Mandatory
$field6->typeofdata = 'V~M'; // Picklist, Mandatory
$field6->setPicklistValues(['A', 'B']);
$block1->addField($field6);

// Define Society No Field (Picklist, Mandatory)
$field7 = new Vtiger_Field();
$field7->name = 'society_no';
$field7->table = $moduleInstance->basetable;
$field7->label = 'Society No';
$field7->column = $field7->name;
$field7->columntype = 'VARCHAR(10)';
$field7->uitype = 15; // Picklist
$field7->displaytype = 1; // Visible in UI
$field7->presence = 2; // Mandatory
$field7->typeofdata = 'V~M'; // Picklist, Mandatory
$field7->setPicklistValues(['402', '403']);
$block1->addField($field7);

$field8 = new Vtiger_Field();
$field8->name = 'guest_take_photo';
$field8->table = $moduleInstance->basetable;
$field8->label = 'Take Photo';
$field8->column = $field8->name;
$field8->columntype = 'VARCHAR(255)';
$field8->uitype = 69; 
$field8->displaytype = 1; 
$field8->presence = 0; 
$field8->typeofdata = 'V~O'; 
$block1->addField($field8);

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
