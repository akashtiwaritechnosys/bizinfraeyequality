<?php

class SMSNotifier_OnlySMS_Provider implements SMSNotifier_ISMSProvider_Model {

	private $_username;
	private $_password;
	private $_parameters = array();

	const SERVICE_URI = 'https://onlysms.co.in/api/sms.aspx';

	private static $REQUIRED_PARAMETERS = array('from');

	function __construct() {
		
	}

	public function getName() {
		return 'SMS99';
	}

	public function setAuthParameters($username, $password) {
		$this->_username = $username;
		$this->_password = $password;
	}

	public function setParameter($key, $value) {
		$this->_parameters[$key] = $value;
	}

	public function getParameter($key, $defvalue = false) {
		if (isset($this->_parameters[$key])) {
			return $this->_parameters[$key];
		}
		return $defvalue;
	}

	public function getRequiredParams() {
		return self::$REQUIRED_PARAMETERS;
	}

	public function getServiceURL($type = false) {
		if ($type) {
			switch (strtoupper($type)) {
				case self::SERVICE_AUTH : return self::SERVICE_URI . 'spanelv2/api.php';
				case self::SERVICE_SEND : return self::SERVICE_URI;
				case self::SERVICE_QUERY : return self::SERVICE_URI . 'spanelv2/api.php';
			}
		}
		return false;
	}

	protected function prepareParameters() {
		$params = array('UserID' => $this->_username, 'UserPass' => $this->_password);
		foreach (self::$REQUIRED_PARAMETERS as $key) {
			$params[$key] = $this->getParameter($key);
		}
		return $params;
	}

	public function send($message, $tonumbers) {
		if (!is_array($tonumbers)) {
			$tonumbers = array($tonumbers);
		}
		foreach ($tonumbers as $i => $tonumber) {
			$tonumbers[$i] = str_replace(array('(', ')', ' ', '+', '-'), '', $tonumber);
                        if(strlen($tonumbers[$i]) == 12){
                            $tonumbers[$i] = substr($tonumbers[$i] ,2,11);
                        }
                        if(strlen($tonumbers[$i]) == 11){
                            $tonumbers[$i] = substr($tonumbers[$i] ,1,10);
                        }
		}
                $messageParts = explode('#_#', $message);
                if(count($messageParts) != 3){
                    $result = array(
			'id' => '',
			'status' => 'Invalid Message Format',
			'error' => true
                    );
                    return;
                }
                $templateId = '';
        if ($messageParts[0] == '1') {
            $message = "Hi $messageParts[1], Thank you for choosing Justo."
                    . " Your order is confirmed with order id "
                    . "$messageParts[2], We are preparing your order for dispatch. "
                    . "Incase any query please call us on 8050010030 or"
                    . " Email us to operations@justo4u.com";
             $templateId = '1707163670300697641';
        } else if ($messageParts[0] == '2') {
            $message = "Hi $messageParts[1], Thank you for choosing Justo. Your order number"
                    . " $messageParts[2] is out for delivery. Incase any query please "
                    . " call us on 8050010030 or Email us to logistics@justo4u.com";
             $templateId = '1707163670311961985';
        } else if ($messageParts[0] == '3') {
            $message = "Hi $messageParts[1], Thank you for choosing Justo. "
                    . "Your order number $messageParts[2] is delivered successfully,"
                    . " thank you for shopping with us. Incase any query please call us"
                    . " on 8050010030 or Email us to accounts@justo4u.com";
             $templateId = '1707163670319635682';
        } else if ($messageParts[0] == '4') {
            $message = "Dear Customer, OTP for Forgot Password request is : $messageParts[2]. Please do not"
                    . " share it with anyone. Team JustO.";
            $templateId = '1707164336628032765';
        }  else if ($messageParts[0] == '5') {
            $message = "$messageParts[2] is your OTP to validate your number with JustO. "
                    . "Use this to login to your account and start trading. Team JustO.";
            $templateId = '1707164336621470309';
        }

        $params = $this->prepareParameters();
		$params['Message'] = $message;
                $params['GSMID'] = 'VJUSTO';
                $params['PEID'] = '1701163522441281038';
                $params['UNICODE'] = 'TEXT';
                $params['TEMPID'] = $templateId;
		$params['MobileNo'] = implode(',', $tonumbers);

		$serviceURL = $this->getServiceURL(self::SERVICE_SEND);
		$httpClient = new Vtiger_Net_Client($serviceURL);
		$messageId = $httpClient->doGet($params);
                
		$queryResult = $this->query($messageId);
		$result = array(
			'id' => $messageId,
			'status' => $queryResult['status'],
			'error' => false
		);
		if ($queryResult['status'] == self::MSG_STATUS_FAILED) {
			$result['error'] = true;
		}
		$results = array();
		foreach ($tonumbers as $i => $tonumber) {
			$results[$i] = $result;
			$results[$i]['to'] = $tonumber;
		}

		return $results;
	}

	public function query($messageid) {
//		$params = array('username' => $this->_username, 'password' => $this->_password, 'msgid' => $messageid);
//		$serviceURL = $this->getServiceURL(self::SERVICE_QUERY);
//		$httpClient = new Vtiger_Net_Client($serviceURL);
		$response = $messageid;
		$result = array();
		if (stripos($response, 'Delivered') !== false) {
			$result['status'] = self::MSG_STATUS_DISPATCHED;
			$result['needlookup'] = 0;
			$result['statusmessage'] = 'Message delivered';
		} else if (stripos($response, '100') !== false) {
			$result['status'] = self::MSG_STATUS_PROCESSING;
			$result['needlookup'] = 1;
			$result['statusmessage'] = 'Message submitted for processing';
		} else {
			$result['status'] = self::MSG_STATUS_FAILED;
			$result['needlookup'] = 0;
			$result['statusmessage'] = 'Message delivery failed.';
		}

		return $result;
	}

}

?>