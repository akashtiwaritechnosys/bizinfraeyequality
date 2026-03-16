<?php

include_once('include/utils/GeneralUtils.php');

class Mobile_WS_PasscodeVerification extends Mobile_WS_Controller {

    function requireLogin() {
        return false;
    }

    function process(Mobile_API_Request $request) {
        global $adb;

        $response = new Mobile_API_Response();

        $passcode = vtlib_purify($request->get('passcode'));
        $qrcode = vtlib_purify($request->get('qrcode'));

        if (empty($passcode) && empty($qrcode)) {
            $response->setError(100, 'Either passcode or QR code is required');
            return $response;
        }

        // If a QR code is provided, extract the passcode from it
        if (!empty($qrcode)) {
            $parsedUrl = parse_url($qrcode);
            $path = pathinfo($parsedUrl['path']);
            $passcode = str_replace(['qr_', '.png'], '', $path['basename']);
        }

        // Fetch passcode data from the database
        $result = $adb->pquery(
            "SELECT passcode, qrcode, created_at, expires_at,visitorsid, is_verified FROM vtiger_passcode WHERE passcode = ? OR qrcode = ?",
            array($passcode, $qrcode)
        );

        if ($adb->num_rows($result) > 0) {
            $qrcodePath = $adb->query_result($result, 0, 'qrcode');
            $createdAt = $adb->query_result($result, 0, 'created_at');
            $expiresAt = $adb->query_result($result, 0, 'expires_at');
            $visitorsId = $adb->query_result($result, 0 ,'visitorsid');
            $isVerified = $adb->query_result($result, 0, 'is_verified');

            // Check if the passcode has already been verified
            if ($isVerified) {
                $response->setError(103, "This passcode has already been verified.");
                return $response;
            }

            // Check if the passcode is expired
            if ($this->isExpired($createdAt, $expiresAt)) {
                $response->setError(104, "This passcode has expired.");
                return $response;
            }

            // Check if QR code file exists
            if (file_exists($this->getLocalPath($qrcodePath))) {
                $this->markAsVerified($passcode);
                $responseObject = [
                    'passcode' => $passcode,
                    'qrcode_path' => $qrcodePath,
                    'status' => 'Valid',
                    'visitorId' =>'71x'. $visitorsId,
                    'module_name' => 'Visitors',
                ];
                $response->setApiSucessMessage("Passcode verified successfully");
            } else {
                $responseObject = [
                    'passcode' => $passcode,
                    'qrcode_path' => $qrcodePath,
                    'status' => 'QR Code Not Found'
                ];
                $response->setError(101, "QR Code not found");
            }
        } else {
            $response->setError(102, "Invalid passcode or QR code");
            return $response;
        }

        $response->setResult($responseObject);
        return $response;
    }

    // Check if the passcode is expired
    private function isExpired($createdAt, $expiresAt) {
        $timezone = new DateTimeZone('Asia/Kolkata');
        $currentTime = new DateTime('now', $timezone);
        
        $expiryTime = DateTime::createFromFormat('Y-m-d H:i:s', $expiresAt, $timezone);
        
        if (!$expiryTime) {
            // Handle invalid date format
            return true; // Treat as expired if date is invalid
        }
        
        return $currentTime > $expiryTime;
    }

    private function markAsVerified($passcode) {
        global $adb;
        $adb->pquery(
            "UPDATE vtiger_passcode SET is_verified = 1 WHERE passcode = ?",
            array($passcode)
        );
    }

    // Convert the public URL to the local path to verify file existence
    private function getLocalPath($url) {
        $basePath = '/home2/bitechnosys/bizinfra-crm-doctor.com';
        $relativePath = parse_url($url, PHP_URL_PATH);
        return $basePath . $relativePath;
    }
}
