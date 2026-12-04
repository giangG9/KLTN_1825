<?php
include_once("control/c_qlphkh.php");
$u_id = $_SESSION["nguoi_dung_id"] ?? 0;
$ds_tb = (new C_qlphkh())->get_thongbao($u_id);
?>
<div class="container-fluid">
    <h3 class="fw-bold mb-3"><i class="fas fa-bell text-primary me-2"></i> Hộp thư thông báo</h3>
    <div class="list-group">
        <?php if ($ds_tb && $ds_tb->num_rows > 0): while($tb = $ds_tb->fetch_assoc()): ?>
        <div class="list-group-item list-group-item-action mb-2 shadow-sm rounded border-start border-primary border-4">
            <div class="d-flex w-100 justify-content-between">
                <h5 class="mb-1 text-primary fw-bold"><?php echo htmlspecialchars($tb['tieu_de']); ?></h5>
                <small class="text-muted"><?php echo date("d/m/Y H:i", strtotime($tb['ngay_tao'])); ?></small>
            </div>
            <p class="mb-1"><?php echo htmlspecialchars($tb['noi_dung']); ?></p>
        </div>
        <?php endwhile; else: ?>
        <div class="alert alert-info">Không có thông báo mới.</div>
        <?php endif; ?>
    </div>
</div>