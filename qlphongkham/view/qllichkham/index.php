<?php
include_once("control/c_qlphkh.php");

date_default_timezone_set('Asia/Ho_Chi_Minh');

$p = new C_qlphkh();

// Tạo token bảo vệ thao tác
if (empty($_SESSION["csrf_lichkham"])) {
    $_SESSION["csrf_lichkham"] = bin2hex(random_bytes(32));
}

$thong_bao = "";
$loai_tb = "danger";

// Xử lý xác nhận / hủy lịch
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    isset($_POST["btn_xulylich"])
) {
    $token = $_POST["csrf_token"] ?? "";

    if (
        !is_string($token) ||
        !hash_equals($_SESSION["csrf_lichkham"], $token)
    ) {
        $thong_bao = "Phiên thao tác không hợp lệ.";
    } else {
        $lich_kham_id = (int)($_POST["lich_kham_id"] ?? 0);
        $hanh_dong = $_POST["hanh_dong"] ?? "";

        $trang_thai_moi = "";

        if ($hanh_dong === "xac_nhan") {
            $trang_thai_moi = "da_xac_nhan";
        } elseif ($hanh_dong === "huy") {
            $trang_thai_moi = "da_huy";
        }

        if ($trang_thai_moi === "" || $lich_kham_id <= 0) {
            $thong_bao = "Thao tác không hợp lệ.";
        } else {
            $kq = $p->capnhat_trangthailichkham(
                $lich_kham_id,
                $trang_thai_moi
            );

            if ($kq === true) {
                $loai_tb = "success";

                if ($hanh_dong === "xac_nhan") {
                    $thong_bao = "Xác nhận lịch khám thành công!";
                } else {
                    $thong_bao = "Hủy lịch khám thành công!";
                }

                $_SESSION["csrf_lichkham"] =
                    bin2hex(random_bytes(32));

            } else {
                switch ($kq) {
                    case "KHONG_TIM_THAY":
                        $thong_bao = "Không tìm thấy lịch khám.";
                        break;

                    case "TRANG_THAI_KHONG_HOP_LE":
                        $thong_bao = "Trạng thái lịch khám không cho phép thực hiện thao tác này.";
                        break;

                    case "LICH_DA_QUA":
                        $thong_bao = "Không thể xác nhận lịch đã quá thời gian khám.";
                        break;

                    case "KHUNG_GIO_KHONG_HOP_LE":
                        $thong_bao = "Khung giờ không hợp lệ. Vui lòng kiểm tra dữ liệu lịch khám.";
                        break;

                    default:
                        $thong_bao = "Xử lý không thành công. Vui lòng thử lại.";
                        break;
                }
            }
        }
    }
}

// Bộ lọc danh sách
$tu_khoa = trim($_GET["tu_khoa"] ?? "");
$loc_trang_thai = $_GET["trang_thai"] ?? "";
$loc_ngay = $_GET["ngay_kham"] ?? "";

$trang_thai_hop_le = [
    "",
    "cho_xac_nhan",
    "da_xac_nhan",
    "dang_kham",
    "hoan_thanh",
    "da_huy",
    "vang_mat"
];

if (!in_array($loc_trang_thai, $trang_thai_hop_le, true)) {
    $loc_trang_thai = "";
}

$ds_lk = $p->get_ds_lichkham();

$danh_sach = [];
$tong_lich = 0;
$cho_xac_nhan = 0;
$da_xac_nhan = 0;
$da_huy = 0;

if ($ds_lk && $ds_lk !== 0) {
    while ($row = $ds_lk->fetch_assoc()) {
        $tong_lich++;

        switch ($row["trang_thai_lich_kham"]) {
            case "cho_xac_nhan":
                $cho_xac_nhan++;
                break;
            case "da_xac_nhan":
                $da_xac_nhan++;
                break;
            case "da_huy":
                $da_huy++;
                break;
        }

        // Tìm theo mã lịch, tên, SĐT và mã bệnh nhân
        $noi_dung_tim =
            $row["lich_kham_id"] . " " .
            "LK" . str_pad(
                $row["lich_kham_id"],
                4,
                "0",
                STR_PAD_LEFT
            ) . " " .
            $row["ten_benh_nhan"] . " " .
            $row["sdt_benh_nhan"] . " " .
            $row["ma_benh_nhan"] . " " .
            $row["ten_bac_si"];

        if (
            $tu_khoa !== "" &&
            mb_stripos($noi_dung_tim, $tu_khoa) === false
        ) {
            continue;
        }

        if (
            $loc_trang_thai !== "" &&
            $row["trang_thai_lich_kham"] !== $loc_trang_thai
        ) {
            continue;
        }

        if (
            $loc_ngay !== "" &&
            substr($row["ngay_gio_kham"], 0, 10) !== $loc_ngay
        ) {
            continue;
        }

        $danh_sach[] = $row;
    }
}

