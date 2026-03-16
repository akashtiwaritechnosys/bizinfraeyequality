<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
class Mobile_WS_GetNearbyVendors extends Mobile_WS_Controller {
    
    function requireLogin() {
        return true; 
    }
    
    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        
        try {
            // Get parameters from request
            $latitude = $request->get('latitude');  // User's latitude
            $longitude = $request->get('longitude'); // User's longitude
            $radius = $request->get('radius', 10);   // Search radius in kilometers, default 10km
            $limit = $request->get('limit', 50);     // Maximum number of results, default 50
            
            // Validate input parameters
            if (!is_numeric($latitude) || !is_numeric($longitude)) {
                $response->setError(101, 'Invalid coordinates provided');
                return $response;
            }
            
            if (!is_numeric($radius) || $radius <= 0) {
                $response->setError(102, 'Invalid radius provided');
                return $response;
            }
            
            // Get the database instance
            $db = PearDatabase::getInstance();
            
            // Calculate distance using Haversine formula
            // 6371 is Earth's radius in kilometers
            $sql = "SELECT 
                       v.vendorid, 
                       v.vendor_no, 
                       v.vendorname, 
                       v.phone, 
                       v.email,
                       v.website,
                       v.street,
                       v.city,
                       v.state,
                       v.postalcode,
                       v.country,
                       v.district,
                       v.vendor_latitude,
                       v.vendor_longitude,
                       v.type_of_services,
                       (
                           6371 * acos(
                               cos(radians(?)) * 
                               cos(radians(vendor_latitude)) * 
                               cos(radians(vendor_longitude) - radians(?)) + 
                               sin(radians(?)) * 
                               sin(radians(vendor_latitude))
                           )
                       ) AS distance
                   FROM vtiger_vendor v
                   WHERE 
                       v.vendor_latitude IS NOT NULL AND 
                       v.vendor_longitude IS NOT NULL AND
                       v.vendor_approval_status = 'Accepted'
                   HAVING distance <= ?
                   ORDER BY distance
                   LIMIT ?";
            
            $params = array($latitude, $longitude, $latitude, $radius, $limit);
            $result = $db->pquery($sql, $params);
            
            $vendors = array();
            while ($row = $db->fetchByAssoc($result)) {
                // Format distance to 2 decimal places
                $row['distance'] = number_format($row['distance'], 2);
                
                // Add to vendors array
                $vendors[] = $row;
            }
            
            // Check if any vendors were found
            if (empty($vendors)) {
                $response->setError(104, 'No vendors available within ' . $radius . ' km radius');
                return $response;
            }
            
            // Set response data
            $ResponseObject['vendors'] = $vendors;
            $ResponseObject['count'] = count($vendors);
            $response->setResult($ResponseObject);
            $response->setApiSucessMessage('Successfully retrieved nearby vendors');
            
        } catch (Exception $e) {
            $response->setError(103, 'Error: ' . $e->getMessage());
        }
        
        return $response;
    }
}