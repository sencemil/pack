<?php 
class Bootstrap {
    private $_url = null;
    private $_controller = null;
    private $_language = null;
    private $_controllerPath = 'base/controllers/'; // Always include trailing slash
    private $_modelPath = 'base/models/'; // Always include trailing slash
    private $_visitorlog = 'visitors.php';
    private $_visitorModel = 'visitors';
    private $_defaultFile = 'index.php';
    private $_defaultModel = 'index';
    private $_dynamicPageBuilder = 'pagebuilder';
    private $_adminPrefix = 'admin/'; // Yönetim paneli ön eki
    private $_isAdminRequest = false;
    private $_adminControllerPath = 'base/admin/controllers/';
    private $_adminModelPath = 'base/admin/models/';

    public function init()
    {
        //Korumalı URL olusturuluyor
        $this->_getUrl();
        // Varsayilan URL bos ise
        if (empty($this->_url[0])) {
            $this->_loadDefaultController();
            return false;
        }

        $this->_loadExistingController();
        $this->_callControllerMethod();
    }

    /**
     * (Optional) Set a custom path to controllers
     * @param string $path
     */
    public function setControllerPath($path)
    {
        $this->_controllerPath = trim($path, '/') . '/';
    }

    public function setAdminControllerPath($path) {
        $this->_adminControllerPath = trim($path, '/') . '/';
    }
    
    /**
     * (Optional) Set a custom path to models
     * @param string $path
     */
    public function setModelPath($path)
    {
        $this->_modelPath = trim($path, '/') . '/';
    }

    public function setAdminModelPath($path) {
        $this->_adminModelPath = trim($path, '/') . '/';
    }

    /**
     * (Optional) Set a custom path to the error file
     * @param string $path Use the file name of your controller, eg: error.php
     */
    public function setErrorFile($path)
    {
        $this->_errorFile = trim($path, '/');
    }

    /**
     * (Optional) Set a custom path to the error file
     * @param string $path Use the file name of your controller, eg: index.php
     */
    public function setDefaultFile($path)
    {
        $this->_defaultFile = trim($path, '/');
    }

    /**
     * Fetches the $_GET from 'url'
     */
    private function _getUrl()
    {
        Session::init();
        
        $url = isset($_GET['url']) ? $_GET['url'] : null;
        $url = strtolower(rtrim($url, '/'));
        $url = filter_var($url, FILTER_SANITIZE_URL);
       
        if (strpos($url, $this->_adminPrefix) === 0) {
            $this->_isAdminRequest = true;
            $url = substr($url, strlen($this->_adminPrefix)); // 'admin/' kısmını kaldır
        }

        $urlParts = explode('/', $url);
        if (!$this->_isAdminRequest && !empty($urlParts[0]) && in_array(strtolower($urlParts[0]), languages)) {
            $this->_language = array_shift($urlParts); // Dili çıkar
            Session::set('locales', $this->_language); // Session'a kaydet
            $this->_url = $urlParts; // Kalan URL parçaları
        } else {
            // Dil belirtilmemişse, session'dan al veya varsayılanı kullan
            $this->_language = Session::get('locales') ?? default_lang;
            
            if ($this->_language === null) {
                $this->_language = default_lang; // Varsayılan dil
                Session::set('locales', $this->_language); // Session'a kaydet
            }

            if (Session::get('locales')==null) {
                Session::set('locales',$this->_language);
            }
            
            $this->_url = $urlParts;
            
            // Varsayılan dilde değilse yönlendir (opsiyonel)
            if (!$this->_isAdminRequest && $this->_language !== default_lang && in_array($this->_language, languages)) {
                header('Location: ' . URL . $this->_language . '/' . $url);
                exit;
            }
        }
    
        $adLogged=Session::get('ad_loggedIn');//Admin giriş yapmışsa
        //URL getir 
        if ($adLogged==false){
            $protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://"; 
            $user_current_url = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
            $query_str_get=$_SERVER['QUERY_STRING'];
            $query_str_post=''; 
            if (isset($_POST)) {
                foreach($_POST as $key=>$val) {
                    $query_str_post=$val;
                }
            }
            //Ziyaretçi ip ve client bilgilerini getir.
            if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
                $user_ip_address = $_SERVER['HTTP_CLIENT_IP'];
            } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
                $user_ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
            } else {
                $user_ip_address = $_SERVER['REMOTE_ADDR'];
            }

            $referrer_url = !empty($_SERVER['HTTP_REFERER'])?$_SERVER['HTTP_REFERER']:'/'; 
            $user_agent = $_SERVER['HTTP_USER_AGENT'];
            
            $variable=substr($query_str_get,strpos($query_str_get,'=')+1);
            $check_url = explode('/',$variable);
            
            //Dizideki linkleri gözardı eder.
            $canarr=['eymak','personel',
                    'parameters','stok_kartlari',
                    'index'];
            
