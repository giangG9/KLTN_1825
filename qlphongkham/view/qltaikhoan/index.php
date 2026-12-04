<?php
$p = new C_qlphkh();

// 1. Xử lý Thêm tài khoản
if (isset($_REQUEST["btn_themtaikhoan"])) {
    $ho_ten = $_REQUEST["ho_ten"];
    $email = $_REQUEST["email"];
    $mat_khau = $_REQUEST["mat_khau"]; 
    $vai_tro = $_REQUEST["vai_tro"];
    $so_dien_thoai = $_REQUEST["so_dien_thoai"];
    $gioi_tinh = $_REQUEST["gioi_tinh"];
    $cccd = $_REQUEST["cccd"];
    $khoa_id = isset($_REQUEST["khoa_id"]) ? $_REQUEST["khoa_id"] : 1;

   $ket_qua = $p->them_taikhoan($ho_ten, $email, $mat_khau, $vai_tro, $so_dien_thoai, $gioi_tinh, $cccd, $khoa_id);

    if ($ket_qua === "MAT_KHAU_YEU") {
        $thong_bao_loi = "Mật khẩu không đạt yêu cầu: Phải có ít nhất 8 ký tự, bao gồm chữ hoa, chữ thường, số và ký tự đặc biệt!";
    } elseif ($ket_qua === true) {
        $thong_bao_thanh_cong = "Thêm tài khoản thành công!";
    } else {
        $thong_bao_loi = "Thêm tài khoản thất bại, vui lòng thử lại!";
    }
}

// 2. Xử lý Sửa tài khoản
if (isset($_REQUEST["btn_suataikhoan"])) {
    $nguoi_dung_id = $_REQUEST["nguoi_dung_id"];
    $ho_ten = $_REQUEST["ho_ten"];
    $email = $_REQUEST["email"];
    $vai_tro = $_REQUEST["vai_tro"];
    $so_dien_thoai = $_REQUEST["so_dien_thoai"];
    $gioi_tinh = $_REQUEST["gioi_tinh"];
    $cccd = $_REQUEST["cccd"];
    $trang_thai = $_REQUEST["trang_thai"];
    $khoa_id = isset($_REQUEST["khoa_id"]) ? $_REQUEST["khoa_id"] : 1;

    $kq = $p->sua_taikhoan($nguoi_dung_id, $ho_ten, $email, $vai_tro, $so_dien_thoai, $gioi_tinh, $cccd, $trang_thai, $khoa_id);
    if ($kq) {
        echo "<script>alert('Cập nhật tài khoản thành công!'); window.location.href='dashboard_admin.php?act=taikhoan';</script>";
    } else {
        echo "<script>alert('Cập nhật tài khoản thất bại!');</script>";
    }
}

