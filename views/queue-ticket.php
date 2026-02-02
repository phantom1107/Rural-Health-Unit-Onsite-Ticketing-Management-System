<style>
    /* Modern Register Page Styles */
    .register-container {
        max-width: 900px;
        margin: 2rem auto;
        padding: 0 1rem;
    }
    
    .register-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    
    .register-header {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        color: #ffffff;
        padding: 2.5rem 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    
    .register-header::before {
        content: "";
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .register-header::after {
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
    
    .register-header h4 {
        font-size: 1.75rem;
        font-weight: 700;
        margin: 0;
        position: relative;
        z-index: 1;
    }
    
    .register-header p {
        margin: 0.5rem 0 0;
        opacity: 0.95;
        font-size: 0.95rem;
        position: relative;
        z-index: 1;
    }
    
    .register-body {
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
    
    textarea.form-control {
        resize: vertical;
        min-height: 80px;
        padding-left: 1rem;
    }
    
    /* Custom Date Input */
    input[type="date"] {
        position: relative;
        padding-left: 2.75rem;
    }
    
    input[type="date"]::-webkit-calendar-picker-indicator {
        position: absolute;
        right: 1rem;
        cursor: pointer;
        opacity: 0.6;
        transition: opacity 0.3s;
    }
    
    input[type="date"]::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
    }
    
    .btn-register {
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
    
    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(16,185,129,0.4);
        background: linear-gradient(135deg, #059669, #047857);
    }
    
    .btn-register:disabled {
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
    
    .ticket-display {
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        border-radius: 16px;
        padding: 2rem;
        margin: 2rem 0;
        border: 2px solid #e2e8f0;
    }
    
    .ticket-number {
        font-size: 3.5rem;
        font-weight: 800;
        color: #3b82f6;
        text-align: center;
        margin: 1rem 0;
        text-shadow: 0 2px 10px rgba(59,130,246,0.2);
    }
    
    .ticket-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-top: 1.5rem;
    }
    
    .ticket-info-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 1.25rem;
        text-align: center;
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .ticket-info-card:hover {
        border-color: #3b82f6;
        transform: translateY(-2px);
    }
    
    .ticket-info-card i {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }
    
    .ticket-info-card h6 {
        font-size: 0.875rem;
        color: #64748b;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }
    
    .ticket-info-card .value {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
    }
    
    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        flex-wrap: wrap;
    }
    
    .btn-action {
        flex: 1;
        min-width: 200px;
        padding: 0.875rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        text-decoration: none;
        border: none;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(59,130,246,0.3);
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(59,130,246,0.4);
        color: #ffffff;
    }
    
    .btn-secondary {
        background: #ffffff;
        color: #64748b;
        border: 2px solid #e2e8f0;
    }
    
    .btn-secondary:hover {
        border-color: #3b82f6;
        color: #3b82f6;
        transform: translateY(-2px);
    }
    
    @media (max-width: 768px) {
        .register-body {
            padding: 1.5rem;
        }
        
        .register-header {
            padding: 1.5rem;
        }
        
        .register-header h4 {
            font-size: 1.5rem;
        }
        
        .action-buttons {
            flex-direction: column;
        }
        
        .btn-action {
            width: 100%;
        }
        
        .ticket-number {
            font-size: 2.5rem;
        }
    }
</style>

<div class="register-container">
    <div class="register-card">
        <div class="register-header">
            <div class="header-icon">
                <i class="bi bi-clipboard2-heart-fill"></i>
            </div>
            <h4>Queue Ticket Registration</h4>
            <p>Complete the form below to register and get your queue ticket</p>
        </div>
        
        <div class="register-body">
            <form id="registrationForm">
                <div class="row">
                    <!-- Personal Information -->
                    <div class="col-md-6">
                        <h6 class="section-title">
                            <div class="section-icon">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <span>Personal Information</span>
                        </h6>
                        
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
                        
                        <div class="form-group">
                            <label for="middle_name" class="form-label">
                                <i class="bi bi-person"></i>
                                <span>Middle Name</span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-person input-icon"></i>
                                <input type="text" class="form-control" id="middle_name" name="middle_name" placeholder="Enter middle name (optional)">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="birthdate" class="form-label">
                                <i class="bi bi-calendar-event"></i>
                                <span>Birth Date<span class="required">*</span></span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-calendar-event input-icon"></i>
                                <input type="date" class="form-control" id="birthdate" name="birthdate" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="gender" class="form-label">
                                <i class="bi bi-gender-ambiguous"></i>
                                <span>Gender<span class="required">*</span></span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-gender-ambiguous input-icon"></i>
                                <select class="form-select" id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact Information -->
                    <div class="col-md-6">
                        <h6 class="section-title">
                            <div class="section-icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <span>Contact Information</span>
                        </h6>
                        
                        <div class="form-group">
                            <label for="phone" class="form-label">
                                <i class="bi bi-phone"></i>
                                <span>Phone Number<span class="required">*</span></span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-phone input-icon"></i>
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="+639171234567" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope"></i>
                                <span>Email Address</span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-envelope input-icon"></i>
                                <input type="email" class="form-control" id="email" name="email" placeholder="your.email@example.com">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="address" class="form-label">
                                <i class="bi bi-geo-alt"></i>
                                <span>Address</span>
                            </label>
                            <textarea class="form-control" id="address" name="address" placeholder="Enter your complete address"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="barangay" class="form-label">
                                <i class="bi bi-map"></i>
                                <span>Barangay</span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-map input-icon"></i>
                                <select class="form-select" id="barangay" name="barangay">
                                    <option value="">Select Barangay</option>
                                    <option value="Poblacion">Poblacion</option>
                                    <option value="San Francisco">San Francisco</option>
                                    <option value="San Isidro">San Isidro</option>
                                    <option value="San Roque">San Roque</option>
                                    <option value="San Antonio">San Antonio</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Service Information -->
                <div class="row mt-3">
                    <div class="col-12">
                        <h6 class="section-title">
                            <div class="section-icon">
                                <i class="bi bi-clipboard2-pulse-fill"></i>
                            </div>
                            <span>Service Information</span>
                        </h6>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="service_type" class="form-label">
                                <i class="bi bi-heart-pulse"></i>
                                <span>Service Type</span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-heart-pulse input-icon"></i>
                                <select class="form-select" id="service_type" name="service_type">
                                    <option value="general">General Consultation</option>
                                    <option value="prenatal">Prenatal Care</option>
                                    <option value="vaccination">Vaccination</option>
                                    <option value="dental">Dental</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="priority" class="form-label">
                                <i class="bi bi-star"></i>
                                <span>Priority Level</span>
                            </label>
                            <div class="input-wrapper">
                                <i class="bi bi-star input-icon"></i>
                                <select class="form-select" id="priority" name="priority">
                                    <option value="1">Normal</option>
                                    <option value="2">Senior Citizen</option>
                                    <option value="3">PWD</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn-register">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Register & Get Queue Ticket</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function(){
    const modalRoot = document.getElementById('registerModal');
    const scope = modalRoot || document;

    const form = scope.querySelector('#registrationForm');
    if (!form) return;

    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn ? submitBtn.innerHTML : '';
        if (submitBtn) {
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i><span>Processing Registration...</span>';
            submitBtn.disabled = true;
        }

        const formData = new FormData(this);
        const data = Object.fromEntries(formData);

        data.name = (data.first_name || '') + ' ' + (data.last_name || '');
        data.password = 'temp123';

        try {
            const response = await fetch('/RHU%20SYSTEM/public/api/queue.php?action=register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (result.success) {
                const patientName = (result.patient && (result.patient.first_name || result.patient.last_name)) ? `${result.patient.first_name || ''} ${result.patient.last_name || ''}`.trim() : (data.name || '');
                const patientNumber = result.patient && result.patient.patient_number ? result.patient.patient_number : (result.ticket.patient_id || '');

                const ticketInfo = `
                    <style>
                        .success-animation {
                            animation: slideInUp 0.6s ease;
                        }
                        @keyframes slideInUp {
                            from { opacity: 0; transform: translateY(30px); }
                            to { opacity: 1; transform: translateY(0); }
                        }
                        .ticket-success-banner {
                            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                            color: #ffffff;
                            padding: 2rem;
                            border-radius: 20px 20px 0 0;
                            text-align: center;
                            position: relative;
                            overflow: hidden;
                        }
                        .ticket-success-banner::before {
                            content: "";
                            position: absolute;
                            top: -50%;
                            right: -10%;
                            width: 300px;
                            height: 300px;
                            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
                            border-radius: 50%;
                        }
                        .success-icon {
                            width: 80px;
                            height: 80px;
                            background: rgba(255,255,255,0.2);
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto 1rem;
                            animation: scaleIn 0.5s ease;
                        }
                        @keyframes scaleIn {
                            from { transform: scale(0); }
                            to { transform: scale(1); }
                        }
                        .success-icon i {
                            font-size: 2.5rem;
                            color: #ffffff;
                        }
                        .ticket-main {
                            background: #ffffff;
                            padding: 2.5rem;
                            border-radius: 0 0 20px 20px;
                        }
                        .ticket-number-display {
                            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
                            border: 3px dashed #3b82f6;
                            border-radius: 16px;
                            padding: 2rem;
                            margin: 2rem 0;
                            position: relative;
                        }
                        .ticket-number-display::before,
                        .ticket-number-display::after {
                            content: "";
                            position: absolute;
                            width: 30px;
                            height: 30px;
                            background: #f8fafc;
                            border-radius: 50%;
                            top: 50%;
                            transform: translateY(-50%);
                        }
                        .ticket-number-display::before { left: -15px; }
                        .ticket-number-display::after { right: -15px; }
                        .ticket-label {
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            gap: 0.5rem;
                            color: #64748b;
                            font-size: 0.95rem;
                            font-weight: 600;
                            margin-bottom: 0.75rem;
                        }
                        .ticket-number-large {
                            font-size: 3rem;
                            font-weight: 800;
                            color: #3b82f6;
                            text-align: center;
                            letter-spacing: 2px;
                            text-shadow: 0 2px 10px rgba(59,130,246,0.2);
                        }
                        .info-cards {
                            display: grid;
                            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                            gap: 1rem;
                            margin: 2rem 0;
                        }
                        .info-card {
                            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
                            border: 2px solid #e2e8f0;
                            border-radius: 16px;
                            padding: 1.5rem;
                            text-align: center;
                            transition: all 0.3s ease;
                            position: relative;
                            overflow: hidden;
                        }
                        .info-card::before {
                            content: "";
                            position: absolute;
                            top: 0;
                            left: 0;
                            right: 0;
                            height: 4px;
                            background: var(--card-color);
                        }
                        .info-card:hover {
                            transform: translateY(-5px);
                            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                            border-color: var(--card-color);
                        }
                        .info-card-icon {
                            width: 60px;
                            height: 60px;
                            background: var(--card-bg);
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin: 0 auto 1rem;
                            font-size: 1.75rem;
                            color: var(--card-color);
                        }
                        .info-card-label {
                            font-size: 0.875rem;
                            color: #64748b;
                            font-weight: 600;
                            margin-bottom: 0.5rem;
                        }
                        .info-card-value {
                            font-size: 1.25rem;
                            font-weight: 700;
                            color: #1e293b;
                        }
                        .info-card-sub {
                            font-size: 0.8rem;
                            color: #94a3b8;
                            margin-top: 0.25rem;
                        }
                        .action-buttons-grid {
                            display: grid;
                            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                            gap: 1rem;
                            margin-top: 2rem;
                        }
                        .btn-action-modern {
                            padding: 1rem 1.5rem;
                            border-radius: 12px;
                            font-weight: 600;
                            font-size: 0.95rem;
                            cursor: pointer;
                            transition: all 0.3s ease;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            gap: 0.5rem;
                            text-decoration: none;
                            border: none;
                        }
                        .btn-print {
                            background: #ffffff;
                            color: #64748b;
                            border: 2px solid #e2e8f0;
                        }
                        .btn-print:hover {
                            border-color: #64748b;
                            color: #1e293b;
                            transform: translateY(-2px);
                        }
                        .btn-queue {
                            background: linear-gradient(135deg, #3b82f6, #2563eb);
                            color: #ffffff;
                            box-shadow: 0 6px 20px rgba(59,130,246,0.3);
                        }
                        .btn-queue:hover {
                            transform: translateY(-2px);
                            box-shadow: 0 8px 25px rgba(59,130,246,0.4);
                            color: #ffffff;
                        }
                        .btn-home {
                            background: #ffffff;
                            color: #64748b;
                            border: 2px solid #e2e8f0;
                        }
                        .btn-home:hover {
                            border-color: #3b82f6;
                            color: #3b82f6;
                            transform: translateY(-2px);
                        }
                        .info-footer {
                            margin-top: 2rem;
                            padding: 1.25rem;
                            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
                            border-radius: 12px;
                            border-left: 4px solid #f59e0b;
                        }
                        .info-footer-content {
                            display: flex;
                            align-items: center;
                            gap: 1rem;
                            color: #92400e;
                        }
                        .info-footer-icon {
                            font-size: 1.5rem;
                            color: #f59e0b;
                        }
                    </style>
                    
                    <div class="success-animation">
                        <div class="ticket-success-banner">
                            <div class="success-icon">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <h3 style="margin:0 0 0.5rem; font-size:1.75rem; font-weight:700;">Registration Successful!</h3>
                            <p style="margin:0; opacity:0.95; font-size:1rem;">Your queue ticket has been generated</p>
                        </div>
                        
                        <div class="ticket-main">
                            <div class="ticket-number-display">
                                <div class="ticket-label">
                                    <i class="bi bi-ticket-perforated-fill"></i>
                                    <span>YOUR QUEUE TICKET</span>
                                </div>
                                <div class="ticket-number-large">${result.ticket.ticket_no}</div>
                            </div>
                            
                            <div class="info-cards">
                                <div class="info-card" style="--card-color:#f59e0b; --card-bg:rgba(245,158,11,0.1);">
                                    <div class="info-card-icon">
                                        <i class="bi bi-hourglass-split"></i>
                                    </div>
                                    <div class="info-card-label">Estimated Wait</div>
                                    <div class="info-card-value" style="color:#f59e0b;">${result.ticket.estimated_wait} min</div>
                                </div>
                                
                                <div class="info-card" style="--card-color:#3b82f6; --card-bg:rgba(59,130,246,0.1);">
                                    <div class="info-card-icon">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <div class="info-card-label">Patient Name</div>
                                    <div class="info-card-value" style="font-size:1rem;">${patientName}</div>
                                    <div class="info-card-sub">${patientNumber}</div>
                                </div>
                                
                                <div class="info-card" style="--card-color:#10b981; --card-bg:rgba(16,185,129,0.1);">
                                    <div class="info-card-icon">
                                        <i class="bi bi-heart-pulse-fill"></i>
                                    </div>
                                    <div class="info-card-label">Service Type</div>
                                    <div class="info-card-value" style="font-size:1rem; text-transform:capitalize;">${data.service_type || 'General'}</div>
                                </div>
                            </div>
                            
                            <div class="action-buttons-grid">
                                <button class="btn-action-modern btn-print" onclick="printTicket('${result.ticket.ticket_no}', '${result.ticket.estimated_wait}', '${result.ticket.patient_id}', '${data.service_type || 'General'}')">
                                    <i class="bi bi-printer-fill"></i>
                                    <span>Print Ticket</span>
                                </button>
                                <a href="/RHU%20SYSTEM/queue-status.php" class="btn-action-modern btn-queue">
                                    <i class="bi bi-list-check"></i>
                                    <span>Check Queue Status</span>
                                </a>
                                <a href="/RHU%20SYSTEM/" class="btn-action-modern btn-home">
                                    <i class="bi bi-house-door-fill"></i>
                                    <span>Back to Home</span>
                                </a>
                            </div>
                            
                            <div class="info-footer">
                                <div class="info-footer-content">
                                    <i class="bi bi-info-circle-fill info-footer-icon"></i>
                                    <div style="flex:1; text-align:left;">
                                        <strong style="display:block; margin-bottom:0.25rem;">Important Reminder</strong>
                                        <small>Please keep this ticket number safe. For inquiries, call <strong>(049) 123-4567</strong></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                // Replace entire card content
                let registerCard = form.closest('.register-card');
                if (!registerCard && scope) registerCard = scope.querySelector('.register-card');
                if (registerCard) {
                    registerCard.innerHTML = ticketInfo;
                } else {
                    const wrapper = document.createElement('div');
                    wrapper.innerHTML = ticketInfo;
                    (scope === document ? document.body : scope).appendChild(wrapper);
                }

            } else {
                if (submitBtn) { 
                    submitBtn.innerHTML = originalText; 
                    submitBtn.disabled = false; 
                }
                
                const errorDiv = document.createElement('div');
                errorDiv.className = 'alert alert-danger';
                errorDiv.innerHTML = `
                    <i class="bi bi-exclamation-triangle-fill" style="font-size:1.25rem;"></i>
                    <div>
                        <strong>Registration Failed</strong>
                        <p style="margin:0.25rem 0 0;">${result.message || 'Please try again'}</p>
                    </div>
                `;
                form.insertBefore(errorDiv, form.firstChild);
                
                setTimeout(() => errorDiv.remove(), 5000);
            }
        } catch (error) {
            if (submitBtn) { 
                submitBtn.innerHTML = originalText; 
                submitBtn.disabled = false; 
            }
            
            const errorDiv = document.createElement('div');
            errorDiv.className = 'alert alert-danger';
            errorDiv.innerHTML = `
                <i class="bi bi-exclamation-triangle-fill" style="font-size:1.25rem;"></i>
                <div>
                    <strong>Error Occurred</strong>
                    <p style="margin:0.25rem 0 0;">${error.message}</p>
                </div>
            `;
            form.insertBefore(errorDiv, form.firstChild);
            
            setTimeout(() => errorDiv.remove(), 5000);
        }
    });

    window.printTicket = function(ticketNo, estimatedWait, patientId, serviceType) {
        const w = window.open('', '_blank', 'width=320,height=420');
        const html = `<!doctype html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Ticket ${ticketNo}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 8px; }
                .ticket { width: 300px; border: 1px solid #000; padding: 8px; text-align: center; }
                .clinic { font-weight: bold; font-size: 14px; }
                .ticket-no { font-size: 28px; font-weight: bold; margin: 8px 0; }
                .small { font-size: 12px; }
                @media print { body { margin:0; } .ticket { border: none; } }
            </style>
        </head>
        <body>
            <div class="ticket">
                <div class="clinic">RHU Nagcarlan</div>
                <div class="small">Queue Ticket</div>
                <div class="ticket-no">${ticketNo}</div>
                <div class="small">Service: ${serviceType}</div>
                <div class="small">Est. Wait: ${estimatedWait} min</div>
                <div class="small">Patient: ${patientId}</div>
                <div style="margin-top:10px;font-size:10px;">Please keep this ticket. Bring ID during verification.</div>
            </div>
        </body>
        </html>`;
        w.document.open();
        w.document.write(html);
        w.document.close();
        w.focus();
        setTimeout(() => { w.print(); }, 500);
    };
})();
</script>
