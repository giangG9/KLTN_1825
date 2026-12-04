<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once("../../control/c_qlphkh.php");

$p = new C_qlphkh();

// Nhận vào ID của hóa đơn
$hoa_don_id = $_GET['id'] ?? 0;

$ds_hd = $p->get_ds_hoadon();
$hd = null;
if ($ds_hd) {
    while ($row = $ds_hd->fetch_assoc()) {
        if ($row['hoa_don_id'] == $hoa_don_id) {
            $hd = $row;
            break;
        }
    }
}

if (!$hd) {
    echo "Không tìm thấy thông tin hóa đơn!";
    exit();
}

$data = $p->get_chitiet_lichsu($hd['lich_kham_id']);
$ctdv = $data['chitietdichvu'] ?? null;
$ctdt = $data['chitietdonthuoc'] ?? null;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hóa Đơn Thanh Toán <?php echo $hd['hoa_don_id']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Times New Roman', Times, serif; background-color: #f8f9fa; }
        .invoice-box {
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            background: #fff;
        }
        @media print {
            .no-print { display: none !important; }
            .invoice-box { box-shadow: none; border: none; width: 100%; margin: 0; padding: 0; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="text-center my-3 no-print">
        <button onclick="window.print()" class="btn btn-success fw-bold px-4 rounded-pill">
            <i class="fas fa-print me-2"></i> In Hóa Đơn / Xuất PDF
        </button>
        <button onclick="window.close()" class="btn btn-secondary fw-bold px-4 rounded-pill ms-2">
            <i class="fas fa-times me-2"></i> Đóng
        </button>
    </div>

    <div class="invoice-box">
        <!-- Header Bệnh viện -->
        <div class="row border-bottom pb-3 mb-3">
            <div class="col-8">
                <h4 class="fw-bold text-uppercase mb-1" style="color: #007687;">BỆNH VIỆN ĐA KHOA DIAMOND</h4>
                <p class="mb-0 small">Địa chỉ: 123 Đường Sức Khỏe, TP. Hồ Chí Minh</p>
                <p class="mb-0 small">Điện thoại: (028) 3838 8888 - Hotline: 1900 1234</p>
            </div>
            <div class="col-4 text-end">
                <h5 class="fw-bold text-danger mb-1">HÓA ĐƠN VIỆN PHÍ</h5>
                <p class="mb-0 small">Mã HĐ: <strong><?php echo $hd['hoa_don_id']; ?></strong></p>
                <p class="mb-0 small">Ngày: <?php echo date('d/m/Y H:i'); ?></p>
            </div>
        </div>

        <!-- Thông tin Bệnh nhân -->
        <div class="row mb-3">
            <div class="col-6">
                <p class="mb-1"><strong>Họ tên bệnh nhân:</strong> <?php echo htmlspecialchars($hd['ten_benh_nhan']); ?></p>
                <p class="mb-1"><strong>Mã bệnh nhân:</strong> <?php echo htmlspecialchars($hd['ma_benh_nhan']); ?></p>
                <p class="mb-1"><strong>Mã hồ sơ khám:</strong> <?php echo $hd['ho_so_id']; ?></p>
            </div>
            <div class="col-6 text-end">
                <p class="mb-1"><strong>Hình thức thanh toán:</strong> <?php echo strtoupper(str_replace('_', ' ', $hd['hinh_thuc_thanh_toan'])); ?></p>
                <p class="mb-1"><strong>Trạng thái:</strong> <span class="badge bg-success">Đã thanh toán</span></p>
            </div>
        </div>

        <!-- Bảng chi tiết dịch vụ & Thuốc -->
        <table class="table table-bordered mb-3">
            <thead class="table-light text-center">
                <tr>
                    <th>STT</th>
                    <th>Nội dung thanh toán</th>
                    <th>Số lượng</th>
                    <th>Đơn giá (VNĐ)</th>
                    <th>Thành tiền (VNĐ)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">1</td>
                    <td>Chi phí khám bệnh &amp; chẩn đoán chuyên khoa</td>
                    <td class="text-center">1</td>
                    <td class="text-end">200.000</td>
                    <td class="text-end">200.000</td>
                </tr>
                <?php
                $stt = 2;

                // Danh sách dịch vụ đã làm (chitietdichvu JOIN dichvu)
                if ($ctdv && $ctdv->num_rows > 0):
                    while ($dv = $ctdv->fetch_assoc()):
                        $so_luong_dv = isset($dv['so_luong']) && (int)$dv['so_luong'] > 0 ? (int)$dv['so_luong'] : 1;
                        // Kiểm tra tên cột giá thực tế nếu khác don_gia / gia_dich_vu
                        $don_gia_dv = $dv['don_gia'] ?? ($dv['gia_dich_vu'] ?? 0);
                        $thanh_tien_dv = $dv['thanh_tien'] ?? ($so_luong_dv * $don_gia_dv);
                ?>
                <tr>
                    <td class="text-center"><?php echo $stt++; ?></td>
                    <td>Dịch vụ: <?php echo htmlspecialchars($dv['ten_dich_vu']); ?></td>
                    <td class="text-center"><?php echo $so_luong_dv; ?></td>
                    <td class="text-end"><?php echo number_format($don_gia_dv); ?></td>
                    <td class="text-end"><?php echo number_format($thanh_tien_dv); ?></td>
                </tr>
                <?php
                    endwhile;
                endif;

                // Danh sách thuốc đã kê
                if ($ctdt && $ctdt->num_rows > 0):
                    while ($t = $ctdt->fetch_assoc()):
                        $thanh_tien_thuoc = $t['so_luong'] * $t['don_gia'];
                ?>
                <tr>
                    <td class="text-center"><?php echo $stt++; ?></td>
                    <td>Thuốc: <?php echo htmlspecialchars($t['ten_thuoc']); ?> (<?php echo htmlspecialchars($t['don_vi_tinh']); ?>)</td>
                    <td class="text-center"><?php echo $t['so_luong']; ?></td>
                    <td class="text-end"><?php echo number_format($t['don_gia']); ?></td>
                    <td class="text-end"><?php echo number_format($thanh_tien_thuoc); ?></td>
                </tr>
                <?php
                    endwhile;
                endif;
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Tổng tiền thanh toán:</th>
                    <th class="text-end text-danger fs-5"><?php echo number_format($hd['tong_tien']); ?> VNĐ</th>
                </tr>
            </tfoot>
        </table>

        <!-- Chữ ký xác nhận -->
        <div class="row text-center mt-4 pt-3">
            <div class="col-6">
                <p class="fw-bold mb-5">Người nộp tiền</p>
                <p class="text-muted small">(Ký và ghi rõ họ tên)</p>
            </div>
            <div class="col-6">
                <p class="fw-bold mb-5">Thu ngân xác nhận</p>
                <p class="text-muted small">(Ký và đóng dấu)</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>