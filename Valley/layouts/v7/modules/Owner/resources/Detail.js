Vtiger_Detail_Js("Owner_Detail_Js", {
	//cache will store the convert to employee data(Model)
    cache: {},
    //Holds detail view instance
    detailCurrentInstance: false,
    /* function to trigger Convert to Employee action
     * @param: Convert to Employee url, currentElement.
     */
    convertToEmployee: function (convertToEmployeeUrl, buttonElement) {
        var instance = Owner_Detail_Js.detailCurrentInstance;
        //Initially clear the elements to overwrite earlier cache
        instance.convertToEmployeeContainer = false;
        instance.convertToEmployeeForm = false;
        instance.convertToEmployeeModules = false;
        if (jQuery.isEmptyObject(Owner_Detail_Js.cache)) {
            app.helper.showProgress();
            app.request.get({"url": convertToEmployeeUrl}).then(
                function (err, data) {
                    app.helper.hideProgress();
                    if (data) {
                        Owner_Detail_Js.cache = data;
                        instance.displayConvertToEmployeeModel(data, buttonElement);
                    }
                },
                function (error, err) {
                    app.helper.hideProgress();
                    app.helper.showErrorNotification({message: app.vtranslate('JS_CONVERT_TO_EMPLOYEE_ERROR')});
                }
            );
        } else {
            instance.displayConvertToEmployeeModel(Owner_Detail_Js.cache, buttonElement);
        }
    },

	approveOrReject: function (url, acpStatus) {

		if (acpStatus == 'Rejected') {
			let confMsg = "Do You Really Want To Reject this User ? ";
			app.helper.showConfirmationBox({ 'message': confMsg }).then(function (e) {
				var data = {
					'module': 'Owner',
					'view': 'RejectionReason',
					'mode': 'showRejectionReasonForm'
				};
				app.request.post({ "data": data }).then(function (err, res) {
					if (err === null) {
						var cb = function (data) {
							var form = jQuery(data).find('#AddRejectionReason');
							var params = {
								submitHandler: function (form) {
									var params = jQuery(form).serializeFormData();
									url = url + '&RejectionReason=' + params.rejectionReason;
									url = url + '&apStatus=' + acpStatus;
									app.request.post({ url: url }).then(
										function (error, data) {
											if (!error) {
												app.helper.hideModal();
												app.helper.showSuccessNotification({ message: data.message });
												location.reload();
											} else {
												app.helper.showErrorNotification({ message: error.message });
											}
										},
										function (error, err) {
										}
									);
								}
							}
							form.vtValidate(params);
						}
						app.helper.showModal(res, { "cb": cb });
					}
				})
			});
		} else {
			var data = {
				'module': 'Owner',
				'action': 'HasLinkedFnAndMob',
				'record': this.getRecordId()
			};
			app.request.post({ "data": data }).then(
				function (error, data) {
					if (!error) {
						let confMsg = "Do You Really Want To Accept this User ? </br>" +
							" * Please Make Sure User Has Correct Login PlatForms </br>" ;
						app.helper.showConfirmationBox({ 'message': confMsg }).then(function (e) {
							url = url + '&apStatus=' + acpStatus;
							app.helper.showProgress();
							app.request.post({ url: url }).then(
								function (error, data) {
									if (!error) {
										app.helper.showSuccessNotification({ message: data.message });
										location.reload();
									} else {
										app.helper.showErrorNotification({ message: error.message });
									}
									app.helper.hideProgress();
								},
								function (error, err) {
								}
							);
						});
					} else {
						app.helper.showErrorNotification({ message: error.message });
					}
				},
				function (error, err) {
				}
			);
		}
	},
	getRecordId: function () {
		return app.getRecordId();
	},
	triggerChangePassword: function (url, module) {
		var message = "Do You Really Want To Reset This User Password ?";
		app.helper.showConfirmationBox({ 'message': message }).then(function (e) {
			app.helper.showProgress();
			app.request.get({ 'url': url }).then(
				function (err, data) {
					app.helper.hideProgress();
					if (err == null) {
						app.helper.hideModal();
						var successMessage = app.vtranslate(data.message);
						app.helper.showSuccessNotification({ "message": successMessage });
					} else {
						app.helper.showErrorNotification({ "message": err });
						return false;
					}
				}
			);
		});
	},
}, {
	//Contains the convert to employee form
    convertToEmployeeForm: false,
    //contains the convert to employee container
    convertToEmployeeContainer: false,
    //contains all the checkbox elements of modules
    convertToEmployeeModules: false,
    //constructor
    init: function () {
        this._super();
        Owner_Detail_Js.detailCurrentInstance = this;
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
     * function to get Convert to Employee Form
     */
    getConvertToEmployeeForm: function () {
        if (this.convertToEmployeeForm === false) {
            this.convertToEmployeeForm = jQuery('#convertToEmployeeForm');
        }
        return this.convertToEmployeeForm;
    },
    /*
     * function to get all the checkboxes which are representing the modules selection
     */
    getConvertToEmployeeModules: function () {
        var container = this.getConvertToEmployeeContainer();
        if (this.convertToEmployeeModules === false) {
            this.convertToEmployeeModules = jQuery('.convertToEmployeeModuleSelection', container);
        }
        return this.convertToEmployeeModules;
    },
    /*
     * function to get Convert to Employee Container
     */
    getConvertToEmployeeContainer: function () {
        if (this.convertToEmployeeContainer == false) {
            this.convertToEmployeeContainer = jQuery('#employeeAccordion');
        }
        return this.convertToEmployeeContainer;
    },
    /*
     * function to display the convert to employee model
     * @param: data used to show the model, currentElement.
     */
    displayConvertToEmployeeModel: function (data, buttonElement) {
        var instance = this;
        var errorElement = jQuery(data).find('#convertToEmployeeError');
        if (errorElement.length != '0') {
            app.helper.showErrorNotification({message: errorElement.val()});
        } else {
            var callBackFunction = function (data) {
                var editViewObj = Vtiger_Edit_Js.getInstance();
                jQuery(data).find('.fieldInfo').collapse({
                    'parent': '#employeeAccordion',
                    'toggle': false
                });
                app.helper.showVerticalScroll(jQuery(data).find('#employeeAccordion'), {'setHeight': '350px'});
                editViewObj.registerBasicEvents(data);
                var checkBoxElements = instance.getConvertToEmployeeModules();
                jQuery.each(checkBoxElements, function (index, element) {
                    instance.checkingModuleSelection(element);
                });
                instance.registerForReferenceField();
                instance.registerConvertToEmployeeEvents();
                instance.registerConvertToEmployeeSubmit();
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
        // Only enable ServiceEngineer selection
        if (module === 'ServiceEngineer') {
            if (jQuery(element).is(':checked')) {
                instance.removeDisableAttr(moduleBlock);
            } else {
                instance.addDisableAttr(moduleBlock);
            }
        } else {
            // Disable any other modules if they exist
            jQuery(element).prop('checked', false);
            instance.addDisableAttr(moduleBlock);
        }
    },
    registerForReferenceField: function () {
        var container = this.getConvertToEmployeeContainer();
        var referenceField = jQuery('.reference', container);
        if (referenceField.length > 0) {
            jQuery('#ServiceEngineerModule').attr('readonly', 'readonly');
        }
    },
    /*
     * function to register Convert to Employee Events
     */
    registerConvertToEmployeeEvents: function () {
        var container = this.getConvertToEmployeeContainer();
        var instance = this;

        // Trigger Event to change the icon while showing and hiding the accordion body
        container.on('hidden', '.accordion-body', function (e) {
            var currentTarget = jQuery(e.currentTarget);
            currentTarget.closest('.convertToEmployeeModules').find('.iconArrow').removeClass('icon-chevron-up').addClass('icon-chevron-down');
        }).on('shown', '.accordion-body', function (e) {
            var currentTarget = jQuery(e.currentTarget);
            currentTarget.closest('.convertToEmployeeModules').find('.iconArrow').removeClass('icon-chevron-down').addClass('icon-chevron-up');
        });

        // Ensure only ServiceEngineer module is selectable
        container.on('click', '.convertToEmployeeModuleSelection', function (e) {
            var currentTarget = jQuery(e.currentTarget);
            var currentModuleName = currentTarget.val();
            var moduleBlock = currentTarget.closest('.accordion-group').find('#' + currentModuleName + '_FieldInfo');
            if (currentModuleName === 'ServiceEngineer') {
                if (currentTarget.is(':checked')) {
                    moduleBlock.collapse('show');
                    instance.removeDisableAttr(moduleBlock);
                } else {
                    moduleBlock.collapse('hide');
                    instance.addDisableAttr(moduleBlock);
                }
            } else {
                currentTarget.prop('checked', false);
                moduleBlock.collapse('hide');
                instance.addDisableAttr(moduleBlock);
            }
        });
    },
    /*
     * function to register Convert to Employee Submit Event
     */
    registerConvertToEmployeeSubmit: function () {
        var thisInstance = this;
        var formElement = this.getConvertToEmployeeForm();

        var params = {
            "ignore": "disabled",
            submitHandler: function (form) {
                var convertToEmployeeModuleElements = thisInstance.getConvertToEmployeeModules();
                var moduleArray = [];
                var selectedRole = jQuery('#selected_role').val();

                // Validate role selection
                if (!selectedRole) {
                    app.helper.showErrorNotification({message: app.vtranslate('JS_SELECT_ROLE_REQUIRED')});
                    return false;
                }

                // Only allow ServiceEngineer module to be submitted
                jQuery.each(convertToEmployeeModuleElements, function (index, element) {
                    if (jQuery(element).is(':checked') && jQuery(element).val() === 'ServiceEngineer') {
                        moduleArray.push(jQuery(element).val());
                    }
                });
                formElement.find('input[name="modules"]').val(JSON.stringify(moduleArray));

                // Ensure ServiceEngineer is selected
                if (moduleArray.length === 0) {
                    app.helper.showErrorNotification({message: app.vtranslate('JS_SELECT_SERVICE_ENGINEER')});
                    return false;
                }
                return true;
            }
        };
        formElement.vtValidate(params);
    }
});