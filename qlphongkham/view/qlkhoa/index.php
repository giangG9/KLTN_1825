<?php
if (!isset($_SESSION["dn"]) || $_SESSION["vaitro"] != 'admin') {
    header("location: index.php?dangnhap");
    exit();
}

$ctrl = new C_qlphkh();
$thongbao = "";
$loai_tb = "success";

$raw_xoa = $_GET["xoa_khoa"] ?? ($_GET["xoa_kho"] ?? "");
$raw_sua = $_GET["sua_khoa"] ?? ($_GET["sua_kho"] ?? "");

// 1. Xử lý Xóa
if ($raw_xoa !== "") {
    $id_xoa = (int)$raw_xoa;
    if ($id_xoa > 0) {
        $kq_xoa = $ctrl->xoa_khoa($id_xoa);
        if ($kq_xoa === "DANG_SU_DUNG" || $kq_xoa === "LOI_RANG_BUOC") {
            $thongbao = "Không thể xóa chuyên khoa vì đang có bác sĩ hoặc dữ liệu liên kết.";
            $loai_tb = "warning";
        } elseif ($kq_xoa === true || $kq_xoa === 1) {
            $thongbao = "Xóa chuyên khoa thành công.";
            $loai_tb = "success";
        } else {
            $thongbao = "Xóa chuyên khoa thất bại.";
            $loai_tb = "danger";
        }
    }
}

// 2. Xử lý Thêm / Cập nhật Sửa
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ma_khoa     = trim($_POST["ma_khoa"] ?? "");
    $ten_khoa    = trim($_POST["ten_khoa"] ?? "");
    $mo_ta       = trim($_POST["mo_ta"] ?? "");
    $khoa_id_sua = isset($_POST["khoa_id_sua"]) ? (int)$_POST["khoa_id_sua"] : 0;

    if ($ma_khoa === "" || $ten_khoa === "") {
        $thongbao = "Vui lòng nhập đầy đủ mã chuyên khoa và tên chuyên khoa.";
        $loai_tb = "danger";
    } elseif ($khoa_id_sua > 0) {
        $kq_sua = $ctrl->sua_khoa($khoa_id_sua, $ma_khoa, $ten_khoa, $mo_ta);
        if ($kq_sua === "TRUNG_MA_KHOA") {
            $thongbao = "Mã chuyên khoa đã tồn tại ở khoa khác.";
            $loai_tb = "warning";
        } elseif ($kq_sua === true || $kq_sua === 1) {
            $thongbao = "Cập nhật chuyên khoa thành công.";
            $loai_tb = "success";
        } else {
            $thongbao = "Cập nhật chuyên khoa thất bại.";
            $loai_tb = "danger";
        }
    } else {
        $kq_them = $ctrl->them_khoa($ma_khoa, $ten_khoa, $mo_ta);
        if ($kq_them === "TRUNG_MA_KHOA") {
            $thongbao = "Mã chuyên khoa đã tồn tại.";
            $loai_tb = "warning";
        } elseif ($kq_them === true || $kq_them === 1) {
            $thongbao = "Thêm chuyên khoa mới thành công.";
            $loai_tb = "success";
        } else {
            $thongbao = "Thêm chuyên khoa thất bại.";
            $loai_tb = "danger";
        }
    }
}

// 3. Lấy dữ liệu chuyên khoa cần sửa
$khoa_sua = null;
if ($raw_sua !== "") {
    $id_sua = (int)$raw_sua;
    if ($id_sua > 0) {
        $khoa_sua = $ctrl->get_chitiet_khoa($id_sua);
        if (!$khoa_sua) {
            $thongbao = "Không tìm thấy chuyên khoa cần chỉnh sửa.";
            $loai_tb = "warning";
        }
    }
}

// 4. Lấy danh sách chuyên khoa
$ds_khoa = $ctrl->get_ds_khoa();
?>

<style>
    .khoa-page .page-heading {
        color: #0f2942;
        font-weight: 700;
        font-size: 1.15rem;
    }
    .khoa-page .khoa-form-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px 20px;
    }
    .khoa-page .khoa-form-box.is-editing {
        background-color: #f4fbfc;
        border-color: #8bc6cf;
    }
    .khoa-page .form-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }
    .khoa-page .form-control {
        border-color: #cbd5e1;
        border-radius: 8px;
        font-size: 0.9rem;
        padding: 8px 12px;
        background-color: #ffffff;
    }
    .khoa-page .form-control:focus {
        border-color: #007687;
        box-shadow: 0 0 0 3px rgba(0, 118, 135, 0.12);
    }
    .khoa-page .btn-teal {
        background-color: #007687;
        border-color: #007687;
        color: #fff;
        font-weight: 500;
        border-radius: 8px;
    }
    .khoa-page .btn-teal:hover {
        background-color: #005f6b;
        border-color: #005f6b;
        color: #fff;
    }
    .khoa-page .khoa-table {
        border-color: #e2e8f0;
        margin-bottom: 0;
    }
    .khoa-page .khoa-table thead th {
        background-color: #f1f5f9;
        color: #334155;
        font-size: 0.82rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border-bottom-width: 1px;
        padding: 11px 14px;
    }
    .khoa-page .khoa-table tbody td {
        padding: 11px 14px;
        font-size: 0.9rem;
        color: #1e293b;
        border-color: #edf2f7;
    }
    .khoa-page .khoa-table tbody tr:hover {
        background-color: #f8fafc;
    }
    .khoa-page .ma-khoa-tag {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #005f6b;
        background-color: #e6f4f6;
    }
    .khoa-page .btn-icon-soft {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        font-size: 0.82rem;
    }
    .khoa-page .btn-edit-soft {
        color: #0f2942;
        background-color: #f1f5f9;
        border: 1px solid #cbd5e1;
    }
    .khoa-page .btn-edit-soft:hover {
        background-color: #e2e8f0;
        color: #0f2942;
    }
    .khoa-page .btn-del-soft {
        color: #b91c1c;
        background-color: #fef2f2;
        border: 1px solid #fecaca;
    }
    .khoa-page .btn-del-soft:hover {
        background-color: #fee2e2;
        color: #991b1b;
    }
