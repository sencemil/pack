    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4"><i class="fas fa-file-alt me-2" id="data-area" data-url="<?php echo URL.'admin/pages/pages_actions'?>"></i>Sayfa Yönetimi</h1>
                
                <!-- Hata/Mesaj Gösterimi -->
                <div id="messageAlert" class="alert alert-dismissible fade show" style="display: none;">
                    <span id="messageText"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                
                <!-- Sayfa Ekle Butonu -->
                <button id="addPageBtn" class="btn btn-primary mb-3">
                    <i class="fas fa-plus me-1"></i>Yeni Sayfa Ekle
                </button>
                
                <!-- Sayfa Listesi Tablosu -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="pagesTable">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">ID</th>
                                        <th>Sayfa Adı (TR)</th>
                                        <th>Diller</th>
                                        <th>URL</th>
                                        <th width="120">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Dinamik olarak doldurulacak -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sayfa Ekle/Düzenle Modal -->
    <div class="modal fade" id="pageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Yeni Sayfa Ekle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="pageForm">
                        <input type="hidden" id="pageId">
                        
                        <!-- Dil Sekmeleri -->
                        <ul class="nav nav-tabs" id="languageTabs">
                            <li class="nav-item">
                                <a class="nav-link active required-field" data-lang="tr">Türkçe</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-lang="en">İngilizce</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-lang="de">Almanca</a>
                            </li>
                        </ul>
                        
                        <!-- Dil İçerikleri -->
                        <div class="tab-content p-3 border border-top-0 rounded-bottom">
                            <!-- Türkçe -->
                            
                            <div class="language-tab active" data-lang="tr">
                                <div class="mb-3">
                                    <label for="title_tr" class="form-label required-field">Sayfa Başlığı</label>
                                    <input type="text" class="form-control" id="title_tr" required>
                                </div>
                                <div class="mb-3">
                                    <label for="content_tr" class="form-label">İçerik</label>
                                    <textarea class="form-control" id="content_tr" rows="5"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="pageSlug_tr" class="form-label required-field">Sayfa URL</label>
                                    <input type="text" class="form-control" id="pageSlug_tr" required>
                                    <small class="text-muted">Örnek: hakkimizda, iletisim</small>
                                </div>
                            </div>
                            
                            <!-- İngilizce -->
                            <div class="language-tab" data-lang="en">
                                <div class="mb-3">
                                    <label for="title_en" class="form-label">Page Title</label>
                                    <input type="text" class="form-control" id="title_en">
                                </div>
                                <div class="mb-3">
                                    <label for="content_en" class="form-label">Content</label>
                                    <textarea class="form-control" id="content_en" rows="5"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="pageSlug_en" class="form-label required-field">Sayfa URL</label>
                                    <input type="text" class="form-control" id="pageSlug_en" required>
                                    <small class="text-muted">Örnek: hakkimizda, iletisim</small>
                                </div>
                            </div>
                            
                            <!-- Almanca -->
                            <div class="language-tab" data-lang="de">
                                <div class="mb-3">
                                    <label for="title_de" class="form-label">Seitentitel</label>
                                    <input type="text" class="form-control" id="title_de">
                                </div>
                                <div class="mb-3">
                                    <label for="content_de" class="form-label">Inhalt</label>
                                    <textarea class="form-control" id="content_de" rows="5"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="pageSlug_de" class="form-label required-field">Sayfa URL</label>
                                    <input type="text" class="form-control" id="pageSlug_de" required>
                                    <small class="text-muted">Örnek: hakkimizda, iletisim</small>
                                </div>
                            </div>
                        </div>
                        
                        
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="button" class="btn btn-primary" id="savePageBtn">Kaydet</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Silme Onay Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Sayfayı Sil</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong id="deletePageName"></strong> adlı sayfayı silmek istediğinize emin misiniz?</p>
                    <p class="text-danger">Bu işlem geri alınamaz!</p>
                    <input type="hidden" id="deletePageId">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Vazgeç</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Sil</button>
                </div>
            </div>
        </div>
    </div>