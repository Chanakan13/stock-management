<?php
session_start();
include 'connect.php'; // Include your database connection
$data = json_decode(file_get_contents("php://input"), true);
$customer_id = $data['id'] ?? 0;

if ($customer_id) {
    $sql = "DELETE FROM customers WHERE customer_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $customer_id);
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