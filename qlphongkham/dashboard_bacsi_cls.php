<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
date_default_timezone_set('Asia/Ho_Chi_Minh');

// 1. KẾT NỐI CƠ SỞ DỮ LIỆU & KIỂM TRA PHÂN QUYỀN
$conn = mysqli_connect("localhost", "root", "", "qlphongkham1");
if (!$conn) {
    die("Lỗi kết nối CSDL: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");

$vaitro = $_SESSION['vaitro'] ?? $_SESSION['vai_tro'] ?? '';
$nguoi_dung_id = isset($_SESSION['nguoi_dung_id']) ? intval($_SESSION['nguoi_dung_id']) : 0;

if (!isset($_SESSION['dn']) || $vaitro != 'bác sĩ') {
    echo "<script>alert('Vui lòng đăng nhập bằng tài khoản Bác sĩ!'); window.location='index.php?dangnhap';</script>";
    exit();
}

// Kiểm tra trực tiếp khoa_id == 4 (Khoa Xét Nghiệm / Cận Lâm Sàng)
$sql_check_khoa = "SELECT * FROM bacsi WHERE nguoi_dung_id = '$nguoi_dung_id' AND khoa_id = 4";
$res_check_khoa = mysqli_query($conn, $sql_check_khoa);

if (!$res_check_khoa || mysqli_num_rows($res_check_khoa) == 0) {
    echo "<script>alert('Truy cập bị từ chối! Trang này chỉ dành riêng cho Bác sĩ thuộc Khoa Xét Nghiệm.'); window.location='dashboard_bacsi.php';</script>";
    exit();
}

$bacsi_info = mysqli_fetch_assoc($res_check_khoa);

// Nhận diện loại xét nghiệm: 'nuoc_tieu' hoặc 'mau' (mặc định form cũ)
function xacDinhLoaiXetNghiem($ten_dich_vu) {
    $lower = mb_strtolower($ten_dich_vu ?? '', 'UTF-8');
    if (mb_strpos($lower, 'nước tiểu') !== false || mb_strpos($lower, 'nuoc tieu') !== false || mb_strpos($lower, 'urine') !== false) {
        return 'nuoc_tieu';
    }
    return 'mau';
}

// Danh sách chỉ số mẫu theo ảnh phiếu xét nghiệm (XN Sinh hóa - form cũ)
$mau_chi_so_mac_dinh = [
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'Glucose', 'kq' => '', 'donvi' => 'mmol/L', 'thamchieu' => '3.9 - 5.6 mmol/L', 'min' => 3.9, 'max' => 5.6],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'Glucose', 'kq' => '', 'donvi' => 'mg/dL', 'thamchieu' => '70 - 101 mg/dL', 'min' => 70, 'max' => 101],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'Ure', 'kq' => '', 'donvi' => 'mmol/L', 'thamchieu' => '1.7 - 8.3 mmol/L', 'min' => 1.7, 'max' => 8.3],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'Ure', 'kq' => '', 'donvi' => 'mg/dL', 'thamchieu' => '10.2 - 49.7 mg/dL', 'min' => 10.2, 'max' => 49.7],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'Creatinine', 'kq' => '', 'donvi' => 'umol/L', 'thamchieu' => 'Nam: 74 - 114; Nữ: 58 - 96 umol/L', 'min' => 74, 'max' => 114],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'Creatinine', 'kq' => '', 'donvi' => 'mg/dL', 'thamchieu' => 'Nam: 0.83 - 1.28; Nữ: 0.66 - 1.09 mg/dL', 'min' => 0.83, 'max' => 1.28],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'eGFR (CKD-EPI 2021)', 'kq' => '', 'donvi' => 'mL/phút', 'thamchieu' => '>= 60 ml/ph/1.73 m2', 'min' => 60, 'max' => null],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'Cholesterol', 'kq' => '', 'donvi' => 'mmol/L', 'thamchieu' => '3.9 - 5.2 mmol/L', 'min' => 3.9, 'max' => 5.2],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'Cholesterol', 'kq' => '', 'donvi' => 'mg/dL', 'thamchieu' => '150 - 200 mg/dL', 'min' => 150, 'max' => 200],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'HDL Cholesterol', 'kq' => '', 'donvi' => 'mmol/L', 'thamchieu' => '> 0.9 mmol/L', 'min' => 0.9, 'max' => null],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'HDL Cholesterol', 'kq' => '', 'donvi' => 'mg/dL', 'thamchieu' => '> 35 mg/dL', 'min' => 35, 'max' => null],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'Non - HDL Cholesterol', 'kq' => '', 'donvi' => 'mmol/L', 'thamchieu' => 'mmol/L', 'min' => null, 'max' => null],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'Non - HDL Cholesterol', 'kq' => '', 'donvi' => 'mg/dL', 'thamchieu' => 'mg/dL', 'min' => null, 'max' => null],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'LDL Cholesterol', 'kq' => '', 'donvi' => 'mmol/L', 'thamchieu' => '< 3.4 mmol/L', 'min' => null, 'max' => 3.4],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'LDL Cholesterol', 'kq' => '', 'donvi' => 'mg/dL', 'thamchieu' => '< 131 mg/dL', 'min' => null, 'max' => 131],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'Natri', 'kq' => '', 'donvi' => 'mmol/L', 'thamchieu' => '136 - 146 mmol/L', 'min' => 136, 'max' => 146],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'Kali', 'kq' => '', 'donvi' => 'mmol/L', 'thamchieu' => '3.4 - 5.1 mmol/L', 'min' => 3.4, 'max' => 5.1],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'Định lượng Clo', 'kq' => '', 'donvi' => 'mmol/L', 'thamchieu' => '98 - 109 mmol/L', 'min' => 98, 'max' => 109],
    ['nhom' => 'XN SINH HÓA (BIOCHEMISTRY)', 'ten' => 'Calci ion hoá', 'kq' => '', 'donvi' => 'mmol/L', 'thamchieu' => '1.17 - 1.29 mmol/L', 'min' => 1.17, 'max' => 1.29],
];

