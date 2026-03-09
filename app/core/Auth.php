<?php
class Auth {
    public static function requireLogin() {
        if (!Session::isLoggedIn()) {
            header('location: ' . URLROOT . '/auth/login');
            exit;
        }
    }

    public static function requireRole($roles = []) {
        self::requireLogin();
        
        $currentRole = Session::get('user_role');
        
        if (!in_array($currentRole, $roles)) {
            // Redirect to their dashboard or show unauthorized
            header('location: ' . URLROOT . '/dashboard'); 
            exit;
        }
    }
    
    public static function user() {
        if (Session::isLoggedIn()) {
            return (object)[
                'id' => Session::get('user_id'),
                'name' => Session::get('user_name'),
                'email' => Session::get('user_email'),
                'role' => Session::get('user_role')
            ];
        }
        return null;
    }
}
