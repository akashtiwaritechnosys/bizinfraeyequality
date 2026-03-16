<?php
class ProjectHandler extends VTEventHandler {

	function handleEvent($eventName, $entityData) {
        global $log, $adb;
        return;
        if ($eventName == 'vtiger.entity.beforesave') {
            $moduleName = $entityData->getModuleName();
            if ($moduleName == 'Accounts') {
              $modeid = $entityData->get('id');
              if (is_null($modeid)) {
                $username = preg_replace('/\s+/', '', $entityData->get('cf_893'));
                $mobile = $entityData->get('phone');
                $result = $adb->pquery('SELECT 1 FROM `vtiger_users` where user_name = ?', array($username));
                $rowCount = $adb->num_rows($result);
                if ($rowCount > 0) {
                    $viewer = new Vtiger_Viewer();
                    $viewer->assign('MESSAGE', "UserName is Alredy Exits");
                    $viewer->view('OperationNotPermitted.tpl', 'Vtiger');
                    die();
                }

                //mobile no duplication
                if(isset($mobile))
                {
                    $mresult = $adb->pquery('SELECT 1 FROM `vtiger_account` where phone = ?', array($mobile));
                    $mrowCount = $adb->num_rows($mresult);
                    if ($mrowCount > 0) {
                        $viewer = new Vtiger_Viewer();
                        $viewer->assign('MESSAGE', "Mobile No. is Alredy Exits");
                        $viewer->view('OperationNotPermitted.tpl', 'Vtiger');
                        die();
                    }
                }
            }
        } else if ($moduleName == 'Vendors') {
            $modeid = $entityData->get('id');
            if (is_null($modeid)) {
                $username = preg_replace('/\s+/', '', $entityData->get('cf_897'));
                $result = $adb->pquery('SELECT 1 FROM `vtiger_users` where user_name = ?', array($username));
                $rowCount = $adb->num_rows($result);
                if ($rowCount > 0) {
                    $viewer = new Vtiger_Viewer();
                    $viewer->assign('MESSAGE', "UserName is Alredy Exits");
                    $viewer->view('OperationNotPermitted.tpl', 'Vtiger');
                    die();
                }
            }
        } else if ($moduleName == 'SalesOrder') {
            if ($_REQUEST['action'] == 'SaveAjax') {
                $modeid = $entityData->get('id');
                if (!is_null($modeid)) {
                    $recordInstance = Vtiger_Record_Model::getInstanceById($modeid, $moduleName);
                    $soStatus = $recordInstance->get('sostatus');
                    if ($soStatus == 'Cancelled' || $soStatus == 'Delivered') {
                        $response = new Vtiger_Response();
                        $response->setEmitType(Vtiger_Response::$EMIT_JSON);
                        $response->setError('Order Is In Closed State, Not Able To edit');
                        $response->emit();
                        die();
                    }
                }
            } else if ($_REQUEST['action'] == 'Save') {
                $modeid = $entityData->get('id');
                if (!is_null($modeid)) {
                    $recordInstance = Vtiger_Record_Model::getInstanceById($modeid, $moduleName);
                    $soStatus = $recordInstance->get('sostatus');
                    if ($soStatus == 'Cancelled' || $soStatus == 'Delivered') {
                        $viewer = new Vtiger_Viewer();
                        $viewer->assign('MESSAGE', "Order Is In Closed State, Not Able To edit");
                        $viewer->view('OperationNotPermitted.tpl', 'Vtiger');
                        die();
                    }
                }
            }
            $this->handleSequentialChange($entityData);
        }
    }
}
function handleSequentialChange($entityData) {
    global $current_user;
    $userId = $current_user->id;
    $modeid = $entityData->get('id');
    if ($_REQUEST['action'] == 'Save' && $entityData->get('sostatus') != 'Cancelled' && $userId != 9) {
        if (!is_null($modeid) && isset($_REQUEST['sostatus'])) {
            $recordInstance = Vtiger_Record_Model::getInstanceById($modeid, $moduleName);
            $soStatus = $this->getNextStatusOfField($recordInstance->get('sostatus'));
            $lastStatus = $recordInstance->get('sostatus');
            if ($entityData->get('sostatus') != $soStatus) {
                if ($lastStatus != $entityData->get('sostatus')) {
                    $viewer = new Vtiger_Viewer();
                    $viewer->assign('MESSAGE', "Order Status Should Respect Sequential Change, "
                        . "</br> Next Status Should be $soStatus");
                    $viewer->view('OperationNotPermitted.tpl', 'Vtiger');
                    die();
                }
            }
        } else {
            $firstStatus = $this->getFirstStatusOfField();
            if ($entityData->get('sostatus') != $firstStatus) {
                $viewer = new Vtiger_Viewer();
                $viewer->assign('MESSAGE', "Order Status Should Respect Sequential Change, "
                    . "</br> Initial Status Should be Created");
                $viewer->view('OperationNotPermitted.tpl', 'Vtiger');
                die();
            }
        }
    } else if ($_REQUEST['action'] == 'SaveAjax' && $entityData->get('sostatus') != 'Cancelled' && $userId != 9) {
        if (($_REQUEST['field'] == 'sostatus') || isset($_REQUEST['sostatus'])) {
            $recordInstance = Vtiger_Record_Model::getInstanceById($modeid, $moduleName);
            $soStatus = $this->getNextStatusOfField($recordInstance->get('sostatus'));
            $lastStatus = $recordInstance->get('sostatus');
            if ($entityData->get('sostatus') != $soStatus) {
                if ($lastStatus != $entityData->get('sostatus')) {
                    $response = new Vtiger_Response();
                    $response->setEmitType(Vtiger_Response::$EMIT_JSON);
                    $response->setError("Order Status Should Respect Sequential Change, "
                        . "</br> Next Status Should be $soStatus");
                    $response->emit();
                    die();
                }
            }
        }
    }
}

function getFirstStatusOfField() {
    global $adb;
    $sql = "select sostatus  FROM `vtiger_sostatus` "
    . " ORDER BY `vtiger_sostatus`.`sortorderid` ASC limit 1";
    $result = $adb->pquery($sql, array());
    $dataRow = $adb->fetchByAssoc($result, 0);
    return $dataRow['sostatus'];
}

function getNextStatusOfField($status) {
    global $adb;
    $query = "select sostatus, sortorderid  FROM `vtiger_sostatus` "
    . " ORDER BY `vtiger_sostatus`.`sortorderid` ASC";
    $result = $adb->pquery($query, array());
    $num_rows = $adb->num_rows($result);
    for ($i = 0; $i <= $num_rows; $i++) {
        $sstatus = $adb->query_result($result, $i, 'sostatus');
        if ($sstatus == $status) {
            return $adb->query_result($result, $i + 1, 'sostatus');
        }
    }
    return '';
}
}

?>