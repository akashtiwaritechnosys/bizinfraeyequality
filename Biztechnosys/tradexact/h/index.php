<?php
// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// File path
$filePath = "testfile.txt";

// Open or create the file
$myfile = fopen($filePath, "a") or die("Unable to open file!");

// Read raw POST data
$rawData = file_get_contents("php://input");

// Check if data is received
if ($rawData === false) {
    fwrite($myfile, "No data received" . PHP_EOL);
} else {
    // Log raw data
    fwrite($myfile, $rawData . PHP_EOL);

    // Prepare cURL request
    $url = 'http://localhost/santon/modules/Mobile/api.php';

    $headers = [
        'Content-Type: application/json',

    ];


    $productData = [
        '_operation' => 'orderCreation',
        'data' => $rawData,
    ];

    $ch = curl_init($url);

    $headers = [
        'Content-Type: application/json',
    ];
    $httpMethod = 'POST';

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $httpMethod);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($productData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);


    $response = curl_exec($ch);


    if (curl_errno($ch)) {
        echo 'Error: ' . curl_error($ch);
    } else {
        echo 'Response: ' . $response;
    }


    curl_close($ch);
}

// Close the file
fclose($myfile);
