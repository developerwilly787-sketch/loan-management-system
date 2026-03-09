<?php
class LanguageController extends Controller {
    public function change($lang) {
        if(in_array($lang, ['en', 'sw'])){
            $_SESSION['lang'] = $lang;
        }
        
        // Redirect back to previous page
        if(isset($_SERVER['HTTP_REFERER'])) {
            header('Location: ' . $_SERVER['HTTP_REFERER']);
        } else {
            // Default redirect if no referrer
            header('Location: ' . URLROOT . '/dashboard');
        }
        exit;
    }
}
