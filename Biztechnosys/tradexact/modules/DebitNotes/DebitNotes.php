<?php

class DebitNotes extends CRMEntity {

    var $table_name = 'vtiger_debitnotes';
    var $table_index = 'debitnotesid';
    var $moduleName = 'DebitNotes';
    var $customFieldTable = Array('vtiger_debitnotescf', 'debitnotesid');
    var $tab_name = Array('vtiger_crmentity', 'vtiger_debitnotes', 'vtiger_debitnotescf', 'vtiger_inventoryproductrel');
    var $tab_name_index = Array(
        'vtiger_crmentity' => 'crmid',
        'vtiger_debitnotes' => 'debitnotesid',
        'vtiger_debitnotescf' => 'debitnotesid',
        'vtiger_inventoryproductrel' => 'id');
    var $list_fields = Array(
        'Name' => Array('DebitNotes', 'creditnote_name'),
        'Assigned To' => Array('crmentity', 'smownerid')
    );
    var $list_fields_name = Array(
        'Name' => 'creditnote_name',
        'Assigned To' => 'assigned_user_id',
    );
    var $list_link_field = 'creditnote_name';
    var $search_fields = Array(
        'Name' => Array('DebitNotes', 'creditnote_name'),
        'Assigned To' => Array('crmentity', 'assigned_user_id'),
    );
    var $search_fields_name = Array(
        'Name' => 'creditnote_name',
        'Assigned To' => 'assigned_user_id',
    );
    var $popup_fields = Array('creditnote_name');
    var $def_basicsearch_col = 'creditnote_name';
    var $def_detailview_recname = 'creditnote_name';
    var $mandatory_fields = Array('creditnote_name', 'creditnote_status', 'assigned_user_id', 'createdtime', 'modifiedtime', 'quantity', 'productid', 'netprice');
    var $default_order_by = 'creditnote_name';
    var $default_sort_order = 'ASC';
    var $isLineItemUpdate = true;

    function DebitNotes() {
        $this->db = PearDatabase::getInstance();
        $this->column_fields = getColumnFields('DebitNotes');
    }

    public function vtlib_handler($moduleName, $eventType) {
        require_once('include/utils/utils.php');
        if ($eventType == 'module.postinstall') {
            $this->addLinks();
            $this->registerHandlers();
            $this->enableModtracker();
            $this->setModuleSeqNumber('configure', $this->moduleName, 'CN-', 1);
            vtws_addModuleTypeWebserviceEntity('DebitNotes', 'include/Webservices/VtigerModuleOperation.php', 'VtigerModuleOperation');
            $this->applyRelateModuleChanges();
            $this->applyPostInstallSchemaChanges();
            $this->addRelatedFields();
            $this->enableProfileUtilities();
            $this->addTaxFields($eventType);
            $db = PearDatabase::getInstance();
            $tandC = $db->pquery('SELECT 1 FROM vtiger_inventory_tandc where type=?', array('DebitNotes'));
            if (!($db->num_rows($tandC))) {
                $db->pquery('INSERT INTO vtiger_inventory_tandc(id, type) values(?,?)', array($db->getUniqueId("vtiger_inventory_tandc"), 'DebitNotes'));
            }
        } else if ($eventType == 'module.preuninstall') {
            $this->disableModtracker();
            $this->deleteLinks();
            $this->unregisterEventHandlers();
            $this->revertRelateModuleChanges();
            $this->removeTaxFields();
        } else if ($eventType == 'module.enabled') {
            $this->addLinks();
            $this->registerHandlers();
        } else if ($eventType == 'module.disabled') {
            $this->deleteLinks();
            $this->unregisterEventHandlers();
        } else if ($eventType == 'module.postupdate') {
            $this->addLinks();
            $this->registerHandlers();
            $this->enableProfileUtilities();
            $this->addTaxFields($eventType);
        }
    }

