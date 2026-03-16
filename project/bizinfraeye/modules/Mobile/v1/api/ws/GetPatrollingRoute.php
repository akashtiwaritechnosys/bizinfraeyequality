<?php


class Mobile_WS_GetPatrollingRoute extends Mobile_WS_Controller {

    public function process(Mobile_API_Request $request) {
        $current_user = $this->getActiveUser();
        $response = new Mobile_API_Response();
        
        try {
            $patrolData = $this->getPatrolRouteData();
            
            if (!$patrolData) {
                $response->setError(1002, 'Patrol route not found');
                return $response;
            }
            
            error_log("Processing patrol route for user ID: " . $current_user->id);

            $currentPatrolId = $this->getCurrentActivePatrol($patrolData['patrollingrouteid']);
            
            // Only add the prefix if we actually have a patrol ID
            $currentPatrolIdWithPrefix = $currentPatrolId ? '156x'.$currentPatrolId : '';
            
            $patrolData['current_patrol_id'] = $currentPatrolIdWithPrefix ? $currentPatrolIdWithPrefix : '';
            
            $patrolData['lineItems'] = $this->getPatrolLineItems($current_user->id, $currentPatrolIdWithPrefix);
            
            if ($currentPatrolId) {
                // Already have the numeric ID, no need to extract
                $patrolData['patrol_pic'] = $this->getPatrolAttachmentsForSpecificPatrol($currentPatrolId);
            } else {
                $patrolData['patrol_pic'] = array();
            }
            
            $response->setResult(array(
                'success' => true,
                'patrolRoute' => $patrolData
            ));
            $response->setApiSucessMessage('Successfully Fetched Data');
            
        } catch (Exception $e) {
            error_log("Error in GetPatrollingRoute: " . $e->getMessage());
            $response->setError(1003, 'Failed to retrieve patrol route: ' . $e->getMessage());
        }
        
        return $response;
    }
    
    private function getCurrentActivePatrol($routeId) {
        global $adb;
        
        $query = "SELECT vp.patrollingid 
                 FROM vtiger_patrolling vp
                 INNER JOIN vtiger_crmentity ce ON ce.crmid = vp.patrollingid
                 WHERE vp.patrolling_route = ? 
                 AND vp.patrolling_status != 'Completed'
                 AND ce.deleted = 0
                 ORDER BY ce.createdtime DESC
                 LIMIT 1";
                 
        $result = $adb->pquery($query, array($routeId));
        
        if ($adb->num_rows($result) > 0) {
            $row = $adb->fetch_array($result);
            error_log("Found current active patrol ID: " . $row['patrollingid'] . " for route ID: " . $routeId);
            return $row['patrollingid'];
        }
        
        error_log("No active patrol found for route ID: " . $routeId);
        return null;
    }
    
    private function getPatrolRouteData() {
        global $adb;
        
        // Query to fetch patrol route data
        $query = "SELECT pr.patrollingrouteid, pr.route_no, pr.route_name, pr.route_status, pr.route_desc,
                  ce.createdtime, ce.modifiedtime
                  FROM vtiger_patrollingroute pr
                  INNER JOIN vtiger_crmentity ce ON ce.crmid = pr.patrollingrouteid
                  LEFT JOIN vtiger_users u ON u.id = ce.smcreatorid
                  WHERE ce.deleted = 0";
        
        $result = $adb->pquery($query, array());
        
        if ($adb->num_rows($result) === 0) {
            return null;
        }
        
        $row = $adb->fetch_array($result);
        
        // Format dates
        $serverTimezone = new DateTimeZone('UTC');
        $targetTimezone = new DateTimeZone('Asia/Kolkata');
        
        $createdTime = '';
        $modifiedTime = '';
        
        if (!empty($row['createdtime'])) {
            $dateObj = DateTime::createFromFormat('Y-m-d H:i:s', $row['createdtime'], $serverTimezone);
            if ($dateObj) {
                $dateObj->sub(new DateInterval('PT6H'));
                $dateObj->setTimezone($targetTimezone);
                $createdTime = $dateObj->format('d M Y | h:i A');
            }
        }
        
        if (!empty($row['modifiedtime'])) {
            $dateObj = DateTime::createFromFormat('Y-m-d H:i:s', $row['modifiedtime'], $serverTimezone);
            if ($dateObj) {
                $dateObj->sub(new DateInterval('PT6H'));
                $dateObj->setTimezone($targetTimezone);
                $modifiedTime = $dateObj->format('d M Y | h:i A');
            }
        }
        
        return array(
            'id' => '157x' . $row['patrollingrouteid'], 
            'patrollingrouteid' => $row['patrollingrouteid'],
            'route_no' => $row['route_no'],
            'route_name' => $row['route_name'],
            'route_status' => $row['route_status'],
            'route_desc' => $row['route_desc'],
            'createdtime' => $createdTime,
            'modifiedtime' => $modifiedTime
        );
    }
    
