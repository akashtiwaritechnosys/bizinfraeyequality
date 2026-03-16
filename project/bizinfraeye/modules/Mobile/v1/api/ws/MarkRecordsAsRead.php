<?php
class Mobile_WS_MarkRecordsAsRead extends Mobile_WS_Controller {
    
    public function process(Mobile_API_Request $request) {
            global $adb,$current_user;
        $response = new Mobile_API_Response();
        
        $module = $request->get('module');
        $recordId = $request->get('record');
        $userId = $current_user-> id;
        
        if (empty($module)) {
            $response->setError(100, "Module name is missing");
            return $response;
        }
        
        if (empty($recordId)) {
            $response->setError(101, "Record ID is missing");
            return $response;
        }
        
        // Clean the record ID (remove the module prefix if present)
        $recordId = preg_replace('/^\d+x/', '', $recordId);
        
        
        // Mark the record as read
        if ($module === 'HelpDesk') {
            $updateQuery = "UPDATE vtiger_troubletickets SET tic_isread = 1 WHERE ticketid = ?";
            $result = $adb->pquery($updateQuery, array($recordId));
            
            if (!$result) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(102, "Failed to update record: " . $errorMessage);
                return $response;
            }
        } 
        else if ($module === 'Notice') {
            // For Notice module, we need to update the notice_isread field
            $updateQuery = "UPDATE vtiger_notice SET notice_isread = 1 WHERE noticeid = ?";
            $result = $adb->pquery($updateQuery, array($recordId));
            
            if (!$result) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(102, "Failed to update record: " . $errorMessage);
                return $response;
            }
        }
        else {
            $response->setError(103, "Module not supported for read status update");
            return $response;
        }
        
        // Get updated unread count
        $unreadCount = $this->getUnreadCount($module, $userId);
        
        $response->setResult(array(
            'success' => true,
            'module' => $module,
            'record_id' => $recordId,
            'unread_count' => $unreadCount
        ));
        
        $response->setApiSucessMessage('Successfully marked record as read');
        return $response;
    }
    
    /**
     * Get unread count for a module
     * 
     * @param string $module Module name
     * @param string $userId User ID
     * @return int Unread count
     */
    private function getUnreadCount($module, $userId) {
        global $adb;
        
        if ($module === 'HelpDesk') {
            $unreadCountQuery = "SELECT COUNT(*) AS unreadcount 
                                FROM vtiger_crmentity c
                                LEFT JOIN vtiger_troubletickets t ON c.crmid = t.ticketid
                                WHERE c.setype = ? 
                                AND c.deleted = 0
                                AND (t.tic_isread = 0 OR t.tic_isread IS NULL)";
            $params = array($module);
            
            // If user ID is provided, filter by assigned user
            if (!empty($userId)) {
                $unreadCountQuery .= " AND (c.smownerid = ?)";
                $params[] = $userId;
            }
            
            $result = $adb->pquery($unreadCountQuery, $params);
            
            if ($result && $adb->num_rows($result) > 0) {
                return $adb->query_result($result, 0, 'unreadcount');
            }
        } 
        else if ($module === 'Notice') {
            $unreadCountQuery = "SELECT COUNT(*) AS unreadcount 
                                FROM vtiger_crmentity c
                                LEFT JOIN vtiger_notice n ON c.crmid = n.noticeid
                                WHERE c.setype = ? 
                                AND c.deleted = 0
                                AND (n.notice_isread = 0 OR n.notice_isread IS NULL)";
            $params = array($module);
            
            // If user ID is provided, filter by relevant user criteria
            if (!empty($userId)) {
                $unreadCountQuery .= " AND (c.smownerid = ?)";
                $params[] = $userId;
            }
            
            $result = $adb->pquery($unreadCountQuery, $params);
            
            if ($result && $adb->num_rows($result) > 0) {
                return $adb->query_result($result, 0, 'unreadcount');
            }
        }
        
        return 0;
    }
    
    /**
     * Mark all records as read for a module and user
     * 
     * @param string $module Module name
     * @param string $userId User ID
     * @return bool Success status
     */
    public function markAllAsRead(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        
        $module = $request->get('module');
        $userId = $request->get('user_id');
        
        if (empty($module)) {
            $response->setError(100, "Module name is missing");
            return $response;
        }
        
        global $adb;
        
        // Mark all records as read for the user
        if ($module === 'HelpDesk') {
            $updateQuery = "UPDATE vtiger_troubletickets t 
                           JOIN vtiger_crmentity c ON t.ticketid = c.crmid 
                           SET t.tic_isread = 1 
                           WHERE c.setype = ? AND c.deleted = 0";
            $params = array($module);
            
            // If user ID is provided, filter by assigned user
            if (!empty($userId)) {
                $updateQuery .= " AND (c.smownerid = ? )";
                $params[] = $userId;
            }
            
            $result = $adb->pquery($updateQuery, $params);
            
            if (!$result) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(102, "Failed to update records: " . $errorMessage);
                return $response;
            }
        } 
        else if ($module === 'Notice') {
            $updateQuery = "UPDATE vtiger_notice n 
                           JOIN vtiger_crmentity c ON n.noticeid = c.crmid 
                           SET n.notice_isread = 1 
                           WHERE c.setype = ? AND c.deleted = 0";
            $params = array($module);
            
            // If user ID is provided, filter by relevant user criteria
            if (!empty($userId)) {
                $updateQuery .= " AND (c.smownerid = ? )";
                $params[] = $userId;
            }
            
            $result = $adb->pquery($updateQuery, $params);
            
            if (!$result) {
                $errorMessage = $adb->database->ErrorMsg();
                $response->setError(102, "Failed to update records: " . $errorMessage);
                return $response;
            }
        }
        else {
            $response->setError(103, "Module not supported for read status update");
            return $response;
        }
        
        $response->setResult(array(
            'success' => true,
            'module' => $module,
            'unread_count' => 0
        ));
        
        $response->setApiSucessMessage('Successfully marked all records as read');
        return $response;
    }
}