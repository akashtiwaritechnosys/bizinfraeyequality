{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.1
* ("License"); You may not use this file except in compliance with the License
* The Original Code is: vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
************************************************************************************}
{strip}
<div class="modal-dialog">
    <div id="convertToEmployeeContainer" class='modelContainer modal-content'>
        {if !$CONVERT_TO_EMPLOYEE_FIELDS['ServiceEngineer']}
            <input type="hidden" id="convertToEmployeeErrorTitle" value="{vtranslate('LBL_CONVERT_ERROR_TITLE',$MODULE)}"/>
            <input id="convertToEmployeeError" class="convertToEmployeeError" type="hidden" value="{vtranslate('LBL_CONVERT_TO_EMPLOYEE_ERROR',$MODULE)}"/>
        {else}
            {assign var=HEADER_TITLE value={vtranslate('LBL_CONVERT_TO_EMPLOYEE', $MODULE)}|cat:" "|cat:{$RECORD->getName()}}
            {include file="ModalHeader.tpl"|vtemplate_path:$MODULE TITLE=$HEADER_TITLE}
            <form class="form-horizontal" id="convertToEmployeeForm" method="post" action="index.php">
                <input type="hidden" name="module" value="{$MODULE}"/>
                <input type="hidden" name="view" value="SaveConvertToEmployee"/>
                <input type="hidden" name="record" value="{$RECORD->getId()}"/>
                <input type="hidden" name="modules" value='ServiceEngineer'/>
                
                <div class="modal-body accordion container-fluid" id="employeeAccordion">
                    {foreach item=MODULE_FIELD_MODEL key=MODULE_NAME from=$CONVERT_TO_EMPLOYEE_FIELDS}
                        {if $MODULE_NAME eq 'ServiceEngineer'}
                            <div class="row">
                                <div class="col-lg-1"></div>
                                <div class="col-lg-10 moduleContent" style="border:1px solid #CCC;">
                                    <div class="accordion-group convertToEmployeeModules">
                                        <div class="header accordion-heading">
                                            <h5>
                                                <input id="{$MODULE_NAME}Module" class="convertToEmployeeModuleSelection" 
                                                       data-module="{vtranslate($MODULE_NAME,$MODULE_NAME)}" value="{$MODULE_NAME}" type="checkbox" checked="checked" disabled="disabled"/>
                                                &nbsp;&nbsp;&nbsp;{vtranslate('LBL_CREATE', $MODULE)}&nbsp;{vtranslate('SINGLE_ServiceEngineer', 'ServiceEngineer')}
                                            </h5>
                                        </div>
                                        <div id="{$MODULE_NAME}_FieldInfo" class="{$MODULE_NAME}_FieldInfo accordion-body collapse fieldInfo in">
                                            <hr>
                                            {foreach item=FIELD_MODEL from=$MODULE_FIELD_MODEL}
                                                <div class="row">
                                                    <div class="fieldLabel col-lg-4">
                                                        <label class='muted pull-right'>
                                                            {vtranslate($FIELD_MODEL->get('label'), $MODULE_NAME)}&nbsp;
                                                            {if $FIELD_MODEL->isMandatory() eq true} <span class="redColor">*</span> {/if} 
                                                        </label>
                                                    </div>
                                                    <div class="fieldValue col-lg-8">
                                                        {include file=$FIELD_MODEL->getUITypeModel()->getTemplateName()|@vtemplate_path}
                                                    </div>
                                                </div>
                                                <br>
                                            {/foreach}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-1"></div>
                            </div>
                        {/if}
                    {/foreach}
                    
                    <div class="defaultFields">
                        <div class="row">
                            <div class="col-lg-1"></div>
                            <div class="col-lg-10" style="border:1px solid #CCC;">
                                <div style="margin-top:20px;margin-bottom: 20px;">
                                    {if $ASSIGN_TO}
                                    <div class="row">
                                        {assign var=FIELD_MODEL value=$ASSIGN_TO}
                                        <div class="fieldLabel col-lg-4">
                                            <label class='muted pull-right'>
                                                {vtranslate($FIELD_MODEL->get('label'), $MODULE)}&nbsp;
                                                <span class="redColor">*</span> 
                                            </label>
                                        </div>
                                        <div class="fieldValue col-lg-8">
                                            {include file=vtemplate_path($FIELD_MODEL->getUITypeModel()->getTemplateName(),$MODULE)}
                                        </div>
                                    </div>
                                    <br>
                                    {/if}
                                    
                                    <div class="row">
                                        <div class="fieldLabel col-lg-4">
                                            <label class='muted pull-right'>
                                                {vtranslate('LBL_SELECT_ROLE', $MODULE)}&nbsp;
                                                <span class="redColor">*</span>
                                            </label>
                                        </div>
                                        <div class="fieldValue col-lg-8">
                                            <select name="selected_role" id="selected_role" class="chzn-select" required>
                                                <option value="">{vtranslate('LBL_SELECT_OPTION', $MODULE)}</option>
                                                {foreach key=ROLE_ID item=ROLE_NAME from=$AVAILABLE_ROLES}
                                                    <option value="{$ROLE_ID}">{$ROLE_NAME}</option>
                                                {/foreach}
                                            </select>
                                        </div>
                                    </div>
                                    <br>
                                    
                                    <div class="row">
                                        <div class="fieldLabel col-lg-4">
                                            <label class='muted pull-right'>
                                                {vtranslate('LBL_TRANSFER_RELATED_RECORD', $MODULE)}
                                            </label>
                                        </div>
                                        <div class="fieldValue col-lg-8">
                                            <input type="radio" id="transferServiceEngineer" class="transferModule" name="transferModule" value="ServiceEngineer" checked="checked"/>
                                            &nbsp; {vtranslate('SINGLE_ServiceEngineer', 'ServiceEngineer')}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-1"></div>
                        </div>
                    </div>
                </div>
                {include file='ModalFooter.tpl'|@vtemplate_path:$MODULE}
            </form>
        {/if}
    </div>
</div>
{/strip}