    private function getPatrolLineItems($userId, $currentPatrolId) {
        global $adb;
        
        $today = date('Y-m-d');
        
        $query = "SELECT id, lineitem_id, location_name, lat, longitude 
                 FROM vtiger_pm_schedule 
                 ORDER BY lineitem_id ASC";
                 
        $result = $adb->pquery($query, array());
        
        $lineItems = array();
        
        while ($row = $adb->fetch_array($result)) {
            // For each location, check if it has been scanned today by this user
            // Pass the current active patrol ID to only check scans related to active patrol
            $scannedData = $this->getScannedInfo($row['location_name'], $userId, $today, $currentPatrolId);
            
            $lineItems[] = array(
                'lineitem_id' => $row['lineitem_id'],
                'location_name' => $row['location_name'],
                'latitude' => $row['lat'],
                'longitude' => $row['longitude'],
                'is_scanned' => $scannedData['is_scanned'],
                'last_scanned_time' => $scannedData['last_scanned_time'],
                'scan_count' => $scannedData['scan_count']
            );
        }
        
        // Log for debugging
        error_log("Patrol Line Items with scan status: " . print_r($lineItems, true));
        
        return $lineItems;
    }
    
    private function getScannedInfo($locationName, $userId, $date, $currentPatrolId) {
        global $adb;
        
        $todayFormatted = date('Y-m-d');
        $todayAlternateFormat = date('d/m/Y');
        
        // Debug log
        error_log("Checking scan status for location: $locationName, user: $userId, date formats: $todayFormatted, $todayAlternateFormat, patrol ID: $currentPatrolId");
        
        // If there's no active patrol, all locations should be marked as not scanned
        if (!$currentPatrolId) {
            error_log("No active patrol - marking location $locationName as not scanned");
            return array(
                'is_scanned' => false,
                'last_scanned_time' => '',
                'scan_count' => 0
            );
        }
        
        // Extract just the numeric ID part if currentPatrolId has a prefix
        $numericPatrolId = preg_replace('/^156x/', '', $currentPatrolId);
        
        // Check if the patrol is still active
        $patrolStatusQuery = "SELECT patrolling_status 
                             FROM vtiger_patrolling 
                             WHERE patrollingid = ?";
        
        $patrolStatusResult = $adb->pquery($patrolStatusQuery, array($numericPatrolId));
        
        // If patrol doesn't exist or is not active (completed), return false for is_scanned
        if ($adb->num_rows($patrolStatusResult) == 0) {
            error_log("Patrol ID $numericPatrolId not found - marking location $locationName as not scanned");
            return array(
                'is_scanned' => false,
                'last_scanned_time' => '',
                'scan_count' => 0
            );
        }
        
        $patrolStatusRow = $adb->fetch_array($patrolStatusResult);
        if ($patrolStatusRow['patrolling_status'] == 'Completed') {
            error_log("Patrol ID $numericPatrolId is already completed - marking location $locationName as not scanned");
            return array(
                'is_scanned' => false,
                'last_scanned_time' => '',
                'scan_count' => 0
            );
        }
        
        $debugQuery = "SELECT scannerid, smownerid, location_name, scanned_date, patrollingid 
                      FROM vtiger_scanner 
                      INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_scanner.scannerid
                      WHERE location_name = '$locationName' 
                      AND vtiger_crmentity.deleted = 0";
        
        $debugResult = $adb->pquery($debugQuery, array());
        if ($adb->num_rows($debugResult) > 0) {
            error_log("Found some scanner records for location $locationName:");
            while ($debugRow = $adb->fetch_array($debugResult)) {
                error_log(print_r($debugRow, true));
            }
        } else {
            error_log("No scanner records found for location $locationName");
        }
        
        // Modified query to include patrollingid filter
        $query = "SELECT scanned_time, COUNT(*) as scan_count 
                 FROM vtiger_scanner 
                 INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_scanner.scannerid
                 WHERE location_name = ? 
                 AND (scanned_date = ? OR scanned_date = ?)
                 AND patrollingid = ?
                 AND vtiger_crmentity.deleted = 0";
                 
        $result = $adb->pquery($query, array(
            $locationName, 
            $todayFormatted, 
            $todayAlternateFormat,
            $numericPatrolId
        ));
        
        if ($adb->num_rows($result) > 0) {
            $row = $adb->fetch_array($result);
            $scanCount = (int)$row['scan_count'];
            $isScanned = ($scanCount > 0);
            
            error_log("Location $locationName scan_count for patrol $numericPatrolId: $scanCount");
            
            // Get the last scanned time if available
            $lastTimeQuery = "SELECT scanned_time 
                             FROM vtiger_scanner 
                             INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_scanner.scannerid
                             WHERE location_name = ? 
                             AND (scanned_date = ? OR scanned_date = ?)
                             AND patrollingid = ?
                             AND vtiger_crmentity.deleted = 0
                             ORDER BY scannerid DESC 
                             LIMIT 1";
                             
            $lastTimeResult = $adb->pquery($lastTimeQuery, array(
                $locationName, 
                $todayFormatted, 
                $todayAlternateFormat,
                $numericPatrolId
            ));
            
            $lastScannedTime = '';
            
            if ($adb->num_rows($lastTimeResult) > 0) {
                $lastTimeRow = $adb->fetch_array($lastTimeResult);
                $lastScannedTime = $lastTimeRow['scanned_time'];
                
                if (!empty($lastScannedTime)) {
                    $timeObj = DateTime::createFromFormat('H:i:s', $lastScannedTime);
                    if (!$timeObj) {
                        $timeObj = DateTime::createFromFormat('H:i', $lastScannedTime);
                    }
                    if ($timeObj) {
                        $lastScannedTime = $timeObj->format('h:i A');
                    }
                }
                
                error_log("Last scanned time for $locationName in patrol $numericPatrolId: $lastScannedTime");
            }
            
            return array(
                'is_scanned' => $isScanned,
                'last_scanned_time' => $lastScannedTime,
                'scan_count' => $scanCount
            );
        }
        
        error_log("No scans found for location $locationName in patrol $numericPatrolId today");
        
        return array(
            'is_scanned' => false,
            'last_scanned_time' => '',
            'scan_count' => 0
        );
    }
    
