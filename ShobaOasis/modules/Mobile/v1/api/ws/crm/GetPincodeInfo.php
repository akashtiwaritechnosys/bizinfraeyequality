<?php
class Mobile_WS_GetPincodeInfo extends Mobile_WS_Controller {
    function requireLogin() {
        return false;
    }
    
    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $pincode = $request->get('pincode');
        
        // Using the postal API instead of database connection
        try {
            $url = 'https://api.postalpincode.in/pincode/' . $pincode;
            $res = @file_get_contents($url);
            
            // Check if API call was successful
            if ($res === false) {
                $response->setError(102, 'Failed to connect to Postal API');
                return $response;
            }
            
            $res = json_decode($res, true);
            
            // Check if we have valid data
            if (!isset($res[0]['Status']) || $res[0]['Status'] !== 'Success' || !isset($res[0]['PostOffice']) || empty($res[0]['PostOffice'])) {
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