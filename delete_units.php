<?php
session_start();
include 'connect.php'; // Include your database connection
$data = json_decode(file_get_contents("php://input"), true);
$Unitid = $data['id'] ?? 0;

if ($Unitid) {
    $sql = "DELETE FROM ProductUnits WHERE unit_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $Unitid);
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