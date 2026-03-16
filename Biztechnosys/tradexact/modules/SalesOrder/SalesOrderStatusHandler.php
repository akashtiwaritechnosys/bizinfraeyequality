<?php
class SalesOrderStatusHandler extends VTEventHandler
{
	function handleEvent($eventName, $entityData)
	{
		if ($eventName == 'vtiger.entity.aftersave') {

			global $site_URL,$adb,$current_user;
			$moduleName = $entityData->getModuleName();
			$entityId = $entityData->getId();
			$status = $entityData->get('sostatus');
			if ($moduleName == 'SalesOrder') {
				$currentUser=$current_user->id;

				date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)

				$currentDateTime=date('d-m-Y H:i A');
				$query=$adb->pquery("select first_name,last_name from vtiger_users where id=".$currentUser);
                $fname=$adb->query_result($query,0,'first_name');
                $lname=$adb->query_result($query,0,'last_name');
                $username=$fname.' '.$lname;

				if($status == 'Confirmed')
				{
				$adb->pquery("UPDATE `vtiger_salesordercf` SET `cf_1223`='$currentDateTime' WHERE `salesorderid` =".$entityId); 
			    }

			    if($status == 'Approved')
				{
				$adb->pquery("UPDATE `vtiger_salesordercf` SET `cf_1227`='$currentDateTime',`cf_1229`='$username'  WHERE `salesorderid` =".$entityId); 
			    }
			 //    if($status == 'Billed')
				// {
				// $adb->pquery("UPDATE `vtiger_salesordercf` SET `cf_1395`='$currentDateTime',`cf_1397`='$username'  WHERE `salesorderid` =".$entityId); 
			 //    }
			    if($status == 'Dispatched')
				{
				$adb->pquery("UPDATE `vtiger_salesordercf` SET `cf_1235`='$currentDateTime',`cf_1237`='$username'  WHERE `salesorderid` =".$entityId); 
			    }
			    if($status == 'Delivered')
				{
				$adb->pquery("UPDATE `vtiger_salesordercf` SET `cf_1239`='$currentDateTime',`cf_1241`='$username'  WHERE `salesorderid` =".$entityId); 
			    }
			}
		}
	}
}
