<?php

include_once 'vtlib/Vtiger/Module.php';
include_once 'vtlib/Vtiger/Package.php';
include_once 'includes/main/WebUI.php';

include_once 'include/Webservices/Utils.php';

$Vtiger_Utils_Log = true;

$MODULENAME = 'InfraEmployee';

$moduleInstance = new Vtiger_Module();
$moduleInstance->name = $MODULENAME;
$moduleInstance->parent = "MARKETING";
$moduleInstance->save();

// Schema Setup
$moduleInstance->initTables();

// Webservice Setup
$moduleInstance->initWebservice();

// Field Setup
$block1 = new Vtiger_Block();
$block1->label = 'Infra Employee Information';
$moduleInstance->addBlock($block1);

// Add fields to the module

$field0 = new Vtiger_Field();   
$field0->name = 'infraemp_no';
$field0->table = $moduleInstance->basetable;
$field0->label = 'Infra Emp No';
$field0->column = $field0->name;
$field0->columntype = 'VARCHAR(255)';
$field0->uitype = 4;
$field0->displaytype = 2;
$field0->presence = 0;
$field0->typeofdata = 'V~O';
$block1->addField($field0);
$moduleInstance->setEntityIdentifier($field0);

$field1 = new Vtiger_Field();
$field1->name = 'infraemp_name';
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
$field2->name = 'infraemp_mobile';
$field2->table = $moduleInstance->basetable;
$field2->label = 'Mobile Number';
$field2->column = $field2->name;
$field2->columntype = 'VARCHAR(255)';
$field2->uitype = 11;
$field2->displaytype = 1;
$field2->presence = 2;
$field2->typeofdata = 'V~M';
$block1->addField($field2);

$field3 = new Vtiger_Field();
$field3->name = 'infraemp_email';
$field3->table = $moduleInstance->basetable;
$field3->label = 'Email';
$field3->column = $field3->name;
$field3->columntype = 'VARCHAR(255)';
$field3->uitype = 13;
$field3->displaytype = 1;
$field3->presence = 2;
$field3->typeofdata = 'V~M';
$block1->addField($field3);

$field4 = new Vtiger_Field();
$field4->name = 'infraemp_password';
$field4->table = $moduleInstance->basetable;
$field4->label = 'Password';
$field4->column = $field4->name;
$field4->columntype = 'VARCHAR(255)';
$field4->uitype = 99; // Date uitype
$field4->displaytype = 2;
$field4->presence = 2;
$field4->typeofdata = 'P~M';
$block1->addField($field4);

$field5 = new Vtiger_Field();
$field5->name = 'infraemp_approval_status'; 
$field5->table = $moduleInstance->basetable;
$field5->label = 'Approval Status';
$field5->column = $field5->name;
$field5->columntype = 'VARCHAR(255)';
$field5->uitype = 15; 
$field5->displaytype = 3; 
$field5->presence = 2; 
$field5->typeofdata = 'V~O'; 

$picklistValues = ['Accepted', 'Pending','Rejected']; 
$field5->setPicklistValues($picklistValues);
$block1->addField($field5);

$field6 = new Vtiger_Field();
$field6->name = 'infraemp_upload_id_proof';
$field6->label= 'Upload Id Proof';
$field6->table = $moduleInstance->basetable; 
$field6->column = $field6->name;
$field6->uitype = 69;
$field6->displaytype = 1;
$field6->presence = 2;
$field6->typeofdata = 'V~M';
$block1->addField($field6);

$field7 = new Vtiger_Field();
$field7->name = 'infraemp_week_off';
$field7->table = $moduleInstance->basetable;
$field7->label = 'Week Off';
$field7->column = $field7->name;
$field7->columntype = 'VARCHAR(255)';
$field7->uitype = 15;
$field7->displaytype = 1;
$field7->presence = 2;
$field7->typeofdata = 'V~O';
$field7->setPicklistValues(['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday', 'All Days']);
$block1->addField($field7);

