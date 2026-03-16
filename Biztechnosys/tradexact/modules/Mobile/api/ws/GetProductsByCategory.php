<?php

class Mobile_WS_GetProductsByCategory extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
	$response = new Mobile_API_Response();
        $salt = 'GetProductsByCategory';
        if (file_exists("modules/Mobile/api/ws/apicache/$salt.json")) {
            $a = file_get_contents("modules/Mobile/api/ws/apicache/$salt.json");
            $response->setResult(json_decode($a));
            return $response;
        } else {
        global $adb, $site_URL;
        $sql = " select vtiger_vtcustproductcategory.vtcustproductcategoryid from vtiger_vtcustproductcategory "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_vtcustproductcategory.vtcustproductcategoryid "
                . " INNER JOIN vtiger_vtcustproductcategorycf ON vtiger_vtcustproductcategorycf.vtcustproductcategoryid = vtiger_vtcustproductcategory.vtcustproductcategoryid " 
                . " where vtiger_crmentity.deleted = 0 and is_visible = 1 ORDER BY vtiger_vtcustproductcategorycf.cf_987 ASC";
        $allProductIds = $adb->pquery($sql);
        $productCategories = array();
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['vtcustproductcategoryid'];
            $productsInstance = Vtiger_Record_Model::getInstanceById($productId);
            $katma = [];
            $katma['label'] = $productsInstance->getName();
            $katma['id'] = $productId;
            $image = $productsInstance->getImageDetails();
            if (empty($image[0])) {
                $katma['imagePath'] = $productsInstance->get('cf_956');
            } else {
                $katma['imagePath'] = $site_URL . '/' . $image[0]['location'];
            }
            array_push($productCategories, $katma);
        }
        $response = new Mobile_API_Response();
        $products['productCategories'] = $productCategories;
	file_put_contents("modules/Mobile/api/ws/apicache/$salt.json", json_encode($products));
        $response->setResult($products);
        return $response;
    }
	}

}
