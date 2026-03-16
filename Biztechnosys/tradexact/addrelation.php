<?php

include_once('vtlib/Vtiger/Module.php');//HelpDesk
//$moduleInstance = Vtiger_Module::getInstance('Accounts');
//$accountsModule = Vtiger_Module::getInstance('Payments');
//$relationLabel  = 'Payments';
//$moduleInstance->setRelatedList(
//      $accountsModule, $relationLabel, Array('ADD') //you can do select also Array('ADD','SELECT')
//);

//echo "done";

$moduleInstance = Vtiger_Module::getInstance('Accounts');
$accountsModule = Vtiger_Module::getInstance('CreditNotes');

$relationLabel  = 'PurchaseOrder';
$moduleInstance->setRelatedList(
      $accountsModule, $relationLabel, Array('ADD'), 'get_dependents_list' //you can do select also Array('ADD','SELECT')
);
echo "done";