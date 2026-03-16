<?php

include_once 'vtlib/Vtiger/Module.php';
include_once 'vtlib/Vtiger/Package.php';
include_once 'includes/main/WebUI.php';

include_once 'include/Webservices/Utils.php';

$Vtiger_Utils_Log = true;

$MODULENAME = 'Booking';

$moduleInstance = new Vtiger_Module();
$moduleInstance->name = $MODULENAME;
$moduleInstance->parent = "Sales";
$moduleInstance->save();
$moduleInstance->initTables();
$moduleInstance->initWebservice();

$block1 = new Vtiger_Block();
$block1->label = 'Booking Information';
$moduleInstance->addBlock($block1);

$field1 = new Vtiger_Field();
$field1->name = 'booking_no';
$field1->table = $moduleInstance->basetable;
$field1->label = 'Booking No';
$field1->column = 'booking_no';
$field1->columntype = 'VARCHAR(20)';
$field1->uitype = 4;
$field1->displaytype = 2;
$field1->presence = 0;
$field1->typeofdata = 'V~O';
$block1->addField($field1);
$moduleInstance->setEntityIdentifier($field1);

$field2 = new Vtiger_Field();
$field2->name = 'booking_date';
$field2->table = $moduleInstance->basetable;
$field2->label = 'Booking Date';
$field2->column = 'booking_date';
$field2->columntype = 'DATE';
$field2->uitype = 5;
$field2->displaytype = 1;
$field2->presence = 2;
$field2->typeofdata = 'D~M';
$block1->addField($field2);

$field3 = new Vtiger_Field();
$field3->name = 'booking_status';
$field3->table = $moduleInstance->basetable;
$field3->label = 'Booking Status';
$field3->column = 'booking_status';
$field3->columntype = 'VARCHAR(255)';
$field3->uitype = 15;
$field3->displaytype = 1;
$field3->presence = 2;
$field3->typeofdata = 'V~O';
$field3->setPicklistValues(['Approval Pending', 'Booking Confirmed', 'Booking Cancelled']);
$block1->addField($field3);


$field4 = new Vtiger_Field();
$field4->name = 'booking_timeslot';
$field4->table = $moduleInstance->basetable;
$field4->label = 'Booking TimeSlot';
$field4->column = 'booking_timeslot';
$field4->columntype = 'VARCHAR(255)';
$field4->uitype = 15;
$field4->displaytype = 1;
$field4->presence = 2;
$field4->typeofdata = 'V~M';
$field4->setPicklistValues(['5-6 Am', '6-7 Am', '7-8Am', '8-9Am', '9-10Am',
    '10-11 Am', '11-12 Am', '12-1 Pm', '1-2 Pm', '2-3Pm',
    '3-4 Pm', '4-5 Pm', '5-6 Pm', '6-7Pm', '7-8Pm',
    '8-9 Pm', '9-10Pm', '10-11 Pm']);
$block1->addField($field4);

$field5 = new Vtiger_Field();
$field5->name = 'booking_option';
$field5->table = $moduleInstance->basetable;
$field5->label = 'Booking Option';
$field5->column = 'booking_option';
$field5->columntype = 'VARCHAR(255)';
$field5->uitype = 15;
$field5->displaytype = 1;
$field5->presence = 2;
$field5->typeofdata = 'V~O';
$field5->setPicklistValues(['Today', 'Tomorrow', 'Custom']);
$block1->addField($field5);

$field6 = new Vtiger_Field();
$field6->name = 'booking_paymentpic';
$field6->table = $moduleInstance->basetable;
$field6->label = 'Payment Upload Image';
$field6->column = 'booking_paymentpic';
$field6->columntype = 'VARCHAR(10)';
$field6->uitype = 69;
$field6->displaytype = 1;
$field6->presence = 2;
$field6->typeofdata = 'V~O';
$block1->addField($field6);

$field = new Vtiger_Field();
$field->name = 'booking_comments';
$field->table = $moduleInstance->basetable;
$field->label = 'Comments';
$field->column = $field->name;
$field->columntype = 'VARCHAR(255)';
$field->uitype = 19;
$field->displaytype = 1;
$field->presence = 2;
$field->typeofdata = 'V~O';
$block1->addField($field);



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
