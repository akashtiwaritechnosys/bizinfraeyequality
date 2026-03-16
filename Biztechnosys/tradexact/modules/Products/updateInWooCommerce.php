<?php
function updateWooCommerceProductViaAPI($productId, $updateData) {
    // WooCommerce API URL
    print_r("hi");exit;
    $apiUrl = "http://your-site.com/wp-json/wc/v3/products/" . $productId;

    // API Credentials
    $consumerKey = 'ck_your_consumer_key';
    $consumerSecret = 'cs_your_consumer_secret';

    // Prepare cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($updateData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode($consumerKey . ':' . $consumerSecret),
    ]);

    // Execute the request
    $response = curl_exec($ch);

    // Check for errors
    if (curl_errno($ch)) {
        return "cURL Error: " . curl_error($ch);
    }

    // Close cURL
    curl_close($ch);

    // Decode response
    $responseData = json_decode($response, true);

    // Return response
    return $responseData;
}

// Example usage
$productId = 123;
$updateData = [
    'name' => 'Updated Product Name',
    'regular_price' => '19.99',
    'stock_quantity' => 10,
];
$response = updateWooCommerceProductViaAPI($productId, $updateData);

print_r($response);





// CREATE
// <?php
// // ini_set('display_errors', 1);
// // ini_set('display_startup_errors', 1);
// // error_reporting(1);
// include_once('C:/wamp64/www/santon/config.inc.php');


// function syncProductToWooCommerce($entityData) {
//     // Extract record information 
//     global $adb, $log;
//     $recordInfo = is_object($entityData) ? $entityData->{'data'} : $entityData;
//     print_r($recordInfo);exit;
//     // WooCommerce API credentials and endpoint
//     $baseUrl = 'http://localhost/mywordpress/wp-json/wc/v3/products';
    
//     // Authentication credentials (from the original cURL)
//     $username = 'timpu';
//     $password = '1k20IMXS!(c2l@bh@eUr0Umq';

//     // Prepare the product data combining CRM and predefined WooCommerce data
//     $productData = [
//         'name' => $recordInfo['productname'] ?? 'Premium Quality',
//         'type' => 'simple',
//         'regular_price' => '21.99', 
//         'description' => $recordInfo['cf_919'],
//         'src' => $recordInfo['existingImages'] 
//     ];

//     // Initialize cURL
//     $ch = curl_init($baseUrl);

//     // Prepare headers
//     $headers = [
//         'Content-Type: application/json',
//         'Authorization: Basic ' . base64_encode($username . ':' . $password)
//     ];

//     // Set cURL options
//     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
//     curl_setopt($ch, CURLOPT_POST, true);
//     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($productData));
//     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

//     // Execute the request
//     $response = curl_exec($ch);

//     // Check for cURL errors
//     if (curl_errno($ch)) {
//         $error = curl_error($ch);
//         curl_close($ch);
//         return [
//             'status' => 'error',
//             'message' => 'cURL Error: ' . $error
//         ];
//     }

//     // Decode JSON response into an associative array
// $response_data = json_decode($response, true);
// // print_r($dbconfig['db_server'] );exit;
// // Check if 'id' exists in the response
// if (isset($response_data['id'])) {
//     // Print the ID
//     echo "Product ID: " . $response_data['id'];
//     'woocommerce_id' => $response_data['id'];

    
//     // $sql = "UPDATE `vtiger_products` 
//     // SET `woocommerce_id` = '" . $response_data['id'] . "' 
//     // WHERE `product_no` = 'PRO1514'";
// if ($conn->query($sql) === TRUE) {     echo "Record updated successfully."; }
//      else {     echo "Error updating record: " . $conn->error; } 
//      $conn->close();
    
// } else {
//     // Handle the case where 'id' is not found
//     echo "ID not found in the response.";
// }
// // print_r($adb);exit;



//     // Close cURL resource
//     curl_close($ch);

//     // Decode and return the response
//     $responseData = json_decode($response, true);

