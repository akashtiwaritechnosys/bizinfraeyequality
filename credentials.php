<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

function verifyAccessToken() {
    $headers = getallheaders();
    $providedToken = isset($headers['Authorization']) ? str_replace('Bearer ', '', $headers['Authorization']) : null;
    
    if (!$providedToken) {
        http_response_code(401);
        die(json_encode(['error' => 'No access token provided']));
    }
    
    $tokenFile = __DIR__ . '/token.key';
    if (!file_exists($tokenFile)) {
        http_response_code(403);
        die(json_encode(['error' => 'Token file not found']));
    }
    
    $validToken = file_get_contents($tokenFile);
    
    if ($providedToken !== trim($validToken)) {
        http_response_code(403);
        die(json_encode(['error' => 'Invalid access token']));
    }
    
    return true;
}

try {
    verifyAccessToken();

    // Connect to main database
    $mainDb = new mysqli("localhost", "root", "Belcome@123", "bizinfra_db");

    if ($mainDb->connect_error) {
        throw new Exception("Connection failed: " . $mainDb->connect_error);
    }

    // Get latest society details AND existing super admin credentials
    $sql = "SELECT a.email1 AS email, a.accountid, a.phone, a.accountname, 
            a.soceity_accountname, a.aadhaar_no, a.soceity_person,
            se.badge_no, se.user_password, se.serviceengineerid
            FROM vtiger_account a
            JOIN vtiger_serviceengineer se ON se.service_engineer_name = a.soceity_person
            WHERE a.accountid = (SELECT MAX(accountid) FROM vtiger_account)";
            
    $result = $mainDb->query($sql);

    if (!$result || $result->num_rows === 0) {
        throw new Exception("No society or credentials found");
    }

    $society = $result->fetch_assoc();
    
    print_r($soceity);
    // Debug log
    error_log("Society details: " . json_encode($society));

    // Connect to society database
    $societyDb = new mysqli("localhost", "root", "Belcome@123", $society['soceity_accountname']);

    if ($societyDb->connect_error) {
        throw new Exception("Society DB Connection failed: " . $societyDb->connect_error);
    }

    // Insert service engineer with existing credentials
    $stmt = $societyDb->prepare("INSERT INTO vtiger_serviceengineer 
        (service_engineer_name, aadhar_no, phone, email, approval_status, 
        sub_service_manager_role, badge_no, user_password, confirm_password) 
        VALUES (?, ?, ?, ?, 'Accepted', 'Super Admin', ?, ?, ?)");
    
    if ($stmt === false) {
        throw new Exception("Prepare failed: " . $societyDb->error);
    }
                
    $stmt->bind_param('sssssss', 
        $society['soceity_person'],
        $society['aadhaar_no'],
        $society['phone'], 
        $society['email'],
        $society['badge_no'],
        $society['user_password'],
        $society['user_password']
    );
    
    if (!$stmt->execute()) {
        throw new Exception("Error creating ServiceEngineer: " . $stmt->error);
    }
    
    $serviceEngineerId = $societyDb->insert_id;

    // Generate access key
    $accessKey = md5(time() . $society['badge_no']);
    
    // Insert into vtiger_users with existing credentials
    $hashedPassword = password_hash($society['user_password'], PASSWORD_BCRYPT);
    
    $insertUserSQL = "INSERT INTO vtiger_users (
        user_name, user_password, first_name, last_name, is_admin, 
        status, email1, phone_mobile, currency_id, date_entered,
        internal_mailer, crypt_type, deleted, accesskey
    ) VALUES (
        ?, ?, ?, '', 'on', 'Active', ?, ?, 1, 
        CURRENT_TIMESTAMP, '1', 'PHASH', 0, ?
    )";

    $stmt = $societyDb->prepare($insertUserSQL);
    
    if ($stmt === false) {
        throw new Exception("Prepare failed for users insert: " . $societyDb->error);
    }

    $stmt->bind_param('ssssss', 
        $society['badge_no'],
        $hashedPassword,
        $society['soceity_person'],
        $society['email'],
        $society['phone'],
        $accessKey
    );

    if (!$stmt->execute()) {
        throw new Exception("Error creating user: " . $stmt->error);
    }

    $userId = $societyDb->insert_id;

    // Insert into vtiger_crmentity
    $stmt = $societyDb->prepare("INSERT INTO vtiger_crmentity 
        (crmid, smcreatorid, smownerid, modifiedby, setype, createdtime, 
        modifiedtime, presence, deleted, smgroupid, source, label) 
        VALUES (?, ?, ?, ?, 'ServiceEngineer', NOW(), NOW(), '0', '0', '1', 'CRM', 'Super Admin')");
    
    if ($stmt === false) {
        throw new Exception("Prepare failed for crmentity insert: " . $societyDb->error);
    }
    
    $stmt->bind_param('iiii', $serviceEngineerId, $userId, $userId, $userId);
    if (!$stmt->execute()) {
        throw new Exception("Error creating CRM entity: " . $stmt->error);
    }
    
    // Assign Super Admin role
    $superAdminRoleId = 'H353';
    $stmt = $societyDb->prepare("INSERT INTO vtiger_user2role (userid, roleid) VALUES (?, ?)");
    
    if ($stmt === false) {
        throw new Exception("Prepare failed for user2role insert: " . $societyDb->error);
    }
    
    $stmt->bind_param('is', $userId, $superAdminRoleId);
    if (!$stmt->execute()) {
        throw new Exception("Error assigning admin role: " . $stmt->error);
    }

    echo json_encode([
        'status' => 'success',
        'credentials' => [
            'username' => $society['soceity_person'],
            'badge_no' => $society['badge_no'],
            'password' => $society['user_password'],
            'email' => $society['email'],
            'phone' => $society['phone'],
            'accesskey' => $accessKey
        ]
    ]);

} catch (Exception $e) {
    error_log("Error in credentials.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
} finally {
    if (isset($mainDb)) $mainDb->close();
    if (isset($societyDb)) $societyDb->close();
}