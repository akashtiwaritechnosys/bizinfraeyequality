<?php

/* +**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * ********************************************************************************** */
require_once 'include/utils/AccountingUtils.php';

class Mobile_WS_Login extends Mobile_WS_Controller {

    function requireLogin() {
        return false;
    }

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();

        $username = $request->get('username');
        $password = $request->get('password');

        $current_user = CRMEntity::getInstance('Users');
        $current_user->column_fields['user_name'] = $username;

        if (vtlib_isModuleActive('Mobile') === false) {
            $response->setError(1501, 'Service not available');
            return $response;
        }

        if (!$current_user->doLogin($password)) {

            $response->setError(1210, 'Authentication Failed');
        } else {
            // Start session now
            $sessionid = Mobile_API_Session::init();

            if ($sessionid === false) {
                echo "Session init failed $sessionid\n";
            }

            $current_user->id = $current_user->retrieve_user_id($username);
            $current_user->retrieveCurrentUserInfoFromFile($current_user->id);
            $this->setActiveUser($current_user);
            $isVerifiedUser = $this->getVerificationStatus($current_user);
            if($isVerifiedUser){
                $this->setIsVerifiedUser("verifieduser");
            } else {
                $this->setIsVerifiedUser("notverifieduser");
            }

            $result = array();
            $result['login'] = array(
                'userid' => $current_user->id,
                'crm_tz' => DateTimeField::getDBTimeZone(),
                'user_tz' => $current_user->time_zone,
                'user_currency' => $current_user->currency_code,
                'userdetails' => $this->getUserDetailsForProfile($current_user),
                'session' => $sessionid,
                'vtiger_version' => Mobile_WS_Utils::getVtigerVersion(),
                'date_format' => $current_user->date_format,
                'mobile_module_version' => Mobile_WS_Utils::getVersion(),
                'isVerifiedUser' => $isVerifiedUser
            );
            $response->setResult($result);

            $this->postProcess($response);
        }
        return $response;
    }
    
    function getUserDetailsForProfile($current_user){
        global $adb;
        $currencyId = $current_user->currency_id;
        $username = $current_user->user_name;
        $currencyResult = $adb->pquery("SELECT conversion_rate FROM vtiger_currency_info WHERE id=$currencyId");
        $dataaa = $adb->fetchByAssoc($currencyResult);
        $conversionRate = $dataaa['conversion_rate'];
        $AccResult = $adb->pquery("SELECT accountid FROM vtiger_accountscf WHERE cf_893='$username'");
        $Acdata = $adb->fetchByAssoc($AccResult);
        $accOrVenId = $Acdata['accountid'];
        $outstanding = getAllBalances($accOrVenId,$currencyId,$conversionRate);
        $userDetails = [];
        $userDetails['first_name'] = $current_user->first_name;
        $userDetails['last_name'] = $current_user->last_name;
        $userDetails['address_street'] = $current_user->address_street;
        $recordModel = Vtiger_Record_Model::getInstanceById($current_user->id, 'Users');
        $imageObject = $recordModel->getImageDetails();
        $imageArray = $imageObject[0];
        $imageName = $imageArray['url'];
        $userDetails['imagename'] = $imageName;
        $userDetails['roleid'] = $recordModel->get('roleid');
        $userDetails['rolename'] = $recordModel->getUserRoleName();
        $userDetails['user_name'] = $current_user->user_name;
        $userDetails['email1'] = $current_user->email1;
        $userDetails['phone_mobile'] = $current_user->phone_mobile;
        $roleid=$recordModel->get('roleid');

        $invoice = $outstanding['invoicetotal'];
        $payment = $outstanding['paymenttotal'];
        $balance = $outstanding['balance'];

        if(is_null($invoice)){$invoice = 0 ;}
        if(is_null($payment)){$payment = 0 ;}
        if(is_null($balance)){$balance = 0 ;}

        if($roleid == 'H14')
        {
        $userDetails['invoicetotal'] = $invoice;
        $userDetails['paymentotal'] = $payment;
        $userDetails['balance'] = $balance;
       // $userDetails['all'] = $outstanding;

        }
        return $userDetails;
    }
    
    function getVerificationStatus($current_user){
        $userName = $current_user->user_name;
        global $adb;
        if( $current_user->roleid == 'H14'){
           
            $sql = "select vtiger_accountscf.cf_911 from vtiger_accountscf where cf_893 = ?  ";
            $allProductIds = $adb->pquery($sql, array($userName));
            $isUserVerified = false;
            while ($row = $adb->fetch_array($allProductIds)) {
                $isUserVerifiedValue = $row['cf_911'];
                if( $isUserVerifiedValue != 'Approved'){
                    $isUserVerified = false;
                } else {
                    $isUserVerified = true;
                }
            }
            return $isUserVerified;
        } else if ($current_user->roleid == 'H12') {
            $sql = "select vtiger_vendor.vendorapprovalstatus from vtiger_vendor INNER JOIN vtiger_vendorcf on vtiger_vendorcf.vendorid = vtiger_vendor.vendorid where cf_897 = ?";
            $allProductIds = $adb->pquery($sql, array($userName));
            $isUserVerified = false;
            while ($row = $adb->fetch_array($allProductIds)) {
                $isUserVerifiedValue = $row['vendorapprovalstatus'];
                if ($isUserVerifiedValue != 'Approved') {
                    $isUserVerified = false;
                } else {
                    $isUserVerified = true;
                }
            }
            return $isUserVerified;
        } else {
            return true;
        }
    }
    
    function postProcess(Mobile_API_Response $response) {
        return $response;
    }

}
