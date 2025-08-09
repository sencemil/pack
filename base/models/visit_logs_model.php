<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Visit_Logs_Model extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    function get_visit_logs() {
        return $this->db->select('SELECT * FROM tbl_visitors ORDER BY created_on DESC');
    }

    function clear_visit_logs() {
        $this->db->empty_table("tbl_visitors");
    }
}