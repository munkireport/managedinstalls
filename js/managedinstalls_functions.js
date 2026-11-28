// Global object to hold the variables
var managedInstallsVariables = {
    pkgName: '',
    pkgVersion: ''
}

// Init function
var initializeManagedInstalls = function(pkgName, pkgVersion){
    // Save the variables to the global space so the filter can use them
    managedInstallsVariables.pkgName = decodeURIComponent(pkgName);
    managedInstallsVariables.pkgVersion = decodeURIComponent(pkgVersion);
    if(pkgName){
        var titleText = managedInstallsVariables.pkgName;
        if(pkgVersion){
            titleText = managedInstallsVariables.pkgName + ' ('+managedInstallsVariables.pkgVersion+')';
        }
        var $title = $('h3>span:first');
        // Local app icon on filtered listing heading (e.g. …/listing/GoogleChrome)
        if (typeof mr.appIcon === 'function' && mr.appIconsEnabled()) {
            $title.empty().append(
                mr.appIcon(managedInstallsVariables.pkgName, managedInstallsVariables.pkgName, titleText)
            );
        } else {
            $title.text(titleText);
        }
    }
}

// Filters
var managedInstallsFilter = function(colNumber, d){

    // Add where array to filter the results
    d.where = [];

    if(managedInstallsVariables.pkgName){
        d.where.push({
            table: 'managedinstalls',
            column: 'name',
            value: managedInstallsVariables.pkgName
        });

        if(managedInstallsVariables.pkgVersion){
            d.where.push({
                table: 'managedinstalls',
                column: 'version',
                value: managedInstallsVariables.pkgVersion
            });
        }
    }
}

// Formatters
var managedInstallStatus = function(colNumber, row){
    // Show label depending on status
    var col = $('td:eq('+colNumber+')', row),
        status = col.text();
    if(mr.statusFormat[status]){
        status = '<span class = "label label-'+mr.statusFormat[status].type+'">'+status.charAt(0).toUpperCase() + status.slice(1).replace("_i", ' I').replace("_s", ' S').replace("_r", ' R').replace("_f", ' F')+'</span>'
    }
    col.html(status)
}

var format_managedinstalls_yes_no = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    colvar = colvar == '0' ? '<span class="label label-info">'+i18n.t('No')+'</span>' :
    colvar = (colvar == '1' ? '<span class="label label-success">'+i18n.t('Yes')+'</span>' : colvar)
    col.html(colvar)
}

// Local app icons (custom.js). Name is the previous column in managed_installs_listing.
var managedInstallAppIcon = function(colNumber, row){
    if (typeof mr.appIcon !== 'function' || !mr.appIconsEnabled()) {
        return;
    }
    var col = $('td:eq('+colNumber+')', row),
        displayName = col.text(),
        name = $('td:eq('+(colNumber - 1)+')', row).text();
    col.empty().append(mr.appIcon(name, displayName));
}
