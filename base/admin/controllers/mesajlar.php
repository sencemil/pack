<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');


use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Firebase\Messaging\AndroidConfig;
use Kreait\Firebase\Exception\FirebaseException;
class Mesajlar extends Controller {
function __construct() {
        parent::__construct();
        Session::init();
        Auth::handleLogin();
    }

    function index() {        
        $this->sitelang='tr';
        $this->view->title = SERVER_INFO;
        $this->view->user = Session::get('user_data');
        $js='<script src="'.$this->setversion->create('mesajlar.js',0,'js').'"></script>'."\n";
        $this->view->js=$js;
        $css='<link rel="stylesheet" href="'.$this->setversion->create('style.css',0,'css').'">'."\n";
        $css.='<link rel="stylesheet" href="'.$this->setversion->create('mesajlar.css',0,'css').'">'."\n";
        $this->view->css=$css;
        $this->view->messages = $this->model->get_messages();
        $this->view->unread_message = $this->model->get_unreaded_msg_size();
        //$this->view->person = $this->model->get_person_data();
        $this->view->pageinfo=['title'=> SERVER_INFO,
            'canonical'=>URL.'messages',
            'data-page'=>'messages',
            'lang'=>$this->sitelang,
            'description'=>'',
            'keywords'=>''];
        $this->view->render('mesajlar',false,'','eymak');
    }

    function post_readed_uid() {
        header('content-type: application/json');
        $msg=['status'=>false];
        if (isset($_POST['uid'])) {
            $this->model->update_readed_uid($_POST['uid']);
            $msg=['status'=>true];
        }
        echo json_encode($msg);
    }

    function sendFCM() {
        $user=Session::get('user_data');
        if ($user!=null) {
            header('content-type: application/json');
            $ds=DIRECTORY_SEPARATOR;
            $rpath=PATH_SERVER.$ds."base".$ds."eyrp-e8d28-7af19b225b3b.json";

            $factory = (new Factory)
                ->withServiceAccount($rpath);

            $messaging = $factory->createMessaging();
            
            $title = $_POST['title'];
            $body = $_POST['message'];
            $token =$_POST['token'];
            $mtoken=$_POST['mtoken'];
            if ($token=='multi') {
                $tokens = $this->model->get_selected_process_token();
            }
           
            $notification = Notification::create($title, $body);
            $data = [
                'multicast' => 'false',
                'message' => 'Multi Test Mesajı',
            ];

            try {
                if ($token=='multi') {
                    foreach($tokens as $val){
                        $message = CloudMessage::fromArray([
                        'token' => $val['cloud_token'],
                        'notification' => $notification, // optional
                        'data' => $data, // optional
                        ]);
                        $messaging->send($message);
                    }
                } else {
                    $message = CloudMessage::fromArray([
                        'token' => $token,
                        'notification' => $notification, // optional
                        'data' => $data, // optional
                        ]);
                    $messaging->send($message);
                    if ($mtoken!=0) {
                        $message = CloudMessage::fromArray([
                            'token' => $token,
                            'notification' => $notification, // optional
                            'data' => $data, // optional
                            ]);
                        $messaging->send($message);
                    }
                }
                $notify=json_encode(['title'=>$title,
                                     'body'=>$body],true);
                $date=new DateTime('now');
                $respond=['sender_id'=>$user['user_detail'],
                          'receive_id'=>json_encode(['user_id'=>1]),
                          'notify_messages'=>$notify,
                          'notify_state'=>0,
                          'reading_check'=>0,
                          'time_stamp'=>$date->format('Y-m-d H:i:s')];
                          
                $this->model->post_notify_message($respond);
                echo json_encode(['status'=>true]);
            } catch (FirebaseException $e) {
                //error_log('An error has occurred while working with the SDK: '.$e->getMessage);
                echo json_encode(['status'=>false,'message'=>'Firebase SDK Error:'.$e->getMessage()]);
            } catch (Exception $e) {
                $err_msg=$e->getMessage();
                //error_log('An exception error is =>'.$err_msg);
                echo json_encode(['status'=>false,'message'=>'Exception:'.$e->getMessage()]);
                if ($err_msg=="The registration token is not a valid FCM registration token") {
                    //$this->model->create_invalid_token_request($token);
                    error_log("Invalid token is =>".$_POST['token']);
                }
            } 
        }
    }

    function send_fcm_with_parameters($data) {
        $ds=DIRECTORY_SEPARATOR;
        $rpath=PATH_SERVER.$ds."base".$ds."eyrp-e8d28-7af19b225b3b.json";

        $factory = (new Factory)
            ->withServiceAccount($rpath);

        $messaging = $factory->createMessaging();
        $data=json_decode($data,true);
        $title = $data['title'];
        $body = $data['body'];
        $tokens = $this->model->get_selected_process_token();
        $notification = Notification::create($title, $body);
        try {
            foreach($tokens as $val){
                $message = CloudMessage::fromArray([
                'token' => $val['cloud_token'],
                'notification' => $notification
                ]);
                $messaging->send($message);
                if ($val['mobil_cloud_token']!=0) {
                    $message = CloudMessage::fromArray([
                        'token' => $val['mobil_cloud_token'],
                        'notification' => $notification
                        ]);
                    $messaging->send($message);
                }
            }
        } catch (FirebaseException $e) {
            //error_log('An error has occurred while working with the SDK: '.$e->getMessage);
            echo json_encode(['status'=>false,'message'=>'Firebase SDK Error:'.$e->getMessage()]);
        } catch (Exception $e) {
            $err_msg=$e->getMessage();
            //error_log('An exception error is =>'.$err_msg);
            echo json_encode(['status'=>false,'message'=>'Exception:'.$e->getMessage()]);
            if ($err_msg=="The registration token is not a valid FCM registration token") {
                //$this->model->create_invalid_token_request($token);
                error_log("Invalid token is =>".$_POST['token']);
            }
        }
    }

    function get_default_users() {
        if (Session::get('user_data')!=null) {
            header('content-type: application/json');
            $data=$this->model->get_fcm_user();
            $msg=['status'=>true,'user_data'=>$data];
        }
        echo json_encode($msg);    
    }

    public function post_detail_message() {
        header('content-type: application/json');
        $msg=['status'=>false,'message'=>'Veri tanımlanmamış'];
        if (isset($_POST['respond'])) {
            $respond = $_POST['respond'];
            if (isset($respond['pid']) && isset($respond['message']) && 
                isset($respond['user']) && isset($respond['sender']) && 
                isset($respond['plan'])) {
                $notify=json_encode(['title'=>'Lazer Kesim Operatörü Bildirimi',
                                     'body'=>$respond['plan'].' isimli kesim planı '.
                                     $respond['index'].' nolu plaka için operatör mesajı : '.
                                     $respond['message']],true);
                $this->model->post_detail_message($respond,$notify);
                $this->send_fcm_with_parameters($notify);
                $msg=['status'=>true];
            } else {
                $msg=['status'=>false,'message'=>'Veri dizisi eksik tanımlanmış.'];
            }
        } else {
            $msg=['status'=>false,'message'=>'Veri dizisi tanımlanmamış.'];
        }
        echo json_encode($msg);
    }
}