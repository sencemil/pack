<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class pages extends Controller {
    function __construct() {
        parent::__construct();
        Auth::handleLogin();
        Session::init();
    }

    function index() {
        $this->view->title = SERVER_INFO.' - Yönetim Paneli';
        $this->view->user = Session::get('user_data');
        $js='<script src="'.$this->setversion->create('pages.js',0,'js').'"></script>';
        $this->view->js=$js;
        $this->view->css='<link rel="stylesheet" href="'.$this->setversion->create('style.css',0,'css').'">'."\n";
        $this->view->render('pages/index',false,'','panel');
    }

    function pages_actions() {
        header('Content-Type: application/json');
        $action = $_POST['action'] ?? '';
        error_log('Action: '.$action);
        $response = ['success' => false, 'message' => ''];
        try {
            switch ($action) {
                case 'get_pages':
                    $pages=$this->model->get_pages(); 
                    if ($pages === false) {
                        throw new Exception('Sayfalar yüklenemedi!');
                    }               
                    $response['success'] = true;
                    $response['pages'] = $pages;
                break;
            
                case 'save_page':
                    $pageId = $_POST['page_id'] ?? 0;
                    $slug = $this->seflink($_POST['slug']);
                    $pageId=$this->model->save_page($pageId, $slug);
                    $languages = ['tr', 'en', 'de'];
                    
                    foreach ($languages as $lang) {
                        $title = $_POST['titles'][$lang] ?? '';
                        $content = $_POST['contents'][$lang] ?? '';
                        $langslug = $this->seflink($_POST['slugs'][$lang]) ?? '';
                        if ($lang === 'tr' && empty($title)) {
                            throw new Exception('Türkçe başlık zorunludur!');
                        }
                        
                        // Var olan içeriği kontrol et
                        $stmt = $this->model->check_page_contents($pageId, $lang);
                        
                        if ($stmt> 0) {
                            // Güncelle
                             $data = [
                                'slug' => $langslug,
                                'title' => $title,
                                'content' => $content
                                ];
                            $stmt=$this->model->update_page_contents($pageId,$lang,$data);
                            if (!$stmt) {
                                throw new Exception('Sayfa içeriği güncellenemedi!');
                            }
    
                        } else if (!empty($title)) {
                            // Ekle (sadece başlık varsa)
                            $data = [
                                'page_id' => $pageId,
                                'language_code' => $lang,
                                'slug' => $langslug,
                                'title' => $title,
                                'content' => $content
                            ];
                            $stmt = $this->model->save_page_contents($data);
                            if (!$stmt) {
                                throw new Exception('Sayfa içeriği eklenemedi!');
                            }
                        }
                    }
                    
                    
                    $response['success'] = true;
                    $response['message'] = 'Sayfa başarıyla kaydedildi!';
                    $response['page_id'] = $pageId;
                    break;
                    
                case 'delete_page':
                    $pageId = $_POST['page_id'];
                    $pageId=$this->model->delete_page($pageId);
                    if ($pageId) {
                         $response['success'] = true;
                         $response['message'] = 'Sayfa başarıyla silindi!';
                    }
                    break;
                    
                default:
                    $response['message'] = 'Geçersiz işlem!';
                    break;
            }

        } catch (Exception $e) {
            error_log('Hata: '.$e->getMessage());
            $response['message'] = $e->getMessage();
        }

        echo json_encode($response);
    }

    function save_pages() {

    }

    function remove_product() {

    }

    function save_category() {
        header('Content-Type: application/json');
        $response=['status'=>false];
        try {
            // Filtre parametreleri
            $type = isset($_POST['category']) ? $_POST['category'] : null;
            $ad=isset($_POST['ad']) ? $_POST['ad']: null;
            $id=isset($_POST['id']) ? $_POST['id']: null;
            $parent_id=isset($_POST['parentId']) ? $_POST['parentId']: null;
            //$aciklama=isset($_POST['aciklama'])?$_POST['aciklama']:null;
            if ($ad==null) {
                throw new Exception('Kategori adı boş olamaz.');
            }    
                switch($type) {
                    case 'main': 
                            $data=['ad'=>$ad,'main_id'=>$id,'catLink'=>$this->seflink($ad)];    
                            $ret=$this->model->save_main_category($data);
                            $category=$this->model->load_categories();
                            $response=['status'=>true,'category'=>$category,'lastId'=>$id];
                    break;
                    case 'sub': 
                            if($parent_id==null) {
                                throw new Exception('Ana kategori seçiniz.');
                            }
                            $data=['ad'=>$ad,'ana_kategori_id'=>$parent_id,'alt_id'=>$id,'catLink'=>$this->seflink($ad)];
                            $ret=$this->model->save_sub_category($data);
                            $category=$this->model->load_categories();
                            $response=['status'=>true,'category'=>$category,'lastId'=>$parent_id];
                    break;
                    default:
                            throw new Exception('Kategori tipi seçiniz.');}
                if($ret==false) {
                    throw new Exception('Kayıt işlemi başarısız.');
                }                
        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }
        echo json_encode($response);

    }

    function remove_categories() {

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