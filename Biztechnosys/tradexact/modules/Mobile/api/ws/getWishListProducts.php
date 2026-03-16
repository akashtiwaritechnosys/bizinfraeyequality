<?php

class Mobile_WS_getWishListProducts extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        global $adb, $site_URL, $current_user;
        $sql = " select vtiger_products.productid from vtiger_products "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_products.productid "
                . " INNER JOIN vtiger_productcf
			ON vtiger_products.productid = vtiger_productcf.productid "
                . " INNER JOIN vtiger_crmentity_user_field
			ON vtiger_crmentity_user_field.recordid = vtiger_products.productid "
                . " where vtiger_crmentity.deleted = 0 and vtiger_crmentity_user_field.starred = ? and vtiger_crmentity_user_field.userid = ? ";
        $allProductIds = $adb->pquery($sql, array(1,$current_user->id));
        $productCategories = array();
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['productid'];
            $productsInstance = Vtiger_Record_Model::getInstanceById($productId);
            $katma = [];
            $katma['label'] = $productsInstance->getName();
            // $katma['unit_price'] =  number_format($productsInstance->get('unit_price'),2);
            $katma['id'] = $productId;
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
            $katma['unit_price'] =  round($productsInstance->get('cf_993'), 2);
            $katma['discount'] =$productsInstance->get('cf_995');
            $katma['justodeal'] = $this->getUnitPriceWithTax($productsInstance->getTaxes(),$productsInstance->get('unit_price'));
            // ------------------------------------
            array_push($productCategories, $katma);
        }
        
        $products['products'] = $productCategories;
        $response->setResult($products);
        return $response;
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
    
    function getUnitPriceWithTax($allTaxes, $unit_price){
        $taxtotal = 0;
        foreach ($allTaxes as $key => $value) {
            $katma[$key] = $value['taxpercentage'];
            $individual_taxamount = ((float) $unit_price * (float) $value['taxpercentage']) / 100;
            $taxtotal = $taxtotal + $individual_taxamount;
        }
        return round($unit_price + $taxtotal , 2);
    }

}
