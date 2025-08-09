<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Logout extends Controller {

    function __construct() {
        parent::__construct();
    }

    function index()
    {
       Session::destroy();
       header('location: ' . URL);
    }

}
