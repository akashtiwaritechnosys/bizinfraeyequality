<?php
include_once('include/utils/GeneralUtils.php');
class Mobile_WS_notificationapprov extends Mobile_WS_Controller {
    function requireLogin() {
        return false;  
    }
    function process(Mobile_API_Request $request) {
       
            global $adb, $root_directory;
    
            // Enable error reporting for debugging (Remove this in production)
            error_reporting(E_ALL);
            ini_set('display_errors', 1);
    
            $recordInfo = $entityData->data;
            $id = explode('x', $recordInfo['id'])[1];
    
            // Load Firebase FCM Client
            require_once $root_directory . 'vendor/autoload.php';
    
            // Verify Firebase JSON file exists
            $firebaseKeyPath = $root_directory . 'vendor/firebase/firebase-adminsdk.json';
            if (!file_exists($firebaseKeyPath)) {
                die("Error: Firebase JSON key file not found at $firebaseKeyPath");
            }
    
            // Initialize FCM client
            $client = new Client($firebaseKeyPath);
            $notification = new Notification();
            $notification->setNotification("New Notice Created", "BZTINF");
    
            // Fetch users who should receive the notification
            $query = "SELECT id FROM vtiger_users";
            $result = $adb->pquery($query, []);
    
            if (!$result) {
                die("Database Query Error: " . $adb->database->ErrorMsg());
            }
    
            while ($row = $adb->fetch_array($result)) {
                $user_id = $row['id'];
                
                // Get user's device ID
                $deviceIds = $this->getUserDeviceId($user_id);
    
                if (!empty($deviceIds)) {
                    foreach ($deviceIds as $deviceId) {
                        $recipient = new Recipient();
                        $recipient->setSingleRecipient($deviceId);
                        $client->build($recipient, $notification);
                        $response = $client->fire();
    
                        // Log responses for debugging
                        error_log("Notification sent to User ID $user_id, Device ID $deviceId: " . json_encode($response));
                    }
                }
            }
        }
    
        // Function to fetch user's device ID
        function getUserDeviceId($userId) {
            global $adb;
            $sql = "SELECT deviceid FROM vtiger_mobilenotification WHERE userid=?";
            $result = $adb->pquery($sql, [$userId]);
    
            if (!$result) {
                die("Database Query Error: " . $adb->database->ErrorMsg());
            }
    
            $deviceIds = [];
            while ($row = $adb->fetch_array($result)) {
                $deviceIds[] = $row['deviceid'];
            }
    
            return $deviceIds;
        }
    
        // Function to process FCM request
        function processFCMRequest(Vtiger_Request $request) {
            // Fetch required fields
            $fcmToken = $request->get('fcm_token');
            $title = $request->get('title');
            $body = $request->get('body');
    
            // Validate required fields
            if (empty($fcmToken) || empty($title) || empty($body)) {
                return ['status' => 'error', 'message' => 'Missing required parameters'];
            }
    
            // Firebase Server Key (Replace with actual key)
            $serverKey = 'your_firebase_server_key_here';
            if ($serverKey == 'your_firebase_server_key_here') {
                die("Error: Replace 'your_firebase_server_key_here' with the actual Firebase Server Key.");
            }
    
            $url = "https://fcm.googleapis.com/fcm/send";
            $headers = [
                "Authorization: key=$serverKey",
                "Content-Type: application/json"
            ];
    
            $notification = [
                "title" => $title,
                "body" => $body,
                "badge" => 1
            ];
    
            $data = [
                "content" => [
                    "id" => 1,
                    "channelKey" => "alerts",
                    "notificationLayout" => "BigPicture",
                    "largeIcon" => "https://your-logo-url.com/logo.png",
                    "showWhen" => true,
                    "displayOnForeground" => true
                ]
            ];
    
            $postData = json_encode([
                "to" => $fcmToken,
                "priority" => "high",
                "notification" => $notification,
                "data" => $data
            ]);
    
            // Send cURL request
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    
            $response = curl_exec($ch);
    
            // Handle cURL errors
            if (curl_errno($ch)) {
                die("cURL error: " . curl_error($ch));
            }
    
            curl_close($ch);
    
            // Log response
            error_log("FCM Response: " . json_encode($response));
    
            return [
                'status' => 'success',
                'message' => 'Notification sent successfully',
                'response' => json_decode($response, true)
            ];
        }
    } 