</style>

<div class="khoa-page">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="page-heading mb-0">
            <i class="fas fa-stethoscope me-2" style="color: #007687;"></i>Quản lý chuyên khoa
        </h5>
        <?php if ($khoa_sua): ?>
            <a href="dashboard_admin.php?act=khoa" class="btn btn-sm btn-outline-secondary rounded-2">
                <i class="fas fa-arrow-left me-1"></i>Quay lại thêm mới
            </a>
        <?php endif; ?>
    </div>

    <?php if ($thongbao !== ""): ?>
        <div class="alert alert-<?php echo htmlspecialchars($loai_tb); ?> alert-dismissible fade show py-2 px-3 mb-3" role="alert" style="font-size: 0.9rem; border-radius: 8px;">
            <?php echo htmlspecialchars($thongbao); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 11px;"></button>
        </div>
    <?php endif; ?>

    <!-- FORM THÊM / SỬA -->
    <div id="formKhoaBox" class="khoa-form-box mb-4 <?php echo $khoa_sua ? 'is-editing' : ''; ?>">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-semibold" style="font-size: 0.92rem; color: <?php echo $khoa_sua ? '#005f6b' : '#0f2942'; ?>;">
                <?php if ($khoa_sua): ?>
                    <i class="fas fa-pen me-1"></i>Đang chỉnh sửa: <strong><?php echo htmlspecialchars($khoa_sua['ten_khoa']); ?></strong>
                <?php else: ?>
                    <i class="fas fa-plus me-1" style="color: #007687;"></i>Thêm chuyên khoa mới
                <?php endif; ?>
            </span>
        </div>

        <form method="POST" action="dashboard_admin.php?act=khoa">
            <?php if ($khoa_sua): ?>
                <input type="hidden" name="khoa_id_sua" value="<?php echo (int)$khoa_sua['khoa_id']; ?>">
            <?php endif; ?>

            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Mã chuyên khoa <span class="text-danger">*</span></label>
                    <input type="text" name="ma_khoa" class="form-control" placeholder="VD: K05" required
                           value="<?php echo htmlspecialchars($khoa_sua['ma_khoa'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tên chuyên khoa <span class="text-danger">*</span></label>
                    <input type="text" name="ten_khoa" class="form-control" placeholder="VD: Khoa Răng Hàm Mặt" required
                           value="<?php echo htmlspecialchars($khoa_sua['ten_khoa'] ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Mô tả</label>
                    <input type="text" name="mo_ta" class="form-control" placeholder="Mô tả ngắn gọn..."
                           value="<?php echo htmlspecialchars($khoa_sua['mo_ta'] ?? ''); ?>">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <?php if ($khoa_sua): ?>
                        <button type="submit" class="btn btn-teal w-100">
                            <i class="fas fa-check me-1"></i>Lưu
                        </button>
                        <a href="dashboard_admin.php?act=khoa" class="btn btn-outline-secondary" style="border-radius: 8px;">Hủy</a>
                    <?php else: ?>
                        <button type="submit" class="btn btn-teal w-100">
                            <i class="fas fa-plus me-1"></i>Thêm
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <?php if ($khoa_sua): ?>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var el = document.getElementById("formKhoaBox");
            if (el) el.scrollIntoView({ behavior: "smooth", block: "center" });
        });
    </script>
    <?php endif; ?>

    <!-- BẢNG DANH SÁCH -->
    <div class="table-responsive border rounded-3">
        <table class="table khoa-table align-middle">
            <thead>
                <tr>
                    <th style="width: 60px;">#</th>
                    <th style="width: 120px;">Mã khoa</th>
                    <th style="width: 24%;">Tên chuyên khoa</th>
                    <th>Mô tả</th>
                    <th style="width: 105px;" class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($ds_khoa && $ds_khoa->num_rows > 0): ?>
                    <?php $stt = 1; while ($row = $ds_khoa->fetch_assoc()): ?>
                        <tr>
                            <td class="text-muted"><?php echo $stt++; ?></td>
                            <td><span class="ma-khoa-tag"><?php echo htmlspecialchars($row['ma_khoa']); ?></span></td>
                            <td class="fw-medium"><?php echo htmlspecialchars($row['ten_khoa']); ?></td>
                            <td class="text-secondary"><?php echo htmlspecialchars($row['mo_ta'] ?? ''); ?></td>
                            <td class="text-center">
                                <a href="dashboard_admin.php?act=khoa&sua_khoa=<?php echo (int)$row['khoa_id']; ?>"
                                   class="btn btn-icon-soft btn-edit-soft me-1" title="Sửa">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <a href="dashboard_admin.php?act=khoa&xoa_khoa=<?php echo (int)$row['khoa_id']; ?>"
                                   class="btn btn-icon-soft btn-del-soft" title="Xóa"
                                   onclick="return confirm('Bạn có chắc muốn xóa chuyên khoa này?');">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Chưa có dữ liệu chuyên khoa.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>