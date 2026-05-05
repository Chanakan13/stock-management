<?php
session_start();
include 'connect.php'; // Include your database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {   
    $name = $_POST['categoryName'];
    $desc = $_POST['description'];
    $created_at = date('Y-m-d H:i:s');
    $stmt = $conn->prepare("INSERT INTO ProductCategory (CategoryName, Description, created_at) VALUES (?, ?, ?)");

    $sql = "INSERT INTO ProductCategory (CategoryName, Description, created_at) VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $name,$desc,$created_at);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "successful"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Not successful"]);
    }
    $stmt->close();
    $conn->close();
  }

?>