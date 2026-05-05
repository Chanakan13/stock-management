<?php
session_start();
include 'connect.php'; // Include your database connection
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $employee_id = $_POST['employee_id'];
    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $position = $_POST['position'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $status = $_POST['status'];
    
    // ตรวจสอบการเปลี่ยนรหัสผ่าน
    if (!empty($_POST['password'])) {
        $password = md5($_POST['password']);
        $sql = "UPDATE employee 
                SET name = ?,  Lastname = ?,  Position = ?, Phone = ?, Email = ?, password = ?, status = ?
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssi", $name, $lastname, $position, $phone, $email, $password, $status, $employee_id);
    } else {
        $sql = "UPDATE employee 
                SET name = ?,  Lastname = ?,  Position = ?, Phone = ?, Email = ?, status = ?
                WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $name, $lastname, $position, $phone, $email, $status, $employee_id);
    }

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "successful"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Not successful"]);
    }

    $stmt->close();
    $conn->close();
}
?>