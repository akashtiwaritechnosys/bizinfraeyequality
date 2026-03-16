<?php

// include_once('include/utils/GeneralUtils.php');

// class Mobile_WS_DemostichelpPasscodeVerificaion extends Mobile_WS_Controller {
    
//     function requireLogin() {
//         return false;
//     }

//     function process(Mobile_API_Request $request) {
//         global $adb;

//         $response = new Mobile_API_Response();

//         $passcode = vtlib_purify($request->get('passcode'));
//         $qrcode = vtlib_purify($request->get('qrcode'));

//         if (empty($passcode) && empty($qrcode)) {
//             $response->setError(100, 'Either passcode or QR code is required');
//             return $response;
//         }

//         // Extract passcode from QR code if only QR code is provided
//         if (empty($passcode) && !empty($qrcode)) {
//             $parsedUrl = parse_url($qrcode);
//             $path = pathinfo($parsedUrl['path']);
//             $passcode = str_replace(['qr_', '.png'], '', $path['basename']);
//         }

//         // Build the WHERE clause based on available parameters
//         $whereClause = "p.passcode = ?";
//         $queryParams = array($passcode);

//         if (!empty($qrcode)) {
//             $whereClause .= " OR p.qrcode = ?";
//             $queryParams[] = $qrcode;
//         }

//         // Modified query to include deletion checks for all three modules
//         $query = "SELECT 
//                 CASE 
//                     WHEN p.visitorsid IS NOT NULL AND p.visitorsid != 0 THEN 'Visitors'
//                     WHEN p.watertankid IS NOT NULL AND p.watertankid != 0 THEN 'WaterTank'
//                     WHEN p.domestichelpid IS NOT NULL AND p.domestichelpid != 0 THEN 'DomesticHelp'
//                 END as module_type,
//                 p.visitorsid, p.watertankid, p.domestichelpid,
//                 p.passcode, p.qrcode, p.created_at, p.expires_at, p.is_verified,
//                 wt.wtend_date,
//                 CASE 
//                     WHEN p.visitorsid IS NOT NULL THEN (SELECT deleted FROM vtiger_crmentity WHERE crmid = p.visitorsid)
//                     WHEN p.watertankid IS NOT NULL THEN (SELECT deleted FROM vtiger_crmentity WHERE crmid = p.watertankid)
//                     WHEN p.domestichelpid IS NOT NULL THEN (SELECT deleted FROM vtiger_crmentity WHERE crmid = p.domestichelpid)
//                 END as is_deleted
//             FROM vtiger_passcode p
//             LEFT JOIN vtiger_watertank wt ON p.watertankid = wt.watertankid
//             WHERE " . $whereClause;

//         $moduleQuery = $adb->pquery($query, $queryParams);

//         if ($adb->num_rows($moduleQuery) > 0) {
//             $moduleType = $adb->query_result($moduleQuery, 0, 'module_type');
//             $isDeleted = $adb->query_result($moduleQuery, 0, 'is_deleted');
            
//             // Check if the record is deleted
//             if ($isDeleted == 1) {
//                 $response->setError(106, "This passcode/QR code is no longer valid as the associated record has been deleted.");
//                 return $response;
//             }

//             $qrcodePath = $adb->query_result($moduleQuery, 0, 'qrcode');
//             $createdAt = $adb->query_result($moduleQuery, 0, 'created_at');
//             $expiresAt = $adb->query_result($moduleQuery, 0, 'expires_at');
//             $wtEndDate = $adb->query_result($moduleQuery, 0, 'wtend_date');
//             $isVerified = $adb->query_result($moduleQuery, 0, 'is_verified');
//             $storedPasscode = $adb->query_result($moduleQuery, 0, 'passcode');

