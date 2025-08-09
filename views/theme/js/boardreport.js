$(document).ready(function() {
    
    $(document).on('click','.btn-day-process',function(){
        let url=$(this).data('url'),
            date = new Date(),
            wayDate=$('.termin-waybill-dates');
            wayDate.val(dateLocal(date));
        $.post(url)
        .done(function(msg){
            //console.log(msg);
            if (msg.status==true) {
                if (msg.waylist.length!=0) {
                    $('#compareWaybillExcel').modal('show');
                    let selectList=$('.waybill-select');
                        selectList.empty();
                    for(i=0;i<msg.waylist.length;i++) {
                        var val=msg.waylist[i];
                        let o = new Option(val.waybill_number, val.waybill_number);
                        selectList.append(o);
                    }
                    selectList.show();
                } else {
                    alert('Gün içerisinde kesilmiş irsaliye bulunamadı.');
                    $('#compareWaybillExcel').modal('show');
                    let selectList=$('.waybill-select');
                    selectList.empty();
                    selectList.hide();
                }
            } else {
                //Bla bla bla
            }
        })
        .fail(function(xhr, status, error) {alert(xhr.responseText)});
    });

    $(document).on('change','.termin-waybill-dates',function(){
        $(this).val(dateLocal($(this).val()));
        let url=$('.btn-day-process').data('url'),
            date=$(this).val();
        $.post(url,{wayDate:date})
            .done(function(msg){
                //console.log(msg);
                if (msg.status==true) {
                    if (msg.waylist.length!=0) {
                        let selectList=$('.waybill-select');
                            selectList.empty();
                        for(i=0;i<msg.waylist.length;i++) {
                            var val=msg.waylist[i].waybill_number;
                            console.log(val)
                            let o = new Option(val, val);
                            selectList.append(o);
                        }
                        selectList.show();
                    } else {
                        alert('Seçili tarihe ait kesilmiş irsaliye bulunamadı.');
                        let selectList=$('.waybill-select');
                        selectList.empty();
                        selectList.hide();
                    }
                }
            });
    });

    $(document).on('dblclick','.waybill-select',function(){
        $(".waybill-select option:selected").remove();
    });

    $(document).on("click", "#uploadExcel", function () {
        //Reference the FileUpload element.
        var fileUpload = $("#fileUploadExcel")[0];
        $('.pbar-wayExcel').show();
        //Validate whether File is valid Excel file.
        var regex = /^([a-zA-Z0-9\s_\\.\-:])+(.xls|.xlsx)$/;
        if (regex.test(fileUpload.value.toLowerCase())) {
            if (typeof (FileReader) != "undefined") {
                var reader = new FileReader();

                //For Browsers other than IE.
                if (reader.readAsBinaryString) {
                    reader.onload = function (e) {
                        DayOfProcess(e.target.result);
                    };
                    reader.readAsBinaryString(fileUpload.files[0]);
                } else {
                    //For IE Browser.
                    reader.onload = function (e) {
                        var data = "";
                        var bytes = new Uint8Array(e.target.result);
                        for (var i = 0; i < bytes.byteLength; i++) {
                            data += String.fromCharCode(bytes[i]);
                        }
                        DayOfProcess(data);
                    };
                    reader.readAsArrayBuffer(fileUpload.files[0]);
                }
            } else {
                alert("Browser HTML5 destekli değil.");
            }
        } else {
            alert("Excel çalışma kitabı yükleyiniz. (xlsx).");
        }
    });

    function DayOfProcess(data) {
        var workbook = XLSX.read(data, {
            type: 'binary'
        });
        var firstSheet = workbook.SheetNames[0];
        var excelRows = XLSX.utils.sheet_to_row_object_array(workbook.Sheets[firstSheet]);
        var firstValues=[];
        for (const [key, value] of Object.entries(excelRows)) {
            let stkod='';
            let adetler=[];
            const isNumeric = (string) => /^[+-]?\d+(\.\d+)?$/.test(string)
            for (const [isim,deger] of Object.entries(value)){
                if (isNumeric(deger)) {
                    adetler.push({'col':parseInt(deger)});
                    //adet+=parseInt(deger)
                } else {
                    stkod=deger;
                }
                var exrow= {
                    stkod:stkod,
                    adetler:adetler,
                }
            }
            firstValues.push(exrow);
        }
        $('.waybill-select').find('option').prop('selected',true);
        let url=$('.processWaybillExcel').data('url'),
            waybills=$('.waybill-select').val();
        $.post(url,{waybills:waybills})
        .done(function(msg){
            //console.log(msg);
            if (msg.status==true) {
                if (msg.listdata.length!=0) {
                    for (const [key, value] of Object.entries(msg.listdata)) {
                        for(var i = 0; i < firstValues.length; i++) {
                            if(firstValues[i].stkod == key){
                                var giden=parseInt(value);
                                var fark=0;
                                for(j=0;j<firstValues[i].adetler.length;j++){
                                    var bakiye=parseInt(firstValues[i].adetler[j].col);
                                    if ((bakiye>0) && (bakiye>=giden)) {
                                        fark=bakiye-giden;
                                        giden=0;
                                        firstValues[i].adetler[j].col=fark;
                                    }
                                    if ((bakiye>0) && (bakiye<giden)) {
                                        fark=giden-bakiye;
                                        giden=giden-bakiye;
                                        firstValues[i].adetler[j].col=0;
                                    }
                                }
                            }      
                        }  
                    }
            
                    var xlsData=[];
                    for (i=0;i<firstValues.length;i++) {
                        var sKod='';
                        var d1,d2,d3,d4,d5=0;
                        for(a=0;a<firstValues[i].adetler.length;a++){
                            switch(a){
                                case 0 : d1=firstValues[i].adetler[a].col;break;
                                case 1 : d2=firstValues[i].adetler[a].col;break;
                                case 2 : d3=firstValues[i].adetler[a].col;break;
                                case 3 : d4=firstValues[i].adetler[a].col;break;
                                case 4 : d5=firstValues[i].adetler[a].col;break;
                            }
                            sKod=firstValues[i].stkod;
                        }
                        if (d1!=0 || d2!=0 || d3!=0 || d4!=0 || d5!=0) {
                            var exRow={'Parca No':sKod,'D1':d1,'D2':d2,'D3':d3,'D4':d4,'D5':d5}
                            xlsData.push(exRow);
                        }
                    }
                    //const Heading = [['Sr No', 'User Name', 'Department', 'Bank', 'Country', 'Region', 'Amount']];
                    //xlsData=xlsData.sort((a, b) => a["Parca No"].localeCompare(b["Parca No"]));
                    const outworksheet = XLSX.utils.json_to_sheet(xlsData);
                    //XLSX.utils.sheet_add_aoa(ws, Heading, { origin: 'A1' });
                    const outworkbook = XLSX.utils.book_new();
                    XLSX.utils.book_append_sheet(outworkbook, outworksheet, "TERMİN");
                    XLSX.writeFile(outworkbook, "günlük_termin.xlsx", { compression: true });
                }
            }
        });
    }

    $("body").on("click", "#upload", function () {
        //Reference the FileUpload element.
        var fileUpload = $("#fileUpload")[0];
        $('.progress-bar').show();
        //Validate whether File is valid Excel file.
        var regex = /^([a-zA-Z0-9\s_\\.\-:])+(.htm|.html)$/;
        if (regex.test(fileUpload.value.toLowerCase())) {
            if (typeof (FileReader) != "undefined") {
                var reader = new FileReader();

                //For Browsers other than IE.
                if (reader.readAsText) {
                    reader.onload = function (e) {
                        var html = $.parseHTML( e.target.result );
                        //ProcessExcel(e.target.result);
                        ProcessWaybill(html);
                    };
                    reader.readAsText(fileUpload.files[0],"UTF-8");
                } else {
                    //For IE Browser.
                    reader.onload = function (e) {
                        var data = "";
                        var bytes = new Uint8Array(e.target.result);
                        for (var i = 0; i < bytes.byteLength; i++) {
                            data += String.fromCharCode(bytes[i]);
                        }
                        html = $.parseHTML( data );
                        //ProcessExcel(data);
                    };
                    reader.readAsArrayBuffer(fileUpload.files[0]);
                }
            } else {
                alert("Browser HTML5 destekli değil.");
            }
        } else {
            alert("Excel çalışma kitabı yükleyiniz. (xlsx).");
        }
    });

    function ProcessWaybill(html) {//HTML İrsaliye Okuma
        let despechData=[];
        $(html).find("#despatchTable tbody tr td:nth-child(2)").each(function() {
            despechData.push($(this).text());
        });
        let qrData = $(html).find('#qrvalue').text();
        let wayInfo={'waybill_custom_number':despechData[0],
                    'waybill_scenario':despechData[1],
                    'waybill_tip':despechData[2],
                    'waybill_number':despechData[3],
                    'waybill_create_date':despechData[4],
                    'waybill_create_time':despechData[5],
                    'waybill_send_date':despechData[6],
                    'waybill_send_time':despechData[7],
                    'waybill_ettn':qrData
                    };
        var lineTableData=[],v=0;
        var lines=$(html).find(".lineTableTr");
        var checkEnd=1;
        for (i=1;i<lines.length;i++){
            let line=lines[i];
            let cap=['wrow_stok_kodu','wrow_mal_hizmet','wrow_miktar_str','wrow_birim_fiyat','wrow_tutar'],
                a=0;
            let element = {};
            $(line).find('.lineTableTd').each(function(){
                let text = $(this).text();
                if(text.trim()==='Tarih'){
                    checkEnd=0; 
                }    
                if (a==0){
                    
                } else {
                    element[cap[a-1]]=text.trim();
                }
                a++;
            })
            if (checkEnd==1) {
                lineTableData.push(element);
            }
        }
        let url=$('.dvExcel-modal').data("url"),
            postData={'waybillHead':wayInfo,'waybillRows':lineTableData};
        $.post(url, {respond:postData})
            .done(function(msg){
            if (msg.status==true) {
                $('.progress-bar').hide();
                $('#excelModal').modal('hide');
                if (msg.listdata.length!=0) {
                    refreshWaybList(msg);
                    alert('İrsaliye veritabanına yüklendi.');
                }
            } else {
                $('.progress-bar').hide();
                alert(msg.message);
            }
        });
    }
    

    $(document).on('click','.db-grid-waybill tbody tr', function(e) {
        e.preventDefault();
        var uuid = $('.p',this).html();
        var url=$('.db-grid-waybill').data("url");
        $('.db-grid-waybill tr').removeClass('selected');
        $(this).attr('class','selected');
        $.post(url, {way_id:uuid})
        .done(function(msg){
            if (msg.status==true) {
                if (msg.wayData.length!=0) {
                    $('.waybill_number').empty();
                    $('.waybill_number').text(msg.wayData.waybill_number);
                    $('.waybill_create_date').empty();
                    $('.waybill_create_date').text(dateLocal(msg.wayData.waybill_create_date));
                    $('.waybill_create_date').data('value',msg.wayData.waybill_create_date);
                }1
                if (msg.wrowData.length!=0) {
                    var html='',
                        theme=$('.data-area').data("theme");
                    for(i=0;i<msg.wrowData.length;i++) {
                        let val=msg.wrowData[i];
                        html+='<tr><td class="text-center fw-bold">'+(i+1)+'</td><td>'+val.wrow_stok_kodu+'</td>';
                        html+='<td>'+val.wrow_mal_hizmet+'</td>';
                        html+='<td class="text-end">'+val.wrow_miktar+' '+val.wrow_birim+'</td>';
                        html+='<td class="text-end"><img src="'+theme+'images/pdf-48.png" ';
                        html+='width="24px" class="create-report" data-uid="'+val.waybill_row_id+'" ';
                        html+='data-adet="'+val.wrow_miktar+'" data-prkod="'+val.wrow_stok_kodu+'" ';
                        html+='data-name="'+val.wrow_mal_hizmet+'"/>';
                        html+='</td></tr>';
                    }
                    let grid=$('.table-waybill-detail tbody');
                    grid.empty();
                    grid.append(html);
                }
            } else {
                console.log(msg);
            }
        })
        .fail(function(xhr, status, error) {alert(xhr.responseText)});
    });

    $(document).on('click','.btn-import-excel',function(){
        $('#excelModal').modal('show');
    });

    $(document).on('click','.create-report',function(){
        let url=$('.data-area').data("report-url");
            waybill=$('.waybill_number').text(),
            createDate=$('.waybill_create_date').data('value');

        var wayInfo = {
            'report_part_adet':$(this).data('adet'),
            'report_date':createDate,
            'report_part_code':$(this).data('prkod'),
            'report_part_name':$(this).data('name'),
            'report_waybill': waybill
        }

        $.post(url, {way_info:wayInfo})
        .done(function(msg){
            if (msg.status==true) {
                //return hash tag and open pdf
                let pdfURL=$('.data-area').data('pdf');
                if(msg.message!=undefined) {
                    //alert(msg.message);
                    window.open(pdfURL+msg.hashCode, '_blank', 'location=no,height=570,width=860,scrollbars=yes,status=yes');
                } else {
                    window.open(pdfURL+msg.hashCode, '_blank', 'location=no,height=570,width=860,scrollbars=yes,status=yes');
                }
            } else {
                alert(msg.message);
            }
        });
        
    });

})