// 3. Xử lý Xóa tài khoản
if (isset($_GET["xoa"])) {
    $kq = $p->xoa_taikhoan($_GET["xoa"]);
    if ($kq) {
        echo "<script>alert('Xóa tài khoản thành công!'); window.location.href='dashboard_admin.php?act=taikhoan';</script>";
    } else {
        echo "<script>alert('Xóa thất bại (tài khoản đang có dữ liệu liên kết)!');</script>";
    }
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Quản Lý Tài Khoản Hệ Thống</h3>
        <!-- Nút kích hoạt Modal Thêm tài khoản -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalThemTK">
            <i class="fas fa-user-plus me-1"></i> Thêm tài khoản
        </button>
    </div>

    <!-- Bảng danh sách tài khoản -->
    <div class="table-responsive bg-white p-3 shadow-sm rounded">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th>Số điện thoại</th>
                    <th>Giới tính</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $ds_tk = $p->get_ds_taikhoan();
                if ($ds_tk && $ds_tk !== 0) {
                    while ($row = $ds_tk->fetch_assoc()) {
                        
                        $current_khoa_id = 1;
                        if($row["vai_tro"] == 'bác sĩ') {
                            $bs_info = $p->get_bacsi($row["nguoi_dung_id"]);
                            if($bs_info && $bs_info->num_rows > 0) {
                                $bs_row = $bs_info->fetch_assoc();
                                $current_khoa_id = $bs_row["khoa_id"];
                            }
                        }
                ?>
                <tr>
                    <td class="text-center"><?php echo $row["nguoi_dung_id"]; ?></td>
                    <td><b><?php echo $row["ho_ten"]; ?></b></td>
                    <td><?php echo $row["email"]; ?></td>
                    <td class="text-center">
                        <span class="badge bg-<?php 
                            if($row["vai_tro"] == 'admin') echo 'danger';
                            elseif($row["vai_tro"] == 'bác sĩ') echo 'success';
                            elseif($row["vai_tro"] == 'thu ngân') echo 'warning text-dark';
                            else echo 'info';
                        ?>">
                            <?php 
                                echo ucfirst($row["vai_tro"]); 
                                if($row["vai_tro"] == 'bác sĩ') {
                                    if($current_khoa_id == 1) echo ' - Nội';
                                    elseif($current_khoa_id == 2) echo ' - Nhi';
                                    elseif($current_khoa_id == 3) echo ' - TMH';
                                    elseif($current_khoa_id == 4) echo ' - Xét Nghiệm (K04)';
                                }
                            ?>
                        </span>
                    </td>
                    <td class="text-center"><?php echo $row["so_dien_thoai"]; ?></td>
                    <td class="text-center"><?php echo $row["gioi_tinh"]; ?></td>
                    <td class="text-center">
                        <span class="badge bg-<?php echo ($row["trang_thai"] == 'hoat_dong') ? 'primary' : 'secondary'; ?>">
                            <?php echo $row["trang_thai"]; ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <!-- Nút kích hoạt Modal Sửa -->
                        <button type="button" class="btn btn-warning btn-sm text-white me-1" data-bs-toggle="modal" data-bs-target="#modalSuaTK<?php echo $row["nguoi_dung_id"]; ?>" title="Sửa">
                            <i class="fas fa-edit"></i> Sửa
                        </button>
                        <!-- Nút Xóa -->
                        <a href="dashboard_admin.php?act=taikhoan&xoa=<?php echo $row["nguoi_dung_id"]; ?>" class="btn btn-danger btn-sm" title="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa tài khoản này không?');">
                            <i class="fas fa-trash"></i> Xóa
                        </a>
                    </td>
                </tr>

                <!-- Modal Sửa Tài Khoản cho từng dòng -->
                <div class="modal fade" id="modalSuaTK<?php echo $row["nguoi_dung_id"]; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST">
                                <div class="modal-header bg-warning text-white">
                                    <h5 class="modal-title">Sửa Thông Tin Tài Khoản</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-start">
                                    <input type="hidden" name="nguoi_dung_id" value="<?php echo $row["nguoi_dung_id"]; ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Họ và tên</label>
                                        <input type="text" class="form-control" name="ho_ten" value="<?php echo $row["ho_ten"]; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" name="email" value="<?php echo $row["email"]; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Vai trò</label>
                                        <select class="form-select vai-tro-select" name="vai_tro">
                                            <option value="bệnh nhân" <?php if($row["vai_tro"]=='bệnh nhân') echo 'selected'; ?>>Bệnh nhân</option>
                                            <option value="bác sĩ" <?php if($row["vai_tro"]=='bác sĩ') echo 'selected'; ?>>Bác sĩ</option>
                                            <option value="thu ngân" <?php if($row["vai_tro"]=='thu ngân') echo 'selected'; ?>>Thu ngân</option>
                                            <option value="admin" <?php if($row["vai_tro"]=='admin') echo 'selected'; ?>>Admin</option>
                                        </select>
                                    </div>

                                    <!-- Thẻ chọn Khoa (Load động CSDL + Ẩn/Hiện bằng class khoa-group) -->
                                    <div class="mb-3 khoa-group" style="<?php echo ($row["vai_tro"] == 'bác sĩ') ? '' : 'display: none;'; ?>">
                                        <label class="form-label">Khoa chuyên môn (Chỉ áp dụng cho Bác sĩ)</label>
                                        <select class="form-select" name="khoa_id">
                                            <?php
                                            $ds_khoa_sua = $p->get_ds_khoa();
                                            if ($ds_khoa_sua && $ds_khoa_sua->num_rows > 0) {
                                                while ($k_sua = $ds_khoa_sua->fetch_assoc()) {
                                                    $sel = ($current_khoa_id == $k_sua['khoa_id']) ? 'selected' : '';
                                                    echo "<option value='" . $k_sua['khoa_id'] . "' " . $sel . ">" . $k_sua['ten_khoa'] . " (" . $k_sua['ma_khoa'] . ")</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Số điện thoại</label>
                                        <input type="text" class="form-control" name="so_dien_thoai" value="<?php echo $row["so_dien_thoai"]; ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Giới tính</label>
                                        <select class="form-select" name="gioi_tinh">
                                            <option value="nam" <?php if($row["gioi_tinh"]=='nam') echo 'selected'; ?>>Nam</option>
                                            <option value="nữ" <?php if($row["gioi_tinh"]=='nữ') echo 'selected'; ?>>Nữ</option>
                                            <option value="khác" <?php if($row["gioi_tinh"]=='khác') echo 'selected'; ?>>Khác</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">CCCD</label>
                                        <input type="text" class="form-control" name="cccd" value="<?php echo $row["cccd"]; ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Trạng thái</label>
                                        <select class="form-select" name="trang_thai">
                                            <option value="hoat_dong" <?php if($row["trang_thai"]=='hoat_dong') echo 'selected'; ?>>Hoạt động</option>
                                            <option value="khoa" <?php if($row["trang_thai"]=='khoa') echo 'selected'; ?>>Khóa</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                                    <button type="submit" name="btn_suataikhoan" class="btn btn-warning text-white">Cập nhật</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Kết thúc Modal Sửa -->

                <?php 
                    }
                } else {
                    echo "<tr><td colspan='8' class='text-center text-muted'>Chưa có tài khoản nào trong hệ thống.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Thêm Tài Khoản Mới -->
<div class="modal fade" id="modalThemTK" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalLabel">Thêm Tài Khoản Mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label">Họ và tên</label>
                        <input type="text" class="form-control" name="ho_ten" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input type="password" class="form-control" name="mat_khau" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Vai trò</label>
                        <select class="form-select vai-tro-select" name="vai_tro">
                            <option value="bệnh nhân">Bệnh nhân</option>
                            <option value="bác sĩ" selected>Bác sĩ</option>
                            <option value="thu ngân">Thu ngân</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <!-- Thẻ chọn Khoa (Load động CSDL + Ẩn/Hiện bằng class khoa-group) -->
                    <div class="mb-3 khoa-group">
                        <label class="form-label">Khoa chuyên môn (Chỉ áp dụng cho Bác sĩ)</label>
                        <select class="form-select" name="khoa_id">
                            <?php
                            $ds_khoa_them = $p->get_ds_khoa();
                            if ($ds_khoa_them && $ds_khoa_them->num_rows > 0) {
                                while ($k_them = $ds_khoa_them->fetch_assoc()) {
                                    echo "<option value='" . $k_them['khoa_id'] . "'>" . $k_them['ten_khoa'] . " (" . $k_them['ma_khoa'] . ")</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" class="form-control" name="so_dien_thoai">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Giới tính</label>
                        <select class="form-select" name="gioi_tinh">
                            <option value="nam">Nam</option>
                            <option value="nữ">Nữ</option>
                            <option value="khác">Khác</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">CCCD</label>
                        <input type="text" class="form-control" name="cccd">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="btn_themtaikhoan" class="btn btn-primary">Lưu tài khoản</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript điều khiển Ẩn/Hiện ô chọn Khoa chuyên môn theo Vai trò -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    function setupVaiTroToggle(modal) {
        const selectVaiTro = modal.querySelector(".vai-tro-select");
        const groupKhoa = modal.querySelector(".khoa-group");

        if (selectVaiTro && groupKhoa) {
            function updateVisibility() {
                if (selectVaiTro.value === "bác sĩ") {
                    groupKhoa.style.display = "block";
                } else {
                    groupKhoa.style.display = "none";
                }
            }

            // Chạy kiểm tra ngay khi mở modal
            updateVisibility();

            // Lắng nghe thay đổi dropdown vai trò
            selectVaiTro.addEventListener("change", updateVisibility);
        }
    }

    // Xử lý cho modal Thêm
    const modalThem = document.getElementById("modalThemTK");
    if (modalThem) {
        setupVaiTroToggle(modalThem);
    }

    // Xử lý cho tất cả modal Sửa
    document.querySelectorAll("[id^='modalSuaTK']").forEach(function (modalSua) {
        setupVaiTroToggle(modalSua);
    });
});
</script>