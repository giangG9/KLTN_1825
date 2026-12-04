<?php
session_start();
include_once("../../control/c_qlphkh.php");
$p = new C_qlphkh();

if (isset($_REQUEST["dangxuat"])) {
    session_destroy();
    echo "<script>window.location.href='../../index.php';</script>";
    exit();
}

// Lấy danh sách chuyên khoa từ CSDL nếu có phương thức get_ds_khoa()
$ds_khoa_db = [];
if (method_exists($p, 'get_ds_khoa')) {
    $res_khoa = $p->get_ds_khoa();
    if ($res_khoa && $res_khoa->num_rows > 0) {
        while ($k = $res_khoa->fetch_assoc()) {
            $ds_khoa_db[] = $k;
        }
    }
}

// Bộ dữ liệu chuyên khoa chuẩn (kết hợp dữ liệu từ CSDL nếu có)
$danh_sach_chuyen_khoa = [
    [
        'khoa_id' => 1,
        'ma_khoa' => 'K01',
        'ten_khoa' => 'Khoa Nội Tổng Hợp',
        'nhom' => 'lam_sang',
        'icon' => 'fa-heartbeat',
        'mo_ta' => 'Khám, chẩn đoán và điều trị toàn diện các bệnh lý nội khoa ở người lớn như tim mạch, huyết áp, tiểu đường, hô hấp và tiêu hóa.',
        'benh_ly' => ['Tăng huyết áp & Tim mạch', 'Đái tháo đường & Rối loạn mỡ máu', 'Viêm loét dạ dày - trào ngược', 'Bệnh lý hô hấp mạn tính'],
        'luu_y' => 'Mang theo toa thuốc cũ, sổ khám bệnh hoặc kết quả xét nghiệm gần nhất nếu có.'
    ],
    [
        'khoa_id' => 2,
        'ma_khoa' => 'K02',
        'ten_khoa' => 'Khoa Nhi',
        'nhom' => 'lam_sang',
        'icon' => 'fa-baby',
        'mo_ta' => 'Chăm sóc sức khỏe, tầm soát phát triển và điều trị nhẹ nhàng, an toàn các bệnh lý thường gặp ở trẻ sơ sinh, trẻ nhỏ và thanh thiếu niên.',
        'benh_ly' => ['Viêm đường hô hấp & Sốt virus ở trẻ', 'Rối loạn tiêu hóa & Biếng ăn', 'Tư vấn dinh dưỡng & Tăng trưởng', 'Theo dõi sức khỏe định kỳ'],
        'luu_y' => 'Mang theo sổ tiêm chủng, cân nặng hiện tại và danh sách thuốc bé đã sử dụng.'
    ],
    [
        'khoa_id' => 3,
        'ma_khoa' => 'K03',
        'ten_khoa' => 'Khoa Tai Mũi Họng',
        'nhom' => 'lam_sang',
        'icon' => 'fa-head-side-mask',
        'mo_ta' => 'Thăm khám và điều trị chuyên sâu các bệnh lý vùng tai, mũi, họng, xoang và thanh quản với quy trình nhẹ nhàng, hạn chế xâm lấn.',
        'benh_ly' => ['Viêm xoang cấp & mạn tính', 'Viêm amidan, viêm họng, khàn tiếng', 'Viêm tai giữa & Ù tai, giảm thính lực', 'Viêm mũi dị ứng thời tiết'],
        'luu_y' => 'Tránh uống nước đá hoặc đồ uống có gas ngay trước khi khám vùng họng.'
    ],
    [
        'khoa_id' => 4,
        'ma_khoa' => 'K04',
        'ten_khoa' => 'Xét Nghiệm',
        'nhom' => 'can_lam_sang',
        'icon' => 'fa-vials',
        'mo_ta' => 'Thực hiện các xét nghiệm huyết học, sinh hóa, miễn dịch và tổng phân tích nước tiểu hỗ trợ bác sĩ chẩn đoán chính xác và theo dõi điều trị.',
        'benh_ly' => ['Tổng phân tích tế bào máu', 'Sinh hóa máu (Gan, Thận, Đường huyết, Mỡ máu)', 'Tổng phân tích nước tiểu', 'Tầm soát các chỉ số sức khỏe cơ bản'],
        'luu_y' => 'Nên nhịn ăn sáng (chỉ uống nước lọc) từ 8–10 tiếng trước khi lấy máu xét nghiệm đường huyết và mỡ máu.'
    ],
    [
        'khoa_id' => 5,
        'ma_khoa' => 'K05',
        'ten_khoa' => 'Khoa Răng Hàm Mặt',
        'nhom' => 'lam_sang',
        'icon' => 'fa-tooth',
        'mo_ta' => 'Chăm sóc răng miệng toàn diện, điều trị bệnh lý nha chu, sâu răng, viêm nướu và tư vấn phục hình thẩm mỹ an toàn.',
        'benh_ly' => ['Cạo vôi răng & Điều trị viêm nha chu', 'Trám răng thẩm mỹ & Điều trị tủy', 'Nhổ răng khôn & Tiểu phẫu nha khoa', 'Tư vấn phục hình răng mất'],
        'luu_y' => 'Vệ sinh răng miệng sạch sẽ trước giờ khám và thông báo nếu có tiền sử dị ứng thuốc tê.'
    ],
    [
        'khoa_id' => 6,
        'ma_khoa' => 'K06',
        'ten_khoa' => 'Khoa Mắt',
        'nhom' => 'lam_sang',
        'icon' => 'fa-eye',
        'mo_ta' => 'Kiểm tra thị lực, đo khúc xạ và điều trị các bệnh lý mắt phổ biến, bảo vệ thị giác cho học sinh, nhân viên văn phòng và người lớn tuổi.',
        'benh_ly' => ['Cận thị, viễn thị, loạn thị', 'Hội chứng khô mắt & Mỏi mắt điều tiết', 'Viêm kết mạc, lẹo mắt', 'Tầm soát bệnh lý mắt do tuổi tác'],
        'luu_y' => 'Mang theo kính đang sử dụng và không tự ý nhỏ thuốc mắt lạ trước khi khám.'
    ],
    [
        'khoa_id' => 7,
        'ma_khoa' => 'K07',
        'ten_khoa' => 'Khoa Da Liễu',
        'nhom' => 'lam_sang',
        'icon' => 'fa-allergies',
        'mo_ta' => 'Chẩn đoán và xây dựng phác đồ chăm sóc, điều trị các bệnh lý về da, tóc và móng theo từng cơ địa.',
        'benh_ly' => ['Mụn trứng cá & Thâm sẹo sau mụn', 'Viêm da cơ địa, viêm da tiếp xúc, mề đay', 'Nấm da, nấm móng & Rụng tóc', 'Chăm sóc phục hồi làn da nhạy cảm'],
        'luu_y' => 'Hạn chế trang điểm đậm khi đến khám da mặt để bác sĩ quan sát tình trạng da rõ ràng.'
    ]
];

