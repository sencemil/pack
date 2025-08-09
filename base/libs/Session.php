<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Session
{
    
    public static function init()
    {
        @session_start();
    }
    
    public static function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }
    
    public static function get($key)
    {
        if (isset($_SESSION[$key]))
            return $_SESSION[$key];
    }

    public static function check($key) {
        if (isset($_SESSION[$key])) {
            return true;
        } else {
            return false;
        }
    }

    
    public static function destroy()
    {
        //unset($_SESSION);
        session_destroy();
    }
    
}