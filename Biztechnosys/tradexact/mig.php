<?php

require_once("modules/com_vtiger_workflow/include.inc");
require_once("modules/com_vtiger_workflow/tasks/VTEntityMethodTask.inc");
require_once("modules/com_vtiger_workflow/VTEntityMethodManager.inc");
require_once("include/database/PearDatabase.php");

$adb = PearDatabase::getInstance();

$emm = new VTEntityMethodManager($adb);

$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('VtCustProductCategory', 'ProductsCacheClear'));
if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("VtCustProductCategory", "ProductsCacheClear", "modules/Products/ProductsCacheClear.php", "handleProductsCacheClear");
} else {
    print_r("already exits --- workflow function -- ProductsCacheClear in VtCustProductCategory <br> ");
}
$emm = null;

$emm = new VTEntityMethodManager($adb);

$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('ProductSubCategory', 'ProductsCacheClear'));
if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("ProductSubCategory", "ProductsCacheClear", "modules/Products/ProductsCacheClear.php", "handleProductsCacheClear");
} else {
    print_r("already exits --- workflow function -- ProductsCacheClear in ProductSubCategory <br> ");
}
$emm = null;

$emm = new VTEntityMethodManager($adb);

$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Brands', 'ProductsCacheClear'));
if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("Brands", "ProductsCacheClear", "modules/Products/ProductsCacheClear.php", "handleProductsCacheClear");
} else {
    print_r("already exits --- workflow function -- ProductsCacheClear in Brands <br> ");
}
$emm = null;

$emm = new VTEntityMethodManager($adb);

