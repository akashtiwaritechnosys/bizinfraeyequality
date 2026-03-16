<?php
include_once 'vtlib/Vtiger/Module.php';

$moduleInstance = Vtiger_Module::getInstance('AlertMsg');
if ($moduleInstance) {
    $moduleInstance->initWebservice();
    echo "Webservice initialized for AlertMsg module.";
} else {
    echo "Module AlertMsg not found!";
}
?>
