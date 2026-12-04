<?php
$p = new C_qlphkh();

// Lấy bac_si_id của bác sĩ đang đăng nhập dựa trên session nguoi_dung_id
$nguoi_dung_id_bs = $_SESSION["nguoi_dung_id"] ?? 0;
$rs_bs = $p->get_bacsi($nguoi_dung_id_bs);
$bac_si_id = 0;
if ($rs_bs && $rs_bs->num_rows > 0) {
    $row_bs = $rs_bs->fetch_assoc();
    $bac_si_id = $row_bs['bac_si_id'];
}

// Xử lý khi bác sĩ bấm nút lưu đơn thuốc
if (isset($_POST["btn_luudonthuoc"])) {
    $ho_so_id = $_POST["ho_so_id"];
    $ghi_chu = $_POST["ghi_chu"];
    
    $thuoc_ids = $_POST["thuoc_id"];
    $so_luongs = $_POST["so_luong"];
    $lieu_dungs = $_POST["lieu_dung"];
    $don_gias = $_POST["don_gia"];

    $danh_sach_thuoc = [];
    for ($i = 0; $i < count($thuoc_ids); $i++) {
        if (!empty($thuoc_ids[$i]) && intval($so_luongs[$i]) > 0) {
            $danh_sach_thuoc[] = [
                'thuoc_id' => $thuoc_ids[$i],
                'so_luong' => $so_luongs[$i],
                'lieu_dung' => $lieu_dungs[$i],
                'don_gia' => $don_gias[$i]
            ];
        }
    }

    if (!empty($danh_sach_thuoc)) {
        $kq = $p->ke_don_thuoc($ho_so_id, $ghi_chu, $danh_sach_thuoc);
        if ($kq) {
            echo "<script>alert('Kê đơn thuốc thành công!'); window.location.href='dashboard_bacsi.php?act=kedonthuoc';</script>";
        } else {
            echo "<script>alert('Kê đơn thuốc thất bại (kiểm tra lại số lượng tồn kho)!');</script>";
        }
    } else {
        echo "<script>alert('Vui lòng chọn ít nhất một loại thuốc!');</script>";
    }
}

// Lấy danh sách hồ sơ bệnh án của đúng bác sĩ này và chưa được kê đơn
$ds_hoso = $p->get_ds_hoso_chua_kedon($bac_si_id);
$ds_thuoc = $p->get_ds_thuoc_kendon();
?>

