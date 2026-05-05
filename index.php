<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Login Page ระบบจัดการสต็อกสินค้า</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="Stock Management System | Login" />
    <meta name="author" content="Stock Management Team" />
    <meta name="description" content="Professional Stock Management System Login Portal" />
    
    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" />
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- External Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --accent-color: #f093fb;
            --text-dark: #2d3748;
            --text-light: #718096;
            --white: #ffffff;
            --shadow-light: rgba(102, 126, 234, 0.1);
            --shadow-medium: rgba(102, 126, 234, 0.2);
            --border-radius: 20px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Kanit', 'Source Sans 3', sans-serif;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background Elements */
        .bg-decoration {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .floating-shape {
            position: absolute;
            opacity: 0.1;
            animation: float 6s ease-in-out infinite;
        }

        .floating-shape:nth-child(1) {
            top: 20%;
            left: 10%;
            width: 80px;
            height: 80px;
            background: var(--white);
            border-radius: 50%;
            animation-delay: 0s;
        }

        .floating-shape:nth-child(2) {
            top: 60%;
            right: 10%;
            width: 120px;
            height: 120px;
            background: var(--accent-color);
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            animation-delay: 2s;
        }

        .floating-shape:nth-child(3) {
            bottom: 20%;
            left: 20%;
            width: 60px;
            height: 60px;
            background: var(--white);
            transform: rotate(45deg);
            animation-delay: 4s;
        }

        .floating-shape:nth-child(4) {
            top: 30%;
            right: 30%;
            width: 40px;
            height: 40px;
            background: var(--accent-color);
            border-radius: 50%;
            animation-delay: 1s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        /* Main Container */
        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 450px;
            margin: 0 20px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius);
            box-shadow: 0 25px 50px var(--shadow-medium);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .login-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="90" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .logo-icon {
            width: 80px;
            height: 80px;
            background: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }

        .logo-icon i {
            font-size: 36px;
            color: var(--primary-color);
        }

        .login-title {
            color: var(--white);
            font-size: 28px;
            font-weight: 600;
            margin: 0;
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .login-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            font-weight: 300;
            margin-top: 8px;
            position: relative;
            z-index: 1;
        }

        .login-body {
            padding: 40px 30px;
        }

        .welcome-text {
            text-align: center;
            color: var(--text-dark);
            font-size: 18px;
            font-weight: 500;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 16px 20px 16px 55px;
            border: 2px solid #e2e8f0;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 400;
            transition: all 0.3s ease;
            background: var(--white);
            color: var(--text-dark);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--shadow-light);
            transform: translateY(-2px);
        }

        .form-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 18px;
            transition: color 0.3s ease;
        }

        .form-control:focus + .form-icon {
            color: var(--primary-color);
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-check-input {
            width: 18px;
            height: 18px;
            border: 2px solid #cbd5e0;
            border-radius: 4px;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .form-check-label {
            color: var(--text-light);
            font-size: 14px;
            cursor: pointer;
            user-select: none;
        }

        /* Forgot Password Link */
        .forgot-password {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .forgot-password:hover {
            color: var(--secondary-color);
            text-decoration: none;
        }

        .forgot-password::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -2px;
            left: 0;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            transition: width 0.3s ease;
        }

        .forgot-password:hover::after {
            width: 100%;
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 15px;
            color: var(--white);
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px var(--shadow-medium);
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px var(--shadow-medium);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .loading-spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: var(--white);
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .security-note {
            text-align: center;
            color: var(--text-light);
            font-size: 12px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .security-note i {
            margin-right: 5px;
            color: var(--primary-color);
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            .login-container {
                margin: 0 15px;
            }
            
            .login-header {
                padding: 30px 20px;
            }
            
            .login-body {
                padding: 30px 20px;
            }
            
            .login-title {
                font-size: 24px;
            }
            
            .form-control {
                padding: 14px 18px 14px 50px;
                font-size: 15px;
            }

            .remember-forgot {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }

        /* Animation Classes */
        .fade-in {
            animation: fadeIn 0.8s ease-out;
        }

        .slide-up {
            animation: slideUp 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Success/Error States */
        .form-control.success {
            border-color: #48bb78;
            box-shadow: 0 0 0 3px rgba(72, 187, 120, 0.1);
        }

        .form-control.error {
            border-color: #f56565;
            box-shadow: 0 0 0 3px rgba(245, 101, 101, 0.1);
        }
    </style>
</head>

<body>
    <!-- Animated Background -->
    <div class="bg-decoration">
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
        <div class="floating-shape"></div>
    </div>

    <!-- Main Login Container -->
    <div class="login-container animate__animated animate__fadeInUp">
        <div class="login-card">
            <!-- Header Section -->
            <div class="login-header">
                <div class="logo-icon animate__animated animate__bounceIn animate__delay-1s">
                    <i class="bi bi-boxes"></i>
                </div>
                <h1 class="login-title">ระบบจัดการสต็อกสินค้า</h1>
                <p class="login-subtitle">Stock Management System</p>
            </div>

            <!-- Form Section -->
            <div class="login-body">
                <p class="welcome-text">เข้าสู่ระบบเพื่อจัดการสินค้า</p>
                
                <form id="loginForm" method="post">
                    <div class="form-group slide-up" style="animation-delay: 0.2s;">
                        <input type="text" class="form-control" id="username" name="username" placeholder="ชื่อผู้ใช้" required>
                        <i class="bi bi-person form-icon"></i>
                    </div>

                    <div class="form-group slide-up" style="animation-delay: 0.3s;">
                        <input type="password" class="form-control" id="password" name="password" placeholder="รหัสผ่าน" required>
                        <i class="bi bi-lock-fill form-icon"></i>
                    </div>

                    <div class="remember-forgot slide-up" style="animation-delay: 0.4s;">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label" for="remember">จดจำการเข้าสู่ระบบ</label>
                        </div>
                        <a href="#" class="forgot-password" id="forgotPasswordLink">ลืมรหัสผ่าน?</a>
                    </div>

                    <button type="submit" class="btn-login slide-up" style="animation-delay: 0.5s;" id="loginBtn">
                        <div class="loading-spinner" id="loadingSpinner"></div>
                        <span id="btnText">เข้าสู่ระบบ</span>
                    </button>
                </form>

                <div class="security-note slide-up" style="animation-delay: 0.6s;">
                    <i class="bi bi-shield-check"></i>
                    ระบบปลอดภัยด้วยการเข้ารหัส SSL
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

    <script>
        // Prevent back button after login
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function () {
            window.history.pushState(null, "", window.location.href);
        };

        // Add floating animation on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Add staggered animations to form elements
            const elements = document.querySelectorAll('.slide-up');
            elements.forEach((el, index) => {
                el.style.animationDelay = `${0.2 + (index * 0.1)}s`;
            });

            // Focus effects for form inputs
            const formInputs = document.querySelectorAll('.form-control');
            formInputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.classList.remove('focused');
                    if (this.value.trim() !== '') {
                        this.classList.add('success');
                        this.classList.remove('error');
                    }
                });
            });
        });

        // Forgot Password Handler
        document.getElementById('forgotPasswordLink').addEventListener('click', function(e) {
            e.preventDefault();
            
            Swal.fire({
                title: 'ลืมรหัสผ่าน?',
                html: `
                    <div style="text-align: left; margin: 20px 0;">
                        <p style="margin-bottom: 15px; color: #718096;">กรุณากรอกอีเมลหรือชื่อผู้ใช้เพื่อรีเซ็ทรหัสผ่าน</p>
                        <input type="text" id="resetEmail" class="swal2-input" placeholder="อีเมลหรือชื่อผู้ใช้" style="margin: 0; width: 100%; padding: 12px; border: 2px solid #e2e8f0; border-radius: 10px; font-size: 16px;">
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: 'ส่งลิงก์รีเซ็ท',
                cancelButtonText: 'ยกเลิก',
                confirmButtonColor: '#667eea',
                cancelButtonColor: '#cbd5e0',
                customClass: {
                    popup: 'animate__animated animate__fadeInUp',
                    confirmButton: 'swal-confirm-btn',
                    cancelButton: 'swal-cancel-btn'
                },
                preConfirm: () => {
                    const email = document.getElementById('resetEmail').value.trim();
                    if (!email) {
                        Swal.showValidationMessage('กรุณากรอกอีเมลหรือชื่อผู้ใช้');
                        return false;
                    }
                    if (!isValidEmail(email) && email.length < 3) {
                        Swal.showValidationMessage('กรุณากรอกอีเมลหรือชื่อผู้ใช้ที่ถูกต้อง');
                        return false;
                    }
                    return email;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    handleForgotPassword(result.value);
                }
            });
        });

        // Validate Email Function
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Handle Forgot Password Request
        function handleForgotPassword(emailOrUsername) {
            // Show loading
            Swal.fire({
                title: 'กำลังส่งลิงก์รีเซ็ท...',
                allowEscapeKey: false,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Send request to forgot password handler
            fetch('forgot_password.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ email_or_username: emailOrUsername })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'ส่งลิงก์รีเซ็ทแล้ว!',
                        html: `
                            <p>เราได้ส่งลิงก์สำหรับรีเซ็ทรหัสผ่านไปยัง:</p>
                            <strong style="color: #667eea;">${data.email}</strong>
                            <p style="margin-top: 15px; color: #718096; font-size: 14px;">
                                กรุณาตรวจสอบอีเมลของคุณและคลิกลิงก์เพื่อรีเซ็ทรหัสผ่าน
                            </p>
                        `,
                        confirmButtonColor: '#667eea',
                        customClass: {
                            popup: 'animate__animated animate__fadeInUp'
                        }
                    });
                } else {
                    throw new Error(data.message || 'ไม่พบข้อมูลผู้ใช้');
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'เกิดข้อผิดพลาด',
                    text: error.message || 'ไม่สามารถส่งลิงก์รีเซ็ทได้ กรุณาลองใหม่อีกครั้ง',
                    confirmButtonColor: '#667eea'
                });
            });
        }

        // Enhanced form submission with loading states
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            const loginBtn = document.getElementById('loginBtn');
            const loadingSpinner = document.getElementById('loadingSpinner');
            const btnText = document.getElementById('btnText');
            
            // Validation
            if (!username || !password) {
                Swal.fire({
                    icon: 'warning',
                    title: 'กรอกข้อมูลไม่ครบ',
                    text: 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน',
                    confirmButtonColor: '#667eea'
                });
                return;
            }

            // Show loading state
            loginBtn.disabled = true;
            loadingSpinner.style.display = 'inline-block';
            btnText.textContent = 'กำลังเข้าสู่ระบบ...';
            loginBtn.style.background = 'linear-gradient(135deg, #a0aec0, #718096)';

            // Simulate API call
            fetch('postlogin.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams({ username, password })
            })
            .then(response => response.text())
            .then(text => {
                console.log("RAW Response:", text);
                try {
                    const data = JSON.parse(text);
                    console.log("Parsed JSON:", data);
                    
                    if (data.status === 'success') {
                        // Success animation
                        Swal.fire({
                            icon: 'success',
                            title: 'เข้าสู่ระบบสำเร็จ!',
                            text: data.message,
                            timer: 2000,
                            showConfirmButton: false,
                            background: '#fff',
                            iconColor: '#48bb78',
                            customClass: {
                                popup: 'animate__animated animate__fadeInUp'
                            }
                        }).then(() => {
                            // Add exit animation
                            document.querySelector('.login-card').classList.add('animate__animated', 'animate__fadeOutUp');
                            setTimeout(() => {
                                window.location.href = 'dashboard.php';
                            }, 500);
                        });
                    } else {
                        // Error state
                        throw new Error(data.message || 'เกิดข้อผิดพลาดในการเข้าสู่ระบบ');
                    }
                } catch (error) {
                    console.error("Error:", error);
                    
                    // Show error
                    Swal.fire({
                        icon: 'error',
                        title: 'เข้าสู่ระบบไม่สำเร็จ',
                        text: error.message || 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง',
                        confirmButtonColor: '#667eea',
                        customClass: {
                            popup: 'animate__animated animate__shakeX'
                        }
                    });
                    
                    // Add error state to inputs
                    document.getElementById('username').classList.add('error');
                    document.getElementById('password').classList.add('error');
                }
            })
            .catch(error => {
                console.error("Fetch error:", error);
                Swal.fire({
                    icon: 'error',
                    title: 'เกิดข้อผิดพลาด',
                    text: 'ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้',
                    confirmButtonColor: '#667eea'
                });
            })
            .finally(() => {
                // Reset button state
                loginBtn.disabled = false;
                loadingSpinner.style.display = 'none';
                btnText.textContent = 'เข้าสู่ระบบ';
                loginBtn.style.background = 'linear-gradient(135deg, #667eea, #764ba2)';
            });
        });

        // Add input validation feedback
        document.getElementById('username').addEventListener('input', function() {
            this.classList.remove('error', 'success');
            if (this.value.trim().length >= 3) {
                this.classList.add('success');
            }
        });

        document.getElementById('password').addEventListener('input', function() {
            this.classList.remove('error', 'success');
            if (this.value.trim().length >= 4) {
                this.classList.add('success');
            }
        });

        // Add keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                const form = document.getElementById('loginForm');
                const activeElement = document.activeElement;
                if (activeElement.closest('.login-card')) {
                    form.dispatchEvent(new Event('submit'));
                }
            }
        });
    </script>
</body>
</html>