Vtiger_Detail_Js("Booking_Detail_Js", {
	approveOrReject: function (url, acpStatus) {

		if (acpStatus == 'Rejected') {
			let confMsg = "Do You Really Want To Reject this Booking? ";
			app.helper.showConfirmationBox({ 'message': confMsg }).then(function (e) {
				var data = {
					'module': 'Booking',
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
								url = url + '&rejectionReason=' + encodeURIComponent(encodeURIComponent(params.rejectionReason));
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
				'module': 'Booking',
				'action': 'HasLinkedFnAndMob',
				'record': this.getRecordId()
			};
			app.request.post({ "data": data }).then(
				function (error, data) {
					if (!error) {
						let confMsg = "Do You Really Want To Accept this Bookinger ? </br>" +
							" * Please Make Sure User Has Correct Login PlatForms </br>";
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
	confirmOrCancel: function (url, confStatus) {
  	  if (confStatus == 'Cancelled') {
        	let confMsg = "Do You Really Want To Cancel this Booking? ";
        	app.helper.showConfirmationBox({ 'message': confMsg }).then(function (e) {
            	console.log("Showing cancellation form");
            	var data = {
               		'module': 'Booking',
                	'view': 'CancellationReason',
                	'mode': 'showCancellationReasonForm'
           	 };
            app.request.post({ "data": data }).then(function (err, res) {
                console.log("Form response received:", err, res);
                if (err === null) {
                    var cb = function (data) {
                        console.log("Modal callback triggered with data:", data);
                        var form = jQuery(data).find('#AddCancellationReason');
                        console.log("Form found:", form.length > 0);
                        
                        var params = {
                            submitHandler: function (form) {
                                console.log("Form submitted");
                                var params = jQuery(form).serializeFormData();
                                console.log("Form data:", params);
                                url = url + '&cancellationReason=' + encodeURIComponent(encodeURIComponent(params.cancellationReason));
                                url = url + '&confStatus=' + confStatus;
                                console.log("Request URL:", url);
                                
                                app.request.post({ url: url }).then(
                                    function (error, data) {
                                        console.log("Response received:", error, data);
                                        if (!error) {
                                            app.helper.hideModal();
                                            app.helper.showSuccessNotification({ message: data.message });
                                            location.reload();
                                        } else {
                                            app.helper.showErrorNotification({ message: error.message });
                                        }
                                    },
                                    function (error, err) {
                                        console.log("Error in request:", error, err);
                                    }
                                );
                            }
                        }
                        form.vtValidate(params);
                    }
                    app.helper.showModal(res, { "cb": cb });
                } else {
                    console.log("Error fetching form:", err);
                }
            });
        });
    }else {
			let confMsg = "Do You Really Want To Confirm this Booking? ";
			app.helper.showConfirmationBox({ 'message': confMsg }).then(function (e) {
				url = url + '&confStatus=' + confStatus;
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
						// Error handling
					}
				);
			});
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
}, {});