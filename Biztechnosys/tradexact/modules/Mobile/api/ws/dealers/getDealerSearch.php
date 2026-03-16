<?php

class Mobile_WS_getDealerSearch extends Mobile_WS_Controller {

    function process(Mobile_API_Request $request) {
        $response = new Mobile_API_Response();
        $searchValue = $request->get('value');
        $range = array();
        $range['start'] = 0;
        $pageLimit = 11;
        $pagingModel = new Vtiger_Paging_Model();
        $pagingModel->set('range', $range);
        $pagingModel->set('limit', $pageLimit - 1);
        $searchableModules = Vtiger_Module_Model::getSearchableModules();
        $newAccont = array();
        array_push($newAccont, $searchableModules['Accounts']);
      
        $matchingRecords = array();
        $searchedRecords = Vtiger_Record_Model::getSearchResult($searchValue, 'Accounts');
            $matchingRecords['Accounts'] = $searchedRecords['Accounts'];
        $matchingRecordsList = array();
        foreach ($matchingRecords as $module => $recordModelsList) {
            $recordsCount = count($recordModelsList);
            $recordModelsList = array_keys($recordModelsList);
            $recordModelsList = array_slice($recordModelsList, 0, $pageLimit);

            $customView = new CustomView();
            $cvId = $customView->getViewIdByName('All', $module);

            $listViewModel = Vtiger_ListView_Model::getInstance($module, $cvId);
            $listViewModel->listViewHeaders = $listViewModel->getListViewHeaders();
            $listViewModel->set('pageNumber', 1);

            $listviewPagingModel = clone $pagingModel;
            $listviewPagingModel->calculatePageRange($recordModelsList);
            $listViewModel->pagingModel = $listviewPagingModel;
            $listViewModel->recordsCount = $recordsCount;

            if (count($recordModelsList) == $pageLimit) {
                array_pop($recordModelsList);
            }

            $listViewEntries = array();
            foreach ($recordModelsList as $recordId) {
                $recordModel = Vtiger_Record_Model::getInstanceById($recordId, $listViewModel->getModule());
                array_push($listViewEntries , $recordModel->getData());
            }
        }
        
        $response->setResult($listViewEntries);
        return $response;
    }

}
