<?php
include_once('vtlib/Vtiger/Module.php');
$moduleInstance = Vtiger_Module::getInstance('SocBlocks');
$accountsModule = Vtiger_Module::getInstance('SOSAlert');
$relationLabel  = 'SOSAlert';
$moduleInstance->setRelatedList(
      $accountsModule, $relationLabel, Array('ADD') //you can do select also Array('ADD','SELECT')
);

echo "done";