function dateLocal(val) {
    var d = new Date(val);
    return d.toLocaleDateString();
}

function get_reports(url,date,prkod) {
    $.post(url,{date:date,prkod:prkod})//form verilerini post eder;
        .done(function(msg) {
            if (msg.status==true) {
                $('.report-date-count').text(msg.listdata.length+' Adet rapor mevcut.');
                if (msg.listdata.length!=0) {
                    let html='',
                        grid=$(".db-grid-reports tbody"),
                        theme=$('.data-area').data("theme");
                        grid.empty();
                    for(var i=0; i < msg.listdata.length;i++) {
                        let val=msg.listdata[i];
                        var sel='';
                        if (i==0) {sel=' class="selected"'}
                        html+='<tr'+sel+'><td class="p" style="display:none">'+val.report_uid+'</td><td>'+val.report_number+'</td>';
                        html+='<td>'+val.report_waybill+'</td><td>'+val.report_date+'</td>'
                        html+='<td><img src="'+theme+'images/close_window_48px.png" class="remove-report" data-uid="'+val.report_uid+'"/></td></tr>';
                    }
                    grid.append(html);
                    let reportData=msg.listdata[0];
                    $.each(reportData, function (k,obj) {
                        switch (k) {
                            case "report_uid" :
                                $('.report_uid').data('uid',obj);
                            break; 
                            default : $("."+k).val(obj);
                            break;
                        }          
                    });
                    $('.btn-open-pdf-report').prop('disabled',false);
                } else {
                    alert('Seçili tarihe ait rapor bulunamadı.')
                    $("input").val("");
                    $('.report_uid').val(0);
                    let tarih=new Date(),
                        y = tarih.getFullYear();
                    $('.report_date').data('rprDay',tarih);
                    $('.report_date').val(tarih);
                    $('.pr_ust_grup_kodu_md').text(prkod);
                    let revcode=$('.pr_rev_kodu').text();
                    $('.report_number').val(y+'-');
                    $('.report_rev').val('REV:'+revcode.substr(revcode.length-1))
                    $('.report_part_code').val(prkod);
                    $('.report_part_name').val($('.pr_parca_adi').text());
                    $('.pr_ust_grup_kodu_md').data('uid',0);
                    $('.btn-open-pdf-report').prop('disabled',true);
                }
            } else {
                alert('Bu parametre ile ilgili veri bulunamadı.');
            }
        })
        .fail(function(xhr, status, error) {alert(xhr.responseText)});
}

