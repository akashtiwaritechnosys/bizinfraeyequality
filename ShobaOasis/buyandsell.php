<?php

include_once 'vtlib/Vtiger/Module.php';
include_once 'vtlib/Vtiger/Package.php';
include_once 'includes/main/WebUI.php';

include_once 'include/Webservices/Utils.php';

$Vtiger_Utils_Log = true;

$MODULENAME = 'BuyAndSell';

$moduleInstance = new Vtiger_Module();
$moduleInstance->name = $MODULENAME;
$moduleInstance->label = 'Buy And Sell';
$moduleInstance->parent = "SALES";
$moduleInstance->save();

// Schema Setup
$moduleInstance->initTables();

// Webservice Setup
$moduleInstance->initWebservice();

// Field Setup
$block1 = new Vtiger_Block();
$block1->label = 'Buy And Sell Information';
$moduleInstance->addBlock($block1);

// Add fields to the module
$field0 = new Vtiger_Field();
$field0->name = 'buysell_no';
$field0->table = $moduleInstance->basetable;
$field0->label = 'Buy And Sell No';
$field0->column = $field0->name;
$field0->columntype = 'VARCHAR(255)';
$field0->uitype = 4;
$field0->displaytype = 1;
$field0->presence = 0;
$field0->typeofdata = 'V~O';
$block1->addField($field0);
$moduleInstance->setEntityIdentifier($field0);

$field1 = new Vtiger_Field();
$field1->name = 'buysell_uploadpic';
$field1->label= 'Upload Image';
$field1->table = $moduleInstance->basetable; 
$field1->column = $field1->name;
$field1->uitype = 69;
$field1->displaytype = 1;
$field1->presence = 2;
$field1->typeofdata = 'V~O';
$block1->addField($field1);

$field2 = new Vtiger_Field();
$field2->name = 'buysell_category';
$field2->table = $moduleInstance->basetable;
$field2->label = 'List Category';
$field2->column = $field2->name;
$field2->columntype = 'VARCHAR(255)';
$field2->uitype = 15;
$field2->displaytype = 1;
$field2->presence = 2;
$field2->typeofdata = 'V~O';
$field2->setPicklistValues(['Properties', 'Car & Bike','Electronics and Appliances','Furniture','Items for Sale']);
$block1->addField($field2);

$field3 = new Vtiger_Field();
$field3->name = 'buysell_title';
$field3->table = $moduleInstance->basetable;
$field3->label = 'Title';
$field3->column = $field3->name;
$field3->columntype = 'VARCHAR(255)';
$field3->uitype = 1;
$field3->displaytype = 1;
$field3->presence = 2;
$field3->typeofdata = 'V~M';
$block1->addField($field3);


$field4 = new Vtiger_Field();
$field4->name = 'buysell_specification';
$field4->table = $moduleInstance->basetable;
$field4->label = 'Specification';
$field4->column = $field4->name;
$field4->columntype = 'VARCHAR(255)';
$field4->uitype = 1;
$field4->displaytype = 1;
$field4->presence = 2;
$field4->typeofdata = 'V~M';
$block1->addField($field4);

$field5 = new Vtiger_Field();
$field5->name = 'buysell_year';
$field5->table = $moduleInstance->basetable;
$field5->label = 'Purchase Year';
$field5->column = $field5->name;
$field5->columntype = 'VARCHAR(255)';
$field5->uitype = 5;
$field5->displaytype = 1;
$field5->presence = 2;
$field5->typeofdata = 'D~M';
$block1->addField($field5);


$field9 = new Vtiger_Field();
$field9->name = 'buysell_purchase_price';
$field9->table = $moduleInstance->basetable;
$field9->label = 'Purchase Price';
$field9->column = $field9->name;
$field9->columntype = 'DECIMAL(10,2)';
$field9->uitype = 71;
$field9->displaytype = 1;
$field9->presence = 2;
$field9->typeofdata = 'v~O';
$block1->addField($field9);

$field6 = new Vtiger_Field();
$field6->name = 'buysell_selltype';
$field6->table = $moduleInstance->basetable;
$field6->label = 'Type of Sell';
$field6->column = $field6->name;
$field6->columntype = 'VARCHAR(255)';
$field6->uitype = 15;
$field6->displaytype = 1;
$field6->presence = 2;
$field6->typeofdata = 'V~O';
$field6->setPicklistValues(['Sale', 'Giveaway']);
$block1->addField($field6);

$field7 = new Vtiger_Field();
$field7->name = 'buysell_cost';
$field7->table = $moduleInstance->basetable;
$field7->label = 'Selling Price';
$field7->column = $field7->name;
$field7->columntype = 'DECIMAL(10,2)';
$field7->uitype = 71;
$field7->displaytype = 1;
$field7->presence = 2;
$field7->typeofdata = 'N~M';
$block1->addField($field7);

$field8 = new Vtiger_Field();
$field8->name = 'buysell_negotiate';
$field8->table = $moduleInstance->basetable;
$field8->label = 'Negotiable';
$field8->column = $field8->name;
$field8->columntype = 'VARCHAR(255)';
$field8->uitype = 56;
$field8->displaytype = 1;
$field8->presence = 2;
$field8->typeofdata = 'v~M';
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
