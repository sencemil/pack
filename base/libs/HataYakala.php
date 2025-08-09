<?php
class HataYakala extends Exception {

    public static function ErrorPage(){
        require ('errors.php');
    }

    public function errorMessage() {
        //error message
        $error=explode(':',$this->getMessage());
        $code=$error[0];
        $msg=$error[1];
        switch ($code) {
            case '0001' : $errorMsg= 'Veritabanı bağlantı hatası';break;
            case '0002' : $errorMsg= 'Veritabanı sorgulama hatası';break;
            case '0010' : $errorMsg = 'Tema dosyası yükleme hatası <b>'.$msg.'.php</b> dosyası bulunamadı.';break;
        }
        return $errorMsg;
    }
}
