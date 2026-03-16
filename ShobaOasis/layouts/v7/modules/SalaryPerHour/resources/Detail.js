/* +***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is:  vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 * *********************************************************************************** */

Vtiger_Detail_Js('SalaryPerHour_Detail_Js', {
    
}, {
    /**
     * Function to register event for handling field visibility based on payment type
     */
    registerPaymentTypeFieldsVisibility: function() {
        var self = this;
        var detailContentsHolder = this.getContentHolder();
        var paymentType = $('[data-name="payment_type"]', detailContentsHolder).data('value');
        
        // Handle visibility of fields based on payment type
        self.handlePaymentTypeFields(paymentType);
    },
    
    /**
     * Function to handle field visibility based on payment type
     */
    handlePaymentTypeFields: function(paymentType) {
        var hourlyFields = $('#SalaryPerHour_detailView_fieldLabel_total_hours_work').closest('tr');
        var hourlyRateField = $('#SalaryPerHour_detailView_fieldLabel_salary_per_hour').closest('tr');
        var dailyRateField = $('#SalaryPerHour_detailView_fieldLabel_salary_per_day').closest('tr');
        
        if (paymentType === 'Monthly Wise') {
            // For Monthly Wise payment, hide hourly fields and show daily rate
            hourlyFields.hide();
            hourlyRateField.hide();
            dailyRateField.show();
        } else {
            // For Hourly payment, show hourly fields and hide daily rate
            hourlyFields.show();
            hourlyRateField.show();
            dailyRateField.hide();
        }
    },
    
    /**
     * Override the register events method to add custom field visibility logic
     */
    registerEvents: function() {
        this._super();
        this.registerPaymentTypeFieldsVisibility();
    }
});