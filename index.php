<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Portal - Public Website & Systems</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons (CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- CSS Variables & Reset --- */
        :root {
            --primary: #003366; /* Academic Blue */
            --primary-dark: #002244;
            --secondary: #FFCC00; /* Gold/Yellow */
            --secondary-hover: #e6b800;
            --text-dark: #1f2937;
            --text-light: #6b7280;
            --bg-light: #f3f4f6;
            --bg-white: #ffffff;
            --border: #e5e7eb;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
            background-color: var(--bg-light);
            overflow-x: hidden;
        }

        h1, h2, h3, h4 {
            font-family: 'Merriweather', serif;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: var(--transition);
        }

        ul {
            list-style: none;
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        .container {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            border: none;
        }

        .btn-primary {
            background-color: var(--secondary);
            color: var(--primary-dark);
        }

        .btn-primary:hover {
            background-color: var(--secondary-hover);
        }

        .btn-outline {
            border: 2px solid var(--secondary);
            color: var(--primary);
            background: transparent;
        }

        .btn-outline:hover {
            background-color: var(--secondary);
            color: var(--primary-dark);
        }

        /* --- Top Bar --- */
        .top-bar {
            background-color: var(--primary-dark);
            color: white;
            padding: 8px 0;
            font-size: 0.875rem;
        }

        .top-bar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-links a {
            margin-left: 20px;
            color: #ccc;
        }

        .top-links a:hover {
            color: white;
        }

        /* --- Header & Navigation --- */
        header {
            background-color: var(--bg-white);
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .nav-menu {
            display: flex;
            gap: 25px;
            align-items: center;
        }

        .nav-link {
            font-weight: 500;
            color: var(--text-dark);
            position: relative;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: var(--secondary);
            bottom: -4px;
            left: 0;
            transition: var(--transition);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .portal-btn {
            background-color: var(--primary);
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .portal-btn:hover {
            background-color: var(--primary-dark);
            color: white;
        }

        .hamburger {
            display: none;
            cursor: pointer;
            font-size: 1.5rem;
        }

        /* --- Hero Section --- */
        .hero {
            position: relative;
            height: 600px;
            background: linear-gradient(rgba(0, 51, 102, 0.8), rgba(0, 51, 102, 0.6)), url('https://picsum.photos/seed/univcampus/1920/1080') no-repeat center center/cover;
            color: white;
            display: flex;
            align-items: center;
        }

        .hero-content {
            max-width: 800px;
        }

        .hero h1 {
            color: white;
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        /* --- Stats Section --- */
        .stats {
            background-color: var(--secondary);
            padding: 40px 0;
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 2.5rem;
            color: var(--primary-dark);
            margin-bottom: 5px;
        }

        .stat-item p {
            font-weight: 600;
            color: var(--primary-dark);
        }

        /* --- Quick Access Grid (Modules) --- */
        .section-padding {
            padding: 80px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 2.25rem;
            position: relative;
            display: inline-block;
        }

        .section-title h2::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--secondary);
            margin: 10px auto 0;
        }

        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .module-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            border-top: 4px solid var(--primary);
        }

        .module-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .module-img {
            height: 180px;
            background-color: #ddd;
            position: relative;
        }
        
        .module-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .module-content {
            padding: 25px;
        }

        .module-icon {
            width: 50px;
            height: 50px;
            background: var(--bg-light);
            color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-top: -50px;
            position: relative;
            margin-bottom: 15px;
            border: 3px solid white;
        }

        .module-content h3 {
            font-size: 1.25rem;
            margin-bottom: 10px;
        }

        .module-content p {
            color: var(--text-light);
            font-size: 0.95rem;
            margin-bottom: 20px;
        }

        .module-links {
            border-top: 1px solid var(--border);
            padding-top: 15px;
        }

        .module-links a {
            font-size: 0.9rem;
            color: var(--primary);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 5px;
        }

        .module-links a:hover {
            text-decoration: underline;
        }

        /* --- eServices Portal Strip --- */
        .eservices-strip {
            background-color: var(--primary);
            color: white;
            padding: 60px 0;
        }

        .eservices-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            text-align: center;
        }

        .eservice-item {
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 6px;
            transition: var(--transition);
        }

        .eservice-item:hover {
            background: rgba(255,255,255,0.2);
            cursor: pointer;
        }

        .eservice-item i {
            font-size: 2rem;
            margin-bottom: 10px;
            color: var(--secondary);
        }

        /* --- News & Events --- */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .news-card {
            background: white;
            border-radius: 8px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .news-content {
            padding: 20px;
        }

        .news-date {
            font-size: 0.8rem;
            color: var(--secondary);
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .news-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        /* --- Footer --- */
        footer {
            background-color: var(--primary-dark);
            color: #d1d5db;
            padding: 70px 0 20px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1.5fr;
            gap: 40px;
            margin-bottom: 50px;
        }

        .footer-col h4 {
            color: white;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .footer-col ul li {
            margin-bottom: 10px;
        }

        .footer-col ul li a:hover {
            color: var(--secondary);
            padding-left: 5px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* --- Modal (Portal Login) --- */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2000;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal {
            background: white;
            width: 90%;
            max-width: 450px;
            border-radius: 8px;
            padding: 30px;
            position: relative;
            transform: translateY(20px);
            transition: var(--transition);
        }

        .modal-overlay.active .modal {
            transform: translateY(0);
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 1.2rem;
            cursor: pointer;
            color: var(--text-light);
        }

        .login-tabs {
            display: flex;
            border-bottom: 2px solid var(--border);
            margin-bottom: 20px;
        }

        .tab {
            flex: 1;
            text-align: center;
            padding: 10px;
            cursor: pointer;
            font-weight: 600;
            color: var(--text-light);
        }

        .tab.active {
            color: var(--primary);
            border-bottom: 2px solid var(--primary);
            margin-bottom: -2px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 4px;
            font-family: inherit;
        }

        /* --- Mobile Responsive --- */
        @media (max-width: 1024px) {
            .news-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav-menu {
                position: fixed;
                top: 80px;
                left: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background: white;
                flex-direction: column;
                padding: 40px 20px;
                transition: 0.3s ease-in-out;
                box-shadow: var(--shadow);
            }

            .nav-menu.active {
                left: 0;
            }

            .hamburger {
                display: block;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .news-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Top Bar: Optional Enterprise Module representation -->
    <div class="top-bar">
        <div class="container">
            <div class="top-info">
                <span><i class="fas fa-phone-alt"></i> +123 456 789</span>
                <span><i class="fas fa-envelope"></i> info@university.ac.tz</span>
            </div>
            <div class="top-links">
                <a href="#">Staff Email</a>
                <a href="#">Webmail</a>
                <a href="#">Language: <i class="fas fa-globe"></i> En | Sw</a>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header>
        <div class="container navbar">
            <a href="#" class="logo">
                <i class="fas fa-university"></i>
                <div>
                    <div style="line-height: 1.2;">UNIVERSITY</div>
                    <div style="font-size: 0.8rem; font-weight: 400; color: var(--text-light);">Excellence in Education</div>
                </div>
            </a>

            <nav>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="#home" class="nav-link active">Home</a></li>
                    <li><a href="#about" class="nav-link">About</a></li>
                    <li><a href="#academics" class="nav-link">Academics</a></li>
                    <li><a href="#admissions" class="nav-link">Admissions</a></li>
                    <li><a href="#research" class="nav-link">Research</a></li>
                    <li><a href="#campus-life" class="nav-link">Campus Life</a></li>
                    <li><button class="btn portal-btn" onclick="openModal('student')"><i class="fas fa-lock"></i> Portal Login</button></li>
                </ul>
            </nav>

            <div class="hamburger" onclick="toggleMenu()">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section id="home" class="hero">
            <div class="container">
                <div class="hero-content">
                    <h1>Shaping the Future Through Innovation & Excellence</h1>
                    <p>Join a vibrant community of scholars. Apply now for Undergraduate, Masters, and PhD programs.</p>
                    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                        <a href="#admissions" class="btn btn-primary">Apply Now 2024/2025</a>
                        <a href="#downloads" class="btn btn-outline" style="color: white; border-color: white;">Download Prospectus</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->
        <div class="container">
            <div class="stats">
                <div class="stats-grid">
                    <div class="stat-item">
                        <h3>20K+</h3>
                        <p>Students</p>
                    </div>
                    <div class="stat-item">
                        <h3>150+</h3>
                        <p>Programs</p>
                    </div>
                    <div class="stat-item">
                        <h3>800+</h3>
                        <p>Staff</p>
                    </div>
                    <div class="stat-item">
                        <h3>50+</h3>
                        <p>Partners</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- About & Leadership Preview -->
        <section id="about" class="section-padding">
            <div class="container">
                <div class="section-title">
                    <h2>About The University</h2>
                    <p>A legacy of governance, leadership, and academic freedom.</p>
                </div>
                <div class="modules-grid" style="grid-template-columns: 1fr 1fr; align-items: center;">
                    <div>
                        <img src="https://picsum.photos/seed/rector/600/400" alt="Rector Message" style="border-radius: 8px; box-shadow: var(--shadow);">
                    </div>
                    <div style="padding: 20px;">
                        <h3>Message from the Rector / VC</h3>
                        <p style="margin-bottom: 20px;">Welcome to our digital gateway. Our University Charter is rooted in the pursuit of truth, service to society, and academic rigor. We are committed to the United Nations Sustainable Development Goals through our research and community engagement.</p>
                        <ul style="margin-bottom: 25px;">
                            <li><i class="fas fa-check-circle" style="color: var(--secondary);"></i> Distinguished History & Background</li>
                            <li><i class="fas fa-check-circle" style="color: var(--secondary);"></i> Strong Mission, Vision & Core Values</li>
                            <li><i class="fas fa-check-circle" style="color: var(--secondary);"></i> Robust Governance & Leadership</li>
                        </ul>
                        <a href="#" class="btn btn-outline">Read Our History</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Academics & Admissions (Module Hubs) -->
        <section id="academics" class="section-padding" style="background-color: white;">
            <div class="container">
                <div class="section-title">
                    <h2>Academic & Admission Modules</h2>
                </div>
                
                <div class="modules-grid">
                    <!-- Academics Module -->
                    <article class="module-card">
                        <div class="module-img">
                            <img src="https://picsum.photos/seed/academic/400/300" alt="Academics">
                        </div>
                        <div class="module-content">
                            <div class="module-icon"><i class="fas fa-graduation-cap"></i></div>
                            <h3>Academics</h3>
                            <p>Explore our Faculties, Colleges, and Schools offering diverse programs from Certificate to PhD levels.</p>
                            <div class="module-links">
                                <a href="#">Faculties & Institutes <i class="fas fa-arrow-right"></i></a>
                                <a href="#">Academic Calendar <i class="fas fa-arrow-right"></i></a>
                                <a href="#">Teaching & Learning <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </article>

                    <!-- Admission Module -->
                    <article class="module-card" id="admissions">
                        <div class="module-img">
                            <img src="https://picsum.photos/seed/admission/400/300" alt="Admissions">
                        </div>
                        <div class="module-content">
                            <div class="module-icon"><i class="fas fa-user-plus"></i></div>
                            <h3>Admissions</h3>
                            <p>Join us. Find entry requirements, fee structures, and apply online for Undergraduate and Postgraduate studies.</p>
                            <div class="module-links">
                                <a href="#" onclick="openModal('applicant')">Online Application <i class="fas fa-external-link-alt"></i></a>
                                <a href="#">Fee Structure <i class="fas fa-arrow-right"></i></a>
                                <a href="#">Entry Requirements <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </article>

                    <!-- Research Module -->
                    <article class="module-card" id="research">
                        <div class="module-img">
                            <img src="https://picsum.photos/seed/research/400/300" alt="Research">
                        </div>
                        <div class="module-content">
                            <div class="module-icon"><i class="fas fa-microscope"></i></div>
                            <h3>Research & Innovation</h3>
                            <p>Driving innovation through our research centers, publications, and incubation hubs.</p>
                            <div class="module-links">
                                <a href="#">Research Centers <i class="fas fa-arrow-right"></i></a>
                                <a href="#">Publications & Journals <i class="fas fa-arrow-right"></i></a>
                                <a href="#">Grants & Partnerships <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- ICT & e-Services Strip (Module 7) -->
        <section class="eservices-strip">
            <div class="container">
                <div class="section-title" style="margin-bottom: 30px;">
                    <h2 style="color: white;">ICT & e-Services</h2>
                    <p style="color: #eee;">Access digital resources and support</p>
                </div>
                <div class="eservices-grid">
                    <div class="eservice-item" onclick="openModal('student')">
                        <i class="fas fa-laptop-code"></i>
                        <h4>Student Info System (SIMS)</h4>
                    </div>
                    <div class="eservice-item">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <h4>e-Learning (LMS)</h4>
                    </div>
                    <div class="eservice-item" onclick="openModal('staff')">
                        <i class="fas fa-user-tie"></i>
                        <h4>Staff Portal</h4>
                    </div>
                    <div class="eservice-item">
                        <i class="fas fa-envelope-open-text"></i>
                        <h4>Staff/Student Email</h4>
                    </div>
                    <div class="eservice-item">
                        <i class="fas fa-headset"></i>
                        <h4>ICT Help Desk</h4>
                    </div>
                </div>
            </div>
        </section>

        <!-- Campus Life & Student Support (Modules 6 & 8) -->
        <section id="campus-life" class="section-padding">
            <div class="container">
                <div class="section-title">
                    <h2>Campus Life & Library</h2>
                </div>
                <div class="modules-grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
                    <!-- Library -->
                    <div class="module-card" style="border-top-color: var(--secondary);">
                        <div class="module-content">
                            <div class="module-icon" style="margin-top: 0; background: var(--bg-light); margin-bottom: 15px;"><i class="fas fa-book"></i></div>
                            <h3>Library</h3>
                            <ul>
                                <li><a href="#">OPAC Search</a></li>
                                <li><a href="#">e-Library / e-Resources</a></li>
                                <li><a href="#">Institutional Repository</a></li>
                                <li><a href="#">Opening Hours</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Campus Life -->
                    <div class="module-card" style="border-top-color: var(--secondary);">
                        <div class="module-content">
                            <div class="module-icon" style="margin-top: 0; background: var(--bg-light); margin-bottom: 15px;"><i class="fas fa-running"></i></div>
                            <h3>Campus Life</h3>
                            <ul>
                                <li><a href="#">Accommodation / Hostels</a></li>
                                <li><a href="#">Sports & Recreation</a></li>
                                <li><a href="#">Student Clubs (SRC)</a></li>
                                <li><a href="#">Health Services</a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- International & Alumni -->
                    <div class="module-card" style="border-top-color: var(--secondary);">
                        <div class="module-content">
                            <div class="module-icon" style="margin-top: 0; background: var(--bg-light); margin-bottom: 15px;"><i class="fas fa-globe-africa"></i></div>
                            <h3>Connect</h3>
                            <ul>
                                <li><a href="#">International Relations</a></li>
                                <li><a href="#">Alumni Association</a></li>
                                <li><a href="#">Donations & Endowment</a></li>
                                <li><a href="#">Exchange Programs</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- News, Events, & Downloads (Modules 9 & 13) -->
        <section class="section-padding" style="background-color: var(--bg-white);">
            <div class="container">
                <div class="section-title">
                    <h2>News, Media & Downloads</h2>
                </div>
                
                <div class="news-grid" id="news">
                    <!-- News Item -->
                    <div class="news-card">
                        <img src="https://picsum.photos/seed/news1/400/250" alt="News">
                        <div class="news-content">
                            <div class="news-date">Oct 24, 2023</div>
                            <div class="news-title">University Hosts International Conference on Climate Change</div>
                            <a href="#" style="color: var(--primary); font-size: 0.9rem; font-weight: 600;">Read More</a>
                        </div>
                    </div>
                    <!-- Event Item -->
                    <div class="news-card">
                        <img src="https://picsum.photos/seed/grad/400/250" alt="Event">
                        <div class="news-content">
                            <div class="news-date">Upcoming Event</div>
                            <div class="news-title">34th Graduation Ceremony - List of Graduands</div>
                            <a href="#" style="color: var(--primary); font-size: 0.9rem; font-weight: 600;">View Details</a>
                        </div>
                    </div>
                    <!-- Downloads Section -->
                    <div class="news-card" id="downloads" style="display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; background: var(--bg-light);">
                        <i class="fas fa-file-download" style="font-size: 3rem; color: var(--primary); margin-bottom: 15px;"></i>
                        <h3>Downloads Center</h3>
                        <p style="font-size: 0.9rem; margin-bottom: 20px;">Access forms, prospectus, fee structures, and policies.</p>
                        <a href="#" class="btn btn-primary">Go to Downloads</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer: Full Sitemap Coverage -->
    <footer>
        <div class="container">
            <div class="footer-grid">
                <!-- Col 1 -->
                <div class="footer-col">
                    <a href="#" class="logo" style="color: white; margin-bottom: 20px;">
                        <i class="fas fa-university"></i> UNIVERSITY
                    </a>
                    <p style="font-size: 0.9rem; margin-bottom: 20px;">
                        Transforming society through education, research, and community engagement.
                    </p>
                    <div style="display: flex; gap: 15px;">
                        <a href="#"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#"><i class="fab fa-linkedin fa-lg"></i></a>
                    </div>
                </div>

                <!-- Col 2: About -->
                <div class="footer-col">
                    <h4>About</h4>
                    <ul>
                        <li><a href="#">History & Background</a></li>
                        <li><a href="#">Governance</a></li>
                        <li><a href="#">Organizational Structure</a></li>
                        <li><a href="#">Policies & Regulations</a></li>
                        <li><a href="#">Careers & Opportunities</a></li>
                    </ul>
                </div>

                <!-- Col 3: Academics -->
                <div class="footer-col">
                    <h4>Academics</h4>
                    <ul>
                        <li><a href="#">Faculties & Colleges</a></li>
                        <li><a href="#">Programs Offered</a></li>
                        <li><a href="#">Academic Calendar</a></li>
                        <li><a href="#">Research Centers</a></li>
                        <li><a href="#">e-Library</a></li>
                    </ul>
                </div>

                <!-- Col 4: Admissions -->
                <div class="footer-col">
                    <h4>Admissions</h4>
                    <ul>
                        <li><a href="#" onclick="openModal('applicant')">Apply Online</a></li>
                        <li><a href="#">Fee Structure</a></li>
                        <li><a href="#">Check Status</a></li>
                        <li><a href="#">International Students</a></li>
                        <li><a href="#">Downloads</a></li>
                    </ul>
                </div>

                <!-- Col 5: Contact -->
                <div class="footer-col">
                    <h4>Contact Us</h4>
                    <ul style="font-size: 0.9rem;">
                        <li><i class="fas fa-map-marker-alt" style="color: var(--secondary); width: 20px;"></i> University Campus, P.O. Box 123, City</li>
                        <li><i class="fas fa-phone" style="color: var(--secondary); width: 20px;"></i> +255 123 456 789</li>
                        <li><i class="fas fa-envelope" style="color: var(--secondary); width: 20px;"></i> info@university.ac.tz</li>
                        <li style="margin-top: 10px;"><a href="#" class="btn btn-outline" style="font-size: 0.8rem; padding: 8px 15px; color: white; border-color: white;">Campus Map</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2023 University Name. All Rights Reserved.</p>
                <p style="font-size: 0.8rem;">Accessibility | Privacy Policy | Disclaimer</p>
            </div>
        </div>
    </footer>

    <!-- Modal for Authenticated Systems (Portals) -->
    <div class="modal-overlay" id="portalModal">
        <div class="modal">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <div class="section-title" style="margin-bottom: 20px;">
                <h3 style="margin-bottom: 0;">Portal Access</h3>
                <p style="font-size: 0.9rem; color: var(--text-light);">Login to access restricted modules</p>
            </div>
            
            <div class="login-tabs">
                <div class="tab active" onclick="switchTab('student')" id="tab-student">Student</div>
                <div class="tab" onclick="switchTab('staff')" id="tab-staff">Staff</div>
                <div class="tab" onclick="switchTab('applicant')" id="tab-applicant">Applicant</div>
            </div>

            <form onsubmit="event.preventDefault(); handleLogin();">
                <div class="form-group">
                    <label for="username">User ID / Reg Number</label>
                    <input type="text" id="username" class="form-control" placeholder="Enter ID">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" class="form-control" placeholder="Enter Password">
                </div>
                <div class="form-group" style="display: flex; justify-content: space-between; font-size: 0.85rem;">
                    <label><input type="checkbox"> Remember me</label>
                    <a href="#" style="color: var(--primary);">Forgot Password?</a>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
            </form>
            
            <p style="text-align: center; margin-top: 15px; font-size: 0.85rem; color: var(--text-light);">
                <i class="fas fa-lock"></i> Secure Connection
            </p>
        </div>
    </div>

    <script>
        // --- Mobile Menu Toggle ---
        function toggleMenu() {
            const nav = document.getElementById('navMenu');
            nav.classList.toggle('active');
        }

        // --- Modal Logic ---
        const modalOverlay = document.getElementById('portalModal');
        const tabs = document.querySelectorAll('.tab');
        
        function openTabType(tabType) {
            // Update Tab UI
            tabs.forEach(t => t.classList.remove('active'));
            document.getElementById(`tab-${tabType}`).classList.add('active');
            
            // Update Placeholders for context (Simulation)
            const userInput = document.getElementById('username');
            if(tabType === 'student') userInput.placeholder = "Enter Student Reg No";
            if(tabType === 'staff') userInput.placeholder = "Enter Staff ID";
            if(tabType === 'applicant') userInput.placeholder = "Enter Application No";
        }

        function openModal(type) {
            modalOverlay.classList.add('active');
            if(type) {
                openTabType(type);
            }
        }

        function closeModal() {
            modalOverlay.classList.remove('active');
        }

        function switchTab(type) {
            openTabType(type);
        }

        function handleLogin() {
            // Simulating a login process
            const btn = document.querySelector('.modal .btn-primary');
            const originalText = btn.innerText;
            
            btn.innerText = "Authenticating...";
            btn.disabled = true;

            setTimeout(() => {
                alert("This is a demo. In a real backend environment (PHP/MySQL), this would redirect to the specific Dashboard (Student/Staff Portal).");
                btn.innerText = originalText;
                btn.disabled = false;
                closeModal();
            }, 1000);
        }

        // Close modal when clicking outside
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                closeModal();
            }
        });

        // --- Smooth Scroll for Navigation ---
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    // Close mobile menu if open
                    document.getElementById('navMenu').classList.remove('active');
                    
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>