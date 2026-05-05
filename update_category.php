<?php
session_start();
include 'connect.php'; // Include your database connection


header('Content-Type: application/json');

// รับข้อมูลจาก POST
$category_id = $_POST['category_id'] ;
$category_name = $_POST['CategoryName'] ;
$description = $_POST['Description'] ;


$sql = "UPDATE ProductCategory 
        SET CategoryName = ?, 
            Description = ?, 
            updated_at = NOW() 
        WHERE CategoryID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $category_name, $description, $category_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message555555' => $stmt->error]);
}

$stmt->close();
$conn->close();
  

?>