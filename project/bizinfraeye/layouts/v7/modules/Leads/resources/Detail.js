Vtiger_Detail_Js("Leads_Detail_Js", {
    //cache will store the convert lead data(Model)
    cache: {},
    //Holds detail view instance
    detailCurrentInstance: false,
    /* function to trigger Convert Lead action
     * @param: Convert Lead url, currentElement.
     */
    convertLead: function (convertLeadUrl, buttonElement) {
        var instance = Leads_Detail_Js.detailCurrentInstance;
        //Initially clear the elements to overwrite earlier cache
        instance.convertLeadContainer = false;
        instance.convertLeadForm = false;
        instance.convertLeadModules = false;
        if (jQuery.isEmptyObject(Leads_Detail_Js.cache)) {
            app.helper.showProgress();
            app.request.get({"url": convertLeadUrl}).then(
                function (err, data) {
                    app.helper.hideProgress();
                    if (data) {
                        Leads_Detail_Js.cache = data;
                        instance.displayConvertLeadModel(data, buttonElement);
                    }
                },
                function (error, err) {

                }
            );
        } else {
            instance.displayConvertLeadModel(Leads_Detail_Js.cache, buttonElement);
        }
    }

}, {
    //Contains the convert lead form
    convertLeadForm: false,
    //contains the convert lead container
    convertLeadContainer: false,
    //contains all the checkbox elements of modules
    convertLeadModules: false,
    //constructor
    init: function () {
        this._super();
        Leads_Detail_Js.detailCurrentInstance = this;
    },
    /*
     * function to enable all the input and textarea elements
     */
    removeDisableAttr: function (moduleBlock) {
        moduleBlock.find('input,textarea,select').removeAttr('disabled');
    },
    /*
     * function to disable all the input and textarea elements
     */
    addDisableAttr: function (moduleBlock) {
        moduleBlock.find('input,textarea,select').attr('disabled', 'disabled');
    },
    /*
     * function to get Convert Lead Form
     */
    getConvertLeadForm: function () {
        if (this.convertLeadForm === false) {
            this.convertLeadForm = jQuery('#convertLeadForm');
        }
        return this.convertLeadForm;
    },
    /*
     * function to get all the checkboxes which are representing the modules selection
     */
    getConvertLeadModules: function () {
        var container = this.getConvertLeadContainer();
        if (this.convertLeadModules === false) {
            this.convertLeadModules = jQuery('.convertLeadModuleSelection', container);
        }
        return this.convertLeadModules;
    },
    /*
     * function to get Convert Lead Container
     */
    getConvertLeadContainer: function () {
        if (this.convertLeadContainer == false) {
            this.convertLeadContainer = jQuery('#leadAccordion');
        }
        return this.convertLeadContainer;
    },
    /*
     * function to display the convert lead model
     * @param: data used to show the model, currentElement.
     */
    displayConvertLeadModel: function (data, buttonElement) {
        var instance = this;
        var errorElement = jQuery(data).find('#convertLeadError');
        if (errorElement.length != '0') {

        } else {
            var callBackFunction = function (data) {
                var editViewObj = Vtiger_Edit_Js.getInstance();
                jQuery(data).find('.fieldInfo').collapse({
                    'parent': '#leadAccordion',
                    'toggle': false
                });
                app.helper.showVerticalScroll(jQuery(data).find('#leadAccordion'), {'setHeight': '350px'});
                editViewObj.registerBasicEvents(data);
                var checkBoxElements = instance.getConvertLeadModules();
                jQuery.each(checkBoxElements, function (index, element) {
                    instance.checkingModuleSelection(element);
                });
                instance.registerForReferenceField();
                instance.registerForDisableCheckEvent();
                instance.registerConvertLeadEvents();
                instance.registerConvertLeadSubmit();
            }
            app.helper.showModal(data, {"cb": callBackFunction});
        }
    },
    /*
     * function to check which module is selected
     * to disable or enable all the elements within the block
     */
    checkingModuleSelection: function (element) {
        var instance = this;
        var module = jQuery(element).val();
        var moduleBlock = jQuery(element).closest('.accordion-group').find('#' + module + '_FieldInfo');
        // Only enable Accounts selection
        if (module === 'Accounts') {
            if (jQuery(element).is(':checked')) {
                instance.removeDisableAttr(moduleBlock);
            } else {
                instance.addDisableAttr(moduleBlock);
            }
        } else {
            // Disable any other modules (Contacts, Potentials)
            jQuery(element).prop('checked', false); // Uncheck non-Account modules
            instance.addDisableAttr(moduleBlock);   // Disable their fields
        }
    },
    registerForReferenceField: function () {
        var container = this.getConvertLeadContainer();
        var referenceField = jQuery('.reference', container);
        if (referenceField.length > 0) {
            jQuery('#AccountsModule').attr('readonly', 'readonly'); // Ensure Accounts is the only reference
        }
    },
    /*
     * function to register Convert Lead Events
     */
    registerConvertLeadEvents: function () {
        var container = this.getConvertLeadContainer();
        var instance = this;

        // Trigger Event to change the icon while showing and hiding the accordion body
        container.on('hidden', '.accordion-body', function (e) {
            var currentTarget = jQuery(e.currentTarget);
            currentTarget.closest('.convertLeadModules').find('.iconArrow').removeClass('icon-chevron-up').addClass('icon-chevron-down');
        }).on('shown', '.accordion-body', function (e) {
            var currentTarget = jQuery(e.currentTarget);
            currentTarget.closest('.convertLeadModules').find('.iconArrow').removeClass('icon-chevron-down').addClass('icon-chevron-up');
        });

        // Ensure only Account module is selectable
        container.on('click', '.convertLeadModuleSelection', function (e) {
            var currentTarget = jQuery(e.currentTarget);
            var currentModuleName = currentTarget.val();
            var moduleBlock = currentTarget.closest('.accordion-group').find('#' + currentModuleName + '_FieldInfo');
            if (currentModuleName === 'Accounts') {
                if (currentTarget.is(':checked')) {
                    moduleBlock.collapse('show');
                    instance.removeDisableAttr(moduleBlock);
                } else {
                    moduleBlock.collapse('hide');
                    instance.addDisableAttr(moduleBlock);
                }
            } else {
                currentTarget.prop('checked', false); // Uncheck non-Account modules
                moduleBlock.collapse('hide');
                instance.addDisableAttr(moduleBlock);
            }
        });
    },
    /*
     * function to register Convert Lead Submit Event
     */
    registerConvertLeadSubmit: function () {
        var thisInstance = this;
        var formElement = this.getConvertLeadForm();

        var params = {
            "ignore": "disabled",
            submitHandler: function (form) {
                var convertLeadModuleElements = thisInstance.getConvertLeadModules();
                var moduleArray = [];

                // Only allow Accounts module to be submitted
                jQuery.each(convertLeadModuleElements, function (index, element) {
                    if (jQuery(element).is(':checked') && jQuery(element).val() === 'Accounts') {
                        moduleArray.push(jQuery(element).val());
                    }
                });
                formElement.find('input[name="modules"]').val(JSON.stringify(moduleArray));

                // Ensure Account is selected
                if (moduleArray.length === 0) {
                    app.helper.showErrorNotification({message: app.vtranslate('JS_SELECT_ORGANIZATION')});
                    return false;
                }
                return true;
            }
        };
        formElement.vtValidate(params);
    },
    registerForDisableCheckEvent: function () {
        var container = this.getConvertLeadContainer();
        var oppAccMandatory = jQuery('#oppAccMandatory').val();

        jQuery('#PotentialsModule').on('click', function () {
            if ((jQuery('#PotentialsModule').is(':checked')) && oppAccMandatory) {
                jQuery('#AccountsModule').attr({'disabled': 'disabled', 'checked': 'checked'});
            } else {
                jQuery('#AccountsModule').removeAttr('disabled');
            }
        });
    },
});
