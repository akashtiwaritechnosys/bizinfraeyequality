<?php

class Mobile_WS_getAppVersion extends Mobile_WS_Controller {
	function requireLogin() {
        return false;
    }
    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $products['versioncode'] = 1;
        $response->setResult($products);
        return $response;
    }

}
