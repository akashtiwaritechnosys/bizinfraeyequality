

Inventory_Edit_Js("CreditNotes_Edit_Js", {}, {

    accountRefrenceField: false,
    initializeVariables: function () {
        this._super();
        var form = this.getForm();
        this.accountReferenceField = form.find('[name="account_id"]');
    },

    registerReferenceSelectionEvent: function (container) {
        return true;
    },

    getPopUpParams: function (container) {
        var params = this._super(container);
        var sourceFieldElement = jQuery('input[class="sourceField"]', container);
        if (!sourceFieldElement.length) {
            sourceFieldElement = jQuery('input.sourceField', container);
        }

        if (sourceFieldElement.attr('name') == 'contact_id') {
            var form = this.getForm();
            var parentIdElement = form.find('[name="account_id"]');
            if (parentIdElement.length > 0 && parentIdElement.val().length > 0 && parentIdElement.val() != 0) {
                var closestContainer = parentIdElement.closest('td');
                params['related_parent_id'] = parentIdElement.val();
                params['related_parent_module'] = closestContainer.find('[name="popupReferenceModule"]').val();
            }
        }
        return params;
    },

    searchModuleNames: function (params) {
        var aDeferred = jQuery.Deferred();

        if (typeof params.module == 'undefined') {
            params.module = app.getModuleName();
        }
        if (typeof params.action == 'undefined') {
            params.action = 'BasicAjax';
        }

        if (typeof params.base_record == 'undefined') {
            var record = jQuery('[name="record"]');
            var recordId = app.getRecordId();
            if (record.length) {
                params.base_record = record.val();
            } else if (recordId) {
                params.base_record = recordId;
            } else if (app.view() == 'List') {
                var editRecordId = jQuery('#listview-table').find('tr.listViewEntries.edited').data('id');
                if (editRecordId) {
                    params.base_record = editRecordId;
                }
            }
        }

        if (params.search_module == 'Contacts') {
            var form = this.getForm();
            if (this.accountReferenceField.length > 0 && this.accountReferenceField.val().length > 0) {
                var closestContainer = this.accountReferenceField.closest('td');
                params.parent_id = this.accountReferenceField.val();
                params.parent_module = closestContainer.find('[name="popupReferenceModule"]').val();
            }
        }

        if (params.search_module == 'Products' || params.search_module == 'Services') {
            params.module = 'CreditNotes';
        }

        app.request.get({'data': params}).then(
                function (error, data) {
                    if (error == null) {
                        aDeferred.resolve(data);
                    }
                },
                function (error) {
                    aDeferred.reject();
                }
        )
        return aDeferred.promise();
    },

});