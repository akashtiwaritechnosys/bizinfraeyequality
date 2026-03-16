
<?php

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include_once dirname(__FILE__) . '/FetchRecordWithGrouping.php';

include_once 'include/Webservices/Create.php';
include_once 'include/Webservices/Update.php';

class Mobile_WS_orderCreation extends Mobile_WS_FetchRecordWithGrouping
{
    protected $recordValues = false;
    protected $discountAmount = 0;

    protected function processRetrieve(Mobile_API_Request $request)
    {
        return $this->recordValues;
    }

    function process(Mobile_API_Request $request)
    {
        
        $filePath = "C:\Users\admin\Documents/testfile.txt";

        // Open or create the file
        $myfile = fopen($filePath, "a") or die("Unable to open file!");

        // Read raw POST data
        $rawData = file_get_contents("php://input");

        // Check if data is received
        if ($rawData === false) {
            fwrite($myfile, "No data received" . PHP_EOL);
        } else {
            // Log raw data
            fwrite($myfile, $rawData . PHP_EOL);
        }

        // Close the file
        fclose($myfile);
      
exit;
        global $current_user;
        $current_user = $this->getActiveUser();

        $response = new Mobile_API_Response();
        $module = 'SalesOrder';
        $recordid = $request->get('record');
        print_r($recordid);
        exit;
        $woocommerceOrder = $this->getWooCommerceOrder();

        if (!$woocommerceOrder) {
            $products['message'] = "There are no products in Cart";
            $response->setResult($products);
            return $response;
        }

        $dataRow = $this->getCompatibleFields();
        $addressMap = [];
        $recordInstance = '';
        if (!empty($dataRow)) {
            $assignableAccountId = $dataRow['accountid'];
            if (!empty($assignableAccountId)) {
                if ($current_user->roleid == 'H14') {
                    $recordInstance = Vtiger_Record_Model::getInstanceById($assignableAccountId, 'Accounts');
                } else {
                    $recordInstance = Vtiger_Record_Model::getInstanceById($assignableAccountId, 'Vendors');
                }
                $this->mapAddressFields($recordInstance, $addressMap);
            } else {
                $response->setError(1501, "Unable to Place Order, May be Dealer is removed From database");
                return $response;
            }
            $assignableUserId = $dataRow['smownerid'];
        } else {
            $response->setError(1501, "Unable to Place Order, May be Dealer is removed From database");
            return $response;
        }

        $values = $this->prepareOrderData($woocommerceOrder, $addressMap, $assignableAccountId, $assignableUserId);

        require_once('modules/Users/CreateUserPrivilegeFile.php');
        createUserPrivilegesfile($current_user->id);

        if (empty($values)) {
            $response->setError(1501, "Values cannot be empty!");
            return $response;
        }

        try {
            if (vtws_recordExists($recordid)) {
                if (!empty($recordid) && !$this->isTemplateRecordRequest($request)) {
                    $this->recordValues = vtws_retrieve($recordid, $current_user);
                } else {
                    $this->recordValues = array();
                }
                foreach ($values as $name => $value) {
                    $this->recordValues[$name] = $value;
                }
                if (isset($this->recordValues['id'])) {
                    $this->recordValues = vtws_update($this->recordValues, $current_user);
                } else {
                    $this->recordValues['source'] = 'MOBILE';
                    $this->recordValues = vtws_create($module, $this->recordValues, $current_user);
                }
                $this->updateOrderDetails($this->recordValues['id']);
                $request->set('record', $this->recordValues['id']);
                $moduleModel = Settings_Vtiger_CustomRecordNumberingModule_Model::getInstance('SalesOrder');
                $moduleModel->updateRecordsWithSequence();
                $response = parent::process($request);
                return $response;
            } else {
                $response->setError("RECORD_NOT_FOUND", "Record does not exist");
                return $response;
            }
        } catch (DuplicateException $e) {
            $response->setError($e->getCode(), $e->getMessage());
        } catch (Exception $e) {
            $response->setError($e->getCode(), $e->getMessage());
        }
        return $response;
    }

