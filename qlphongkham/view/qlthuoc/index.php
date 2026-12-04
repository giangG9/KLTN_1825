<?php
$p = new C_qlphkh();

// 1. Xử lý Thêm thuốc
if (isset($_POST["btn_themthuoc"])) {
    $kq = $p->them_thuoc($_POST["ten_thuoc"], $_POST["don_vi_tinh"], $_POST["gia"], $_POST["so_luong_ton"], $_POST["chi_dinh"]);
    if ($kq) echo "<script>alert('Thêm thuốc thành công!'); window.location.href='dashboard_admin.php?act=thuoc';</script>";
    else echo "<script>alert('Thêm thuốc thất bại!');</script>";
}

// 2. Xử lý Sửa thuốc
if (isset($_POST["btn_suathuoc"])) {
    $kq = $p->sua_thuoc($_POST["thuoc_id"], $_POST["ten_thuoc"], $_POST["don_vi_tinh"], $_POST["gia"], $_POST["so_luong_ton"], $_POST["chi_dinh"]);
    if ($kq) echo "<script>alert('Cập nhật thông tin thuốc thành công!'); window.location.href='dashboard_admin.php?act=thuoc';</script>";
    else echo "<script>alert('Cập nhật thất bại!');</script>";
}

// 3. Xử lý Xóa thuốc
if (isset($_GET["xoa"])) {
    $kq = $p->xoa_thuoc($_GET["xoa"]);
    if ($kq) echo "<script>alert('Xóa thuốc thành công!'); window.location.href='dashboard_admin.php?act=thuoc';</script>";
    else echo "<script>alert('Xóa thất bại (thuốc có thể đang được sử dụng trong đơn thuốc)!');</script>";
}

$ds_thuoc = $p->get_ds_thuoc();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Quản Lý Thông Tin Thuốc</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalThemThuoc">
            <i class="fas fa-plus me-1"></i> Thêm thuốc mới
        </button>
    </div>

    <div class="table-responsive bg-white p-3 shadow-sm rounded">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>STT</th>
                    <th>Mã Thuốc</th>
                    <th>Tên thuốc</th>
                    <th>Đơn vị</th>
                    <th>Giá (VNĐ)</th>
                    <th>Số lượng tồn</th>
                    <th>Chỉ định</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($ds_thuoc && $ds_thuoc->num_rows > 0): $stt = 1; while($t = $ds_thuoc->fetch_assoc()): ?>
                <tr>
                    <td class="text-center"><?php echo $stt++; ?></td>
                    <td class="text-center fw-bold"><?php echo $t['ma_thuoc']; ?></td>
                    <td><b><?php echo $t['ten_thuoc']; ?></b></td>
                    <td class="text-center"><?php echo $t['don_vi_tinh']; ?></td>
                    <td class="text-end"><?php echo number_format($t['gia'], 0, ',', '.'); ?></td>
                    <td class="text-center"><?php echo $t['so_luong_ton']; ?></td>
                    <td><?php echo $t['chi_dinh']; ?></td>
                    <td class="text-center">
                        <!-- Nút kích hoạt Modal Sửa -->
                        <button class="btn btn-warning btn-sm text-white me-1" data-bs-toggle="modal" data-bs-target="#modalSuaThuoc<?php echo $t['thuoc_id']; ?>">
                            <i class="fas fa-edit"></i> Sửa
                        </button>
                        <!-- Nút Xóa -->
                        <a href="dashboard_admin.php?act=thuoc&xoa=<?php echo $t['thuoc_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa thuốc này không?');">
                            <i class="fas fa-trash"></i> Xóa
                        </a>
                    </td>
                </tr>

                <!-- MODAL SỬA THUỐC CHO TỪNG DÒNG -->
                <div class="modal fade" id="modalSuaThuoc<?php echo $t['thuoc_id']; ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form method="POST">
                                <div class="modal-header bg-warning text-white">
                                    <h5 class="modal-title">Sửa Thông Tin Thuốc</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="thuoc_id" value="<?php echo $t['thuoc_id']; ?>">
                                    <div class="mb-3">
                                        <label>Tên thuốc</label>
                                        <input type="text" class="form-control" name="ten_thuoc" value="<?php echo $t['ten_thuoc']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Đơn vị tính</label>
                                        <input type="text" class="form-control" name="don_vi_tinh" value="<?php echo $t['don_vi_tinh']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Giá</label>
                                        <input type="number" step="0.01" min="0" class="form-control" name="gia" value="<?php echo $t['gia']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Số lượng tồn</label>
                                        <input type="number" step="1" min="0" class="form-control" name="so_luong_ton" value="<?php echo $t['so_luong_ton']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Chỉ định</label>
                                        <textarea class="form-control" name="chi_dinh"><?php echo $t['chi_dinh']; ?></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="btn_suathuoc" class="btn btn-warning text-white">Cập nhật</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- KẾT THÚC MODAL SỬA -->

                <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL THÊM THUỐC MỚI -->
<div class="modal fade" id="modalThemThuoc" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Thêm Thuốc Mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label>Tên thuốc</label><input type="text" class="form-control" name="ten_thuoc" required></div>
                    <div class="mb-3"><label>Đơn vị tính</label><input type="text" class="form-control" name="don_vi_tinh" required></div>
                    <div class="mb-3"><label>Giá</label><input type="number" step="0.01" min="0" class="form-control" name="gia" required></div>
                    <div class="mb-3"><label>Số lượng tồn</label><input type="number" step="1" min="0" class="form-control" name="so_luong_ton" required></div>
                    <div class="mb-3"><label>Chỉ định</label><textarea class="form-control" name="chi_dinh"></textarea></div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="btn_themthuoc" class="btn btn-primary">Lưu thuốc</button>
                </div>
            </form>
        </div>
    </div>
</div>