            if (strpos($user_agent,'Go-http-client/') || 
                strpos($user_agent,'Palo Alto Networks') || 
                strpos($user_agent,'python-requests/')||
                strpos($user_agent,'w3m/')||
                strpos($user_agent,'2ip bot/')||
                strpos($user_agent,'Dataprovider.com')||
                strpos($user_agent,'curl/') ||
                strpos($user_agent,'researchscan.com')||
                strpos($user_agent,'Installatron Plugin/')||
                strpos($user_agent,'Trance/')||
                strpos($user_agent,'PetalBot')||
                strpos($user_agent,'AhrefsBot/')||
                strpos($user_agent,'Windows Nt')||
                strpos($user_agent,'panscient.com')||
                strpos($user_agent,'ALittle Client')||
                strpos($user_agent,'Scrapy/')||
                strpos($user_agent,'DnBCrawler')||
                strpos($user_agent,'Dalvik/')||
                strpos($user_agent,'CheckMarkNetwork/')) {
                die('Desteklenmeyen tarayıcı !!!');
            }
            if ($user_agent!='okhttp/4.4.0' 
                && $user_agent!='Embarcadero RESTClient/1.0' 
                && $user_agent!='WorkDay RESTClient/1.0'
                && (!in_array($check_url[0],$canarr)) && !$adLogged) {
                $visitor_data = ['user_ip_address'=>$user_ip_address,
                                'user_agent'=>$user_agent,
                                'page_url'=>$user_current_url,
                                'query_str_get'=>$query_str_get,
                                'query_str_post'=>$query_str_post,
                                'referrer_url'=>$referrer_url];
                $file = $this->_controllerPath . $this->_visitorlog;
                if (file_exists($file)) {
                    require $file;
                    $this->_controller = new Visitors;
                    $this->_controller->loadModel($this->_visitorModel, $this->_modelPath);
                    $this->_controller->visitor_data=$visitor_data;
                    $this->_controller->post();
                }
            }
        }
    }

    /**
     * This loads if there is no GET parameter passed
     */
    private function _loadDefaultController()
    {
        $file = $this->_controllerPath . $this->_defaultFile;
        if (file_exists($file)) {
            require $file;
            $this->_controller = new Index;
            $this->_controller->loadModel($this->_defaultModel, $this->_modelPath);
            $this->_controller->index();
        }
    }

    /**
     * Load an existing controller if there IS a GET parameter passed
     *
     * @return boolean|string
     */
     
   
    private function _loadExistingController() {//Yükleme noktası
        
        if ($this->_isAdminRequest) {
            $this->_controllerPath=$this->_adminControllerPath;
            $this->_modelPath=$this->_adminModelPath;
        }

        $file = $this->_controllerPath . $this->_url[0]  . '.php';
        
        if (file_exists($file)) {
            require $file;
            $this->_controller = new $this->_url[0];
            $this->_controller->loadModel($this->_url[0], $this->_modelPath);
        } else {
            $this->_loadDynamicPage();
        }
        return false;
    }


    private function _loadDynamicPage() {    
        $pgSlug = $this->_url[0];
        if (empty($pgSlug)) {
            $this->_error('Page slug is empty.');
            return;
        }
        $file=$this->_controllerPath . $this->_dynamicPageBuilder . '.php';
        if (!file_exists($file)) {
            $this->_error("PageBuilder file not found: " . $file);
            return;
        }
        require $file;
        $this->_controller = new PageBuilder($pgSlug,$this->_url);
        $this->_controller->loadModel($this->_dynamicPageBuilder, $this->_modelPath);
        $page=$this->_controller->build($pgSlug);
        if ($page === false) {
            $this->_error('Page not found: ' . $pgSlug);
            return false;
        }
        exit;
    }

    /**
     * If a method is passed in the GET url paremter
     *
     *  http://localhost/controller/method/(param)/(param)/(param)
     *  url[0] = Controller
     *  url[1] = Method
     *  url[2] = Param
     *  url[3] = Param
     *  url[4] = Param
     */
    private function _callControllerMethod()
    {
        $length = count($this->_url);

        switch ($length) {
            case 5:
                //Controller->Method(Param1, Param2, Param3)
                $this->_controller->{$this->_url[1]}($this->_url[2], $this->_url[3], $this->_url[4]);
                break;

            case 4:
                //Controller->Method(Param1, Param2)
                $this->_controller->{$this->_url[1]}($this->_url[2], $this->_url[3]);
                break;

            case 3:
                //Controller->Method(Param1, Param2)                
                $this->_controller->{$this->_url[1]}($this->_url[2]);
                break;

            case 2:
                //Controller->Method(Param1, Param2)
                if (method_exists($this->_controller, $this->_url[1])){
                    $this->_controller->{$this->_url[1]}();
                } else {
                    $this->_error('Method not found: ' . $this->_url[1]);
                }
                break;

            default:
                $this->_controller->index();
                break;
        }
    }

    /**
     * Display an error page if nothing exists
     *
     * @return boolean
     */
    private function _error($msg) {
        ErrorService::errorMessage($msg);
        exit;
    }

}