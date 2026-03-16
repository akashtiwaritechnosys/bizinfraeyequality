<?php

use phpFCMv1\Client;
use phpFCMv1\Notification;
use phpFCMv1\Recipient;

function SendDomesticHelpNotification($entityData) {
    global $adb;
    $recordInfo = $entityData->{'data'};
    $id = $recordInfo['id'];
    $id = explode('x', $id);
    $id = $id[1];
    $helper = $recordInfo['domhelp_type'];

    $query = "SELECT vtiger_users.id 
    FROM vtiger_users
    JOIN vtiger_user2role ON vtiger_users.id = vtiger_user2role.userid
    JOIN vtiger_role ON vtiger_user2role.roleid = vtiger_role.roleid
    WHERE vtiger_role.rolename = 'Facility Manager'";
    $result = $adb->pquery($query, array());

    if ($adb->num_rows($result) > 0) {
        require_once $root_directory . 'vendor/autoload.php';
        $client = new Client('vendor/dkjkjdkjdkjdkjkdjkdjdkkdjkdjncbnxvbr63536sshg/biz-infra-eye-firebase-adminsdk-fbsvc-813ac3a49a.json');
        $notification = new Notification();
        $notification->setNotification("Domestic added need approval",'BZTINF');

        while ($row = $adb->fetch_array($result)) {
            $user_id = $row['id'];
         

            
            $deviceIds = getUserDeviceIdd($user_id);
     

            if (!empty($deviceIds)) {
                
                foreach ($deviceIds as $deviceId) {
                    
                    $recipient = new Recipient();
                    $recipient->setSingleRecipient($deviceId);
                    $client->build($recipient, $notification);
                    $response = $client->fire();
                    // var_dump("Notification sent to User ID $user_id, Device ID $deviceId: " . $response);
                }
            } 
        }
    }

    // var_dump("Notification sent to all users.");
    // die();
}


function getUserDeviceIdd($userId) {
    global $adb;
    $sql = 'SELECT deviceid FROM vtiger_mobilenotifiaction WHERE userid=?';
    $result = $adb->pquery($sql, array($userId));

    $deviceIds = [];
    while ($row = $adb->fetch_array($result)) {
        $deviceIds[] = $row['deviceid'];
    }
    
    return $deviceIds;
}

