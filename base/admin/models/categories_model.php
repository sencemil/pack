<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Categories_Model extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    function load_categories() {
        $mainCategory=$this->db->select('SELECT main_id,ad FROM tbl_ana_kategoriler');
        foreach($mainCategory as &$val) {
            $val['subCategories']=$this->load_sub_category($val['main_id']);
        }
        return $mainCategory;
    }

    function load_sub_category($id) {
        $sql='SELECT alt_id,ad FROM tbl_alt_kategoriler WHERE ana_kategori_id=:id';
        $arr=['id'=>$id];
        return $this->db->select($sql,$arr);
    }

    function find_category($url) {
        $sql='SELECT main_id,ad FROM tbl_ana_kategoriler WHERE catLink=:url';
        $arr=['url'=>$url];
        return $this->db->select($sql,$arr);
    }
}