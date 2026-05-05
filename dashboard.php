<?php
session_start();
include('connect.php');
if (!isset($_SESSION['employee_id'])) {
  header("Location: login.php"); 
  exit();
}

// Query สำหรับข้อมูลแดชบอร์ด
$sql = "SELECT 
    (SELECT COUNT(*) FROM Product) AS total_products,
    (SELECT COUNT(*) FROM Employee) AS total_employees,
    (SELECT COUNT(*) FROM customers) AS total_customers,
    (SELECT COUNT(*) FROM Product WHERE stock_quantity <= 5) AS total_orderstock";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Query สำหรับข้อมูลกราฟยอดสั่งซื้อ (รายเดือน)
$sql_orders = "SELECT 
    MONTH(order_date) as month,
    SUM(total_amount) as total_sales
    FROM Order_customer 
    WHERE YEAR(order_date) = YEAR(CURDATE())
    GROUP BY MONTH(order_date)
    ORDER BY MONTH(order_date)";
$result_orders = mysqli_query($conn, $sql_orders);

$monthly_sales = array_fill(0, 12, 0); // สร้างอาร์เรย์ 12 เดือน เริ่มต้นเป็น 0
while ($order_row = mysqli_fetch_assoc($result_orders)) {
    $monthly_sales[$order_row['month'] - 1] = $order_row['total_sales'];
}

// Query สำหรับข้อมูลกราฟยอดนำเข้า (รายเดือน)
$sql_imports = "SELECT 
    MONTH(order_date) as month,
    SUM(total_amount) as total_imports
    FROM Order_supplier 
    WHERE YEAR(order_date) = YEAR(CURDATE())
    GROUP BY MONTH(order_date)
    ORDER BY MONTH(order_date)";
$result_imports = mysqli_query($conn, $sql_imports);

$monthly_imports = array_fill(0, 12, 0); // สร้างอาร์เรย์ 12 เดือน เริ่มต้นเป็น 0
while ($import_row = mysqli_fetch_assoc($result_imports)) {
    $monthly_imports[$import_row['month'] - 1] = $import_row['total_imports'];
}

// ชื่อเดือนภาษาไทย
$thai_months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
?>

