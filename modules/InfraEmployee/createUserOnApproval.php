<?php

	function createUserOnApproval($entityData) {
		$data = $entityData->{'data'};
		require_once('modules/Users/Users.php');
		global $adb;
	
		// Getting the id of the created record in the format 12x237
		$recId = $data['id'];
		$idsOfCreated = explode('x', $recId);
		$data['id'] = $idsOfCreated[1];
	
		
		$username = preg_replace('/\s+/', '', $data['badge_no']);
		// Prepare username and password
		$name = preg_replace('/\s+/', '', $data['infraemp_name']);
		
		$data['infraemp_password'] = Vtiger_Functions::fromProtectedText($data['infraemp_password']);
	    $password = preg_replace('/\s+/', '', $data['infraemp_password']);
	
		// Check if username already exists
		$result = $adb->pquery('SELECT 1 FROM `vtiger_users` where user_name = ?', array($username));
		if ($adb->num_rows($result) > 0) {
			return jsonResponse(false, 'Username already exists. User not created.');
		}
	
		// Get role ID based on the provided role name
		$role = getRoleIdBasedOnRoleName($data['infraemp_role']);
		if (empty($role)) {
			return jsonResponse(false, 'Unable to find the user role.');
		}
	
		// Create new user
		$focus = new Users();
		$focus->column_fields['user_name'] = $username;
		$focus->column_fields['first_name'] = '';
		$focus->column_fields['last_name'] = $name;
		$focus->column_fields['status'] = 'Active';
		$focus->column_fields['is_admin'] = 'off';
		$focus->column_fields['user_password'] = $password;
		$focus->column_fields['confirm_password'] = $password;
		$focus->column_fields['email1'] = $data['infraemp_email'];
		$focus->column_fields['phone_mobile'] = $data['infraemp_mobile'];
		$focus->column_fields['roleid'] = $role; 
		$focus->column_fields['tz'] = 'Asia/Kolkata';
		$focus->column_fields['time_zone'] = 'Asia/Kolkata';
		$focus->column_fields['date_format'] = 'dd/mm/yyyy';
		$focus->column_fields['title'] = 'Asia';
	
		// Save the user
		$focus->save("Users");
		
	    sendCredentialsEmail($data['infraemp_email'], $password, $name);
		// Send success response
		return jsonResponse(true, 'User successfully created.');
	}
	
function sendCredentialsEmail($email, $password, $name) {
    require_once 'modules/Emails/mail.php';
    global $HELPDESK_SUPPORT_EMAIL_ID, $HELPDESK_SUPPORT_NAME;

    // Validate input parameters
    if (empty($email) || empty($password) || empty($name)) {
        error_log("sendCredentialsEmail: Missing required parameters (email, password, or name).");
        return false;
    }

    // Prepare email content
    $content = "
        Dear {$name},<br><br>
        Below are your login credentials:<br>
        <strong>Email:</strong> {$email}<br>
        <strong>Password:</strong> {$password}<br><br>
        Please keep these credentials safe and do not share them with anyone.<br><br>
        Regards,<br>
        CRM Support Team.
    ";

    $subject = 'Your Login Credentials';

    // Send the email
    $status = send_mail(
        'Users',                // Module name
        $email,                 // Recipient email
        $HELPDESK_SUPPORT_NAME, // Sender name
        $HELPDESK_SUPPORT_EMAIL_ID, // Sender email
        $subject,               // Email subject
        $content                // Email content
    );

    // Log the status
    if ($status) {
        error_log("sendCredentialsEmail: Email successfully sent to $email");
        return true;
    } else {
        error_log("sendCredentialsEmail: Failed to send email to $email");
        return false;
    }
}

	function jsonResponse($success, $message) {
		header('Content-Type: application/json');
		echo json_encode(['success' => $success, 'message' => $message]);
		exit();
	}
	