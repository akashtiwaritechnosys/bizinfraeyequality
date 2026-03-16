<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// class Mobile_WS_GetPincodeInfo extends Mobile_WS_Controller {
//     function requireLogin() {
//         return false;
//     }
    
//     function process(Mobile_API_Request $request) {
//         $response = new Mobile_API_Response();
//         $pincode = $request->get('pincode');
//         global $pincodeDatabaseName, $pincodeDatabaseUser, $pincodeDatabaseNamePassword;
        
//         // Establish database connection
//         $connection = mysqli_connect("localhost", $pincodeDatabaseUser, $pincodeDatabaseNamePassword, $pincodeDatabaseName);
        
//         // Check if connection failed
//         if (mysqli_connect_errno()) {
//             $response->setError(100, 'Not Able To Fetch Pincode Details');
//             return $response;
//         }
        
//         // Query from only vtiger_pincodes table
//         $sql = "SELECT * FROM $pincodeDatabaseName.vtiger_pincodes WHERE pincode = ?";
        
//         // Prepare and execute statement
//         $stmt = $connection->prepare($sql);
//         if (!$stmt) {
//             $response->setError(101, 'SQL Error: ' . $connection->error);
//             return $response;
//         }

//         $stmt->bind_param("s", $pincode);
//         $stmt->execute();
        
//         // Fetch results
//         $result = $stmt->get_result();
//         $pincodes = [];
        
//         while ($pincode = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
//             array_push($pincodes, $pincode);
//         }

//         // Set response data
//         $ResponseObject['pincodes'] = $pincodes;
//         $response->setResult($ResponseObject);
//         $response->setApiSucessMessage('Successfully Fetched Data');
        
//         // Close statement and connection
//         $stmt->close();
//         $connection->close();
        
//         return $response;
//     }
// }



class Mobile_WS_GetPincodeInfo extends Mobile_WS_Controller {
    function requireLogin() {
        return false;
    }
    
    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $pincode = $request->get('pincode');
        
        // Validate pincode format
        if (!preg_match('/^\d{6}$/', $pincode)) {
            $response->setError(101, 'Invalid pincode format. Must be 6 digits.');
            return $response;
        }
        
        // Using CURL instead of file_get_contents for better error handling
        try {
            $url = 'https://api.postalpincode.in/pincode/' . $pincode;
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            
            // SSL verification options - use this only temporarily until the API's certificate is fixed
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            
            $res = curl_exec($ch);
            $error = curl_error($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            // Check if API call was successful
            if ($res === false) {
                $response->setError(102, 'Failed to connect to Postal API: ' . $error);
                return $response;
            }
            
            if ($httpCode !== 200) {
                $response->setError(102, 'API returned HTTP code ' . $httpCode);
                return $response;
            }
            
            $res = json_decode($res, true);
            
            // Check if we have valid data
            if (!isset($res[0]['Status']) || $res[0]['Status'] !== 'Success' || 
                !isset($res[0]['PostOffice']) || empty($res[0]['PostOffice'])) {
                $response->setError(103, 'No data found for the provided pincode');
                return $response;
            }
            
            // Get all post offices for the pincode
            $postOffices = $res[0]['PostOffice'];
            $pincodes = [];
            
            // Process each post office
            foreach ($postOffices as $address) {
                $pincodeData = [
                    'Pincode' => $address['Pincode'],
                    'Name' => $address['Name'],
                    'BranchType' => $address['BranchType'],
                    'Division' => $address['Division'],
                    'Region' => $address['Region'],
                    'Circle' => $address['Circle'],  
                    'Pin_location' => $address['Name'] . ', ' . ($address['Block'] ?? 'City') . ', ' . $address['State']. '-'  .$address['Pincode'],
                    'City' => $address['Block'] ?? '',
                    'District' => $address['District'],
                    'State' => $address['State'],
                    'Country' => $address['Country']
                ];
                
                array_push($pincodes, $pincodeData);
            }
            
            // Set response data
            $ResponseObject['pincodes'] = $pincodes;
            $response->setResult($ResponseObject);
            $response->setApiSucessMessage('Successfully Fetched Data');
            
        } catch (Exception $e) {
            $response->setError(104, 'Error: ' . $e->getMessage());
        }
        
        return $response;
    }
}