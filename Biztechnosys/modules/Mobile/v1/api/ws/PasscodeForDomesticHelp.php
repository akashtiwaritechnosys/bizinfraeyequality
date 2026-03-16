<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
include_once('include/Webservices/DescribeObject.php');
include_once('include/utils/GeneralUtils.php');
include 'phpqrcode/qrlib.php'; // Include the QR code library

class Mobile_WS_PasscodeForDomesticHelp extends Mobile_WS_Controller {

    function requireLogin() {
        return false;
    }

 function process(Mobile_API_Request $request) {
    global $current_user, $adb;
    $current_user = $this->getActiveUser();

    $module = $request->get('module');
    $domesticHelpId = vtlib_purify($request->get('domestichelpid'));
    $domesticHelpName = vtlib_purify($request->get('domhelp_name'));
    $domesticHelpNumber = vtlib_purify($request->get('domhelp_number'));

    $responseObject = [];
    $response = new Mobile_API_Response();

    // Validate input parameters
    if (empty($domesticHelpId) || empty($domesticHelpName) || empty($domesticHelpNumber)) {
        $response->setError(100, 'All fields are required');
        return $response;
    }
     // Check if the record is marked as deleted in vtiger_crmentity
        if ($this->isDomesticHelpDeleted($domesticHelpId)) {
            // If the domestichelpid is deleted, return an error and do not create a new passcode
            $response->setError(101, 'This domestic help record is deleted. No passcode can be generated.');
            return $response;
        }
    // Check if a passcode already exists for this domestichelpid
    $existingPasscode = $this->getExistingPasscode($domesticHelpId);
    if ($existingPasscode) {
        // If an existing passcode is found, return it
        $responseObject['passcode'] = $existingPasscode['passcode'];
        $responseObject['qrcode_path'] = $existingPasscode['qrcode'];
        $responseObject['created_at'] = $existingPasscode['created_at'];

        $response->setApiSucessMessage("Existing passcode returned successfully");
        $response->setResult($responseObject);

        return $response;
    }

    // Generate a 6-digit passcode
    $passcode = substr(number_format(time() * rand(), 0, '', ''), 0, 6);

    // Generate and store the QR code image
    $qrCodeFilePath = $this->generateQRCode($passcode);

    // Prepare data for database insertion
    $data = [
        'passcode' => $passcode,
        'qrcode' => $qrCodeFilePath,
        'domestichelpid' => $domesticHelpId,
        'created_at' => date('Y-m-d H:i:s'), // Current datetime
        'expires_at' => null // No expiration date
    ];

    // Insert passcode into the database
    $this->insertPasscode($data);

    // Prepare response for the newly generated passcode
    $responseObject['passcode'] = $passcode;
    $responseObject['qrcode_path'] = $qrCodeFilePath;
    $responseObject['created_at'] = $data['created_at'];

    $response->setApiSucessMessage("New passcode generated successfully");
    $response->setResult($responseObject);

    return $response;
}

   // Function to check if the domestichelpid is marked as deleted in vtiger_crmentity
    protected function isDomesticHelpDeleted($domesticHelpId) {
        global $adb;

        // Check if the domestichelpid (crmid) is marked as deleted in vtiger_crmentity
        $result = $adb->pquery("SELECT deleted FROM vtiger_crmentity WHERE crmid = ?", [$domesticHelpId]);

        if ($adb->num_rows($result) > 0) {
            $deleted = $adb->query_result($result, 0, 'deleted');
            if ($deleted == 1) {
                // Return true if the record is marked as deleted
                return true;
            }
        }

        // Return false if the record is not deleted
        return false;
    }
// Function to check if a passcode already exists for a domestichelpid
protected function getExistingPasscode($domesticHelpId) {
    global $adb;

    $query = "SELECT passcode, qrcode, created_at FROM vtiger_passcode WHERE domestichelpid = ?";
    $result = $adb->pquery($query, [$domesticHelpId]);

    if ($adb->num_rows($result) > 0) {
        return [
            'passcode' => $adb->query_result($result, 0, 'passcode'),
            'qrcode' => $adb->query_result($result, 0, 'qrcode'),
            'created_at' => $adb->query_result($result, 0, 'created_at')
        ];
    }
    return false;
}


    // Function to fetch domestic help info (if required)
    protected function getDomesticHelpInfo($domesticHelpId) {
        global $adb;
        $query = "SELECT * FROM vtiger_domestichelp WHERE domestichelpid = ?";
        $result = $adb->pquery($query, [$domesticHelpId]);

        if ($adb->num_rows($result) > 0) {
            return $adb->fetch_array($result);
        }
        return false;
    }

    // Function to insert passcode into the database
    protected function insertPasscode($data) {
        global $adb;

        $sql = "INSERT INTO vtiger_passcode (passcode, qrcode, domestichelpid, created_at, expires_at) VALUES (?, ?, ?, ?, ?)";
        $adb->pquery($sql, [
            $data['passcode'], 
            $data['qrcode'], 
            $data['domestichelpid'], 
            $data['created_at'], 
            $data['expires_at']
        ]);
    }

     // Function to generate and store QR code
     protected function generateQRCode($passcode) {
        global  $root_directory,$site_URL;
        // Define the folder where QR codes will be stored
        $folder = $root_directory.'/passcodeqr/'; 

        // Ensure the folder ends with a slash
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true); // Create folder if it doesn't exist
        }

        // Construct the filename
        $filename = $folder . 'qr_' . $passcode . '.png';

        // Generate the QR code image and save it to the specified location
        QRcode::png($passcode, $filename, QR_ECLEVEL_L, 3);

        // Return the public URL to access the saved image
        return $site_URL . 'passcodeqr/qr_' . $passcode . '.png';
    }
}
