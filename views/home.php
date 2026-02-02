<!-- Hero Section with Background Image Support -->
<style>
    .hero-section {
        background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        background-image: url('/RHU%20SYSTEM/assets/images/RHU%20Nagcarlan.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        background-repeat: no-repeat;
        background-blend-mode: overlay;
        position: relative;
        padding: 6rem 0;
        color: #fff;
        overflow: hidden;
        -webkit-background-size: cover;
        -moz-background-size: cover;
        -o-background-size: cover;
    }
    .hero-section::before {
        content: "";
        position: absolute;
        top: -50%;
        right: -10%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(16,185,129,0.15) 0%, transparent 70%);
        border-radius: 50%;
        z-index: 0;
    }
    .hero-section::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(37,99,235,0.35) 0%, rgba(30,64,175,0.35) 100%);
        z-index: 0;
    }
    .hero-section .container {
        position: relative;
        z-index: 1;
    }
    .hero-title {
        font-size: 3rem;
        font-weight: 800;
        line-height: 1.2;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }
    .hero-subtitle {
        font-size: 1.5rem;
        font-weight: 600;
        opacity: 0.95;
        text-shadow: 0 1px 5px rgba(0,0,0,0.15);
    }
    .hero-text {
        font-size: 1.1rem;
        opacity: 0.9;
        line-height: 1.7;
    }
    .btn-hero-primary {
        background: linear-gradient(135deg, #10b981, #059669);
        border: none;
        color: #fff;
        padding: 1rem 2rem;
        font-weight: 700;
        font-size: 1.1rem;
        box-shadow: 0 10px 30px rgba(16,185,129,0.3);
        transition: all 0.3s ease;
    }
    .btn-hero-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(16,185,129,0.4);
        background: linear-gradient(135deg, #059669, #047857);
        color: #fff;
    }
    .btn-hero-secondary {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255,255,255,0.3);
        color: #fff;
        padding: 0.9rem 1.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-hero-secondary:hover {
        background: rgba(255,255,255,0.25);
        border-color: rgba(255,255,255,0.5);
        transform: translateY(-2px);
        color: #fff;
    }
    .info-box {
        background: rgba(255,255,255,0.98);
        border-radius: 20px;
        padding: 2.5rem;
        backdrop-filter: blur(15px);
        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        border: 1px solid rgba(255,255,255,0.5);
        position: relative;
        overflow: hidden;
    }
    .info-box::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #2563eb, #10b981, #8b5cf6);
    }
    .info-box h5 {
        color: #2563eb;
        font-weight: 700;
    }
    .info-box ol {
        color: #1e293b;
        line-height: 1.8;
    }
    .info-box ol li {
        padding-left: 0.5rem;
    }
    @media (max-width: 768px) {
        .hero-section { padding: 3rem 0; }
        .hero-title { font-size: 2rem; }
        .hero-subtitle { font-size: 1.2rem; }
    }
</style>

