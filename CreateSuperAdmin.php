<?php

// include_once 'security.php';
include_once 'config.php';
include_once 'include/Webservices/Relation.php';

include_once 'vtlib/Vtiger/Module.php';
include_once 'includes/main/WebUI.php';


// // Security validation 
// $securityValidator = new SecurityValidator();
// $securityValidator->validateRequest();

$user = Users::getActiveAdminUser();
global $current_user;
$current_user = $user;

createServiceEngineerRecord();
createUserRecord();
createAccountRecord();

function createUserRecord() {
    $userModel = Vtiger_Record_Model::getCleanInstance('Users');
    $userModel->set('mode', 'create');
    $userModel->set('user_name', $_REQUEST['badge_no']);
    $userModel->set('first_name', $_REQUEST['person_name']);
    $userModel->set('last_name', 'Admin');  // Setting a default last name
    $userModel->set('phone_mobile', $_REQUEST['phone']);
    $userModel->set('email1', $_REQUEST['email']);
    $userModel->set('user_password', $_REQUEST['password']);
    $userModel->set('confirm_password', $_REQUEST['password']);
    $userModel->set('roleid', 'H2');  // Super Admin role ID
    $userModel->set('is_admin', 'on');
    $userModel->set('status', 'Active');
    $userModel->set('email2', '');
    $userModel->set('currency_id', '1');
    $userModel->set('defaultlandingpage', 'Home');
    $userModel->set('language', 'en_us');
    $userModel->set('time_zone', 'Asia/Kolkata');
    $userModel->set('reminder_interval', '1 Minute');
    $userModel->set('date_format', 'dd/mm/yyyy');
    $userModel->set('hour_format', '24');
    $userModel->set('start_hour', '09:00');
    $userModel->set('end_hour', '18:00');
    $userModel->set('callduration', '5');
    $userModel->set('othereventduration', '5');
    $userModel->set('activity_view', 'Today');
    $userModel->set('lead_view', 'Today');
    $userModel->set('imagename', '');

    return $userModel->save();
}

function createServiceEngineerRecord() {
    $seModel = Vtiger_Record_Model::getCleanInstance('ServiceEngineer');
    
        $seModel->set('mode', 'create');
        $seModel->set('service_engineer_name', $_REQUEST['person_name']);
        $seModel->set('phone', $_REQUEST['phone']);
        $seModel->set('email', $_REQUEST['email']);
        $seModel->set('user_password', $_REQUEST['password']);
        $seModel->set('confirm_password', $_REQUEST['password']);
        $seModel->set('aadhar_no', $_REQUEST['aadhar_no']);
        $seModel->set('emp_society', $_REQUEST['soceity_name']);
        $seModel->set('emp_block ', ' Common Area');
        $seModel->set('approval_status', 'Accepted');
        $seModel->set('sub_service_manager_role', 'Super Admin');
        $seModel->set('badge_no', $_REQUEST['badge_no']);
        $seModel->set('assigned_user_id', 1);
        $seModel->set('source', 'CRM');
        $seModel->set('status', 'Active');

    return $seModel->save();
}

function createAccountRecord() {
    $accountModel = Vtiger_Record_Model::getCleanInstance('Accounts');

    $accountModel->set('mode', 'create');
    $accountModel->set('accountname', $_REQUEST['accountname']);
    $accountModel->set('phone', $_REQUEST['phone']);
    $accountModel->set('email1', $_REQUEST['email']);
    $accountModel->set('isconvertedfromlead', '1');
    $accountModel->set('address', $_REQUEST['address']);
    $accountModel->set('soceity_person', $_REQUEST['person_name']);
    $accountModel->set('aadhaar_no',  $_REQUEST['aadhar_no']);
    $accountModel->set('soc_pincode', $_REQUEST['pincode']);
    $accountModel->set('soc_city', $_REQUEST['city']);
    $accountModel->set('soc_district', $_REQUEST['district']);
    $accountModel->set('soc_state', $_REQUEST['state']);
    $accountModel->set('soceity_accountname', $_REQUEST['soceity_name']);
    // $accountModel->set('soceity_baseurl', $_REQUEST['baseurl']);
    // $accountModel->set('soceity_password', $_REQUEST['password']);
    $accountModel->set('assigned_user_id', 1);
    $accountModel->set('source', 'CRM');
    
    return $accountModel->save();
}
// Return success response
echo json_encode([
    'status' => 'success',
    'message' => 'User and Service Engineer created successfully'
]);
