<html>
<head>
    <title>Supplier Purchase Order Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<style>
    #grandTotal {
        border: 3px solid #28a745;
        box-shadow: 0px 0px 10px rgba(40, 167, 69, 0.5);
        font-family: 'Arial Black', sans-serif;
        letter-spacing: 2px;
    }
</style>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Supplier Purchase Order Form</h2>
        <form id="purchaseOrderForm" class="border p-4 rounded shadow">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="poNumber" class="form-label">PO Number</label>
                    <input type="text" id="poNumber" class="form-control" placeholder="Auto-generated" readonly>
                </div>
                <div class="col-md-6">
                    <label for="orderDate" class="form-label">Order Date</label>
                    <input type="text" id="orderDate" class="form-control" readonly>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="supplier" class="form-label">Supplier Name</label>
                    <input type="text" id="supplier" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label for="contactNumber" class="form-label">Contact Number</label>
                    <input type="tel" id="contactNumber" class="form-control" placeholder="Enter contact number" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="paymentMethod" class="form-label">Payment Method</label>
                <select id="paymentMethod" class="form-select" required>
                    <option value="Cash">Cash</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                </select>
            </div>
            <table class="table table-bordered">
                <thead class="table-secondary">
                    <tr>
                        <th>สินค้า</th>
                        <th>ราคา</th>
                        <th>จำนวน</th>
                        <th>รวม</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody id="itemList"></tbody>
            </table>
            <button type="button" id="addItemButton"  class="btn btn-secondary mb-3" onclick="addItem()">เพิ่มสินค้า</button>
            <div class="mb-4 text-center">
    <label for="grandTotal" class="form-label fs-4 fw-bold">รวมทั้งหมด (฿)</label>
    <input type="text" id="grandTotal" class="form-control text-center fw-bold fs-2 text-success bg-light" readonly>
</div>
            <button type="submit" class="btn btn-primary w-100">ยืนยันคําสั่งซื้อ</button>
        </form>
    </div>

    <script>
         document.getElementById('poNumber').value = 'PO-' + Math.floor(Math.random() * 1000000);
function checkAddItemButton() {
    const selectedProducts = Array.from(document.querySelectorAll('.product-select'))
        .map(select => select.value)
        .filter(value => value);

    const addButton = document.getElementById('addItemButton');

    console.log(`Selected: ${selectedProducts.length}, Total: ${totalProducts}`);

    if (selectedProducts.length >= totalProducts) {
        addButton.style.display = 'none';
    } else {
        addButton.style.display = 'inline-block';
    }
}

let totalProducts = 0;
 async function loadProducts(select, priceInput, quantityInput) {
    const response = await fetch('getproduct.php');
    const products = await response.json();
    totalProducts = products.length;
    // นำสินค้าออกที่ถูกเลือกแล้ว
    const selectedProducts = Array.from(document.querySelectorAll('.product-select'))
        .map(s => s.value)
        .filter(v => v);


        select.innerHTML = products
    .filter(p => !selectedProducts.includes(p.CategoryID) || p.CategoryID === select.value)
    .map(p => 
        `<option value="${p.CategoryID}" 
            data-price="${p.CategoryID}" 
            data-stock="${p.CategoryID}" 
            ${p.CategoryID === select.value ? 'selected' : ''}>
            ${p.CategoryName}
        </option>`
    ).join('');

    const currentValue = select.value; // เก็บสินค้าปัจจุบัน
    select.innerHTML = products.map(p =>
        `<option value="${p.CategoryID}" 
         data-price="${p.CategoryID}" 
            data-stock="${p.CategoryID}" 
            ${p.CategoryID === currentValue ? 'selected' : ''}
            ${selectedProducts.includes(p.CategoryID) && p.CategoryID !== currentValue ? 'hidden' : ''}>
            ${p.CategoryName}
        </option>`
    ).join('');

  

    
    if (products.length > 0 && select.options.length > 0) {
        priceInput.value = select.options[0].dataset.price;
        quantityInput.max = select.options[0].dataset.stock;
    }

    select.addEventListener('change', function() {
        const selectedOption = select.options[select.selectedIndex];
        priceInput.value = selectedOption.dataset.price || 0;
        quantityInput.max = selectedOption.dataset.stock || 0;
        calculateTotals();
        updateProductDropdowns();
    });

    updateProductDropdowns(); // อัปเดต Dropdown หลังโหลดสินค้า
}


function updateProductDropdowns() {
    const selectedProducts = Array.from(document.querySelectorAll('.product-select'))
        .map(select => select.value)
        .filter(value => value);

    document.querySelectorAll('.product-select').forEach(select => {
        const currentValue = select.value; // เก็บค่าสินค้าที่เลือกปัจจุบัน
        Array.from(select.options).forEach(option => {
            option.hidden = selectedProducts.includes(option.value) && option.value !== currentValue;
        });
    });

    

    // เรียกตรวจสอบปุ่มเพิ่มสินค้า
    checkAddItemButton();
}

