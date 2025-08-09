<?php
require 'base/2iEWRJ3XSKCc.php';
require 'base/util/Auth.php';

function autoload($class) {
    require_once LIBS . $class .".php";
}
spl_autoload_register('autoload');
$bootstrap = new Bootstrap();
$bootstrap->init();

