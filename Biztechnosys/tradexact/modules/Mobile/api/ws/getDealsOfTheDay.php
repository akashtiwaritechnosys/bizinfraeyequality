<?php

class Mobile_WS_getDealsOfTheDay extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $typeOfDeal = $request->get('type');
       
        if (empty($typeOfDeal)) {
            $response->setError(1501, "typeOfDeal not specified.");
            return $response;
        }
        
        // $now = date("Y-m-d H:i:s");
        $defaultTimeZone = date_default_timezone_get();
		if(empty($defaultTimeZone)) {
			$defaultTimeZone = 'UTC';
		}
        // $dateTime = date("Y-m-d H:i:s"); 
        // $newDateTime = new DateTime($dateTime); 
        // $newDateTime->setTimezone(new DateTimeZone($defaultTimeZone)); 
        // $now = $newDateTime->format("Y-m-d H:i:s");
        
        $datetime = new DateTime();
        $datetime->setTimezone(new DateTimeZone($defaultTimeZone)); 
        $datetime->add(new DateInterval('PT5H30M0S'));
        $now = $datetime->format('Y-m-d H:i:s');
        
        global $adb, $site_URL;
        $sql = " select vtiger_quotes.quoteid,vtiger_quotescf.cf_968,vtiger_quotescf.cf_970 from vtiger_quotes "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_quotes.quoteid "
                . " LEFT JOIN vtiger_quotescf ON vtiger_quotescf.quoteid = vtiger_quotes.quoteid "
                . " where vtiger_crmentity.deleted = 0 and vtiger_quotescf.cf_952 = ? and TIMESTAMP(cf_1044,cf_1046) <  '$now' and TIMESTAMP(cf_968,cf_970) >  '$now' and cf_1048 = 1 ";
       
    //   print_r($sql);
    //   die();
        $allProductIds = $adb->pquery($sql, array($typeOfDeal));
        $productCategories = array();
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['quoteid'];
            $katma['id'] = $productId;
            $productsInstance = Vtiger_Record_Model::getInstanceById($productId);
            $katma = [];
            $katma['label'] = $productsInstance->getName();
            $katma['id'] = $productId;
            $image = $productsInstance->getImageDetails();
            if (empty($image[0])) {
                $katma['imagePath'] = '';
            } else {
                $katma['imagePath'] = $site_URL . '/' . $image[0]['location'];
            }
            //=========================================
            date_default_timezone_set("Asia/Kolkata");
            $d = $row['cf_968'];
		$katma['dealEndingDate'] = $d;
            $t = $row['cf_970'];
		$katma['dealEndingTime'] = $t;
            $date1 = new DateTime($d.' '.$t);
            $date2 = new DateTime();
            $diff = $date2->diff($date1);
            $katma['timeLeft'] = $diff;
            //=========================================
            array_push($productCategories, $katma);
        }
        $products['banners'] = $productCategories;
        $response->setResult($products);
        return $response;
    }

}
