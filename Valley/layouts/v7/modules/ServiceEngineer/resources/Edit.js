Vtiger_Edit_Js("ServiceEngineer_Edit_Js", {}, {
	
	registerBasicEvents: function (container) {
		this._super(container);
		this.addValidationStyles();
		this.myFunction();
		this.registeriFileChangeEvent(container);
		this.registeraFileChangeEvent(container);
		this.registerPhoneChangeEvent(container);
		this.hideConfirmPasswordField();
		this.registerFormValidation(container);
	},

	addValidationStyles: function() {
		// Add CSS styles dynamically
		var styles = `
			<style id="validation-styles">
				.error-field {
					border: none !important;
					background-color: none !important;
					box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
				}
				.valid-field {
					border: 2px solid #28a745 !important;
					background-color: #f8fff9 !important;
					cursor: not-allowed !important;
				}
				.validation-error {
					color: #dc3545;
					font-size: 12px;
					margin-top: 5px;
					font-weight: 500;
					display: block;
					line-height: 1.2;
					position: relative;
					z-index: 1000;
					background: none !important;
					padding: 3px 5px;
					border-radius: 3px;
					border: none !important;
					clear: both;
				}
				.validation-error::before {
					content: "⚠ ";
					font-weight: bold;
				}
				.validation-success {
					color: #28a745;
					font-size: 12px;
					margin-top: 5px;
					font-weight: 500;
					display: block;
					line-height: 1.2;
					position: relative;
					z-index: 1000;
					background: white;
					padding: 3px 5px;
					border-radius: 3px;
					border: none !important;
					clear: both;
				}
				.validation-success::before {
					content: "✓ ";
					font-weight: bold;
				}
				.fileUploadContainer {
					position: relative;
				}
				.image-preview {
					margin-top: 10px;
					text-align: center;
					clear: both;
				}
				.image-preview img {
					max-width: 200px;
					max-height: 200px;
					border: 1px solid #ddd;
					padding: 5px;
					border-radius: 4px;
					box-shadow: 0 2px 4px rgba(0,0,0,0.1);
				}
				.saveButton:disabled {
					opacity: 0.6;
					cursor: not-allowed;
				}
				input[name="emp_salary"]::-webkit-outer-spin-button,
				input[name="emp_salary"]::-webkit-inner-spin-button {
					-webkit-appearance: none;
					margin: 0;
				}
				input[name="emp_salary"][type=number] {
					-moz-appearance: textfield;
				}
				input[name="aadhar_no"] {
					letter-spacing: 2px;
					font-family: monospace;
				}
				.field-container {
					position: relative;
					margin-bottom: 10px;
				}
				@media (max-width: 768px) {
					.image-preview img {
						max-width: 150px;
						max-height: 150px;
					}
					.validation-error, .validation-success {
						font-size: 11px;
					}
				}
				select[name="emp_weakoff"] option:disabled {
					background-color: #f8f9fa !important;
					color: #6c757d !important;
					cursor: not-allowed !important;
				}

				/* Disabled checkbox styling */
				input[name="emp_weakoff"][type="checkbox"]:disabled {
					opacity: 0.5;
					cursor: not-allowed !important;
				}

				input[name="emp_weakoff"][type="checkbox"]:disabled + label {
					opacity: 0.5;
					cursor: not-allowed !important;
					color: #6c757d !important;
				}

				/* Character limit indicators */
				.character-limit-indicator {
					font-size: 11px;
					color: #6c757d;
					margin-top: 3px;
					float: right;
				}

				.character-limit-warning {
					color:none !important;
				}

				.character-limit-error {
					color: #dc3545 !important;
				}

				/* Input field when at maximum length */
				.max-length-reached {
					border-color:none !important;
					box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25) !important;
				}

				/* Partial input styling */
				.partial-input {
					border-color:none !important;
					background-color: #fff3cd !important;
				}

				/* Week off selection counter */
				.week-off-counter {
					font-size: 12px;
					color: #28a745;
					margin-top: 5px;
					font-weight: 500;
				}

				.week-off-counter.max-reached {
					color: #dc3545;
				}

				/* Improved mobile responsiveness */
				@media (max-width: 768px) {
					.character-limit-indicator {
						font-size: 10px;
						float: none;
						display: block;
						margin-top: 2px;
					}
					
					.week-off-counter {
						font-size: 11px;
					}
				}
			</style>
		`;
		
		// Remove existing styles if present
		jQuery('#validation-styles').remove();
		jQuery('head').append(styles);
	},

	hideConfirmPasswordField: function () {
		jQuery('#ServiceEngineer_editView_fieldName_confirm_password').closest('.row').hide();
		jQuery('#ServiceEngineer_editView_fieldName_user_password').closest('.row').hide();
	},

	registerFormValidation: function(container) {
		var thisInstance = this;
		
		// Employee Name validation
		this.registerEmployeeNameValidation(container);
		
		// Employee ID validation
		this.registerEmployeeIdValidation(container);
        
		//Email validation
		this.registerEmailValidation(container);
		
		// Week off validation
		this.registerWeekOffValidation(container);
		
		// Employee Salary validation
		this.registerEmployeeSalaryValidation(container);
		
		// Aadhaar validation
		this.registerAadhaarValidation(container);
		
		// Form submit validation
		this.registerFormSubmitValidation(container);
	},

        clearFieldValidation: function(field) {
          field.removeClass('error-field valid-field');
          field.siblings('.validation-error').remove();
          field.siblings('.validation-success').remove();
          field.css('cursor', '');
    
          // Check overall form validity after clearing
          var container = field.closest('form').length ? field.closest('form') : field.closest('.container');
          var thisInstance = this;
          setTimeout(function() {
            thisInstance.checkFormValidity(container);
          }, 10);
        },

	
        checkFormValidity: function(container) {
          var hasErrors = container.find('.validation-error').length > 0;
          var saveButton = container.find('.saveButton');
    
          if (hasErrors) {
            saveButton.attr('disabled', true);
          } else {
            saveButton.attr('disabled', false);
          }
        },

	showFieldError: function(field, message) {
          this.clearFieldValidation(field);
          field.addClass('error-field');
          var errorHtml = '<div class="validation-error">' + message + '</div>';
          field.after(errorHtml);
    
          // Check overall form validity
          this.checkFormValidity(field.closest('form').length ? field.closest('form') : field.closest('.container'));
       },

       showFieldSuccess: function(field, message) {
          this.clearFieldValidation(field);
          if (message) {
            var successHtml = '<div class="validation-success">' + message + '</div>';
            field.after(successHtml);
          }
    
          // Check overall form validity
          this.checkFormValidity(field.closest('form').length ? field.closest('form') : field.closest('.container'));
       },
	
       registerEmailValidation: function(container) {
          var thisInstance = this;
          const emailRegex = /^[a-zA-Z0-9._%+-]+@(?:[a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}$/;

          container.on('input blur', 'input[name="email"]', function(e) {
          var field = jQuery(this);
          var value = field.val().trim();

          // Reset previous state
          thisInstance.clearFieldValidation(field);

          if (!value) {
            return true;
          }

          if (!emailRegex.test(value)) {
            thisInstance.showFieldError(field, 'Enter a valid email address (e.g., user@example.com)');
            return false;
          }

          // Prevent domains like abc@gmail.com.com (repeated TLD)
          let domainPart = value.split('@')[1];
          if (domainPart && /\.([a-z]{2,})\1$/i.test(domainPart)) {
            thisInstance.showFieldError(field, 'Invalid domain format (e.g., .com.com not allowed)');
            return false;
          }

          // Optional: Check duplicate emails via server
          thisInstance.checkDuplicateEmail(value).then(function(response) {
            if (response.result && response.result.data === 'true') {
                thisInstance.showFieldError(field, 'Email already exists');
            } else {
                thisInstance.showFieldSuccess(field, 'Valid email address');
            }
          }).catch(function() {
            thisInstance.showFieldSuccess(field, 'Valid email address');
          });
        });
       },


	
	addCharacterCountIndicator: function(field, maxLength, fieldName) {
		var currentLength = field.val().length;
		var remaining = maxLength - currentLength;
		
		// Remove existing indicator
		field.siblings('.character-limit-indicator').remove();
		
		// Create indicator
		var indicatorClass = 'character-limit-indicator';
		if (remaining <= 5) {
			indicatorClass += ' character-limit-warning';
		}
		if (remaining <= 0) {
			indicatorClass += ' character-limit-error';
			field.addClass('max-length-reached');
		} else {
			field.removeClass('max-length-reached');
		}
		
		// var indicator = '<span class="' + indicatorClass + '">' + currentLength + '/' + maxLength + '</span>';
		var indicator = '<span class="' + indicatorClass + '" style="visibility:hidden;">' + currentLength + '/' + maxLength + '</span>';
		field.after(indicator);
	},

	registerEmployeeNameValidation: function(container) {
		var thisInstance = this;
		
		container.on('input blur keypress', 'input[name="service_engineer_name"]', function(e) {
			var value = jQuery(this).val();
			var field = jQuery(this);
			var keyCode = e.which || e.keyCode;
			
			// Add character count indicator
			thisInstance.addCharacterCountIndicator(field, 50, 'Employee Name');
			
			// Prevent non-alphabetic characters and length control on keypress
			if (e.type === 'keypress') {
				// Allow backspace, delete, tab, escape, enter
				if ([8, 9, 27, 13].indexOf(keyCode) !== -1) {
					return;
				}
				
				// Prevent typing if already 50 characters
				if (field.val().length >= 50) {
					e.preventDefault();
					return;
				}
				
				var char = String.fromCharCode(keyCode);
				if (!/[a-zA-Z\s]/.test(char)) {
					e.preventDefault();
				}
			}
			
			// Limit to 50 characters on input
			if (e.type === 'input' && value.length > 50) {
				value = value.substring(0, 50);
				field.val(value);
				thisInstance.addCharacterCountIndicator(field, 50, 'Employee Name');
			}
			
			var trimmedValue = value.trim();
			if (!trimmedValue) {
				thisInstance.clearFieldValidation(field);
				return true;
			}
			
			// Only alpha characters validation
			var alphaRegex = /^[a-zA-Z\s]*$/;
			if (!alphaRegex.test(trimmedValue)) {
				thisInstance.showFieldError(field, 'Employee name should contain only alphabetic characters and spaces');
				return false;
			}
			
			// Valid input
			thisInstance.showFieldSuccess(field, 'Valid employee name');
			return true;
		});
	},

	registerEmployeeIdValidation: function(container) {
		var thisInstance = this;
		
		container.on('input blur keypress', 'input[name="badge_no"]', function(e) {
			var value = jQuery(this).val();
			var field = jQuery(this);
			var keyCode = e.which || e.keyCode;
			
			// Add character count indicator
			thisInstance.addCharacterCountIndicator(field, 10, 'Employee ID');
			
			// Prevent non-alphanumeric characters and length control on keypress
			if (e.type === 'keypress') {
				// Allow backspace, delete, tab, escape, enter
				if ([8, 9, 27, 13].indexOf(keyCode) !== -1) {
					return;
				}
				
				// Prevent typing if already 10 characters
				if (value.length >= 10) {
					e.preventDefault();
					return;
				}
				
				var char = String.fromCharCode(keyCode);
				if (!/[a-zA-Z0-9]/.test(char)) {
					e.preventDefault();
				}
			}
			
			// Limit to 10 characters on input
			if (e.type === 'input' && value.length > 10) {
				value = value.substring(0, 10);
				field.val(value);
				thisInstance.addCharacterCountIndicator(field, 10, 'Employee ID');
			}
			
			var trimmedValue = value.trim();
			if (!trimmedValue) {
				thisInstance.clearFieldValidation(field);
				return true;
			}
			
			// Alphanumeric validation
			var alphaNumericRegex = /^[a-zA-Z0-9]*$/;
			if (!alphaNumericRegex.test(trimmedValue)) {
				thisInstance.showFieldError(field, 'Employee ID should contain only alphanumeric characters');
				return false;
			}
			
			// Valid input
			thisInstance.showFieldSuccess(field, 'Valid employee ID');
			return true;
		});
	},

	// Week off selection counter
	addWeekOffCounter: function(container, selectedCount) {
		var counterElement = container.find('.week-off-counter');
		if (counterElement.length === 0) {
			var weekOffField = container.find('select[name="emp_weakoff"], input[name="emp_weakoff"]').first();
			counterElement = jQuery('<div class="week-off-counter"></div>');
			weekOffField.closest('.fieldValue').append(counterElement);
		}
		
		var counterClass = 'week-off-counter';
		if (selectedCount >= 2) {
			counterClass += ' max-reached';
		}
		
		counterElement.attr('class', counterClass);
		counterElement.text(selectedCount + '/2 days selected');
		
		if (selectedCount === 0) {
			counterElement.hide();
		} else {
			counterElement.show();
		}
	},
	
	registerWeekOffValidation: function(container) {
		var thisInstance = this;
		
		// Initialize dropdown state
		thisInstance.updateWeekOffDropdownState(container);
		
		// container.on('change', 'select[name="emp_weakoff"], input[name="emp_weakoff"]', function(e) {
		// 	var selectedValues = [];
		// 	var field = jQuery(this);
		// 	var fieldType = field.prop('tagName').toLowerCase();
			
		// 	// Handle different field types (select multiple or checkboxes)
		// 	if (fieldType === 'select' && field.prop('multiple')) {
		// 		selectedValues = field.val() || [];
				
		// 		// If trying to select more than 2, prevent the selection
		// 		if (selectedValues.length > 2) {
		// 			// Remove the last selected option
		// 			selectedValues.pop();
		// 			field.val(selectedValues);
		// 			thisInstance.showFieldError(field, 'You can select maximum 2 days for week off');
		// 			return false;
		// 		}
				
		// 		// Update dropdown state
		// 		thisInstance.updateWeekOffDropdownState(container);
				
		// 	} else if (field.attr('type') === 'checkbox') {
		// 		// Count checked checkboxes
		// 		var checkedCount = 0;
		// 		container.find('input[name="emp_weakoff"]:checked').each(function() {
		// 			selectedValues.push(jQuery(this).val());
		// 			checkedCount++;
		// 		});
				
		// 		// If trying to check more than 2, prevent it
		// 		if (checkedCount > 2) {
		// 			field.prop('checked', false);
		// 			thisInstance.showFieldError(field, 'You can select maximum 2 days for week off');
		// 			return false;
		// 		}
				
		// 		// Update checkbox state
		// 		thisInstance.updateWeekOffCheckboxState(container);
				
		// 	}
			
		// 	if (selectedValues.length > 0) {
		// 		thisInstance.showFieldSuccess(field, selectedValues.length + ' day(s) selected');
		// 	} else {
		// 		thisInstance.clearFieldValidation(field);
		// 	}
			
		// 	thisInstance.addWeekOffCounter(container, selectedValues.length);

		// 	return true;
		// });
		container.find('select[name="emp_weakoff"]').select2().on('select2:selecting', function(e) {
		const field = jQuery(this);
		const selectedValues = field.val() || [];

		// Prevent selection if already 2 values selected
		if (selectedValues.length >= 2) {
			e.preventDefault(); // Stops selection
			app.helper.showErrorNotification({ message: 'You can select maximum 2 days for week off' });
			return false;
		}
	});

	
	},

	updateWeekOffDropdownState: function(container) {
		var dropdown = container.find('select[name="emp_weakoff"]');
		if (dropdown.length && dropdown.prop('multiple')) {
			var selectedValues = dropdown.val() || [];
			var options = dropdown.find('option');
			
			if (selectedValues.length >= 2) {
				options.each(function() {
					const option = jQuery(this);
					if (!selectedValues.includes(option.val())) {
						option.prop('disabled', true);
					}
				});
			} else {
				options.prop('disabled', false);
			}

		}
	},

	updateWeekOffCheckboxState: function(container) {
		var checkboxes = container.find('input[name="emp_weakoff"][type="checkbox"]');
		var checkedCount = checkboxes.filter(':checked').length;
		
		if (checkedCount >= 2) {
			// Disable unchecked checkboxes
			checkboxes.not(':checked').prop('disabled', true);
		} else {
			// Enable all checkboxes
			checkboxes.prop('disabled', false);
		}
	},

	registerEmployeeSalaryValidation: function(container) {
		var thisInstance = this;
		
		container.on('input keypress blur', 'input[name="emp_salary"]', function(e) {
			var value = jQuery(this).val().trim();
			var field = jQuery(this);
			var keyCode = e.which || e.keyCode;
			
			// Prevent non-numeric characters on keypress
			if (e.type === 'keypress') {
				// Allow backspace, delete, tab, escape, enter, and decimal point
				if ([8, 9, 27, 13, 46, 110, 190].indexOf(keyCode) !== -1 ||
					// Allow Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
					(keyCode === 65 && e.ctrlKey === true) ||
					(keyCode === 67 && e.ctrlKey === true) ||
					(keyCode === 86 && e.ctrlKey === true) ||
					(keyCode === 88 && e.ctrlKey === true)) {
					return;
				}
				
				// Prevent multiple decimal points
				if (keyCode === 46 && value.indexOf('.') !== -1) {
					e.preventDefault();
					return;
				}
				
				// Ensure that it's a number and stop the keypress
				if ((e.shiftKey || (keyCode < 48 || keyCode > 57)) && (keyCode < 96 || keyCode > 105)) {
					e.preventDefault();
				}
			}
			
			if (!value) {
				thisInstance.clearFieldValidation(field);
				return true;
			}
			
			// Check for invalid patterns like 000 or starting with 0
			if (/^0+$/.test(value) || (value.length > 1 && value.charAt(0) === '0' && !value.includes('.'))) {
				thisInstance.showFieldError(field, 'Invalid salary amount. Cannot start with 0 or be all zeros');
				return false;
			}
			
			// Validate numeric only with optional decimal
			var numericRegex = /^\d+(\.\d{1,2})?$/;
			if (!numericRegex.test(value)) {
				thisInstance.showFieldError(field, 'Salary should contain only numeric characters and up to 2 decimal places');
				return false;
			}
			
			// Valid input
			thisInstance.showFieldSuccess(field, 'Valid salary amount');
			return true;
		});
	},

	registerAadhaarValidation: function(container) {
		var thisInstance = this;

		container.on('input keypress blur', 'input[name="aadhar_no"]', function(e) {
			var field = jQuery(this);
			var value = field.val().replace(/\D/g, ''); // Remove non-digit characters
			var keyCode = e.which || e.keyCode;

			// Prevent non-numeric characters during typing
			if (e.type === 'keypress') {
				// Allow special keys
				if ([8, 9, 27, 13].indexOf(keyCode) !== -1) return;

				// Prevent if already 12 digits
				if (value.length >= 12) {
					e.preventDefault();
					return;
				}

				// First digit must be between 2 and 9
				if (value.length === 0 && (keyCode < 50 || keyCode > 57)) {
					e.preventDefault();
					return;
				}

				// All must be digits
				if (keyCode < 48 || keyCode > 57) {
					e.preventDefault();
				}
			}

			// Limit input to 12 digits
			if (e.type === 'input') {
				if (value.length > 12) {
					value = value.substring(0, 12);
					field.val(value);
				} else {
					field.val(value); // enforce numeric only
				}
			}

			// Remove existing validation messages
			thisInstance.clearFieldValidation(field);

			// On blur, validate final value
			if (e.type === 'blur') {
				if (!value) return true;

				if (value.length !== 12) {
					thisInstance.showFieldError(field, 'Aadhaar number must be exactly 12 digits');
					return false;
				}

				if (!/^[2-9]\d{11}$/.test(value)) {
					thisInstance.showFieldError(field, 'Aadhaar number must start with digits 2-9');
					return false;
				}

				thisInstance.showFieldSuccess(field, 'Valid Aadhaar number');
				return true;
			}

			// While typing, show partial input feedback
			if (value.length > 0 && value.length < 12) {
				field.addClass('partial-input');
				var progressHtml = '<div class="validation-error" style="color: #ffc107;">Aadhaar: ' + value.length + '/12 digits entered</div>';
				field.after(progressHtml);
			}
		});
	},

	registerFormSubmitValidation: function(container) {
		var thisInstance = this;
		
		container.on('click', '.saveButton', function(e) {
			var isValid = true;
			var firstErrorField = null;
			
			// Clear all previous errors
			container.find('.validation-error').remove();
			container.find('.error-field').removeClass('error-field');
			
			// Validate Employee Name
			var empNameField = container.find('input[name="service_engineer_name"]');
			var empName = empNameField.val().trim();
			if (empName) {
				var alphaRegex = /^[a-zA-Z\s]*$/;
				if (!alphaRegex.test(empName)) {
					thisInstance.showFieldError(empNameField, 'Employee name should contain only alphabetic characters');
					isValid = false;
					if (!firstErrorField) firstErrorField = empNameField;
				} else if (empName.length > 50) {
					thisInstance.showFieldError(empNameField, 'Employee name should not exceed 50 characters');
					isValid = false;
					if (!firstErrorField) firstErrorField = empNameField;
				}
			}
			
			// Validate Employee ID
			var empIdField = container.find('input[name="badge_no"]');
			var empId = empIdField.val().trim();
			if (empId) {
				var alphaNumericRegex = /^[a-zA-Z0-9]*$/;
				if (!alphaNumericRegex.test(empId)) {
					thisInstance.showFieldError(empIdField, 'Employee ID should contain only alphanumeric characters');
					isValid = false;
					if (!firstErrorField) firstErrorField = empIdField;
				} else if (empId.length > 10) {
					thisInstance.showFieldError(empIdField, 'Employee ID should not exceed 10 characters');
					isValid = false;
					if (!firstErrorField) firstErrorField = empIdField;
				}
			}
			
			// Validate Phone Number
			var phoneField = container.find('input[name="phone"]');
			var phone = phoneField.val().trim();
			if (phone) {
				// Remove any non-digit characters for validation
				var cleanPhone = phone.replace(/\D/g, '');
				if (cleanPhone.length !== 10) {
					thisInstance.showFieldError(phoneField, 'Mobile number must be exactly 10 digits');
					isValid = false;
					if (!firstErrorField) firstErrorField = phoneField;
				} else if (/^[0-5]/.test(cleanPhone)) {
					thisInstance.showFieldError(phoneField, 'Mobile number cannot start with 0-5');
					isValid = false;
					if (!firstErrorField) firstErrorField = phoneField;
				}
			}
			
			// Validate Salary
			var salaryField = container.find('input[name="emp_salary"]');
			var salary = salaryField.val().trim();
			if (salary) {
				if (/^0+$/.test(salary) || (salary.length > 1 && salary.charAt(0) === '0' && !salary.includes('.'))) {
					thisInstance.showFieldError(salaryField, 'Invalid salary format');
					isValid = false;
					if (!firstErrorField) firstErrorField = salaryField;
				}
			}
			
			// Validate Aadhaar
			var aadhaarField = container.find('input[name="aadhar_no"]');
			var aadhaar = aadhaarField.val().trim();
			if (aadhaar) {
				if (aadhaar.length !== 12) {
					thisInstance.showFieldError(aadhaarField, 'Aadhaar number must be exactly 12 digits');
					isValid = false;
					if (!firstErrorField) firstErrorField = aadhaarField;
				} else if (aadhaar.charAt(0) < '2' || aadhaar.charAt(0) > '9') {
					thisInstance.showFieldError(aadhaarField, 'Aadhaar number must start with digits 2-9');
					isValid = false;
					if (!firstErrorField) firstErrorField = aadhaarField;
				}
			}
			
			if (!isValid) {
				e.preventDefault();
				e.stopPropagation();
				
				// Scroll to first error field
				if (firstErrorField) {
					jQuery('html, body').animate({
						scrollTop: firstErrorField.offset().top - 100
					}, 500);
					firstErrorField.focus();
				}
				
				// Show general error notification
				if (typeof app !== 'undefined' && app.helper) {
					app.helper.showErrorNotification({
						message: 'Please correct the validation errors before submitting'
					});
				}
				
				return false;
			}
		});
	},

	registeriFileChangeEvent: function(container) {
		var thisInstance = this;
		
		// Handle filename field
		container.on('change', 'input[name="filename"]', function(e) {
			if (e.target.type == "text") return false;
			var file = e.target.files[0];
			var element = container.find('[name="filename"]');
			
			if (element.attr('type') != 'file') {
				return;
			}
			
			var uploadFileSizeHolder = element.closest('.fileUploadContainer').find('.uploadedFileSize');
			var fileSize = element.get(0).files[0].size;
			var maxFileSize = thisInstance.getMaxiumFileUploadingSize(container);
			
			if (fileSize > maxFileSize) {
				alert(app.vtranslate('JS_EXCEEDS_MAX_UPLOAD_SIZE'));
				element.val('');
				uploadFileSizeHolder.text('');
			} else {
				uploadFileSizeHolder.text(thisInstance.convertFileSizeInToDisplayFormat(fileSize));
			}
		});
		
		// Handle employee image file
		container.on('change', 'input[name="emp_imagefile[]"]', function(e) {
			if (e.target.type == "text") return false;
			var file = e.target.files[0];
			var element = jQuery(this);
			
			if (element.attr('type') != 'file') {
				return;
			}
			
			var uploadFileSizeHolder = element.closest('.fileUploadContainer').find('.uploadedFileSize');
			var fileSize = file.size;
			var fileName = file.name;
			var maxFileSize = thisInstance.getMaxiumFileUploadingSize(container);
			
			// Validate file type (images only)
			var allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
			if (allowedTypes.indexOf(file.type) === -1) {
				alert('Please select a valid image file (JPEG, PNG, GIF)');
				element.val('');
				uploadFileSizeHolder.text('');
				return;
			}
			
			if (fileSize > maxFileSize) {
				alert(app.vtranslate('JS_EXCEEDS_MAX_UPLOAD_SIZE'));
				element.val('');
				uploadFileSizeHolder.text('');
			} else {
				uploadFileSizeHolder.text(fileName + ' ' + thisInstance.convertFileSizeInToDisplayFormat(fileSize));
				
				// Show image preview
				thisInstance.showImagePreview(element, file);
			}
		});
	},

	registeraFileChangeEvent: function(container) {
		var thisInstance = this;
		
		container.on('change', 'input[name="emp_adharpic[]"]', function(e) {
			if (e.target.type == "text") return false;
			var file = e.target.files[0];
			var element = jQuery(this);
			
			if (element.attr('type') != 'file') {
				return;
			}
			
			var uploadFileSizeHolder = element.closest('.fileUploadContainer').find('.uploadedFileSize');
			var fileSize = file.size;
			var fileName = file.name;
			var maxFileSize = thisInstance.getMaxiumFileUploadingSize(container);
			
			// Validate file type (images and PDFs)
			var allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'application/pdf'];
			if (allowedTypes.indexOf(file.type) === -1) {
				alert('Please select a valid file (JPEG, PNG, GIF, PDF)');
				element.val('');
				uploadFileSizeHolder.text('');
				return;
			}
			
			if (fileSize > maxFileSize) {
				alert(app.vtranslate('JS_EXCEEDS_MAX_UPLOAD_SIZE'));
				element.val('');
				uploadFileSizeHolder.text('');
			} else {
				uploadFileSizeHolder.text(fileName + ' ' + thisInstance.convertFileSizeInToDisplayFormat(fileSize));
				
				// Show preview if it's an image
				if (file.type.startsWith('image/')) {
					thisInstance.showImagePreview(element, file);
				}
			}
		});
	},

	showImagePreview: function(element, file) {
		var reader = new FileReader();
		reader.onload = function(e) {
			var previewContainer = element.closest('.fileUploadContainer').find('.image-preview');
			if (previewContainer.length === 0) {
				previewContainer = jQuery('<div class="image-preview"></div>');
				element.closest('.fileUploadContainer').append(previewContainer);
			}
			
			var img = '<img src="' + e.target.result + '" alt="Preview">';
			previewContainer.html(img);
		};
		reader.readAsDataURL(file);
	},

	myFunction: function() {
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

		jQuery('.office').on('change', function(event) {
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

	registerPhoneChangeEvent: function(container) {
		var self = this;
		
		// Add keypress prevention for invalid characters and length control
		container.on('keypress', 'input[name="phone"]', function(e) {
			var keyCode = e.which || e.keyCode;
			var currentValue = jQuery(this).val().replace(/\D/g, '');
			
			// Allow backspace, delete, tab, escape, enter
			if ([8, 9, 27, 13].indexOf(keyCode) !== -1) {
				return;
			}
			
			// Prevent typing if already 10 digits
			if (currentValue.length >= 10) {
				e.preventDefault();
				return;
			}
			
			// Ensure that it's a number and stop the keypress
			if (e.shiftKey || (keyCode < 48 || keyCode > 57)) {
				e.preventDefault();
			}
		});
		
		// Handle input events
		jQuery('#ServiceEngineer_editView_fieldName_phone').on('input', function(event) {
			let dialCode = jQuery('.iti__selected-dial-code').text();
			let inputValue = event.target.value;
			var field = jQuery(this);
			
			// Limit to 10 digits
			var cleanPhone = inputValue.replace(/\D/g, '');
			if (cleanPhone.length > 10) {
				cleanPhone = cleanPhone.substring(0, 10);
				field.val(cleanPhone);
			}
			
			// Remove existing validation
			self.clearFieldValidation(field);
			
			if (cleanPhone) {
				// Check if starts with 0-5
				if (/^[0-5]/.test(cleanPhone)) {
					self.showFieldError(field, 'Mobile number cannot start with 0-5');
					//container.find('.saveButton').attr('disabled', true);
					return;
				}
				
				// Check length
				if (cleanPhone.length < 10) {
					// Show progress
					field.addClass('partial-input');
					var progressHtml = '<div class="validation-error" style="color: #ffc107; border-color: #ffc107;">Mobile: ' + cleanPhone.length + '/10 digits entered</div>';
					field.after(progressHtml);
					//container.find('.saveButton').attr('disabled', true);
					return;
				}
			}
			
			var value = dialCode + inputValue;
			
			// Check for duplicate mobile number
			self.GetServiceEngineerRecordExistingWithMobile(value).then(
				function(data) {
					let Data = data.result;
					let PhoneData = Data.data;
					if (PhoneData == 'true') {
						self.showFieldError(field, 'Mobile number already exists');
						//container.find('.saveButton').attr('disabled', true);
					} else {
						self.showFieldSuccess(field, 'Valid mobile number');
						//container.find('.saveButton').attr('disabled', false);
					}
				}
			).catch(function(error) {
				console.error('Mobile validation error:', error);
				//container.find('.saveButton').attr('disabled', false);
			});
		});
	},


	GetServiceEngineerRecordExistingWithMobile: function(phone) {
		var aDeferred = jQuery.Deferred();
		var url = "module=ServiceEngineer&action=GetServiceEngineerRecordExistingWithMobile&phone=" + phone;
		AppConnector.request(url).then(
			function(data) {
				if (data && data['result']) {
					aDeferred.resolve(data);
				} else {
					aDeferred.reject('Invalid response format: ' + JSON.stringify(data));
				}
			},
			function(error) {
				console.error('Request failed:', error);
				aDeferred.reject('Request failed: ' + (error && error.message ? error.message : 'No error message'));
			}
		);
		return aDeferred.promise();
	}
});