    public function addTaxFields($eventType) {
        $db = PearDatabase::getInstance();
        $moduleInstance = Vtiger_Module_Model::getInstance('DebitNotes');
        $productTaxes = Inventory_TaxRecord_Model::getProductTaxes();
        $itemsBlock = Vtiger_Block_Model::getInstance('LBL_ITEM_DETAILS', $moduleInstance);

        if ($itemsBlock) {
            foreach ($productTaxes as $taxInfo) {
                $fieldInstance = Vtiger_Field_Model::getInstance($taxInfo->get('taxname'), $moduleInstance);
                if (!$fieldInstance) {
                    $taxField = new Vtiger_Field();
                    $taxField->name = $taxInfo->get('taxname');
                    $taxField->label = $taxInfo->get('taxlabel');
                    $taxField->column = $taxInfo->get('taxname');
                    $taxField->uitype = 83;
                    $taxField->typeofdata = 'V~O';
                    $taxField->readonly = 1;
                    $taxField->presence = 2;
                    $taxField->displaytype = 5;
                    $taxField->table = 'vtiger_inventoryproductrel';
                    $itemsBlock->addField($taxField);
                    if ($eventType == 'module.postinstall') {
                        $db->pquery('UPDATE vtiger_profile2field SET readonly=? WHERE tabid=? AND fieldid=? AND readonly=?', array(1, $taxField->getModuleId(), $taxField->id, 0));
                    }
                }
            }
        }
    }

    public function removeTaxFields() {
        $moduleInstance = Vtiger_Module_Model::getInstance('DebitNotes');
        $productTaxes = Inventory_TaxRecord_Model::getProductTaxes();
        foreach ($productTaxes as $taxInfo) {
            $fieldInstance = Vtiger_Field_Model::getInstance($taxInfo->get('taxname'), $moduleInstance);
            if ($fieldInstance) {
                $fieldInstance->delete();
            }
        }
    }

    public function enableProfileUtilities() {
        $db = PearDatabase::getInstance();
        $moduleModel = Vtiger_Module_Model::getInstance($this->moduleName);
        $allowed_tools = array('Export', 'PrintTemplates', 'Reopen', 'DuplicatesHandling', 'Create List');
        $actionMappingRes = $db->pquery('SELECT actionid, actionname FROM vtiger_actionmapping WHERE actionname '
                . 'IN (' . generateQuestionMarks($allowed_tools) . ')', $allowed_tools);

        $actionMappingInfo = array();
        while ($row = $db->fetchByAssoc($actionMappingRes)) {
            $actionMappingInfo[$row['actionname']] = $row['actionid'];
        }

        foreach ($allowed_tools as $tool) {
            $result = $db->pquery('SELECT 1 FROM vtiger_profile2utility WHERE tabid = ? AND activityid = ?', array($moduleModel->getId(), $actionMappingInfo[$tool]));
            $rows = $db->num_rows($result);
            if (!$rows) {
                Vtiger_Access::updateTool($moduleModel, $tool, true);
            }
        }
    }

    function addLinks() {
        
    }

    function deleteLinks() {
        
    }

    public function registerHandlers() {
        
    }

    function unregisterEventHandlers() {
        
    }

    public function enableModtracker() {
        include_once 'modules/ModTracker/ModTracker.php';
        $tabId = getTabid($this->moduleName);
        ModTracker::enableTrackingForModule($tabId);
    }

    public function disableModtracker() {
        include_once 'modules/ModTracker/ModTracker.php';
        $tabId = getTabid($this->moduleName);
        ModTracker::disableTrackingForModule($tabId);
    }

    public function applyRelateModuleChanges() {
        $db = PearDatabase::getInstance();

        $moduleInstance = Vtiger_Module::getInstance($this->moduleName);
        $modtrackerModule = Vtiger_Module::getInstance('ModTracker');
        if (!Vtiger_Relation_Model::isRelationEntryExist($moduleInstance->name, $modtrackerModule->name, 'N:N')) {
            $moduleInstance->setRelatedList($modtrackerModule, 'LBL_UPDATES');
        }

        $modCommentsModule = Vtiger_Module::getInstance('ModComments');
        if (!Vtiger_Relation_Model::isRelationEntryExist($moduleInstance->name, $modCommentsModule->name, '1:N')) {
            $modCommentsModModel = Vtiger_Module_Model::getInstance('ModComments');
            $related_to = $modCommentsModModel->getField('related_to');
            $related_to->setRelatedModules(array($this->moduleName));
            $moduleInstance->setRelatedList($modCommentsModule, 'ModComments', false, 'get_comments', $related_to->getId());
        }

        $moduleModel = Vtiger_Module_Model::getInstance('DebitNotes');
        $orgModule = Vtiger_Module::getInstance('Accounts');
        if (!Vtiger_Relation_Model::isRelationEntryExist($orgModule->name, $moduleInstance->name, '1:N')) {
            $account_id = $moduleModel->getField('account_id');
            $account_id->setRelatedModules(array('Accounts'));
            $orgModule->setRelatedList($moduleInstance, 'DebitNotes', false, 'get_dependents_list', $account_id->getId());
        }

        $contModule = Vtiger_Module::getInstance('Contacts');
        if (!Vtiger_Relation_Model::isRelationEntryExist($contModule->name, $moduleInstance->name, '1:N')) {
            $contact_id = $moduleModel->getField('contact_id');
            $contact_id->setRelatedModules(array('Contacts'));
            $contModule->setRelatedList($moduleInstance, 'DebitNotes', false, 'get_dependents_list', $contact_id->getId());
        }

    }

