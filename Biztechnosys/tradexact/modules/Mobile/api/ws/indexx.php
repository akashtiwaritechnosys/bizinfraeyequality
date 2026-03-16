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
}

// Close the file
fclose($myfile);



//To call the orderCreation in api folder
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



<?php

include_once 'config.php';
include_once 'include/Webservices/Relation.php';
include_once 'vtlib/Vtiger/Module.php';
include_once 'includes/main/WebUI.php';

global $current_user;
$current_user = Users::getActiveAdminUser();

$rawData = file_get_contents("php://input");
echo "Raw Data: ";


$dataArray = json_decode($rawData, true);
if ($dataArray === null) {
    echo "JSON Decode Error: " . json_last_error_msg();
    exit;
}
if (is_array($dataArray)) {
    foreach ($dataArray as $rowData) {
        $focus = CRMEntity::getInstance('SalesOrder');

        // Map and assign values from $rowData
        $focus->column_fields['subject'] = $rowData['city'] ?? ''; // Use null coalescing operator for safety
        // $focus->column_fields['mdy'] = $rowData['yMd'] ?? '';
        // $focus->column_fields['run_year_cont'] = $rowData['run_year_cont'] ?? '';
        // $focus->column_fields['commited_avl_m_w'] = $rowData['commited_avl_m_w'] ?? '';
        // $focus->column_fields['cust_maint_hour_cons'] = $rowData['maint_h_app_for_ac'] ?? '';
        // $focus->column_fields['type_of_eq_availability'] = $rowData['type_of_eq_availability'] ?? '';
        // $focus->column_fields['commited_avl_y'] = $rowData['commited_avl_y'] ?? '';
        // $focus->column_fields['start_date'] = $rowData['startDate'] ?? '';
        // $focus->column_fields['end_date'] = $rowData['endDate'] ?? '';
        // $focus->column_fields['system_total_breakdown'] = $rowData['totalbreakdown'] ?? '';
        // $focus->column_fields['system_beml_total_breakdown'] = $rowData['totalbreakdownBEMLACC'] ?? '';
        // $focus->column_fields['system_cust_total_breakdown'] = $rowData['totalbreakdownCUSTACC'] ?? '';

        $focus->save("SalesOrder");
    }
} else {
    echo "Invalid input data format";
}



//tried to store lineitems

<?php

include_once 'config.php';
include_once 'include/Webservices/Relation.php';
include_once 'vtlib/Vtiger/Module.php';
include_once 'includes/main/WebUI.php';

global $current_user;
$current_user = Users::getActiveAdminUser();



$filePath = "testfile.txt";
$myfile = fopen($filePath, "a") or die("Unable to open file!");
$rawData = file_get_contents("php://input");
fwrite($myfile, $rawData . PHP_EOL);

$data = json_decode($rawData, true);


$focus = CRMEntity::getInstance('SalesOrder');

// Map and assign values from $rowData
$focus->column_fields['subject'] = $data['id'];


$focus->save("SalesOrder");
// Get the SalesOrder ID
$salesOrderId = $focus->id;

if (!empty($data['line_items']) && is_array($data['line_items'])) {
    foreach ($data['line_items'] as $lineItem) {
        $inventoryData = [
            'id' => $salesOrderId, // Link to SalesOrder
            'productid' => $lineItem['id'], // Product ID
            'quantity' => $lineItem['quantity'], // Quantity
            'listprice' => $lineItem['price'], // Selling Price
            'total' => $lineItem['quantity'] * $lineItem['price'], // Total
        ];
    }
}


fclose($myfile);




//one item saving in crm


<?php

include_once 'config.php';
include_once 'include/Webservices/Relation.php';
include_once 'vtlib/Vtiger/Module.php';
include_once 'includes/main/WebUI.php';

global $current_user;
$current_user = Users::getActiveAdminUser();



$filePath = "testfile.txt";
$myfile = fopen($filePath, "a") or die("Unable to open file!");
$rawData = file_get_contents("php://input");
fwrite($myfile,$rawData . PHP_EOL);

$data = json_decode($rawData, true);

    
   
        $focus = CRMEntity::getInstance('SalesOrder');
    
        // Map and assign values from $rowData
        $focus->column_fields['subject'] = $data['id']; // Use null coalescing operator for safety
       

        $focus->save("SalesOrder");
    

        

fclose($myfile);



// insert query

<?php
include_once 'config.php';
include_once 'include/Webservices/Relation.php';
include_once 'vtlib/Vtiger/Module.php';
include_once 'includes/main/WebUI.php';

