<?php

include_once('include/utils/GeneralUtils.php');

class Mobile_WS_PasscodeVerificationWatertank extends Mobile_WS_Controller {

    function requireLogin() {
        return false;
    }

   function process(Mobile_API_Request $request) {
    global $adb;

        $response = new Mobile_API_Response();
    
        $passcode = vtlib_purify($request->get('passcode'));
        $qrcode = vtlib_purify($request->get('qrcode'));
    
        // Validate inputs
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
    
        // Fetch data from the database
        $query = "SELECT passcode, qrcode, created_at, expires_at, visitorsid, watertankid, domestichelpid, is_verified 
                  FROM vtiger_passcode 
                  WHERE passcode = ? OR qrcode = ?";
        $result = $adb->pquery($query, array($passcode, $qrcode));
    
        if ($adb->num_rows($result) > 0) {
            // Extract record data
            $dbPasscode = $adb->query_result($result, 0, 'passcode');
            $dbQrcode = $adb->query_result($result, 0, 'qrcode');
            $createdAt = $adb->query_result($result, 0, 'created_at');
            $expiresAt = $adb->query_result($result, 0, 'expires_at');
            $visitorsId = $adb->query_result($result, 0, 'visitorsid');
            $waterTankId = $adb->query_result($result, 0, 'watertankid');
            $domesticHelpId = $adb->query_result($result, 0, 'domestichelpid');
            $isVerified = $adb->query_result($result, 0, 'is_verified');
    
            // Determine module type
            $moduleType = null;
            $entityId = null;
    
            if (!empty($visitorsId)) {
                $moduleType = 'Visitors';
                $entityId = '71x' . $visitorsId;
            } elseif (!empty($waterTankId)) {
                $moduleType = 'WaterTank';
                $entityId = '76x' . $waterTankId;
            } elseif (!empty($domesticHelpId)) {
                $moduleType = 'DomesticHelp';
                $entityId = '93x' . $domesticHelpId;
            }
    
            // Check if already verified
            if ($isVerified) {
                $response->setError(103, "This passcode has already been verified.");
                return $response;
            }
    
            // Check expiration for Visitors and WaterTank
            if (($moduleType === 'Visitors' || $moduleType === 'WaterTank') && $this->isExpired($createdAt, $expiresAt)) {
                $response->setError(104, "This passcode has expired.");
                return $response;
            }
    
            // Validate QR code file for Visitors and WaterTank
            if (($moduleType === 'Visitors' || $moduleType === 'WaterTank') && !empty($dbQrcode)) {
                if (!file_exists($this->getLocalPath($dbQrcode))) {
                    $response->setError(101, "QR Code file not found.");
                    return $response;
                }
            }
    
            // Mark as verified
            $this->markAsVerified($passcode);
    
            // Construct response
            $responseObject = [
                'passcode' => $dbPasscode,
                'status' => 'Valid',
                'module_name' => $moduleType,
            ];
    
            if (!empty($entityId)) {
                $responseObject[strtolower($moduleType) . 'Id'] = $entityId;
            }
    
            $response->setApiSucessMessage("Passcode verified successfully.");
            $response->setResult($responseObject);
        } else {
            $response->setError(102, "Invalid passcode or QR code.");
        }
    
        return $response;
    }
    // Check if the passcode is expired based on the expiration time
    private function isExpired($expiresAt) {
        $currentTime = new DateTime();
        $expiryTime = new DateTime($expiresAt);
        return $currentTime > $expiryTime; // Returns true if expired
    }

    // Mark the passcode as verified in the database
    private function markAsVerified($passcode) {
        global $adb;

        $adb->pquery(
            "UPDATE vtiger_passcode SET is_verified = 1 WHERE passcode = ?",
            array($passcode)
        );
    }

    // Convert the public URL to the local path to verify file existence
    private function getLocalPath($url) {
        // $basePath = 'D:/wamp64/www';
        $basePath = '/home2/bitechnosys/bizinfra-crm-doctor.com';
        $relativePath = parse_url($url, PHP_URL_PATH);
        return $basePath . $relativePath;
    }
}
