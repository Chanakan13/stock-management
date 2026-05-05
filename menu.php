<?php

include('connect.php');


?>

<script src="dist/js/adminlte.js"></script>
<style>
/* เพิ่มสีสันให้กับไอคอนและเมนู */
.nav-link {
    transition: all 0.3s ease;
}

.nav-link:hover {
    background: linear-gradient(45deg, #667eea 0%, #764ba2 100%);
    transform: translateX(5px);
}

/* สีสันสำหรับไอคอนแต่ละประเภท */
.nav-link .bi-server { color: #28a745; }
.nav-link .bi-person-fill { color: #007bff; }
.nav-link .bi-palette { color: #e83e8c; }
.nav-link .bi-duffle-fill { color: #fd7e14; }
.nav-link .bi-cassette { color: #6f42c1; }
.nav-link .bi-basket-fill { color: #20c997; }
.nav-link .bi-bookmark-fill { color: #ffc107; }
.nav-link .bi-box-seam-fill { color: #17a2b8; }
.nav-link .bi-gift-fill { color: #dc3545; }
.nav-link .bi-circle { color: #6c757d; }

/* เอฟเฟกต์เรืองแสงเมื่อ hover */
.nav-link:hover .nav-icon {
    filter: drop-shadow(0 0 8px currentColor);
    transform: scale(1.1);
}

/* ปรับปรุง brand section */
.brand-text {
    color: white !important;
    font-weight: bold !important;
}

/* เพิ่มเอฟเฟกต์ gradient ให้ sidebar */
.app-sidebar {
    background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%) !important;
}

/* ปรับปรุงลูกเล่นสำหรับ submenu */
.nav-treeview .nav-link {
    padding-left: 3rem;
    border-left: 3px solid transparent;
}

.nav-treeview .nav-link:hover {
    border-left-color: #667eea;
    background: rgba(102, 126, 234, 0.1);
}
</style>

      <!--begin::Header-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="./index.html" class="brand-link">
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">ระบบจัดการสต็อกสินค้า</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="menu"
              data-accordion="false"
            >
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link">
                  <i class="nav-icon bi bi-server"></i>
                  <p>Dashboard</p>
                </a>
              </li>
            <li class="nav-item">
                <a href="customer.php" class="nav-link">
                  <i class="nav-icon bi bi-person-fill"></i>
                  <p>ลูกค้า</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="employee.php" class="nav-link">
                  <i class="nav-icon bi bi-palette"></i>
                  <p>พนักงาน</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="productcate.php" class="nav-link">
                  <i class="nav-icon bi bi-duffle-fill"></i>
                  <p>ประเภทสินค้า </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="productUnits.php" class="nav-link">
                  <i class="nav-icon bi bi-cassette"></i>
                  <p>หน่วยนับ</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="product.php" class="nav-link">
                  <i class="nav-icon bi bi-basket-fill"></i>
                  <p>สินค้า</p>
                </a>
              </li>
           
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-bookmark-fill"></i>
                  <p>
                    รายการสั่งซื้อสินค้า
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                <li class="nav-item">
                <a href="orderstock.php" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>สั่งซื้อสินค้า</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="orders.php" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>รายการที่สั่งซื้อสินค้า</p>
                </a>
              </li>
                </ul>
              </li>
          
              <li class="nav-item">
                <a href="#" class="nav-link">
                  <i class="nav-icon bi bi-box-seam-fill"></i>
                  <p>
                    รายการนำเข้าสินค้า
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                <li class="nav-item">
                <a href="insertstock.php" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>นำเข้าสินค้า</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="ordersupplier.php" class="nav-link">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>รายการนำเข้าสินค้า</p>
                </a>
              </li>
                </ul>
              </li>
              <li class="nav-item">
                <a href="productlow.php" class="nav-link">
                  <i class="nav-icon bi bi-gift-fill"></i>
                  <p>รายการสินค้าใกล้หมด</p>
                </a>
              </li>
              
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>