    private function getPatrolAttachmentsForSpecificPatrol($patrollingId) {
        global $adb, $site_URL;
        
        error_log("Getting attachments for specific patrol ID: $patrollingId");
        
        $attachments = array();
        
        $attachmentQuery = "SELECT at.attachmentsid, at.path, at.name, at.storedname, at.subject 
                           FROM vtiger_seattachmentsrel rel
                           INNER JOIN vtiger_attachments at ON at.attachmentsid = rel.attachmentsid
                           WHERE rel.crmid = ?";
        
        $attachmentResult = $adb->pquery($attachmentQuery, array($patrollingId));
        
        while ($attachmentRow = $adb->fetch_array($attachmentResult)) {
            $attachmentsid = $attachmentRow['attachmentsid'];
            $path = $attachmentRow['path'];
            $storedname = $attachmentRow['storedname'];
            $name = $attachmentRow['name'];
            
            $imageUrl = $site_URL . '/' . $path . $attachmentsid . '_' . $storedname;
            
            $attachment = array(
                "urlpath" => $imageUrl,
                "loadimage" => "",
                "name" => $name,
                "attachmentsid" => $attachmentsid
            );
            
            $attachments[] = $attachment;
            
            error_log("Added attachment for patrol $patrollingId: " . print_r($attachment, true));
        }
        
        return $attachments;
    }
    
}