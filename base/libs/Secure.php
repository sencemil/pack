<?php 
class Secure  {
    /**
     *
     * @param string $data Gelen verilere güvenlik kontrolü yaptırır.
     */
    public static function secure_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        return $data;
    }
}