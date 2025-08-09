<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Index_Model extends Model
{
    public function __construct()
    {
        parent::__construct();
    }
    
    function load_categories() {
        $mainCategory=$this->db->select('SELECT main_id,ad,catLink,page_id FROM tbl_ana_kategoriler');
        foreach($mainCategory as &$val) {
            $val['subCategories']=$this->load_sub_category($val['main_id']);
        }
        return $mainCategory;
    }

    function load_sub_category($id) {
        $sql='SELECT alt_id,ad,catLink FROM tbl_alt_kategoriler WHERE ana_kategori_id=:id';
        $arr=['id'=>$id];
        return $this->db->select($sql,$arr);
    }

    function load_all_pages($lang) {
        $sql="SELECT p.is_category, p.slug, pc.* 
                FROM pages AS p 
                INNER JOIN page_contents AS pc ON p.id = pc.page_id
                WHERE pc.language_code =:lang 
                GROUP BY p.id, p.is_category, p.slug, pc.id, pc.page_id, pc.language_code, pc.title, pc.content
                ORDER BY pc.page_id ASC";
        $arr=['lang'=>$lang];
        return $this->db->select($sql,$arr);
    }

    function get_site_info() {
        $sql='SELECT * FROM tbl_site_info';
        return $this->db->select($sql,[],'fetchOne');
    }   
}