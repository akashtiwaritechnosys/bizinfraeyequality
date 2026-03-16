Vtiger_Edit_Js("InfraEmployee_Edit_Js", {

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
		'bill_country': 'ship_country'
	},

	// mapping address fields of MemberOf field in the module              
	memberOfAddressFieldsMapping: {
		'bill_street': 'bill_street',
		'bill_pobox': 'bill_pobox',
		'bill_city': 'bill_city',
		'bill_state': 'bill_state',
		'bill_code': 'bill_code',
		'bill_country': 'bill_country',
		'ship_street': 'ship_street',
		'ship_pobox': 'ship_pobox',
		'ship_city': 'ship_city',
		'ship_state': 'ship_state',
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

	//Jagriti Singh
	registerPincodeAutofillEvent: function () {
		let self = this;
		
		jQuery('#InfraEmployee_editView_fieldName_infraemp_pincode').on('input', function (event) {
			let value = event.target.value;
	
			if (value.length >= 5) { // Trigger only when pincode length is valid
				app.helper.showProgress();
				console.log("Pincode entered:", value);
	
				self.getPincodeDetails(value).then(
					function (data) {
						let cities = data.cities;
						let districts = data.districts;
						let states = data.states;
	
						let firstCity = cities[0] || '';
						let firstDistrict = districts[0] || '';
						let firstState = states[0] || '';
	
						let stateDropdown = self.createDropdown('State', states, firstState);
						let cityDropdown = self.createDropdown('City', cities, firstCity);
						let districtDropdown = self.createDropdown('District', districts, firstDistrict);
	
						jQuery('#InfraEmployee_editView_fieldName_infraemp_state').replaceWith(stateDropdown);
						jQuery('#InfraEmployee_editView_fieldName_infraemp_city').replaceWith(cityDropdown);
						jQuery('#InfraEmployee_editView_fieldName_infraemp_district').replaceWith(districtDropdown);
	
						jQuery('#State').val(firstState).trigger('change');
						jQuery('#City').val(firstCity).trigger('change');
						jQuery('#District').val(firstDistrict).trigger('change');
	
						self.updateHiddenInputs(firstState, firstCity, firstDistrict);
						
						// Combine and update the full address field
						self.updateFullAddress(firstCity, firstDistrict, firstState, value);
						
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
	updateHiddenInputs: function (infraemp_state, infraemp_city, infraemp_district) {
		let stateInput = `<input id="InfraEmployee_editView_fieldName_infraemp_state" type="hidden" name="infraemp_state" value="${infraemp_state}">`;
		let cityInput = `<input id="InfraEmployee_editView_fieldName_infraemp_city" type="hidden" name="infraemp_city" value="${infraemp_city}">`;
		let districtInput = `<input id="InfraEmployee_editView_fieldName_infraemp_district" type="hidden" name="infraemp_district" value="${infraemp_district}">`;
	
		// Append the hidden inputs if they are not already present
		if (!jQuery('#InfraEmployee_editView_fieldName_infraemp_state').length) {
			jQuery('form').append(stateInput);
		}
		if (!jQuery('#InfraEmployee_editView_fieldName_infraemp_city').length) {
			jQuery('form').append(cityInput);
		}
		if (!jQuery('#InfraEmployee_editView_fieldName_infraemp_district').length) {
			jQuery('form').append(districtInput);
		}
	},
	
	// Helper function to update the full address field with combined address components
	updateFullAddress: function (city, district, state, pincode) {
		let fullAddress = '';
		
		// Gather other address components if available
		let street = jQuery('[name="bill_street"]').val() || '';
		
		// Build full address with available components
		if (street) fullAddress += street + ', ';
		if (city) fullAddress += city + ', ';
		if (district) fullAddress += district + ', ';
		if (state) fullAddress += state + ' - ';
		if (pincode) fullAddress += pincode;
		
		// Update the full address field
		jQuery('#InfraEmployee_editView_fieldName_infraemp_address').val(fullAddress);
		jQuery('#InfraEmployee_editView_fieldName_infraemp_address').trigger('change');
	},
	
	//jagriti Singh  
	getPincodeDetails: function (infraemp_pincode) {
		var aDeferred = jQuery.Deferred();
		
		// Replace with your third-party API endpoint
		var url = "https://api.postalpincode.in/pincode/" + infraemp_pincode; // India Post API Example
	
		jQuery.ajax({
			url: url,
			type: "GET",
			dataType: "json",
			success: function (data) {
				console.log("API Response:", data);
	
				if (data && Array.isArray(data) && data.length > 0 && data[0].Status === "Success") {
					let pincodeData = data[0].PostOffice;
	
					if (!Array.isArray(pincodeData) || pincodeData.length === 0) {
						console.error('No valid data found for pincode:', infraemp_pincode);
						aDeferred.reject('No data found');
						return;
					}
	
					// Extract unique values for state, district, city
					let citySet = new Set();
					let districtSet = new Set();
					let stateSet = new Set();
	
					pincodeData.forEach(function (item) {
						if (item['Name']) citySet.add(item['Name']);
						if (item['District']) districtSet.add(item['District']);
						if (item['State']) stateSet.add(item['State']);
					});
	
					let cities = Array.from(citySet);
					let districts = Array.from(districtSet);
					let states = Array.from(stateSet);
	
					aDeferred.resolve({
						cities: cities,
						districts: districts,
						states: states
					});
	
				} else {
					console.error('Invalid response format:', data);
					aDeferred.reject('Invalid response format');
				}
			},
			error: function (xhr, status, error) {
				console.error('Error fetching pincode details:', error);
				aDeferred.reject('Request failed: ' + error);
			}
		});
	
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
				
				// Update the full address field after mapping individual address fields
				let city = container.find('[name="bill_city"]').val() || '';
				let state = container.find('[name="bill_state"]').val() || '';
				let code = container.find('[name="bill_code"]').val() || '';
				let street = container.find('[name="bill_street"]').val() || '';
				
				thisInstance.updateFullAddress(city, '', state, code);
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
		this.registerPincodeAutofillEvent();
		this.initialBlocking();
		
		// Add event listeners for address fields to update the full address
		this.registerAddressFieldChangeEvent(container);
	},
	
	/**
	 * Register change events on address fields to update the full address field
	 */
	registerAddressFieldChangeEvent: function (container) {
		var thisInstance = this;
		
		// List of address fields to monitor
		var addressFields = ['bill_street', 'bill_city', 'bill_state', 'bill_code'];
		
		// Add change event listener to each field
		addressFields.forEach(function(fieldName) {
			container.find('[name="' + fieldName + '"]').on('change', function() {
				let city = container.find('[name="bill_city"]').val() || '';
				let state = container.find('[name="bill_state"]').val() || '';
				let code = container.find('[name="bill_code"]').val() || '';
				let street = container.find('[name="bill_street"]').val() || '';
				
				thisInstance.updateFullAddress(city, '', state, code);
			});
		});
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
		dataOf['module'] = 'InfraEmployee';
		dataOf['action'] = 'GetAllInfoEquip';
		app.helper.showProgress();
		var self = this;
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
				
				// Also autofill the combined address field
				let fullAddress = response.data.address || '';
				if(response.data.city) fullAddress += (fullAddress ? ', ' : '') + response.data.city;
				if(response.data.state) fullAddress += (fullAddress ? ', ' : '') + response.data.state;
				if(response.data.postalcode) fullAddress += (fullAddress ? ' - ' : '') + response.data.postalcode;
				
				$("#InfraEmployee_editView_fieldName_infraemp_address").val(fullAddress);
				app.helper.hideProgress();
			}
		});
	},
});