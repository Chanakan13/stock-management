<?php
session_start();
include 'connect.php'; // Include your database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {   
    $name = $_POST['unit_name'];
    
    
    $stmt = $conn->prepare("INSERT INTO ProductUnits (unit_name) VALUES (?)");

    $sql = "INSERT INTO ProductUnits (unit_name) VALUES (?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $name);
    if ($stmt->execute()) {
        
        echo json_encode(["status" => "success", "message" => "successful"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Not successful"]);
    }
    $stmt->close();
    $conn->close();
  }

?>