<?php

class Mobile_WS_getSalesPerson extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
       
        global $adb, $site_URL;
        $sql = "SELECT id,user_name FROM `vtiger_users` u INNER join `vtiger_user2role` r on u.id=r.userid where r.roleid='H11' and u.status='Active'";
       
        $allUserIds = $adb->pquery($sql);
        $UsersData = array();
        while ($row = $adb->fetch_array($allUserIds)) {
            $UserId = $row['id'];
            $UserName = $row['user_name'];
            $katma['id'] = $UserId;
            $katma['user_name'] = $UserName;
            array_push($UsersData, $katma);
        }
      
        $user['userdata'] = $UsersData;
        $response->setResult($user);
        return $response;
    }
}