    public function revertRelateModuleChanges() {
        $moduleInstance = Vtiger_Module::getInstance($this->moduleName);
        $modtrackerModule = Vtiger_Module::getInstance('ModTracker');
        if (Vtiger_Relation_Model::isRelationEntryExist($moduleInstance->name, $modtrackerModule->name, 'N:N')) {
            $moduleInstance->unsetRelatedList($modtrackerModule, 'LBL_UPDATES', 'get_related_list');
        }

        $modCommentsModule = Vtiger_Module::getInstance('ModComments');
        if (Vtiger_Relation_Model::isRelationEntryExist($moduleInstance->name, $modCommentsModule->name, '1:N')) {
            $modCommentsModModel = Vtiger_Module_Model::getInstance('ModComments');
            $related_to = $modCommentsModModel->getField('related_to');
            $related_to->unsetRelatedModules(array($this->moduleName));
            $moduleInstance->unsetRelatedList($modCommentsModule, 'ModComments', 'get_comments');
        }

        $moduleModel = Vtiger_Module_Model::getInstance('DebitNotes');
        $orgModule = Vtiger_Module::getInstance('Accounts');
        if (Vtiger_Relation_Model::isRelationEntryExist($orgModule->name, $moduleInstance->name, '1:N')) {
            $account_id = $moduleModel->getField('account_id');
            $account_id->unsetRelatedModules(array('Accounts'));
            $orgModule->unsetRelatedList($moduleInstance, 'DebitNotes', 'get_dependents_list');
        }

        $contModule = Vtiger_Module::getInstance('Contacts');
        if (Vtiger_Relation_Model::isRelationEntryExist($contModule->name, $moduleInstance->name, '1:N')) {
            $contact_id = $moduleModel->getField('contact_id');
            $contact_id->unsetRelatedModules(array('Contacts'));
            $contModule->unsetRelatedList($moduleInstance, 'DebitNotes', 'get_dependents_list');
        }

        $invoiceModule = Vtiger_Module_Model::getInstance('Invoice');
        if (Vtiger_Relation_Model::isRelationEntryExist($moduleInstance->name, $invoiceModule->getName(), 'N:N')) {
            $moduleInstance->unsetRelatedList($invoiceModule, 'Invoice', 'get_related_list');
        }
        if (Vtiger_Relation_Model::isRelationEntryExist($invoiceModule->getName(), $moduleInstance->name, 'N:N')) {
            $invoiceModule->unsetRelatedList($moduleInstance, 'DebitNotes', 'get_related_list');
        }

        $paymentsModule = Vtiger_Module_Model::getInstance('Payments');
        if ($paymentsModule) {
            $related_to = $paymentsModule->getField('related_to');
            $referenceList = $related_to->getReferenceList();
            if (in_array('DebitNotes', $referenceList)) {
                $related_to->unsetRelatedModules(array('Payments' => 'DebitNotes'));
                $moduleModel->unsetRelatedListForField($related_to->getId());
            }
        }
    }

    public function applyPostInstallSchemaChanges() {
    }

    public function addRelatedFields() {
      
    }

