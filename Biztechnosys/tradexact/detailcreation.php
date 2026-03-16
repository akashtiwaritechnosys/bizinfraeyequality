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
$focus->column_fields['subject'] = "order";         
$focus->column_fields['assigned_user_id'] = "19X1";           
$focus->save("SalesOrder");          

$salesOrderId = $focus->id;  

// Insert line item details into `vtiger_inventoryproductrel` 
$sequenceNo = 1; 
$result = $adb->pquery(         
    "SELECT MAX(lineitem_id) AS highest_lineitemid FROM vtiger_inventoryproductrel"      
); 
if ($result && $adb->num_rows($result) > 0) {
    $row = $adb->fetch_array($result); // Fetch the result as an associative array
    $highestLineItemId = $row['highest_lineitemid']; // Get the highest value
    echo "Highest lineitemid: " . $highestLineItemId;
} else {
    echo "No records found in vtiger_inventoryproductrel.";
}
 $lastlineitemid = $highestLineItemId + 1;


foreach ($data['line_items'] as $line_item) {     
 
    $result = $adb->pquery(         
        "SELECT * FROM `vtiger_products` WHERE `woocommerce_id` = ?",         
        [$line_item['product_id']]     
    );      

    if ($adb->num_rows($result) > 0) {         
        $productRow = $adb->fetch_array($result);         
        $productId = $productRow['productid'];         
        $productName = $productRow['productname'];         
        $quantity = $line_item['quantity'];         
        $listPrice = $line_item['price'];
                

        // Insert line items manually into vtiger_inventoryproductrel 
        $adb->pquery(     
            "INSERT INTO vtiger_inventoryproductrel (id, productid, sequence_no, productname, quantity, listprice, comment, tax1, tax2, tax3,lineitem_id ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",     
            [         
                $salesOrderId,          
                $productId,          
                $sequenceNo,              
                $productName,              
                $quantity,                
                $listPrice,               
                "comment",           
                "4.500",             
                "10.000",            
                "12.500",
                $lastlineitemid

            ] 
        );  


    } 
    $lastlineitemid = $lastlineitemid+1;
} 

 $adb->pquery(
        "UPDATE vtiger_salesorder SET subtotal = ?, total = ?, pre_tax_total = ? ,custsalesordername = ? ,sostatus = ? WHERE salesorderid = ?",
        [
            $data['total'],
            $data['total'],
            $data['total'],
            $data['id'],
            $data['status'],
            $salesOrderId
        ]
    );

echo "SalesOrder record created with ID: " . $salesOrderId;                 
fclose($myfile);