<?php
include_once("control/c_qlphkh.php");
$p = new C_qlphkh();

// Xử lý khi Thu ngân xác nhận đã nhận tiền thành công
if (isset($_POST["btn_xacnhan_thanhtoan"])) {
    $hoa_don_id = (int)$_POST["hoa_don_id"];
    $kq = $p->xacnhan_thanhtoan_thungan($hoa_don_id);
    if ($kq) {
        echo "<script>alert('Xác nhận thanh toán hóa đơn " . $hoa_don_id . " thành công!'); window.location.href='dashboard_thungan.php?act=hoadon';</script>";
    } else {
        echo "<script>alert('Có lỗi xảy ra, vui lòng thử lại!');</script>";
    }
}

$ds_hoadon = $p->get_ds_hoadon();
?>

<div class="container-fluid">
    <h3 class="mb-4 text-success fw-bold"><i class="fas fa-cash-register me-2"></i> Quản Lý Hóa Đơn & Thanh Toán (Thu Ngân)</h3>

    <div class="card shadow-sm p-4 bg-white">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-success text-center">
                    <tr>
                        <th>Mã HĐ</th>
                        <th>Mã BN</th>
                        <th>Tên Bệnh Nhân</th>
                        <th>Tổng Tiền</th>
                        <th>Hình Thức Chọn</th>
                        <th>Trạng Thái</th>
                        <th>Thao Tác / In Hóa Đơn</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($ds_hoadon && $ds_hoadon->num_rows > 0): 
                        while ($hd = $ds_hoadon->fetch_assoc()): 
                            $tien_thuc_thu = (float)($hd['tong_tien'] ?? 0);
                    ?>
                    <tr>
                        <td class="text-center fw-bold"><?php echo (int)$hd['hoa_don_id']; ?></td>
                        <td class="text-center"><?php echo htmlspecialchars($hd['ma_benh_nhan']); ?></td>
                        <td><?php echo htmlspecialchars($hd['ten_benh_nhan']); ?></td>
                        <td class="text-end fw-bold text-danger"><?php echo number_format($tien_thuc_thu); ?> VNĐ</td>
                        <td class="text-center">
                            <?php 
                            if ($hd['hinh_thuc_thanh_toan'] == 'tien_mat') {
                                echo '<span class="badge bg-info text-dark"><i class="fas fa-money-bill-wave me-1"></i> Tiền mặt</span>';
                            } elseif ($hd['hinh_thuc_thanh_toan'] == 'chuyen_khoan') {
                                echo '<span class="badge bg-primary"><i class="fas fa-university me-1"></i> Chuyển khoản</span>';
                            } else {
                                echo '<span class="badge bg-secondary">' . htmlspecialchars($hd['hinh_thuc_thanh_toan'] ?: 'Chưa chọn') . '</span>';
                            }
                            ?>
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
                                <form method="POST" onsubmit="return confirm('Bạn có chắc chắn đã nhận đủ tiền cho Hóa đơn <?php echo (int)$hd['hoa_don_id']; ?>?');" class="d-inline">
                                    <input type="hidden" name="hoa_don_id" value="<?php echo (int)$hd['hoa_don_id']; ?>">
                                    <button type="submit" name="btn_xacnhan_thanhtoan" class="btn btn-success btn-sm fw-bold">
                                        <i class="fas fa-check me-1"></i> Xác Nhận Đã Nhận Tiền
                                    </button>
                                </form>
                            <?php else: ?>
                                <a href="view/hoadon/in_hoadon.php?id=<?php echo (int)$hd['hoa_don_id']; ?>" target="_blank" class="btn btn-outline-success btn-sm fw-bold">
                                    <i class="fas fa-print me-1"></i> In Hóa Đơn
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="7" class="text-center text-muted">Không có dữ liệu hóa đơn.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>