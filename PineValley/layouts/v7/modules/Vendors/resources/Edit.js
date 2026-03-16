Vtiger_Edit_Js("Vendors_Edit_Js", {

}, {

	//This will store the editview form
	editViewForm: false,

	//Address field mapping within module
	addressFieldsMappingInModule: {
		'bill_street': 'ship_street',
		'bill_pobox': 'ship_pobox',
		'bill_city': 'ship_city',
		'bill_state': 'ship_state',
		'bill_code': 'ship_code',
		'bill_country': 'ship_country',
		'bill_district': 'ship_district'
	},

	// mapping address fields of MemberOf field in the module              
	memberOfAddressFieldsMapping: {
		'bill_street': 'bill_street',
		'bill_pobox': 'bill_pobox',
		'bill_city': 'bill_city',
		'bill_state': 'bill_state',
		'bill_district': 'bill_district',
		'bill_code': 'bill_code',
		'bill_country': 'bill_country',
		'ship_street': 'ship_street',
		'ship_pobox': 'ship_pobox',
		'ship_city': 'ship_city',
		'ship_state': 'ship_state',
		'ship_district': 'ship_district',
		'ship_code': 'ship_code',
		'ship_country': 'ship_country'
	},
	/**
	 * Function to swap array
	 * @param Array that need to be swapped
	 */
	swapObject: function (objectToSwap) {
		var swappedArray = {};
		var newKey, newValue;
		for (var key in objectToSwap) {
			newKey = objectToSwap[key];
			newValue = key;
			swappedArray[newKey] = newValue;
		}
		return swappedArray;
	},

	/**
	 * Function to copy address between fields
	 * @param strings which accepts value as either odd or even
	 */
	copyAddress: function (swapMode, container) {
		var thisInstance = this;
		var addressMapping = this.addressFieldsMappingInModule;
		if (swapMode == "false") {
			for (var key in addressMapping) {
				var fromElement = container.find('[name="' + key + '"]');
				var toElement = container.find('[name="' + addressMapping[key] + '"]');
				toElement.val(fromElement.val());
			}
		} else if (swapMode) {
			var swappedArray = thisInstance.swapObject(addressMapping);
			for (var key in swappedArray) {
				var fromElement = container.find('[name="' + key + '"]');
				var toElement = container.find('[name="' + swappedArray[key] + '"]');
				toElement.val(fromElement.val());
			}
		}
	},

	/**
	 * Function to register event for copying address between two fileds
	 */
	registerEventForCopyingAddress: function (container) {
		var thisInstance = this;
		var swapMode;
		jQuery('[name="copyAddress"]').on('click', function (e) {
			var element = jQuery(e.currentTarget);
			var target = element.data('target');
			if (target == "billing") {
				swapMode = "false";
			} else if (target == "shipping") {
				swapMode = "true";
			}
			thisInstance.copyAddress(swapMode, container);
		})
	},

	registerPincodeAutofillEvent: function () {
            let self = this;
            
            jQuery('#Vendors_editView_fieldName_postalcode').on('input', function (event) {
                let value = event.target.value;
                
                if (value.length >= 5) { // Assuming pincode is at least 5 characters long
                    app.helper.showProgress();
                    console.log("Pincode entered:", value);
                    
                    self.getPincodeDetails(value).then(
                        function (data) {
                            let pincodeData = data.result && Array.isArray(data.result.data) ? data.result.data : [];
        
                            if (!Array.isArray(pincodeData) || pincodeData.length === 0) {
                                console.error('No valid data found for pincode:', pincodeData);
                                app.helper.hideProgress();
                                return;
                            }
        
                            // Extract unique values for state, district, city
                            let citySet = new Set();
                            let districtSet = new Set();
                            let stateSet = new Set();
        
                            pincodeData.forEach(function (item) {
                                if (item['pincode_city']) citySet.add(item['pincode_city']);
                                if (item['pincode_district']) districtSet.add(item['pincode_district']);
                                if (item['pincode_state']) stateSet.add(item['pincode_state']);
                            });
        
                            // Convert sets to arrays and get the first item as default
                            let cities = Array.from(citySet);
                            let districts = Array.from(districtSet);
                            let states = Array.from(stateSet);
        
                            let firstCity = cities[0] || '';
                            let firstDistrict = districts[0] || '';
                            let firstState = states[0] || '';
        
                            // Create dropdowns for state, district, city
                            let stateDropdown = self.createDropdown('State', states, firstState);
                            let cityDropdown = self.createDropdown('City', cities, firstCity);
                            let districtDropdown = self.createDropdown('District', districts, firstDistrict);
        
                            // Replace input fields with dropdowns
                            jQuery('#Vendors_editView_fieldName_state').replaceWith(stateDropdown);
                            jQuery('#Vendors_editView_fieldName_city').replaceWith(cityDropdown);
                            jQuery('#Vendors_editView_fieldName_district').replaceWith(districtDropdown);
        
                            // Set the dropdown to the first values if they exist
                            jQuery('#State').val(firstState).trigger('change');
                            jQuery('#City').val(firstCity).trigger('change');
                            jQuery('#District').val(firstDistrict).trigger('change');
        
                            // Update hidden input values when dropdowns change
                            jQuery('#State').on('change', function () {
                                jQuery('#Vendors_editView_fieldName_state').val(this.value);
                            });
                            jQuery('#City').on('change', function () {
                                jQuery('#Vendors_editView_fieldName_city').val(this.value);
                            });
                            jQuery('#District').on('change', function () {
                                jQuery('#Vendors_editView_fieldName_district').val(this.value);
                            });
        
                            // Update hidden inputs with initial values
                            self.updateHiddenInputs(firstState, firstCity, firstDistrict);
                            app.helper.hideProgress();
                        },
                        function (error) {
                            console.error('Error fetching pincode details:', error);
                            app.helper.hideProgress();
                        }
                    );
                }
            });
        },
	
	// Helper function to create dropdowns dynamically
	createDropdown: function (name, options, selectedValue) {
		if (!options || options.length === 0) {
			return `<select class="inputElement" id="${name}" name="${name}">
						<option value="">No options available</option>
					</select>`;
		}
	
		let select = `<select class="inputElement" id="${name}" name="${name}">`;
		select += '<option value="">Select ' + name + '</option>';
	
		options.forEach(function (option) {
			let selected = option === selectedValue ? 'selected' : '';
			select += `<option value="${option}" ${selected}>${option}</option>`;
		});
	
		select += '</select>';
		return select;
	},
	
	// Helper function to update hidden inputs for state, district, and city
	updateHiddenInputs: function (state, city, district) {
		let stateInput = `<input id="Vendors_editView_fieldName_state" type="hidden" name="state" value="${state}">`;
		let cityInput = `<input id="Vendors_editView_fieldName_city" type="hidden" name="city" value="${city}">`;
		let districtInput = `<input id="Vendors_editView_fieldName_district" type="hidden" name="district" value="${district}">`;
	
		// Append the hidden inputs if they are not already present
		if (!jQuery('#Vendors_editView_fieldName_state').length) {
			jQuery('form').append(stateInput);
		}
		if (!jQuery('#Vendors_editView_fieldName_city').length) {
			jQuery('form').append(cityInput);
		}
		if (!jQuery('#Vendors_editView_fieldName_district').length) {
			jQuery('form').append(districtInput);
		}
	},
	
	
	getPincodeDetails: function (postalcode) {
		var aDeferred = jQuery.Deferred();
		var url = "module=Vtiger&action=GetPincodeInfo&pincode=" + postalcode;
		AppConnector.request(url).then(
			function (data) {
				console.log(data);
				if (data && data['result'] && typeof data['result'].data === 'object') {
					aDeferred.resolve(data);
				} else {
					aDeferred.reject('Invalid response format: ' + JSON.stringify(data));
				}
				
			},
			function (error) {
				// Log the error details to help with debugging
				console.error('Request failed:', error);
				aDeferred.reject('Request failed: ' + (error && error.message ? error.message : 'No error message'));
			}
		);
		return aDeferred.promise();
	},
       
        
	/**
	 * Function which will copy the address details - without Confirmation
	 */
	copyAddressDetails: function (data, container) {
		var thisInstance = this;
		thisInstance.getRecordDetails(data).then(
			function (data) {
				var response = data['result'];
				thisInstance.mapAddressDetails(thisInstance.memberOfAddressFieldsMapping, response['data'], container);
			},
			function (error, err) {

			});
	},

	/**
	 * Function which will map the address details of the selected record
	 */
	mapAddressDetails: function (addressDetails, result, container) {
		for (var key in addressDetails) {
			// While Quick Creat we don't have address fields, we should  add
			if (container.find('[name="' + key + '"]').length == 0) {
				container.append("<input type='hidden' name='" + key + "'>");
			}
			container.find('[name="' + key + '"]').val(result[addressDetails[key]]);
			container.find('[name="' + key + '"]').trigger('change');
			container.find('[name="' + addressDetails[key] + '"]').val(result[addressDetails[key]]);
			container.find('[name="' + addressDetails[key] + '"]').trigger('change');
		}
	},

	/**
	 * Function which will register basic events which will be used in quick create as well
	 *
	 */
	registerBasicEvents: function (container) {
		this._super(container);
		this.registerEventForCopyingAddress(container);
		this.registerReferenceSelectionEventInModule();
		this.initialBlocking();
	},
	registerReferenceSelectionEventInModule: function (container) {
		var self = this;
		jQuery('input[name="equipment_id"]', container).on(Vtiger_Edit_Js.referenceSelectionEvent, function (e, data) {
			self.autofill();
		});
	},
	initialBlocking: function () {
		$("textarea[name='address']").css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
		$("input[name='model_number']").css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
		$("input[name='warrenty_period']").css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
		$("input[name='productname']").css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
		$('[data-fieldname="product_subcategory"]').attr("readonly", 'readonly');
		$('[data-fieldname="product_category"]').attr("readonly", 'readonly');
		$('[data-fieldname="product_brand"]').attr("readonly", 'readonly');
		// $("input[name='serial_number']").css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
		$("input[name='customer_name']").css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
		$("input[name='mobile']").css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
		$("input[name='product_name']").css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
	},
	autofill: function () {
		let dataOf = {};
		dataOf['record'] = $("input[name=equipment_id]").val();
		dataOf['source_module'] = 'Equipment';
		dataOf['module'] = 'Vendors';
		dataOf['action'] = 'GetAllInfoEquip';
		app.helper.showProgress();
		app.request.get({ data: dataOf }).then(function (err, response) {
			if (err == null) {
				$("textarea[name='address']").val(response.data.address).css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
				$("input[name='model_number']").val(response.data.model_number).css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
				$("input[name='warrenty_period']").val(response.data.warrenty_period).css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
				$("input[name='productname']").val(response.data.productname).css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
				let product_subcategory = response.data.product_subcategory;
				$('.product_subcategory  option[value="' + product_subcategory + '"]').attr("selected", "selected").trigger('change');
				$('[data-fieldname="product_subcategory"]').attr("readonly", 'readonly');

				let product_category = response.data.product_category;
				$('.product_category  option[value="' + product_category + '"]').attr("selected", "selected").trigger('change');
				$('[data-fieldname="product_category"]').attr("readonly", 'readonly');

				let product_brand = response.data.product_brand;
				$('.product_brand  option[value="' + product_brand + '"]').attr("selected", "selected").trigger('change');
				$('[data-fieldname="product_brand"]').attr("readonly", 'readonly');
				// $("input[name='serial_number']").val(response.data.equipment_sl_no).css('background-color', '#eeeeee !important').attr("readonly", 'readonly');

				$("input[name='customer_name']").val(response.data.accountname).css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
				$("input[name='mobile']").val(response.data.phone).css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
				$("input[name='product_name']").val(response.data.phone).css('background-color', '#eeeeee !important').attr("readonly", 'readonly');
				app.helper.hideProgress();
			}
		});
	},
});