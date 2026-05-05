<?php
session_start();
include 'connect.php'; // Include your database connection

header('Content-Type: application/json'); // ตั้งค่าให้ Response เป็น JSON
header('Access-Control-Allow-Origin: *'); // ป้องกันปัญหาการเรียกข้ามโดเมน

error_reporting(E_ALL);
ini_set('display_errors', 1); // เปิด Debug (ลบออกเมื่อ Deploy)

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $username = trim($_POST['username']);
    $password = md5(trim($_POST['password'])); // Hash the input password with MD5

    $stmt = $conn->prepare("SELECT * FROM employee WHERE username = ? AND password = ? LIMIT 1");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc() ;
  
    if ($user) {
        $_SESSION['employee_id'] = $user['id'];  // ✅ เก็บ session หลัง login สำเร็จ
        $_SESSION['employee_name'] = $user['username'];

        echo json_encode(["status" => "success", "message" => "Login successful"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid username or password"]);
    }
    exit();
}
