<?php

class Mobile_WS_OwnerLogin extends Mobile_WS_Controller {

    function requireLogin() {
        return false;
    }

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $email = $request->get('email');
        $password = $request->get('password');

        if (empty($email)) {
            $response->setError(1501, 'Email Is Missing');
            return $response;
        }
        if (empty($password)) {
            $response->setError(1501, 'Password Is Missing');
            return $response;
        }

        // Authenticate user
        $ownerData = $this->authenticateOwner($email, $password);
        if (!$ownerData) {
            $response->setError(1210, 'Authentication Failed');
            return $response;
        }

        // Prepare response
        $result = [
            'approval_status' => $ownerData['approval_status'],
            'owner_id' => $ownerData['ownerid'],
            'email' => $ownerData['owntenant_email'],
            'message' => 'Thank You, You Have Logged In Successfully',
        ];

        $response->setApiSucessMessage('Successfully Logged In');
        $response->setResult($result);
        $this->postProcess($response);
        
        return $response;
    }

    private function authenticateOwner($email, $password) {
        global $adb;

        // Query to check email and password
        $sql = 'SELECT * FROM vtiger_owner WHERE owntenant_email = ? AND owntenant_password = ?';
        $result = $adb->pquery($sql, array($email, $password)); // Assuming passwords are stored as MD5

        if ($adb->num_rows($result) == 1) {
            return $adb->fetchByAssoc($result);
        }

        return false;
    }

    function postProcess(Mobile_API_Response $response) {
        return $response;
    }
}
