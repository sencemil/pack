<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Visitors extends Controller {
    function __construct() {
        parent::__construct();
        //Session::init(); // Çerez ve oturum gerekli ise çağırılır yoksa kullanılmayabilir
    }

    function post() {
        $this->model->add_visitors_info($this->visitor_data);
    }
}