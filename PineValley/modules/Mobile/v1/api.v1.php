<?php

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Mobile_APIV1_Controller
{

	static $opControllers = array(
		'getModuleRelations' => array('file' => '/api/ws/crm/getModuleRelations.php', 'class' => 'Mobile_WS_getModuleRelations'),
		'login'						=> array('file' => '/api/ws/Login.php',						'class' => 'Mobile_WS_Login'),
		'loginAndFetchModules'		=> array('file' => '/api/ws/LoginAndFetchModules.php',		'class' => 'Mobile_WS_LoginAndFetchModules'),
		'fetchModuleFilters'		=> array('file' => '/api/ws/FetchModuleFilters.php',		'class' => 'Mobile_WS_FetchModuleFilters'),
		'filterDetailsWithCount'	=> array('file' => '/api/ws/FilterDetailsWithCount.php',	'class' => 'Mobile_WS_FilterDetailsWithCount'),
		'fetchAllAlerts'			=> array('file' => '/api/ws/FetchAllAlerts.php',			'class' => 'Mobile_WS_FetchAllAlerts'),
		'alertDetailsWithMessage'	=> array('file' => '/api/ws/AlertDetailsWithMessage.php',	'class' => 'Mobile_WS_AlertDetailsWithMessage'),
		'listModuleRecords'			=> array('file' => '/api/ws/ListModuleRecords.php',			'class' => 'Mobile_WS_ListModuleRecords'),
		'fetchRecord'				=> array('file' => '/api/ws/FetchRecord.php',				'class' => 'Mobile_WS_FetchRecord'),
		'fetchRecordWithGrouping'	=> array('file' => '/api/ws/FetchRecordWithGrouping.php',	'class' => 'Mobile_WS_FetchRecordWithGrouping'),
		'fetchRecordsWithGrouping'	=> array('file' => '/api/ws/FetchRecordsWithGrouping.php',	'class' => 'Mobile_WS_FetchRecordsWithGrouping'),
		'fetchReferenceRecords'		=> array('file' => '/api/ws/FetchReferenceRecords.php',		'class' => 'Mobile_WS_FetchReferenceRecords'),
		'describe'					=> array('file' => '/api/ws/Describe.php',					'class' => 'Mobile_WS_Describe'),
		'saveRecord'				=> array('file' => '/api/ws/SaveRecord.php',				'class' => 'Mobile_WS_SaveRecord'),
		'syncModuleRecords'			=> array('file' => '/api/ws/SyncModuleRecords.php',			'class' => 'Mobile_WS_SyncModuleRecords'),
		'query'						=> array('file' => '/api/ws/Query.php',						'class' => 'Mobile_WS_Query'),
		'queryWithGrouping'			=> array('file' => '/api/ws/QueryWithGrouping.php',			'class' => 'Mobile_WS_QueryWithGrouping'),
		'relatedRecordsWithGrouping' => array('file' => '/api/ws/RelatedRecordsWithGrouping.php', 'class' => 'Mobile_WS_RelatedRecordsWithGrouping'),
		'deleteRecords'				=> array('file' => '/api/ws/DeleteRecords.php',				'class' => 'Mobile_WS_DeleteRecords'),
		'logout'					=> array('file' => '/api/ws/Logout.php',					'class' => 'Mobile_WS_Logout'),
		'fetchModules'				=> array('file' => '/api/ws/FetchModules.php',				'class' => 'Mobile_WS_FetchModules'),
		'userInfo'					=> array('file' => '/api/ws/UserInfo.php',					'class' => 'Mobile_WS_UserInfo'),
		'addRecordComment'			=> array('file' => '/api/ws/AddRecordComment.php',			'class' => 'Mobile_WS_AddRecordComment'),
		'history'					=> array('file' => '/api/ws/History.php',					'class' => 'Mobile_WS_History'),
		'taxByType'					=> array('file' => '/api/ws/TaxByType.php',					'class' => 'Mobile_WS_TaxByType'),
		'fetchModuleOwners'			=> array('file' => '/api/ws/FetchModuleOwners.php',			'class' => 'Mobile_WS_FetchModuleOwners'),
		'getMenuStructure'			=> array('file' => '/api/ws/GetMenuStructure.php',			'class' => 'Mobile_WS_GetMenuStructure'),
		'getRecordComments'	=> array('file' => '/api/ws/getRecordComments.php',	'class' => 'Mobile_WS_getRecordComments'),
		'saveUserRecord'	=> array('file' => '/api/ws/saveUserRecord.php',	'class' => 'Mobile_WS_saveUserRecord'),
		'saveUser'	=> array('file' => '/api/ws/saveUser.php',	'class' => 'Mobile_WS_saveUser'),
		'DescribeUserForSignUp'	=> array('file' => '/api/ws/crm/DescribeUserForSignUp.php',	'class' => 'Mobile_WS_DescribeUserForSignUp'),
		'UserSignUp'	=> array('file' => '/api/ws/crm/UserSignUp.php',	'class' => 'Mobile_WS_UserSignUp'),
		'PreUserSignUp'	=> array('file' => '/api/ws/crm/PreUserSignUp.php',	'class' => 'Mobile_WS_PreUserSignUp'),
		'GetInitData'	=> array('file' => '/api/ws/Users/GetInitData.php',	'class' => 'Mobile_WS_GetInitData'),
		'GetUserOfficeDependancy'	=> array('file' => '/api/ws/Users/GetUserOfficeDependancy.php',	'class' => 'Mobile_WS_GetUserOfficeDependancy'),
		'GetUserLevelDependancy'	=> array('file' => '/api/ws/Users/GetUserLevelDependancy.php',	'class' => 'Mobile_WS_GetUserLevelDependancy'),
		'GetUserTypeBasedOnUName'	=> array('file' => '/api/ws/Users/GetUserTypeBasedOnUName.php',	'class' => 'Mobile_WS_GetUserTypeBasedOnUName'),
		'GetTicketType'	=> array('file' => '/api/ws/HelpDesk/GetTicketType.php',	'class' => 'Mobile_WS_GetTicketType'),
		'ResendOTP'	=> array('file' => '/api/ws/crm/ResendOTP.php',	'class' => 'Mobile_WS_ResendOTP'),
		'GetSRFieldsBaasedOnType'	=> array('file' => '/api/ws/HelpDesk/GetSRFieldsBaasedOnType.php',	'class' => 'Mobile_WS_GetSRFieldsBaasedOnType'),
		'GetSRTypeCounts' => array('file' => '/api/ws/HelpDesk/GetSRTypeCounts.php',	'class' => 'Mobile_WS_GetSRTypeCounts'),
		'PreResetPassword' => array('file' => '/api/ws/crm/PreResetPassword.php',	'class' => 'Mobile_WS_PreResetPassword'),
		'ResetPassword' => array('file' => '/api/ws/crm/ResetPassword.php',	'class' => 'Mobile_WS_ResetPassword'),
		'GetSRList' => array('file' => '/api/ws/HelpDesk/GetSRList.php',	'class' => 'Mobile_WS_GetSRList'),
		'GetProfileInfo' => array('file' => '/api/ws/Users/GetProfileInfo.php',	'class' => 'Mobile_WS_GetProfileInfo'),
		'GetPickListValuesOfField' => array('file' => '/api/ws/crm/GetPickListValuesOfField.php',	'class' => 'Mobile_WS_GetPickListValuesOfField'),
		'GetAllAccessibleUsers' => array('file' => '/api/ws/crm/GetAllAccessibleUsers.php',	'class' => 'Mobile_WS_GetAllAccessibleUsers'),
		'UploadAttachment' => array('file' => '/api/ws/crm/UploadAttachment.php',	'class' => 'Mobile_WS_UploadAttachment'),
		'GetRecordDetail' => array('file' => '/api/ws/HelpDesk/GetRecordDetail.php',	'class' => 'Mobile_WS_GetRecordDetail'),
		'UpdateProfile' => array('file' => '/api/ws/Users/UpdateProfile.php',	'class' => 'Mobile_WS_UpdateProfile'),
		'UpdateLeaveStatus' => array('file' => '/api/ws/Users/UpdateLeaveStatus.php',	'class' => 'Mobile_WS_UpdateLeaveStatus'),
		'GetALLData' => array('file' => '/api/ws/crm/GetALLData.php',	'class' => 'Mobile_WS_GetALLData'),
		'GetRecordModelFromTicket' => array('file' => '/api/ws/ServiceReports/GetRecordModelFromTicket.php',	'class' => 'Mobile_WS_GetRecordModelFromTicket'),
		'GetPincodeInfo' => array('file' => '/api/ws/crm/GetPincodeInfo.php',	'class' => 'Mobile_WS_GetPincodeInfo'),
		'AjaxEdit' => array('file' => '/api/ws/crm/AjaxEdit.php',	'class' => 'Mobile_WS_AjaxEdit'),
		'GetAllPicklistFieldsOfModule' => array('file' => '/api/ws/crm/GetAllPicklistFieldsOfModule.php',	'class' => 'Mobile_WS_GetAllPicklistFieldsOfModule'),
		'DescribeWithGrouping' => array('file' => '/api/ws/crm/DescribeWithGrouping.php',	'class' => 'Mobile_WS_DescribeWithGrouping'),
		'SRStatusPercent' => array('file' => '/api/ws/DashBoard/SRStatusPercent.php',	'class' => 'Mobile_WS_SRStatusPercent'),
		'GetEquipmentDetail' => array('file' => '/api/ws/Equipment/GetEquipmentDetail.php',	'class' => 'Mobile_WS_GetEquipmentDetail'),
		'GetAllAggregateInfo' => array('file' => '/api/ws/ServiceReports/GetAllAggregateInfo.php',	'class' => 'Mobile_WS_GetAllAggregateInfo'),
		'GetDeliveryNotesDetail' => array('file' => '/api/ws/DeliveryNotes/GetDeliveryNotesDetail.php',	'class' => 'Mobile_WS_GetDeliveryNotesDetail'),
		'GetAllMatchingSubAssebly' => array('file' => '/api/ws/ServiceReports/GetAllMatchingSubAssebly.php',	'class' => 'Mobile_WS_GetAllMatchingSubAssebly'),
		'GetWarrantableCheck' => array('file' => '/api/ws/ServiceReports/GetWarrantableCheck.php',	'class' => 'Mobile_WS_GetWarrantableCheck'),
		'GetSalesorderList' => array('file' => '/api/ws/GetSalesorderList.php',	'class' => 'Mobile_WS_GetSalesorderList'),
		'GetRecordModelFromSO' => array('file' => '/api/ws/ServiceOrder/GetRecordModelFromSO.php',	'class' => 'Mobile_WS_GetRecordModelFromSO'),
		'validateSTONumber' => array('file' => '/api/ws/FailedParts/validateSTONumber.php',	'class' => 'Mobile_WS_validateSTONumber'),
		'BGValuesStatusWise' => array('file' => '/api/ws/BankGuarantee/BGValuesStatusWise.php',	'class' => 'Mobile_WS_BGValuesStatusWise'),
		'GetBGList' => array('file' => '/api/ws/BankGuarantee/GetBGList.php',	'class' => 'Mobile_WS_GetBGList'),
		'GetALLPincodeInfo' => array('file' => '/api/ws/crm/GetALLPincodeInfo.php',	'class' => 'Mobile_WS_GetALLPincodeInfo'),
		'GetALLAggregatesInfo' => array('file' => '/api/ws/Equipment/GetALLAggregatesInfo.php',	'class' => 'Mobile_WS_GetALLAggregatesInfo'),
		'DownloadFile' => array('file' => '/api/ws/Documents/DownloadFile.php',	'class' => 'Mobile_WS_DownloadFile'),
		'DownloadPDFReport' => array('file' => '/api/ws/Documents/DownloadPDFReport.php',	'class' => 'Mobile_WS_DownloadPDFReport'),
		'ChangeNewPassword' => array('file' => '/api/ws/crm/ChangePassword.php',	'class' => 'Mobile_WS_ChangeNewPassword'),
		'DeleteAttachment' => array('file' => '/api/ws/Documents/DeleteAttachment.php',	'class' => 'Mobile_WS_DeleteAttachment'),
		'registerDeviceIdWithCRM' => array('file' => '/api/ws/crm/registerDeviceIdWithCRM.php',	'class' => 'Mobile_WS_registerDeviceIdWithCRM'),
		'getCInstanceURL'	=> array('file' => '/api/ws/crm/getCInstanceURL.php',	'class' => 'Mobile_WS_getCInstanceURL'),
		'onboarding' => array('file' => '/api/ws/onBoarding.php',	'class' => 'Mobile_WS_onboarding'),
		'Registration' => array('file' => '/api/ws/Registration.php',	'class' => 'Mobile_WS_UserRegistration'),
		'OwnerRegistration' => array('file' => '/api/ws/OwnerRegistration.php', 'class' => 'Mobile_WS_OwnerRegistration'),
		'OTPGeneration' => array('file' => '/api/ws/OTPGeneration.php', 'class' => 'Mobile_WS_OTPGeneration'),
		'GetPicklist' => array('file' => '/api/ws/GetPicklist.php', 'class' => 'Mobile_WS_GetPicklist'),
		'UploadAttachment' => array('file' => '/api/ws/crm/UploadAttachment.php',	'class' => 'Mobile_WS_UploadAttachment'),
		'OwnerRegistrationSecond' => array('file' => '/api/ws/OwnerRegistrationSecond.php',   'class' => 'Mobile_WS_OwnerRegistration_Second'),
		'VerifiedOTP' => array('file' => '/api/ws/Users/VerifiedOTP.php',  'class' => 'Mobile_WS_VerifiedOTP'),
		'Count' => array('file' => '/api/ws/Count.php', 'class' => 'Mobile_WS_GetModuleRecordCounts'),
		'GetOwnerProfileInfo' => array('file' => '/api/ws/GetOwnerProfileInfo.php', 'class' => 'Mobile_WS_GetOwnerProfileInfo'),
		'ChangePassword' => array('file' => '/api/ws/Users/ChangePassword.php',	'class' => 'Mobile_WS_ChangePassword'),
		'FilterNotice'	=> array('file' => '/api/ws/FilterNotice.php',	'class' => 'Mobile_WS_FilterNotice'),
		'OwnerLogin' => array('file' => '/api/ws/OwnerLogin.php', 'class' => 'Mobile_WS_OwnerLogin'),
		'CheckOwnerExists' => array('file' => '/api/ws/CheckOwnerExists.php', 'class' => 'Mobile_WS_CheckOwnerExists'),
		'UpdateOwner' => array('file' => '/api/ws/UpdateOwner.php', 'class' => 'Mobile_WS_UpdateOwner'),
		'DeleteAccount' => array('file' => '/api/ws/DeleteAccount.php', 'class' => 'Mobile_WS_DeleteAccount'),
		'PasscodeGeneration' => array('file' => '/api/ws/PasscodeGeneration.php', 'class' => 'Mobile_WS_PasscodeGeneration'),
		'PasscodeVerification' => array('file' => '/api/ws/PasscodeVerification.php', 'class' => 'Mobile_WS_PasscodeVerification'),
		'PasscodeRenew' => array('file' => '/api/ws/PasscodeRenew.php', 'class' => 'Mobile_WS_PasscodeRenew'),
		'PasscodeVerificationWatertank' => array('file' => '/api/ws/PasscodeVerificationWatertank.php', 'class' => 'Mobile_WS_PasscodeVerificationWatertank'),
		'CancelRecords' => array('file' => '/api/ws/CancelRecords.php',	'class' => 'Mobile_WS_CancelRecords'),
		'GetMobileNumber' => array('file' => '/api/ws/GetMobileNumber.php', 'class' => 'Mobile_WS_GetMobileNumber'),
		'loginNew' => array('file' => '/api/ws/LoginNew.php', 'class' => 'Mobile_Ws_LoginNew'),
		'SocietyRegistration' => array('file' => '/api/ws/SocietyRegistration.php', 'class' => 'Mobile_WS_SocietyRegistration'),
		'PasscodeForDomesticHelp' => array('file' => '/api/ws/PasscodeForDomesticHelp.php', 'class' => 'Mobile_WS_PasscodeForDomesticHelp'),
		'RatingAndFeedBack'	=> array('file' => '/api/ws/HelpDesk/RatingAndFeedBack.php',	'class' => 'Mobile_WS_RatingAndFeedBack'),
		'DemostichelpPasscodeVerificaion' => array('file' => '/api/ws/DemostichelpPasscodeVerificaion.php', 'class' => 'Mobile_WS_DemostichelpPasscodeVerificaion'),
		'FilterBlock' => array('file' => '/api/ws/FilterBlock.php', 'class' => 'Mobile_WS_FilterBlock'),
		'FilterFlat' => array('file' => '/api/ws/FilterFlat.php', 'class' => 'Mobile_WS_FilterFlat'),
		'getSocietyList' => array('file' => '/api/ws/getSocietyList.php', 'class' => 'Mobile_WS_getSocietyList'),
		'getAnnouncement' => array('file' => '/api/ws/getAnnouncement.php', 'class' => 'Mobile_WS_getAnnouncement'),
		'FetchInOutDetails' => array('file' => '/api/ws/FetchInOutDetails.php', 'class' => 'Mobile_WS_FetchInOutDetails'),
		'AddToFlat' => array('file' => '/api/ws/AddToFlat.php', 'class' => 'Mobile_WS_AddToFlat'),
		'FaceAttendance' => array('file' => '/api/ws/FaceAttendance.php', 'class' => 'Mobile_WS_FaceAttendance'),
		'testMiddleware' => array('file' => '/api/ws/test_middleware.php', 'class' => 'Mobile_WS_TestMiddleware'),
		'FetchAttendanceDetails' => array('file' => '/api/ws/FetchAttendanceDetails.php', 'class' => 'Mobile_WS_FetchAttendanceDetails'),
		'getRoleBaseAssignedPicklist' => array('file' => '/api/ws/crm/getRoleBaseAssignedPicklist.php',	'class' => 'Mobile_WS_getRoleBaseAssignedPicklist'),
		'CreateSuperAdmin' => array('file' => '/api/ws/CreateSuperAdmin.php',  'class' => 'Mobile_WS_CreateSuperAdmin'),
		'like' => array('file' => '/api/ws/Like.php', 'class' => 'Mobile_WS_LikePoll'),
		'ModuleRecords' => array('file' => '/api/ws/ModuleRecords.php', 'class' => 'Mobile_WS_ModuleRecords'),
		'RemoveDomesticHelp' => array('file' => '/api/ws/RemoveDomesticHelp.php', 'class' => 'Mobile_WS_RemoveDomesticHelp'),
		'PreLogin' => array('file' => '/api/ws/PreLogin.php', 'class' => 'Mobile_WS_PreLogin'),
		'DoOTPLogin' => array('file' => '/api/ws/DoOTPLogin.php', 'class' => 'Mobile_WS_DoOTPLogin'),
		'getAppVersionName' =>  array('file' => '/api/ws/Users/GetAppVersionName.php', 'class' => 'Mobile_WS_getAppVersionName'),
		'timeslot' => array('file' => '/api/ws/AmenitiesTimeSlot.php', 'class' => 'Mobile_WS_AmenitiesTimeSlot'),
		'notificationapprov' => array('file' => '/api/ws/notificationapprov.php', 'class' => 'Mobile_WS_notificationapprov'),
		'ModuleRecordDetails' => array('file' => '/api/ws/ModuleRecordDetails.php', 'class' => 'Mobile_WS_ModuleRecordDetails'),
		'listCombinedApprovals' => array('file' => '/api/ws/CombinedPastApproval.php', 'class' => 'Mobile_WS_CombinedPastApprovals'),
		'GetPatrollingRoute' => array('file' => '/api/ws/GetPatrollingRoute.php', 'class' => 'Mobile_WS_GetPatrollingRoute'),
		'MarkRecordsAsRead' => array('file' => '/api/ws/MarkRecordsAsRead.php', 'class' => 'Mobile_WS_MarkRecordsAsRead'),
		'SendMessage' => array('file' => '/api/ws/SendChatMessage.php', 'class' => 'Mobile_WS_sendChatMessage'),
		'GetChatMessages' => array('file' => '/api/ws/GetChatMessages.php', 'class' => 'Mobile_WS_getChatMessages'),
		'chatSSE' => array('file' => '/api/ws/ChatSSE.php', 'class' => 'Mobile_WS_chatSSE'),
		'markMessagesAsRead' => array('file' => '/api/ws/markMessagesAsRead.php', 'class' => 'Mobile_WS_markMessagesAsRead'),
		'getChatList' => array('file' => '/api/ws/GetChatList.php', 'class' => 'Mobile_WS_getChatList')
	);

	protected function initSession(Mobile_API_Request $request)
	{
		$sessionid = $request->getSession();
		return Mobile_API_Session::init($sessionid);
	}

	protected function getController(Mobile_API_Request $request)
	{
		$operation = $request->getOperation();
		if (isset(self::$opControllers[$operation])) {
			$operationFile = self::$opControllers[$operation]['file'];
			$operationClass = self::$opControllers[$operation]['class'];

			include_once dirname(__FILE__) . $operationFile;
			$operationController = new $operationClass;
			return $operationController;
		}
	}

	function getUserDetailsUNameAndPass($userUniqueId)
	{
		global $adb;
		$sql = 'select user_name,user_password from vtiger_users '
			. ' where vtiger_users.id = ? and vtiger_users.deleted = 0';
		$sqlResult = $adb->pquery($sql, array($userUniqueId));
		$num_rows = $adb->num_rows($sqlResult);
		if ($num_rows == 1) {
			$dataRow = $adb->fetchByAssoc($sqlResult, 0);
			return $dataRow;
		} else {
			return false;
		}
	}

	function process(Mobile_API_Request $request)
	{
		$operation = $request->getOperation();
		$response = false;
		$operationController = $this->getController($request);
		if ($operationController) {
			$operationSession = false;
			if ($operationController->requireLogin()) {
				// $operationSession = $this->initSession($request);
				require __DIR__ . DIRECTORY_SEPARATOR . 'autoload.php';
				$userUniqueId = $request->get('useruniqueid');
				// print_r($userUniqueId);
				// die();
				if (empty($userUniqueId)) {
					$response = new Mobile_API_Response();
					$response->setError(1501, 'userUniqueId is Empty');
					echo $response->emitJSON();
					exit();
				}
				$data = $this->getUserDetailsUNameAndPass($userUniqueId);
				$key = "ONSGVGFDKNBXVDAWTYSVSCDX" . $data['user_password'] . $data['user_name'];
				$jwt = $request->get('access_token');
				try {
					$decoded = JWT::decode($jwt, new Key($key, 'HS256'));
					global $authenticated_user_id;
					$authenticated_user_id = $decoded->{'userid'};
					$_SESSION["authenticated_user_id"] =  $decoded->{'userid'};
					$operationSession = true;
					$operationController->hasActiveUser();
				} catch (Exception $e) {
					$operationSession = false;
					$response = new Mobile_API_Response();
					$response->setError(1501, 'Invalid Access Token');
				}
			} else {
				// By-pass login
				$operationSession = true;
			}

			if ($operationSession === false) {
				$response = new Mobile_API_Response();
				$response->setError(1501, 'Invalid Access Token');
			} else {

				try {
					$response = $operationController->process($request);
				} catch (Exception $e) {
					$response = new Mobile_API_Response();
					$response->setError($e->getCode(), $e->getMessage());
				}
			}
		} else {
			$response = new Mobile_API_Response();
			$response->setError(1404, 'Operation not found: ' . $operation);
		}

		if ($response !== false) {
			echo $response->emitJSON();
		}
	}

	static function getInstance()
	{
		$instance = new static();
		return $instance;
	}
}
