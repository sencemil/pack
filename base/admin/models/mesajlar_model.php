<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Mesajlar_Model extends Model
{
    public function __construct()
    {
        parent::__construct();
    }
    
    public function get_messages() {
        return $this->db->select("SELECT db1.*,db2.person_ad,db2.person_soyad,db2.person_gorev,db2.user_photo_data FROM tbl_notify_messages as db1 
        LEFT JOIN tbl_personel_data as db2 ON db1.sender_id=db2.person_uuid ORDER BY db1.time_stamp DESC");
    }

    public function get_unreaded_msg_size() {
        $count=$this->db->select("SELECT count(notify_state) as adet FROM tbl_notify_messages WHERE notify_state = 0");
        if (isset($count[0])) {
            return $count[0]['adet'];
        } else {
            return 0;
        }
    }
    public function save_messages($data) {
        $this->db->insert("tbl_notify_messages",$data);
    }

    public function update_messages($data,$uuid) {
        $this->db->update("tbl_notify_messages",$data,'idtbl_nmsg='.$uuid);
    }

    public function update_readed_uid($uid) {
        $this->db->update("tbl_notify_messages",['notify_state' => 1],'idtbl_nmsg='.$uid);
    }

    public function remove_messages($uid) {
        $this->db->delete('tbl_notify_messages','idtbl_nmsg='.$uid);
    }

    public function get_fcm_user() {
        return $this->db->select("SELECT db1.user_detail,db1.cloud_token,db1.mobil_cloud_token,
        db2.person_ad,db2.person_soyad,db2.person_gorev FROM 
        ad_user as db1 LEFT JOIN tbl_personel_data as db2 
        ON db1.user_detail=db2.person_uuid WHERE db1.cloud_token<>'0' OR db1.mobil_cloud_token<>'0'");
    }

    public function post_notify_message($data) {
        $this->db->insert('tbl_notify_messages',$data);
    }

    public function post_detail_message($data,$notify) {
        $date=new DateTime('now');
        switch($data['sender']) {
            case 'processDetails' : {
                $this->db->update('tbl_plan_laser_detail',
                                 ['pland_info'=>$data['message']],
                                 'idtbl_plan_detail='.$data['pid']);
                $this->db->insert('tbl_notify_messages',
                                 ['sender_id'=>$data['user'],
                                  'receive_id'=>json_encode(['user_id'=>1]),
                                  'notify_messages'=>$notify,
                                  'notify_state'=>0,
                                  'reading_check'=>0,
                                  'time_stamp'=>$date->format('Y-m-d H:i:s')  
                                 ]);                
                }
                break;
            case 'partProDetail' : {
                $this->db->update('tbl_plan_part_detail',['planp_info'=>$data['message']],'idtbl_plan_part_detail='.$data['pid']);
                $this->db->insert('tbl_notify_messages',
                                    ['sender_id'=>$data['user'],
                                    'receive_id'=>json_encode(['user_id'=>1]),
                                    'notify_messages'=>$notify,
                                    'notify_state'=>0,
                                    'reading_check'=>0,
                                    'time_stamp'=>$date->format('Y-m-d H:i:s')
                ]);
            }
            break;
        }
    }

    public function get_selected_process_token() {
        return $this->db->select('SELECT user_level,cloud_token,mobil_cloud_token FROM ad_user WHERE (user_level="admin" OR user_level="moderator") AND (cloud_token<>"0" OR mobil_cloud_token<>"0")');
    }

}