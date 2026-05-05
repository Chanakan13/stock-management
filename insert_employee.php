<?php
session_start();

include('connect.php');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $position = $_POST['position'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $status = $_POST['status'];
    $created_at = date('Y-m-d H:i:s');

    $sql = "INSERT INTO employee (Name, Lastname, Position, Phone, Email, username, password, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssss", $name, $lastname, $position, $phone, $email, $username, $password, $status, $created_at);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "successful"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Not successful"]);
    }

    $stmt->close();
    $conn->close();
}
?>