function addItem() {

    
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>
            <select class="form-select product-select" required></select>
        </td>
        <td>
            <input type="text" class="form-control price" placeholder="Price" readonly required>
        </td>
        <td>
            <input type="number" class="form-control quantity" placeholder="Qty" min="1" required>
        </td>
        <td>
            <input type="number" class="form-control item-total" placeholder="Total" readonly>
        </td>
        <td>
            <button type="button" class="btn btn-danger" onclick="removeItem(this)">Remove</button>
        </td>
    `;

    document.getElementById('itemList').appendChild(row);
    const select = row.querySelector('.product-select');
    const priceInput = row.querySelector('.price');
    const quantityInput = row.querySelector('.quantity');

    loadProducts(select, priceInput, quantityInput).then(() => {
        // แสดง Dropdown ใหม่แบบคัดกรองทันที
        updateProductDropdowns();
    });

    row.querySelectorAll('select, input').forEach(el => {
        el.addEventListener('input', () => {
            calculateTotals();
            updateProductDropdowns();
        });
    });
}

function removeItem(button) {
    const row = button.closest('tr');
    row.remove();
    calculateTotals();
    updateProductDropdowns();
    checkAddItemButton(); // ตรวจสอบปุ่มหลังลบสินค้า
}


    function calculateTotals() {
        let grandTotal = 0;
        document.querySelectorAll('#itemList tr').forEach(row => {
            const price = parseFloat(row.querySelector('.price').value) || 0;
            const quantity = parseFloat(row.querySelector('.quantity').value) || 0;
            const itemTotal = price * quantity;
            row.querySelector('.item-total').value = itemTotal.toFixed(2);
            grandTotal += itemTotal;
        });
        document.getElementById('grandTotal').value = grandTotal.toFixed(2);
    }

 

    document.getElementById('purchaseOrderForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const orderItems = Array.from(document.querySelectorAll('#itemList tr')).map(row => ({
        product_id: row.querySelector('.product-select').value,
        price: parseFloat(row.querySelector('.price').value),
        quantity: parseInt(row.querySelector('.quantity').value)
    }));
    
    const response = await fetch('submit_purchase_order.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ items: orderItems })
    });
    
    const result = await response.json();
    Swal.fire(result.success ? 'Success!' : 'Error!', result.message, result.success ? 'success' : 'error');
    
    if (result.success) {
        this.reset();
        document.getElementById('itemList').innerHTML = '';
        addItem(); // เพิ่มช่องใหม่หลังจากส่งสำเร็จ
    }
});

document.getElementById('orderDate').value = new Date().toLocaleDateString();
   

    document.addEventListener('input', function(e) {
       
            
    if (e.target.classList.contains('quantity')) {     
        const maxStock = e.target.max;
       
        if (parseInt(e.target.value) >= parseInt(maxStock)) {
           
            Swal.fire('Warning!', `จำนวนสินค้าเกินสต็อก (${maxStock})`, 'warning');
            e.target.value = maxStock;
        }
    }
});
    
    addItem();
</script>


<?php
header('Content-Type: application/json');
include 'db_connect.php'; // ไฟล์เชื่อมต่อฐานข้อมูล

// รับข้อมูล JSON จาก JavaScript
$data = json_decode(file_get_contents('php://input'), true);
$items = $data['items'];

// คำนวณ Grand Total
$grand_total = 0;
foreach ($items as $item) {
    $grand_total += $item['price'] * $item['quantity'];
}

mysqli_begin_transaction($conn);
try {
    // เพิ่มข้อมูลลงในตาราง PurchaseOrder
    $stmt = $conn->prepare("INSERT INTO PurchaseOrder (grand_total) VALUES (?)");
    $stmt->bind_param("d", $grand_total);
    $stmt->execute();
    $order_id = $conn->insert_id; // รับ order_id ที่เพิ่มล่าสุด

    // เพิ่มข้อมูลรายการสินค้าลงใน PurchaseOrderItem
    $stmt_item = $conn->prepare("INSERT INTO PurchaseOrderItem (order_id, product_id, quantity, price, total) VALUES (?, ?, ?, ?, ?)");
    foreach ($items as $item) {
        $total = $item['price'] * $item['quantity'];
        $stmt_item->bind_param("iiidd", $order_id, $item['product_id'], $item['quantity'], $item['price'], $total);
        $stmt_item->execute();
    }

    mysqli_commit($conn);
    echo json_encode(["success" => true, "message" => "Order submitted successfully!"]);
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}

?>
