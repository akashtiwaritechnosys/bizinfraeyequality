<?php

class Mobile_WS_getProductsOfBrands extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $productId = $request->get('id');
        if (empty($productId)) {
            $response->setError(1501, "Id not specified.");
            return $response;
        }
        global $adb, $site_URL;
        $sql = " select vtiger_products.productid from vtiger_products "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_products.productid "
                . " INNER JOIN vtiger_productcf
			ON vtiger_products.productid = vtiger_productcf.productid "
                . " where vtiger_crmentity.deleted = 0 and vtiger_productcf.cf_966 = ?";
        $allProductIds = $adb->pquery($sql, array($productId));
        $productCategories = array();
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['productid'];
            $productsInstance = Vtiger_Record_Model::getInstanceById($productId);
            $katma = [];
            $katma['label'] = $productsInstance->getName();
            $katma['unit_price'] =  round($productsInstance->get('unit_price'),2);
            $katma['id'] = $productId;
            $image = $productsInstance->getImageDetails();
            if (empty($image[0])) {
                $katma['imagePath'] = $productsInstance->get('cf_956');
            } else {
                $katma['imagePath'] = $site_URL . '/' . $image[0]['location'];
            }
            array_push($productCategories, $katma);
        }
        
        $products['products'] = $productCategories;
        $response->setResult($products);
        return $response;
    }

}
