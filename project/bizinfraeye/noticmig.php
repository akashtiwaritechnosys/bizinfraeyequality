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

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Poll');
$blockInstance = Vtiger_Block::getInstance('Poll Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('pollstart_date', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'pollstart_date';
        $fieldInstance->label = 'Choose Start Date';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'pollstart_date';
        $fieldInstance->uitype = '5';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'D~O';
        $fieldInstance->columntype = 'DATE';
        $fieldInstance->displaytype = '1';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- pollstart_date in Poll Module --- <br>";
    }
} else {
    echo "Block does not exits --- Poll Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Poll');
$blockInstance = Vtiger_Block::getInstance('Poll Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('pollend_date', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'pollend_date';
        $fieldInstance->label = 'Choose end Date';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'pollend_date';
        $fieldInstance->uitype = '5';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'D~O';
        $fieldInstance->columntype = 'DATE';
        $fieldInstance->displaytype = '1';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- pollend_date in Poll Module --- <br>";
    }
} else {
    echo "Block does not exits --- Poll Information -- <br>";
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
    $fieldInstance = Vtiger_Field::getInstance('emp_block', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'emp_block';
        $fieldInstance->label = 'Block';
        $fieldInstance->table = 'vtiger_serviceengineer';
        $fieldInstance->column = 'emp_block';
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        $fieldInstance->setPicklistValues(array('Common Area', 'Society Office', 'Club House', 'Party Hall'));
    } else {
        echo "field is already Present --- emp_block in ServiceEngineer Module --- <br>";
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
    $fieldInstance = Vtiger_Field::getInstance('emp_soceity', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'emp_soceity';
        $fieldInstance->label = 'Soceity';
        $fieldInstance->table = 'vtiger_serviceengineer';
        $fieldInstance->column = 'emp_soceity';
        $fieldInstance->uitype = '1';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- emp_block in ServiceEngineer Module --- <br>";
    }
} else {
    echo "Block does not exits --- LBL_USERLOGIN_ROLE -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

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
        $fieldInstance->generatedtype = '2';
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
            $moduleInstance,
            $relationLabel,
            array('ADD'),
            'get_dependents_list' //you can do select also Array('ADD','SELECT')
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
            $moduleInstance,
            $relationLabel,
            array('ADD'),
            'get_dependents_list' //you can do select also Array('ADD','SELECT')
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
            $moduleInstance,
            $relationLabel,
            array('ADD'),
            'get_dependents_list' //you can do select also Array('ADD','SELECT')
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
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('PaymentDetail');
// $blockInstance = Vtiger_Block::getInstance('Maintenance Payment Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('transactionid', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'transactionid';
//         $fieldInstance->label = 'Transaction Id';
//         $fieldInstance->table = 'vtiger_paymentdetail';
//         $fieldInstance->column = 'transactionid';
//         $fieldInstance->uitype = '1';
//         $fieldInstance->presence = '2';
//         $fieldInstance->displaytype = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- transactionid in PaymentDetail Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Maintenance Payment Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

//   $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('PaymentDetail', 'GenratingTransactionId'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("PaymentDetail", "GenratingTransactionId", "modules/PaymentDetail/GenratingTransactionId.php", "SendCredentialsTask");
//     echo "Workflow function 'GenratingTransactionId' registered successfully in Owner Module.<br>";
// } else {
//     echo "Workflow function 'GenratingTransactionId' already exists in Owner Module.<br>";
// }

// $emm = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('Attendance');
// $blockInstance = Vtiger_Block::getInstance('Attendance Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('serviceengineerid', $moduleInstance);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'serviceengineerid';
//         $field->column = 'serviceengineerid';
//         $field->uitype = 10;
//         $field->table = $moduleInstance->basetable;
//         $field->label = 'Employee record';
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
//         $invogamoduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
//         $relationLabel  = 'Attendance';
//         $invogamoduleInstance->setRelatedList(
//               $moduleInstance, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );
//         // ------------------------invoga
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Attendance', 'ServiceEngineer', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- serviceengineerid  in Attendance--- <br>";
//     }
// } else {
//     echo "Block Does not exits --Attendance Information  in Attendance -- <br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Attendance', 'CalculateSignInSignOut'));
// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("Attendance", "CalculateSignInSignOut", "modules/Attendance/CalculateSignInSignOut.php", "CalculateSignInSignOut");
//     echo "Workflow function 'CalculateSignInSignOut' registered successfully in Attendance Module.<br>";
// } else {
//     echo "Workflow function 'CalculateSignInSignOut' already exists in Attendance Module.<br>";
// }
// $emm = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Attendance');
// $blockInstance = Vtiger_Block::getInstance('Attendance Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('atten_workedhour', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'atten_workedhour';
//         $fieldInstance->label = 'Worked Hour';
//         $fieldInstance->table = 'vtiger_attendance';
//         $fieldInstance->column = 'atten_workedhour';
//         $fieldInstance->uitype = '1';
//         $fieldInstance->presence = '2';
//         $fieldInstance->generatedtype = '2';
//         $fieldInstance->displaytype = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- atten_workedhour in Attendance Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Attendance Information -- <br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('GatePass');
// $blockInstance = Vtiger_Block::getInstance('Gate Pass Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('gatepass_isverify', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'gatepass_isverify';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Is_Verify';
//         $fieldInstance->column = 'gatepass_isverify';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 56;
//         $fieldInstance-> generatedtype = '2';
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'C~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- gatepass_isverify in GatePass --- <br>";
//     }
// } else {
//     echo "Block does not exist -- gatepass_isverify in GatePass -- <br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('GatePass');
// $blockInstance = Vtiger_Block::getInstance('Gate Pass Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('domestichelpid', $moduleInstance);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'domestichelpid';
//         $field->column = 'domestichelpid';
//         $field->uitype = 10;
//         $field->table = $moduleInstance->basetable;
//         $field->label = 'Domestic Helper record';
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
//         $invogamoduleInstance = Vtiger_Module::getInstance('DomesticHelp');
//         $relationLabel  = 'GatePass';
//         $invogamoduleInstance->setRelatedList(
//               $moduleInstance, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );
//         // ------------------------invoga
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'GatePass', 'DomesticHelp', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- domestichelpid  in GatePass--- <br>";
//     }
// } else {
//     echo "Block Does not exits --Gate Pass Information  in GatePass -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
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
//     $blockInstance = Vtiger_Block::getInstance('LBL_VENDOR_INFORMATION', $moduleInstance);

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
//         echo "Block 'LBL_VENDOR_INFORMATION' does not exist in the 'Vendors' module.<br>";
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



// $moduleInstance = Vtiger_Module::getInstance('Booking');
// $blockInstance = Vtiger_Block::getInstance('Booking Information', $moduleInstance);

// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('booking_approval_status', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'booking_approval_status';
//         $fieldInstance->label = 'Approval Status';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'booking_approval_status'; 
//         $fieldInstance->uitype = '15';
//         $fieldInstance->presence = '2'; 
//         $fieldInstance->typeofdata = 'V~O'; 
//         $fieldInstance->columntype = 'VARCHAR(255)'; 
//         $fieldInstance->displaytype = '1'; 
//         // $fieldInstance->defaultvalue = 'Rejected'; 

//         $blockInstance->addField($fieldInstance);

//         // Set picklist values for Approval Status
//         $fieldInstance->setPicklistValues(array('Accepted', 'Rejected'));

//         echo "Picklist field 'Approval Status' created successfully with values 'Accepted' and 'Rejected'.<br>";
//     } else {
//         echo "Field 'booking_approval_status' already exists in Booking Module.<br>";

//         // Update picklist values for Approval Status
//         $fieldInstance->setPicklistValues(array('Accepted', 'Rejected'));
//         echo "Picklist values updated to include 'Accepted' and 'Rejected'.<br>";
//     }
// } else {
//     echo "Block 'Booking Information' does not exist.<br>";
// }


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('Booking');
// $blockInstance = Vtiger_Block::getInstance('Booking Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('amenitiesid', $moduleInstance);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'amenitiesid';
//         $field->column = 'amenitiesid';
//         $field->uitype = 10;
//         $field->table = $moduleInstance->basetable;
//         $field->label = 'Amenities record';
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
//         $invogamoduleInstance = Vtiger_Module::getInstance('Amenities');
//         $relationLabel  = 'Booking';
//         $invogamoduleInstance->setRelatedList(
//               $moduleInstance, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );
//         // ------------------------invoga
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Booking', 'Amenities', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- amenitiesid  in Booking--- <br>";
//     }
// } else {
//     echo "Block Does not exits --Booking Information  in Booking -- <br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('Booking');
// $blockInstance = Vtiger_Block::getInstance('Booking Information', $moduleInstance);

// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('transaction_status', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'transaction_status';
//         $fieldInstance->label = 'Transaction Status';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'transaction_status'; 
//         $fieldInstance->uitype = '15';
//         $fieldInstance->presence = '2'; 
//         $fieldInstance->typeofdata = 'V~O'; 
//         $fieldInstance->columntype = 'VARCHAR(255)'; 
//         $fieldInstance->displaytype = '1'; 
//         // $fieldInstance->defaultvalue = 'Rejected'; 

//         $blockInstance->addField($fieldInstance);

//         // Set picklist values for Approval Status
//         $fieldInstance->setPicklistValues(array('Paid', 'NotPaid'));

//         echo "Picklist field 'Approval Status' created successfully with values 'Accepted' and 'Rejected'.<br>";
//     } else {
//         echo "Field 'booking_approval_status' already exists in Booking Module.<br>";

//         // Update picklist values for Approval Status
//         $fieldInstance->setPicklistValues(array('Accepted', 'Rejected'));
//         echo "Picklist values updated to include 'Accepted' and 'Rejected'.<br>";
//     }
// } else {
//     echo "Block 'Booking Information' does not exist.<br>";
// }


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('Booking');
// $blockInstance = Vtiger_Block::getInstance('Booking Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('transactionid', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'transactionid';
//         $fieldInstance->label = 'Transaction Id';
//         $fieldInstance->table = 'vtiger_booking';
//         $fieldInstance->column = 'transactionid';
//         $fieldInstance->uitype = '1';
//         $fieldInstance->presence = '2';
//         $fieldInstance->displaytype = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- transactionid in Booking Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Booking Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

//   $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Booking', 'GenratingTransactionId'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("Booking", "GenratingTransactionId", "modules/Booking/GenratingTransactionId.php", "GenratingTransactionId");
//     echo "Workflow function 'GenratingTransactionId' registered successfully in Booking Module.<br>";
// } else {
//     echo "Workflow function 'GenratingTransactionId' already exists in Booking Module.<br>";
// }

// $emm = null;


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('Booking');
// $blockInstance = Vtiger_Block::getInstance('Booking Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('rejection_reason', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'rejection_reason';
//         $fieldInstance->label = 'Rejection Reason';
//         $fieldInstance->table = 'vtiger_booking';
//         $fieldInstance->column = 'rejection_reason';
//         $fieldInstance->uitype = '1';
//         $fieldInstance->presence = '2';
//         $fieldInstance->displaytype = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- rejection_reason in Booking Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Booking Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('Booking');
// $blockInstance = Vtiger_Block::getInstance('Booking Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('booking_refundpic', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'booking_refundpic';
//         $fieldInstance->label = 'Upload Refund Receipt ';
//         $fieldInstance->table = 'vtiger_booking';
//         $fieldInstance->column = 'booking_refundpic';
//         $fieldInstance->uitype = '69';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(200)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- booking_refundpic in Booking Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Booking Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;


// $moduleInstance = Vtiger_Module::getInstance('Vendors');

// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('LBL_VENDOR_INFORMATION', $moduleInstance);

//     if ($blockInstance) {
//         $fieldInstance = Vtiger_Field::getInstance('vendor_latitude', $moduleInstance);

//         if (!$fieldInstance) {
//             $fieldInstance = new Vtiger_Field();
//             $fieldInstance->name = 'vendor_latitude';
//             $fieldInstance->label = '';
//             $fieldInstance->table = 'vtiger_vendor'; // Change this if needed
//             $fieldInstance->column = 'vendor_latitude';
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
//         echo "Block 'LBL_VENDOR_INFORMATION' does not exist in the 'Vendors' module.<br>";
//     }
// } else {
//     echo "Module 'Vendors' does not exist.<br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('Booking');
// $blockInstance = Vtiger_Block::getInstance('Booking Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('cancellation_reason', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'cancellation_reason';
//         $fieldInstance->label = 'Cancellation Reason';
//         $fieldInstance->table = 'vtiger_booking';
//         $fieldInstance->column = 'cancellation_reason';
//         $fieldInstance->uitype = '1';
//         $fieldInstance->presence = '2';
//         $fieldInstance->displaytype = '2';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- cancellation_reason in Booking Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Booking Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;


//   $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Booking', 'ProcessRefund'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("Booking", "ProcessRefund", "modules/Booking/ProcessRefund.php", "ProcessRefund");
//     echo "Workflow function 'ProcessRefund' registered successfully in Booking Module.<br>";
// } else {
//     echo "Workflow function 'ProcessRefund' already exists in Booking Module.<br>";
// }

// $emm = null;



// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $emm = new VTEntityMethodManager($adb);

// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Locations', 'GenerateLocationQRCode'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("Locations", "GenerateLocationQRCode", "modules/Locations/GenerateLocationQRCode.php", "GenerateLocationQRCode");
//     echo "Workflow function 'GenerateLocationQRCode' registered successfully in Locations Module.<br>";
// } else {
//     echo "Workflow function 'GenerateLocationQRCode' already exists in Locations Module.<br>";
// }

// $emm = null;



// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('SalaryPerHour');
// $blockInstance = Vtiger_Block::getInstance('Employee Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('serviceengineerid', $moduleInstance);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'serviceengineerid';
//         $field->column = 'serviceengineerid';
//         $field->uitype = 10;
//         $field->table = $moduleInstance->basetable;
//         $field->label = 'Employee ID';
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
//         $invogamoduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
//         $relationLabel  = 'SalaryPerHour';
//         $invogamoduleInstance->setRelatedList(
//               $moduleInstance, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );
//         // ------------------------invoga
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'SalaryPerHour', 'ServiceEngineer', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- serviceengineerid  in SalaryPerHour--- <br>";
//     }
// } else {
//     echo "Block Does not exits --Employee Information  in SalaryPerHour -- <br>";
// }



// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('SalaryPerHour');
// $blockInstance = Vtiger_Block::getInstance('Attendance Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('attendanceid', $moduleInstance);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'attendanceid';
//         $field->column = 'attendanceid';
//         $field->uitype = 10;
//         $field->table = $moduleInstance->basetable;
//         $field->label = 'Attendance';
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
//         $invogamoduleInstance = Vtiger_Module::getInstance('Attendance');
//         $relationLabel  = 'SalaryPerHour';
//         $invogamoduleInstance->setRelatedList(
//               $moduleInstance, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );
//         // ------------------------invoga
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'SalaryPerHour', 'Attendance', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- attendanceid  in SalaryPerHour--- <br>";
//     }
// } else {
//     echo "Block Does not exits --Attendance Information  in SalaryPerHour -- <br>";
// }

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('Inout');
$blockInstance = Vtiger_Block::getInstance('In and Out Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('deliveryapprovalid', $moduleInstance);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'deliveryapprovalid';
        $field->column = 'deliveryapprovalid';
        $field->uitype = 10;
        $field->table = $moduleInstance->basetable;
        $field->label = 'Delivery Approval Record';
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
        $invogamoduleInstance = Vtiger_Module::getInstance('DeliveryApproval');
        $relationLabel  = 'Inout';
        $invogamoduleInstance->setRelatedList(
              $moduleInstance, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Inout', 'DeliveryApproval', NULL, NULL)";
        $adb->pquery($tom);
    } else {
        echo "field is present -- deliveryapprovalid  in Inout--- <br>";
    }
} else {
    echo "Block Does not exits --In and Out Information in Inout -- <br>";
}

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

//   $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('DeliveryApproval', 'SendDeliveryNotification'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("DeliveryApproval", "SendDeliveryNotification", "modules/DeliveryApproval/SendDeliveryNotification.php", "SendDeliveryNotification");
//     echo "Workflow function 'SendDeliveryNotification' registered successfully in DeliveryApproval Module.<br>";
// } else {
//     echo "Workflow function 'SendDeliveryNotification' already exists in DeliveryApproval Module.<br>";
// }

// $emm = null;


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('DeliveryApproval');
// $blockInstance = Vtiger_Block::getInstance('Delivery Approval Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('person_in', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'person_in';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Allow In';
//         $fieldInstance->column = 'person_in';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 56;
//         $fieldInstance-> generatedtype = '2';
//         $fieldInstance-> displaytype = '2';
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'C~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- person_in in DeliveryApproval --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Delivery Approval Information in Visitors -- <br>";
// }


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('DeliveryApproval');
// $blockInstance = Vtiger_Block::getInstance('Delivery Approval Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('delivery_gate', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'delivery_gate';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Delivery At Gate';
//         $fieldInstance->column = 'delivery_gate';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 56;
//         $fieldInstance-> generatedtype = '2';
//         $fieldInstance-> displaytype = '1';
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'C~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- delivery_gate in DeliveryApproval --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Delivery Approval Information in Visitors -- <br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('DeliveryApproval');
// $blockInstance = Vtiger_Block::getInstance('Delivery Approval Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('timeout_notified', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'timeout_notified';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Timeout Notify';
//         $fieldInstance->column = 'timeout_notified';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 56;
//         $fieldInstance->generatedtype = '2';
//         $fieldInstance->displaytype = '3';
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'C~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- delivery_gate in DeliveryApproval --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Delivery Approval Information in Visitors -- <br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('SOSAlert');
// $blockInstance = Vtiger_Block::getInstance('SOS Alert Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('sosalert_block', $moduleInstance);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'sosalert_block';
//         $field->column = 'sosalert_block';
//         $field->uitype = 10;
//         $field->table = $moduleInstance->basetable;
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
//         $relationLabel  = 'SOSAlert';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );

//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'SOSAlert', 'SocBlocks', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- Block  in SOSAlert --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- SOS Alert Information in SOSAlert -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('SOSAlert');
// $blockInstance = Vtiger_Block::getInstance('SOS Alert Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('sosalert_societyno', $moduleInstance);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'sosalert_societyno';
//         $field->column = 'sosalert_societyno';
//         $field->uitype = 10;
//         $field->table = $moduleInstance->basetable;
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
//         $relationLabel  = 'SOSAlert';
//         $invogamoduleInstance->setRelatedList(
//             $moduleInstance,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );

//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'SOSAlert', 'Plat', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- sosalert_societyno  in SOSAlert --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- SOS Alert Information in SOSAlert -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

//   $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('SosAlert', 'SendSOSAlertNotification'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("SosAlert", "SendSOSAlertNotification", "modules/SosAlert/SendSOSAlertNotification.php", "SendSOSAlertNotification");
//     echo "Workflow function 'SendSOSAlertNotification' registered successfully in SosAlert Module.<br>";
// } else {
//     echo "Workflow function 'SendSOSAlertNotification' already exists in SosAlert Module.<br>";
// }

// $emm = null;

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
            $moduleInstance,
            $relationLabel,
            array('ADD'),
            'get_dependents_list' //you can do select also Array('ADD','SELECT')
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


$moduleInstance = Vtiger_Module::getInstance('HelpDesk');
$blockInstance = Vtiger_Block::getInstance('LBL_TICKET_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('tic_isread', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'tic_isread';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Is Read';
        $fieldInstance->column = 'tic_isread';
        $fieldInstance->columntype = 'VARCHAR(255)';
        $fieldInstance->uitype = 56;
        $fieldInstance-> generatedtype = '2';
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'C~O';
        $blockInstance->addField($fieldInstance);
    } else {
        echo "Field is present -- tic_isread in HelpDesk --- <br>";
    }
} else {
    echo "Block does not exist -- tic_isread in HelpDesk -- <br>";
}

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;


$moduleInstance = Vtiger_Module::getInstance('Notice');
$blockInstance = Vtiger_Block::getInstance('Notice Board', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('notice_isread', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'notice_isread';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Is Read';
        $fieldInstance->column = 'notice_isread';
        $fieldInstance->columntype = 'VARCHAR(255)';
        $fieldInstance->uitype = 56;
        $fieldInstance-> generatedtype = '2';
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'C~O';
        $blockInstance->addField($fieldInstance);
    } else {
        echo "Field is present -- notice_isread in HelpDesk --- <br>";
    }
} else {
    echo "Block does not exist -- notice_isread in HelpDesk -- <br>";
}

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('BreakInout');
$blockInstance = Vtiger_Block::getInstance('Break In and Out Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('attendanceid', $moduleInstance);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'attendanceid';
        $field->column = 'attendanceid';
        $field->uitype = 10;
        $field->table = 'vtiger_breakinout';
        $field->label = 'Attendance record';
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
        $invogamoduleInstance = Vtiger_Module::getInstance('Attendance');
        $relationLabel  = 'BreakInout';
        $invogamoduleInstance->setRelatedList(
            $moduleInstance,
            $relationLabel,
            array('ADD'),
            'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'BreakInout', 'Attendance', NULL, NULL)";
        $adb->pquery($tom);
    } else {
        echo "field is present -- attendanceid  in BreakInout--- <br>";
    }
} else {
    echo "Block Does not exits --Break In and Out Information  in BreakInout -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;


// $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('BreakInout', 'CalculateDurationBreakInOut'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("BreakInout", "CalculateDurationBreakInOut", "modules/BreakInout/CalculateDurationBreakInOut.php", "CalculateDurationBreakInOut");
//     echo "Workflow function 'CalculateDurationBreakInOut' registered successfully in BreakInout Module.<br>";
// } else {
//     echo "Workflow function 'CalculateDurationBreakInOut' already exists in BreakInout Module.<br>";
// }

// $emm = null;



// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

//   $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Notice', 'SendNoticeNotification'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("Notice", "SendNoticeNotification", "modules/Notice/SendNoticeNotification.php", "SendNoticeNotification");
//     echo "Workflow function 'SendNoticeNotification' registered successfully in Notice Module.<br>";
// } else {
//     echo "Workflow function 'SendNoticeNotification' already exists in Notice Module.<br>";
// }

// $emm = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

//   $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('HelpDesk', 'SendHelpDeskNotification'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("HelpDesk", "SendHelpDeskNotification", "modules/HelpDesk/SendHelpDeskNotification.php", "SendHelpDeskNotification");
//     echo "Workflow function 'SendHelpDeskNotification' registered successfully in HelpDesk Module.<br>";
// } else {
//     echo "Workflow function 'SendHelpDeskNotification' already exists in HelpDesk Module.<br>";
// }

// $emm = null;


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

//   $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('ServiceEngineer', 'SendEmpNotification'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("ServiceEngineer", "SendEmpNotification", "modules/ServiceEngineer/SendEmpNotification.php", "SendEmpNotification");
//     echo "Workflow function 'SendEmpNotification' registered successfully in ServiceEngineer Module.<br>";
// } else {
//     echo "Workflow function 'SendEmpNotification' already exists in ServiceEngineer Module.<br>";
// }

// $emm = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

//   $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('WaterTank', 'SendWaterTankNotification'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("WaterTank", "SendWaterTankNotification", "modules/WaterTank/SendNotificationWaterTank.php", "SendWaterTankNotification");
//     echo "Workflow function 'SendWaterTankNotification' registered successfully in WaterTank Module.<br>";
// } else {
//     echo "Workflow function 'SendWaterTankNotification' already exists in WaterTank Module.<br>";
// }

// $emm = null;


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

//   $emm = new VTEntityMethodManager($adb);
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

//   $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('DomesticHelp', 'SendDomesticHelpNotification'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("DomesticHelp", "SendDomesticHelpNotification", "modules/DomesticHelp/SendDomesticHelpNotification.php", "SendDomesticHelpNotification");
//     echo "Workflow function 'SendDomesticHelpNotification' registered successfully in DomesticHelp Module.<br>";
// } else {
//     echo "Workflow function 'SendDomesticHelpNotification' already exists in DomesticHelp Module.<br>";
// }

// $emm = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

//   $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Poll', 'CalculatePollStatus'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("Poll", "CalculatePollStatus", "modules/Poll/CalculatePollStatus.php", "CalculatePollStatus");
//     echo "Workflow function 'CalculatePollStatus' registered successfully in Poll Module.<br>";
// } else {
//     echo "Workflow function 'CalculatePollStatus' already exists in Poll Module.<br>";
// }

// $emm = null;


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

//   $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Inout', 'SendInoutNotification'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("Inout", "SendInoutNotification", "modules/Inout/SendInoutNotification.php", "SendInoutNotification");
//     echo "Workflow function 'SendInoutNotification' registered successfully in Inout Module.<br>";
// } else {
//     echo "Workflow function 'SendInoutNotification' already exists in Inout Module.<br>";
// }

// $emm = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

//   $emm = new VTEntityMethodManager($adb);
// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('PaymentDetail', 'SendInoutNotification'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("PaymentDetail", "SendPaymentDetailNotification", "modules/PaymentDetail/SendPaymentDetailNotification.php", "SendPaymentDetailNotification");
//     echo "Workflow function 'SendPaymentDetailNotification' registered successfully in PaymentDetail Module.<br>";
// } else {
//     echo "Workflow function 'SendPaymentDetailNotification' already exists in PaymentDetail Module.<br>";
// }

// $emm = null;



$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

  $emm = new VTEntityMethodManager($adb);
$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('ModComments', 'SendChatPushNotification'));

if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("ModComments", "SendChatPushNotification", "modules/ModComments/SendChatPushNotification.php", "SendChatPushNotification");
    echo "Workflow function 'SendChatPushNotification' registered successfully in ModComments Module.<br>";
} else {
    echo "Workflow function 'SendChatPushNotification' already exists in ModComments Module.<br>";
}

