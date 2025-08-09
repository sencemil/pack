// public/js/products.js — multi-lang tabs (TR/EN/DE) + backward compatible
$(function () {
  const $wrap = $('#parameters');
  const URL_LIST   = $wrap.data('url');
  const URL_SAVE   = $wrap.data('save');
  const URL_REMOVE = $wrap.data('remove');
  const URL_TRANS = $wrap.data('trans');

  // Kullanacağın diller (sekmeler bunlara göre çizilir)
  const ACTIVE_LANGS = ['tr','en','de'];

  let categories = [];

  // ---------- Helpers ----------
  const slugifyTR = (s) => {
    const mapTR = {'ş':'s','Ş':'s','ı':'i','İ':'i','ğ':'g','Ğ':'g','ü':'u','Ü':'u','ö':'o','Ö':'o','ç':'c','Ç':'c'};
    return (String(s || ''))
      .replace(/[şŞıİğĞüÜöÖçÇ]/g, m => mapTR[m] || m)
      .normalize('NFD').replace(/[\u0300-\u036f]/g,'')
      .toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'') || 'n-a';
  };
  const escapeHtml = (s) => String(s || '')
    .replace(/&/g,'&amp;').replace(/</g,'&lt;')
    .replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
  const setLoading = (b) => $('#categoriesAccordion').toggleClass('opacity-50', !!b);

  // Edit formundaki çok dillileri topla
  function collectTranslations($scope){
    const translations = {};
    ACTIVE_LANGS.forEach(lang => {
      const name = ($scope.find(`[name="name[${lang}]"]`).val() || '').trim();
      let slug = ($scope.find(`[name="slug[${lang}]"]`).val() || '').trim();
      if (!slug && name) slug = slugifyTR(name);
      translations[lang] = { name, slug };
    });
    return translations;
  }

  // Dil sekmeleri HTML (benzersiz scopeId ile)
  function buildLangTabsHTML(scopeId, values = {}) {
    const tabs = ACTIVE_LANGS.map((lang, i) => `
      <li class="nav-item" role="presentation">
        <button class="nav-link ${i===0?'active':''}" data-bs-toggle="tab" data-bs-target="#${scopeId}-${lang}" type="button" role="tab">${lang.toUpperCase()}</button>
      </li>
    `).join('');
    const panes = ACTIVE_LANGS.map((lang, i) => {
      const v = values[lang] || {};
      return `
        <div class="tab-pane fade ${i===0?'show active':''}" id="${scopeId}-${lang}" role="tabpanel">
          <div class="mb-2">
            <label class="form-label">${scopeId.startsWith('sub')?'Alt Kategori':'Kategori'} Adı (${lang.toUpperCase()})</label>
            <input type="text" class="form-control" name="name[${lang}]" value="${escapeHtml(v.name||'')}">
          </div>
          <div>
            <label class="form-label">Slug (${lang.toUpperCase()})</label>
            <input type="text" class="form-control" name="slug[${lang}]" value="${escapeHtml(v.slug||'')}">
          </div>
        </div>
      `;
    }).join('');
    return `
      <ul class="nav nav-tabs" role="tablist">${tabs}</ul>
      <div class="tab-content p-3 border border-top-0 rounded-bottom">${panes}</div>
    `;
  }

  // ---------- Data ops ----------
  function fetchCategories() {
    setLoading(true);
    return $.post(URL_LIST, (res) => {
      if (!res?.status) return alert(res?.message || 'Kategoriler yüklenemedi!');
      categories = res.category || [];
      renderCategories();
    }, 'json').fail((xhr)=>alert(xhr.responseText||'Kategoriler yüklenemedi!'))
      .always(()=>setLoading(false));
  }

  function postData(payload, onDone) {
    setLoading(true);
    console.log(payload,URL_SAVE);
    $.ajax({
      url: URL_SAVE,
      method: 'POST',
      data: payload,
      dataType: 'json',
      success: (res)=>{
        if (!res?.status) return alert(res?.message || 'Kayıt başarısız!');
        categories = res.category || [];
        renderCategories();
        if (res.lastId) $(`[data-id="${res.lastId}"] .accordion-button`).trigger('click');
        onDone && onDone(res);
      },
      error: (xhr)=>alert(xhr.responseText || 'Kayıt başarısız!'),
      complete: ()=>setLoading(false)
    });
  }

  function removeData(payload, onDone){
    setLoading(true);
    $.post(URL_REMOVE, payload, (res)=>{
      if (!res?.status) return alert(res?.message || 'Silme başarısız!');
      categories = res.category || [];
      renderCategories();
      onDone && onDone(res);
    }, 'json').fail((xhr)=>alert(xhr.responseText||'Silme başarısız!'))
      .always(()=>setLoading(false));
  }

  $(document).on('click', '.delete-main', function(){
      if (!confirm('Bu kategoriyi silmek istediğinize emin misiniz?')) return;

      const id = $(this).data('id');
      $.post(URL_REMOVE, {id:id}, function(res){
          if (res.status) {
              loadCategories(); // Listeyi yenile
          } else {
              alert(res.message || 'Silme işlemi başarısız.');
          }
      }, 'json');
  });


  // ---------- Render ----------
  function renderCategories() {
    const $acc = $('#categoriesAccordion').empty();
    if (!categories.length) {
      $acc.html(`<div class="p-4 text-center text-muted">Henüz kategori yok. <b>“Ana Kategori Ekle”</b> ile başlayın.</div>`);
      return;
    }

    categories.forEach((cat)=>{
      const hasSubs = Array.isArray(cat.subCategories) && cat.subCategories.length > 0;
      let deleteBtn = '';
      if (!hasSubs) {
          deleteBtn = `
              <div class="text-start mt-3">
                  <button class="btn btn-sm btn-danger delete-main" data-id="${cat.main_id}">
                      <i class="bi bi-trash"></i>
                  </button>
              </div>
          `;
      }
      const scopeId = `main-${cat.main_id}`;
      const values = { tr: { name: cat.ad || '', slug: '' } }; // TR ön doldurma
      const html = `
        <div class="accordion-item" data-id="${cat.main_id}">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapse${cat.main_id}" aria-expanded="false"
                    aria-controls="collapse${cat.main_id}">
              <span class="category-name">${escapeHtml(cat.ad||'')}</span>
            </button>
          </h2>
          <div id="collapse${cat.main_id}" class="accordion-collapse collapse" data-bs-parent="#categoriesAccordion">
            <div class="accordion-body p-0">
              ${deleteBtn}
              <div class="edit-form main-edit-form p-3" style="display:none">
                ${buildLangTabsHTML(scopeId, values)}
                <div class="mt-3 d-flex gap-2">
                  <button class="btn btn-success save-main-btn">Kaydet</button>
                  <button class="btn btn-secondary cancel-main-btn">İptal</button>
                </div>
              </div>

              <ul class="list-group list-group-flush">
                ${renderSubCategories(cat.subCategories||[], cat.main_id)}
              </ul>

              <div class="d-flex justify-content-between align-items-center p-3">
                <button class="btn btn-sm btn-outline-success add-subcategory" data-parent-id="${cat.main_id}">
                  <i class="bi bi-plus"></i> Alt Kategori Ekle
                </button>
              </div>
            </div>
          </div>
        </div>
      `;
      $acc.append(html);
    });
  }

  function renderSubCategories(list, parentId){
    if (!list.length) return `<li class="list-group-item text-muted">Bu ana kategoride alt kategori yok.</li>`;
    return list.map((sc)=>{
      const scopeId = `sub-${parentId}-${sc.alt_id}`;
      const values = { tr: { name: sc.ad || '', slug: '' } };
      return `
        <li class="list-group-item d-flex justify-content-between align-items-center"
            data-id="${sc.alt_id}" data-parent-id="${parentId}">
          <div class="d-flex align-items-center cursor-pointer edit-trigger">
            <span class="subcategory-name">${escapeHtml(sc.ad||'')}</span>
          </div>
          <div class="btn-group btn-group-sm">
            <button class="btn btn-outline-danger delete-subcategory"><i class="bi bi-trash"></i></button>
          </div>
          <div class="edit-form w-100 mt-2" style="display:none">
            ${buildLangTabsHTML(scopeId, values)}
            <div class="mt-3 d-flex gap-2">
              <button class="btn btn-success save-btn">Kaydet</button>
              <button class="btn btn-secondary cancel-btn">İptal</button>
            </div>
          </div>
        </li>
      `;
    }).join('');
  }

  // ---------- Events ----------
  // Ana kategori adını tıkla → edit formu
  $(document).on('click', '.category-name', function(){
    const $accItem = $(this).closest('.accordion-item');
    const id = $accItem.data('id');
    const $form = $accItem.find('.main-edit-form').show();
    console.log(id,URL_TRANS);
    // Otomatik slug: name blur olduğunda boş slug'ı doldur
    ACTIVE_LANGS.forEach(lang => {
      const $name = $form.find(`[name="name[${lang}]"]`);
      const $slug = $form.find(`[name="slug[${lang}]"]`);
      $name.off('blur.autoslug').on('blur.autoslug', function(){
        if (!$slug.val().trim()) $slug.val(slugifyTR($name.val()));
      });
    });
    $.post(URL_TRANS, {id:id}, function(res){
      if (!res?.status) return;
      const tr = res.translations || {};
      ['tr','en','de'].forEach(lang => {
        const v = tr[lang] || {};
        $form.find(`[name="name[${lang}]"]`).val(v.name || '');
        $form.find(`[name="slug[${lang}]"]`).val(v.slug || '');
      });
    }, 'json');
  });

  // Ana kategori kaydet
  $(document).on('click', '.save-main-btn', function(){
    const $accItem = $(this).closest('.accordion-item');
    const id       = $accItem.data('id');
    const $form    = $accItem.find('.main-edit-form');

    const translations = collectTranslations($form);
    const trName = translations.tr?.name || '';

    postData({
      category: 'main',
      id: id,
      ad: trName,                                 // eski backend için
      translations: JSON.stringify(translations)  // yeni backend için
    }, () => $accItem.find('.main-edit-form').hide());
  });

  $(document).on('click', '.cancel-main-btn', function(){
    $(this).closest('.main-edit-form').hide();
  });

  // Alt kategori düzenle
  $(document).on('click', '.edit-trigger', function(){
    const $li = $(this).closest('.list-group-item');
    const id  = $li.data('id');
    const $form = $li.find('.edit-form').show();
    $li.find('.subcategory-name, .btn-group').hide();

    ACTIVE_LANGS.forEach(lang => {
      const $name = $form.find(`[name="name[${lang}]"]`);
      const $slug = $form.find(`[name="slug[${lang}]"]`);
      $name.off('blur.autoslug').on('blur.autoslug', function(){
        if (!$slug.val().trim()) $slug.val(slugifyTR($name.val()));
      });
    });

    $.post(URL_TRANS, {id:id}, function(res){
      if (!res?.status) return;
      const tr = res.translations || {};
      ['tr','en','de'].forEach(lang => {
        const v = tr[lang] || {};
        $form.find(`[name="name[${lang}]"]`).val(v.name || '');
        $form.find(`[name="slug[${lang}]"]`).val(v.slug || '');
      });
    }, 'json');
  });

  // Alt kategori kaydet
  $(document).on('click', '.save-btn', function(){
    const $li      = $(this).closest('.list-group-item');
    const id       = $li.data('id');
    const parentId = $li.data('parent-id');
    const $form    = $li.find('.edit-form');

    const translations = collectTranslations($form);
    const trName = translations.tr?.name || '';

    postData({
      category: 'sub',
      id: id,
      parentId: parentId,
      ad: trName,
      translations: JSON.stringify(translations)
    }, () => {
      $li.find('.edit-form').hide();
      $li.find('.subcategory-name, .btn-group').show();
    });
  });

  $(document).on('click', '.cancel-btn', function(){
    const $li = $(this).closest('.list-group-item');
    $li.find('.edit-form').hide();
    $li.find('.subcategory-name, .btn-group').show();
  });

  // Alt kategori sil
  $(document).on('click', '.delete-subcategory', function(){
    if (!confirm('Bu alt kategoriyi silmek istediğinize emin misiniz?')) return;
    const $li = $(this).closest('.list-group-item');
    removeData({ type:'sub', id: $li.data('id'), parentId: $li.data('parent-id') });
  });

  // Yeni ana kategori
  $(document).on('click', '#addMainCategory', function(){
    const translations = {
      tr: { name: 'Yeni Kategori', slug: slugifyTR('Yeni Kategori') },
      en: { name: '', slug: '' },
      de: { name: '', slug: '' }
    };
    postData({
      category: 'main',
      id: 0,
      ad: translations.tr.name,
      translations: JSON.stringify(translations)
    });
  });

  // Yeni alt kategori
  $(document).on('click', '.add-subcategory', function(){
    const parentId = $(this).data('parent-id');
    const translations = {
      tr: { name: 'Yeni Alt Kategori', slug: slugifyTR('Yeni Alt Kategori') },
      en: { name: '', slug: '' },
      de: { name: '', slug: '' }
    };
    postData({
      category: 'sub',
      id: 0,
      parentId: parentId,
      ad: translations.tr.name,
      translations: JSON.stringify(translations)
    });
  });

  // İlk yükleme
  fetchCategories();
});
