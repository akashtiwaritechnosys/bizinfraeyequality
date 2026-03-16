<?php  
include_once 'config.php'; 
include_once 'include/Webservices/Relation.php'; 
include_once 'vtlib/Vtiger/Module.php'; 
include_once 'includes/main/WebUI.php';  

global $current_user; 
$current_user = Users::getActiveAdminUser();   
$focus->column_fields['assigned_user_id'] = "19X1";
global $adb;

$filePath = "testfile.txt";    
$myfile = fopen($filePath, "a") or die("Unable to open file!"); 

$rawData = file_get_contents("php://input"); 
// fwrite($myfile, $rawData . PHP_EOL);  

$data = json_decode($rawData, true);          
fwrite($myfile, $rawData . PHP_EOL);    
$focus = CRMEntity::getInstance('SalesOrder');     

$woocommerceOrderId = $data['id'];
$woocommerceStatus = $data['status'];

  // Map WooCommerce order status to Vtiger sostatus
  $sostatusMapping = [
    'pending'    => 'Created',
    'processing' => 'Approved',
    'completed'  => 'Delivered',
    'cancelled'  => 'Cancelled',
    'on-hold'    => 'On Hold',
    'refunded'   => 'Refunded',
    'failed'     => 'Failed'
];
$sostatus = $sostatusMapping[$woocommerceStatus] ?? 'Created'; // Default to "Created" if no match
   

$woocommerceOrderId = $data['id'];

    $adb->pquery(
        "UPDATE vtiger_salesorder SET sostatus = ? WHERE custsalesordername = ?",
        [$sostatus, $woocommerceOrderId]
    );



echo "SalesOrder record updated with ID: " . $custsalesordername;                 
fclose($myfile);