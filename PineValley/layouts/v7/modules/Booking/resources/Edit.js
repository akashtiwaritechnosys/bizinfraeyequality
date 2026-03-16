// Vtiger_Edit_Js("Booking_Edit_Js", {}, {

// 	registerBasicEvents: function (container) {
// 		this._super(container);
// 		this.hide();
// 		this.phoneCountryCode();
// 		this.myFunction();
// 	},
// 	 hide: function () {
// 		// Hide both rejection_reason and cancellation_reason fields initially
// 		$("#Booking_editView_fieldName_rejection_reason").parent().parent().parent().parent().addClass("hide");
// 		$("#Booking_editView_fieldName_cancellation_reason").parent().parent().parent().parent().addClass("hide");

// 		// Watch for status changes
// 		$('select[name="booking_approval_status"]').on('change', function () {
// 			var statusValue = this.value;
			
// 			// Handle rejection reason visibility
// 			if (statusValue == "Rejected") {
// 				$("#Booking_editView_fieldName_rejection_reason").parent().parent().parent().parent().removeClass("hide");
// 			} else {
// 				$("#Booking_editView_fieldName_rejection_reason").parent().parent().parent().parent().addClass("hide");
// 			}
// 		});
		
// 		// Initialize the field visibility based on current value
// 		var currentStatus = $('select[name="booking_approval_status"]').val();
// 		if (currentStatus == "Rejected") {
// 			$("#Booking_editView_fieldName_rejection_reason").parent().parent().parent().parent().removeClass("hide");
// 		}
		
// 		// Handle booking confirmation status for cancellation reason
// 		$('select[name="booking_approval_status"]').on('change', function() {
// 			var confirmationStatus = this.value;
			
// 			// Show cancellation reason field only when status is "Cancelled"
// 			if (confirmationStatus == "Cancelled") {
// 				$("#Booking_editView_fieldName_cancellation_reason").parent().parent().parent().parent().removeClass("hide");
// 			} else {
// 				$("#Booking_editView_fieldName_cancellation_reason").parent().parent().parent().parent().addClass("hide");
// 			}
// 		});
		
// 		// Initialize cancellation reason visibility based on current value
// 		var currentConfirmationStatus = $('select[name="booking_approval_status"]').val();
// 		if (currentConfirmationStatus == "Cancelled") {
// 			$("#Booking_editView_fieldName_cancellation_reason").parent().parent().parent().parent().removeClass("hide");
// 		}
// 	    },
// 	myFunction: function () {
// 		$("#district_officehideOrShowId").addClass("hide");
// 		$("#service_centrehideOrShowId").addClass("hide");
// 		$("#activity_centrehideOrShowId").addClass("hide");
// 		$("#production_divisionhideOrShowId").addClass("hide");
// 		$("#regional_officehideOrShowId").addClass("hide");

// 		let officeVal = $('select[name="office"]').val();
// 		if (officeVal == 'District Office') {
// 			$("#district_officehideOrShowId").removeClass("hide");
// 		} else if (officeVal == "Service Centre") {
// 			$("#service_centrehideOrShowId").removeClass("hide");
// 		} else if (officeVal == "Activity Centre") {
// 			$("#activity_centrehideOrShowId").removeClass("hide");
// 		} else if (officeVal == "Production Division") {
// 			$("#production_divisionhideOrShowId").removeClass("hide");
// 		} else if (officeVal == "Regional Office") {
// 			$("#regional_officehideOrShowId").removeClass("hide");
// 		}

// 		jQuery('.office').on('change', function (event) {
// 			$("#district_officehideOrShowId").addClass("hide");
// 			$("#service_centrehideOrShowId").addClass("hide");
// 			$("#activity_centrehideOrShowId").addClass("hide");
// 			$("#production_divisionhideOrShowId").addClass("hide");
// 			$("#regional_officehideOrShowId").addClass("hide");
// 			let name = $(this).val();
// 			if (name == 'District Office') {
// 				$("#district_officehideOrShowId").removeClass("hide");
// 			} else if (name == "Service Centre") {
// 				$("#service_centrehideOrShowId").removeClass("hide");
// 			} else if (name == "Activity Centre") {
// 				$("#activity_centrehideOrShowId").removeClass("hide");
// 			} else if (name == "Production Division") {
// 				$("#production_divisionhideOrShowId").removeClass("hide");
// 			} else if (name == "Regional Office") {
// 				$("#regional_officehideOrShowId").removeClass("hide");
// 			}
// 		});
// 	},
// 	phoneCountryCode: function () {
// 		var input = document.querySelector("#Booking_editView_fieldName_phone"),
// 			errorMsg = document.querySelector("#phone_error-msg"),
// 			validMsg = document.querySelector("#phone_valid-msg");
// 		if (input) {
// 			$(document).ready(function () {
// 				$('#Booking_editView_fieldName_phone').attr('type', 'tel');
// 			});
// 			let isVaildMobilenumber = false;
// 			// Error messages based on the code returned from getValidationError
// 			var errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

