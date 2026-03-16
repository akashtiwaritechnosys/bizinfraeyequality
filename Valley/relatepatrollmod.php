<?php

include_once 'vtlib/Vtiger/Module.php';
include_once 'vtlib/Vtiger/Package.php';
include_once 'includes/main/WebUI.php';

include_once 'include/Webservices/Utils.php';

$Vtiger_Utils_Log = true;

$moduleRoute = Vtiger_Module::getInstance('PatrollingRoute');
$moduleCheckpoint = Vtiger_Module::getInstance('PatrollingCheckpoint');


$relationLabel = 'Checkpoints';
$moduleRoute->setRelatedList($moduleCheckpoint, $relationLabel, ['ADD'], 'get_dependents_list');

// Create a junction table for the route checkpoints with sequence information
$db = PearDatabase::getInstance();

$db->query("CREATE TABLE IF NOT EXISTS vtiger_patrollingroutecheckpoint (
    id INT(19) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    patrollingrouteid INT(19) NOT NULL,
    patrollingcheckpointid INT(19) NOT NULL,
    sequence INT(5) NOT NULL,
    UNIQUE KEY route_checkpoint_seq (patrollingrouteid, patrollingcheckpointid),
    CONSTRAINT fk_route_id FOREIGN KEY (patrollingrouteid) REFERENCES vtiger_patrollingroute(patrollingrouteid) ON DELETE CASCADE,
    CONSTRAINT fk_checkpoint_id FOREIGN KEY (patrollingcheckpointid) REFERENCES vtiger_patrollingcheckpoint(patrollingcheckpointid) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8");

// Create relationships between PatrollingRoute and GuardDir
$moduleGuard = Vtiger_Module::getInstance('GuardDir');
$moduleRoute->setRelatedList($moduleGuard, 'Guards', ['ADD'], 'get_dependents_list');

// Create relationship between PatrollingRoute and Patrolling
$modulePatrolling = Vtiger_Module::getInstance('Patrolling');
$moduleRoute->setRelatedList($modulePatrolling, 'Patrollings', ['ADD'], 'get_dependents_list');


$patrolling = Vtiger_Module::getInstance('Patrolling');
$block = Vtiger_Block::getInstance('Patrolling Information', $patrolling);
if (!$block) {
    $block = Vtiger_Block::getInstance('LBL_CUSTOM_INFORMATION', $patrolling);
}


$field = new Vtiger_Field();
$field->name = 'patrolling_route';
$field->label = 'Patrolling Route';
$field->table = 'vtiger_patrolling';
$field->column = 'patrolling_route';
$field->columntype = 'VARCHAR(100)';
$field->uitype = 10; 
$field->typeofdata = 'V~O';
$block->addField($field);
$field->setRelatedModules(array('PatrollingRoute'));

echo "Relationships created successfully!";