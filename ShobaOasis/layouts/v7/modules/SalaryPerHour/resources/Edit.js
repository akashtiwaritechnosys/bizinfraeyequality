/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

// Script to be added to SalaryPerHour Edit.js file
Vtiger_Edit_Js('SalaryPerHour_Edit_Js', {
    
}, {
    /**
     * Function to register event for handling field visibility based on payment type
     */
    registerPaymentTypeChangeEvent: function() {
        var form = this.getForm();
        var paymentTypeField = form.find('[name="payment_type"]');
        
        // Set initial visibility based on current value
        this.handlePaymentTypeFields(paymentTypeField.val());
        
        // Register change event
        paymentTypeField.on('change', function(e) {
            var selectedPaymentType = $(this).val();
            this.handlePaymentTypeFields(selectedPaymentType);
        }.bind(this));
    },
    
    /**
     * Function to handle field visibility based on payment type
     */
    handlePaymentTypeFields: function(paymentType) {
        var form = this.getForm();
        var totalHoursField = form.find('[name="total_hours_work"]').closest('.fieldBlockContainer');
        var salaryPerHourField = form.find('[name="salary_per_hour"]').closest('.fieldBlockContainer');
        var salaryPerDayField = form.find('[name="salary_per_day"]').closest('.fieldBlockContainer');
        
        if (paymentType === 'Monthly Wise') {
            // For Monthly Wise payment, hide hourly fields and show daily rate
            totalHoursField.hide();
            salaryPerHourField.hide();
            salaryPerDayField.show();
        } else {
            // For Hourly payment, show hourly fields and hide daily rate
            totalHoursField.show();
            salaryPerHourField.show();
            salaryPerDayField.hide();
        }
    },
    
    /**
     * Override the register events method to add custom field visibility logic
     */
    registerBasicEvents: function(container) {
        this._super(container);
        this.registerPaymentTypeChangeEvent();
    }
});