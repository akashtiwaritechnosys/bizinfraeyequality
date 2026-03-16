<?php

class Mobile_WS_getCartProducts extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
       
        $response = new Mobile_API_Response();
        global $current_user;
        $userId = $current_user->id;
        global $adb, $site_URL;
        $sql = "select sum(vtiger_ecommerce_cart.qty) as 'quantitysum' from vtiger_ecommerce_cart "
                . "INNER JOIN vtiger_crmentity "
                . "ON vtiger_crmentity.crmid = vtiger_ecommerce_cart.productid "
                . "where vtiger_crmentity.deleted = 0 and vtiger_ecommerce_cart.userid = ?";
        $result = $adb->pquery($sql, array($userId));
        $dataRow = $adb->fetchByAssoc($result, 0);
        $mainSingleFiveQuantity = (int) $dataRow['quantitysum'];
        
        $prods = $this->getProductNotEligibleForTheDiscount();

        $sql = "select vtiger_ecommerce_cart.* from vtiger_ecommerce_cart "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_ecommerce_cart.productid "
                . " where vtiger_crmentity.deleted = 0 and vtiger_ecommerce_cart.userid = ? ";
       
        $result = $adb->pquery($sql, array($userId));
        $productCategories = array();
        $totalDiscount = 0;
        $totalFinal = 0;
        while ($row = $adb->fetch_array($result)) {
            $productId = $row['productid'];
           
            $productsInstance = Vtiger_Record_Model::getInstanceById($productId);
            $katma = [];
            $katma['label'] = $productsInstance->getName();
            $katma['unit_price'] = round($productsInstance->get('unit_price'), 2);
            $katma['id'] = $productId;
            $katma['quantity'] = (int) $row['qty'];
            $discount = 0;
            if(!in_array($productId,$prods)){
                if ($katma['quantity'] > 9 ) {
                    $discount = $row['qty'] * 100;
                    $katma['discount'] = $discount;
                } else if($katma['quantity'] < 10 && $katma['quantity'] > 4 ){
                    $discount = $row['qty'] * 50;
                    $katma['discount'] = $discount;
                } else {
                    $katma['discount'] = 0;
                }
		$katma['bannerProduct'] = false;
            }  else {
                $katma['bannerProduct'] = true;
            }
           $katma['justodeal'] = $this->getUnitPriceWithTax($productsInstance->getTaxes(),$productsInstance->get('unit_price'));
            $totalDiscount = $totalDiscount + $discount;
            $rowTotal = ((int) $row['qty'] * (float) $katma['justodeal']) - $discount;
            $katma['rowTotal'] = $rowTotal;
            $katma['unit_price'] =  round($productsInstance->get('cf_993'), 2);
            $katma['discount'] =$productsInstance->get('cf_995');
            
            $totalFinal = $totalFinal + $rowTotal;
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

        $products['products'] = $productCategories;
        $products['totalDiscont'] = $totalDiscount;
	$products['subTotal'] = $totalFinal + $totalDiscount;
        $products['totalFinal'] = $totalFinal;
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
    
    function getProductNotEligibleForTheDiscount(){
        
        $defaultTimeZone = date_default_timezone_get();
        if(empty($defaultTimeZone)) {
                $defaultTimeZone = 'UTC';
        }
        $datetime = new DateTime();
        $datetime->setTimezone(new DateTimeZone($defaultTimeZone)); 
        $datetime->add(new DateInterval('PT5H30M0S'));
        $now = $datetime->format('Y-m-d H:i:s');
        
        global $adb, $site_URL;
        $sql = " select  vtiger_inventoryproductrel.productid as productid from vtiger_quotes "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_quotes.quoteid "
                . " INNER JOIN vtiger_inventoryproductrel ON vtiger_inventoryproductrel.id = vtiger_quotes.quoteid "
                . " LEFT JOIN vtiger_quotescf ON vtiger_quotescf.quoteid = vtiger_quotes.quoteid "
                . " where vtiger_crmentity.deleted = 0 and  TIMESTAMP(cf_1044,cf_1046) <  '$now' and TIMESTAMP(cf_968,cf_970) >  '$now' and cf_1048 = 1 and cf_952 !='Branding Space'";
       
    
        $allProductIds = $adb->pquery($sql, array());
        $products = array();
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['productid'];
            array_push($products, $productId);
        }
       
        return $products;
    }

}
