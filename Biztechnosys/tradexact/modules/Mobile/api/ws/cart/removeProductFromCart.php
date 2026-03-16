<?php

class Mobile_WS_removeProductFromCart extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {

        $response = new Mobile_API_Response();
        global $current_user,$adb;
        $userId = $current_user->id;
        $productId = $request->get('productId');

        if (empty($productId) || empty($userId)) {
            $response->setError(1501, "Id or ProductId is not specified.");
            return $response;
        }
        $products = [];
        $sql = " delete from vtiger_ecommerce_cart "
                . " where vtiger_ecommerce_cart.productid = ? and vtiger_ecommerce_cart.userid = ?";
        $result = $adb->pquery($sql, array($productId, $userId));
        $no_of_products = $adb->num_rows($result);
       
        if ($no_of_products == 0) {
            $products['message'] = "Product is removed succefuly";
        } else {
            $products['message'] = "Not able to remove Product";
        }

        $response->setResult($products);
        return $response;
    }

}