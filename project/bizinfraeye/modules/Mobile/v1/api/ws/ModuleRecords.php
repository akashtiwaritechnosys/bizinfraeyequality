<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
class Mobile_WS_ModuleRecords extends Mobile_WS_Controller
{

    private $mainApiUrl = 'https://api.bizinfratech.in/bizinfraeyequality/modules/Mobile/v1/listModuleRecords';
    private $accessToken = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyaWQiOiIxIn0.NFdhvfey2tJKyRcFEWFzYKQ6zGB1D-aSIKEnrR4Om0A';
    private $userUniqueId = '1';

    function process(Mobile_API_Request $request)
    {
        global $log;

        try {
            $response = new Mobile_API_Response();

            // Get and validate module name
            $module = $request->get('module');
            if (empty($module)) {
                throw new Exception('Module name is required');
            }

            // Get search parameter if provided
            $searchAllFieldsValue = $request->get('searchAllFieldsValue', '');

            // Get location parameters (for Vendors module)
            $latitude = $request->get('latitude', '');
            $longitude = $request->get('longitude', '');
            $radius = $request->get('radius', '10');  // Default 10km

            // Get other optional parameters
            $filterid = $request->get('filterid', '');
            $page = $request->get('page', '1');
            $orderBy = $request->get('orderBy', '');
            $sortOrder = $request->get('sortOrder', '');
            $search_key = $request->get('search_key', '');
            $search_value = $request->get('search_value', '');
            $operator = $request->get('operator', '');
            $search_params = $request->get('search_params', '');

            // Fetch records from main CRM with search parameter and location filters 
            $records = $this->fetchModuleRecords(
                $module,
                $searchAllFieldsValue,
                $filterid,
                $page,
                $orderBy,
                $sortOrder,
                $search_key,
                $search_value,
                $operator,
                $search_params,
                $latitude,
                $longitude,
                $radius
            );

            $response->setResult($records);
            $response->setApiSucessMessage('Successfully Fetched Data');
        } catch (Exception $e) {
            $log->error("Error fetching records: " . $e->getMessage());
            $response->setError($e->getCode() ?: 500, $e->getMessage());
        }

        return $response;
    }

    private function fetchModuleRecords(
        $module,
        $searchAllFieldsValue = '',
        $filterid = '',
        $page = '1',
        $orderBy = '',
        $sortOrder = '',
        $search_key = '',
        $search_value = '',
        $operator = '',
        $search_params = '',
        $latitude = '',
        $longitude = '',
        $radius = '10'
    ) {
        global $log;

        $curl = curl_init();

        // Prepare post fields
        $postFields = [
            'access_token' => $this->accessToken,
            'useruniqueid' => $this->userUniqueId,
            'module' => $module,
            'page' => $page
        ];

        // Add optional parameters only if they are not empty
        if (!empty($searchAllFieldsValue)) {
            $postFields['searchAllFieldsValue'] = $searchAllFieldsValue;
        }

        if (!empty($filterid)) {
            $postFields['filterid'] = $filterid;
        }

        if (!empty($orderBy)) {
            $postFields['orderBy'] = $orderBy;
        }

        if (!empty($sortOrder)) {
            $postFields['sortOrder'] = $sortOrder;
        }

        if (!empty($search_key)) {
            $postFields['search_key'] = $search_key;
        }

        if (!empty($search_value)) {
            $postFields['search_value'] = $search_value;
        }

        if (!empty($operator)) {
            $postFields['operator'] = $operator;
        }

        if (!empty($search_params)) {
            $postFields['search_params'] = $search_params;
        }

        // Add location parameters for Vendors module
        if ($module === 'Vendors' && !empty($latitude) && !empty($longitude)) {
            $postFields['latitude'] = $latitude;
            $postFields['longitude'] = $longitude;
            $postFields['radius'] = $radius;
        }

        curl_setopt_array($curl, [
            CURLOPT_URL => $this->mainApiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $postFields,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 30,
            CURLOPT_HEADER => false
        ]);

        // For debugging purposes, log the request
        $log->debug("API Request to main CRM: " . $this->mainApiUrl . " with params: " . json_encode($postFields));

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

        // Log the raw response for debugging
        $log->debug("API Response from main CRM: " . $response);

        $decodedResponse = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Invalid JSON response from API: ' . json_last_error_msg());
        }

        // Extract only the data part of the response
        return isset($decodedResponse['data']) ? $decodedResponse['data'] : [];
    }

    function requireLogin()
    {
        return false;
    }
}
