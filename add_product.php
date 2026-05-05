<?php
// add_product.php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'connect.php';

    $product_name = $_POST['product_name'] ?? '';
    $category_id = $_POST['category_id'] ?? '';
    $unit_id = $_POST['unit_id'] ?? '';
    $price = $_POST['price'] ?? '';
    $stock_quantity = $_POST['stock_quantity'] ?? '';
    $created_at = date('Y-m-d H:i:s');

    // ตรวจสอบและอัปโหลดรูปภาพ
    $image_name = '';
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $image_name = time() . '_' . uniqid() . '.' . pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION);
        $target_file = $uploadDir . $image_name;

        if (!move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
            echo json_encode(["status" => "error", "message" => "เกิดข้อผิดพลาดในการอัปโหลดรูป: " . $_FILES['product_image']['error']]);
            
        }
    } else {
        echo json_encode(["status" => "error", "message" => "ไม่มีไฟล์ที่ถูกอัปโหลดหรือเกิดข้อผิดพลาด"]);
       
    }

    // เพิ่มข้อมูลลงฐานข้อมูล
    $sql = "INSERT INTO Product 
            (product_name, CategoryID, unit_id, Price, stock_quantity, product_image, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siidiss", 
        $product_name, 
        $category_id, 
        $unit_id, 
        $price, 
        $stock_quantity, 
        $image_name, 
        $created_at
    );

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "เพิ่มสินค้าสำเร็จ"]);
    } else {
        echo json_encode(["status" => "error", "message" => "เกิดข้อผิดพลาด: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
    exit;
}