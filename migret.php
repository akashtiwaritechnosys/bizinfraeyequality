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



$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Notice');
$blockInstance = Vtiger_Block::getInstance('Notice Board', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('notice_imgurl', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'notice_imgurl';
        $field->column = 'notice_imgurl';
        $field->uitype = 17;
        $field->table = 'vtiger_notice';
        $field->label = 'Image URL';
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(255)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- Image URL Companies --- <br>";
    }
} else {
    echo "Block Does not exits -- Notice Board in Image URL-- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
$blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('emp_society', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'emp_society';
        $fieldInstance->label = 'Society Name ';
        $fieldInstance->table = 'vtiger_serviceengineer';
        $fieldInstance->column = 'emp_society';
        $fieldInstance->uitype = '16';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        $fieldInstance->setPicklistValues(array('Pride', 'Brigade', 'Mantri', 'Shobha'));
    } else {
        echo "field is already Present --- emp_society in ServiceEngineer Module --- <br>";
    }
} else {
    echo "Block does not exits --- LBL_USERLOGIN_ROLE -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
$blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('emp_starttime', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'emp_starttime';
        $fieldInstance->label = 'Start Time ';
        $fieldInstance->table = 'vtiger_serviceengineer';
        $fieldInstance->column = 'emp_starttime';
        $fieldInstance->uitype = '14';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'T~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- emp_starttime in ServiceEngineer Module --- <br>";
    }
} else {
    echo "Block does not exits --- LBL_USERLOGIN_ROLE -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
$blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('emp_endtime', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'emp_endtime';
        $fieldInstance->label = 'End Time';
        $fieldInstance->table = 'vtiger_serviceengineer';
        $fieldInstance->column = 'emp_endtime';
        $fieldInstance->uitype = '14';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'T~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- emp_endtime in ServiceEngineer Module --- <br>";
    }
} else {
    echo "Block does not exits --- LBL_USERLOGIN_ROLE -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
$blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('emp_weakoff', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'emp_weakoff';
        $fieldInstance->label = 'Week Off';
        $fieldInstance->table = 'vtiger_serviceengineer';
        $fieldInstance->column = 'emp_weakoff';
        $fieldInstance->uitype = '5';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'D~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- emp_weakoff in ServiceEngineer Module --- <br>";
    }
} else {
    echo "Block does not exits --- LBL_USERLOGIN_ROLE -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
 
$moduleInstance = Vtiger_Module::getInstance('Owner');
$blockInstance = Vtiger_Block::getInstance('Owner And Tenant Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('badge_no', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'badge_no';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Badge No';
        $fieldInstance->column = 'badge_no';
        $fieldInstance->columntype = 'VARCHAR(255)';
        $fieldInstance->uitype = 2;
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'V~O';
        $blockInstance->addField($fieldInstance);
    } else {
        echo "Field is present -- badge_no in HelpDesk --- <br>";
    }
} else {
    echo "Block does not exist -- LBL_TICKET_INFORMATION in HelpDesk -- <br>";
}
?>