global $current_user;
$current_user = Users::getActiveAdminUser();

// Logging
$filePath = "testfile.txt";
$myfile = fopen($filePath, "a") or die("Unable to open file!");
$rawData = file_get_contents("php://input");
fwrite($myfile, $rawData . PHP_EOL);

$data = json_decode($rawData, true);

global $adb;

// Create Sales Order
$focus = CRMEntity::getInstance('SalesOrder');
$focus->column_fields['subject'] = $data['id'];

// Save the Sales Order FIRST to get its ID
$focus->save("SalesOrder");
$salesOrderId = $focus->id;

// Prepare inventory data array
$inventoryData = [];

// Insert line item details into `vtiger_inventoryproductrel`
$sequenceNo = 1;
foreach ($data['line_items'] as $line_item) {
    $result = $adb->pquery(
        "SELECT * FROM `vtiger_products` WHERE `woocommerce_id` = ?",
        [$line_item['id']]
    );

    if ($adb->num_rows($result) > 0) {
        $productRow = $adb->fetch_array($result);
        $productId = $productRow['productid'];

        $quantity = $line_item['quantity'];
        $listPrice = $line_item['price'];
        $discountAmount = isset($line_item['discount']) ? $line_item['discount'] : 0;
        $total = ($listPrice * $quantity) - $discountAmount;
        $taxAmount = isset($line_item['tax1']) ? ($total * ($line_item['tax1'] / 100)) : 0;

        $insertQuery = "
            INSERT INTO vtiger_inventoryproductrel (
                id, productid, sequence_no, quantity, listprice, discount_amount, tax1, total
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ";

        $adb->pquery($insertQuery, [
            $salesOrderId,     // SalesOrder ID
            $productId,        // Product ID
            $sequenceNo,       // Line item sequence
            $quantity,         // Quantity
            $listPrice,        // List price
            $discountAmount,   // Discount amount
            $taxAmount,        // Tax amount
            $total + $taxAmount // Final total including tax
        ]);

        $sequenceNo++;
    }
}

// Set the inventory data for the Sales Order
$focus->inventory = $inventoryData;

// Update the Sales Order with inventory data
$focus->save("SalesOrder");

fclose($myfile);
?>
















// // Insert line items manually into vtiger_inventoryproductrel
// $adb->pquery(
//     "INSERT INTO vtiger_inventoryproductrel (id, productid, sequence_no, productname, quantity, listprice, comment, tax1, tax2, tax3) 
//      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
//     [
//         $recordId,           // SalesOrder ID
//         "17772",          // Product ID (ensure it exists in vtiger_products)
//         1,     
//         "phone",              // Sequence number for line item
//         "13",                // Quantity
//         "200",               // List price
//         "comment",           // Comment for the line item
//         "4.500",             // Tax1 (if applicable)
//         "10.000",            // Tax2 (if applicable)
//         "12.500"             // Tax3 (if applicable)
//     ]
// );



???Storing in crm manually in db


<?php

include_once 'config.php';
include_once 'include/Webservices/Relation.php';
include_once 'vtlib/Vtiger/Module.php';
include_once 'includes/main/WebUI.php';
//  ini_set('display_errors', 1);
//     ini_set('display_startup_errors', 1);
//     error_reporting(E_ALL);
global $current_user;
$current_user = Users::getActiveAdminUser(); // Set admin user context

global $adb;

// Initialize the SalesOrder module
$focus = CRMEntity::getInstance('SalesOrder');

// Set column fields for the SalesOrder
$focus->column_fields['subject'] = "phone";
$focus->column_fields['assigned_user_id'] = "19X1";

// Save the SalesOrder record
$focus->save("SalesOrder");

// Get the newly created record ID
$recordId = $focus->id;

// Insert line items manually into vtiger_inventoryproductrel
$adb->pquery(
    "INSERT INTO vtiger_inventoryproductrel (id, productid, sequence_no, productname, quantity, listprice, comment, tax1, tax2, tax3) 
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
    [
        $recordId,           // SalesOrder ID
        "17772",          // Product ID (ensure it exists in vtiger_products)
        1,     
        "cycle",              // Sequence number for line item
        "13",                // Quantity
        "200",               // List price
        "comment",           // Comment for the line item
        "4.500",             // Tax1 (if applicable)
        "10.000",            // Tax2 (if applicable)
        "12.500"             // Tax3 (if applicable)
    ]
);

echo "SalesOrder record created with ID: " . $recordId;





1 warrenty
2 