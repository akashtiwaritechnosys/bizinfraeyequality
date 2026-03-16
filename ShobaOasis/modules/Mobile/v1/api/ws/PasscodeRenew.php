<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include_once('include/Webservices/DescribeObject.php');
include_once('include/utils/GeneralUtils.php');
require_once('phpqrcode/qrlib.php'); // Include the QR code library

class Mobile_WS_PasscodeRenew extends Mobile_WS_Controller {

    function requireLogin() {
        return false;
    }

    function process(Mobile_API_Request $request) {
        global $current_user, $adb;
        $current_user = $this->getActiveUser();

        $module = $request->get('module');
        $watertankId = vtlib_purify($request->get('watertankid'));
        $watertankName = vtlib_purify($request->get('wtsuplier_name'));
        $mobileNo = vtlib_purify($request->get('wtcontact_number'));
        
        $responseObject = [];
        $response = new Mobile_API_Response();

        // Validate input parameters
        if (empty($watertankId) || empty($watertankName) || empty($mobileNo)) {
            $response->setError(100, 'All fields are required');
            return $response;
        }

        // Fetch water tank info from the database
        $watertankInfo = $this->getWaterTankInfo($watertankId);
        if (!$watertankInfo) {
            $response->setError(404, 'Water tank not found');
            return $response;
        }

        // Check if the status is 'Canceled'
        if ($watertankInfo['wt_statusinfo'] == 'Canceled') {
            $response->setError(403, 'Passcode cannot be renewed. The record is canceled.');
            return $response;
        }

        $watertankValid = $watertankInfo['wtend_date']; // e.g., '1 Hour', '2 Hour'
        $watertankStartingTime = $watertankInfo['wtchoose_date']; // Starting time from database

        // Calculate expiration time based on valid duration
        $expiresAt = $this->calculateExpirationTime($watertankStartingTime, $watertankValid);

        // Generate a 6-digit passcode
        $passcode = substr(number_format(time() * rand(), 0, '', ''), 0, 6);

        // Generate and store the QR code image
        $qrCodeFilePath = $this->generateQRCode($passcode);

        // Prepare data for insertion
        $data = [
            'passcode' => $passcode,
            'qrcode' => $qrCodeFilePath,
            'watertankid' => $watertankId,
            'created_at' => $watertankStartingTime,
            'expires_at' => $expiresAt
        ];

        // Insert passcode into the database
        $this->insertPasscode($data);

        // Prepare the response
        $responseObject['passcode'] = $passcode;
        $responseObject['qrcode_path'] = $qrCodeFilePath;
        $responseObject['created_at'] = $data['created_at'];
        $responseObject['expires_at'] = $data['expires_at'];

        $response->setApiSucessMessage("Passcode generated successfully");
        $response->setResult($responseObject);

        return $response;
    }

    // Function to fetch water tank info from the database
    protected function getWaterTankInfo($watertankId) {
        global $adb;
        $query = "SELECT wtchoose_date, wtend_date, wt_statusinfo FROM vtiger_watertank WHERE watertankid = ?";
        $result = $adb->pquery($query, [$watertankId]);

        if ($adb->num_rows($result) > 0) {
            return $adb->fetch_array($result);
        }
        return false;
    }

    // Function to calculate expiration time based on starting time and valid duration
    protected function calculateExpirationTime($startingTime, $validDuration) {
        $validHours = intval(explode(' ', $validDuration)[0]); // Extract number of hours
        $startingDateTime = new DateTime($startingTime);
        $startingDateTime->modify("+$validHours hours"); // Add the valid duration

        return $startingDateTime->format('Y-m-d H:i:s');
    }

    // Function to insert passcode into the database
    protected function insertPasscode($data) {
        global $adb;

        $sql = "INSERT INTO vtiger_passcode (passcode, qrcode, watertankid, created_at, expires_at) VALUES (?, ?, ?, ?, ?)";
        $adb->pquery($sql, [
            $data['passcode'],
            $data['qrcode'],
            $data['watertankid'],
            $data['created_at'],
            $data['expires_at']
        ]);
    }

    // Function to generate QR code
    protected function generateQRCode($passcode) {
        global $root_directory,$site_URL;
        // Define the folder where QR codes will be stored
        // $folder = 'D:/wamp64/www/bizinfra/passcodeqr/'; // Local folder path
        $folder =  $root_directory.'/passcodeqr/';
        // Ensure the folder exists
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true); // Create folder if it doesn't exist
        }

        // Construct the filename
        $filename = $folder . 'qr_' . $passcode . '.png';
        

        // Generate the QR code image and save it
        QRcode::png($passcode, $filename, QR_ECLEVEL_L, 3);

        // Return the public URL to access the saved image
        // return 'http://localhost:81/bizinfra/passcodeqr/qr_' . $passcode . '.png';
        return $site_URL.'passcodeqr/qr_' . $passcode . '.png';
    }

    // Function to generate end of day timestamp
    protected function getEndOfDayTimestamp() {
        $endOfDay = new DateTime(); // Current date
        $endOfDay->setTime(23, 59, 59); // Set time to 11:59:59 PM
        return $endOfDay->format('Y-m-d H:i:s');
    }
}
