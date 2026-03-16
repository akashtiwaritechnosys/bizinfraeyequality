<?php

class Mobile_WS_addToCart extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
       
        $response = new Mobile_API_Response();
        $productId = $request->get('productId');
        global $current_user;
        $userId = $current_user->id;
        $qty = (float)$request->get('qty');
        if($qty > 100){
            $response->setError(1501, "Quantity More Than 100 Is Not Allowed");
            return $response;
        } else if($qty < 0){
            $response->setError(1501, "Negative Quantity Is Not Allowed");
            return $response;
        }
        $qty = (int)$qty;
        $action = $request->get('action');
        if(empty($action)){
            $action = 'increase';
        }
        if (empty($productId) || empty($userId) || empty($qty)) {
            $response->setError(1501, "Id or ProductId or Quantity is not specified.");
            return $response;
        }
        global $adb;
        $products = [];
        $sql = " select * "
                . " from vtiger_ecommerce_cart "
                . " where vtiger_ecommerce_cart.productid = ? and vtiger_ecommerce_cart.userid = ?";
        $allProductIds = $adb->pquery($sql, array($productId, $userId));
        $no_of_products = $adb->num_rows($allProductIds);
        $masterQuantity = 0;
        if ($no_of_products > 0) {
            $masterId = '';
            while ($row = $adb->fetch_array($allProductIds)) {
                $masterQuantity = $row['qty'];
                $masterId = $row['id'];
            }
            if($action == 'increase'){
                $masterQuantity = $masterQuantity + $qty;
            } elseif($action == 'decrease') {
                $masterQuantity = $masterQuantity - $qty;
            }
            $upSql = " Update vtiger_ecommerce_cart set qty = ? where id = ?  ";
            $adb->pquery($upSql, array($masterQuantity, $masterId));
            $products['message'] = "Product quantity is Increased to $masterQuantity";
            $products['quantity'] = $masterQuantity;
        } else {
            $inSql = " insert into vtiger_ecommerce_cart(productid,userid,qty) values (?,?,?)";
            $adb->pquery($inSql, array($productId, $userId, $qty));
            $products['message'] = "Product is added to cart";
        }

        $response->setResult($products);
        return $response;
    }

}