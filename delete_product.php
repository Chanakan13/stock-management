<?php
session_start();
include 'connect.php'; // Include your database connection
$data = json_decode(file_get_contents("php://input"), true);
$Productid = $data['id'] ?? 0;

if ($Productid) {
    $sql = "DELETE FROM Product WHERE product_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $Productid);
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