<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Photos_model extends Model {
    public function __construct()
    {
        parent::__construct();
        Auth::handleLogin(); 
    }
    
    function index() {        
        $this->view->render('dashboard',false,'','site');
    }

    function load_photo($id){
        $sql='SELECT * FROM tbl_fotograflar WHERE pht_id=:id';
        $param=['id'=>$id];
        return $this->db->select($sql,$param);
    }

    function load_photos($tarih,$arama,$sayfa,$sayfaBoyutu) {                    
        // SQL sorgusu oluştur
        $sql = "SELECT SQL_CALC_FOUND_ROWS * FROM tbl_fotograflar WHERE 1=1";
        
        $params = [];
        
        // Kategori filtresi
        /*if ($kategori_id) {
            $sql .= " AND f.kategori_id = ?";
            $params[] = $kategori_id;
        }*/
        
        // Tarih filtresi
        if ($tarih) {
            $dateCondition = "";
            switch ($tarih) {
                case 'today':
                    $dateCondition = "DATE(yuklenme_tarihi) = CURDATE()";
                    break;
                case 'week':
                    $dateCondition = "YEARWEEK(yuklenme_tarihi, 1) = YEARWEEK(CURDATE(), 1)";
                    break;
                case 'month':
                    $dateCondition = "YEAR(yuklenme_tarihi) = YEAR(CURDATE()) AND MONTH(f.yuklenme_tarihi) = MONTH(CURDATE())";
                    break;
                case 'year':
                    $dateCondition = "YEAR(yuklenme_tarihi) = YEAR(CURDATE())";
                    break;
            }
            
            if ($dateCondition) {
                $sql .= " AND " . $dateCondition;
            }
        }
        
        // Arama filtresi
        if ($arama) {
            $sql .= " AND (baslik LIKE :like OR aciklama LIKE :like)";
            $searchTerm = "%$arama%";
            $params['like'] = $searchTerm;
        }
        
        // Sıralama ve sayfalama
        $sql .= " ORDER BY yuklenme_tarihi DESC";
        $sql .= " LIMIT :lim OFFSET :off";
        
        $offset = ($sayfa - 1) * $sayfaBoyutu;
        $params['lim'] = $sayfaBoyutu;
        $params['off'] = $offset;

        $fotograflar = $this->db->select($sql,$params);
        
        // Toplam kayıt sayısını al
        $totalRows = $this->db->count("SELECT FOUND_ROWS()");
        $totalPages = ceil($totalRows / $sayfaBoyutu);
        
        $response['status'] = true;
        $response['data'] = $fotograflar;
        $response['toplam_kayit'] = $totalRows;
        $response['toplam_sayfa'] = $totalPages;
        $response['sayfa'] = $sayfa;
        $response['sayfa_boyutu'] = $sayfaBoyutu;
        return $response;
    }

    function save_photo($data) {
        $this->db->insert('tbl_fotograflar',$data);
    }

    function update_photo($data,$id) {
        $this->db->update('tbl_fotograflar',$data,'pht_id='.$id);
    }

    function remove_photo() {
        
    }

    function load_category() {
        return $this->db->select('SELECT * FROM tbl_ana_kategoriler as db1 JOIN 
        tbl_alt_kategoriler as db2 ON db1.main_id=db2.ana_kategori_id');
    }
}