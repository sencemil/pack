    <div class="container py-5" id="parameters" 
         data-url="<?php echo URL.'admin/products/load_categories'?>"
         data-save="<?php echo URL.'admin/products/save_category'?>"
         data-remove="<?php echo URL.'admin/products/remove_category'?>"
         data-trans="<?php echo URL.'admin/products/load_category_i18n'?>">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-diagram-3"></i> Kategori Yönetimi <span class="text-black" title="Değiştirmek için yönetici ile iletişime geçin.">(Ürünler Sayfasına Bağlıdır)</span></h5>
                        <button id="addMainCategory" class="btn btn-sm btn-light">
                            <i class="bi bi-plus-lg"></i> Ana Kategori Ekle
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="categoriesAccordion">
                            <!-- Kategoriler buraya eklenecek -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>