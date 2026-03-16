{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.0
* ("License"); You may not use this file except in compliance with the License
* The Original Code is:  vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
* Portions created by vtiger are Copyright (C) vtiger.
* All Rights Reserved.
************************************************************************************}

<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <form class="form-horizontal" id="processPayrollForm" method="post" action="index.php">
            <input type="hidden" name="module" value="{$MODULE}" />
            <input type="hidden" name="action" value="ProcessPayroll" />
            <input type="hidden" name="mode" value="process" />
            
            <div class="modal-header">
                <div class="clearfix">
                    <div class="pull-right">
                        <button type="button" class="close" aria-label="Close" data-dismiss="modal">
                            <span aria-hidden="true" class='fa fa-close'></span>
                        </button>
                    </div>
                    <h4 class="pull-left">
                        <span class="fa fa-money"></span>&nbsp;
                        {vtranslate('LBL_PROCESS_PAYROLL', $MODULE)}
                    </h4>
                </div>
            </div>
            
            <div class="modal-body">
                <div class="form-group">
                    <label class="control-label col-sm-3">
                        {vtranslate('LBL_PAYROLL_PERIOD', $MODULE)}
                    </label>
                    <div class="controls col-sm-9">
                        <div class="row">
                            <div class="col-sm-5">
                                <div class="input-group">
                                    <input type="text" class="dateField form-control" name="start_date" id="start_date" 
                                           data-date-format="yyyy-mm-dd" value="{$CURRENT_MONTH_START}" />
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                </div>
                            </div>
                            <div class="col-sm-2 text-center">
                                <span>{vtranslate('LBL_TO', $MODULE)}</span>
                            </div>
                            <div class="col-sm-5">
                                <div class="input-group">
                                    <input type="text" class="dateField form-control" name="end_date" id="end_date" 
                                           data-date-format="yyyy-mm-dd" value="{$CURRENT_MONTH_END}" />
                                    <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <div class="col-sm-12">
                        <div class="alert alert-info">
                            <span class="fa fa-info-circle"></span>&nbsp;
                            {vtranslate('LBL_PAYROLL_PROCESSING_INFO', $MODULE)}
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <div class="pull-right cancelLinkContainer">
                    <a class="cancelLink" type="reset" data-dismiss="modal">{vtranslate('LBL_CANCEL', $MODULE)}</a>
                </div>
                <button class="btn btn-success" type="submit" name="saveButton">
                    <strong>{vtranslate('LBL_PROCESS', $MODULE)}</strong>
                </button>
            </div>
        </form>
    </div>
</div>