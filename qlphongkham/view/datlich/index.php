<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');

include_once("control/c_qlphkh.php");

$p = new C_qlphkh();

$benh_nhan_id = (int)($_SESSION["benh_nhan_id"] ?? 0);

if (empty($_SESSION["csrf_datlich"])) {
    $_SESSION["csrf_datlich"] = bin2hex(random_bytes(32));
}

$thong_bao = "";
$loai_thong_bao = "danger";

// Lấy thông tin ngày khám và bác sĩ từ GET
$ngay_kham = $_GET["ngay_kham"] ?? date("Y-m-d");
$bac_si_id = (int)($_GET["bac_si_id"] ?? 0);

$ngay_obj = DateTime::createFromFormat('!Y-m-d', $ngay_kham);

if (
    !$ngay_obj ||
    $ngay_obj->format('Y-m-d') !== $ngay_kham ||
    $ngay_kham < date("Y-m-d")
) {
    $ngay_kham = date("Y-m-d");
}

// XỬ LÝ ĐẶT LỊCH (POST)
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["btn_datlich"])
) {
    $token = $_POST["csrf_token"] ?? "";

    if (
        !is_string($token) ||
        !hash_equals($_SESSION["csrf_datlich"], $token)
    ) {
        $thong_bao = "Phiên gửi yêu cầu không hợp lệ. Vui lòng thử lại.";
    } elseif ($benh_nhan_id <= 0) {
        $thong_bao = "Không tìm thấy hồ sơ bệnh nhân. Vui lòng liên hệ phòng khám.";
    } else {
        $bac_si_id = (int)($_POST["bac_si_id"] ?? 0);
        
        // Tách chuỗi khung_gio_id đã chọn gồm (khung_gio_goc_id | gio_bat_dau_30p)
        $khung_gio_raw = $_POST["khung_gio_id"] ?? "";
        $parts = explode('|', $khung_gio_raw);
        $khung_gio_id = (int)($parts[0] ?? 0);
        $gio_bat_dau = $parts[1] ?? "";

        $ngay_kham = $_POST["ngay_kham"] ?? "";
        $ly_do_kham = trim($_POST["ly_do_kham"] ?? "");

        $ca_lam_viec_id = 0;

        $ds_kiemtra = $p->get_ds_khunggio(
            $bac_si_id,
            $ngay_kham
        );

        if ($ds_kiemtra && $ds_kiemtra !== 0) {
            while ($kg = $ds_kiemtra->fetch_assoc()) {
                if ((int)$kg["khung_gio_id"] === $khung_gio_id) {
                    $ca_lam_viec_id = (int)$kg["ca_lam_viec_id"];
                    break;
                }
            }
        }

        if (
            $bac_si_id <= 0 ||
            $khung_gio_id <= 0 ||
            $ca_lam_viec_id <= 0 ||
            $gio_bat_dau === "" ||
            $ly_do_kham === ""
        ) {
            $thong_bao = "Thông tin đặt lịch không hợp lệ hoặc khung giờ đã hết chỗ.";
        } else {
            $ngay_gio_kham = $ngay_kham . " " . $gio_bat_dau;

            $kq = $p->dat_lich_kham(
                $benh_nhan_id,
                $bac_si_id,
                $ca_lam_viec_id,
                $khung_gio_id,
                $ngay_gio_kham,
                $ly_do_kham
            );

            if ($kq === true) {
                $loai_thong_bao = "success";
                $thong_bao = "Đặt lịch khám thành công! Lịch khám của bạn đang chờ phòng khám xác nhận.";
                $_SESSION["csrf_datlich"] = bin2hex(random_bytes(32));
            } else {
                switch ($kq) {
                    case "KHUNG_GIO_DA_DAT":
                        $thong_bao = "Khung giờ vừa được người khác đặt. Vui lòng chọn giờ khác.";
                        break;
                    case "KHUNG_GIO_KHONG_HOP_LE":
                        $thong_bao = "Khung giờ này không còn khả dụng.";
                        break;
                    case "BENH_NHAN_TRUNG_LICH":
                        $thong_bao = "Bạn đã có lịch khám trùng thời gian này.";
                        break;
                    case "THOI_GIAN_DA_QUA":
                        $thong_bao = "Không thể đặt lịch vào thời gian đã qua.";
                        break;
                    default:
                        $thong_bao = "Đặt lịch không thành công. Vui lòng thử lại.";
                        break;
                }
            }
        }
    }
}

// 1. LẤY DANH SÁCH BÁC SĨ ĐÃ ĐĂNG KÝ TRONG NGÀY ĐÓ
$ds_bs = $p->get_ds_bacsi_theo_ngay($ngay_kham);

