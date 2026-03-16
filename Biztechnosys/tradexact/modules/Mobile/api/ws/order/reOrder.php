<?php

class Mobile_WS_reOrder extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        global $current_user, $adb;
        $userId = $current_user->id;
        $orderId = $request->get('orderId');
        if (empty($orderId)) {
            $response->setError(1501, "orderId is Empty");
            return $response;
        }
        $sql = " SELECT productid,quantity FROM `vtiger_inventoryproductrel` "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_inventoryproductrel.productid "
                . " where vtiger_crmentity.deleted = 0 and vtiger_inventoryproductrel.id = ?";
        $allProductIds = $adb->pquery($sql, array($orderId));
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['productid'];
            $qty = (int) $row['quantity'];
            $sql = " select * "
                    . " from vtiger_ecommerce_cart "
                    . " where vtiger_ecommerce_cart.productid = ? and vtiger_ecommerce_cart.userid = ?";
            $allCartProductIds = $adb->pquery($sql, array($productId, $userId));
            $no_of_products = $adb->num_rows($allCartProductIds);
            $masterQuantity = 0;
            if ($no_of_products > 0) {
                $masterId = '';
                while ($row = $adb->fetch_array($allCartProductIds)) {
                    $masterQuantity = $row['qty'];
                    $masterId = $row['id'];
                }
                $masterQuantity = $masterQuantity + $qty;
                $upSql = " Update vtiger_ecommerce_cart set qty = ? where id = ?  ";
                $adb->pquery($upSql, array($masterQuantity, $masterId));
            } else {
                $inSql = " insert into vtiger_ecommerce_cart(productid,userid,qty) values (?,?,?)";
                $adb->pquery($inSql, array($productId, $userId, $qty));
            }
        }
        $responseObject['message'] = 'All products Of Order are added to cart';
        $response->setResult($responseObject);
        return $response;
    }

}
