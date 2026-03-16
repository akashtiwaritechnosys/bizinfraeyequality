<?php

class Mobile_WS_getProductDetails extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
//         ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
        global $site_URL;
        $response = new Mobile_API_Response();
        $productId = $request->get('id');
        $module = 'Products';
        if (empty($productId)) {
            $response->setError(1501, "Id not specified.");
            return $response;
        }
        $recordModel = Vtiger_Record_Model::getInstanceById($productId, $module);
        $data = $recordModel->getData();
        
        $products['productsDetails'] = array_map('decode_html', $data);
        $image = $recordModel->getImageDetails();
        $imageDetails = [];
        foreach ($image as $key => $value) {
            array_push($imageDetails,  $site_URL . '/' . $value['location']);
        }
        if (empty($imageDetails)) {
            $products['productsDetails']['imagePath'] = array($products['productsDetails']['cf_956']);
        } else {
            $products['productsDetails']['imagePath'] = $imageDetails;
        }
        // --------------------------- related fields handling ----
        $relatedFields = array('cf_905','cf_966','cf_948');
        foreach ($relatedFields as $value) {
            $products['productsDetails'][$value] = $this->getLable($products['productsDetails'][$value]);
        }
        // ------------------------------------
        
        $products['productsDetails']['unit_price'] =  round($recordModel->get('cf_993'), 2);
        $products['productsDetails']['discount'] =$recordModel->get('cf_995');
        $products['productsDetails']['justodeal'] = $this->getUnitPriceWithTax($recordModel->getTaxes(),$recordModel->get('unit_price'));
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
