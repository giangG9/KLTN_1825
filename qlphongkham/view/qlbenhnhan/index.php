<?php
// Xử lý thêm hồ sơ bệnh nhân
include_once("control/c_qlphkh.php");
$p = new C_qlphkh();
if (isset($_REQUEST["btn_thembenhnhan"])) {
    $nguoi_dung_id = $_REQUEST["nguoi_dung_id"];
    $ma_benh_nhan = $_REQUEST["ma_benh_nhan"];
    $ngay_sinh = $_REQUEST["ngay_sinh"];
    $dia_chi = $_REQUEST["dia_chi"];
    $trang_thai_bn = $_REQUEST["trang_thai_bn"];

    $kq = $p->them_benhnhan($nguoi_dung_id, $ma_benh_nhan, $ngay_sinh, $dia_chi, $trang_thai_bn);
    if ($kq) {
        echo "<script>alert('Thêm bệnh nhân thành công!'); window.location.href='dashboard_admin.php?act=benhnhan';</script>";
    } else {
        echo "<script>alert('Thêm thất bại, mã bệnh nhân có thể đã tồn tại!');</script>";
    }
}
?>

<div class="container-fluid py-2">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-0" style="color: #007687;"><i class="fas fa-user-injured me-2"></i>Quản Lý Bệnh Nhân Phòng Khám</h3>
            <small class="text-muted">Theo dõi danh sách hồ sơ bệnh nhân và lịch sử khám chữa bệnh chi tiết</small>
        </div>
        <button type="button" class="btn text-white fw-bold shadow-sm rounded-pill px-4" style="background-color: #007687;" data-bs-toggle="modal" data-bs-target="#modalThemBN">
            <i class="fas fa-user-plus me-1"></i> Thêm hồ sơ bệnh nhân
        </button>
    </div>

    <!-- Bảng danh sách bệnh nhân -->
    <div class="table-responsive bg-white p-3 shadow-sm rounded-4 border-0">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-light text-uppercase fs-7 text-muted text-center">
                <tr>
                    <th class="py-3">Mã BN</th>
                    <th class="py-3">Họ tên</th>
                    <th class="py-3">Email</th>
                    <th class="py-3">Số điện thoại</th>
                    <th class="py-3">Giới tính</th>
                    <th class="py-3">Ngày sinh</th>
                    <th class="py-3">Địa chỉ</th>
                    <th class="py-3">Trạng thái</th>
                    <th class="py-3">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $ds_bn = $p->get_ds_benhnhan();
                $arr_benhnhan = [];
                if ($ds_bn && $ds_bn !== 0) {
                    while ($row = $ds_bn->fetch_assoc()) {
                        $arr_benhnhan[] = $row;
                    }
                }

                if (!empty($arr_benhnhan)) {
                    foreach ($arr_benhnhan as $row) {
                ?>
                <tr>
                    <td class="text-center fw-bold">
                        <a href="#" class="text-decoration-none" style="color: #007687;" data-bs-toggle="modal" data-bs-target="#modalLichSu<?php echo $row["benh_nhan_id"]; ?>" title="Xem lịch sử khám">
                            <?php echo $row["ma_benh_nhan"]; ?>
                        </a>
                    </td>
                    <td class="fw-semibold text-dark"><?php echo htmlspecialchars($row["ho_ten"]); ?></td>
                    <td><?php echo htmlspecialchars($row["email"]); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($row["so_dien_thoai"]); ?></td>
                    <td class="text-center"><?php echo ucfirst($row["gioi_tinh"]); ?></td>
                    <td class="text-center"><?php echo $row["ngay_sinh"]; ?></td>
                    <td><?php echo htmlspecialchars($row["dia_chi"]); ?></td>
                    <td class="text-center">
                        <span class="badge bg-<?php echo ($row["trang_thai_bn"] == 'hoat_dong') ? 'success' : 'secondary'; ?> px-2 py-1">
                            <?php echo ($row["trang_thai_bn"] == 'hoat_dong') ? 'Hoạt động' : 'Ngừng hoạt động'; ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-info fw-semibold rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalLichSu<?php echo $row["benh_nhan_id"]; ?>" title="Xem lịch sử khám">
                            <i class="fas fa-history me-1"></i> Lịch sử khám
                        </button>
                    </td>
                </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='9' class='text-center text-muted py-4'>Chưa có hồ sơ bệnh nhân nào.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- CÁC MODAL HIỂN THỊ LỊCH SỬ VÀ ĐƠN THUỐC ĐÃ KHÁM -->
<?php if (!empty($arr_benhnhan)): ?>
    <?php foreach ($arr_benhnhan as $row): ?>
    <div class="modal fade" id="modalLichSu<?php echo $row["benh_nhan_id"]; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header text-white" style="background-color: #007687;">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-notes-medical me-2"></i> Lịch Sử Khám & Đơn Thuốc - <?php echo htmlspecialchars($row["ho_ten"]); ?> (Mã: <?php echo $row["ma_benh_nhan"]; ?>)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-light">
                    <div class="table-responsive bg-white p-3 rounded-3 shadow-sm">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th>Mã Lịch</th>
                                    <th>Ngày giờ khám</th>
                                    <th>Bác sĩ & Chuyên khoa</th>
                                    <th>Triệu chứng & Chẩn đoán</th>
                                    <th>Danh sách thuốc đã kê</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $lichsu = $p->get_lichsu_kham_benh_chi_tiet($row["benh_nhan_id"]);
                                if ($lichsu && $lichsu->num_rows > 0) {
                                    while ($ls = $lichsu->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td class="text-center fw-bold text-primary">LK<?php echo str_pad($ls["lich_kham_id"], 4, "0", STR_PAD_LEFT); ?></td>
                                    <td class="text-center"><?php echo $ls["ngay_gio_kham"]; ?></td>
                                    <td>
                                        <strong>BS:</strong> <?php echo htmlspecialchars($ls["ten_bac_si"] ?? 'Chưa rõ'); ?><br>
                                        <span class="badge bg-info text-dark"><?php echo htmlspecialchars($ls["ten_khoa"] ?? 'Tổng quát'); ?></span>
                                    </td>
                                    <td>
                                        <strong>Triệu chứng:</strong> <?php echo htmlspecialchars($ls["trieu_chung"] ?? 'Không có'); ?><br>
                                        <span class="text-danger"><strong>Chẩn đoán:</strong> <?php echo htmlspecialchars($ls["chan_doan"] ?? 'Chưa có'); ?></span><br>
                                        <small class="text-muted"><strong>Kết luận:</strong> <?php echo htmlspecialchars($ls["ket_luan"] ?? 'Không có'); ?></small>
                                    </td>
                                    <td>
                                        <?php 
                                        if (!empty($ls["ho_so_id"])) {
                                            $ds_thuoc = $p->get_thuoc_theo_hoso($ls["ho_so_id"]);
                                            if ($ds_thuoc && $ds_thuoc->num_rows > 0) {
                                                echo "<ul class='mb-0 ps-3'>";
                                                while ($t = $ds_thuoc->fetch_assoc()) {
                                                    echo "<li><strong>{$t['ten_thuoc']}</strong>: {$t['so_luong']} {$t['don_vi_tinh']} <i>({$t['lieu_dung']})</i></li>";
                                                }
                                                echo "</ul>";
                                            } else {
                                                echo "<span class='text-muted fst-italic'>Không kê đơn thuốc</span>";
                                            }
                                        } else {
                                            echo "<span class='text-muted fst-italic'>Chưa có hồ sơ khám</span>";
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <?php 
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center text-muted py-4'>Bệnh nhân này chưa có lịch sử khám chữa bệnh nào hoàn thành.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-white">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Modal Thêm Bệnh Nhân -->
<div class="modal fade" id="modalThemBN" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST">
                <div class="modal-header text-white" style="background-color: #007687;">
                    <h5 class="modal-title fw-bold" id="modalLabel"><i class="fas fa-user-plus me-2"></i>Thêm Hồ Sơ Bệnh Nhân</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Chọn tài khoản bệnh nhân</label>
                        <select class="form-select" name="nguoi_dung_id" required>
                            <option value="">-- Chọn tài khoản có vai trò bệnh nhân --</option>
                            <?php
                            $ds_tk = $p->get_ds_tk_chuacobn();
                            if ($ds_tk && $ds_tk !== 0) {
                                while ($tk = $ds_tk->fetch_assoc()) {
                                    echo "<option value='".$tk["nguoi_dung_id"]."'>".$tk["ho_ten"]." (".$tk["email"].")</option>";
                                }
                            }
                            ?>
                        </select>
                        <small class="text-muted">Lưu ý: Bệnh nhân cần đăng ký tài khoản trước ở trang chủ hoặc được tạo từ Quản lý tài khoản.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mã bệnh nhân</label>
                        <input type="text" class="form-control" name="ma_benh_nhan" placeholder="Ví dụ: BN001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Ngày sinh</label>
                        <input type="date" class="form-control" name="ngay_sinh" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Địa chỉ</label>
                        <input type="text" class="form-control" name="dia_chi" placeholder="Nhập địa chỉ..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trạng thái</label>
                        <select class="form-select" name="trang_thai_bn">
                            <option value="hoat_dong">Hoạt động</option>
                            <option value="ngung_hoat_dong">Ngừng hoạt động</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="btn_thembenhnhan" class="btn text-white rounded-pill px-4" style="background-color: #007687;">Lưu bệnh nhân</button>
                </div>
            </form>
        </div>
    </div>
</div>