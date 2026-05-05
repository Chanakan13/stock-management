<?php
session_start();

include('connect.php');
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $created_at = date('Y-m-d H:i:s');      

    $sql = "INSERT INTO customers (customer_name, cus_phone, cus_email, cus_address, created_at) 
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $phone, $email, $address, $created_at);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "successful"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Not successful"]);
    }

    $stmt->close();
    $conn->close();
}
?>