<div class="hero-section">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <h1 class="hero-title mb-3">
                    <?php if(isset($_SESSION['user_role']) && !empty($_SESSION['user_role'])): ?>
                        Queue Management, <span style="color:#10b981;">Made Simple</span>
                    <?php else: ?>
                        Welcome to <span style="color:#10b981;">RHU Nagcarlan</span>
                    <?php endif; ?>
                </h1>
                <p class="hero-subtitle mb-3">
                    <?php if(isset($_SESSION['user_role']) && !empty($_SESSION['user_role'])): ?>
                        RHU Nagcarlan Staff Dashboard
                    <?php else: ?>
                        Rural Health Unit Onsite Ticketing Management System
                    <?php endif; ?>
                </p>
                <p class="hero-text mb-4">
                    <?php if(isset($_SESSION['user_role']) && !empty($_SESSION['user_role'])): ?>
                        Manage patient queues, monitor wait times, and optimize healthcare service delivery. Our comprehensive system helps you serve patients efficiently while maintaining accurate records.
                    <?php else: ?>
                        Experience modern healthcare services at Rural Health Unit Nagcarlan. Our advanced ticketing system ensures efficient patient management and minimal wait times. Register for an account or check the current queue status.
                    <?php endif; ?>
                </p>

                <div class="d-flex flex-column flex-sm-row gap-3 mb-4">
                    <?php if(isset($_SESSION['user_role']) && !empty($_SESSION['user_role'])): ?>
                        <!-- Logged-in users -->
                        <a href="/RHU%20SYSTEM/dashboard.php" class="btn btn-hero-primary">
                            <i class="bi bi-speedometer2 me-2"></i>
                            Go to Dashboard
                        </a>
                        <a href="/RHU%20SYSTEM/profile.php" class="btn btn-hero-secondary">
                            <i class="bi bi-person-circle me-2"></i>
                            My Profile
                        </a>
                    <?php else: ?>
                        <!-- Guest users -->
                        <a href="/RHU%20SYSTEM/login.php" class="btn btn-hero-primary">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Login
                        </a>
                        <a href="/RHU%20SYSTEM/queue-status.php" class="btn btn-hero-secondary">
                            <i class="bi bi-list-ul me-2"></i>
                            Queue Status
                        </a>
                    <?php endif; ?>
                </div>

                <div class="mt-4 p-3" style="background:rgba(255,255,255,0.1); border-radius:12px; backdrop-filter:blur(10px);">
                    <div class="row g-3">
                        <?php if(isset($_SESSION['user_role']) && !empty($_SESSION['user_role'])): ?>
                            <!-- Staff user info -->
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-person-badge-fill" style="color:#10b981; font-size:1.25rem;"></i>
                                    <div>
                                        <small style="opacity:0.8; display:block;">Role</small>
                                        <strong><?php echo htmlspecialchars(ucfirst($_SESSION['user_role'])); ?></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-hospital-fill" style="color:#10b981; font-size:1.25rem;"></i>
                                    <div>
                                        <small style="opacity:0.8; display:block;">Services</small>
                                        <strong>Queue Management</strong>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <!-- Guest user info -->
                            <div class="col-md-12">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-info-circle-fill" style="color:#10b981; font-size:1.25rem;"></i>
                                    <div>
                                        <small style="opacity:0.8; display:block;">System Status</small>
                                        <strong>Available for Patient Services</strong>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-geo-alt-fill" style="color:#10b981; font-size:1.25rem;"></i>
                                <div>
                                    <small style="opacity:0.8; display:block;">Location</small>
                                    <strong>Nagcarlan, Laguna</strong>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-clock-fill" style="color:#10b981; font-size:1.25rem;"></i>
                                <div>
                                    <small style="opacity:0.8; display:block;">Hours</small>
                                    <strong>Mon-Fri: 8AM - 5PM</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="info-box">
                    <?php if(isset($_SESSION['user_role']) && !empty($_SESSION['user_role'])): ?>
                        <!-- For Logged-in Staff -->
                        <h5 class="mb-3">
                            <i class="bi bi-info-circle-fill me-2"></i>Queue Management Overview
                        </h5>
                        <ol class="mb-3">
                            <li class="mb-2"><strong>Monitor Queue</strong> - Track all patient queues in real-time</li>
                            <li class="mb-2"><strong>Manage Tickets</strong> - Call patients and update their status</li>
                            <li class="mb-2"><strong>View Reports</strong> - Analyze queue metrics and wait times</li>
                            <li class="mb-2"><strong>Manage Accounts</strong> - (Super Admin) Create and manage staff accounts</li>
                        </ol>
                        <div class="alert alert-success mb-0" style="background:rgba(16,185,129,0.1); border-left:4px solid #10b981; border-radius:8px;">
                            <i class="bi bi-lightbulb-fill me-2" style="color:#10b981;"></i>
                            <strong>Tip:</strong> Use the dashboard to monitor live queue updates and patient flow!
                        </div>
                    <?php else: ?>
                        <!-- For Guest Users -->
                        <h5 class="mb-3">
                            <i class="bi bi-info-circle-fill me-2"></i>About Our Ticketing System
                        </h5>
                        <ol class="mb-3">
                            <li class="mb-2"><strong>Check Queue Status</strong> - View current patient queues in real-time</li>
                            <li class="mb-2"><strong>Register Account</strong> - Create an account to track your tickets</li>
                            <li class="mb-2"><strong>Get Estimated Wait Times</strong> - Know how long you'll wait before your appointment</li>
                            <li class="mb-2"><strong>Convenient Healthcare Access</strong> - Reduce on-site waiting with our digital ticketing</li>
                        </ol>
                        <div class="alert alert-info mb-0" style="background:rgba(37,99,235,0.1); border-left:4px solid #2563eb; border-radius:8px;">
                            <i class="bi bi-lightbulb-fill me-2" style="color:#2563eb;"></i>
                            <strong>New Here?</strong> Check the queue status or login to your account to get started!
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Location Section with Working Map -->
<style>
    .location-section {
        padding: 4rem 0;
        background: #ffffff;
    }
    .section-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 1rem;
    }
    .section-subtitle {
        color: #64748b;
        font-size: 1.1rem;
        margin-bottom: 3rem;
    }
    .map-container {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(0,0,0,0.12);
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    .map-container:hover {
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        border-color: #10b981;
    }
    .map-overlay {
        position: absolute;
        top: 1rem;
        right: 1rem;
        z-index: 1000;
    }
    .btn-directions {
        background: linear-gradient(135deg, #10b981, #059669);
        color: #fff;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        box-shadow: 0 8px 24px rgba(16,185,129,0.3);
        transition: all 0.3s ease;
    }
    .btn-directions:hover {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(16,185,129,0.4);
        color: #fff;
    }
    .location-card {
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
    }
    .location-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 32px rgba(0,0,0,0.1);
        border-color: #10b981;
    }
    .location-card i {
        font-size: 3rem;
        color: #10b981;
        margin-bottom: 1rem;
        display: inline-block;
        padding: 1rem;
        background: linear-gradient(135deg, rgba(16,185,129,0.1), rgba(37,99,235,0.1));
        border-radius: 50%;
        width: 80px;
        height: 80px;
        line-height: 60px;
    }
    .location-card h6 {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
        font-size: 1.1rem;
    }
    .location-card p {
        color: #64748b;
        margin-bottom: 0;
        line-height: 1.6;
    }
</style>

<div class="location-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Visit Our Clinic</h2>
            <p class="section-subtitle">Find us in Nagcarlan, Laguna</p>
        </div>
        
        <div class="map-container mb-4 position-relative">
            <!-- Leaflet CSS/JS loaded from CDN -->
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
            <div id="rhu-map" style="height:450px; width:100%; cursor:pointer;" aria-label="Map showing RHU Nagcarlan location"></div>
            <div class="map-overlay">
                <button class="btn btn-directions" id="getDirectionsBtn">
                    <i class="bi bi-signpost-2-fill me-2"></i>Get Directions
                </button>
            </div>
            <noscript class="text-muted small p-3">
                Map requires JavaScript. 
                <a href="https://www.google.com/maps/dir/?api=1&destination=14.1333,121.4167" target="_blank" rel="noopener">
                    Click here for directions on Google Maps
                </a>
            </noscript>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="location-card">
                    <i class="bi bi-geo-alt-fill"></i>
                    <h6>Address</h6>
                    <p>Nagcarlan, Laguna<br>Philippines</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="location-card">
                    <i class="bi bi-clock-fill"></i>
                    <h6>Operating Hours</h6>
                    <p>Monday - Friday<br>8:00 AM - 5:00 PM</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="location-card">
                    <i class="bi bi-telephone-fill"></i>
                    <h6>Contact</h6>
                    <p>Mark Jonathan Bueta<br>(049) 123-4567</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    (function(){
        try {
            // RHU Nagcarlan coordinates
            var rhuLat = 14.1387131;
            var rhuLng = 121.4192028;
            
            // Initialize map centered on Nagcarlan, Laguna
            var map = L.map('rhu-map', { 
                scrollWheelZoom: false,
                zoomControl: true
            }).setView([rhuLat, rhuLng], 15);
            
            // Add OpenStreetMap tiles
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // Add marker for RHU Nagcarlan
            var marker = L.marker([rhuLat, rhuLng]).addTo(map);
            
            // Custom popup with directions link
            var popupContent = `
                <div style="text-align:center; padding:0.5rem;">
                    <strong style="font-size:1.2em; color:#2563eb;">RHU Nagcarlan</strong><br>
                    <span style="color:#64748b;">Nagcarlan, Laguna</span><br>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=${rhuLat},${rhuLng}" 
                       target="_blank" 
                       style="display:inline-block; margin-top:0.75rem; padding:0.5rem 1rem; background:#10b981; color:white; text-decoration:none; border-radius:8px; font-weight:600;">
                        <i class="bi bi-signpost-2-fill"></i> Get Directions
                    </a>
                </div>
            `;
            marker.bindPopup(popupContent).openPopup();
            
            // Add custom icon styling with pulse animation
            var customIcon = L.divIcon({
                className: 'custom-marker',
                html: `
                    <div style="position:relative;">
                        <div style="position:absolute; top:0; left:0; background:#10b981; width:40px; height:40px; border-radius:50%; opacity:0.3; animation:pulse 2s infinite;"></div>
                        <div style="background:#10b981; width:40px; height:40px; border-radius:50%; border:4px solid white; box-shadow:0 4px 15px rgba(0,0,0,0.3); display:flex; align-items:center; justify-content:center;">
                            <i class="bi bi-hospital-fill" style="color:white; font-size:1.2rem;"></i>
                        </div>
                    </div>
                `,
                iconSize: [40, 40],
                iconAnchor: [20, 20]
            });
            marker.setIcon(customIcon);
            
            // Add pulse animation
            var style = document.createElement('style');
            style.textContent = `
                @keyframes pulse {
                    0% { transform: scale(1); opacity: 0.3; }
                    50% { transform: scale(1.5); opacity: 0.1; }
                    100% { transform: scale(2); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
            
            // Click map to open Google Maps directions
            map.on('click', function() {
                window.open(`https://www.google.com/maps/dir/?api=1&destination=${rhuLat},${rhuLng}`, '_blank');
            });
            
            // Get Directions button functionality
            document.getElementById('getDirectionsBtn').addEventListener('click', function(e) {
                e.stopPropagation();
                window.open(`https://www.google.com/maps/dir/?api=1&destination=${rhuLat},${rhuLng}`, '_blank');
            });
            
        } catch (e) {
            console.warn('Leaflet map failed to initialize', e);
            document.getElementById('rhu-map').innerHTML = '<div class="alert alert-warning m-3">Map could not be loaded. Please check your internet connection.</div>';
        }
    })();
