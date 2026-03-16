<?php
include_once('include/utils/GeneralUtils.php');
class Mobile_WS_notificationapprov extends Mobile_WS_Controller {
    function requireLogin() {
        return false;  
    }
    function process(Mobile_API_Request $request) {
        print_r("hiii"); exit;
    } 
}