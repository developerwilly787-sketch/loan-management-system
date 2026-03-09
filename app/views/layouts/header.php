<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITENAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Nunito for a modern app feel -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
            
            /* Light Mode Variables */
            --light-bg: #f8f9fc;
            --dark-text: #5a5c69;
            --card-bg: #ffffff;
            --navbar-bg: #ffffff;
            --border-color: #e3e6f0;
            
            --sidebar-bg: #4e73df;
            --sidebar-width: 250px;
        }

        [data-theme="dark"] {
            --light-bg: #121212;
            --dark-text: #e0e0e0;
            --card-bg: #1e1e1e;
            --navbar-bg: #1e1e1e;
            --border-color: #333333;
            --secondary-color: #b0b0b0;
        }
        
        body { 
            background-color: var(--light-bg); 
            font-family: 'Nunito', sans-serif;
            color: var(--dark-text);
            overflow-x: hidden;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        /* Sidebar Styles */
        .sidebar { 
            min-height: 100vh; 
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            color: white; 
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            box-shadow: 4px 0 24px 0 rgba(0,0,0,0.1);
        }
        
        .sidebar-brand {
            padding: 1.5rem 1rem;
            text-align: center;
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: 0.05rem;
            text-transform: uppercase;
            color: white;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }
        
        .sidebar-brand i {
            transform: rotate(-15deg);
            margin-right: 5px;
        }

        .sidebar-heading {
            color: rgba(255,255,255,0.4);
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            padding: 1rem 1rem 0.5rem;
        }
        
        .sidebar a { 
            color: rgba(255,255,255,0.8); 
            text-decoration: none; 
            display: flex;
            align-items: center;
            padding: 16px 20px; 
            margin: 0 10px;
            border-radius: 5px;
            transition: all 0.2s ease;
            font-weight: 700;
            font-size: 0.9rem;
        }
        
        .sidebar a:hover { 
            color: white; 
            background: rgba(255,255,255,0.1);
            padding-left: 25px; /* Slide effect */
        }
        
        .nav-active { 
            background: white !important;
            color: var(--primary-color) !important; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .sidebar i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 25px;
            transition: all 0.3s ease;
            width: calc(100% - var(--sidebar-width));
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 0.75rem; /* 12px */
            box-shadow: 0 0.15rem 1.75rem 0 rgba(0, 0, 0, 0.05);
            background: var(--card-bg);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 2rem 0 rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 1.25rem;
            font-weight: 700;
            color: var(--primary-color);
            border-top-left-radius: 0.75rem !important;
            border-top-right-radius: 0.75rem !important;
        }

        .text-gray-300 { color: #dddfeb !important; }
        .text-gray-800 { color: var(--dark-text) !important; }
        
        .btn {
            border-radius: 0.35rem;
            padding: 0.5rem 1rem;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2653d4;
        }
        
        /* Utility */
        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            color: var(--dark-text);
        }

        .shadow-custom {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
        }

        /* Topbar */
        .topbar {
            height: 4.375rem;
            background-color: var(--navbar-bg) !important;
            box-shadow: 0 .15rem 1.75rem 0 rgba(58,59,69,.15)!important;
            margin-bottom: 1.5rem;
            transition: background-color 0.3s ease;
        }

        .dropdown-list {
            width: 20rem !important;
            padding: 0;
            border: none;
            overflow: hidden;
        }
        .dropdown-list .dropdown-header {
            background-color: var(--primary-color);
            border: 1px solid var(--primary-color);
            padding-top: .75rem;
            padding-bottom: .75rem;
            color: #fff;
            font-weight: 800;
        }
        .dropdown-list .dropdown-item {
            white-space: normal;
            padding-top: .5rem;
            padding-bottom: .5rem;
            border-bottom: 1px solid var(--border-color);
            line-height: 1.3rem;
        }
        .icon-circle {
            height: 2.5rem;
            width: 2.5rem;
            border-radius: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .badge-counter {
            position: absolute;
            transform: scale(.7);
            transform-origin: top right;
            right: .25rem;
            margin-top: -.25rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                margin-left: calc(var(--sidebar-width) * -1);
            }
            .sidebar.active {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
<!-- Mobile Menu Toggle Button (Visible only on mobile) removed, will be in Topbar -->

<div class="d-flex wrapper">
    <?php if(Session::isLoggedIn()) : ?>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="d-flex align-items-center justify-content-center">
                <i class="fas fa-laugh-wink fa-2x"></i>
                <div class="mx-3">LOANSYS <sup>v2</sup></div>
            </div>
        </div>
        
        <nav class="mt-2">
            <div class="sidebar-heading"><?php echo Lang::get('core'); ?></div>
            <a href="<?php echo URLROOT; ?>/dashboard" class="<?php echo (strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false) ? 'nav-active' : ''; ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i> <span><?php echo Lang::get('dashboard'); ?></span>
            </a>
            
            <div class="sidebar-heading mt-3"><?php echo Lang::get('management'); ?></div>
            <a href="<?php echo URLROOT; ?>/borrower" class="<?php echo (strpos($_SERVER['REQUEST_URI'], 'borrower') !== false) ? 'nav-active' : ''; ?>">
                <i class="fas fa-fw fa-users"></i> <span><?php echo Lang::get('borrowers'); ?></span>
            </a>
            <a href="<?php echo URLROOT; ?>/loan" class="<?php echo (strpos($_SERVER['REQUEST_URI'], 'loan') !== false) ? 'nav-active' : ''; ?>">
                <i class="fas fa-fw fa-money-bill-wave"></i> <span><?php echo Lang::get('loans'); ?></span>
            </a>
            
            <?php if(Session::get('user_role') == 'super_admin') : ?>
            <div class="sidebar-heading mt-3"><?php echo Lang::get('admin_tools'); ?></div>
            <a href="<?php echo URLROOT; ?>/report" class="<?php echo (strpos($_SERVER['REQUEST_URI'], 'report') !== false) ? 'nav-active' : ''; ?>">
                <i class="fas fa-fw fa-chart-bar"></i> <span><?php echo Lang::get('reports'); ?></span>
            </a>
            <a href="<?php echo URLROOT; ?>/backup" class="<?php echo (strpos($_SERVER['REQUEST_URI'], 'backup') !== false) ? 'nav-active' : ''; ?>">
                <i class="fas fa-fw fa-database"></i> <span><?php echo Lang::get('backup'); ?></span>
            </a>
            <a href="<?php echo URLROOT; ?>/setting" class="<?php echo (strpos($_SERVER['REQUEST_URI'], 'setting') !== false) ? 'nav-active' : ''; ?>">
                <i class="fas fa-fw fa-cogs"></i> <span><?php echo Lang::get('settings'); ?></span>
            </a>
            <a href="<?php echo URLROOT; ?>/user" class="<?php echo (strpos($_SERVER['REQUEST_URI'], 'user') !== false) ? 'nav-active' : ''; ?>">
                <i class="fas fa-fw fa-user-shield"></i> <span><?php echo Lang::get('users'); ?></span>
            </a>
            <?php endif; ?>
            
            <div class="my-4 border-top border-light opacity-25 mx-3"></div>
            <a href="<?php echo URLROOT; ?>/auth/logout" class="text-white opacity-75 hover-opacity-100">
                <i class="fas fa-fw fa-sign-out-alt"></i> <span><?php echo Lang::get('logout'); ?></span>
            </a>
        </nav>
    </div>
    
    <!-- Main Content Wrapper -->
    <div class="main-content">
        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
            <!-- Sidebar Toggle (Topbar) -->
            <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                <i class="fa fa-bars"></i>
            </button>

            <!-- Topbar Search (Optional) -->
            <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                <div class="input-group">
                    <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="button">
                            <i class="fas fa-search fa-sm"></i>
                        </button>
                    </div>
                </div>
            </form>

            <!-- Topbar Navbar -->
            <ul class="navbar-nav ms-auto">

                <!-- Notifications Dropdown -->
                <?php
                $systemAlerts = [];
                if(Session::isLoggedIn()){
                    if(!class_exists('Loan')){
                        require_once APPROOT . '/models/Loan.php';
                    }
                    $loanModel = new Loan();
                    $systemAlerts = $loanModel->getSystemAlerts();
                }
                ?>
                <li class="nav-item dropdown no-arrow mx-1">
                    <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-bell fa-fw"></i>
                        <!-- Counter - Alerts -->
                        <?php if(count($systemAlerts) > 0): ?>
                            <span class="badge bg-danger badge-counter"><?php echo count($systemAlerts); ?></span>
                        <?php endif; ?>
                    </a>
                    <!-- Dropdown - Alerts -->
                    <div class="dropdown-list dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="alertsDropdown">
                        <h6 class="dropdown-header">
                            Alerts Center
                        </h6>
                        <?php if(count($systemAlerts) > 0): ?>
                            <?php foreach($systemAlerts as $alert): ?>
                            <a class="dropdown-item d-flex align-items-center" href="<?php echo URLROOT; ?>/loan">
                                <div class="mr-3">
                                    <div class="icon-circle bg-<?php echo $alert['type']; ?>">
                                        <i class="<?php echo $alert['icon']; ?> text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="small text-gray-500"><?php echo $alert['date']; ?></div>
                                    <span class="font-weight-bold"><?php echo $alert['message']; ?></span>
                                </div>
                            </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <div class="mr-3">
                                    <div class="icon-circle bg-secondary">
                                        <i class="fas fa-bell-slash text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <span class="font-weight-bold"><?php echo Lang::get('no_alerts'); ?></span>
                                </div>
                            </a>
                        <?php endif; ?>
                        <a class="dropdown-item text-center small text-gray-500" href="<?php echo URLROOT; ?>/loan"><?php echo Lang::get('view_all_loans'); ?></a>
                    </div>
                </li>
                
                <!-- Language Toggle -->
                <li class="nav-item dropdown no-arrow mx-1">
                    <a class="nav-link dropdown-toggle" href="#" id="langDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <?php if(Lang::current() == 'sw'): ?>
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">SW</span>
                            <img src="https://flagcdn.com/w20/tz.png" alt="Swahili">
                        <?php else: ?>
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">EN</span>
                            <img src="https://flagcdn.com/w20/gb.png" alt="English">
                        <?php endif; ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="langDropdown">
                        <a class="dropdown-item" href="<?php echo URLROOT; ?>/language/change/en">
                            <img src="https://flagcdn.com/w20/gb.png" alt="English" class="mr-2"> English
                        </a>
                        <a class="dropdown-item" href="<?php echo URLROOT; ?>/language/change/sw">
                            <img src="https://flagcdn.com/w20/tz.png" alt="Swahili" class="mr-2"> Swahili
                        </a>
                    </div>
                </li>

                <!-- Dark Mode Toggle -->
                <li class="nav-item">
                    <a class="nav-link" href="#" id="darkModeToggle">
                        <i class="fas fa-moon fa-lg"></i>
                    </a>
                </li>

                <div class="topbar-divider d-none d-sm-block border-end mx-3"></div>

                <!-- Nav Item - User Information -->
                <li class="nav-item dropdown no-arrow">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="mr-2 d-none d-lg-inline text-gray-600 small me-2"><?php echo Session::get('user_name'); ?></span>
                        <img class="img-profile rounded-circle" src="https://ui-avatars.com/api/?name=<?php echo urlencode(Session::get('user_name')); ?>&background=random" style="width: 32px; height: 32px;">
                    </a>
                    <!-- Dropdown - User Information -->
                    <div class="dropdown-menu dropdown-menu-end shadow animated--grow-in" aria-labelledby="userDropdown">
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                            <?php echo Lang::get('profile'); ?>
                        </a>
                        <a class="dropdown-item" href="<?php echo URLROOT; ?>/setting">
                            <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                            <?php echo Lang::get('settings'); ?>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="<?php echo URLROOT; ?>/auth/logout">
                            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                            <?php echo Lang::get('logout'); ?>
                        </a>
                    </div>
                </li>
            </ul>
        </nav>
        <!-- End of Topbar -->
    <?php else : ?>
    <div class="col-12 p-4">
    <?php endif; ?>
