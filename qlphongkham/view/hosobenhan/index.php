<?php
include_once("control/c_qlphkh.php");
$ds_hs = (new C_qlphkh())->get_ds_hosobenhan();
?>
<div class="container-fluid">
    <h3 class="mb-4">Quản Lý Hồ Sơ Bệnh Án Điện Tử</h3>
    <div class="table-responsive bg-white p-3 shadow-sm rounded">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr><th>Mã Hồ Sơ</th><th>Bệnh Nhân</th><th>Bác Sĩ Khám</th><th>Chẩn Đoán</th><th>Triệu Chứng</th><th>Kết Luận</th><th>Ngày Khám</th></tr>
            </thead>
            <tbody>
                <?php if ($ds_hs && $ds_hs->num_rows > 0): while($h = $ds_hs->fetch_assoc()): ?>
                <tr>
                    <td class="text-center fw-bold">HS<?php echo str_pad($h['ho_so_id'], 4, "0", STR_PAD_LEFT); ?></td>
                    <td><b><?php echo $h['ten_benh_nhan']; ?></b> (<?php echo $h['ma_benh_nhan']; ?>)</td>
                    <td><?php echo $h['ten_bac_si']; ?></td>
                    <td class="text-danger fw-bold"><?php echo $h['chan_doan']; ?></td>
                    <td><?php echo $h['trieu_chung']; ?></td>
                    <td><?php echo $h['ket_luan']; ?></td>
                    <td class="text-center"><?php echo date("d/m/Y H:i", strtotime($h['ngay_kham'])); ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="7" class="text-center text-muted">Chưa có hồ sơ bệnh án nào được ghi nhận.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>