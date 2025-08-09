<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Dashboard extends Controller {
function __construct() {
        parent::__construct();
        Session::init();
        Auth::handleLogin();
    }

    function index() {        
        $this->view->title = SERVER_INFO.'Yönetim Paneli';
        $this->view->user = Session::get('user_data');
        $js='<script src="'.$this->setversion->create('scripts.js',0,'js').'"></script>';
        $this->view->js=$js;
        $this->view->css='<link rel="stylesheet" href="'.$this->setversion->create('style.css',0,'css').'">'."\n";
        $viewed_pages=$this->model->get_viewing_pages(1);
        $filtered_pages=[];
        foreach($viewed_pages as $val) {
            if (preg_match('/_p\d/', $val['query_str_get'])) {
                $variable=substr($val['query_str_get'],strpos($val['query_str_get'],'=')+1);
                $check_url = explode('/',$variable);
                array_push($filtered_pages,$check_url[count($check_url)-1]);
            }
        }

        
        $this->view->on_user = $this->model->get_online_user();
        $this->view->views=sizeof($filtered_pages);
        $this->view->viewed_product=$filtered_pages;
        $this->view->messages=sizeof($this->model->siteContact());

        $this->view->default_css=$this->setversion->create('mt-panel.css',1,'css');
        $this->view->js='<script src="'.$this->setversion->create('scripts.js',1,'js').'"></script>';
        
        $this->view->pageinfo=['title'=> SERVER_INFO,
                               'canonical'=>URL.'ebruliplast',
                               'data-page'=>'ebruliplast',
                               'lang'=>'tr',
                               'description'=>'',
                               'keywords'=>''];

        $this->view->render('dashboard/index',false,'','panel');
    }

}