<?php

class Mobile_WS_getGlobalSearch extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $searchValue = $request->get('value');
//
//        $range = array();
//        $range['start'] = 0;
//
//        $pageLimit = 11;
//        $pagingModel = new Vtiger_Paging_Model();
//        $pagingModel->set('range', $range);
//        $pagingModel->set('limit', $pageLimit - 1);
//
//        $searchableModules = Vtiger_Module_Model::getSearchableModules();
//        $matchingRecords = array();
//        foreach ($searchableModules as $searchModule => $searchModuleModel) {
//            $searchedRecords = Vtiger_Record_Model::getSearchResult($searchValue, $searchModule);
//            if ($searchedRecords[$searchModule]) {
//                $matchingRecords[$searchModule] = $searchedRecords[$searchModule];
//            }
//        }
//        $matchingRecordsList = array();
//        foreach ($matchingRecords as $module => $recordModelsList) {
//            $recordsCount = count($recordModelsList);
//            $recordModelsList = array_keys($recordModelsList);
//            $recordModelsList = array_slice($recordModelsList, 0, $pageLimit);
//
//            $customView = new CustomView();
//            $cvId = $customView->getViewIdByName('All', $module);
//
//            $listViewModel = Vtiger_ListView_Model::getInstance($module, $cvId);
//            $listViewModel->listViewHeaders = $listViewModel->getListViewHeaders();
//            $listViewModel->set('pageNumber', 1);
//
//            $listviewPagingModel = clone $pagingModel;
//            $listviewPagingModel->calculatePageRange($recordModelsList);
//            $listViewModel->pagingModel = $listviewPagingModel;
//            $listViewModel->recordsCount = $recordsCount;
//
//            if (count($recordModelsList) == $pageLimit) {
//                array_pop($recordModelsList);
//            }
//
//            $listViewEntries = array();
//            foreach ($recordModelsList as $recordId) {
//                $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $listViewModel->getModule());
////                $recordModel->setRawData($recordModel->getData());
////
////                foreach ($listViewModel->listViewHeaders as $fieldName => $fieldModel) {
////                    $recordModel->set($fieldName, $fieldModel->getDisplayValue($recordModel->get($fieldName)));
////                }
//                $listViewModel->listViewEntries[$recordId] = $recordModel->getData();
//            }
//            $matchingRecordsList[$module] = $listViewModel;
//        }
//         ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
        global $adb, $site_URL;
        $listQuery = "SELECT vtiger_products.productname, vtiger_products.qtyindemand, "
                . "vtiger_products.unit_price, vtiger_products.taxclass, vtiger_productcf.cf_905,"
                . " vtiger_productcf.cf_948, vtiger_productcf.cf_966, vtiger_products.productid,"
                . " vtiger_crmentity_user_field.starred FROM vtiger_products INNER JOIN vtiger_crmentity"
                . " ON vtiger_products.productid = vtiger_crmentity.crmid INNER JOIN vtiger_productcf "
                . "ON vtiger_products.productid = vtiger_productcf.productid"
                . " LEFT JOIN vtiger_crmentity_user_field "
                . " ON vtiger_products.productid = vtiger_crmentity_user_field.recordid "
                . " AND vtiger_crmentity_user_field.userid=1 LEFT JOIN vtiger_brands"
                . " AS vtiger_brandscf_966 ON vtiger_brandscf_966.brandsid = vtiger_productcf.cf_966 "
                . " LEFT JOIN vtiger_productsubcategory AS vtiger_productsubcategorycf_948 "
                . " ON vtiger_productsubcategorycf_948.productsubcategoryid = vtiger_productcf.cf_948"
                . " LEFT JOIN vtiger_vtcustproductcategory AS vtiger_vtcustproductcategorycf_905"
                . " ON vtiger_vtcustproductcategorycf_905.vtcustproductcategoryid = vtiger_productcf.cf_905"
                . " WHERE vtiger_crmentity.deleted=0 AND (( vtiger_products.productname LIKE '%$searchValue%') "
                . "or ( vtiger_brandscf_966.brandname LIKE '%$searchValue%') or "
                . "( vtiger_productsubcategorycf_948.subcategoryname LIKE '%$searchValue%') or"
                . " ( vtiger_vtcustproductcategorycf_905.produccategoryname LIKE '%$searchValue%') or "
                . "( vtiger_crmentity.description LIKE '%$searchValue%') )"
                . " AND vtiger_products.productid > 0 and vtiger_productcf.cf_1040 = 1 ORDER BY vtiger_crmentity.modifiedtime "
                . "DESC LIMIT 0,500";
                // print_r($listQuery);
                // die();
        $listResult = $adb->pquery($listQuery, array());
        
        $productCategories = array();
        while ($row = $adb->fetch_array($listResult)) {
            $katma = [];
            $katma['productname'] = $row['productname'];
            $productId = $row['productid'];
            $katma['productid'] = $productId;
            $productsInstance = Vtiger_Record_Model::getInstanceById($productId);
            $katma['unit_price'] =  round($productsInstance->get('cf_993'), 2);
            $katma['discount'] =$productsInstance->get('cf_995');
            $katma['justodeal'] = $this->getUnitPriceWithTax($productsInstance->getTaxes(),$productsInstance->get('unit_price'));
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
        $result = [];
        $result['records'] = $productCategories;
        $response->setResult($result);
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
}
