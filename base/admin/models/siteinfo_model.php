<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Siteinfo_Model extends Model
{
    public function __construct()
    {
        parent::__construct();
        Auth::handleLogin(); 
    }

    public function siteInfo()
    {
        return $this->db->select('SELECT * FROM tbl_site_info',[], 'fetchOne');
    }

    public function editSave($data)
    {
        return $this->db->upsert('tbl_site_info', $data);
    }

}
