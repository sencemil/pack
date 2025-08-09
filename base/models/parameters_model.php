<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Parameters_Model extends Model
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function get_param() {
        return $this->db->select("SELECT * FROM tbl_parameters LIMIT 1");
    }

    public function get_selected_param($param) {
        $sql="SELECT * FROM tbl_parameters WHERE param_uuid=:param";
        $arg=['param'=>$param];
        return $this->db->select($sql,$arg);
    }

    public function get_grid_list() {
        return $this->db->select("SELECT * FROM tbl_parameters WHERE visibility=1 ORDER BY param_uuid ASC");
    }

    public function save_data($data) {
        $this->db->insert("tbl_parameters",$data);
    }

    public function update_data($data,$uuid) {
        $this->db->update("tbl_parameters",$data,'param_uuid='.$uuid);
    }

    public function remove_param($uid) {
        $this->db->delete('tbl_parameters','param_uuid='.$uid);
    }

}