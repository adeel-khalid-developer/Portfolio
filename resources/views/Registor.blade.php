<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Water Effect Authentication</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1a2980, #26d0ce);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Water Effect Styles */
        .water-container {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }

        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: url('data:image/svg+xml;utf8,<svg viewBox="0 0 1200 120" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg"><path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" fill="%230084ff"/><path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35,6.36,117.35-5.2C939.06,29.08,1053.26,15.88,1200,52.47V0Z" opacity=".5" fill="%230084ff"/><path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" fill="%230084ff"/></svg>');
            background-size: 1200px 100px;
        }

        .wave.wave1 {
            animation: wave-animate 30s linear infinite;
            opacity: 0.7;
            animation-delay: 0s;
            bottom: 0;
        }

        .wave.wave2 {
            animation: wave-animate2 15s linear infinite;
            opacity: 0.5;
            animation-delay: -5s;
            bottom: 10px;
        }

        .wave.wave3 {
            animation: wave-animate 30s linear infinite;
            opacity: 0.3;
            animation-delay: -2s;
            bottom: 15px;
        }

        .wave.wave4 {
            animation: wave-animate2 5s linear infinite;
            opacity: 0.1;
            animation-delay: -5s;
            bottom: 20px;
        }

        @keyframes wave-animate {
            0% {
                background-position-x: 0;
            }
            100% {
                background-position-x: 1200px;
            }
        }

        @keyframes wave-animate2 {
            0% {
                background-position-x: 0;
            }
            100% {
                background-position-x: -1200px;
            }
        }

        /* Form Container */
        .form-container {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
            padding: 40px;
            position: relative;
            z-index: 1;
            transition: transform 0.3s ease, opacity 0.5s ease;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-container:hover {
            transform: translateY(-5px);
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo i {
            font-size: 48px;
            color: #1a2980;
            background: linear-gradient(135deg, #1a2980, #26d0ce);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        h2 {
            color: #1a2980;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
        }

        .form-control {
            padding: 12px 15px;
            border-radius: 10px;
            border: 2px solid #e1e8ed;
            margin-bottom: 20px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #26d0ce;
            box-shadow: 0 0 0 0.25rem rgba(38, 208, 206, 0.25);
        }

        .input-group-text {
            background-color: #f8f9fa;
            border: 2px solid #e1e8ed;
            border-right: none;
        }

        .form-check-input:checked {
            background-color: #26d0ce;
            border-color: #26d0ce;
        }

        .form-check-label {
            color: #555;
        }

        .forgot-password {
            color: #1a2980;
            text-decoration: none;
            transition: color 0.3s;
        }

        .forgot-password:hover {
            color: #26d0ce;
            text-decoration: underline;
        }

        .btn-login {
            background: linear-gradient(135deg, #1a2980, #26d0ce);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 14px rgba(38, 208, 206, 0.3);
        }

        .btn-register {
            background: linear-gradient(135deg, #11998e, #38ef7d);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
            margin-bottom: 20px;
            transition: all 0.3s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 14px rgba(56, 239, 125, 0.3);
        }

        .form-footer {
            text-align: center;
            margin-top: 20px;
            color: #555;
        }

        .form-footer a {
            color: #1a2980;
            text-decoration: none;
            font-weight: 600;
        }

        .form-footer a:hover {
            text-decoration: underline;
            color: #26d0ce;
        }

        /* Logout Page Styles */
        .logout-container, .register-container {
            display: none;
        }

        .user-info {
            text-align: center;
            margin-bottom: 30px;
        }

        .user-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1a2980, #26d0ce);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 40px;
        }

        .btn-logout {
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            width: 100%;
            margin-top: 10px;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 14px rgba(255, 75, 43, 0.3);
        }

        .password-strength {
            height: 5px;
            border-radius: 5px;
            margin-top: -15px;
            margin-bottom: 15px;
            background-color: #e9ecef;
            overflow: hidden;
        }

        .strength-meter {
            height: 100%;
            width: 0%;
            transition: width 0.3s ease, background-color 0.3s ease;
        }

        /* Progress Steps for Registration */
        .progress-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background-color: #e1e8ed;
            z-index: 1;
            transform: translateY(-50%);
        }

        .progress-bar {
            position: absolute;
            top: 50%;
            left: 0;
            height: 2px;
            background: linear-gradient(135deg, #11998e, #38ef7d);
            z-index: 2;
            transform: translateY(-50%);
            transition: width 0.5s ease;
        }

        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #fff;
            border: 2px solid #e1e8ed;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #999;
            position: relative;
            z-index: 3;
            transition: all 0.3s ease;
        }

        .step.active {
            border-color: #11998e;
            background-color: #11998e;
            color: white;
        }

        .step.completed {
            border-color: #11998e;
            background-color: #11998e;
            color: white;
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .form-container {
                padding: 30px 20px;
                margin: 20px;
            }
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
            display: none;
        }

        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
            display: none;
        }
    </style>
</head>
<body>
    <!-- Water Effect Background -->
    <div class="water-container">
        <div class="wave wave1"></div>
        <div class="wave wave2"></div>
        <div class="wave wave3"></div>
        <div class="wave wave4"></div>
    </div>

    <!-- Login Form -->
    <div class="form-container" id="login-container">
        <div class="logo">
            <i class="fas fa-water"></i>
        </div>
        <h2>Login to Your Account</h2>
        
        <div class="success-message" id="login-success">
            Registration successful! You can now login with your credentials.
        </div>
        
        <div class="error-message" id="login-error">
            Invalid email or password. Please try again.
        </div>
        
        <form id="login-form">
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="password" placeholder="Enter your password" required>
                    <span class="input-group-text" id="toggle-password" style="cursor: pointer;">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
            </div>
            <div class="mb-3 form-check d-flex justify-content-between align-items-center">
                <div>
                    <input type="checkbox" class="form-check-input" id="rememberMe">
                    <label class="form-check-label" for="rememberMe">Remember Me</label>
                </div>
                <a href="#" class="forgot-password" id="forgot-password-link">Forgot Password?</a>
            </div>
            <button type="submit" class="btn btn-login">Log In</button>
        </form>
        <div class="form-footer">
            Don't have an account? <a href="#" id="register-link">Register Now</a>
        </div>
    </div>

    <!-- Register Form -->
    <div class="form-container register-container" id="register-container">
        <div class="logo">
            <i class="fas fa-user-plus"></i>
        </div>
        <h2>Create New Account</h2>
        
        <div class="progress-steps">
            <div class="progress-bar" id="register-progress-bar" style="width: 33%;"></div>
            <div class="step active" id="step1">1</div>
            <div class="step" id="step2">2</div>
            <div class="step" id="step3">3</div>
        </div>
        
        <div class="success-message" id="register-success">
            Account created successfully! Please check your email to verify your account.
        </div>
        
        <form id="register-form">
            <!-- Step 1: Personal Info -->
            <div id="register-step1">
                <div class="mb-3">
                    <label for="reg-name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="reg-name" placeholder="Enter your full name" required>
                </div>
                <div class="mb-3">
                    <label for="reg-email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="reg-email" placeholder="Enter your email" required>
                </div>
                <div class="mb-3">
                    <label for="reg-phone" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="reg-phone" placeholder="Enter your phone number">
                </div>
                <button type="button" class="btn btn-register" id="next-step1">Next <i class="fas fa-arrow-right"></i></button>
            </div>
            
            <!-- Step 2: Account Details -->
            <div id="register-step2" style="display: none;">
                <div class="mb-3">
                    <label for="reg-password" class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="reg-password" placeholder="Create a strong password" required>
                        <span class="input-group-text" id="toggle-reg-password" style="cursor: pointer;">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                    <div class="password-strength">
                        <div class="strength-meter" id="password-strength-meter"></div>
                    </div>
                    <small class="text-muted">Password must be at least 8 characters with uppercase, lowercase, and numbers</small>
                </div>
                <div class="mb-3">
                    <label for="reg-confirm-password" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="reg-confirm-password" placeholder="Confirm your password" required>
                    <div id="password-match" class="mt-2" style="display: none;"></div>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="prev-step2"><i class="fas fa-arrow-left"></i> Back</button>
                    <button type="button" class="btn btn-register" id="next-step2">Next <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            
            <!-- Step 3: Terms & Finalize -->
            <div id="register-step3" style="display: none;">
                <div class="mb-3">
                    <label for="reg-country" class="form-label">Country</label>
                    <select class="form-control" id="reg-country" required>
                        <option value="">Select Country</option>
                        <option value="IN">India</option>
                        <option value="US">United States</option>
                        <option value="UK">United Kingdom</option>
                        <option value="CA">Canada</option>
                        <option value="AU">Australia</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="reg-date" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" id="reg-date" required>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="reg-terms" required>
                    <label class="form-check-label" for="reg-terms">
                        I agree to the <a href="#" class="text-primary">Terms & Conditions</a> and <a href="#" class="text-primary">Privacy Policy</a>
                    </label>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="reg-newsletter">
                    <label class="form-check-label" for="reg-newsletter">
                        Subscribe to our newsletter for updates
                    </label>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="prev-step3"><i class="fas fa-arrow-left"></i> Back</button>
                    <button type="submit" class="btn btn-register">Create Account</button>
                </div>
            </div>
        </form>
        <div class="form-footer mt-3">
            Already have an account? <a href="#" id="login-link">Login Here</a>
        </div>
    </div>

    <!-- Logout Page -->
    <div class="form-container logout-container" id="logout-container">
        <div class="logo">
            <i class="fas fa-sign-out-alt"></i>
        </div>
        <h2>Welcome, <span id="logged-in-name">User</span>!</h2>
        <div class="user-info">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <h4 id="logged-in-email">user@example.com</h4>
            <p class="text-muted">You are successfully logged in</p>
        </div>
        <div class="mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Account Information</h5>
                    <p><strong>Name:</strong> <span id="user-full-name">John Doe</span></p>
                    <p><strong>Email:</strong> <span id="user-email">john@example.com</span></p>
                    <p><strong>Member Since:</strong> <span id="member-since">Today</span></p>
                    <p><strong>Last Login:</strong> <span id="last-login">Just now</span></p>
                </div>
            </div>
        </div>
        <button class="btn btn-logout" id="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
        <div class="form-footer mt-4">
            <a href="#" id="back-to-login"><i class="fas fa-arrow-left"></i> Back to Login</a>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM Elements
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            const loginContainer = document.getElementById('login-container');
            const registerContainer = document.getElementById('register-container');
            const logoutContainer = document.getElementById('logout-container');
            
            const loginLink = document.getElementById('login-link');
            const registerLink = document.getElementById('register-link');
            const backToLogin = document.getElementById('back-to-login');
            const logoutBtn = document.getElementById('logout-btn');
            
            // Password visibility toggles
            const togglePassword = document.getElementById('toggle-password');
            const toggleRegPassword = document.getElementById('toggle-reg-password');
            
            // Registration steps
            const nextStep1Btn = document.getElementById('next-step1');
            const nextStep2Btn = document.getElementById('next-step2');
            const prevStep2Btn = document.getElementById('prev-step2');
            const prevStep3Btn = document.getElementById('prev-step3');
            
            const step1 = document.getElementById('register-step1');
            const step2 = document.getElementById('register-step2');
            const step3 = document.getElementById('register-step3');
            
            const step1Indicator = document.getElementById('step1');
            const step2Indicator = document.getElementById('step2');
            const step3Indicator = document.getElementById('step3');
            const progressBar = document.getElementById('register-progress-bar');
            
            // Password strength meter
            const passwordInput = document.getElementById('reg-password');
            const strengthMeter = document.getElementById('password-strength-meter');
            const confirmPassword = document.getElementById('reg-confirm-password');
            const passwordMatch = document.getElementById('password-match');
            
            // Demo users storage
            let registeredUsers = JSON.parse(localStorage.getItem('waterAuthUsers')) || [];
            
            // Set today's date as default for registration
            document.getElementById('reg-date').valueAsDate = new Date();
            
            // Password visibility toggle
            togglePassword.addEventListener('click', function() {
                const passwordField = document.getElementById('password');
                const icon = this.querySelector('i');
                
                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    passwordField.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
            
            toggleRegPassword.addEventListener('click', function() {
                const passwordField = document.getElementById('reg-password');
                const icon = this.querySelector('i');
                
                if (passwordField.type === 'password') {
                    passwordField.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    passwordField.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
            
            // Password strength checker
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                
                // Length check
                if (password.length >= 8) strength += 25;
                
                // Contains lowercase
                if (/[a-z]/.test(password)) strength += 25;
                
                // Contains uppercase
                if (/[A-Z]/.test(password)) strength += 25;
                
                // Contains numbers
                if (/[0-9]/.test(password)) strength += 25;
                
                strengthMeter.style.width = strength + '%';
                
                if (strength < 50) {
                    strengthMeter.style.backgroundColor = '#ff416c';
                } else if (strength < 75) {
                    strengthMeter.style.backgroundColor = '#ffa726';
                } else {
                    strengthMeter.style.backgroundColor = '#38ef7d';
                }
            });
            
            // Password match checker
            confirmPassword.addEventListener('input', function() {
                const password = passwordInput.value;
                const confirm = this.value;
                
                if (confirm === '') {
                    passwordMatch.style.display = 'none';
                    return;
                }
                
                passwordMatch.style.display = 'block';
                
                if (password === confirm) {
                    passwordMatch.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> Passwords match</span>';
                    passwordMatch.style.color = '#28a745';
                } else {
                    passwordMatch.innerHTML = '<span class="text-danger"><i class="fas fa-times-circle"></i> Passwords do not match</span>';
                    passwordMatch.style.color = '#dc3545';
                }
            });
            
            // Registration Step Navigation
            nextStep1Btn.addEventListener('click', function() {
                const name = document.getElementById('reg-name').value;
                const email = document.getElementById('reg-email').value;
                
                if (!name || !email) {
                    showError('Please fill in all required fields');
                    return;
                }
                
                // Check if email is already registered
                if (registeredUsers.find(user => user.email === email)) {
                    showError('This email is already registered. Please use a different email.');
                    return;
                }
                
                step1.style.display = 'none';
                step2.style.display = 'block';
                
                step1Indicator.classList.remove('active');
                step1Indicator.classList.add('completed');
                step2Indicator.classList.add('active');
                
                progressBar.style.width = '66%';
            });
            
            nextStep2Btn.addEventListener('click', function() {
                const password = passwordInput.value;
                const confirm = confirmPassword.value;
                
                if (!password || !confirm) {
                    showError('Please fill in all password fields');
                    return;
                }
                
                if (password !== confirm) {
                    showError('Passwords do not match');
                    return;
                }
                
                if (password.length < 8) {
                    showError('Password must be at least 8 characters long');
                    return;
                }
                
                step2.style.display = 'none';
                step3.style.display = 'block';
                
                step2Indicator.classList.remove('active');
                step2Indicator.classList.add('completed');
                step3Indicator.classList.add('active');
                
                progressBar.style.width = '100%';
            });
            
            prevStep2Btn.addEventListener('click', function() {
                step2.style.display = 'none';
                step1.style.display = 'block';
                
                step2Indicator.classList.remove('active');
                step1Indicator.classList.add('active');
                step1Indicator.classList.remove('completed');
                
                progressBar.style.width = '33%';
            });
            
            prevStep3Btn.addEventListener('click', function() {
                step3.style.display = 'none';
                step2.style.display = 'block';
                
                step3Indicator.classList.remove('active');
                step2Indicator.classList.add('active');
                step3Indicator.classList.remove('completed');
                
                progressBar.style.width = '66%';
            });
            
            // Login Form Submission
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;
                const rememberMe = document.getElementById('rememberMe').checked;
                
                // Simple validation
                if (!email || !password) {
                    showLoginError('Please enter both email and password');
                    return;
                }
                
                // Check if user exists
                const user = registeredUsers.find(user => user.email === email && user.password === password);
                
                if (user) {
                    // Store current user in session
                    sessionStorage.setItem('currentUser', JSON.stringify(user));
                    
                    // Update logout page with user info
                    document.getElementById('logged-in-name').textContent = user.name;
                    document.getElementById('logged-in-email').textContent = user.email;
                    document.getElementById('user-full-name').textContent = user.name;
                    document.getElementById('user-email').textContent = user.email;
                    document.getElementById('member-since').textContent = formatDate(user.registeredDate);
                    
                    // Set last login time
                    const now = new Date();
                    const timeString = now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                    document.getElementById('last-login').textContent = `Today at ${timeString}`;
                    
                    // Switch to logout page
                    loginContainer.style.display = 'none';
                    registerContainer.style.display = 'none';
                    logoutContainer.style.display = 'block';
                    
                    // Reset form
                    loginForm.reset();
                    
                    // If remember me is checked, store email in localStorage
                    if (rememberMe) {
                        localStorage.setItem('rememberedEmail', email);
                    } else {
                        localStorage.removeItem('rememberedEmail');
                    }
                } else {
                    // Check if it's the demo account
                    if (email === 'demo@example.com' && password === 'demo123') {
                        // Demo user
                        const demoUser = {
                            name: 'Demo User',
                            email: 'demo@example.com',
                            registeredDate: new Date().toISOString()
                        };
                        
                        sessionStorage.setItem('currentUser', JSON.stringify(demoUser));
                        
                        // Update logout page with demo user info
                        document.getElementById('logged-in-name').textContent = demoUser.name;
                        document.getElementById('logged-in-email').textContent = demoUser.email;
                        document.getElementById('user-full-name').textContent = demoUser.name;
                        document.getElementById('user-email').textContent = demoUser.email;
                        document.getElementById('member-since').textContent = 'Today';
                        
                        // Set last login time
                        const now = new Date();
                        const timeString = now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                        document.getElementById('last-login').textContent = `Today at ${timeString}`;
                        
                        // Switch to logout page
                        loginContainer.style.display = 'none';
                        registerContainer.style.display = 'none';
                        logoutContainer.style.display = 'block';
                        
                        // Reset form
                        loginForm.reset();
                        
                        if (rememberMe) {
                            localStorage.setItem('rememberedEmail', email);
                        }
                    } else {
                        showLoginError('Invalid email or password. Please try again.');
                    }
                }
            });
            
            // Registration Form Submission
            registerForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const name = document.getElementById('reg-name').value;
                const email = document.getElementById('reg-email').value;
                const password = document.getElementById('reg-password').value;
                const country = document.getElementById('reg-country').value;
                const dob = document.getElementById('reg-date').value;
                const terms = document.getElementById('reg-terms').checked;
                const newsletter = document.getElementById('reg-newsletter').checked;
                
                if (!terms) {
                    showError('You must agree to the Terms & Conditions');
                    return;
                }
                
                // Create user object
                const newUser = {
                    name: name,
                    email: email,
                    password: password,
                    country: country,
                    dob: dob,
                    newsletter: newsletter,
                    registeredDate: new Date().toISOString()
                };
                
                // Add to registered users
                registeredUsers.push(newUser);
                localStorage.setItem('waterAuthUsers', JSON.stringify(registeredUsers));
                
                // Show success message
                document.getElementById('register-success').style.display = 'block';
                
                // Reset registration form and steps
                setTimeout(() => {
                    // Reset form
                    registerForm.reset();
                    document.getElementById('reg-date').valueAsDate = new Date();
                    
                    // Reset steps
                    step3.style.display = 'none';
                    step1.style.display = 'block';
                    
                    step1Indicator.classList.add('active');
                    step1Indicator.classList.remove('completed');
                    step2Indicator.classList.remove('active');
                    step2Indicator.classList.remove('completed');
                    step3Indicator.classList.remove('active');
                    step3Indicator.classList.remove('completed');
                    
                    progressBar.style.width = '33%';
                    
                    // Switch to login page
                    registerContainer.style.display = 'none';
                    loginContainer.style.display = 'block';
                    
                    // Show registration success message on login page
                    document.getElementById('login-success').style.display = 'block';
                    
                    // Pre-fill email in login form
                    document.getElementById('email').value = email;
                }, 2000);
            });
            
            // Logout button
            logoutBtn.addEventListener('click', function() {
                // Switch back to login page
                logoutContainer.style.display = 'none';
                registerContainer.style.display = 'none';
                loginContainer.style.display = 'block';
                
                // Clear current user from session
                sessionStorage.removeItem('currentUser');
                
                // Show logout message
                alert('You have been successfully logged out!');
            });
            
            // Navigation between forms
            registerLink.addEventListener('click', function(e) {
                e.preventDefault();
                loginContainer.style.display = 'none';
                logoutContainer.style.display = 'none';
                registerContainer.style.display = 'block';
            });
            
            loginLink.addEventListener('click', function(e) {
                e.preventDefault();
                registerContainer.style.display = 'none';
                logoutContainer.style.display = 'none';
                loginContainer.style.display = 'block';
            });
            
            backToLogin.addEventListener('click', function(e) {
                e.preventDefault();
                logoutContainer.style.display = 'none';
                registerContainer.style.display = 'none';
                loginContainer.style.display = 'block';
            });
            
            // Forgot password link
            document.getElementById('forgot-password-link').addEventListener('click', function(e) {
                e.preventDefault();
                const email = prompt('Please enter your email address to reset your password:');
                if (email) {
                    alert(`Password reset link has been sent to ${email} (This is a demo - no actual email will be sent)`);
                }
            });
            
            // Check if there's a remembered email
            const rememberedEmail = localStorage.getItem('rememberedEmail');
            if (rememberedEmail) {
                document.getElementById('email').value = rememberedEmail;
                document.getElementById('rememberMe').checked = true;
            }
            
            // Check if user is already logged in
            const currentUser = JSON.parse(sessionStorage.getItem('currentUser'));
            if (currentUser) {
                // Update logout page with user info
                document.getElementById('logged-in-name').textContent = currentUser.name;
                document.getElementById('logged-in-email').textContent = currentUser.email;
                document.getElementById('user-full-name').textContent = currentUser.name;
                document.getElementById('user-email').textContent = currentUser.email;
                document.getElementById('member-since').textContent = formatDate(currentUser.registeredDate);
                
                // Show logout page
                loginContainer.style.display = 'none';
                registerContainer.style.display = 'none';
                logoutContainer.style.display = 'block';
            }
            
            // Helper functions
            function showError(message) {
                alert(message);
            }
            
            function showLoginError(message) {
                const errorDiv = document.getElementById('login-error');
                errorDiv.textContent = message;
                errorDiv.style.display = 'block';
                
                setTimeout(() => {
                    errorDiv.style.display = 'none';
                }, 5000);
            }
            
            function formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                });
            }
            
            // Demo credentials hint
            setTimeout(() => {
                if (!sessionStorage.getItem('currentUser') && !localStorage.getItem('waterAuthUsers')) {
                    alert('Demo Credentials:\nEmail: demo@example.com\nPassword: demo123\n\nOr register a new account.');
                }
            }, 1000);
        });
    </script>
</body>
</html>