<?php
session_start();
include_once("../../control/c_qlphkh.php");
$p = new C_qlphkh();

if (isset($_REQUEST["dangxuat"])) {
    session_destroy();
    echo "<script>window.location.href='../../index.php';</script>";
    exit();
}

// Lấy dữ liệu bác sĩ từ CSDL
$danh_sach_bac_si = [];
$ds_bs = $p->get_danhsachbacsi_trangchu();
if ($ds_bs && $ds_bs->num_rows > 0) {
    while ($row = $ds_bs->fetch_assoc()) {
        $danh_sach_bac_si[] = $row;
    }
}

// Nếu CSDL chưa có dữ liệu, sử dụng dữ liệu mẫu chuyên nghiệp để hiển thị
if (empty($danh_sach_bac_si)) {
    $danh_sach_bac_si = [
        [
            'ho_ten' => 'BS. CKII. Nguyễn Minh Tuấn',
            'ten_khoa' => 'Khoa Nội Tổng Hợp',
            'hoc_vi' => 'Bác sĩ Chuyên khoa II',
            'kinh_nghiem' => 14,
            'hinh_anh' => '../../image/1.png',
            'mo_ta' => 'Nguyên Trưởng khoa Nội Tổng hợp với hơn 14 năm kinh nghiệm chẩn đoán và điều trị các bệnh lý tim mạch, tiêu hóa và nội tiết.'
        ],
        [
            'ho_ten' => 'ThS. BS. Trần Thị Thu Hà',
            'ten_khoa' => 'Khoa Nhi',
            'hoc_vi' => 'Thạc sĩ Bác sĩ',
            'kinh_nghiem' => 9,
            'hinh_anh' => '../../image/1.png',
            'mo_ta' => 'Chuyên sâu khám và điều trị các bệnh lý hô hấp, dinh dưỡng và theo dõi phát triển toàn diện cho trẻ sơ sinh & trẻ nhỏ.'
        ],
        [
            'ho_ten' => 'BS. CKI. Lê Hoàng Nam',
            'ten_khoa' => 'Khoa Tai Mũi Họng',
            'hoc_vi' => 'Bác sĩ Chuyên khoa I',
            'kinh_nghiem' => 7,
            'hinh_anh' => '../../image/1.png',
            'mo_ta' => 'Thành thạo kỹ thuật nội soi chẩn đoán sớm và điều trị dứt điểm viêm xoang, viêm tai giữa và các bệnh lý thanh quản.'
        ],
        [
            'ho_ten' => 'ThS. BS. Phạm Ngọc Linh',
            'ten_khoa' => 'Xét Nghiệm',
            'hoc_vi' => 'Thạc sĩ Bác sĩ',
            'kinh_nghiem' => 8,
            'hinh_anh' => '../../image/1.png',
            'mo_ta' => 'Phụ trách kiểm soát chất lượng xét nghiệm sinh hóa, huyết học và miễn dịch với độ chính xác tiêu chuẩn quốc tế.'
        ],
        [
            'ho_ten' => 'BS. CKI. Đặng Quốc Bảo',
            'ten_khoa' => 'Khoa Răng Hàm Mặt',
            'hoc_vi' => 'Bác sĩ Chuyên khoa I',
            'kinh_nghiem' => 11,
            'hinh_anh' => '../../image/1.png',
            'mo_ta' => 'Chuyên gia phục hình răng sứ thẩm mỹ, cấy ghép Implant và điều trị nha chu không đau bằng công nghệ hiện đại.'
        ],
        [
            'ho_ten' => 'ThS. BS. Võ Thanh Thảo',
            'ten_khoa' => 'Khoa Mắt',
            'hoc_vi' => 'Thạc sĩ Bác sĩ',
            'kinh_nghiem' => 6,
            'hinh_anh' => '../../image/1.png',
            'mo_ta' => 'Chuyên khám tật khúc xạ, điều trị khô mắt, viêm kết mạc và tầm soát bệnh lý võng mạc ở người cao tuổi.'
        ]
    ];
}

