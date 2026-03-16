<?php

class Mobile_WS_FaceAttendance extends Mobile_WS_Controller {

    private const MIDDLEWARE_ENDPOINT = 'http://216.48.190.195:5000';
    private const CONNECTION_TIMEOUT = 30;
    private const REQUEST_TIMEOUT = 60;

    function process(Mobile_API_Request $request) {
        global $adb,$site_URL;

        try {
            $response = new Mobile_API_Response();
            $current_user = $this->getActiveUser();

            if (!$current_user) {
                throw new Exception('Invalid user credentials', 401);
            }

            $employeeId = $request->get('serviceengineerid');
            if (empty($employeeId)) {
                throw new Exception('Employee ID is required');
            }

            $registeredImageUrl = $request->get('doc_url');
            if (empty($registeredImageUrl)) {
                throw new Exception('No registered image found for employee');
            }

            $capturedImage = $_FILES['captured_image'] ?? null;
            if (!$capturedImage || !isset($capturedImage['tmp_name'])) {
                throw new Exception('No image captured');
            }

            $capturedImageUrl = $site_URL.$this->uploadImage($capturedImage, $employeeId);

            try {
                $matchResult = $this->verifyFaceMatch($registeredImageUrl, $capturedImageUrl);
                // print_r($matchResult);die();
                
                if ($matchResult['matched']) {
                    $response->setResult([
                        'success' => true,
                        'message' => 'Face matched'
                    ]);
                } else {
                    // Handle specific error messages
                    $errorMessage = $matchResult['error'] ?? 'Face verification failed';
                    if (strpos($errorMessage, '500') !== false || strpos($errorMessage, 'No face detected') !== false) {
                        $response->setError(412, 'No face detected in the image');
                    } else {
                        $response->setError(412, $errorMessage);
                    }
                }
            } catch (Exception $e) {
                if ($e->getCode() == 500 || strpos($e->getMessage(), '500') !== false) {
                    $response->setError(412, 'No face detected in the image');
                } else {
                    throw $e;
                }
            }

        } catch (Exception $e) {
            $response->setError($e->getCode() ?: 500, $e->getMessage());
        }
        $response->setApiSucessMessage('Face Detected Successfully');
        return $response;
    }

    private function verifyFaceMatch($registeredImageUrl, $capturedImageUrl) {
        if (!filter_var($registeredImageUrl, FILTER_VALIDATE_URL)) {
            throw new Exception('Invalid registered image URL: ' . $registeredImageUrl);
        }
        
        if (!filter_var($capturedImageUrl, FILTER_VALIDATE_URL)) {
            throw new Exception('Invalid captured image URL: ' . $capturedImageUrl);
        }

        $encodedUrl1 = urlencode($registeredImageUrl);
        $encodedUrl2 = urlencode($capturedImageUrl);
        
        $url = urlencode("http://216.48.190.195:5000?url1=").$encodedUrl1.'&url2='.$encodedUrl2;
        // print_r($url);exit;

        try {
            $curl = curl_init();
            
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
            ));

            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $curlError = curl_errno($curl);
            $curlErrorMessage = curl_error($curl);

            curl_close($curl);

            if ($curlError) {
                throw new Exception("Connection failed: $curlErrorMessage", 500);
            }

            if ($httpCode === 500) {
                return ['matched' => false, 'error' => 'No face detected in the image'];
            }

            if ($httpCode !== 200) {
                throw new Exception("HTTP Error: Received status code $httpCode", $httpCode);
            }

            if (stripos($response, "Yes") !== false && (stripos($response, "Matched") !== false)) {
                return ['matched' => true];
            }
            
            return ['matched' => false, 'error' => 'Face comparison failed: ' . $response];
            
        } catch (Exception $e) {
            return $this->verifyFaceMatchCurl($registeredImageUrl, $capturedImageUrl);
        }
    }

    private function verifyFaceMatchCurl($registeredImageUrl, $capturedImageUrl) {
        $encodedUrl1 = urlencode($registeredImageUrl);
        $encodedUrl2 = urlencode($capturedImageUrl);
        
        $url = sprintf('%s/?url1=%s&url2=%s', 
            self::MIDDLEWARE_ENDPOINT,
            $encodedUrl1,
            $encodedUrl2
        );
        
        $curl = curl_init();
        
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_TIMEOUT => self::REQUEST_TIMEOUT,
            CURLOPT_CONNECTTIMEOUT => self::CONNECTION_TIMEOUT,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTPHEADER => [
                'Accept: */*',
                'User-Agent: curl',
                'Connection: keep-alive'
            ]
        ]);
        
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_errno($curl);
        $curlErrorMessage = curl_error($curl);
        
        curl_close($curl);
        
        if ($curlError) {
            throw new Exception(sprintf(
                "Connection failed (Error #%d): %s", 
                $curlError,
                $curlErrorMessage
            ), 500);
        }

        if ($httpCode === 500) {
            return ['matched' => false, 'error' => 'No face detected in the image'];
        }

        if ($httpCode !== 200) {
            throw new Exception(sprintf(
                "HTTP Error: Received status code %d\nResponse: %s",
                $httpCode,
                $response
            ), $httpCode);
        }
        
        if (stripos($response, "Yes") !== false && (stripos($response, "Matched") !== false)) {
            return ['matched' => true];
        }
        
        return ['matched' => false, 'error' => 'Face comparison failed: ' . $response];
    }

    private function uploadImage($file, $employeeId) {
        global $root_directory;
        $baseDir = $root_directory.'/storage/';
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

        $relativePath = '/storage/' . $subDir;
        $publicUrl =  $relativePath . $hashedFileName;

        return $publicUrl;
    }

    function requireLogin() {
        return true;
    }
}