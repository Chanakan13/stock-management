<?php
session_start();
include 'connect.php'; // Include your database connection
$data = json_decode(file_get_contents("php://input"), true);
$ProductCategory_id = $data['id'] ?? 0;

if ($ProductCategory_id) {
    $sql = "DELETE FROM ProductCategory WHERE CategoryID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $ProductCategory_id);
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "successful"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Not successful"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ข้อมูลไม่ถูกต้อง"]);
}

   
    $stmt->close();
    $conn->close();

?>