//             // Get the appropriate ID based on module type
//             $entityId = '';
//             switch ($moduleType) {
//                 case 'Visitors':
//                     $entityId = '71x' . $adb->query_result($moduleQuery, 0, 'visitorsid');
//                     break;
//                 case 'WaterTank':
//                     $entityId = '76x' . $adb->query_result($moduleQuery, 0, 'watertankid');
//                     break;
//                 case 'DomesticHelp':
//                     $entityId = '93x' . $adb->query_result($moduleQuery, 0, 'domestichelpid');
//                     break;
//                 default:
//                     $response->setError(105, "Unable to determine module type");
//                     return $response;
//             }

//             // Check verification and expiration based on module type
//             if ($moduleType === 'WaterTank') {
//                 if ($this->isPassedEndDate($wtEndDate)) {
//                     $response->setError(104, "This WaterTank record has passed its end date.");
//                     return $response;
//                 }
//             } else {
//                 if ($moduleType != 'DomesticHelp' && $moduleType != 'Visitors' && $isVerified) {
//                     $response->setError(103, "This passcode has already been verified.");
//                     return $response;
//                 }

//                 if (($moduleType === 'Visitors') && $this->isExpired($createdAt, $expiresAt)) {
//                     $response->setError(104, "This passcode has expired.");
//                     return $response;
//                 }
//             }

//             // Check QR code file for Visitors and WaterTank only
//             if (($moduleType === 'Visitors' || $moduleType === 'WaterTank' || $moduleType === 'DomesticHelp') && !empty($qrcodePath)) {
//                 if (!file_exists($this->getLocalPath($qrcodePath))) {
//                     $responseObject = [
//                         'passcode' => $storedPasscode,
//                         'qrcode_path' => $qrcodePath,
//                         'status' => 'QR Code Not Found'
//                     ];
//                     $response->setError(101, "QR Code not found");
//                     return $response;
//                 }
//             }

//             // Mark as verified (except for WaterTank)
//             if ($moduleType !== 'WaterTank') {
//                 $this->markAsVerified($storedPasscode);
//             }
            
//             $responseObject = [
//                 'passcode' => $storedPasscode,
//                 'status' => 'Valid'
//             ];

//             // Add module-specific information
//             switch ($moduleType) {
//                 case 'Visitors':
//                     $responseObject['visitorId'] = $entityId;
//                     $responseObject['module_name'] = 'Visitors';
//                     if (!empty($qrcodePath)) {
//                         $responseObject['qrcode_path'] = $qrcodePath;
//                     }
//                     break;
//                 case 'WaterTank':
//                     $responseObject['watertankid'] = $entityId;
//                     $responseObject['module_name'] = 'WaterTank';
//                     if (!empty($qrcodePath)) {
//                         $responseObject['qrcode_path'] = $qrcodePath;
//                     }
//                     break;
//                 case 'DomesticHelp':
//                     $responseObject['domesticHelpId'] = $entityId;
//                     $responseObject['module_name'] = 'DomesticHelp';
//                     break;
//             }

//             $response->setApiSucessMessage("Passcode verified successfully");
//             $response->setResult($responseObject);
//         } else {
//             $response->setError(102, "Invalid passcode or QR code");
//         }

//         return $response;
//     }

//     private function isExpired($createdAt, $expiresAt) {
//         $timezone = new DateTimeZone('Asia/Kolkata');
//         $currentTime = new DateTime('now', $timezone);
        
//         $expiryTime = DateTime::createFromFormat('Y-m-d H:i:s', $expiresAt, $timezone);
        
//         if (!$expiryTime) {
//             return true; // Treat as expired if date is invalid
//         }
        
//         return $currentTime > $expiryTime;
//     }

//     private function isPassedEndDate($endDate) {
//         if (empty($endDate)) {
//             return false; // If no end date is set, consider it as not expired
//         }

//         $timezone = new DateTimeZone('Asia/Kolkata');
//         $currentTime = new DateTime('now', $timezone);
        
//         $endDateTime = DateTime::createFromFormat('Y-m-d', $endDate, $timezone);
        
//         if (!$endDateTime) {
//             return false; // If date is invalid, consider it as not expired
//         }
        
