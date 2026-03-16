Vtiger_Detail_Js("PatrollingRoute_Detail_Js", {
    
    // Static method to register in the class level
    generateQRCode: function(recordId) {
        var params = {
            'module': 'PatrollingRoute',
            'action': 'GenerateQRCodeAjax',
            'mode': 'QrCodeButton',
            'recordid': recordId
        };
        
        // Making a POST request to the server
        AppConnector.request(params).then(
            function(data) {
                // This function automatically downloads the PDF
                // No need to handle the response as the PHP code outputs the PDF directly
            },
            function(error) {
                app.helper.showErrorNotification({
                    message: app.vtranslate('JS_ERROR_GENERATING_QR_CODE')
                });
            }
        );
    }
    
}, {
    // Instance methods
    
    /**
     * Register all the events for the detail view
     */
    registerEvents: function() {
        this._super();
        this.registerQRCodeButtonClick();
    },
    
    /**
     * Register QR code button click event
     */
    registerQRCodeButtonClick: function() {
        var thisInstance = this;
        jQuery('#generateQRCode').on('click', function(e) {
            e.preventDefault();
            var recordId = jQuery('#recordId').val();
            PatrollingRoute_Detail_Js.generateQRCode(recordId);
        });
        
        // For line item QR code buttons
        jQuery('.lineItemQRCode').on('click', function(e) {
            e.preventDefault();
            var lineItemId = jQuery(this).data('id');
            PatrollingRoute_Detail_Js.generateQRCode(lineItemId);
        });
    }
});