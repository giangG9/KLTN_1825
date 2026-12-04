<?php
include_once("control/c_qlphkh.php");
$p = new C_qlphkh();

$thong_bao = "";
$loai_tb = "danger";

// Xử lý khi Admin bấm Duyệt hoặc Hủy ca
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ca_lam_viec_id = (int)($_POST["ca_lam_viec_id"] ?? 0);
    
    if ($ca_lam_viec_id > 0) {
        if (isset($_POST["btn_duyet_ca"])) {
            $kq = $p->duyet_lichlamviec($ca_lam_viec_id);
            if ($kq === true) {
                $thong_bao = "Duyệt lịch làm việc thành công! Lịch khám đã sẵn sàng cho bệnh nhân đặt.";
                $loai_tb = "success";
            } else {
                $thong_bao = "Duyệt lịch không thành công. Vui lòng thử lại.";
            }
        } elseif (isset($_POST["btn_huy_ca"])) {
            // Gọi hàm hủy ca làm việc
            $kq = $p->huy_calamviec($ca_lam_viec_id);
            if ($kq === true) {
                $thong_bao = "Đã hủy ca làm việc thành công!";
                $loai_tb = "warning";
            } else {
                $thong_bao = "Hủy ca không thành công. Vui lòng thử lại.";
            }
        }
    }
}

$ds_choduyet = $p->get_ds_calamviec_choduyet();
?>

<div class="container-fluid">
    <div class="mb-4">
        <h3 class="fw-bold"><i class="fas fa-check-circle text-primary me-2"></i> Duyệt Ca Làm Việc Bác Sĩ</h3>
        <p class="text-muted">Phê duyệt hoặc từ chối lịch đăng ký ca làm việc của bác sĩ.</p>
    </div>

    <?php if ($thong_bao !== ""): ?>
        <div class="alert alert-<?php echo $loai_tb; ?> alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($thong_bao); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Danh sách ca làm việc chờ duyệt</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>Mã Ca</th>
                            <th>Bác sĩ</th>
                            <th>Khoa</th>
                            <th>Ngày làm việc</th>
                            <th>Ca khám</th>
                            <th>Khung giờ</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($ds_choduyet && $ds_choduyet->num_rows > 0): ?>
                            <?php while ($row = $ds_choduyet->fetch_assoc()): ?>
                                <tr>
                                    <td class="text-center fw-bold">CA<?php echo str_pad($row["ca_lam_viec_id"], 4, "0", STR_PAD_LEFT); ?></td>
                                    <td><strong><?php echo htmlspecialchars($row["ten_bac_si"]); ?></strong> (<?php echo htmlspecialchars($row["ma_bac_si"]); ?>)</td>
                                    <td><?php echo htmlspecialchars($row["ten_khoa"]); ?></td>
                                    <td class="text-center fw-bold"><?php echo date("d/m/Y", strtotime($row["ngay_lam_viec"])); ?></td>
                                    <td class="text-center"><span class="badge bg-info">Ca <?php echo htmlspecialchars($row["ca_lam_viec"]); ?></span></td>
                                    <td class="text-center"><?php echo substr($row["gio_bat_dau"], 0, 5); ?> - <?php echo substr($row["gio_ket_thuc"], 0, 5); ?></td>
                                    <td class="text-center">
                                        <form method="POST" class="d-inline-flex gap-2">
                                            <input type="hidden" name="ca_lam_viec_id" value="<?php echo $row["ca_lam_viec_id"]; ?>">
                                            <!-- Nút Duyệt -->
                                            <button type="submit" name="btn_duyet_ca" value="1" class="btn btn-success btn-sm px-2" onclick="return confirm('Bạn có chắc muốn duyệt ca làm việc này?');">
                                                <i class="fas fa-check me-1"></i> Duyệt
                                            </button>
                                            <!-- Nút Hủy / Từ chối -->
                                            <button type="submit" name="btn_huy_ca" value="1" class="btn btn-danger btn-sm px-2" onclick="return confirm('Bạn có chắc chắn muốn hủy/xóa ca làm việc này không?');">
                                                <i class="fas fa-times me-1"></i> Hủy
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Hiện không có ca làm việc nào đang chờ duyệt.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>