//         // Set the time to end of day (23:59:59)
//         $endDateTime->setTime(23, 59, 59);
        
//         return $currentTime > $endDateTime;
//     }

//     private function markAsVerified($passcode) {
//         global $adb;
//         $adb->pquery(
//             "UPDATE vtiger_passcode SET is_verified = 1 WHERE passcode = ?",
//             array($passcode)
//         );
//     }

//     private function getLocalPath($url) {
//         global $root_directory;

//         $basePath = rtrim($root_directory, '/'); 

//         $relativePath = parse_url($url, PHP_URL_PATH);

//         $relativePath = preg_replace('/^.*?\/passcodeqr\//', 'passcodeqr/', $relativePath);
    
//         return $basePath . '/' . $relativePath;
//     }
// }

include_once('include/utils/GeneralUtils.php');

// class Mobile_WS_DemostichelpPasscodeVerificaion extends Mobile_WS_Controller {
    
//     function requireLogin() {
//         return false;
//     }

//     function process(Mobile_API_Request $request) {
//         global $adb;

//         $response = new Mobile_API_Response();

//         $passcode = vtlib_purify($request->get('passcode'));
//         $qrcode = vtlib_purify($request->get('qrcode'));

//         if (empty($passcode) && empty($qrcode)) {
//             $response->setError(100, 'Either passcode or QR code is required');
//             return $response;
//         }

//         // Extract passcode from QR code if only QR code is provided
//         if (empty($passcode) && !empty($qrcode)) {
//             $parsedUrl = parse_url($qrcode);
//             $path = pathinfo($parsedUrl['path']);
//             $passcode = str_replace(['qr_', '.png'], '', $path['basename']);
//         }

//         // Build the WHERE clause based on available parameters
//         $whereClause = "p.passcode = ?";
//         $queryParams = array($passcode);

//         if (!empty($qrcode)) {
//             $whereClause .= " OR p.qrcode = ?";
//             $queryParams[] = $qrcode;
//         }

//         // Modified query to include deletion checks for all three modules and water tank start date
//         $query = "SELECT 
//                 CASE 
//                     WHEN p.visitorsid IS NOT NULL AND p.visitorsid != 0 THEN 'Visitors'
//                     WHEN p.watertankid IS NOT NULL AND p.watertankid != 0 THEN 'WaterTank'
//                     WHEN p.domestichelpid IS NOT NULL AND p.domestichelpid != 0 THEN 'DomesticHelp'
//                 END as module_type,
//                 p.visitorsid, p.watertankid, p.domestichelpid,
//                 p.passcode, p.qrcode, p.created_at, p.expires_at, p.is_verified,
//                 wt.wtend_date, wt.wtchoose_date,
//                 CASE 
//                     WHEN p.visitorsid IS NOT NULL THEN (SELECT deleted FROM vtiger_crmentity WHERE crmid = p.visitorsid)
//                     WHEN p.watertankid IS NOT NULL THEN (SELECT deleted FROM vtiger_crmentity WHERE crmid = p.watertankid)
//                     WHEN p.domestichelpid IS NOT NULL THEN (SELECT deleted FROM vtiger_crmentity WHERE crmid = p.domestichelpid)
//                 END as is_deleted
//             FROM vtiger_passcode p
//             LEFT JOIN vtiger_watertank wt ON p.watertankid = wt.watertankid
//             WHERE " . $whereClause;

//         $moduleQuery = $adb->pquery($query, $queryParams);

//         if ($adb->num_rows($moduleQuery) > 0) {
//             $moduleType = $adb->query_result($moduleQuery, 0, 'module_type');
//             $isDeleted = $adb->query_result($moduleQuery, 0, 'is_deleted');
            
//             // Check if the record is deleted
//             if ($isDeleted == 1) {
//                 $response->setError(106, "This passcode/QR code is no longer valid as the associated record has been deleted.");
//                 return $response;
//             }

