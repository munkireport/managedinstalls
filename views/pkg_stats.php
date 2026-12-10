<?php $this->view('partials/head', array('scripts' => array("clients/client_list.js"))); ?>

<div class="container">
  <div class="row">
    <div class="col-lg-12">
      <h3><i class="fa fa-boxes-packing"></i> <span data-i18n="managedinstalls.installratio_report"></span> <span id="total-count" class='label label-primary'>…</span></h3>
      <table id="pkg-stats-table" class="table table-striped">
        <thead>
          <tr>
            <th data-i18n="name"></th>
            <th data-i18n="version"></th>
            <th data-i18n="displayname"></th>
            <th data-i18n="ratio"></th>
            <th data-i18n="installed"></th>
            <th data-i18n="pending"></th>
            <th data-i18n="failed"></th>
          </tr>
        </thead>
        <tbody>
        </tbody>
      </table>
    </div> <!-- /span 12 -->
  </div> <!-- /row -->
</div>  <!-- /container -->

<script>

$(document).on('appReady', function(e, lang) {
    $.getJSON(appUrl + '/module/managedinstalls/get_pkg_stats/', function(data){

        var dataSet = [],
            displayNames = {},
            linkUrl = appUrl + '/module/managedinstalls/listing/';

        $.each(data, function(index, val){
            if(val.name){
                var displayname = (val.display_name || val.name),
                    installed = +val.installed || 0,
                    pending = +val.pending_install || 0,
                    failed = +val.install_failed || 0,
                    total = installed + pending + failed,
                    pct = total ? Math.round((total - pending - failed)/total * 100) : 0;
                dataSet.push([
                    val.name,
                    val.version || '',
                    displayname,
                    pct + '%',
                    installed,
                    pending,
                    failed
                ])
            }
        });

        // Initialize datatables
        $('#pkg-stats-table tbody').empty();
        $('#pkg-stats-table').dataTable({
            data: dataSet,
            serverSide: false,
            deferRender: true,
            order: [0,'asc'],
            columnDefs: [{ targets: '_all', render: $.fn.dataTable.render.text() }],
            createdRow: function( nRow, aData, iDataIndex ) {
                var name = aData[0],
                    version = aData[1],
                    displayname = aData[2];
                $('td:eq(0)', nRow).empty().append(
                    $('<a>').attr('href', linkUrl + encodeURIComponent(name)).text(name)
                );
                $('td:eq(1)', nRow).empty().append(
                    $('<a>').attr('href', linkUrl + encodeURIComponent(name) + '/' + encodeURIComponent(version)).text(version)
                );
                // Local app icons (custom.js). Keep aData plain text for search/sort.
                if (typeof mr.appIcon === 'function' && mr.appIconsEnabled()) {
                    $('td:eq(2)', nRow).empty().append(mr.appIcon(name, displayname));
                }
            },
            drawCallback: function( oSettings ) {
                $('#total-count').html(oSettings.fnRecordsTotal());
            }
        });
    });
});

</script>

<?php $this->view('partials/foot'); ?>