function e_lich($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}

function hien_thi_trang_thai($trang_thai) {
    $ds = [
        "cho_xac_nhan" => ["Chờ xác nhận", "warning"],
        "da_xac_nhan" => ["Đã xác nhận", "primary"],
        "dang_kham" => ["Đang khám", "info"],
        "hoan_thanh" => ["Hoàn thành", "success"],
        "da_huy" => ["Đã hủy", "danger"],
        "vang_mat" => ["Vắng mặt", "secondary"]
    ];

    return $ds[$trang_thai] ?? ["Không xác định", "secondary"];
}
?>

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">
            <i class="fas fa-calendar-alt text-primary me-2"></i>
            Quản Lý Lịch Khám
        </h3>

        <p class="text-muted">
            Theo dõi, xác nhận và quản lý lịch hẹn khám bệnh.
        </p>
    </div>

    <?php if ($thong_bao !== ""): ?>
        <div class="alert alert-<?php echo $loai_tb; ?> alert-dismissible fade show">
            <?php echo e_lich($thong_bao); ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>
        </div>
    <?php endif; ?>

    <!-- THỐNG KÊ NHANH -->
    <div class="row g-3 mb-4">

        <?php
        $thong_ke = [
            ["Tổng lịch khám", $tong_lich, "primary", "calendar-alt"],
            ["Chờ xác nhận", $cho_xac_nhan, "warning", "clock"],
            ["Đã xác nhận", $da_xac_nhan, "success", "check-circle"],
            ["Đã hủy", $da_huy, "danger", "times-circle"]
        ];
        ?>

        <?php foreach ($thong_ke as $item): ?>
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small text-muted">
                                    <?php echo e_lich($item[0]); ?>
                                </div>
                                <h3 class="fw-bold mb-0">
                                    <?php echo (int)$item[1]; ?>
                                </h3>
                            </div>
                            <i class="fas fa-<?php echo $item[3]; ?> fa-2x text-<?php echo $item[2]; ?>"></i>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    </div>

    <!-- TÌM KIẾM VÀ BỘ LỌC -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form method="GET" action="dashboard_admin.php">
                <input type="hidden" name="act" value="lichkham">

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">
                            Tìm kiếm
                        </label>
                        <input
                            type="text"
                            class="form-control"
                            name="tu_khoa"
                            placeholder="Mã lịch, bệnh nhân, bác sĩ, SĐT..."
                            value="<?php echo e_lich($tu_khoa); ?>"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Ngày khám
                        </label>
                        <input
                            type="date"
                            class="form-control"
                            name="ngay_kham"
                            value="<?php echo e_lich($loc_ngay); ?>"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Trạng thái
                        </label>

                        <select name="trang_thai" class="form-select">
                            <option value="">Tất cả trạng thái</option>

                            <?php
                            $ds_tt = [
                                "cho_xac_nhan" => "Chờ xác nhận",
                                "da_xac_nhan" => "Đã xác nhận",
                                "dang_kham" => "Đang khám",
                                "hoan_thanh" => "Hoàn thành",
                                "da_huy" => "Đã hủy",
                                "vang_mat" => "Vắng mặt"
                            ];

                            foreach ($ds_tt as $value => $label):
                            ?>
                                <option
                                    value="<?php echo $value; ?>"
                                    <?php echo $loc_trang_thai === $value ? "selected" : ""; ?>
                                >
                                    <?php echo $label; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary w-100 mb-2" type="submit">
                            <i class="fas fa-search me-1"></i>
                            Lọc
                        </button>

                        <a
                            href="dashboard_admin.php?act=lichkham"
                            class="btn btn-outline-secondary w-100"
                        >
                            Làm mới
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <!-- BẢNG LỊCH KHÁM -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-bold mb-0">
                    Danh sách lịch khám
                </h5>

                <span class="text-muted small">
                    Hiển thị <?php echo count($danh_sach); ?> lịch
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark text-center">
                        <tr>
                            <th>Mã lịch</th>
                            <th>Bệnh nhân</th>
                            <th>Bác sĩ / Khoa</th>
                            <th>Ngày giờ khám</th>
                            <th>Lý do khám</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($danh_sach) > 0): ?>

                        <?php foreach ($danh_sach as $row): ?>

                            <?php
                            $id = (int)$row["lich_kham_id"];
                            $trang_thai = $row["trang_thai_lich_kham"];
                            $tt = hien_thi_trang_thai($trang_thai);
                            ?>

                            <tr>
                                <td class="text-center fw-bold">
                                    LK<?php echo str_pad($id, 4, "0", STR_PAD_LEFT); ?>
                                </td>

                                <td>
                                    <strong>
                                        <?php echo e_lich($row["ten_benh_nhan"]); ?>
                                    </strong>

                                    <div class="small text-muted">
                                        <?php echo e_lich($row["ma_benh_nhan"]); ?>
                                    </div>

                                    <div class="small text-muted">
                                        <?php echo e_lich($row["sdt_benh_nhan"]); ?>
                                    </div>
                                </td>

                                <td>
                                    <strong>
                                        <?php echo e_lich($row["ten_bac_si"]); ?>
                                    </strong>

                                    <div class="small text-muted">
                                        <?php echo e_lich($row["ten_khoa"]); ?>
                                    </div>
                                </td>

                                <td class="text-center">
                                    <strong>
                                        <?php echo date("d/m/Y", strtotime($row["ngay_gio_kham"])); ?>
                                    </strong>

                                    <div>
                                        <?php echo date("H:i", strtotime($row["ngay_gio_kham"])); ?>
                                    </div>

                                    <?php if (isset($row["ca_lam_viec"]) && $row["ca_lam_viec"]): ?>
                                        <small class="text-muted">
                                            Ca <?php echo e_lich($row["ca_lam_viec"]); ?>
                                        </small>
                                    <?php endif; ?>
                                </td>

                                <td style="min-width:180px; max-width:260px; overflow-wrap:anywhere;">
                                    <?php echo nl2br(e_lich($row["ly_do_kham"])); ?>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-<?php echo $tt[1]; ?>">
                                        <?php echo $tt[0]; ?>
                                    </span>
                                </td>

                                <td class="text-center" style="min-width:150px;">

                                    <?php if ($trang_thai === "cho_xac_nhan"): ?>
                                        <form method="POST" class="mb-2">
                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?php echo e_lich($_SESSION["csrf_lichkham"]); ?>"
                                            >
                                            <input type="hidden" name="lich_kham_id" value="<?php echo $id; ?>">
                                            <input type="hidden" name="hanh_dong" value="xac_nhan">

                                            <button
                                                type="submit"
                                                name="btn_xulylich"
                                                value="1"
                                                class="btn btn-success btn-sm w-100"
                                                onclick="return confirm('Xác nhận lịch khám này?');"
                                            >
                                                <i class="fas fa-check me-1"></i>
                                                Xác nhận
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if (
                                        in_array(
                                            $trang_thai,
                                            ["cho_xac_nhan", "da_xac_nhan"],
                                            true
                                        )
                                    ): ?>

                                        <form method="POST">
                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?php echo e_lich($_SESSION["csrf_lichkham"]); ?>"
                                            >
                                            <input type="hidden" name="lich_kham_id" value="<?php echo $id; ?>">
                                            <input type="hidden" name="hanh_dong" value="huy">

                                            <button
                                                type="submit"
                                                name="btn_xulylich"
                                                value="1"
                                                class="btn btn-outline-danger btn-sm w-100"
                                                onclick="return confirm('Bạn chắc chắn muốn hủy lịch khám?');"
                                            >
                                                <i class="fas fa-times me-1"></i>
                                                Hủy lịch
                                            </button>
                                        </form>

                                    <?php else: ?>

                                        <span class="small text-muted">
                                            Đã xử lý
                                        </span>

                                    <?php endif; ?>

                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Không tìm thấy lịch khám phù hợp.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>