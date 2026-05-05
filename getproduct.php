<?php
include ('connect.php');

$sql = 'SELECT * FROM Product ORDER BY product_name  ASC';
$result = mysqli_query($conn, $sql);

$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

mysqli_close($conn);

echo json_encode($products);