function refreshWaybList(msg) {
    var grid=$(".db-grid-waybill tbody");
    grid.empty();
    html='';
    for(var i=0; i < msg.listdata.length;i++) {
        let val=msg.listdata[i];
        var sel='';
        if (i==0) {sel=' class="selected"'}
        html+='<tr'+sel+'><td class="p" style="display:none">'+val.waybill_id+'</td>';
        html+='<td>'+val.waybill_create_date+'</td><td>'+val.waybill_number+'</td></tr>';
    }
    grid.append(html);
}

function setDBAI() {
    $('.btn-save-quality-report').prop('disabled',true);
    $('.btn-new-report').prop('disabled',false);
    $('.btn-open-pdf-report').prop('disabled',true);
}

function setEBAI() {
    $('.btn-save-quality-report').prop('disabled',false);
    $('.btn-new-report').prop('disabled',true);
    $('.btn-open-pdf-report').prop('disabled',false);
}

$(".report_date").datepicker({
    dateFormat:"mm/dd/yy",
    monthNames: [ "Ocak", "Şubat", "Mart", "Nisan", "Mayıs", "Haziran", "Temmuz", "Ağustos", "Eylül", "Ekim", "Kasım", "Aralık" ],
    monthNamesShort: ["Oca", "Şub", "Mar", "Nis", "May","Haz", "Tem", "Ağu", "Eyl", "Eki", "Kas", "Ara"],
    dayNamesMin: [ "Pa", "Pt", "Sl", "Ça", "Pe", "Cu", "Ct" ],
    firstDay:1,
    showWeek: true,
    changeMonth: true,
    changeYear: true
    });

