<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Index extends Controller {
    function __construct() {
        parent::__construct();
        Session::init();
    }

    function index() {
        $locales = Session::get('locales');
        $this->view->pageData = $this->model->load_all_pages($locales);
        $this->view->category=$this->model->load_categories();
        $this->view->url = default_home[$locales];
        $this->view->siteInfo = $this->model->get_site_info();
        $this->view->render('/'.default_home[$locales],false,'','site');
    }
    
}