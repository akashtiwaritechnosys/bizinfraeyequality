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



 
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('DeliveryApproval');
// $blockInstance = Vtiger_Block::getInstance('Delivery Approval Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('delivery_rel_block', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'delivery_rel_block';
//         $field->column = 'delivery_rel_block';
//         $field->uitype = 10;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Block';
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'VARCHAR(100)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $id = $blockInstance->addFieldIgnite($field);
//         echo "created field --- $id ";
       
//         $invogamoduleInstance = Vtiger_Module::getInstance('SocBlocks');
//         $relationLabel  = 'DeliveryApproval';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list'
//         );
       
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'DeliveryApproval', 'SocBlocks', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- Society  in DeliveryApproval --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- Delivery Approval Information in DeliveryApproval -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
 
 
 
 
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('DeliveryApproval');
// $blockInstance = Vtiger_Block::getInstance('Delivery Approval Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('delivery_rel_society', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'delivery_rel_society';
//         $field->column = 'delivery_rel_society';
//         $field->uitype = 10;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Society No';
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'VARCHAR(100)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $id = $blockInstance->addFieldIgnite($field);
//         echo "created field --- $id ";
       
//         $invogamoduleInstance = Vtiger_Module::getInstance('Plat');
//         $relationLabel  = 'DeliveryApproval';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list'
//         );
       
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'DeliveryApproval', 'Plat', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- Society  in DeliveryApproval --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- Delivery Approval Information in DeliveryApproval -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
 
 
 
// $moduleInstance = Vtiger_Module::getInstance('DeliveryApproval');
// $blockInstance = Vtiger_Block::getInstance('Delivery Approval Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('approval_status', $moduleInstance);    
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'approval_status';
//         $fieldInstance->label = 'Approval Status';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'approval_status';
//         $fieldInstance->uitype = '15';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->displaytype = '1';
//         $fieldInstance->defaultvalue = 'Pending';
 
//         $blockInstance->addField($fieldInstance);
 
//         // Set picklist values for Approval Status
//         $fieldInstance->setPicklistValues(array('Pending', 'Accepted', 'Rejected'));
 
//         echo "Picklist field 'Approval Status' created successfully with values 'Accepted' and 'Rejected'.<br>";
//     } else {
//         echo "Field 'guest_approval_status' already exists in DeliveryApproval Module.<br>";
 
//         // Update picklist values for Approval Status
//         $fieldInstance->setPicklistValues(array('Pending', 'Accepted', 'Rejected'));
//         echo "Picklist values updated to include 'Accepted' and 'Rejected'.<br>";
//     }
// } else {
//     echo "Block 'Delivery Approval Information' does not exist.<br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;


// $moduleInstance = Vtiger_Module::getInstance('InfraEmployee');
// $blockInstance = Vtiger_Block::getInstance('Infra_Employee_Information', $moduleInstance);
 
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('badge_no', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'badge_no';
//         $fieldInstance->table = 'vtiger_infraemployee';
//         $fieldInstance->label = 'Employee Id';
//         $fieldInstance->column = 'badge_no';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->displaytype = '2';
//         $fieldInstance->uitype = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- Infra id in InfraEmployee --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Infra_Employee_Information in InfraEmployee -- <br>";
// }
 
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;


// $moduleInstance = Vtiger_Module::getInstance('InfraEmployee');
// $blockInstance = Vtiger_Block::getInstance('Infra Employee Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('infraemp_approval_status', $moduleInstance);    
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'infraemp_approval_status';
//         $fieldInstance->label = 'Approval Status';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'infraemp_approval_status';
//         $fieldInstance->uitype = '15';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->displaytype = '1';
//         $fieldInstance->defaultvalue = 'Pending';
 
//         $blockInstance->addField($fieldInstance);
 
//         // Set picklist values for Approval Status
//         $fieldInstance->setPicklistValues(array('Pending', 'Accepted', 'Rejected'));
 
//         echo "Picklist field 'Approval Status' created successfully with values 'Accepted' and 'Rejected'.<br>";
//     } else {
//         echo "Field 'infraemp_approval_status' already exists in InfraEmployee Module.<br>";
 
//         // Update picklist values for Approval Status
//         $fieldInstance->setPicklistValues(array('Pending', 'Accepted', 'Rejected'));
//         echo "Picklist values updated to include 'Accepted' and 'Rejected'.<br>";
//     }
// } else {
//     echo "Block 'Infra_Employee_Information' does not exist.<br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;




// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('InfraEmployee');
// $blockInstance = Vtiger_Block::getInstance('Infra Employee Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('infraemp_role', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'infraemp_role';
//         $fieldInstance->label = 'Role';
//         $fieldInstance->table = 'vtiger_infraemployee';
//         $fieldInstance->column = 'infraemp_role';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('Marketing'));
//     } else {
//         echo "field is already Present --- infraemp_role in InfraEmployee Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Infra_Employee_Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;


$moduleInstance = Vtiger_Module::getInstance('Vendors');
$blockInstance = Vtiger_Block::getInstance('LBL_VENDOR_INFORMATION', $moduleInstance);

    if ($blockInstance) {
        $fieldInstance = Vtiger_Field::getInstance('vendor_latitude', $moduleInstance);

        if (!$fieldInstance) {
            $fieldInstance = new Vtiger_Field();
            $fieldInstance->name = 'vendor_latitude';
            $fieldInstance->label = 'Latitude';
            $fieldInstance->table = 'vtiger_vendor'; 
            $fieldInstance->column = 'vendor_latitude';
            $fieldInstance->uitype = 1; 
            $fieldInstance->presence = 2; 
            $fieldInstance->typeofdata = 'V~0';
            $fieldInstance->columntype = 'VARCHAR(20)';
            $fieldInstance->defaultvalue = NULL;
        } else {
            echo "field is already Present --- vendor_latitude in Vendors Module --- <br>";
        }
    } else {
        echo "Block does not exits --- LBL_VENDOR_INFORMATION -- <br>";
    }
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;