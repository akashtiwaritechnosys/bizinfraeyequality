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


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Owner');
// $blockInstance = Vtiger_Block::getInstance('Owner And Tenant Information', $moduleInstance);
// // if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('owntenant_type_residing', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'owntenant_type_residing';
//         $fieldInstance->label = 'Type Of Residing';
//         $fieldInstance->table = 'vtiger_owner';
//         $fieldInstance->column = 'owntenant_type_residing';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('Moving In', 'Current Residing'));
//     } else {
//         echo "field is already Present --- owntenant_type_Residing in ServiceEngineer Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- LBL_USERLOGIN_ROLE -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;



// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('WaterTank');
// $blockInstance = Vtiger_Block::getInstance('LBL_WATERTANK_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('wtend_date', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'wtend_date';
//         $fieldInstance->label = 'Choose end Date';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'wtend_date';
//         $fieldInstance->uitype = '5';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'D~O';
//         $fieldInstance->columntype = 'DATE';
//         $fieldInstance->displaytype = '1';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
        
//     } else {
//         echo "field is already Present --- wtend_date in WaterTank Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- LBL_WATERTANK_INFORMATION -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
// $blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('emp_block', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'emp_block';
//         $fieldInstance->label = 'Block';
//         $fieldInstance->table = 'vtiger_serviceengineer';
//         $fieldInstance->column = 'emp_block';
//         $fieldInstance->uitype = '15';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('Common Area', 'Society Office', 'Club House', 'Party Hall'));
//     } else {
//         echo "field is already Present --- emp_block in ServiceEngineer Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- LBL_USERLOGIN_ROLE -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
// $blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('emp_adharpic', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'emp_adharpic';
//         $fieldInstance->label = 'Upload Aadhaar ';
//         $fieldInstance->table = 'vtiger_serviceengineer';
//         $fieldInstance->column = 'emp_adharpic';
//         $fieldInstance->uitype = '69';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(200)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- emp_adharpic in ServiceEngineer Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- LBL_USERLOGIN_ROLE -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('WaterTank');

// $blockInstance = Vtiger_Block::getInstance('LBL_WATERTANK_INFORMATION', $moduleInstance);

// if ($blockInstance) {

//     $fieldInstance = Vtiger_Field::getInstance('wt_statusinfo', $moduleInstance);
    
//     if (!$fieldInstance) {
     
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'wt_statusinfo';
//         $fieldInstance->label = 'Status';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'wt_statusinfo'; 
//         $fieldInstance->uitype = '15';
//         $fieldInstance->presence = '2'; 
//         $fieldInstance->typeofdata = 'V~O'; 
//         $fieldInstance->columntype = 'VARCHAR(255)'; 
//         $fieldInstance->displaytype = '1'; 
//         $fieldInstance->defaultvalue = 'Initiated'; 

       
//         $blockInstance->addField($fieldInstance);

        
//         $fieldInstance->setPicklistValues(array('Initiated', 'Ongoing', 'Expired'));

//         echo "Picklist field 'Status' created successfully with values 'Initiated', 'Ongoing', and 'Expired'.<br>";
//     } else {
//         echo "Field 'wt_statusinfo' already exists in WaterTank Module.<br>";

        
//         $fieldInstance->setPicklistValues(array('Initiated', 'Ongoing', 'Expired'));
//         echo "Picklist values updated to include 'Initiated', 'Ongoing', and 'Expired'.<br>";
//     }
// } else {
//     echo "Block 'LBL_WATERTANK_INFORMATION' does not exist.<br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Visitors');
// $blockInstance = Vtiger_Block::getInstance('Visitors Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('visitor_startingtime', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'visitor_startingtime';
//         $fieldInstance->label = 'Starting Time';
//         $fieldInstance->table = 'vtiger_visitors';
//         $fieldInstance->column = 'visitor_startingtime';
//         $fieldInstance->uitype = '14';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'T~O';
//         $fieldInstance->columntype = 'TIME';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- visitor_startingtime in ServiceEngineer Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Visitors Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Visitors');
// $blockInstance = Vtiger_Block::getInstance('Visitors Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('visitor_valid', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'visitor_valid';
//         $fieldInstance->label = 'Valid For';
//         $fieldInstance->table = 'vtiger_visitors';
//         $fieldInstance->column = 'visitor_valid';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('1 Hour', '2 Hour', '4 Hour', '8 Hour', '12 Hour', '24 Hour'));
//     } else {
//         echo "field is already Present --- visitor_valid in ServiceEngineer Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Visitors Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Owner');
// $blockInstance = Vtiger_Block::getInstance('Owner And Tenant Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('owntenant_passcode', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'owntenant_passcode';
//         $fieldInstance->label = 'Passcode';
//         $fieldInstance->table = 'vtiger_owner';
//         $fieldInstance->column = 'owntenant_passcode';
//         $fieldInstance->uitype = '4';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- owntenant_passcode in ServiceEngineer Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- LBL_USERLOGIN_ROLE -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('WaterTank');
// $blockInstance = Vtiger_Block::getInstance('LBL_WATERTANK_INFORMATION', $moduleInstance);

// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('wtcapacity', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'wtcapacity';
//         $fieldInstance->label = 'Water Tank Capacity';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'wtcapacity';
//         $fieldInstance->uitype = '1'; 
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'V~M'; 
//         $fieldInstance->columntype = 'VARCHAR(255)'; 
//         $fieldInstance->displaytype = '1';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
        
//     } else {
//         echo "field is already Present --- wtcapacity in WaterTank Module --- <br>";
//     }
// } else {
//     echo "Block does not exist --- LBL_WATERTANK_INFORMATION -- <br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('WaterTank', 'CalculateWatertankStatus'));
// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("WaterTank", "CalculateWatertankStatus", "modules/WaterTank/CalculateWatertankStatus.php", "CalculateWatertankStatus");
//     echo "Workflow function 'CalculateWatertankStatus' registered successfully in WaterTank Module.<br>";
// } else {
//     echo "Workflow function 'CalculateWatertankStatus' already exists in WaterTank Module.<br>";
// }
// $emm = null;
// $moduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
// $blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('emp_weakoff', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'emp_weakoff';
//         $fieldInstance->label = 'Week Off ';
//         $fieldInstance->table = 'vtiger_serviceengineer';
//         $fieldInstance->column = 'emp_weakoff';
//         $fieldInstance->uitype = '33';
//         $fieldInstance->presence = '2';
//         $fieldInstance->generatedtype = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(200)';
//         $fieldInstance->defaultvalue = NULL;
//         $picklistValues = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']; 
//         $fieldInstance->setPicklistValues($picklistValues);
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- emp_weakoff in ServiceEngineer Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- LBL_USERLOGIN_ROLE -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('WaterTank');
// $blockInstance = Vtiger_Block::getInstance('LBL_WATERTANK_INFORMATION', $moduleInstance);

// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('wt_approval_status', $moduleInstance);
    
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'wt_approval_status';
//         $fieldInstance->label = 'Approval Status';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'wt_approval_status'; 
//         $fieldInstance->uitype = '15';
//         $fieldInstance->presence = '2'; 
//         $fieldInstance->typeofdata = 'V~O'; 
//         $fieldInstance->columntype = 'VARCHAR(255)'; 
//         $fieldInstance->displaytype = '1'; 
//         $fieldInstance->defaultvalue = 'Rejected'; 

//         $blockInstance->addField($fieldInstance);

//         // Set picklist values for Approval Status
//         $fieldInstance->setPicklistValues(array('Accepted', 'Rejected'));

//         echo "Picklist field 'Approval Status' created successfully with values 'Accepted' and 'Rejected'.<br>";
//     } else {
//         echo "Field 'wt_approval_status' already exists in WaterTank Module.<br>";

//         // Update picklist values for Approval Status
//         $fieldInstance->setPicklistValues(array('Accepted', 'Rejected'));
//         echo "Picklist values updated to include 'Accepted' and 'Rejected'.<br>";
//     }
// } else {
//     echo "Block 'LBL_WATERTANK_INFORMATION' does not exist.<br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('LBL_ACCOUNT_INFORMATION', $moduleInstance);
 
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('soc_pincode', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'soc_pincode';
//         $fieldInstance->table = 'vtiger_account';
//         $fieldInstance->label = 'Pincode';
//         $fieldInstance->column = 'soc_pincode';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- soc_pincode in Accounts --- <br>";
//     }
// } else {
//     echo "Block does not exist -- LBL_ACCOUNT_INFORMATION in Accounts -- <br>";
// }
 
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('LBL_ACCOUNT_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('soc_city', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'soc_city';
//         $fieldInstance->table = 'vtiger_account';
//         $fieldInstance->label = 'City';
//         $fieldInstance->column = 'soc_city';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- soc_city in Accounts --- <br>";
//     }
// } else {
//     echo "Block does not exist -- LBL_ACCOUNT_INFORMATION in Accounts -- <br>";
// }
 
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('LBL_ACCOUNT_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('soc_district', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'soc_district';
//         $fieldInstance->table = 'vtiger_account';
//         $fieldInstance->label = 'District';
//         $fieldInstance->column = 'soc_district';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- soc_district in Accounts --- <br>";
//     }
// } else {
//     echo "Block does not exist -- LBL_ACCOUNT_INFORMATION in Accounts -- <br>";
// }
 
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('LBL_ACCOUNT_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('soc_state', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'soc_state';
//         $fieldInstance->table = 'vtiger_account';
//         $fieldInstance->label = 'State';
//         $fieldInstance->column = 'soc_state';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- soc_state in Accounts --- <br>";
//     }
// } else {
//     echo "Block does not exist -- LBL_ACCOUNT_INFORMATION in Accounts -- <br>";
// }
 
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;



// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Inout');
// $blockInstance = Vtiger_Block::getInstance('LBL_INOUT_INFORMATION', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('watertankid', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'watertankid';
//         $field->column = 'watertankid';
//         $field->uitype = 10;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Water Tank record';
//         $field->summaryfield = 1;
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'I~O';
//         $field->columntype = 'INT(10)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $field->defaultvalue = 0;
//         $id = $blockInstance->addFieldIgnite($field);
//         echo "igggggggggggggggggggg mission created field --- $id ";
//         // ------------------ invoga
//         $invogamoduleInstance = Vtiger_Module::getInstance('WaterTank');
//         $relationLabel  = 'Inout';
//         $invogamoduleInstance->setRelatedList(
//               $invoiceModule, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );
//         // ------------------------invoga
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Inout', 'WaterTank', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- watertankid  in Inout--- <br>";
//     }
// } else {
//     echo "Block Does not exits --LBL_INOUT_INFORMATION  in Inout -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;




// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Inout');
// $blockInstance = Vtiger_Block::getInstance('LBL_INOUT_INFORMATION', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('watertankid', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'watertankid';
//         $field->column = 'watertankid';
//         $field->uitype = 10;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Water Tank record';
//         $field->summaryfield = 1;
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'I~O';
//         $field->columntype = 'INT(10)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $field->defaultvalue = 0;
//         $id = $blockInstance->addFieldIgnite($field);
//         echo "igggggggggggggggggggg mission created field --- $id ";
//         // ------------------ invoga
//         $invogamoduleInstance = Vtiger_Module::getInstance('WaterTank');
//         $relationLabel  = 'Inout';
//         $invogamoduleInstance->setRelatedList(
//               $invoiceModule, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );
//         // ------------------------invoga
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Inout', 'WaterTank', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- watertankid  in Inout--- <br>";
//     }
// } else {
//     echo "Block Does not exits --LBL_INOUT_INFORMATION  in Inout -- <br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('LBL_TICKET_INFORMATION', $moduleInstance);
 
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('tic_type', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'tic_type';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Ticket Type';
//         $fieldInstance->column = 'tic_type';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 15;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~M';
//         $picklistValues = ['Personal','Community'];
//         $fieldInstance->setPicklistValues($picklistValues);
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- tic_type in HelpDesk --- <br>";
//     }
// } else {
//     echo "Block does not exist -- LBL_TICKET_INFORMATION in Accounts -- <br>";
// }
 
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('LBL_TICKET_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('tic_category', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'tic_category';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Category';
//         $fieldInstance->column = 'tic_category';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 15;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~M';
//         $picklistValues = ['Electricity','Plumbing','Security','Cleaning','Lift','Club House','Housekeeping','Society Water','Gym','Common Area','Civil','Party Hall','Swimming Pool'];
//         $fieldInstance->setPicklistValues($picklistValues);
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- tic_category in Accounts --- <br>";
//     }
// } else {
//     echo "Block does not exist -- LBL_TICKET_INFORMATION in Accounts -- <br>";
// }
 
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('LBL_TICKET_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('tic_pin_location', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'tic_pin_location';
//         $fieldInstance->table =  $moduleInstance->basetable;
//         $fieldInstance->label = 'Pin Location';
//         $fieldInstance->column = 'tic_pin_location';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 15;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~M';
//         $picklistValues = ['Club House','Common Area','Gate','Society Office','A','B','C','D'];
//         $fieldInstance->setPicklistValues($picklistValues);
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- tic_pin_location in HelpDesk --- <br>";
//     }
// } else {
//     echo "Block does not exist -- LBL_TICKET_INFORMATION in HelpDesk -- <br>";
// }
 
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('LBL_TICKET_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('tic_description', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'tic_description';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Description';
//         $fieldInstance->column = 'tic_description';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 1;
//         $fieldInstance-> generatedtype = '2';
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~M';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- tic_description in HelpDesk --- <br>";
//     }
// } else {
//     echo "Block does not exist -- LBL_TICKET_INFORMATION in HelpDesk -- <br>";
// }
 
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
 
$moduleInstance = Vtiger_Module::getInstance('Visitors');
$blockInstance = Vtiger_Block::getInstance('Visitors Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('visitor_in', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'visitor_in';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Allow In';
        $fieldInstance->column = 'visitor_in';
        $fieldInstance->columntype = 'VARCHAR(255)';
        $fieldInstance->uitype = 56;
        $fieldInstance-> generatedtype = '2';
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'C~O';
        $blockInstance->addField($fieldInstance);
    } else {
        echo "Field is present -- visitor_in in HelpDesk --- <br>";
    }
} else {
    echo "Block does not exist -- Visitors Information in Visitors -- <br>";
}
 
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('LBL_TICKET_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('tic_uploadimage', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'tic_uploadimage';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Upload Image';
//         $fieldInstance->column = 'tic_uploadimage';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance-> generatedtype = '2';
//         $fieldInstance->uitype = 69;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- tic_uploadimage in HelpDesk --- <br>";
//     }
// } else {
//     echo "Block does not exist -- LBL_TICKET_INFORMATION in HelpDesk -- <br>";
// }
 
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('LBL_TICKET_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('tic_voicerecord', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'tic_voicerecord';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Voice Record';
//         $fieldInstance->column = 'tic_voicerecord';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 69;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- tic_voicerecord in HelpDesk --- <br>";
//     }
// } else {
//     echo "Block does not exist -- LBL_TICKET_INFORMATION in HelpDesk -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Inout', 'CalculateDurationInOut'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("Inout", "CalculateDurationInOut", "modules/Inout/CalculateDurationInOut.php", "CalculateDurationInOut");
//     echo "Workflow function 'CalculateDurationInOut' registered successfully in Inout Module.<br>";
// } else {
//     echo "Workflow function 'CalculateDurationInOut' already exists in Inout Module.<br>";
// }

// $emm = null;


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Owner');
// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('Owner And Tenant InformationN', $moduleInstance);
//     $fieldInstance = new Vtiger_Field();
//     $fieldInstance->name = 'related_society';  
//     $fieldInstance->label = 'Society';    
//     $fieldInstance->table = 'vtiger_owner';  
//     $fieldInstance->column = 'related_society'; 
//     $fieldInstance->columntype = 'VARCHAR(100)';            
//     $fieldInstance->uitype = 10;                       
//     $fieldInstance->typeofdata = 'V~O';                
//     $blockInstance->addField($fieldInstance);
//     $fieldInstance->setRelatedModules(['Accounts']);  

//     echo "Related field 'Related society' successfully created Owner in  module.";
// } else {
//     echo "Module 'Owner' not found.";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Owner');
// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('Owner And Tenant Information', $moduleInstance);
//     $fieldInstance = Vtiger_Field::getInstance('related_block', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'related_block';
//         $fieldInstance->label = 'Block';
//         $fieldInstance->table = 'vtiger_owner';
//         $fieldInstance->column = 'related_block';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->uitype = 10;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setRelatedModules(['SocBlocks']);
//         echo "Field 'related_block' created in 'Owner' module.<br>";
//     } else {
//         echo "Field 'related_block' already exists in 'Owner' module.<br>";
//     }
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Owner');
// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('Owner And Tenant Information', $moduleInstance);
//     $fieldInstance = Vtiger_Field::getInstance('related_plat', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'related_plat';
//         $fieldInstance->label = 'Flat';
//         $fieldInstance->table = 'vtiger_owner';
//         $fieldInstance->column = 'related_plat';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->uitype = 10;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setRelatedModules(['Plat']);
//         echo "Field 'related_plat' created in 'Owner' module.<br>";
//     } else {
//         echo "Field 'related_plat' already exists in 'Owner' module.<br>";
//     }
// // }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('LBL_TICKET_INFORMATION', $moduleInstance);
//     $fieldInstance = Vtiger_Field::getInstance('tic_rating', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'tic_rating';
//         $fieldInstance->label = 'Rating';
//         $fieldInstance->table = 'vtiger_troubletickets';
//         $fieldInstance->column = 'tic_rating';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->uitype = 15;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $picklistValues = ['1','2','3','4','5'];
//         $fieldInstance->setPicklistValues($picklistValues);
//         $blockInstance->addField($fieldInstance);
//         echo "Field 'tic_rating' created in 'HelpDesk' module.<br>";
//     } else {
//         echo "Field 'tic_rating' already exists in 'HelpDesk' module.<br>";
//     }
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('LBL_TICKET_INFORMATION', $moduleInstance);
//     $fieldInstance = Vtiger_Field::getInstance('tic_rating', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'tic_rating';
//         $fieldInstance->label = 'Rating';
//         $fieldInstance->table = 'vtiger_troubletickets';
//         $fieldInstance->column = 'tic_rating';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->uitype = 15;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $picklistValues = ['1','2','3','4','5'];
//         $fieldInstance->setPicklistValues($picklistValues);
//         $blockInstance->addField($fieldInstance);
//         echo "Field 'tic_rating' created in 'HelpDesk' module.<br>";
//     } else {
//         echo "Field 'tic_rating' already exists in 'HelpDesk' module.<br>";
//     }
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('DomesticHelp');
// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('Domastic Helper Information', $moduleInstance);
//     $fieldInstance = Vtiger_Field::getInstance('domhelp_rating', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'domhelp_rating';
//         $fieldInstance->label = 'Rating';
//         $fieldInstance->table = 'vtiger_domestichelp';
//         $fieldInstance->column = 'domhelp_rating';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->uitype = 33;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $picklistValues = ['1','2','3','4','5'];
//         $fieldInstance->setPicklistValues($picklistValues);
//         $blockInstance->addField($fieldInstance);
//         echo "Field 'domhelp_rating' created in 'DomesticHelp' module.<br>";
//     } else {
//         echo "Field 'domhelp_rating' already exists in 'DomesticHelp' module.<br>";
//     }
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// // Get the module instance for 'ADVNotice'
// $moduleInstance = Vtiger_Module::getInstance('ADVNotice');
// if ($moduleInstance) {
//     // Get the block instance for 'ADV Notice Board' in the module
//     $blockInstance = Vtiger_Block::getInstance('ADV Notice Board', $moduleInstance);
//     // Get the field instance for 'adv_description' in the module
//     $fieldInstance = Vtiger_Field::getInstance('adv_description', $moduleInstance);

//     // Check if the field does not exist
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'adv_description';
//         $fieldInstance->label = 'Description';
//         $fieldInstance->table = 'vtiger_advnotice';
//         $fieldInstance->column = 'adv_description';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->uitype = 19;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         // Add the field to the block
//         $blockInstance->addField($fieldInstance);
//         echo "Field 'adv_description' created in 'ADVNotice' module.<br>";
//     } else {
//         echo "Field 'adv_description' already exists in 'ADVNotice' module.<br>";
//     }
// } else {
//     echo "Module 'ADVNotice' not found.<br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Announcements', 'UpdateCountField'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("Announcements", "UpdateCountField", "modules/Announcements/UpdateCountField.php", "UpdateCountField");
//     echo "Workflow function 'UpdateCountField' registered successfully in Inout Module.<br>";
// } else {
//     echo "Workflow function 'UpdateCountField' already exists in Inout Module.<br>";
// }

// $emm = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('DomesticHelp');
// $blockInstance = Vtiger_Block::getInstance('Domastic Helper Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('domhelp_approval_status', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'domhelp_approval_status';
//         $fieldInstance->table =  $moduleInstance->basetable;
//         $fieldInstance->label = 'Approval Status';
//         $fieldInstance->column = 'domhelp_approval_status';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 15;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $picklistValues = ['Pending','Accepted','Rejected'];
//         $fieldInstance->setPicklistValues($picklistValues);
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- domhelp_approval_status in DomesticHelp --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Domastic Helper Information in DomesticHelp -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('Inout');
$blockInstance = Vtiger_Block::getInstance('In and Out Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('watertankid', $moduleInstance);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'watertankid';
        $field->column = 'watertankid';
        $field->uitype = 10;
        $field->table = $moduleInstance->basetable;
        $field->label = 'Water Tank record';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'I~O';
        $field->columntype = 'INT(10)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = 0;
        $id = $blockInstance->addFieldIgnite($field);
        echo "igggggggggggggggggggg mission created field --- $id ";
        // ------------------ invoga
        $invogamoduleInstance = Vtiger_Module::getInstance('WaterTank');
        $relationLabel  = 'Inout';
        $invogamoduleInstance->setRelatedList(
              $moduleInstance, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Inout', 'WaterTank', NULL, NULL)";
        $adb->pquery($tom);
    } else {
        echo "field is present -- watertankid  in Inout--- <br>";
    }
} else {
    echo "Block Does not exits --LBL_INOUT_INFORMATION  in Inout -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('Inout');
$blockInstance = Vtiger_Block::getInstance('In and Out Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('domestichelpid', $moduleInstance);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'domestichelpid';
        $field->column = 'domestichelpid';
        $field->uitype = 10;
        $field->table = $moduleInstance->basetable;
        $field->label = 'Domestic helper record';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'I~O';
        $field->columntype = 'INT(10)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = 0;
        $id = $blockInstance->addFieldIgnite($field);
        echo "igggggggggggggggggggg mission created field --- $id ";
        // ------------------ invoga
        $invogamoduleInstance = Vtiger_Module::getInstance('DomesticHelp');
        $relationLabel  = 'Inout';
        $invogamoduleInstance->setRelatedList(
              $moduleInstance, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Inout', 'DomesticHelp', NULL, NULL)";
        $adb->pquery($tom);
    } else {
        echo "field is present -- domestichelpid  in Inout--- <br>";
    }
} else {
    echo "Block Does not exits --LBL_INOUT_INFORMATION  in Inout -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('Inout');
$blockInstance = Vtiger_Block::getInstance('In and Out Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('visitorsid', $moduleInstance);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'visitorsid';
        $field->column = 'visitorsid';
        $field->uitype = 10;
        $field->table = $moduleInstance->basetable;
        $field->label = 'Visitors record';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'I~O';
        $field->columntype = 'INT(10)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = 0;
        $id = $blockInstance->addFieldIgnite($field);
        echo "igggggggggggggggggggg mission created field --- $id ";
        // ------------------ invoga
        $invogamoduleInstance = Vtiger_Module::getInstance('Visitors');
        $relationLabel  = 'Inout';
        $invogamoduleInstance->setRelatedList(
              $moduleInstance, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Inout', 'Visitors', NULL, NULL)";
        $adb->pquery($tom);
    } else {
        echo "field is present -- visitorsid  in Inout--- <br>";
    }
} else {
    echo "Block Does not exits --LBL_INOUT_INFORMATION  in Inout -- <br>";
}
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

//   $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Owner', 'SendCredentialsTask'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("Owner", "SendCredentialsTask", "modules/Owner/SendMailCredentials.php", "SendCredentialsTask");
//     echo "Workflow function 'SendCredentialsTask' registered successfully in Owner Module.<br>";
// } else {
//     echo "Workflow function 'SendCredentialsTask' already exists in Owner Module.<br>";
// }

// $emm = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('ServiceEngineer');
// $blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('relat_block', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'relat_block';
//         $field->column = 'relat_block';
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
//         $relationLabel  = 'ServiceEngineer';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );
        
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'ServiceEngineer', 'SocBlocks', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- Block  in ServiceEngineer --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- LBL_USERLOGIN_ROLE in ServiceEngineer -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('ServiceEngineer');
// $blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('relat_society', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'relat_society';
//         $field->column = 'relat_society';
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
        
//         $invogamoduleInstance = Vtiger_Module::getInstance('Accounts');
//         $relationLabel  = 'ServiceEngineer';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );
        
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'ServiceEngineer', 'Accounts', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- Society  in Accounts --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in Accounts -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('DomesticHelp');
// $blockInstance = Vtiger_Block::getInstance('Domastic Helper Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('addtoflat', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'addtoflat';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Add To My Flat';
//         $fieldInstance->column = 'addtoflat';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 56;
//         $fieldInstance-> generatedtype = '2';
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'C~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- addtoflat in DomesticHelp --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Domastic Helper Information in DomesticHelp -- <br>";
// }

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('QRCode');
// $blockInstance = Vtiger_Block::getInstance('QRCode Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('accountid', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'accountid';
//         $field->column = 'accountid';
//         $field->uitype = 10;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Soceity';
//         $field->summaryfield = 1;
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'I~O';
//         $field->columntype = 'INT(10)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $field->defaultvalue = 0;
//         $id = $blockInstance->addFieldIgnite($field);
//         echo "igggggggggggggggggggg mission created field --- $id ";
//         // ------------------ invoga
//         $invogamoduleInstance = Vtiger_Module::getInstance('Accounts');
//         $relationLabel  = 'QRCode';
//         $invogamoduleInstance->setRelatedList(
//               $invoiceModule, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );
//         // ------------------------invoga
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'QRCode', 'Accounts', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- accountid  in QRCode--- <br>";
//     }
// } else {
//     echo "Block Does not exits --QRCode Information in QRCode -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('PaymentDetail');
// $blockInstance = Vtiger_Block::getInstance('Maintenance Payment Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('related_block', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'related_block';
//         $field->column = 'related_block';
//         $field->uitype = 10;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Blocks';
//         $field->summaryfield = 1;
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'I~O';
//         $field->columntype = 'INT(10)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $field->defaultvalue = 0;
//         $id = $blockInstance->addFieldIgnite($field);
//         echo "igggggggggggggggggggg mission created field --- $id ";
//         // ------------------ invoga
//         $invogamoduleInstance = Vtiger_Module::getInstance('SocBlocks');
//         $relationLabel  = 'PaymentDetail';
//         $invogamoduleInstance->setRelatedList(
//               $invoiceModule, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );
//         // ------------------------invoga
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'PaymentDetail', 'SocBlocks', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- related_block  in PaymentDetail--- <br>";
//     }
// } else {
//     echo "Block Does not exits --Maintenance Payment Information in PaymentDetail -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('PaymentDetail');
// $blockInstance = Vtiger_Block::getInstance('Maintenance Payment Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('related_plat', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'related_plat';
//         $field->column = 'related_plat';
//         $field->uitype = 10;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Blocks';
//         $field->summaryfield = 1;
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'I~O';
//         $field->columntype = 'INT(10)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $field->defaultvalue = 0;
//         $id = $blockInstance->addFieldIgnite($field);
//         echo "igggggggggggggggggggg mission created field --- $id ";
//         // ------------------ invoga
//         $invogamoduleInstance = Vtiger_Module::getInstance('Plat');
//         $relationLabel  = 'PaymentDetail';
//         $invogamoduleInstance->setRelatedList(
//               $invoiceModule, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );
//         // ------------------------invoga
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'PaymentDetail', 'Plat', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- related_block  in PaymentDetail--- <br>";
//     }
// } else {
//     echo "Block Does not exits --Maintenance Payment Information in PaymentDetail -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('PaymentDetail');
// $blockInstance = Vtiger_Block::getInstance('Maintenance Payment Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('related_soceity', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'related_soceity';
//         $field->column = 'related_soceity';
//         $field->uitype = 10;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Soceity';
//         $field->summaryfield = 1;
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'I~O';
//         $field->columntype = 'INT(10)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $field->defaultvalue = 0;
//         $id = $blockInstance->addFieldIgnite($field);
//         echo "igggggggggggggggggggg mission created field --- $id ";
//         // ------------------ invoga
//         $invogamoduleInstance = Vtiger_Module::getInstance('Accounts');
//         $relationLabel  = 'PaymentDetail';
//         $invogamoduleInstance->setRelatedList(
//               $invoiceModule, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );
//         // ------------------------invoga
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'PaymentDetail', 'Accounts', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- related_soceity  in PaymentDetail--- <br>";
//     }
// } else {
//     echo "Block Does not exits --Maintenance Payment Information in PaymentDetail -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('PaymentDetail');
// $blockInstance = Vtiger_Block::getInstance('Maintenance Payment Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('payfor_month', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'payfor_month';
//         $fieldInstance->label = 'Month';
//         $fieldInstance->table = 'vtiger_paymentdetail';
//         $fieldInstance->column = 'payfor_month';
//         $fieldInstance->uitype = '15';
//         $fieldInstance->presence = '2';
//         $fieldInstance->generatedtype = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('January','Febraury','March','April','May','June','July','August','September','October','November','December'));
//     } else {
//         echo "field is already Present --- payfor_month in ServiceEngineer Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Maintenance Payment Information -- <br>";
// }
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('PaymentDetail');
$blockInstance = Vtiger_Block::getInstance('Maintenance Payment Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('transactionid', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'transactionid';
        $fieldInstance->label = 'Transaction Id';
        $fieldInstance->table = 'vtiger_paymentdetail';
        $fieldInstance->column = 'transactionid';
        $fieldInstance->uitype = '1';
        $fieldInstance->presence = '2';
        $fieldInstance->displaytype = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- transactionid in PaymentDetail Module --- <br>";
    }
} else {
    echo "Block does not exits --- Maintenance Payment Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

  $emm = new VTEntityMethodManager($adb);
$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('PaymentDetail', 'GenratingTransactionId'));

if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("PaymentDetail", "GenratingTransactionId", "modules/PaymentDetail/GenratingTransactionId.php", "SendCredentialsTask");
    echo "Workflow function 'GenratingTransactionId' registered successfully in Owner Module.<br>";
} else {
    echo "Workflow function 'GenratingTransactionId' already exists in Owner Module.<br>";
}

$emm = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
 
$moduleInstance = Vtiger_Module::getInstance('Attendance');
$blockInstance = Vtiger_Block::getInstance('Attendance Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('serviceengineerid', $moduleInstance);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'serviceengineerid';
        $field->column = 'serviceengineerid';
        $field->uitype = 10;
        $field->table = $moduleInstance->basetable;
        $field->label = 'Employee record';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'I~O';
        $field->columntype = 'INT(10)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = 0;
        $id = $blockInstance->addFieldIgnite($field);
        echo "igggggggggggggggggggg mission created field --- $id ";
        // ------------------ invoga
        $invogamoduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
        $relationLabel  = 'Attendance';
        $invogamoduleInstance->setRelatedList(
              $moduleInstance, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Attendance', 'ServiceEngineer', NULL, NULL)";
        $adb->pquery($tom);
    } else {
        echo "field is present -- serviceengineerid  in Attendance--- <br>";
    }
} else {
    echo "Block Does not exits --Attendance Information  in Attendance -- <br>";
}
 
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$emm = new VTEntityMethodManager($adb);
$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Attendance', 'CalculateSignInSignOut'));
if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("Attendance", "CalculateSignInSignOut", "modules/Attendance/CalculateSignInSignOut.php", "CalculateSignInSignOut");
    echo "Workflow function 'CalculateSignInSignOut' registered successfully in Attendance Module.<br>";
} else {
    echo "Workflow function 'CalculateSignInSignOut' already exists in Attendance Module.<br>";
}
$emm = null;
 
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Attendance');
$blockInstance = Vtiger_Block::getInstance('Attendance Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('atten_workedhour', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'atten_workedhour';
        $fieldInstance->label = 'Worked Hour';
        $fieldInstance->table = 'vtiger_attendance';
        $fieldInstance->column = 'atten_workedhour';
        $fieldInstance->uitype = '1';
        $fieldInstance->presence = '2';
        $fieldInstance->generatedtype = '2';
        $fieldInstance->displaytype = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- atten_workedhour in Attendance Module --- <br>";
    }
} else {
    echo "Block does not exits --- Attendance Information -- <br>";
}
 
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
 
$moduleInstance = Vtiger_Module::getInstance('GatePass');
$blockInstance = Vtiger_Block::getInstance('Gate Pass Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('gatepass_isverify', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'gatepass_isverify';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Is_Verify';
        $fieldInstance->column = 'gatepass_isverify';
        $fieldInstance->columntype = 'VARCHAR(255)';
        $fieldInstance->uitype = 56;
        $fieldInstance-> generatedtype = '2';
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'C~O';
        $blockInstance->addField($fieldInstance);
    } else {
        echo "Field is present -- gatepass_isverify in GatePass --- <br>";
    }
} else {
    echo "Block does not exist -- gatepass_isverify in GatePass -- <br>";
}
 
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('GatePass');
$blockInstance = Vtiger_Block::getInstance('Gate Pass Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('domestichelpid', $moduleInstance);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'domestichelpid';
        $field->column = 'domestichelpid';
        $field->uitype = 10;
        $field->table = $moduleInstance->basetable;
        $field->label = 'Domestic Helper record';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'I~O';
        $field->columntype = 'INT(10)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = 0;
        $id = $blockInstance->addFieldIgnite($field);
        echo "igggggggggggggggggggg mission created field --- $id ";
        // ------------------ invoga
        $invogamoduleInstance = Vtiger_Module::getInstance('DomesticHelp');
        $relationLabel  = 'GatePass';
        $invogamoduleInstance->setRelatedList(
              $moduleInstance, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'GatePass', 'DomesticHelp', NULL, NULL)";
        $adb->pquery($tom);
    } else {
        echo "field is present -- domestichelpid  in GatePass--- <br>";
    }
} else {
    echo "Block Does not exits --Gate Pass Information  in GatePass -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('WaterTank');
// $blockInstance = Vtiger_Block::getInstance('LBL_WATERTANK_INFORMATION', $moduleInstance);
 
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('Wt_uploadatachment', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'Wt_uploadatachment';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Upload Attachment';
//         $fieldInstance->column = 'Wt_uploadatachment';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->generatedtype = '2';
//         $fieldInstance->uitype = 69;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- Wt_uploadatachment in WaterTank --- <br>";
//     }
// } else {
//     echo "Block does not exist -- LBL_WATERTANK_INFORMATION in WaterTank -- <br>";
// }
 
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('LBL_TICKET_INFORMATION', $moduleInstance);
 
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('resolve_attachment', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'resolve_attachment';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'resolve Attachment';
//         $fieldInstance->column = 'resolve_attachment';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->generatedtype = '2';
//         $fieldInstance->uitype = 69;
//         $fieldInstance->presence = 2;
//         $fieldInstance->displaytype = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- resolve_attachment in WaterTank --- <br>";
//     }
// } else {
//     echo "Block does not exist -- LBL_TICKET_INFORMATION in WaterTank -- <br>";
// }
 
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('Inout');
// $blockInstance = Vtiger_Block::getInstance('In and Out Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('inout_image', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'inout_image';
//         $fieldInstance->label = 'Upload Allow In Image ';
//         $fieldInstance->table = 'vtiger_inout';
//         $fieldInstance->column = 'inout_image';
//         $fieldInstance->uitype = '69';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(200)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- inout_image in Inout Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- In and Out Information -- <br>";
// }
 
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('Announcements');
// $blockInstance = Vtiger_Block::getInstance('Announcements Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('annos_videofile', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'annos_videofile';
//         $fieldInstance->table = 'vtiger_announcements';
//         $fieldInstance->label = 'Upload Video';
//         $fieldInstance->column = 'annos_videofile';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 69;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- annos_videofile in Announcements --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Announcements Information in Announcements -- <br>";
// }


// //  Vendors Field Added //

// $moduleInstance = Vtiger_Module::getInstance('Vendors');

// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('LBL_INFORMATION', $moduleInstance);

//     if ($blockInstance) {
//         $fieldInstance = Vtiger_Field::getInstance('id_proof', $moduleInstance);

//         if (!$fieldInstance) {
//             $fieldInstance = new Vtiger_Field();
//             $fieldInstance->name = 'id_proof';
//             $fieldInstance->label = 'Id Proof';
//             $fieldInstance->table = 'vtiger_vendor'; // Change this if needed
//             $fieldInstance->column = 'id_proof';
//             $fieldInstance->uitype = '1'; // UI type 1 is for text fields
//             $fieldInstance->presence = '0'; // '0' means the field is visible
//             $fieldInstance->typeofdata = 'V~M'; // Mandatory field
//             $fieldInstance->columntype = 'VARCHAR(20)';
//             $fieldInstance->defaultvalue = NULL;

//             $blockInstance->addField($fieldInstance);
//             echo "Field 'id_proof' added successfully to the 'Vendors' module.<br>";
//         } else {
//             echo "Field 'id_proof' already exists in the 'Vendors' module.<br>";
//         }
//     } else {
//         echo "Block 'LBL_INFORMATION' does not exist in the 'Vendors' module.<br>";
//     }
// } else {
//     echo "Module 'Vendors' does not exist.<br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('BuyAndSell');
// $blockInstance = Vtiger_Block::getInstance('Buy And Sell Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('buysell_issold', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'buysell_issold';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Mark As Sold';
//         $fieldInstance->column = 'buysell_issold';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 56;
//         $fieldInstance-> generatedtype = '2';
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'C~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- visitor_in in HelpDesk --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Visitors Information in Visitors -- <br>";
// }


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('Poll');
// $blockInstance = Vtiger_Block::getInstance('Poll Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('like_count', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'like_count';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Like Count';
//         $fieldInstance->column = 'like_count';
//         $fieldInstance->columntype = 'INt(11)';
//         $fieldInstance->uitype = 7;
//         $fieldInstance-> generatedtype = '2';
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'I~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- like_count in Poll --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Poll Information in Poll -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $emm = new VTEntityMethodManager($adb);

// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Owner', 'SendOwnerNotification'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("Owner", "SendOwnerNotification", "modules/Owner/SendOwnerNotification.php", "SendOwnerNotification");
//     echo "Workflow function 'SendOwnerNotification' registered successfully in Owner Module.<br>";
// } else {
//     echo "Workflow function 'SendOwnerNotification' already exists in Owner Module.<br>";
// }

// $emm = null;
 
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('DomesticHelp');
// $blockInstance = Vtiger_Block::getInstance('Domastic Helper Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('ownerid', $moduleInstance);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'ownerid';
//         $field->column = 'ownerid';
//         $field->uitype = 10;
//         $field->table = $moduleInstance->basetable;
//         $field->label = 'Owner record';
//         $field->summaryfield = 1;
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'I~O';
//         $field->columntype = 'INT(10)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $field->defaultvalue = 0;
//         $field->setRelatedModules(array('Owner'));
//         $id = $blockInstance->addFieldIgnite($field);
//         echo "igggggggggggggggggggg mission created field --- $id ";
//         // ------------------ invoga
//         $domesticHelpModule = Vtiger_Module::getInstance('DomesticHelp');
//         $ownerModule = Vtiger_Module::getInstance('Owner');

//         // Add related list in DomesticHelp for Owners
//         $domesticHelpModule->setRelatedList(
//             $ownerModule, 
//             'Owners', 
//             array('ADD', 'SELECT'), 
//             'get_dependents_list'
//         );

//         // Add related list in Owner for DomesticHelp
//         $ownerModule->setRelatedList(
//             $domesticHelpModule, 
//             'Domestic Helpers', 
//             array('ADD', 'SELECT'), 
//             'get_dependents_list'
//         );
//         // ------------------------invoga
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'DomesticHelp', 'Owner', NULL, NULL)";
//         $adb->pquery($tom);
//         // $adb->pquery("INSERT INTO vtiger_fieldmodulerel (fieldid, module, relmodule, status, sequence) 
//         // VALUES (?, ?, ?, ?, ?)", 
//         // array(
//         // $this->getFieldId('domhelp_owners', 'DomesticHelp'), 
//         // 'DomesticHelp',
//         // 'Owner',
//         // NULL,
//         // 0
//         // ));
//     } else {
//         echo "field is present -- ownerid  in DomesticHelp--- <br>";
//     }
// } else {
//     echo "Block Does not exits --Domastic Helper Information in DomesticHelp -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
 
// $moduleInstance = Vtiger_Module::getInstance('Owner');
// $blockInstance = Vtiger_Block::getInstance('Owner And Tenant Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('domestichelpid', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'domestichelpid';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Helper Record';
//         $fieldInstance->column = 'domestichelpid';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 10;
//         $fieldInstance-> generatedtype = '2';
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'I~O';
//         $fieldInstance->quickcreate = 3;
//         $fieldInstance->displaytype = 1;
//         $fieldInstance->masseditable = 1;
//         $fieldInstance->defaultvalue = 0;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- domestichelpid in Owner --- <br>";
//     }
// } else {
//     echo "Block does not exist -- domestichelpid in Owner -- <br>";
// }

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Booking');
$blockInstance = Vtiger_Block::getInstance('Booking Information', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('amenitiesid', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'amenitiesid';
        $field->column = 'amenitiesid';
        $field->uitype = 10;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Amenities Record';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'I~O';
        $field->columntype = 'INT(10)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = 0;
        $id = $blockInstance->addFieldIgnite($field);
        echo "igggggggggggggggggggg mission created field --- $id ";
        // ------------------ invoga
        $invogamoduleInstance = Vtiger_Module::getInstance('Amenities');
        $relationLabel  = 'Booking';
        $invogamoduleInstance->setRelatedList(
              $invoiceModule, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Booking', 'Amenities', NULL, NULL)";
        $adb->pquery($tom);
    } else {
        echo "field is present -- amenitiesid  in Booking--- <br>";
    }
} else {
    echo "Block Does not exits --Booking Information  in Booking -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('Booking');
$blockInstance = Vtiger_Block::getInstance('Booking Information', $moduleInstance);

if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('booking_approval_status', $moduleInstance);
    
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'booking_approval_status';
        $fieldInstance->label = 'Approval Status';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'booking_approval_status'; 
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '2'; 
        $fieldInstance->typeofdata = 'V~O'; 
        $fieldInstance->columntype = 'VARCHAR(255)'; 
        $fieldInstance->displaytype = '1'; 
        // $fieldInstance->defaultvalue = 'Rejected'; 

        $blockInstance->addField($fieldInstance);

        // Set picklist values for Approval Status
        $fieldInstance->setPicklistValues(array('Accepted', 'Rejected'));

        echo "Picklist field 'Approval Status' created successfully with values 'Accepted' and 'Rejected'.<br>";
    } else {
        echo "Field 'booking_approval_status' already exists in Booking Module.<br>";

        // Update picklist values for Approval Status
        $fieldInstance->setPicklistValues(array('Accepted', 'Rejected'));
        echo "Picklist values updated to include 'Accepted' and 'Rejected'.<br>";
    }
} else {
    echo "Block 'Booking Information' does not exist.<br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;


// $emm = new VTEntityMethodManager($adb);

// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('InfraEmployee', 'createUserOnApproval'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("InfraEmployee", "createUserOnApproval", "modules/InfraEmployee/createUserOnApproval.php", "createUserOnApproval");
//     echo "Workflow function 'createUserOnApproval' registered successfully in InfraEmployee Module.<br>";
// } else {
//     echo "Workflow function 'createUserOnApproval' already exists in InfraEmployee Module.<br>";
// }

// $emm = null;


$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('Vendors');
$blockInstance = Vtiger_Block::getInstance('LBL_VENDOR_INFORMATION', $moduleInstance);

    if ($blockInstance) {
        $fieldInstance = Vtiger_Field::getInstance('shopno', $moduleInstance);

        if (!$fieldInstance) {
            $fieldInstance = new Vtiger_Field();
            $fieldInstance->name = 'shopno';
            $fieldInstance->label = 'Shop Number';
            $fieldInstance->table = 'vtiger_vendor'; 
            $fieldInstance->column = 'shopno';
            $fieldInstance->uitype = 1; 
            $fieldInstance->presence = 2; 
            $fieldInstance->typeofdata = 'V~0';
            $fieldInstance->columntype = 'VARCHAR(20)';
            $fieldInstance->defaultvalue = NULL;
        } else {
            echo "field is already Present --- shopno in Vendors Module --- <br>";
        }
    } else {
        echo "Block does not exits --- LBL_VENDOR_INFORMATION -- <br>";
    }
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('v');
$blockInstance = Vtiger_Block::getInstance('LBL_VENDOR_INFORMATION', $moduleInstance);

    if ($blockInstance) {
        $fieldInstance = Vtiger_Field::getInstance('floorno', $moduleInstance);

        if (!$fieldInstance) {
            $fieldInstance = new Vtiger_Field();
            $fieldInstance->name = 'floorno';
            $fieldInstance->label = 'Floor Number';
            $fieldInstance->table = 'vtiger_vendor'; 
            $fieldInstance->column =  'floorno';
            $fieldInstance->uitype = 1; 
            $fieldInstance->presence = 2; 
            $fieldInstance->typeofdata = 'V~0';
            $fieldInstance->columntype = 'VARCHAR(20)';
            $fieldInstance->defaultvalue = NULL;
        } else {
            echo "field is already Present --- floorno in Vendors Module --- <br>";
        }
    } else {
        echo "Block does not exits --- LBL_VENDOR_INFORMATION -- <br>";
    }
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('Vendors');
$blockInstance = Vtiger_Block::getInstance('LBL_VENDOR_INFORMATION', $moduleInstance);

    if ($blockInstance) {
        $fieldInstance = Vtiger_Field::getInstance('streetno', $moduleInstance);

        if (!$fieldInstance) {
            $fieldInstance = new Vtiger_Field();
            $fieldInstance->name = 'streetno';
            $fieldInstance->label = 'Road/Street Number';
            $fieldInstance->table = 'vtiger_vendor'; 
            $fieldInstance->column = 'streetno';
            $fieldInstance->uitype = 1; 
            $fieldInstance->presence = 2; 
            $fieldInstance->typeofdata = 'V~0';
            $fieldInstance->columntype = 'VARCHAR(20)';
            $fieldInstance->defaultvalue = NULL;
        } else {
            echo "field is already Present --- streetno in Vendors Module --- <br>";
        }
    } else {
        echo "Block does not exits --- LBL_VENDOR_INFORMATION -- <br>";
    }
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('Vendors');
$blockInstance = Vtiger_Block::getInstance('LBL_VENDOR_INFORMATION', $moduleInstance);

    if ($blockInstance) {
        $fieldInstance = Vtiger_Field::getInstance('vendor_approval_status', $moduleInstance);

        if (!$fieldInstance) {
            $fieldInstance = new Vtiger_Field();
            $fieldInstance->name = 'vendor_approval_status';
            $fieldInstance->label = 'Approval Status';
            $fieldInstance->table = 'vtiger_vendor'; 
            $fieldInstance->column = 'vendor_approval_status';
            $fieldInstance->uitype = 15; 
            $fieldInstance->presence = 2; 
            $fieldInstance->typeofdata = 'V~0';
            $fieldInstance->columntype = 'VARCHAR(20)';
            $fieldInstance->defaultvalue = NULL;
            $picklistValues = ['Pending','Accepted','Rejected'];
            $fieldInstance->setPicklistValues($picklistValues);
            $blockInstance->addField($fieldInstance);
        } else {
            echo "field is already Present --- vendor_approval_status in Vendors Module --- <br>";
        }
    } else {
        echo "Block does not exits --- LBL_VENDOR_INFORMATION -- <br>";
    }
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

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




$moduleInstance = Vtiger_Module::getInstance('Announcements');
$blockInstance = Vtiger_Block::getInstance('Announcements Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('announ_urllink', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'announ_urllink';
        $fieldInstance->table = 'vtiger_announcements';
        $fieldInstance->label = 'Advertisement Link';
        $fieldInstance->column = 'announ_urllink';
        $fieldInstance->columntype = 'VARCHAR(255)';
        $fieldInstance->uitype = 2;
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'V~O';
        $blockInstance->addField($fieldInstance);
    } else {
        echo "Field is present -- announ_urllink in Announcements --- <br>";
    }
} else {
    echo "Block does not exist -- Announcements Information in Announcements -- <br>";
}


