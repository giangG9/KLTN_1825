<?php
// Kiểm tra nếu session chưa được khởi tạo thì gọi khởi tạo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dịch Vụ & Gói Khám - Phòng Khám Đa Khoa Diamond</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0b4f6c;
            --secondary-color: #01baef;
            --accent-color: #f79256;
            --dark-bg: #04293a;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }

        /* Top Bar */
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

        /* Main Navbar */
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
        .main-navbar .nav-link:hover, .main-navbar .dropdown-toggle:hover {
            color: var(--primary-color) !important;
        }

        /* Dropdown Menu thiết kế kiểu Mega Menu hiện đại */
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

        /* Breadcrumb Banner */
        .page-banner {
            background: linear-gradient(rgba(11, 79, 108, 0.85), rgba(4, 41, 58, 0.9)), url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1920&q=80') center/cover no-repeat;
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        /* Thẻ dịch vụ / gói khám */
        .service-card {
            border: none;
            border-radius: 12px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: #fff;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(11, 79, 108, 0.15);
        }

        .btn-custom-primary {
            background-color: var(--primary-color);
            color: white;
            border: none;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn-custom-primary:hover {
            background-color: #08384d;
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
                    
                    <!-- MENU DỊCH VỤ CÓ DROPDOWN GIỐNG ẢNH MẪU -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Dịch vụ & Gói khám
                        </a>
                        <ul class="dropdown-menu shadow-lg" style="width: 650px;">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="dropdown-header text-uppercase fw-bold text-primary">Khám Sức Khỏe Tổng Quát</h6>
                                    <li><a class="dropdown-item" href="#goi-co-ban"><i class="fas fa-check text-muted me-2"></i> Gói khám sức khỏe tổng quát – cơ bản 1</a></li>
                                    <li><a class="dropdown-item" href="#goi-co-ban"><i class="fas fa-check text-muted me-2"></i> Gói khám sức khỏe tổng quát – cơ bản 2</a></li>
                                    <li><a class="dropdown-item" href="#goi-nang-cao"><i class="fas fa-check text-muted me-2"></i> Gói khám sức khỏe tổng quát – nâng cao</a></li>
                                    <li><a class="dropdown-item" href="#goi-chuyen-sau"><i class="fas fa-check text-muted me-2"></i> Gói khám sức khỏe tổng quát – chuyên sâu</a></li>
                                    <li><a class="dropdown-item" href="#goi-vip"><i class="fas fa-check text-warning me-2"></i> Gói khám sức khỏe tổng quát – Vip</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-check text-muted me-2"></i> Gói tầm soát bệnh lý tim mạch cơ bản</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-check text-muted me-2"></i> Gói tầm soát bệnh lý tim mạch nâng cao</a></li>
                                </div>
                                <div class="col-md-6 border-start">
                                    <h6 class="dropdown-header text-uppercase fw-bold text-primary">Gói Tầm Soát Chuyên Sâu</h6>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-shield-alt text-success me-2"></i> Gói tầm soát bệnh lý Cơ – Xương – Khớp</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-shield-alt text-success me-2"></i> Gói tầm soát bệnh lý Gan – Mật – Tụy</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-shield-alt text-success me-2"></i> Gói tầm soát ung thư tổng quát</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-shield-alt text-success me-2"></i> Gói tầm soát ung thư hệ tiêu hóa</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-shield-alt text-success me-2"></i> Gói tầm soát ung thư phổi</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-shield-alt text-success me-2"></i> Gói tầm soát nguy cơ đột quỵ – cơ bản</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-shield-alt text-success me-2"></i> Gói tầm soát nguy cơ đột quỵ – nâng cao</a></li>
                                </div>
                            </div>
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="chuyenkhoa.php">Chuyên khoa</a></li>
                    <li class="nav-item"><a class="nav-link" href="gtbacsi.php">Bác sĩ</a></li>
                    <li class="nav-item"><a class="nav-link" href="gioithieu.php">Về Chúng Tôi</a></li>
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

    <!-- BANNER TIÊU ĐỀ TRANG -->
    <div class="page-banner">
        <div class="container">
            <h1 class="fw-bold text-uppercase">Dịch Vụ & Gói Khám Sức Khỏe</h1>
            <p class="text-white-50 mb-0">Lựa chọn các gói tầm soát và chăm sóc y tế toàn diện chuẩn quốc tế tại Diamond</p>
        </div>
    </div>

    <!-- NỘI DUNG CHÍNH CÁC GÓI KHÁM -->
    <div class="container my-5">
        <div class="row mb-4">
            <div class="col-12 text-center mb-5">
                <span class="badge bg-light text-primary border px-3 py-2 rounded-pill fw-bold mb-2">DANH MỤC NỔI BẬT</span>
                <h2 class="fw-bold text-uppercase" style="color: var(--primary-color);">Các Gói Khám Tầm Soát Toàn Diện</h2>
                <p class="text-muted">Được thiết kế khoa học phù hợp với từng độ tuổi và nhu cầu bảo vệ sức khỏe chuyên sâu.</p>
                <div class="mx-auto" style="width: 60px; height: 3px; background-color: var(--accent-color); border-radius: 2px;"></div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Gói 1 -->
            <div class="col-md-4" id="goi-co-ban">
                <div class="service-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="mb-3 text-primary"><i class="fas fa-stethoscope fa-3x"></i></div>
                        <h4 class="fw-bold text-dark">Gói Khám Sức Khỏe Tổng Quát – Cơ Bản 1</h4>
                        <p class="text-muted small">Phù hợp cho kiểm tra sức khỏe định kỳ hằng năm, đánh giá chức năng các cơ quan chính.</p>
                        <ul class="list-unstyled text-secondary small mb-4">
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Khám nội tổng quát</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Xét nghiệm máu & nước tiểu</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Chụp X-quang phổi thẳng</li>
                        </ul>
                    </div>
                  
                </div>
            </div>

            <!-- Gói 2 -->
            <div class="col-md-4" id="goi-nang-cao">
                <div class="service-card p-4 h-100 d-flex flex-column justify-content-between border-top border-4 border-primary">
                    <div>
                        <div class="mb-3 text-info"><i class="fas fa-heartbeat fa-3x"></i></div>
                        <h4 class="fw-bold text-dark">Gói Khám Tổng Quát – Nâng Cao</h4>
                        <p class="text-muted small">Tầm soát sâu hơn các bệnh lý mạn tính, tim mạch, siêu âm bụng tổng quát và tuyến giáp.</p>
                        <ul class="list-unstyled text-secondary small mb-4">
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Đầy đủ danh mục cơ bản</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Siêu âm ổ bụng tổng quát & tuyến giáp</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Điện tâm đồ (ECG)</li>
                        </ul>
                    </div>
                   
                </div>
            </div>

            <!-- Gói 3 -->
            <div class="col-md-4" id="goi-vip">
                <div class="service-card p-4 h-100 d-flex flex-column justify-content-between bg-light shadow">
                    <div>
                        <span class="badge bg-warning text-dark mb-2 fw-bold">ĐẶC QUYỀN VIP</span>
                        <div class="mb-3 text-warning"><i class="fas fa-crown fa-3x"></i></div>
                        <h4 class="fw-bold text-dark">Gói Khám Sức Khỏe Tổng Quát – VIP</h4>
                        <p class="text-muted small">Dịch vụ y tế cao cấp, tầm soát toàn diện ung thư sớm và các chỉ số vi chất quan trọng.</p>
                        <ul class="list-unstyled text-secondary small mb-4">
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Tầm soát đa dạng các loại ung thư sớm</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Chụp cộng hưởng từ / Cắt lớp vi tính hiện đại</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Phục vụ riêng, bác sĩ chuyên gia đầu ngành tư vấn</li>
                        </ul>
                    </div>
                  
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER CHUYÊN NGHIỆP -->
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