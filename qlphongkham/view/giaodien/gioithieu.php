<?php
session_start();
include_once("../../control/c_qlphkh.php");
$p = new C_qlphkh();

if (isset($_REQUEST["dangxuat"])) {
    session_destroy();
    echo "<script>window.location.href='../../index.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giới Thiệu - Phòng Khám Đa Khoa Diamond</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0b4f6c;
            --primary-dark: #08384d;
            --secondary-color: #01baef;
            --accent-color: #f79256;
            --dark-bg: #04293a;
            --light-bg: #f4f7f6;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light-bg);
            color: #333;
        }

        /* Top Bar đồng bộ */
        .top-bar {
            background-color: var(--dark-bg);
            color: #fff;
            font-size: 13px;
            padding: 8px 0;
        }
        .top-bar a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: color 0.2s;
        }
        .top-bar a:hover {
            color: var(--secondary-color);
        }

        /* Main Navbar đồng bộ */
        .main-navbar {
            background-color: #fff !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            padding: 12px 0;
        }
        .main-navbar .nav-link {
            color: #2c3e50 !important;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13.5px;
            padding: 8px 16px !important;
            transition: color 0.2s;
        }
        .main-navbar .nav-link:hover, 
        .main-navbar .nav-link.active, 
        .main-navbar .dropdown-toggle:hover {
            color: var(--primary-color) !important;
        }

        /* Dropdown Menu Mega Menu đồng bộ */
        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            border-radius: 12px;
            padding: 20px;
            margin-top: 10px;
        }
        .dropdown-item {
            font-size: 14px;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 6px;
            color: #495057;
            transition: all 0.2s;
        }
        .dropdown-item:hover {
            background-color: #e0f7fa;
            color: var(--primary-color);
            padding-left: 18px;
        }

        /* Hero Banner & Page Banner đồng bộ */
        .hero-banner, .page-banner {
            background: linear-gradient(135deg, #e0f7fa 0%, #ffffff 100%);
            padding: 50px 30px;
            border-radius: 1rem;
            border-bottom: 5px solid var(--primary-color);
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }
        .hero-title {
            color: var(--primary-color);
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        /* Thẻ Card đồng bộ hiệu ứng */
        .about-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none !important;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .about-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(11, 79, 108, 0.15) !important;
        }

        /* Thanh tiêu đề thương hiệu */
        .footer-brand-bar {
            background: linear-gradient(135deg, var(--primary-color), var(--dark-bg));
            color: white;
            padding: 24px 0;
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 1.5px;
            border-radius: 0.75rem;
            box-shadow: 0 4px 15px rgba(11, 79, 108, 0.2);
        }

        /* Nút bấm chủ đạo */
        .btn-custom-primary {
            background-color: var(--primary-color);
            color: white;
            border: none;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn-custom-primary:hover {
            background-color: var(--primary-dark);
            color: white;
        }
    </style>
</head>
<body>

    <!-- TOP BAR -->
    <div class="top-bar d-none d-lg-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <span class="me-3"><i class="fas fa-ambulance text-danger me-1"></i> Cấp cứu 24/7: <strong class="text-warning">1800 6767 (Nhánh 1)</strong></span>
                <span><i class="fas fa-map-marker-alt text-info me-1"></i> Số 123, Đường Sức Khỏe, Quận 1, TP. Hồ Chí Minh</span>
            </div>
            <div>
             
                <span class="ms-2"><i class="fas fa-globe me-1"></i> VN</span>
            </div>
        </div>
    </div>

    <!-- MAIN NAVBAR -->
    <nav class="navbar navbar-expand-lg main-navbar sticky-top">
        <div class="container">
            <!-- Logo Phòng Khám -->
            <a href="../../index.php" class="navbar-brand d-flex align-items-center text-decoration-none">
                <div class="rounded-circle text-white d-flex align-items-center justify-content-center shadow-sm me-2" style="width: 45px; height: 45px; background-color: var(--primary-color);">
                    <i class="fas fa-clinic-medical fa-lg"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold text-uppercase" style="color: var(--primary-color); font-size: 18px; letter-spacing: 0.5px;">DIAMOND</h4>
                    <small class="text-muted fw-semibold" style="font-size: 9px; display: block; margin-top: -3px;">HỆ THỐNG Y KHOA ĐA KHOA</small>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="../../index.php">Trang chủ</a></li>
                    
                    <!-- Dropdown dịch vụ đồng bộ -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Dịch vụ & Gói khám
                        </a>
                        <ul class="dropdown-menu shadow-lg" style="width: 600px;">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="dropdown-header text-uppercase fw-bold text-primary">Khám Tổng Quát</h6>
                                    <li><a class="dropdown-item" href="dichvu.php#goi-co-ban"><i class="fas fa-check text-muted me-2"></i> Gói khám sức khỏe tổng quát – cơ bản 1</a></li>
                                    <li><a class="dropdown-item" href="dichvu.php#goi-co-ban"><i class="fas fa-check text-muted me-2"></i> Gói khám sức khỏe tổng quát – cơ bản 2</a></li>
                                    <li><a class="dropdown-item" href="dichvu.php#goi-nang-cao"><i class="fas fa-check text-muted me-2"></i> Gói khám sức khỏe tổng quát – nâng cao</a></li>
                                    <li><a class="dropdown-item" href="dichvu.php#goi-vip"><i class="fas fa-check text-warning me-2"></i> Gói khám sức khỏe tổng quát – VIP</a></li>
                                </div>
                                <div class="col-md-6 border-start">
                                    <h6 class="dropdown-header text-uppercase fw-bold text-primary">Tầm Soát Chuyên Sâu</h6>
                                    <li><a class="dropdown-item" href="dichvu.php"><i class="fas fa-shield-alt text-success me-2"></i> Tầm soát bệnh lý Cơ – Xương – Khớp</a></li>
                                    <li><a class="dropdown-item" href="dichvu.php"><i class="fas fa-shield-alt text-success me-2"></i> Tầm soát bệnh lý Gan – Mật – Tụy</a></li>
                                    <li><a class="dropdown-item" href="dichvu.php"><i class="fas fa-shield-alt text-success me-2"></i> Tầm soát ung thư tổng quát</a></li>
                                    <li><a class="dropdown-item" href="dichvu.php"><i class="fas fa-shield-alt text-success me-2"></i> Tầm soát nguy cơ đột quỵ</a></li>
                                </div>
                            </div>
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="chuyenkhoa.php">Chuyên khoa</a></li>
                    <li class="nav-item"><a class="nav-link" href="gtbacsi.php">Bác sĩ</a></li>
                    <li class="nav-item"><a class="nav-link active" href="gioithieu.php">Về chúng tôi</a></li>
                </ul>
            </div>

            <!-- Khu vực tài khoản / Đặt lịch -->
            <div class="d-flex align-items-center">
                <?php if (isset($_SESSION["dn"]) && $_SESSION["dn"] == 1): ?>
                    <span class="badge bg-success px-3 py-2 fw-semibold me-2">Xin chào, <?php echo htmlspecialchars($_SESSION["ho_ten"]); ?></span>
                    <a class="btn btn-outline-danger btn-sm px-3 fw-bold rounded-pill" href="../../index.php?dangxuat"><i class="fas fa-sign-out-alt me-1"></i> Đăng xuất</a>
                <?php else: ?>
                    <a class="btn btn-outline-primary btn-sm px-3 rounded-pill fw-semibold me-2" style="border-color: var(--primary-color); color: var(--primary-color);" href="../../index.php?dangnhap">Đăng Nhập</a>
                    <a class="btn btn-custom-primary btn-sm px-4 rounded-pill shadow-sm" href="../../index.php?dangky">Đăng Ký</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Nội dung trang Giới thiệu -->
    <div class="container my-5">
        
        <!-- Hero Banner Giới thiệu -->
        <div class="hero-banner shadow-sm mb-5">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3"><i class="fas fa-hospital me-1"></i> TIÊU CHUẨN Y TẾ QUỐC TẾ</span>
                    <h1 class="hero-title display-6 mb-3">VỀ HỆ THỐNG Y KHOA ĐA KHOA DIAMOND</h1>
                    <h5 class="fw-semibold mb-4" style="color: #2c3e50;">Nơi hội tụ y đức, công nghệ thông minh và dịch vụ chăm sóc sức khỏe đỉnh cao.</h5>
                    
                    <p class="text-secondary mb-4">
                        Phòng khám Đa khoa Diamond được thành lập với khát vọng mang đến một chuẩn mực mới trong dịch vụ chăm sóc sức khỏe cộng đồng. Chúng tôi kết hợp hoàn hảo giữa đội ngũ chuyên gia đầu ngành, hệ thống trang thiết bị chẩn đoán tối tân và nền tảng quản lý y tế số hóa thông minh, giúp người bệnh hoàn toàn yên tâm trải nghiệm dịch vụ an toàn, nhanh chóng và hiệu quả.
                    </p>
                    <a href="../../index.php?dangnhap" class="btn btn-custom-primary btn-lg px-4 rounded-pill shadow-sm fw-semibold"><i class="fas fa-calendar-check me-2"></i> Đặt lịch hẹn khám ngay</a>
                </div>
                <div class="col-lg-5 text-center mt-4 mt-lg-0">
                    <div class="p-4 bg-white rounded-4 shadow-sm border">
                        <i class="fas fa-clinic-medical" style="font-size: 6.5rem; opacity: 0.85; color: var(--primary-color);"></i>
                        <h5 class="mt-3 fw-bold text-secondary">Chăm Sức Khỏe Toàn Diện</h5>
                        <p class="text-muted small mb-0">Vì sự sống và nụ cười của mọi gia đình</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thanh tiêu đề thương hiệu -->
        <div class="footer-brand-bar shadow-sm mb-5">
            <i class="fas fa-gem me-2"></i> TẦM NHÌN - SỨ MỆNH & GIÁ TRỊ CỐT LÕI <i class="fas fa-gem ms-2"></i>
        </div>

        <!-- Nội dung chi tiết các giá trị -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="about-card p-4 h-100 text-center">
                    <div class="mb-3 text-primary"><i class="fas fa-eye fa-3x" style="color: var(--primary-color);"></i></div>
                    <h4 class="fw-bold text-dark mb-3">Tầm Nhìn Chiến Lược</h4>
                    <p class="text-muted small mb-0">Trở thành hệ thống y khoa tư nhân kiểu mẫu hàng đầu, ứng dụng công nghệ số mạnh mẽ vào quy trình khám chữa bệnh, mang lại dịch vụ y tế chất lượng cao tiếp cận rộng rãi với mọi người dân.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="about-card p-4 h-100 text-center border-top border-4 border-primary">
                    <div class="mb-3 text-info"><i class="fas fa-bullseye fa-3x" style="color: var(--secondary-color);"></i></div>
                    <h4 class="fw-bold text-dark mb-3">Sứ Mệnh Tận Tâm</h4>
                    <p class="text-muted small mb-0">Luôn đặt sức khỏe và sự hài lòng của người bệnh lên hàng đầu. Cung cấp phác đồ điều trị cá nhân hóa tối ưu, tiết kiệm thời gian và chi phí thông qua hệ thống quản lý trực tuyến minh bạch.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="about-card p-4 h-100 text-center">
                    <div class="mb-3 text-warning"><i class="fas fa-hand-holding-heart fa-3x"></i></div>
                    <h4 class="fw-bold text-dark mb-3">Giá Trị Cốt Lõi</h4>
                    <p class="text-muted small mb-0">Lấy <strong>Y Đức</strong> làm gốc, <strong>Chất lượng chuyên môn</strong> làm trọng tâm, và <strong>Sự đổi mới công nghệ</strong> làm đòn bẩy để không ngừng vươn xa trong lĩnh vực chăm sóc sức khỏe.</p>
                </div>
            </div>
        </div>

        <!-- Section Cơ sở vật chất & Công nghệ số -->
        <div class="row align-items-center bg-white p-5 rounded-4 shadow-sm mb-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <span class="badge bg-light text-primary border px-3 py-2 rounded-pill fw-bold mb-2">CÔNG NGHỆ Y KHOA 4.0</span>
                <h2 class="fw-bold text-uppercase mb-3" style="color: var(--primary-color);">Hệ Thống Quản Lý & Trang Thiết Bị Hiện Đại</h2>
                <p class="text-muted mb-4">
                    Tại Phòng khám Đa khoa Diamond, chúng tôi tích hợp giải pháp phần mềm quản trị toàn diện, liên thông dữ liệu mượt mà giữa các khoa phòng:
                </p>
                <ul class="list-unstyled text-secondary small">
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> <strong>Cổng thông tin bệnh nhân:</strong> Đặt lịch khám trực tuyến, tra cứu hồ sơ bệnh án, lịch sử đơn thuốc và hóa đơn thanh toán dễ dàng.</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> <strong>Quy trình khép kín tối ưu:</strong> Giảm thiểu thời gian chờ đợi từ khâu tiếp nhận, khám chuyên khoa, chỉ định cận lâm sàng đến nhà thuốc và thanh toán.</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-success me-2"></i> <strong>Thiết bị y tế tối tân:</strong> Hệ thống siêu âm, X-quang kỹ thuật số, máy xét nghiệm tự động hoàn toàn cho kết quả chính xác cao.</li>
                </ul>
            </div>
            <div class="col-lg-6 text-center">
                <div class="p-4 bg-light rounded-4 border">
                    <i class="fas fa-laptop-medical text-primary" style="font-size: 8rem; opacity: 0.8; color: var(--primary-color) !important;"></i>
                    <h5 class="mt-3 fw-bold text-dark">Hệ Thống Quản Lý Đa Vai Trò Thông Minh</h5>
                    <p class="text-muted small mb-0">Admin - Bác sĩ - Thu ngân - Bệnh nhân đồng bộ trên một nền tảng</p>
                </div>
            </div>
        </div>

    </div>

    <!-- Footer chuyên nghiệp -->
    <footer class="bg-dark text-white pt-5 pb-3 border-top mt-5">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3" style="color: var(--secondary-color);"><i class="fas fa-clinic-medical me-2"></i>Phòng Khám Đa Khoa Diamond</h5>
                    <p class="text-white-50 small">Cam kết mang lại dịch vụ chăm sóc sức khỏe chất lượng cao, an toàn và thân thiện cho mọi gia đình.</p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3 text-uppercase">Liên Hệ</h6>
                    <p class="text-white-50 small mb-2"><i class="fas fa-map-marker-alt me-2 text-info"></i> 123 Đường Sức Khỏe, TP. Hồ Chí Minh</p>
                    <p class="text-white-50 small mb-2"><i class="fas fa-phone me-2 text-info"></i> (028) 3838 8888</p>
                    <p class="text-white-50 small"><i class="fas fa-envelope me-2 text-info"></i> contact@phongkhamdiamond.vn</p>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3 text-uppercase">Hệ Thống Quản Lý</h6>
                    <p class="text-white-50 small">Phần mềm quản lý phòng khám tích hợp đa vai trò: Quản trị viên, Bác sĩ, Thu ngân và Bệnh nhân tối ưu hóa quy trình khám chữa bệnh.</p>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="text-center text-white-50 small">
                <p class="mb-0">&copy; 2026 Phòng Khám Đa Khoa Diamond. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>