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
    <div class='modelContainer modal-content'>
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h3 id="massEditHeader" class="modal-title">{vtranslate('LBL_CONVERT_ERROR_TITLE', $MODULE)}</h3>
        </div>
        <div class="modal-body">
            <div class="alert alert-error">
                <p>
                    {if $EXCEPTION}
                        {$EXCEPTION}
                    {else}
                        {vtranslate('LBL_CONVERT_TO_EMPLOYEE_ERROR', $MODULE)}
                    {/if}
                </p>
            </div>
        </div>
        <div class="modal-footer">
            <div class="float-right cancelLinkContainer">
                <button class="btn btn-default" type="reset" data-dismiss="modal">
                    <strong>{vtranslate('LBL_CLOSE', $MODULE)}</strong>
                </button>
            </div>
        </div>
    </div>
</div>
{/strip}