    function save_module() {
        global $adb;


        if (isset($_REQUEST['REQUEST_FROM_WS']) && $_REQUEST['REQUEST_FROM_WS']) {
            unset($_REQUEST['totalProductCount']);
        }

        if ($_REQUEST['action'] != 'DebitNotesAjax' && $_REQUEST['ajxaction'] != 'DETAILVIEW' && $_REQUEST['action'] != 'MassEditSave' && $_REQUEST['action'] != 'ProcessDuplicates' && $_REQUEST['action'] != 'SaveAjax' && $this->isLineItemUpdate != false && $_REQUEST['action'] != 'FROM_WS') {
            saveInventoryProductDetails($this, 'DebitNotes');
        }

        $update_query = "update vtiger_debitnotes set currency_id=?, conversion_rate=? where debitnotesid=?";
        $update_params = array($this->column_fields['currency_id'], $this->column_fields['conversion_rate'], $this->id);
        $adb->pquery($update_query, $update_params);
    }

    function insertIntoEntityTable($table_name, $module, $fileid = '') {
        if ($table_name == 'vtiger_inventoryproductrel') {
            return;
        }
        parent::insertIntoEntityTable($table_name, $module, $fileid);
    }

    function createRecords($obj) {
        $createRecords = createRecords($obj);
        return $createRecords;
    }

    function importRecord($obj, $inventoryFieldData, $lineItemDetails) {
        $entityInfo = importRecord($obj, $inventoryFieldData, $lineItemDetails);
        return $entityInfo;
    }

    function getImportStatusCount($obj) {
        $statusCount = getImportStatusCount($obj);
        return $statusCount;
    }

    function undoLastImport($obj, $user) {
        $undoLastImport = undoLastImport($obj, $user);
    }

    function getMandatoryImportableFields() {
        return getInventoryImportableMandatoryFeilds($this->moduleName);
    }

    function create_export_query($where) {
        global $log;
        global $current_user;
        $log->debug("Entering create_export_query(" . $where . ") method ...");

        include("include/utils/ExportUtils.php");

        $sql = getPermittedFieldsQuery("Quotes", "detail_view");
        $fields_list = getFieldsListFromQuery($sql);
        $fields_list .= getInventoryFieldsForExport($this->table_name);
        $query = "SELECT $fields_list FROM " . $this->entity_table . "
				INNER JOIN vtiger_debitnotes ON vtiger_debitnotes.debitnotesid = vtiger_crmentity.crmid
				LEFT JOIN vtiger_debitnotescf ON vtiger_debitnotescf.debitnotesid = vtiger_debitnotes.debitnotesid
				LEFT JOIN vtiger_inventoryproductrel ON vtiger_inventoryproductrel.id = vtiger_quotes.quoteid
				LEFT JOIN vtiger_products ON vtiger_products.productid = vtiger_inventoryproductrel.productid
				LEFT JOIN vtiger_service ON vtiger_service.serviceid = vtiger_inventoryproductrel.productid
				LEFT JOIN vtiger_contactdetails ON vtiger_contactdetails.contactid = vtiger_debitnotes.contactid
				LEFT JOIN vtiger_account ON vtiger_account.accountid = vtiger_debitnotes.accountid
				LEFT JOIN vtiger_currency_info ON vtiger_currency_info.id = vtiger_debitnotes.currency_id
				LEFT JOIN vtiger_groups ON vtiger_groups.groupid = vtiger_crmentity.smownerid
				LEFT JOIN vtiger_users ON vtiger_users.id = vtiger_crmentity.smownerid";

        $query .= $this->getNonAdminAccessControlQuery('Quotes', $current_user);
        $where_auto = " vtiger_crmentity.deleted=0";

        if ($where != "") {
            $query .= " where ($where) AND " . $where_auto;
        } else {
            $query .= " where " . $where_auto;
        }

        $log->debug("Exiting create_export_query method ...");
        return $query;
    }

    function checkACPermission($linkData) {
        return false;
    }