$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Products', 'ProductsCacheClear'));
if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("Products", "ProductsCacheClear", "modules/Products/ProductsCacheClear.php", "handleProductsCacheClear");
} else {
    print_r("already exits --- workflow function -- ProductsCacheClear in Products <br> ");
}
$emm = null;
require_once 'vtlib/Vtiger/Module.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Visit');
$blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('visit_purpose', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'visit_purpose';
        $fieldInstance->label = 'Visit Purpose';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'visit_purpose';
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        $fieldInstance->setPicklistValues(array('ORDER','REGISTRATION','PAYMENT','OTHER'));
    } else {
        echo "field is already Present --- visit_purpose in Visit Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_BLOCK_GENERAL_INFORMATION in Visit Module-- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;


$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Visit');
$blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('other_exaplanation', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'other_exaplanation';
        $field->column = 'other_exaplanation';
        $field->uitype = 19;
        $field->table = $moduleInstance->basetable;
        $field->label = 'Other Explanation';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'TEXT';
        $field->quickcreate = 3;
        $field->displaytype = 2;
        $field->masseditable = 1;
        $field->defaultvalue = 0;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- other_exaplanation In Visit Module --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_BLOCK_GENERAL_INFORMATION -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

// ignite address fields starts from here
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Accounts');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_district', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'ship_district';
        $fieldInstance->label = 'Ship District';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'ship_district';
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        $fieldInstance->setPicklistValues(array('Bangalore'));
    } else {
        echo "field is already Present --- ship_district in Accounts Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Accounts');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_shopno', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'ship_shopno';
        $field->column = 'ship_shopno';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Shipping Shop Number';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- ship_shopno Accounts --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in Accounts -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Accounts');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_landmark', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'ship_landmark';
        $field->column = 'ship_landmark';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Shipping Land Mark';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- ship_landmark Accounts --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in Accounts -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Accounts');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_taluk', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'ship_taluk';
        $fieldInstance->label = 'Shiping Taluk';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'ship_taluk';
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        $fieldInstance->setPicklistValues(array('PUTTUR'));
    } else {
        echo "field is already Present --- ship_taluk in Accounts Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

// ignite special addres ends here
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('SalesOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('is_invoice_geted', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'is_invoice_geted';
        $field->column = 'is_invoice_geted';
        $field->table = $invoiceModule->basetable;
        $field->label = 'Is Invoice Generated';
        $field->uitype = 56;
        $field->columntype = 'INT(1) DEFAULT 0';
        $field->typeofdata = 'I~O';
        $field->displaytype = 2;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- is_invoice_geted In SalesOrder Module --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_BLOCK_GENERAL_INFORMATION in Sales Order -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

// ################################################### Contacts ############################
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Contacts');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_district', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'ship_district';
        $fieldInstance->label = 'Ship District';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'ship_district';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        //$fieldInstance->setPicklistValues(array('Bangalore'));
    } else {
        echo "field is already Present --- ship_district in Contacts Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION in Contacts-- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Contacts');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_shopno', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'ship_shopno';
        $field->column = 'ship_shopno';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Shipping Shop Number';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- ship_shopno Contacts --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in Contacts -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Contacts');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_landmark', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'ship_landmark';
        $field->column = 'ship_landmark';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Shipping Land Mark';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- ship_landmark Contacts --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in Contacts -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Contacts');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_taluk', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'ship_taluk';
        $fieldInstance->label = 'Shiping Taluk';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'ship_taluk';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        //$fieldInstance->setPicklistValues(array('PUTTUR'));
    } else {
        echo "field is already Present --- ship_taluk in Contacts Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION  in Contacts-- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

// ------------------------------------------Bill Config --------------------------------------

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Contacts');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_district', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'bill_district';
        $fieldInstance->label = 'Billing District';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'bill_district';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        //$fieldInstance->setPicklistValues(array('Bangalore'));
    } else {
        echo "field is already Present --- bill_district in Contacts Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION in Contacts-- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Contacts');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_shopno', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'bill_shopno';
        $field->column = 'bill_shopno';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Billing Shop Number';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- bill_shopno Contacts --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in Contacts -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Contacts');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_landmark', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'bill_landmark';
        $field->column = 'bill_landmark';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Billing Land Mark';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- bill_landmark Contacts --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in Contacts -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Contacts');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_taluk', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'bill_taluk';
        $fieldInstance->label = 'Bill Taluk';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'bill_taluk';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        //$fieldInstance->setPicklistValues(array('PUTTUR'));
    } else {
        echo "field is already Present --- bill_taluk in Contacts Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION  in Contacts-- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

// --------------------------------------------- Bill Addrees Config Ends Here ---------------
//  ################################################### Contacts Ends Here ############################
// ################################################### Sales Order Starts ############################

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('SalesOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_district', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'ship_district';
        $fieldInstance->label = 'Ship District';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'ship_district';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        //$fieldInstance->setPicklistValues(array('Bangalore'));
    } else {
        echo "field is already Present --- ship_district in SalesOrder Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION in SalesOrder -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('SalesOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_shopno', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'ship_shopno';
        $field->column = 'ship_shopno';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Shipping Shop Number';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- ship_shopno SalesOrder --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in SalesOrder -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('SalesOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_landmark', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'ship_landmark';
        $field->column = 'ship_landmark';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Shipping Land Mark';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- ship_landmark SalesOrder --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in SalesOrder -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('SalesOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_taluk', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'ship_taluk';
        $fieldInstance->label = 'Shiping Taluk';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'ship_taluk';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        //$fieldInstance->setPicklistValues(array('PUTTUR'));
    } else {
        echo "field is already Present --- ship_taluk in SalesOrder Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION  in SalesOrder -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

// ------------------------------------------Bill Config --------------------------------------

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('SalesOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_district', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'bill_district';
        $fieldInstance->label = 'Billing District';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'bill_district';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
       // $fieldInstance->setPicklistValues(array('Bangalore'));
    } else {
        echo "field is already Present --- bill_district in SalesOrder Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION in SalesOrder-- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('SalesOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_shopno', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'bill_shopno';
        $field->column = 'bill_shopno';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Billing Shop Number';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- bill_shopno SalesOrder --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in SalesOrder -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('SalesOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_landmark', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'bill_landmark';
        $field->column = 'bill_landmark';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Billing Land Mark';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- bill_landmark SalesOrder --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in SalesOrder -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('SalesOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_taluk', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'bill_taluk';
        $fieldInstance->label = 'Bill Taluk';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'bill_taluk';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        //$fieldInstance->setPicklistValues(array('PUTTUR'));
    } else {
        echo "field is already Present --- bill_taluk in SalesOrder Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION  in SalesOrder-- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

// #########################################  Sales Order Ends ###########################################

// ################################################### Invoice Starts ############################

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Invoice');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_district', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'ship_district';
        $fieldInstance->label = 'Ship District';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'ship_district';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        //$fieldInstance->setPicklistValues(array('Bangalore'));
    } else {
        echo "field is already Present --- ship_district in Invoice Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION in Invoice -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Invoice');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_shopno', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'ship_shopno';
        $field->column = 'ship_shopno';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Shipping Shop Number';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- ship_shopno Invoice --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in Invoice -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Invoice');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_landmark', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'ship_landmark';
        $field->column = 'ship_landmark';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Shipping Land Mark';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- ship_landmark Invoice --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in Invoice -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Invoice');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_taluk', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'ship_taluk';
        $fieldInstance->label = 'Shiping Taluk';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'ship_taluk';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        //$fieldInstance->setPicklistValues(array('PUTTUR'));
    } else {
        echo "field is already Present --- ship_taluk in Invoice Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION  in Invoice -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

// ------------------------------------------Bill Config --------------------------------------

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Invoice');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_district', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'bill_district';
        $fieldInstance->label = 'Billing District';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'bill_district';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
       // $fieldInstance->setPicklistValues(array('Bangalore'));
    } else {
        echo "field is already Present --- bill_district in Invoice Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION in Invoice -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Invoice');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_shopno', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'bill_shopno';
        $field->column = 'bill_shopno';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Billing Shop Number';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- bill_shopno Invoice --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in Invoice -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Invoice');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_landmark', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'bill_landmark';
        $field->column = 'bill_landmark';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Billing Land Mark';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- bill_landmark Invoice --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in Invoice -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Invoice');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_taluk', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'bill_taluk';
        $fieldInstance->label = 'Bill Taluk';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'bill_taluk';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
       // $fieldInstance->setPicklistValues(array('PUTTUR'));
    } else {
        echo "field is already Present --- bill_taluk in Invoice Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION  in Invoice-- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

// #########################################  Invoice Ends ###########################################

$emm = new VTEntityMethodManager($adb);
$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Invoice', 'updateSalesOrderGeneratedAFterInvoice'));
if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("Invoice", "updateSalesOrderGeneratedAFterInvoice", "modules/Invoice/updateSalesOrderGeneratedAFterInvoice.php", "updateSalesOrderGeneratedAFterInvoice");
} else {
    print_r("already exits --- workflow function -- updateSalesOrderGeneratedAFterInvoice <br> ");
}
$emm = null;


