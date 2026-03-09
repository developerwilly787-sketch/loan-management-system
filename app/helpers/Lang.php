<?php
class Lang {
    private static $lang = 'en';
    private static $translations = [];

    public static function init() {
        if (isset($_SESSION['lang'])) {
            self::$lang = $_SESSION['lang'];
        }
        
        $file = APPROOT . '/languages/' . self::$lang . '.php';
        if (file_exists($file)) {
            self::$translations = require($file);
        } else {
            // Fallback to english
            self::$translations = require(APPROOT . '/languages/en.php');
        }
    }

    public static function get($key) {
        if(empty(self::$translations)){
            self::init();
        }
        return isset(self::$translations[$key]) ? self::$translations[$key] : $key;
    }
    
    public static function current() {
        return self::$lang;
    }
}
