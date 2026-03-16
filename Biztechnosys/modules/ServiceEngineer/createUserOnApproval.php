<?php
function createUserOnApproval($entityData) {
	$data = $entityData->{'data'};
	require_once('modules/Users/Users.php');
	global $adb;

	// getting the id of the created record it in the format 12x237
	$recId = $data['id'];
	$idsOfCreated = explode('x', $recId);
	$data['id'] = $idsOfCreated[1];

	$username = preg_replace('/\s+/', '', $data['badge_no']);
	// print_r($data['user_name']);
	$data['confirm_password'] = Vtiger_Functions::fromProtectedText($data['confirm_password']);
	$password = preg_replace('/\s+/', '', $data['confirm_password']);

	$result = $adb->pquery('SELECT 1 FROM `vtiger_users` where user_name = ?', array($username));
	$rowCount = $adb->num_rows($result);
	global $ajaxEditingInSEmod;
	if ($rowCount > 0) {
		unSetAcceptValue($data['id']);
		if ($ajaxEditingInSEmod) {
			$response = new Vtiger_Response();
			$response->setEmitType(Vtiger_Response::$EMIT_JSON);
			$response->setError('Badge Number is Alredy Exits, User Is Not Created');
			$response->emit();
			exit();
		} else {
			$viewer = new Vtiger_Viewer();
			$viewer->assign('MESSAGE', "Badge Number is Alredy Exits");
			$viewer->view('OperationNotPermitted.tpl', 'Vtiger');
			exit();
		}
	}
// 	print_r($data);
	$roleFeldName = getRoleBasedOnValue($data);
	$role = getRoleIdBasedOnRoleName($data['sub_service_manager_role']);
	if (empty($role)) {
		unSetAcceptValue($data['id']);
		if ($ajaxEditingInSEmod) {
			$response = new Vtiger_Response();
			$response->setEmitType(Vtiger_Response::$EMIT_JSON);
			$response->setError('Unable To Find The User Role');
			$response->emit();
			exit();
		} else {
			$viewer = new Vtiger_Viewer();
			$viewer->assign('MESSAGE', "Unable To Find The User Role");
			$viewer->view('OperationNotPermitted.tpl', 'Vtiger');
			exit();
		}
	}
	

	$focus = new Users();
	$focus->column_fields['user_name'] =   $data['badge_no'];
	$focus->column_fields['first_name'] =  '';
	$focus->column_fields['last_name'] =  $data['service_engineer_name'];
	$focus->column_fields['status'] =  'Active';
	$focus->column_fields['is_admin'] =  'off';
	$focus->column_fields['user_password'] =  $password;
	$focus->column_fields['confirm_password'] =  $password;
	$focus->column_fields['email1'] =   $data['email'];
	// $focus->column_fields['address_street'] = $data['bill_street'];
	$focus->column_fields['phone_mobile'] = $data['phone'];
	$focus->column_fields['roleid'] =  $role; //'H37';
	$focus->column_fields['tz'] =  'Asia/Kolkata';
	$focus->column_fields['time_zone'] =  'Asia/Kolkata';
	$focus->column_fields['date_format'] =  'dd/mm/yyyy';
	$focus->column_fields['title'] =  'Asia';
	
	$serviceEngineerId = $data['id'];  // employee ID
	// echo ($serviceEngineerId);

	$focus->save("Users");
	// Get the ID of the created user
	$createdUserId = $focus->id;

	// Output the created user ID
	// echo "The created user ID is: " . $createdUserId;
	copyServiceEngineerImage($serviceEngineerId, $createdUserId);

	  // Send credentials email
	  $query = "SELECT soceity_accountname, soceity_baseurl FROM vtiger_account";
		$result = $adb->pquery($query, []);

		if ($adb->num_rows($result) > 0) {
			$row = $adb->fetch_array($result);
			
			$soceity_accountname = $row['soceity_accountname'];
			$soceity_baseurl = $row['soceity_baseurl'];
		}
    $emailStatus = sendCredentialsEmail($data['email'], $password, $data['service_engineer_name'], $soceity_accountname, $soceity_baseurl);
    if (!$emailStatus) {
        error_log("createUserOnApproval: Failed to send credentials email to {$data['email']}.");
    }

	ignore_user_abort(true);
    ob_clean();
// 	ob_start();
	$response = new Vtiger_Response();
	$response->setResult(array('success' => true, 'message' => 'Successfuly Approved'));
	$response->emit();
	header($_SERVER["SERVER_PROTOCOL"] . " 202 Accepted");
	header("Status: 202 Accepted");
	header("Content-Type: application/json");
	header('Content-Length: ' . ob_get_length());
	ob_end_flush();
	ob_flush();
	flush();

	$dashboardSql = "INSERT INTO `vtiger_dashboard_tabs` 
	(`id`, `tabname`, `isdefault`, `sequence`, `appname`, `modulename`, `userid`) 
	VALUES (NULL, 'My Dashboard', '1', '1', '', '', $focus->id)";
	$result = $adb->pquery($dashboardSql, array());

	$sql = 'SELECT id FROM vtiger_dashboard_tabs where userid = ? and tabname = ?';
	$params = array($focus->id, 'My Dashboard');
	$result = $adb->pquery($sql, $params);
	$noOfUsers = $adb->num_rows($result);
	$dashboardTabId = '';
	if ($noOfUsers > 0) {
		for ($i = 0; $i < $noOfUsers; ++$i) {
			$dashboardTabId = $adb->query_result($result, $i, 'id');
		}
	}
	$dashboardTabIds = array(67);
	foreach ($dashboardTabIds as $value) {
		$sql = 'SELECT id FROM vtiger_module_dashboard_widgets WHERE linkid = ? AND userid = ? AND dashboardtabid=?';
		$params = array($value, $focus->id, $dashboardTabId);
		$result = $adb->pquery($sql, $params);
		$size = '';
		if ($value == 117 || $value == 120 || $value == 121) {
			$size = '{"sizex":"1","sizey":"1"}';
		} else {
			$size = '{"sizex":"2","sizey":"1"}';
		}
		if (!$adb->num_rows($result)) {
			$adb->pquery(
				'INSERT INTO vtiger_module_dashboard_widgets(linkid, userid,'
					. ' dashboardtabid,size) '
					. 'VALUES(?,?,?,?)',
				array($value, $focus->id, $dashboardTabId, $size)
			);
		}
	}

	Settings_SharingAccess_Module_Model::recalculateSharingRules();
}

