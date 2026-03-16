<?php

include_once('include/Webservices/DescribeObject.php');
include_once('include/utils/GeneralUtils.php');
include 'phpqrcode/qrlib.php'; // Include the QR code library

class Mobile_WS_PasscodeGeneration extends Mobile_WS_Controller {

    function requireLogin() {
        return false;
    }

   function process(Mobile_API_Request $request) {
        global $current_user, $adb; 
        $current_user = $this->getActiveUser();

        $module = $request->get('module');
        $visitorsId = vtlib_purify($request->get('visitors_id')); 
        $visitorName = vtlib_purify($request->get('visitor_name')); 
        $mobileNo = vtlib_purify($request->get('visitor_mobile')); 

        $responseObject = [];
        $response = new Mobile_API_Response();

        // Validate input parameters
        if (empty($visitorsId) || empty($visitorName) || empty($mobileNo)) {
            $response->setError(100, 'All fields are required');
            return $response;
        }

        // Fetch visitor's data from the database
        $visitorInfo = $this->getVisitorInfo($visitorsId);
        if (!$visitorInfo) {
            $response->setError(404, 'Visitor not found');
            return $response;
        }

        $visitorValid = $visitorInfo['visitor_valid']; // e.g., '1 Hour', '2 Hour'
        $visitorStartingTime = $visitorInfo['visitor_startingtime']; // Starting time from database
        $todaysDate = $visitorInfo['todays_date']; // Today's date from database

        // Calculate expiration time based on visitor_valid
        $expiresAt = $this->calculateExpirationTime($visitorStartingTime, $visitorValid);

        // Generate a 6-digit passcode
        $passcode = substr(number_format(time() * rand(), 0, '', ''), 0, 6);

        // Generate and store the QR code image
        $qrCodeFilePath = $this->generateQRCode($passcode);

        // Prepare data for database insertion
        $data = [
            'passcode' => $passcode,
            'qrcode' => $qrCodeFilePath,
            'visitorsid' => $visitorsId,
            'created_at' => $todaysDate . ' ' . $visitorStartingTime, // Store creation datetime
            'expires_at' => $expiresAt
        ];

        // Insert passcode into the database
        $this->insertPasscode($data);

        // Prepare response
        $responseObject['passcode'] = $passcode;
        $responseObject['qrcode_path'] = $qrCodeFilePath;
        $responseObject['created_at'] = $data['created_at'];
        $responseObject['expires_at'] = $expiresAt;

        $response->setApiSucessMessage("Passcode generated successfully");
        $response->setResult($responseObject);

        return $response;
    }

    // Function to fetch visitor info from the database
    protected function getVisitorInfo($visitorsId) {
        global $adb;
        $query = "SELECT visitor_valid, visitor_startingtime, todays_date FROM vtiger_visitors WHERE visitorsid = ?";
        $result = $adb->pquery($query, [$visitorsId]);

        if ($adb->num_rows($result) > 0) {
            return $adb->fetch_array($result);
        }
        return false;
    }

    // Function to calculate expiration time
    protected function calculateExpirationTime($startingTime, $validDuration) {
        $validHours = intval(explode(' ', $validDuration)[0]); // Extract number of hours
        $startingDateTime = new DateTime($startingTime);
        $startingDateTime->modify("+$validHours hours"); // Add the valid duration

        return $startingDateTime->format('Y-m-d H:i:s');
    }

    // Function to insert passcode into the database
    protected function insertPasscode($data) {
        global $adb;

        $sql = "INSERT INTO vtiger_passcode (passcode, qrcode, visitorsid, created_at, expires_at) VALUES (?, ?, ?, ?, ?)";
        $adb->pquery($sql, [
            $data['passcode'], 
            $data['qrcode'], 
            $data['visitorsid'], 
            $data['created_at'], 
            $data['expires_at']
        ]);
    }

    // Function to generate and store QR code
    protected function generateQRCode($passcode) {
        global  $root_directory,$site_URL;
        // Define the folder where QR codes will be stored
        $folder =  $root_directory.'/passcodeqr/'; 

        // Ensure the folder ends with a slash
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true); // Create folder if it doesn't exist
        }

        // Construct the filename
        $filename = $folder . 'qr_' . $passcode . '.png';

        // Generate the QR code image and save it to the specified location
        QRcode::png($passcode, $filename, QR_ECLEVEL_L, 3);

        // Return the public URL to access the saved image
        return $site_URL .'passcodeqr/qr_' . $passcode . '.png';
    }

    // Function to get the end of the day timestamp (11:59:59 PM)
    protected function getEndOfDayTimestamp() {
        $endOfDay = new DateTime(); // Current date
        $endOfDay->setTime(23, 59, 59); // Set time to 11:59:59 PM
        return $endOfDay->format('Y-m-d H:i:s');
    }
}
