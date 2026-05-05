<?php
session_start();

include('connect.php');
$order_id = $_GET['id'];

// SQL Query สำหรับดึงข้อมูลคำสั่งซื้อ
$sql_order = "SELECT order_supplier_id, po_id, order_date, total_amount FROM Order_supplier WHERE order_supplier_id = ?";
$stmt_order = $conn->prepare($sql_order);
$stmt_order->bind_param("i", $order_id);
$stmt_order->execute();
$order = $stmt_order->get_result()->fetch_assoc();

// SQL Query สำหรับดึงรายละเอียดสินค้า
$sql_details = "SELECT d.product_id, p.product_name, CONCAT('uploads/', p.product_image) AS product_image
              , u.unit_name, d.price, d.subtotal ,d.quantity
                FROM Order_detail_supplier d
                JOIN Product p ON d.product_id = p.product_id
                JOIN ProductUnits u ON p.unit_id = u.unit_id
                WHERE d.order_supplier_id = ?";
$stmt_details = $conn->prepare($sql_details);
$stmt_details->bind_param("i", $order_id);
$stmt_details->execute();
$details = $stmt_details->get_result();
?>



<style>
  .category-header {
            background: linear-gradient(135deg, #007bff, #00bcd4);
            color: white;
            border-radius: 20px;
            padding: 25px;
            font-size: 28px;
            font-weight: bold;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
        }
        .table-wrapper {
            overflow-x: auto;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        .table th {
            background-color: #007bff;
            color: white;
            font-size: 16px;
            text-transform: uppercase;
        }
        .table tbody tr:hover {
            background-color: #d1ecf1;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;
        }
        .table td {
            font-size: 15px;
            font-weight: 500;
        }

    </style>
<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE v4 | Dashboard</title>
    <!--begin::Primary Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="title" content="AdminLTE v4 | Dashboard" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard"
    />
    <!--end::Primary Meta Tags-->
    <!--begin::Fonts-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
    />
    <!--end::Fonts-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css"
      integrity="sha256-tZHrRjVqNSRyWg2wbppGnT833E/Ys0DHWGwT04GiqQg="
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      integrity="sha256-9kPW/n5nn53j4WMRYAxe9c1rCY96Oogo/MKSVdKzPmI="
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="dist/css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->
    <!-- apexcharts -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
      integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
      crossorigin="anonymous"
    />
    <!-- jsvectormap -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
      integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4="
      crossorigin="anonymous"
    />
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <?php 
        include('header.php');
  ?>
      <!--end::Header-->
      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="./index.html" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="dist/assets/img/AdminLTELogo.png"
              alt="AdminLTE Logo"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">AdminLTE 4</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
      
        <!--end::Sidebar Wrapper-->
      </aside>
      <?php
    include('menu.php');
?>
      <!--end::Sidebar-->
      <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6"><h3 class="mb-0">ออเดอร์</h3></div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">ออเดอร์</li>
                </ol>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!-- Timelime example  -->
            <div class="row">
              <div class="col-12">
                <!-- The icons -->
                <div class="col-12">
                  <div class="card card-primary card-outline">
                    <div class="card-header"><h3 class="card-title">ออเดอร์</h3></div>
                    <div class="card-body">
                    <div class="btn-container">
    
</div>
<style>
       .po-highlight { font-size: 2.5rem; font-weight: bold; color: #0056b3; margin-bottom: 1rem; }
        .summary-section { background-color: #f0f8ff; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem; }
        .total-amount { font-size: 1.8rem; font-weight: bold; color: #28a745; }
        .table th { background-color: #007bff; color: white; }
    </style>
<div class="container mt-5 p-4 border rounded shadow-lg bg-white">
  
    <div class="text-center mb-4">
        <div class="po-highlight">เลขที่: <?= htmlspecialchars($order['po_id']) ?></div>
    </div>
    <div class="summary-section text-center">
        <strong>วันที่สั่งซื้อ:</strong> <?= htmlspecialchars($order['order_date']) ?><br>
        <div class="total-amount">ยอดรวมทั้งหมด: <?= htmlspecialchars($order['total_amount']) ?> บาท</div>
    </div>
    <h4 class="mb-3 text-primary">รายการสินค้า</h4>
    <table class="table table-hover table-bordered text-center align-middle">
        <thead>
            <tr>
                <th>รูปภาพ</th>
                <th>ชื่อสินค้า</th>
                <th>หน่วย</th>
                <th>ราคา (บาท)</th>
                <th>ราคารวม (บาท)</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $details->fetch_assoc()): ?>
                <tr>
                    <td><img src="<?= htmlspecialchars($row['product_image']) ?>" alt="<?= htmlspecialchars($row['product_name']) ?>" class="img-thumbnail" style="width: 80px;"></td>
                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                    <td><?= $row['quantity'].".".htmlspecialchars($row['unit_name']) ?></td>
                    <td><?= htmlspecialchars($row['price']) ?></td>
                    <td><?= htmlspecialchars($row['subtotal']) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

  
</div>

        
        </form>
    

                    </div>
                  </div>
                </div>
              </div>
              <!-- /.col -->
            </div>
            <!-- /.row -->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
      <!--end::App Main-->
      <!--begin::Footer-->
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"
      integrity="sha256-dghWARbRe2eLlIJ56wNB+b760ywulqK3DzZYEpsg2fQ="
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
      integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="../dist/js/adminlte.js"></script>
    <script src="category.js"></script>
    <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        if (sidebarWrapper && typeof OverlayScrollbarsGlobal?.OverlayScrollbars !== 'undefined') {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->
    <!-- OPTIONAL SCRIPTS -->
    <!-- sortablejs -->
    <script
      src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"
      integrity="sha256-ipiJrswvAR4VAx/th+6zWsdeYmVae0iJuiR+6OqHJHQ="
      crossorigin="anonymous"
    ></script>
    <!-- sortablejs -->
    <script>
      const connectedSortables = document.querySelectorAll('.connectedSortable');
      connectedSortables.forEach((connectedSortable) => {
        let sortable = new Sortable(connectedSortable, {
          group: 'shared',
          handle: '.card-header',
        });
      });

      const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');
      cardHeaders.forEach((cardHeader) => {
        cardHeader.style.cursor = 'move';
      });
    </script>
    <!-- apexcharts -->
    <script
      src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
      integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8="
      crossorigin="anonymous"
    ></script>
    <!-- ChartJS -->
    <script>


      document.getElementById('logoutButton').addEventListener('click', () => {
  Swal.fire({
    title: 'Are you sure?',
    text: "You will be logged out!",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Yes, logout'
  }).then((result) => {
    if (result.isConfirmed) {
      fetch('logout.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' }
      })
      .then(response => response.json())
      .then(data => {
        if (data.status === 'success') {
          Swal.fire({
            icon: 'success',
            title: 'Logged out!',
            text: data.message,
            timer: 2000,
            showConfirmButton: false
          }).then(() => {
            window.location.href = 'index.php'; // กลับไปหน้า Login
          });
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Logout failed. Please try again.'
          });
        }
      });
    }
  });
});




      
</script>
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>

<script>

document.getElementById('customer').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    document.getElementById('phone').value = selectedOption.dataset.phone || '';
});

