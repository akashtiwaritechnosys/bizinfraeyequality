<?php

class Mobile_WS_cancelOrder extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        global $current_user;
        $response = new Mobile_API_Response();
        $recordId = $request->get('orderId');
        if (empty($recordId)) {
            $response->setError(1501, "orderId is not specified.");
            return $response;
        }
        $recordModel = Vtiger_Record_Model::getInstanceById($recordId, 'SalesOrder');
        if ($recordModel) {
            $status = $request->get('sostatus');
            $recordModel->set('mode', 'edit');
            $fieldModelList = $recordModel->getModule()->getFields();
            foreach ($fieldModelList as $fieldName => $fieldModel) {
                $uiType = $fieldModel->get('uitype');
                if ($uiType == 70) {
                    $fieldValue = $recordModel->get($fieldName);
                } else {
                    $fieldValue = $fieldModel->getUITypeModel()->getUserRequestValue($recordModel->get($fieldName));
                }

                if ($request->has($fieldName)) {
                    $fieldValue = $request->get($fieldName, null);
                } else if ($fieldName === $request->get('field')) {
                    $fieldValue = $request->get('value');
                }

                if ($enableRecurrence) {
                    $requestFieldValue = $request->get($fieldName);
                    if ($requestFieldValue != '') {
                        $fieldValue = $request->get($fieldName);
                    }
                }

                $fieldDataType = $fieldModel->getFieldDataType();
                if ($fieldValue) {
                    $fieldValue = Vtiger_Util_Helper::validateFieldValue($fieldValue, $fieldModel);
                }
                if ($fieldDataType == 'time' && $fieldValue !== null) {
                    $fieldValue = Vtiger_Time_UIType::getTimeValueWithSeconds($fieldValue);
                }
                if ($fieldValue !== null) {
                    if (!is_array($fieldValue)) {
                        $fieldValue = trim($fieldValue);
                    }
                    $recordModel->set($fieldName, $fieldValue);
                }
                $recordModel->set($fieldName, $fieldValue);
            }
            $recordModel->set('sostatus', $status);

            $recordModel->save();
            $products['message'] = "Order Status is updated to " . $status . " successfully";
            $response->setResult($products);
            return $response;
        } else {
            $products['message'] = "Not able to update Order Status";
            $response->setResult($products);
            return $response;
        }
    }

}
