<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Categories extends Controller {
    private $sitelang;

    function __construct() {
        parent::__construct();
    }

    function index($value = null) {
        switch ($this->sitelang) {
            case 'tr' : $homepage='Anasayfa';break;
            case 'en' : $homepage='Home';break;
            case 'de' : $homepage='Hauptseite';break;
        }
        
        if(isset($this->url)) {
            $this->load_Category_Page($this->url);
        };
        /*if (isset($this->url)) {
            switch($this->url) {
                case "urunler" : $page = "urunler";
                    break;
                case "referanslar" : $page = "referanslar";
                    break;
                case "proje-galerisi" : $page = "projeler";
                    break;
                case "hakkimizda" : $page = "about";
                    break;
                case "kurumsal" : $page = "kalite";
                    break;
                case "iletisim" : $page = "iletisim";
                    break;
            }
            //$this->view->render($page,false,'','site');
        }*/
    }

    function load_Category_Page($url) {
        $findCategory=$this->model->find_category($url);
        $this->view->category=$this->model->load_categories();
        $this->view->category_url=$url;
        $this->view->render('category',false,'','site');
    }

}