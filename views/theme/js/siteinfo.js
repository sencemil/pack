$(document).ready(function() {
    $(document).on('click','#fotografSecBtn',function() {
        $('#loadPhotoPerson').modal('show');
    });

    $(document).on('click','#uploadPersonPhoto',function() {
        let fileUpload = $("#photoUpload")[0];
        if (typeof (FileReader) != "undefined") {
            let reader = new FileReader();
            reader.onload = function (e) {
                $('.load-photo-pbar').show();
                const getBase64StringFromDataURL = (dataURL) =>
                    dataURL.replace('data:', '').replace(/^.+,/, '');
                const base64 = getBase64StringFromDataURL(e.target.result);
                let fileName = fileUpload.files[0].name,
                    fileData = base64;
                    url=$('.load-photo-pbar').data("url");
                $.post(url, {fileName:fileName,fileData:fileData})
                    .done(function(msg){
                        if (msg.status==true) {
                            $('#loadPhotoPerson').modal('hide');
                            $('.site_logo').val(fileName);
                            alert('Fotoğraf yükleme tamamlandı.');
                        }
                    })  
            }
            reader.readAsDataURL(fileUpload.files[0]);
        }
    });

    $('.ins-select').click( function () {
        var selected = $("select.image-picker").val();
        $('.site_logo').val(selected);
        $('#galleryModal').fadeToggle('fast','linear');
        $('#galleryModal').modal('toggle');
    });

    $(document).on('click','.e1_stt',function(e){
        e.preventDefault;
        var p1=$('.eposta').val();
        if (p1=='') {
            $(this).attr('checked',false);
        } else {
            $(this).attr('checked',true);
        }
    });
    
    $(document).on('click','.e2_stt',function(e){
        console.log('clicked');
        e.preventDefault;
        var p1=$('.eposta2').val();
        if (p1=='') {
            $(this).attr('checked',false);
        } else {
            $(this).attr('checked',true);
        }
    });
    
    $(document).on('click','.e3_stt',function(e){
        e.preventDefault;
        var p1=$('.eposta3').val();
        if (p1=='') {
            $(this).attr('checked',false);
        } else {
            $(this).attr('checked',true);
        }
    });

    $(document).on('click','.e4_stt',function(e){
        e.preventDefault;
        var p1=$('.eposta4').val();
        if (p1=='') {
            $(this).attr('checked',false);
        } else {
            $(this).attr('checked',true);
        }
    });

    $.validator.setDefaults({
        highlight : function(element) {
            $(element)
                .closest('.form-control')
                .addClass('is-invalid');
        },
        unhighlight : function(element) {
            $(element)
                .closest('.form-control')
                .addClass('is-valid')
                .removeClass('is-invalid');
        }
    });
    $("form[name='siteinfo-form']").validate({
        rules: {
            def_ad : "required",
            site_head_logo : "required"
        },
        messages: {
            def_ad: "Lütfen bir site başlığı giriniz.",
            site_head_logo : "Lütfen bir fotoğraf seçiniz."
        },
        submitHandler: function(form,event) {
            //form.submit();
            event.preventDefault();
            const actionUrl = $('#siteForm').attr('action');
            console.log(actionUrl);
            var formData = {};
            $.each($(form).serializeArray(), function() {
                formData[this.name] = this.value;
            });

            $.post( actionUrl,{request:JSON.stringify(formData)})
                .done(function(msg) {
                    if (msg.status==true) {
                       alert('Site Bilgi kaydı oluşturuldu.');                    
                    } else {
                        console.log(msg);
                    }
                })
                .fail(function(xhr, status, error) {alert(xhr.responseText)});
        }
      });
});
