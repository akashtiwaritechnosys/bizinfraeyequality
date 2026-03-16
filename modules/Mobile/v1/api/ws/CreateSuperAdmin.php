<?php
include_once 'config.php';
include_once 'vtlib/Vtiger/Module.php';
include_once 'includes/main/WebUI.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
class Mobile_WS_CreateSuperAdmin extends Mobile_WS_Controller {
    
    private $targetDb = null;
    
    public function requireLogin() {
        return false;
    }

    public function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        global $current_user, $adb;

        try {
            $current_user = Users::getActiveAdminUser();
            $accountDetails = $this->fetchLatestAccountDetails();
            if (empty($accountDetails)) {
                throw new Exception('Failed to fetch account details');
            }
            $this->validateAccountDetails($accountDetails);

            // Switch to target database
            $dbConfig = $this->getDatabaseConfig($accountDetails['society_name']);
            $this->switchDatabase($dbConfig);

            // Create records using Vtiger models
            $records = $this->createAllRecords($accountDetails);

            $response->setResult([
                'success' => true,
                'username' => $accountDetails['badge_no'],
                'email' => $accountDetails['email'],
                'society_name' => $accountDetails['society_name'],
                'person_name' => $accountDetails['person_name'],
                'created_records' => $records
            ]);

        } catch (Exception $e) {
            error_log("CreateSuperAdmin Error: " . $e->getMessage() . "\n" . $e->getTraceAsString());
            $response->setError(500, $e->getMessage());
        }

        return $response;
    }

    private function validateAccountDetails($details) {
        $requiredFields = ['society_name', 'person_name', 'email', 'phone', 'password', 'badge_no'];
        foreach ($requiredFields as $field) {
            if (empty($details[$field])) {
                throw new Exception("Required field missing: $field");
            }
        }
    }

    private function fetchLatestAccountDetails() {
        global $adb;

        $query = "SELECT 
            a.email1 AS email, 
            a.accountid, 
            a.phone, 
            a.accountname,  
            a.soceity_accountname, 
            a.soceity_person, 
            se.badge_no, 
            se.user_password, 
            se.serviceengineerid 
        FROM vtiger_account a 
        JOIN vtiger_serviceengineer se ON se.service_engineer_name = a.soceity_person 
        WHERE a.accountid = (SELECT MAX(accountid) FROM vtiger_account)";

        $result = $adb->pquery($query, array());

        if (!$result || $adb->num_rows($result) === 0) {
            throw new Exception('No account records found');
        }

        $row = $adb->fetch_array($result);
        return [
            'society_name' => $row['soceity_accountname'],
            'person_name' => $row['soceity_person'],
            'email' => $row['email'],
            'phone' => $row['phone'],
            'password' => $row['user_password'],
            'badge_no' => $row['badge_no']
        ];
    }

    private function getDatabaseConfig($societyName) {
        if (empty($societyName)) {
            throw new Exception("Society name is empty");
        }
        
        return [
            'host' => 'localhost',
            'user' => 'root',
            'password' => 'Belcome@123',
            'db_name' => $societyName
        ];
    }

    private function switchDatabase($dbConfig) {
        global $adb;
        
        // Store the original database name
        $originalDb = $adb->database;
        
        // Switch to new database
        $result = $adb->pquery("USE " . $dbConfig['db_name'], array());
        if (!$result) {
            throw new Exception("Failed to switch to target database: " . $dbConfig['db_name']);
        }
        
        // Update the database name in the global connection
        $adb->database = $dbConfig['db_name'];
        
        return true;
    }

    private function createAllRecords($accountDetails) {
        try {
            // Create User Record first
            $userId = $this->createUserRecord($accountDetails);
            if (!$userId) {
                throw new Exception('Failed to create User record');
            }

            // Create Service Engineer Record
            $seId = $this->createServiceEngineerRecord($accountDetails, $userId);
            if (!$seId) {
                throw new Exception('Failed to create Service Engineer record');
            }

            return [
                'user_id' => $userId,
                'service_engineer_id' => $seId
            ];

        } catch (Exception $e) {
            throw new Exception('Failed to create records: ' . $e->getMessage());
        }
    }

    private function createUserRecord($details) {
        $userModel = Vtiger_Record_Model::getCleanInstance('Users');
        
        $userModel->set('mode', 'create');
        $userModel->set('user_name', $details['badge_no']);
        $userModel->set('first_name', $details['person_name']);
        $userModel->set('last_name', 'Admin');  // Setting a default last name
        $userModel->set('phone_mobile', $details['phone']);
        $userModel->set('email1', $details['email']);
        $userModel->set('user_password', $details['password']);
        $userModel->set('confirm_password', $details['password']);
        $userModel->set('roleid', 'H353');  // Super Admin role ID
        $userModel->set('is_admin', 'on');
        $userModel->set('status', 'Active');
        $userModel->set('email2', '');
        $userModel->set('currency_id', '1');
        $userModel->set('defaultlandingpage', 'Home');
        $userModel->set('language', 'en_us');
        $userModel->set('time_zone', 'UTC');
        $userModel->set('reminder_interval', '1 Minute');
        $userModel->set('date_format', 'yyyy-mm-dd');
        $userModel->set('hour_format', '24');
        $userModel->set('start_hour', '09:00');
        $userModel->set('end_hour', '18:00');
        $userModel->set('callduration', '5');
        $userModel->set('othereventduration', '5');
        $userModel->set('activity_view', 'Today');
        $userModel->set('lead_view', 'Today');
        $userModel->set('imagename', '');
        
        return $userModel->save()->getId();
    }

    private function createServiceEngineerRecord($details, $userId) {
        $seModel = Vtiger_Record_Model::getCleanInstance('ServiceEngineer');
        
        $seModel->set('mode', 'create');
        $seModel->set('service_engineer_name', $details['person_name']);
        $seModel->set('phone', $details['phone']);
        $seModel->set('email', $details['email']);
        $seModel->set('user_password', $details['password']);
        $seModel->set('confirm_password', $details['password']);
        $seModel->set('approval_status', 'Accepted');
        $seModel->set('sub_service_manager_role', 'Super Admin');
        $seModel->set('badge_no', $details['badge_no']);
        $seModel->set('assigned_user_id', $userId);
        
        // Add any additional required fields for ServiceEngineer
        $seModel->set('source', 'CRM');
        $seModel->set('status', 'Active');
        
        return $seModel->save()->getId();
    }
}
?>