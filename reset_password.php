<?php
session_start();

// Database configuration - ปรับแต่งตามฐานข้อมูลของคุณ
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'project_stock';

$error_message = '';
$success_message = '';
$token = $_GET['token'] ?? '';

if (empty($token)) {
    header('Location: login.php');
    exit();
}

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // ตรวจสอบ token
    $stmt = $pdo->prepare("SELECT prt.*, u.username, u.email FROM password_reset_tokens prt JOIN users u ON prt.user_id = u.id WHERE prt.token = ? AND prt.expires_at > NOW() LIMIT 1");
    $stmt->execute([$token]);
    $reset_data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$reset_data) {
        $error_message = 'ลิงก์รีเซ็ทรหัสผ่านไม่ถูกต้องหรือหมดอายุแล้ว';
    }
    
    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error_message) {
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if (empty($new_password) || empty($confirm_password)) {
            $error_message = 'กรุณากรอกรหัสผ่านให้ครบถ้วน';
        } elseif (strlen($new_password) < 6) {
            $error_message = 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร';
        } elseif ($new_password !== $confirm_password) {
            $error_message = 'รหัสผ่านไม่ตรงกัน';
        } else {
            // อัปเดตรหัสผ่าน
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([$hashed_password, $reset_data['user_id']]);
            
            // ลบ token ที่ใช้แล้ว
            $stmt = $pdo->prepare("DELETE FROM password_reset_tokens WHERE token = ?");
            $stmt->execute([$token]);
            
            $success_message = 'รีเซ็ทรหัสผ่านสำเร็จ! คุณสามารถเข้าสู่ระบบด้วยรหัสผ่านใหม่ได้แล้ว';
        }
    }
    
} catch(PDOException $e) {
    $error_message = 'เกิดข้อผิดพลาดในระบบ กรุณาลองใหม่อีกครั้ง';
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>รีเซ็ทรหัสผ่าน - ระบบจัดการสต็อกสินค้า</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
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
            --success-color: #48bb78;
            --error-color: #f56565;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Kanit', sans-serif;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .container {
            width: 100%;
            max-width: 450px;
            margin: 0 20px;
        }

        .reset-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--border-radius);
            box-shadow: 0 25px 50px var(--shadow-medium);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            padding: 40px 30px;
            text-align: center;
            color: white;
        }

        .header-icon {
            width: 80px;
            height: 80px;
            background: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .header-icon i {
            font-size: 36px;
            color: var(--primary-color);
        }

        .header h1 {
            font-size: 24px;
            font-weight: 600;
            margin: 0;
        }

        .body {
            padding: 40px 30px;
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

        .btn {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 15px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px var(--shadow-medium);
            position: relative;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: var(--white);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px var(--shadow-medium);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success-color), #38a169);
            color: white;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-error {
            background: #fed7d7;
            color: #c53030;
            border: 1px solid #feb2b2;
        }

        .alert-success {
            background: #c6f6d5;
            color: #2f855a;
            border: 1px solid #9ae6b4;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .back-link a:hover {
            color: var(--secondary-color);
        }

        .strength-meter {
            height: 4px;
            background: #e2e8f0;
            border-radius: 2px;
            margin-top: 8px;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .strength-weak { background: #f56565; }
        .strength-medium { background: #ed8936; }
        .strength-strong { background: #48bb78; }

        .strength-text {
            font-size: 12px;
            margin-top: 5px;
            font-weight: 500;
        }

        @media (max-width: 480px) {
            .container { margin: 0 15px; }
            .header { padding: 30px 20px; }
            .body { padding: 30px 20px; }
            .header h1 { font-size: 20px; }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="reset-card">
            <div class="header">
                <div class="header-icon">
                    <i class="bi bi-key"></i>
                </div>
                <h1>รีเซ็ทรหัสผ่าน</h1>
                <p>กรุณาตั้งรหัสผ่านใหม่</p>
            </div>

            <div class="body">
                <?php if ($error_message): ?>
                    <div class="alert alert-error">
                        <i class="bi bi-exclamation-triangle"></i>
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                    
                    <?php if (strpos($error_message, 'หมดอายุ') !== false || strpos($error_message, 'ไม่ถูกต้อง') !== false): ?>
                        <div class="back-link">
                            <a href="login.php">
                                <i class="bi bi-arrow-left"></i>
                                กลับไปหน้าเข้าสู่ระบบ
                            </a>
                        </div>
                    <?php endif; ?>
                    
                <?php elseif ($success_message): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle"></i>
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                    
                    <a href="login.php" class="btn btn-success">
                        <i class="bi bi-box-arrow-in-right"></i>
                        เข้าสู่ระบบ
                    </a>
                    
                <?php else: ?>
                    <p style="text-align: center; margin-bottom: 30px; color: var(--text-dark);">
                        สวัสดี <strong><?php echo htmlspecialchars($reset_data['username']); ?></strong><br>
                        กรุณาตั้งรหัสผ่านใหม่สำหรับบัญชีของคุณ
                    </p>

                    <form method="post" id="resetForm">
                        <div class="form-group">
                            <input type="password" class="form-control" id="new_password" name="new_password" 
                                   placeholder="รหัสผ่านใหม่" required minlength="6">
                            <i class="bi bi-lock form-icon"></i>
                            <div class="strength-meter">
                                <div class="strength-fill" id="strengthFill"></div>
                            </div>
                            <div class="strength-text" id="strengthText"></div>
                        </div>

                        <div class="form-group">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                   placeholder="ยืนยันรหัสผ่านใหม่" required>
                            <i class="bi bi-lock-fill form-icon"></i>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-shield-check"></i>
                            รีเซ็ทรหัสผ่าน
                        </button>
                    </form>
                <?php endif; ?>

                <?php if (!$success_message && !$error_message): ?>
                    <div class="back-link">
                        <a href="login.php">
                            <i class="bi bi-arrow-left"></i>
                            กลับไปหน้าเข้าสู่ระบบ
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Password strength checker
        document.getElementById('new_password')?.addEventListener('input', function() {
            const password = this.value;
            const strengthFill = document.getElementById('strengthFill');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 0;
            let text = '';
            let color = '';
            
            if (password.length >= 6) strength += 25;
            if (password.match(/[a-z]/)) strength += 25;
            if (password.match(/[A-Z]/)) strength += 25;
            if (password.match(/[0-9]/)) strength += 25;
            if (password.match(/[^a-zA-Z0-9]/)) strength += 25;
            
            if (strength <= 25) {
                text = 'รหัสผ่านง่ายเกินไป';
                color = 'strength-weak';
            } else if (strength <= 50) {
                text = 'รหัสผ่านความปลอดภัยปานกลาง';
                color = 'strength-medium';
            } else {
                text = 'รหัสผ่านปลอดภัยดี';
                color = 'strength-strong';
            }
            
            strengthFill.style.width = Math.min(strength, 100) + '%';
            strengthFill.className = 'strength-fill ' + color;
            strengthText.textContent = text;
            strengthText.className = 'strength-text ' + color;
        });

        // Form validation
        document.getElementById('resetForm')?.addEventListener('submit', function(e) {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (newPassword.length < 6) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'รหัสผ่านสั้นเกินไป',
                    text: 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร',
                    confirmButtonColor: '#667eea'
                });
                return;
            }
            
            if (newPassword !== confirmPassword) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'รหัสผ่านไม่ตรงกัน',
                    text: 'กรุณาตรวจสอบรหัสผ่านให้ตรงกัน',
                    confirmButtonColor: '#667eea'
                });
                return;
            }
        });

        // Auto redirect after success
        <?php if ($success_message): ?>
        setTimeout(function() {
            window.location.href = 'login.php';
        }, 5000);
        <?php endif; ?>
    </script>
</body>
</html>