$(document).ready(function() {
    $(document).on('click','.btn-clear-logs',function() {
        var path=$(this).data('url');
        var dlg = confirm('Log kayıtlarını silmek istiyormusunuz ?');
        if (dlg==true) {
            $.post(path)
                .done(function(msg) {
                if (msg.status==true) { 
                    alert(msg.message);
                    window.location.reload();
                } else{
                    alert(msg.message);
                }
                })
                .fail(function(xhr, status, error) {alert(xhr.responseText)});

            }
        });
});