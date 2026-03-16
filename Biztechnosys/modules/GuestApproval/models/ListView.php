<?php
/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

/**
 * ADVNotice ListView Model Class
 */
class GuestApproval_ListView_Model extends Vtiger_ListView_Model {

    public function getListViewEntries($pagingModel) {
        $db = PearDatabase::getInstance();

        $moduleName = $this->getModule()->get('name');
        $moduleFocus = CRMEntity::getInstance($moduleName);
        $moduleModel = Vtiger_Module_Model::getInstance($moduleName);

        $queryGenerator = $this->get('query_generator');
        $listViewController = $this->get('listview_controller');

        // Parse advanced filter conditions
        $searchParams = $this->get('search_params') ?: [];
        $glue = (count($queryGenerator->getWhereFields()) > 0 && count($searchParams) > 0) ? QueryGenerator::$AND : '';
        $queryGenerator->parseAdvFilterList($searchParams, $glue);

        // Handle user search conditions
        $searchKey = $this->get('search_key');
        $searchValue = $this->get('search_value');
        $operator = $this->get('operator');
        if (!empty($searchKey)) {
            $queryGenerator->addUserSearchConditions([
                'search_field' => $searchKey,
                'search_text' => $searchValue,
                'operator' => $operator
            ]);
        }

        // Handle ordering
        $orderBy = $this->getForSql('orderby');
        $sortOrder = $this->getForSql('sortorder');
        if (!empty($orderBy)) {
            $fieldModels = $queryGenerator->getModuleFields();
            $orderByFieldModel = $fieldModels[$orderBy];
            if ($orderByFieldModel &&
                ($orderByFieldModel->getFieldDataType() == Vtiger_Field_Model::REFERENCE_TYPE ||
                 $orderByFieldModel->getFieldDataType() == Vtiger_Field_Model::OWNER_TYPE)) {
                $queryGenerator->addWhereField($orderBy);
            }
        }

        // Generate list query
        $listQuery = $this->getQuery();
        $sourceModule = $this->get('src_module');
        if (!empty($sourceModule)) {
            if (method_exists($moduleModel, 'getQueryByModuleField')) {
                $overrideQuery = $moduleModel->getQueryByModuleField($sourceModule, $this->get('src_field'), $this->get('src_record'), $listQuery, $this->get('relationId'));
                if (!empty($overrideQuery)) {
                    $listQuery = $overrideQuery;
                }
            }
        }

        // Apply poster approval status filter
        // $listQuery .= " AND vtiger_advnotice.posterapproval_status = 'Accepted'";

        require_once('include/utils/GeneralUtils.php');
        global $current_user;
        $paramArray = [];
        $userData = getUserDetailsBasedOnOwnerModuleG($current_user->user_name);
        // var_dump($userData);
        // die();
        if (!empty($userData) && in_array($userData['owntenant_role'], ['Owner', 'Tenant'])) {
            // $listQuery .= ' AND vtiger_advnotice.owner_id = ?';
            // $paramArray[] = $userData['ownerid'];
            $listQuery .= " AND vtiger_advnotice.posterapproval_status = 'Accepted'";
        } else {
            // $listQuery .= ' AND 1 = 2'; // Block records for other roles
        }

        $startIndex = $pagingModel->getStartIndex();
        $pageLimit = $pagingModel->getPageLimit();
        $paramArray = [];

        // Apply ordering to the query
        if (!empty($orderBy) && $orderByFieldModel) {
            $listQuery .= ' ORDER BY ' . $queryGenerator->getOrderByColumn($orderBy) . ' ' . $sortOrder;
        } else {
            $listQuery .= ' ORDER BY vtiger_crmentity.modifiedtime DESC';
        }

        // Apply pagination
        $listQuery .= " LIMIT ?, ?";
        $paramArray[] = $startIndex;
        $paramArray[] = $pageLimit + 1;

        $listResult = $db->pquery($listQuery, $paramArray);

        $listViewRecordModels = [];
        $listViewEntries = $listViewController->getListViewRecords($moduleFocus, $moduleName, $listResult);

        $pagingModel->calculatePageRange($listViewEntries);

        if ($db->num_rows($listResult) > $pageLimit) {
            array_pop($listViewEntries);
            $pagingModel->set('nextPageExists', true);
        } else {
            $pagingModel->set('nextPageExists', false);
        }

        $index = 0;
        foreach ($listViewEntries as $recordId => $record) {
            $rawData = $db->query_result_rowdata($listResult, $index++);
            $record['id'] = $recordId;
            $listViewRecordModels[$recordId] = $moduleModel->getRecordFromArray($record, $rawData);
        }
        return $listViewRecordModels;
    }

    public function getListViewCount() {
        $db = PearDatabase::getInstance();

        $queryGenerator = $this->get('query_generator');

        // Parse advanced filter conditions
        $searchParams = $this->get('search_params') ?: [];
        $glue = (count($queryGenerator->getWhereFields()) > 0 && count($searchParams) > 0) ? QueryGenerator::$AND : '';
        $queryGenerator->parseAdvFilterList($searchParams, $glue);

        // Handle user search conditions
        $searchKey = $this->get('search_key');
        $searchValue = $this->get('search_value');
        $operator = $this->get('operator');
        if (!empty($searchKey)) {
            $queryGenerator->addUserSearchConditions([
                'search_field' => $searchKey,
                'search_text' => $searchValue,
                'operator' => $operator
            ]);
        }

        // Generate list count query
        $listQuery = $this->getQuery();
        $sourceModule = $this->get('src_module');
        if (!empty($sourceModule)) {
            $moduleModel = $this->getModule();
            if (method_exists($moduleModel, 'getQueryByModuleField')) {
                $overrideQuery = $moduleModel->getQueryByModuleField($sourceModule, $this->get('src_field'), $this->get('src_record'), $listQuery);
                if (!empty($overrideQuery)) {
                    $listQuery = $overrideQuery;
                }
            }
        }

        // Apply owner/tenant role filter
        require_once('include/utils/GeneralUtils.php');
        global $current_user;
        $paramArray = [];
        $userData = getUserDetailsBasedOnOwnerModuleG($current_user->badge_no);
        if (!empty($userData) && in_array($userData['owntenant_role'], ['Owner', 'Tenant'])) {
            // $listQuery .= ' AND vtiger_advnotice.owner_id = ?';
            // $paramArray[] = $userData['ownerid'];
            $listQuery .= " AND vtiger_advnotice.posterapproval_status = 'Accepted'";
        } else {
            // $listQuery .= ' AND 1 = 2'; // Block records for other roles
        }

        // Apply poster approval status filter
        

        // Count query
        $countQuery = preg_replace('/SELECT .*? FROM/i', 'SELECT COUNT(DISTINCT vtiger_crmentity.crmid) AS count FROM', $listQuery);
        $listResult = $db->pquery($countQuery, $paramArray);
        return $db->query_result($listResult, 0, 'count');
    }
}