    function generateReportsQuery($module, $queryplanner) {
        global $current_user;
        $matrix = $queryplanner->newDependencyMatrix();

        $matrix->setDependency('vtiger_inventoryproductreltmpDebitNotes', array('vtiger_productsDebitNotes', 'vtiger_serviceDebitNotes'));

        $query = "from vtiger_debitnotes
        inner join vtiger_crmentity on vtiger_crmentity.crmid=vtiger_debitnotes.debitnotesid";

        if ($queryplanner->requireTable("vtiger_currency_info$module")) {
            $query .= " left join vtiger_currency_info as vtiger_currency_info$module on vtiger_currency_info$module.id = vtiger_debitnotes.currency_id";
        }
        if ($type !== 'COLUMNSTOTOTAL' || $this->lineItemFieldsInCalculation == true) {
            if ($queryplanner->requireTable("vtiger_inventoryproductreltmpDebitNotes", $matrix) || $queryplanner->requireTable("vtiger_inventoryproductrelDebitNotes", $matrix)) {
                $query .= " left join vtiger_inventoryproductrel as vtiger_inventoryproductreltmpDebitNotes on vtiger_debitnotes.debitnotesid = vtiger_inventoryproductreltmpDebitNotes.id";
            }
            if ($queryplanner->requireTable("vtiger_productsDebitNotes")) {
                $query .= " left join vtiger_products as vtiger_productsDebitNotes on vtiger_productsDebitNotes.productid = vtiger_inventoryproductreltmpDebitNotes.productid";
            }
            if ($queryplanner->requireTable("vtiger_serviceDebitNotes")) {
                $query .= " left join vtiger_service as vtiger_serviceDebitNotes on vtiger_serviceDebitNotes.serviceid = vtiger_inventoryproductreltmpDebitNotes.productid";
            }
        }
        if ($queryplanner->requireTable("vtiger_debitnotescf")) {
            $query .= " left join vtiger_debitnotescf on vtiger_debitnotes.debitnotesid = vtiger_debitnotescf.debitnotesid";
        }
        if ($queryplanner->requireTable("vtiger_groupsDebitNotes")) {
            $query .= " left join vtiger_groups as vtiger_groupsDebitNotes on vtiger_groupsDebitNotes.groupid = vtiger_crmentity.smownerid";
        }
        if ($queryplanner->requireTable("vtiger_usersDebitNotes")) {
            $query .= " left join vtiger_users as vtiger_usersDebitNotes on vtiger_usersDebitNotes.id = vtiger_crmentity.smownerid";
        }

        $query .= " left join vtiger_groups on vtiger_groups.groupid = vtiger_crmentity.smownerid";
        $query .= " left join vtiger_users on vtiger_users.id = vtiger_crmentity.smownerid";

        if ($queryplanner->requireTable("vtiger_lastModifiedByDebitNotes")) {
            $query .= " left join vtiger_users as vtiger_lastModifiedByDebitNotes on vtiger_lastModifiedByDebitNotes.id = vtiger_crmentity.modifiedby";
        }
        if ($queryplanner->requireTable('vtiger_createdbyDebitNotes')) {
            $query .= " left join vtiger_users as vtiger_createdbyDebitNotes on vtiger_createdbyDebitNotes.id = vtiger_crmentity.smcreatorid";
        }
        if ($queryplanner->requireTable("vtiger_accountDebitNotes")) {
            $query .= " left join vtiger_account as vtiger_accountDebitNotes on vtiger_accountDebitNotes.accountid = vtiger_debitnotes.account_id";
        }
        if ($queryplanner->requireTable("vtiger_contactdetailsDebitNotes")) {
            $query .= " left join vtiger_contactdetails as vtiger_contactdetailsDebitNotes on vtiger_contactdetailsDebitNotes.contactid = vtiger_debitnotes.contact_id";
        }
        $focus = CRMEntity::getInstance($module);
        $relQuery = $focus->getReportsUiType10Query($module, $queryplanner);
        $query .= ' ' . $relQuery;
        return $query;
    }

