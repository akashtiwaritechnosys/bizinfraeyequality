<?php

class Products_WooCommerceSync_Model extends Products_Record_Model {
    
    /**
     * Sync product to WooCommerce using cURL
     * @param array $productData
     * @return boolean
     */
    public function syncToWooCommerce($recordModel) {
        try {
            $productData = [
                'name' => $recordModel->get('productname'),
                'type' => 'simple',
                'regular_price' => (string)$recordModel->get('unit_price'),
                'description' => $recordModel->get('description'),
                'short_description' => $recordModel->get('description'),
                'sku' => $recordModel->get('product_no'),
                'manage_stock' => true,
                'stock_quantity' => (int)$recordModel->get('qtyinstock'),
                'status' => 'publish'
            ];

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://your-woocommerce-store.com/wp-json/wc/v3/products',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode($productData),
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Basic your-woocommerce-api-credentials'
                ),
            ));

            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            // Check if the product was successfully created/updated
            if ($httpCode >= 200 && $httpCode < 300) {
                $this->logSync($recordModel->getId(), json_decode($response, true));
                return true;
            } else {
                error_log('WooCommerce Sync Error: ' . $response);
                return false;
            }

        } catch (Exception $e) {
            // Log error
            error_log('WooCommerce Sync Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get all products created by the given user
     * @param int $userId
     * @return array
     */
    public function getAllProducts($userId) {
        $db = PearDatabase::getInstance();
        $query = "SELECT * FROM vtiger_products WHERE createdby = ?";
        $result = $db->pquery($query, array($userId));
        $products = array();
        
        while ($row = $db->fetch_array($result)) {
            $productModel = new Products_Record_Model();
            $productModel->setData($row);
            $products[] = $productModel;
        }

        return $products;
    }

    /**
     * Log sync status for tracking
     */
    private function logSync($vtigerId, $wooResponse) {
        // Create a custom table 'vtiger_woo_sync_log' to store sync status
        $db = PearDatabase::getInstance();
        $query = "INSERT INTO vtiger_woo_sync_log 
                 (vtiger_id, woo_id, sync_date, status) 
                 VALUES (?, ?, NOW(), ?)";
        $db->pquery($query, array(
            $vtigerId,
            $wooResponse['id'],
            'success'
        ));
    }
}