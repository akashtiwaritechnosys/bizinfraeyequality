<?php
require_once("modules/com_vtiger_workflow/include.inc");
require_once("modules/com_vtiger_workflow/tasks/VTEntityMethodTask.inc");
require_once("modules/com_vtiger_workflow/VTEntityMethodManager.inc");
require_once("include/database/PearDatabase.php");
$adb = PearDatabase::getInstance();
$emm = new VTEntityMethodManager($adb);
require_once 'vtlib/Vtiger/Module.php';



// Address Field Added For Vendors//


$vendorModule = Vtiger_Module::getInstance('Vendors');
if ($vendorModule) {
    $blockInstance = Vtiger_Block::getInstance('LBL_VENDOR_ADDRESS_INFORMATION', $vendorModule);

    if ($blockInstance) {
        $fieldInstance = Vtiger_Field::getInstance('address', $vendorModule);

        if (!$fieldInstance) {
            $field = new Vtiger_Field();
            $field->name = 'address';
            $field->column = 'address';
            $field->uitype = 1;
            $field->table = $vendorModule->basetable;
            $field->label = 'Address';
            $field->readonly = 1;
            $field->presence = 2;
            $field->typeofdata = 'V~M';
            $field->columntype = 'TEXT';
            $field->displaytype = 1;
            $field->masseditable = 1;
            $blockInstance->addField($field);

            echo "Field 'address' successfully added to the Vendors module.<br>";
        } else {
            echo "Field 'address' already exists in the Vendors module.<br>";
        }
    } else {
        echo "Block 'LBL_VENDOR_ADDRESS_INFORMATION' does not exist in the Vendors module.<br>";
    }
} else {
    echo "Module 'Vendors' does not exist.<br>";
}

// District Field Added For Vendors//


$vendorModule = Vtiger_Module::getInstance('Vendors');
if ($vendorModule) {
    $blockInstance = Vtiger_Block::getInstance('LBL_VENDOR_ADDRESS_INFORMATION', $vendorModule);

    if ($blockInstance) {
        $fieldInstance = Vtiger_Field::getInstance('district', $vendorModule);

        if (!$fieldInstance) {
            $field = new Vtiger_Field();
            $field->name = 'district';
            $field->column = 'district';
            $field->uitype = 1;
            $field->table = $vendorModule->basetable;
            $field->label = 'District';
            $field->readonly = 1;
            $field->presence = 2;
            $field->typeofdata = 'V~M';
            $field->columntype = 'TEXT';
            $field->displaytype = 1;
            $field->masseditable = 1;
            $blockInstance->addField($field);

            echo "Field 'district' successfully added to the Vendors module.<br>";
        } else {
            echo "Field 'district' already exists in the Vendors module.<br>";
        }
    } else {
        echo "Block 'LBL_VENDOR_ADDRESS_INFORMATION' does not exist in the Vendors module.<br>";
    }
} else {
    echo "Module 'Vendors' does not exist.<br>";
}

//Type Of Services Field Added For Vendors//


$vendorModule = Vtiger_Module::getInstance('Vendors');
if ($vendorModule) {
    $blockInstance = Vtiger_Block::getInstance('LBL_VENDOR_INFORMATION', $vendorModule);

    if ($blockInstance) {
        $fieldInstance = Vtiger_Field::getInstance('type_of_services', $vendorModule);

        if (!$fieldInstance) {
            $field = new Vtiger_Field();
            $field->name = 'type_of_services';
            $field->column = 'type_of_services';
            $field->uitype = 1;
            $field->table = $vendorModule->basetable;
            $field->label = 'Type Of Services';
            $field->readonly = 1;
            $field->presence = 2;
            $field->typeofdata = 'V~O';
            $field->columntype = 'TEXT';
            $field->displaytype = 1;
            $field->masseditable = 1;
            $blockInstance->addField($field);

            echo "Field 'type_of_services' successfully added to the Vendors module.<br>";
        } else {
            echo "Field 'type_of_services' already exists in the Vendors module.<br>";
        }
    } else {
        echo "Block 'LBL_VENDOR_INFORMATION' does not exist in the Vendors module.<br>";
    }
} else {
    echo "Module 'Vendors' does not exist.<br>";
}