// function copyServiceEngineerImage($serviceEngineerId, $createdUserId)
// 	{
// 		global $adb;

// 		// First, find the image file attachment for the service engineer
// 		$imageSql = "SELECT vtiger_seattachmentsrel.attachmentsid, vtiger_attachments.name, vtiger_attachments.path FROM vtiger_seattachmentsrel INNER JOIN vtiger_attachments ON vtiger_seattachmentsrel.attachmentsid = vtiger_attachments.attachmentsid WHERE vtiger_seattachmentsrel.crmid = ?";

// 		$imageResult = $adb->pquery($imageSql, array($serviceEngineerId));

// 		// Check if an image exists
// 		if ($adb->num_rows($imageResult) > 0) {
// 			$imageRow = $adb->fetchByAssoc($imageResult);

// 			// Prepare image details
// 			$attachmentId = $imageRow['attachmentsid'];
// 			// print_r($attachmentId);
// 			$fileName = $imageRow['name'];
// 			$filePath = $imageRow['path'];

// 			// Insert into salesmanattachmentsrel for the new user
// 			$insertSql = "INSERT INTO vtiger_salesmanattachmentsrel (smid, attachmentsid) VALUES (?, ?)";
// 			$insertResult = $adb->pquery($insertSql, array($createdUserId, $attachmentId));
// 		}
// 	}

