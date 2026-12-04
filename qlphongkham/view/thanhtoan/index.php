<?php
include_once("control/c_qlphkh.php");
$p = new C_qlphkh();
$bn_id = $_SESSION["benh_nhan_id"] ?? 0;

// Xử lý khi bệnh nhân bấm chọn hình thức thanh toán (Tiền mặt hoặc Chuyển khoản)
if (isset($_POST["btn_chon_hinhthuc"])) {
    $hoa_don_id = $_POST["hoa_don_id"];
    $hinh_thuc = $_POST["hinh_thuc"]; // nhận giá trị 'tien_mat' hoặc 'chuyen_khoan'
    
    // Cập nhật hình thức thanh toán nhưng giữ trạng thái là 'chua_thanh_toan' chờ thu ngân xác nhận
    $p->chon_hinhthuc_thanhtoan($hoa_don_id, $hinh_thuc);
    
    echo "<script>alert('Đã chọn hình thức thanh toán thành công!'); window.location.href='dashboard_benhnhan.php?act=thanhtoan';</script>";
}

// Xử lý nút hủy chọn lại hình thức nếu muốn đổi ý
if (isset($_GET["huychon"])) {
    $hoa_don_id_huy = $_GET["huy_id"] ?? $_GET["huychon"]; // tương thích với các biến GET
    // Reset lại hình thức về rỗng để bệnh nhân chọn lại
    $p->chon_hinhthuc_thanhtoan($hoa_don_id_huy, NULL);
    echo "<script>window.location.href='dashboard_benhnhan.php?act=thanhtoan';</script>";
}

$ds_hd = $p->get_hoadon_benhnhan($bn_id);

// Lọc danh sách chỉ lấy hóa đơn chưa thanh toán
$list_hd_chua_tt = [];
if ($ds_hd && $ds_hd->num_rows > 0) {
    while ($hd = $ds_hd->fetch_assoc()) {
        if ($hd['trang_thai_thanh_toan'] != 'da_thanh_toan') {
            $list_hd_chua_tt[] = $hd;
        }
    }
}
?>
<div class="container-fluid">
    <h3 class="fw-bold mb-3"><i class="fas fa-credit-card text-primary me-2"></i> Thanh toán viện phí trực tuyến</h3>
    <div class="table-responsive bg-white p-3 shadow-sm rounded">
        <table class="table table-bordered align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>Mã Hóa Đơn</th>
                    <th>Số Tiền</th>
                    <th>Ngày Tạo</th>
                    <th>Hình Thức Thanh Toán</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác / Quét Mã QR</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($list_hd_chua_tt) > 0): foreach($list_hd_chua_tt as $hd): 
                    $ma_hd_formatted = "HD" . str_pad($hd['hoa_don_id'], 4, "0", STR_PAD_LEFT);
                ?>
                <tr>
                    <td class="text-center fw-bold"><?php echo $ma_hd_formatted; ?></td>
                    <td class="text-end fw-bold text-danger"><?php echo number_format($hd['tong_tien'], 0, ',', '.'); ?> VNĐ</td>
                    <td class="text-center"><?php echo date("d/m/Y H:i", strtotime($hd['ngay_tao'])); ?></td>
                    
                    <!-- Cột hiển thị hình thức do bệnh nhân chọn -->
                    <td class="text-center">
                        <?php 
                            if ($hd['hinh_thuc_thanh_toan'] == 'tien_mat') {
                                echo '<span class="badge bg-secondary">Tiền mặt (Tại quầy)</span>';
                            } elseif ($hd['hinh_thuc_thanh_toan'] == 'chuyen_khoan') {
                                echo '<span class="badge bg-info">Chuyển khoản ngân hàng</span>';
                            } else {
                                echo '<span class="text-muted">Chưa chọn hình thức</span>';
                            }
                        ?>
                    </td>

                    <!-- Cột trạng thái thanh toán -->
                    <td class="text-center">
                        <span class="badge bg-warning text-dark">Chờ thu ngân xác nhận</span>
                    </td>

                    <!-- Cột thao tác cho bệnh nhân -->
                    <td class="text-center">
                        <?php if (empty($hd['hinh_thuc_thanh_toan'])): ?>
                            <!-- Bệnh nhân chọn 1 trong 2 hình thức -->
                            <form method="POST" class="d-inline-flex gap-2">
                                <input type="hidden" name="hoa_don_id" value="<?php echo $hd['hoa_don_id']; ?>">
                                <input type="hidden" name="hinh_thuc" id="hinh_thuc_<?php echo $hd['hoa_don_id']; ?>">
                                
                                <button type="submit" name="btn_chon_hinhthuc" onclick="document.getElementById('hinh_thuc_<?php echo $hd['hoa_don_id']; ?>').value='tien_mat'" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-money-bill-wave me-1"></i> Tiền Mặt
                                </button>
                                <button type="submit" name="btn_chon_hinhthuc" onclick="document.getElementById('hinh_thuc_<?php echo $hd['hoa_don_id']; ?>').value='chuyen_khoan'" class="btn btn-primary btn-sm">
                                    <i class="fas fa-qrcode me-1"></i> Chuyển Khoản
                                </button>
                            </form>
                        <?php elseif ($hd['hinh_thuc_thanh_toan'] == 'chuyen_khoan'): ?>
                            <!-- Nếu đã chọn chuyển khoản: Hiện nút xem mã QR và nút chọn lại -->
                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#qrModal<?php echo $hd['hoa_don_id']; ?>">
                                <i class="fas fa-qrcode me-1"></i> Xem Mã QR Thanh Toán
                            </button>
                            <a href="dashboard_benhnhan.php?act=thanhtoan&huychon=<?php echo $hd['hoa_don_id']; ?>" class="btn btn-outline-danger btn-sm ms-1">Chọn lại</a>

                            <!-- Modal hiển thị mã QR kèm giá tiền và thông tin -->
                            <div class="modal fade" id="qrModal<?php echo $hd['hoa_don_id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title"><i class="fas fa-qrcode me-2"></i> Quét Mã QR Chuyển Khoản</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <p class="mb-1 text-muted">Số tiền cần thanh toán:</p>
                                            <h4 class="text-danger fw-bold mb-3"><?php echo number_format($hd['tong_tien'], 0, ',', '.'); ?> VNĐ</h4>
                                            
                                            <p class="mb-1 text-muted">Nội dung chuyển khoản:</p>
                                            <p class="fw-bold bg-light p-2 border rounded">TT <?php echo $ma_hd_formatted; ?></p>
                                            
                                            <!-- Ảnh mã QR VietQR tự động sinh số tiền và nội dung -->
                                            <div class="p-2 border bg-white d-inline-block rounded shadow-sm">
                                                <img src="https://img.vietqr.io/image/VCB-0383485805-compact2.png?amount=<?php echo $hd['tong_tien']; ?>&addInfo=TT%20<?php echo $ma_hd_formatted; ?>" alt="Mã QR thanh toán" class="img-fluid" style="max-width: 230px;">
                                            </div>
                                            
                                            <p class="text-muted small mt-3 mb-0">Hệ thống sẽ cập nhật trạng thái "Đã thanh toán" ngay sau khi Thu Ngân kiểm tra và xác nhận tại quầy.</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Đóng</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <span class="text-muted small">Đã đăng ký thanh toán tiền mặt tại quầy.</span>
                            <a href="dashboard_benhnhan.php?act=thanhtoan&huychon=<?php echo $hd['hoa_don_id']; ?>" class="btn btn-outline-danger btn-sm ms-2">Đổi ý</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Không có hóa đơn viện phí nào cần thanh toán.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>