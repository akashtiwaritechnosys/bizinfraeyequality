/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.0
 * ("License"); You may not use this file except in compliance with the License
 * The Original Code is: vtiger CRM Open Source
 * The Initial Developer of the Original Code is vtiger.
 * Portions created by vtiger are Copyright (C) vtiger.
 * All Rights Reserved.
 *************************************************************************************/

Vtiger_Detail_Js("Accounts_Detail_Js",{
	//It stores the Account Hierarchy response data
	accountHierarchyResponseCache : {},

	 GetStatement: function (GetStatementUrl, buttonElement) {
        var instance = Accounts_Detail_Js.detailCurrentInstance;
        //Initially clear the elements to overwtite earliear cache
        instance.GetStatementContainer = false;
        instance.GetStatementForm = false;
        instance.GetStatementModules = false;
        if (jQuery.isEmptyObject(Accounts_Detail_Js.cache)) {
            app.helper.showProgress();
            app.request.get({"url": GetStatementUrl}).then(
                    function (err, data) {
                        app.helper.hideProgress();
                        if (data) {
                            Accounts_Detail_Js.cache = data;
                            instance.displayGetStatementModel(data, buttonElement);
                        }
                    },
                    function (error, err) {

                    }
            );
        } else {
            instance.displayGetStatementModel(Accounts_Detail_Js.cache, buttonElement);
        }
    }

}, {
    //Contains the convert lead form
    GetStatementForm: false,
    //contains the convert lead container
    GetStatementContainer: false,
    //contains all the checkbox elements of modules
    GetStatementModules: false,
    //constructor
    init: function () {
        this._super();
        Accounts_Detail_Js.detailCurrentInstance = this;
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
    getGetStatementForm: function () {
        if (this.GetStatementForm == false) {
            this.GetStatementForm = jQuery('#GetStatementForm');
        }
        return this.GetStatementForm;
    },
    /*
     * function to get all the checkboxes which are representing the modules selection
     */
    getGetStatementModules: function () {
        var container = this.getGetStatementContainer();
        if (this.GetStatementModules == false) {
            this.GetStatementModules = jQuery('.GetStatementModuleSelection', container);
        }
        return this.GetStatementModules;
    },
    /*
     * function to get Convert Lead Container
     */
    getGetStatementContainer: function () {
        if (this.GetStatementContainer == false) {
            this.GetStatementContainer = jQuery('#leadAccordion');
        }
        return this.GetStatementContainer;
    },
    /*
     * function to display the convert lead model
     * @param: data used to show the model, currentElement.
     */
    displayGetStatementModel: function (data, buttonElement) {
        var instance = this;
        var errorElement = jQuery(data).find('#GetStatementError');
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
                var checkBoxElements = instance.getGetStatementModules();
                jQuery.each(checkBoxElements, function (index, element) {
                    instance.checkingModuleSelection(element);
                });
                instance.registerForReferenceField();
                instance.registerForDisableCheckEvent();
                instance.registerGetStatementEvents();
                instance.registerGetStatementSubmit();
            }
            app.helper.showModal(data, {"cb": callBackFunction});
        }
    },
    /*
     * function to check which module is selected 
     * to disable or enable all the elements with in the block
     */
    checkingModuleSelection: function (element) {
        var instance = this;
        var module = jQuery(element).val();
        var moduleBlock = jQuery(element).closest('.accordion-group').find('#' + module + '_FieldInfo');
        if (jQuery(element).is(':checked')) {
            instance.removeDisableAttr(moduleBlock);
        } else {
            instance.addDisableAttr(moduleBlock);
        }
    },
    registerForReferenceField: function () {
        var container = this.getGetStatementContainer();
        var referenceField = jQuery('.reference', container);
        if (referenceField.length > 0) {
            jQuery('#AccountsModule').attr('readonly', 'readonly');
        }
    },
    /*
     * function to register Convert Lead Events
     */
    registerGetStatementEvents: function () {
        var container = this.getGetStatementContainer();
        var instance = this;

        //Trigger Event to change the icon while shown and hidden the accordion body 
        container.on('hidden', '.accordion-body', function (e) {
            var currentTarget = jQuery(e.currentTarget);
            currentTarget.closest('.GetStatementModules').find('.iconArrow').removeClass('icon-chevron-up').addClass('icon-chevron-down');
        }).on('shown', '.accordion-body', function (e) {
            var currentTarget = jQuery(e.currentTarget);
            currentTarget.closest('.GetStatementModules').find('.iconArrow').removeClass('icon-chevron-down').addClass('icon-chevron-up');
        });

        //Trigger Event on click of Transfer related records modules
        container.on('click', '.transferModule', function (e) {
            var currentTarget = jQuery(e.currentTarget);
            var module = currentTarget.val();
            var moduleBlock = jQuery('#' + module + '_FieldInfo');
            if (currentTarget.is(':checked')) {
                jQuery('#' + module + 'Module').attr('checked', 'checked');
                moduleBlock.collapse('show');
                instance.removeDisableAttr(moduleBlock);
            }
        });

        //Trigger Event on click of the Modules selection to convert the lead 
        container.on('click', '.GetStatementModuleSelection', function (e) {
            var currentTarget = jQuery(e.currentTarget);
            var currentModuleName = currentTarget.val();
            var moduleBlock = currentTarget.closest('.accordion-group').find('#' + currentModuleName + '_FieldInfo');
            var currentTransferModuleElement = jQuery('#transfer' + currentModuleName);
            var otherTransferModuleElement = jQuery('input[name="transferModule"]').not(currentTransferModuleElement);
            var otherTransferModuleValue = jQuery(otherTransferModuleElement).val();
            var otherModuleElement = jQuery('#' + otherTransferModuleValue + 'Module');

            if (currentTarget.is(':checked')) {
                moduleBlock.collapse('show');
                instance.removeDisableAttr(moduleBlock);
                if (!otherModuleElement.is(':checked')) {
                    jQuery(currentTransferModuleElement).attr('checked', 'checked');
                }
            } else {
                moduleBlock.collapse('hide');
                instance.addDisableAttr(moduleBlock);
                jQuery(currentTransferModuleElement).removeAttr('checked');
                if (otherModuleElement.is(':checked')) {
                    jQuery(otherTransferModuleElement).attr('checked', 'checked');
                }
            }
            e.stopImmediatePropagation();
        });
    },
    /*
     * function to register Convert Lead Submit Event
     */
    registerGetStatementSubmit: function () {
        var thisInstance = this;
        var formElement = this.getGetStatementForm();

        var params = {
            "ignore": "disabled",
            submitHandler: function (form) {
                var GetStatementModuleElements = thisInstance.getGetStatementModules();
                var moduleArray = [];
                var contactModel = formElement.find('#ContactsModule');
                var accountModel = formElement.find('#AccountsModule');

                jQuery.each(GetStatementModuleElements, function (index, element) {
                    if (jQuery(element).is(':checked')) {
                        moduleArray.push(jQuery(element).val());
                    }
                });
                formElement.find('input[name="modules"]').val(JSON.stringify(moduleArray));

                var organizationElement = accountModel.length;

                if (organizationElement != '0') {
                    if (jQuery.inArray('Accounts', moduleArray) == -1) {
                       app.helper.showErrorNotification({message:app.vtranslate('Select User to proceed')});
                        return false;
                    }
                } 
                return true;
            }
        }
        formElement.vtValidate(params);
    },
    registerForDisableCheckEvent: function () {
        var container = this.getGetStatementContainer();
        var oppAccMandatory = jQuery('#oppAccMandatory').val();
        var oppConMandatory = jQuery('#oppConMandatory').val();
        var conAccMandatory = jQuery('#conAccMandatory').val();

        jQuery('#PotentialsModule').on('click', function () {
            if ((jQuery('#PotentialsModule').is(':checked')) && oppAccMandatory) {
                jQuery('#AccountsModule').attr({'disabled': 'disabled', 'checked': 'checked'});
            } else if (!conAccMandatory || !jQuery('#ContactsModule').is(':checked')) {
                jQuery('#AccountsModule').removeAttr('disabled');
            }
            if ((jQuery('#PotentialsModule').is(':checked')) && oppConMandatory) {
                jQuery('#ContactsModule').attr({'disabled': 'disabled', 'checked': 'checked'});
            } else {
                jQuery('#ContactsModule').removeAttr('disabled');
            }
        });
        jQuery('#ContactsModule').on('click', function () {
            if ((jQuery('#ContactsModule').is(':checked')) && conAccMandatory) {
                jQuery('#AccountsModule').attr({'disabled': 'disabled', 'checked': 'checked'});
            } else if (!oppAccMandatory || !jQuery('#PotentialsModule').is(':checked')) {
                jQuery('#AccountsModule').removeAttr('disabled');
            }
        });
    },

	/*
	 * function to trigger Account Hierarchy action
	 * @param: Account Hierarchy Url.
	 */
	triggerAccountHierarchy : function(accountHierarchyUrl) {
		Accounts_Detail_Js.getAccountHierarchyResponseData(accountHierarchyUrl).then(
			function(data) {
				Accounts_Detail_Js.displayAccountHierarchyResponseData(data);
			}
		);

	},

	/*
	 * function to get the AccountHierarchy response data
	 */
	getAccountHierarchyResponseData : function(url) {
		var aDeferred = jQuery.Deferred();

		//Check in the cache
		if(!(jQuery.isEmptyObject(Accounts_Detail_Js.accountHierarchyResponseCache))) {
			aDeferred.resolve(Accounts_Detail_Js.accountHierarchyResponseCache);
		} else {
			app.request.get({"url":url}).then(
				function(err,data) {
					//store it in the cache, so that we dont do multiple request
					Accounts_Detail_Js.accountHierarchyResponseCache = data;
					aDeferred.resolve(Accounts_Detail_Js.accountHierarchyResponseCache);
				}
			);
		}
		return aDeferred.promise();
	},

	/*
	 * function to display the AccountHierarchy response data
	 */
	displayAccountHierarchyResponseData : function(data) {
		var callbackFunction = function(data) {
			if(jQuery('#hierarchyScroll').height() > 300){
				app.helper.showVerticalScroll(jQuery('#hierarchyScroll'), {
					setHeight: '300px',
					autoHideScrollbar: false,
				});
			}
		}
		app.helper.showModal(data,{"cb":callbackFunction});
	}
},{
	/**
	 * To handle related record delete confirmation message
	 */
	getDeleteMessageKey : function() {
		return 'LBL_RELATED_RECORD_DELETE_CONFIRMATION';
	},

	/**
	 * Function to register event for adding related record for module
	 */
	registerEventForAddingRelatedRecord : function(){
		var thisInstance = this;
		var detailViewContainer = thisInstance.getDetailViewContainer();
		detailViewContainer.on('click','[name="addButton"]',function(e){
			var element = jQuery(e.currentTarget);
			var relatedModuleName = element.attr('module');
			var quickCreateNode = jQuery('#quickCreateModules').find('[data-name="'+ relatedModuleName +'"]');
			if(quickCreateNode.length <= 0) {
				window.location.href = element.data('url');
				return;
			}

			var relatedController = thisInstance.getRelatedController(relatedModuleName);
			var postPopupViewController = function() {
				var instance = new Contacts_Edit_Js();
				var data = new Object;
				var container = jQuery("[name='QuickCreate']");
				data.source_module = app.getModuleName();
				data.record = thisInstance.getRecordId();
				data.selectedName = container.find("[name='account_id_display']").val();
				instance.referenceSelectionEventHandler(data,container);
			}
			if(relatedModuleName == 'Contacts'){
				   relatedController.addRelatedRecord(element , postPopupViewController);
			}else{
				   relatedController.addRelatedRecord(element);
			}

		})
	},

});