<?php
function syncProductToWooCommerce($entityData) {
    global $adb, $log;
    print_r($entityData);exit;
    // Extract record information
    $recordInfo = is_object($entityData) ? $entityData->{'data'} : $entityData;
   
    // WooCommerce API credentials and endpoints
    $productsBaseUrl = 'http://localhost/mywordpress/wp-json/wc/v3/products';
    $mediaBaseUrl = 'http://localhost/mywordpress/wp-json/wp/v2/media/';

    // Authentication credentials
    $username = 'timpu';
    $password = '1k20IMXS!(c2l@bh@eUr0Umq';

    // Prepare to store image data
    $productImages = [];

    // Process and upload images
    $imageIds = explode(',', $recordInfo['imageattachmentids']);
    foreach ($imageIds as $imageId) {
        $imageId = trim(str_replace('14x', '', $imageId));
        if (empty($imageId)) continue;

        // Fetch image details from database
        $sql = "SELECT 	attachmentsid, path, storedname FROM vtiger_attachments WHERE attachmentsid = ?";
        $result = $adb->pquery($sql, [$imageId]);

        if ($result && $adb->num_rows($result) > 0) {
            $imagePath = $adb->query_result($result, 0, 'path');
            $storedName = $adb->query_result($result, 0, 'storedname');
            $id = $adb->query_result($result, 0, 'attachmentsid');
            $fullImagePath = $imagePath.$id.'_'.$storedName;

            // Upload image to WordPress
            $imageUploadResult = uploadImageToWordPress($fullImagePath, $mediaBaseUrl, $username, $password);

            if ($imageUploadResult['status'] === 'success') {
                $productImages[] = [
                    'id' => $imageUploadResult['image_id'], // WooCommerce image ID
                   
                ];
            }
        }
    }

    // Prepare the product data
    $productData = [
        'name' => $recordInfo['productname'],
        'type' => 'simple',
        'regular_price' => $recordInfo['cf_993'],
        'description' => $recordInfo['cf_919'],
        // Add images to product data if any were uploaded
        'images' => $productImages,
        // Map stock status based on 'stock_available' field from CRM
        'stock_status' => $recordInfo['stock_available'] == 1 ? 'instock' : 'outofstock',
        'stock_quantity' => $recordInfo['qtyinstock'],
        'short_description' => $recordInfo['cf_927']
    ];
    

    // Check if WooCommerce ID exists to decide between create (POST) or update (PUT)
    $woocommerce_id = $recordInfo['woocommerce_id'] ?? null;
    $endpoint = $woocommerce_id ? "$productsBaseUrl/$woocommerce_id" : $productsBaseUrl;
    $httpMethod = $woocommerce_id ? 'PUT' : 'POST';

    // Initialize cURL
    $ch = curl_init($endpoint);

    // Prepare headers
    $headers = [
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode($username . ':' . $password),
    ];

    // Set cURL options
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $httpMethod);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($productData));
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
        $woocommerce_id = $response_data['id'];
        $product_no = $recordInfo['product_no'] ?? null;

        // Update WooCommerce ID in Vtiger database
        $sql = "UPDATE vtiger_products SET woocommerce_id = ? WHERE product_no = ?";
        
        try {
            $result = $adb->pquery($sql, [$woocommerce_id, $product_no]);
            if ($result) {
                $action = $httpMethod === 'PUT' ? 'updated' : 'created';
                return [
                    'status' => 'succes',
                    'woocommerce_id' => $woocommerce_id,
                    'message' => "Product successfully $action in WooCommerce and ID stored in Vtiger."
                ];
            } else {
                return [
                    'status' => 'error',
                    'message' => 'Failed to update Vtiger database with WooCommerce ID.'
                ];
            }
        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Database update error: ' . $e->getMessage()
            ];
        }
    } else {
        return [
            'status' => 'error',
            'message' => 'No product ID received from WooCommerce. Response: ' . json_encode($response_data)
        ];
    }
}

function uploadImageToWordPress($imagePath, $url, $username, $password) {
    // Validate file exists
    if (!file_exists($imagePath)) {
        return [
            'status' => 'error',
            'message' => 'File not found: ' . $imagePath
        ];
    }

    // Get file details
    $filename = basename($imagePath);
    $filetype = mime_content_type($imagePath);

    // Initialize cURL for upload
    $ch = curl_init($url);

    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, file_get_contents($imagePath));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Disposition: attachment; filename="' . $filename . '"',
        'Content-Type: ' . $filetype,
        'Authorization: Basic ' . base64_encode($username . ':' . $password),
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Execute request
    $response = curl_exec($ch);

    // Handle errors
    if (curl_errno($ch)) {
        $error = curl_error($ch);
        curl_close($ch);
        return [
            'status' => 'error',
            'message' => 'cURL Error: ' . $error
        ];
    }

    curl_close($ch);

    // Decode response
    $response_data = json_decode($response, true);

    // Check success
    if (isset($response_data['id'])) {
        return [
            'status' => 'success',
            'image_id' => $response_data['id'],
            'image_url' => $response_data['source_url']
        ];
    }

    return [
        'status' => 'error',
        'message' => 'Image upload failed',
        'response' => $response_data
    ];
}

?>