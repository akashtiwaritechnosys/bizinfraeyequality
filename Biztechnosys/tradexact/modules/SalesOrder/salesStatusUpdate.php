<?php

function syncSalesorderstatusToWooCommerce($entityData) {
    // Validate input parameters
    print_r("Hi");
    die();
    global $adb, $log;

    print_r($entityData);  
    die();
    
    if (empty($salesOrderId)) {
        return [
            'status' => 'error',
            'message' => 'Sales Order ID is required.'
        ];
    }

    if (empty($newStatus)) {
        return [
            'status' => 'error',
            'message' => 'New status is required.'
        ];
    }

    // WooCommerce API credentials and endpoint
    $ordersBaseUrl = 'http://localhost/mywordpress/wp-json/wc/v3/orders/';
    $username = 'timpu'; // Replace with your WooCommerce API username
    $password = '1k20IMXS!(c2l@bh@eUr0Umq'; // Replace with your WooCommerce API password

    // Endpoint for the specific sales order
    $endpoint = $ordersBaseUrl . $salesOrderId;

    // Prepare the data for updating the status
    $orderData = [
        'status' => $newStatus // e.g., 'completed', 'processing', 'cancelled', etc.
    ];

    // Initialize cURL
    $ch = curl_init($endpoint);

    // Prepare headers
    $headers = [
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode($username . ':' . $password),
    ];

    // Set cURL options
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($orderData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Execute the request
    $response = curl_exec($ch);

    // Check for cURL errors
    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        return [
            'status' => 'error',
            'message' => 'cURL Error: ' . $error
        ];
    }

    // Decode JSON response
    $response_data = json_decode($response, true);

    // Close cURL resource
    curl_close($ch);

    // Handle response
    if (isset($response_data['id'])) {
        return [
            'status' => 'success',
            'message' => 'Sales order status updated successfully in WooCommerce.',
            'order_id' => $response_data['id'],
            'new_status' => $response_data['status']
        ];
    } else {
        return [
            'status' => 'error',
            'message' => 'Failed to update sales order status in WooCommerce. Response: ' . json_encode($response_data)
        ];
    }
}

// Example Usage
$salesOrderId = 435; // Replace with the actual WooCommerce order ID
$newStatus = 'Approved'; // Replace with the new status you want to set
$result = syncSalesorderstatusToWooCommerce($salesOrderId, $newStatus);

if ($result['status'] === 'success') {
    echo $result['message'];
} else {
    echo 'Error: ' . $result['message'];
}

?>