$emm = null;


$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Poll');
$blockInstance = Vtiger_Block::getInstance('Poll Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('poll_status', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'poll_status';
        $fieldInstance->label = 'Poll Status';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'poll_status';
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '2';
        $fieldInstance->generatedtype = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        $fieldInstance->setPicklistValues(array('Started', 'Ended', 'Upcoming'));
    } else {
        echo "field is already Present --- poll_status in Poll Module --- <br>";
    }
} else {
    echo "Block does not exits --- Poll Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;



$moduleInstance = Vtiger_Module::getInstance('SosAlert');
$blockInstance = Vtiger_Block::getInstance('SOS Alert Information', $moduleInstance);

if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('sos_status', $moduleInstance);

    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'sos_status';
        $fieldInstance->label = 'Status';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'sos_status'; 
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '2'; 
        $fieldInstance->typeofdata = 'V~O'; 
        $fieldInstance->columntype = 'VARCHAR(255)'; 
        $fieldInstance->displaytype = '1'; 
        $fieldInstance->defaultvalue = 'Not Accepted'; 

        $blockInstance->addField($fieldInstance);

        // Set picklist values for Approval Status
        $fieldInstance->setPicklistValues(array('Accepted', 'Not Accepted'));

        echo "Picklist field Status' created successfully with values 'Accepted' and 'Not Accepted'.<br>";
    } else {
        echo "Field 'sos_status' already exists in SosAlert Module.<br>";

        // Update picklist values for Approval Status
        $fieldInstance->setPicklistValues(array('Accepted', 'Not Accepted'));
        echo "Picklist values updated to include 'Accepted' and 'Not Accepted'.<br>";
    }
} else {
    echo "Block 'SOS Alert Information' does not exist.<br>";
}

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('ServiceEngineer');
$blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('emprelated_block', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'emprelated_block';
        $field->column = 'emprelated_block';
        $field->uitype = 10;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Block';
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
        $invogamoduleInstance = Vtiger_Module::getInstance('SocBlocks');
        $relationLabel  = 'ServiceEngineer';
        $invogamoduleInstance->setRelatedList(
              $invoiceModule, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'ServiceEngineer', 'SocBlocks', NULL, NULL)";
        $adb->pquery($tom);
    } else {
        echo "field is present -- emprelated_block  in ServiceEngineer--- <br>";
    }
} else {
    echo "Block Does not exits --LBL_USERLOGIN_ROLE in ServiceEngineer -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = Vtiger_Module::getInstance('ServiceEngineer');
$blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('emprelated_soceity', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'emprelated_soceity';
        $field->column = 'emprelated_soceity';
        $field->uitype = 10;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Soceity Name';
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
        $invogamoduleInstance = Vtiger_Module::getInstance('Accounts');
        $relationLabel  = 'ServiceEngineer';
        $invogamoduleInstance->setRelatedList(
              $invoiceModule, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'ServiceEngineer', 'Accounts', NULL, NULL)";
        $adb->pquery($tom);
    } else {
        echo "field is present -- emprelated_soceity  in ServiceEngineer--- <br>";
    }
} else {
    echo "Block Does not exits --LBL_USERLOGIN_ROLE in ServiceEngineer -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;



$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;


$moduleInstance = Vtiger_Module::getInstance('DeliveryApproval');
$blockInstance = Vtiger_Block::getInstance('Delivery Approval Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('resident_name', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'resident_name';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Resident Name';
        $fieldInstance->column = 'resident_name';
        $fieldInstance->columntype = 'VARCHAR(255)';
        $fieldInstance->uitype = 1;
        $fieldInstance-> generatedtype = '2';
        $fieldInstance-> displaytype = '2';
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'V~O';
        $blockInstance->addField($fieldInstance);
    } else {
        echo "Field is present -- resident_name in DeliveryApproval --- <br>";
    }
} else {
    echo "Block does not exist -- Delivery Approval Information in Visitors -- <br>";
}


