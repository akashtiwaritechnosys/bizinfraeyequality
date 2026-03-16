<?php
class Mobile_WS_ModuleRecordDetails extends Mobile_WS_Controller {
    
    private $mainApiUrl = 'https://api.bizinfratech.in/bizinfraeyequality/modules/Mobile/v1/GetRecordDetail';
    private $accessToken = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyaWQiOiIxIn0.NFdhvfey2tJKyRcFEWFzYKQ6zGB1D-aSIKEnrR4Om0A';
    private $userUniqueId = '1';

    function process(Mobile_API_Request $request) {
        global $log;
        
        try {
            $response = new Mobile_API_Response();
            
            // Get and validate module name
            $module = $request->get('module');
            $record = $request->get('record');
            if (empty($module) ) {
                throw new Exception('Module name is required');
            } 
            if (empty($record) ) {
                throw new Exception('Record Id is required');
            }
    
            // Fetch records from main CRM
            $records = $this->fetchModuleRecordDetails($module,$record);
    
            $response->setResult($records);
            $response->setApiSucessMessage('Successfully Fetched Data');
    
        } catch (Exception $e) {
            $log->error("Error fetching records: " . $e->getMessage());
            $response->setError($e->getCode() ?: 500, $e->getMessage());
        }
    
        return $response;
    }
    
    private function fetchModuleRecordDetails($module,$record) {
        global $log;
    
        $curl = curl_init();
    
        curl_setopt_array($curl, [
            CURLOPT_URL => $this->mainApiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'access_token' => $this->accessToken,
                'useruniqueid' => $this->userUniqueId,
                'module' => $module,
                'record' => $record
            ],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 30,
            CURLOPT_HEADER => false
        ]);
    
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_errno($curl);
        $curlErrorMessage = curl_error($curl);
    
        curl_close($curl);
    
        if ($curlError) {
            throw new Exception(sprintf(
                "API Connection failed (Error #%d): %s",
                $curlError,
                $curlErrorMessage
            ), 500);
        }
    
        if ($httpCode !== 200) {
            throw new Exception(sprintf(
                "API Error: Received status code %d\nResponse: %s",
                $httpCode,
                $response
            ), $httpCode);
        }
    
        $decodedResponse = json_decode($response, true);
    
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Invalid JSON response from API');
        }
    
        // Extract only statuscode and records
        return $decodedResponse['data'];
    }
    

    function requireLogin() {
        return false;
    }
}