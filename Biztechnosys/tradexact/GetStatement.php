<?php
ini_set('display_errors', 0);
require_once 'includes/HTTP_Client/HTTP_Client/Client.php';
require_once ('include/database/PearDatabase.php');
require_once ("vtlib/Vtiger/Mailer.php");

global $log,$adb,$site_URL,$HELPDESK_SUPPORT_EMAIL_ID,$HELPDESK_SUPPORT_NAME;
$from=$HELPDESK_SUPPORT_EMAIL_ID;
$fromName=$HELPDESK_SUPPORT_NAME;

$adb = PearDatabase::getInstance();
$entityId=$_REQUEST['record'];
$fromdate=$_REQUEST['fromdate'];
$todate=$_REQUEST['todate'];
$fdate=date('Y-m-d',strtotime($fromdate));
$tdate=date('Y-m-d',strtotime($todate));
//$moduleName = $entityData->getModuleName();

$query=$adb->pquery("SELECT accountname,cf_889,bill_state,bill_city FROM `vtiger_account` a INNER JOIN vtiger_accountscf ac on a.accountid=ac.accountid INNER JOIN vtiger_accountbillads ab on a.accountid=ab.accountaddressid WHERE a.accountid=".$entityId);
$dealername=$adb->query_result($query,0,'accountname');
$gstno = $adb->query_result($query,0,'cf_889');
$from = $adb->query_result($query,0,'bill_state');
$area = $adb->query_result($query,0,'bill_city');
$todaydate = date('d-m-Y');

$body='<html>
<head>
<title></title>
</head>
<body>
<div class="container">
<img src="includes/mpdf/header.png" id="image" alt="Dealer" style="width:100%;"><br/><br/><br/>
<img src="includes/mpdf/dealer0.png" id="image" alt="Dealer" style="width:100%;"><br/><br/><br/>
<div><b><label>Dealer Name : </label>'.$dealername.'</b></div>
<div><b><label>GST No : </label>'.$gstno.'</b></div><br/><br/>
<table class="empDetail salary-slip">
<tr class="headerback">
<th class="table-border-right">Transacation</th>
<th class="table-border-right">Transacation Related To</th>
<th class="table-border-right">Date</th>
<th class="table-border-right">Debit</th>
<th class="table-border-right">Credit</th>
<th class="table-border-right">Balance</th>
<th>Details</th>
</tr>';


$squery=$adb->pquery("SELECT trans_date,transactions,trans_related_to,details,payment_recieved,balance,invoice_raised FROM vtiger_accountstatements where related_to='$entityId' AND trans_date between '$fdate' and '$tdate'");
$totalrow=$adb->num_rows($squery);

for($index = 0; $index < $totalrow; ++$index) {
	$transacations = $adb->query_result($squery,$index,'transactions');
	$trans_related_to=$adb->query_result($squery,$index,'trans_related_to');
	$date=$adb->query_result($squery,$index,'trans_date');
	$debit = $adb->query_result($squery,$index,'invoice_raised');
	$credit = $adb->query_result($squery,$index,'payment_recieved');
	$balance = $adb->query_result($squery,$index,'balance');
	$details = $adb->query_result($squery,$index,'details');

	$debit=round($debit);
	$credit=round($credit);
	$balance=round($balance);

	$iquery=$adb->pquery("SELECT invoice_no FROM vtiger_invoice where invoiceid='$trans_related_to'");
    $invname=$adb->query_result($iquery,0,'invoice_no');

	$body .='<tr class="table-border-bottom">
	<td class="table-border-right">'.$transacations.'</td>
	<td class="table-border-right">'.$invname.'</td>
	<td class="table-border-right">'.$date.'</td>
	<td class="table-border-right">'.$debit.'</td>
	<td class="table-border-right">'.$credit.'</td>
	<td class="table-border-right">'.$balance.'</td>
	<td>'.$details.'</td></tr>';
}

$body .='
</table><br/><br/><br/>
<img src="includes/mpdf/dealer1.png" alt="Dealer1" style="width:100%;"><br/><br/><br/><br/><br/><br/><br/>
<img src="includes/mpdf/dealer2.png" alt="Dealer2" style="width:100%;">
<img src="includes/mpdf/dealer3.png" alt="Dealer3" style="width:100%;">			
</div>
</body>
</html>';
ob_start();
$body = iconv("UTF-8","UTF-8//IGNORE",$body);
include("includes/mpdf/mpdf/mpdf.php");

$mpdf=new mPDF('c','A4','','',15,15,15,15,15,15);  
//$mpdf->SetHTMLHeader('<img src="includes/mpdf/header.png"/>');
$stylesheet = file_get_contents('includes/mpdf/mpdfstyletables.css');
$mpdf->WriteHTML($stylesheet,1);
    //write html to PDF
$m=$mpdf->WriteHTML($body,2);
    //output pdf
$mpdf->Output('Account Statement-'.$dealername.'.pdf','D');

?>
