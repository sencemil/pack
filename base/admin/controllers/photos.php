<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class photos extends Controller {
    function __construct() {
        parent::__construct();
        Auth::handleLogin();
        Session::init();
    }

    function index() {
        $this->view->title = SERVER_INFO.' - Yönetim Paneli';
        $this->view->user = Session::get('user_data');
        $js='<script src="'.$this->setversion->create('photos.js',0,'js').'"></script>';
        $this->view->js=$js;
        $this->view->css='<link rel="stylesheet" href="'.$this->setversion->create('style.css',0,'css').'">'."\n";        
        $this->view->categories=$this->model->load_category();
        $this->view->render('photos/index',false,'','panel');
    }

    function load_photos() {
        header('Content-Type: application/json');
        try {
            // Filtre parametreleri
            $id = isset($_POST['id']) ? (int)$_POST['id'] : null;
            $tarih = isset($_POST['tarih']) ? $_POST['tarih'] : null;
            $arama = isset($_POST['arama']) ? trim($_POST['arama']) : null;
            $sayfa = isset($_POST['sayfa']) ? max(1, (int)$_POST['sayfa']) : 1;
            $sayfaBoyutu = isset($_POST['sayfa_boyutu']) ? max(1, (int)$_POST['sayfa_boyutu']) : 12;
            
            if ($id!=null) {
                $response['data']=$this->model->load_photo($id)[0];
                $response['status']=true;
            } else {
                $response=$this->model->load_photos($tarih,$arama,$sayfa,$sayfaBoyutu);
            }
        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }
        echo json_encode($response,true);
    }

    function save_photos() {
        header('Content-Type: application/json');
        try {
            $category=$_POST['category'];
            // Dosya yükleme kontrolü
            if (!isset($_FILES['fotograf'])) {
                throw new Exception('Dosya yüklenemedi.');
            }

            $file = $_FILES['fotograf'];
            
            // Hata kontrolü
            if ($file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('Dosya yükleme hatası: ' . $file['error']);
            }
            
            // Dosya tipi kontrolü
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($file['type'], $allowedTypes)) {
                throw new Exception('Sadece JPEG, PNG, GIF veya WebP formatında dosya yükleyebilirsiniz.');
            }
            
            // Dosya boyutu kontrolü (max 10MB)
            $maxSize = 10 * 1024 * 1024;
            if ($file['size'] > $maxSize) {
                throw new Exception('Dosya boyutu maksimum 10MB olabilir.');
            }
            
            // Dosya bilgilerini al
            $fileInfo = getimagesize($file['tmp_name']);
            if (!$fileInfo) {
                throw new Exception('Geçersiz görüntü dosyası.');
            }
            
            list($width, $height) = $fileInfo;
            $mimeType = $fileInfo['mime'];
            
            // Yeni dosya adı oluştur (benzersiz olması için)
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $newFilename = uniqid('img_') . '.' . strtolower($extension);
            
            // Yükleme dizini
            $uploadDir = PATH_IMAGE.'uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $destination = $uploadDir . $newFilename;
            $url=PATH_THEME.'images/uploads/'.$newFilename;
            // Dosyayı taşı
            if (!move_uploaded_file($file['tmp_name'], $destination)) {
                throw new Exception('Dosya kaydedilirken bir hata oluştu.');
            }
              
            $phtArr=[
                'parent'=>$category,
                'dosya_adi'=>$newFilename, 
                'dosya_yolu'=>$url, 
                'boyut'=>$file['size'], 
                'genislik'=>$width, 
                'yukseklik'=>$height, 
                'mime_tipi'=>$mimeType
            ];
            $insrt=$this->model->save_photo($phtArr);
            $response['status'] = true;
            $response['message'] = 'Fotoğraf başarıyla yüklendi.';
            $response['data'] = [
                'id' => $insrt['pht_id'],
                'dosya_yolu' => $url
            ];
        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
            error_log(json_encode($e));
        }
        echo json_encode($response);
    }

    function update_photos() {
        header('Content-Type: application/json');
        $response = ['success' => false, 'message' => ''];

        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['id']) || empty($data['id'])) {
                throw new Exception('Fotoğraf ID belirtilmedi!');
            }
            
            $id = (int)$data['id'];
            $baslik = isset($data['baslik']) ? trim($data['baslik']) : null;
            $aciklama = isset($data['aciklama']) ? trim($data['aciklama']) : null;
            $durum = isset($data['durum']) ? (int)$data['durum'] : 1;
            
            $pht=[
                    'baslik' => $baslik,
                    'aciklama' => $aciklama,
                    'durum' => $durum
                 ];
            
            $this->model->update_photo($pht,$id);
            $response['success'] = true;
            $response['message'] = 'Fotoğraf bilgileri başarıyla güncellendi.';
        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }

        echo json_encode($response);
    }

    function remove_photo() {
        header('Content-Type: application/json');
        $response = ['success' => false, 'message' => ''];

        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (!isset($data['id']) || empty($data['id'])) {
                throw new Exception('Fotoğraf ID belirtilmedi!');
            }
    
            $id = (int)$data['id'];
            $foto['dosya_yolu']=PATH_IMAGE.$data['dosya_adi'];
            $this->model->remove_photo($id);
            
            // Dosyayı sil
            if (file_exists($foto['dosya_yolu'])) {
                unlink($foto['dosya_yolu']);
            }
            
            $response['success'] = true;
            $response['message'] = 'Fotoğraf başarıyla silindi.';
        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }

        echo json_encode($response);
    }
}