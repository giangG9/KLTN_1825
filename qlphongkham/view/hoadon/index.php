<?php
$p = new C_qlphkh();
$benh_nhan_id = $_SESSION["benh_nhan_id"] ?? 1; // ID bệnh nhân từ session

// Xử lý khi Bệnh nhân chọn phương thức thanh toán
if (isset($_POST["btn_chon_hinhthuc"])) {
    $hoa_don_id = (int)$_POST["hoa_don_id"];
    $hinh_thuc = $_POST["hinh_thuc_thanh_toan"];

    $kq = $p->chon_hinhthuc_thanhtoan($hoa_don_id, $hinh_thuc);
    if ($kq) {
        if ($hinh_thuc == 'tien_mat') {
            echo "<script>alert('Vui lòng đến lại quầy thu ngân để thanh toán tiền mặt!'); window.location.href='dashboard_benhnhan.php?act=hoadon';</script>";
            exit();
        } else {
            echo "<script>alert('Đã chọn chuyển khoản! Vui lòng quét mã QR để thanh toán.'); window.location.href='dashboard_benhnhan.php?act=hoadon';</script>";
            exit();
        }
    } else {
        echo "<script>alert('Cập nhật thất bại, vui lòng thử lại!');</script>";
    }
}

// 1. Lấy thông tin mã BHYT của bệnh nhân đang đăng nhập
$info_bn = $p->get_benhnhan_by_user($_SESSION["nguoi_dung_id"] ?? 0); 
$ma_bhyt = "";
if ($info_bn && $info_bn->num_rows > 0) {
    $bn_data = $info_bn->fetch_assoc();
    $ma_bhyt = $bn_data['ma_bhyt'] ?? '';
}

// 2. Lấy tỷ lệ BHYT hỗ trợ (0.80, 0.95, 1.0 hoặc 0.0 nếu không có mã BHYT)
$phan_tram_bh = (float)$p->tinh_muc_huong_bhyt($ma_bhyt); 

$ds_hd = $p->get_hoadon_benhnhan($benh_nhan_id);
?>

