<?php
/*+**********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 ************************************************************************************/

class Mobile_APIV1_Controller {

	static $opControllers = array(
		'addAllBannerProductsToCart' => array('file' => '/api/ws/cart/addAllBannerProductsToCart.php', 'class' => 'Mobile_WS_addAllBannerProductsToCart'),
	    'getCartProductsAndWishListCount' => array('file' => '/api/ws/cart/getCartProductsAndWishListCount.php', 'class' => 'Mobile_WS_getCartProductsAndWishListCount'),
	    'generateInvoice' => array('file' => '/api/ws/order/generateInvoice.php', 'class' => 'Mobile_WS_generateInvoice'),
	    'cancelOrder' => array('file' => '/api/ws/order/cancelOrder.php', 'class' => 'Mobile_WS_cancelOrder'),
	    'getOrderListing' => array('file' => '/api/ws/order/getOrderListing.php', 'class' => 'Mobile_WS_getOrderListing'),
	    'updateCartProductQuantity' => array('file' => '/api/ws/cart/updateCartProductQuantity.php', 'class' => 'Mobile_WS_updateCartProductQuantity'),
	    'placeOrder' => array('file' => '/api/ws/placeOrder.php', 'class' => 'Mobile_WS_placeOrder'),
		'orderCreation' => array('file' => '/api/ws/orderCreation.php', 'class' => 'Mobile_WS_orderCreation'),
	    'updateProfile' => array('file' => '/api/ws/profile/updateProfile.php', 'class' => 'Mobile_WS_updateProfile'),
	    'removeProductFromCart' => array('file' => '/api/ws/cart/removeProductFromCart.php', 'class' => 'Mobile_WS_removeProductFromCart'),
	    'addToCart' => array('file' => '/api/ws/cart/addToCart.php', 'class' => 'Mobile_WS_addToCart'),
        'getCartProducts' => array('file' => '/api/ws/cart/getCartProducts.php', 'class' => 'Mobile_WS_getCartProducts'),
	    'forgotPasswordReset' => array('file' => '/api/ws/forgotPasswordReset.php', 'class' => 'Mobile_WS_forgotPasswordReset'),
        'forgotPassword' => array('file' => '/api/ws/forgotPassword.php', 'class' => 'Mobile_WS_forgotPassword'),
	    'getWishListProducts' => array('file' => '/api/ws/getWishListProducts.php', 'class' => 'Mobile_WS_getWishListProducts'),
	    'addtowishlist' => array('file' => '/api/ws/addtowishlist.php', 'class' => 'Mobile_WS_addtowishlist'),
	    'getGlobalSearch' => array('file' => '/api/ws/getGlobalSearch.php', 'class' => 'Mobile_WS_getGlobalSearch'),
	   'getOnlyProductsOfCategory' => array('file' => '/api/ws/getOnlyProductsOfCategory.php','class' => 'Mobile_WS_getOnlyProductsOfCategory'),
        'getProductsByCategory' => array('file' => '/api/ws/GetProductsByCategory.php','class' => 'Mobile_WS_GetProductsByCategory'),
        'topProductsByCategory' => array('file' => '/api/ws/topProductsByCategory.php','class' => 'Mobile_WS_topProductsByCategory'),
        'getProductDetails' => array('file' => '/api/ws/getProductDetails.php','class' => 'Mobile_WS_getProductDetails'),
        'getDealsOfTheDayProducts' => array('file' => '/api/ws/getDealsOfTheDayProducts.php','class' => 'Mobile_WS_getDealsOfTheDayProducts'),
        'getDealsOfTheDay' => array('file' => '/api/ws/getDealsOfTheDay.php','class' => 'Mobile_WS_getDealsOfTheDay'),
        'getBrands' => array('file' => '/api/ws/getBrands.php','class' => 'Mobile_WS_getBrands'),
        'getProductsOfBrands' => array('file' => '/api/ws/getProductsOfBrands.php','class' => 'Mobile_WS_getProductsOfBrands'),
        'getProductsBySubCategory' => array('file' => '/api/ws/getProductsBySubCategory.php','class' => 'Mobile_WS_getProductsBySubCategory'),
		'login'						=> array('file' => '/api/ws/Login.php',						'class' => 'Mobile_WS_Login'),
		'indexx'						=> array('file' => '/api/ws/indexx.php',						'class' => ''),

		'loginAndFetchModules'		=> array('file' => '/api/ws/LoginAndFetchModules.php',		'class' => 'Mobile_WS_LoginAndFetchModules'),
		'fetchModuleFilters'		=> array('file' => '/api/ws/FetchModuleFilters.php'  ,		'class' => 'Mobile_WS_FetchModuleFilters'),
		'filterDetailsWithCount'	=> array('file' => '/api/ws/FilterDetailsWithCount.php',	'class' => 'Mobile_WS_FilterDetailsWithCount'),
		'fetchAllAlerts'			=> array('file' => '/api/ws/FetchAllAlerts.php',			'class' => 'Mobile_WS_FetchAllAlerts'),
		'alertDetailsWithMessage'	=> array('file' => '/api/ws/AlertDetailsWithMessage.php',	'class' => 'Mobile_WS_AlertDetailsWithMessage'),
		'listModuleRecords'			=> array('file' => '/api/ws/ListModuleRecords.php',			'class' => 'Mobile_WS_ListModuleRecords'),
		'justolistModuleRecords' => array('file' => '/api/ws/JustoListModuleRecords.php',        'class' => 'Mobile_WS_JustoListModuleRecords'),
		'fetchRecord'				=> array('file' => '/api/ws/FetchRecord.php',				'class' => 'Mobile_WS_FetchRecord'),
		'fetchRecordWithGrouping'	=> array('file' => '/api/ws/FetchRecordWithGrouping.php',	'class' => 'Mobile_WS_FetchRecordWithGrouping'),
		'fetchRecordsWithGrouping'	=> array('file' => '/api/ws/FetchRecordsWithGrouping.php',	'class' => 'Mobile_WS_FetchRecordsWithGrouping'),
		'fetchReferenceRecords'		=> array('file' => '/api/ws/FetchReferenceRecords.php',		'class' => 'Mobile_WS_FetchReferenceRecords'),
		'describe'					=> array('file' => '/api/ws/Describe.php',					'class' => 'Mobile_WS_Describe'),
		'saveRecord'				=> array('file' => '/api/ws/SaveRecord.php',				'class' => 'Mobile_WS_SaveRecord'),
		'syncModuleRecords'			=> array('file' => '/api/ws/SyncModuleRecords.php',			'class' => 'Mobile_WS_SyncModuleRecords'),
		'query'						=> array('file' => '/api/ws/Query.php',						'class' => 'Mobile_WS_Query'),
		'queryWithGrouping'			=> array('file' => '/api/ws/QueryWithGrouping.php',			'class' => 'Mobile_WS_QueryWithGrouping'),
		'relatedRecordsWithGrouping'=> array('file' => '/api/ws/RelatedRecordsWithGrouping.php','class' => 'Mobile_WS_RelatedRecordsWithGrouping'),
		'deleteRecords'				=> array('file' => '/api/ws/DeleteRecords.php',				'class' => 'Mobile_WS_DeleteRecords'),
		'logout'					=> array('file' => '/api/ws/Logout.php',					'class' => 'Mobile_WS_Logout'),
		'fetchModules'				=> array('file' => '/api/ws/FetchModules.php',				'class' => 'Mobile_WS_FetchModules'),
		'userInfo'					=> array('file' => '/api/ws/UserInfo.php',					'class' => 'Mobile_WS_UserInfo'),
		'addRecordComment'			=> array('file' => '/api/ws/AddRecordComment.php',			'class' => 'Mobile_WS_AddRecordComment'),
		'history'					=> array('file' => '/api/ws/History.php',					'class' => 'Mobile_WS_History'),
		'taxByType'					=> array('file' => '/api/ws/TaxByType.php',					'class' => 'Mobile_WS_TaxByType'),
		'fetchModuleOwners'			=> array('file' => '/api/ws/FetchModuleOwners.php',			'class' => 'Mobile_WS_FetchModuleOwners'),
		'getMenuStructure'			=> array('file' => '/api/ws/GetMenuStructure.php',			'class' => 'Mobile_WS_GetMenuStructure'),
		'getTasksOverView'			=> array('file' => '/api/ws/TasksDueToday.php',				'class' => 'Mobile_WS_TasksDueToday'),
		'getProjectsOverView'		=> array('file' => '/api/ws/ProjectsDueToday.php',			'class' => 'Mobile_WS_ProjectsDueToday'),
		'getRecentlyClosedProjects'	=> array('file' => '/api/ws/getRecentlyClosedTasks.php',	'class' => 'Mobile_WS_RecentlyClosedTasks'),
		// 'getRecentlyClosedTasks'	=> array('file' => '/api/ws/getRecentlyClosedTasks.php',	'class' => 'Mobile_WS_RecentlyClosedTasks'),
		'getRecentlyClosedTasks'	=> array('file' => '/api/ws/getRecentlyClosedProjects.php',	'class' => 'Mobile_WS_RecentlyClosedProjects'),
		// 'getRecentlyClosedProjects'	=> array('file' => '/api/ws/getRecentlyClosedProjects.php',	'class' => 'Mobile_WS_RecentlyClosedProjects'),
		'getAppVersion' => array('file' => '/api/ws/crm/getAppVersion.php', 'class' => 'Mobile_WS_getAppVersion'),
		 'forgotPasswordMobileNumber' => array('file' => '/api/ws/forgotPasswordMobileNumber.php', 'class' => 'Mobile_WS_forgotPasswordMobileNumber'),
        'forgotPasswordResetMobileNumber' => array('file' => '/api/ws/forgotPasswordResetMobileNumber.php', 'class' => 'Mobile_WS_forgotPasswordResetMobileNumber'),
	'PreLoginWithOtp' => array('file' => '/api/ws/PreLoginWithOtp.php', 'class' => 'Mobile_WS_PreLoginWithOtp'),
        'DoOtpLogin' => array('file' => '/api/ws/DoOtpLogin.php', 'class' => 'Mobile_WS_DoOtpLogin'),
'registerWithCRM' => array('file' => '/api/ws/dashboard/registerWithCRM.php', 'class' => 'Mobile_WS_registerWithCRM'),
'reOrder' => array('file' => '/api/ws/order/reOrder.php', 'class' => 'Mobile_WS_reOrder'),
'getSalesPerson' => array('file' => '/api/ws/getSalesPerson.php','class' => 'Mobile_WS_getSalesPerson'),
'getDealerOutstanding' => array('file' => '/api/ws/getDealerOutstanding.php','class' => 'Mobile_WS_getDealerOutstanding'),
	);