</script>

<!-- Services Overview Section -->
<style>
    .services-overview {
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        padding: 5rem 0;
        position: relative;
    }
    .service-highlight {
        background: #ffffff;
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
        height: 100%;
    }
    .service-highlight:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.12);
        border-color: #10b981;
    }
    .service-icon-wrapper {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, rgba(16,185,129,0.1), rgba(37,99,235,0.1));
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        transition: all 0.3s ease;
    }
    .service-highlight:hover .service-icon-wrapper {
        background: linear-gradient(135deg, #10b981, #2563eb);
        transform: scale(1.1);
    }
    .service-icon {
        font-size: 2.5rem;
        color: #10b981;
        transition: color 0.3s ease;
    }
    .service-highlight:hover .service-icon {
        color: #ffffff;
    }
    .service-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
    }
    .service-desc {
        color: #64748b;
        line-height: 1.7;
        margin-bottom: 0;
    }
</style>

<div class="services-overview">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Our Healthcare Services</h2>
            <p class="section-subtitle">Comprehensive medical care for the community</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="service-highlight text-center">
                    <div class="service-icon-wrapper">
                        <i class="bi bi-heart-pulse-fill service-icon"></i>
                    </div>
                    <h5 class="service-title">General Consultation</h5>
                    <p class="service-desc">Professional medical consultation for common health concerns and preventive care</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="service-highlight text-center">
                    <div class="service-icon-wrapper">
                        <i class="bi bi-shield-fill-check service-icon"></i>
                    </div>
                    <h5 class="service-title">Immunization</h5>
                    <p class="service-desc">Complete vaccination programs for infants, children, and adults following DOH guidelines</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="service-highlight text-center">
                    <div class="service-icon-wrapper">
                        <i class="bi bi-person-hearts service-icon"></i>
                    </div>
                    <h5 class="service-title">Prenatal Care</h5>
                    <p class="service-desc">Comprehensive maternal health services and prenatal checkups for expecting mothers</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="service-highlight text-center">
                    <div class="service-icon-wrapper">
                        <i class="bi bi-clipboard2-pulse-fill service-icon"></i>
                    </div>
                    <h5 class="service-title">Family Planning</h5>
                    <p class="service-desc">Counseling and services for responsible parenthood and reproductive health</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<style>
    .features-section {
        padding: 6rem 0;
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 50%, #f8fafc 100%);
        position: relative;
        overflow: hidden;
    }
    .features-section::before {
        content: "";
        position: absolute;
        top: 10%;
        left: -5%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(37,99,235,0.05) 0%, transparent 70%);
        border-radius: 50%;
    }
    .features-section::after {
        content: "";
        position: absolute;
        bottom: 10%;
        right: -5%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(16,185,129,0.05) 0%, transparent 70%);
        border-radius: 50%;
    }
    .feature-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        height: 100%;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid #e2e8f0;
        position: relative;
        overflow: hidden;
    }
    .feature-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #2563eb, #10b981);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }
    .feature-card:hover::before {
        transform: scaleX(1);
    }
    .feature-card:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow: 0 25px 50px rgba(0,0,0,0.12);
        border-color: #10b981;
    }
    .feature-icon {
        width: 80px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(37,99,235,0.15));
        color: #10b981;
        font-size: 2.25rem;
        margin: 0 auto 1.5rem;
        transition: all 0.4s ease;
        position: relative;
    }
    .feature-card:hover .feature-icon {
        transform: scale(1.1) rotate(5deg);
        background: linear-gradient(135deg, #10b981, #2563eb);
        color: #fff;
    }
    .feature-card h5 {
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
        font-size: 1.25rem;
    }
    .action-card {
        border-radius: 24px;
        padding: 3rem;
        height: 100%;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 3px solid;
        position: relative;
        overflow: hidden;
    }
    .action-card::after {
        content: "";
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        transform: scale(0);
        transition: transform 0.6s ease;
    }
    .action-card:hover::after {
        transform: scale(1);
    }
    .action-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    }
    .action-card-primary {
        border-color: #10b981;
        background: linear-gradient(135deg, rgba(16,185,129,0.08), rgba(16,185,129,0.03));
    }
    .action-card-primary:hover {
        border-color: #059669;
        background: linear-gradient(135deg, rgba(16,185,129,0.12), rgba(16,185,129,0.05));
    }
    .action-card-secondary {
        border-color: #f59e0b;
        background: linear-gradient(135deg, rgba(245,158,11,0.08), rgba(245,158,11,0.03));
    }
    .action-card-secondary:hover {
        border-color: #d97706;
        background: linear-gradient(135deg, rgba(245,158,11,0.12), rgba(245,158,11,0.05));
    }
    .btn-action-primary {
        background: linear-gradient(135deg, #10b981, #059669);
        border: none;
        color: #fff;
        padding: 1rem 2rem;
        font-weight: 700;
        font-size: 1.05rem;
        border-radius: 12px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 24px rgba(16,185,129,0.25);
        position: relative;
        overflow: hidden;
    }
    .btn-action-primary::before {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }
    .btn-action-primary:hover::before {
        width: 300px;
        height: 300px;
    }
    .btn-action-primary:hover {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-3px);
        box-shadow: 0 12px 32px rgba(16,185,129,0.35);
        color: #fff;
    }
    .btn-action-secondary {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        border: none;
        color: #fff;
        padding: 1rem 2rem;
        font-weight: 700;
        font-size: 1.05rem;
        border-radius: 12px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 24px rgba(245,158,11,0.25);
        position: relative;
        overflow: hidden;
    }
    .btn-action-secondary::before {
        content: "";
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }
    .btn-action-secondary:hover::before {
        width: 300px;
        height: 300px;
    }
    .btn-action-secondary:hover {
        background: linear-gradient(135deg, #d97706, #b45309);
        transform: translateY(-3px);
        box-shadow: 0 12px 32px rgba(245,158,11,0.35);
        color: #fff;
    }
</style>

<div class="features-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Why Choose RHU Nagcarlan</h2>
            <p class="section-subtitle">Experience modern healthcare management with our advanced features</p>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h5>Queue Management</h5>
                    <p class="text-muted">View and manage all patient queues. Update statuses and track patient flow in real-time.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <h5>Analytics & Reports</h5>
                    <p class="text-muted">Generate reports on queue metrics, wait times, and patient statistics for better planning.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="bi bi-shield-fill-check"></i>
                    </div>
                    <h5>Secure Records</h5>
                    <p class="text-muted">All patient and queue data is protected with industry-standard security measures.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h5>Staff Coordination</h5>
                    <p class="text-muted">Coordinate with other staff members and manage different departments efficiently.</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="text-center mb-4">
            <h2 class="section-title">Quick Actions</h2>
            <p class="section-subtitle">Manage your daily operations</p>
        </div>

        <div class="row g-4">
            <?php if(isset($_SESSION['user_role']) && !empty($_SESSION['user_role'])): ?>
            <div class="col-md-6">
                <div class="action-card action-card-primary text-center">
                    <i class="bi bi-speedometer2" style="font-size:3rem; color:#10b981; margin-bottom:1rem;"></i>
                    <h5 class="mb-3">Queue Dashboard</h5>
                    <p class="text-muted mb-3">Access the live queue management dashboard to monitor and manage patient flow</p>
                    <div class="alert alert-info mb-4" style="background:rgba(37,99,235,0.1); border:none; border-left:4px solid #2563eb;">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <strong>Real-time Updates</strong><br>
                        View current queues, call next patients, and track service times
                    </div>
                    <a href="/RHU%20SYSTEM/dashboard.php" class="btn btn-action-primary">
                        <i class="bi bi-speedometer2 me-2"></i>Open Dashboard
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <div class="col-md-6">
                <div class="action-card action-card-secondary text-center">
                    <i class="bi bi-person-badge" style="font-size:3rem; color:#f59e0b; margin-bottom:1rem;"></i>
                    <h5 class="mb-3">Staff Accounts</h5>
                    <p class="text-muted mb-3">Manage staff accounts and roles (Super Admin only)</p>
                    <div class="alert alert-warning mb-4" style="background:rgba(245,158,11,0.1); border:none; border-left:4px solid #f59e0b;">
                        <i class="bi bi-lock me-2"></i>
                        <strong>Super Admin Access</strong><br>
                        Create, edit, and manage staff and admin accounts
                    </div>
                    <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'superadmin'): ?>
                        <a href="/RHU%20SYSTEM/register.php" class="btn btn-action-secondary">
                            <i class="bi bi-person-plus me-2"></i>Manage Accounts
                        </a>
                    <?php else: ?>
                        <button class="btn btn-action-secondary" disabled>
                            <i class="bi bi-lock me-2"></i>Super Admin Only
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

