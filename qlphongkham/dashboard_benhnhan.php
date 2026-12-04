<?php
session_start();
include_once("control/c_qlphkh.php");

if (!isset($_SESSION["dn"] ) || $_SESSION["vaitro"] != 'bệnh nhân') {
    header("location: index.php?dangnhap");
    exit();
}

$act = isset($_GET['act']) ? $_GET['act'] : 'home';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cổng Bệnh Nhân - Hệ Thống Y Khoa Đa Khoa Diamond</title>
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
        .patient-header {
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
                    <i class="fas fa-user-injured fa-2x mb-2 text-info"></i>
                    <h5 class="fw-bold mb-0">PATIENT PORTAL</h5>
                    <small class="text-white-50" style="font-size: 11px;">CỔNG THÔNG TIN BỆNH NHÂN</small>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a href="dashboard_benhnhan.php?act=datlich" class="nav-link <?php echo ($act == 'datlich') ? 'active' : ''; ?>">
                            <i class="fas fa-calendar-plus me-2"></i> Đăng ký lịch khám
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="dashboard_benhnhan.php?act=lichsu" class="nav-link <?php echo ($act == 'lichsu') ? 'active' : ''; ?>">
                            <i class="fas fa-history me-2"></i> Lịch sử khám bệnh
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="dashboard_benhnhan.php?act=thongbao" class="nav-link <?php echo ($act == 'thongbao') ? 'active' : ''; ?>">
                            <i class="fas fa-bell me-2"></i> Thông báo
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="dashboard_benhnhan.php?act=thanhtoan" class="nav-link <?php echo ($act == 'thanhtoan') ? 'active' : ''; ?>">
                            <i class="fas fa-credit-card me-2"></i> Thanh toán
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="dashboard_benhnhan.php?act=hoadon" class="nav-link <?php echo ($act == 'hoadon') ? 'active' : ''; ?>">
                            <i class="fas fa-file-invoice-dollar me-2"></i> Xem hóa đơn
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="dashboard_benhnhan.php?act=thongtincanhan" class="nav-link <?php echo ($act == 'thongtincanhan') ? 'active' : ''; ?>">
                            <i class="fas fa-user-cog me-2"></i> Thông tin cá nhân
                        </a>
                    </li>
                    <hr class="my-3 border-light opacity-25">
                    <li class="nav-item">
                        <a href="index.php?dangxuat" class="nav-link text-warning">
                            <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất 
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- MAIN CONTENT -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="patient-header d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-0" style="color: #007687;"><i class="fas fa-user-circle me-2"></i>Cổng Thông Tin Bệnh Nhân</h4>
                        <small class="text-muted">Quản lý lịch hẹn, theo dõi hồ sơ bệnh án và thanh toán viện phí trực tuyến</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="text-end me-3">
                            <span class="d-block fw-bold text-dark"><?php echo $_SESSION["ho_ten"] ?? 'Bệnh nhân'; ?></span>
                            <span class="badge bg-success" style="font-size: 10px;">Khách hàng thân thiết</span>
                        </div>
                        <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                            <i class="fas fa-user text-secondary"></i>
                        </div>
                    </div>
                </div>

                <div class="main-card">
                    <?php
                    switch ($act) {
                        case 'datlich': 
                            include_once("view/datlich/index.php"); 
                            break;
                        case 'lichsu': 
                            $action = $_GET['action'] ?? '';
                            if ($action == 'chitiet') {
                                include_once("view/lichsu/lichsuchitiet.php");
                            } else {
                                include_once("view/lichsu/index.php"); 
                            }
                            break;
                        case 'thongbao': 
                            include_once("view/thongbao/index.php"); 
                            break;
                        case 'thanhtoan': 
                            include_once("view/thanhtoan/index.php"); 
                            break;
                        case 'hoadon': 
                            include_once("view/hoadon/index.php"); 
                            break;
                        case 'thongtincanhan': 
                            include_once("view/thongtincanhan/index.php"); 
                            break;
                        default: 
                            echo '
                            <div class="text-center py-5">
                                <i class="fas fa-hospital-user fa-4x text-muted mb-3 opacity-50" style="color: #007687 !important;"></i>
                                <h3 class="fw-bold text-dark">Chào mừng bạn đến với Cổng Bệnh Nhân Diamond</h3>
                                <p class="text-muted lead">Lựa chọn các chức năng bên menu trái để tiến hành đăng ký lịch khám, theo dõi lịch sử hoặc xem hóa đơn thanh toán.</p>
                            </div>'; 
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