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
// $invoiceModule = Vtiger_Module::getInstance('GuestApproval');
// $blockInstance = Vtiger_Block::getInstance('LBL_GUESTAPPROVAL_INFORMATION', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('guest_block', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'guest_block';
//         $field->column = 'guest_block';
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
//         $relationLabel  = 'GuestApproval';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list'
//         );

//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'GuestApproval', 'SocBlocks', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- Society  in GuestApproval --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in GuestApproval -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;




// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('GuestApproval');
// $blockInstance = Vtiger_Block::getInstance('LBL_GUESTAPPROVAL_INFORMATION', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('guest_society', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'guest_society';
//         $field->column = 'guest_society';
//         $field->uitype = 10;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Society';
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
//         $relationLabel  = 'GuestApproval';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list'
//         );

//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'GuestApproval', 'Plat', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- Society  in GuestApproval --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in GuestApproval -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;




// $moduleInstance = Vtiger_Module::getInstance('GuestApproval');
// $blockInstance = Vtiger_Block::getInstance('LBL_GUESTAPPROVAL_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('guest_approval_status', $moduleInstance);    
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'guest_approval_status';
//         $fieldInstance->label = 'Approval Status';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'guest_approval_status'; 
//         $fieldInstance->uitype = '15';
//         $fieldInstance->presence = '2'; 
//         $fieldInstance->typeofdata = 'V~O'; 
//         $fieldInstance->columntype = 'VARCHAR(255)'; 
//         $fieldInstance->displaytype = '1'; 
//         $fieldInstance->defaultvalue = 'Rejected'; 

//         $blockInstance->addField($fieldInstance);

//         // Set picklist values for Approval Status
//         $fieldInstance->setPicklistValues(array('Pending', 'Accepted', 'Rejected'));

//         echo "Picklist field 'Approval Status' created successfully with values 'Accepted' and 'Rejected'.<br>";
//     } else {
//         echo "Field 'guest_approval_status' already exists in GuestApproval Module.<br>";

//         // Update picklist values for Approval Status
//         $fieldInstance->setPicklistValues(array('Pending', 'Accepted', 'Rejected'));
//         echo "Picklist values updated to include 'Accepted' and 'Rejected'.<br>";
//     }
// } else {
//     echo "Block 'LBL_GUESTAPPROVAL_INFORMATION' does not exist.<br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('GuestApproval');
// $blockInstance = Vtiger_Block::getInstance('LBL_GUESTAPPROVAL_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('resident_role', $moduleInstance);    
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'resident_role';
//         $fieldInstance->label = 'Resident As A';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'resident_role';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '2'; 
//         $fieldInstance->typeofdata = 'V~O'; 
//         $fieldInstance->columntype = 'VARCHAR(255)'; 
//         $fieldInstance->displaytype = '1'; 
//         $fieldInstance->defaultvalue = 'Owner'; 

//         $blockInstance->addField($fieldInstance);

//         // Set picklist values for Resident As A';
//         $fieldInstance->setPicklistValues(array('IOwner', 'Tenant'));

//         echo "Picklist field 'Resident As A' fully with values 'Accepted' and 'Rejected'.<br>";
//     } else {
//         echo "Field 'resident_role' already exists in GuestApproval Module.<br>";

//         // Update picklist values for Resident As A';
//         $fieldInstance->setPicklistValues(array('Owner', 'Tenant'));
//         echo "Picklist values updated to include 'Accepted' and 'Rejected'.<br>";
//     }
// } else {
//     echo "Block 'LBL_GUESTAPPROVAL_INFORMATION' does not exist.<br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;




// // DeliveryApproval Module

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
//         echo "field is present -- Society no in DeliveryApproval --- <br>";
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



// $moduleInstance = Vtiger_Module::getInstance('DeliveryApproval');
// $blockInstance = Vtiger_Block::getInstance('Delivery Approval Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('resident_role', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'resident_role';
//         $fieldInstance->label = 'Resident As A';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'resident_role';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->displaytype = '1';
//         $fieldInstance->defaultvalue = 'Owner';

