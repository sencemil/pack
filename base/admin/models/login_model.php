<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Login_Model extends Model
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function rfc_login($rfcid=null,$hash=null) {
        if ($rfcid!=null && $hash!=null) {
            $sth = $this->db->prepare("SELECT * FROM ad_user WHERE
                rfc_card_id = :rfc AND validate_key = :check_key");
            $sth->execute([':rfc' => $rfcid,':check_key' =>$hash]);
            $data = $sth->fetch();
            $count = $sth->rowCount();
            if ($count > 0) {
                $this->set_login($data);
            } else {
                Session::set('error_message','Oturum bilgileri hatalı!');
                header('location:' . URL . 'login');
            }
        } else {
            Session::set('error_message','Oturum bilgileri hatalı!');
            header('location:' . URL . 'login');
        }
    }

    public function apk_login($user=null,$pass=null) {
        if ($user!=null && $pass!=null) {
            $pass=Hash::create('sha256', $pass, HASH_PASSWORD_KEY);
            $sth = $this->db->prepare("SELECT * FROM ad_user WHERE
                kadi = :kadi AND parola = :pass");
            $sth->execute([':kadi' => $user,':pass' =>$pass]);
            $data = $sth->fetch();
            $count = $sth->rowCount();
            if ($count > 0) {
                $this->set_login($data);
            } else {
                Session::set('error_message','Oturum bilgileri hatalı!');
                header('location:' . URL . 'login');
            }
        } else {
            Session::set('error_message','Oturum bilgileri hatalı!');
            header('location:' . URL . 'login');
        }
    }

    public function run()
    {
        if (isset($_POST['username'])){
            $kadi=$_POST['username'];
        }
        if (isset($_POST['password'])){
            $pass=$_POST['password'];
        }
        if (isset($_POST['location']) && ($_POST['location']!=null)) {
            $location=$_POST['location'];
        } else {
            $location='dashboard';
        }
        /*if(isset($_POST['g-recaptcha-response'])){
            $captcha=$_POST['g-recaptcha-response'];
        }
        if(!$captcha){
            Session::set('error_message','Geçersiz captcha doğrulaması!');
            header('location:'.URL.'login');
            exit;
        }
        $secretKey = "GOOGLE_RECAPTCHA KEY";
        $ip = $_SERVER['REMOTE_ADDR'];
        $response=file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=".$secretKey."&response=".$captcha."&remoteip=".$ip);
        $responseKeys = json_decode($response,true);
        if(intval($responseKeys["success"]) !== 1) {
            Session::set('error_message',json_encode($responseKeys['error-codes']));
            header('location:'.URL.'login');
        } else {*/
        if (isset($kadi) && isset($pass)){
            $sth = $this->db->prepare(
                "SELECT id, kadi,parola,theme,user_level,cloud_token,user_detail 
                 FROM ad_user WHERE kadi = :kadi AND parola = :parola");
            $sth->execute(
                [':kadi' => $kadi,
                ':parola' => Hash::create('sha256', $pass, HASH_PASSWORD_KEY)]);
            $data = $sth->fetch();
            $count = $sth->rowCount();
            if ($count > 0) {
                $this->set_login($data,$location);
            } else {
                Session::set('error_message','Kullanıcı adı ve/veya şifre hatalı!');
                header('location:' . URL . 'login');
            }
        } else {
            Session::set('error_message','Geçersiz oturum açma girişimi!');
            header('location:' . URL . 'login');
        }
    //}
    }

    function set_login($data,$location=null){
        $user=['ad_userid'=>$data['id'],
               'userName'=>$data['kadi'],
               'user_level'=>$data['user_level'],
               'user_detail'=>$data['user_detail']
                ];
        Session::init();
        Session::set('ad_loggedIn', true);
        Session::set('messages', '');
        Session::set('message', 'Hoşgeldin ' . $data['kadi']);
        Session::set('user_data', $user);
        Session::set('default_theme',$data['theme']);
        $conip = Auth::getUserIP();
        $this->db->update('ad_user', 
                         ['last_con_ip' => $conip],
                          "id = {$data['id']}");
        if ($data['id']>1) {
            $user['login_status']='loggedin';
            $adlog=['json_process'=>json_encode($user,true)];
            $this->db->insert('tbl_ad_user_log',$adlog);
        }
        if($location!=null) {
            header('location:' . URL .'admin/'. $location); 
        }else {
            header('location:' . URL);
        }
    }

}
