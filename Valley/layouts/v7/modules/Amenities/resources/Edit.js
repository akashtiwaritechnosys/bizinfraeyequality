Vtiger_Edit_Js("Amenities_Edit_Js", {}, {

	registerBasicEvents: function (container) {
		this._super(container);
		this.initializeTimeSlotValidation();
		this.initializeEmojiPicker();
		this.fixAssignedToPosition();
		this.preserveScrollPosition();
		this.loadSavedData();
	},


	// Feature 1 & 2: Time slot validation and automatic sorting
	initializeTimeSlotValidation: function() {
		var self = this;
		
		// Add validation on start time, end time, and time slot changes
		$('#Amenities_editView_fieldName_amenities_startingtime, #Amenities_editView_fieldName_amenities_endingtime, #Amenities_editView_fieldName_amenities_timeslot').on('change blur', function() {
			self.validateTimeSlots();
		});
		
		// Auto-sort time slots when user selects multiple slots
		$('#Amenities_editView_fieldName_amenities_timeslot').on('change', function() {
			self.sortTimeSlots();
		});
	},

	validateTimeSlots: function() {
		var startTime = $('#Amenities_editView_fieldName_amenities_startingtime').val();
		var endTime = $('#Amenities_editView_fieldName_amenities_endingtime').val();
		var selectedSlots = $('#Amenities_editView_fieldName_amenities_timeslot').val();
		
		// Clear previous error messages
		$('.time-slot-error').remove();
		
		if (startTime && endTime && selectedSlots) {
			var startTimeMinutes = this.timeToMinutes(startTime);
			var endTimeMinutes = this.timeToMinutes(endTime);
			var slotsArray = selectedSlots.split(',').map(slot => slot.trim());
			
			var isValid = true;
			var errorMessages = [];
			
			// Validate each selected slot against start and end time
			slotsArray.forEach(function(slot) {
				if (slot.includes('-')) {
					var slotTimes = slot.split('-');
					var slotStart = this.timeToMinutes(slotTimes[0].trim());
					var slotEnd = this.timeToMinutes(slotTimes[1].trim());
					
					if (slotStart < startTimeMinutes || slotEnd > endTimeMinutes) {
						isValid = false;
						errorMessages.push('Time slot "' + slot + '" is outside the available time range (' + startTime + ' - ' + endTime + ')');
					}
				}
			}.bind(this));
			
			// Display error messages if validation fails
			if (!isValid) {
				var errorHtml = '<div class="time-slot-error alert alert-danger" style="margin-top: 5px;">' +
					'<strong>Time Slot Error:</strong><br>' +
					errorMessages.join('<br>') +
					'</div>';
				$('#Amenities_editView_fieldName_amenities_timeslot').after(errorHtml);
				
				// Prevent form submission
				$('button[type="submit"]').prop('disabled', true);
				return false;
			} else {
				$('button[type="submit"]').prop('disabled', false);
				return true;
			}
		}
		return true;
	},

	sortTimeSlots: function() {
		var timeSlotsField = $('#Amenities_editView_fieldName_amenities_timeslot');
		var currentSlots = timeSlotsField.val();
		
		if (currentSlots) {
			var slotsArray = currentSlots.split(',').map(slot => slot.trim());
			
			// Sort slots by start time
			slotsArray.sort((a, b) => {
				var aStart = a.split('-')[0].trim();
				var bStart = b.split('-')[0].trim();
				return this.timeToMinutes(aStart) - this.timeToMinutes(bStart);
			});
			
			// Update the field with sorted slots
			timeSlotsField.val(slotsArray.join(', '));
		}
	},

	timeToMinutes: function(timeStr) {
		var parts = timeStr.split(':');
		var hours = parseInt(parts[0], 10);
		var minutes = parseInt(parts[1], 10);
		
		// Handle PM times if needed
		if (timeStr.toLowerCase().includes('pm') && hours !== 12) {
			hours += 12;
		} else if (timeStr.toLowerCase().includes('am') && hours === 12) {
			hours = 0;
		}
		
		return hours * 60 + minutes;
	},

	// Feature 3: Preserve scroll position
	preserveScrollPosition: function() {
		var scrollPosition = 0;
		
		// Store scroll position before time slot selection
		$('#Amenities_editView_fieldName_amenities_timeslot').on('focus', function() {
			scrollPosition = $(window).scrollTop();
		});
		
		// Restore scroll position after selection
		$('#Amenities_editView_fieldName_amenities_timeslot').on('change', function() {
			setTimeout(function() {
				$(window).scrollTop(scrollPosition);
			}, 100);
		});
	},

	// Feature 4: Load saved data properly
	loadSavedData: function() {
		// Check if we're editing an existing record
		var recordId = $('input[name="record"]').val();
		
		if (recordId) {
			// Load data from hidden fields or make AJAX call to get data
			this.populateFormFields();
		}
	},

	populateFormFields: function() {
		// This function should populate form fields with saved data
		// You might need to customize this based on your data structure
		
		// Example: If data is available in page
		if (typeof amenitiesData !== 'undefined') {
			$('#Amenities_editView_fieldName_amenities_title').val(amenitiesData.amenities_title || '');
			$('#Amenities_editView_fieldName_amenities_desc').val(amenitiesData.amenities_desc || '');
			$('#Amenities_editView_fieldName_amenities_guideline').val(amenitiesData.amenities_guideline || '');
			$('#Amenities_editView_fieldName_amenities_startingtime').val(amenitiesData.amenities_startingtime || '');
			$('#Amenities_editView_fieldName_amenities_endingtime').val(amenitiesData.amenities_endingtime || '');
			$('#Amenities_editView_fieldName_amenities_timeslot').val(amenitiesData.amenities_timeslot || '');
			$('#Amenities_editView_fieldName_amenities_location').val(amenitiesData.amenities_location || '');
			$('#Amenities_editView_fieldName_amenities_capacity').val(amenitiesData.amenities_capacity || '');
		}
	},

	// Feature 5: Fix Assigned To dropdown position
	fixAssignedToPosition: function() {
		// Move "Assigned To" field to correct position
		var assignedToField = $('[name="assigned_user_id"]').closest('.fieldRow, .form-group, tr');
		var correctPosition = $('#Amenities_editView_fieldName_amenities_location').closest('.fieldRow, .form-group, tr');
		
		if (assignedToField.length && correctPosition.length) {
			assignedToField.insertAfter(correctPosition);
		}
		
		// Alternative approach if the above doesn't work
		setTimeout(function() {
			var assignedToContainer = $('.assigned_user_id_container, [data-field="assigned_user_id"]');
			var locationContainer = $('.amenities_location_container, [data-field="amenities_location"]');
			
			if (assignedToContainer.length && locationContainer.length) {
				assignedToContainer.insertAfter(locationContainer);
			}
		}, 500);
	},


	phoneCountryCode: function () {
		var input = document.querySelector("#Booking_editView_fieldName_phone"),
			errorMsg = document.querySelector("#phone_error-msg"),
			validMsg = document.querySelector("#phone_valid-msg");
		if (input) {
			$(document).ready(function () {
				$('#Booking_editView_fieldName_phone').attr('type', 'tel');
			});
			let isVaildMobilenumber = false;
			// Error messages based on the code returned from getValidationError
			var errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

			// Initialise plugin
			window.igiti = window.intlTelInput(input, {
				autoPlaceholder: "off",
				initialCountry: "",
				preferredCountries: ['in'],
				hiddenInput: "phone",
				separateDialCode: true,
				utilsScript: "layouts/v7/modules/Users/build/js/utils.js",
			});
			var reset = function () {
				input.classList.remove("error");
				errorMsg.innerHTML = "";
				errorMsg.classList.add("hide");
				validMsg.classList.add("hide");
			};

			// Validate on blur event
			input.addEventListener('blur', function () {
				reset();
				let num = window.igiti.getNumber(intlTelInputUtils.numberFormat.E164);
				if (input.value.trim()) {
					if (window.igiti.isValidNumber()) {
						isVaildMobilenumber = true;
						$('#HelpDesk_editView_fieldName_phone').val(num);
						validMsg.classList.remove("hide");
					} else {
						input.classList.add("error");
						var errorCode = window.igiti.getValidationError();
						errorMsg.innerHTML = errorMap[errorCode];
						errorMsg.classList.remove("hide");
						isVaildMobilenumber = false;
					}
				}
			});
		}
	}
});