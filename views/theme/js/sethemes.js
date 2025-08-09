$(document).ready(function(){
    const storedTheme = $('html').attr('data-bs-theme');
    if (storedTheme=='light') {$('.dark-checked').hide()}
    if (storedTheme=='dark') {$('.light-checked').hide()}
    $(document).on('click','.dark-theme',function(e){
        e.preventDefault();
        var path=$(this).attr("href");
        $.post( path, {theme:'dark'})
            .done(function(msg) {
            if (msg.status) {
                setTheme('dark');
                $('.dark-checked').show();
                $('.light-checked').hide();
            }
            })
            .fail(function(xhr, status, error) {alert(xhr.responseText)});
    });

    $(document).on('click','.light-theme',function(e){
        e.preventDefault();
        var path=$(this).attr("href");
        $.post( path, {theme:'light'})
            .done(function(msg) {
            if (msg.status) {
                setTheme('light');
                $('.dark-checked').hide();
                $('.light-checked').show();
            }
            })
            .fail(function(xhr, status, error) {alert(xhr.responseText)});
    });
});

function setTheme(theme) {
    if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
      document.documentElement.setAttribute('data-bs-theme', 'dark')
    } else {
      document.documentElement.setAttribute('data-bs-theme', theme)
    }
  }