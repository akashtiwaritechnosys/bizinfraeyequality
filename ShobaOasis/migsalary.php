<?php
require_once("modules/com_vtiger_workflow/include.inc");
require_once("modules/com_vtiger_workflow/tasks/VTEntityMethodTask.inc");
require_once("modules/com_vtiger_workflow/VTEntityMethodManager.inc");
require_once("include/database/PearDatabase.php");
$adb = PearDatabase::getInstance();
$emm = new VTEntityMethodManager($adb);
require_once 'vtlib/Vtiger/Module.php';




$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('SalaryPerHour');
$blockInstance = Vtiger_Block::getInstance('Salary Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('payment_type', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'payment_type';
        $fieldInstance->table =  $moduleInstance->basetable;
        $fieldInstance->label = 'Type Of Payment';
        $fieldInstance->column = 'payment_type';
        $fieldInstance->columntype = 'VARCHAR(255)';
        $fieldInstance->uitype = 15;
        $fieldInstance->presence = 2;
        $field->defaultvalue = 'Select an Option';
        $fieldInstance->typeofdata = 'V~O';
        $picklistValues = ['Monthly Wise','Hourly Based'];
        $fieldInstance->setPicklistValues($picklistValues);
        $blockInstance->addField($fieldInstance);
    } else {
        echo "Field is present -- payment_type in SalaryPerHour --- <br>";
    }
} else {
    echo "Block does not exist -- Salary Information in SalaryPerHour -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;



$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('SalaryPerHour');
$blockInstance = Vtiger_Block::getInstance('Salary Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('start_date', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'start_date';
        $fieldInstance->label = 'Start Date';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'start_date';
        $fieldInstance->uitype = '5';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'D~O';
        $fieldInstance->columntype = 'VARCHAR(64)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- start_date in SalaryPerHour Module --- <br>";
    }
} else {
    echo " block does not exits --- Salary Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
 
 
 
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('SalaryPerHour');
$blockInstance = Vtiger_Block::getInstance('Salary Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('end_date', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'end_date';
        $fieldInstance->label = 'End Date';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'end_date';
        $fieldInstance->uitype = 5;
        $fieldInstance->displaytype = 1;
        $fieldInstance->typeofdata = 'D~O';
        $fieldInstance->columntype = 'DATE';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- end_date in SalaryPerHour Module --- <br>";
    }
} else {
    echo " block does not exits --- Salary Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('SalaryPerHour');
$blockInstance = Vtiger_Block::getInstance('Salary Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('no_of_days_work', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'no_of_days_work';
        $fieldInstance->label = 'No of Days Work';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'no_of_days_work';
        $fieldInstance->uitype = '1';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(32)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- no_of_days_work in SalaryPerHour Module --- <br>";
    }
} else {
    echo " block does not exits --- Salary Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;


$moduleInstance = Vtiger_Module::getInstance('SalaryPerHour');
$blockInstance = Vtiger_Block::getInstance('Salary Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('total_hours_work', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'total_hours_work';
        $fieldInstance->label = 'Total Hours Work';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'total_hours_work';
        $fieldInstance->uitype = '1';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(32)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- total_hours_work in SalaryPerHour Module --- <br>";
    }
} else {
    echo " block does not exits --- Salary Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;



$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('SalaryPerHour');
$blockInstance = Vtiger_Block::getInstance('Salary Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('overtime_hours', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'overtime_hours';
        $fieldInstance->label = 'Overtime Hours';
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->column = 'overtime_hours';
        $fieldInstance->uitype = '1';
        $fieldInstance->presence = '0';
        $fieldInstance->typeofdata = 'V~O';
        $fieldInstance->columntype = 'VARCHAR(32)';
        $fieldInstance->defaultvalue = NULL;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "field is already Present --- overtime_hours in SalaryPerHour Module --- <br>";
    }
} else {
    echo " block does not exits --- Salary Information -- <br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;


$moduleInstance = Vtiger_Module::getInstance('SalaryPerHour');
$blockInstance = Vtiger_Block::getInstance('Salary Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('overtime_amount', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'overtime_amount';
        $fieldInstance->column = 'overtime_amount';
        $fieldInstance->uitype = 71;
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Overtime Amount';
        $fieldInstance->readonly = 0;
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'N~O';
        $fieldInstance->columntype = 'decimal(25,8)';
        $fieldInstance->quickcreate = 1;
        $fieldInstance->displaytype = 1;
        $fieldInstance->masseditable = 1;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "Field already present — overtime_amount in SalaryPerHour Module<br>";
    }
} else {
    echo "Block does not exist — Salary Information in SalaryPerHour<br>";
}
$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

