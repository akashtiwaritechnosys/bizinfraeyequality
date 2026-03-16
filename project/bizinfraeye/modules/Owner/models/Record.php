<?php
class Owner_Record_Model extends Vtiger_Record_Model {
    
    /**
     * Function to check if owner is already converted to employee
     * @return boolean
     */
    public function isOwnerConverted() {
        $ownertenantRole = $this->get('owntenant_role');
        $convertedRoles = array('President', 'Secretary', 'Treasury', 'SuperAdmin');
        return in_array($ownertenantRole, $convertedRoles);
    }
    
    /**
     * Function to get convert to employee URL
     * @return string
     */
    public function getConvertToEmployeeUrl() {
        return 'index.php?module=Owner&view=ConvertToEmployee&record='.$this->getId();
    }
    
    /**
     * Function to get convert to employee fields
     * @return array
     */
    public function getConvertToEmployeeFields() {
        $convertFields = array();
        
        // Get ServiceEngineer module fields
        $serviceEngineerModule = Vtiger_Module_Model::getInstance('ServiceEngineer');
        if($serviceEngineerModule) {
            $fieldModels = $serviceEngineerModule->getFields();
            $convertFields['ServiceEngineer'] = array();
            
            // Define which fields to include in conversion
            $includeFields = array(
                'service_engineer_name', 'email', 'phone', 'user_password', 
                'confirm_password', 'sub_service_manager_role', 'approval_status',
                'emp_society', 'emp_block', 'emp_salary', 'emp_paymenttype',
                'date_of_joining', 'designaion'
            );
            
            foreach($fieldModels as $fieldName => $fieldModel) {
                if(in_array($fieldName, $includeFields) && $fieldModel->isEditable()) {
                    // Pre-populate with owner data where applicable
                    if($fieldName == 'service_engineer_name') {
                        $fieldModel->set('fieldvalue', $this->get('owntenant_name'));
                    } elseif($fieldName == 'email') {
                        $fieldModel->set('fieldvalue', $this->get('owntenant_email'));
                    } elseif($fieldName == 'phone') {
                        $fieldModel->set('fieldvalue', $this->get('owntenant_mobile'));
                    } elseif($fieldName == 'emp_society') {
                        $fieldModel->set('fieldvalue', $this->get('society_name'));
                    } elseif($fieldName == 'emp_block') {
                        $fieldModel->set('fieldvalue', $this->get('select_block'));
                    } elseif($fieldName == 'approval_status') {
                        $fieldModel->set('fieldvalue', 'Accepted');
                    } elseif($fieldName == 'date_of_joining') {
                        $fieldModel->set('fieldvalue', date('Y-m-d'));
                    } elseif($fieldName == 'user_password') {
                        // Use existing owner password or generate new one
                        $password = $this->get('owntenant_password');
                        if(empty($password)) {
                            $password = 'emp' . $this->getId();
                        }
                        $fieldModel->set('fieldvalue', $password);
                    } elseif($fieldName == 'confirm_password') {
                        // Use same password as above
                        $password = $this->get('owntenant_password');
                        if(empty($password)) {
                            $password = 'emp' . $this->getId();
                        }
                        $fieldModel->set('fieldvalue', $password);
                    }
                    
                    $convertFields['ServiceEngineer'][] = $fieldModel;
                }
            }
        }
        
        return $convertFields;
    }
    
    /**
     * Function to get available roles for conversion
     * @return array
     */
    public function getAvailableRoles() {
        $db = PearDatabase::getInstance();
        $query = "SELECT roleid, rolename FROM vtiger_role WHERE rolename IN ('President', 'Secretary', 'Treasury', 'SuperAdmin')";
        $result = $db->pquery($query, array());
        
        $roles = array();
        while($row = $db->fetchByAssoc($result)) {
            $roles[$row['roleid']] = $row['rolename'];
        }
        
        return $roles;
    }
}