// 			// Initialise plugin
// 			window.igiti = window.intlTelInput(input, {
// 				autoPlaceholder: "off",
// 				initialCountry: "",
// 				preferredCountries: ['in'],
// 				hiddenInput: "phone",
// 				separateDialCode: true,
// 				utilsScript: "layouts/v7/modules/Users/build/js/utils.js",
// 			});
// 			var reset = function () {
// 				input.classList.remove("error");
// 				errorMsg.innerHTML = "";
// 				errorMsg.classList.add("hide");
// 				validMsg.classList.add("hide");
// 			};

// 			// Validate on blur event
// 			input.addEventListener('blur', function () {
// 				reset();
// 				let num = window.igiti.getNumber(intlTelInputUtils.numberFormat.E164);
// 				if (input.value.trim()) {
// 					if (window.igiti.isValidNumber()) {
// 						isVaildMobilenumber = true;
// 						$('#HelpDesk_editView_fieldName_phone').val(num);
// 						validMsg.classList.remove("hide");
// 					} else {
// 						input.classList.add("error");
// 						var errorCode = window.igiti.getValidationError();
// 						errorMsg.innerHTML = errorMap[errorCode];
// 						errorMsg.classList.remove("hide");
// 						isVaildMobilenumber = false;
// 					}
// 				}
// 			});
// 		}
// 	},
// });


 
Vtiger_Edit_Js("Booking_Edit_Js", {}, {
 
    /**
     * Entry point for initializing custom logic on Booking Edit View
     */
    registerBasicEvents: function (container) {
        this._super(container);
        this.hide();                  // Manage rejection & cancellation reason visibility
        this.phoneCountryCode();      // Attach phone number country code validation
        this.myFunction();            // Show/hide fields based on office selection
        this.fixDatepickerOnValidation(); // Fix datepicker issues during validation
    },
 
    /**
     * Fixes datepicker issues when validation errors are present
     * Ensures that datepicker does not remain open during save/validation
     */
    fixDatepickerOnValidation: function() {
        var thisInstance = this;
 
        // Store original submit method
        var originalSubmit = thisInstance.submitForm;
 
        // Override submit to close all datepickers first
        thisInstance.submitForm = function(form) {
            try {
                jQuery('.dateField, .datefield, input[data-fieldtype="date"]').each(function() {
                    jQuery(this).datepicker('hide').blur();
                });
                jQuery('.ui-datepicker').hide();
                if (document.activeElement) {
                    document.activeElement.blur();
                }
            } catch(e) {}
            return originalSubmit.call(thisInstance, form);
        };
 
        // Force close datepicker when Save button clicked
        jQuery(document).off('click', 'button[name="saveButton"]').on('click', 'button[name="saveButton"]', function() {
            jQuery('.ui-datepicker').hide();
            jQuery('.dateField, .datefield, input[data-fieldtype="date"]').datepicker('hide').blur();
        });
 
        // Prevent datepicker from opening when errors are visible
        jQuery(document).on('focusin', '.dateField, .datefield, input[data-fieldtype="date"]', function(e) {
            var $field = jQuery(this);
            setTimeout(function() {
                if (
                    jQuery('.formError:visible').length > 0 ||
                    jQuery('.input-error:visible').length > 0 ||
                    jQuery('[aria-invalid="true"]').length > 0
                ) {
                    $field.datepicker('hide');
                    jQuery('.ui-datepicker').hide();
                    $field.blur();
                    e.stopPropagation();
                    e.preventDefault();
                    return false;
                }
            }, 10);
        });
 
        // Observe DOM changes to auto-close datepicker when errors appear dynamically
        var observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.addedNodes.length > 0) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) {
                            if (jQuery(node).hasClass('formError') || jQuery(node).find('.formError').length > 0) {
                                jQuery('.ui-datepicker').hide();
                                jQuery('.dateField, .datefield, input[data-fieldtype="date"]').datepicker('hide').blur();
                            }
                        }
                    });
                }
            });
        });
 
        observer.observe(document.body, { childList: true, subtree: true });
    },
 
    /**
     * Handles rejection_reason and cancellation_reason field visibility
     * based on booking_approval_status value
     */
    hide: function () {
        // Hide both fields initially
        $("#Booking_editView_fieldName_rejection_reason").closest("tr").addClass("hide");
        $("#Booking_editView_fieldName_cancellation_reason").closest("tr").addClass("hide");
 
        // Listen for status change
        $('select[name="booking_approval_status"]').on('change', function () {
            var statusValue = this.value;
 
            // Toggle rejection reason
            if (statusValue == "Rejected") {
                $("#Booking_editView_fieldName_rejection_reason").closest("tr").removeClass("hide");
            } else {
                $("#Booking_editView_fieldName_rejection_reason").closest("tr").addClass("hide");
            }
 
            // Toggle cancellation reason
            if (statusValue == "Cancelled") {
                $("#Booking_editView_fieldName_cancellation_reason").closest("tr").removeClass("hide");
            } else {
                $("#Booking_editView_fieldName_cancellation_reason").closest("tr").addClass("hide");
            }
        });
 
        // Initialize visibility for current value
        var currentStatus = $('select[name="booking_approval_status"]').val();
        if (currentStatus == "Rejected") {
            $("#Booking_editView_fieldName_rejection_reason").closest("tr").removeClass("hide");
        }
        if (currentStatus == "Cancelled") {
            $("#Booking_editView_fieldName_cancellation_reason").closest("tr").removeClass("hide");
        }
    },
 
    /**
     * Show/hide specific office-related fields based on office selection
     */
    myFunction: function () {
        // Hide all office sections initially
        $("#district_officehideOrShowId, #service_centrehideOrShowId, #activity_centrehideOrShowId, #production_divisionhideOrShowId, #regional_officehideOrShowId").addClass("hide");
 
        // Show based on current selection
        let officeVal = $('select[name="office"]').val();
        this.toggleOfficeSection(officeVal);
 
        // Listen for office field change
        jQuery('.office').on('change', function () {
            let name = $(this).val();
            $("#district_officehideOrShowId, #service_centrehideOrShowId, #activity_centrehideOrShowId, #production_divisionhideOrShowId, #regional_officehideOrShowId").addClass("hide");
            Booking_Edit_Js.prototype.toggleOfficeSection(name);
        });
    },
 
    /**
     * Utility: toggle office section visibility
     */
    toggleOfficeSection: function(name) {
        if (name == 'District Office') $("#district_officehideOrShowId").removeClass("hide");
        else if (name == "Service Centre") $("#service_centrehideOrShowId").removeClass("hide");
        else if (name == "Activity Centre") $("#activity_centrehideOrShowId").removeClass("hide");
        else if (name == "Production Division") $("#production_divisionhideOrShowId").removeClass("hide");
        else if (name == "Regional Office") $("#regional_officehideOrShowId").removeClass("hide");
    },
 
    /**
     * Phone number validation with country code selector
     * Uses intlTelInput plugin
     */
    phoneCountryCode: function () {
        var input = document.querySelector("#Booking_editView_fieldName_phone"),
            errorMsg = document.querySelector("#phone_error-msg"),
            validMsg = document.querySelector("#phone_valid-msg");
 
        if (input) {
            $(document).ready(function () {
                $('#Booking_editView_fieldName_phone').attr('type', 'tel');
            });
 
            let isVaildMobilenumber = false;
 
            // Error messages mapping
            var errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];
 
            // Initialize intlTelInput plugin
            window.igiti = window.intlTelInput(input, {
                autoPlaceholder: "off",
                initialCountry: "",
                preferredCountries: ['in'],
                hiddenInput: "phone",
                separateDialCode: true,
                utilsScript: "layouts/v7/modules/Users/build/js/utils.js",
            });
 
            // Reset function
            var reset = function () {
                input.classList.remove("error");
                errorMsg.innerHTML = "";
                errorMsg.classList.add("hide");
                validMsg.classList.add("hide");
            };
 
            // Validate on blur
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
    },
});