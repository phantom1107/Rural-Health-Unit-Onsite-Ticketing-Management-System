<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'RHU Nagcarlan' ?> - Online Patient Registration & Queuing System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="/RHU%20SYSTEM/assets/css/style.css" rel="stylesheet">
    
    <?= $additionalCSS ?? '' ?>
</head>
<body>
    <!-- Navigation -->
    <style>
        body {
            padding-top: 90px;
        }
        .navbar-custom {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            box-shadow: 0 4px 20px rgba(37,99,235,0.2);
            padding: 1rem 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1050;
        }
        .navbar-brand-custom {
            font-weight: 700;
            color: #ffffff !important;
            display: flex;
            gap: 0.75rem;
            align-items: center;
            font-size: 1.4rem;
            transition: opacity 0.2s ease;
            text-decoration: none;
            cursor: default;
        }
        .navbar-brand-custom:hover {
            opacity: 0.9;
        }
        .footer-logo-icon {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }
        .footer-logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .footer-logo-icon i {
            color: #fff;
            font-size: 1.5rem;
        }
        .nav-btn {
            background: rgba(255,255,255,0.15);
            color: #ffffff !important;
            border: 2px solid rgba(255,255,255,0.3);
            padding: 0.6rem 1.25rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
            margin-left: 0.5rem;
            text-decoration: none;
            display: inline-block;
        }
        .nav-btn:hover {
            background: rgba(255,255,255,0.25);
            border-color: rgba(255,255,255,0.5);
            transform: translateY(-2px);
        }
        .nav-btn i {
            margin-right: 0.5rem;
        }
        .btn-register-nav {
            background: #10b981;
            color: #fff !important;
            border: 2px solid #10b981;
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
            margin-left: 0.5rem;
        }
        .btn-register-nav:hover {
            background: #ffffff;
            color: #10b981 !important;
            border-color: #ffffff;
            transform: translateY(-2px);
        }
        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            border-radius: 12px;
            padding: 0.5rem;
        }
        .dropdown-item {
            border-radius: 8px;
            padding: 0.6rem 1rem;
            transition: all 0.2s;
        }
        .dropdown-item:hover {
            background: rgba(37,99,235,0.1);
            color: #2563eb;
        }
        .user-dropdown-btn {
            background: rgba(255,255,255,0.15);
            color: #ffffff !important;
            border: 2px solid rgba(255,255,255,0.3);
            padding: 0.6rem 1.25rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
            margin-left: 0.5rem;
        }
        .user-dropdown-btn:hover {
            background: rgba(255,255,255,0.25);
            border-color: rgba(255,255,255,0.5);
        }
        @media (max-width: 991px) {
            .nav-btn, .btn-register-nav {
                margin: 0.25rem 0;
                display: block;
                text-align: center;
            }
        }
    </style>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand-custom" href="/RHU%20SYSTEM/home.php">
                <div class="footer-logo-icon">
                    <img src="/RHU%20SYSTEM/assets/images/nagcarlan_seal.png" alt="Nagcarlan Seal" loading="lazy">
                </div>
                <span>RHU Nagcarlan</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="border-color:rgba(255,255,255,0.3);">
                <span class="navbar-toggler-icon" style="filter:invert(1);"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <?php if ($auth->check()): ?>
                        <?php if ($auth->isStaff()): ?>
                            <li class="nav-item">
                                <a class="nav-btn" href="/RHU%20SYSTEM/home.php">
                                    <i class="bi bi-house-fill"></i>Home
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-btn" href="/RHU%20SYSTEM/queue-status.php">
                                    <i class="bi bi-list-ul"></i>Queue Status
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-btn" href="/RHU%20SYSTEM/dashboard.php">
                                    <i class="bi bi-speedometer2"></i>Dashboard
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-btn" href="/RHU%20SYSTEM/">
                                    <i class="bi bi-house-fill"></i>Home
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-btn" href="/RHU%20SYSTEM/queue-status.php">
                                    <i class="bi bi-list-ul"></i>Queue Status
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-btn" href="/RHU%20SYSTEM/patient-dashboard.php">
                                    <i class="bi bi-person-circle"></i>My Dashboard
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item dropdown">
                            <a class="user-dropdown-btn dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i>
                                <?= htmlspecialchars($auth->getName()) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="/RHU%20SYSTEM/profile.php">
                                    <i class="bi bi-person me-2"></i>Profile
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/RHU%20SYSTEM/logout.php">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <!-- Guest user - no nav buttons -->
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container-fluid p-0">
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <?= htmlspecialchars($_SESSION['success_message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <?= htmlspecialchars($_SESSION['error_message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <!-- Footer -->
    <style>
        .footer-custom {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #fff;
            padding: 3rem 0 1.5rem;
            margin-top: 3rem;
        }
        .footer-custom h5, .footer-custom h6 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .footer-custom a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-custom a:hover {
            color: #10b981;
        }
        .footer-logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }
        .footer-logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #2563eb, #8b5cf6);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .footer-logo-icon i {
            color: #fff;
            font-size: 1.25rem;
        }
        .footer-link {
            display: block;
            margin-bottom: 0.5rem;
        }
        .footer-link i {
            width: 20px;
        }
    </style>
    <footer class="footer-custom">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-4">
                    <div class="footer-logo">
                        <div class="footer-logo-icon">
                            <i class="bi bi-heart-pulse-fill"></i>
                        </div>
                        <h5 class="mb-0">RHU Nagcarlan</h5>
                    </div>
                    <p style="opacity:0.8; line-height:1.7;">
                        Providing quality healthcare services to the community of Nagcarlan with modern, 
                        efficient patient management systems.
                    </p>
                </div>

                <div class="col-md-3">
                    <h6>Quick Links</h6>
                    <a href="/RHU%20SYSTEM/" class="footer-link">
                        <i class="bi bi-house-fill me-2"></i>Home
                    </a>
                    <a href="/RHU%20SYSTEM/queue-status.php" class="footer-link">
                        <i class="bi bi-list-ul me-2"></i>Queue Status
                    </a>
                    <a href="/RHU%20SYSTEM/register.php" class="footer-link">
                        <i class="bi bi-person-plus me-2"></i>Register
                    </a>
                    <a href="/RHU%20SYSTEM/login.php" class="footer-link">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </a>
                </div>

                <div class="col-md-2">
                    <h6>Services</h6>
                    <div style="opacity:0.8;">
                        <div class="mb-2">Consultation</div>
                        <div class="mb-2">Immunization</div>
                        <div class="mb-2">Prenatal Care</div>
                        <div class="mb-2">Family Planning</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <h6>Contact Information</h6>
                    <div style="opacity:0.8;">
                        <div class="mb-2">
                            <i class="bi bi-geo-alt-fill me-2" style="color:#10b981;"></i>
                            Nagcarlan, Laguna
                        </div>
                        <div class="mb-2">
                            <i class="bi bi-telephone-fill me-2" style="color:#10b981;"></i>
                            Mark Jonathan Bueta
                        </div>
                        <div class="mb-2">
                            <i class="bi bi-clock-fill me-2" style="color:#10b981;"></i>
                            Mon-Fri: 8AM - 5PM
                        </div>
                    </div>
                </div>
            </div>

            <hr style="border-color:rgba(255,255,255,0.1); margin:2rem 0 1.5rem;">

            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0" style="opacity:.8;">
                        &copy; <?= date('Y') ?> RHU Nagcarlan. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <small style="opacity:.7;">Powered by Modern Healthcare Technology</small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="/RHU%20SYSTEM/assets/js/app.js"></script>
    
    <?= $additionalJS ?? '' ?>
</body>
</html>