//             $qrcodePath = $adb->query_result($moduleQuery, 0, 'qrcode');
//             $createdAt = $adb->query_result($moduleQuery, 0, 'created_at');
//             $expiresAt = $adb->query_result($moduleQuery, 0, 'expires_at');
//             $wtEndDate = $adb->query_result($moduleQuery, 0, 'wtend_date');
//             $wtChooseDate = $adb->query_result($moduleQuery, 0, 'wtchoose_date');
//             $isVerified = $adb->query_result($moduleQuery, 0, 'is_verified');
//             $storedPasscode = $adb->query_result($moduleQuery, 0, 'passcode');

//             // Get the appropriate ID based on module type
//             $entityId = '';
//             switch ($moduleType) {
//                 case 'Visitors':
//                     $entityId = '71x' . $adb->query_result($moduleQuery, 0, 'visitorsid');
//                     break;
//                 case 'WaterTank':
//                     $entityId = '76x' . $adb->query_result($moduleQuery, 0, 'watertankid');
//                     break;
//                 case 'DomesticHelp':
//                     $entityId = '93x' . $adb->query_result($moduleQuery, 0, 'domestichelpid');
//                     break;
//                 default:
//                     $response->setError(105, "Unable to determine module type");
//                     return $response;
//             }

//             // Check verification and expiration based on module type
//             if ($moduleType === 'WaterTank') {
//                 // NEW VALIDATION: Check if water tank service has started
//                 if ($this->isServiceNotStarted($wtChooseDate)) {
//                     $response->setError(107, "WaterTank service is not yet started as per start date");
//                     return $response;
//                 }
                
//                 if ($this->isPassedEndDate($wtEndDate)) {
//                     $response->setError(104, "This WaterTank record has passed its end date.");
//                     return $response;
//                 }
//             } else {
//                 if ($moduleType != 'DomesticHelp' && $moduleType != 'Visitors' && $isVerified) {
//                     $response->setError(103, "This passcode has already been verified.");
//                     return $response;
//                 }

//                 if (($moduleType === 'Visitors') && $this->isExpired($createdAt, $expiresAt)) {
//                     $response->setError(104, "This passcode has expired.");
//                     return $response;
//                 }
//             }

//             // Check QR code file for Visitors and WaterTank only
//             if (($moduleType === 'Visitors' || $moduleType === 'WaterTank' || $moduleType === 'DomesticHelp') && !empty($qrcodePath)) {
//                 if (!file_exists($this->getLocalPath($qrcodePath))) {
//                     $responseObject = [
//                         'passcode' => $storedPasscode,
//                         'qrcode_path' => $qrcodePath,
//                         'status' => 'QR Code Not Found'
//                     ];
//                     $response->setError(101, "QR Code not found");
//                     return $response;
//                 }
//             }

//             // Mark as verified (except for WaterTank)
//             if ($moduleType !== 'WaterTank') {
//                 $this->markAsVerified($storedPasscode);
//             }
            
//             $responseObject = [
//                 'passcode' => $storedPasscode,
//                 'status' => 'Valid'
//             ];

//             // Add module-specific information
//             switch ($moduleType) {
//                 case 'Visitors':
//                     $responseObject['visitorId'] = $entityId;
//                     $responseObject['module_name'] = 'Visitors';
//                     if (!empty($qrcodePath)) {
//                         $responseObject['qrcode_path'] = $qrcodePath;
//                     }
//                     break;
//                 case 'WaterTank':
//                     $responseObject['watertankid'] = $entityId;
//                     $responseObject['module_name'] = 'WaterTank';
//                     if (!empty($qrcodePath)) {
//                         $responseObject['qrcode_path'] = $qrcodePath;
//                     }
//                     break;
//                 case 'DomesticHelp':
//                     $responseObject['domesticHelpId'] = $entityId;
//                     $responseObject['module_name'] = 'DomesticHelp';
//                     break;
//             }

//             $response->setApiSucessMessage("Passcode verified successfully");
//             $response->setResult($responseObject);
//         } else {
//             $response->setError(102, "Invalid passcode or QR code");
//         }

//         return $response;
//     }