<div class="container-fluid">
    <h3 class="mb-4 text-success fw-bold"><i class="fas fa-pills me-2"></i> Kê Đơn Thuốc Cho Bệnh Nhân</h3>

    <form method="POST">
        <div class="row">
            <!-- Thông tin chung đơn thuốc -->
            <div class="col-md-4">
                <div class="card shadow-sm p-4 bg-white mb-4">
                    <h5 class="card-title mb-3 text-primary">Thông Tin Hồ Sơ Khám</h5>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Chọn Hồ Sơ Bệnh Án</label>
                        <select class="form-select" name="ho_so_id" required>
                            <option value="">-- Chọn hồ sơ bệnh án --</option>
                            <?php if ($ds_hoso && $ds_hoso->num_rows > 0): 
                                while($hs = $ds_hoso->fetch_assoc()): ?>
                                <option value="<?php echo $hs['ho_so_id']; ?>">
                                    [HS <?php echo $hs['ho_so_id']; ?>] - BN: <?php echo $hs['ten_benh_nhan']; ?> (CĐ: <?php echo $hs['chan_doan']; ?>)
                                </option>
                            <?php endwhile; else: ?>
                                <option value="" disabled>Không có hồ sơ chờ kê đơn</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Lời dặn / Ghi chú của Bác sĩ</label>
                        <textarea class="form-control" name="ghi_chu" rows="3" placeholder="Uống nhiều nước, tái khám sau 1 tuần..."></textarea>
                    </div>

                    <button type="submit" name="btn_luudonthuoc" class="btn btn-success w-100 fw-bold py-2">
                        <i class="fas fa-save me-1"></i> Lưu & Hoàn Tất Đơn Thuốc
                    </button>
                </div>
            </div>

            <!-- Chi tiết chọn thuốc -->
            <div class="col-md-8">
                <div class="card shadow-sm p-4 bg-white">
                    <h5 class="card-title mb-3 text-primary">Danh Sách Thuốc Kê Đơn</h5>
                    <div id="danh-sach-chi-tiet">
                        <div class="row g-2 mb-3 align-items-end border-bottom pb-3 item-thuoc">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Thuốc</label>
                                <select class="form-select thuoc-select" name="thuoc_id[]" required>
                                    <option value="">-- Chọn thuốc --</option>
                                    <?php if ($ds_thuoc && $ds_thuoc->num_rows > 0): 
                                        mysqli_data_seek($ds_thuoc, 0);
                                        while($t = $ds_thuoc->fetch_assoc()): ?>
                                        <option value="<?php echo $t['thuoc_id']; ?>" data-gia="<?php echo $t['gia']; ?>">
                                            <?php echo $t['ten_thuoc']; ?> (Tồn: <?php echo $t['so_luong_ton']; ?>) - <?php echo number_format($t['gia']); ?>đ
                                        </option>
                                    <?php endwhile; endif; ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold">Số lượng</label>
                                <input type="number" class="form-control" name="so_luong[]" min="1" value="1" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold">Đơn giá</label>
                                <input type="text" class="form-control don-gia-input" name="don_gia[]" readonly value="0">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Cách dùng / Liều dùng</label>
                                <input type="text" class="form-control" name="lieu_dung[]" placeholder="Sáng 1, chiều 1..." required>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger btn-sm xoa-thuoc" style="display:none;"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>

                    <button type="button" id="them-dong-thuoc" class="btn btn-outline-primary btn-sm mt-2">
                        <i class="fas fa-plus me-1"></i> Thêm loại thuốc khác
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- Bảng danh sách các đơn thuốc đã kê -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm p-4 bg-white">
                <h5 class="card-title mb-3 text-primary"><i class="fas fa-list-alt me-2"></i> Danh Sách Đơn Thuốc Đã Kê Gần Đây</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-success text-center">
                            <tr>
                                <th>Mã ĐT</th>
                                <th>Mã HS</th>
                                <th>Bệnh nhân</th>
                                <th>Bác sĩ kê</th>
                                <th>Ngày kê</th>
                                <th>Ghi chú</th>
                                <th>Chi tiết thuốc</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ds_don = $p->get_ds_donthuoc();
                            if ($ds_don && $ds_don->num_rows > 0) {
                                while ($dt = $ds_don->fetch_assoc()) {
                            ?>
                            <tr>
                                <td class="text-center fw-bold"><?php echo $dt['don_thuoc_id']; ?></td>
                                <td class="text-center"><?php echo $dt['ho_so_id']; ?></td>
                                <td><?php echo $dt['ten_benh_nhan']; ?> (<?php echo $dt['ma_benh_nhan']; ?>)</td>
                                <td><?php echo $dt['ten_bac_si']; ?></td>
                                <td class="text-center"><?php echo $dt['ngay_ke']; ?></td>
                                <td><?php echo $dt['ghi_chu']; ?></td>
                                <td>
                                    <ul class="mb-0 ps-3">
                                        <?php
                                        $ct_thuoc = (new M_qlphkh())->get_chitietdonthuoc_by_id($dt['don_thuoc_id']);
                                        if ($ct_thuoc && $ct_thuoc->num_rows > 0) {
                                            while ($t = $ct_thuoc->fetch_assoc()) {
                                                echo "<li><b>{$t['ten_thuoc']}</b>: {$t['so_luong']} {$t['don_vi_tinh']} ({$t['lieu_dung']})</li>";
                                            }
                                        }
                                        ?>
                                    </ul>
                                </td>
                            </tr>
                            <?php 
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center text-muted'>Chưa có đơn thuốc nào được lưu trên hệ thống.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript hỗ trợ thêm dòng thuốc động và tự động điền đơn giá -->
<script>
document.addEventListener('change', function(e) {
    if (e.target && e.target.classList.contains('thuoc-select')) {
        let selectedOption = e.target.options[e.target.selectedIndex];
        let gia = selectedOption.getAttribute('data-gia') || 0;
        let row = e.target.closest('.item-thuoc');
        row.querySelector('.don-gia-input').value = gia;
    }
});

document.getElementById('them-dong-thuoc').addEventListener('click', function() {
    let container = document.getElementById('danh-sach-chi-tiet');
    let firstRow = container.querySelector('.item-thuoc');
    let newRow = firstRow.cloneNode(true);
    
    newRow.querySelector('select').value = '';
    newRow.querySelector('input[name="so_luong[]"]').value = 1;
    newRow.querySelector('.don-gia-input').value = 0;
    newRow.querySelector('input[name="lieu_dung[]"]').value = '';
    newRow.querySelector('.xoa-thuoc').style.display = 'block';
    
    container.appendChild(newRow);
});

document.addEventListener('click', function(e) {
    if (e.target && (e.target.classList.contains('xoa-thuoc') || e.target.closest('.xoa-thuoc'))) {
        let row = e.target.closest('.item-thuoc');
        row.remove();
    }
});
</script>