<div class="container-fluid">
    <h3 class="mb-4 text-primary fw-bold"><i class="fas fa-file-invoice-dollar me-2"></i> Hóa Đơn Khám Bệnh Của Bạn</h3>

    <!-- Thông báo trạng thái BHYT -->
    <?php if (!empty($ma_bhyt)): ?>
        <div class="alert alert-success py-2">
            <i class="fas fa-id-card me-1"></i> Thẻ BHYT của bạn: <b><?php echo htmlspecialchars($ma_bhyt); ?></b> (Được hỗ trợ giảm <b><?php echo ($phan_tram_bh * 100); ?>%</b>).
        </div>
    <?php else: ?>
        <div class="alert alert-warning py-2">
            <i class="fas fa-exclamation-triangle me-1"></i> Bạn chưa có mã BHYT nên hóa đơn tính theo viện phí thông thường (Không giảm giá).
        </div>
    <?php endif; ?>

    <div class="card shadow-sm p-4 bg-white">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>Mã HĐ</th>
                        <th>Hồ Sơ Khám</th>
                        <th>Tổng Tiền Gốc</th>
                        <th>BHYT Giảm Trừ</th>
                        <th>Thực Phải Trả</th>
                        <th>Hình Thức Thanh Toán</th>
                        <th>Trạng Thái</th>
                        <th>Thao Tác / Hướng Dẫn</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($ds_hd && $ds_hd->num_rows > 0): 
                        while ($hd = $ds_hd->fetch_assoc()): 
                            $tien_kham_goc = 200000; // Chi phí khám bác sĩ gốc
                            $so_tien_bh_giam = $tien_kham_goc * $phan_tram_bh;
                            $tien_kham_bn_tra = $tien_kham_goc - $so_tien_bh_giam;

                            $tong_dv = 0;
                            $tong_thuoc = 0;
                            $co_chi_tiet = false;

                            if (!empty($hd['lich_kham_id'])) {
                                $ct = $p->get_chitiet_lichsu($hd['lich_kham_id']);
                                if (!empty($ct['lichkham'])) {
                                    $co_chi_tiet = true;
                                }
                                if (!empty($ct['chitietdichvu'])) {
                                    while ($dv = $ct['chitietdichvu']->fetch_assoc()) {
                                        $tong_dv += ((float)$dv['so_luong'] * (float)$dv['don_gia']);
                                    }
                                }
                                if (!empty($ct['chitietdonthuoc'])) {
                                    while ($th = $ct['chitietdonthuoc']->fetch_assoc()) {
                                        $tong_thuoc += ((float)$th['so_luong'] * (float)$th['don_gia']);
                                    }
                                }
                            }

                            if ($co_chi_tiet) {
                                // Tổng tiền gốc gồm: Tiền khám bác sĩ + Dịch vụ (không trừ BHYT) + Thuốc
                                $tong_tien_goc = $tien_kham_goc + $tong_dv + $tong_thuoc;
                                $tong_tien_thuc_te = $tien_kham_bn_tra + $tong_dv + $tong_thuoc;
                            } else {
                                $tong_tien_thuc_te = (float)($hd['tong_tien'] ?? 0);
                                $tong_tien_goc = $tong_tien_thuc_te;
                                $so_tien_bh_giam = 0;
                            }
                    ?>
                    <tr>
                        <td class="text-center fw-bold"><?php echo (int)$hd['hoa_don_id']; ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($hd['ho_so_id']); ?></td>
                        <td class="text-end text-muted"><?php echo number_format($tong_tien_goc); ?> VNĐ</td>
                        <td class="text-end text-success">- <?php echo number_format($so_tien_bh_giam); ?> VNĐ</td>
                        <td class="text-end fw-bold text-danger"><?php echo number_format($tong_tien_thuc_te); ?> VNĐ</td>
                        <td class="text-center">
                            <?php if ($hd['trang_thai_thanh_toan'] == 'chua_thanh_toan'): ?>
                                <form method="POST" class="d-flex align-items-center justify-content-center gap-2">
                                    <input type="hidden" name="hoa_don_id" value="<?php echo (int)$hd['hoa_don_id']; ?>">
                                    <select name="hinh_thuc_thanh_toan" class="form-select form-select-sm w-auto">
                                        <option value="tien_mat" <?php echo ($hd['hinh_thuc_thanh_toan'] == 'tien_mat') ? 'selected' : ''; ?>>Tiền mặt</option>
                                        <option value="chuyen_khoan" <?php echo ($hd['hinh_thuc_thanh_toan'] == 'chuyen_khoan') ? 'selected' : ''; ?>>Chuyển khoản QR</option>
                                    </select>
                                    <button type="submit" name="btn_chon_hinhthuc" class="btn btn-sm btn-outline-primary">Lưu</button>
                                </form>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?php echo htmlspecialchars(strtoupper(str_replace('_', ' ', $hd['hinh_thuc_thanh_toan']))); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($hd['trang_thai_thanh_toan'] == 'da_thanh_toan'): ?>
                                <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Đã thanh toán</span>
                            <?php else: ?>
                                <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Chờ thanh toán</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php if ($hd['trang_thai_thanh_toan'] == 'chua_thanh_toan'): ?>
                                <?php if ($hd['hinh_thuc_thanh_toan'] == 'tien_mat'): ?>
                                    <span class="text-danger fw-semibold small"><i class="fas fa-info-circle me-1"></i> Vui lòng lại quầy thanh toán tiền mặt</span>
                                <?php elseif ($hd['hinh_thuc_thanh_toan'] == 'chuyen_khoan'): ?>
                                    <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#qrModal<?php echo (int)$hd['hoa_don_id']; ?>">
                                        <i class="fas fa-qrcode me-1"></i> Mở mã QR thanh toán
                                    </button>

                                    <!-- Modal hiển thị mã QR -->
                                    <div class="modal fade" id="qrModal<?php echo (int)$hd['hoa_don_id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content text-center p-3">
                                                <h5 class="modal-title fw-bold text-success mb-2">Quét Mã QR Chuyển Khoản</h5>
                                                <p class="small text-muted mb-2">Số tiền cần trả: <b><?php echo number_format($tong_tien_thuc_te); ?> VNĐ</b></p>
                                                <p class="small text-muted mb-3">Nội dung chuyển khoản: <b>HD<?php echo (int)$hd['hoa_don_id']; ?></b></p>
                                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=PAYMENT_HD_<?php echo (int)$hd['hoa_don_id']; ?>_AMT_<?php echo $tong_tien_thuc_te; ?>" class="img-fluid mx-auto mb-3" style="max-width: 200px;">
                                                <p class="small text-muted">Hệ thống sẽ cập nhật sau khi thu ngân xác nhận.</p>
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <span class="text-muted small">Vui lòng chọn hình thức thanh toán</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-success small"><i class="fas fa-check"></i> Hoàn tất</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="8" class="text-center text-muted">Không có hóa đơn nào.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>