    function getWooCommerceOrder()
    {
        // Get webhook payload (WooCommerce sends data as JSON in POST requests)
        $rawData = file_get_contents("php://input");
        $woocommerceOrder = json_decode($rawData, true);

        // Verify payload (optional, if you set a secret in the WooCommerce webhook settings)
        $headers = getallheaders();
        $receivedSignature = $headers['X-WC-Webhook-Signature'] ?? '';
        $secret = '{t/~O75|Ms5t%wtUXVz#v;f+)<+{o -TMupecMDdN?};$m0WtO'; // Replace with your WooCommerce webhook secret

        if (!empty($secret)) {
            $computedSignature = base64_encode(hash_hmac('sha256', $rawData, $secret, true));
            if ($receivedSignature !== $computedSignature) {
                throw new Exception("Invalid webhook signature.");
            }
        }

        // Return parsed order data
        return $woocommerceOrder;
    }


    function mapAddressFields($recordInstance, &$addressMap)
    {
        $addressArray = array('bill_city', 'bill_code', 'bill_country', 'bill_pobox', 'bill_state', 'bill_street', 'taluk', 'landmark', 'shopno', 'district', 'ship_city', 'ship_code', 'ship_country', 'ship_pobox', 'ship_state', 'ship_street', 'ship_taluk', 'ship_landmark', 'ship_shopno', 'ship_district');
        foreach ($addressArray as $addressKey) {
            $addressMap[$addressKey] = $recordInstance->get($addressKey);
        }
    }

    function prepareOrderData($woocommerceOrder, $addressMap, $assignableAccountId, $assignableUserId)
    {
        $orderCreatedBy = "Order created By " . $woocommerceOrder['billing']['first_name'] . " " . $woocommerceOrder['billing']['last_name'] . " on " . date("Y-m-d h:i:sa");
        $currentDateTime = date('d-m-Y H:i A');

        return [
            'assigned_user_id' => '19x' . $assignableUserId,
            'subject' => $woocommerceOrder['billing']['first_name'] . ' ' . $woocommerceOrder['billing']['last_name'],

            // Billing Address
            'bill_city' => $woocommerceOrder['billing']['city'],
            'bill_code' => $woocommerceOrder['billing']['postcode'],
            'bill_country' => $woocommerceOrder['billing']['country'],
            'bill_state' => $woocommerceOrder['billing']['state'],
            'bill_street' => $woocommerceOrder['billing']['address_1'] .
                (!empty($woocommerceOrder['billing']['address_2'])
                    ? ', ' . $woocommerceOrder['billing']['address_2']
                    : ''),

            // Shipping Address
            'ship_city' => $woocommerceOrder['shipping']['city'],
            'ship_code' => $woocommerceOrder['shipping']['postcode'],
            'ship_country' => $woocommerceOrder['shipping']['country'],
            'ship_state' => $woocommerceOrder['shipping']['state'],
            'ship_street' => $woocommerceOrder['shipping']['address_1'] .
                (!empty($woocommerceOrder['shipping']['address_2'])
                    ? ', ' . $woocommerceOrder['shipping']['address_2']
                    : ''),

            // Order Details
            'carrier' => null,
            'contact_id' => null,
            'conversion_rate' => '1.000',
            'currency_id' => '21x2',
            'customerno' => $woocommerceOrder['customer_id'],
            'description' => $orderCreatedBy,
            'duedate' => date("Y-m-d"),
            'enable_recurring' => '0',

            // Financial Details
            'invoicestatus' => 'Approved',
            'sostatus' => 'Confirmed',
            'discount_type_final' => 'amount',
            'hdnDiscountAmount' => $woocommerceOrder['discount_total'],
            'hdnDiscountPercent' => '0.000',
            'hdnGrandTotal' => $woocommerceOrder['total'],
            'hdnSubTotal' => $woocommerceOrder['total'] - $woocommerceOrder['shipping_total'] - $woocommerceOrder['cart_tax'],
            'shipping_handling_charge' => $woocommerceOrder['shipping_total'],
            'shtax1' => $woocommerceOrder['shipping_tax'],
            'shtax2' => 0,
            'shtax3' => 0,

            // Additional Fields
            'accountid' => $assignableAccountId,
            'cf_1223' => $currentDateTime,
            'cf_1225' => $woocommerceOrder['billing']['first_name'] . ' ' . $woocommerceOrder['billing']['last_name'],

            // Taxation and Adjustments
            'taxtype' => 'group',
            'adjustmentType' => 'add',
            'adjustment' => '0.000',

            // Line Items
            'LineItems' => $this->prepareLineItems($woocommerceOrder['line_items'])
        ];
    }

