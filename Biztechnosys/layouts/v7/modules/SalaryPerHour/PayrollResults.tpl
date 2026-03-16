{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.1
* ("License"); You may not use this file except in compliance with the License
* The Original Code is: vtiger CRM Open Source
* The Initial Developer of the Original Code is vtiger.
********************************************************************************/
Smarty template file for Payroll Results *}

<div class="container-fluid">
    <div class="widget_header row">
        <div class="col-lg-12">
            <h3>{vtranslate('LBL_PAYROLL_RESULTS', $MODULE)}</h3>
            <p class="text-muted">Payroll period: {$START_DATE} to {$END_DATE}</p>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>{vtranslate('LBL_PAYROLL_SUMMARY', $MODULE)}</h4>
                        </div>
                        <div class="col-md-6 text-right">
                            <button class="btn btn-success" id="exportPayrollBtn">
                                <i class="fa fa-download"></i> {vtranslate('LBL_EXPORT_TO_EXCEL', $MODULE)}
                            </button>
                            <button class="btn btn-primary" id="printPayrollBtn">
                                <i class="fa fa-print"></i> {vtranslate('LBL_PRINT', $MODULE)}
                            </button>
                        </div>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped payrollTable">
                            <thead>
                                <tr class="listViewHeaders">
                                    <th>{vtranslate('LBL_EMPLOYEE_NAME', $MODULE)}</th>
                                    <th>{vtranslate('LBL_PAYMENT_TYPE', $MODULE)}</th>
                                    <th>{vtranslate('LBL_DAYS_WORKED', $MODULE)}</th>
                                    <th>{vtranslate('LBL_HOURS_WORKED', $MODULE)}</th>
                                    <th>{vtranslate('LBL_OVERTIME_HOURS', $MODULE)}</th>
                                    <th>{vtranslate('LBL_REGULAR_PAY', $MODULE)}</th>
                                    <th>{vtranslate('LBL_OVERTIME_PAY', $MODULE)}</th>
                                    <th>{vtranslate('LBL_TOTAL_AMOUNT', $MODULE)}</th>
                                    <th>{vtranslate('LBL_PAYMENT_STATUS', $MODULE)}</th>
                                </tr>
                            </thead>
                            <tbody>
                                {foreach item=RECORD from=$PAYROLL_RESULTS}
                                    <tr>
                                        <td>{$RECORD.employee_name}</td>
                                        <td>{$RECORD.payment_type}</td>
                                        <td>{$RECORD.no_of_days_work}</td>
                                        <td>{$RECORD.total_hours_work}</td>
                                        <td>{$RECORD.overtime_hours}</td>
                                        <td>{$RECORD.salary_amount - $RECORD.overtime_amount|number_format:2}</td>
                                        <td>{$RECORD.overtime_amount|number_format:2}</td>
                                        <td>{$RECORD.salary_amount|number_format:2}</td>
                                        <td>
                                            <span class="label {if $RECORD.payment_status eq 'Paid'}label-success{else}label-warning{/if}">
                                                {$RECORD.payment_status}
                                            </span>
                                        </td>
                                    </tr>
                                {foreachelse}
                                    <tr>
                                        <td colspan="9" class="text-center">{vtranslate('LBL_NO_RECORDS_FOUND', $MODULE)}</td>
                                    </tr>
                                {/foreach}
                            </tbody>
                            <tfoot>
                                <tr class="listViewEntries">
                                    <td colspan="5" class="text-right"><strong>{vtranslate('LBL_GRAND_TOTAL', $MODULE)}</strong></td>
                                    <td>
                                        {assign var=TOTAL_REGULAR_PAY value=0}
                                        {foreach item=RECORD from=$PAYROLL_RESULTS}
                                            {assign var=REGULAR_PAY value=$RECORD.salary_amount-$RECORD.overtime_amount}
                                            {assign var=TOTAL_REGULAR_PAY value=$TOTAL_REGULAR_PAY+$REGULAR_PAY}
                                        {/foreach}
                                        {$TOTAL_REGULAR_PAY|number_format:2}
                                    </td>
                                    <td>
                                        {assign var=TOTAL_OVERTIME_PAY value=0}
                                        {foreach item=RECORD from=$PAYROLL_RESULTS}
                                            {assign var=TOTAL_OVERTIME_PAY value=$TOTAL_OVERTIME_PAY+$RECORD.overtime_amount}
                                        {/foreach}
                                        {$TOTAL_OVERTIME_PAY|number_format:2}
                                    </td>
                                    <td>
                                        {assign var=TOTAL_AMOUNT value=0}
                                        {foreach item=RECORD from=$PAYROLL_RESULTS}
                                            {assign var=TOTAL_AMOUNT value=$TOTAL_AMOUNT+$RECORD.salary_amount}
                                        {/foreach}
                                        {$TOTAL_AMOUNT|number_format:2}
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
jQuery(document).ready(function() {
    // Initialize data table
    var payrollTable = jQuery('.payrollTable').DataTable({
        "ordering": true,
        "searching": true,
        "paging": true,
        "pageLength": 25,
        "info": true
    });
    
    // Export to Excel
    jQuery('#exportPayrollBtn').on('click', function() {
        var form = jQuery('<form>', {
            'method': 'post',
            'action': 'index.php',
            'target': '_blank'
        });
        
        form.append(jQuery('<input>', {
            'name': 'module',
            'value': 'SalaryPerHour',
            'type': 'hidden'
        }));
        
        form.append(jQuery('<input>', {
            'name': 'action',
            'value': 'ExportPayroll',
            'type': 'hidden'
        }));
        
        form.append(jQuery('<input>', {
            'name': 'start_date',
            'value': '{$START_DATE}',
            'type': 'hidden'
        }));
        
        form.append(jQuery('<input>', {
            'name': 'end_date',
            'value': '{$END_DATE}',
            'type': 'hidden'
        }));
        
        form.appendTo('body').submit().remove();
    });
    
    // Print payroll
    jQuery('#printPayrollBtn').on('click', function() {
        window.print();
    });
});
</script>

<style>
@media print {
    .widget_header, .site-navbar, #overlayPageContent, .btn, .dataTables_filter, 
    .dataTables_length, .dataTables_paginate, .dataTables_info {
        display: none !important;
    }
    
    .table {
        border-collapse: collapse;
        width: 100%;
    }
    
    .table th, .table td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }
}
</style>