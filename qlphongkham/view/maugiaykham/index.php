<?php
include_once("control/c_qlphkh.php");
$p = new C_qlphkh();
if (isset($_POST["btn_themmau"])) {
    $p->them_maugiaykham($_POST["ten_mau"], $_POST["loai_mau"], $_POST["noi_dung_mau"]);
    echo "<script>window.location.href='dashboard_admin.php?act=maugiaykham';</script>";
}
$ds_m = $p->get_ds_maugiaykham();
?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Quản Lý Các Mẫu Giấy Khám Bệnh</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalMau"><i class="fas fa-plus me-1"></i> Tạo mẫu mới</button>
    </div>
    <div class="row">
        <?php if ($ds_m && $ds_m->num_rows > 0): while($m = $ds_m->fetch_assoc()): ?>
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-start border-success border-4">
                <div class="card-body">
                    <h5 class="card-title text-success font-bold"><?php echo $m['ten_mau']; ?></h5>
                    <h6 class="card-subtitle mb-2 text-muted">Loại: <?php echo $m['loai_mau']; ?></h6>
                    <p class="card-text bg-light p-2 rounded"><?php echo nl2br($m['noi_dung_mau']); ?></p>
                </div>
            </div>
        </div>
        <?php endwhile; endif; ?>
    </div>
</div>
<div class="modal fade" id="modalMau" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header bg-success text-white"><h5 class="modal-title">Thêm Mẫu Giấy Khám</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label>Tên mẫu</label><input type="text" class="form-control" name="ten_mau" required></div>
                    <div class="mb-3"><label>Loại mẫu</label><input type="text" class="form-control" name="loai_mau" required></div>
                    <div class="mb-3"><label>Nội dung mẫu</label><textarea class="form-control" rows="4" name="noi_dung_mau" required></textarea></div>
                </div>
                <div class="modal-footer"><button type="submit" name="btn_themmau" class="btn btn-success">Lưu mẫu</button></div>
            </form>
        </div>
    </div>
</div>