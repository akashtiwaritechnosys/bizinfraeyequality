<?php

include_once 'vtlib/Vtiger/Module.php';
include_once 'vtlib/Vtiger/Package.php';
include_once 'includes/main/WebUI.php';

include_once 'include/Webservices/Utils.php';

$Vtiger_Utils_Log = true;

$MODULENAME = 'Amenities'; // Corrected the spelling of "Amenetites" to "Amenities"

$moduleInstance = new Vtiger_Module();
$moduleInstance->name = $MODULENAME;
$moduleInstance->label = 'Amenities';
$moduleInstance->parent = "Sales"; // Parent module names should match existing categories in Vtiger
$moduleInstance->save();

// Schema Setup
$moduleInstance->initTables();

// Webservice Setup
$moduleInstance->initWebservice();

// Field Setup
$block1 = new Vtiger_Block();
$block1->label = 'Amenities Information';
$moduleInstance->addBlock($block1);

// Add fields to the module
$field0 = new Vtiger_Field();
$field0->name = 'amenities_title'; // Updated field name to match corrected module name
$field0->table = $moduleInstance->basetable;
$field0->label = 'Amenities Title';
$field0->column = $field0->name;
$field0->columntype = 'VARCHAR(255)';
$field0->uitype = 1;
$field0->displaytype = 1;
$field0->presence = 0;
$field0->typeofdata = 'V~M';
$block1->addField($field0);
$moduleInstance->setEntityIdentifier($field0);

$field2 = new Vtiger_Field();
$field2->name = 'amenities_desc'; // Corrected field name
$field2->table = $moduleInstance->basetable;
$field2->label = 'Description';
$field2->column = $field2->name;
$field2->columntype = 'TEXT'; // Changed to TEXT for better handling of long descriptions
$field2->uitype = 19; // Updated UI type for long text fields
$field2->displaytype = 1;
$field2->presence = 2;
$field2->typeofdata = 'V~O';
$block1->addField($field2);

$field3 = new Vtiger_Field();
$field3->name = 'amenetites_available_days';
$field3->table = $moduleInstance->basetable;
$field3->label = 'Amenities Available Days';
$field3->column = $field3->name;
$field3->columntype = 'VARCHAR(255)';
$field3->uitype = 33;
$field3->displaytype = 1;
$field3->presence = 2;
$field3->typeofdata = 'V~O';
$field3->setPicklistValues(['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday', 'All Days']); // Corrected spelling of "Opem"
$block1->addField($field3);

$field7 = new Vtiger_Field();
$field7->name = 'amenities_guideline'; // Corrected spelling in the field name
$field7->table = $moduleInstance->basetable;
$field7->label = 'Guideline';
$field7->column = $field7->name;
$field7->columntype = 'TEXT'; // Changed to TEXT for guidelines
$field7->uitype = 19; // Updated UI type for long text fields
$field7->displaytype = 1;
$field7->presence = 2;
$field7->typeofdata = 'V~O';
$block1->addField($field7);


$field9 = new Vtiger_Field();
$field9->name = 'amenities_booking';
$field9->label = 'Booking Amount';
$field9->table = $moduleInstance->basetable; 
$field9->column = $field9->name;
$field9->uitype = 7;
$field9->displaytype = 1;
$field9->presence = 2;
$field9->typeofdata = 'NN~O';
$block1->addField($field9);

//Jagrit Singh Code Start

$field4 = new Vtiger_Field();
$field4->name = 'amenetites_booking_status';
$field4->table = $moduleInstance->basetable;
$field4->label = 'Booking Status';
$field4->column = $field4->name;
$field4->columntype = 'VARCHAR(255)';
$field4->uitype = 15;
$field4->displaytype = 1;
$field4->presence = 2;
$field4->typeofdata = 'V~O';
$field4->setPicklistValues(['Approval Pending', 'Booking Confirmed', 'Booking Cancelled']); // Corrected spelling of "Opem"
$block1->addField($field4);

$field11 = new Vtiger_Field();
$field11->name = 'amenities_startingtime'; 
$field11->table = $moduleInstance->basetable;
$field11->label = 'Availability of Amenities Start Time';
$field11->column = $field11->name;
$field11->columntype = 'TIME'; 
$field11->uitype = 14; 
$field11->displaytype = 1;
$field11->presence = 2;
$field11->typeofdata = 'T~O'; 
$block1->addField($field11);

$field12 = new Vtiger_Field();
$field12->name = 'amenities_endingtime'; // Fixed typo
$field12->table = $moduleInstance->basetable;
$field12->label = 'Availability of Amenities End Time';
$field12->column = $field12->name;
$field12->columntype = 'TIME'; // Use TIME for time-based fields
$field12->uitype = 14; // UI Type 14 is for Time fields
$field12->displaytype = 1;
$field12->presence = 2;
$field12->typeofdata = 'T~O'; 
$block1->addField($field12);


//Jagriti Singh Code End

$field5 = new Vtiger_Field();
$field5->name = 'amenetites_status';
$field5->table = $moduleInstance->basetable;
$field5->label = 'Amenities Available Status';
$field5->column = $field5->name;
$field5->columntype = 'VARCHAR(255)';
$field5->uitype = 15;
$field5->displaytype = 1;
$field5->presence = 2;
$field5->typeofdata = 'V~M';
$field5->setPicklistValues(['Open', 'Closed']); // Corrected spelling of "Opem"
$block1->addField($field5);

$field6 = new Vtiger_Field();
$field6->name = 'amenities_no';
$field6->table = $moduleInstance->basetable;
$field6->label = 'Amenities No';
$field6->column = $field6->name;
$field6->columntype = 'VARCHAR(255)';
$field6->uitype = 4;
$field6->typeofdata = 'V~O';
$block1->addField($field6);

$field = new Vtiger_Field();
$field->name = 'assigned_user_id';
$field->label = 'Assigned To';
$field->table = 'vtiger_crmentity';
$field->column = 'smownerid';
$field->uitype = 53;
$field->typeofdata = 'V~M';
$block1->addField($field);

$field = new Vtiger_Field();
$field->name = 'createdtime';
$field->label = 'Created Time';
$field->table = 'vtiger_crmentity';
$field->column = 'createdtime';
$field->displaytype = 2;
$field->uitype = 70;
$field->typeofdata = 'D~O';
$block1->addField($field);

$field = new Vtiger_Field();
$field->name = 'modifiedtime';
$field->label = 'Modified Time';
$field->table = 'vtiger_crmentity';
$field->column = 'modifiedtime';
$field->displaytype = 2;
$field->uitype = 70;
$field->typeofdata = 'D~O';
$block1->addField($field);

// Filter Setup
$filter1 = new Vtiger_Filter();
$filter1->name = 'All';
$filter1->isdefault = true;
$moduleInstance->addFilter($filter1);

// Sharing Access Setup
$moduleInstance->setDefaultSharing('Public');

// Add module to app menu
Settings_MenuEditor_Module_Model::addModuleToApp($moduleInstance->name, $moduleInstance->parent);

echo $moduleInstance->name . " is Created";

?>
