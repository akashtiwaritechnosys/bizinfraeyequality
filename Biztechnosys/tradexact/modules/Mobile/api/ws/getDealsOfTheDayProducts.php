<?php

class Mobile_WS_getDealsOfTheDayProducts extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $productId = $request->get('id');
        if (empty($productId)) {
            $response->setError(1501, "Id not specified.");
            return $response;
        }
        global $adb, $site_URL;
        $sql = " SELECT vtiger_inventoryproductrel.* FROM `vtiger_inventoryproductrel` "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_inventoryproductrel.id "
                . " where vtiger_crmentity.deleted = 0 and vtiger_inventoryproductrel.id = ?";
        $allProductIds = $adb->pquery($sql, array($productId));
        $productCategories = array();
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['productid'];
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
            $katma['discount_percent'] = intval($row['discount_percent']);
            $katma['discount'] =$productsInstance->get('cf_995');
            $katma['justodeal'] = $this->getUnitPriceWithTax($productsInstance->getTaxes(),$productsInstance->get('unit_price')); // round($productsInstance->get('cf_993'), 2);
            array_push($productCategories, $katma);
        }

        $products['products'] = $productCategories;
        $response->setResult($products);
        return $response;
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
