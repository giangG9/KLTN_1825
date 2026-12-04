<?php
// Xử lý thêm nhân viên
include_once("control/c_qlphkh.php");
$p = new C_qlphkh();
if (isset($_REQUEST["btn_themnhanvien"])) {
    $nguoi_dung_id = $_REQUEST["nguoi_dung_id"];
    $ma_nhan_vien = $_REQUEST["ma_nhan_vien"];
    $chuc_vu = $_REQUEST["chuc_vu"];
    $ngay_vao_lam = $_REQUEST["ngay_vao_lam"];
    $trang_thai_nv = $_REQUEST["trang_thai_nv"];

    $kq = $p->them_nhanvien($nguoi_dung_id, $ma_nhan_vien, $chuc_vu, $ngay_vao_lam, $trang_thai_nv);
    if ($kq) {
        echo "<script>alert('Thêm nhân viên thành công!'); window.location.href='dashboard_admin.php?act=nhanvien';</script>";
    } else {
        echo "<script>alert('Thêm thất bại, mã nhân viên có thể đã tồn tại!');</script>";
    }
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Quản Lý Nhân Viên Phòng Khám</h3>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalThemNV">
            <i class="fas fa-user-plus me-1"></i> Thêm nhân viên
        </button>
    </div>

    <!-- Bảng danh sách nhân viên -->
    <div class="table-responsive bg-white p-3 shadow-sm rounded">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>Mã NV</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Chức vụ</th>
                    <th>Số điện thoại</th>
                    <th>Ngày vào làm</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $ds_nv = $p->get_ds_nhanvien();
                if ($ds_nv && $ds_nv !== 0) {
                    while ($row = $ds_nv->fetch_assoc()) {
                ?>
                <tr>
                    <td class="text-center fw-bold"><?php echo $row["ma_nhan_vien"]; ?></td>
                    <td><?php echo $row["ho_ten"]; ?></td>
                    <td><?php echo $row["email"]; ?></td>
                    <td><?php echo $row["chuc_vu"]; ?></td>
                    <td><?php echo $row["so_dien_thoai"]; ?></td>
                    <td class="text-center"><?php echo $row["ngay_vao_lam"]; ?></td>
                    <td class="text-center">
                        <span class="badge bg-<?php echo ($row["trang_thai_nv"] == 'dang_lam') ? 'success' : 'danger'; ?>">
                            <?php echo $row["trang_thai_nv"]; ?>
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="#" class="btn btn-warning btn-sm text-white" title="Sửa"><i class="fas fa-edit"></i></a>
                        <a href="#" class="btn btn-danger btn-sm" title="Xóa"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php 
                    }
                } else {
                    echo "<tr><td colspan='8' class='text-center text-muted'>Chưa có thông tin nhân viên nào.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Thêm Nhân Viên -->
<div class="modal fade" id="modalThemNV" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="modalLabel">Thêm Hồ Sơ Nhân Viên</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Chọn tài khoản hệ thống</label>
                        <select class="form-select" name="nguoi_dung_id" required>
                            <option value="">-- Chọn tài khoản (Bác sĩ/Thu ngân) --</option>
                            <?php
                            $ds_tk = $p->get_ds_tk_chuacohn();
                            if ($ds_tk && $ds_tk !== 0) {
                                while ($tk = $ds_tk->fetch_assoc()) {
                                    echo "<option value='".$tk["nguoi_dung_id"]."'>".$tk["ho_ten"]." (".$tk["email"].") - Vai trò: ".$tk["vai_tro"]."</option>";
                                }
                            }
                            ?>
                        </select>
                        <small class="text-muted">Lưu ý: Tài khoản cần được tạo sẵn ở mục Quản lý tài khoản với vai trò Bác sĩ hoặc Thu ngân.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mã nhân viên</label>
                        <input type="text" class="form-control" name="ma_nhan_vien" placeholder="Ví dụ: NV001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Chức vụ</label>
                        <input type="text" class="form-control" name="chuc_vu" placeholder="Ví dụ: Thu ngân chính, Bác sĩ điều trị..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ngày vào làm</label>
                        <input type="date" class="form-control" name="ngay_vao_lam" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Trạng thái làm việc</label>
                        <select class="form-select" name="trang_thai_nv">
                            <option value="dang_lam">Đang làm</option>
                            <option value="nghi_viec">Nghỉ việc</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" name="btn_themnhanvien" class="btn btn-success">Lưu nhân viên</button>
                </div>
            </form>
        </div>
    </div>
</div>