$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;



$moduleInstance = Vtiger_Module::getInstance('GuestApproval');
$blockInstance = Vtiger_Block::getInstance('LBL_GUESTAPPROVAL_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('resident_name', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'resident_name';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Resident Name';
        $fieldInstance->column = 'resident_name';
        $fieldInstance->columntype = 'VARCHAR(255)';
        $fieldInstance->uitype = 1;
        $fieldInstance-> generatedtype = '2';
        $fieldInstance-> displaytype = '1';
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'V~O';
        $blockInstance->addField($fieldInstance);
    } else {
        echo "Field is present -- resident_name in GuestApproval --- <br>";
    }
} else {
    echo "Block does not exist -- LBL_GUESTAPPROVAL_INFORMATION in Visitors -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('Attendance');
$blockInstance = Vtiger_Block::getInstance('Attendance Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('total_break_hours', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'total_break_hours';
        $fieldInstance->label = 'Total Break Hours';
        $fieldInstance->table = 'vtiger_attendance';
        $fieldInstance->column = 'total_break_hours';
        $fieldInstance->uitype = '1';
        $fieldInstance->presence = '0';
        $fieldInstance->generatedtype = '2';
        $fieldInstance->displaytype = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- total_break_hours in Attendance Module --- <br>";
    }
} else {
    echo "Block does not exits --- Attendance Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('Attendance');
$blockInstance = Vtiger_Block::getInstance('Attendance Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('total_worked_hours', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'total_worked_hours';
        $fieldInstance->label = 'Total Worked Hours';
        $fieldInstance->table = 'vtiger_attendance';
        $fieldInstance->column = 'total_worked_hours';
        $fieldInstance->uitype = '1';
        $fieldInstance->presence = '0';
        $fieldInstance->generatedtype = '2';
        $fieldInstance->displaytype = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- total_worked_hours in Attendance Module --- <br>";
    }
} else {
    echo "Block does not exits --- Attendance Information -- <br>";
}

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;


$moduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
$blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('rejection_reason', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'rejection_reason';
        $fieldInstance->label = 'Rejection Reason';
        $fieldInstance->table = 'vtiger_serviceengineer';
        $fieldInstance->column = 'rejection_reason';
        $fieldInstance->uitype = '1';
        $fieldInstance->presence = '2';
        $fieldInstance->displaytype = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- rejection_reason in ServiceEngineer Module --- <br>";
    }
} else {
    echo "Block does not exits --- LBL_USERLOGIN_ROLE -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Attendance');
$blockInstance = Vtiger_Block::getInstance('Attendance Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('shortage_hours', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'shortage_hours';
        $fieldInstance->label = 'Shortage Hours';
        $fieldInstance->table = 'vtiger_attendance';
        $fieldInstance->column = 'shortage_hours';
        $fieldInstance->uitype = '1';
        $fieldInstance->presence = '0';
        $fieldInstance->generatedtype = '2';
        $fieldInstance->displaytype = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- shortage_hours in Attendance Module --- <br>";
    }
} else {
    echo "Block does not exits --- Attendance Information -- <br>";
}

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;


$moduleInstance = Vtiger_Module::getInstance('Attendance');
$blockInstance = Vtiger_Block::getInstance('Attendance Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('attendance_status', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'attendance_status';
        $fieldInstance->label = 'Attendance Status';
        $fieldInstance->table = 'vtiger_attendance';
        $fieldInstance->column = 'attendance_status';
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '0';
        $fieldInstance->generatedtype = '2';
        $fieldInstance->displaytype = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        $fieldInstance->setPicklistValues(array('A', 'P','HD','WO','WO/P'));
    } else {
        echo "field is already Present --- attendance_status in Attendance Module --- <br>";
    }
} else {
    echo "Block does not exits --- Attendance Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;