document.getElementById('grandTotal').value = 0;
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
    .filter(p => !selectedProducts.includes(p.product_id) || p.product_id === select.value)
    .map(p => 
        `<option value="${p.product_id}" 
            data-price="${p.Price}" 
            data-stock="${p.stock_quantity}" 
            ${p.product_id === select.value ? 'selected' : ''}>
            ${p.product_name}
        </option>`
    ).join('');

// อัปเดตราคาให้ตรงตามสินค้าเมื่อโหลด Dropdown เสร็จ
const selectedOption = select.querySelector(`option[value="${select.value}"]`);
if (selectedOption) {
    priceInput.value = selectedOption.dataset.price || 0;
    quantityInput.max = selectedOption.dataset.stock || 0;
}
    // const currentValue = select.value; // เก็บสินค้าปัจจุบัน
    // select.innerHTML = products.map(p =>
    //     `<option value="${p.product_id}" 
    //      data-price="${p.Price}" 
    //         data-stock="${p.stock_quantity}" 
    //         ${p.product_id === currentValue ? 'selected' : ''}
    //         ${selectedProducts.includes(p.product_id) && p.product_id !== currentValue ? 'hidden' : ''}>
    //         ${p.product_name}
    //     </option>`
    // ).join('');

  

    
    if (products.length > 0 && select.options.length > 0) {
        priceInput.value = select.options[0].dataset.price;
        quantityInput.max = select.options[0].dataset.stock;
    }

    select.addEventListener('change', function() {
    const selectedOption = select.options[select.selectedIndex];
    priceInput.value = selectedOption.dataset.price || 0;
    quantityInput.max = selectedOption.dataset.stock || 0;
    calculateTotals();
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

    const customer_id = document.getElementById('customer').value;
    const grandTotal = document.getElementById('grandTotal').value;
    const poNumber = document.getElementById('poNumber').value;

    
    const response = await fetch('saveorder.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ items: orderItems,customer:customer_id,grandTotal:grandTotal,poNumber:poNumber })
    });
    
    const result = await response.json();
    if (result.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'สำเร็จ!',
                text: result.message,
                confirmButtonText: 'ตกลง'
            }).then(() => {
                window.location.href = 'orders.php';
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'ผิดพลาด!',
                text: result.message
            });
        }
});

document.getElementById('orderDate').value = new Date().toLocaleDateString();
    document.getElementById('poNumber').value = 'PO-' + Math.floor(Math.random() * 1000000);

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



