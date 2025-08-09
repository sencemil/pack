<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Dashboard_Model extends Model
{
    public function __construct()
    {
        parent::__construct();
        Auth::handleLogin(); 
    }

    public function setTheme($id,$theme)
    {
        $this->db->update('ad_user',$theme,'id='.$id);
    }

    public function get_viewing_pages($day) {
        $sql='SELECT user_ip_address,query_str_get FROM tbl_visitors WHERE created_on > :a_day_ago GROUP BY user_ip_address,query_str_get';
        $date = new DateTime();
        $date->modify('-1 day');
        $arr=['a_day_ago'=>$date->format('Y-m-d')];
        return $this->db->select($sql,$arr);
    }

    public function get_online_user() {
        $sql='SELECT user_ip_address FROM tbl_visitors WHERE created_on > :a_min_ago GROUP BY user_ip_address';
        $ago= date('Y-m-d H:i:s', time()-60);
        $arr=['a_min_ago'=>$ago];
        $user=$this->db->select($sql,$arr);
        return sizeof($user);
    }

    public function siteContact()
    {
        return $this->db->select("SELECT id,state FROM sitecontact WHERE state=0");
    }

    public function send_database_backup($link)
    {
        try {
            error_log('Veritabanı yedeği gönderiliyor. '.$link);
            $body = '<p>Bu mail Teknotolia.com veri yedeklemesi için gönderilmiştir.</p>';
            $body.= '<p>Veri tabanı yedeği ektedir..</p><br/>';
            $body.= '<p>Teknotolia.com</p>';
            $mail = new Mail(true, $body);
            $mail->Priority = 1;
            $mail->addAddress('senbilgisayar@gmail.com', 'Teknotolia Veritabanı Yedeği');
            $mail->addReplyTo('noreply@teknotolia.com','No-Reply');
            $mail->addAttachment($link);
            $mail->Subject = 'Teknotolia Veritabanı Yedeği';
            $mail->AltBody = 'Teknotolia Veritabanı Yedeği';
            $mail->setFrom("noreply@teknotolia.com","Teknotolia Admin");
            $mail->sendmail();
            unlink($link);
            return ['status'=>true,'message'=>'Veritabanı yedeği gönderildi.'];
        } catch (Exception $e) {
            return ['status'=>true,'message'=>$e->getMessage()];
        }
    }

    public function create_database_backup(){
        return $this->db->backup_tables();
    }
}