function copyServiceEngineerImage($serviceEngineerId, $createdUserId) {
    global $adb;

    // Find the image file attachment for the service engineer where subject is emp_imagefile
    $imageSql = "SELECT a.attachmentsid, a.name, a.path, a.subject 
                 FROM vtiger_seattachmentsrel ser 
                 INNER JOIN vtiger_attachments a ON ser.attachmentsid = a.attachmentsid 
                 INNER JOIN vtiger_crmentity ce ON a.attachmentsid = ce.crmid 
                 WHERE ser.crmid = ? 
                 AND ce.deleted = 0 
                 AND a.subject = 'emp_imagefile'";

    $imageResult = $adb->pquery($imageSql, array($serviceEngineerId));

    // Check if a profile image exists
    if ($adb->num_rows($imageResult) > 0) {
        $imageRow = $adb->fetchByAssoc($imageResult);
        
        $attachmentId = $imageRow['attachmentsid'];
        $fileName = $imageRow['name'];
        $filePath = $imageRow['path'];

        // Check if user already has a profile image
        $checkExistingSql = "SELECT attachmentsid 
                            FROM vtiger_salesmanattachmentsrel 
                            WHERE smid = ?";
        $existingResult = $adb->pquery($checkExistingSql, array($createdUserId));

        if ($adb->num_rows($existingResult) > 0) {
            // Update existing profile image relation
            $updateSql = "UPDATE vtiger_salesmanattachmentsrel 
                         SET attachmentsid = ? 
                         WHERE smid = ?";
            $updateResult = $adb->pquery($updateSql, array($attachmentId, $createdUserId));
        } else {
            // Insert new profile image relation
            $insertSql = "INSERT INTO vtiger_salesmanattachmentsrel (smid, attachmentsid) 
                         VALUES (?, ?)";
            $insertResult = $adb->pquery($insertSql, array($createdUserId, $attachmentId));
        }

        error_log("Profile image successfully copied for user ID: $createdUserId");
        return true;
    } else {
        error_log("No profile image found with subject 'emp_imagefile' for service engineer ID: $serviceEngineerId");
        return false;
    }
}
// Include the sendCredentialsEmail function
function sendCredentialsEmail($email, $password, $name, $soceity_accountname, $soceity_baseurl) {
    require_once 'modules/Emails/mail.php';
    global $HELPDESK_SUPPORT_EMAIL_ID, $HELPDESK_SUPPORT_NAME;

    if (empty($email) || empty($password) || empty($name)) {
        error_log("sendCredentialsEmail: Missing required parameters (email, password, or name).");
        return false;
    }

    $content = "
        Dear {$name},<br><br>
        Below are your login credentials:<br>
		<strong>Security Code:</strong> {$soceity_accountname}<br>
		<strong>BaseURL:</strong> <a href='{$soceity_baseurl}' target='_blank'>$soceity_baseurl</a><br>
        <strong>Email:</strong> {$email}<br>
        <strong>Password:</strong> {$password}<br><br>
        Please keep these credentials safe and do not share them with anyone.<br><br>
        Regards,<br>
        CRM Support Team.
    ";

    $subject = 'Your Login Credentials';

    $status = send_mail(
        'Users',                // Module name
        $email,                 // Recipient email
        $HELPDESK_SUPPORT_NAME, // Sender name
        $HELPDESK_SUPPORT_EMAIL_ID, // Sender email
        $subject,               // Email subject
        $content                // Email content
    );

    if ($status) {
        error_log("sendCredentialsEmail: Email successfully sent to $email");
        return true;
    } else {
        error_log("sendCredentialsEmail: Failed to send email to $email");
        return false;
    }
}
// function getRoleIdBasedOnRoleName($roleName) {
// 	global $adb;
// 	$sql = "SELECT * FROM `vtiger_role` where rolename = ?";
// 	$result = $adb->pquery($sql, array($roleName));
// 	$dataRow = $adb->fetchByAssoc($result, 0);
// 	if (empty($dataRow['roleid'])) {
// 		return '';
// 	} else {
// 		return $dataRow['roleid'];
// 	}
// }
function unSetAcceptValue($id) {
	$db = PearDatabase::getInstance();
	$query = "UPDATE vtiger_serviceengineer SET rejection_reason=?,approval_status=? WHERE serviceengineerid=?";
	$db->pquery($query, array('', '', $id));
}