// product Sub Category
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('ProductSubCategory');
$blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('is_visible', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'is_visible';
        $field->column = 'is_visible';
        $field->table = $invoiceModule->basetable;
        $field->label = 'Is Visible?';
        $field->uitype = 56;
        $field->columntype = 'INT(1) DEFAULT 0';
        $field->typeofdata = 'I~O';
        $field->displaytype = 1;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- is_visible In ProductSubCategory Module --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_BLOCK_GENERAL_INFORMATION in ProductSubCategory -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('VtCustProductCategory');
$blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('is_visible', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'is_visible';
        $field->column = 'is_visible';
        $field->table = $invoiceModule->basetable;
        $field->label = 'Is Visible?';
        $field->uitype = 56;
        $field->columntype = 'INT(1) DEFAULT 0';
        $field->typeofdata = 'I~O';
        $field->displaytype = 1;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- is_visible In VtCustProductCategory Module --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_BLOCK_GENERAL_INFORMATION in VtCustProductCategory -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;



// ################################################### Sales Order Starts ############################

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('PurchaseOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_district', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'ship_district';
        $fieldInstance->label = 'Shipping District';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'ship_district';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
//        $fieldInstance->setPicklistValues(array('Bangalore'));
    } else {
        echo "field is already Present --- ship_district in PurchaseOrder Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION in PurchaseOrder -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('PurchaseOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_shopno', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'ship_shopno';
        $field->column = 'ship_shopno';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Shipping Shop Number';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- ship_shopno PurchaseOrder --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in PurchaseOrder -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('PurchaseOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_landmark', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'ship_landmark';
        $field->column = 'ship_landmark';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Shipping Land Mark';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- ship_landmark PurchaseOrder --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in PurchaseOrder -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('PurchaseOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('ship_taluk', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'ship_taluk';
        $fieldInstance->label = 'Shiping Taluk';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'ship_taluk';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
//        $fieldInstance->setPicklistValues(array('PUTTUR'));
    } else {
        echo "field is already Present --- ship_taluk in PurchaseOrder Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION  in PurchaseOrder -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

// ------------------------------------------Bill Config --------------------------------------

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('PurchaseOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_district', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'bill_district';
        $fieldInstance->label = 'Billing District';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'bill_district';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
//        $fieldInstance->setPicklistValues(array('Bangalore'));
    } else {
        echo "field is already Present --- bill_district in PurchaseOrder Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION in PurchaseOrder-- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('PurchaseOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_shopno', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'bill_shopno';
        $field->column = 'bill_shopno';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Billing Shop Number';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- bill_shopno PurchaseOrder --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in PurchaseOrder -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('PurchaseOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_landmark', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'bill_landmark';
        $field->column = 'bill_landmark';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Billing Land Mark';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- bill_landmark PurchaseOrder --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in PurchaseOrder -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('PurchaseOrder');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('bill_taluk', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'bill_taluk';
        $fieldInstance->label = 'Billing Taluk';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'bill_taluk';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
//        $fieldInstance->setPicklistValues(array('PUTTUR'));
    } else {
        echo "field is already Present --- bill_taluk in PurchaseOrder Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION  in PurchaseOrder -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

// #########################################  Purchase Order Ends ###########################################


// experiment for creating table
if(!Vtiger_Utils::CheckTable('vtiger_mobilenotifiaction')) {
    Vtiger_Utils::CreateTable('vtiger_mobilenotifiaction',
            '(`id` int(11) NOT NULL AUTO_INCREMENT,
 `userid` int(5) NOT NULL,
 `deviceid` varchar(1000) COLLATE utf8_bin NOT NULL,
 PRIMARY KEY (`id`))',true);
    echo '<br> vtiger_mobilenotifiaction table is created <br>';
} else {
    echo '<br> vtiger_mobilenotifiaction table is already exits <br>';
}

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('AccountStatements');
$blockInstance = Vtiger_Block::getInstance('general Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('payment_recieved', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'payment_recieved';
        $fieldInstance->column = 'payment_recieved';
        $fieldInstance->uitype = 71;
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Payments';
        $fieldInstance->summaryfield = 1;
        $fieldInstance->readonly = 1;
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'N~O';
        $fieldInstance->columntype = 'DECIMAL(25, 8)';
        $fieldInstance->quickcreate = 3;
        $fieldInstance->displaytype = 3;
        $fieldInstance->masseditable = 1;
        $fieldInstance->defaultvalue = 0;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- payment_recieved in AccountStatements Module --- <br>";
    }
} else {
    echo " block does not exits --- general Information in AccountStatements -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('AccountStatements');
$blockInstance = Vtiger_Block::getInstance('general Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('balance', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'balance';
        $fieldInstance->column = 'balance';
        $fieldInstance->uitype = 71;
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Balance';
        $fieldInstance->summaryfield = 1;
        $fieldInstance->readonly = 1;
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'N~O';
        $fieldInstance->columntype = 'DECIMAL(25, 8)';
        $fieldInstance->quickcreate = 3;
        $fieldInstance->displaytype = 3;
        $fieldInstance->masseditable = 1;
        $fieldInstance->defaultvalue = 0;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- balance in AccountStatements Module --- <br>";
    }
} else {
    echo " block does not exits --- general Information in AccountStatements -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('AccountStatements');
$blockInstance = Vtiger_Block::getInstance('general Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('invoice_raised', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'invoice_raised';
        $fieldInstance->column = 'invoice_raised';
        $fieldInstance->uitype = 71;
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Amount';
        $fieldInstance->summaryfield = 1;
        $fieldInstance->readonly = 1;
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'N~O';
        $fieldInstance->columntype = 'DECIMAL(25, 8)';
        $fieldInstance->quickcreate = 3;
        $fieldInstance->displaytype = 3;
        $fieldInstance->masseditable = 1;
        $fieldInstance->defaultvalue = 0;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- invoice_raised in AccountStatements Module --- <br>";
    }
} else {
    echo " block does not exits --- general Information in AccountStatements -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('AccountStatements');
$blockInstance = Vtiger_Block::getInstance('general Information', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('trans_related_to', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'trans_related_to';
        $field->column = 'trans_related_to';
        $field->uitype = 10;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Transaction Related To';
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
        
        $invogamoduleInstance = Vtiger_Module::getInstance('Invoice');
        $relationLabel  = 'LBL_ACCOUNTSTATEMENTS_LIST';
        $invogamoduleInstance->setRelatedList(
              $invoiceModule, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'AccountStatements', 'Invoice', NULL, NULL)";
        $adb->pquery($tom);
        
        $invogamoduleInstance = Vtiger_Module::getInstance('Payments');
        $relationLabel  = 'LBL_ACCOUNTSTATEMENTS_LIST';
        $invogamoduleInstance->setRelatedList(
              $invoiceModule, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'AccountStatements', 'Payments', NULL, NULL)";
        $adb->pquery($tom);
    } else {
        echo "field is present -- trans_related_to  in AccountStatements--- <br>";
    }
} else {
    echo "Block Does not exits -- general Information in AccountStatements -- <br>";
}

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$emm = new VTEntityMethodManager($adb);
$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Invoice', 'InvoiceAccountRecievableCalculate'));
if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("Invoice", "InvoiceAccountRecievableCalculate", "modules/Invoice/InvoiceAccountRecievableCalculate.php", "InvoiceAccountRecievableCalculate");
} else {
    print_r("already exits --- workflow function -- InvoiceAccountRecievableCalculate <br> ");
}
$emm = null;


$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Payments');
$blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('related_to', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'related_to';
        $field->column = 'related_to';
        $field->uitype = 10;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Related To';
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
        $relationLabel  = 'Payments';
        $invogamoduleInstance->setRelatedList(
              $invoiceModule, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Payments', 'Accounts', NULL, NULL)";
        $adb->pquery($tom);
    } else {
        echo "field is present -- related_to  in Payments--- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_BLOCK_GENERAL_INFORMATION in Payments -- <br>";
}

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('CreditNotes');
$blockInstance = Vtiger_Block::getInstance('LBL_CREDITNOTES_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('cred_amt', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'cred_amt';
        $fieldInstance->column = 'cred_amt';
        $fieldInstance->uitype = 71;
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Credits Amount';
        $fieldInstance->summaryfield = 1;
        $fieldInstance->readonly = 1;
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'N~O';
        $fieldInstance->columntype = 'DECIMAL(25, 8)';
        $fieldInstance->quickcreate = 3;
        $fieldInstance->displaytype = 1;
        $fieldInstance->masseditable = 1;
        $fieldInstance->defaultvalue = 0;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- cred_amt in CreditNotes Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CREDITNOTES_INFORMATION -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$emm = new VTEntityMethodManager($adb);
$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('CreditNotes', 'AccountingCalculationsInCreditNotes'));
if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("CreditNotes", "AccountingCalculationsInCreditNotes", "modules/CreditNotes/AccountingCalculationsInCreditNotes.php", "AccountingCalculationsInCreditNotes");
} else {
    print_r("already exits --- workflow function -- AccountingCalculationsInCreditNotes <br> ");
}
$emm = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('CreditNotes');
$blockInstance = Vtiger_Block::getInstance('LBL_CREDITNOTES_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('invoice_id', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'invoice_id';
        $field->column = 'invoice_id';
        $field->uitype = 10;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Invoice';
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
        
        $igToWhomYouWantEstRelMod = 'Invoice';
        $invogamoduleInstance = Vtiger_Module::getInstance($igToWhomYouWantEstRelMod);
        $relationLabel  = 'CreditNotes';
        $invogamoduleInstance->setRelatedList(
              $invoiceModule, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` "
                . "(`fieldid`, `module`, `relmodule`, `status`, `sequence`) "
                . "VALUES ('$id', 'CreditNotes', '$igToWhomYouWantEstRelMod', NULL, NULL)";
        print_r('--- <br>');
        print_r($tom);
        print_r('--- <br>');
        $adb->pquery($tom);
    } else {
        echo "field is present -- invoice_id  in CreditNotes--- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_CREDITNOTES_INFORMATION in CreditNotes -- <br>";
}

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;



$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Payments');
$blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('pay_type', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'pay_type';
        $fieldInstance->label = 'Payment Type';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'pay_type';
        $fieldInstance->uitype = '16';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        $fieldInstance->setPicklistValues(array('Payment Recieved', 'Payment Paid'));
    } else {
        echo "field is already Present --- pay_type in Payments Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_BLOCK_GENERAL_INFORMATION  in Payments -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$emm = new VTEntityMethodManager($adb);
$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('DebitNotes', 'AccountingCalculationsInDebitNotes'));
if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("DebitNotes", "AccountingCalculationsInDebitNotes", "modules/DebitNotes/AccountingCalculationsInDebitNotes.php", "AccountingCalculationsInDebitNotes");
} else {
    print_r("already exits --- workflow function -- AccountingCalculationsInDebitNotes <br> ");
}
$emm = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('DebitNotes');
$blockInstance = Vtiger_Block::getInstance('LBL_DEBITNOTES_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('debit_amt', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'debit_amt';
        $fieldInstance->column = 'debit_amt';
        $fieldInstance->uitype = 71;
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Debit Amount';
        $fieldInstance->summaryfield = 1;
        $fieldInstance->readonly = 1;
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'N~O';
        $fieldInstance->columntype = 'DECIMAL(25, 8)';
        $fieldInstance->quickcreate = 3;
        $fieldInstance->displaytype = 1;
        $fieldInstance->masseditable = 1;
        $fieldInstance->defaultvalue = 0;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- debit_amt in DebitNotes Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_DEBITNOTES_INFORMATION -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;



$emm = new VTEntityMethodManager($adb);
$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('PurchaseOrder', 'AccountingCalculationsInPo'));
if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("PurchaseOrder", "AccountingCalculationsInPo", "modules/PurchaseOrder/AccountingCalculationsInPo.php", "AccountingCalculationsInPo");
} else {
    print_r("already exits --- workflow function -- AccountingCalculationsInPo <br> ");
}
$emm = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Payments');
$blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('mod_of_pay', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'mod_of_pay';
        $fieldInstance->label = 'Mode Of Payment';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'mod_of_pay';
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        $fieldInstance->setPicklistValues(array('Bank Transfer', 'Cash', 'Cheque','NEFT/RTGS/IMPS','UPI'));
    } else {
        echo "field is already Present --- mod_of_pay in Payments Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_BLOCK_GENERAL_INFORMATION  in Payments -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('Payments');
$blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('pay_ref', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'pay_ref';
        $field->column = 'pay_ref';
        $field->uitype = 2;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Payment Reference Number';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $field->defaultvalue = NULL;
        $blockInstance->addField($field);
    } else {
        echo "field is present -- pay_ref Payments --- <br>";
    }
} else {
    echo "Block Does not exits -- LBL_BLOCK_GENERAL_INFORMATION in Payments -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$emm = new VTEntityMethodManager($adb);
$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Payments', 'PaymentsHandler'));
if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("Payments", "PaymentsHandler", "modules/Payments/PaymentsHandler.php", "PaymentsHandler");
} else {
    print_r("already exits --- workflow function -- PaymentsHandler in Payment Module <br> ");
}
$emm = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Accounts');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('acc_recievable', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'acc_recievable';
        $fieldInstance->column = 'acc_recievable';
        $fieldInstance->uitype = 71;
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Amount Recievables';
        $fieldInstance->summaryfield = 1;
        $fieldInstance->readonly = 1;
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'N~O';
        $fieldInstance->columntype = 'DECIMAL(64, 8)';
        $fieldInstance->quickcreate = 3;
        $fieldInstance->displaytype = 1;
        $fieldInstance->masseditable = 1;
        $fieldInstance->defaultvalue = 0;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- acc_recievable in Accounts Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Accounts');
$blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('acc_credits', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'acc_credits';
        $fieldInstance->column = 'acc_credits';
        $fieldInstance->uitype = 71;
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Credits';
        $fieldInstance->summaryfield = 1;
        $fieldInstance->readonly = 1;
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'N~O';
        $fieldInstance->columntype = 'DECIMAL(64, 8)';
        $fieldInstance->quickcreate = 3;
        $fieldInstance->displaytype = 1;
        $fieldInstance->masseditable = 1;
        $fieldInstance->defaultvalue = 0;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- acc_credits in Accounts Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$emm = new VTEntityMethodManager($adb);
$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Invoice', 'InvoiceAccountRecievableCalculate'));
if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("Invoice", "InvoiceAccountRecievableCalculate", "modules/Invoice/InvoiceAccountRecievableCalculate.php", "InvoiceAccountRecievableCalculate");
} else {
    print_r("already exits --- workflow function -- InvoiceAccountRecievableCalculate <br> ");
}
$emm = null;

$emm = new VTEntityMethodManager($adb);
$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Invoice', 'AccountingAfterInvoiceCancelation'));
if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("Invoice", "AccountingAfterInvoiceCancelation", "modules/Invoice/AccountingAfterInvoiceCancelation.php", "AccountingAfterInvoiceCancelation");
} else {
    print_r("already exits --- workflow function -- AccountingAfterInvoiceCancelation <br> ");
}
$emm = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Products');
$blockInstance = Vtiger_Block::getInstance(' LBL_PRODUCT_INFORMATION', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('woocommerce_id', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'woocommerce_id';
        $fieldInstance->label = 'Woocommerece Id';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'woocommerce_id';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
       // $fieldInstance->setPicklistValues(array('Bangalore'));
    } else {
        echo "field is already Present --- bill_district in SalesOrder Module --- <br>";
    }
} else {
    echo " block does not exits --- LBL_CUSTOM_INFORMATION in SalesOrder-- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;