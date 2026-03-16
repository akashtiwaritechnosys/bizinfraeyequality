<?php

class Mobile_WS_topProductsByCategory extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $salt = 'topProductsByCategory';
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
	$katma['id'] = $productId;
            $katma['label'] = $productsInstance->getName();
            $image = $productsInstance->getImageDetails();
            if (empty($image[0])) {
                $katma['imagePath'] = '';
            } else {
                $katma['imagePath'] = $site_URL . '/' . $image[0]['location'];
            }
            $katma['SubCategory'] = $this->getProductsOfCategory($productId);
            array_push($productCategories, $katma);
        }
        
        $products['productCategories'] = $productCategories;
	file_put_contents("modules/Mobile/api/ws/apicache/$salt.json", json_encode($products));
        $response->setResult($products);
        return $response;
	}
    }
    
    function getProductsOfCategory($productId) {
        global $adb, $site_URL;
        $sql = " select vtiger_productsubcategory.productsubcategoryid from vtiger_productsubcategory "
                . " INNER JOIN vtiger_productsubcategorycf
			ON vtiger_productsubcategory.productsubcategoryid = vtiger_productsubcategorycf.productsubcategoryid "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_productsubcategory.productsubcategoryid "
                . " where vtiger_crmentity.deleted = 0 and vtiger_productsubcategorycf.cf_944 = ? and vtiger_productsubcategory.is_visible = 1 ORDER BY vtiger_productsubcategorycf.cf_1038 ASC";
        $allProductIds = $adb->pquery($sql, array($productId));
        $productCategories = array();
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['productsubcategoryid'];
            $productsInstance = Vtiger_Record_Model::getInstanceById($productId);
            $katma = [];
            $katma['label'] = $productsInstance->getName();
            $image = $productsInstance->getImageDetails();
            if (empty($image[0])) {
                $katma['imagePath'] = '';
            } else {
                $katma['imagePath'] = $site_URL . '/' . $image[0]['location'];
            }
            $katma['id'] = $productId;
//            $katma['products'] = $this->getProducts($productId);
            array_push($productCategories, $katma);
        }
       
        return $productCategories;
    }
    
    function getProducts($productId) {
        global $adb, $site_URL;
        $sql = " select vtiger_products.productid from vtiger_products "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_products.productid "
                . " INNER JOIN vtiger_productcf
			ON vtiger_products.productid = vtiger_productcf.productid "
                . " where vtiger_crmentity.deleted = 0 and vtiger_productcf.cf_948 = ?";
        $allProductIds = $adb->pquery($sql, array($productId));
        $productCategories = array();
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['productid'];
            $productsInstance = Vtiger_Record_Model::getInstanceById($productId);
            $katma = [];
            $katma['label'] = $productsInstance->getName();
            $image = $productsInstance->getImageDetails();
            if (empty($image[0])) {
                $katma['imagePath'] = '';
            } else {
                $katma['imagePath'] = $site_URL . '/' . $image[0]['url'];
            }
            array_push($productCategories, $katma);
        }
       
        return $productCategories;
    }

}
