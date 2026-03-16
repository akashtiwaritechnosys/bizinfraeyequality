Vtiger_Detail_Js("Patrolling_Detail_Js", {}, {

	getDeleteMessageKey : function() {
		return 'LBL_RELATED_RECORD_DELETE_CONFIRMATION';
	},

	registerEvents: function() {
		this._super(); 

		jQuery(document).ready(function () {
			jQuery('ul.nav.nav-tabs li a[href*="summary"]').closest('li').hide();

			jQuery('.summaryViewContainer').hide();
		});
	}
});
