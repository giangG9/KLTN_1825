<?php
include_once("control/c_qlphkh.php");
$benh_nhan_id =$_SESSION["benh_nhan_id"] ?? 0;
$ds_ls = (new C_qlphkh())->get_lichsu_benhnhan($benh_nhan_id);
?>
<div class="container-fluid">
    <h3 class="fw-bold mb-3"><i class="fas fa-history text-primary me-2"></i> Lịch sử khám chữa bệnh</h3>
    <div class="table-responsive bg-white p-3 shadow-sm rounded">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr><th>Mã Lịch</th><th>Ngày giờ khám</th><th>Bác sĩ</th><th>Chuyên khoa</th><th>Lý do khám</th><th>Trạng thái</th></tr>
            </thead>
            <tbody>
                <?php if ($ds_ls &&$ds_ls->num_rows > 0): while($row =$ds_ls->fetch_assoc()): 
                    $ma_lich_formatted = "LK" . str_pad($row['lich_kham_id'], 4, '0', STR_PAD_LEFT);
                ?>
                <tr>
                    <td class="text-center fw-bold">
                        <a href="dashboard_benhnhan.php?act=lichsu&action=chitiet&id=<?php echo $row['lich_kham_id']; ?>" class="text-decoration-none">
                            <?php echo $ma_lich_formatted; ?>
                        </a>
                    </td>
                    <td class="text-center"><?php echo date("d/m/Y H:i", strtotime($row['ngay_gio_kham'])); ?></td>
                    <td><?php echo $row['ten_bac_si']; ?></td>
                    <td class="text-center"><?php echo $row['ten_khoa']; ?></td>
                    <td><?php echo $row['ly_do_kham']; ?></td>
                    <td class="text-center"><span class="badge bg-info"><?php echo $row['trang_thai_lich_kham']; ?></span></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="6" class="text-center text-muted">Bạn chưa có lịch sử khám bệnh nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>