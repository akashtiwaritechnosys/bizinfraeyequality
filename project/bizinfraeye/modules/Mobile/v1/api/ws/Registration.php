<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include_once 'modules/ServiceEngineer/SendEmpNotification.php';

// class Mobile_WS_UserRegistration extends Mobile_WS_Controller {
//     function process(Mobile_API_Request $request) {
//         $response = new Mobile_API_Response();

//         global $adb;

//         $badgeNo = $_POST['badge_no'] ?? '';
//         $userName = $_POST['service_engineer_name'] ?? '';
//         $aadharNo = $_POST['aadhar_no'] ?? '';
//         $mobileNo = $_POST['phone'] ?? '';
//         $emailId = $_POST['email'] ?? '';
//         $setpassword = $_POST['user_password'] ?? '';
//         $confirmpassword = $_POST['confirm_password'] ?? '';
//         $role = $_POST['sub_service_manager_role'] ?? '';
//         $society = $_POST['emp_society'] ?? '';
//         $block = $_POST['emp_block'] ?? '';
//         $start = $_POST['emp_starttime'] ?? '';
//         $end = $_POST['emp_endtime'] ?? '';
//         $weak = $_POST['emp_weakoff'] ?? '';

//         if ($setpassword !== $confirmpassword) {
//             $response->setError(400, 'Password mismatch.');
//             return $response;
//         }

//         $query = "SELECT serviceengineerid FROM vtiger_serviceengineer WHERE phone = ?";
//         $params = array($mobileNo);
//         $result = $adb->pquery($query, $params);

//         if ($adb->num_rows($result) > 0) {
//             $response->setError(400, 'Mobile number already registered');
//             return $response;
//         }

//         // Only check for email duplicates if an email is provided
//         if (!empty($emailId)) {
//             $query = "SELECT serviceengineerid FROM vtiger_serviceengineer WHERE email = ?";
//             $params = array($emailId);
//             $result = $adb->pquery($query, $params);

//             if ($adb->num_rows($result) > 0) {
//                 $response->setError(400, 'Email already registered');
//                 return $response;
//             }
//         }

//         $recordModel = Vtiger_Record_Model::getCleanInstance('ServiceEngineer');

//         $recordModel->set('badge_no', $badgeNo);
//         $recordModel->set('service_engineer_name', $userName);
//         $recordModel->set('user_password', $setpassword);
//         $recordModel->set('confirm_password', $confirmpassword);
//         $recordModel->set('phone', $mobileNo);
//         $recordModel->set('email', $emailId);
//         $recordModel->set('aadhar_no', $aadharNo); 
//         $recordModel->set('sub_service_manager_role', $role);
//         $recordModel->set('emp_society', $society);
//         $recordModel->set('emp_block', $block);
//         $recordModel->set('emp_starttime', $start);
//         $recordModel->set('emp_endtime', $end);
//         $recordModel->set('emp_weakoff', $weak);
//         $recordModel->set('approval_status', 'Pending');

//         try {
//             // Save the record initially without the badge_no
//             $recordModel->save();
//             $recordId = $recordModel->getId();

//             if (!$recordId) {
//                 $response->setError(500, 'Failed to register user');
//                 return $response;
//             }
            
//             $formattedServiceEngineerId = "36x$recordId";

//             // Fetch saved data to return in the response
//             $savedData = array(
//                 'serviceengineerid' => $formattedServiceEngineerId,
//                 'service_engineer_name' => $recordModel->get('service_engineer_name'),
//                 'user_password' => $recordModel->get('user_password'),
//                 'confirm_password' => $recordModel->get('confirm_password'),
//                 'phone' => $recordModel->get('phone'),
//                 'email' => $recordModel->get('email'),
//                 'badge_no' => $badgeNo,
//                 'aadhar_no' => $recordModel->get('aadhar_no'),
//                 'emp_society' => $recordModel->get('emp_society'),
//                 'emp_block' => $recordModel->get('emp_block'),
//                 'emp_starttime' => $recordModel->get('emp_starttime'),
//                 'emp_endtime' => $recordModel->get('emp_endtime'),
//                 'emp_weakoff' => $recordModel->get('emp_weakoff'),
//                 'sub_service_manager_role' => $recordModel->get('sub_service_manager_role'),
//             );

//             $entityData = new stdClass();
//             $entityData->data = array(
//                 'id' => $formattedServiceEngineerId,
//                 'service_engineer_name' => $recordModel->get('service_engineer_name'),
//                 'badge_no' => $badgeNo,
//                 'sub_service_manager_role' => $recordModel->get('sub_service_manager_role'),
//                 'phone' => $recordModel->get('phone'),
//                 'email' => $recordModel->get('email'),
//                 'approval_status' => 'Pending'
//             );

//             try {
//                 SendEmpNotification($entityData);
//             } catch (Exception $e) {
//                 error_log("Failed to send push notification: " . $e->getMessage());
//             }

//             $response->setResult(array(
//                 'record' => $savedData,
//                 'message' => 'Successfully created user',
//             ));
//             $response->setApiSucessMessage('User successfully registered');
//             return $response;

