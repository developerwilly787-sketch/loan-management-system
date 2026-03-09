<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'loan_system');

// App Root
define('APPROOT', dirname(dirname(__FILE__)));

// URL Root (Dynamic)
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
// Assuming the project is in a subfolder "loan-system" in htdocs
$script = dirname($_SERVER['SCRIPT_NAME']);
$url_root = $protocol . '://' . $host . $script;
// Remove trailing slash if exists
$url_root = rtrim($url_root, '/');
// If script is just /, then url_root is http://localhost. If it is /loan-system, it is http://localhost/loan-system
define('URLROOT', 'http://localhost/loan-system');

// Site Name
define('SITENAME', 'Loan Management System');
