$(document).ready(function() {
    // Örnek sayfa verileri
    let pages = [];

    const url = $('#data-area').data('url');
    
    // Sayfa listesini yükle
    loadPagesFromAPI(url);
    
    // Dil sekmeleri etkileşimi
    $(document).on('click','#languageTabs .nav-link',function(e) {
        e.preventDefault();
        const lang = $(this).data('lang');
        
        // Sekme aktifleştirme
        $('#languageTabs .nav-link').removeClass('active');
        $(this).addClass('active');
        
        // İçerik gösterimi
        $('.language-tab').removeClass('active');
        $(`.language-tab[data-lang="${lang}"]`).addClass('active');
    });
    
    // Yeni sayfa ekle butonu
    $(document).on('click','#addPageBtn',function() {
        $('#modalTitle').text('Yeni Sayfa Ekle');
        $('#pageForm')[0].reset();
        $('#pageId').val('');
        $('#pageModal').modal('show');
    });
    
    // Sayfa kaydet butonu
    $(document).on('click','#savePageBtn',function() {
        if (!$('#pageForm')[0].checkValidity()) {
            $('#pageForm')[0].reportValidity();
            return;
        }
        
        const pageData = {
            id: $('#pageId').val(),
            slug: $('#pageSlug_tr').val(),
            slugs: {
                tr: $('#pageSlug_tr').val(),
                en: $('#pageSlug_en').val(),
                de: $('#pageSlug_de').val()
            },
            titles: {
                tr: $('#title_tr').val(),
                en: $('#title_en').val(),
                de: $('#title_de').val()
            },
            contents: {
                tr: $('#content_tr').val(),
                en: $('#content_en').val(),
                de: $('#content_de').val()
            }
        };
        console.log(pageData);
        savePageToAPI(url,pageData);
        $('#pageModal').modal('hide');
        //loadPages();
    });
    
    // Silme onay butonu
    $(document).on('click','#confirmDeleteBtn',function() {
        const pageId = $('#deletePageId').val();
        pages = pages.filter(p => p.id != pageId);
        deletePageFromAPI(url,pageId);
        $('#deleteModal').modal('hide');
        showMessage('Sayfa başarıyla silindi!', 'success');
        loadPages();
    });
    
    // Sayfa listesini yükleme fonksiyonu
    function loadPages() {
        const tbody = $('#pagesTable tbody');
        tbody.empty();
        
        if (pages.length === 0) {
            tbody.append('<tr><td colspan="5" class="text-center">Henüz sayfa eklenmemiş</td></tr>');
            return;
        }
        
        pages.forEach(page => {
            const langs = [];
            if (page.hasContent.tr) langs.push('<span class="badge bg-primary badge-language">TR</span>');
            if (page.hasContent.en) langs.push('<span class="badge bg-success badge-language">EN</span>');
            if (page.hasContent.de) langs.push('<span class="badge bg-info badge-language">DE</span>');
            
            const row = `
                <tr>
                    <td>${page.id}</td>
                    <td>${page.titles.tr || '-'}</td>
                    <td>${langs.join('')}</td>
                    <td>/${page.slug}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary edit-btn" data-id="${page.id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger delete-btn" data-id="${page.id}" data-name="${page.titles.tr || page.slug}">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
        
        // Düzenle butonlarına event ekleme
        $(document).on('click','.edit-btn',function() {
            console.log(pages);
            const pageId = $(this).data('id');
            const page = pages.find(p => p.id == pageId);
            
            if (page) {
                $('#modalTitle').text('Sayfayı Düzenle');
                $('#pageId').val(page.id);
                
                $('#title_tr').val(page.titles.tr || '');
                $('#pageSlug_tr').val(page.slugs.tr || '');
                $('#content_tr').val(page.contents?.tr || '');
                
                $('#title_en').val(page.titles.en || '');
                $('#pageSlug_en').val(page.slugs.en || '');
                $('#content_en').val(page.contents?.en || '');
                
                $('#title_de').val(page.titles.de || '');
                $('#pageSlug_de').val(page.slugs.de || '');
                $('#content_de').val(page.contents?.de || '');
                
                $('#pageModal').modal('show');
            }
        });
        
        // Sil butonlarına event ekleme
        $(document).on('click','.delete-btn',function() {
            const pageId = $(this).data('id');
            const pageName = $(this).data('name');
            
            $('#deletePageId').val(pageId);
            $('#deletePageName').text(pageName);
            $('#deleteModal').modal('show');
        });
    }
    
    // Mesaj gösterme fonksiyonu
    function showMessage(text, type) {
        const alert = $('#messageAlert');
        alert.removeClass('alert-success alert-danger alert-warning');
        alert.addClass(`alert-${type}`);
        $('#messageText').text(text);
        alert.fadeIn();
        
        setTimeout(() => {
            alert.fadeOut();
        }, 5000);
    }
    
    // Sayfaları yükle
    function loadPagesFromAPI(url) {
        $.ajax({
            url: url,
            type: 'POST',
            data: { action: 'get_pages' },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    pages = response.pages.map(page => {
                        return {
                            id: page.id,
                            slug: page.slug,
                            slugs: {
                                tr: page.slug_tr,
                                en: page.slug_en,
                                de: page.slug_de
                            },
                            titles: {
                                tr: page.title_tr,
                                en: page.title_en,
                                de: page.title_de
                            },
                            hasContent: {
                                tr: !!page.title_tr,
                                en: !!page.title_en,
                                de: !!page.title_de
                            }
                        };
                    });
                    loadPages();
                } else {
                    showMessage(response.message, 'danger');
                }
            },
            error: function() {
                showMessage('Sunucu hatası!', 'danger');
            }
        });
    }

    // Sayfa kaydet
    function savePageToAPI(url,pageData) {
        console.log(url,pageData);
        $.ajax({
            url: url,
            type: 'POST',
            data: {
                action: 'save_page',
                page_id: pageData.id,
                slug: pageData.slug,
                slugs: pageData.slugs,
                titles: pageData.titles,
                contents: pageData.contents
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showMessage(response.message, 'success');
                    $('#pageModal').modal('hide');
                    loadPagesFromAPI();
                } else {
                    showMessage(response.message, 'danger');
                }
            },
            error: function() {
                showMessage('Kayıt sırasında hata oluştu!', 'danger');
            }
        });
    }

    // Sayfa sil
    function deletePageFromAPI(url,pageId) {
        $.ajax({
            url: url,
            type: 'POST',
            data: { action: 'delete_page', page_id: pageId },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showMessage(response.message, 'success');
                    $('#deleteModal').modal('hide');
                    loadPagesFromAPI();
                } else {
                    showMessage(response.message, 'danger');
                }
            },
            error: function() {
                showMessage('Silme sırasında hata oluştu!', 'danger');
            }
        });
    }
});