// Nếu trong CSDL có thêm khoa mới (khoa_id > 7), tự động bổ sung vào danh sách hiển thị
$existing_ids = array_column($danh_sach_chuyen_khoa, 'khoa_id');
foreach ($ds_khoa_db as $k_db) {
    if (!in_array((int)$k_db['khoa_id'], $existing_ids)) {
        $danh_sach_chuyen_khoa[] = [
            'khoa_id' => (int)$k_db['khoa_id'],
            'ma_khoa' => $k_db['ma_khoa'] ?? ('K' . str_pad($k_db['khoa_id'], 2, '0', STR_PAD_LEFT)),
            'ten_khoa' => $k_db['ten_khoa'] ?? 'Chuyên Khoa Mới',
            'nhom' => 'lam_sang',
            'icon' => 'fa-stethoscope',
            'mo_ta' => !empty($k_db['mo_ta']) ? $k_db['mo_ta'] : 'Khám, tư vấn và điều trị chuyên khoa tại Phòng khám Đa khoa Diamond.',
            'benh_ly' => ['Khám & tư vấn chuyên sâu', 'Chẩn đoán & theo dõi điều trị', 'Tầm soát sức khỏe định kỳ'],
            'luu_y' => 'Vui lòng mang theo giấy tờ tùy thân và hồ sơ khám bệnh (nếu có).'
        ];
    }
}

