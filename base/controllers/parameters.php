<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Parameters extends Controller {
function __construct() {
        parent::__construct();
        Session::init();
        Auth::handleLogin();  
    }

    function index() {
        $this->sitelang='tr';
        $this->view->title = SERVER_INFO;
        $user=Session::get('user_data');
        $this->view->user = $user;
        if ($user['user_level']=='admin') { 
            $js='<script src="'.$this->setversion->create('params.js',0,'js').'"></script>'."\n";
            $this->view->css='<link rel="stylesheet" href="'.$this->setversion->create('style.css',0,'css').'">'."\n";
            $this->view->js=$js;
            $this->view->pageinfo=['title'=> SERVER_INFO,
                'canonical'=>URL.'parameters',
                'lang'=>$this->sitelang,
                'description'=>'',
                'keywords'=>''];

            $this->view->params = $this->model->get_param();
            $this->view->dbgrid = $this->model->get_grid_list();
            $this->view->render('parameters',false,'','eymak');
        } else {
            $this->view->render('404',false,'','eymak');
        }
    }


    public function get_params($param) {
        $this->sitelang='tr';
        $this->view->title = SERVER_INFO;
        $this->view->user = Session::get('userName');
        $this->view->uitem = Session::get('ad_userid');
        $js='<script src="'.$this->setversion->create('params.js',0,'js').'"></script>'."\n";
        $this->view->js=$js;

        $this->view->pageinfo=['title'=> SERVER_INFO,
            'canonical'=>URL.'parameters',
            'lang'=>$this->sitelang,
            'description'=>'',
            'keywords'=>''];
        
        $this->view->eleman = $this->model->get_selected_param($param);
        $this->view->render('personel',false,'','eymak');
    }

    function pre_up($str){
        $str = str_replace('i', 'İ', $str);
        $str = str_replace('ı', 'I', $str);
        return $str;
    }

    public function save_param_data() {
        header('content-type: application/json');
        if(isset($_POST['param_name']) && isset($_POST['param_values'])) {
            //$data['eladi']=mb_strtoupper($this->pre_up($data['eladi']),'UTF-8');
            $data=['param_name'=>$_POST['param_name'],
                   'param_values'=>json_encode($_POST['param_values'],true)];
            if ($_POST['param_uuid']==0) {
                $this->model->save_data($data);
            } else {
                $this->model->update_data($data,$_POST['param_uuid']);
            }
            $paramdata = $this->model->get_grid_list();
        }
        $msg= ['status' => true,'paramdata'=>$paramdata];
        echo json_encode($msg,true);
    }

    public function remove_this_param() {
        header('content-type: application/json');
        $uid=$_POST['uuid'];
        $this->model->remove_param($uid);
        $paramdata = $this->model->get_grid_list();
        $msg= ['status' => true,'paramdata'=>$paramdata];
        echo json_encode($msg,true);
    }

    public function get_default_param(){
        header('content-type: application/json');
        $paramdata = $this->model->get_grid_list();
        $msg= ['status' => true, 'paramdata' => $paramdata];
        echo json_encode($msg,true);
    }
}