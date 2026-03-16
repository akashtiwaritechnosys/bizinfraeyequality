<?php

// Mock data for testing
$mockData = [
    'data' => [
        'id' => '96x644475', // Simulated record ID
        'resident_role' => 'Owner', // Simulated role
        'deliver_block' => 'A', // Simulated block
        'deliver_society' => 'A-101', // Simulated society
    ]
];

require_once './modules/GuestApproval/SendGuestNotification.php';

// Call the function with mock data
$response = SendGuestNotification($mockData);

// Output the response for testing purposes
echo "Test Response: " . json_encode($response);

?>
