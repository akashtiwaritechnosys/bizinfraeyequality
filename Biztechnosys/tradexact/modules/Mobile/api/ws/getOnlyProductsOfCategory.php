<?php

class Mobile_WS_getOnlyProductsOfCategory extends Mobile_WS_Controller {
    
    function process(Mobile_API_Request $request) {
	$response = new Mobile_API_Response();
	$productId = $request->get('id');
	$xid = $productId;
	$page = $request->get('page', 1);
	$salt = 'getOnlyProductsOfCategory'.$xid . "_" . $page;
        if (file_exists("modules/Mobile/api/ws/apicache/$salt.json")) {
            $a = file_get_contents("modules/Mobile/api/ws/apicache/$salt.json");
            $response->setResult(json_decode($a));
            return $response;
        } else {
        global $adb, $site_URL;
        
         if (empty($productId)) {
            $response->setError(1501, "Id not specified.");
            return $response;
        }
        $sql = " select vtiger_productsubcategory.productsubcategoryid from vtiger_productsubcategory "
                . " INNER JOIN vtiger_productsubcategorycf
                    ON vtiger_productsubcategory.productsubcategoryid = vtiger_productsubcategorycf.productsubcategoryid "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_productsubcategory.productsubcategoryid "
                . " where vtiger_crmentity.deleted = 0 and vtiger_productsubcategorycf.cf_944 = ?";
        $allProductIds = $adb->pquery($sql, array($productId));
        $productCategories = array();
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['productsubcategoryid'];
            $katma = $this->getProducts($productId);
            $productCategories = array_merge($productCategories, $katma);
        }
       
        $products['products'] = $productCategories;
	file_put_contents("modules/Mobile/api/ws/apicache/$salt.json", json_encode($products));
        $response->setResult($products);
        return $response;
	}
    }
    
    function getProducts($productId) {
        global $adb, $site_URL;
        $sql = " select vtiger_products.productid from vtiger_products "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_products.productid "
                . " INNER JOIN vtiger_productcf
			ON vtiger_products.productid = vtiger_productcf.productid "
                . " where vtiger_crmentity.deleted = 0 and vtiger_productcf.cf_1040 = 1 and vtiger_productcf.cf_948 = ?";
        $allProductIds = $adb->pquery($sql, array($productId));
        $productCategories = array();
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['productid'];
            $productsInstance = Vtiger_Record_Model::getInstanceById($productId);
            $katma = [];
            $katma['label'] = $productsInstance->getName();
            $katma['id'] = $productId;
            $katma['unit_price'] =  round($productsInstance->get('cf_993'), 2);
            $katma['discount'] =$productsInstance->get('cf_995');
            $katma['justodeal'] = $this->getUnitPriceWithTax($productsInstance->getTaxes(),$productsInstance->get('unit_price'));
            $image = $productsInstance->getImageDetails();
            if (empty($image[0])) {
                $katma['imagePath'] = $productsInstance->get('cf_956');
            } else {
                $katma['imagePath'] = $site_URL . '/' . $image[0]['location'];
            }
            // --------------------------- related fields handling ----
            $relatedFields = array('cf_905','cf_966','cf_948');
            foreach ($relatedFields as $value) {
                $katma[$value] = $this->getLable($productsInstance->get($value));
            }
            // ------------------------------------
            array_push($productCategories, $katma);
        }
      
        return $productCategories;
    }
    function getUnitPriceWithTax($allTaxes, $unit_price){
        $taxtotal = 0;
        foreach ($allTaxes as $key => $value) {
            $katma[$key] = $value['taxpercentage'];
            $individual_taxamount = ((float) $unit_price * (float) $value['taxpercentage']) / 100;
            $taxtotal = $taxtotal + $individual_taxamount;
        }
        return round($unit_price + $taxtotal , 2);
    }
    
     public function getLable($id) {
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