$selected_doctor = null;
$ds_bs_array = [];
if ($ds_bs && $ds_bs !== 0) {
    while ($bs = $ds_bs->fetch_assoc()) {
        if ((int)$bs["bac_si_id"] === $bac_si_id) {
            $selected_doctor = $bs;
        }
        $ds_bs_array[] = $bs;
    }
}

// Nếu đổi ngày mà bác sĩ đang chọn trước đó không có lịch vào ngày mới thì reset lại $bac_si_id
if (!$selected_doctor) {
    $bac_si_id = 0;
}

// Lấy danh sách ca làm việc gốc để băm nhỏ thành ô 30 phút
$ds_kg_goc = 0;
if ($bac_si_id > 0 && $ngay_kham >= date("Y-m-d")) {
    $ds_kg_goc = $p->get_ds_khunggio($bac_si_id, $ngay_kham);
}

function e_datlich($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<div class="container-fluid py-4" style="max-width: 900px; background-color: #f8f9fa;">

    <h3 class="text-center fw-bold mb-4">Đăng Ký Khám Bệnh</h3>

    <?php if (!empty($thong_bao)): ?>
        <div class="alert alert-<?php echo $loai_thong_bao; ?> alert-dismissible fade show">
            <?php echo e_datlich($thong_bao); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 p-4 bg-white rounded-3">
        <h4 class="fw-bold text-center mb-4">Chọn ngày và bác sĩ khám bệnh</h4>

        <form method="GET" action="dashboard_benhnhan.php" id="formDatLichStep1">
            <input type="hidden" name="act" value="datlich">
            <input type="hidden" name="ngay_kham" id="input_ngay_kham" value="<?php echo e_datlich($ngay_kham); ?>">
            <input type="hidden" name="bac_si_id" id="input_bac_si_id" value="<?php echo $bac_si_id; ?>">
            
            <div class="row">
                <!-- Cột trái: Chọn Ngày khám dạng lịch nút bấm -->
                <div class="col-md-7 mb-3">
                    <label class="form-label fw-semibold">1. Chọn Ngày Khám:</label>

                    <div class="row g-2 mb-3">
                        <?php 
                        $current_date = new DateTime();
                        for ($i = 0; $i < 12; $i++):
                            $date_str = $current_date->format('Y-m-d');
                            $day_of_week = $current_date->format('N'); 
                            $thu_vn = ($day_of_week == 7) ? 'Chủ nhật' : 'Th ' . ($day_of_week + 1);
                            $display_date = $thu_vn . ', ' . $current_date->format('j/m');
                            $is_active = ($ngay_kham === $date_str);
                        ?>
                            <div class="col-4">
                                <button type="button" 
                                        class="btn w-100 py-2 <?php echo $is_active ? 'btn-warning text-dark fw-bold' : 'btn-outline-secondary'; ?>"
                                        onclick="document.getElementById('input_ngay_kham').value='<?php echo $date_str; ?>'; document.getElementById('input_bac_si_id').value='0'; document.getElementById('formDatLichStep1').submit();">
                                    <?php echo $display_date; ?>
                                </button>
                            </div>
                        <?php 
                            $current_date->modify('+1 day');
                        endfor; 
                        ?>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-primary btn-sm px-4">Trang trước</button>
                        <button type="button" class="btn btn-primary btn-sm px-4">Trang tiếp</button>
                    </div>
                </div>

                <!-- Cột phải: Hiển thị danh sách bác sĩ trực ngày đó dạng danh sách thẻ (card) trực quan -->
                <div class="col-md-5 mb-3">
                    <label class="form-label fw-semibold">2. Chọn Bác Sĩ (Trực ngày <?php echo date('d/m/Y', strtotime($ngay_kham)); ?>):</label>
                    
                    <div class="d-flex flex-column gap-2" style="max-height: 380px; overflow-y: auto;">
                        <?php if (!empty($ds_bs_array)): ?>
                            <?php foreach ($ds_bs_array as $bs): 
                                $is_selected = ($bac_si_id === (int)$bs["bac_si_id"]);
                            ?>
                                <div class="card p-2 border shadow-sm <?php echo $is_selected ? 'border-warning bg-light' : ''; ?>"
                                     style="cursor: pointer;"
                                     onclick="document.getElementById('input_bac_si_id').value='<?php echo (int)$bs["bac_si_id"]; ?>'; document.getElementById('formDatLichStep1').submit();">
                                    <div class="d-flex align-items-center">
                                        <img src="<?php echo !empty($bs['hinh_anh']) ? e_datlich($bs['hinh_anh']) : 'images/default-avatar.png'; ?>" 
                                             alt="Avatar" class="rounded-circle me-3 shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold mb-1 text-dark"><?php echo e_datlich($bs["ho_ten"]); ?></h6>
                                            <p class="text-muted small mb-0">Khoa: <?php echo e_datlich($bs["ten_khoa"]); ?></p>
                                            <p class="text-danger fw-bold small mb-0">
                                                <?php echo number_format((float)($bs["gia_kham"] ?? 200000), 0, ",", "."); ?>đ
                                            </p>
                                        </div>
                                        <?php if ($is_selected): ?>
                                            <div>
                                                <span class="badge bg-warning text-dark">Đã chọn</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="alert alert-warning py-2 text-center mb-0">Không có bác sĩ nào có lịch trực trong ngày này.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </form>

        <!-- FORM CHỌN KHUNG GIỜ & ĐẶT LỊCH (BƯỚC 3) -->
        <?php if ($bac_si_id > 0): ?>
            <form method="POST" enctype="multipart/form-data" class="mt-3 border-top pt-3">
                <input type="hidden" name="csrf_token" value="<?php echo e_datlich($_SESSION["csrf_datlich"]); ?>">
                <input type="hidden" name="bac_si_id" value="<?php echo $bac_si_id; ?>">
                <input type="hidden" name="ngay_kham" value="<?php echo e_datlich($ngay_kham); ?>">

                <h5 class="fw-bold mb-2">3. Khung Giờ Khả Dụng:</h5>
                
                <?php 
                $has_slot = false;
                if ($ds_kg_goc && $ds_kg_goc !== 0): 
                ?>
                    <div class="row g-2 mb-4">
                        <?php while ($kg = $ds_kg_goc->fetch_assoc()): 
                            $start_time = strtotime($kg["gio_bat_dau"]);
                            $end_time = strtotime($kg["gio_ket_thuc"]);
                            $khung_gio_goc_id = (int)$kg["khung_gio_id"];

                            // Chia nhỏ ca làm việc thành các mốc 30 phút (1800 giây)
                            while ($start_time < $end_time):
                                $slot_start = date('H:i:s', $start_time);
                                $start_time += 1800; 
                                if ($start_time > $end_time) break;
                                $slot_end = date('H:i:s', $start_time);

                                // Kiểm tra xem khung giờ này đã có bệnh nhân đặt chưa
                                $is_booked = $p->check_khunggio_da_dat($bac_si_id, $ngay_kham, $slot_start);

                                // Nếu chưa đặt thì hiển thị, đã đặt thì ẩn đi
                                if (!$is_booked):
                                    $has_slot = true;
                                    $slot_value = $khung_gio_goc_id . '|' . $slot_start;
                        ?>
                                    <div class="col-md-3 col-4">
                                        <input type="radio" class="btn-check" name="khung_gio_id" 
                                               id="kg_slot_<?php echo $khung_gio_goc_id; ?>_<?php echo str_replace(':', '', $slot_start); ?>" 
                                               value="<?php echo $slot_value; ?>" required>
                                        <label class="btn btn-outline-secondary w-100 py-2 text-center" 
                                               for="kg_slot_<?php echo $khung_gio_goc_id; ?>_<?php echo str_replace(':', '', $slot_start); ?>">
                                            <?php echo substr($slot_start, 0, 5) . ' - ' . substr($slot_end, 0, 5); ?>
                                        </label>
                                    </div>
                        <?php 
                                endif;
                            endwhile;
                        endwhile; 
                        ?>
                    </div>

                    <?php if (!$has_slot): ?>
                        <div class="alert alert-warning py-2">Tất cả các khung giờ trong ngày này đã được đặt hết.</div>
                    <?php endif; ?>

                <?php else: ?>
                    <div class="alert alert-warning py-2">Bác sĩ này không có khung giờ trống trong ngày này.</div>
                <?php endif; ?>

                <?php if ($has_slot): ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Lý do khám bệnh:</label>
                        <textarea name="ly_do_kham" class="form-control" rows="3" placeholder="Mô tả lý do khám bệnh của bạn..." required><?php echo e_datlich($_POST["ly_do_kham"] ?? ""); ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Thêm bệnh án hoặc đơn thuốc đã dùng</label>
                        <input type="file" name="file_benh_an" class="form-control">
                    </div>

                    <div class="text-center">
                        <button type="submit" name="btn_datlich" value="1" class="btn btn-warning px-5 py-2 fw-bold text-dark shadow-sm">
                            Đăng ký
                        </button>
                    </div>
                <?php endif; ?>
            </form>
        <?php endif; ?>
    </div>
</div>

<style>
/* Tùy chỉnh màu sắc nút radio khi được chọn giống mẫu giao diện */
.btn-check:checked + .btn-outline-secondary {
    background-color: #ffc107 !important;
    border-color: #ffc107 !important;
    color: #000 !important;
    font-weight: bold;
}
</style>