<!doctype html>
<html lang="en">   
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
   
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
  <body class="layout-fixed bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <?php 
        include('header.php');
      ?>
      <!--end::Header-->
      
      <?php
        include('menu.php');
      ?>
      
      <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6"><h3 class="mb-0">Dashboard</h3></div>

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
            <!--begin::Row-->
            <div class="row">
              <!-- Total Products -->
              <div class="col-lg-3 col-6">
                <a href="product.php" class="small-box-link">
                  <div class="small-box gradient-box-1 shadow-lg rounded-4">
                    <div class="inner text-center py-4">
                      <div class="icon-container mb-3">
                        <i class="bi bi-boxes display-3"></i>
                      </div>
                      <h3 class="fw-bold mb-2"><?php echo $row['total_products']; ?></h3>
                      <p class="fs-5 mb-0">สินค้าทั้งหมด</p>
                    </div>
                    <div class="small-box-footer py-3 text-light fw-semibold">
                      <span>เข้าไปหน้าสินค้า</span>
                      <i class="bi bi-arrow-right-circle-fill ms-2"></i>
                    </div>
                  </div>
                </a>
              </div>

              <!-- Total Employees -->
              <div class="col-lg-3 col-6">
                <a href="employee.php" class="small-box-link">
                  <div class="small-box gradient-box-2 shadow-lg rounded-4">
                    <div class="inner text-center py-4">
                      <div class="icon-container mb-3">
                        <i class="bi bi-person-workspace display-3"></i>
                      </div>
                      <h3 class="fw-bold mb-2"><?php echo $row['total_employees']; ?></h3>
                      <p class="fs-5 mb-0">พนักงานทั้งหมด</p>
                    </div>
                    <div class="small-box-footer py-3 text-light fw-semibold">
                      <span>เข้าไปหน้าพนักงาน</span>
                      <i class="bi bi-arrow-right-circle-fill ms-2"></i>
                    </div>
                  </div>
                </a>
              </div>

              <!-- Total Customers -->
              <div class="col-lg-3 col-6">
                <a href="customer.php" class="small-box-link">
                  <div class="small-box gradient-box-3 shadow-lg rounded-4">
                    <div class="inner text-center py-4">
                      <div class="icon-container mb-3">
                        <i class="bi bi-people-fill display-3"></i>
                      </div>
                      <h3 class="fw-bold mb-2"><?php echo $row['total_customers']; ?></h3>
                      <p class="fs-5 mb-0">ลูกค้าทั้งหมด</p>
                    </div>
                    <div class="small-box-footer py-3 text-light fw-semibold">
                      <span>เข้าไปหน้าลูกค้า</span>
                      <i class="bi bi-arrow-right-circle-fill ms-2"></i>
                    </div>
                  </div>
                </a>
              </div>

              <!-- Products Near to Out of Stock -->
              <div class="col-lg-3 col-6">
                <a href="productlow.php" class="small-box-link">
                  <div class="small-box gradient-box-4 shadow-lg rounded-4">
                    <div class="inner text-center py-4">
                      <div class="icon-container mb-3">
                        <i class="bi bi-exclamation-triangle-fill display-3"></i>
                      </div>
                      <h3 class="fw-bold mb-2"><?php echo $row['total_orderstock']; ?></h3>
                      <p class="fs-5 mb-0">สินค้าใกล้หมด</p>
                    </div>
                    <div class="small-box-footer py-3 text-light fw-semibold">
                      <span>เข้าไปหน้าสินค้าใกล้หมด</span>
                      <i class="bi bi-arrow-right-circle-fill ms-2"></i>
                    </div>
                  </div>
                </a>
              </div>
            </div>

            <style>
              /* Modern Gradient Cards */
              .gradient-box-1 {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                position: relative;
                overflow: hidden;
              }
              
              .gradient-box-2 {
                background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
                color: white;
                position: relative;
                overflow: hidden;
              }
              
              .gradient-box-3 {
                background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
                color: white;
                position: relative;
                overflow: hidden;
              }
              
              .gradient-box-4 {
                background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
                color: white;
                position: relative;
                overflow: hidden;
              }

              /* Icon Container Styling */
              .icon-container {
                position: relative;
                display: inline-block;
              }

              .icon-container::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                width: 80px;
                height: 80px;
                background: rgba(255, 255, 255, 0.2);
                border-radius: 50%;
                z-index: 0;
              }

              .icon-container i {
                position: relative;
                z-index: 1;
                color: rgba(255, 255, 255, 0.9);
                filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
              }

              /* Small Box Styling */
              .small-box {
                position: relative;
                display: block;
                margin-bottom: 20px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                border: none;
                transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
                background-clip: padding-box;
              }

              .small-box::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, transparent 100%);
                border-radius: 15px;
                pointer-events: none;
              }
              
              .small-box .inner {
                position: relative;
                z-index: 2;
                padding: 2rem 1.5rem;
              }

              .small-box .inner h3 {
                font-size: 2.5rem;
                font-weight: 700;
                margin: 0.5rem 0;
                text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
              }

              .small-box .inner p {
                font-weight: 500;
                opacity: 0.9;
                margin: 0;
              }

              .small-box-footer {
                position: relative;
                text-align: center;
                padding: 1rem;
                background: rgba(0, 0, 0, 0.2);
                border-radius: 0 0 15px 15px;
                backdrop-filter: blur(10px);
                transition: all 0.3s ease;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 0.5rem;
              }

              /* Hover Effects */
              .small-box-link {
                display: block;
                text-decoration: none;
              }

              .small-box-link .small-box {
                transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
              }

              .small-box-link .small-box:hover {
                cursor: pointer;
                transform: translateY(-8px) scale(1.02);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
              }

              .small-box-link .small-box:hover .small-box-footer {
                background: rgba(0, 0, 0, 0.3);
                backdrop-filter: blur(15px);
              }

              .small-box-link .small-box:hover .icon-container i {
                transform: scale(1.1);
                transition: transform 0.3s ease;
              }

              .small-box-link .small-box:active {
                transform: translateY(-2px) scale(1.01);
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
              }

              /* Pulse Animation for Icons */
              @keyframes pulse {
                0% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4); }
                70% { box-shadow: 0 0 0 20px rgba(255, 255, 255, 0); }
                100% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
              }

              .icon-container::before {
                animation: pulse 3s infinite;
              }

              /* Responsive Design */
              @media (max-width: 768px) {
                .small-box .inner h3 {
                  font-size: 2rem;
                }
                
                .icon-container i {
                  font-size: 2.5rem !important;
                }
                
                .icon-container::before {
                  width: 60px;
                  height: 60px;
                }
              }

              .chart-container {
                background: white;
                border-radius: 15px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                transition: transform 0.2s ease, box-shadow 0.2s ease;
              }

              .chart-container:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
              }

              .chart-header {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border-radius: 15px 15px 0 0;
                padding: 20px;
                margin: 0;
              }

              .chart-header h4 {
                margin: 0;
                font-weight: 600;
                display: flex;
                align-items: center;
                gap: 10px;
              }

              .chart-body {
                padding: 30px 20px;
              }

              canvas {
                max-height: 400px !important;
              }
            </style>
            <!--end::Row-->
            
            <!--begin::Charts Row-->
            <div class="row mt-4">
              <!-- กราฟยอดสั่งซื้อสินค้า -->
              <div class="col-md-6 mb-4">
                <div class="chart-container">
                  <div class="chart-header">
                    <h4><i class="bi bi-graph-up-arrow"></i> ยอดสั่งซื้อสินค้ารายเดือน</h4>
                    <p class="mb-0 opacity-75">แสดงยอดขายรวมตลอดทั้งปี (บาท)</p>
                  </div>
                  <div class="chart-body">
                    <canvas id="salesChart"></canvas>
                  </div>
                </div>
              </div>
              
              <!-- กราฟยอดนำเข้าสินค้า -->
              <div class="col-md-6 mb-4">
                <div class="chart-container">
                  <div class="chart-header">
                    <h4><i class="bi bi-truck"></i> ยอดนำเข้าสินค้ารายเดือน</h4>
                    <p class="mb-0 opacity-75">แสดงยอดต้นทุนนำเข้าตลอดทั้งปี (บาท)</p>
                  </div>
                  <div class="chart-body">
                    <canvas id="importsChart"></canvas>
                  </div>
                </div>
              </div>
            </div>
            <!--end::Charts Row-->

            <!-- /.row (main row) -->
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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

    <script>
      // ฟังก์ชันสำหรับจัดรูปแบบตัวเลขเป็นเงินบาท
      function formatCurrency(value) {
        return new Intl.NumberFormat('th-TH', {
          style: 'currency',
          currency: 'THB',
          minimumFractionDigits: 0,
          maximumFractionDigits: 0
        }).format(value);
      }

      // ข้อมูลจาก PHP
      const monthlyData = {
        labels: <?php echo json_encode($thai_months); ?>,
        sales: <?php echo json_encode($monthly_sales); ?>,
        imports: <?php echo json_encode($monthly_imports); ?>
      };

      // Chart.js Global Configuration
      Chart.defaults.font.family = 'Source Sans 3, sans-serif';
      Chart.defaults.font.size = 12;
      Chart.defaults.color = '#333';

      // กราฟยอดสั่งซื้อสินค้า
      const salesCtx = document.getElementById('salesChart').getContext('2d');
      const salesChart = new Chart(salesCtx, {
        type: 'bar',
        data: {
          labels: monthlyData.labels,
          datasets: [{
            label: 'ยอดขาย',
            data: monthlyData.sales,
            backgroundColor: 'rgba(54, 162, 235, 0.8)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2,
            borderRadius: 8,
            borderSkipped: false,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              backgroundColor: 'rgba(0, 0, 0, 0.8)',
              titleFont: {
                size: 14,
                weight: 'bold'
              },
              bodyFont: {
                size: 13
              },
              callbacks: {
                label: function(context) {
                  return 'ยอดขาย: ' + formatCurrency(context.parsed.y);
                }
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              grid: {
                color: 'rgba(0, 0, 0, 0.1)'
              },
              ticks: {
                callback: function(value) {
                  return formatCurrency(value);
                }
              }
            },
            x: {
              grid: {
                display: false
              }
            }
          },
          animation: {
            duration: 2000,
            easing: 'easeInOutQuart'
          }
        }
      });

      // กราฟยอดนำเข้าสินค้า
      const importsCtx = document.getElementById('importsChart').getContext('2d');
      const importsChart = new Chart(importsCtx, {
        type: 'line',
        data: {
          labels: monthlyData.labels,
          datasets: [{
            label: 'ยอดนำเข้า',
            data: monthlyData.imports,
            backgroundColor: 'rgba(255, 99, 132, 0.1)',
            borderColor: 'rgba(255, 99, 132, 1)',
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointBackgroundColor: 'rgba(255, 99, 132, 1)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 6,
            pointHoverRadius: 8,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              backgroundColor: 'rgba(0, 0, 0, 0.8)',
              titleFont: {
                size: 14,
                weight: 'bold'
              },
              bodyFont: {
                size: 13
              },
              callbacks: {
                label: function(context) {
                  return 'ยอดนำเข้า: ' + formatCurrency(context.parsed.y);
                }
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              grid: {
                color: 'rgba(0, 0, 0, 0.1)'
              },
              ticks: {
                callback: function(value) {
                  return formatCurrency(value);
                }
              }
            },
            x: {
              grid: {
                display: false
              }
            }
          },
          animation: {
            duration: 2000,
            easing: 'easeInOutQuart'
          }
        }
      });

      // เอฟเฟ็กต์ Intersection Observer สำหรับแอนิเมชัน
      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };

      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, observerOptions);

      // สังเกตการณ์ chart containers
      document.querySelectorAll('.chart-container').forEach(container => {
        container.style.opacity = '0';
        container.style.transform = 'translateY(20px)';
        container.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(container);
      });
    </script>
    <!--end::Script-->
    
<?php $conn->close(); ?>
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
   
   async function deletecustomer(customerId) {
 
    
    const confirmResult = await Swal.fire({
        title: 'คุณแน่ใจหรือไม่?',
        text: "ข้อมูลนี้จะถูกลบถาวร!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'ใช่, ลบเลย!',
        cancelButtonText: 'ยกเลิก',
    });

    if (confirmResult.isConfirmed) {
        try {
            const response = await fetch('delete_customer.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: customerId })
            });

            const result = await response.json();

            if (result.status === "success") {
                Swal.fire({
                    icon: 'success',
                    title: 'ลบสำเร็จ!',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'เกิดข้อผิดพลาด',
                    text: result
                });
            }
        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'เกิดข้อผิดพลาด',
                text: 'ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้'
            });
        }
    }
}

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

  </body>
</html>
