<?php
require_once '../app/config/config.php';
require_once '../app/core/Database.php';
require_once '../app/core/Model.php';
require_once '../app/core/Controller.php';
require_once '../app/core/App.php';
require_once '../app/core/Session.php';
require_once '../app/core/CSRF.php';
require_once '../app/core/Auth.php';
require_once '../app/helpers/Lang.php';

// Init Core Library
$init = new App();
