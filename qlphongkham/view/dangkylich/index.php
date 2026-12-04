<?php
$bac_si_id = $_SESSION["bac_si_id"] ?? 0;
$p = new C_qlphkh();

// Xử lý khi bác sĩ bấm nút đăng ký ca làm
if (isset($_REQUEST["btn_dangky"])) {
    $ngay = $_REQUEST["ngay_lam_viec"];
    $ca_chon = $_REQUEST["ca_lam_viec"]; // "Ca Sáng", "Ca Chiều", hoặc "Cả Ngày"
    $ghichu = $_REQUEST["ghi_chu"] ?? "";

    // Xác định danh sách ca cần đăng ký
    $danh_sach_ca = [];
    if ($ca_chon === "Cả Ngày") {
        $danh_sach_ca = [
            ["ca" => "Ca Sáng", "gb" => "08:30:00", "gk" => "11:30:00"],
            ["ca" => "Ca Chiều", "gb" => "14:00:00", "gk" => "16:30:00"],
        ];
    } elseif ($ca_chon === "Ca Sáng") {
        $danh_sach_ca = [
            ["ca" => "Ca Sáng", "gb" => "08:30:00", "gk" => "11:30:00"],
        ];
    } elseif ($ca_chon === "Ca Chiều") {
        $danh_sach_ca = [
            ["ca" => "Ca Chiều", "gb" => "14:00:00", "gk" => "16:30:00"],
        ];
    }

    $da_them = 0;
    $bi_trung = [];
    $bi_loi = [];

    foreach ($danh_sach_ca as $item) {
        $kq = $p->them_calamviec($bac_si_id, $ngay, $item["ca"], $item["gb"], $item["gk"], $ghichu);
        if ($kq === true) {
            $da_them++;
        } elseif ($kq === "TRUNG_CA") {
            $bi_trung[] = $item["ca"];
        } else {
            $bi_loi[] = $item["ca"];
        }
    }

    if ($ca_chon !== "Cả Ngày") {
        if ($da_them === 1) {
            echo "<script>alert('Đăng ký ca làm việc thành công, đang chờ Admin duyệt!'); window.location.href='dashboard_bacsi.php?act=dangkylich';</script>";
            exit();
        } elseif (!empty($bi_trung)) {
            echo "<script>alert('Bạn đã đăng ký ca này vào ngày này rồi, không thể đăng ký trùng!'); window.location.href='dashboard_bacsi.php?act=dangkylich';</script>";
            exit();
        } else {
            echo "<script>alert('Có lỗi xảy ra khi đăng ký ca làm việc!');</script>";
            exit();
        }
    } else {
        // Thông báo tổng hợp khi đăng ký Cả Ngày
        $thong_bao = [];
        if ($da_them > 0) {
            $thong_bao[] = "Đã đăng ký thành công {$da_them} ca (chờ Admin duyệt).";
        }
        if (!empty($bi_trung)) {
            $thong_bao[] = "Ca bị trùng (bỏ qua): " . implode(", ", $bi_trung) . ".";
        }
        if (!empty($bi_loi)) {
            $thong_bao[] = "Ca lỗi: " . implode(", ", $bi_loi) . ".";
        }
        $msg = addslashes(implode(" ", $thong_bao));
        echo "<script>alert('{$msg}'); window.location.href='dashboard_bacsi.php?act=dangkylich';</script>";
        exit();
    }
}

// Lấy danh sách ca làm việc của bác sĩ này
$ds_ca = $p->get_ds_calamviec($bac_si_id);
?>

<h3 class="mb-4 text-success">Đăng Ký Lịch Làm Việc Bác Sĩ</h3>

<!-- Form đăng ký ca làm -->
<form method="post" class="row g-3 mb-4 p-3 border rounded bg-light shadow-sm">
    <div class="col-md-5">
        <label class="form-label fw-semibold">Ngày làm việc</label>
        <input type="date" name="ngay_lam_viec" class="form-control" min="<?php echo date('Y-m-d'); ?>" required>
    </div>
    <div class="col-md-5">
        <label class="form-label fw-semibold">Chọn Ca Làm Việc</label>
        <select name="ca_lam_viec" class="form-select" required>
            <option value="">-- Chọn ca làm việc --</option>
            <option value="Ca Sáng">Ca Sáng (08:30 - 11:30)</option>
            <option value="Ca Chiều">Ca Chiều (14:00 - 16:30)</option>
            <option value="Cả Ngày">Cả Ngày (Sáng 08:30 - 11:30 & Chiều 14:00 - 16:30)</option>
        </select>
    </div>
    <div class="col-md-12">
        <label class="form-label fw-semibold">Ghi chú</label>
        <input type="text" name="ghi_chu" class="form-control" placeholder="Nhập ghi chú (nếu có)...">
    </div>
    <div class="col-md-12">
        <button type="submit" name="btn_dangky" class="btn btn-success px-4 fw-bold">Đăng Ký Ca Mới</button>
    </div>
</form>

<!-- Bảng hiển thị danh sách ca làm đã đăng ký -->
<h4 class="mb-3 text-secondary">Danh Sách Ca Làm Việc Đã Đăng Ký</h4>
<div class="table-responsive">
<table class="table table-bordered table-striped align-middle">
    <thead class="table-success">
        <tr>
            <th>STT</th>
            <th>Ngày làm việc</th>
            <th>Thời gian cố định</th>
            <th>Giới hạn</th>
            <th>Trạng thái</th>
            <th>Ghi chú</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($ds_ca && $ds_ca->num_rows > 0) {
            $stt = 1;
            while ($row = $ds_ca->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $stt++ . "</td>";
                echo "<td>" . $row["ngay_lam_viec"] . "</td>";
                echo "<td>" . substr($row["gio_bat_dau"], 0, 5) . " - " . substr($row["gio_ket_thuc"], 0, 5) . "</td>";
                echo "<td><span class='badge bg-primary'>5 lượt khám</span></td>";
                
                // Trạng thái hiển thị
                echo "<td>";
                if ($row["trang_thai"] == 'cho_duyet') {
                    echo "<span class='badge bg-warning text-dark'>Chờ duyệt</span>";
                } elseif ($row["trang_thai"] == 'mo' || $row["trang_thai"] == 'da_duyet') {
                    echo "<span class='badge bg-success'>Đã duyệt</span>";
                } else {
                    echo "<span class='badge bg-danger'>Đã hủy</span>";
                }
                echo "</td>";

                echo "<td>" . htmlspecialchars($row["ghi_chu"]) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6' class='text-center text-muted py-3'>Chưa có ca làm việc nào được đăng ký.</td></tr>";
        }
        ?>
    </tbody>
</table>
</div>