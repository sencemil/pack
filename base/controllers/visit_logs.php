<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Visit_Logs extends Controller {
function __construct() {
        parent::__construct();
        Session::init();
        Auth::handleLogin();
    }

    function index() {
        $user=Session::get('user_data');
        $this->view->user = $user;
        if ($user['ad_userid']!=1) { 
            $this->view->error = 'Yetkisiz erişim engellendi.'; 
        } else {
            $this->view->title = SERVER_INFO;
            $this->view->js='<script src="'.$this->setversion->create('visitlogs.js',0,'js').'"></script>'."\n";
            $this->view->css='<link rel="stylesheet" href="'.$this->setversion->create('style.css',0,'css').'">'."\n";
            $this->view->dbgrid=$this->model->get_visit_logs();
            $this->view->render('visit_logs',false,'','eymak');
        }
    }

    function clear_logs() {
        header('content-type: application/json');
        $user=Session::get('user_data');
        if ($user['ad_userid']!=1) { 
            $msg =['status'=>false,'message'=>'Bu işlem için yetki verilmedi.']; 
        } else {
            $this->model->clear_visit_logs();
            $msg =['status'=>true,'message'=>'İşlem başarılı.'];
        }
        echo json_encode($msg);
    }

}