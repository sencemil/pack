<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Change_Password_Model extends Model
{
    public function __construct()
    {
        parent::__construct();
        //Auth::handleLogin();
        Session::init();
    }
    public function get_user_id($email) {
        $ids=$this->db->select('SELECT id,username FROM tbl_user WHERE username="'.$email.'"');
        if ($ids!=null) {
        if ($ids[0]['username']!='') {
            return $ids[0]['id'];
        } else {
            return false;
        }
        }
    }

    public function savenewpass($data){
        $postData = array(            
            'check_key' => $data['check_key'],
            'new_pass' => $data['new_pass'],
            'validate_time' => Auth::getDatetimeNow(),
            'get_new_pass_ip' => Auth::getUserIP()
        );
        $this->db->update('ad_user', $postData, "id = ".$data['ad_userid']);
        $this->sendkey($data['check_key'],$this->get_recovery_mail());
    }

    public function save_user_newpass($data){// Kullanıcı şifre değişikliği veya kurtarma talebi
        $postData = array(
            'check_key' => $data['check_key'],
            'validate_time' => Auth::getDatetimeNow(),
            'get_new_pass_ip' => Auth::getUserIP()
        );
        $this->db->update('tbl_user', $postData, "id = ".$data['nv_userid']);
        $this->send_user_key($data);
    }

    public function recovery_pass_user($data) {
        $db=$this->db->select('SELECT * FROM tbl_user WHERE username="'.$data['user'].'" AND check_key="'.$data['key'].'"');
        if ($db!=null) {
            $db=$db[0];
            $time=explode(' ', Auth::getDatetimeNow());
            $dbtime=explode(' ',$db['validate_time']);
            $f1=strtotime($time[0])-strtotime($dbtime[0]);
            $f2=strtotime($time[1])-strtotime($dbtime[1]);
            $f2=$f2 / 60;
            if ($f1==0 && $f2<=360){
                $postData = array(
                    'user_pass'=>$data['pass'],
                    'validate_time'=>Auth::getDatetimeNow(),
                    'new_pass'=>'',
                    'check_key'=>'',
                    'get_new_pass_ip' => Auth::getUserIP());
                $this->db->update('tbl_user',$postData,"id = ".$db['id']);
                Session::set('login_message', 'Şifre kurtarma işleminiz tamamlanmıştır.');
            } else {
                Session::set('login_message','Doğrulama kodunuzun süresi geçmiş.');
            }
        } else {
            Session::set('login_message','Geçersiz kullanıcı adı veya doğrulama kodu.');
        }
    }

    public function completepass($key,$ad_userid)
    {
        $db=$this->db->select("SELECT * FROM ad_user");
        $time=explode(' ', Auth::getDatetimeNow());
        $dbtime=explode(' ',$db[0]['validate_time']);
        $f1=strtotime($time[0])-strtotime($dbtime[0]);
        $f2=strtotime($time[1])-strtotime($dbtime[1]);
        $f2=$f2 / 60;
        if ($f1==0 && $f2<=360){
            if ($db[0]['check_key']==$key) {
                $postData = array(
                    'parola'=>$db[0]['new_pass'],
                    'validate_time'=>Auth::getDatetimeNow(),
                    'new_pass'=>'',
                    'check_key'=>'',
                    'get_new_pass_ip' => Auth::getUserIP());
                $this->db->update('ad_user',$postData,"id = ".$ad_userid);
                Session::set('message','Şifre değişikliği başarıyla tamamlandı.');
            } else {
                Session::set('message','Doğrulama kodunuzun süresi geçmiş veya geçersiz.');
            }
        } else {
            Session::set('message','Doğrulama kodunun süresi geçmiş.'.$ad_userid);
        }                       
    }
    
    public function sendkey($key,$param){
        try {            
            $body = '<p>Bu mail şifre değişikliği talebiniz için gönderilmiştir.</p>';
            $body.= '<p>Şifre değişikliğini tamamlamak için aşağıdaki butona tıklayınız.</p><br/>';
            $body.=' <a target="_blank" style="background-color: #199319;color: white;padding: 15px 25px;text-decoration:none;" href="'.URL.'change_password/mail_check_complete?key='.$key.'">Onayla</a>';
            $body.= '<br/><p>Şifre değişikliği talebini siz yapmadıysanız lütfen parolanızı değiştirin ve parolanızı kimseyle paylaşmayınız.</p>';

            $mail = new Mail(true, $body);
            $mail->is_HTML=true;
            $mail->Priority = 1;
            $mail->addAddress($param, 'Kayıtlı Mail Adresiniz');
            $mail->addReplyTo('noreply@teknotolia.com','No-Reply');
            $mail->Subject = 'Şifre Aktivasyon Linki';
            $mail->AltBody = 'Şifre Aktivasyon Linki';
            $mail->setFrom("noreply@teknotolia.com","Teknotolia Admin");
            $mail->sendmail();
        } catch (Exception $e) {            
            Session::set('messages',"Bir hata oluştu" . get_class($e) . ": " . $e->getMessage());
        }                    
    }

    public function send_user_key($data)
    {
        try {
            $body = '<p>Bu mail şifre kurtarma talebiniz için gönderilmiştir.</p>';
            $body.= '<p>Şifre değişikliğini tamamlamak için aşağıdaki butona tıklayınız.</p><br/>';
            $body.=' <a target="_blank" style="background-color: #199319;color: white;padding: 15px 25px;text-decoration:none;" href="'.URL.'password_recovery?key='.$data['check_key'].'&user='.$data['email'].'">Onayla</a>';
            $body.= '<br/><p>Şifre kurtarma talebini siz yapmadıysanız bu maili dikkate almayınız.</p>';

            $mail = new Mail(true, $body);
            $mail->Priority = 1;
            $mail->addAddress($data['email'], 'Teknotolia Üyesi');
            $mail->addReplyTo('noreply@teknotolia.com','No-Reply');
            $mail->Subject = 'Şifre Kurtarma Linki';
            $mail->AltBody = 'Şifre Kurtarma Linki';
            $mail->setFrom("noreply@teknotolia.com","Teknotolia Admin");
            $mail->sendmail();
        } catch (Exception $e) {
            $e->getMessage();
        }
    }

    public function get_recovery_mail() {
        $sql='SELECT id,default_mail FROM ad_user WHERE id=:id';
        $user=Session::get('user_data');
        $arr=['id'=>$user['ad_userid']];
        $data=$this->db->select($sql,$arr);
        if ($data[0]['default_mail']!=null) {
            return $data[0]['default_mail'];
        } else {
            return 'senbilgisayar@gmail.com';
        }
    }
    
       
}
