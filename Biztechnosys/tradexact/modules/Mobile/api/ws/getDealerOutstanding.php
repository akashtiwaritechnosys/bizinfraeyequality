<?php
require_once 'include/utils/AccountingUtils.php';

class Mobile_WS_getDealerOutstanding extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
       
        global $adb, $site_URL;
        $currentUser = Users_Record_Model::getCurrentUserModel();
        $current_user_id=$currentUser->get('id');
        $current_user_role=$currentUser->get('roleid');

        //purvesh ramoliya - add outstanding on dealer login
        $current_user = $this->getActiveUser();
        $username = $current_user->user_name;
        $currencyId = $current_user->currency_id;
        $currencyResult = $adb->pquery("SELECT conversion_rate FROM vtiger_currency_info WHERE id=$currencyId");
        $dataaa = $adb->fetchByAssoc($currencyResult);
        $conversionRate = $dataaa['conversion_rate'];

        $AccResult = $adb->pquery("SELECT accountid FROM vtiger_accountscf WHERE cf_893='$username'");
        $Acdata = $adb->fetchByAssoc($AccResult);
        $accOrVenId = $Acdata['accountid'];

            $outstanding = getAllBalances($accOrVenId,$currencyId,$conversionRate);
                $invoice = $outstanding['invoicetotal'];
                $payment = $outstanding['paymenttotal'];
                $balance = $outstanding['balance'];

                if(is_null($invoice)){$invoice = 0 ;}
                if(is_null($payment)){$payment = 0 ;}
                if(is_null($balance)){$balance = 0 ;}

                $record = array( "invoicetotal" => $invoice,"paymenttotal" => $payment ,"balance" => $balance );
      
        $response->setResult($record);
        return $response;
    }
}
