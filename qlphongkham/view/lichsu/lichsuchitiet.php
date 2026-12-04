<?php
include_once("control/c_qlphkh.php");
$lich_kham_id = $_GET['id'] ?? 0;
$chi_tiet = (new C_qlphkh())->get_chitiet_lichsu($lich_kham_id);

$lk = $chi_tiet['lichkham'] ?? null;
$hs = $chi_tiet['hosobenhan'] ?? null;
$dt = $chi_tiet['donthuoc'] ?? null;
$ctdt = $chi_tiet['chitietdonthuoc'] ?? null;
$ctdv = $chi_tiet['chitietdichvu'] ?? null; 
$hd = $chi_tiet['hoadon'] ?? null;

if (!$lk) {
    echo "<div class='alert alert-danger m-4 rounded-4 shadow-sm'>Không tìm thấy thông tin lịch khám!</div>";
    return;
}
?>

<div class="container-fluid py-3 px-4">
    <!-- Tiêu đề trang & Nút quay lại -->
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="fas fa-file-medical text-primary me-2"></i> Chi tiết lịch khám: <span class="text-primary">LK<?php echo str_pad($lk['lich_kham_id'], 4, '0', STR_PAD_LEFT); ?></span>
            </h3>
            <p class="text-muted small mb-0">Xem lại thông tin chẩn đoán, đơn thuốc và dịch vụ y tế đã sử dụng.</p>
        </div>
        <a href="dashboard_benhnhan.php?act=lichsu" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Quay lại
        </a>
    </div>

    <!-- 1. Thông tin buổi khám -->
    <div class="card shadow-sm border-0 rounded-4 mb-4 overflow-hidden">
        <div class="card-header text-white fw-bold py-3 px-4 d-flex align-items-center" style="background: linear-gradient(135deg, #0d6efd, #0dcaf0);">
            <i class="fas fa-calendar-alt me-2 fs-5"></i> 1. Thông tin buổi khám
        </div>
        <div class="card-body p-4 bg-light">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 bg-white rounded-3 shadow-sm h-100">
                        <span class="text-muted d-block small mb-1"><i class="fas fa-clock text-primary me-1"></i> Ngày giờ khám</span>
                        <strong class="text-dark"><?php echo date("d/m/Y H:i", strtotime($lk['ngay_gio_kham'])); ?></strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-white rounded-3 shadow-sm h-100">
                        <span class="text-muted d-block small mb-1"><i class="fas fa-user-md text-primary me-1"></i> Bác sĩ phụ trách</span>
                        <strong class="text-dark"><?php echo htmlspecialchars($lk['ten_bac_si']); ?></strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-white rounded-3 shadow-sm h-100">
                        <span class="text-muted d-block small mb-1"><i class="fas fa-hospital-alt text-primary me-1"></i> Chuyên khoa</span>
                        <strong class="text-dark"><?php echo htmlspecialchars($lk['ten_khoa']); ?></strong>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <div class="p-3 bg-white rounded-3 shadow-sm">
                        <span class="text-muted d-block small mb-1"><i class="fas fa-comment-medical text-primary me-1"></i> Lý do khám ban đầu</span>
                        <span class="text-dark"><?php echo htmlspecialchars($lk['ly_do_kham']); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Kết quả chuẩn đoán của Bác sĩ -->
    <div class="card shadow-sm border-0 rounded-4 mb-4 overflow-hidden">
        <div class="card-header text-white fw-bold py-3 px-4 d-flex align-items-center" style="background: linear-gradient(135deg, #198754, #20c997);">
            <i class="fas fa-stethoscope me-2 fs-5"></i> 2. Kết quả chuẩn đoán của Bác sĩ
        </div>
        <div class="card-body p-4 bg-light">
            <?php if ($hs): ?>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded-3 shadow-sm h-100">
                            <span class="text-muted d-block small mb-1">Triệu chứng</span>
                            <p class="mb-0 text-dark"><?php echo htmlspecialchars($hs['trieu_chung']); ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-white rounded-3 shadow-sm h-100">
                            <span class="text-muted d-block small mb-1">Chẩn đoán bệnh</span>
                            <p class="mb-0 text-danger fw-bold fs-6"><?php echo htmlspecialchars($hs['chan_doan']); ?></p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <div class="p-3 bg-white rounded-3 shadow-sm">
                            <span class="text-muted d-block small mb-1">Kết luận / Hướng điều trị</span>
                            <p class="mb-0 text-dark"><?php echo htmlspecialchars($hs['ket_luan']); ?></p>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="p-3 bg-white rounded-3 text-center text-muted">Bác sĩ chưa cập nhật kết quả khám cho lịch hẹn này.</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 3. Danh sách thuốc đã kê -->
    <div class="card shadow-sm border-0 rounded-4 mb-4 overflow-hidden">
        <div class="card-header text-white fw-bold py-3 px-4 d-flex align-items-center" style="background: linear-gradient(135deg, #0dcaf0, #31d2f2);">
            <i class="fas fa-pills me-2 fs-5"></i> 3. Danh sách thuốc đã kê
        </div>
        <div class="card-body p-4 bg-light">
            <?php if ($dt): ?>
                <?php if(!empty($dt['ghi_chu'])): ?>
                    <div class="alert alert-info border-0 shadow-sm mb-3 rounded-3">
                        <i class="fas fa-info-circle me-1"></i> <strong>Ghi chú đơn thuốc:</strong> <?php echo htmlspecialchars($dt['ghi_chu']); ?>
                    </div>
                <?php endif; ?>
                <div class="table-responsive bg-white rounded-3 shadow-sm p-3">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-center">
                            <tr>
                                <th>STT</th>
                                <th class="text-start">Tên thuốc</th>
                                <th>Đơn vị tính</th>
                                <th>Số lượng</th>
                                <th class="text-start">Liều dùng</th>
                                <th class="text-end">Đơn giá</th>
                                <th class="text-end">Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($ctdt && $ctdt->num_rows > 0): $stt=1; while($row_t = $ctdt->fetch_assoc()): 
                                $thanh_tien = $row_t['so_luong'] * $row_t['don_gia'];
                            ?>
                            <tr>
                                <td class="text-center text-muted"><?php echo $stt++; ?></td>
                                <td class="fw-bold text-dark"><?php echo htmlspecialchars($row_t['ten_thuoc']); ?></td>
                                <td class="text-center"><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($row_t['don_vi_tinh']); ?></span></td>
                                <td class="text-center fw-semibold"><?php echo $row_t['so_luong']; ?></td>
                                <td class="text-muted"><?php echo htmlspecialchars($row_t['lieu_dung']); ?></td>
                                <td class="text-end"><?php echo number_format($row_t['don_gia'], 0, ',', '.'); ?> đ</td>
                                <td class="text-end fw-bold text-primary"><?php echo number_format($thanh_tien, 0, ',', '.'); ?> đ</td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="7" class="text-center text-muted py-3">Không có chi tiết thuốc trong đơn.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-3 bg-white rounded-3 text-center text-muted">Bác sĩ chưa kê đơn thuốc cho lịch khám này.</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 4. Danh sách dịch vụ kỹ thuật -->
    <div class="card shadow-sm border-0 rounded-4 mb-4 overflow-hidden">
        <div class="card-header text-white fw-bold py-3 px-4 d-flex align-items-center" style="background: linear-gradient(135deg, #6c757d, #495057);">
            <i class="fas fa-microscope me-2 fs-5"></i> 4. Danh sách dịch vụ kỹ thuật
        </div>
        <div class="card-body p-4 bg-light">
            <?php if ($ctdv && $ctdv->num_rows > 0): ?>
                <div class="table-responsive bg-white rounded-3 shadow-sm p-3">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-center">
                            <tr>
                                <th>STT</th>
                                <th class="text-start">Tên dịch vụ</th>
                                <th>Số lượng</th>
                                <th class="text-end">Đơn giá</th>
                                <th class="text-end">Thành tiền</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $stt=1; while($row_dv = $ctdv->fetch_assoc()): 
                                $thanh_tien_dv = $row_dv['so_luong'] * $row_dv['don_gia'];
                            ?>
                            <tr>
                                <td class="text-center text-muted"><?php echo $stt++; ?></td>
                                <td class="fw-bold text-dark"><?php echo htmlspecialchars($row_dv['ten_dich_vu']); ?></td>
                                <td class="text-center fw-semibold"><?php echo $row_dv['so_luong']; ?></td>
                                <td class="text-end"><?php echo number_format($row_dv['don_gia'], 0, ',', '.'); ?> đ</td>
                                <td class="text-end fw-bold text-primary"><?php echo number_format($thanh_tien_dv, 0, ',', '.'); ?> đ</td>
                                <td class="text-center">
                                    <?php if ($row_dv['trang_thai_thuc_hien'] == 'da_hoan_thanh'): ?>
                                        <span class="badge bg-success px-3 py-2 rounded-pill">Đã hoàn thành</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Chờ thực hiện</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-3 bg-white rounded-3 text-center text-muted">Không có dịch vụ kỹ thuật nào được chỉ định trong lịch khám này.</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- 5. Hóa đơn và thanh toán -->
    <div class="card shadow-sm border-0 rounded-4 mb-4 overflow-hidden">
        <div class="card-header text-dark fw-bold py-3 px-4 d-flex align-items-center" style="background: linear-gradient(135deg, #ffc107, #ffca2c);">
            <i class="fas fa-file-invoice-dollar me-2 fs-5"></i> 5. Hóa đơn và thanh toán
        </div>
        <div class="card-body p-4 bg-light">
            <?php if ($hd): ?>
                <div class="row g-3 align-items-center p-3 bg-white rounded-3 shadow-sm">
                    <div class="col-md-4">
                        <span class="text-muted d-block small">Tổng chi phí</span>
                        <span class="text-danger fw-bold fs-4"><?php echo number_format($hd['tong_tien'], 0, ',', '.'); ?> đ</span>
                    </div>
                    <div class="col-md-4">
                        <span class="text-muted d-block small">Hình thức thanh toán</span>
                        <strong class="text-dark"><?php echo $hd['hinh_thuc_thanh_toan'] ? ucfirst(str_replace('_', ' ', $hd['hinh_thuc_thanh_toan'])) : 'Chưa chọn'; ?></strong>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <span class="text-muted d-block small mb-1">Trạng thái thanh toán</span>
                        <?php if ($hd['trang_thai_thanh_toan'] == 'da_thanh_toan'): ?>
                            <span class="badge bg-success px-4 py-2 rounded-pill fs-6"><i class="fas fa-check-circle me-1"></i> Đã thanh toán</span>
                        <?php else: ?>
                            <span class="badge bg-danger px-4 py-2 rounded-pill fs-6"><i class="fas fa-hourglass-half me-1"></i> Chưa thanh toán</span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="p-3 bg-white rounded-3 text-center text-muted">Chưa khởi tạo hóa đơn cho lịch khám này.</div>
            <?php endif; ?>
        </div>
    </div>
</div>