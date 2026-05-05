<?php
header('Content-Type: application/json');
include 'connect.php';  // ไฟล์เชื่อมต่อฐานข้อมูล
header('Content-Type: application/json');  // ตั้งค่าให้ Response เป็น JSON
header('Access-Control-Allow-Origin: *');  // ป้องกันปัญหาการเรียกข้ามโดเมน
// รับข้อมูล JSON จาก JavaScript
$data = json_decode(file_get_contents('php://input'), true);
$items = $data['items'];

$grand_total = $data['grandTotal'];
$Po_id = $data['poNumber'];
$order_date = date('Y-m-d H:i:s');

mysqli_begin_transaction($conn);

try {
    // เพิ่มข้อมูลลงในตาราง Order_customer
    $stmt = $conn->prepare('INSERT INTO Order_supplier ( total_amount, Po_id, order_date) VALUES (?, ?, ?)');
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }
    $stmt->bind_param('sss', $grand_total, $Po_id, $order_date);
    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }
    $order_id = $conn->insert_id;

    // เพิ่มข้อมูลรายการสินค้าลงใน Order_detail_customer
    $stmt_item = $conn->prepare('INSERT INTO Order_detail_supplier (order_supplier_id, product_id, quantity, price, subtotal,price_p) VALUES (?, ?, ?, ?, ?, ?)');
    if (!$stmt_item) {
        throw new Exception('Prepare item failed: ' . $conn->error);
    }

    // เตรียมคำสั่งตัดสต๊อก
    $stmt_update_stock = $conn->prepare('UPDATE Product SET stock_quantity = stock_quantity + ? WHERE product_id = ?');
    if (!$stmt_update_stock) {
        throw new Exception('Prepare stock update failed: ' . $conn->error);
    }

    foreach ($items as $item) {
        $total = $item['price'] * $item['quantity'];

        // เพิ่มข้อมูลรายการสินค้าลงใน Order_detail_customer
        $stmt_item->bind_param('iiiiii', $order_id, $item['product_id'], $item['quantity'], $item['price'], $total, $item['price_p']);
        if (!$stmt_item->execute()) {
            throw new Exception('Insert item failed: ' . $stmt_item->error);
        }

        // ตัดสต๊อกสินค้าในตาราง Product
        $stmt_update_stock->bind_param('ii', $item['quantity'], $item['product_id']);
        if (!$stmt_update_stock->execute()) {
            throw new Exception('Stock update failed: ' . $stmt_update_stock->error);
        }
    }

    mysqli_commit($conn);
    echo json_encode(['status' => 'success', 'message' => 'เพิ่มข้อมูลสำเร็จ']);
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['status' => 'error', 'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
} finally {
    if (isset($stmt))
        $stmt->close();
    if (isset($stmt_item))
        $stmt_item->close();
    if (isset($stmt_update_stock))
        $stmt_update_stock->close();
    $conn->close();
}
