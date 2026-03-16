<?php

class Mobile_WS_addAllBannerProductsToCart extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $bannerId = $request->get('id');
	
        if (empty($bannerId)) {
            $response->setError(1501, "Banner Id is not specified.");
            return $response;
        }
        global $adb;
        global $current_user;
        $userId = $current_user->id;
        $sql = " SELECT vtiger_inventoryproductrel.* FROM `vtiger_inventoryproductrel` "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_inventoryproductrel.id "
                . " where vtiger_crmentity.deleted = 0 and vtiger_inventoryproductrel.id = ?";
        $allProductIds = $adb->pquery($sql, array($bannerId));
        $productCategories = array();
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['productid'];
            $qty = 1;
            $action = 'increase';
            $upsql = " select * "
                    . " from vtiger_ecommerce_cart "
                    . " where vtiger_ecommerce_cart.productid = ? and vtiger_ecommerce_cart.userid = ?";
            $cartResult = $adb->pquery($upsql, array($productId, $userId));
            $no_of_products = $adb->num_rows($cartResult);
            $masterQuantity = 0;
            if ($no_of_products > 0) {
                $masterId = '';
                while ($ecorow = $adb->fetch_array($cartResult)) {
                    $masterQuantity = $ecorow['qty'];
                    $masterId = $ecorow['id'];
                }
                if ($action == 'increase') {
                    $masterQuantity = $masterQuantity + $qty;
                } elseif ($action == 'decrease') {
                    $masterQuantity = $masterQuantity - $qty;
                }
                $upSql = " Update vtiger_ecommerce_cart set qty = ? where id = ?  ";
                $adb->pquery($upSql, array($masterQuantity, $masterId));
            } else {
                $inSql = " insert into vtiger_ecommerce_cart(productid,userid,qty) values (?,?,?)";
                $adb->pquery($inSql, array($productId, $userId, $qty));
            }
        }
        $products = [];
        $products['result'] = true;
        $response->setResult($products);
        return $response;
    }

}
