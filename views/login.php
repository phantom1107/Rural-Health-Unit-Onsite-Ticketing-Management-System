<?php
// Standalone login page - Handle server-side login
if ($_POST && isset($_POST['email']) && isset($_POST['password'])) {
    require_once __DIR__ . '/../app/autoload.php';
    App\Security::startSecureSession();
    
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    try {
        $auth = new App\Auth();
        $user = $auth->login($email, $password);
        
        if ($user) {
            if (in_array($user['role'], ['superadmin', 'admin', 'clerk', 'nurse', 'doctor'])) {
                header('Location: /RHU%20SYSTEM/dashboard.php');
            } else {
                header('Location: /RHU%20SYSTEM/patient-dashboard.php');
            }
            exit;
        } else {
            $loginError = 'Invalid email or password';
        }
    } catch (Exception $e) {
        $loginError = 'Login error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RHU Nagcarlan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            overflow: hidden;
        }
        
        /* Video Background */
        .video-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }
        
        .video-background video {
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            object-fit: cover;
        }
        
        .video-background::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(30,58,138,0.85) 0%, rgba(17,24,39,0.9) 100%);
            z-index: 1;
        }
        
        /* Main Container */
        .login-container {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        /* Back Button */
        .back-btn {
            position: fixed;
            top: 2rem;
            left: 2rem;
            z-index: 100;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            color: #ffffff;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        .back-btn:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-2px);
            color: #ffffff;
        }
        
        /* Login Box */
        .login-box {
            display: flex;
            max-width: 900px;
            width: 100%;
            max-height: 90vh;
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            border: 1px solid rgba(255,255,255,0.3);
        }
        
        /* Left Side - Branding */
        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            padding: 2.5rem 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }
        
        .login-left::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(59,130,246,0.2) 0%, transparent 70%);
            top: -80px;
            right: -80px;
            border-radius: 50%;
        }
        
        .login-left::after {
            content: "";
            position: absolute;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(16,185,129,0.15) 0%, transparent 70%);
            bottom: -60px;
            left: -60px;
            border-radius: 50%;
        }
        
        .logo-container {
            position: relative;
            z-index: 1;
            text-align: center;
        }
        
        .logo-img {
            width: 120px;
            height: 120px;
            object-fit: contain;
            margin-bottom: 1rem;
            filter: drop-shadow(0 8px 20px rgba(0,0,0,0.3));
        }
        
        .brand-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.35rem;
            text-shadow: 0 2px 10px rgba(0,0,0,0.2);
            letter-spacing: 0.5px;
        }
        
        .brand-subtitle {
            font-size: 0.875rem;
            opacity: 0.9;
            line-height: 1.4;
            max-width: 280px;
            text-align: center;
            margin-bottom: 0.5rem;
        }
        
        .features {
            margin-top: 2rem;
            width: 100%;
            max-width: 300px;
        }
        
        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        
        .feature-item:hover {
            transform: translateX(5px);
        }
        
        .feature-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: #60a5fa;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .feature-text {
            flex: 1;
            padding-top: 0.15rem;
        }
        
        .feature-text strong {
            display: block;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
            font-weight: 600;
        }
        
        .feature-text small {
            opacity: 0.85;
            font-size: 0.8rem;
            line-height: 1.4;
            display: block;
        }
        
        /* Right Side - Form */
        .login-right {
            flex: 1;
            padding: 2.5rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }
        
        .form-header {
            margin-bottom: 1.75rem;
            text-align: center;
        }
        
        .form-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
            position: relative;
            display: inline-block;
        }
        
        .form-title::after {
            content: "";
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #10b981);
            border-radius: 2px;
        }
        
        .form-subtitle {
            color: #64748b;
            font-size: 0.875rem;
            margin-top: 1rem;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }
        
        .form-label i {
            color: #3b82f6;
            font-size: 0.95rem;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 1.05rem;
            pointer-events: none;
            z-index: 1;
        }
        
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 3rem;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: #f8fafc;
            color: #1e293b;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(59,130,246,0.08);
        }
        
        .form-input:focus ~ .input-icon {
            color: #3b82f6;
        }
        
        .form-input::placeholder {
            color: #cbd5e1;
        }
        
        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            font-size: 1.05rem;
            padding: 0.5rem;
            z-index: 2;
            transition: color 0.3s;
        }
        
        .password-toggle:hover {
            color: #3b82f6;
        }
        
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 1.25rem 0;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .remember-me input {
            width: 16px;
            height: 16px;
            cursor: pointer;
            accent-color: #3b82f6;
        }
        
        .remember-me label {
            color: #64748b;
            cursor: pointer;
            font-size: 0.875rem;
        }
        
        .forgot-link {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
        }
        
        .forgot-link:hover {
            color: #2563eb;
        }
        
        .btn-login {
            width: 100%;
            padding: 0.75rem;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(59,130,246,0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-login::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-login:hover::before {
            left: 100%;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(59,130,246,0.4);
        }
        
        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        
        .register-link {
            text-align: center;
            margin-top: 1.25rem;
            color: #64748b;
            font-size: 0.875rem;
        }
        
        .register-link a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 700;
        }
        
        .register-link a:hover {
            color: #2563eb;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.2);
            color: #dc2626;
        }
        
        /* Responsive */
        @media (max-width: 991px) {
            .login-box {
                flex-direction: column;
            }
            
            .login-left {
                padding: 3rem 2rem;
            }
            
            .logo-img {
                width: 150px;
                height: 150px;
            }
            
            .brand-title {
                font-size: 2rem;
            }
            
            .features {
                display: none;
            }
            
            .login-right {
                padding: 3rem 2rem;
            }
            
            .back-btn {
                top: 1rem;
                left: 1rem;
                padding: 0.6rem 1.25rem;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 576px) {
            .login-container {
                padding: 1rem;
            }
            
            .login-right {
                padding: 2rem 1.5rem;
            }
            
            .form-title {
                font-size: 1.75rem;
            }
        }
    </style>
</head>
<body>
    <!-- Video Background -->
    <div class="video-background">
        <video autoplay muted loop playsinline>
            <source src="https://cdn.pixabay.com/video/2020/06/15/42142-432634225_large.mp4" type="video/mp4">
        </video>
    </div>

    <!-- Login Container -->
    <div class="login-container">
        <div class="login-box">
            <!-- Left Side - Branding -->
            <div class="login-left">
                <div class="logo-container">
                    <img src="/RHU%20SYSTEM/assets/images/nagcarlan_seal.png" alt="Nagcarlan Seal" class="logo-img">
                    <h1 class="brand-title">RHU Nagcarlan</h1>
                    <p class="brand-subtitle">Quality Healthcare for Every Family</p>
                </div>
                
                <div class="features">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="bi bi-shield-fill-check"></i>
                        </div>
                        <div class="feature-text">
                            <strong>Secure & Private</strong>
                            <small>Your queue information is protected with industry-standard encryption</small>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div class="feature-text">
                            <strong>Real-time Queue</strong>
                            <small>Live queue updates and position tracking. Never miss your turn</small>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="bi bi-phone-fill"></i>
                        </div>
                        <div class="feature-text">
                            <strong>Mobile Friendly</strong>
                            <small>Check your queue status anytime, anywhere on any device</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Login Form -->
            <div class="login-right">
                <div class="form-header">
                    <h2 class="form-title">Welcome Back!</h2>
                    <p class="form-subtitle">Please enter your credentials to continue</p>
                </div>

                <?php if (isset($loginError)): ?>
                    <div class="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span><?= htmlspecialchars($loginError) ?></span>
                    </div>
                <?php endif; ?>

                <form id="loginForm" method="POST">
                    <div class="form-group">
                        <label class="form-label" for="email">
                            <i class="bi bi-envelope-fill"></i>
                            <span>Email Address</span>
                        </label>
                        <div class="input-wrapper">
                            <i class="bi bi-envelope input-icon"></i>
                            <input 
                                type="email" 
                                class="form-input" 
                                id="email" 
                                name="email" 
                                placeholder="Enter your email"
                                required
                                autocomplete="email"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">
                            <i class="bi bi-lock-fill"></i>
                            <span>Password</span>
                        </label>
                        <div class="input-wrapper">
                            <i class="bi bi-lock input-icon"></i>
                            <input 
                                type="password" 
                                class="form-input" 
                                id="password" 
                                name="password" 
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword()">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        <span>Sign In</span>
                    </button>
                </form>

    <script>
        // Password toggle
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }

        // Form submission
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalHTML = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> <span>Signing In...</span>';
            submitBtn.disabled = true;
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            try {
                const response = await fetch('/RHU%20SYSTEM/public/api/auth.php?action=login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });
                
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                
                const result = await response.json();
                
                if (result.success) {
                    submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> <span>Success! Redirecting...</span>';
                    
                    setTimeout(() => {
                        if (['superadmin', 'admin', 'clerk', 'nurse', 'doctor'].includes(result.user.role)) {
                            window.location.href = '/RHU%20SYSTEM/dashboard.php';
                        } else {
                            window.location.href = '/RHU%20SYSTEM/patient-dashboard.php';
                        }
                    }, 1000);
                } else {
                    throw new Error(result.message || 'Login failed');
                }
            } catch (error) {
                console.error('API login failed:', error);
                submitBtn.innerHTML = '<i class="bi bi-arrow-right"></i> <span>Retrying...</span>';
                
                this.removeEventListener('submit', arguments.callee);
                setTimeout(() => {
                    this.submit();
                }, 500);
            }
        });
    </script>
</body>
</html>
