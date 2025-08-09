// Fotoğraf Seçme Modalı için JavaScript
$(document).ready(function() {
    let seciliFotograf = null;
    let mevcutSayfa = 1;
    const sayfaBasina = 12;

    // Modal açıldığında fotoğrafları yükle
    $('#fotografSecModal').on('show.bs.modal', function() {
        fotograflariYukle(mevcutSayfa);
        kategorileriYukle();
    });

    // Fotoğraf seçme işlemi
    $(document).on('click', '.fotograf-sec', function() {
        $('.fotograf-sec').removeClass('border-primary').addClass('border-light');
        $(this).removeClass('border-light').addClass('border-primary');
        seciliFotograf = {
            id: $(this).data('id'),
            url: $(this).data('url'),
            baslik: $(this).data('baslik')
        };
    });

    // Seçimi onayla
    $('#fotografSecOnayla').click(function() {
        if (seciliFotograf) {
            // Seçilen fotoğrafı ana sayfaya gönder
            if (typeof window.fotografSecildi === 'function') {
                window.fotografSecildi(seciliFotograf);
            }
            $('#fotografSecModal').modal('hide');
        } else {
            alert('Lütfen bir fotoğraf seçiniz!');
        }
    });

    // Filtreleme
    $('#fotografFiltrele').click(function() {
        mevcutSayfa = 1;
        fotograflariYukle(mevcutSayfa);
    });

    // Sayfalama
    $(document).on('click', '.fotograf-sayfa', function(e) {
        e.preventDefault();
        mevcutSayfa = $(this).data('sayfa');
        fotograflariYukle(mevcutSayfa);
    });

    // Fotoğrafları yükleme fonksiyonu
    function fotograflariYukle(sayfa) {
        const arama = $('#fotografArama').val().trim(),
              kategori = $('#fotografKategoriFiltre').val(),
              url = $('#fotografSecModal').data('url');
        
        $.get(url, {
            sayfa: sayfa,
            sayfa_boyutu: sayfaBasina,
            arama: arama
        }, function(response) {
            if (response.status) {
                let html = '';
                response.data.forEach(function(foto) {
                    html += `
                        <div class="col-md-3 mb-3">
                            <div class="card fotograf-sec border-light cursor-pointer" 
                                 data-id="${foto.id}" 
                                 data-url="${foto.dosya_yolu}" 
                                 data-baslik="${foto.baslik || 'Başlıksız'}">
                                <img src="${foto.dosya_yolu}" class="card-img-top" alt="${foto.baslik || ''}">
                                <div class="card-body p-2">
                                    <p class="card-text small text-truncate">${foto.baslik || 'Başlıksız'}</p>
                                </div>
                            </div>
                        </div>
                    `;
                });
                $('#fotografListesi').html(html);
                
                // Sayfalama bağlantılarını oluştur
                let paginationHtml = '';
                if (response.toplam_sayfa > 1) {
                    if (response.sayfa > 1) {
                        paginationHtml += `
                            <li class="page-item">
                                <a class="page-link fotograf-sayfa" href="#" data-sayfa="${response.sayfa - 1}">Önceki</a>
                            </li>
                        `;
                    }
                    
                    for (let i = 1; i <= response.toplam_sayfa; i++) {
                        paginationHtml += `
                            <li class="page-item ${i === response.sayfa ? 'active' : ''}">
                                <a class="page-link fotograf-sayfa" href="#" data-sayfa="${i}">${i}</a>
                            </li>
                        `;
                    }
                    
                    if (response.sayfa < response.toplam_sayfa) {
                        paginationHtml += `
                            <li class="page-item">
                                <a class="page-link fotograf-sayfa" href="#" data-sayfa="${response.sayfa + 1}">Sonraki</a>
                            </li>
                        `;
                    }
                }
                $('#fotografSayfalama').html(paginationHtml);
            }
        }, 'json');
    }

    // Kategorileri yükleme fonksiyonu
    function kategorileriYukle() {
        $.get('api/kategorileri-getir.php', function(response) {
            if (response.success) {
                let options = '<option value="">Tüm Kategoriler</option>';
                response.data.forEach(function(kategori) {
                    options += `<option value="${kategori.id}">${kategori.ad}</option>`;
                });
                $('#fotografKategoriFiltre').html(options);
            }
        }, 'json');
    }
});