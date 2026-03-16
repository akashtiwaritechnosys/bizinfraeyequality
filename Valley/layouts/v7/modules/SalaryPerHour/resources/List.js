/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

Vtiger_List_Js("SalaryPerHour_List_Js", {
    
    /**
     * Function to trigger Process Payroll
     * @param {string} url - The url to open process payroll dialog
     * @param {string} module - The module name
     */
    triggerProcessPayroll: function(url, module) {
        var progressIndicatorElement = jQuery.progressIndicator({
            'position': 'html',
            'blockInfo': {
                'enabled': true
            }
        });
        
        app.request.get({url: url}).then(
            function(err, data) {
                progressIndicatorElement.progressIndicator({'mode': 'hide'});
                if (err === null) {
                    app.helper.showModal(data, {
                        cb: function(data) {
                            var form = jQuery('#processPayrollForm');
                            form.on('submit', function(e) {
                                e.preventDefault();
                                SalaryPerHour_List_Js.processPayrollSubmit(form);
                            });
                            
                            // Initialize date pickers
                            vtUtils.registerEventForDateFields(jQuery('.dateField'));
                        }
                    });
                }
            }
        );
    },
    
    /**
     * Function to handle payroll form submission
     * @param {jQuery} form - The jQuery form element
     */
    processPayrollSubmit: function(form) {
        var formData = form.serializeFormData();
        
        if (!formData.start_date || !formData.end_date) {
            app.helper.showErrorNotification({message: app.vtranslate('JS_PLEASE_SELECT_START_AND_END_DATE')});
            return false;
        }
        
        // Add overlay to prevent multiple submissions
        var progressIndicatorElement = jQuery.progressIndicator({
            'position': 'html',
            'blockInfo': {
                'enabled': true,
                'message': app.vtranslate('PROCESSING_PAYROLL')
            }
        });
        
        app.request.post({
            data: formData
        }).then(
            function(err, data) {
                progressIndicatorElement.progressIndicator({'mode': 'hide'});
                if (err === null) {
                    // Close the modal
                    app.helper.hideModal();
                    
                    if (data.success) {
                        // Format total amount to 2 decimal places
                        var formattedAmount = parseFloat(data.total_amount).toFixed(2);
                        
                        // Show success message with payroll summary
                        var message = app.vtranslate('PAYROLL_PROCESSED_SUCCESSFULLY') + '<br/>';
                        message += app.vtranslate('PAYROLL_PERIOD') + ': ' + data.payroll_period + '<br/>';
                        message += app.vtranslate('TOTAL_EMPLOYEES') + ': ' + data.total_employees + '<br/>';
                        message += app.vtranslate('TOTAL_AMOUNT') + ': ' + formattedAmount;
                        
                        app.helper.showSuccessNotification({message: message});
                        
                        // Refresh the list view
                        var listInstance = Vtiger_List_Js.getInstance();
                        listInstance.getListViewRecords();
                    } else {
                        app.helper.showErrorNotification({message: data.error || app.vtranslate('JS_ERROR_PROCESSING_PAYROLL')});
                    }
                } else {
                    app.helper.showErrorNotification({message: app.vtranslate('JS_ERROR_PROCESSING_PAYROLL')});
                }
            }
        );
    }
}, {
    // Instance methods
    /**
     * Function to register event for formatting numeric fields
     */
    registerNumericFormatting: function() {
        var self = this;
        var listViewContentDiv = this.getListViewContentContainer();
        
        // Currency fields to format with 2 decimal places
        var currencyFields = [
            'salary_per_hour', 
            'salary_per_day',
            'salary_monthly', 
            'overtime_amount', 
            'salary_amount'
        ];
        
        // Quantity fields to format with 2 decimal places
        var quantityFields = [
            'total_hours_work',
            'overtime_hours',
            'no_of_days_work'
        ];
        
        // Format all currency fields
        $.each(currencyFields, function(index, fieldName) {
            listViewContentDiv.find('td[data-field-name="' + fieldName + '"]').each(function() {
                var value = $(this).find('.fieldValue').text().trim();
                if (!isNaN(value)) {
                    var formattedValue = parseFloat(value).toFixed(2);
                    $(this).find('.fieldValue').text(formattedValue);
                }
            });
        });
        
        // Format all quantity fields
        $.each(quantityFields, function(index, fieldName) {
            listViewContentDiv.find('td[data-field-name="' + fieldName + '"]').each(function() {
                var value = $(this).find('.fieldValue').text().trim();
                if (!isNaN(value)) {
                    var formattedValue = parseFloat(value).toFixed(2);
                    $(this).find('.fieldValue').text(formattedValue);
                }
            });
        });
        
        // Handle field visibility based on payment type
        listViewContentDiv.find('td[data-field-name="payment_type"]').each(function() {
            var paymentType = $(this).find('.fieldValue').text().trim();
            var recordId = $(this).closest('tr').data('id');
            
            if (paymentType === 'Monthly Wise') {
                // For Monthly Wise, hide hourly fields
                listViewContentDiv.find('tr[data-id="' + recordId + '"] td[data-field-name="total_hours_work"]').addClass('hide');
                listViewContentDiv.find('tr[data-id="' + recordId + '"] td[data-field-name="salary_per_hour"]').addClass('hide');
                listViewContentDiv.find('tr[data-id="' + recordId + '"] td[data-field-name="salary_per_day"]').removeClass('hide');
            } else {
                // For Hourly, hide daily rate field
                listViewContentDiv.find('tr[data-id="' + recordId + '"] td[data-field-name="total_hours_work"]').removeClass('hide');
                listViewContentDiv.find('tr[data-id="' + recordId + '"] td[data-field-name="salary_per_hour"]').removeClass('hide');
                listViewContentDiv.find('tr[data-id="' + recordId + '"] td[data-field-name="salary_per_day"]').addClass('hide');
            }
        });
    },
    
    /**
     * Register event handler that runs after list view content is loaded
     */
    registerPostLoadEvents: function() {
        var self = this;
        var listViewContainer = this.getListViewContainer();
        
        listViewContainer.on('postajaxcomplete', function(e) {
            self.registerNumericFormatting();
        });
    },
    
    /**
     * Override the register events method to add numeric formatting
     */
    registerEvents: function() {
        this._super();
        this.registerNumericFormatting();
        this.registerPostLoadEvents();
    }
});