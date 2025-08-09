<?php
// PageBuilder class for building page queries with optional SEO and author data
class PageBuilder extends Controller {
    private $withSeo = false;
    private $withAuthor = false;
    private $slugs;

    public function __construct($slug,$fullParams) {
        parent::__construct();
        Session::init();
        $this->slugs = ['slug' => $slug,'params'=>$fullParams];
    }

    public function withSeo()    { $this->withSeo = true; return $this; }
    public function withAuthor() { $this->withAuthor = true; return $this; }

    public function build() {
        $lang = Session::get('locales') ?: 'tr';
        $segments = array_values(array_filter($this->slugs['params'] ?? []));
        // Örn: /tr/elektronik/telefon/akilli
        // segments = ['elektronik','telefon','akilli']

        // 1) Son segment sayfa olabilir; önce kategoriyi çözelim.
        //    Eğer hiç segment yoksa ana sayfa/sabit sayfa akışı
        $page = null;
        $product = [];
        $categoryId = null;
       
        if (empty($segments)) {
            // Ana sayfa gibi tekil bir içerik. Mevcut sorgunu koruyorum:
            $page = $this->fetchSinglePageBySlug($this->slugs['slug']);
        } else {
            // A) Son segmenti hariç bırakarak kategori zincirini çöz
            $catSegments = $segments;
            $last = array_pop($catSegments);

            $categoryId = $this->model->resolveCategoryByPath($lang, $catSegments);
            if (!$categoryId && !empty($catSegments)) {
                return $this->render404();
            }

            // B) Son segment sayfa mı kategori mi?
            //    1) Bu slug ile kategori var mı? (category_slug_map içinde child)
            $maybeChildCat = $this->model->resolveCategoryByPath($lang, array_merge($catSegments, [$last]));

            if ($maybeChildCat) {
                // Kategori sayfası
                $categoryId = $maybeChildCat;

                // Bu kategorinin alt kategorileri & sayfaları
                $children = $this->model->getCategoryChildren($categoryId, $lang);
                $pages    = $this->model->listPagesInCategory($categoryId, $lang);

                $page = [
                    'title' => $this->getCategoryTitle($categoryId, $lang),
                    'content' => null,
                    'is_category' => 1,
                    'children' => $children,
                    'pages' => $pages
                ];
            } else {
                // Sayfa dene
                if (!$categoryId) {
                    // root altında bir sayfa
                    $page = $this->model->getPageBySlugInCategory(0, $lang, $last); // root için 0 kabul ediyorsan
                } else {
                    $page = $this->model->getPageBySlugInCategory($categoryId, $lang, $last);
                }

                if (!$page) {
                    return $this->render404();
                }
            }
        }

        // SEO/Author joinlerini korumak istersen mevcut şablonunu uygula
        $this->view->pageContent = ['pageInfo' => $page, 'productInfo' => $product];
        $this->view->pageData    = $this->model->load_all_pages($lang);
        $this->view->siteInfo    = $this->model->get_site_info();
        $this->view->url         = $this->slugs['slug'];
        $this->view->category    = $this->model->get_category_tree($lang);
        $this->view->render($this->slugs['slug'], false, '', 'site');
    }

    private function fetchSinglePageBySlug($slug) {
        $query = "SELECT p.* FROM page_contents p WHERE p.slug = :slug LIMIT 1";
        $data  = ['slug' => $slug];
        $rows  = $this->model->get_page($query, $data);
        return $rows ? $rows[0] : null;
    }

    private function getCategoryTitle($catId, $lang) {
        $sql = "SELECT title FROM category_i18n WHERE category_id=:id AND language_code=:lang LIMIT 1";
        $row = $this->model->get_page($sql, ['id'=>$catId,'lang'=>$lang]);
        return $row[0]['title'] ?? '';
    }

    private function render404() {
        http_response_code(404);
        // burada kendi 404 render’ını çağır
        die('404');
    }
}