//     private function isExpired($createdAt, $expiresAt) {
//         $timezone = new DateTimeZone('Asia/Kolkata');
//         $currentTime = new DateTime('now', $timezone);
        
//         $expiryTime = DateTime::createFromFormat('Y-m-d H:i:s', $expiresAt, $timezone);
        
//         if (!$expiryTime) {
//             return true; // Treat as expired if date is invalid
//         }
        
//         return $currentTime > $expiryTime;
//     }

//     private function isPassedEndDate($endDate) {
//         if (empty($endDate)) {
//             return false; // If no end date is set, consider it as not expired
//         }

//         $timezone = new DateTimeZone('Asia/Kolkata');
//         $currentTime = new DateTime('now', $timezone);
        
//         $endDateTime = DateTime::createFromFormat('Y-m-d', $endDate, $timezone);
        
//         if (!$endDateTime) {
//             return false; // If date is invalid, consider it as not expired
//         }
        
//         // Set the time to end of day (23:59:59)
//         $endDateTime->setTime(23, 59, 59);
        
//         return $currentTime > $endDateTime;
//     }

//     // NEW METHOD: Check if water tank service has not started yet
//     private function isServiceNotStarted($startDate) {
//         if (empty($startDate)) {
//             return false; // If no start date is set, allow verification
//         }
        
//         $timezone = new DateTimeZone('Asia/Kolkata');
//         $currentDate = new DateTime('now', $timezone);
//         $serviceStartDate = DateTime::createFromFormat('Y-m-d', $startDate, $timezone);
        
//         if (!$serviceStartDate) {
//             return false; // If date is invalid, allow verification
//         }
        
//         // Reset time to compare only dates
//         $currentDate->setTime(0, 0, 0);
//         $serviceStartDate->setTime(0, 0, 0);
        
//         return $currentDate < $serviceStartDate; // Returns true if service hasn't started yet
//     }

//     private function markAsVerified($passcode) {
//         global $adb;
//         $adb->pquery(
//             "UPDATE vtiger_passcode SET is_verified = 1 WHERE passcode = ?",
//             array($passcode)
//         );
//     }

//     private function getLocalPath($url) {
//         global $root_directory;

//         $basePath = rtrim($root_directory, '/'); 

//         $relativePath = parse_url($url, PHP_URL_PATH);

//         $relativePath = preg_replace('/^.*?\/passcodeqr\//', 'passcodeqr/', $relativePath);
    
//         return $basePath . '/' . $relativePath;
//     }
// }



class Mobile_WS_DemostichelpPasscodeVerificaion extends Mobile_WS_Controller {
    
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

        // Extract passcode from QR code if only QR code is provided
        if (empty($passcode) && !empty($qrcode)) {
            $parsedUrl = parse_url($qrcode);
            $path = pathinfo($parsedUrl['path']);
            $passcode = str_replace(['qr_', '.png'], '', $path['basename']);
        }

        // Build the WHERE clause based on available parameters
        $whereClause = "p.passcode = ?";
        $queryParams = array($passcode);

        if (!empty($qrcode)) {
            $whereClause .= " OR p.qrcode = ?";
            $queryParams[] = $qrcode;
        }

        // Modified query to include deletion checks for all three modules and water tank start date and status
        $query = "SELECT 
                CASE 
                    WHEN p.visitorsid IS NOT NULL AND p.visitorsid != 0 THEN 'Visitors'
                    WHEN p.watertankid IS NOT NULL AND p.watertankid != 0 THEN 'WaterTank'
                    WHEN p.domestichelpid IS NOT NULL AND p.domestichelpid != 0 THEN 'DomesticHelp'
                END as module_type,
                p.visitorsid, p.watertankid, p.domestichelpid,
                p.passcode, p.qrcode, p.created_at, p.expires_at, p.is_verified,
                wt.wtend_date, wt.wtchoose_date, wt.wt_statusinfo,
                CASE 
                    WHEN p.visitorsid IS NOT NULL THEN (SELECT deleted FROM vtiger_crmentity WHERE crmid = p.visitorsid)
                    WHEN p.watertankid IS NOT NULL THEN (SELECT deleted FROM vtiger_crmentity WHERE crmid = p.watertankid)
                    WHEN p.domestichelpid IS NOT NULL THEN (SELECT deleted FROM vtiger_crmentity WHERE crmid = p.domestichelpid)
                END as is_deleted
            FROM vtiger_passcode p
            LEFT JOIN vtiger_watertank wt ON p.watertankid = wt.watertankid
            WHERE " . $whereClause;

