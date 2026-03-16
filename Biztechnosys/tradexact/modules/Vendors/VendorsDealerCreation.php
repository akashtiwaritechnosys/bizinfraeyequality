<?php
function handleVendorsDealerCreation($entityData)
{
    $data = $entityData->{'data'};
    require_once('modules/Users/Users.php');
	$focus = new Users();
 	$focus->column_fields['user_name'] =   $data['cf_897'];
	$focus->column_fields['first_name'] =  $data['vendorname'];
	$focus->column_fields['last_name'] =  $data['cf_875'];
	$focus->column_fields['status'] =  'Active';
	$focus->column_fields['is_admin'] =  'off';
	$focus->column_fields['user_password'] =   $data['cf_899'];
	$focus->column_fields['confirm_password'] =   $data['cf_899'];
	$focus->column_fields['email1'] =   $data['email'];
	$focus->column_fields['phone_mobile'] = $data['phone'];
	$focus->column_fields['roleid'] =  'H12';
	$focus->column_fields['tz'] =  'Asia/Kolkata';
	$focus->column_fields['title'] =  'Asia';
	$focus->save("Users");
}
