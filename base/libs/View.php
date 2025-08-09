<?php

class View {
         

    function __construct() {
        //..........
    }

    public function render($filename, $param, $header='',$type) {
        //try {
            $ds=DIRECTORY_SEPARATOR;
            $lc=Session::get('locales'); 
            $type=strtolower($type);
            
            switch($type) {
                case 'panel' : $tip=$ds.'theme'.$ds.$type.$ds;
                    break;
                default : $tip= $ds.'theme'.$ds.$type.$ds.$lc.$ds;
                    break;
            }
            
            $path=PATH_SERVER.$ds.'views'.$tip;
            
            if (!$param) {  // Site içeriği için oluşturulan php dosyalar yüklenir.
                if (file_exists($path . $filename . '.php')) {
                    if ($filename=='login/index') {
                        require $path . $filename . '.php';
                        return;
                    }
                    if (file_exists($path . 'headers' . $ds . 'header.php') && $header=='') {// Sayfanın özel header ve footer dosyaları varsa onlar yüklenir.
                        require $path . 'headers' . $ds . 'header.php';
                        require $path . $filename . '.php';
                        require $path . 'footers' . $ds . 'footer.php';
                    } else { // Sayfanın özel header ve footer dosyaları yoksa varsayılan olarak yüklenir.
                        file_exists($path .'header.php')?
                            require $path .'header.php':'';
                        require $path .$filename.'.php';
                        file_exists($path .'footer.php')?
                            require $path .'footer.php':'';
                    }
                } else {
                    // Eğer istenen sayfa bulunamazsa 404 sayfası yüklenir.
                    ErrorService::errorMessage('Tema dosyasında ' . $filename . '.php bulunamadı.');
                }
            }
        /*}

        catch (HataYakala $exception){
            HataYakala::ErrorPage($exception->errorMessage());
        }*/
    }        
}
