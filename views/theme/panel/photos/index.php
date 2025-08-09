
    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5><i class="bi bi-upload"></i> Fotoğraf Yükle</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?php echo URL.'admin/photos/save_photos'?>" class="dropzone" id="fotografYukleForm">
                            <div class="dz-message">
                                Dosyaları buraya sürükleyin veya tıklayarak seçin
                            </div>
                        </form>
                        <div class="mt-3">
                            
                            <select class="form-select mb-2" id="selectCategory">
                                <option value="">Kategori Seçin</option>
                                <?php if (isset($this->categories)) {
                                        foreach($this->categories as $cat) {
                                            echo '<option value="'.$cat['alt_id'].'">'.$cat['ad'].'</option>';
                                        }
                                    }
                                ?>
                            </select>
                            <button id="yuklemeBaslat" class="btn btn-primary w-100" data-url="<?php echo URL.'admin/photos/load_photos';?>">
                                <i class="bi bi-cloud-upload"></i> Yüklemeyi Başlat
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5><i class="bi bi-funnel"></i> Kategoriler</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="kategoriFiltre" class="form-label">Kategori</label>
                            <select class="form-select" id="kategoriFiltre">
                                <option value="">Tüm Kategoriler</option>
                                <?php if (isset($this->categories)) {
                                        foreach($this->categories as $cat) {
                                            echo '<option value="'.$cat['alt_id'].'">'.$cat['ad'].'</option>';
                                        }
                                    }
                                    ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="tarihFiltre" class="form-label">Tarih</label>
                            <select class="form-select" id="tarihFiltre">
                                <option value="">Tüm Zamanlar</option>
                                <option value="today">Bugün</option>
                                <option value="week">Bu Hafta</option>
                                <option value="month">Bu Ay</option>
                                <option value="year">Bu Yıl</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="aramaKelimesi" class="form-label">Arama</label>
                            <input type="text" class="form-control" id="aramaKelimesi" placeholder="Başlık veya açıklamada ara...">
                        </div>
                        <button id="filtreleBtn" class="btn btn-info w-100">
                            <i class="bi bi-filter"></i> Filtrele
                        </button>
                        <button id="filtreleriTemizle" class="btn btn-outline-secondary w-100 mt-2">
                            <i class="bi bi-x-circle"></i> Temizle
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <div class="card">
                     <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                        <h5><i class="bi bi-images"></i> Fotoğraflar</h5>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="selectAllCheckbox">
                                <label class="form-check-label" for="selectAllCheckbox">
                                    Tümünü Seç&nbsp;<span id="selectedCount">0</span> fotoğraf seçildi
                                </label>
                            </div>

                            <select id="sayfaBoyutu" class="form-select form-select-sm" style="margin-left:10px;width: auto; display: inline-block;">
                                <option value="12">12</option>
                                <option value="24">24</option>
                                <option value="48">48</option>
                                <option value="96">96</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row" id="fotograflarGrid">
                            <!-- Fotoğraflar buraya eklenecek -->
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <nav aria-label="Sayfalama">
                                    <ul class="pagination justify-content-center" id="sayfalama">
                                        <!-- Sayfalama bağlantıları buraya eklenecek -->
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fotoğraf Düzenleme Modalı -->
    <div class="modal fade" id="fotografDuzenleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Fotoğraf Bilgilerini Düzenle</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="fotografDuzenleForm">
                        <input type="hidden" id="duzenleFotografId">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <img id="duzenleFotografOnizleme" src="" class="img-fluid rounded" alt="Fotoğraf Önizleme">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Boyut: <span id="duzenleFotografBoyut"></span></label><br>
                                    <label class="form-label">Çözünürlük: <span id="duzenleFotografCozunurluk"></span></label><br>
                                    <label class="form-label">Yükleme Tarihi: <span id="duzenleFotografTarih"></span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="duzenleFotografBaslik" class="form-label">Başlık</label>
                                    <input type="text" class="form-control" id="duzenleFotografBaslik">
                                </div>
                                <div class="mb-3">
                                    <label for="duzenleFotografAciklama" class="form-label">Açıklama</label>
                                    <textarea class="form-control" id="duzenleFotografAciklama" rows="3"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="duzenleFotografKategori" class="form-label">Kategori</label>
                                    <select class="form-select" id="duzenleFotografKategori">
                                        <option value="">Kategori Seçin</option>
                                        <!-- Kategoriler buraya eklenecek -->
                                    </select>
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="duzenleFotografDurum">
                                    <label class="form-check-label" for="duzenleFotografDurum">Aktif</label>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
                    <button type="button" class="btn btn-danger" id="fotografSilBtn">
                        <i class="bi bi-trash"></i> Sil
                    </button>
                    <button type="button" class="btn btn-primary" id="fotografDuzenleKaydet">
                        <i class="bi bi-save"></i> Kaydet
                    </button>
                </div>
            </div>
        </div>
    </div>