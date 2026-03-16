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


// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('LBL_ITEM_DETAILS', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('discount_amount', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'discount_amount';
//         $fieldInstance->column = 'discount_amount';
//         $fieldInstance->uitype = 71;
//         $fieldInstance->table = 'vtiger_inventoryproductrel';
//         $fieldInstance->label = 'Item Discount Amount';
//         $fieldInstance->readonly = 0;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'N~O';
//         $fieldInstance->columntype = 'decimal(25,8)';
//         $fieldInstance->quickcreate = 1;
//         $fieldInstance->displaytype = 5;
//         $fieldInstance->masseditable = 0;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- discount_amount in HelpDesk Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- LBL_ITEM_DETAILS in HelpDesk -- <br>";
// }

// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('LBL_ITEM_DETAILS', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('discount_percent', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'discount_percent';
//         $fieldInstance->column = 'discount_percent';
//         $fieldInstance->uitype = 71;
//         $fieldInstance->table = 'vtiger_inventoryproductrel';
//         $fieldInstance->label = 'Item Discount Percent';
//         $fieldInstance->readonly = 0;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'N~O';
//         $fieldInstance->columntype = 'decimal(25,8)';
//         $fieldInstance->quickcreate = 1;
//         $fieldInstance->displaytype = 5;
//         $fieldInstance->masseditable = 0;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- discount_percent in HelpDesk Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- LBL_ITEM_DETAILS in HelpDesk -- <br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('CUSTOMER_DETAILS', $moduleInstance);
// if ($blockInstance) {
//     echo " block does not exits --- CUSTOMER_DETAILS   -- <br>";
// } else {
//     $blockInstance = new Vtiger_Block();
//     $blockInstance->label = 'CUSTOMER_DETAILS';
//     $moduleInstance->addBlock($blockInstance);
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('CUSTOMER_DETAILS', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('mobile', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'mobile';
//         $field->column = 'mobile';
//         $field->uitype = 11;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Mobile Phone';
//         $field->summaryfield = 1;
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'VARCHAR(30)';z
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present -- mobile HelpDesk --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- CUSTOMER_DETAILS in HelpDesk -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('CUSTOMER_DETAILS', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('customer_name', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'customer_name';
//         $field->column = 'customer_name';
//         $field->uitype = 2;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Customer Name';
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'VARCHAR(250)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present -- customer_name in HelpDesk --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- CUSTOMER_DETAILS in HelpDesk -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('CUSTOMER_DETAILS', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('address', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'address';
//         $field->column = 'address';
//         $field->uitype = 21;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Address';
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'TEXT';
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present -- address In HelpDesk Module --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- CUSTOMER_DETAILS -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('PRODUCT_DETAILS', $moduleInstance);
// if ($blockInstance) {
//     echo " block does not exits --- PRODUCT_DETAILS   -- <br>";
// } else {
//     $blockInstance = new Vtiger_Block();
//     $blockInstance->label = 'PRODUCT_DETAILS';
//     $moduleInstance->addBlock($blockInstance);
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('PRODUCT_DETAILS', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('product_name', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'product_name';
//         $field->column = 'product_name';
//         $field->uitype = 2;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Product Name';
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'VARCHAR(250)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present -- product_name in HelpDesk --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- PRODUCT_DETAILS in HelpDesk -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('PRODUCT_DETAILS', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('product_modal', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'product_modal';
//         $field->column = 'product_modal';
//         $field->uitype = 2;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Product Model';
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'VARCHAR(250)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present -- product_modal in HelpDesk --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- PRODUCT_DETAILS in HelpDesk -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('PRODUCT_DETAILS', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('product_category', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'product_category';
//         $fieldInstance->label = 'Product Category';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'product_category';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '0';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('test value'));
//     } else {
//         echo "field is already Present --- product_category in HelpDesk Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- PRODUCT_DETAILS -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('PRODUCT_DETAILS', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('product_subcategory', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'product_subcategory';
//         $fieldInstance->label = 'Product Subcategory';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'product_subcategory';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '0';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('test value'));
//     } else {
//         echo "field is already Present --- product_subcategory in HelpDesk Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- PRODUCT_DETAILS -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('PRODUCT_DETAILS', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('warrenty_period', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'warrenty_period';
//         $fieldInstance->column = 'warrenty_period';
//         $fieldInstance->uitype = 7;
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Warranty Period';
//         $fieldInstance->readonly = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'I~O';
//         $fieldInstance->columntype = 'INT(5)';
//         $fieldInstance->quickcreate = 3;
//         $fieldInstance->displaytype = 1;
//         $fieldInstance->masseditable = 1;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- warrenty_period in HelpDesk Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- PRODUCT_DETAILS in HelpDesk -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Equipment');
// $blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('productname', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'productname';
//         $field->column = 'productname';
//         $field->uitype = 2;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Product Name';
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'VARCHAR(250)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present -- productname in Equipment --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- LBL_BLOCK_GENERAL_INFORMATION in Equipment -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('Sale_Details', $moduleInstance);
// if ($blockInstance) {
//     echo " block does not exits --- Sale_Details   -- <br>";
// } else {
//     $blockInstance = new Vtiger_Block();
//     $blockInstance->label = 'Sale_Details';
//     $moduleInstance->addBlock($blockInstance);
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('Sale_Details', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('saled_date', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'saled_date';
//         $fieldInstance->label = 'Sold Date';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'saled_date';
//         $fieldInstance->uitype = 5;
//         $fieldInstance->presence = '0';
//         $fieldInstance->typeofdata = 'D~O';
//         $fieldInstance->columntype = 'DATE';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- saled_date in Accounts Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- Sale_Details -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('Sale_Details', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('seller_name', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'seller_name';
//         $field->column = 'seller_name';
//         $field->uitype = 2;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Seller Name';
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'VARCHAR(250)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present -- seller_name in Accounts --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- Sale_Details in Accounts -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('Sale_Details', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('final_amount', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'final_amount';
//         $fieldInstance->column = 'final_amount';
//         $fieldInstance->uitype = 7;
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Amount';
//         $fieldInstance->readonly = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'I~O';
//         $fieldInstance->columntype = 'decimal(25,8)';
//         $fieldInstance->quickcreate = 3;
//         $fieldInstance->displaytype = 1;
//         $fieldInstance->masseditable = 1;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- final_amount in Accounts Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- Sale_Details in Accounts -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('LBL_ACCOUNT_INFORMATION', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('address', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'address';
//         $field->column = 'address';
//         $field->uitype = 21;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Address';
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'TEXT';
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present -- address In Accounts Module --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- LBL_ACCOUNT_INFORMATION -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('PRODUCT_DETAILS', $moduleInstance);
// if ($blockInstance) {
//     echo " block does not exits --- PRODUCT_DETAILS   -- <br>";
// } else {
//     $blockInstance = new Vtiger_Block();
//     $blockInstance->label = 'PRODUCT_DETAILS';
//     $moduleInstance->addBlock($blockInstance);
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('PRODUCT_DETAILS', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('product_category', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'product_category';
//         $fieldInstance->label = 'Product Category';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'product_category';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '0';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('test value'));
//     } else {
//         echo "field is already Present --- product_category in Accounts Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- PRODUCT_DETAILS -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('PRODUCT_DETAILS', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('product_subcategory', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'product_subcategory';
//         $fieldInstance->label = 'Product Subcategory';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'product_subcategory';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '0';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('test value'));
//     } else {
//         echo "field is already Present --- product_subcategory in Accounts Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- PRODUCT_DETAILS -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('PRODUCT_DETAILS', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('warrenty_period', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'warrenty_period';
//         $fieldInstance->column = 'warrenty_period';
//         $fieldInstance->uitype = 7;
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Warranty Period';
//         $fieldInstance->readonly = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'I~O';
//         $fieldInstance->columntype = 'INT(5)';
//         $fieldInstance->quickcreate = 3;
//         $fieldInstance->displaytype = 1;
//         $fieldInstance->masseditable = 1;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- warrenty_period in Accounts Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- PRODUCT_DETAILS in Accounts -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('LBL_TICKET_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('ticket_date', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'ticket_date';
//         $fieldInstance->label = 'Ticket Date ';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'ticket_date';
//         $fieldInstance->uitype = 5;
//         $fieldInstance->presence = '0';
//         $fieldInstance->typeofdata = 'D~O';
//         $fieldInstance->displaytype = 2;
//         $fieldInstance->columntype = 'DATE';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- ticket_date in HelpDesk Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- LBL_TICKET_INFORMATION -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('HelpDesk');
// $blockInstance = Vtiger_Block::getInstance('LBL_TICKET_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('ticket_type', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'ticket_type';
//         $fieldInstance->label = 'Type';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'ticket_type';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '0';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('Repair', 'Others', 'Service'));
//     } else {
//         echo "field is already Present --- ticket_type in HelpDesk Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- LBL_TICKET_INFORMATION -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('PRODUCT_DETAILS', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('model_number', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'model_number';
//         $field->column = 'model_number';
//         $field->uitype = 2;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Model Number';
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'VARCHAR(250)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present -- model_number in Accounts --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- PRODUCT_DETAILS in Accounts -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('PRODUCT_DETAILS', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('serial_number', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'serial_number';
//         $field->column = 'serial_number';
//         $field->uitype = 2;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Serial Number';
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'VARCHAR(250)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present -- serial_number in Accounts --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- PRODUCT_DETAILS in Accounts -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('PRODUCT_DETAILS', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('product_brand', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'product_brand';
//         $fieldInstance->label = 'Brand';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'product_brand';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '0';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('test value'));
//     } else {
//         echo "field is already Present --- product_brand in Accounts Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- PRODUCT_DETAILS -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('model_number', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'model_number';
//         $field->column = 'model_number';
//         $field->uitype = 2;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Model Number';
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'VARCHAR(250)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present -- model_number in Accounts --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- PRODUCT_DETAILS in Accounts -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('PRODUCT_DETAILS', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('serial_number', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'serial_number';
//         $field->column = 'serial_number';
//         $field->uitype = 2;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Serial Number';
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'VARCHAR(250)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present -- serial_number in Accounts --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- PRODUCT_DETAILS in Accounts -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;


// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Equipment');
// $blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('model_number', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'model_number';
//         $fieldInstance->label = 'Model Number';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'model_number';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '0';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('test value'));
//     } else {
//         echo "field is already Present --- model_number in Equipment Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- LBL_BLOCK_GENERAL_INFORMATION -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Equipment');
// $blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('product_category', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'product_category';
//         $fieldInstance->label = 'Product Category';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'product_category';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '0';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('test value'));
//     } else {
//         echo "field is already Present --- product_category in Equipment Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- LBL_BLOCK_GENERAL_INFORMATION -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Equipment');
// $blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('product_subcategory', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'product_subcategory';
//         $fieldInstance->label = 'Product Subcategory';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'product_subcategory';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '0';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('test value'));
//     } else {
//         echo "field is already Present --- product_subcategory in Equipment Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- LBL_BLOCK_GENERAL_INFORMATION -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Equipment');
// $blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('product_brand', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'product_brand';
//         $fieldInstance->label = 'Manufacturer';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'product_brand';
//         $fieldInstance->uitype = '16';
//         $fieldInstance->presence = '0';
//         $fieldInstance->typeofdata = 'V~O';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setPicklistValues(array('test value'));
//     } else {
//         echo "field is already Present --- product_brand in Equipment Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- LBL_BLOCK_GENERAL_INFORMATION -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Equipment');
// $blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('final_amount', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'final_amount';
//         $fieldInstance->column = 'final_amount';
//         $fieldInstance->uitype = 7;
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Amount';
//         $fieldInstance->readonly = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'I~O';
//         $fieldInstance->columntype = 'decimal(25,8)';
//         $fieldInstance->quickcreate = 3;
//         $fieldInstance->displaytype = 1;
//         $fieldInstance->masseditable = 1;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- final_amount in Equipment Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- LBL_BLOCK_GENERAL_INFORMATION in Equipment -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Equipment');
// $blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('warrenty_period', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'warrenty_period';
//         $fieldInstance->column = 'warrenty_period';
//         $fieldInstance->uitype = 7;
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Warranty Period';
//         $fieldInstance->readonly = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'I~O';
//         $fieldInstance->columntype = 'INT(5)';
//         $fieldInstance->quickcreate = 3;
//         $fieldInstance->displaytype = 1;
//         $fieldInstance->masseditable = 1;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- warrenty_period in Equipment Module --- <br>";
//     }
// } else {
//     echo " block does not exits --- LBL_BLOCK_GENERAL_INFORMATION in Equipment -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Accounts');
// $blockInstance = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('equipment_id', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'equipment_id';
//         $field->column = 'equipment_id';
//         $field->uitype = 10;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Equipment Serial No.';
//         $field->readonly = 1;
//         $field->presence = 2;
//         $field->typeofdata = 'I~O';
//         $field->columntype = 'INT(10)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $field->masseditable = 1;
//         $id = $blockInstance->addFieldIgnite($field);
//         echo "created field --- $id ";
//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Accounts', 'Equipment', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- equipment_id  in Accounts --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in Accounts -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// if (!Vtiger_Utils::CheckTable('vtiger_ignite_sqlmigrater')) {
//     Vtiger_Utils::CreateTable(
//         'vtiger_ignite_sqlmigrater',
//         '(`id` int(25) NOT NULL AUTO_INCREMENT,
//         `sqlquerynumber` int(19) NOT NULL,
//         PRIMARY KEY (`id`))',
//         true
//     );
//     echo '<br> vtiger_ignite_sqlmigrater table is created <br>';
// } else {
//     echo '<br> vtiger_ignite_sqlmigrater table is already exits <br>';
// }

// $moduleInstance = Vtiger_Module::getInstance('Companies');
// $blockInstance = Vtiger_Block::getInstance('General Information', $moduleInstance);
// if ($blockInstance) {
//         echo " block exits ---    -- <br>" . 'General Information';
// } else {
//         $blockInstance = new Vtiger_Block();
//         $blockInstance->label = 'General Information';
//         $moduleInstance->addBlock($blockInstance);
// }

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Companies');
// $blockInstance = Vtiger_Block::getInstance('General Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('company_website', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'company_website';
//         $field->column = 'company_website';
//         $field->uitype = 17;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Comapany Website';
//         $field->presence = 2;
//         $field->typeofdata = 'V~O';
//         $field->columntype = 'VARCHAR(255)';
//         $field->quickcreate = 3;
//         $field->displaytype = 1;
//         $blockInstance->addField($field);
//     } else {
//         echo "field is present -- company_website Companies --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- General Information in Companies -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('SocBlocks');
// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $moduleInstance);
//     $fieldInstance = Vtiger_Field::getInstance('related_society', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'related_society';
//         $fieldInstance->label = 'Society';
//         $fieldInstance->table = 'vtiger_socblocks';
//         $fieldInstance->column = 'related_society';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->uitype = 10;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setRelatedModules(['Accounts']);
//         echo "Field 'related_society' created in 'SocBlocks' module.<br>";
//     } else {
//         echo "Field 'related_society' already exists in 'SocBlocks' module.<br>";
//     }
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Plat');
// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $moduleInstance);
//     $fieldInstance = Vtiger_Field::getInstance('related_society', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'related_society';
//         $fieldInstance->label = 'Society';
//         $fieldInstance->table = 'vtiger_plat';
//         $fieldInstance->column = 'related_society';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->uitype = 10;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setRelatedModules(['Accounts']);
//         echo "Field 'related_society' created in 'Plat' module.<br>";
//     } else {
//         echo "Field 'related_society' already exists in 'Plat' module.<br>";
//     }
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('Plat');
// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $moduleInstance);
//     $fieldInstance = Vtiger_Field::getInstance('related_block', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'related_block';
//         $fieldInstance->label = 'Block';
//         $fieldInstance->table = 'vtiger_plat';
//         $fieldInstance->column = 'related_block';
//         $fieldInstance->columntype = 'VARCHAR(100)';
//         $fieldInstance->uitype = 10;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//         $fieldInstance->setRelatedModules(['SocBlocks']);
//         echo "Field 'related_society' created in 'Plat' module.<br>";
//     } else {
//         echo "Field 'related_society' already exists in 'Plat' module.<br>";
//     }
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;


// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Owner');
// $blockInstance = Vtiger_Block::getInstance('Owner And Tenant Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('related_society', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'related_society';
//         $field->column = 'related_society';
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
//         $relationLabel  = 'Owner';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );

//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Owner', 'Accounts', NULL, NULL)";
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


// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Owner');
// $blockInstance = Vtiger_Block::getInstance('Owner And Tenant Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('related_block', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'related_block';
//         $field->column = 'related_block';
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
//         $relationLabel  = 'Owner';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );

//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Owner', 'SocBlocks', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- Society  in Owner --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in Owner -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;


// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Owner');
// $blockInstance = Vtiger_Block::getInstance('Owner And Tenant Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('related_flat', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'related_flat';
//         $field->column = 'related_flat';
//         $field->uitype = 10;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Flat';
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
//         $relationLabel  = 'Owner';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );

//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Owner', 'Plat', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- Society  in Owner --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- LBL_CUSTOM_INFORMATION in Owner -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;


// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Owner');
// $blockInstance = Vtiger_Block::getInstance('Owner And Tenant Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('related_society', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'related_society';
//         $field->column = 'related_society';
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
//         $relationLabel  = 'Owner';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );

//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Owner', 'Accounts', NULL, NULL)";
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


// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Resident');
// $blockInstance = Vtiger_Block::getInstance('Resident Form Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('relate_block', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'relate_block';
//         $field->column = 'relate_block';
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
//         $relationLabel  = 'Resident';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );

//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Resident', 'SocBlocks', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- Block  in Resident --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- Resident Form Information in Resident -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;


// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('Resident');
// $blockInstance = Vtiger_Block::getInstance('Resident Form Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('relate_flat', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'relate_flat';
//         $field->column = 'relate_flat';
//         $field->uitype = 10;
//         $field->table = $invoiceModule->basetable;
//         $field->label = 'Flat';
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
//         $relationLabel  = 'Resident';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );

//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Resident', 'Plat', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- Society  in Resident --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- Resident Form Information in Resident -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('QRCode');
// $blockInstance = Vtiger_Block::getInstance('QRCode Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('related_society', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'related_society';
//         $field->column = 'related_society';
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
//         $relationLabel  = 'QRCode';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );

//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'QRCode', 'Accounts', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- Society  in Accounts --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- QRCode Information in Accounts -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;


// Availability of Amenities Start Time //



// Vendors Start //

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('Vendors');
// $blockInstance = Vtiger_Block::getInstance('LBL_VENDOR_INFORMATION', $moduleInstance);

// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('uploadidproof', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'uploadidproof';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Upload ID Proof';
//         $fieldInstance->column = 'uploadidproof';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->generatedtype = '2';
//         $fieldInstance->uitype = 69;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- uploadidproof in Vendors --- <br>";
//     }
// } else {
//     echo "Block does not exist -- LBL_VENDOR_INFORMATION in Vendors -- <br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// //Infra Employee Registration

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $moduleInstance = Vtiger_Module::getInstance('InfraEmployee');
// $blockInstance = Vtiger_Block::getInstance('Infra_Employee_Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('infraemployee_shift_timing', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'infraemployee_shift_timing';
//         $fieldInstance->label = 'Shift Timing';
//         $fieldInstance->table = 'vtiger_InfraEmployee';
//         $fieldInstance->column = 'infraemployee_shift_timing';
//         $fieldInstance->uitype = '14';
//         $fieldInstance->presence = '2';
//         $fieldInstance->typeofdata = 'T~M';
//         $fieldInstance->columntype = 'TIME';
//         $fieldInstance->defaultvalue = NULL;
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "field is already Present --- infraemployee_shift_timing in InfraEmployee Module --- <br>";
//     }
// } else {
//     echo "Block does not exits --- Infra_Employee_Information -- <br>";
// }
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;


// // Amenities Start Time //

// $moduleInstance = Vtiger_Module::getInstance('Amenities');
// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('Amenities Information', $moduleInstance);
//     if ($blockInstance) {
//         $fieldInstance = Vtiger_Field::getInstance('amenities_available_slot', $moduleInstance);
//         if (!$fieldInstance) {
//             $fieldInstance = new Vtiger_Field();
//             $fieldInstance->name = 'amenities_available_slot';
//             $fieldInstance->label = 'Amenities Time Slot';
//             $fieldInstance->table = 'vtiger_amenities'; 
//             $fieldInstance->column = 'amenities_available_slot';
//             $fieldInstance->uitype = 33; // No quotes needed for integers
//             $fieldInstance->presence = 2; // No quotes needed for integers
//             $fieldInstance->generatedtype = 2; // No quotes needed for integers
//             $fieldInstance->typeofdata = 'V~O';
//             $fieldInstance->columntype = 'VARCHAR(200)';
//             $fieldInstance->defaultvalue = null;

//             // Set picklist values
//             $fieldInstance->setPicklistValues([
//                 '5-6Am', '6-7Am', '7-8Am', '8-9Am', '9-10Am',
//                 '10-11Am', '11-12Am', '12-1Pm', '1-2Pm', '2-3Pm',
//                 '3-4Pm', '4-5Pm', '5-6Pm', '6-7Pm', '7-8Pm',
//                 '8-9Pm', '9-10Pm', '10-11Pm'
//             ]);

//             // Add field to the block
//             $blockInstance->addField($fieldInstance);
//         } else {
//             echo "Field already exists: 'amenities_available_slot' in 'Amenities' module. <br>";
//         }
//     } else {
//         echo "Block does not exist: 'Amenities Information'. <br>";
//     }
// } else {
//     echo "Module does not exist: 'Amenities'. <br>";
// }

// // Clear references
// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;



// // Vendors Start Time //

// $moduleInstance = Vtiger_Module::getInstance('Vendors');

// if ($moduleInstance) {
//     $blockInstance = Vtiger_Block::getInstance('LBL_VENDOR_INFORMATION', $moduleInstance);

//     if ($blockInstance) {
//         $fieldInstance = Vtiger_Field::getInstance('idproof', $moduleInstance);

//         if (!$fieldInstance) {
//             $fieldInstance = new Vtiger_Field();
//             $fieldInstance->name = 'idproof';
//             $fieldInstance->label = 'ID Proof';
//             $fieldInstance->table = 'vtiger_vendor'; // Ensure this table exists
//             $fieldInstance->column = 'idproof';
//             $fieldInstance->uitype = 1; // Text field
//             $fieldInstance->presence = 2; // Default presence value
//             $fieldInstance->typeofdata = 'V~M'; // Varchar, Mandatory
//             $fieldInstance->columntype = 'VARCHAR(20)';
//             $fieldInstance->defaultvalue = NULL;

//             // Add the field to the block
//             try {
//                 $blockInstance->addField($fieldInstance);
//                 echo "Field 'idproof' added successfully to the 'Vendors' module.<br>";
//             } catch (Exception $e) {
//                 echo "Error while adding the field 'idproof': " . $e->getMessage() . "<br>";
//             }
//         } else {
//             echo "Field 'idproof' already exists in the 'Vendors' module.<br>";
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

// $moduleInstance = Vtiger_Module::getInstance('Amenities');
// $blockInstance = Vtiger_Block::getInstance('Amenities Information', $moduleInstance);

// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('amenities_location', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'amenities_location';
//         $fieldInstance->table = 'vtiger_amenities';
//         $fieldInstance->label = 'Location';
//         $fieldInstance->column = 'amenities_location';
//         $fieldInstance->columntype = 'VARCHAR(255)';
//         $fieldInstance->uitype = 1;
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'V~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- amenities_location in Amenities --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Amenities Information in Amenities -- <br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;

// $moduleInstance = Vtiger_Module::getInstance('Amenities');
// $blockInstance = Vtiger_Block::getInstance('Amenities Information', $moduleInstance);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('amenities_capacity', $moduleInstance);
//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'amenities_capacity';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->label = 'Maximum Capacity';
//         $fieldInstance->column = 'amenities_capacity';
//         $fieldInstance->columntype = 'INt(11)';
//         $fieldInstance->uitype = 7;
//         $fieldInstance-> generatedtype = '1';
//         $fieldInstance->presence = 2;
//         $fieldInstance->typeofdata = 'I~O';
//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field is present -- amenities_capacity in Amenities --- <br>";
//     }
// } else {
//     echo "Block does not exist -- Amenities Information in Amenities -- <br>";
// }

// $moduleInstance = null;
// $blockInstance = null;
// $fieldInstance = null;
// $emm = new VTEntityMethodManager($adb);

// $result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('Amenities', 'UpdateAmenitiesStatus'));

// if ($adb->num_rows($result) == 0) {
//     $emm->addEntityMethod("Amenities", "UpdateAmenitiesStatus", "modules/Owner/UpdateAmenitiesStatus.php", "UpdateAmenitiesStatus");
//     echo "Workflow function 'UpdateAmenitiesStatus' registered successfully in Amenities Module.<br>";
// } else {
//     echo "Workflow function 'UpdateAmenitiesStatus' already exists in Amenities Module.<br>";
// }

// $emm = null;

// $moduleInstance = Vtiger_Module::getInstance('Booking');
// $blockInstance = Vtiger_Block::getInstance('Booking Information', $moduleInstance);

// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('booking_amount', $moduleInstance);

//     if (!$fieldInstance) {
//         $fieldInstance = new Vtiger_Field();
//         $fieldInstance->name = 'booking_amount';
//         $fieldInstance->label = 'Booking Amount';
//         $fieldInstance->table = $moduleInstance->basetable;
//         $fieldInstance->column = 'booking_amount'; 
//         $fieldInstance->uitype = '72';
//         $fieldInstance->presence = '2'; 
//         $fieldInstance->typeofdata = 'V~O'; 
//         $fieldInstance->columntype = 'VARCHAR(255)'; 
//         $fieldInstance->displaytype = '1'; 
//         // $fieldInstance->defaultvalue = 'Rejected'; 

//         $blockInstance->addField($fieldInstance);
//     } else {
//         echo "Field 'booking_amount' already exists in Booking Module.<br>";
//     }
// } else {
//     echo "Block 'Booking Information' does not exist.<br>";
// }

// ///////**SosAlert**///

// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('SosAlert');
// $blockInstance = Vtiger_Block::getInstance('SOS Alert Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('sos_related_block', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'sos_related_block';
//         $field->column = 'sos_related_block';
//         $field->uitype = 10;
//         $field->table = 'vtiger_sosalert';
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
//         $relationLabel  = 'SosAlert';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );

//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'SosAlert', 'SocBlocks', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- Block  in SosAlert --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- SOS Alert Information in SosAlert -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;


// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;
// $invoiceModule = Vtiger_Module::getInstance('SosAlert');
// $blockInstance = Vtiger_Block::getInstance('SOS Alert Information', $invoiceModule);
// if ($blockInstance) {
//     $fieldInstance = Vtiger_Field::getInstance('sos_related_flat', $invoiceModule);
//     if (!$fieldInstance) {
//         $field = new Vtiger_Field();
//         $field->name = 'sos_related_flat';
//         $field->column = 'sos_related_flat';
//         $field->uitype = 10;
//         $field->table = 'vtiger_sosalert';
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
//         $relationLabel  = 'SosAlert';
//         $invogamoduleInstance->setRelatedList(
//             $invoiceModule,
//             $relationLabel,
//             array('ADD'),
//             'get_dependents_list' //you can do select also Array('ADD','SELECT')
//         );

//         $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'SosAlert', 'Plat', NULL, NULL)";
//         $adb->pquery($tom);
//     } else {
//         echo "field is present -- sos_related_flat  in SosAlert --- <br>";
//     }
// } else {
//     echo "Block Does not exits -- SOS Alert Information in SosAlert -- <br>";
// }
// $invoiceModule = null;
// $blockInstance = null;
// $fieldInstance = null;





$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Poll');
$blockInstance = Vtiger_Block::getInstance('Poll Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('poll_start_timing', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'poll_start_timing';
        $fieldInstance->label = 'start Time';
        $fieldInstance->table = 'vtiger_poll';
        $fieldInstance->column = 'poll_start_timing';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'T~O';
        $fieldInstance->columntype = 'TIME';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- poll_start_timing in Poll Module --- <br>";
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
    $fieldInstance = Vtiger_Field::getInstance('poll_end_timing', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'poll_end_timing';
        $fieldInstance->label = 'start Time';
        $fieldInstance->table = 'vtiger_poll';
        $fieldInstance->column = 'poll_end_timing';
        $fieldInstance->uitype = '2';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'T~O';
        $fieldInstance->columntype = 'TIME';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- poll_end_timing in Poll Module --- <br>";
    }
} else {
    echo "Block does not exits --- Poll Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

//salaryPerhour


$moduleInstance = Vtiger_Module::getInstance('SalaryPerHour');
$blockInstance = Vtiger_Block::getInstance('Employee Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('shiftend_time', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'shiftend_time';
        $fieldInstance->column = 'shiftend_time';
        $fieldInstance->uitype = 1;
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Shift End Time';
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'v~O';
        $fieldInstance->columntype = 'VARCHAR(100';
        $fieldInstance->displaytype = 1; 
        $blockInstance->addField($fieldInstance);
    } else {
        echo "Field already present — shiftend_time in SalaryPerHour Module<br>";
    }
} else {
    echo "Block does not exist —Employee Information in SalaryPerHour<br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
$blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('emp_salary', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'emp_salary';
        $fieldInstance->label = 'Employee Salary';
        $fieldInstance->table = 'vtiger_serviceengineer';
        $fieldInstance->column = 'emp_salary';
        $fieldInstance->uitype = '71';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'DECIMAL(25,8)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- emp_salary in ServiceEngineer Module --- <br>";
    }
} else {
    echo "Block does not exits --- LBL_USERLOGIN_ROLE -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('ServiceEngineer');
$blockInstance = Vtiger_Block::getInstance('LBL_USERLOGIN_ROLE', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('emp_paymenttype', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'emp_paymenttype';
        $fieldInstance->label = 'Payment Type';
        $fieldInstance->table = 'vtiger_serviceengineer';
        $fieldInstance->column = 'emp_paymenttype';
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        $fieldInstance->setPicklistValues(array('Monthly Wise', 'Hourly Based'));
    } else {
        echo "field is already Present --- emp_paymenttype in ServiceEngineer Module --- <br>";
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
$moduleInstance = Vtiger_Module::getInstance('PatrollingRoute');
$blockInstance = Vtiger_Block::getInstance('Periodic_Schedule', $moduleInstance);
if ($blockInstance) {
    echo " block does exits --- Periodic_Schedule  -- <br>";
} else {
    $blockInstance = new Vtiger_Block();
    $blockInstance->label = 'Periodic_Schedule';
    $moduleInstance->addBlock($blockInstance);
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
 
if (Vtiger_Utils::CheckTable('vtiger_pm_schedule')) {
    print_r("================Table Exits vtiger_pm_schedule ===============  -- <br>");
} else {
    print_r("================Table Does Not Exits vtiger_pm_schedule ===============");
    Vtiger_Utils::CreateTable(
        'vtiger_pm_schedule',
        '(
        `id` int(19) DEFAULT NULL,
        `lineitem_id` int(11) NOT NULL AUTO_INCREMENT,
        PRIMARY KEY (`lineitem_id`),
        KEY `vtiger_pm_schedule_id_idx` (`id`)
      ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8',
        false
    );
}
 
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('PatrollingRoute');
$blockInstance = Vtiger_Block::getInstance('Periodic_Schedule', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('location_name', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'location_name';
        $field->column = 'location_name';
        $field->uitype = 2;
        $field->table = 'vtiger_pm_schedule';
        $field->label = 'Location Name';
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(250)';
        $field->helpinfo = 'li_lg';
        $blockInstance->addField($field);
    } else {
        echo "field is present -- location_name in PeriodicalMaintainence --- <br>";
    }
} else {
    echo "Block Does not exits -- Periodic_Schedule in PeriodicalMaintainence -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
 
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('PatrollingRoute');
$blockInstance = Vtiger_Block::getInstance('Periodic_Schedule', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('lat', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'lat';
        $field->column = 'lat';
        $field->uitype = 2;
        $field->table = 'vtiger_pm_schedule';
        $field->label = 'Latitude';
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(250)';
        $field->helpinfo = 'li_lg';
        $blockInstance->addField($field);
    } else {
        echo "field is present -- lat in PeriodicalMaintainence --- <br>";
    }
} else {
    echo "Block Does not exits -- Periodic_Schedule in PeriodicalMaintainence -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
 
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('PatrollingRoute');
$blockInstance = Vtiger_Block::getInstance('Periodic_Schedule', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('longitude', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'longitude';
        $field->column = 'longitude';
        $field->uitype = 2;
        $field->table = 'vtiger_pm_schedule';
        $field->label = 'Longitude';
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(250)';
        $field->helpinfo = 'li_lg';
        $blockInstance->addField($field);
    } else {
        echo "field is present -- longitude in PeriodicalMaintainence --- <br>";
    }
} else {
    echo "Block Does not exits -- Periodic_Schedule in PeriodicalMaintainence -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$invoiceModule = Vtiger_Module::getInstance('Patrolling');
$blockInstance = Vtiger_Block::getInstance('Patrolling Information', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('guarddirid', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'guarddirid';
        $field->column = 'guarddirid';
        $field->uitype = 10;
        $field->table = 'vtiger_patrolling';
        $field->label = 'Done by Guard';
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(100)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;
        $id = $blockInstance->addFieldIgnite($field);
        echo "created field --- $id ";

        $invogamoduleInstance = Vtiger_Module::getInstance('GuardDir');
        $relationLabel  = 'Patrolling';
        $invogamoduleInstance->setRelatedList(
            $invoiceModule,
            $relationLabel,
            array('ADD'),
            'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );

        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'Patrolling', 'GuardDir', NULL, NULL)";
        $adb->pquery($tom);
    } else {
        echo "field is present -- guarddirid  in Patrolling --- <br>";
    }
} else {
    echo "Block Does not exits -- Patrolling Information in Patrolling -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('GuardDir');
$blockInstance = Vtiger_Block::getInstance('Guard Directory Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('badge_no', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'badge_no';
        $fieldInstance->label = 'Employee Id';
        $fieldInstance->table = 'vtiger_guarddir';
        $fieldInstance->column = 'badge_no';
        $fieldInstance->uitype = '1';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'DECIMAL(25,8)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- badge_no in GuardDir Module --- <br>";
    }
} else {
    echo "Block does not exits --- Guard Directory Information -- <br>";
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
    $fieldInstance = Vtiger_Field::getInstance('owntenant_status', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'owntenant_status';
        $fieldInstance->label = 'Owner/Tenant status';
        $fieldInstance->table = 'vtiger_owner';
        $fieldInstance->column = 'owntenant_status';
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(100)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
        $fieldInstance->setPicklistValues(array('Active', 'Inactive'));
    } else {
        echo "field is already Present --- owntenant_status in Owner Module --- <br>";
    }
} else {
    echo "Block does not exits --- Owner And Tenant Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;