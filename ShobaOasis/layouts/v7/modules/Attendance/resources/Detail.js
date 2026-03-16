Vtiger_Detail_Js("Attendance_Detail_Js", {}, {
    
    init: function() {
        this._super();
        this.initializeAttendanceCalculations();
    },
    
    initializeAttendanceCalculations: function() {
        var self = this;
        
        // Auto-refresh calculations every 5 minutes
        setInterval(function() {
            self.refreshAttendanceCalculations();
        }, 300000); // 5 minutes
        
        // Add refresh button
        this.addRefreshButton();
    },
    
    addRefreshButton: function() {
        var self = this;
        var refreshButton = '<button type="button" class="btn btn-sm btn-default" id="refreshAttendanceCalc">' +
                           '<i class="fa fa-refresh"></i> Refresh Calculations</button>';
        
        // Add to detail view actions
        jQuery('.detailViewTitle').after('<div class="pull-right">' + refreshButton + '</div>');
        
        // Bind click event
        jQuery('#refreshAttendanceCalc').on('click', function() {
            self.refreshAttendanceCalculations();
        });
    },
    
    refreshAttendanceCalculations: function() {
        var self = this;
        var recordId = this.getRecordId();
        
        var params = {
            'module': 'Attendance',
            'action': 'GetAttendanceCalculations',
            'record': recordId
        };
        
        app.request.post({
            data: params
        }).then(function(error, data) {
            if (error == null && data) {
                self.updateCalculationFields(data);
                Vtiger_Helper_Js.showPnotify({
                    text: 'Attendance calculations updated successfully',
                    type: 'success'
                });
            } else {
                Vtiger_Helper_Js.showPnotify({
                    text: 'Error updating calculations',
                    type: 'error'
                });
            }
        });
    },
    
    updateCalculationFields: function(data) {
        jQuery('#attendance_total_break_hours').text(data.total_break_hours || '00:00:00');
        jQuery('#attendance_total_worked_hours').text(data.total_worked_hours || '00:00:00');
        jQuery('#attendance_break_count').text(data.break_count || '0');
        jQuery('#attendance_efficiency').text(data.efficiency || '0%');
    }
});