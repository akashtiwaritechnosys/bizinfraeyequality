Vtiger_Edit_Js("PaymentDetail_Edit_Js", {}, {
	
	registerBasicEvents: function (container) {
		this._super(container);
		this.myFunction();
		this.registeriFileChangeEvent(container); 
		this.registeraFileChangeEvent(container); 
		this.registerCancelEvent(container);
		this.registerInputValidation(container);
		this.registerPayeeNameValidation(container);
		this.registerReferenceSelectionEvent(container);
		app.event.trigger("post.ReferenceSelectionPopup.Register", container);
	},

	// Fix Bug #1: Cancel button with confirmation popup
	registerCancelEvent: function(container) {
		var thisInstance = this;
		jQuery(document).on('click', '.cancelLink', function(e) {
			e.preventDefault();
			e.stopPropagation();
			
			// Simple confirmation dialog for vtiger 7.4
			var confirmMessage = "Discard changes - Do you want to continue without saving?";
			if(confirm(confirmMessage)) {
				// User clicked OK - proceed with cancel
				if(jQuery('input[name="duplicate_records"]').length > 0) {
					window.history.go(-2);
				} else {
					window.history.back();
				}
			}
			// If user clicks Cancel, do nothing (stay on form)
		});
	},
	registerReferenceSelectionEvent : function(container) {
	 var thisInstance = this;

	// Add this for the BLOCK field
	jQuery('input[name="related_block_display"]', container).on(Vtiger_Edit_Js.referenceSelectionEvent, function(e, data){
		// Set the hidden field (ID) and display field (label)
		jQuery('input[name="related_block"]').val(data.id); // set hidden ID
		jQuery('input[name="related_block_display"]').val(data.name); // set display label
	});
     },


	// Fix Bug #5: Payee Name - Alpha characters only (based on your DB field: payee_name)
	registerPayeeNameValidation: function(container) {
		var thisInstance = this;
		
		// Target the actual payee_name field from your database
		var payeeNameField = container.find('input[name="payee_name"]');
		
		if(payeeNameField.length > 0) {
			payeeNameField.on('keypress', function(e) {
				var char = String.fromCharCode(e.which);
				// Allow only letters and spaces
				if(!/[a-zA-Z\s]/.test(char) && e.which !== 8 && e.which !== 0 && e.which !== 32) {
					e.preventDefault();
					thisInstance.showErrorMessage(jQuery(this), 'Only alphabetic characters are allowed');
					return false;
				}
			});

			payeeNameField.on('input paste', function(e) {
				var element = jQuery(this);
				setTimeout(function() {
					var value = element.val();
					var cleanValue = value.replace(/[^a-zA-Z\s]/g, '');
					if(value !== cleanValue) {
						element.val(cleanValue);
						thisInstance.showErrorMessage(element, 'Only alphabetic characters are allowed');
					}
				}, 10);
			});
		}
	},

	// Fix Bug #4: Input validation for special characters 
	registerInputValidation: function(container) {
		var thisInstance = this;
		
		// Numeric fields validation - based on your DB fields
		// payment_amount (decimal), payee_societyno, transactionid
		container.find('input[name="payment_amount"], input[name="payee_societyno"], input[name="transactionid"]').each(function() {
			var element = jQuery(this);
			var fieldName = element.attr('name');
			
			element.on('keypress', function(e) {
				var char = String.fromCharCode(e.which);
				
				// For payment_amount, allow decimal point
				if(fieldName === 'payment_amount') {
					if(!/[\d\.]/.test(char) && e.which !== 8 && e.which !== 0) {
						e.preventDefault();
						thisInstance.showErrorMessage(jQuery(this), 'Only numeric characters and decimal point are allowed');
						return false;
					}
				} else {
					// For societyno and transactionid, only numbers and letters
					if(!/[\d]/.test(char) && e.which !== 8 && e.which !== 0) {
						e.preventDefault();
						thisInstance.showErrorMessage(jQuery(this), 'Only numeric characters are allowed');
						return false;
					}
				}
			});

			element.on('input paste', function(e) {
				var elem = jQuery(this);
				setTimeout(function() {
					var value = elem.val();
					var cleanValue;
					
					if(fieldName === 'payment_amount') {
						// Allow decimal numbers
						cleanValue = value.replace(/[^\d\.]/g, '');
						// Ensure only one decimal point
						var parts = cleanValue.split('.');
						if(parts.length > 2) {
							cleanValue = parts[0] + '.' + parts.slice(1).join('');
						}
					} else {
						// Only numbers for societyno and transactionid
						cleanValue = value.replace(/[^\d]/g, '');
					}
					
					if(value !== cleanValue) {
						elem.val(cleanValue);
						thisInstance.showErrorMessage(elem, 'Invalid characters removed');
					}
				}, 10);
			});
		});


	// Fix Bug #2: Error message positioning to avoid overlap
	showErrorMessage: function(element, message) {
		// Remove existing error messages for this field
		element.parent().find('.validation-error-message').remove();
		element.removeClass('input-error');
		
		// Add error styling
		element.addClass('input-error');
		
		// Create error message div with better positioning
		var errorDiv = jQuery('<div class="validation-error-message" style="color: #d9534f; font-size: 11px; margin-top: 2px; position: absolute; z-index: 1000; background: white; padding: 4px 6px; border: 1px solid #d9534f; border-radius: 3px; font-weight: normal;">' + message + '</div>');
		
		// Position relative to the input field
		element.parent().css('position', 'relative');
		element.after(errorDiv);
		
		// Auto remove after 3 seconds
		setTimeout(function() {
			errorDiv.fadeOut(300, function() {
				errorDiv.remove();
			});
			element.removeClass('input-error');
		}, 3000);
	},

	
	registeriFileChangeEvent: function(container) {
		var thisInstance = this;
		container.on('change', 'input[name="filename"]', function(e){
			if(e.target.type !== "file") return false;
			
			var file = e.target.files[0];
			var element = container.find('[name="filename"]');
			
			if(element.attr('type') !== 'file') {
				return;
			}
			
			var uploadFileSizeHolder = element.closest('.fileUploadContainer').find('.uploadedFileSize');
			if(uploadFileSizeHolder.length === 0) {
				// Create size holder if it doesn't exist
				uploadFileSizeHolder = jQuery('<div class="uploadedFileSize" style="margin-top: 5px; color: #5cb85c; font-weight: bold;"></div>');
				element.parent().append(uploadFileSizeHolder);
			}
			
			if(file) {
				var fileSize = file.size;
				var maxFileSize = thisInstance.getMaxiumFileUploadingSize(container);
				
				if(fileSize > maxFileSize) {
					alert(app.vtranslate('JS_EXCEEDS_MAX_UPLOAD_SIZE'));
					element.val('');
					uploadFileSizeHolder.html('');
				} else {
					// Show file details with success indicator
					var fileSizeFormatted = thisInstance.convertFileSizeInToDisplayFormat(fileSize);
					uploadFileSizeHolder.html('<i class="fa fa-check-circle" style="color: #5cb85c; margin-right: 5px;"></i><strong>File Selected:</strong> ' + file.name + ' (' + fileSizeFormatted + ')');
					
					// Show upload ready status
					setTimeout(function() {
						uploadFileSizeHolder.append('<br><span style="color: #337ab7;"><i class="fa fa-info-circle"></i> File is ready to upload when you save the record</span>');
					}, 500);
				}
			} else {
				uploadFileSizeHolder.html('');
			}
		});
	},

	registeraFileChangeEvent: function(container) {
		var thisInstance = this;
		container.on('change', 'input[name="pay_uploadpic[]"], input[name="pay_uploadpic"]', function(e){
			if(e.target.type !== "file") return false;
			
			var file = e.target.files[0];
			var element = jQuery(this);
			
			if(element.attr('type') !== 'file') {
				return;
			}
			
			var uploadFileSizeHolder = element.closest('.fileUploadContainer').find('.uploadedFileSize');
			if(uploadFileSizeHolder.length === 0) {
				// Create size holder if it doesn't exist
				uploadFileSizeHolder = jQuery('<div class="uploadedFileSize" style="margin-top: 5px; color: #5cb85c; font-weight: bold;"></div>');
				element.parent().append(uploadFileSizeHolder);
			}
			
			if(file) {
				var fileSize = file.size;
				var fileName = file.name;
				var maxFileSize = thisInstance.getMaxiumFileUploadingSize(container);
				
				if(fileSize > maxFileSize) {
					alert(app.vtranslate('JS_EXCEEDS_MAX_UPLOAD_SIZE'));
					element.val('');
					uploadFileSizeHolder.html('');
				} else {
					// Show file details with success indicator
					var fileSizeFormatted = thisInstance.convertFileSizeInToDisplayFormat(fileSize);
					uploadFileSizeHolder.html('<i class="fa fa-check-circle" style="color: #5cb85c; margin-right: 5px;"></i><strong>Payment Document Selected:</strong> ' + fileName + ' (' + fileSizeFormatted + ')');
					
					// Add image preview for image files
					if(file.type.startsWith('image/')) {
						var reader = new FileReader();
						reader.onload = function(e) {
							uploadFileSizeHolder.append('<br><div style="margin-top: 5px;"><img src="' + e.target.result + '" style="max-width: 150px; max-height: 150px; border: 1px solid #ddd; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);"></div>');
						};
						reader.readAsDataURL(file);
					}
					
					// Show upload ready status
					setTimeout(function() {
						uploadFileSizeHolder.append('<br><span style="color: #337ab7;"><i class="fa fa-info-circle"></i> Payment document is ready to upload when you save the record</span>');
					}, 500);
				}
			} else {
				uploadFileSizeHolder.html('');
			}
		});
	},
	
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
	}
});

