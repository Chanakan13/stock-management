<?php
session_start();
include 'connect.php'; // Include your database connection


header('Content-Type: application/json');

// รับข้อมูลจาก POST
$unit_id = $_POST['unit_id'] ;
$unit_name = $_POST['UnitName'] ;


$sql = "UPDATE ProductUnits 
        SET unit_name = ? 
        WHERE unit_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $unit_name, $unit_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message555555' => $stmt->error]);
}

$stmt->close();
$conn->close();
  

?>