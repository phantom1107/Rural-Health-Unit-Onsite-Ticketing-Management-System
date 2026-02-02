<style>
    /* Account Registration Page Styles */
    .account-container {
        max-width: 1000px;
        margin: 2rem auto;
        padding: 0 1rem;
    }
    
    .account-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    
    .account-header {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: #ffffff;
        padding: 2.5rem 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .account-header::before {
        content: "";
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .account-header::after {
        content: "";
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(16,185,129,0.2) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .header-icon {
        width: 70px;
        height: 70px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        position: relative;
        z-index: 1;
    }
    
    .header-icon i {
        font-size: 2rem;
        color: #ffffff;
    }
    
    .account-header h4 {
        font-size: 1.75rem;
        font-weight: 700;
        margin: 0;
        position: relative;
        z-index: 1;
    }
    
    .account-header p {
        margin: 0.5rem 0 0;
        opacity: 0.95;
        font-size: 0.95rem;
        position: relative;
        z-index: 1;
    }
    
    .account-body {
        padding: 2.5rem;
    }
    
    .section-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
        position: relative;
    }
    
    .section-title::after {
        content: "";
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 60px;
        height: 2px;
        background: linear-gradient(90deg, #3b82f6, #10b981);
    }
    
    .section-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, rgba(59,130,246,0.1), rgba(16,185,129,0.1));
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #3b82f6;
        font-size: 1.25rem;
    }
    
    .form-group {
        margin-bottom: 1.25rem;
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
        color: #64748b;
        font-size: 0.95rem;
    }
    
    .form-label .required {
        color: #ef4444;
        margin-left: 0.25rem;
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
        font-size: 1rem;
        pointer-events: none;
        z-index: 1;
    }
    
    .form-control, .form-select {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 2.75rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background: #ffffff;
        color: #1e293b;
    }
    
    .form-control:focus, .form-select:focus {
        outline: none;
        border-color: #3b82f6;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(59,130,246,0.08);
    }
    
    .form-control:focus ~ .input-icon {
        color: #3b82f6;
    }
    
    .form-control::placeholder {
        color: #cbd5e1;
    }
    
    .btn-submit {
        width: 100%;
        padding: 1rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.05rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 24px rgba(16,185,129,0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(16,185,129,0.4);
        background: linear-gradient(135deg, #059669, #047857);
    }
    
    .btn-submit:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }
    
    .alert {
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        border: none;
    }
    
    .alert-success {
        background: rgba(16,185,129,0.1);
        color: #059669;
        border-left: 4px solid #10b981;
    }
    
    .alert-danger {
        background: rgba(239,68,68,0.1);
        color: #dc2626;
        border-left: 4px solid #ef4444;
    }
    
    .alert-info {
        background: rgba(59,130,246,0.1);
        color: #1e40af;
        border-left: 4px solid #3b82f6;
    }
    
    .role-info {
        background: linear-gradient(135deg, rgba(16,185,129,0.1), rgba(59,130,246,0.1));
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-left: 4px solid #10b981;
    }
    
    .role-info h6 {
        color: #10b981;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .role-info p {
        color: #64748b;
        margin: 0;
        font-size: 0.95rem;
    }
    
    .password-strength {
        height: 4px;
        border-radius: 2px;
        margin-top: 0.5rem;
        background: #e2e8f0;
        overflow: hidden;
    }
    
    .password-strength-bar {
        height: 100%;
        border-radius: 2px;
        transition: all 0.3s ease;
        width: 0%;
    }
    
    .password-strength-weak {
        width: 33%;
        background: #ef4444;
    }
    
    .password-strength-medium {
        width: 66%;
        background: #f59e0b;
    }
    
    .password-strength-strong {
        width: 100%;
        background: #10b981;
    }
    
    @media (max-width: 768px) {
        .account-body {
            padding: 1.5rem;
        }
        
        .account-header {
            padding: 1.5rem;
        }
        
        .account-header h4 {
            font-size: 1.5rem;
        }
    }
</style>

<div class="account-container">
    <div class="account-card">
        <div class="account-header">
            <div class="header-icon">
                <i class="bi bi-person-badge-fill"></i>
            </div>
            <h4>Create Staff Account</h4>
            <p>Register a new admin or staff account for system access</p>
        </div>
        
        <div class="account-body">
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill"></i>
                <div>
                    <strong>Admin Only Access</strong> - This page is for creating new staff and admin accounts. Only Super Admins can create accounts.
                </div>
            </div>
            
            <form id="accountForm">
                <!-- Personal Information -->
                <div class="row">
                    <div class="col-12">
                        <h6 class="section-title">
                            <div class="section-icon">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <span>Personal Information</span>
                        </h6>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="first_name" class="form-label">
                                <i class="bi bi-person"></i>
                                <span>First Name<span class="required">*</span></span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-person input-icon"></i>
                                <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Enter first name" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="last_name" class="form-label">
                                <i class="bi bi-person"></i>
                                <span>Last Name<span class="required">*</span></span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-person input-icon"></i>
                                <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Enter last name" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Information -->
                <div class="row">
                    <div class="col-12">
                        <h6 class="section-title">
                            <div class="section-icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <span>Contact Information</span>
                        </h6>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope"></i>
                                <span>Email Address<span class="required">*</span></span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-envelope input-icon"></i>
                                <input type="email" class="form-control" id="email" name="email" placeholder="staff@example.com" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone" class="form-label">
                                <i class="bi bi-phone"></i>
                                <span>Phone Number</span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-phone input-icon"></i>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="+639171234567">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Account Information -->
                <div class="row">
                    <div class="col-12">
                        <h6 class="section-title">
                            <div class="section-icon">
                                <i class="bi bi-lock-fill"></i>
                            </div>
                            <span>Account Information</span>
                        </h6>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password" class="form-label">
                                <i class="bi bi-key"></i>
                                <span>Password<span class="required">*</span></span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-key input-icon"></i>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter strong password" required>
                            </div>
                            <div class="password-strength">
                                <div class="password-strength-bar" id="strengthBar"></div>
                            </div>
                            <small id="strengthText" style="color: #64748b; display: none;">Password strength: <span id="strengthValue">Weak</span></small>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="password_confirm" class="form-label">
                                <i class="bi bi-key"></i>
                                <span>Confirm Password<span class="required">*</span></span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-key input-icon"></i>
                                <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Confirm password" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <input type="hidden" name="role" value="admin" />
                
                <div class="alert alert-info" style="margin-top: 1.5rem;">
                    <i class="bi bi-info-circle-fill"></i>
                    <div>
                        <strong>Role Assignment</strong> - All accounts created here are automatically assigned as <strong>Admin</strong> under the Super Admin who created them.
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-person-plus-fill"></i>
                        <span>Create Account</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function(){
    const form = document.getElementById('accountForm');
    if (!form) return;
    
    // Password strength indicator
    const passwordInput = document.getElementById('password');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');
    const strengthValue = document.getElementById('strengthValue');
    
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;
        
        if (password.length >= 8) strength++;
        if (password.length >= 12) strength++;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^a-zA-Z0-9]/.test(password)) strength++;
        
        strengthText.style.display = password.length > 0 ? 'block' : 'none';
        
        strengthBar.className = 'password-strength-bar';
        if (password.length > 0) {
            if (strength <= 2) {
                strengthBar.classList.add('password-strength-weak');
                strengthValue.textContent = 'Weak';
            } else if (strength <= 3) {
                strengthBar.classList.add('password-strength-medium');
                strengthValue.textContent = 'Medium';
            } else {
                strengthBar.classList.add('password-strength-strong');
                strengthValue.textContent = 'Strong';
            }
        }
    });
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const password = document.getElementById('password').value;
        const passwordConfirm = document.getElementById('password_confirm').value;
        
        if (password !== passwordConfirm) {
            const errorDiv = document.createElement('div');
            errorDiv.className = 'alert alert-danger';
            errorDiv.innerHTML = `
                <i class="bi bi-exclamation-triangle-fill" style="font-size:1.25rem;"></i>
                <div>
                    <strong>Password Mismatch</strong>
                    <p style="margin:0.25rem 0 0;">Passwords do not match. Please try again.</p>
                </div>
            `;
            form.insertBefore(errorDiv, form.firstChild);
            setTimeout(() => errorDiv.remove(), 5000);
            return;
        }
        
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i><span>Creating Account...</span>';
        submitBtn.disabled = true;
        
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        data.name = (data.first_name || '') + ' ' + (data.last_name || '');
        
        try {
            const response = await fetch('/RHU%20SYSTEM/public/api/auth.php?action=register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            
            if (result.success) {
                const successDiv = document.createElement('div');
                successDiv.className = 'alert alert-success';
                successDiv.innerHTML = `
                    <i class="bi bi-check-circle-fill" style="font-size:1.25rem;"></i>
                    <div>
                        <strong>Account Created Successfully!</strong>
                        <p style="margin:0.25rem 0 0;">The account for ${data.name} (${data.role}) has been created.</p>
                    </div>
                `;
                form.insertBefore(successDiv, form.firstChild);
                form.reset();
                strengthBar.style.width = '0%';
                strengthText.style.display = 'none';
                
                setTimeout(() => {
                    window.location.href = '/RHU%20SYSTEM/home.php';
                }, 2000);
            } else {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                const errorDiv = document.createElement('div');
                errorDiv.className = 'alert alert-danger';
                errorDiv.innerHTML = `
                    <i class="bi bi-exclamation-triangle-fill" style="font-size:1.25rem;"></i>
                    <div>
                        <strong>Error Creating Account</strong>
                        <p style="margin:0.25rem 0 0;">${result.message || 'Please try again'}</p>
                    </div>
                `;
                form.insertBefore(errorDiv, form.firstChild);
                setTimeout(() => errorDiv.remove(), 5000);
            }
        } catch (error) {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            const errorDiv = document.createElement('div');
            errorDiv.className = 'alert alert-danger';
            errorDiv.innerHTML = `
                <i class="bi bi-exclamation-triangle-fill" style="font-size:1.25rem;"></i>
                <div>
                    <strong>Connection Error</strong>
                    <p style="margin:0.25rem 0 0;">${error.message}</p>
                </div>
            `;
            form.insertBefore(errorDiv, form.firstChild);
            setTimeout(() => errorDiv.remove(), 5000);
        }
    });
})();
</script>
