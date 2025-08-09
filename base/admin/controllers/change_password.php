<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');
  class Change_Password extends Controller {
    
    function __construct() {
      parent::__construct();
      Session::init();
      //Auth::handleLogin();
    }

    
    function index() {
        
        $this->view->title = SERVER_INFO.' | Şifre Değiştir';
        $this->view->user = Session::get('user_data');

        //$this->view->default_css=$this->setversion->create('mt-panel.css',1,'css');
        $this->view->js='<script src="'.$this->setversion->create('scripts.js',0,'js').'"></script>';
        $this->view->css='<link rel="stylesheet" href="'.$this->setversion->create('style.css',0,'css').'">'."\n";       
        $this->view->render('sifredegis',false,'','eymak');
    }

    public function randString($n=10) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';

        for ($i = 0; $i < $n; $i++) {
            $index = rand(0, strlen($characters) - 1);
            $randomString .= $characters[$index];
        }

        return $randomString;
    }

    function mail_check_complete(){
        if(isset($_GET['key'])){
            $key=$_GET['key'];
            $this->model->completepass($key,Session::get('ad_userid'));
            Session::set('messages','Şifre değişikliğiniz onaylanmıştır.');
            header('location: ' . URL);
        } else {
            Session::set('messages','Şifre değişikliği sırasında hata oluştu.'.Session::get('ad_userid'));
            header('location: ' . URL);
        }
    }

    function password_complete(){
        if(isset($_POST['recover-key']) && isset($_POST['recover-user']) && isset($_POST['password1']) && isset($_POST['password2'])){
            $key=$_POST['recover-key'];
            $user=$_POST['recover-user'];
            $new1=$_POST['password1'];
            $new2=$_POST['password2'];
            if ($new1==$new2 && strlen($new1)>=8) {
                $pass=Hash::create('sha256', $new1, HASH_PASSWORD_KEY);
                $data=['user'=>$user,'key'=>$key,'pass'=>$pass];
                $this->model->recovery_pass_user($data);
                header('location: ' . URL . 'login');
            }
        } else {
            Session::set('login_message','Şifre değişikliği sırasında hata oluştu.'.Session::get('ad_userid'));
            header('location: ' . URL . 'login');
        }
    }

    function password_recovery(){
        if(isset($_GET['key']) && isset($_GET['user'])){
            $data=['key'=>$_GET['key'],'user'=>$_GET['user']];
            Session::set('change-password',$data);
            header('location: ' . URL . 'sifre_al/yeni_sifre');
        } else {
            Session::set('login_message','Şifre değişikliği sırasında hata oluştu.');
            header('location: ' . URL . 'login');
        }
    }
    
    function sendpass() {
        header('content-type: application/json');
        $msg=['status'=>false];
        if (isset($_POST['password1']) && isset($_POST['password2'])) {
            $data = array();
            $user=Session::get('user_data');                
            $data['new_pass'] = Hash::create('sha256', $_POST['password1'], HASH_PASSWORD_KEY);                
            $data['check_key'] = $this->randString(10);
            $data['ad_userid']=$user['ad_userid'];
            $this->model->savenewpass($data);
            Session::set('messages','Şifre değişikliğinizi tamamlamak için onay mailinizden onay linkine tıklayınız.');
            $msg=['status'=>true,'url'=>URL];
        }
        echo json_encode($msg);
    }

    function user_sendpass() {
        if (isset($_POST['registered-email'])) {
            $email=$_POST['registered-email'];
            if ($email!='') {
                $data = array();
                $id=$this->model->get_user_id($email);
                if ($id!=false) {
                    $data['check_key'] = $this->randString(10);
                    $data['nv_userid']=$id;
                    $data['email']=$email;
                    $this->model->save_user_newpass($data);
                    //header('location: ' . URL . 'sifre-al');
                }
            }
        }
    }
                    
}
