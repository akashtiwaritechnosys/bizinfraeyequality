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
        <div id="GetStatementContainer" class='modelContainer modal-content'>
                {assign var=HEADER_TITLE value={vtranslate('LBL_GET_STATEMENTS_OF_', $MODULE)}|cat:" "|cat:{$RECORD->getName()}}
                {include file="ModalHeader.tpl"|vtemplate_path:$MODULE TITLE=$HEADER_TITLE}
                <form class="form-horizontal" id="GetStatementForm" method="post" action="GetStatement.php">
                    <input type="hidden" name="module" value="{$MODULE}"/>
                    <input type="hidden" name="view" value="SaveGetStatement"/>
                    <input type="hidden" name="record" value="{$RECORD->getId()}"/>
                    {assign var=LEAD_COMPANY_NAME value=$RECORD->get('company')}
                    <div class="modal-body accordion container-fluid" id="leadAccordion">
                    <div class="row">
                        <div class="fieldLabel col-lg-4">
                            <label class='muted pull-right'>From Date<span class="redColor">*</span></label>
                        </div>
                            <div class="fieldValue col-lg-8">
                            <div class="input-group inputElement" style="margin-bottom: 3px"><input id="Joinee_editView_fieldName_fromdate" type="text" class="dateField form-control " data-fieldname="fromdate" data-fieldtype="date" name="fromdate" data-date-format="dd-mm-yyyy" value="" data-validator="" data-specific-rules="" data-rule-date="true" data-rule-required="true"><span class="input-group-addon"><i class="fa fa-calendar "></i></span></div>
                           </div>
                    </div>
                    <div class="row">
                        <div class="fieldLabel col-lg-4">
                            <label class='muted pull-right'>To Date<span class="redColor">*</span></label>
                        </div>
                            <div class="fieldValue col-lg-8">
                             <div class="input-group inputElement" style="margin-bottom: 3px"><input id="Joinee_editView_fieldName_todate" type="text" class="dateField form-control " data-fieldname="todate" data-fieldtype="date" name="todate" data-date-format="dd-mm-yyyy" value="" data-validator="" data-specific-rules="" data-rule-date="true" data-rule-required="true"><span class="input-group-addon"><i class="fa fa-calendar "></i></span></div>
                           </div>
                    </div>
                     <div class="row">
                     <center><span style="color:red;margin-top:50px;postion:relative;"> {$MSG} </span></center>
                    </div>
                    </div>
                        {include file='ModalFooter.tpl'|@vtemplate_path:$MODULE}
                    </form>
            </div>
        </div>
    {/strip}