$link_dat_lich = (isset($_SESSION["dn"]) && $_SESSION["dn"] == 1) ? '../../dashboard_benhnhan.php' : '../../index.php?dangnhap';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chuyên Khoa - Phòng Khám Đa Khoa Diamond</title>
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

        /* Hero Section */
        .hero-section {
            background: linear-gradient(125deg, var(--dark-bg) 0%, var(--primary-color) 65%, #14749b 100%);
            color: #fff;
            padding: 58px 0 70px 0;
            position: relative;
            overflow: hidden;
        }
        .hero-section::after {
            content: "";
            position: absolute;
            right: -70px;
            top: -70px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(1, 186, 239, 0.12);
        }

        /* Filter Box */
        .filter-box {
            background: #fff;
            border-radius: 14px;
            padding: 20px;
            margin-top: -35px;
            position: relative;
            z-index: 10;
            box-shadow: 0 8px 25px rgba(11, 79, 108, 0.08);
        }
        .filter-pill {
            border: 1px solid #dce6ec;
            background: #fff;
            color: #495057;
            font-weight: 600;
            font-size: 13px;
            padding: 8px 16px;
            border-radius: 50px;
            transition: all 0.2s;
        }
        .filter-pill:hover, .filter-pill.active {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: #fff;
        }

        /* Specialty Card */
        .specialty-card {
            background: #fff;
            border: none;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(11, 79, 108, 0.06);
            transition: all 0.3s ease;
            overflow: hidden;
            border-top: 4px solid var(--primary-color);
        }
        .specialty-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 32px rgba(11, 79, 108, 0.14);
            border-top-color: var(--secondary-color);
        }
        .specialty-icon {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            background-color: var(--primary-light);
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }
        .code-badge {
            background-color: #f1f5f9;
            color: var(--primary-color);
            font-weight: 700;
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .symptom-list {
            list-style: none;
            padding-left: 0;
            margin-bottom: 0;
        }
        .symptom-list li {
            font-size: 13px;
            color: #475569;
            padding: 3px 0;
        }
        .symptom-list li i {
            color: var(--secondary-color);
            margin-right: 7px;
            font-size: 12px;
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
                    <li class="nav-item"><a class="nav-link active" href="chuyenkhoa.php">Chuyên khoa</a></li>
                    <li class="nav-item"><a class="nav-link" href="gtbacsi.php">Bác sĩ</a></li>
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
                        <i class="fas fa-hospital-alt me-1"></i> CHUYÊN KHOA ĐA DẠNG - CHẨN ĐOÁN CHÍNH XÁC
                    </span>
                    <h1 class="display-5 fw-bold mb-3">Hệ Thống Chuyên Khoa Y Tế</h1>
                    <p class="lead text-white-50 mb-0" style="max-width: 680px;">
                        Phòng khám Đa khoa Diamond tổ chức khoa học các chuyên khoa lâm sàng và cận lâm sàng, phối hợp chặt chẽ giữa đội ngũ bác sĩ chuyên khoa và trang thiết bị hỗ trợ hiện đại.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- BỘ LỌC & TÌM KIẾM CHUYÊN KHOA -->
    <div class="container mb-5">
        <div class="filter-box">
            <div class="row g-3 align-items-center">
                <div class="col-lg-7">
                    <div class="d-flex flex-wrap gap-2" id="groupFilter">
                        <button type="button" class="filter-pill active" data-group="all">
                            Tất cả chuyên khoa (<?php echo count($danh_sach_chuyen_khoa); ?>)
                        </button>
                        <button type="button" class="filter-pill" data-group="lam_sang">
                            Khám Lâm Sàng
                        </button>
                        <button type="button" class="filter-pill" data-group="can_lam_sang">
                            Xét Nghiệm & Cận Lâm Sàng
                        </button>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" id="searchSpecialty" class="form-control bg-light border-start-0" placeholder="Tìm tên chuyên khoa, mã khoa hoặc triệu chứng...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DANH SÁCH CÁC CHUYÊN KHOA -->
    <div class="container mb-5">
        <div class="row g-4" id="specialtyGrid">
            <?php foreach ($danh_sach_chuyen_khoa as $idx => $ck): 
                $searchText = mb_strtolower($ck['ten_khoa'] . ' ' . $ck['ma_khoa'] . ' ' . $ck['mo_ta'] . ' ' . implode(' ', $ck['benh_ly']), 'UTF-8');
            ?>
            <div class="col-md-6 col-lg-4 specialty-item" data-group="<?php echo htmlspecialchars($ck['nhom']); ?>" data-search="<?php echo htmlspecialchars($searchText); ?>">
                <div class="card specialty-card h-100 p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="specialty-icon">
                                <i class="fas <?php echo htmlspecialchars($ck['icon']); ?>"></i>
                            </div>
                            <span class="code-badge"><?php echo htmlspecialchars($ck['ma_khoa']); ?></span>
                        </div>

                        <h5 class="fw-bold text-dark mb-2"><?php echo htmlspecialchars($ck['ten_khoa']); ?></h5>
                        <p class="text-muted small mb-3"><?php echo htmlspecialchars($ck['mo_ta']); ?></p>

                        <div class="mb-3">
                            <div class="fw-semibold small text-uppercase text-secondary mb-2" style="font-size: 11.5px; letter-spacing: 0.4px;">
                                Trọng tâm tiếp nhận:
                            </div>
                            <ul class="symptom-list">
                                <?php foreach (array_slice($ck['benh_ly'], 0, 3) as $bl): ?>
                                    <li><i class="fas fa-check-circle"></i><?php echo htmlspecialchars($bl); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                    <div class="pt-3 border-top d-flex justify-content-between align-items-center gap-2">
                        <button type="button" class="btn btn-light btn-sm rounded-pill px-3 fw-semibold border" data-bs-toggle="modal" data-bs-target="#modalKhoa<?php echo $idx; ?>">
                            <i class="fas fa-info-circle me-1"></i> Chi tiết
                        </button>
                        <div class="d-flex gap-2">
                            <a href="gtbacsi.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                                Bác sĩ
                            </a>
                            <a href="<?php echo $link_dat_lich; ?>" class="btn btn-custom-primary btn-sm rounded-pill px-3 shadow-sm">
                                Đặt lịch
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Chi Tiết Chuyên Khoa -->
            <div class="modal fade" id="modalKhoa<?php echo $idx; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow-lg rounded-4">
                        <div class="modal-header text-white border-0" style="background: linear-gradient(135deg, var(--primary-color), var(--dark-bg));">
                            <h5 class="modal-title fw-bold">
                                <i class="fas <?php echo htmlspecialchars($ck['icon']); ?> me-2"></i>
                                <?php echo htmlspecialchars($ck['ten_khoa']); ?> (<?php echo htmlspecialchars($ck['ma_khoa']); ?>)
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4">
                            <p class="text-secondary mb-4"><?php echo htmlspecialchars($ck['mo_ta']); ?></p>

                            <h6 class="fw-bold text-dark mb-2"><i class="fas fa-stethoscope text-info me-2"></i>Các mặt bệnh & dịch vụ tiêu biểu</h6>
                            <div class="row g-2 mb-4">
                                <?php foreach ($ck['benh_ly'] as $bl): ?>
                                    <div class="col-md-6">
                                        <div class="p-2 px-3 bg-light rounded-3 small fw-medium">
                                            <i class="fas fa-angle-right text-primary me-2"></i><?php echo htmlspecialchars($bl); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="alert alert-info border-0 rounded-3 mb-0 small">
                                <strong><i class="fas fa-lightbulb me-1"></i> Lưu ý trước khi khám:</strong>
                                <?php echo htmlspecialchars($ck['luu_y']); ?>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Đóng</button>
                            <a href="gtbacsi.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold" style="border-color: var(--primary-color); color: var(--primary-color);">
                                Xem đội ngũ bác sĩ
                            </a>
                            <a href="<?php echo $link_dat_lich; ?>" class="btn btn-custom-primary btn-sm rounded-pill px-4">
                                <i class="fas fa-calendar-check me-1"></i> Đặt lịch khám ngay
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Thông báo khi không có kết quả -->
        <div id="emptySpecialty" class="text-center py-5 d-none">
            <i class="fas fa-search fa-3x text-muted mb-3 opacity-50"></i>
            <h5 class="text-muted">Không tìm thấy chuyên khoa phù hợp với từ khóa của bạn.</h5>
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

    <!-- Lọc nhóm & tìm kiếm chuyên khoa -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const pills = document.querySelectorAll(".filter-pill");
            const searchInput = document.getElementById("searchSpecialty");
            const items = document.querySelectorAll(".specialty-item");
            const emptyBox = document.getElementById("emptySpecialty");

            let activeGroup = "all";

            function applyFilter() {
                const q = searchInput.value.trim().toLowerCase();
                let count = 0;

                items.forEach(item => {
                    const group = item.getAttribute("data-group");
                    const text = item.getAttribute("data-search");

                    const matchGroup = (activeGroup === "all" || group === activeGroup);
                    const matchQuery = text.includes(q);

                    if (matchGroup && matchQuery) {
                        item.classList.remove("d-none");
                        count++;
                    } else {
                        item.classList.add("d-none");
                    }
                });

                emptyBox.classList.toggle("d-none", count > 0);
            }

            pills.forEach(btn => {
                btn.addEventListener("click", function () {
                    pills.forEach(p => p.classList.remove("active"));
                    this.classList.add("active");
                    activeGroup = this.getAttribute("data-group");
                    applyFilter();
                });
            });

            searchInput.addEventListener("input", applyFilter);
        });
    </script>
</body>
</html>