// Vtiger_Detail_Js("Poll_Detail_Js", {
// 	approveOrReject: function (url, acpStatus) {

//     if (acpStatus === 'Like') {
//         app.request.post({ url: url }).then(
//             function (error, data) {
//                 if (!error) {
//                     let likeBtn = jQuery('.like-button'); // Target the like button
//                     let likeCount = parseInt(likeBtn.text().match(/\d+/)) || 0;
//                     likeBtn.text('Like 👍 ' + (likeCount + 1)); // Update UI
//                     app.helper.showSuccessNotification({ message: data.message });
//                     location.reload();
//                 } else {
//                     app.helper.showErrorNotification({ message: error.message });
//                 }
//             }
//         );
//     }
// }

// }, {});




Vtiger_Detail_Js("Poll_Detail_Js", {}, {

	approveOrReject: function (url, acpStatus) {
		if (acpStatus === 'Like') {
			app.request.post({ url: url }).then(
				function (error, data) {
					if (!error) {
						let likeBtn = jQuery('.like-button'); // Target the like button
						let likeCount = parseInt(likeBtn.text().match(/\d+/)) || 0;
						likeBtn.text('Like 👍 ' + (likeCount + 1)); // Update UI
						app.helper.showSuccessNotification({ message: data.message });
						location.reload();
					} else {
						app.helper.showErrorNotification({ message: error.message });
					}
				}
			);
		}
	},

	getDeleteMessageKey: function () {
		return 'LBL_RELATED_RECORD_DELETE_CONFIRMATION';
	},

	registerEvents: function () {
		this._super(); 
		jQuery(document).ready(function () {
			jQuery('ul.nav.nav-tabs li a[href*="summary"]').closest('li').hide();
			jQuery('.summaryViewContainer').hide();
		});
	}
});
