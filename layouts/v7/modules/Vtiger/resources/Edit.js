Vtiger_Index_Js(
  "Vtiger_Edit_Js",
  {
    file: false,

    editInstance: false,

    recordPresaveEvent: "Pre.Record.Save",

    preReferencePopUpOpenEvent: "Vtiger.Referece.Popup.Pre",

    postReferencePopUpOpenEvent: "Vtiger.Referece.Popup.Post",

    referenceSelectionEvent: "Vtiger.Reference.Selection",

    postReferenceSelectionEvent: "Vtiger.PostReference.Selection",

    postReferenceQuickCreateSave: "Vtiger.PostReference.QuickCreateSave",

    refrenceMultiSelectionEvent: "Vtiger.MultiReference.Selection",

    postReferenceQuickCreateSaveEvent: "Vtiger.PostReferenceQuickCreate.Save",

    popupSelectionEvent: "Vtiger.Reference.Popup.Selection",

    referenceDeSelectionEvent: "Vtiger.Reference.Deselection",

    /**
     * Function to get Instance by name
     * @params moduleName:-- Name of the module to create instance
     */
    getInstanceByModuleName: function (moduleName) {
      if (typeof moduleName == "undefined") {
        moduleName = app.getModuleName();
      }
      var parentModule = app.getParentModuleName();
      if (parentModule == "Settings") {
        var moduleClassName = parentModule + "_" + moduleName + "_Edit_Js";
        if (typeof window[moduleClassName] == "undefined") {
          moduleClassName = moduleName + "_Edit_Js";
        }
        var fallbackClassName = parentModule + "_Vtiger_Edit_Js";
        if (typeof window[fallbackClassName] == "undefined") {
          fallbackClassName = "Vtiger_Edit_Js";
        }
      } else {
        moduleClassName = moduleName + "_Edit_Js";
        fallbackClassName = "Vtiger_Edit_Js";
      }
      if (typeof window[moduleClassName] != "undefined") {
        var instance = new window[moduleClassName]();
      } else {
        var instance = new window[fallbackClassName]();
      }
      return instance;
    },

    getInstance: function () {
      if (Vtiger_Edit_Js.editInstance == false) {
        var instance = Vtiger_Edit_Js.getInstanceByModuleName();
        Vtiger_Edit_Js.editInstance = instance;
        return instance;
      }
      return Vtiger_Edit_Js.editInstance;
    },
  },
  {
    editViewContainer: false,
    formValidatorInstance: false,

    getEditViewContainer: function () {
      if (this.editViewContainer === false) {
        this.editViewContainer = jQuery(".editViewPageDiv");
      }
      return this.editViewContainer;
    },
    setEditViewContainer: function (container) {
      this.editViewContainer = container;
    },

    formElement: false,

    getForm: function () {
      if (this.formElement === false) {
        this.formElement = jQuery("#EditView");
      }
      return this.formElement;
    },
    _moduleName: false,

    getModuleName: function () {
      if (this._moduleName != false) {
        return this._moduleName;
      }
      return app.module();
    },

    setModuleName: function (module) {
      this._moduleName = module;
      return this;
    },

    /**
     * Function which will give you all details of the selected record
     * @params - an Array of values like {'record' : recordId, 'source_module' : searchModule, 'selectedName' : selectedRecordName}
     */
    getRecordDetails: function (params) {
      var aDeferred = jQuery.Deferred();
      var url =
        "index.php?module=" +
        app.getModuleName() +
        "&action=GetData&record=" +
        params["record"] +
        "&source_module=" +
        params["source_module"];
      app.request.get({ url: url }).then(
        function (error, data) {
          if (error == null) {
            aDeferred.resolve(data);
          } else {
            //aDeferred.reject(data['message']);
          }
        },
        function (error) {
          aDeferred.reject();
        }
      );
      return aDeferred.promise();
    },

    /**
     * Function to Validate and Save Event
     * @returns {undefined}
     */
    registerValidation: function () {
      var editViewForm = this.getForm();
      this.formValidatorInstance = editViewForm.vtValidate({
        submitHandler: function () {
          var e = jQuery.Event(Vtiger_Edit_Js.recordPresaveEvent);
          app.event.trigger(e);
          if (e.isDefaultPrevented()) {
            return false;
          }
          window.onbeforeunload = null;
          editViewForm.find(".saveButton").attr("disabled", true);
          return true;
        },
      });
    },

    /**
     * Function which will register event to prevent form submission on pressing on enter
     * @params - container <jQuery> - element in which auto complete fields needs to be searched
     */
    registerPreventingEnterSubmitEvent: function (container) {
      container.on("keypress", function (e) {
        //Stop the submit when enter is pressed in the form
        var currentElement = jQuery(e.target);
        if (e.which == 13 && !currentElement.is("textarea")) {
          e.preventDefault();
        }
      });
    },

    /**
     * Function to register event for setting up picklistdependency
     * for a module if exist on change of picklist value
     */
    registerEventForPicklistDependencySetup: function (container) {
      var picklistDependcyElemnt = jQuery(
        '[name="picklistDependency"]',
        container
      );
      if (picklistDependcyElemnt.length <= 0) {
        return;
      }
      var picklistDependencyMapping = JSON.parse(picklistDependcyElemnt.val());

      var sourcePicklists = Object.keys(picklistDependencyMapping);
      if (sourcePicklists.length <= 0) {
        return;
      }

      var sourcePickListNames = "";
      for (var i = 0; i < sourcePicklists.length; i++) {
        if (i != sourcePicklists.length - 1)
          sourcePickListNames += '[name="' + sourcePicklists[i] + '"],';
        else sourcePickListNames += '[name="' + sourcePicklists[i] + '"]';
      }
      var sourcePickListElements = container.find(sourcePickListNames);

      sourcePickListElements.on("change", function (e) {
        var currentElement = jQuery(e.currentTarget);
        var sourcePicklistname = currentElement.attr("name");
        var configuredDependencyObject =
          picklistDependencyMapping[sourcePicklistname];
        var selectedValue = currentElement.val();
        var targetObjectForSelectedSourceValue =
          configuredDependencyObject[selectedValue];
        var picklistmap = configuredDependencyObject["__DEFAULT__"];

        if (typeof targetObjectForSelectedSourceValue == "undefined") {
          targetObjectForSelectedSourceValue = picklistmap;
        }

        jQuery.each(
          picklistmap,
          function (targetPickListName, targetPickListValues) {
            var targetPickListMap =
              targetObjectForSelectedSourceValue[targetPickListName];
            if (typeof targetPickListMap == "undefined") {
              targetPickListMap = targetPickListValues;
            }
            var targetPickList = jQuery(
              '[name="' + targetPickListName + '"]',
              container
            );
            if (targetPickList.length <= 0) {
              return;
            }

            var listOfAvailableOptions =
              targetPickList.data("availableOptions");
            if (typeof listOfAvailableOptions == "undefined") {
              listOfAvailableOptions = jQuery("option", targetPickList);
              targetPickList.data("available-options", listOfAvailableOptions);
            }

            var targetOptions = new jQuery();
            var optionSelector = [];
            optionSelector.push("");
            for (var i = 0; i < targetPickListMap.length; i++) {
              optionSelector.push(targetPickListMap[i]);
            }
            jQuery.each(listOfAvailableOptions, function (i, e) {
              var picklistValue = jQuery(e).val();
              if (jQuery.inArray(picklistValue, optionSelector) != -1) {
                targetOptions = targetOptions.add(jQuery(e));
              }
            });
            var targetPickListSelectedValue = "";
            var targetPickListSelectedValue = targetOptions
              .filter("[selected]")
              .val();
            if (targetPickListMap.length == 1) {
              var targetPickListSelectedValue = targetPickListMap[0]; // to automatically select picklist if only one picklistmap is present.
            }
            if (
              (targetPickListName == "group_id" ||
                targetPickListName == "assigned_user_id") &&
              jQuery("[name=" + sourcePicklistname + "]").val() == ""
            ) {
              return false;
            }
            targetPickList
              .html(targetOptions)
              .val(targetPickListSelectedValue)
              .trigger("change");
          }
        );
      });

      //To Trigger the change on load
      sourcePickListElements.trigger("change");
    },

    registerImageChangeEvent: function () {
      var formElement = this.getForm();
      formElement.find('input[name="imagename[]"]').on("change", function () {
        var deleteImageElement = jQuery(this)
          .closest("td.fieldValue")
          .find(".imageDelete");
        if (deleteImageElement.length) deleteImageElement.trigger("click");
      });
    },

    /**
     * Function to register event for image delete
     */
    registerEventForImageDelete: function () {
      var formElement = this.getForm();
      formElement.find(".imageDelete").on("click", function (e) {
        var element = jQuery(e.currentTarget);
        var imageId = element.closest("div").find("img").data().imageId;
        var parentTd = element.closest("td");
        var imageUploadElement = parentTd.find('[name="imagename[]"]');
        element.closest("div").remove();

        if (formElement.find("[name=imageid]").length !== 0) {
          var imageIdValue = JSON.parse(
            formElement.find("[name=imageid]").val()
          );
          imageIdValue.push(imageId);
          formElement.find("[name=imageid]").val(JSON.stringify(imageIdValue));
        } else {
          var imageIdJson = [];
          imageIdJson.push(imageId);
          formElement.append(
            '<input type="hidden" name="imgDeleted" value="true" />'
          );
          formElement.append(
            '<input type="hidden" name="imageid" value="' +
              JSON.stringify(imageIdJson) +
              '" />'
          );
        }

        if (
          formElement.find(".imageDelete").length === 0 &&
          imageUploadElement.attr("data-rule-required") == "true"
        ) {
          imageUploadElement.removeClass("ignore-validation");
        }
      });
    },

    registerFileElementChangeEvent: function (container) {
      var thisInstance = this;
      container.on(
        "change",
        'input[name="imagename[]"],input[name="sentdocument"]',
        function (e) {
          if (e.target.type == "text") return false;
          var moduleName = jQuery('[name="module"]').val();
          if (moduleName == "Products") return false;
          Vtiger_Edit_Js.file = e.target.files[0];
          var element = container.find(
            '[name="imagename[]"],input[name="sentdocument"]'
          );
          //ignore all other types than file
          if (element.attr("type") != "file") {
            return;
          }
          var uploadFileSizeHolder = element
            .closest(".fileUploadContainer")
            .find(".uploadedFileSize");
          var fileSize = e.target.files[0].size;
          var fileName = e.target.files[0].name;
          var maxFileSize = thisInstance.getMaxiumFileUploadingSize(container);
          if (fileSize > maxFileSize) {
            alert(app.vtranslate("JS_EXCEEDS_MAX_UPLOAD_SIZE"));
            element.val("");
            uploadFileSizeHolder.text("");
          } else {
            if (container.length > 1) {
              jQuery("div.fieldsContainer")
                .find("form#I_form")
                .find('input[name="filename"]')
                .css("width", "80px");
              jQuery("div.fieldsContainer")
                .find("form#W_form")
                .find('input[name="filename"]')
                .css("width", "80px");
            } else {
              container.find('input[name="filename"]').css("width", "80px");
            }
            uploadFileSizeHolder.text(
              fileName +
                " " +
                thisInstance.convertFileSizeInToDisplayFormat(fileSize)
            );
          }

          jQuery(e.currentTarget).addClass("ignore-validation");
        }
      );
    },

    registerPincodeAutofillEvent: function () {
      let self = this;

      jQuery("#Accounts_editView_fieldName_cf_3012").on(
        "input",
        function (event) {
          let value = event.target.value;
          if (value.length >= 5) {
            // Assuming pincode is at least 5 characters long
            app.helper.showProgress();
            console.log(value);
            self.getPincodeDetails(value).then(
              function (data) {
                let pincodeData =
                  data.result && Array.isArray(data.result.data)
                    ? data.result.data
                    : [];

                if (!Array.isArray(pincodeData)) {
                  console.error(
                    "pincodeData is not an array or is undefined:",
                    pincodeData
                  );
                  app.helper.hideProgress();
                  return;
                }

                // Initialize variables to hold the first found values
                let firstCity = "";
                let firstDistrict = "";
                let firstState = "";

                // Extract unique values for state, district, city, and country
                let citySet = new Set();
                let districtSet = new Set();
                let stateSet = new Set();

                pincodeData.forEach(function (item) {
                  // Add to sets to avoid duplicates
                  if (item["cf_3012_cf_3014"])
                    citySet.add(item["cf_3012_cf_3014"]);
                  if (item["cf_3012_cf_3016"])
                    districtSet.add(item["cf_3012_cf_3016"]);
                  if (item["cf_3012_cf_3018"])
                    stateSet.add(item["cf_3012_cf_3018"]);
                  // Assuming you have pincode_country in your data
                });

                // Convert sets to arrays
                let cities = Array.from(citySet);
                let districts = Array.from(districtSet);
                let states = Array.from(stateSet);

                // Set the first found value if available
                if (cities.length > 0) firstCity = cities[0];
                if (districts.length > 0) firstDistrict = districts[0];
                if (states.length > 0) firstState = states[0];

                // Set input values
                jQuery("#Accounts_editView_fieldName_cf_3014").val(firstCity);
                jQuery("#Accounts_editView_fieldName_cf_3016").val(
                  firstDistrict
                );
                jQuery("#Accounts_editView_fieldName_cf_3018").val(firstState);

                // Optionally, you might want to set other fields or trigger change events
                // jQuery('#Accounts_editView_fieldName_bill_city').trigger('change');
                // jQuery('#Accounts_editView_fieldName_bill_district').trigger('change');
                // jQuery('#Accounts_editView_fieldName_bill_state').trigger('change');
                // jQuery('#Accounts_editView_fieldName_bill_country').trigger('change');

                app.helper.hideProgress();
              },
              function (error, err) {
                app.helper.hideProgress();
                console.error("Error fetching pincode details:", error);
              }
            );
          }
        }
      );
      jQuery("#SocietyRegistrationForm_editView_fieldName_pincode").on(
        "input",
        function (event) {
          let value = event.target.value;
          if (value.length >= 6) {
            // Assuming pincode is at least 5 characters long
            app.helper.showProgress();
            console.log(value);
            self.getPincodeDetails(value).then(
              function (data) {
                let pincodeData =
                  data.result && Array.isArray(data.result.data)
                    ? data.result.data
                    : [];

                if (!Array.isArray(pincodeData)) {
                  console.error(
                    "pincodeData is not an array or is undefined:",
                    pincodeData
                  );
                  app.helper.hideProgress();
                  return;
                }

                // Initialize variables to hold the first found values
                let firstCity = "";
                let firstDistrict = "";
                let firstState = "";

                // Extract unique values for state, district, city
                let citySet = new Set();
                let districtSet = new Set();
                let stateSet = new Set();

                pincodeData.forEach(function (item) {
                  // Add to sets to avoid duplicates
                  if (item["pincode_city"]) citySet.add(item["pincode_city"]);
                  if (item["pincode_district"])
                    districtSet.add(item["pincode_district"]);
                  if (item["pincode_state"])
                    stateSet.add(item["pincode_state"]);
                });

                // Convert sets to arrays
                let cities = Array.from(citySet);
                let districts = Array.from(districtSet);
                let states = Array.from(stateSet);

                // Set the first found value if available
                if (cities.length > 0) firstCity = cities[0];
                if (districts.length > 0) firstDistrict = districts[0];
                if (states.length > 0) firstState = states[0];

                // Dynamically create dropdowns for state, district, city
                let stateDropdown = self.createDropdown(
                  "State",
                  states,
                  firstState
                );
                let cityDropdown = self.createDropdown(
                  "City",
                  cities,
                  firstCity
                );
                let districtDropdown = self.createDropdown(
                  "District",
                  districts,
                  firstDistrict
                );

                // Replace the input fields with dropdowns
                jQuery(
                  "#SocietyRegistrationForm_editView_fieldName_state"
                ).replaceWith(stateDropdown);
                jQuery(
                  "#SocietyRegistrationForm_editView_fieldName_city"
                ).replaceWith(cityDropdown);
                jQuery(
                  "#SocietyRegistrationForm_editView_fieldName_district"
                ).replaceWith(districtDropdown);

                // Ensure the dropdown options are visible
                jQuery("#State").val(firstState).trigger("change");
                jQuery("#City").val(firstCity).trigger("change");
                jQuery("#District").val(firstDistrict).trigger("change");

                // Handle dropdown value selection and update hidden input values
                jQuery("#State").on("change", function () {
                  jQuery(
                    "#SocietyRegistrationForm_editView_fieldName_state"
                  ).val(this.value);
                });
                jQuery("#City").on("change", function () {
                  jQuery(
                    "#SocietyRegistrationForm_editView_fieldName_city"
                  ).val(this.value);
                });
                jQuery("#District").on("change", function () {
                  jQuery(
                    "#SocietyRegistrationForm_editView_fieldName_district"
                  ).val(this.value);
                });

                // Ensure the hidden input fields are present and updated
                self.updateHiddenInputs(firstState, firstCity, firstDistrict);

                app.helper.hideProgress();
              },
              function (error) {
                app.helper.hideProgress();
                console.error("Error fetching pincode details:", error);
              }
            );
          }
        }
      );
    },

    // Helper function to create dropdowns dynamically
    createDropdown: function (name, options, selectedValue) {
      if (!options || options.length === 0) {
        return `<select class="inputElement" id="${name}" name="${name}">
                        <option value="">No options available</option>
                    </select>`;
      }

      let select = `<select class="inputElement" id="${name}" name="${name}">`;
      select += '<option value="">Select ' + name + "</option>";

      options.forEach(function (option) {
        let selected = option === selectedValue ? "selected" : "";
        select += `<option value="${option}" ${selected}>${option}</option>`;
      });

      select += "</select>";
      return select;
    },

    // Helper function to update hidden inputs for state, district, and city
    updateHiddenInputs: function (state, city, district) {
      let stateInput = `<input id="SocietyRegistrationForm_editView_fieldName_state" type="hidden" name="state" value="${state}">`;
      let cityInput = `<input id="SocietyRegistrationForm_editView_fieldName_city" type="hidden" name="city" value="${city}">`;
      let districtInput = `<input id="SocietyRegistrationForm_editView_fieldName_district" type="hidden" name="district" value="${district}">`;

      // Append the hidden inputs if they are not already present
      if (!jQuery("#SocietyRegistrationForm_editView_fieldName_state").length) {
        jQuery("form").append(stateInput);
      }
      if (!jQuery("#SocietyRegistrationForm_editView_fieldName_city").length) {
        jQuery("form").append(cityInput);
      }
      if (
        !jQuery("#SocietyRegistrationForm_editView_fieldName_district").length
      ) {
        jQuery("form").append(districtInput);
      }
    },

    getPincodeDetails: function (pincode) {
      var aDeferred = jQuery.Deferred();
      var url = "module=Vtiger&action=GetPincodeInfo&pincode=" + pincode;
      AppConnector.request(url).then(
        function (data) {
          console.log(data);
          if (
            data &&
            data["result"] &&
            typeof data["result"].data === "object"
          ) {
            aDeferred.resolve(data);
          } else {
            aDeferred.reject(
              "Invalid response format: " + JSON.stringify(data)
            );
          }
        },
        function (error) {
          // Log the error details to help with debugging
          console.error("Request failed:", error);
          aDeferred.reject(
            "Request failed: " +
              (error && error.message ? error.message : "No error message")
          );
        }
      );
      return aDeferred.promise();
    },

    /**
     * Function to register Basic Events
     * @returns {undefined}
     */
    registerBasicEvents: function (form) {
      app.event.on("post.editView.load", function (event, container) {});
      this.registerEventForPicklistDependencySetup(form);
      this.registerFileElementChangeEvent(form);
      this.registerAutoCompleteFields(form);
      this.registerClearReferenceSelectionEvent(form);
      this.registerReferenceCreate(form);
      this.referenceModulePopupRegisterEvent(form);
      this.registerPostReferenceEvent(this.getEditViewContainer());
      this.registerPincodeAutofillEvent();
    },
    proceedRegisterEvents: function () {
      if (jQuery(".recordEditView").length > 0) {
        return true;
      } else {
        return false;
      }
    },

    registerPageLeaveEvents: function () {
      app.helper.registerLeavePageWithoutSubmit(this.getForm());
      app.helper.registerModalDismissWithoutSubmit(this.getForm());
    },

    registerEvents: function (callParent) {
      //donot call parent if registering Events from overlay.
      if (callParent != false) {
        this._super();
      }
      var editViewContainer = this.getEditViewContainer();
      this.registerPreventingEnterSubmitEvent(editViewContainer);
      this.registerBasicEvents(this.getForm());
      this.registerEventForImageDelete();
      this.registerImageChangeEvent();
      this.registerValidation();
      app.event.trigger("post.editView.load", editViewContainer);
      this.registerPageLeaveEvents();
    },
  }
);
