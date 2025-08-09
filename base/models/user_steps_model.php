<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class User_Steps_Model extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    function get_user_steps() {
        return $this->db->select('SELECT * FROM tbl_ad_user_log ORDER BY ad_date_time DESC');
    }

    function clear_user_steps() {
        $this->db->empty_table("tbl_ad_user_log");
    }
}