        $moduleQuery = $adb->pquery($query, $queryParams);

        if ($adb->num_rows($moduleQuery) > 0) {
            $moduleType = $adb->query_result($moduleQuery, 0, 'module_type');
            $isDeleted = $adb->query_result($moduleQuery, 0, 'is_deleted');
            
            // Check if the record is deleted
            if ($isDeleted == 1) {
                $response->setError(106, "This passcode/QR code is no longer valid as the associated record has been deleted.");
                return $response;
            }

            $qrcodePath = $adb->query_result($moduleQuery, 0, 'qrcode');
            $createdAt = $adb->query_result($moduleQuery, 0, 'created_at');
            $expiresAt = $adb->query_result($moduleQuery, 0, 'expires_at');
            $wtEndDate = $adb->query_result($moduleQuery, 0, 'wtend_date');
            $wtChooseDate = $adb->query_result($moduleQuery, 0, 'wtchoose_date');
            $wtStatusInfo = $adb->query_result($moduleQuery, 0, 'wt_statusinfo');
            $isVerified = $adb->query_result($moduleQuery, 0, 'is_verified');
            $storedPasscode = $adb->query_result($moduleQuery, 0, 'passcode');

            // Get the appropriate ID based on module type
            $entityId = '';
            switch ($moduleType) {
                case 'Visitors':
                    $entityId = '71x' . $adb->query_result($moduleQuery, 0, 'visitorsid');
                    break;
                case 'WaterTank':
                    $entityId = '76x' . $adb->query_result($moduleQuery, 0, 'watertankid');
                    break;
                case 'DomesticHelp':
                    $entityId = '93x' . $adb->query_result($moduleQuery, 0, 'domestichelpid');
                    break;
                default:
                    $response->setError(105, "Unable to determine module type");
                    return $response;
            }

            // Check verification and expiration based on module type
            if ($moduleType === 'WaterTank') {
                // NEW VALIDATION: Check if water tank is cancelled
                if ($this->isWaterTankCancelled($wtStatusInfo)) {
                    $response->setError(108, "Water Tanker is cancelled");
                    return $response;
                }
                
                // NEW VALIDATION: Check if water tank service has started
                if ($this->isServiceNotStarted($wtChooseDate)) {
                    $response->setError(107, "WaterTank service is not yet started as per start date");
                    return $response;
                }
                
                if ($this->isPassedEndDate($wtEndDate)) {
                    $response->setError(104, "This WaterTank record has passed its end date.");
                    return $response;
                }
            } else {
                if ($moduleType != 'DomesticHelp' && $moduleType != 'Visitors' && $isVerified) {
                    $response->setError(103, "This passcode has already been verified.");
                    return $response;
                }

                if (($moduleType === 'Visitors') && $this->isExpired($createdAt, $expiresAt)) {
                    $response->setError(104, "This passcode has expired.");
                    return $response;
                }
            }

            // Check QR code file for Visitors and WaterTank only
            if (($moduleType === 'Visitors' || $moduleType === 'WaterTank' || $moduleType === 'DomesticHelp') && !empty($qrcodePath)) {
                if (!file_exists($this->getLocalPath($qrcodePath))) {
                    $responseObject = [
                        'passcode' => $storedPasscode,
                        'qrcode_path' => $qrcodePath,
                        'status' => 'QR Code Not Found'
                    ];
                    $response->setError(101, "QR Code not found");
                    return $response;
                }
            }

            // Mark as verified (except for WaterTank)
            if ($moduleType !== 'WaterTank') {
                $this->markAsVerified($storedPasscode);
            }
            
            $responseObject = [
                'passcode' => $storedPasscode,
                'status' => 'Valid'
            ];

            // Add module-specific information
            switch ($moduleType) {
                case 'Visitors':
                    $responseObject['visitorId'] = $entityId;
                    $responseObject['module_name'] = 'Visitors';
                    if (!empty($qrcodePath)) {
                        $responseObject['qrcode_path'] = $qrcodePath;
                    }
                    break;
                case 'WaterTank':
                    $responseObject['watertankid'] = $entityId;
                    $responseObject['module_name'] = 'WaterTank';
                    if (!empty($qrcodePath)) {
                        $responseObject['qrcode_path'] = $qrcodePath;
                    }
                    break;
                case 'DomesticHelp':
                    $responseObject['domesticHelpId'] = $entityId;
                    $responseObject['module_name'] = 'DomesticHelp';
                    break;
            }

            $response->setApiSucessMessage("Passcode verified successfully");
            $response->setResult($responseObject);
        } else {
            $response->setError(102, "Invalid passcode or QR code");
        }

