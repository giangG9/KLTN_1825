<?php
include_once("control/c_qlphkh.php");
$p = new C_qlphkh();
$bac_si_id = $_SESSION["bac_si_id"] ?? 0;

// Xử lý khi bác sĩ bấm lưu chỉ định dịch vụ
if (isset($_POST["btn_luuchidinh"])) {
    $lich_kham_id = $_POST["lich_kham_id"] ?? 0;
    $danh_sach_dv = $_POST["dich_vu"] ?? [];

    if (!empty($lich_kham_id) && !empty($danh_sach_dv)) {
        $ho_so_id = 0;
        
        // 1. Kiểm tra xem lịch khám này đã có hồ sơ bệnh án chưa
        $hoso_check = $p->get_chitiet_lichsu($lich_kham_id);
        if (is_array($hoso_check) && isset($hoso_check['hosobenhan']['ho_so_id'])) {
            $ho_so_id = $hoso_check['hosobenhan']['ho_so_id'];
        } elseif (is_object($hoso_check) && isset($hoso_check->ho_so_id)) {
            $ho_so_id = $hoso_check->ho_so_id;
        }

        // 2. Nếu chưa có hồ sơ, tạo hồ sơ tạm nhưng GIỮ NGUYÊN trạng thái đang khám (không đổi thành hoàn thành)
        if (!$ho_so_id) {
            $db = new Ketnoi();
            $con_tmp = $db->ketnoi();
            if ($con_tmp) {
                $con_tmp->set_charset("utf8mb4");
                $rs_bn = $con_tmp->query("SELECT benh_nhan_id FROM lichkham WHERE lich_kham_id = $lich_kham_id");
                if ($rs_bn && $row_bn = $rs_bn->fetch_assoc()) {
                    $benh_nhan_id = $row_bn['benh_nhan_id'];
                    // Gọi hàm tạo hồ sơ chuyên dụng giữ nguyên lịch khám ở trạng thái đang khám
                    $ho_so_id = $p->tao_hoso_tam_cho_chidinh($lich_kham_id, $benh_nhan_id, $bac_si_id);
                }
                $db->dongketnoi($con_tmp);
            }
        }

        // 3. Tiến hành lưu các dịch vụ được tích chọn vào chi tiết dịch vụ
        if ($ho_so_id) {
            $data_gui = [];
            foreach ($danh_sach_dv as $dv_id) {
                $gia = $_POST["gia_" . $dv_id] ?? 0;
                $data_gui[] = [
                    'dich_vu_id' => $dv_id,
                    'so_luong' => 1, // Mặc định số lượng là 1 khi tích chọn
                    'don_gia' => $gia
                ];
            }

            $kq = $p->insert_chidinh_dichvu($ho_so_id, $data_gui);
            if ($kq === true) {
                echo "<script>alert('Chỉ định dịch vụ thành công!'); window.location.href='dashboard_bacsi.php?act=chidinhdichvu';</script>";
            } else {
                echo "<script>alert('Lỗi: " . addslashes($kq) . "');</script>";
            }
        } else {
            echo "<script>alert('Lỗi: Không thể tạo hoặc tìm thấy hồ sơ bệnh án cho lịch khám này!');</script>";
        }
    } else {
        echo "<script>alert('Vui lòng chọn lịch khám của bệnh nhân và tích chọn ít nhất một dịch vụ kỹ thuật!');</script>";
    }
}

// Lấy danh sách lịch khám đang chờ chẩn đoán của đúng bác sĩ phụ trách
$ds_lichdangcho = $p->get_lichkham_dangcho_by_bacsi($bac_si_id);
// Lấy danh mục dịch vụ (Siêu âm, X-quang, Xét nghiệm, Nội soi...)
$ds_dichvu = $p->get_danhsachdichvu();
?>

<div class="container-fluid py-2">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0" style="color: #007687;"><i class="fas fa-file-medical-alt me-2"></i> Chỉ Định Dịch Vụ Cận Lâm Sàng</h3>
            <small class="text-muted">Chọn bệnh nhân đang chờ khám và tích chọn các dịch vụ kỹ thuật cần thiết</small>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-light">
                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Chọn Lịch Khám / Bệnh Nhân Đang Chờ Khám:</label>
                        <select class="form-select form-select-lg shadow-sm" name="lich_kham_id" required>
                            <option value="">-- Chọn bệnh nhân đang chờ khám --</option>
                            <?php
                            if ($ds_lichdangcho && $ds_lichdangcho->num_rows > 0) {
                                while ($lk = $ds_lichdangcho->fetch_assoc()) {
                                    $ma_lk = "LK" . str_pad($lk['lich_kham_id'], 4, "0", STR_PAD_LEFT);
                                    echo "<option value='".$lk["lich_kham_id"]."'>Mã lịch: ".$ma_lk." - BN: ".$lk["ten_benh_nhan"]." (Mã BN: ".$lk["ma_benh_nhan"].") - Giờ: ".$lk["ngay_gio_kham"]."</option>";
                                }
                            }
                            ?>
                        </select>
                        <small class="text-muted mt-1 d-block">Hệ thống chỉ liệt kê các bệnh nhân có lịch hẹn đang ở trạng thái chờ khám với bạn.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold mb-2 text-dark">Danh Mục Dịch Vụ Cận Lâm Sàng:</label>
                        <div class="row bg-white p-3 rounded-4 border shadow-sm">
                            <?php
                            if ($ds_dichvu && $ds_dichvu->num_rows > 0) {
                                while ($dv = $ds_dichvu->fetch_assoc()) {
                            ?>
                            <div class="col-md-6 mb-3 border-bottom pb-2">
                                <div class="form-check py-2">
                                    <input class="form-check-input" type="checkbox" name="dich_vu[]" value="<?php echo $dv['dich_vu_id']; ?>" id="dv_<?php echo $dv['dich_vu_id']; ?>" style="transform: scale(1.2);">
                                    <input type="hidden" name="gia_<?php echo $dv['dich_vu_id']; ?>" value="<?php echo $dv['gia_dich_vu']; ?>">
                                    <label class="form-check-label fw-semibold text-dark ms-2" for="dv_<?php echo $dv['dich_vu_id']; ?>" style="cursor: pointer;">
                                        <?php echo htmlspecialchars($dv['ten_dich_vu']); ?> 
                                        <span class="text-danger fw-bold">(&nbsp;<?php echo number_format($dv['gia_dich_vu'], 0, ',', '.'); ?> đ&nbsp;)</span>
                                    </label>
                                    <div class="small text-muted ms-2 mt-1"><?php echo htmlspecialchars($dv['mo_ta']); ?></div>
                                </div>
                            </div>
                            <?php 
                                }
                            } else {
                                echo "<p class='text-muted'>Chưa có danh mục dịch vụ nào trong hệ thống.</p>";
                            }
                            ?>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" name="btn_luuchidinh" class="btn text-white fw-bold px-5 py-2 rounded-pill shadow-sm" style="background-color: #007687;">
                            <i class="fas fa-check-circle me-1"></i> Lưu 
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>