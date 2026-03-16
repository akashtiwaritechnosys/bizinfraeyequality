<?php

class Mobile_WS_UpdateInfraEmployee extends Mobile_WS_Controller {
    function process(Mobile_API_Request $request) {
        global $current_user, $adb;
        $response = new Mobile_API_Response();
        $recordId = $current_user->id;
        $userName = $current_user->last_name;
        $email = $request->get('email');

        $emailCheckSql = 'SELECT infraemployeeid FROM vtiger_infraemployee
                          INNER JOIN vtiger_crmentity ON vtiger_crmentity.crmid = vtiger_infraemployee.infraemployeeid
                          WHERE infraemp_email = ? AND vtiger_crmentity.deleted = 0';
        $emailCheckResult = $adb->pquery($emailCheckSql, array($email));
        // print_r($emailCheckResult);exit();
        if ($adb->num_rows($emailCheckResult) > 0) {
            $existingId = $adb->query_result($emailCheckResult, 0, 'infraemployeeid');
            if ($existingId != $recordId) {
                $response->setError(101, 'Email already exists for another owner or tenant');
                return $response;
            }
        }
        $sql = 'select infraemployeeid from vtiger_infraemployee ' .
            ' inner join vtiger_crmentity on vtiger_crmentity.crmid = vtiger_infraemployee.infraemployeeid' .
            ' where infraemp_name = ? and vtiger_crmentity.deleted= 0 ORDER BY infraemployeeid DESC LIMIT 1';
        $sqlResult = $adb->pquery($sql, array($userName));
        // $employeeRecordModel = '';
        
        $num_rows = $adb->num_rows($sqlResult);
        // print_r($sqlResult);exit;
        if ($num_rows > 0) {
            $dataRow = $adb->fetchByAssoc($sqlResult, 0);
            // $employeeRecordModel = Vtiger_Record_Model::getInstanceById($dataRow['infraemployeeid'], 'ServiceEngineer');

            $updateSql = "update vtiger_infraemployee set infraemp_email = ? where infraemployeeid = ?";
            $res = $adb->pquery($updateSql, array(
                $email,
                $dataRow['infraemployeeid']
            ));
        }
          
        $recordModel = Vtiger_Record_Model::getInstanceById($recordId, 'Users');
        if (!empty($recordModel)) {
            $recordModel->set('mode', 'edit');
            // $recordModel->set('last_name', $request->get('infraemp_name'));
            $recordModel->set('email1', $email);
            $recordModel->save();

            // $employeeRecordModel->set('mode', 'edit');
            // $employeeRecordModel->set('infraemp_name', $request->get('infraemp_name'));
            // $employeeRecordModel->set('email', $request->get('email'));
            // $employeeRecordModel->save();

            $response->setApiSucessMessage('User Profile Is Updated Successfully');
            $responseObject['userDetails'] = $this->getUserDetailsForProfile($recordId);
            $response->setResult($responseObject);
            return $response;
        } else {
            $response->setError(100, 'Not Able To Update User Profile');
            return $response;
        }
    }

    function getUserDetailsForProfile($recordId) {
        $userDetails = [];
        $recordModel = Vtiger_Record_Model::getInstanceById($recordId, 'Users');
        // $imageObject = $recordModel->getImageDetails();
        // $imageArray = $imageObject[0];
        // $imageName = $imageArray['url'];
        // $userDetails['imagename'] = $imageName;
        $userDetails['infraemp_email'] = $recordModel->get('email1');
        // $userDetails['infraemp_name'] = $recordModel->get('last_name');
        return $userDetails;
    }
    }
