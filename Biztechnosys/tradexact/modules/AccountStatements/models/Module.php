<?php

class AccountStatements_Module_Model extends Vtiger_Module_Model {

    public function isMassEditEnabled() {
        return false;
    }

    public function isMassDeleteEnabled() {
        return false;
    }

    public function getModuleBasicLinks() {
        return array();
    }

    public function isQuickCreateSupported() {
        return true;
    }

    function isStarredEnabled() {
        return false;
    }

}
