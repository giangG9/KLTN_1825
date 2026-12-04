<?php
session_start();
include_once("control/c_qlphkh.php");
$p = new C_qlphkh();

if (isset($_REQUEST["dangxuat"])) {
    session_destroy();
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

// Xử lý chuyển hướng nhanh từ thanh đặt lịch nhanh trên trang chủ
if (isset($_POST["quick_book"])) {
    $_SESSION["quick_khoa"] = $_POST["khoa_id"] ?? "";
    $_SESSION["quick_ngay"] = $_POST["ngay_kham"] ?? "";
    if (isset($_SESSION["dn"]) && $_SESSION["dn"] == 1 && ($_SESSION["vaitro"] ?? "") === "bệnh nhân") {
        echo "<script>window.location.href='dashboard_benhnhan.php';</script>";
    } else {
        echo "<script>window.location.href='index.php?dangnhap';</script>";
    }
    exit();
}

$is_home_landing = !isset($_REQUEST["dangnhap"])
    && !isset($_REQUEST["dangky"])
    && !(isset($_SESSION["dn"]) && $_SESSION["dn"] == 1);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phòng Khám Đa Khoa Diamond - Chăm Sóc Sức Khỏe Toàn Diện</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #0b4f6c;
            --primary-light: #e6f4f8;
            --secondary-color: #01baef;
            --accent-color: #f79256;
            --dark-bg: #04293a;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f9;
            color: #2c3e50;
        }

        /* Top Bar */
        .top-bar {
            background-color: var(--dark-bg);
            color: #fff;
            font-size: 13px;
            padding: 8px 0;
        }
        .top-bar a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            transition: color 0.2s;
        }
        .top-bar a:hover {
            color: var(--secondary-color);
        }

        /* Main Navbar */
        .main-navbar {
            background-color: #fff !important;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.06);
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

        /* Mega Dropdown */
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

        /* Hero Banner */
        .hero-section {
            background: linear-gradient(125deg, var(--dark-bg) 0%, var(--primary-color) 62%, #13749c 100%);
            color: #fff;
            padding: 64px 0 92px 0;
            position: relative;
            overflow: hidden;
        }
        .hero-section::after {
            content: "";
            position: absolute;
            right: -90px;
            bottom: -90px;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            background: rgba(1, 186, 239, 0.12);
        }
        .hero-highlight-box {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 20px;
            padding: 28px;
        }

        /* Quick Booking Bar */
        .quick-book-wrapper {
            margin-top: -50px;
            position: relative;
            z-index: 15;
        }
        .quick-book-card {
            background: #fff;
            border-radius: 16px;
            padding: 22px 24px;
            box-shadow: 0 12px 32px rgba(11, 79, 108, 0.12);
            border-top: 4px solid var(--secondary-color);
        }

        /* Section Cards */
        .info-card, .doctor-card, .package-card {
            background: #fff;
            border: none !important;
            border-radius: 16px;
            box-shadow: 0 6px 22px rgba(11, 79, 108, 0.06);
            transition: all 0.3s ease;
        }
        .info-card:hover, .doctor-card:hover, .package-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 32px rgba(11, 79, 108, 0.14) !important;
        }

        .icon-circle {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: var(--primary-light);
            color: var(--primary-color);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .step-badge {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--primary-color);
            color: #fff;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }

        .section-heading {
            color: var(--primary-color);
            font-weight: 800;
            letter-spacing: -0.3px;
        }
        .section-divider {
            width: 64px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            border-radius: 4px;
        }

        .btn-custom-primary {
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn-custom-primary:hover {
            background-color: #08384d;
            color: #fff;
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
                <span class="me-3"><i class="far fa-clock text-info me-1"></i> Sáng: 08:30 - 11:30 | Chiều: 14:00 - 16:30</span>
                <span><i class="fas fa-globe me-1"></i> VN</span>
            </div>
        </div>
    </div>

    <!-- MAIN NAVBAR -->
    <nav class="navbar navbar-expand-lg main-navbar sticky-top">
        <div class="container">
            <a href="index.php" class="navbar-brand d-flex align-items-center text-decoration-none">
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
                    <li class="nav-item"><a class="nav-link active" href="index.php">Trang chủ</a></li>

                    <!-- Mega Menu Dịch vụ -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Dịch vụ & Gói khám
                        </a>
                        <ul class="dropdown-menu shadow-lg" style="width: 600px;">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6 class="dropdown-header text-uppercase fw-bold text-primary">Khám Tổng Quát</h6>
                                    <li><a class="dropdown-item" href="view/giaodien/dichvu.php#goi-co-ban"><i class="fas fa-check text-muted me-2"></i> Gói khám sức khỏe tổng quát – cơ bản 1</a></li>
                                    <li><a class="dropdown-item" href="view/giaodien/dichvu.php#goi-co-ban"><i class="fas fa-check text-muted me-2"></i> Gói khám sức khỏe tổng quát – cơ bản 2</a></li>
                                    <li><a class="dropdown-item" href="view/giaodien/dichvu.php#goi-nang-cao"><i class="fas fa-check text-muted me-2"></i> Gói khám sức khỏe tổng quát – nâng cao</a></li>
                                    <li><a class="dropdown-item" href="view/giaodien/dichvu.php#goi-vip"><i class="fas fa-check text-warning me-2"></i> Gói khám sức khỏe tổng quát – VIP</a></li>
                                </div>
                                <div class="col-md-6 border-start">
                                    <h6 class="dropdown-header text-uppercase fw-bold text-primary">Tầm Soát Chuyên Sâu</h6>
                                    <li><a class="dropdown-item" href="view/giaodien/dichvu.php"><i class="fas fa-shield-alt text-success me-2"></i> Tầm soát bệnh lý Cơ – Xương – Khớp</a></li>
                                    <li><a class="dropdown-item" href="view/giaodien/dichvu.php"><i class="fas fa-shield-alt text-success me-2"></i> Tầm soát bệnh lý Gan – Mật – Tụy</a></li>
                                    <li><a class="dropdown-item" href="view/giaodien/dichvu.php"><i class="fas fa-shield-alt text-success me-2"></i> Tầm soát ung thư tổng quát</a></li>
                                    <li><a class="dropdown-item" href="view/giaodien/dichvu.php"><i class="fas fa-shield-alt text-success me-2"></i> Tầm soát nguy cơ đột quỵ</a></li>
                                </div>
                            </div>
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="view/giaodien/chuyenkhoa.php">Chuyên khoa</a></li>
                    <li class="nav-item"><a class="nav-link" href="view/giaodien/gtbacsi.php">Bác sĩ</a></li>
                    <li class="nav-item"><a class="nav-link" href="view/giaodien/gioithieu.php">Về chúng tôi</a></li>
                </ul>
            </div>

            <!-- Khu vực tài khoản -->
            <div class="d-flex align-items-center">
                <?php if (isset($_SESSION["dn"]) && $_SESSION["dn"] == 1): ?>
                    <span class="badge bg-success px-3 py-2 fw-semibold me-2">Xin chào, <?php echo htmlspecialchars($_SESSION["ho_ten"]); ?></span>
                    <a class="btn btn-outline-danger btn-sm px-3 fw-bold rounded-pill" href="index.php?dangxuat"><i class="fas fa-sign-out-alt me-1"></i> Đăng xuất</a>
                <?php else: ?>
                    <a class="btn btn-outline-primary btn-sm px-3 rounded-pill fw-semibold me-2" style="border-color: var(--primary-color); color: var(--primary-color);" href="index.php?dangnhap">Đăng Nhập</a>
                    <a class="btn btn-custom-primary btn-sm px-4 rounded-pill shadow-sm" href="index.php?dangky">Đăng Ký</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <?php
    if (isset($_REQUEST["dangnhap"])) {
        echo '<div class="container my-5">';
        include_once("view/dangnhap/index.php");
        echo '</div>';
    } elseif (isset($_REQUEST["dangky"])) {
        echo '<div class="container my-5">';
        include_once("view/dangky/index.php");
        echo '</div>';
    } elseif (isset($_SESSION["dn"]) && $_SESSION["dn"] == 1) {
        $vaitro = $_SESSION["vaitro"] ?? '';
        if ($vaitro == 'admin') echo "<script>window.location.href='dashboard_admin.php';</script>";
        elseif ($vaitro == 'bác sĩ') echo "<script>window.location.href='dashboard_bacsi.php';</script>";
        elseif ($vaitro == 'thu ngân') echo "<script>window.location.href='dashboard_thungan.php';</script>";
        elseif ($vaitro == 'bệnh nhân') echo "<script>window.location.href='dashboard_benhnhan.php';</script>";
    } else {
    ?>

    <!-- 1. HERO BANNER -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3">
                        <i class="fas fa-shield-alt me-1"></i> HỆ THỐNG Y TẾ ĐA KHOA CHUẨN MỰC
                    </span>
                    <h1 class="display-5 fw-bold mb-3">Chăm Sóc Sức Khỏe Chủ Động – Chẩn Đoán Chính Xác</h1>
                    <p class="lead text-white-50 mb-4">
                        Phòng khám Đa khoa Diamond kết nối quy trình khám lâm sàng, xét nghiệm cận lâm sàng, hỗ trợ BHYT và quản lý hồ sơ sức khỏe trực tuyến nhanh chóng, minh bạch.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="index.php?dangnhap" class="btn btn-warning text-dark btn-lg px-4 rounded-pill fw-bold shadow-sm">
                            <i class="fas fa-calendar-check me-2"></i> Đặt Lịch Khám Ngay
                        </a>
                        <a href="view/giaodien/dichvu.php" class="btn btn-outline-light btn-lg px-4 rounded-pill fw-semibold">
                            <i class="fas fa-notes-medical me-2"></i> Khám Phá Gói Khám
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hero-highlight-box">
                        <h5 class="fw-bold mb-3"><i class="fas fa-star text-warning me-2"></i>Điểm Mạnh Tại Diamond</h5>
                        <ul class="list-unstyled mb-4 small">
                            <li class="mb-2"><i class="fas fa-check-circle text-info me-2"></i> Đội ngũ bác sĩ chuyên khoa giàu kinh nghiệm lâm sàng</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-info me-2"></i> Xét nghiệm huyết học, sinh hóa & nước tiểu nhanh gọn</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-info me-2"></i> Áp dụng quyền lợi BHYT và thanh toán linh hoạt</li>
                            <li><i class="fas fa-check-circle text-info me-2"></i> Theo dõi lịch sử khám & đơn thuốc rõ ràng</li>
                        </ul>
                        <div class="row text-center pt-3 border-top border-light border-opacity-25">
                            <div class="col-4">
                                <div class="fs-5 fw-bold text-warning">10+</div>
                                <div class="small text-white-50">Chuyên khoa</div>
                            </div>
                            <div class="col-4">
                                <div class="fs-5 fw-bold text-warning">2 Ca/Ngày</div>
                                <div class="small text-white-50">Sáng & Chiều</div>
                            </div>
                            <div class="col-4">
                                <div class="fs-5 fw-bold text-warning">98.5%</div>
                                <div class="small text-white-50">Hài lòng</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="container my-5">
        <div class="text-center mb-5">
            <h2 class="section-heading text-uppercase">Dịch Vụ & Chuyên Khoa Trọng Tâm</h2>
            <p class="text-muted mb-2">Giải pháp chăm sóc sức khỏe toàn diện từ tầm soát định kỳ đến điều trị chuyên khoa</p>
            <div class="section-divider mx-auto"></div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card package-card h-100 p-4">
                    <div class="icon-circle mb-3"><i class="fas fa-user-shield"></i></div>
                    <h5 class="fw-bold">Khám Sức Khỏe Tổng Quát</h5>
                    <p class="text-muted small">Đánh giá toàn diện chức năng cơ quan, phát hiện sớm các yếu tố nguy cơ để chủ động phòng ngừa bệnh lý.</p>
                    <ul class="list-unstyled small text-secondary mb-4">
                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Gói Cơ bản 1, Cơ bản 2, Nâng cao & VIP</li>
                        <li><i class="fas fa-check text-success me-2"></i>Tư vấn kết quả trực tiếp cùng bác sĩ</li>
                    </ul>
                    <a href="view/giaodien/dichvu.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold mt-auto align-self-start" style="border-color: var(--primary-color); color: var(--primary-color);">
                        Xem chi tiết gói <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card package-card h-100 p-4">
                    <div class="icon-circle mb-3"><i class="fas fa-vials"></i></div>
                    <h5 class="fw-bold">Xét Nghiệm & Cận Lâm Sàng</h5>
                    <p class="text-muted small">Hỗ trợ xét nghiệm máu, sinh hóa và nước tiểu phục vụ chẩn đoán chính xác và theo dõi hiệu quả điều trị.</p>
                    <ul class="list-unstyled small text-secondary mb-4">
                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Quy trình lấy mẫu & trả kết quả đồng bộ</li>
                        <li><i class="fas fa-check text-success me-2"></i>Chỉ định linh hoạt theo từng chuyên khoa</li>
                    </ul>
                    <a href="view/giaodien/chuyenkhoa.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold mt-auto align-self-start" style="border-color: var(--primary-color); color: var(--primary-color);">
                        Xem chuyên khoa <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card package-card h-100 p-4">
                    <div class="icon-circle mb-3"><i class="fas fa-heartbeat"></i></div>
                    <h5 class="fw-bold">Khám Chuyên Khoa Sâu</h5>
                    <p class="text-muted small">Tiếp nhận Nội tổng hợp, Nhi, Tai Mũi Họng, Răng Hàm Mặt, Mắt và các chuyên khoa liên kết theo ca làm việc.</p>
                    <ul class="list-unstyled small text-secondary mb-4">
                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Ca Sáng (08:30–11:30) & Ca Chiều (14:00–16:30)</li>
                        <li><i class="fas fa-check text-success me-2"></i>Kê đơn điện tử & hẹn tái khám rõ ràng</li>
                    </ul>
                    <a href="view/giaodien/gtbacsi.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold mt-auto align-self-start" style="border-color: var(--primary-color); color: var(--primary-color);">
                        Đội ngũ bác sĩ <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. QUY TRÌNH KHÁM CHỮA BỆNH 4 BƯỚC -->
    <section class="container my-5">
        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm">
            <div class="text-center mb-4">
                <h3 class="section-heading">Quy Trình Khám Chữa Bệnh Tinh Gọn</h3>
                <p class="text-muted small mb-0">Tiết kiệm thời gian chờ đợi cho người bệnh ở mọi bước thăm khám</p>
            </div>
            <div class="row g-4 mt-2">
                <div class="col-6 col-md-3 text-center">
                    <div class="step-badge">1</div>
                    <h6 class="fw-bold">Đặt Lịch & Tiếp Nhận</h6>
                    <p class="text-muted small mb-0">Chọn chuyên khoa, khung giờ phù hợp và xác nhận thông tin.</p>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="step-badge">2</div>
                    <h6 class="fw-bold">Khám Lâm Sàng</h6>
                    <p class="text-muted small mb-0">Bác sĩ chuyên khoa thăm khám, đánh giá triệu chứng và chỉ định.</p>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="step-badge">3</div>
                    <h6 class="fw-bold">Xét Nghiệm & Thanh Toán</h6>
                    <p class="text-muted small mb-0">Thực hiện cận lâm sàng, áp dụng BHYT và thanh toán minh bạch.</p>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="step-badge">4</div>
                    <h6 class="fw-bold">Nhận Đơn & Tái Khám</h6>
                    <p class="text-muted small mb-0">Nhận phác đồ điều trị, hướng dẫn dùng thuốc và lịch theo dõi.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. ĐỘI NGŨ BÁC SĨ TỪ CSDL -->
    <section class="container my-5">
        <div class="text-center mb-5">
            <h2 class="section-heading text-uppercase">Đội Ngũ Bác Sĩ Chuyên Khoa</h2>
            <p class="text-muted mb-2">Quy tụ các chuyên gia y tế giàu kinh nghiệm từ hệ thống Phòng Khám Đa Khoa Diamond</p>
            <div class="section-divider mx-auto"></div>
        </div>

        <div class="row g-4">
            <?php
            $ds_bs = $p->get_danhsachbacsi_trangchu();
            if ($ds_bs && $ds_bs->num_rows > 0) {
                while ($bs = $ds_bs->fetch_assoc()) {
                    $hinh_anh = !empty($bs['hinh_anh']) ? trim($bs['hinh_anh']) : 'image/1.png';
                    $hoc_vi = !empty($bs['hoc_vi']) ? $bs['hoc_vi'] : 'Bác sĩ chuyên khoa';
                    $kinh_nghiem = !empty($bs['kinh_nghiem']) ? $bs['kinh_nghiem'] . ' năm kinh nghiệm' : 'Nhiều năm kinh nghiệm';
                    $ten_khoa = !empty($bs['ten_khoa']) ? $bs['ten_khoa'] : 'Chuyên khoa Đa khoa';

                    echo '
                    <div class="col-md-6 col-lg-4">
                        <div class="card doctor-card text-center p-3 h-100">
                            <div class="d-flex justify-content-center mt-2">
                                <img src="' . htmlspecialchars($hinh_anh) . '" alt="' . htmlspecialchars($bs['ho_ten']) . '" class="rounded-circle shadow-sm" style="width: 124px; height: 124px; object-fit: cover; border: 4px solid #e0f7fa;" onerror="this.src=\'image/1.png\';">
                            </div>
                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <h5 class="fw-bold text-dark mb-1">' . htmlspecialchars($bs['ho_ten']) . '</h5>
                                    <p class="fw-semibold small mb-2" style="color: var(--primary-color);">' . htmlspecialchars($ten_khoa) . '</p>
                                    <span class="badge bg-light text-secondary border mb-3 px-3 py-2 rounded-pill">' . htmlspecialchars($hoc_vi) . ' - ' . htmlspecialchars($kinh_nghiem) . '</span>
                                </div>
                                <div>
                                    <a href="index.php?dangnhap" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-bold shadow-sm" style="border-color: var(--primary-color); color: var(--primary-color);">
                                        <i class="fas fa-calendar-alt me-1"></i> Đặt lịch khám
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>';
                }
            } else {
                echo '<div class="col-12 text-center text-muted py-4"><p>Chưa có thông tin bác sĩ nào trong cơ sở dữ liệu.</p></div>';
            }
            ?>
        </div>
    </section>

    <!-- 6. CÂU HỎI THƯỜNG GẶP -->
    <section class="container my-5">
        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <span class="badge bg-info bg-opacity-15 text-primary px-3 py-2 rounded-pill fw-bold mb-2">HỖ TRỢ NGƯỜI BỆNH</span>
                <h3 class="section-heading mb-3">Giải Đáp Nhanh Trước Khi Đi Khám</h3>
                <p class="text-muted">Những thông tin quan trọng giúp bạn chuẩn bị tốt trước khi đến thăm khám tại Phòng Khám Đa Khoa Diamond.</p>
                <a href="view/giaodien/gioithieu.php" class="btn btn-custom-primary rounded-pill px-4">Tìm hiểu thêm về Diamond</a>
            </div>
            <div class="col-lg-7">
                <div class="accordion shadow-sm rounded-4 overflow-hidden" id="faqAccordion">
                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Phòng khám làm việc vào những khung giờ nào?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                Phòng khám tổ chức lịch khám theo ca làm việc: <strong>Ca Sáng (08:30 – 11:30)</strong> và <strong>Ca Chiều (14:00 – 16:30)</strong>. Bạn có thể đặt lịch trước để chủ động thời gian.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Khi đi xét nghiệm máu cần lưu ý gì?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                Với các xét nghiệm đường huyết, mỡ máu hoặc khám tổng quát buổi sáng, bạn nên nhịn ăn sáng (chỉ uống nước lọc) từ 8–10 tiếng trước khi lấy mẫu.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Tôi có thể xem lại lịch sử khám và đơn thuốc ở đâu?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                Sau khi đăng nhập tài khoản bệnh nhân, hệ thống sẽ chuyển đến khu vực cá nhân để bạn theo dõi lịch hẹn, kết quả xét nghiệm và đơn thuốc.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php } ?>

    <!-- FOOTER -->
    <footer class="bg-dark text-white pt-5 pb-3 border-top mt-5">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3" style="color: #01baef;"><i class="fas fa-clinic-medical me-2"></i>Phòng Khám Đa Khoa Diamond</h5>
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