$field8 = new Vtiger_Field();
$field8->name = 'infraemp_id_proof';
$field8->table = $moduleInstance->basetable;
$field8->label = 'Id Proof';
$field8->column = $field8->name;
$field8->columntype = 'VARCHAR(255)';
$field8->uitype = 1;
$field8->displaytype = 1;
$field8->presence = 2;
$field8->typeofdata = 'V~M';
$block1->addField($field8);


$field9 = new Vtiger_Field();
$field9->name = 'infraemp_city';
$field9->table = $moduleInstance->basetable;
$field9->label = 'City';
$field9->column = $field9->name;
$field9->columntype = 'VARCHAR(255)';
$field9->uitype = 1;
$field9->displaytype = 1;
$field9->presence = 2;
$field9->typeofdata = 'V~M';
$block1->addField($field9);

$field10 = new Vtiger_Field();
$field10->name = 'infraemp_district';
$field10->table = $moduleInstance->basetable;
$field10->label = 'District';
$field10->column = $field10->name;
$field10->columntype = 'VARCHAR(255)';
$field10->uitype = 1;
$field10->displaytype = 1;
$field10->presence = 2;
$field10->typeofdata = 'V~M';
$block1->addField($field10);

$field11 = new Vtiger_Field();
$field11->name = 'infraemp_address';
$field11->table = $moduleInstance->basetable;
$field11->label = 'Address';
$field11->column = $field11->name;
$field11->columntype = 'VARCHAR(255)';
$field11->uitype = 1;
$field11->displaytype = 1;
$field11->presence = 2;
$field11->typeofdata = 'V~M';
$block1->addField($field11);

$field12 = new Vtiger_Field();
$field12->name = 'infraemp_pincode';
$field12->table = $moduleInstance->basetable;
$field12->label = 'Pincode';
$field12->column = $field12->name;
$field12->columntype = 'VARCHAR(255)';
$field12->uitype = 7;
$field12->displaytype = 1;
$field12->presence = 2;
$field12->typeofdata = 'V~M';
$block1->addField($field12);

$field13 = new Vtiger_Field();
$field13->name = 'infraemp_state';
$field13->table = $moduleInstance->basetable;
$field13->label = 'State';
$field13->column = $field13->name;
$field13->columntype = 'VARCHAR(255)';
$field13->uitype = 1; // Date uitype
$field13->displaytype = 1;
$field13->presence = 2;
$field13->typeofdata = 'V~M';
$block1->addField($field13);

$field14 = new Vtiger_Field();
$field14->name = 'badge_no';
$field14->table = $moduleInstance->basetable;
$field14->label = 'Employee Id';
$field14->column = $field14->name;
$field14->columntype = 'VARCHAR(255)';
$field14->displaytype = '2';
$field14->uitype = 1;
$field14->presence = 2;
$field14->typeofdata = 'V~O';
$block1->addField($field14);

$field15 = new Vtiger_Field();
$field15->name = 'infraemp_starttime';
$field15->label = 'Start Time ';
$field15->table = $moduleInstance->basetable;
$field15->column = $field15->name;
$field15->uitype = '14';
$field15->presence = '2';
$field15->generatedtype = '1';
$field15->typeofdata = 'T~O';
$field15->columntype = 'VARCHAR(200)';
$field15->defaultvalue = NULL;
$block1->addField($field15);

$field16 = new Vtiger_Field();
$field16->name = 'infraemp_endtime';
$field16->label = 'Start Time ';
$field16->table = $moduleInstance->basetable;
$field16->column = $field16->name;
$field16->uitype = '14';
$field16->presence = '2';
$field16->generatedtype = '1';
$field16->typeofdata = 'T~O';
$field16->columntype = 'VARCHAR(200)';
$field16->defaultvalue = NULL;
$block1->addField($field16);

$field17 = new Vtiger_Field();
$field17->name = 'infraemp_upload_profile';
$field17->label= 'Take Photo of Person';
$field17->table = $moduleInstance->basetable; 
$field17->column = $field17->name;
$field17->uitype = 69;
$field17->displaytype = 1;
$field17->presence = 2;
$field17->typeofdata = 'V~M';
$block1->addField($field17);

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
