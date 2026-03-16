<?php

class Accounts_RelationListView_Model extends Vtiger_RelationListView_Model {

    public function getCreateViewUrl() {
        $createViewUrl = parent::getCreateViewUrl();
        $parentRecordModel = $this->getParentRecordModel();
        $accountId = $parentRecordModel->get('id');
        
        $relationModel = $this->getRelationModel();
	$relationModuleName = $relationModel->getRelationModuleName();
        if ($relationModuleName  == 'Payments') {
            return $createViewUrl . '&related_to='.$accountId;
        } else if ($relationModuleName  == 'PurchaseOrder') {
            return $createViewUrl .'&vendorid='.$accountId;
        } else {
            return $createViewUrl.'&account_id='.$accountId;
        }
    }

}
