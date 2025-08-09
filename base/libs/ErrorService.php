<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');
class ErrorService {
    
    public function __construct() {
        // Constructor can be empty or used for initialization if needed
    }

    public static function errorMessage($msg = '') {
        $ds = DIRECTORY_SEPARATOR;
        $path = PATH_SERVER . $ds . 'views' . $ds . 'theme' . $ds . 'error' . $ds;
        if (file_exists($path . 'index.php')) {
            require $path . 'index.php';
        } else {
            echo "Error: " . htmlspecialchars($msg);
        }
    }
}