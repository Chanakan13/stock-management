<?php
session_start();
include 'connect.php'; // Include your database connection


header('Content-Type: application/json');

$product_id = $_POST['product_id'];
  $product_name = $_POST['product_name'];
  $category_id = $_POST['category_id'];
  $unit_id = $_POST['unit_id'];
  $stock_quantity = $_POST['stock_quantity'];
  $price = $_POST['price'];

  $image = '';
  if (!empty($_FILES['product_image']['name'])) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES['product_image']['name']);
    move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file);
    $image = ", product_image='" . basename($_FILES['product_image']['name']) . "'";
  }

  $sql = "UPDATE Product SET product_name='$product_name', CategoryID='$category_id', unit_id='$unit_id', stock_quantity='$stock_quantity', price='$price' $image WHERE product_id='$product_id'";

  if ($conn->query($sql) === TRUE) {
    echo json_encode(["status" => "success", "message" => "successful"]);
  } else {
    echo json_encode(["status" => "error", "message" => "Not successful"]);
  }
  $conn->close();
  

?>