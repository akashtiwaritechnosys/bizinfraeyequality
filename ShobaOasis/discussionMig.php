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


$moduleInstance = Vtiger_Module::getInstance('DiscussionBlog');
$blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $moduleInstance);
if ($blockInstance) {
        echo " block exits ---    -- <br>" . 'LBL_BLOCK_GENERAL_INFORMATION';
} else {
        $blockInstance = new Vtiger_Block();
        $blockInstance->label = 'LBL_BLOCK_GENERAL_INFORMATION';
        $moduleInstance->addBlock($blockInstance);
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('DiscussionBlog');
$blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('discussion_toshare', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'discussion_toshare';
        $field->column = 'discussion_toshare';
        $field->uitype = 15;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Whom To Share With';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~M';
        $field->columntype = 'VARCHAR(30)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;       
        $picklistValues = ['All Residents', 'Owner','Residing Owner','Tenant']; 
        $field->setPicklistValues($picklistValues);
        $blockInstance->addField($field);
    } else {
        echo "field is present --  discussion_toshare DiscussionBlog --- <br>";
    }
} else {
    echo "Block Does not exits --General information  in DiscussionBlog -- <br>";
}
$invoiceModule = null;
$blockInstance = null;
$fieldInstance = null;
$invoiceModule = Vtiger_Module::getInstance('DiscussionBlog');
$blockInstance = Vtiger_Block::getInstance('LBL_BLOCK_GENERAL_INFORMATION', $invoiceModule);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('discussion_uploads', $invoiceModule);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'discussion_uploads';
        $field->column = 'discussion_uploads';
        $field->uitype = 28;
        $field->table = $invoiceModule->basetable;
        $field->label = 'Upload Attachments';
        $field->summaryfield = 1;
        $field->readonly = 1;
        $field->presence = 2;
        $field->typeofdata = 'V~O';
        $field->columntype = 'VARCHAR(30)';
        $field->quickcreate = 3;
        $field->displaytype = 1;
        $field->masseditable = 1;       
        $blockInstance->addField($field);
    } else {
        echo "field is present --  discussion_uploads DiscussionBlog --- <br>";
    }
} else {
    echo "Block Does not exits --General information  in DiscussionBlog -- <br>";
}

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('ADVNotice');
$blockInstance = Vtiger_Block::getInstance('ADV Notice Board', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('posterstart_date', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'posterstart_date';
        $fieldInstance->label = 'Choose Start Date';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'posterstart_date';
        $fieldInstance->uitype = '5';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'D~O';
        $fieldInstance->columntype = 'DATE';
        $fieldInstance->displaytype = '1';
        $blockInstance->addField($fieldInstance);
        
    } else {
        echo "field is already Present --- posterstart_date in ADVNotice Module --- <br>";
    }
} else {
    echo "Block does not exits ---  ADV Notice Board -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('ADVNotice');
$blockInstance = Vtiger_Block::getInstance('ADV Notice Board', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('posterend_date', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'posterend_date';
        $fieldInstance->label = 'Choose end Date';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'posterend_date';
        $fieldInstance->uitype = '5';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'D~O';
        $fieldInstance->columntype = 'DATE';
        $fieldInstance->displaytype = '1';
        $blockInstance->addField($fieldInstance);
        
    } else {
        echo "field is already Present --- posterend_date in ADVNotice Module --- <br>";
    }
} else {
    echo "Block does not exits ---  ADV Notice Board -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('ADVNotice');
$blockInstance = Vtiger_Block::getInstance('ADV Notice Board', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('poster_count', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'poster_count';
        $fieldInstance->label = 'Count';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'poster_count';
        $fieldInstance->uitype = '1';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'I~O';
        $fieldInstance->columntype = 'INT(250)';
        $fieldInstance->displaytype = '1';
        $blockInstance->addField($fieldInstance);
        
    } else {
        echo "field is already Present --- poster_count in ADVNotice Module --- <br>";
    }
} else {
    echo "Block does not exits ---  ADV Notice Board -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;


$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Announcements');
$blockInstance = Vtiger_Block::getInstance('Announcements Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('annostart_date', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'annostart_date';
        $fieldInstance->label = 'Choose Start Date';
        $fieldInstance->table = 'vtiger_announcements';
        $fieldInstance->column = 'annostart_date';
        $fieldInstance->uitype = '5';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'D~O';
        $fieldInstance->columntype = 'DATE';
        $fieldInstance->displaytype = '1';
        $blockInstance->addField($fieldInstance);
        
    } else {
        echo "field is already Present --- annostart_date in Announcements Module --- <br>";
    }
} else {
    echo "Block does not exits ---  Announcements Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Announcements');
$blockInstance = Vtiger_Block::getInstance('Announcements Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('aend_date', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'aend_date';
        $fieldInstance->label = 'Choose end Date';
        $fieldInstance->table = 'vtiger_announcements';
        $fieldInstance->column = 'aend_date';
        $fieldInstance->uitype = '5';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'D~O';
        $fieldInstance->columntype = 'DATE';
        $fieldInstance->displaytype = '1';
        $blockInstance->addField($fieldInstance);
        
    } else {
        echo "field is already Present --- aend_date in Announcements Module --- <br>";
    }
} else {
    echo "Block does not exits ---  Announcements Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('Announcements');
$blockInstance = Vtiger_Block::getInstance('Announcements Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('anno_count', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'anno_count';
        $fieldInstance->label = 'Number of Days';
        $fieldInstance->table = 'vtiger_announcements';
        $fieldInstance->column = 'anno_count';
        $fieldInstance->uitype = '1';
        $fieldInstance->presence = '2';
        $fieldInstance->typeofdata = 'I~O';
        $fieldInstance->columntype = 'INT(250)';
        $fieldInstance->displaytype = '1';
        $blockInstance->addField($fieldInstance);
        
    } else {
        echo "field is already Present --- announcements_count in announcements Module --- <br>";
    }
} else {
    echo "Block does not exits ---  Announcements Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('Notice');
$blockInstance = Vtiger_Block::getInstance('Notice Board', $moduleInstance);

if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('nt_approval_status', $moduleInstance);
    
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'approval_status';
        $fieldInstance->label = 'Approval Status';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'approval_status'; 
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '2'; 
        $fieldInstance->typeofdata = 'V~O'; 
        $fieldInstance->columntype = 'VARCHAR(255)'; 
        $fieldInstance->displaytype = '1'; 
        $fieldInstance->defaultvalue = 'Pending'; 

        $blockInstance->addField($fieldInstance);

        // Set picklist values for Approval Status
        $fieldInstance->setPicklistValues(array('Pending', 'Accepted', 'Rejected'));

        echo "Picklist field 'Approval Status' created successfully with values 'Accepted' and 'Rejected'.<br>";
    } else {
        echo "Field 'nt_approval_status' already exists in Notice Module.<br>";

        // Update picklist values for Approval Status
        $fieldInstance->setPicklistValues(array('Accepted', 'Rejected'));
        echo "Picklist values updated to include 'Accepted' and 'Rejected'.<br>";
    }
} else {
    echo "Block 'Notice Board' does not exist.<br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('Visitors');
$blockInstance = Vtiger_Block::getInstance('Visitors Information', $moduleInstance);

if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('vistorapproval_status', $moduleInstance);
    
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'vistorapproval_status';
        $fieldInstance->label = 'Approval Status';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'vistorapproval_status'; 
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '2'; 
        $fieldInstance->typeofdata = 'V~O'; 
        $fieldInstance->columntype = 'VARCHAR(255)'; 
        $fieldInstance->displaytype = '1'; 
        $fieldInstance->defaultvalue = 'Pending'; 

        $blockInstance->addField($fieldInstance);

        // Set picklist values for Approval Status
        $fieldInstance->setPicklistValues(array('Pending', 'Accepted', 'Rejected'));

        echo "Picklist field 'Approval Status' created successfully with values 'Accepted' and 'Rejected'.<br>";
    } else {
        echo "Field 'vistorapproval_status' already exists in Visitors Module.<br>";

        // Update picklist values for Approval Status
        $fieldInstance->setPicklistValues(array('Accepted', 'Rejected'));
        echo "Picklist values updated to include 'Accepted' and 'Rejected'.<br>";
    }
} else {
    echo "Block ' Visitors Information' does not exist.<br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('ADVNotice');
$blockInstance = Vtiger_Block::getInstance('ADV Notice Board', $moduleInstance);

if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('posterapproval_status', $moduleInstance);
    
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'posterapproval_status';
        $fieldInstance->label = 'Approval Status';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'posterapproval_status'; 
        $fieldInstance->uitype = '15';
        $fieldInstance->presence = '2'; 
        $fieldInstance->typeofdata = 'V~O'; 
        $fieldInstance->columntype = 'VARCHAR(255)'; 
        $fieldInstance->displaytype = '1'; 
        $fieldInstance->defaultvalue = 'Pending'; 

        $blockInstance->addField($fieldInstance);

        // Set picklist values for Approval Status
        $fieldInstance->setPicklistValues(array('Pending', 'Accepted', 'Rejected'));

        echo "Picklist field 'Approval Status' created successfully with values 'Accepted' and 'Rejected'.<br>";
    } else {
        echo "Field 'posterapproval_status' already exists in Notice Module.<br>";

        // Update picklist values for Approval Status
        $fieldInstance->setPicklistValues(array('Accepted', 'Rejected'));
        echo "Picklist values updated to include 'Accepted' and 'Rejected'.<br>";
    }
} else {
    echo "Block 'ADV Notice Board' does not exist.<br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$emm = new VTEntityMethodManager($adb);

$result = $adb->pquery("SELECT function_name FROM com_vtiger_workflowtasks_entitymethod WHERE module_name=? AND method_name=?", array('GuestApproval', 'SendGuestNotification'));

if ($adb->num_rows($result) == 0) {
    $emm->addEntityMethod("GuestApproval", "SendGuestNotification", "modules/GuestApproval/SendGuestNotification.php", "SendGuestNotification");
    echo "Workflow function 'SendGuestNotification' registered successfully in Guest Module.<br>";
} else {
    echo "Workflow function 'SendGuestNotification' already exists in Guest Approval Module.<br>";
}

$emm = null;