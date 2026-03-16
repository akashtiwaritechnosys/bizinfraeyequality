<?php

include_once 'config.php';
include_once 'include/Webservices/Relation.php';
include_once 'vtlib/Vtiger/Module.php';
include_once 'includes/main/WebUI.php';
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

class Mobile_WS_CreateSuperAdmin extends Mobile_WS_Controller {
    
    private $originalDb;
    
    function requireLogin() {
        return false;  // No login required
    }
    
    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        
        try {
            global $adb;
            
            // Get the latest account details from main DB
            $query = "SELECT a.email1 AS email, a.accountid, a.phone, a.accountname, 
                    a.soceity_accountname, a.aadhaar_no, a.soceity_person,
                    se.badge_no, se.user_password, se.serviceengineerid
                    FROM vtiger_account a
                    JOIN vtiger_serviceengineer se ON se.service_engineer_name = a.soceity_person
                    ORDER BY vtiger_account.accountid DESC LIMIT 1";
            
            $result = $adb->pquery($query, array());

            if ($adb->num_rows($result) > 0) {
                $row = $adb->fetch_array($result);
                // $accountId = $row['accountid'];
                $societyName = $row['soceity_accountname'];
                $personName = $row['soceity_person'];
                $email = $row['email1'];
                $phone = $row['phone'];
                $password = $row['user_password'];
                $badgeNo = $row['badge_no'];
                
                // Create records only in cloned database
                $cloneSuccess = $this->createClonedRecords(
                    $badgeNo,
                    $password,
                    $societyName,
                    $personName,
                    $email,
                    $phone
                );
                
                if ($cloneSuccess) {
                    $response->setResult(array(
                        'success' => true,
                        'username' => $badgeNo,
                        'password' => $password,
                        'email' => $email,
                        'society_name' => $societyName,
                        'person_name' => $personName,
                        'phone' => $phone
                    ));
                } else {
                    throw new Exception('Failed to create records in cloned database');
                }
            } else {
                throw new Exception('No account records found');
            }
            
        } catch (Exception $e) {
            error_log("CreateSuperAdmin Error: " . $e->getMessage());
            $response->setError($e->getCode() ?: 500, $e->getMessage());
        }
        
        return $response;
    }
    
    public function createClonedRecords($badgeNo, $password, $societyName, $personName, $email, $phone) {
        try {
            // Generate cloned database name safely
            $clonedDbName = preg_replace('/[^a-zA-Z0-9_]/', '_', $societyName);
            
            // Switch to cloned database
            $this->switchDatabase($clonedDbName);

            global $adb;
            $result = $adb->pquery("SHOW DATABASES LIKE ?", array($clonedDbName));

            if ($adb->num_rows($result) === 0) {
                throw new Exception("Cloned database $clonedDbName does not exist");
            }

            // Create ServiceEngineer record
            $seModel = Vtiger_Record_Model::getCleanInstance('ServiceEngineer');
            $seModel->set('mode', 'create');
            $seModel->set('service_engineer_name', $personName);
            $seModel->set('phone', $phone);
            $seModel->set('email', $email);
            $seModel->set('user_password', $password);
            $seModel->set('confirm_password', $password);
            $seModel->set('approval_status', 'Accepted');
            $seModel->set('sub_service_manager_role', 'Super Admin');
            $seModel->set('badge_no', $badgeNo);
            $seModel->save();

            // Get saved ServiceEngineer record ID
            $seId = $seModel->getId();
            if (!$seId) {
                throw new Exception("Failed to create ServiceEngineer record.");
            }

            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            // Create Users record
            $userModel = Vtiger_Record_Model::getCleanInstance('Users');
            $userModel->set('mode', 'create');
            $userModel->set('user_name', $badgeNo);
            $userModel->set('first_name', $personName);
            $userModel->set('last_name', '');
            $userModel->set('phone_mobile', $phone);
            $userModel->set('email1', $email);
            $userModel->set('user_password', $hashedPassword);
            $userModel->set('roleid', 'H353');  
            $userModel->set('is_admin', '1');
            $userModel->set('status', 'Active');
            $userModel->set('cryptmode', 'PHASH');
            $userModel->save();

            return true;
            
        } catch (Exception $e) {
            error_log('Error creating records in cloned database: ' . $e->getMessage());
            return false;
        } finally {
            // Restore original database
            $this->restoreOriginalDatabase();
        }
    }
    
    private function switchDatabase($newDbName) {
        global $adb, $dbconfig;
        try {
            // Store original database name
            $this->originalDb = $dbconfig['db_name'];
            
            // Create new connection with the cloned database
            $newAdb = new PearDatabase();
            $newAdb->connect($dbconfig['db_host'], $dbconfig['db_username'], 
                           $dbconfig['db_password'], $newDbName);
            
            // Replace the global connection with new one
            $GLOBALS['adb'] = $newAdb;
            $dbconfig['db_name'] = $newDbName;
            
            // Verify connection
            $result = $newAdb->pquery("SELECT 1", array());
            if (!$result) {
                throw new Exception("Failed to connect to database $newDbName");
            }
        } catch (Exception $e) {
            error_log("Database switch error: " . $e->getMessage());
            throw $e;
        }
    }
    
    private function restoreOriginalDatabase() {
        global $adb, $dbconfig;
        try {
            if (isset($this->originalDb)) {
                // Create new connection with original database
                $originalAdb = new PearDatabase();
                $originalAdb->connect($dbconfig['db_host'], $dbconfig['db_username'], 
                                    $dbconfig['db_password'], $this->originalDb);
                
                // Replace the global connection
                $GLOBALS['adb'] = $originalAdb;
                $dbconfig['db_name'] = $this->originalDb;
            }
        } catch (Exception $e) {
            error_log("Database restore error: " . $e->getMessage());
            throw $e;
        }
    }
}
