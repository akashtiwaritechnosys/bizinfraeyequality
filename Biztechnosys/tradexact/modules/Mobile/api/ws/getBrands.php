<?php

class Mobile_WS_getBrands extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        global $adb, $site_URL;
        $sql = " select vtiger_brands.brandsid from vtiger_brands "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_brands.brandsid "
                . " LEFT JOIN vtiger_brandscf ON vtiger_brandscf.brandsid = vtiger_brands.brandsid "
                . " where vtiger_crmentity.deleted = 0 ORDER BY vtiger_brands.brandsequence ASC";
        $allProductIds = $adb->pquery($sql, array());
        $productCategories = array();
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['brandsid'];
            $katma['id'] = $productId;
            $productsInstance = Vtiger_Record_Model::getInstanceById($productId);
            $katma = [];
            $katma['label'] = $productsInstance->getName();
            $katma['id'] = $productId;
            $image = $productsInstance->getImageDetails();
            if (empty($image[0])) {
                $katma['imagePath'] = '';
            } else {
                $katma['imagePath'] = $site_URL . '/' . $image[0]['location'];
            }
            array_push($productCategories, $katma);
        }
        $products['records'] = $productCategories;
        $response->setResult($products);
        return $response;
    }

}
