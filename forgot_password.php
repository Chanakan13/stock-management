<?php
// ปิด error reporting เพื่อไม่ให้แสดง HTML error ที่ทำให้ JSON เสีย
error_reporting(0);
ini_set('display_errors', 0);

session_start();
header('Content-Type: application/json; charset=utf-8');

// Database configuration - แก้ไขแล้ว
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'project_stock';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'เกิดข้อผิดพลาดในการเชื่อมต่อฐานข้อมูล'
    ]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email_or_username = trim($_POST['email_or_username'] ?? '');
    
    if (empty($email_or_username)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'กรุณากรอกอีเมลหรือชื่อผู้ใช้'
        ]);
        exit();
    }
    
    try {
        // ค้นหาผู้ใช้จากอีเมลหรือชื่อผู้ใช้
        $stmt = $pdo->prepare("SELECT id, username, email, full_name FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$email_or_username, $email_or_username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            echo json_encode([
                'status' => 'error',
                'message' => 'ไม่พบข้อมูลผู้ใช้ที่ระบุ'
            ]);
            exit();
        }
        
        // ลบ token เก่าของผู้ใช้คนนี้ก่อน (ถ้ามี)
        $stmt = $pdo->prepare("DELETE FROM password_reset_tokens WHERE user_id = ?");
        $stmt->execute([$user['id']]);
        
        // สร้าง reset token
        $reset_token = bin2hex(random_bytes(32));
        $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour')); // หมดอายุใน 1 ชั่วโมง
        
        // บันทึก reset token ลงฐานข้อมูล
        $stmt = $pdo->prepare("INSERT INTO password_reset_tokens (user_id, token, expires_at, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$user['id'], $reset_token, $expires_at]);
        
        // ส่งอีเมล (ใช้ PHPMailer หรือ mail() function)
        $reset_link = "http://localhost/your-project/reset_password.php?token=" . $reset_token; // แก้ไข URL ให้ตรงกับโปรเจกต์
        $subject = "รีเซ็ทรหัสผ่าน - ระบบจัดการสต็อกสินค้า";
        
        $message = "
        <html>
        <head>
            <title>รีเซ็ทรหัสผ่าน</title>
            <style>
                body { font-family: 'Kanit', Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea, #764ba2); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
                .button { display: inline-block; background: #667eea; color: white; padding: 15px 30px; text-decoration: none; border-radius: 10px; margin: 20px 0; }
                .footer { text-align: center; color: #666; font-size: 12px; margin-top: 30px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>🔐 รีเซ็ทรหัสผ่าน</h1>
                    <p>ระบบจัดการสต็อกสินค้า</p>
                </div>
                <div class='content'>
                    <p>สวัสดี <strong>{$user['full_name']}</strong>,</p>
                    <p>เราได้รับคำขอรีเซ็ทรหัสผ่านสำหรับบัญชีของคุณ</p>
                    <p>กรุณาคลิกปุ่มด้านล่างเพื่อรีเซ็ทรหัสผ่าน:</p>
                    <center>
                        <a href='{$reset_link}' class='button'>รีเซ็ทรหัสผ่าน</a>
                    </center>
                    <p><strong>หมายเหตุ:</strong> ลิงก์นี้จะหมดอายุใน 1 ชั่วโมง</p>
                    <p>หากคุณไม่ได้ขอรีเซ็ทรหัสผ่าน กรุณาเพิกเฉยต่ออีเมลนี้</p>
                    <hr>
                    <p><small>หรือคัดลอกลิงก์นี้ไปวางในเบราว์เซอร์:<br>
                    <a href='{$reset_link}'>{$reset_link}</a></small></p>
                </div>
                <div class='footer'>
                    <p>© 2024 ระบบจัดการสต็อกสินค้า | ระบบอัตโนมัติ - กรุณาอย่าตอบกลับอีเมลนี้</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=utf-8',
            'From: noreply@localhost',
            'Reply-To: support@localhost',
            'X-Mailer: PHP/' . phpversion()
        ];
        
        // ส่งอีเมล (สำหรับ localhost อาจจะส่งไม่ได้ ให้ข้าม step นี้ไปก่อน)
        $email_sent = true; // จำลองว่าส่งสำเร็จ เพื่อทสอบ
        // $email_sent = mail($user['email'], $subject, $message, implode("\r\n", $headers));
        
        if ($email_sent) {
            echo json_encode([
                'status' => 'success',
                'message' => 'ส่งลิงก์รีเซ็ทรหัสผ่านแล้ว',
                'email' => maskEmail($user['email']),
                'token' => $reset_token // เพิ่มเพื่อทดสอบ (ใน production ควรลบออก)
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'ไม่สามารถส่งอีเมลได้ กรุณาลองใหม่อีกครั้ง'
            ]);
        }
        
    } catch(PDOException $e) {
        echo json_encode([
            'status' => 'error',
            'message' => 'เกิดข้อผิดพลาดในระบบ กรุณาลองใหม่อีกครั้ง',
            'debug' => $e->getMessage() // เพิ่มเพื่อ debug (ใน production ควรลบออก)
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
}

// ฟังก์ชันปิดบังอีเมล เช่น user@email.com -> u***@email.com
function maskEmail($email) {
    $parts = explode('@', $email);
    if (count($parts) != 2) return $email;
    
    $username = $parts[0];
    $domain = $parts[1];
    
    if (strlen($username) <= 2) {
        return $username . '***@' . $domain;
    }
    
    return substr($username, 0, 1) . str_repeat('*', strlen($username) - 2) . substr($username, -1) . '@' . $domain;
}
?>