        return $response;
    }

    private function isExpired($createdAt, $expiresAt) {
        $timezone = new DateTimeZone('Asia/Kolkata');
        $currentTime = new DateTime('now', $timezone);
        
        $expiryTime = DateTime::createFromFormat('Y-m-d H:i:s', $expiresAt, $timezone);
        
        if (!$expiryTime) {
            return true; // Treat as expired if date is invalid
        }
        
        return $currentTime > $expiryTime;
    }

    private function isPassedEndDate($endDate) {
        if (empty($endDate)) {
            return false; // If no end date is set, consider it as not expired
        }

        $timezone = new DateTimeZone('Asia/Kolkata');
        $currentTime = new DateTime('now', $timezone);
        
        $endDateTime = DateTime::createFromFormat('Y-m-d', $endDate, $timezone);
        
        if (!$endDateTime) {
            return false; // If date is invalid, consider it as not expired
        }
        
        // Set the time to end of day (23:59:59)
        $endDateTime->setTime(23, 59, 59);
        
        return $currentTime > $endDateTime;
    }

    // NEW METHOD: Check if water tank service has not started yet
    private function isServiceNotStarted($startDate) {
        if (empty($startDate)) {
            return false; // If no start date is set, allow verification
        }
        
        $timezone = new DateTimeZone('Asia/Kolkata');
        $currentDate = new DateTime('now', $timezone);
        $serviceStartDate = DateTime::createFromFormat('Y-m-d', $startDate, $timezone);
        
        if (!$serviceStartDate) {
            return false; // If date is invalid, allow verification
        }
        
        // Reset time to compare only dates
        $currentDate->setTime(0, 0, 0);
        $serviceStartDate->setTime(0, 0, 0);
        
        return $currentDate < $serviceStartDate; // Returns true if service hasn't started yet
    }

    // NEW METHOD: Check if water tank is cancelled
    private function isWaterTankCancelled($statusInfo) {
        if (empty($statusInfo)) {
            return false; // If no status info is set, allow verification
        }
        
        // Check if status contains 'cancel' or 'cancelled' (case-insensitive)
        return (stripos($statusInfo, 'Canceled') !== false);
    }

    private function markAsVerified($passcode) {
        global $adb;
        $adb->pquery(
            "UPDATE vtiger_passcode SET is_verified = 1 WHERE passcode = ?",
            array($passcode)
        );
    }

    private function getLocalPath($url) {
        global $root_directory;

        $basePath = rtrim($root_directory, '/'); 

        $relativePath = parse_url($url, PHP_URL_PATH);

        $relativePath = preg_replace('/^.*?\/passcodeqr\//', 'passcodeqr/', $relativePath);
    
        return $basePath . '/' . $relativePath;
    }
}