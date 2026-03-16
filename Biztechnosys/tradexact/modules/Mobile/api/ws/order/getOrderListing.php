<?php

class Mobile_WS_getOrderListing extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        global $current_user;
        $userId = $current_user->id;
        $maxEntries = $request->get('maxEntries', 10);
        $page = $request->get('page', 1);
        $PageClean = (int) $page;
        $offset  = ($PageClean - 1 ) * (int) $maxEntries;
        global $adb;
        if($current_user->roleid == 'H11') {
            $sql = " select vtiger_salesorder.salesorderid from vtiger_salesorder "
                    . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_salesorder.salesorderid "
                    . " where vtiger_crmentity.deleted = 0 and vtiger_crmentity.smownerid = ? and MONTH(vtiger_crmentity.createdtime) = MONTH(now()) and YEAR(vtiger_crmentity.createdtime) = YEAR(now()) 
                        ORDER BY vtiger_crmentity.modifiedtime DESC LIMIT $offset , $maxEntries ";
        } else {
            $sql = " select vtiger_salesorder.salesorderid from vtiger_salesorder "
                    . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_salesorder.salesorderid "
                    . " where vtiger_crmentity.deleted = 0 and vtiger_crmentity.smcreatorid = ? and MONTH(vtiger_crmentity.createdtime) = MONTH(now()) and YEAR(vtiger_crmentity.createdtime) = YEAR(now()) 
                        ORDER BY vtiger_crmentity.modifiedtime DESC LIMIT $offset , $maxEntries ";
        }
        
        $allOrderIds = $adb->pquery($sql, array($userId));
        $productCategories = array();
        
        while ($row = $adb->fetch_array($allOrderIds)) {
            $orderId = $row['salesorderid'];
            $orderInstance = Vtiger_Record_Model::getInstanceById($orderId,'SalesOrder');
            $katma = [];
            $katma['productDetails'] = $this->getSalesOrderProductDetails($orderId);
            $katma['label'] = $orderInstance->getName();
            $katma['id'] = $orderId;
            $katma['orderNumber'] = $orderInstance->get('salesorder_no');
	$katma['total'] = round($orderInstance->get('hdnGrandTotal'), 2);
            $katma['invoiceURL'] = $this->getInvoiceURL($orderId,$request->get('_session'));
            $katma['orderStatus'] = $orderInstance->get('sostatus');
            $katma['custsalesordername'] = $orderInstance->get('custsalesordername');
            $katma['createdtime'] =  $orderInstance->get('createdtime');
            if($current_user->roleid == 'H11') {
                $katma['dealerName'] = $this->getDealerOrVendorName($orderInstance->get('account_id'));
            }
            array_push($productCategories, $katma);
        }
        $products = [];
        $products['orders'] = $productCategories;
        $response->setResult($products);
        return $response;
    }

    function getSalesOrderProductDetails($orderId) {
        global $adb, $site_URL;
        $sql = " SELECT vtiger_inventoryproductrel.* FROM `vtiger_inventoryproductrel` "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_inventoryproductrel.productid "
                . " where vtiger_crmentity.deleted = 0 and vtiger_inventoryproductrel.id = ?";
        $allProductIds = $adb->pquery($sql, array($orderId));
        $productCategories = array();
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['productid'];
            if(!$this->isProductExits($productId)){
                continue;
            }
            $productsInstance = Vtiger_Record_Model::getInstanceById($productId);
            $katma = [];
            $katma['label'] = $productsInstance->getName();
            $katma['unit_price'] = round($productsInstance->get('unit_price'), 2);
            $katma['id'] = $productId;
            $katma['quantity'] = (int)$row['quantity'];
            $image = $productsInstance->getImageDetails();
            if (empty($image)) {
                $katma['imagePath'] = array($productsInstance->get('cf_956'));
            } else {
                $katma['imagePath'] = $site_URL . '/' . $image[0]['location'];
            }
           
            array_push($productCategories, $katma);
        }
       
        return $productCategories;
    }
    
    function getInvoiceURL($orderId,$seesionId) {
        global $adb, $site_URL;
        $sql = " SELECT vtiger_invoice.invoiceid FROM `vtiger_invoice` "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_invoice.invoiceid "
                . " where vtiger_crmentity.deleted = 0 and vtiger_invoice.salesorderid = ?";
        $allProductIds = $adb->pquery($sql, array($orderId));
        $imagePath = "";
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['invoiceid'];
            $imagePath = "$site_URL/modules/Mobile/api.php?_operation=generateInvoice&module=PDFMaker&source_module=Invoice&action=IndexAjax&record=$productId&mode=getPreviewContent&language=en_us&generate_type=attachment&_session=".$seesionId;
        }
        if( $imagePath == ""){
            $imagePath = NULL;
        }
       
        return $imagePath;
    }
    
    public function isProductExits($id) {
        global $adb;
        $query = "SELECT * FROM `vtiger_crmentity` where crmid = ? and deleted = ? ";
        $result = $adb->pquery($query, array($id, 0));
        $num_rows = $adb->num_rows($result);
        $dataRow = $adb->fetchByAssoc($result, 0);
        if ($num_rows > 0) {
            return true;
        } else {
            return false;
        }
    }
    
    public function getDealerOrVendorName($id) {
        global $adb;
        $query = "SELECT * FROM `vtiger_crmentity` where crmid = ? and deleted = ? ";
        $result = $adb->pquery($query, array($id, 0));
        $num_rows = $adb->num_rows($result);
        $dataRow = $adb->fetchByAssoc($result, 0);
        if ($num_rows > 0) {
            return $dataRow['label'];
        } else {
            return '';
        }
    }

}