//         $blockInstance->addField($fieldInstance);

//         // Set picklist values for Resident As A';
//         $fieldInstance->setPicklistValues(array('Owner', 'Tenant'));

//         echo "Picklist field 'Resident As A' fully with values 'Accepted' and 'Rejected'.<br>";
//     } else {
//         echo "Field 'resident_role' already exists in DeliveryApproval Module.<br>";

//         // Update picklist values for Resident As A';
//         $fieldInstance->setPicklistValues(array('Owner', 'Tenant'));
//         echo "Picklist values updated to include 'Accepted' and 'Rejected'.<br>";
//     }
// } else {
//     echo "Block 'Delivery Approval Information' does not exist.<br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;






// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Patrolling');
// $blockInstance = Vtiger_Block::getInstance('Patrolling Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('patrol_distance', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'patrol_distance';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Distance';
//         $fieldInstance->column = 'patrol_distance';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->displaytype = '1';
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- patrol_distance in Patrolling --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Patrolling Information in Patrolling -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;



// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Patrolling');
// $blockInstance = Vtiger_Block::getInstance('Patrolling Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('patrol_pic', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'patrol_pic';
//         $fieldInstance->label = 'Upload Pic';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'patrol_pic';
//         $fieldInstance->uitype = '69';
//         $fieldInstance->presence = '2';
//         $field->displaytype = 1;
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(200)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- patrol_pic in Patrolling Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Patrolling Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;





// $moduleInstance = Vtiger_Module::getInstance('Patrolling');
// $blockInstance = Vtiger_Block::getInstance('Patrolling Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('patrolling_status', $moduleInstance);    
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'patrolling_status';
//         $fieldInstance->label = 'Patrolling Status';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'patrolling_status';
//         $fieldInstance->uitype = 15; 
//         $fieldInstance->presence = 0; 
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->displaytype = 1;

//         $blockInstance->addField($fieldInstance);

//         $fieldInstance->setPicklistValues(array('Live', 'Completed'));

//         echo "Picklist field 'Patrolling Status' created successfully with values 'Live' and 'Completed'.<br>";
//     } else {
//         echo "Field 'patrolling_status' already exists in Patrolling module.<br>";

//         $fieldInstance->setPicklistValues(array('Live', 'Completed'));
//         echo "Picklist values updated to include 'Live' and 'Completed'.<br>";
//     }
// } else {
//     echo "Block 'Patrolling Information' does not exist.<br>";
// }






// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Patrolling');
// $blockInstance = Vtiger_Block::getInstance('Patrolling Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('scanned_latitude', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'scanned_latitude';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Scanned Latitude';
//         $fieldInstance->column = 'scanned_latitude';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- scanned_latitude in Patrolling --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Patrolling Information in Patrolling -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;




// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Patrolling');
// $blockInstance = Vtiger_Block::getInstance('Patrolling Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('patrol_end_timing', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'patrol_end_timing';
//         $fieldInstance->label = 'End Time';
//         $fieldInstance->table =  $moduleInstance->basetable;
//         $fieldInstance->column = 'patrol_end_timing';
//         $fieldInstance->uitype = '2';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'T~O';
//         $fieldInstance->columntype = 'TIME';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- patrol_end_timing in Patrolling Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Patrolling Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;




// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('GuardDir');
// $blockInstance = Vtiger_Block::getInstance('Guard Directory Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('guard_block', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'guard_block';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Block';
//         $fieldInstance->column = 'guard_block';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- guard_block in GuardDir --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Guard Directory Information in GuardDir -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;




// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Patrolling');
// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('Patrolling Information', $moduleInstance);
//     $fieldInstance = Vtiger_Field::getInstance('patrol_guard', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'patrol_guard';
//         $fieldInstance->label = 'Guard';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'patrol_guard';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->uitype = 10;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setRelatedModules(['GuardDir']);
//         echo "Field 'patrol_guard' created in 'Patrolling' module.<br>";
//     } else {
//         echo "Field 'patrol_guard' already exists in 'Patrolling' module.<br>";
//     }
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;





// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('GuardDir');
// $blockInstance = Vtiger_Block::getInstance('Guard Directory Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('no_of_Patrolling', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'no_of_Patrolling'; 
//         $fieldInstance->label = 'No of Patrolling';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'no_of_Patrolling';
//         $fieldInstance->columntype = 'INT(11)';
//         $fieldInstance->uitype = 7;
//         $fieldInstance->presence = 2;
//         $fieldInstance->displaytype = 2;
//         $fieldInstance->typeofdata = 'I~O'; 

//         $blockInstance->addField($fieldInstance);
//         echo "Field 'No of Patrolling' created in GuardDir module.<br>";
//     } else {
//         echo "Field 'No of Patrolling' already exists in GuardDir module.<br>";
//     }
// } else {
//     echo "Block 'Guard Directory Information' does not exist in GuardDir module.<br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;







// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Patrolling');
// $blockInstance = Vtiger_Block::getInstance('Patrolling Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('patrol_date', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'patrol_date';
//         $fieldInstance->label = 'Date';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'patrol_date';
//         $fieldInstance->uitype = '5';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'D~O';
//         $fieldInstance->columntype = 'DATE';
//         $fieldInstance->displaytype = '1';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
        
//     } else {
//         echo "field is already Present --- patrol_date in Patrolling Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Patrolling Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;



// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Scanner');
// $blockInstance = Vtiger_Block::getInstance('Scanned Locations Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('scanned_time', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'scanned_time';
//         $fieldInstance->label = 'Scanned Time';
//         $fieldInstance->table =  $moduleInstance->basetable;
//         $fieldInstance->column = 'scanned_time';
//         $fieldInstance->uitype = '2';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'T~O';
//         $fieldInstance->columntype = 'TIME';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- scanned_time in Scanner Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Scanned Locations Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;




// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Scanner');
// $blockInstance = Vtiger_Block::getInstance('Scanned Locations Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('scanned_date', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'scanned_date';
//         $fieldInstance->label = 'Scanned Date';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'scanned_date';
//         $fieldInstance->uitype = '5';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'D~O';
//         $fieldInstance->columntype = 'DATE';
//         $fieldInstance->displaytype = '1';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
        
//     } else {
//         echo "field is already Present --- scanned_date in Scanner Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Scanned Locations Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;



// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Scanner');
// $blockInstance = Vtiger_Block::getInstance('Scanned Locations Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('scan_image', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'scan_image';
//         $fieldInstance->label = 'Scan Img';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'scan_image';
//         $fieldInstance->uitype = '69';
//         $fieldInstance->presence = '2';
//         $field->displaytype = 1;
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(200)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- scan_image in Scanner Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Scanned Locations Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;





// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Scanner');
// $blockInstance = Vtiger_Block::getInstance('Scanned Locations Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('status', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'status';
//         $fieldInstance->label = 'Status';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'status';
//         $fieldInstance->uitype = '15';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('Active', 'Missed', 'Delayed'));
//     } else {
//         echo "field is already Present --- status in Scanner Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Scanned Locations Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;





// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Scanner');
// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('Scanned Locations Information', $moduleInstance);
//     $fieldInstance = Vtiger_Field::getInstance('scan_guard', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'scan_guard';
//         $fieldInstance->label = 'Guard';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'scan_guard';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->uitype = 10;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setRelatedModules(['GuardDir']);
//         echo "Field 'scan_guard' created in 'Scanner' module.<br>";
//     } else {
//         echo "Field 'scan_guard' already exists in 'Scanned Locations Information' module.<br>";
//     }
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;




// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Scanner');
// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('Scanned Locations Information', $moduleInstance);
//     $fieldInstance = Vtiger_Field::getInstance('scan_Patrolling', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'scan_Patrolling';
//         $fieldInstance->label = 'Patrolling';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'scan_Patrolling';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->uitype = 10;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setRelatedModules(['Patrolling']);
//         echo "Field 'scan_Patrolling' created in 'Scanner' module.<br>";
//     } else {
//         echo "Field 'scan_Patrolling' already exists in 'Scanned Locations Information' module.<br>";
//     }
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;




// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Patrolling');
// $blockInstance = Vtiger_Block::getInstance('Patrolling Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('patrolling_id', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'patrolling_id';
//         $fieldInstance->label = 'Patrolling Id';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'patrolling_id';
//         $fieldInstance->uitype = '4';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- patrolling_id in ServiceEngineer Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- LBL_USERLOGIN_ROLE -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;




// $moduleInstance = Vtiger_Module::getInstance('Scanner');
// $blockInstance = Vtiger_Block::getInstance('Scanned Locations Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('scanner_status', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'scanner_status';
//         $fieldInstance->label = 'Status';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'scanner_status';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->displaytype = '1';
//         $fieldInstance->defaultvalue = 'Select an Option';

//         $blockInstance->addField($fieldInstance);

//         // Set picklist values for Status';
//         $fieldInstance->setPicklistValues(array('Active', 'Completed'));

//         echo "Picklist field 'Status' fully with values 'Active' and 'Completed'.<br>";
//     } else {
//         echo "Field 'scanner_status' already exists in Scanner Module.<br>";

//         // Update picklist values for Status';
//         $fieldInstance->setPicklistValues(array('Active', 'Completed'));
//         echo "Picklist values updated to include 'Active' and 'Completed'.<br>";
//     }
// } else {
//     echo "Block 'Scanned Locations Information' does not exist.<br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;



// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Scanner');
// $blockInstance = Vtiger_Block::getInstance('Scanned Locations Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('scanner_distance', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'scanner_distance';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Distance';
//         $fieldInstance->column = 'scanner_distance';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->displaytype = '1';
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- scanner_distance in Scanner --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Scanned Locations Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;



// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Patrolling');
// $blockInstance = Vtiger_Block::getInstance('Patrolling Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('patrol_duration', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'patrol_duration';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Duration';
//         $fieldInstance->column = 'patrol_duration';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 1;
//         $fieldInstance->presence = 2;
//         $field->displaytype = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- patrol_duration in Patrolling --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Patrolling Information in Patrolling -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Patrolling');
// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('Patrolling Information', $moduleInstance);
//     $fieldInstance = Vtiger_Field::getInstance('patrol_guird', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'patrol_guird';
//         $fieldInstance->label = 'Guard';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'patrol_guird';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->uitype = 10;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setRelatedModules(['GuardDir']);
//         echo "Field 'patrol_guird' created in 'Patrolling' module.<br>";
//     } else {
//         echo "Field 'patrol_guird' already exists in 'Patrolling' module.<br>";
//     }
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;




// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Scanner');
// $blockInstance = Vtiger_Block::getInstance('Scanned Locations Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('patrol_end_timing', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'patrol_end_timing';
//         $fieldInstance->label = 'End Time';
//         $fieldInstance->table =  $moduleInstance->basetable;
//         $fieldInstance->column = 'patrol_end_timing';
//         $fieldInstance->uitype = '2';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'T~O';
//         $fieldInstance->columntype = 'TIME';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- patrol_end_timing in Scanner Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Scanner Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;




// $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Patrolling', 'CalculateDurationPatrolling'));
// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("Patrolling", "CalculateDurationPatrolling", "modules/Patrolling/CalculateDurationPatrolling.php", "CalculateDurationPatrolling");
//     echo "Workflow function 'CalculateDurationPatrolling' registered successfully in Patrolling Module.<br>";
// } else {
//     echo "Workflow function 'CalculateDurationPatrolling' already exists in Patrolling Module.<br>";
// }

// $emm = null;