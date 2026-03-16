<?php
include_once 'include/Webservices/DescribeObject.php';
include_once 'include/utils/GeneralUtils.php';

class Mobile_WS_SocietyRegistration extends Mobile_WS_Controller {

    function requireLogin() {
        return false; // No login required for this request
    }

    function process(Mobile_API_Request $request) {
        global $current_user;
        $current_user = $this->getActiveUser();

        // Retrieve and sanitize input parameters
        $societyName = vtlib_purify($request->get('societyname'));
        $societyUser = vtlib_purify($request->get('username'));
        $societydesi = vtlib_purify($request->get('designation'));
        $societyContact = vtlib_purify($request->get('contactnumber'));
        $societyEmail = vtlib_purify($request->get('email'));
        $societyPincode = vtlib_purify($request->get('pincode'));
        $societyCity = vtlib_purify($request->get('city'));
        $societyDist = vtlib_purify($request->get('district'));
        $societyState = vtlib_purify($request->get('state'));
        $societyAddress = vtlib_purify($request->get('address'));

        $response = new Mobile_API_Response();

        // Validate mandatory fields
        if (empty($societyName) || empty($societyUser) || empty($societydesi) || empty($societyContact)) {
            $response->setError(400, 'Mandatory fields are missing.');
            return $response;
        }

        // Validate email format
        if (!empty($societyEmail) && !filter_var($societyEmail, FILTER_VALIDATE_EMAIL)) {
            $response->setError(400, 'Invalid email format.');
            return $response;
        }

        // Validate contact number format
        if (!empty($societyContact) && !preg_match('/^[0-9]{10}$/', $societyContact)) {
            $response->setError(400, 'Invalid contact number format. It must be a 10-digit number.');
            return $response;
        }

        // Autofill details based on pincode (if provided)
        // if (!empty($societyPincode)) {
        //     $url = 'https://api.postalpincode.in/pincode/' . $societyPincode;
        //     $postalResponse = @file_get_contents($url);
        //     $postalData = json_decode($postalResponse, true);

        //     if ($postalData && $postalData[0]['Status'] == 'Success') {
        //         $address = $postalData[0]['PostOffice'][0];
        //         $societyCity = !empty($societyCity) ? $societyCity : $address['Block'];
        //         $societyDist = !empty($societyDist) ? $societyDist : $address['District'];
        //         $societyState = !empty($societyState) ? $societyState : $address['State'];
        //     } else {
        //         $response->setError(400, 'Invalid pincode or unable to fetch details.');
        //         return $response;
        //     }
        // }

        // Create a new record instance for the SocietyRegistrationForm module
        try {
            $recordModel = Vtiger_Record_Model::getCleanInstance('Leads');
            $recordModel->set('company', $societyName);
            $recordModel->set('assigned_user_id', '1'); // Use active user
            $recordModel->set('firstname', $societyUser);
            $recordModel->set('designation', $societydesi);
            $recordModel->set('phone', $societyContact);
            $recordModel->set('email', $societyEmail);
            $recordModel->set('code', $societyPincode);
            $recordModel->set('city', $societyCity);
            $recordModel->set('pobox', $societyDist);
            $recordModel->set('state', $societyState);
            $recordModel->set('lane', $societyAddress);

            // Save the record
            $recordModel->save();
            $recordId = $recordModel->getId();

            if (!$recordId) {
                throw new Exception('Failed to register society: Record ID not found.');
            }

            // Retrieve the saved record for response
            $savedRecord = Vtiger_Record_Model::getInstanceById($recordId, 'Leads');
            $savedData = array(
                'societyName' => $savedRecord->get('company'),
                'societyUser' => $savedRecord->get('firstname'),
                'designation' => $savedRecord->get('designation'),
                'contactnumber' => $savedRecord->get('phone'),
                'email' => $savedRecord->get('email'),
                'pincode' => $savedRecord->get('code'),
                'city' => $savedRecord->get('city'),
                'district' => $savedRecord->get('pobox'),
                'state' => $savedRecord->get('state'),
                'address' => $savedRecord->get('lane'),
                'recordId' => $recordId
            );

            // Send success response
            $response->setResult(array(
                'record' => $savedData,
                'message' => 'Successfully registered society'
            ));
            $response->setApiSucessMessage("Society Registered Successfully");
        } catch (Exception $e) {
            error_log('Error saving record: ' . $e->getMessage());
            $response->setError(500, 'Error saving record: ' . $e->getMessage());
        }

        return $response;
    }
}
?>