//     return [
//         'status' => 'success',
//         'woocommerce_response' => $responseData,
//         'sent_data' => $productData
//     ];
// }
// ?>



                                    {if $FIELD_MODEL->get('uitype') == "300"}
                                        <textarea id="cf_919" name="cf_919" class="ckeditor">{$FIELD_MODEL->get('fieldvalue')}</textarea>
                                    {else}
                                        {include file=vtemplate_path($FIELD_MODEL->getUITypeModel()->getTemplateName(), $MODULE)}
                                    {/if}


                                    {*<!--
/*********************************************************************************
** The contents of this file are subject to the vtiger CRM Public License Version 1.0
* ("License"); You may not use this file except in compliance with the License
* The Original Code is: vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
********************************************************************************/
-->*}
{strip}
	{if !empty($PICKIST_DEPENDENCY_DATASOURCE)}
		<input type="hidden" name="picklistDependency" value='{Vtiger_Util_Helper::toSafeHTML($PICKIST_DEPENDENCY_DATASOURCE)}' />
	{/if}

	<div name='editContent'>
		{if $DUPLICATE_RECORDS}
			<div class="fieldBlockContainer duplicationMessageContainer">
				<div class="duplicationMessageHeader"><b>{vtranslate('LBL_DUPLICATES_DETECTED', $MODULE)}</b></div>
				<div>{getDuplicatesPreventionMessage($MODULE, $DUPLICATE_RECORDS)}</div>
			</div>
		{/if}
		{foreach key=BLOCK_LABEL item=BLOCK_FIELDS from=$RECORD_STRUCTURE name=blockIterator}
			{if $BLOCK_FIELDS|@count gt 0}
				<div class='fieldBlockContainer' data-block="{$BLOCK_LABEL}">
					<h4 class='fieldBlockHeader'>{vtranslate($BLOCK_LABEL, $MODULE)}</h4>
					<hr>
					<table class="table table-borderless">
						<tr>
							{assign var=COUNTER value=0}
							{foreach key=FIELD_NAME item=FIELD_MODEL from=$BLOCK_FIELDS name=blockfields}
								{assign var="isReferenceField" value=$FIELD_MODEL->getFieldDataType()}
                                                                {assign var=FIELD_INFO value=$FIELD_MODEL->getFieldInfo()}
								{assign var="refrenceList" value=$FIELD_MODEL->getReferenceList()}
								{assign var="refrenceListCount" value=count($refrenceList)}
								{if $FIELD_MODEL->isEditable() eq true}
									{if $FIELD_MODEL->get('uitype') eq "19"}
										{if $COUNTER eq '1'}
											<td></td><td></td></tr><tr>
											{assign var=COUNTER value=0}
										{/if}
									{/if}
									{if $COUNTER eq 2}
									</tr><tr>
										{assign var=COUNTER value=1}
									{else}
										{assign var=COUNTER value=$COUNTER+1}
									{/if}
									<td class="fieldLabel alignMiddle">
										{if $MASS_EDITION_MODE}
											<input class="inputElement" id="include_in_mass_edit_{$FIELD_MODEL->getFieldName()}" data-update-field="{$FIELD_MODEL->getFieldName()}" type="checkbox">&nbsp;
										{/if}
										{if $isReferenceField eq "reference"}
											{if $refrenceListCount > 1}
												{assign var="DISPLAYID" value=$FIELD_MODEL->get('fieldvalue')}
												{assign var="REFERENCED_MODULE_STRUCTURE" value=$FIELD_MODEL->getUITypeModel()->getReferenceModule($DISPLAYID)}
												{if !empty($REFERENCED_MODULE_STRUCTURE)}
													{assign var="REFERENCED_MODULE_NAME" value=$REFERENCED_MODULE_STRUCTURE->get('name')}
												{/if}
												<select style="width: 140px;" class="select2 referenceModulesList">
													{foreach key=index item=value from=$refrenceList}
														<option value="{$value}" {if $value eq $REFERENCED_MODULE_NAME} selected {/if}>{vtranslate($value, $value)}</option>
													{/foreach}
												</select>
											{else}
												{vtranslate($FIELD_MODEL->get('label'), $MODULE)}
											{/if}
										{else if $FIELD_MODEL->get('uitype') eq "83"}
											{include file=vtemplate_path($FIELD_MODEL->getUITypeModel()->getTemplateName(),$MODULE) COUNTER=$COUNTER MODULE=$MODULE}
											{if $TAXCLASS_DETAILS}
												{assign 'taxCount' count($TAXCLASS_DETAILS)%2}
												{if $taxCount eq 0}
													{if $COUNTER eq 2}
														{assign var=COUNTER value=1}
													{else}
														{assign var=COUNTER value=2}
													{/if}
												{/if}
											{/if}
										{else}
											{if $MODULE eq 'Documents' && $FIELD_MODEL->get('label') eq 'File Name'}
												{assign var=FILE_LOCATION_TYPE_FIELD value=$RECORD_STRUCTURE['LBL_FILE_INFORMATION']['filelocationtype']}
												{if $FILE_LOCATION_TYPE_FIELD}
													{if $FILE_LOCATION_TYPE_FIELD->get('fieldvalue') eq 'E'}
														{vtranslate("LBL_FILE_URL", $MODULE)}&nbsp;<span class="redColor">*</span>
													{else}
														{vtranslate($FIELD_MODEL->get('label'), $MODULE)}
													{/if}
												{else}
													{vtranslate($FIELD_MODEL->get('label'), $MODULE)}
												{/if}
											{else}
												{vtranslate($FIELD_MODEL->get('label'), $MODULE)}
											{/if}
										{/if}
										&nbsp;{if $FIELD_MODEL->isMandatory() eq true} <span class="redColor">*</span> {/if}
									</td>
									{if $FIELD_MODEL->get('uitype') neq '83'}
										<td {if in_array($FIELD_MODEL->get('uitype'),array('19','69')) || $FIELD_NAME eq 'description' ||  (($FIELD_NAME eq 'recurringtype' or $FIELD_NAME eq 'reminder_time')  && in_array({$MODULE},array('Events','Calendar')))} class="fieldValue fieldValueWidth80"  colspan="3" {assign var=COUNTER value=$COUNTER+1} {elseif $FIELD_MODEL->get('uitype') eq '56'} class="fieldValue checkBoxType" {elseif $isReferenceField eq 'reference' or $isReferenceField eq 'multireference' } class="fieldValue p-t-8" {else}class="fieldValue" {/if}>
											{include file=vtemplate_path($FIELD_MODEL->getUITypeModel()->getTemplateName(),$MODULE)}
										</td>
									{/if}
									<div>
									{if $FIELD_MODEL->get('uitype') == "300ss"}
									<textarea id="cf_919" name="cf_919" class="ckeditor">{$FIELD_MODEL->get('fieldvalue')}</textarea>
								{else}
									{include file=vtemplate_path($FIELD_MODEL->getUITypeModel()->getTemplateName(), $MODULE)}
								{/if}
								<script type="text/javascript">
                            {literal} jQuery(document).ready(function(){
                                CKEDITOR.replace('cf_919', {height: '100%', width: '50%'});
                            }){/literal}
                        </script>
						</div>
								{/if}
							{/foreach}
							{*If their are odd number of fields in edit then border top is missing so adding the check*}
							{if $COUNTER is odd}
								<td></td>
								<td></td>
							{/if}
						</tr>
					</table>
				</div>
			{/if}
		{/foreach}
	</div>
{/strip}
