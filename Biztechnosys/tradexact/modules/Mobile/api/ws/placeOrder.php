<?php

/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ********************************************************************************** */
include_once dirname(__FILE__) . '/FetchRecordWithGrouping.php';

include_once 'include/Webservices/Create.php';
include_once 'include/Webservices/Update.php';

class Mobile_WS_placeOrder extends Mobile_WS_FetchRecordWithGrouping {

    protected $recordValues = false;
	protected $discountAmount = 0;
    protected function processRetrieve(Mobile_API_Request $request) {
        return $this->recordValues;
    }

    function process(Mobile_API_Request $request) {
        global $current_user;
        $current_user = $this->getActiveUser();
    //    print_r($current_user);
        $response = new Mobile_API_Response();
        $module = 'SalesOrder';
        global $creteFromPlaceOrderAPI;
        $creteFromPlaceOrderAPI = 'SalesOrder';
        $recordid = $request->get('record');

        $LineItems = $this->getProductsInCart($current_user->id);
        if(count($LineItems) == 0){
            $products['message'] = "There are no products in Cart";
            $response->setResult($products);
            return $response;
        }
        
        $dataRow = $this->getCompatibleFields();
        // print_r($dataRow);
        $addresMap = [];
	$recordInstance = '';
        if (!empty($dataRow)) {
            $assignableAccounId = $dataRow['accountid'];
            if (!empty($assignableAccounId)) {
                if ($current_user->roleid == 'H14') {
                    $recordInstance = Vtiger_Record_Model::getInstanceById($assignableAccounId, 'Accounts');
                    $addresArray = array('bill_city', 'bill_code', 'bill_country', 'bill_pobox', 'bill_state', 'bill_street','taluk','landmark','shopno','district',
                        'ship_city', 'ship_code', 'ship_country', 'ship_pobox', 'ship_state', 'ship_street','ship_taluk','ship_landmark','ship_shopno','ship_district');
                    foreach ($addresArray as $addressKey) {
                        $addresMap[$addressKey] = $recordInstance->get($addressKey);
                    }
                } else {
                    $recordInstance = Vtiger_Record_Model::getInstanceById($assignableAccounId, 'Vendors');
                    $addresArray = array('bill_city' => 'city', 'bill_code' =>'code', 'bill_country' => 'country', 'bill_pobox'=> 'pobox', 'bill_state'=> 'state', 'bill_street'=> 'street','bill_taluk'=> 'taluk','bill_landmark'=> 'landmark','bill_shopno'=> 'shopno','bill_district'=>'district',
                        'ship_city'=> 'city', 'ship_code'=>'code', 'ship_country'=> 'country', 'ship_pobox'=> 'pobox', 'ship_state'=> 'state', 'ship_street'=> 'street','ship_taluk'=> 'taluk','ship_landmark'=> 'landmark','ship_shopno'=> 'shopno','ship_district'=>'district');
                    foreach ($addresArray as $addressKey=> $addressValkey) {
                        $addresMap[$addressKey] = $recordInstance->get($addressValkey);
                    }
                }
            }
            $assignableUserId = $dcataRow['smownerid'];
        } else{
            $response->setError(1501, "Unable to Place Order, May be Dealer is removed From database");
            return $response;
        }
	$timezone = date_default_timezone_get();
	$accontName = '';
	$phone = '';
        $idOFRecord = '';
        date_default_timezone_set("Asia/Kolkata");
        if($recordInstance){
            $recordModule = $recordInstance->getModuleName();
	        $idOFRecord = $recordInstance->getId();
            $phone = $recordInstance->get('phone');
            if($recordModule == 'Accounts') {
                $accontName = $recordInstance->get('accountname');
            } else {
                $accontName = $recordInstance->get('vendorname');
            }
        }
        $orderCreatedBy = "Order created By $accontName on " . date("Y-m-d h:i:sa");
        date_default_timezone_set($timezone);
        $currentDateTime=date('d-m-Y H:i A');
                
        $values = [
            'assigned_user_id' => '19x'. $current_user->id,
            'subject' => $orderCreatedBy,
            'bill_city' => $addresMap['bill_city'],
            'bill_code' => $addresMap['bill_code'],
            'bill_country' => $addresMap['bill_country'],
            'bill_pobox' => $addresMap['bill_pobox'],
            'bill_state' => $addresMap['bill_state'],
            'bill_street' => $addresMap['bill_street'],
            'bill_taluk' => $addresMap['taluk'],
            'bill_landmark' => $addresMap['landmark'],
            'bill_shopno' => $addresMap['shopno'],
            'bill_district' => $addresMap['district'],
		    'carrier' => null,
            'contact_id' => null,
            'conversion_rate' => '1.000',
            // 'currency_id' => '21x3',
            'customerno' => null,
            'description' => $orderCreatedBy,
            'duedate' => date("Y-m-d"),
            'enable_recurring' => '0',
            'end_period' => null,
            'exciseduty' => '0.000',
            'invoicestatus' => 'Approved',
            'payment_duration' => null,
            'pending' => null,
            'potential_id' => null,
            'vtiger_purchaseorder' => null,
            'quote_id' => null,
            'recurring_frequency' => null,
            'salescommission' => '0.000',
            'ship_city' => $addresMap['ship_city'],
            'ship_code' => $addresMap['ship_code'],
            'ship_country' => $addresMap['ship_country'],
            'ship_pobox' => $addresMap['ship_pobox'],
            'ship_state' => $addresMap['ship_state'],
            'ship_street' => $addresMap['ship_street'],
	        'ship_taluk' => $addresMap['ship_taluk'],
            'ship_landmark' => $addresMap['ship_landmark'],
            'ship_shopno' => $addresMap['ship_shopno'],
            'ship_district' => $addresMap['ship_district'],
            'accountid' => null, 
            'cf_1223' => $currentDateTime,
            'cf_1225' => $accontName,
            'sostatus' => 'Confirmed',
            'start_period' => null,
            'salesorder_no' => null,
            'terms_conditions' => null,
            'discount_type_final' => 'amount',
            'hdnDiscountAmount' => $this->discountAmount,
            'hdnDiscountPercent' => '0.000',
            'hdnGrandTotal' => 0,
            'hdnSubTotal' => 0,
            'shipping_handling_charge' => 0,
            'shtax1' => 0,
            'shtax2' => 0,
            'shtax3' => 0,
            'adjustmentType' => 'add',
            'adjustment' => '0.000',
            'taxtype' => 'group',
            'productid' => '14x18090',
            'LineItems' => $LineItems
        ];
        
        
        require_once('modules/Users/CreateUserPrivilegeFile.php');
		createUserPrivilegesfile($current_user->id);

        if (empty($values)) {
            $response->setError(1501, "Values cannot be empty!");
            return $response;
        }
        try {
            
            if (vtws_recordExists($recordid)) {
                if (!empty($recordid) && !$this->isTemplateRecordRequest($request)) {
                    $this->recordValues = vtws_retrieve($recordid, $current_user);
                } else {
                    $this->recordValues = array();
                }
                foreach ($values as $name => $value) {
                    $this->recordValues[$name] = $value;
                }
                if (isset($this->recordValues['id'])) {
                    $this->recordValues = vtws_update($this->recordValues, $current_user);
                } else {
                    if ($module == 'Calendar') {
                        if (!empty($this->recordValues['eventstatus']) && $this->recordValues['activitytype'] != 'Task') {
                            $module = 'Events';
                        }
                    }
                    $this->recordValues['source'] = 'MOBILE';
                   
                    $this->recordValues = vtws_create($module, $this->recordValues, $current_user);
                }
                if(!empty($this->recordValues['id'])){
                    global $adb;
                    $sql = "delete from vtiger_ecommerce_cart where userid = ?";
                    $allProductIds = $adb->pquery($sql, array($current_user->id));
                    
                    $recId = $this->recordValues['id'];
                    $idsOfCreated  = explode('x', $recId);
                    $idsOfCreated = $idsOfCreated[1];
                    
                    $sql = "update vtiger_salesorder set accountid = ?, taxtype = ? where  salesorderid = ?";
                    $allProductIds = $adb->pquery($sql, array($assignableAccounId ,'individual', $idsOfCreated));
                    
                    $sql = "update vtiger_crmentity  set smownerid = ? where  crmid = ?";
                    $allProductIds = $adb->pquery($sql, array($assignableUserId , $idsOfCreated ));
                    
                    $date = date("dmY");
                    
                    $updateSO = 'SELECT count(*) as count FROM `vtiger_crmentity`'
                            . ' where DATE(createdtime) = CURDATE() AND setype = "SalesOrder" AND deleted = 0';
                    $result = $adb->pquery($updateSO, array());
                    $dataRow = $adb->fetchByAssoc($result, 0);
                    $numberOfSOCreated = '';
                    if(!empty($dataRow)){
                        $numberOfSOCreated = (int)$dataRow['count'];
                        if($numberOfSOCreated < 10 ){
                            $numberOfSOCreated = '0' .$numberOfSOCreated;
                        }
                    } else {
                        $numberOfSOCreated = '01';
                    }
                    $finalOrderSequence = $date.$numberOfSOCreated;
                    
                    $recordId = $idsOfCreated;
                    $updateSO = 'update vtiger_salesorder set custsalesordername = ? where salesorderid = ?';
                    $adb->pquery($updateSO, array($finalOrderSequence,$recordId));
                    $this->sendSMSOnSOCreation($accontName,$finalOrderSequence,$phone,$idOFRecord);
                }
                $request->set('record', $this->recordValues['id']);
                $moduleModel = Settings_Vtiger_CustomRecordNumberingModule_Model::getInstance('SalesOrder');
                $moduleModel->updateRecordsWithSequence();
                $response = parent::process($request);
                return $response;
            } else {
                $response->setError("RECORD_NOT_FOUND", "Record does not exist");
                return $response;
            }
        } catch (DuplicateException $e) {
            $response->setError($e->getCode(), $e->getMessage());
        } catch (Exception $e) {
           
                $response->setError("RECORD_NOT_FOUND", "Record does not exist ". $e->getMessage());
                return $response;
            
            // $response->setError($e->getCode(), $e->getMessage());
        }
        return $response;
    }

function sendSMSOnSOCreation($orgName,$orderId,$phone,$relatedRecordId) {
        require_once('modules/SMSNotifier/SMSNotifier.php');
        SMSNotifier::sendsmsButReturnSMSRes('1#_#' . $orgName . '#_#' . $orderId, array($phone), 1, array($relatedRecordId));
    }
    
