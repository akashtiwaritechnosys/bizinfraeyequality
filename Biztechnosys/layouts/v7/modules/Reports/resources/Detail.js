Vtiger_Detail_Js("Reports_Detail_Js",{},{
	advanceFilterInstance : false,
	detailViewContentHolder : false,
	HeaderContentsHolder : false, 
	
	detailViewForm : false,
	getForm : function() {
		if(this.detailViewForm == false) {
			this.detailViewForm = jQuery('form#detailView');
		}
	},
	
	getRecordId : function(){
		return app.getRecordId();
	},
	
	getContentHolder : function() {
		if(this.detailViewContentHolder == false) {
			this.detailViewContentHolder = jQuery('div.editViewPageDiv');
		}
		return this.detailViewContentHolder;
	},
	
	getHeaderContentsHolder : function(){
		if(this.HeaderContentsHolder == false) {
			this.HeaderContentsHolder = jQuery('div.reportsDetailHeader ');
		}
		return this.HeaderContentsHolder;
	},
	
	calculateValues : function(){
		//handled advanced filters saved values.
		var advfilterlist = this.advanceFilterInstance.getValues();
		return JSON.stringify(advfilterlist);
	},
	
	// Enhanced Excel Export Function
	ExportToExcel : function(type, fn, dl) {
		// Load XLSX library if not already loaded
		if (typeof XLSX === 'undefined') {
			var script = document.createElement('script');
			script.src = 'https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js';
			script.onload = function() {
				// Call the function again after library loads
				this.ExportToExcel(type, fn, dl);
			}.bind(this);
			document.head.appendChild(script);
			return;
		}
		
		var elt = document.getElementById('reportDetails') || document.querySelector('table.table');
		if (!elt) {
			alert('Report table not found');
			return;
		}
		
		var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });
		var ws = wb.Sheets["sheet1"];
		
		// Get the range of the worksheet
		var range = XLSX.utils.decode_range(ws['!ref']);
		
		// Function to convert time string to minutes
		function timeToMinutes(timeStr) {
			if (!timeStr || timeStr === '' || timeStr === '00:00:00') return 0;
			var parts = timeStr.split(':');
			return parseInt(parts[0]) * 60 + parseInt(parts[1]);
		}
		
		// Function to convert minutes to time string
		function minutesToTime(minutes) {
			if (minutes === 0) return '00:00:00';
			var hours = Math.floor(minutes / 60);
			var mins = minutes % 60;
			return String(hours).padStart(2, '0') + ':' + String(mins).padStart(2, '0') + ':00';
		}
		
		// Function to calculate break duration
		function calculateBreakDuration(breakOut, breakIn) {
			if (!breakOut || !breakIn) return 0;
			var breakOutMinutes = timeToMinutes(breakOut);
			var breakInMinutes = timeToMinutes(breakIn);
			return breakInMinutes - breakOutMinutes;
		}
		
		// Function to calculate total worked hours
		function calculateWorkedHours(signIn, breakOut, breakIn, signOut) {
			if (!signIn || !signOut) return 0;
			
			var signInMinutes = timeToMinutes(signIn);
			var signOutMinutes = timeToMinutes(signOut);
			var totalMinutes = signOutMinutes - signInMinutes;
			
			// Subtract break time if available
			if (breakOut && breakIn) {
				var breakDuration = calculateBreakDuration(breakOut, breakIn);
				totalMinutes -= breakDuration;
			}
			
			return Math.max(0, totalMinutes);
		}
		
		// Process data to merge cells and calculate break hours
		var processedData = {};
		
		// Find column indices based on headers
		var headerRow = 0;
		var employeeCol = -1, dateCol = -1, signInCol = -1, breakOutCol = -1, breakInCol = -1, signOutCol = -1;
		
		for (var C = range.s.c; C <= range.e.c; ++C) {
			var headerCell = ws[XLSX.utils.encode_cell({r: headerRow, c: C})];
			if (headerCell && headerCell.v) {
				var header = headerCell.v.toString().toLowerCase();
				if (header.includes('employee') || header.includes('name')) employeeCol = C;
				else if (header.includes('date')) dateCol = C;
				else if (header.includes('sign in') || header.includes('in time')) signInCol = C;
				else if (header.includes('break out') || header.includes('out time')) breakOutCol = C;
				else if (header.includes('break in') || header.includes('in time')) breakInCol = C;
				else if (header.includes('sign out') || header.includes('out time')) signOutCol = C;
			}
		}
		
		// Collect all data by employee
		for (var R = range.s.r + 1; R <= range.e.r; ++R) {
			var employeeCell = employeeCol >= 0 ? ws[XLSX.utils.encode_cell({r: R, c: employeeCol})] : null;
			var dateCell = dateCol >= 0 ? ws[XLSX.utils.encode_cell({r: R, c: dateCol})] : null;
			var signInCell = signInCol >= 0 ? ws[XLSX.utils.encode_cell({r: R, c: signInCol})] : null;
			var breakOutCell = breakOutCol >= 0 ? ws[XLSX.utils.encode_cell({r: R, c: breakOutCol})] : null;
			var breakInCell = breakInCol >= 0 ? ws[XLSX.utils.encode_cell({r: R, c: breakInCol})] : null;
			var signOutCell = signOutCol >= 0 ? ws[XLSX.utils.encode_cell({r: R, c: signOutCol})] : null;
			
			if (employeeCell && dateCell) {
				var employeeName = employeeCell.v;
				var date = dateCell.v;
				var key = employeeName + '_' + date;
				
				if (!processedData[key]) {
					processedData[key] = {
						employee: employeeName,
						date: date,
						signIn: signInCell ? signInCell.v : '',
						breakOut: breakOutCell ? breakOutCell.v : '',
						breakIn: breakInCell ? breakInCell.v : '',
						signOut: signOutCell ? signOutCell.v : '',
						breakDurations: [],
						totalBreakMinutes: 0
					};
				}
				
				// Calculate break duration for this entry
				var breakDuration = calculateBreakDuration(
					breakOutCell ? breakOutCell.v : '',
					breakInCell ? breakInCell.v : ''
				);
				
				if (breakDuration > 0) {
					processedData[key].breakDurations.push(breakDuration);
					processedData[key].totalBreakMinutes += breakDuration;
				}
				
				// Update sign out time if this is the last entry
				if (signOutCell && signOutCell.v) {
					processedData[key].signOut = signOutCell.v;
				}
			}
		}
		
		// Create new worksheet with merged data
		var newWs = {};
		var newRange = {s: {c: 0, r: 0}, e: {c: 8, r: 0}};
		
		// Set headers
		var headers = ['Employee ID', 'Employee', 'Date', 'Sign In', 'Break Out', 'Break In', 'Sign Out', 'Total Break Hours', 'Total Worked Hours'];
		for (var i = 0; i < headers.length; i++) {
			newWs[XLSX.utils.encode_cell({r: 0, c: i})] = {v: headers[i], t: 's'};
		}
		
		// Add processed data
		var rowIndex = 1;
		Object.keys(processedData).forEach(function(key) {
			var data = processedData[key];
			
			// Calculate total worked hours
			var totalWorkedMinutes = calculateWorkedHours(
				data.signIn,
				data.breakOut,
				data.breakIn,
				data.signOut
			);
			
			// Add row data
			newWs[XLSX.utils.encode_cell({r: rowIndex, c: 0})] = {v: 'AT' + (rowIndex + 523), t: 's'};
			newWs[XLSX.utils.encode_cell({r: rowIndex, c: 1})] = {v: data.employee, t: 's'};
			newWs[XLSX.utils.encode_cell({r: rowIndex, c: 2})] = {v: data.date, t: 's'};
			newWs[XLSX.utils.encode_cell({r: rowIndex, c: 3})] = {v: data.signIn, t: 's'};
			newWs[XLSX.utils.encode_cell({r: rowIndex, c: 4})] = {v: data.breakOut, t: 's'};
			newWs[XLSX.utils.encode_cell({r: rowIndex, c: 5})] = {v: data.breakIn, t: 's'};
			newWs[XLSX.utils.encode_cell({r: rowIndex, c: 6})] = {v: data.signOut, t: 's'};
			newWs[XLSX.utils.encode_cell({r: rowIndex, c: 7})] = {v: minutesToTime(data.totalBreakMinutes), t: 's'};
			newWs[XLSX.utils.encode_cell({r: rowIndex, c: 8})] = {v: minutesToTime(totalWorkedMinutes), t: 's'};
			
			rowIndex++;
		});
		
		// Update range
		newRange.e.r = rowIndex - 1;
		newWs['!ref'] = XLSX.utils.encode_range(newRange);
		
		// Replace the original worksheet
		wb.Sheets["sheet1"] = newWs;
		
		return dl ?
			XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }) :
			XLSX.writeFile(wb, fn || ('AttendanceReport_' + new Date().toISOString().slice(0,10) + '.' + (type || 'xlsx')));
	},
		
	registerSaveOrGenerateReportEvent : function(){
		var thisInstance = this;
		jQuery('.generateReport').on('click',function(e){
            e.preventDefault();
			var advFilterCondition = thisInstance.calculateValues();
            var recordId = thisInstance.getRecordId();
            var currentMode = jQuery(e.currentTarget).data('mode');
            var postData = {
                'advanced_filter': advFilterCondition,
                'record' : recordId,
                'view' : "SaveAjax",
                'module' : app.getModuleName(),
                'mode' : currentMode
            };
			app.helper.showProgress();
			app.request.post({data:postData}).then(
				function(error,data){
					app.helper.hideProgress();
					thisInstance.getContentHolder().find('#reportContentsDiv').html(data);
                    if(currentMode == 'save') jQuery('.reportActionButtons').addClass('hide');

					// To get total records count
					var count  = parseInt(jQuery('#updatedCount').val());
					thisInstance.generateReportCount(count);
				}
			);
		});
	},
	
    registerEventsForActions : function() {
      var thisInstance = this;
      jQuery('.reportActions').click(function(e){
        var element = jQuery(e.currentTarget); 
        var href = element.data('href');
        var type = element.attr("name");
        var advFilterCondition = thisInstance.calculateValues();
        var headerContainer = thisInstance.getHeaderContentsHolder();
        
        // Handle Enhanced Excel Export
        if(type.indexOf("Excel") != -1 && type.indexOf("Enhanced") != -1) {
            thisInstance.ExportToExcel('xlsx');
            return;
        }
        
        if(type.indexOf("Print") != -1){
            var newEle = '<form action='+href+' method="POST" target="_blank">\n\
                    <input type = "hidden" name ="'+csrfMagicName+'"  value=\''+csrfMagicToken+'\'>\n\
                    <input type="hidden" value="" name="advanced_filter" id="advanced_filter" /></form>';
        }else{
            newEle = '<form action='+href+' method="POST">\n\
                    <input type = "hidden" name ="'+csrfMagicName+'"  value=\''+csrfMagicToken+'\'>\n\
                    <input type="hidden" value="" name="advanced_filter" id="advanced_filter" /></form>';
        }
        var ele = jQuery(newEle); 
        var form = ele.appendTo(headerContainer);
        form.find('#advanced_filter').val(advFilterCondition);
        form.submit();
      })  
    },
    
    generateReportCount : function(count){
      var thisInstance = this;  
      var advFilterCondition = thisInstance.calculateValues();
      var recordId = thisInstance.getRecordId();
      
      var reportLimit = parseInt(jQuery("#reportLimit").val());
      
        if(count < reportLimit){
            jQuery('#countValue').text(count);
            jQuery('#moreRecordsText').addClass('hide');
        }else{        
            jQuery('#countValue').html('<img src="layouts/v7/skins/images/loading.gif">');
            var params = {
                'module' : app.getModuleName(),
                'advanced_filter': advFilterCondition,
                'record' : recordId,
                'action' : "DetailAjax",
                'mode': "getRecordsCount"
            };
            jQuery('.generateReport').attr("disabled","disabled");
            app.request.post({data:params}).then(
                function(error,data){
                    jQuery('.generateReport').removeAttr("disabled");
                    var count = parseInt(data);
                    jQuery('#countValue').text(count);
                    if(count > reportLimit)
                        jQuery('#moreRecordsText').removeClass('hide');
                    else
                        jQuery('#moreRecordsText').addClass('hide');
                }
            );
        }
    },
	
	registerConditionBlockChangeEvent : function() {
		jQuery('.reportsDetailHeader').find('#groupbyfield,#datafields,[name="columnname"],[name="comparator"]').on('change', function() {
			jQuery('.reportActionButtons').removeClass('hide');
		});
		jQuery('.fieldUiHolder').find('[data-value="value"]').on('change input', function() {
			jQuery('.reportActionButtons').removeClass('hide');
		});
		jQuery('.deleteCondition').on('click', function() {
			jQuery('.reportActionButtons').removeClass('hide');
		});
		jQuery(document).on('datepicker-change', function() {
			jQuery('.reportActionButtons').removeClass('hide');
		});
	},
	
	registerEventForModifyCondition : function() {
		jQuery('button[name=modify_condition]').on('click', function(e) {
			var icon =  jQuery(e.currentTarget).find('i');
			var isClassExist = jQuery(icon).hasClass('fa-chevron-right');
			if(isClassExist) {
				jQuery(e.currentTarget).find('i').removeClass('fa-chevron-right').addClass('fa-chevron-down');
				jQuery('#filterContainer').removeClass('hide').show('slow');
			} else {
				jQuery(e.currentTarget).find('i').removeClass('fa-chevron-down').addClass('fa-chevron-right');
				jQuery('#filterContainer').addClass('hide').hide('slow');
			}
			return false;
		});
	},
	
    registerOnlyAllUsersInSharedList : function(){
        var self = this;
        jQuery('#memberList').on('change',function(e){
            var element = jQuery(e.currentTarget);
            if(self.isAllUsersSelected()){
                element.find('option').not('[value="All::Users"]').prop('disabled',true);
                element.select2('val',['All::Users']);
                element.select2('close');
            }else{
                element.find('option').removeProp('disabled');
            }
        });
    },

    isAllUsersSelected : function() {
        var memberList = jQuery('#memberList').val();
        return (memberList != null && (memberList.indexOf('All::Users') != -1)) ? true : false
    },
    
	registerEvents : function(){
		this.registerSaveOrGenerateReportEvent();
        this.registerEventsForActions();
		var container = this.getContentHolder();
		this.advanceFilterInstance = Vtiger_AdvanceFilter_Js.getInstance(jQuery('.filterContainer',container));
        this.generateReportCount(parseInt(jQuery("#countValue").text()));
		this.registerConditionBlockChangeEvent();
		this.registerEventForModifyCondition();
        this.registerOnlyAllUsersInSharedList();
	}
});