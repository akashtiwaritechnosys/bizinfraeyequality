<?php
include_once('vtlib/Vtiger/Module.php');
$moduleInstance = Vtiger_Module::getInstance('Owner');
$accountsModule = Vtiger_Module::getInstance('DomesticHelp');
$relationLabel  = 'DomesticHelp';
$moduleInstance->setRelatedList(
      $accountsModule, $relationLabel, Array('ADD','SELECT') //you can do select also Array('ADD','SELECT')
);

echo "done";