$(".all-report-dates").datepicker({
    dateFormat:"mm/dd/yy",
    monthNames: [ "Ocak", "Şubat", "Mart", "Nisan", "Mayıs", "Haziran", "Temmuz", "Ağustos", "Eylül", "Ekim", "Kasım", "Aralık" ],
    monthNamesShort: ["Oca", "Şub", "Mar", "Nis", "May","Haz", "Tem", "Ağu", "Eyl", "Eki", "Kas", "Ara"],
    dayNamesMin: [ "Pa", "Pt", "Sl", "Ça", "Pe", "Cu", "Ct" ],
    firstDay:1,
    showWeek: true,
    changeMonth: true,
    changeYear: true
    });

$(".termin-waybill-dates").datepicker({
    dateFormat:"mm/dd/yy",
    monthNames: [ "Ocak", "Şubat", "Mart", "Nisan", "Mayıs", "Haziran", "Temmuz", "Ağustos", "Eylül", "Ekim", "Kasım", "Aralık" ],
    monthNamesShort: ["Oca", "Şub", "Mar", "Nis", "May","Haz", "Tem", "Ağu", "Eyl", "Eki", "Kas", "Ara"],
    dayNamesMin: [ "Pa", "Pt", "Sl", "Ça", "Pe", "Cu", "Ct" ],
    firstDay:1,
    showWeek: true
    });
