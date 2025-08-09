<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Siteinfo extends Controller {

    function __construct() {
      parent::__construct();
      Auth::handleLogin();
    }

    function index() {
        $this->view->title = SERVER_INFO.' - Yönetim Paneli';
        $this->view->user = Session::get('user_data');
        $this->view->data = $this->model->siteInfo();  
        $this->view->css='<link rel="stylesheet" href="'.$this->setversion->create('style.css',0,'css').'">'."\n";
        $js='<script src="'.$this->setversion->create('siteinfo.js',0,'js').'"></script>';
        $this->view->js=$js;
        $this->view->render('siteinfo',false,'','panel');
    }

    function uploadPhoto() {
        header('content-type: application/json');
        $msg=['status'=>false];
        if (isset($_POST['fileName']) && isset($_POST['fileData'])) {
            $fileName = $_POST['fileName'];
            $fileData = $_POST['fileData'];
            if (preg_match('/^[a-zA-Z0-9\/\r\n+]*={0,2}$/', $fileData)) {
                $decodedData = base64_decode($fileData, true);
                
                if ($decodedData !== false) {
                    // Decode edilmiş verinin resim olup olmadığını kontrol et
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mimeType = $finfo->buffer($decodedData);
                    
                    if (strpos($mimeType, 'image/') === 0) {
                        $filePath = PATH_SERVER.'/views/theme/site/assets/img/'.$fileName;
                        if (file_put_contents($filePath, base64_decode($fileData))) {
                            $msg=['status'=>true, 'message'=>'Logo yüklendi.', 'data'=>['photo'=>$fileName]];
                        } else {
                            $msg=['status'=>false, 'message'=>'Logo yüklenemedi.'];
                        }
                    } else {
                        $msg=['status'=>false, 'message'=>'Geçersiz resim dosyası.'];
                    }
                } else {
                    $msg=['status'=>false, 'message'=>'Base64 verisi çözülemedi.'];
                }
            } else {
                $msg=['status'=>false, 'message'=>'Geçersiz Base64 verisi.'];
            }
        } else {
            $msg=['status'=>false, 'message'=>'Geçersiz istek.'];
        }
        echo json_encode($msg);
    }

    public function save_site_info()
    {
        header('content-type: application/json');
        $msg=['status'=>false];
        if (isset($_POST['request'])) {
            $post=json_decode($_POST['request'],true);
            $data=[];
            foreach($post as $key=>$val) {
                $data[$key]=htmlspecialchars($val);
                if ($key=='e1_stt') {
                    if ($val=='on') {
                        $data[$key]='1';
                    }
                }
                if ($key=='e2_stt') {
                    if ($val=='on') {
                        $data[$key]='1';
                    }
                }
                if ($key=='e3_stt') {
                    if ($val=='on') {
                        $data[$key]='1';
                    }
                }
                if ($key=='e4_stt') {
                    if ($val=='on') {
                        $data[$key]='1';
                    }
                }
            }

            if (!isset($data['e1_stt'])) {
                $data['e1_stt']=0;
            }
            if (!isset($data['e2_stt'])) {
                $data['e2_stt']=0;
            }
            if (!isset($data['e3_stt'])) {
                $data['e3_stt']=0;
            }
            if (!isset($data['e4_stt'])) {
                $data['e4_stt']=0;
            }
            $data['id']=1;
            $return=$this->model->editSave($data);
            if ($return) {
                $msg=['status'=>true,'data'=>$data];
            } else {
                $msg=['status'=>false,'message'=>$return];
            }
        }
        echo json_encode($msg,true);
    }
}
