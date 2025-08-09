<?php
class Autover {
    
    function __construct() {
       
    }

    public function create($file,$user,$type){
        $ds=DIRECTORY_SEPARATOR;
        switch ($user) {
            case 0 :
                $folder='views'.$ds.'theme';
                $url='views/theme/'.$type.'/';
                break;
            case 1 :
                $folder='views'.$ds.'eymak';
                $url='views/eymak/'.$type.'/';
                break;
        }
        
        $fpath=PATH_SERVER.$ds.$folder.$ds.$type.$ds.$file;
        if (file_exists($fpath)) {
            $path = pathinfo($fpath);
            $ver = '.'.filemtime($fpath).'.';
            return URL.$url.str_replace('.', $ver, $path['basename']);
        } else {
            return false;
        }
    }
}