<?php
include_once("control/c_qlphkh.php");
$p = new C_qlphkh();

$nguoi_dung_id = $_SESSION["nguoi_dung_id"] ?? 0;
// Sửa lấy vaitro đúng theo Session đăng nhập
$vai_tro = $_SESSION["vaitro"] ?? ($_SESSION["vai_tro"] ?? '');

$thong_bao = "";
$loai_tb = "danger";

$user_info = null;
$role_info = null;

// Lấy thông tin từ bảng nguoidung
$rs_nd = $p->get_danhsachtaikhoan(); 
if ($rs_nd) {
    while($r = $rs_nd->fetch_assoc()) {
        if ($r['nguoi_dung_id'] == $nguoi_dung_id) {
            $user_info = $r;
            break;
        }
    }
}

// Lấy thông tin chi tiết riêng theo vai trò
if ($vai_tro === 'bác sĩ') {
    $rs_bs = $p->get_bacsi_by_user($nguoi_dung_id);
    if ($rs_bs && $rs_bs->num_rows > 0) {
        $role_info = $rs_bs->fetch_assoc();
    }
} else if ($vai_tro === 'bệnh nhân') {
    $rs_bn = $p->get_benhnhan_by_user($nguoi_dung_id);
    if ($rs_bn && $rs_bn->num_rows > 0) {
        $role_info = $rs_bn->fetch_assoc();
    }
}

// Xử lý khi nhấn nút Lưu thay đổi
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["btn_capnhat"])) {
    $data = [
        'ho_ten' => trim($_POST['ho_ten'] ?? ''),
        'so_dien_thoai' => trim($_POST['so_dien_thoai'] ?? ''),
        'gioi_tinh' => $_POST['gioi_tinh'] ?? 'nam',
        'cccd' => trim($_POST['cccd'] ?? ''),
        'ngay_sinh' => !empty($_POST['ngay_sinh']) ? $_POST['ngay_sinh'] : null,
        'dia_chi' => trim($_POST['dia_chi'] ?? ''),
        'ma_bhyt' => trim($_POST['ma_bhyt'] ?? ''),
        'hoc_vi' => trim($_POST['hoc_vi'] ?? ''),
        'kinh_nghiem' => (int)($_POST['kinh_nghiem'] ?? 0),
        'hinh_anh' => ''
    ];

    // Xử lý upload ảnh đại diện nếu là Bác sĩ
    if ($vai_tro === 'bác sĩ' && isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] === 0) {
        $target_dir = "image/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_name = time() . '_' . basename($_FILES["hinh_anh"]["name"]);
        $target_file = $target_dir . $file_name;
        if (move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)) {
            $data['hinh_anh'] = $target_file;
        }
    }

    $kq = $p->capnhat_thongtin_canhan($nguoi_dung_id, $vai_tro, $data);
    if ($kq === true) {
        $thong_bao = "Cập nhật thông tin cá nhân thành công!";
        $loai_tb = "success";
        $_SESSION["ho_ten"] = $data['ho_ten'];
        echo "<script>setTimeout(() => { window.location.reload(); }, 1000);</script>";
    } else {
        $thong_bao = "Cập nhật thất bại. Vui lòng thử lại!";
    }
}
?>

<div class="container-fluid py-2">
    <h3 class="fw-bold mb-4"><i class="fas fa-user-cog text-primary me-2"></i>Cập Nhật Thông Tin Cá Nhân</h3>

    <?php if (!empty($thong_bao)): ?>
        <div class="alert alert-<?php echo $loai_tb; ?> alert-dismissible fade show">
            <?php echo $thong_bao; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 p-4">
        <form method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Họ và tên</label>
                    <input type="text" name="ho_ten" class="form-control" value="<?php echo htmlspecialchars($user_info['ho_ten'] ?? ''); ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Email (Không thể thay đổi)</label>
                    <input type="email" class="form-control bg-light" value="<?php echo htmlspecialchars($user_info['email'] ?? ''); ?>" readonly>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Số điện thoại</label>
                    <input type="text" name="so_dien_thoai" class="form-control" value="<?php echo htmlspecialchars($user_info['so_dien_thoai'] ?? ''); ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Giới tính</label>
                    <select name="gioi_tinh" class="form-select">
                        <option value="nam" <?php echo ($user_info['gioi_tinh'] ?? '') === 'nam' ? 'selected' : ''; ?>>Nam</option>
                        <option value="nữ" <?php echo ($user_info['gioi_tinh'] ?? '') === 'nữ' ? 'selected' : ''; ?>>Nữ</option>
                        <option value="khác" <?php echo ($user_info['gioi_tinh'] ?? '') === 'khác' ? 'selected' : ''; ?>>Khác</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-bold">Số CCCD</label>
                    <input type="text" name="cccd" class="form-control" value="<?php echo htmlspecialchars($user_info['cccd'] ?? ''); ?>">
                </div>

                <!-- Bổ sung thông tin riêng cho Bác sĩ và Bệnh nhân -->
                <?php if ($vai_tro === 'bác sĩ' || $vai_tro === 'bệnh nhân'): ?>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Ngày sinh</label>
                        <input type="date" name="ngay_sinh" class="form-control" value="<?php echo htmlspecialchars($role_info['ngay_sinh'] ?? ''); ?>">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-bold">Địa chỉ</label>
                        <input type="text" name="dia_chi" class="form-control" value="<?php echo htmlspecialchars($role_info['dia_chi'] ?? ''); ?>">
                    </div>
                <?php endif; ?>

                <?php if ($vai_tro === 'bệnh nhân'): ?>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Mã BHYT</label>
                        <input type="text" name="ma_bhyt" class="form-control" value="<?php echo htmlspecialchars($role_info['ma_bhyt'] ?? ''); ?>">
                    </div>
                <?php endif; ?>

                <?php if ($vai_tro === 'bác sĩ'): ?>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Học vị</label>
                        <input type="text" name="hoc_vi" class="form-control" placeholder="Ví dụ: Thạc sĩ, Tiến sĩ..." value="<?php echo htmlspecialchars($role_info['hoc_vi'] ?? ''); ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Kinh nghiệm (Năm)</label>
                        <input type="number" name="kinh_nghiem" class="form-control" min="0" value="<?php echo htmlspecialchars($role_info['kinh_nghiem'] ?? 0); ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Ảnh đại diện</label>
                        <input type="file" name="hinh_anh" class="form-control">
                        <?php if (!empty($role_info['hinh_anh'])): ?>
                            <div class="mt-2">
                                <img src="<?php echo htmlspecialchars($role_info['hinh_anh']); ?>" alt="Ảnh đại diện" width="90" class="rounded border">
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="col-md-12 text-center mt-4">
                    <button type="submit" name="btn_capnhat" class="btn btn-primary px-5 py-2 fw-bold">
                        <i class="fas fa-save me-1"></i> Lưu thay đổi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>