// Add salary_per_hour field
$moduleInstance = Vtiger_Module::getInstance('SalaryPerHour');
$blockInstance = Vtiger_Block::getInstance('Salary Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('salary_per_hour', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'salary_per_hour';
        $fieldInstance->column = 'salary_per_hour';
        $fieldInstance->uitype = 71;
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Salary Per Hour';
        $fieldInstance->readonly = 0;
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'N~O';
        $fieldInstance->columntype = 'decimal(25,8)';
        $fieldInstance->quickcreate = 1;
        $fieldInstance->displaytype = 1;
        $fieldInstance->masseditable = 1;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "Field already present — salary_per_hour in SalaryPerHour Module<br>";
    }
} else {
    echo "Block does not exist — Salary Information in SalaryPerHour<br>";
}

$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
// Add salary_monthly field
$moduleInstance = Vtiger_Module::getInstance('SalaryPerHour');
$blockInstance = Vtiger_Block::getInstance('Salary Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('salary_monthly', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'salary_monthly';
        $fieldInstance->column = 'salary_monthly';
        $fieldInstance->uitype = 71;
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Salary Monthly Based';
        $fieldInstance->readonly = 0;
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'N~O';
        $fieldInstance->columntype = 'decimal(25,8)';
        $fieldInstance->quickcreate = 1;
        $fieldInstance->displaytype = 1;
        $fieldInstance->masseditable = 1;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "Field already present — salary_monthly in SalaryPerHour Module<br>";
    }
} else {
    echo "Block does not exist — Salary Information in SalaryPerHour<br>";
}


//Employee


$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;

$moduleInstance = Vtiger_Module::getInstance('SalaryPerHour');
$blockInstance = Vtiger_Block::getInstance('Salary Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('serviceengineerid', $moduleInstance);
    if (!$fieldInstance) {
        $field = new Vtiger_Field();
        $field->name = 'serviceengineerid';
        $field->column = 'serviceengineerid';
        $field->uitype = 10;
        $field->table = $moduleInstance->basetable;
        $field->label = 'Employeer Id';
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
        $relationLabel  = 'SalaryPerHour';
        $invogamoduleInstance->setRelatedList(
              $moduleInstance, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
        );
        // ------------------------invoga
        $tom = "INSERT INTO `vtiger_fieldmodulerel` (`fieldid`, `module`, `relmodule`, `status`, `sequence`) VALUES ('$id', 'SalaryPerHour', 'ServiceEngineer', NULL, NULL)";
        $adb->pquery($tom);
    } else {
        echo "field is present -- serviceengineerid  in SalaryPerHour--- <br>";
    }
} else {
    echo "Block Does not exits --Salary Information  in SalaryPerHour -- <br>";
}


$moduleInstance = null;
$blockInstance = null;
$fieldInstance = null;
$moduleInstance = Vtiger_Module::getInstance('SalaryPerHour');
$blockInstance = Vtiger_Block::getInstance('Salary Information', $moduleInstance);
if ($blockInstance) {
    $fieldInstance = Vtiger_Field::getInstance('salary_amount', $moduleInstance);
    if (!$fieldInstance) {
        $fieldInstance = new Vtiger_Field();
        $fieldInstance->name = 'salary_amount';
        $fieldInstance->column = 'salary_amount';
        $fieldInstance->uitype = 71;
        $fieldInstance->table = $moduleInstance->basetable;
        $fieldInstance->label = 'Salary';
        $fieldInstance->readonly = 0;
        $fieldInstance->presence = 2;
        $fieldInstance->typeofdata = 'N~O';
        $fieldInstance->columntype = 'decimal(25,8)';
        $fieldInstance->quickcreate = 1;
        $fieldInstance->displaytype = 1;
        $fieldInstance->masseditable = 1;
        $blockInstance->addField($fieldInstance);
    } else {
        echo "Field already present — salary_amount in SalaryPerHour Module<br>";
    }
} else {
    echo "Block does not exist — Salary Information in SalaryPerHour<br>";
}

