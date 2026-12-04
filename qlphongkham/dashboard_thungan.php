<?php
session_start();
include_once("control/c_qlphkh.php");
if (!isset($_SESSION["dn"]) || $_SESSION["vaitro"] != 'thu ngân') {
    header("location: index.php?dangnhap");
    exit();
}
$act = isset($_GET['act']) ? $_GET['act'] : 'hoadon';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cổng Thu Ngân - Hệ Thống Y Khoa Đa Khoa Diamond</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            color: #333;
        }
        /* Sidebar phong cách y tế chuyên nghiệp */
        #sidebar {
            background: linear-gradient(180deg, #005f6b 0%, #007687 100%) !important;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
            min-height: 100vh;
        }
        #sidebar .brand-title {
            font-size: 16px;
            letter-spacing: 0.5px;
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15) !important;
        }
        #sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            font-size: 14px;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 4px;
            transition: all 0.2s ease-in-out;
        }
        #sidebar .nav-link:hover, #sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.15);
            transform: translateX(4px);
        }
        #sidebar .nav-link i {
            width: 24px;
            text-align: center;
        }
        /* Header Topbar */
        .cashier-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e9f2;
            padding: 15px 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            border-radius: 0 0 12px 12px;
        }
        /* Card nội dung */
        .main-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            background: #ffffff;
            padding: 25px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- SIDEBAR -->
            <nav id="sidebar" class="col-md-3 col-lg-2 p-3 text-white">
                <div class="text-center py-3 brand-title pb-3 mb-3">
                    <i class="fas fa-cash-register fa-2x mb-2 text-info"></i>
                    <h5 class="fw-bold mb-0">CASHIER PORTAL</h5>
                    <small class="text-white-50" style="font-size: 11px;">QUẢN LÝ TÀI CHÍNH & THU NGÂN</small>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a href="dashboard_thungan.php?act=hoadon" class="nav-link <?php echo ($act == 'hoadon') ? 'active' : ''; ?>">
                            <i class="fas fa-file-invoice me-2"></i> Quản lý & Thu tiền
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="dashboard_thungan.php?act=bieudo" class="nav-link <?php echo ($act == 'bieudo') ? 'active' : ''; ?>">
                            <i class="fas fa-chart-line me-2"></i> Thống kê doanh thu
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="dashboard_thungan.php?act=thongtincanhan" class="nav-link <?php echo ($act == 'thongtincanhan') ? 'active' : ''; ?>">
                            <i class="fas fa-user-cog me-2"></i> Thông tin cá nhân
                        </a>
                    </li>
                    <hr class="my-3 border-light opacity-25">
                    <li class="nav-item mt-2">
                        <a href="index.php?dangxuat" class="nav-link text-warning">
                            <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất 
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- MAIN CONTENT -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="cashier-header d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-0" style="color: #007687;"><i class="fas fa-wallet me-2"></i>Cổng Thông Tin Thu Ngân</h4>
                        <small class="text-muted">Xử lý hóa đơn viện phí, kiểm kê thanh toán và thống kê báo cáo doanh thu</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="text-end me-3">
                            <span class="d-block fw-bold text-dark"><?php echo $_SESSION["ho_ten"] ?? 'Thu ngân'; ?></span>
                            <span class="badge bg-success" style="font-size: 10px;">Nhân viên thu ngân</span>
                        </div>
                        <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                            <i class="fas fa-user-tie text-secondary"></i>
                        </div>
                    </div>
                </div>

                <div class="main-card">
                    <?php
                    switch ($act) {
                        case 'hoadon': 
                            include_once("view/qlhoadon/index.php"); 
                            break;
                        case 'bieudo': 
                            include_once("view/bieudo/index.php"); 
                            break;
                        case 'thongtincanhan': 
                            include_once("view/thongtincanhan/index.php"); 
                            break;
                        default: 
                            include_once("view/qlhoadon/index.php"); 
                            break;
                    }
                    ?>
                </div>
            </main>
        </div>
    </div>
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>