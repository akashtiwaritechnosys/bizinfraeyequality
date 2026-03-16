<?php

require_once("include/events/include.inc");
require_once 'include/Webservices/LineItem/VtigerInventoryOperation.php';

class CreditNotesModuleOperation extends VtigerInventoryOperation {

    public function CreditNotesModuleOperation($webserviceObject, $user, $adb, $log) {
        parent::__construct($webserviceObject, $user, $adb, $log);
    }

    public function delete($id) {
        global $adb;

        $idComponents = vtws_getIdComponents($id);
        $entityData = VTEntityData::fromEntityId($adb, $idComponents[1]);
        $em = new VTEventsManager($adb);
        $em->initTriggerCache();
        $em->triggerEvent("vtiger.entity.pre.beforedelete", $entityData);

        parent::delete($id);
    }

}