//         } catch (Exception $e) {
//             $response->setError(500, 'Error saving record: ' . $e->getMessage());
//             return $response;
//         }
//     }
// }


class Mobile_WS_UserRegistration extends Mobile_WS_Controller {
    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();

        global $adb;

        $badgeNo = $_POST['badge_no'] ?? '';
        $userName = $_POST['service_engineer_name'] ?? '';
        $aadharNo = $_POST['aadhar_no'] ?? '';
        $mobileNo = $_POST['phone'] ?? '';
        $emailId = $_POST['email'] ?? '';
        $setpassword = $_POST['user_password'] ?? '';
        $confirmpassword = $_POST['confirm_password'] ?? '';
        $role = $_POST['sub_service_manager_role'] ?? '';
        $society = $_POST['emp_society'] ?? '';
        $block = $_POST['emp_block'] ?? '';
        $start = $_POST['emp_starttime'] ?? '';
        $end = $_POST['emp_endtime'] ?? '';
        $weak = $_POST['emp_weakoff'] ?? '';

        if ($setpassword !== $confirmpassword) {
            $response->setError(400, 'Password mismatch.');
            return $response;
        }

        // $query = "SELECT serviceengineerid FROM vtiger_serviceengineer WHERE phone = ?";
        // $params = array($mobileNo);
        // $result = $adb->pquery($query, $params);

        // if ($adb->num_rows($result) > 0) {
        //     $response->setError(400, 'Mobile number already registered');
        //     return $response;
        // }

        // Only check for email duplicates if an email is provided
        if (!empty($emailId)) {
            $query = "SELECT serviceengineerid FROM vtiger_serviceengineer WHERE email = ?";
            $params = array($emailId);
            $result = $adb->pquery($query, $params);

            if ($adb->num_rows($result) > 0) {
                $response->setError(400, 'Email already registered');
                return $response;
            }
        }

        $recordModel = Vtiger_Record_Model::getCleanInstance('ServiceEngineer');

        $recordModel->set('badge_no', $badgeNo);
        $recordModel->set('service_engineer_name', $userName);
        $recordModel->set('user_password', $setpassword);
        $recordModel->set('confirm_password', $confirmpassword);
        $recordModel->set('phone', $mobileNo);
        $recordModel->set('email', $emailId);
        $recordModel->set('aadhar_no', $aadharNo); 
        $recordModel->set('sub_service_manager_role', $role);
        $recordModel->set('emp_society', $society);
        $recordModel->set('emp_block', $block);
        
        // Set time fields only if they are provided (non-mandatory)
        if (!empty($start)) {
            $recordModel->set('emp_starttime', $start);
        }
        if (!empty($end)) {
            $recordModel->set('emp_endtime', $end);
        }
        if (!empty($weak)) {
            $recordModel->set('emp_weakoff', $weak);
        }
        
        $recordModel->set('approval_status', 'Pending');

        try {
            // Save the record initially without the badge_no
            $recordModel->save();
            $recordId = $recordModel->getId();

            if (!$recordId) {
                $response->setError(500, 'Failed to register user');
                return $response;
            }
            
            $formattedServiceEngineerId = "36x$recordId";

            // Fetch saved data to return in the response
            $savedData = array(
                'serviceengineerid' => $formattedServiceEngineerId,
                'service_engineer_name' => $recordModel->get('service_engineer_name'),
                'user_password' => $recordModel->get('user_password'),
                'confirm_password' => $recordModel->get('confirm_password'),
                'phone' => $recordModel->get('phone'),
                'email' => $recordModel->get('email'),
                'badge_no' => $badgeNo,
                'aadhar_no' => $recordModel->get('aadhar_no'),
                'emp_society' => $recordModel->get('emp_society'),
                'emp_block' => $recordModel->get('emp_block'),
                'emp_starttime' => $recordModel->get('emp_starttime') ?? '',
                'emp_endtime' => $recordModel->get('emp_endtime') ?? '',
                'emp_weakoff' => $recordModel->get('emp_weakoff') ?? '',
                'sub_service_manager_role' => $recordModel->get('sub_service_manager_role'),
            );

            $entityData = new stdClass();
            $entityData->data = array(
                'id' => $formattedServiceEngineerId,
                'service_engineer_name' => $recordModel->get('service_engineer_name'),
                'badge_no' => $badgeNo,
                'sub_service_manager_role' => $recordModel->get('sub_service_manager_role'),
                'phone' => $recordModel->get('phone'),
                'email' => $recordModel->get('email'),
                'approval_status' => 'Pending'
            );

            try {
                // SendEmpNotification($entityData);
            } catch (Exception $e) {
                error_log("Failed to send push notification: " . $e->getMessage());
            }

            $response->setResult(array(
                'record' => $savedData,
                'message' => 'Successfully created user',
            ));
            $response->setApiSucessMessage('User successfully registered');
            return $response;

        } catch (Exception $e) {
            $response->setError(500, 'Error saving record: ' . $e->getMessage());
            return $response;
        }
    }
}
?>
