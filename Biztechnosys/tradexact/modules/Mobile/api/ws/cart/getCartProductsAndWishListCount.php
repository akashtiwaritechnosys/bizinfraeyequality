<?php

class Mobile_WS_getCartProductsAndWishListCount extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        global $current_user,$adb;
        $userId = $current_user->id;

        $products = [];
        $sql = " select count(*) as 'count' from vtiger_ecommerce_cart "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_ecommerce_cart.productid "
                . " where vtiger_crmentity.deleted = 0 and vtiger_ecommerce_cart.userid = ?";
        $result = $adb->pquery($sql, array($userId));
        $dataRow = $adb->fetchByAssoc($result, 0);
        if(empty($dataRow)){
            $products['cartProductsCount'] = 0;
        } else {
            $products['cartProductsCount'] = (int) $dataRow['count'];
        }

        $sql = " select count(*) as 'count' from vtiger_products "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_products.productid "
                . " INNER JOIN vtiger_productcf
			ON vtiger_products.productid = vtiger_productcf.productid "
                . " INNER JOIN vtiger_crmentity_user_field
			ON vtiger_crmentity_user_field.recordid = vtiger_products.productid "
                . " where vtiger_crmentity.deleted = 0 and vtiger_crmentity_user_field.starred = ? and vtiger_crmentity_user_field.userid = ? ";
        $result = $adb->pquery($sql, array(1, $userId));
        $dataRow = $adb->fetchByAssoc($result, 0);
        if(empty($dataRow)){
            $products['whishListProductCount'] = 0;
        } else {
            $products['whishListProductCount'] = (int) $dataRow['count'];
        }
        
        $response->setResult($products);
        return $response;
    }

}
