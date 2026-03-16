<?php

class Mobile_WS_addtowishlist extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $module = $request->get('module');
        $recordIds = array($request->get('record'));
        $moduleUserSpecificTableName = Vtiger_Functions::getUserSpecificTableName($module);
        foreach ($recordIds as $recordId) {
            $focus = CRMEntity::getInstance($module);
            $focus->mode = "edit";
            $focus->id = $recordId;
            $focus->column_fields->startTracking();
            $focus->column_fields['starred'] = $request->get('value');
            $focus->insertIntoEntityTable($moduleUserSpecificTableName, $module);
        }
        $response = new Mobile_API_Response();
        $result['result'] = true;
        $response->setResult($result);
        return $response;
    }

}