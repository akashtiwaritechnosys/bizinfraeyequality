<?php
require_once("modules/com_vtiger_workflow/include.inc");
require_once("modules/com_vtiger_workflow/tasks/VTEntityMethodTask.inc");
require_once("modules/com_vtiger_workflow/VTEntityMethodManager.inc");
require_once("include/database/PearDatabase.php");
$adb = PearDatabase::getInstance();
$emm = new VTEntityMethodManager($adb);
require_once 'vtlib/Vtiger/Module.php';
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


$moduleInstance = Vtiger_Module::getInstance('Accounts');
$blockInstance = Vtiger_Block::getInstance('LBL_ACCOUNT_INFORMATION', $moduleInstance);
if ($blockInstance) {
        echo " block exits ---    -- <br>" . 'LBL_ACCOUNT_INFORMATION';
} else {
        $blockInstance = new Vtiger_Block();
        $blockInstance->label = 'LBL_ACCOUNT_INFORMATION';
        $moduleInstance->addBlock($blockInstance);
}
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('LBL_ACCOUNT_INFORMATION', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('soceity_person', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'soceity_person';
//         $field->column = 'soceity_person';
//         $field->uitype = 1;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Person Name';
//         $field->summaryfield = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~M';
//         $field->columntype = 'VARCHAR(30)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;       
//         $field->setPicklistValues($picklistValues);
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present --  soceity_person Accounts --- <br>";
//     }
// } else {
//     echo "Block Does not exits --Account information  in Accounts -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('LBL_ACCOUNT_INFORMATION', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('soceity_aadhaarpic', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'soceity_aadhaarpic';
//         $field->column = 'soceity_aadhaarpic';
//         $field->uitype = 69;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Upload Aadhaar';
//         $field->presence = 2;
//         $field->typeofdata = 'V~M';
//         $field->columntype = 'VARCHAR(30)';
//         $field->displaytype = 1;      
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present --  soceity_aadhaarpic Accounts --- <br>";
//     }
// } else {
//     echo "Block Does not exits --Account information  in Accounts -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('LBL_ACCOUNT_INFORMATION', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('aadhaar_no', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'aadhaar_no';
//         $field->column = 'aadhaar_no';
//         $field->uitype = 2;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Aadhaar Number';
//         $field->presence = 2;
//         $field->typeofdata = 'V~M';
//         $field->columntype = 'VARCHAR(30)';
//         $field->displaytype = 1;      
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present -- aadhaar_no  Accounts --- <br>";
//     }
// } else {
//     echo "Block Does not exits --Account information  in Accounts -- <br>";
// }

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('LBL_ACCOUNT_INFORMATION', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('soceity_pic', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'soceity_pic';
//         $field->column = 'soceity_pic';
//         $field->uitype = 69;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Upload Image';
//         $field->presence = 2;
//         $field->typeofdata = 'V~M';
//         $field->columntype = 'VARCHAR(30)';
//         $field->displaytype = 1;  
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present --  soceity_pic Accounts --- <br>";
//     }
// } else {
//     echo "Block Does not exits --Account information  in Accounts -- <br>";
// }
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Accounts');
$blockInstance = Vtiger_Block::getInstance('LBL_ACCOUNT_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('soceity_password', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'soceity_password';
        $field->column = 'soceity_password';
        $field->uitype = 99;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Password';
        $field->summaryfield = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(30)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;       
        $field->setPicklistValues($picklistValues);
        $blockInstance->addField($field);
    } else {
        echo "field is present --  soceity_password Accounts --- <br>";
    }
} else {
    echo "Block Does not exits --Account information  in Accounts -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