function getRoleBasedOnValue($handlerData) {
	$SystemDetectedRole = '';
	$hasSubRoleArr = array(
		'Regional Office', 'Service Centre',
		'Activity Centre', 'District Office', 'Production Division',
		'International Business Division-New Delhi'
	);
	if (in_array($handlerData['office'], $hasSubRoleArr)) {
		$releventRole = '';
		if ($handlerData['office'] == 'District Office') {
			$releventRole =  $handlerData['district_office'];
			$handlerData['regional_office'] = '';
			$handlerData['service_centre'] = '';
			$handlerData['activity_centre'] = '';
			$handlerData['production_division'] = '';
		} else if ($handlerData['office'] == 'Regional Office') {
			$releventRole =  $handlerData['regional_office'];
			$handlerData['district_office'] = '';
			$handlerData['service_centre'] = '';
			$handlerData['activity_centre'] = '';
			$handlerData['production_division'] = '';
		} else if ($handlerData['office'] == 'Production Division') {
			$releventRole =  $handlerData['production_division'];
			$SystemDetectedRole = getProductionDivisionRole($releventRole);
			$handlerData['district_office'] = '';
			$handlerData['regional_office'] = '';
			$handlerData['service_centre'] = '';
			$handlerData['activity_centre'] = '';
		} else if ($handlerData['office'] == 'Service Centre') {
			$releventRole =  $handlerData['service_centre'];
			$handlerData['district_office'] = '';
			$handlerData['regional_office'] = '';
			$handlerData['activity_centre'] = '';
			$handlerData['production_division'] = '';
		} else if ($handlerData['office'] == 'Activity Centre') {
			$handlerData['district_office'] = '';
			$handlerData['regional_office'] = '';
			$handlerData['service_centre'] = '';
			$handlerData['production_division'] = '';
			$releventRole =  $handlerData['activity_centre'];
		} else if ($handlerData['office'] == 'International Business Division-New Delhi') {
			$releventRole = 'International Business Division-New Delhi';
			$handlerData['district_office'] = '';
			$handlerData['regional_office'] = '';
			$handlerData['service_centre'] = '';
			$handlerData['production_division'] = '';
		}
		if ($handlerData['cust_role'] == 'Service Manager') {
			if ($handlerData['sub_service_manager_role'] == 'Service Manager Support') {
				$SystemDetectedRole = $releventRole . ' - Service Manager';
			} else {
				$SystemDetectedRole = $releventRole . ' - ' . $handlerData['sub_service_manager_role'];
			}
			if ($handlerData['office'] == 'International Business Division-New Delhi' && $handlerData['cust_role'] == 'BEML Management') {
				$SystemDetectedRole = $handlerData['cust_role'];
			}
		} else {
			if ($handlerData['office'] != 'Production Division') {
				$SystemDetectedRole = $releventRole . ' - ' . $handlerData['cust_role'];
			}
		}
	} else {
		$SystemDetectedRole = $handlerData['cust_role'];
	}
	return $SystemDetectedRole;
}

function getProductionDivisionRole($releventRole) {
	$role = '';
	switch ($releventRole) {
		case "EM Division":
			$role = 'EM DIVISION, KGF';
			break;
		case "Engine Division":
			$role = 'ENGINE DIVISION';
			break;
		case "Truck Division":
			$role = "TRUCK DIVISION, MYSORE";
			break;
		case "H&P Division":
			$role = "H&P DIVISION";
			break;
		case "Palakkad Division":
			$role = "DEFENCE PRODUCTION, PALAKKAD";
			break;
		default:
			$role = '';
	}
	return $role;
}
