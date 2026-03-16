<?php
 
include_once('vtlib/Vtiger/Module.php');
$moduleInstance = Vtiger_Module::getInstance('GuardDir');
$accountsModule = Vtiger_Module::getInstance('Patrolling');
$relationLabel  = 'Patrolling';
$moduleInstance->setRelatedList(
      $accountsModule, $relationLabel, Array('ADD','SELECT')
);
 
echo "done";