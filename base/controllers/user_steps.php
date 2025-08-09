<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class User_Steps extends Controller {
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
            $this->view->js='<script src="'.$this->setversion->create('logger.js',0,'js').'"></script>'."\n";
            $this->view->css='<link rel="stylesheet" href="'.$this->setversion->create('style.css',0,'css').'">'."\n";
            $this->view->dbgrid=$this->model->get_user_steps();
            $this->view->render('user_steps',false,'','eymak');
        }
    }

    function clear_logs() {
        header('content-type: application/json');
        $user=Session::get('user_data');
        if ($user['ad_userid']!=1) { 
            $msg =['status'=>false,'message'=>'Bu işlem için yetki verilmedi.']; 
        } else {
            $this->model->clear_user_steps();
            $msg =['status'=>true,'message'=>'İşlem başarılı.'];
        }
        echo json_encode($msg);
    }

}