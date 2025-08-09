<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Visitors_Model extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function add_visitors_info($data) {
        $this->db->insert('tbl_visitors',$data);
    }
}