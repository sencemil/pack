<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class products extends Controller {
    function __construct() {
        parent::__construct();
        Auth::handleLogin();
        Session::init();
    }

    function index() {
        $this->view->title = SERVER_INFO.' - Yönetim Paneli';
        $this->view->user = Session::get('user_data');
        $js='<script src="'.$this->setversion->create('products.js',0,'js').'"></script>';
        $this->view->js=$js;
        $this->view->css='<link rel="stylesheet" href="'.$this->setversion->create('style.css',0,'css').'">'."\n";
        
        $this->view->render('products/index',false,'','panel');
    }

    function load_categories() {
        header('Content-Type: application/json');
        $response=['status'=>false];
        try {
            $lang = Session::get('locales') ?: 'tr';
            // model: get_category_tree(lang) -> eski yapıya benzer JSON
            $category = $this->model->get_category_tree($lang);
            $response=['status'=>true,'category'=>$category];
        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }
        echo json_encode($response);
    }

    function load_category_i18n() {
        header('Content-Type: application/json');
        $response = ['status'=>false];
        try {
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            if ($id <= 0) throw new Exception('Geçersiz kategori id');

            $rows = $this->model->get_category_translations($id); // aşağıda model
            $map = [];
            foreach ($rows as $r) {
                $map[$r['language_code']] = [
                    'name' => $r['title'],
                    'slug' => $r['slug']
                ];
            }
            $response = ['status'=>true, 'translations'=>$map];
        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }
        echo json_encode($response);
    }


    function save_products() {

    }

    function remove_product() {

    }
    // YENİ: Yeni tabloya göre kayıt/güncelle
    function save_category() {
        header('Content-Type: application/json');
        $response = ['status' => false];

        try {
            $type        = $_POST['category'] ?? null; // 'main' | 'sub'
            $id          = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $parent_id   = isset($_POST['parentId']) ? (int)$_POST['parentId'] : null;
            $translations = isset($_POST['translations']) 
                ? json_decode($_POST['translations'], true) 
                : null;

            if (!is_array($translations) || empty($translations['tr']['name'])) {
                throw new Exception('TR dili için kategori adı boş olamaz.');
            }

            // Kategori tipi kontrol
            if ($type === 'main') {
                $parent_id = null;
            } elseif ($type === 'sub') {
                if (!$parent_id) throw new Exception('Ana kategori seçiniz.');
            } else {
                throw new Exception('Kategori tipi seçiniz.');
            }

            // INSERT / UPDATE
            if ($id > 0) {
                $this->model->update_category($id, $parent_id, 0, 1);
            } else {
                $id = $this->model->create_category($parent_id, 0, 1);
            }

            // Çok dillileri ekle / güncelle
            foreach ($translations as $lang => $t) {
                $title = trim($t['name'] ?? '');
                $slug  = trim($t['slug'] ?? '');
                if ($title || $slug) {
                    if (!$slug && $title) $slug = $this->seflink($title);
                    $this->model->upsert_category_i18n($id, $lang, $title, $slug);
                }
            }

            // Listeyi döndür
            $tree = $this->model->get_category_tree('tr');

            $response = [
                'status'  => true,
                'category'=> $tree,
                'lastId'  => ($type === 'main') ? $id : $parent_id
            ];

        } catch (PDOException $e) {
            $msg = $e->getMessage();
            if (stripos($msg, 'uq_lang_parent_slug') !== false) {
                $response['message'] = 'Bu parent altında aynı slug zaten var.';
            } else {
                $response['message'] = $msg;
            }
        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }

        echo json_encode($response);

    }


    function remove_category() {
        header('Content-Type: application/json');
        $response = ['status'=>false];

        try {
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            if ($id <= 0) throw new Exception('Geçersiz kategori ID.');

            // Bu kategori ana kategori mi?
            $cat = $this->model->get_category_by_id($id);
            if (!$cat) throw new Exception('Kategori bulunamadı.');

            if ($cat['parent_id'] === null) {
                // Ana kategori -> alt var mı?
                $count = $this->model->count_subcategories($id);
                if ($count > 0) {
                    throw new Exception('Bu ana kategorinin alt kategorileri var, önce onları silin.');
                }
            }

            // Silme işlemi
            $this->model->delete_category($id);

            $response = ['status'=>true, 'message'=>'Kategori silindi.'];

        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }

        echo json_encode($response);
    }

    function catLink() {        
        $category=$this->model->load_categories();
        $main=[]; 
        $subCat=[];
        foreach($category as $val) {
            $main['catLink']=$this->seflink($val['ad']);
            $main['main_id']=$val['main_id'];
            $main['ad']=$val['ad'];
            echo '<pre>';
            var_dump($main);
            echo '</pre>';
            $set=$this->model->save_main_category($main);
            echo '<pre>';
            var_dump($set);
            echo '</pre>';
            foreach($val['subCategories'] as $subVal) {
                $subCat['catLink']=$this->seflink($subVal['ad']);
                $subCat['alt_id']=$subVal['alt_id'];
                $subCat['ad']=$subVal['ad'];
                $subCat['ana_kategori_id']=$val['main_id'];
                $ret=$this->model->save_sub_category($subCat);
            }
        }
    }

    function seflink($str, $options = array())
    {
        $exp = explode('|',$str);
        $str = $exp[0];
        $str = mb_convert_encoding((string)$str, 'UTF-8', mb_list_encodings());
        $defaults = array(
            'delimiter' => '-',
            'limit' => null,
            'lowercase' => true,
            'replacements' => array(),
            'transliterate' => true
        );
        $options = array_merge($defaults, $options);
        $char_map = array(
            // Latin
            'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'Å' => 'A', 'Æ' => 'AE', 'Ç' => 'C',
            'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E', 'Ì' => 'I', 'Í' => 'I', 'Î' => 'I', 'Ï' => 'I',
            'Ð' => 'D', 'Ñ' => 'N', 'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O', 'Ő' => 'O',
            'Ø' => 'O', 'Ù' => 'U', 'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U', 'Ű' => 'U', 'Ý' => 'Y', 'Þ' => 'TH',
            'ß' => 'ss',
            'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'æ' => 'ae', 'ç' => 'c',
            'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
            'ð' => 'd', 'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'ő' => 'o',
            'ø' => 'o', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ű' => 'u', 'ý' => 'y', 'þ' => 'th',
            'ÿ' => 'y',
            // Latin symbols
            '©' => '(c)',
            // Greek
            'Α' => 'A', 'Β' => 'B', 'Γ' => 'G', 'Δ' => 'D', 'Ε' => 'E', 'Ζ' => 'Z', 'Η' => 'H', 'Θ' => '8',
            'Ι' => 'I', 'Κ' => 'K', 'Λ' => 'L', 'Μ' => 'M', 'Ν' => 'N', 'Ξ' => '3', 'Ο' => 'O', 'Π' => 'P',
            'Ρ' => 'R', 'Σ' => 'S', 'Τ' => 'T', 'Υ' => 'Y', 'Φ' => 'F', 'Χ' => 'X', 'Ψ' => 'PS', 'Ω' => 'W',
            'Ά' => 'A', 'Έ' => 'E', 'Ί' => 'I', 'Ό' => 'O', 'Ύ' => 'Y', 'Ή' => 'H', 'Ώ' => 'W', 'Ϊ' => 'I',
            'Ϋ' => 'Y',
            'α' => 'a', 'β' => 'b', 'γ' => 'g', 'δ' => 'd', 'ε' => 'e', 'ζ' => 'z', 'η' => 'h', 'θ' => '8',
            'ι' => 'i', 'κ' => 'k', 'λ' => 'l', 'μ' => 'm', 'ν' => 'n', 'ξ' => '3', 'ο' => 'o', 'π' => 'p',
            'ρ' => 'r', 'σ' => 's', 'τ' => 't', 'υ' => 'y', 'φ' => 'f', 'χ' => 'x', 'ψ' => 'ps', 'ω' => 'w',
            'ά' => 'a', 'έ' => 'e', 'ί' => 'i', 'ό' => 'o', 'ύ' => 'y', 'ή' => 'h', 'ώ' => 'w', 'ς' => 's',
            'ϊ' => 'i', 'ΰ' => 'y', 'ϋ' => 'y', 'ΐ' => 'i',
            // Turkish
            'Ş' => 'S', 'İ' => 'I', 'Ç' => 'C', 'Ü' => 'U', 'Ö' => 'O', 'Ğ' => 'G',
            'ş' => 's', 'ı' => 'i', 'ç' => 'c', 'ü' => 'u', 'ö' => 'o', 'ğ' => 'g',
            // Russian
            'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D', 'Е' => 'E', 'Ё' => 'Yo', 'Ж' => 'Zh',
            'З' => 'Z', 'И' => 'I', 'Й' => 'J', 'К' => 'K', 'Л' => 'L', 'М' => 'M', 'Н' => 'N', 'О' => 'O',
            'П' => 'P', 'Р' => 'R', 'С' => 'S', 'Т' => 'T', 'У' => 'U', 'Ф' => 'F', 'Х' => 'H', 'Ц' => 'C',
            'Ч' => 'Ch', 'Ш' => 'Sh', 'Щ' => 'Sh', 'Ъ' => '', 'Ы' => 'Y', 'Ь' => '', 'Э' => 'E', 'Ю' => 'Yu',
            'Я' => 'Ya',
            'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'yo', 'ж' => 'zh',
            'з' => 'z', 'и' => 'i', 'й' => 'j', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o',
            'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'c',
            'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sh', 'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu',
            'я' => 'ya',
            // Ukrainian
            'Є' => 'Ye', 'І' => 'I', 'Ї' => 'Yi', 'Ґ' => 'G',
            'є' => 'ye', 'і' => 'i', 'ї' => 'yi', 'ґ' => 'g',
            // Czech
            'Č' => 'C', 'Ď' => 'D', 'Ě' => 'E', 'Ň' => 'N', 'Ř' => 'R', 'Š' => 'S', 'Ť' => 'T', 'Ů' => 'U',
            'Ž' => 'Z',
            'č' => 'c', 'ď' => 'd', 'ě' => 'e', 'ň' => 'n', 'ř' => 'r', 'š' => 's', 'ť' => 't', 'ů' => 'u',
            'ž' => 'z',
            // Polish
            'Ą' => 'A', 'Ć' => 'C', 'Ę' => 'e', 'Ł' => 'L', 'Ń' => 'N', 'Ó' => 'o', 'Ś' => 'S', 'Ź' => 'Z',
            'Ż' => 'Z',
            'ą' => 'a', 'ć' => 'c', 'ę' => 'e', 'ł' => 'l', 'ń' => 'n', 'ó' => 'o', 'ś' => 's', 'ź' => 'z',
            'ż' => 'z',
            // Latvian
            'Ā' => 'A', 'Č' => 'C', 'Ē' => 'E', 'Ģ' => 'G', 'Ī' => 'i', 'Ķ' => 'k', 'Ļ' => 'L', 'Ņ' => 'N',
            'Š' => 'S', 'Ū' => 'u', 'Ž' => 'Z',
            'ā' => 'a', 'č' => 'c', 'ē' => 'e', 'ģ' => 'g', 'ī' => 'i', 'ķ' => 'k', 'ļ' => 'l', 'ņ' => 'n',
            'š' => 's', 'ū' => 'u', 'ž' => 'z'
        );
        $str = preg_replace(array_keys($options['replacements']), $options['replacements'], $str);
        if ($options['transliterate']) {
            $str = str_replace(array_keys($char_map), $char_map, $str);
        }
        $str = preg_replace('/[^\p{L}\p{Nd}]+/u', $options['delimiter'], $str);
        $str = preg_replace('/(' . preg_quote($options['delimiter'], '/') . '){2,}/', '$1', $str);
        $str = mb_substr($str, 0, ($options['limit'] ? $options['limit'] : mb_strlen($str, 'UTF-8')), 'UTF-8');
        $str = trim($str, $options['delimiter']);
        return $options['lowercase'] ? mb_strtolower($str, 'UTF-8') : $str;
    }
}