    function getCompatibleFields() {
        global $adb, $current_user;
        $userName = $current_user->user_name;

        // print_r($userName);exit;
        if( $current_user->roleid == 'H14'){
            $sql = " select * from vtiger_accountscf "
                   . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_accountscf.accountid "
                    . " where vtiger_accountscf.cf_893 = ? and deleted = 0";
        } else {
            $sql = " select vendorid as 'accountid' from vtiger_vendorcf "
                   . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_vendorcf.vendorid "
                    . " where vtiger_vendorcf.cf_897 = ? and deleted = 0";
        }
        $result = $adb->pquery($sql, array($userName));
        $dataRow = $adb->fetchByAssoc($result, 0);
        return $dataRow;
    }

    function getProductsInCart($userId) {
        global $adb;
        $sql = "select sum(vtiger_ecommerce_cart.qty) as 'quantitysum' from vtiger_ecommerce_cart "
                . "INNER JOIN vtiger_crmentity "
                . "ON vtiger_crmentity.crmid = vtiger_ecommerce_cart.productid "
                . "where vtiger_crmentity.deleted = 0 and vtiger_ecommerce_cart.userid = ?";
        $result = $adb->pquery($sql, array($userId));
        $dataRow = $adb->fetchByAssoc($result, 0);
        $mainSingleFiveQuantity = (int) $dataRow['quantitysum'];
	
	$prods = $this->getProductNotEligibleForTheDiscount();
        
        $sql = " select vtiger_ecommerce_cart.* from vtiger_ecommerce_cart "
                . " INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_ecommerce_cart.productid "
                . " where vtiger_crmentity.deleted = 0 and vtiger_ecommerce_cart.userid = ?";
        $allProductIds = $adb->pquery($sql, array($userId));
        $productCategories = array();
        while ($row = $adb->fetch_array($allProductIds)) {
            $productId = $row['productid'];
            $productsInstance = Vtiger_Record_Model::getInstanceById($productId);
            $katma = [];
            $katma['productname'] = $productsInstance->getName();
            $katma['listprice'] = round($productsInstance->get('unit_price'), 2);
            $katma['productid'] = $productId;
            $allTaxes = $productsInstance->getTaxes();
            foreach ($allTaxes as $key => $value) {
                $katma[$key] = $value['taxpercentage'];
            }
             $katma['quantity'] = (int) $row['qty'];
	if(!in_array($productId,$prods)) {
            if ($katma['quantity'] > 9 ) {
                // $katma['discount'] = 1;
                // $katma['discount_type'] = 'amount';
                // $katma['discount_percentage'] = 0;
                // $katma['discount_amount'] = 100 * (int) $row['qty'];
		$this->discountAmount =  $this->discountAmount + 100 * (int) $row['qty'];
            } else if($katma['quantity'] < 10 && $katma['quantity'] > 4){
                // $katma['discount'] = 1;
                // $katma['discount_type'] = 'amount';
                // $katma['discount_percentage'] = 0;
                // $katma['discount_amount'] = 50 * (int) $row['qty'];
		$this->discountAmount =  $this->discountAmount + 50 * (int) $row['qty'];
            } else {
                // $katma['discount'] = 0;
                // $katma['discount_type'] = 0;
                // $katma['discount_percentage'] = 0;
                // $katma['discount_amount'] = 0;
            }
	} else {
		// $katma['discount'] = 0;
                // $katma['discount_type'] = 0;
                // $katma['discount_percentage'] = 0;
                // $katma['discount_amount'] = 0;
	}
            
            $katma['comment'] = $productsInstance->get('description');

            array_push($productCategories, $katma);
        }
        return $productCategories;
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
