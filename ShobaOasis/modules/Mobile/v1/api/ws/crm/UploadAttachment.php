<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

class Mobile_WS_UploadAttachment extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $module = $request->get('module');

        if (empty($module)) {
            $response->setError(100, "Module Is Missing");
            return $response;
        }

        $recordId = $request->get('recordId');
        if ($module == "Users") {
            global $uploadingUserImageFormTheApi;
            $uploadingUserImageFormTheApi = true;
            $recordId = '19x' . $request->get('useruniqueid');
        }

        if (empty($recordId)) {
            $response->setError(100, "recordId Is Missing");
            return $response;
        }

        if (strpos($recordId, 'x') === false) {
            $response->setError(100, 'RecordId Is Not Webservice Format');
            return $response;
        }

        $recordId = explode('x', $recordId)[1];

        $fieldName = $request->get('fieldName');
        if (empty($fieldName)) {
            $response->setError(100, "fieldName Is Missing");
            return $response;
        }

        $file = $_FILES[$fieldName] ?? null;
        if (empty($file)) {
            $response->setError(100, "Uploaded File Is Missing");
            return $response;
        }

        global $upload_maxsize, $adb, $site_URL;

        if ($file['size'] < $upload_maxsize) {
            $sourceFocus = CRMEntity::getInstance($module);
            $recordIdOfUploaded = $sourceFocus->uploadAndSaveFile($recordId, $module, $file, 'Attachment', $fieldName);

            if ($recordIdOfUploaded) {
                if (in_array($module, ['PaymentDetail', 'HelpDesk', 'Booking'])) {
                    $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $module);
                    $recordModel->set('mode', 'edit');
                    $recordModel->save();
                }

                $faceRegistrationResult = null;
                if ($module == 'ServiceEngineer' && $this->isImageFile($file['name'])) {
                    $employeeId = $request->get('employeeId');

                    if (empty($employeeId)) {
                        $response->setError(100, "Employee ID Is Missing");
                        return $response;
                    }
                    try {
                        $imageUrl = $site_URL . $this->uploadImage($file, $recordId);
                        $faceRegistrationResult = $this->registerFaceRecognition($imageUrl,$employeeId);

                        if (!empty($faceRegistrationResult['success']) && $faceRegistrationResult['success']) {
                            $adb->pquery(
                                "UPDATE vtiger_serviceengineer SET face_recognition_registered = ? WHERE serviceengineerid = ?",
                                [1, $recordId]
                            );
                        }
                    } catch (Exception $e) {
                        $faceRegistrationResult = [
                            'success' => false,
                            'message' => 'Exception: ' . $e->getMessage()
                        ];
                    }
                }

                $ResponseObject = [
                    'uploadedAttachmentId' => $recordIdOfUploaded
                ];
                if ($faceRegistrationResult) {
                    $ResponseObject['faceRecognition'] = $faceRegistrationResult;
                }

                $response->setResult($ResponseObject);
                $response->setApiSucessMessage('Successfully Uploaded Attachment');
                return $response;
            } else {
                $response->setError(100, "Failed to Upload Attachment");
                return $response;
            }
        } else {
            $response->setError(100, "Filesize larger than $upload_maxsize bytes");
            return $response;
        }
    }

    private function isImageFile($filename) {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'gif']);
    }

    private function uploadImage($file, $recordId) {
        global $root_directory;
        $baseDir = $root_directory . '/storage/';
        $subDir = date('Y/F/\w\e\e\kW/');
        $uploadDir = $baseDir . $subDir;

        if (!file_exists($uploadDir) && !mkdir($uploadDir, 0755, true)) {
            throw new Exception('Failed to create upload directory: ' . $uploadDir);
        }

        $originalFileName = $file['name'];
        $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);
        $hashedFileName = md5(uniqid()) . '.' . $fileExtension;
        $uploadPath = $uploadDir . $hashedFileName;

        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            throw new Exception('Failed to upload image');
        }

        return '/storage/' . $subDir . $hashedFileName;
    }

    private function registerFaceRecognition($imageUrl,$employeeId) {
        
        $curl = curl_init();
        $apiUrl = "http://216.48.190.195:5001/register?url1=" . $imageUrl.'&emp_id='.$employeeId;
        // print_r($apiUrl);exit;

        curl_setopt_array($curl, array(
            CURLOPT_URL => $apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "cache-control: no-cache"
            ],
        ));

        $response = curl_exec($curl);
        // var_dump($response);exit;
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            return ['success' => false, 'message' => "cURL Error: $err"];
        }

        $result = json_decode($response, true);
        return $result ?: [
            'success' => true,
            'message' => $response,
        ];
    }
}

