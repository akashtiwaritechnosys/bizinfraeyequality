
<?php

include_once 'vtlib/Vtiger/Module.php';
include_once 'vtlib/Vtiger/Package.php';
include_once 'includes/main/WebUI.php';

include_once 'include/Webservices/Utils.php';

$Vtiger_Utils_Log = true;

$MODULENAME = 'SalaryPerHour';

$moduleInstance = new Vtiger_Module();
$moduleInstance->name = $MODULENAME;
$moduleInstance->parent = "SUPPORT";
$moduleInstance->save();
$moduleInstance->initTables();
$moduleInstance->initWebservice();

// Field Setup
$block1 = new Vtiger_Block();
$block1->label = 'Employee Information';
$moduleInstance->addBlock($block1);

$block3 = new Vtiger_Block();
$block3->label = 'Salary Information';
$moduleInstance->addBlock($block3);

$field1 = new Vtiger_Field();
$field1->name = 'salarypay_no';
$field1->table = $moduleInstance->basetable;
$field1->label = 'Salary Pay No';
$field1->column = $field1->name;
$field1->columntype = 'VARCHAR(255)';
$field1->uitype = 4;
$field1->displaytype = 2;
$field1->presence = 2;
$field1->typeofdata = 'V~O';
$block1->addField($field1);
$moduleInstance->setEntityIdentifier($field1);

$field2 = new Vtiger_Field();
$field2->name = 'employee_name';
$field2->table = $moduleInstance->basetable;
$field2->label = 'Employee Name';
$field2->column = $field2->name;
$field2->columntype = 'VARCHAR(255)';
$field2->uitype = 1;
$field2->displaytype = 1;
$field2->presence = 2;
$field2->typeofdata = 'V~M'; // Mandatory
$block1->addField($field2);


$field3 = new Vtiger_Field();
$field3->name = 'shiftstart_time';
$field3->table = $moduleInstance->basetable;
$field3->label = 'Shift Start Time';
$field3->column = $field3->name;
$field3->columntype = 'VARCHAR(100)';
$field3->uitype = 1;
$field3->displaytype = 1;
$field3->presence = 2;
$field3->typeofdata = 'V~O';
$block1->addField($field3);

// Shift Time
$field5 = new Vtiger_Field();
$field5->name = 'shiftend_time';
$field5->table = $moduleInstance->basetable;
$field5->label = 'Shift End Time';
$field5->column = $field5->name;
$field5->columntype = 'VARCHAR(100)';
$field5->uitype = 1;
$field5->displaytype = 1;
$field5->presence = 2;
$field5->typeofdata = 'V~O';
$block1->addField($field5);


// Week Off
$field6 = new Vtiger_Field();
$field6->name = 'week_off';
$field6->table = $moduleInstance->basetable;
$field6->label = 'Week Off';
$field6->column = $field6->name;
$field6->columntype = 'VARCHAR(50)';
$field6->uitype = 1;
$field6->displaytype = 1;
$field6->presence = 2;
$field6->typeofdata = 'V~O';
$block1->addField($field6);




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

$filter1 = new Vtiger_Filter();
$filter1->name = 'All';
$filter1->isdefault = true;
$moduleInstance->addFilter($filter1);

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