// Add CSS for better styling - this should be added to your CSS file or in the template
jQuery(document).ready(function() {
	if(!jQuery('#payment-validation-styles').length) {
		jQuery('head').append(`
			<style id="payment-validation-styles">
				.input-error {
					border-color: #d9534f !important;
					box-shadow: inset 0 1px 1px rgba(0,0,0,.075), 0 0 0 3px rgba(217,83,79,.1) !important;
				}
				.validation-error-message {
					display: block;
					width: auto;
					max-width: 300px;
					margin-top: 2px;
					font-size: 11px;
					color: #d9534f;
					position: absolute;
					z-index: 1000;
					background: white;
					padding: 2px 5px;
					border: 1px solid #d9534f;
					border-radius: 3px;
					font-weight: normal;
					box-shadow: 0 2px 4px rgba(0,0,0,0.1);
				}
				.uploadedFileSize {
					margin-top: 5px;
					font-size: 12px;
					color: #5cb85c;
					padding: 5px;
					background: #f8f9fa;
					border-radius: 4px;
					border-left: 3px solid #5cb85c;
				}
				.uploadedFileSize .fa-check-circle {
					margin-right: 5px;
					color: #5cb85c;
				}
				.uploadedFileSize .fa-info-circle {
					margin-right: 3px;
					color: #337ab7;
				}

			</style>
		`);
	}
});