    function generateReportsSecQuery($module, $secmodule, $queryPlanner) {
        $matrix = $queryPlanner->newDependencyMatrix();
        $matrix->setDependency('vtiger_crmentityDebitNotes', array('vtiger_usersDebitNotes', 'vtiger_groupsDebitNotes', 'vtiger_lastModifiedByDebitNotes'));
        $matrix->setDependency('vtiger_inventoryproductrelDebitNotes', array('vtiger_productsDebitNotes', 'vtiger_serviceDebitNotes'));


        if (!$queryPlanner->requireTable('vtiger_debitnotes', $matrix) && !$queryPlanner->requireTable('vtiger_crmentityDebitNotes', $matrix)) {
            return '';
        }
        $matrix->setDependency('vtiger_debitnotes', array('vtiger_crmentityDebitNotes', "vtiger_currency_info$secmodule",
            'vtiger_debitnotescf', 'vtiger_inventoryproductrelDebitNotes', 'vtiger_contactdetailsDebitNotes', 'vtiger_accountDebitNotes',
            'vtiger_usersRel1'));

        $query = $this->getRelationQuery($module, $secmodule, "vtiger_debitnotes", "debitnotesid", $queryPlanner);
        if ($queryPlanner->requireTable("vtiger_crmentityDebitNotes", $matrix)) {
            $query .= " left join vtiger_crmentity as vtiger_crmentityDebitNotes on vtiger_crmentityDebitNotes.crmid=vtiger_debitnotes.debitnotesid and vtiger_crmentityDebitNotes.deleted=0";
        }
        if ($queryPlanner->requireTable("vtiger_debitnotescf")) {
            $query .= " left join vtiger_debitnotescf on vtiger_debitnotes.debitnotesid = vtiger_debitnotescf.debitnotesid";
        }
        if ($queryPlanner->requireTable("vtiger_currency_info$secmodule")) {
            $query .= " left join vtiger_currency_info as vtiger_currency_info$secmodule on vtiger_currency_info$secmodule.id = vtiger_debitnotes.currency_id";
        }
        if ($queryPlanner->requireTable("vtiger_inventoryproductrelDebitNotes", $matrix)) {
            if ($module !== "Products" && $module !== "Services") {
                $query .= " LEFT JOIN vtiger_inventoryproductrel AS vtiger_inventoryproductreltmpDebitNotes ON vtiger_debitnotes.debitnotesid = vtiger_inventoryproductreltmpDebitNotes.id";
            }
        }

        if ($queryPlanner->requireTable("vtiger_productsDebitNotes")) {
            $query .= " left join vtiger_products as vtiger_productsDebitNotes on vtiger_productsDebitNotes.productid = vtiger_inventoryproductreltmpDebitNotes.productid";
        }
        if ($queryPlanner->requireTable("vtiger_serviceDebitNotes")) {
            $query .= " left join vtiger_service as vtiger_serviceDebitNotes on vtiger_serviceDebitNotes.serviceid = vtiger_inventoryproductreltmpDebitNotes.productid";
        }
        if ($queryPlanner->requireTable("vtiger_groupsDebitNotes")) {
            $query .= " left join vtiger_groups as vtiger_groupsDebitNotes on vtiger_groupsDebitNotes.groupid = vtiger_crmentityDebitNotes.smownerid";
        }
        if ($queryPlanner->requireTable("vtiger_usersDebitNotes")) {
            $query .= " left join vtiger_users as vtiger_usersDebitNotes on vtiger_usersDebitNotes.id = vtiger_crmentityDebitNotes.smownerid";
        }
        if ($queryPlanner->requireTable("vtiger_usersRel1")) {
            $query .= " left join vtiger_users as vtiger_usersRel1 on vtiger_usersRel1.id = vtiger_quotes.inventorymanager";
        }
        if ($queryPlanner->requireTable("vtiger_contactdetailsDebitNotes")) {
            $query .= " left join vtiger_contactdetails as vtiger_contactdetailsDebitNotes on vtiger_contactdetailsDebitNotes.contactid = vtiger_debitnotes.contact_id";
        }
        if ($queryPlanner->requireTable("vtiger_accountDebitNotes")) {
            $query .= " left join vtiger_account as vtiger_accountDebitNotes on vtiger_accountDebitNotes.accountid = vtiger_debitnotes.account_id";
        }
        if ($queryPlanner->requireTable("vtiger_lastModifiedByDebitNotes")) {
            $query .= " left join vtiger_users as vtiger_lastModifiedByDebitNotes on vtiger_lastModifiedByDebitNotes.id = vtiger_crmentityDebitNotes.modifiedby ";
        }
        if ($queryPlanner->requireTable("vtiger_createdbyDebitNotes")) {
            $query .= " left join vtiger_users as vtiger_createdbyDebitNotes on vtiger_createdbyDebitNotes.id = vtiger_crmentityDebitNotes.smcreatorid ";
        }

        $query .= parent::getReportsUiType10Query($secmodule, $queryPlanner);
        return $query;
    }

}
