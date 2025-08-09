<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Login extends Controller {

    function __construct() {
        parent::__construct();
        Session::init();
    }

    function index()
    {
        $err_message=Session::get('error_message');
        if ($err_message!=null) {
            $this->view->message=$err_message;
            Session::set('error_message',null);
        }
        if (isset($_GET['link'])) {
            $this->view->rtrnTo=$_GET['link'];
        }
        if (isset($_GET['sys_id']) && isset($_GET['hash'])) {
            $this->model->rfc_login($_GET['sys_id'],$_GET['hash']);
        } else
        if (isset($_GET['user']) && isset($_GET['pass'])) {
            $this->model->apk_login($_GET['user'],$_GET['pass']);
        } else {
            $this->view->title = 'Yönetim Paneli';
            $this->view->render('login/index',false,'','panel');
        }
    }

    function run()
    {
        $this->model->run();   
    }


}