// Danh sách 10 chỉ số Tổng phân tích nước tiểu theo ảnh mẫu
$chi_so_nuoc_tieu_mac_dinh = [
    ['ten' => 'Glucose NT',   'goi_y' => 'NORM',     'donvi' => 'mg/dL',  'thamchieu' => '<30'],
    ['ten' => 'Bilirubin',    'goi_y' => 'NEG',      'donvi' => 'mg/dL',  'thamchieu' => '<20'],
    ['ten' => 'Ketone',       'goi_y' => '5 mg/dL',  'donvi' => 'mg/dL',  'thamchieu' => '<5'],
    ['ten' => 'SG',           'goi_y' => '1.016',    'donvi' => '',       'thamchieu' => '1.005 - 1.022'],
    ['ten' => 'Blood',        'goi_y' => '25 /uL',   'donvi' => 'Ery/uL', 'thamchieu' => '0-5'],
    ['ten' => 'pH',           'goi_y' => '5',        'donvi' => '',       'thamchieu' => '4.8 - 7.4'],
    ['ten' => 'Protein',      'goi_y' => '25 mg/dL', 'donvi' => 'mg/dL',  'thamchieu' => '<10'],
    ['ten' => 'Urobilinogen', 'goi_y' => 'NORM',     'donvi' => 'mg/dL',  'thamchieu' => '<1mg/dL'],
    ['ten' => 'Nitrite',      'goi_y' => 'NEG',      'donvi' => 'mg/dL',  'thamchieu' => 'Negative'],
    ['ten' => 'Leukocytes',   'goi_y' => '100 /uL',  'donvi' => 'Leu/ul', 'thamchieu' => '<10'],
];

// Hàm kiểm tra giá trị số có nằm ngoài khoảng tham chiếu không
function kiemTraBatThuong($kq_str, $min_val, $max_val) {
    $clean = str_replace(',', '.', trim($kq_str));
    if (!is_numeric($clean)) {
        return false;
    }
    $val = floatval($clean);
    if ($min_val !== null && $min_val !== '' && $val < floatval($min_val)) {
        return true;
    }
    if ($max_val !== null && $max_val !== '' && $val > floatval($max_val)) {
        return true;
    }
    return false;
}