// Lấy danh sách chuyên khoa duy nhất để tạo bộ lọc
$ds_chuyen_khoa = array_unique(array_filter(array_map(function ($item) {
    return !empty($item['ten_khoa']) ? trim($item['ten_khoa']) : 'Chuyên khoa Đa khoa';
}, $danh_sach_bac_si)));
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đội Ngũ Bác Sĩ - Phòng Khám Đa Khoa Diamond</title>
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
        .main-navbar .nav-link:hover, .main-navbar .nav-link.active {
            color: var(--primary-color) !important;
        }

        /* Hero Banner Chuyên Nghiệp */
        .hero-section {
            background: linear-gradient(125deg, var(--dark-bg) 0%, var(--primary-color) 65%, #14749b 100%);
            color: #fff;
            padding: 60px 0 80px 0;
            position: relative;
            overflow: hidden;
        }
        .hero-section::after {
            content: "";
            position: absolute;
            right: -80px;
            bottom: -80px;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: rgba(1, 186, 239, 0.12);
        }

        /* Stats Box nổi trên Hero */
        .stats-wrapper {
            margin-top: -45px;
            position: relative;
            z-index: 10;
        }
        .stat-card {
            background: #fff;
            border-radius: 14px;
            padding: 22px 20px;
            box-shadow: 0 10px 30px rgba(11, 79, 108, 0.08);
            border-bottom: 4px solid var(--secondary-color);
            height: 100%;
        }

        /* Thanh tìm kiếm & lọc khoa */
        .filter-bar {
            background: #fff;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
        }
        .filter-btn {
            border: 1px solid #dce6ec;
            background: #fff;
            color: #495057;
            font-weight: 600;
            font-size: 13px;
            padding: 7px 16px;
            border-radius: 50px;
            transition: all 0.2s;
        }
        .filter-btn:hover, .filter-btn.active {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: #fff;
        }

        /* Thẻ Bác Sĩ */
        .doctor-card {
            border: none;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 6px 20px rgba(11, 79, 108, 0.06);
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
        }
        .doctor-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 16px 35px rgba(11, 79, 108, 0.14);
        }
        .doctor-card-top {
            height: 75px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        }
        .doctor-avatar-wrap {
            margin-top: -55px;
            position: relative;
            display: inline-block;
        }
        .doctor-avatar {
            width: 115px;
            height: 115px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.12);
            background-color: #fff;
        }
        .exp-badge {
            position: absolute;
            bottom: 2px;
            right: -8px;
            background: var(--accent-color);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }
        .khoa-tag {
            background-color: var(--primary-light);
            color: var(--primary-color);
            font-weight: 700;
            font-size: 12px;
            padding: 5px 14px;
            border-radius: 50px;
            display: inline-block;
        }
        .doctor-desc {
            font-size: 13.5px;
            color: #6c757d;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 60px;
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
                <span class="me-3"><i class="far fa-clock text-info me-1"></i> Thứ 2 - Chủ Nhật: 07:30 - 20:00</span>
                <span><i class="fas fa-globe me-1"></i> VN</span>
            </div>
        </div>
    </div>

    <!-- MAIN NAVBAR -->
    <nav class="navbar navbar-expand-lg main-navbar sticky-top">
        <div class="container">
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
                    <li class="nav-item"><a class="nav-link" href="dichvu.php">Dịch vụ & Gói khám</a></li>
                    <li class="nav-item"><a class="nav-link" href="chuyenkhoa.php">Chuyên khoa</a></li>
                    <li class="nav-item"><a class="nav-link active" href="gtbacsi.php">Bác sĩ</a></li>
                    <li class="nav-item"><a class="nav-link" href="gioithieu.php">Về chúng tôi</a></li>
                </ul>
            </div>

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

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3">
                        <i class="fas fa-award me-1"></i> ĐỘI NGŨ CHUYÊN GIA Y TẾ HÀNG ĐẦU
                    </span>
                    <h1 class="display-5 fw-bold mb-3">Y Bác Sĩ Tận Tâm – Vững Vàng Chuyên Môn</h1>
                    <p class="lead text-white-50 mb-0" style="max-width: 650px;">
                        Phòng khám Đa khoa Diamond quy tụ đội ngũ Thạc sĩ, Bác sĩ Chuyên khoa I, Chuyên khoa II giàu kinh nghiệm từ các bệnh viện tuyến đầu, luôn đặt sức khỏe và sự an tâm của người bệnh làm trọng tâm.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- THỐNG KÊ NỔI BẬT -->
    <div class="container stats-wrapper mb-5">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="stat-card text-center">
                    <h3 class="fw-bold mb-1" style="color: var(--primary-color);">100%</h3>
                    <p class="text-muted small fw-semibold mb-0">Bác sĩ có chứng chỉ hành nghề</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card text-center">
                    <h3 class="fw-bold mb-1" style="color: var(--primary-color);">10+ Năm</h3>
                    <p class="text-muted small fw-semibold mb-0">Kinh nghiệm lâm sàng trung bình</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card text-center">
                    <h3 class="fw-bold mb-1" style="color: var(--primary-color);"><?php echo count($ds_chuyen_khoa); ?>+</h3>
                    <p class="text-muted small fw-semibold mb-0">Chuyên khoa mũi nhọn</p>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card text-center">
                    <h3 class="fw-bold mb-1" style="color: var(--primary-color);">98.5%</h3>
                    <p class="text-muted small fw-semibold mb-0">Bệnh nhân hài lòng dịch vụ</p>
                </div>
            </div>
        </div>
    </div>

    <!-- NỘI DUNG CHÍNH: BỘ LỌC & DANH SÁCH BÁC SĨ -->
    <div class="container mb-5">
        <!-- Thanh tìm kiếm & lọc chuyên khoa -->
        <div class="filter-bar mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-lg-8">
                    <div class="d-flex flex-wrap gap-2" id="khoaFilterGroup">
                        <button type="button" class="filter-btn active" data-khoa="all">Tất cả chuyên khoa</button>
                        <?php foreach ($ds_chuyen_khoa as $khoa): ?>
                            <button type="button" class="filter-btn" data-khoa="<?php echo htmlspecialchars($khoa); ?>">
                                <?php echo htmlspecialchars($khoa); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" id="searchDoctorInput" class="form-control bg-light border-start-0" placeholder="Tìm theo tên bác sĩ...">
                    </div>
                </div>
            </div>
        </div>

        <!-- Lưới thẻ Bác sĩ -->
        <div class="row g-4" id="doctorListContainer">
            <?php foreach ($danh_sach_bac_si as $index => $bs): 
                $hinh_anh = !empty($bs['hinh_anh']) ? trim($bs['hinh_anh']) : '../../image/1.png';
                if (strpos($hinh_anh, 'http') !== 0 && strpos($hinh_anh, '../../') !== 0 && strpos($hinh_anh, '/') !== 0) {
                    $hinh_anh = '../../' . $hinh_anh;
                }
                $ho_ten = $bs['ho_ten'] ?? 'Bác sĩ Diamond';
                $ten_khoa = !empty($bs['ten_khoa']) ? trim($bs['ten_khoa']) : 'Chuyên khoa Đa khoa';
                $hoc_vi = !empty($bs['hoc_vi']) ? $bs['hoc_vi'] : 'Bác sĩ chuyên khoa';
                $kinh_nghiem = !empty($bs['kinh_nghiem']) ? $bs['kinh_nghiem'] . ' năm KN' : 'Giàu kinh nghiệm';
                $mo_ta = !empty($bs['mo_ta']) ? $bs['mo_ta'] : 'Chuyên khám, tư vấn và điều trị chuyên sâu với phác đồ cá nhân hóa, tận tâm đồng hành cùng sức khỏe người bệnh.';
                $link_dat_lich = (isset($_SESSION["dn"]) && $_SESSION["dn"] == 1) ? '../../dashboard_benhnhan.php' : '../../index.php?dangnhap';
            ?>
            <div class="col-md-6 col-lg-4 doctor-item" data-khoa="<?php echo htmlspecialchars($ten_khoa); ?>" data-name="<?php echo htmlspecialchars(mb_strtolower($ho_ten, 'UTF-8')); ?>">
                <div class="card doctor-card h-100 text-center">
                    <div class="doctor-card-top"></div>
                    <div class="card-body pt-0 px-4 pb-4 d-flex flex-column justify-content-between">
                        <div>
                            <div class="doctor-avatar-wrap mb-3">
                                <img src="<?php echo htmlspecialchars($hinh_anh); ?>" alt="<?php echo htmlspecialchars($ho_ten); ?>" class="doctor-avatar" onerror="this.src='../../image/1.png';">
                                <span class="exp-badge"><i class="fas fa-briefcase-medical me-1"></i><?php echo htmlspecialchars($kinh_nghiem); ?></span>
                            </div>

                            <div class="mb-2">
                                <span class="khoa-tag"><?php echo htmlspecialchars($ten_khoa); ?></span>
                            </div>

                            <h5 class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($ho_ten); ?></h5>
                            <p class="text-muted small fw-semibold mb-3">
                                <i class="fas fa-graduation-cap text-info me-1"></i> <?php echo htmlspecialchars($hoc_vi); ?>
                            </p>

                            <p class="doctor-desc mb-4"><?php echo htmlspecialchars($mo_ta); ?></p>
                        </div>

                        <div class="d-flex gap-2 justify-content-center pt-2 border-top">
                            <button type="button" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold border" data-bs-toggle="modal" data-bs-target="#modalDoctor<?php echo $index; ?>">
                                <i class="fas fa-id-card me-1"></i> Hồ sơ
                            </button>
                            <a href="<?php echo $link_dat_lich; ?>" class="btn btn-custom-primary btn-sm rounded-pill px-3 shadow-sm">
                                <i class="fas fa-calendar-check me-1"></i> Đặt lịch khám
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Xem Chi Tiết Hồ Sơ Bác Sĩ -->
            <div class="modal fade" id="modalDoctor<?php echo $index; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg rounded-4">
                        <div class="modal-header text-white border-0" style="background: linear-gradient(135deg, var(--primary-color), var(--dark-bg));">
                            <h5 class="modal-title fw-bold"><i class="fas fa-user-md me-2"></i>Thông Tin Chuyên Gia</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <img src="<?php echo htmlspecialchars($hinh_anh); ?>" alt="Avatar" class="rounded-circle me-3 border border-3 border-info" style="width: 85px; height: 85px; object-fit: cover;" onerror="this.src='../../image/1.png';">
                                <div>
                                    <span class="khoa-tag mb-1"><?php echo htmlspecialchars($ten_khoa); ?></span>
                                    <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($ho_ten); ?></h5>
                                    <p class="text-muted small mb-0"><?php echo htmlspecialchars($hoc_vi); ?> • <?php echo htmlspecialchars($kinh_nghiem); ?></p>
                                </div>
                            </div>
                            <h6 class="fw-bold text-uppercase small text-secondary mb-2">Giới thiệu chuyên môn</h6>
                            <p class="text-secondary small mb-3"><?php echo htmlspecialchars($mo_ta); ?></p>
                            <div class="bg-light p-3 rounded-3 small">
                                <div class="mb-1"><i class="fas fa-check-circle text-success me-2"></i>Lịch khám: Thứ 2 – Thứ 7 (Sáng: 08:30 - 11:30 | Chiều: 14:00 - 16:30)</div>
                                <div><i class="fas fa-hospital text-primary me-2"></i>Địa điểm: Phòng khám Đa khoa Diamond – TP. Hồ Chí Minh</div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Đóng</button>
                            <a href="<?php echo $link_dat_lich; ?>" class="btn btn-custom-primary btn-sm rounded-pill px-4">
                                <i class="fas fa-calendar-alt me-1"></i> Đặt lịch ngay
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Thông báo khi không tìm thấy bác sĩ phù hợp -->
        <div id="emptyFilterResult" class="text-center py-5 d-none">
            <i class="fas fa-user-md fa-3x text-muted mb-3 opacity-50"></i>
            <h5 class="text-muted">Không tìm thấy bác sĩ phù hợp với tiêu chí tìm kiếm.</h5>
        </div>
    </div>

    <!-- CALL TO ACTION BANNER -->
    <div class="container mb-5">
        <div class="p-4 p-md-5 rounded-4 text-white d-flex flex-column flex-md-row align-items-center justify-content-between shadow" style="background: linear-gradient(135deg, var(--primary-color), var(--dark-bg));">
            <div class="mb-3 mb-md-0">
                <h4 class="fw-bold mb-1">Cần tư vấn chọn bác sĩ phù hợp với triệu chứng?</h4>
                <p class="text-white-50 mb-0 small">Đặt lịch hẹn trực tuyến nhanh chóng để không phải chờ đợi tại quầy tiếp nhận.</p>
            </div>
            <a href="../../index.php?dangnhap" class="btn btn-warning fw-bold px-4 py-2 rounded-pill shadow-sm">
                <i class="fas fa-calendar-plus me-1"></i> Đặt Lịch Hẹn Ngay
            </a>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-dark text-white pt-5 pb-3 border-top">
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

    <!-- Script lọc chuyên khoa & tìm kiếm trực tiếp -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const filterButtons = document.querySelectorAll(".filter-btn");
            const searchInput = document.getElementById("searchDoctorInput");
            const doctorItems = document.querySelectorAll(".doctor-item");
            const emptyMessage = document.getElementById("emptyFilterResult");

            let selectedKhoa = "all";

            function filterDoctors() {
                const keyword = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;

                doctorItems.forEach(item => {
                    const itemKhoa = item.getAttribute("data-khoa");
                    const itemName = item.getAttribute("data-name");

                    const matchKhoa = (selectedKhoa === "all" || itemKhoa === selectedKhoa);
                    const matchName = itemName.includes(keyword);

                    if (matchKhoa && matchName) {
                        item.classList.remove("d-none");
                        visibleCount++;
                    } else {
                        item.classList.add("d-none");
                    }
                });

                if (visibleCount === 0) {
                    emptyMessage.classList.remove("d-none");
                } else {
                    emptyMessage.classList.add("d-none");
                }
            }

            filterButtons.forEach(btn => {
                btn.addEventListener("click", function () {
                    filterButtons.forEach(b => b.classList.remove("active"));
                    this.classList.add("active");
                    selectedKhoa = this.getAttribute("data-khoa");
                    filterDoctors();
                });
            });

            searchInput.addEventListener("input", filterDoctors);
        });
    </script>
</body>
</html>