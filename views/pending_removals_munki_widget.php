<div class="col-lg-4 col-md-6">
    <div class="panel panel-default" id="pending-removals-munki-widget">
        <div class="panel-heading" data-container="body" data-i18n="[title]managedinstalls.widget.pending_removals_munki.tooltip">
            <h3 class="panel-title"><i class="fa fa-shopping-cart"></i>
                <span data-i18n="managedinstalls.widget.pending_removals_munki.title"></span>
                <list-link data-url="/module/managedinstalls/listing/#pending_removal"></list-link>
            </h3>
        </div>
        <div class="list-group scroll-box"></div>
    </div><!-- /panel -->
</div><!-- /col -->

<script>

$(document).on('appUpdate', function(e, lang) {
    $.getJSON( appUrl + '/module/managedinstalls/get_pending_removals/munki', function( data ) {

        var box = $('#pending-removals-munki-widget div.scroll-box').empty();

        if(data.length){
            $.each(data, function(i,d){
                var url = appUrl+'/module/managedinstalls/listing/'+encodeURIComponent(d.name)+'#pending_removal',
                    display_name = d.display_name || d.name,
                    $a = $('<a>').attr('href', url).addClass('list-group-item');

                // Name + version in one label so they share a baseline (version
                // as a sibling text node sits low next to .mr-app-icon-label).
                var label = display_name + ' ' + d.version;
                if (typeof mr.appIcon === 'function' && mr.appIconsEnabled()) {
                    $a.append(mr.appIcon(d.name, display_name, label));
                } else {
                    $a.append(document.createTextNode(label));
                }
                $a.append($('<span class="badge pull-right">').text(d.count));
                box.append($a);
            });
        }
        else{
            box.append('<span class="list-group-item">'+i18n.t('managedinstalls.no_updates_pending')+'</span>');
        }
    });
});
</script>
