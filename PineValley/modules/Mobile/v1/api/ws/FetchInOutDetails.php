<?php
include_once 'include/Webservices/Retrieve.php';

class Mobile_WS_FetchInOutDetails extends Mobile_WS_Controller {
    
    public function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        global $adb;
        
        try {
            $recordid = $request->get('recordid'); 
            $module = $request->get('module');     
            
            // Default to today's date if not provided
            $selected_date = $request->get('selected_date') ?: date('Y-m-d');

            if (empty($recordid) || empty($module)) {
                throw new Exception('Missing required parameters: recordid or module');
            }

            $recordParts = explode('x', $recordid);
            if (count($recordParts) !== 2) {
                throw new Exception('Invalid recordid format. Use tabid+xentityid.');
            }
            $xentityid = $recordParts[1];

            $moduleFieldMap = [
                'DomesticHelp' => 'domestichelpid',
                'WaterTank' => 'watertankid',
                'Visitors' => 'visitorsid',
                'DeliveryApproval' => 'deliveryapprovalid'
            ];

            if (!isset($moduleFieldMap[$module])) {
                throw new Exception("Unsupported module: $module");
            }

            $moduleField = $moduleFieldMap[$module];

            $query = "SELECT 
                        vi.inoutid,
                        vi.inout_day,
                        vi.inout_date,
                        vi.inout_allow_in_time,
                        vi.inout_allow_out_time,
                        vi.inout_duration,
                        vi.inout_image
                    FROM vtiger_inout vi
                    INNER JOIN vtiger_crmentity vc ON vc.crmid = vi.inoutid
                    WHERE 
                        vc.deleted = 0 AND 
                        vi.{$moduleField} = ? AND 
                        DATE(vi.inout_date) = ?
                    ORDER BY vi.inout_allow_in_time ASC";

            $result = $adb->pquery($query, [$xentityid, $selected_date]);

            if (!$result) {
                throw new Exception("Database query failed");
            }

            $inoutDetails = [];
            $totalDurationMinutes = 0; 

            while ($row = $adb->fetch_array($result)) {
                $allowInTimeFormatted = $row['inout_allow_in_time'] ? date('h:i A', strtotime($row['inout_allow_in_time'])) : null;
                $allowOutTimeFormatted = $row['inout_allow_out_time'] ? date('h:i A', strtotime($row['inout_allow_out_time'])) : null;
                
                $duration = $row['inout_duration']; 
                if (!empty($duration)) {
                    $totalDurationMinutes += $this->parseDurationToMinutes($duration);
                }

                $attachments = $this->getAttachments($row['inoutid']);

                $inoutDetails[] = [
                    'inout_id' => '95x' .$row['inoutid'],
                    'inout_day' => $row['inout_day'],
                    'inout_date' => date('Y-m-d', strtotime($row['inout_date'])),
                    'allow_in_time' => $allowInTimeFormatted,
                    'allow_out_time' => $allowOutTimeFormatted,
                    'duration' => $row['inout_duration'],
                    'inout_image' => !empty($attachments) ? $attachments : null
                ];
            }

            // Total office hours in minutes (8 hours)
            $totalOfficeHoursMinutes = 8 * 60;

            // Calculate remaining work minutes
            $remainingWorkMinutes = max(0, $totalOfficeHoursMinutes - $totalDurationMinutes);
            $remainingWorkHours = floor($remainingWorkMinutes / 60);
            $remainingWorkMinutes = $remainingWorkMinutes % 60;

            // Format remaining work hours
            $remainingWorkFormatted = sprintf('%02d:%02d', $remainingWorkHours, $remainingWorkMinutes);

            if (empty($inoutDetails)) {
                $response->setResult([
                    'statuscode' => 2,
                    'statusMessage' => 'No records found for today',
                    'inout_details' => [],
                    // 'total_work_duration' => '00:00',
                    // 'remaining_work_hours' => sprintf('%02d:%02d', 8, 0) 
                ]);
            } else {
                $response->setResult([
                    'statuscode' => 0,
                    'statusMessage' => 'Success',
                    'inout_details' => $inoutDetails,
                    // 'total_work_duration' => sprintf('%02d:%02d', floor($totalDurationMinutes / 60), $totalDurationMinutes % 60),
                    // 'remaining_work_hours' => $remainingWorkFormatted
                ]);
            }
            $response->setApiSucessMessage('Successfully Fetched Data');
            return $response;

        } catch (Exception $e) {
            error_log("FetchInOutDetails Error: " . $e->getMessage());
            
            $errorResponse = new Mobile_API_Response();
            $errorResponse->setResult([
                'statuscode' => 1,
                'statusMessage' => $e->getMessage(),
                'inout_details' => []
            ]);
            return $errorResponse;
        }
    }

    private function parseDurationToMinutes($duration) {
        $minutes = 0;

        if (strpos($duration, 'hr') !== false) {
            preg_match('/(\d+)\s*hr/', $duration, $matches);
            if (!empty($matches[1])) {
                $minutes += $matches[1] * 60;
            }
        }

        if (strpos($duration, 'min') !== false) {
            preg_match('/(\d+)\s*min/', $duration, $matches);
            if (!empty($matches[1])) {
                $minutes += $matches[1];
            }
        }

        return $minutes;
    }

    private function getAttachments($id) {
        global $adb, $site_URL;
        
        $attachments = array();
        
        $attachmentResult = $adb->pquery(
            'SELECT attachmentsid FROM vtiger_seattachmentsrel WHERE crmid = ?',
            array($id)
        );
        
        if ($adb->num_rows($attachmentResult) > 0) {
            for ($i = 0; $i < $adb->num_rows($attachmentResult); $i++) {
                $attachmentsid = $adb->query_result($attachmentResult, $i, 'attachmentsid');
                
                $attachmentDetailsResult = $adb->pquery(
                    'SELECT path, storedname, subject FROM vtiger_attachments WHERE attachmentsid = ?',
                    array($attachmentsid)
                );
                
                if ($adb->num_rows($attachmentDetailsResult) > 0) {
                    $path = $adb->query_result($attachmentDetailsResult, 0, 'path');
                    $storedname = $adb->query_result($attachmentDetailsResult, 0, 'storedname');
                    $subject = $adb->query_result($attachmentDetailsResult, 0, 'subject');
                    
                    if (stripos($subject, 'inout_image') !== false) {  
                        $doc_url = $site_URL . '/' . $path . '/' . $attachmentsid . '_' . $storedname;
                        $attachments[] = $doc_url;
                    }
                }
            }
        }
        
        return $attachments;
    }
}
?>