	protected function initSession(Mobile_API_Request $request) {
		$sessionid = $request->getSession();
		return Mobile_API_Session::init($sessionid);
	}

	protected function getController(Mobile_API_Request $request) {
		$operation = $request->getOperation();
		if(isset(self::$opControllers[$operation])) {
			$operationFile = self::$opControllers[$operation]['file'];
			$operationClass= self::$opControllers[$operation]['class'];

			include_once dirname(__FILE__) . $operationFile;
			$operationController = new $operationClass;
			return $operationController;
		}
	}


	function process(Mobile_API_Request $request) {
		$operation = $request->getOperation();

		$response = false;
		$operationController = $this->getController($request);
		if($operationController) {
			$operationSession = false;
			if($operationController->requireLogin()) {
				$operationSession = $this->initSession($request);
				if($operationController->hasActiveUser() === false) {
					$operationSession = false;
				}
				if ( $operationController->getIsVerifiedUser() === 'notverifieduser') {
                    $operationSession = false;
                }
				//Mobile_WS_Utils::initAppGlobals();
			} else {
				// By-pass login
				$operationSession = true;
			}
			$operationSession = true;
			if($operationSession === false) {
				if ($operationController->getIsVerifiedUser() === 'notverifieduser') {
                    $response = new Mobile_API_Response();
                    $response->setError(1501, 'User Is Not Verified');
                } else {
                    $response = new Mobile_API_Response();
                    $response->setError(1501, 'Login required');
                }
			} else {

				try {
					$response = $operationController->process($request);
				} catch(Exception $e) {
					$response = new Mobile_API_Response();
					$response->setError($e->getCode(), $e->getMessage());
				}
			}

		} else {
			$response = new Mobile_API_Response();
			$response->setError(1404, 'Operation not found: ' . $operation);
		}

		if($response !== false) {
			echo $response->emitJSON();
		}
	}

	static function getInstance() {
		$instance = new static();
		return $instance;
	}
}
