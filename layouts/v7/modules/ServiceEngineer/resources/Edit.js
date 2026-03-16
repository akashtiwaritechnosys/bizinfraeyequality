Vtiger_Edit_Js("ServiceEngineer_Edit_Js", {}, {

	registerBasicEvents: function (container) {
		this._super(container);
		//this.hide();
		// this.phoneCountryCode();
		this.myFunction();
		this.registeriFileChangeEvent(container);
		this.registeraFileChangeEvent(container);
		this.registerPhoneChangeEvent(container);
		this.hideConfirmPasswordField();
	},
	hideConfirmPasswordField: function () {
		jQuery('#ServiceEngineer_editView_fieldName_confirm_password').closest('.row').hide();
		jQuery('#ServiceEngineer_editView_fieldName_user_password').closest('.row').hide();
	},
	registeriFileChangeEvent : function(container) {
		var thisInstance = this;
		container.on('change', 'input[name="filename"]', function(e){
            if(e.target.type == "text") return false;
            file = e.target.files[0];
			var element = container.find('[name="filename"]');
			//ignore all other types than file 
			if(element.attr('type') != 'file'){
				return ;
			}
			var uploadFileSizeHolder = element.closest('.fileUploadContainer').find('.uploadedFileSize');
			var fileSize = element.get(0).files[0].size;
			var maxFileSize = thisInstance.getMaxiumFileUploadingSize(container);
			if(fileSize > maxFileSize) {
				alert(app.vtranslate('JS_EXCEEDS_MAX_UPLOAD_SIZE'));
				element.val('');
				uploadFileSizeHolder.text('');
			}else{
				uploadFileSizeHolder.text(thisInstance.convertFileSizeInToDisplayFormat(fileSize));
			}

		});
	},
	registeriFileChangeEvent : function(container) {
		var thisInstance = this;
		container.on('change', 'input[name="emp_imagefile[]"]', function(e){
            if(e.target.type == "text") return false;
            file = e.target.files[0];
			var element = container.find('input[name="emp_imagefile[]"]');
			//ignore all other types than file 
			if(element.attr('type') != 'file'){
				return ;
			}
			var uploadFileSizeHolder = element.closest('.fileUploadContainer').find('.uploadedFileSize');
			var fileSize = element.get(0).files[0].size;
			var fileName = e.target.files[0].name;
			var maxFileSize = thisInstance.getMaxiumFileUploadingSize(container);
			if(fileSize > maxFileSize) {
				alert(app.vtranslate('JS_EXCEEDS_MAX_UPLOAD_SIZE'));
				element.val('');
				uploadFileSizeHolder.text('');
			}else{
				uploadFileSizeHolder.text(fileName + ' ' + thisInstance.convertFileSizeInToDisplayFormat(fileSize));
			}

		});
	},
	registeraFileChangeEvent : function(container) {
		var thisInstance = this;
		container.on('change', 'input[name="emp_adharpic[]"]', function(e){
            if(e.target.type == "text") return false;
            file = e.target.files[0];
			var element = container.find('input[name="emp_adharpic[]"]');
			//ignore all other types than file 
			if(element.attr('type') != 'file'){
				return ;
			}
			var uploadFileSizeHolder = element.closest('.fileUploadContainer').find('.uploadedFileSize');
			var fileSize = element.get(0).files[0].size;
			var fileName = e.target.files[0].name;
			var maxFileSize = thisInstance.getMaxiumFileUploadingSize(container);
			if(fileSize > maxFileSize) {
				alert(app.vtranslate('JS_EXCEEDS_MAX_UPLOAD_SIZE'));
				element.val('');
				uploadFileSizeHolder.text('');
			}else{
				uploadFileSizeHolder.text(fileName + ' ' + thisInstance.convertFileSizeInToDisplayFormat(fileSize));
			}

		});
	},
	
// 	hide: function () {
// 		$("#ServiceEngineer_editView_fieldName_rejection_reason").parent().parent().parent().parent().addClass("hide");

// 		$('select').on('change', function () {
// 			var name = this.value;
// 			if (name == "Rejected") {
// 				$("#ServiceEngineer_editView_fieldName_rejection_reason").parent().parent().parent().parent().removeClass("hide");

// 			}
// 			if (name == "Accepted") {
// 				$("#ServiceEngineer_editView_fieldName_rejection_reason").parent().parent().parent().parent().addClass("hide");

// 			}
// 			if (name == "Pending") {
// 				$("#ServiceEngineer_editView_fieldName_rejection_reason").parent().parent().parent().parent().addClass("hide");

// 			}
// 		})
// 	},
	myFunction: function () {
		$("#district_officehideOrShowId").addClass("hide");
		$("#service_centrehideOrShowId").addClass("hide");
		$("#activity_centrehideOrShowId").addClass("hide");
		$("#production_divisionhideOrShowId").addClass("hide");
		$("#regional_officehideOrShowId").addClass("hide");

		let officeVal = $('select[name="office"]').val();
		if (officeVal == 'District Office') {
			$("#district_officehideOrShowId").removeClass("hide");
		} else if (officeVal == "Service Centre") {
			$("#service_centrehideOrShowId").removeClass("hide");
		} else if (officeVal == "Activity Centre") {
			$("#activity_centrehideOrShowId").removeClass("hide");
		} else if (officeVal == "Production Division") {
			$("#production_divisionhideOrShowId").removeClass("hide");
		} else if (officeVal == "Regional Office") {
			$("#regional_officehideOrShowId").removeClass("hide");
		}

		jQuery('.office').on('change', function (event) {
			$("#district_officehideOrShowId").addClass("hide");
			$("#service_centrehideOrShowId").addClass("hide");
			$("#activity_centrehideOrShowId").addClass("hide");
			$("#production_divisionhideOrShowId").addClass("hide");
			$("#regional_officehideOrShowId").addClass("hide");
			let name = $(this).val();
			if (name == 'District Office') {
				$("#district_officehideOrShowId").removeClass("hide");
			} else if (name == "Service Centre") {
				$("#service_centrehideOrShowId").removeClass("hide");
			} else if (name == "Activity Centre") {
				$("#activity_centrehideOrShowId").removeClass("hide");
			} else if (name == "Production Division") {
				$("#production_divisionhideOrShowId").removeClass("hide");
			} else if (name == "Regional Office") {
				$("#regional_officehideOrShowId").removeClass("hide");
			}
		});
	},

	registerPhoneChangeEvent : function(container) {
		var self = this;
		
		//container.on('change', 'input[name="phone"]', function(e){
			jQuery('#ServiceEngineer_editView_fieldName_phone').on('input', function (event) {
			let dialCode = jQuery('.iti__selected-dial-code').text();
			console.log(dialCode);
			let inputValue = event.target.value;
			var value = dialCode + inputValue; 

			//app.helper.showProgress();
				console.log(value);
				self.GetServiceEngineerRecordExistingWithMobile(value).then(
					function (data) {
						let Data = data.result;
						let PhoneData = Data.data;
						console.log(PhoneData);
						if (PhoneData == 'true') {
							//console.error('Mobile number already exist', PhoneData);
							//app.helper.hideProgress();
							app.helper.showErrorNotification({
								            message:app.vtranslate('Mobile Number Exist!')
						    });
						//	var editViewForm = this.getForm();
							container.find('.saveButton').attr('disabled',true);
							return;
						}
						else{
							container.find('.saveButton').attr('disabled',false);
						}
	
		});

		});
	},
	GetServiceEngineerRecordExistingWithMobile: function (phone) {
		var aDeferred = jQuery.Deferred();
		var url = "module=ServiceEngineer&action=GetServiceEngineerRecordExistingWithMobile&phone=" + phone;
		AppConnector.request(url).then(
			function (data) {
				console.log(data['result']);
				if (data && data['result'] ) {
					aDeferred.resolve(data);
				} else {
					// Reject the promise with a detailed error message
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

	// phoneCountryCode: function () {
	// 	var input = document.querySelector("#ServiceEngineer_editView_fieldName_phone"),
	// 	errorMsg = document.querySelector("#phone_error-msg"),
	// 	validMsg = document.querySelector("#phone_valid-msg");
	// 	if(input){
	// 		$(document).ready(function () {
	// 			$('#ServiceEngineer_editView_fieldName_phone').attr('type', 'tel');
	// 		});
	// 		let isVaildMobilenumber = false;
	// 		// Error messages based on the code returned from getValidationError
	// 		var errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

	// 		// Initialise plugin
	// 		window.igiti = window.intlTelInput(input, {
	// 			autoPlaceholder: "off",
	// 			initialCountry: "",
	// 			preferredCountries: ['in'],
	// 			hiddenInput: "phone",
	// 			separateDialCode: true,
	// 			utilsScript: "layouts/v7/modules/Users/build/js/utils.js",
	// 		});
	// 		var reset = function () {
	// 			input.classList.remove("error");
	// 			errorMsg.innerHTML = "";
	// 			errorMsg.classList.add("hide");
	// 			validMsg.classList.add("hide");
	// 		};

	// 		// Validate on blur event
	// 		input.addEventListener('blur', function () {
	// 			reset();
	// 			let num = window.igiti.getNumber(intlTelInputUtils.numberFormat.E164);
	// 			if (input.value.trim()) {
	// 				if (window.igiti.isValidNumber()) {
	// 					isVaildMobilenumber = true;
	// 					$('#HelpDesk_editView_fieldName_phone').val(num);
	// 					validMsg.classList.remove("hide");
	// 				} else {
	// 					input.classList.add("error");
	// 					var errorCode = window.igiti.getValidationError();
	// 					errorMsg.innerHTML = errorMap[errorCode];
	// 					errorMsg.classList.remove("hide");
	// 					isVaildMobilenumber = false;
	// 				}
	// 			}
	// 		});
	// 	}
	// },
});