// 2. XỬ LÝ KHI BÁC SĨ NHẬP KẾT QUẢ CHI TIẾT VÀ XUẤT PHIẾU BÁO CÁO
if (isset($_POST['submit_form_chi_tiet'])) {
    $chi_tiet_dv_id = intval($_POST['chi_tiet_dv_id']);
    $loai_xn = $_POST['loai_xn'] ?? 'mau';

    // Lấy thông tin dịch vụ, hồ sơ, bệnh nhân và bác sĩ chỉ định từ hồ sơ bệnh án
    $sql_info = "SELECT ctdv.*, dv.ten_dich_vu, bn.ma_benh_nhan, nd.ho_ten AS ten_benh_nhan,
                        hs.ho_so_id, hs.chan_doan AS chan_doan_hs, bn.ngay_sinh, nd.gioi_tinh, bn.dia_chi,
                        nd_bs.ho_ten AS ten_bs_chi_dinh, k.ten_khoa AS ten_khoa_chi_dinh
                 FROM chitietdichvu ctdv
                 JOIN dichvu dv ON ctdv.dich_vu_id = dv.dich_vu_id
                 JOIN hosobenhan hs ON ctdv.ho_so_id = hs.ho_so_id
                 JOIN benhnhan bn ON hs.benh_nhan_id = bn.benh_nhan_id
                 JOIN nguoidung nd ON bn.nguoi_dung_id = nd.nguoi_dung_id
                 LEFT JOIN bacsi bs ON hs.bac_si_id = bs.bac_si_id
                 LEFT JOIN nguoidung nd_bs ON bs.nguoi_dung_id = nd_bs.nguoi_dung_id
                 LEFT JOIN khoa k ON bs.khoa_id = k.khoa_id
                 WHERE ctdv.chi_tiet_dv_id = '$chi_tiet_dv_id'";
    $res_info = mysqli_query($conn, $sql_info);
    $data     = mysqli_fetch_assoc($res_info);

    $bs_chi_dinh_auto = trim($_POST['bs_chi_dinh_nt'] ?? '');
    if ($bs_chi_dinh_auto === '') {
        $bs_chi_dinh_auto = $data['ten_bs_chi_dinh'] ?? '';
    }

    $khoa_chi_dinh_auto = trim($_POST['khoa_dieutri'] ?? '');
    if ($khoa_chi_dinh_auto === '') {
        $khoa_chi_dinh_auto = $data['ten_khoa_chi_dinh'] ?? '';
    }

    $chan_doan_auto = trim($_POST['chan_doan_cls'] ?? $_POST['chan_doan_nt'] ?? '');
    if ($chan_doan_auto === '') {
        $chan_doan_auto = $data['chan_doan_hs'] ?? '';
    }

    $pdf_dir = 'uploads/pdf/';
    if (!file_exists($pdf_dir)) {
        mkdir($pdf_dir, 0777, true);
    }

    $fileName = 'PhieuCLS_' . $chi_tiet_dv_id . '_' . time() . '.html';
    $filePath = $pdf_dir . $fileName;

    if ($loai_xn === 'nuoc_tieu') {
        // --- NHÁNH XÉT NGHIỆM NƯỚC TIỂU (FORM & PHIẾU THEO ẢNH MẪU) ---
        $khoa_dieutri   = mysqli_real_escape_string($conn, $khoa_chi_dinh_auto);
        $doi_tuong      = mysqli_real_escape_string($conn, $_POST['doi_tuong'] ?? 'Thu phí');
        $chan_doan_nt   = mysqli_real_escape_string($conn, $chan_doan_auto);
        $bs_chi_dinh_nt = mysqli_real_escape_string($conn, $bs_chi_dinh_auto);

        $nt_ten_arr = $_POST['nt_ten'] ?? [];
        $nt_kq_arr  = $_POST['nt_kq'] ?? [];
        $nt_dv_arr  = $_POST['nt_dv'] ?? [];
        $nt_tc_arr  = $_POST['nt_tc'] ?? [];

        $rows_nt_html = '';
        $tom_tat_nt = [];

        for ($i = 0; $i < count($nt_ten_arr); $i++) {
            $ten_cs = trim($nt_ten_arr[$i] ?? '');
            $kq_cs  = trim($nt_kq_arr[$i] ?? '');
            $dv_cs  = trim($nt_dv_arr[$i] ?? '');
            $tc_cs  = trim($nt_tc_arr[$i] ?? '');

            if ($ten_cs === '' && $kq_cs === '') {
                continue;
            }

            $rows_nt_html .= '
                <tr>
                    <td style="padding: 5px 8px;">' . htmlspecialchars($ten_cs, ENT_QUOTES, 'UTF-8') . '</td>
                    <td style="padding: 5px 8px; text-align: center;">' . htmlspecialchars($kq_cs, ENT_QUOTES, 'UTF-8') . '</td>
                    <td style="padding: 5px 8px; text-align: center;">' . htmlspecialchars($dv_cs, ENT_QUOTES, 'UTF-8') . '</td>
                    <td style="padding: 5px 8px; text-align: center;">' . htmlspecialchars($tc_cs, ENT_QUOTES, 'UTF-8') . '</td>
                </tr>';

            $tom_tat_nt[] = "$ten_cs: $kq_cs" . ($dv_cs !== '' ? " $dv_cs" : "");
        }

        $nam_sinh_hien_thi = !empty($data['ngay_sinh']) ? date('Y', strtotime($data['ngay_sinh'])) : '';

        $html_content = '
        <!DOCTYPE html>
        <html lang="vi">
        <head>
            <meta charset="UTF-8">
            <title>Phiếu Kết Quả Xét Nghiệm Nước Tiểu</title>
            <style>
                body { font-family: "Times New Roman", Times, serif; font-size: 15px; color: #111; background: #f4f5f7; margin: 0; padding: 20px; }
                .sheet { width: 210mm; min-height: 297mm; margin: auto; background: #fff; padding: 18mm 20mm; box-sizing: border-box; box-shadow: 0 0 10px rgba(0,0,0,0.12); }
                .title { text-align: center; font-size: 20px; font-weight: bold; letter-spacing: 0.5px; margin-bottom: 18px; }
                .info-table { width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 14.5px; }
                .info-table td { padding: 3px 6px; vertical-align: top; }
                .res-table { width: 100%; border-collapse: collapse; font-size: 14.5px; }
                .res-table th { border-bottom: 1px solid #222; border-top: 1px solid #222; padding: 6px 8px; font-style: italic; font-weight: bold; }
                .res-table th:first-child { text-align: left; }
                .res-table th:nth-child(2), .res-table th:nth-child(3), .res-table th:nth-child(4) { text-align: center; }
                .group-row td { padding-top: 8px; padding-bottom: 3px; }
                .group-main { font-style: italic; font-weight: bold; text-decoration: underline; }
                .group-sub { font-style: italic; font-weight: bold; padding-left: 4px; }
                @media print {
                    body { background: none; padding: 0; }
                    .sheet { box-shadow: none; padding: 10mm; width: 100%; }
                    .no-print { display: none !important; }
                }
            </style>
        </head>
        <body>
            <div class="sheet">
                <div class="title">KẾT QUẢ XÉT NGHIỆM</div>

                <table class="info-table">
                    <tr>
                        <td style="width: 14%;">Họ tên:</td>
                        <td style="width: 44%;"><b>' . htmlspecialchars(mb_strtoupper($data['ten_benh_nhan'] ?? '', 'UTF-8')) . '</b></td>
                        <td style="width: 15%;">Năm sinh:</td>
                        <td style="width: 12%;">' . htmlspecialchars($nam_sinh_hien_thi) . '</td>
                        <td style="width: 15%;">Giới: ' . htmlspecialchars($data['gioi_tinh'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <td>Khoa:</td>
                        <td>' . htmlspecialchars($khoa_dieutri) . '</td>
                        <td>Giường:</td>
                        <td colspan="2"></td>
                    </tr>
                    <tr>
                        <td>Đối tượng:</td>
                        <td>' . htmlspecialchars($doi_tuong) . '</td>
                        <td>BS chỉ định:</td>
                        <td colspan="2">' . htmlspecialchars($bs_chi_dinh_nt) . '</td>
                    </tr>
                    <tr>
                        <td>Chẩn đoán:</td>
                        <td colspan="4">' . htmlspecialchars($chan_doan_nt) . '</td>
                    </tr>
                </table>

                <table class="res-table">
                    <thead>
                        <tr>
                            <th style="width: 40%;">Tên xét nghiệm</th>
                            <th style="width: 20%;">Kết quả</th>
                            <th style="width: 15%;">Đơn vị</th>
                            <th style="width: 25%;">Trị số tham chiếu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="group-row"><td colspan="4" class="group-main">Sinh hoá</td></tr>
                        <tr class="group-row"><td colspan="4" class="group-sub">Tổng phân tích nước tiểu</td></tr>
                        ' . $rows_nt_html . '
                    </tbody>
                </table>

                <div class="no-print" style="text-align: center; margin-top: 32px;">
                    <button onclick="window.print();" style="padding: 8px 20px; background: #007687; color: #fff; border: none; border-radius: 20px; cursor: pointer; font-weight: bold;">In Phiếu Xét Nghiệm</button>
                    <button onclick="window.close();" style="padding: 8px 20px; background: #6c757d; color: #fff; border: none; border-radius: 20px; cursor: pointer; margin-left: 8px;">Đóng</button>
                </div>
            </div>
        </body>
        </html>';

        $ket_qua_tong_hop = "TỔNG PHÂN TÍCH NƯỚC TIỂU: " . implode(', ', $tom_tat_nt) .
            (!empty($chan_doan_nt) ? " | Chẩn đoán: $chan_doan_nt" : "");
    } else {
        // --- NHÁNH XÉT NGHIỆM MÁU / DỊCH VỤ KHÁC ---
        $benh_pham     = mysqli_real_escape_string($conn, $_POST['benh_pham'] ?? 'Máu (Blood)');
        $chat_luong_mau= mysqli_real_escape_string($conn, $_POST['chat_luong_mau'] ?? 'Đạt (Passed)');
        $chan_doan_cls = mysqli_real_escape_string($conn, $chan_doan_auto);
        $tg_lay_mau    = mysqli_real_escape_string($conn, $_POST['tg_lay_mau'] ?? date('H:i:s d/m/Y'));
        $nv_lay_mau    = mysqli_real_escape_string($conn, $_POST['nv_lay_mau'] ?? '');
        $tg_nhan_mau   = mysqli_real_escape_string($conn, $_POST['tg_nhan_mau'] ?? date('H:i:s d/m/Y'));
        $nv_nhan_mau   = mysqli_real_escape_string($conn, $_POST['nv_nhan_mau'] ?? ($_SESSION['ho_ten'] ?? ''));

        $mach       = mysqli_real_escape_string($conn, $_POST['mach'] ?? '');
        $huyet_ap   = mysqli_real_escape_string($conn, $_POST['huyet_ap'] ?? '');
        $spO2       = mysqli_real_escape_string($conn, $_POST['spO2'] ?? '');
        $chieu_cao  = mysqli_real_escape_string($conn, $_POST['chieu_cao'] ?? '');
        $can_nang   = mysqli_real_escape_string($conn, $_POST['can_nang'] ?? '');

        $di_ung     = mysqli_real_escape_string($conn, $_POST['di_ung'] ?? 'Không');
        $benh_khac  = mysqli_real_escape_string($conn, $_POST['benh_khac'] ?? 'Không');
        $chong_dong = mysqli_real_escape_string($conn, $_POST['chong_dong'] ?? 'Không');
        $ky_thuat   = mysqli_real_escape_string($conn, $_POST['ky_thuat'] ?? 'Xét nghiệm sinh hóa / Cận lâm sàng');
        $vo_cam     = mysqli_real_escape_string($conn, $_POST['vo_cam'] ?? 'Không');

        $tinh_trang_sau = mysqli_real_escape_string($conn, $_POST['tinh_trang_sau'] ?? 'An toàn');
        $ghi_chu_them   = mysqli_real_escape_string($conn, $_POST['ghi_chu_them'] ?? '');

        $arr_nhom      = $_POST['xn_nhom'] ?? [];
        $arr_ten       = $_POST['xn_ten'] ?? [];
        $arr_kq        = $_POST['xn_kq'] ?? [];
        $arr_donvi     = $_POST['xn_donvi'] ?? [];
        $arr_thamchieu = $_POST['xn_thamchieu'] ?? [];
        $arr_min       = $_POST['xn_min'] ?? [];
        $arr_max       = $_POST['xn_max'] ?? [];

        $chi_so_rows_html = '';
        $current_group = '';
        $tong_hop_chi_so = [];

        for ($i = 0; $i < count($arr_ten); $i++) {
            $ten = trim($arr_ten[$i] ?? '');
            $kq  = trim($arr_kq[$i] ?? '');
            if ($ten === '' && $kq === '') {
                continue;
            }

            $nhom      = trim($arr_nhom[$i] ?? 'XN CẬN LÂM SÀNG');
            $donvi     = trim($arr_donvi[$i] ?? '');
            $thamchieu = trim($arr_thamchieu[$i] ?? '');
            $min_v     = ($arr_min[$i] ?? '') !== '' ? $arr_min[$i] : null;
            $max_v     = ($arr_max[$i] ?? '') !== '' ? $arr_max[$i] : null;

            $is_abnormal = kiemTraBatThuong($kq, $min_v, $max_v);
            $kq_hien_thi = htmlspecialchars($kq, ENT_QUOTES, 'UTF-8') . ($is_abnormal ? ' *' : '');

            if ($nhom !== $current_group) {
                $current_group = $nhom;
                $chi_so_rows_html .= '
                    <tr class="table-secondary">
                        <td colspan="4" class="fw-bold text-uppercase" style="font-size: 12.5px;">' . htmlspecialchars($current_group, ENT_QUOTES, 'UTF-8') . '</td>
                    </tr>';
            }

            $chi_so_rows_html .= '
                <tr>
                    <td>' . htmlspecialchars($ten, ENT_QUOTES, 'UTF-8') . '</td>
                    <td class="text-center ' . ($is_abnormal ? 'fw-bold text-danger' : 'fw-bold') . '">' . $kq_hien_thi . '</td>
                    <td class="text-center">' . htmlspecialchars($donvi, ENT_QUOTES, 'UTF-8') . '</td>
                    <td>' . htmlspecialchars($thamchieu, ENT_QUOTES, 'UTF-8') . '</td>
                </tr>';

            $tong_hop_chi_so[] = "$ten: {$kq}" . ($is_abnormal ? " (*)" : "") . " $donvi";
        }

        if ($chi_so_rows_html === '') {
            $chi_so_rows_html = '
                <tr>
                    <td colspan="4" class="text-center text-muted">Không có chỉ số bảng xét nghiệm riêng.</td>
                </tr>';
        }

        $chuoi_chi_so = !empty($tong_hop_chi_so) ? ('CHỈ SỐ XN: ' . implode(', ', $tong_hop_chi_so) . ' | ') : '';

        $ket_qua_tong_hop = $chuoi_chi_so .
            "SINH HIỆU: Mạch: $mach l/p, Huyết áp: $huyet_ap mmHg, SpO2: $spO2%, Chiều cao: $chieu_cao cm, Cân nặng: $can_nang kg. | " .
            "TIỀN SỬ DỊ ỨNG: $di_ung | BỆNH KẾT HỢP: $benh_khac | THUỐC CHỐNG ĐÔNG: $chong_dong | " .
            "KỸ THUẬT: $ky_thuat | VÔ CẢM: $vo_cam | TÌNH TRẠNG SAU: $tinh_trang_sau. " .
            (!empty($ghi_chu_them) ? "GHI CHÚ CHI TIẾT: $ghi_chu_them" : "");

        $ma_phieu = 'XN' . date('ymd') . '-' . str_pad($chi_tiet_dv_id, 4, '0', STR_PAD_LEFT);

        $html_content = '
        <!DOCTYPE html>
        <html lang="vi">
        <head>
            <meta charset="UTF-8">
            <title>Phiếu Kết Quả Xét Nghiệm / Cận Lâm Sàng</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body { font-family: "Times New Roman", Times, serif; font-size: 13.5px; color: #000; background: #f2f4f7; }
                .sheet { width: 210mm; min-height: 297mm; padding: 14mm 15mm; margin: auto; background: #fff; box-shadow: 0 0 12px rgba(0,0,0,0.12); }
                .header-hospital { text-transform: uppercase; font-weight: bold; font-size: 13px; }
                .title-report { text-transform: uppercase; font-weight: bold; font-size: 18px; color: #005b6b; letter-spacing: 0.4px; }
                .table-info td { padding: 3px 6px; border: none; vertical-align: top; }
                .table-result th { background-color: #eef3f5 !important; text-align: center; vertical-align: middle; border: 1px solid #000 !important; font-size: 13px; }
                .table-result td { vertical-align: middle; border: 1px solid #000 !important; padding: 5px 8px; font-size: 13px; }
                @media print {
                    body { background: none; }
                    .sheet { box-shadow: none; padding: 0; width: 100%; }
                    .no-print { display: none !important; }
                }
            </style>
        </head>
        <body class="py-3">
            <div class="sheet">
                <div class="row border-bottom pb-2 mb-3">
                    <div class="col-7">
                        <div class="header-hospital">SỞ Y TẾ TP. HỒ CHÍ MINH</div>
                        <div class="header-hospital" style="color: #007687;">PHÒNG KHÁM ĐA KHOA HƯNG PHÁT</div>
                        <small>ĐC: Số 123, Đường Lê Văn Việt, TP. Thủ Đức, TP.HCM</small><br>
                        <small>ĐT: 1900 1234 - Email: hungphatclinic@gmail.com</small>
                    </div>
                    <div class="col-5 text-end">
                        <div class="title-report" style="font-size: 16px;">KẾT QUẢ XÉT NGHIỆM</div>
                        <div class="fw-bold">Mã số: ' . htmlspecialchars($ma_phieu) . '</div>
                        <small class="text-muted">Mã HS: ' . htmlspecialchars($data['ho_so_id'] ?? '') . ' | PID: ' . htmlspecialchars($data['ma_benh_nhan'] ?? '') . '</small>
                    </div>
                </div>

                <table class="table table-info mb-3">
                    <tr>
                        <td style="width: 16%;"><b>Họ và tên:</b></td>
                        <td style="width: 44%;" class="text-uppercase fw-bold">' . htmlspecialchars($data['ten_benh_nhan'] ?? '') . '</td>
                        <td style="width: 16%;"><b>Ngày sinh:</b></td>
                        <td style="width: 24%;">' . htmlspecialchars($data['ngay_sinh'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <td><b>Giới tính:</b></td>
                        <td>' . htmlspecialchars($data['gioi_tinh'] ?? '') . '</td>
                        <td><b>Dịch vụ:</b></td>
                        <td>' . htmlspecialchars($data['ten_dich_vu'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <td><b>Địa chỉ:</b></td>
                        <td colspan="3">' . htmlspecialchars($data['dia_chi'] ?? '') . '</td>
                    </tr>
                    <tr>
                        <td><b>Bệnh phẩm:</b></td>
                        <td>' . htmlspecialchars($benh_pham) . '</td>
                        <td><b>Chất lượng mẫu:</b></td>
                        <td>' . htmlspecialchars($chat_luong_mau) . '</td>
                    </tr>
                    <tr>
                        <td><b>Chẩn đoán:</b></td>
                        <td colspan="3">' . htmlspecialchars($chan_doan_cls) . '</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-muted" style="font-size: 12px;">
                            Lấy mẫu: <b>' . htmlspecialchars($tg_lay_mau) . '</b> (NV lấy mẫu: <b>' . htmlspecialchars($nv_lay_mau) . '</b>) &nbsp;|&nbsp;
                            Nhận mẫu: <b>' . htmlspecialchars($tg_nhan_mau) . '</b> (NV nhận mẫu: <b>' . htmlspecialchars($nv_nhan_mau) . '</b>)
                        </td>
                    </tr>
                </table>

                <table class="table table-bordered table-result mb-3">
                    <thead>
                        <tr>
                            <th style="width: 32%;">Xét nghiệm (Test)</th>
                            <th style="width: 18%;">Kết quả (Results)</th>
                            <th style="width: 15%;">Đơn vị (Units)</th>
                            <th style="width: 35%;">Khoảng tham chiếu (Ref. ranges)</th>
                        </tr>
                    </thead>
                    <tbody>
                        ' . $chi_so_rows_html . '
                    </tbody>
                </table>

                <div class="border p-2 mb-3 bg-light" style="font-size: 12.5px;">
                    <b>Sinh hiệu & Bảng kiểm:</b> Mạch: ' . htmlspecialchars($mach) . ' l/p | HA: ' . htmlspecialchars($huyet_ap) . ' mmHg | SpO2: ' . htmlspecialchars($spO2) . '% | Cao/Nặng: ' . htmlspecialchars($chieu_cao) . 'cm / ' . htmlspecialchars($can_nang) . 'kg | Dị ứng: ' . htmlspecialchars($di_ung) . ' | Chống đông: ' . htmlspecialchars($chong_dong) . ' | Tình trạng sau: <b>' . htmlspecialchars($tinh_trang_sau) . '</b><br>
                    <b>Nhận định / Kết luận chuyên môn:</b> ' . nl2br(htmlspecialchars($ghi_chu_them)) . '
                </div>

                <div class="small text-muted mb-3" style="font-size: 11.5px;">
                    <b>Ghi chú:</b> Ký hiệu <b>(*)</b> nghĩa là kết quả nằm ngoài khoảng tham chiếu tham khảo.
                </div>

                <div class="row mt-4">
                    <div class="col-6 text-center">
                        <p class="fw-bold mb-1">Bác sĩ chỉ định</p>
                        <small class="text-muted">(Ký, ghi rõ họ tên)</small><br><br>
                        <b>' . htmlspecialchars($bs_chi_dinh_auto) . '</b>
                    </div>
                    <div class="col-6 text-center">
                        <p class="text-muted mb-1"><i>Ngày ' . date('d') . ' tháng ' . date('m') . ' năm ' . date('Y') . '</i></p>
                        <p class="fw-bold mb-1">Bác sĩ duyệt / Trả kết quả</p>
                        <small class="text-muted">(Ký và ghi rõ họ tên)</small>
                        <br><br><br>
                        <b class="text-uppercase">' . htmlspecialchars($_SESSION['ho_ten'] ?? '') . '</b>
                    </div>
                </div>

                <div class="text-center mt-4 no-print">
                    <button onclick="window.print();" class="btn text-white px-4 fw-bold rounded-pill" style="background-color: #007687;"><i class="fas fa-print me-1"></i> In Phiếu Kết Quả</button>
                    <button onclick="window.close();" class="btn btn-outline-secondary px-4 fw-bold rounded-pill ms-2">Đóng</button>
                </div>
            </div>
        </body>
        </html>';
    }

    file_put_contents($filePath, $html_content);
    $ket_qua_tong_hop_safe = mysqli_real_escape_string($conn, $ket_qua_tong_hop);
    $filePath_safe = mysqli_real_escape_string($conn, $filePath);

    $sql_update = "UPDATE chitietdichvu
                   SET ket_qua_thuc_hien = '$ket_qua_tong_hop_safe',
                       file_ket_qua = '$filePath_safe',
                       trang_thai_thuc_hien = 'da_hoan_thanh'
                   WHERE chi_tiet_dv_id = '$chi_tiet_dv_id'";
    mysqli_query($conn, $sql_update);

    $ho_so_id = intval($data['ho_so_id']);
    $sql_check_conlai = "SELECT COUNT(*) as total FROM chitietdichvu WHERE ho_so_id = '$ho_so_id' AND trang_thai_thuc_hien = 'cho_thuc_hien'";
    $res_conlai = mysqli_query($conn, $sql_check_conlai);
    $row_conlai = mysqli_fetch_assoc($res_conlai);

    if ($row_conlai['total'] == 0) {
        $sql_up_hs = "UPDATE hosobenhan SET ket_luan = CONCAT(IFNULL(ket_luan, ''), ' - [Đã có kết quả Cận lâm sàng hoàn tất]') WHERE ho_so_id = '$ho_so_id'";
        mysqli_query($conn, $sql_up_hs);
    }

    echo "<script>alert('Lưu kết quả và xuất phiếu xét nghiệm thành công!'); window.location='dashboard_bacsi_cls.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bác Sĩ Cận Lâm Sàng - Khoa K04</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container-fluid py-4 px-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-1 fw-bold" style="color: #007687;"><i class="fas fa-microscope me-2"></i> KHOA XÉT NGHIỆM & CẬN LÂM SÀNG</h3>
                <p class="text-muted mb-0">Hệ thống tiếp nhận chỉ định và trả kết quả chuyên trách Khoa</p>
            </div>
            <div>
                <span class="me-3">Bác sĩ: <b><?php echo htmlspecialchars($_SESSION['ho_ten'] ?? 'BS. Xét Nghiệm'); ?></b></span>
                <a href="index.php?dangxuat" class="btn btn-sm btn-outline-danger rounded-pill px-3"><i class="fas fa-sign-out-alt me-1"></i> Đăng Xuất</a>
            </div>
        </div>

        <?php
        if (isset($_GET['xem_hoso'])):
            $ho_so_id_Chon = intval($_GET['xem_hoso']);

            $sql_bn_info = "SELECT bn.ma_benh_nhan, nd.ho_ten, hs.ngay_kham, hs.chan_doan,
                                   nd_bs.ho_ten AS ten_bs_chi_dinh, k.ten_khoa AS ten_khoa_chi_dinh
                            FROM hosobenhan hs
                            JOIN benhnhan bn ON hs.benh_nhan_id = bn.benh_nhan_id
                            JOIN nguoidung nd ON bn.nguoi_dung_id = nd.nguoi_dung_id
                            LEFT JOIN bacsi bs ON hs.bac_si_id = bs.bac_si_id
                            LEFT JOIN nguoidung nd_bs ON bs.nguoi_dung_id = nd_bs.nguoi_dung_id
                            LEFT JOIN khoa k ON bs.khoa_id = k.khoa_id
                            WHERE hs.ho_so_id = '$ho_so_id_Chon'";
            $res_bn_info = mysqli_query($conn, $sql_bn_info);
            $info_bn = mysqli_fetch_assoc($res_bn_info);
        ?>
            <div class="mb-3">
                <a href="dashboard_bacsi_cls.php" class="btn btn-secondary btn-sm fw-bold rounded-pill px-3">
                    <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách bệnh nhân
                </a>
            </div>

            <div class="card shadow-sm border-0 rounded-4 mb-4">
                <div class="card-header text-white fw-bold py-3 rounded-top-4" style="background-color: #007687;">
                    <i class="fas fa-user-injured me-2"></i> Chỉ định dịch vụ của bệnh nhân: <?php echo htmlspecialchars($info_bn['ho_ten'] ?? ''); ?> (Mã: <?php echo htmlspecialchars($info_bn['ma_benh_nhan'] ?? ''); ?>) — BS chỉ định: <?php echo htmlspecialchars($info_bn['ten_bs_chi_dinh'] ?? ''); ?>
                </div>
                <div class="card-body p-4">
                    <?php
                    $sql_dv = "SELECT ctdv.*, dv.ten_dich_vu
                               FROM chitietdichvu ctdv
                               JOIN dichvu dv ON ctdv.dich_vu_id = dv.dich_vu_id
                               WHERE ctdv.ho_so_id = '$ho_so_id_Chon'";
                    $res_dv = mysqli_query($conn, $sql_dv);

                    while ($dv = mysqli_fetch_assoc($res_dv)) {
                        $da_hoan_thanh = ($dv['trang_thai_thuc_hien'] == 'da_hoan_thanh');
                        $loai_dv = xacDinhLoaiXetNghiem($dv['ten_dich_vu']);
                    ?>
                        <div class="card mb-3 border shadow-sm rounded-3">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="fw-bold text-dark mb-1">
                                        <i class="fas fa-angle-right me-1" style="color: #007687;"></i> <?php echo htmlspecialchars($dv['ten_dich_vu']); ?>
                                        <span class="badge <?php echo $loai_dv === 'nuoc_tieu' ? 'bg-info text-dark' : 'bg-secondary'; ?> ms-2">
                                            <?php echo $loai_dv === 'nuoc_tieu' ? '' : ''; ?>
                                        </span>
                                    </h5>
                                    <?php if ($da_hoan_thanh): ?>
                                        <span class="badge bg-success"><i class="fas fa-check me-1"></i> Đã hoàn thành</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Chờ thực hiện</span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <?php if (!$da_hoan_thanh): ?>
                                        <a href="dashboard_bacsi_cls.php?xem_hoso=<?php echo $ho_so_id_Chon; ?>&nhap_dv=<?php echo $dv['chi_tiet_dv_id']; ?>" class="btn btn-sm text-white fw-bold px-3 rounded-pill" style="background-color: #007687;">
                                            <i class="fas fa-edit me-1"></i> Nhập Kết Quả Chi Tiết
                                        </a>
                                    <?php else: ?>
                                        <a href="<?php echo htmlspecialchars($dv['file_ket_qua']); ?>" target="_blank" class="btn btn-sm btn-outline-danger fw-bold rounded-pill px-3">
                                            <i class="fas fa-file-pdf me-1"></i> Xem Phiếu
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <?php if (isset($_GET['nhap_dv']) && intval($_GET['nhap_dv']) == $dv['chi_tiet_dv_id'] && !$da_hoan_thanh): ?>
                            <div class="card border-0 shadow-lg mb-4 rounded-4 bg-white">
                                <div class="card-header text-white fw-bold py-3 rounded-top-4" style="background-color: #007687;">
                                    <i class="fas fa-file-medical me-2"></i>
                                    <?php if ($loai_dv === 'nuoc_tieu'): ?>
                                        Nhập Kết Quả Tổng Phân Tích Nước Tiểu: <?php echo htmlspecialchars($dv['ten_dich_vu']); ?>
                                    <?php else: ?>
                                        Nhập Kết Quả Xét Nghiệm / Dịch Vụ: <?php echo htmlspecialchars($dv['ten_dich_vu']); ?>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body p-4">
                                    <form action="" method="POST">
                                        <input type="hidden" name="chi_tiet_dv_id" value="<?php echo intval($dv['chi_tiet_dv_id']); ?>">
                                        <input type="hidden" name="loai_xn" value="<?php echo $loai_dv; ?>">

                                        <?php if ($loai_dv === 'nuoc_tieu'): ?>
                                            <!-- FORM XÉT NGHIỆM NƯỚC TIỂU THEO ẢNH MẪU -->
                                            <h6 class="fw-bold border-bottom pb-2 mb-3" style="color: #007687;">I. Thông tin phiếu xét nghiệm nước tiểu</h6>
                                            <div class="row g-3 mb-4">
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold">Khoa:</label>
                                                    <input type="text" name="khoa_dieutri" class="form-control form-control-sm rounded-3" value="<?php echo htmlspecialchars($info_bn['ten_khoa_chi_dinh'] ?? ''); ?>">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold">Đối tượng:</label>
                                                    <input type="text" name="doi_tuong" class="form-control form-control-sm rounded-3" value="Thu phí">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold">BS chỉ định:</label>
                                                    <input type="text" name="bs_chi_dinh_nt" class="form-control form-control-sm rounded-3" value="<?php echo htmlspecialchars($info_bn['ten_bs_chi_dinh'] ?? ''); ?>">
                                                </div>
                                                <div class="col-md-12">
                                                    <label class="form-label small fw-bold">Chẩn đoán:</label>
                                                    <input type="text" name="chan_doan_nt" class="form-control form-control-sm rounded-3" value="<?php echo htmlspecialchars($info_bn['chan_doan'] ?? ''); ?>">
                                                </div>
                                            </div>

                                            <h6 class="fw-bold border-bottom pb-2 mb-3" style="color: #007687;">II. Sinh hoá — Tổng phân tích nước tiểu</h6>
                                            <div class="table-responsive mb-3">
                                                <table class="table table-bordered table-sm align-middle">
                                                    <thead class="table-light text-center">
                                                        <tr>
                                                            <th style="width: 30%;">Tên xét nghiệm</th>
                                                            <th style="width: 25%;">Kết quả</th>
                                                            <th style="width: 15%;">Đơn vị</th>
                                                            <th style="width: 30%;">Trị số tham chiếu</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($chi_so_nuoc_tieu_mac_dinh as $cs): ?>
                                                            <tr>
                                                                <td>
                                                                    <input type="text" name="nt_ten[]" class="form-control form-control-sm fw-bold" value="<?php echo htmlspecialchars($cs['ten']); ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="nt_kq[]" class="form-control form-control-sm" placeholder="VD: <?php echo htmlspecialchars($cs['goi_y']); ?>" required>
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="nt_dv[]" class="form-control form-control-sm text-center" value="<?php echo htmlspecialchars($cs['donvi']); ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="nt_tc[]" class="form-control form-control-sm text-center" value="<?php echo htmlspecialchars($cs['thamchieu']); ?>">
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php else: ?>
                                            <!-- FORM CŨ CHO XÉT NGHIỆM MÁU / DỊCH VỤ KHÁC -->
                                            <h6 class="fw-bold border-bottom pb-2 mb-3" style="color: #007687;">I. Thông tin mẫu bệnh phẩm & Chẩn đoán</h6>
                                            <div class="row g-3 mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold">Bệnh phẩm:</label>
                                                    <input type="text" name="benh_pham" class="form-control form-control-sm rounded-3" value="Máu (Blood)">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold">Chất lượng mẫu:</label>
                                                    <input type="text" name="chat_luong_mau" class="form-control form-control-sm rounded-3" value="Đạt (Passed)">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold">Chẩn đoán (BS chỉ định: <?php echo htmlspecialchars($info_bn['ten_bs_chi_dinh'] ?? ''); ?>):</label>
                                                    <input type="text" name="chan_doan_cls" class="form-control form-control-sm rounded-3" value="<?php echo htmlspecialchars($info_bn['chan_doan'] ?? ''); ?>">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label small fw-bold">Thời gian lấy mẫu:</label>
                                                    <input type="text" name="tg_lay_mau" class="form-control form-control-sm rounded-3" value="<?php echo date('H:i:s d/m/Y'); ?>">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label small fw-bold">NV lấy mẫu:</label>
                                                    <input type="text" name="nv_lay_mau" class="form-control form-control-sm rounded-3" value="<?php echo htmlspecialchars($_SESSION['ho_ten'] ?? ''); ?>">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label small fw-bold">Thời gian nhận mẫu:</label>
                                                    <input type="text" name="tg_nhan_mau" class="form-control form-control-sm rounded-3" value="<?php echo date('H:i:s d/m/Y'); ?>">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label small fw-bold">NV nhận mẫu:</label>
                                                    <input type="text" name="nv_nhan_mau" class="form-control form-control-sm rounded-3" value="<?php echo htmlspecialchars($_SESSION['ho_ten'] ?? ''); ?>">
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3 mt-4">
                                                <h6 class="fw-bold mb-0" style="color: #007687;">II. Bảng chỉ số xét nghiệm (Test / Results / Units / Ref. ranges)</h6>
                                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="themDongChiSo()">
                                                    <i class="fas fa-plus me-1"></i> Thêm chỉ số
                                                </button>
                                            </div>

                                            <div class="table-responsive mb-3">
                                                <table class="table table-bordered table-sm align-middle" id="bangChiSoXN">
                                                    <thead class="table-light text-center">
                                                        <tr>
                                                            <th style="width: 22%;">Nhóm XN</th>
                                                            <th style="width: 24%;">Xét nghiệm</th>
                                                            <th style="width: 14%;">Kết quả</th>
                                                            <th style="width: 12%;">Đơn vị</th>
                                                            <th style="width: 22%;">Khoảng tham chiếu</th>
                                                            <th style="width: 6%;">Xóa</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($mau_chi_so_mac_dinh as $idx => $cs): ?>
                                                            <tr>
                                                                <td>
                                                                    <input type="text" name="xn_nhom[]" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cs['nhom']); ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="xn_ten[]" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cs['ten']); ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="xn_kq[]" class="form-control form-control-sm fw-bold" placeholder="Nhập KQ">
                                                                    <input type="hidden" name="xn_min[]" value="<?php echo $cs['min'] !== null ? $cs['min'] : ''; ?>">
                                                                    <input type="hidden" name="xn_max[]" value="<?php echo $cs['max'] !== null ? $cs['max'] : ''; ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="xn_donvi[]" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cs['donvi']); ?>">
                                                                </td>
                                                                <td>
                                                                    <input type="text" name="xn_thamchieu[]" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cs['thamchieu']); ?>">
                                                                </td>
                                                                <td class="text-center">
                                                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="xoaDongChiSo(this)"><i class="fas fa-trash"></i></button>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <h6 class="fw-bold border-bottom pb-2 mb-3 mt-4" style="color: #007687;">III. Sinh hiệu & Bảng kiểm y tế</h6>
                                            <div class="row g-3 mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold">Mạch (l/p):</label>
                                                    <input type="text" name="mach" class="form-control form-control-sm rounded-3" placeholder="VD: 80" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold">Huyết áp (mmHg):</label>
                                                    <input type="text" name="huyet_ap" class="form-control form-control-sm rounded-3" placeholder="VD: 120/80" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold">SpO2 (%):</label>
                                                    <input type="text" name="spO2" class="form-control form-control-sm rounded-3" placeholder="VD: 98">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold">Chiều cao (cm):</label>
                                                    <input type="text" name="chieu_cao" class="form-control form-control-sm rounded-3" placeholder="VD: 170">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold">Cân nặng (kg):</label>
                                                    <input type="text" name="can_nang" class="form-control form-control-sm rounded-3" placeholder="VD: 65">
                                                </div>
                                            </div>

                                            <div class="row g-3 mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold">Tiền sử dị ứng:</label>
                                                    <select name="di_ung" class="form-select form-select-sm rounded-3">
                                                        <option value="Không">Không</option>
                                                        <option value="Có">Có</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold">Bệnh kết hợp:</label>
                                                    <input type="text" name="benh_khac" class="form-control form-control-sm rounded-3" value="Không">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label small fw-bold">Thuốc chống đông:</label>
                                                    <select name="chong_dong" class="form-select form-select-sm rounded-3">
                                                        <option value="Không">Không</option>
                                                        <option value="Có">Có</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row g-3 mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold">Kỹ thuật thực hiện:</label>
                                                    <input type="text" name="ky_thuat" class="form-control form-control-sm rounded-3" value="Xét nghiệm ">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold">Phương pháp vô cảm:</label>
                                                    <input type="text" name="vo_cam" class="form-control form-control-sm rounded-3" value="Không">
                                                </div>
                                            </div>

                                            <h6 class="fw-bold border-bottom pb-2 mb-3 mt-4" style="color: #007687;">IV. Tình trạng sau thực hiện & Nhận định kết luận</h6>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Tình trạng bệnh nhân:</label>
                                                <select name="tinh_trang_sau" class="form-select form-select-sm rounded-3">
                                                    <option value="An toàn">An toàn</option>
                                                    <option value="Bất thường nhẹ">Bất thường nhẹ</option>
                                                    <option value="Cần theo dõi thêm">Cần theo dõi thêm</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Nhận định / Kết luận chi tiết:</label>
                                                <textarea name="ghi_chu_them" class="form-control rounded-3" rows="3" required placeholder="Nhập nhận định hoặc kết luận chuyên môn..."></textarea>
                                            </div>
                                        <?php endif; ?>

                                        <div class="text-end">
                                            <a href="dashboard_bacsi_cls.php?xem_hoso=<?php echo $ho_so_id_Chon; ?>" class="btn btn-secondary btn-sm px-4 rounded-pill">Hủy</a>
                                            <button type="submit" name="submit_form_chi_tiet" class="btn text-white btn-sm px-4 fw-bold rounded-pill" style="background-color: #007687;">
                                                <i class="fas fa-check-circle me-1"></i> Xác Nhận & Tạo Phiếu
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <?php if ($loai_dv !== 'nuoc_tieu'): ?>
                            <script>
                            function themDongChiSo() {
                                const tbody = document.querySelector('#bangChiSoXN tbody');
                                const tr = document.createElement('tr');
                                tr.innerHTML = `
                                    <td><input type="text" name="xn_nhom[]" class="form-control form-control-sm" value="XN SINH HÓA (BIOCHEMISTRY)"></td>
                                    <td><input type="text" name="xn_ten[]" class="form-control form-control-sm" placeholder="Tên xét nghiệm"></td>
                                    <td>
                                        <input type="text" name="xn_kq[]" class="form-control form-control-sm fw-bold" placeholder="Kết quả">
                                        <input type="hidden" name="xn_min[]" value="">
                                        <input type="hidden" name="xn_max[]" value="">
                                    </td>
                                    <td><input type="text" name="xn_donvi[]" class="form-control form-control-sm" placeholder="Đơn vị"></td>
                                    <td><input type="text" name="xn_thamchieu[]" class="form-control form-control-sm" placeholder="Khoảng tham chiếu"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" onclick="xoaDongChiSo(this)"><i class="fas fa-trash"></i></button></td>
                                `;
                                tbody.appendChild(tr);
                            }

                            function xoaDongChiSo(btn) {
                                const row = btn.closest('tr');
                                row.remove();
                            }
                            </script>
                            <?php endif; ?>
                        <?php endif; ?>

                    <?php } ?>
                </div>
            </div>

        <?php else: ?>
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header text-white fw-bold py-3 rounded-top-4" style="background-color: #007687;">
                    <i class="fas fa-list me-2"></i> Danh Sách Bệnh Nhân Có Chỉ Định Dịch Vụ Cận Lâm Sàng Đang Chờ Thực Hiện
                </div>
                <div class="card-body p-4">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Mã Bệnh Nhân</th>
                                <th>Họ Tên Bệnh Nhân</th>
                                <th>Ngày Khám</th>
                                <th class="text-center">Thao Tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT DISTINCT bn.benh_nhan_id, bn.ma_benh_nhan, nd.ho_ten, hs.ho_so_id, hs.ngay_kham
                                    FROM hosobenhan hs
                                    JOIN benhnhan bn ON hs.benh_nhan_id = bn.benh_nhan_id
                                    JOIN nguoidung nd ON bn.nguoi_dung_id = nd.nguoi_dung_id
                                    JOIN chitietdichvu ctdv ON hs.ho_so_id = ctdv.ho_so_id
                                    WHERE ctdv.trang_thai_thuc_hien = 'cho_thuc_hien'
                                    ORDER BY hs.ho_so_id DESC";
                            $result = mysqli_query($conn, $sql);

                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <tr>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['ma_benh_nhan']); ?></span></td>
                                <td><b><?php echo htmlspecialchars($row['ho_ten']); ?></b></td>
                                <td class="text-center"><?php echo htmlspecialchars($row['ngay_kham']); ?></td>
                                <td class="text-center">
                                    <a href="dashboard_bacsi_cls.php?xem_hoso=<?php echo intval($row['ho_so_id']); ?>" class="btn btn-sm text-white fw-bold px-3 rounded-pill" style="background-color: #007687;">
                                        <i class="fas fa-notes-medical me-1"></i> Xem Dịch Vụ Chỉ Định
                                    </a>
                                </td>
                            </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center text-muted py-4'>Hiện tại không có bệnh nhân nào đang chờ thực hiện dịch vụ cận lâm sàng.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>