    function prepareLineItems($wooCommerceLineItems)
    {
        $lineItems = [];
        foreach ($wooCommerceLineItems as $item) {
            $lineItems[] = [
                'productid' => $this->findProductInCRM($item['product_id']),
                'quantity' => $item['quantity'],
                'listprice' => $item['price'] ?? 0,
                'productname' => $item['name'],
                'subtotal' => $item['subtotal'],
                'subtotal_tax' => $item['subtotal_tax']
            ];
        }
        return $lineItems;
    }

    function findProductInCRM($wooCommerceProductId)
    {
        // Implement a method to map WooCommerce product ID to Vtiger CRM product ID
        // This might involve a database lookup or a predefined mapping
        global $adb;

        $sql = "SELECT crmid FROM vtiger_crmentity 
                INNER JOIN vtiger_products ON vtiger_crmentity.crmid = vtiger_products.productid 
                WHERE vtiger_products.woocommerce_product_id = ?";

        $result = $adb->pquery($sql, array($wooCommerceProductId));

        if ($adb->num_rows($result) > 0) {
            return 'Products:' . $adb->query_result($result, 0, 'crmid');
        }

        // Fallback or logging mechanism if product not found
        return null;
    }

    function updateOrderDetails($recordId)
    {
        global $adb;
        $sql = "delete from vtiger_ecommerce_cart where userid = ?";
        $adb->pquery($sql, array($current_user->id));

        $idsOfCreated = explode('x', $recordId);
        $idsOfCreated = $idsOfCreated[1];

        $sql = "update vtiger_salesorder set accountid = ?, taxtype = ? where  salesorderid = ?";
        $adb->pquery($sql, array($assignableAccountId, 'individual', $idsOfCreated));

        $sql = "update vtiger_crmentity  set smownerid = ? where  crmid = ?";
        $adb->pquery($sql, array($assignableUserId, $idsOfCreated));

        $date = date("dmY");
        $updateSO = 'SELECT count(*) as count FROM `vtiger_crmentity`'
            . ' where DATE(createdtime) = CURDATE() AND setype = "SalesOrder" AND deleted = 0';
        $result = $adb->pquery($updateSO, array());
        $dataRow = $adb->fetchByAssoc($result, 0);
        $numberOfSOCreated = '';
        if (!empty($dataRow)) {
            $numberOfSOCreated = (int)$dataRow['count'];
            if ($numberOfSOCreated < 10) {
                $numberOfSOCreated = '0' . $numberOfSOCreated;
            }
        } else {
            $numberOfSOCreated = '01';
        }
        $finalOrderSequence = $date . $numberOfSOCreated;

        $updateSO = 'update vtiger_salesorder set custsalesordername = ? where salesorderid = ?';
        $adb->pquery($updateSO, array($finalOrderSequence, $idsOfCreated));
        $this->sendSMSOnSOCreation($woocommerceOrder['billing']['first_name'] . ' ' . $woocommerceOrder['billing']['last_name'], $finalOrderSequence, $woocommerceOrder['billing']['phone'], $assignableAccountId);
    }

    function sendSMSOnSOCreation($orgName, $orderId, $phone, $relatedRecordId)
    {
        require_once('modules/SMSNotifier/SMSNotifier.php');
        SMSNotifier::sendsmsButReturnSMSRes('1#_#' . $orgName . '#_#' . $orderId, array($phone), 1, array($relatedRecordId));
    }
}
?>