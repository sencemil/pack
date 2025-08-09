Dropzone.autoDiscover = false;
$(document).ready(function() {
    const dropUrl = $('#fotografYukleForm').attr('action');
    const myDropzone = new Dropzone("#fotografYukleForm", {
        url:dropUrl, 
        paramName: "fotograf",
        maxFilesize: 10, // MB
        acceptedFiles: "image/*",
        addRemoveLinks: true,
        autoProcessQueue: false,
        parallelUploads: 30,
        dictDefaultMessage: "Dosyaları buraya sürükleyin veya tıklayarak seçin",
        dictFallbackMessage: "Tarayıcınız sürükle bırak yükleme işlemini desteklemiyor.",
        dictFileTooBig: "Dosya çok büyük ({{filesize}}MB). Maksimum dosya boyutu: {{maxFilesize}}MB.",
        dictInvalidFileType: "Bu türde dosya yükleyemezsiniz.",
        dictResponseError: "Sunucu {{statusCode}} kodu ile yanıt verdi.",
        dictCancelUpload: "Yüklemeyi iptal et",
        dictUploadCanceled: "Yükleme iptal edildi.",
        dictRemoveFile: "Dosyayı kaldır",
        dictMaxFilesExceeded: "Daha fazla dosya yükleyemezsiniz.",
   
        init: function() {
                const self = this;
                
                // Kategori bilgisini ekleme
                self.on("sending", function(file, xhr, formData) {
                    const category = $('#selectCategory').val();
                    formData.append("category", category);
                });
                
                // Yükleme butonu event'i
                $('#yuklemeBaslat').click(function() {
                    const category = $('#selectCategory').val();
                    if (!category) {
                        alert('Lütfen bir kategori seçin!');
                        return;
                    }
                    if (self.getQueuedFiles().length === 0) {
                        alert('Yüklenecek dosya bulunamadı!');
                        return;
                    }
                    self.processQueue();
                });
            }
    });
    
    // Başarılı yükleme sonrası
    myDropzone.on("success", function(file, response) {
        if (response.status) {
            // Yükleme başarılı
            setTimeout(() => {
                myDropzone.removeFile(file);
            }, 2000);
            fotograflariYukle(); // Listeyi yenile
        } else {
            alert('Hata: ' + response.message);
        }
    });

    // Yükleme tamamlandığında
    myDropzone.on("complete", function(file) {
        if (!file.accepted) {
            myDropzone.removeFile(file);
        }
    });

    // Kategorileri yükle
    //kategorileriYukle();
    // Fotoğrafları yükle
    fotograflariYukle();

    // Fotoğraf düzenleme modalını aç
    $(document).on('click', '.fotograf-duzenle', function() {
        const id = $(this).data('id'),
              url = $('#yuklemeBaslat').data('url');
        $.post(url, { id: id }, function(response) {
            if (response.status) {
                const foto = response.data;
                console.log(response);
                $('#duzenleFotografId').val(foto.pht_id);
                $('#duzenleFotografOnizleme').attr('src', foto.dosya_yolu);
                $('#duzenleFotografOnizleme').data('name',foto.dosya_adi);
                $('#duzenleFotografBaslik').val(foto.baslik || '');
                $('#duzenleFotografAciklama').val(foto.aciklama || '');
                $('#duzenleFotografDurum').prop('checked', foto.durum == 1);
                
                // Boyut formatlama
                const boyutMB = (foto.boyut / (1024*1024)).toFixed(2);
                $('#duzenleFotografBoyut').text(boyutMB + ' MB');
                
                // Çözünürlük
                if (foto.genislik && foto.yukseklik) {
                    $('#duzenleFotografCozunurluk').text(foto.genislik + 'x' + foto.yukseklik);
                } else {
                    $('#duzenleFotografCozunurluk').text('Bilinmiyor');
                }
                
                // Tarih formatlama
                const tarih = new Date(foto.yuklenme_tarihi);
                $('#duzenleFotografTarih').text(tarih.toLocaleString());
                
                // Kategori dropdown'ını doldur
                if (window.kategoriler) {
                    let options = '<option value="">Kategori Seçin</option>';
                    window.kategoriler.forEach(function(kategori) {
                        const selected = kategori.id == foto.kategori_id ? 'selected' : '';
                        options += `<option value="${kategori.id}" ${selected}>${kategori.ad}</option>`;
                    });
                    $('#duzenleFotografKategori').html(options);
                }
                
                $('#fotografDuzenleModal').modal('show');
            } else {
                alert('Hata: ' + response.message);
            }
        }, 'json').fail(function(jqXHR, textStatus, errorThrown) {
                console.error("Hata detayı:", textStatus, errorThrown);
                console.log("Tam yanıt:", jqXHR.responseText);
        });
    });

    // Fotoğraf düzenleme kaydet
    $('#fotografDuzenleKaydet').click(function() {
        const id = $('#duzenleFotografId').val();
        const baslik = $('#duzenleFotografBaslik').val().trim();
        const aciklama = $('#duzenleFotografAciklama').val().trim();
        const kategori_id = $('#duzenleFotografKategori').val();
        const durum = $('#duzenleFotografDurum').is(':checked') ? 1 : 0;
        const url=$('#fotografDuzenleForm').data('url');
        $.post(url, {
            id: id,
            baslik: baslik,
            aciklama: aciklama,
            kategori_id: kategori_id,
            durum: durum
        }, function(response) {
            if (response.status) {
                console.log(response);
                $('#fotografDuzenleModal').modal('hide');
                fotograflariYukle();
                alert('Fotoğraf bilgileri başarıyla güncellendi!');
            } else {
                alert('Hata: ' + response.message);
            }
        }, 'json').fail(function() {
            alert('Sunucu hatası! Lütfen daha sonra tekrar deneyin.');
        });
    });

    // Fotoğraf sil
    $('#fotografSilBtn').click(function() {
        if (!confirm('Bu fotoğrafı silmek istediğinize emin misiniz? Bu işlem geri alınamaz!')) {
            return;
        }
        
        const id = $('#duzenleFotografId').val()
              dosya_adi =$('#duzenleFotografId').data('name');
        
        $.post('photos/remove_photo', { id: id ,dosya_adi:dosya_adi}, function(response) {
            if (response.status) {
                $('#fotografDuzenleModal').modal('hide');
                fotograflariYukle();
                alert('Fotoğraf başarıyla silindi!');
            } else {
                alert('Hata: ' + response.message);
            }
        }, 'json').fail(function() {
            alert('Sunucu hatası! Lütfen daha sonra tekrar deneyin.');
        });
    });

    // Filtreleme butonu
    $('#filtreleBtn').click(function() {
        fotograflariYukle();
    });

    // Filtreleri temizle
    $('#filtreleriTemizle').click(function() {
        $('#kategoriFiltre').val('');
        $('#tarihFiltre').val('');
        $('#aramaKelimesi').val('');
        fotograflariYukle();
    });

    // Sayfa boyutu değiştiğinde
    $('#sayfaBoyutu').change(function() {
        fotograflariYukle();
    });

    // Fotoğrafları yükleme fonksiyonu
    function fotograflariYukle(page = 1) {
        const tarih = $('#tarihFiltre').val();
        const arama = $('#aramaKelimesi').val().trim();
        const sayfaBoyutu = $('#sayfaBoyutu').val();
        const url = $('#yuklemeBaslat').data('url');
        $.post(url, {
            tarih: tarih,
            arama: arama,
            sayfa: page,
            sayfa_boyutu: sayfaBoyutu
        }, function(response) {
            if (response.status) {
                // Fotoğrafları grid'e ekle
                let html = '';
                console.log(response);
                response.data.forEach(function(foto) {
                    html += `
                        <div class="col-md-4 col-lg-3 mb-4">
                            <div class="card fotograf-card h-100">
                                <img src="${foto.dosya_yolu}" class="card-img-top img-thumbnail" alt="${foto.baslik || 'Fotoğraf'}">
                                <div class="card-body">
                                    <h6 class="card-title">${foto.baslik || 'Başlıksız'}</h6>
                                    <p class="card-text small text-muted">${foto.aciklama ? foto.aciklama.substring(0, 50) + (foto.aciklama.length > 50 ? '...' : '') : ''}</p>
                                </div>
                                <div class="card-footer bg-transparent">
                                    <button class="btn btn-sm btn-outline-primary fotograf-duzenle" data-id="${foto.pht_id}">
                                        <i class="bi bi-pencil"></i> Düzenle
                                    </button>
                                    <span class="float-end small text-muted">
                                        ${(foto.boyut / (1024*1024)).toFixed(2)} MB
                                    </span>
                                </div>
                            </div>
                        </div>
                    `;
                });
                
                if (html === '' && page === 1) {
                    html = '<div class="col-12 text-center py-5"><h5>Fotoğraf bulunamadı</h5></div>';
                }
                
                $('#fotograflarGrid').html(html);
                
                // Sayfalama bağlantılarını oluştur
                let paginationHtml = '';
                if (response.toplam_sayfa > 1) {
                    if (response.sayfa > 1) {
                        paginationHtml += `
                            <li class="page-item">
                                <a class="page-link" href="#" data-page="${response.sayfa - 1}">Önceki</a>
                            </li>
                        `;
                    }
                    
                    for (let i = 1; i <= response.toplam_sayfa; i++) {
                        paginationHtml += `
                            <li class="page-item ${i === response.sayfa ? 'active' : ''}">
                                <a class="page-link" href="#" data-page="${i}">${i}</a>
                            </li>
                        `;
                    }
                    
                    if (response.sayfa < response.toplam_sayfa) {
                        paginationHtml += `
                            <li class="page-item">
                                <a class="page-link" href="#" data-page="${response.sayfa + 1}">Sonraki</a>
                            </li>
                        `;
                    }
                }
                
                $('#sayfalama').html(paginationHtml);
            } else {
                alert('Hata: ' + response.message);
            }
        }, 'json').fail(function() {
            alert('Sunucu hatası! Lütfen daha sonra tekrar deneyin.');
        });
    }

    // Sayfalama bağlantıları için event delegation
    $(document).on('click', '.page-link', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        fotograflariYukle(page);
    });

    $(document).on('change','#kategoriFiltre',function(){
        alert('filtre');
    });

});