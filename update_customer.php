<?php
session_start();
include 'connect.php'; // Include your database connection
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $_POST['customer_id'];
    $customer_name = $_POST['customer_name'];
    $cus_phone = $_POST['cus_phone'];
    $cus_email = $_POST['cus_email'];
    $cus_address = $_POST['cus_address'];


    
        $sql = "UPDATE customers  
                SET customer_name = ?,  cus_phone = ?, cus_email = ?, cus_address = ? 
                WHERE customer_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $customer_name, $cus_phone, $cus_email, $cus_address, $customer_id);
       
    

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "successful"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Not successful"]);
    }

    $stmt->close();
    $conn->close();
}
?>