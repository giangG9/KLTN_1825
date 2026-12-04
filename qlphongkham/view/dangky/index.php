<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("control/c_qlphkh.php");
$p = new C_qlphkh();

$thong_bao_loi = "";
$thong_bao_thanh_cong = "";

// Lưu lại dữ liệu đã nhập để giữ lại khi có lỗi
$form_data = [
    "ho_ten"         => "",
    "email"          => "",
    "so_dien_thoai"  => "",
    "gioi_tinh"      => "nam",
    "cccd"           => "",
    "ngay_sinh"      => "",
    "dia_chi"        => "",
    "ma_bhyt"        => ""
];

// Danh sách các trường bắt buộc và nhãn tiếng Việt tương ứng
$cac_o_bat_buoc = [
    "ho_ten"          => "Họ và tên",
    "email"           => "Email đăng nhập",
    "mat_khau"        => "Mật khẩu bảo mật",
    "nhap_lai_mat_khau"=> "Nhập lại mật khẩu",
    "ngay_sinh"       => "Ngày sinh",
    "dia_chi"         => "Địa chỉ liên hệ"
];

if (isset($_POST["btn_dangky"])) {
    foreach ($form_data as $key => $val) {
        if (isset($_POST[$key])) {
            $form_data[$key] = is_string($_POST[$key]) ? trim($_POST[$key]) : $_POST[$key];
        }
    }

    $ho_ten            = $form_data["ho_ten"];
    $email             = $form_data["email"];
    $mat_khau          = isset($_POST["mat_khau"]) ? trim($_POST["mat_khau"]) : "";
    $nhap_lai_mat_khau = isset($_POST["nhap_lai_mat_khau"]) ? trim($_POST["nhap_lai_mat_khau"]) : "";
    $sdt               = $form_data["so_dien_thoai"];
    $gioi_tinh         = $form_data["gioi_tinh"];
    $cccd              = $form_data["cccd"];
    $ngay_sinh         = $form_data["ngay_sinh"];
    $dia_chi           = $form_data["dia_chi"];
    $ma_bhyt           = $form_data["ma_bhyt"];

    // 1. Kiểm tra các ô bắt buộc bị trống
    $cac_o_trong = [];
    foreach ($cac_o_bat_buoc as $field_name => $label) {
        $gia_tri = isset($_POST[$field_name]) ? trim($_POST[$field_name]) : "";
        if ($gia_tri === "") {
            $cac_o_trong[] = $label;
        }
    }

    if (!empty($cac_o_trong)) {
        $thong_bao_loi = "Vui lòng nhập lại các ô đang bị trống: <strong>" . implode(", ", $cac_o_trong) . "</strong>.";
    } elseif ($mat_khau !== $nhap_lai_mat_khau) {
        // 2. Kiểm tra 2 mật khẩu có khớp nhau không
        $thong_bao_loi = "Hai mật khẩu không khớp nhau! Vui lòng nhập lại cả hai ô mật khẩu.";
    } else {
        // 3. Gọi hàm đăng ký ở Model
        $kq = $p->dangky_benhnhan($ho_ten, $email, $mat_khau, $sdt, $gioi_tinh, $cccd, $ngay_sinh, $dia_chi, $ma_bhyt);

        if ($kq === "MAT_KHAU_YEU") {
            $thong_bao_loi = "Mật khẩu không đạt yêu cầu: Phải có ít nhất 8 ký tự, bao gồm chữ hoa, chữ thường, số và ký tự đặc biệt! Vui lòng nhập lại mật khẩu.";
        } elseif ($kq === true) {
            echo "<script>alert('Đăng ký tài khoản bệnh nhân thành công! Bạn có thể đăng nhập ngay.'); window.location.href='index.php?dangnhap';</script>";
            exit();
        } else {
            $thong_bao_loi = "Đăng ký thất bại! Email này có thể đã được sử dụng trong hệ thống.";
        }
    }
}
?>

<div class="row justify-content-center align-items-center py-4">
    <div class="col-md-8 col-lg-7">
        <div class="card shadow-lg p-4 border-0 rounded-4 bg-white">
            <!-- Header Logo / Icon y tế -->
            <div class="text-center mb-4">
                <div class="rounded-circle text-white d-inline-flex align-items-center justify-content-center shadow-sm mb-3" style="width: 65px; height: 65px; background: linear-gradient(135deg, #005f6b 0%, #007687 100%);">
                    <i class="fas fa-user-plus fa-2x"></i>
                </div>
                <h3 class="fw-bold text-uppercase" style="color: #007687; letter-spacing: 0.5px;">Đăng Ký Tài Khoản Bệnh Nhân</h3>
                <p class="text-muted small">Tạo hồ sơ y tế trực tuyến tại Hệ thống Y khoa Đa khoa Diamond</p>
            </div>

            <!-- Vùng hiển thị thông báo lỗi tổng hợp (PHP + JS) -->
            <div id="alert_loi_tong" class="alert alert-danger alert-dismissible fade <?php echo !empty($thong_bao_loi) ? 'show' : 'd-none'; ?> py-2 small" role="alert">
                <i class="fas fa-exclamation-circle me-1"></i>
                <span id="noi_dung_loi_tong"><?php echo $thong_bao_loi; ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

            <form method="POST" id="form_dangky" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Họ và tên <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-user"></i></span>
                            <input type="text" class="form-control border-start-0 bg-light py-2" name="ho_ten" id="ho_ten" data-label="Họ và tên" value="<?php echo htmlspecialchars($form_data['ho_ten']); ?>" placeholder="Nguyễn Văn A">
                        </div>
                        <small class="text-danger d-none mt-1 field-error" id="err_ho_ten"></small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Email đăng nhập <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-envelope"></i></span>
                            <input type="email" class="form-control border-start-0 bg-light py-2" name="email" id="email" data-label="Email đăng nhập" value="<?php echo htmlspecialchars($form_data['email']); ?>" placeholder="name@gmail.com">
                        </div>
                        <small class="text-danger d-none mt-1 field-error" id="err_email"></small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Mật khẩu bảo mật <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control border-start-0 bg-light py-2" name="mat_khau" id="mat_khau_input" data-label="Mật khẩu bảo mật" placeholder="Tạo mật khẩu đăng nhập..." oninput="xuLyNhapMatKhau()">
                        </div>
                        <small id="thong_bao_mk" class="text-muted d-block mt-1">Tối thiểu 8 ký tự, gồm chữ hoa, chữ thường, số và ký tự đặc biệt.</small>
                        <small class="text-danger d-none mt-1 field-error" id="err_mat_khau"></small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Nhập lại mật khẩu <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control border-start-0 bg-light py-2" name="nhap_lai_mat_khau" id="nhap_lai_mat_khau_input" data-label="Nhập lại mật khẩu" placeholder="Nhập lại mật khẩu..." oninput="xuLyNhapMatKhau()">
                        </div>
                        <small id="thong_bao_nhap_lai_mk" class="d-none mt-1"></small>
                        <small class="text-danger d-none mt-1 field-error" id="err_nhap_lai_mat_khau"></small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Số điện thoại</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-phone"></i></span>
                            <input type="text" class="form-control border-start-0 bg-light py-2" name="so_dien_thoai" id="so_dien_thoai" value="<?php echo htmlspecialchars($form_data['so_dien_thoai']); ?>" placeholder="0912345678">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Giới tính</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-venus-mars"></i></span>
                            <select class="form-select border-start-0 bg-light py-2" name="gioi_tinh" id="gioi_tinh">
                                <option value="nam" <?php echo ($form_data['gioi_tinh'] === 'nam') ? 'selected' : ''; ?>>Nam</option>
                                <option value="nữ" <?php echo ($form_data['gioi_tinh'] === 'nữ') ? 'selected' : ''; ?>>Nữ</option>
                                <option value="khác" <?php echo ($form_data['gioi_tinh'] === 'khác') ? 'selected' : ''; ?>>Khác</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Số CCCD / CMND</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-id-card"></i></span>
                            <input type="text" class="form-control border-start-0 bg-light py-2" name="cccd" id="cccd" value="<?php echo htmlspecialchars($form_data['cccd']); ?>" placeholder="001099xxxxxx">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Ngày sinh <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-calendar-alt"></i></span>
                            <input type="date" class="form-control border-start-0 bg-light py-2" name="ngay_sinh" id="ngay_sinh" data-label="Ngày sinh" value="<?php echo htmlspecialchars($form_data['ngay_sinh']); ?>">
                        </div>
                        <small class="text-danger d-none mt-1 field-error" id="err_ngay_sinh"></small>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Địa chỉ liên hệ <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-map-marker-alt"></i></span>
                            <input type="text" class="form-control border-start-0 bg-light py-2" name="dia_chi" id="dia_chi" data-label="Địa chỉ liên hệ" value="<?php echo htmlspecialchars($form_data['dia_chi']); ?>" placeholder="Số nhà, tên đường, Phường/Xã, Quận/Huyện...">
                        </div>
                        <small class="text-danger d-none mt-1 field-error" id="err_dia_chi"></small>
                    </div>

                    <!-- Ô nhập mã BHYT -->
                    <div class="col-md-12">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Mã số Bảo hiểm Y tế (BHYT) <span class="text-muted fw-normal">(Không bắt buộc)</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-shield-alt"></i></span>
                            <input type="text" class="form-control border-start-0 bg-light py-2 text-uppercase" name="ma_bhyt" id="ma_bhyt" value="<?php echo htmlspecialchars($form_data['ma_bhyt']); ?>" placeholder="Ví dụ: DN4 79 1234567890">
                        </div>
                    </div>

                    <div class="col-md-12 mt-4">
                        <button type="submit" name="btn_dangky" class="btn w-100 py-3 fw-bold text-white shadow-sm rounded-pill" style="background: linear-gradient(135deg, #005f6b 0%, #007687 100%); border: none;">
                            <i class="fas fa-user-check me-2"></i>  Đăng Ký 
                        </button>
                    </div>
                </div>
            </form>

            <hr class="my-4 text-muted opacity-25">

            <div class="text-center">
                <p class="text-muted small mb-0">Bạn đã có sẵn tài khoản hệ thống?</p>
                <a href="index.php?dangnhap" class="fw-semibold text-decoration-none" style="color: #007687;">
                    <i class="fas fa-sign-in-alt me-1"></i> Đăng nhập ngay tại đây
                </a>
            </div>
        </div>
    </div>
</div>

<script>
const requiredFields = [
    { id: "ho_ten", errId: "err_ho_ten", label: "Họ và tên" },
    { id: "email", errId: "err_email", label: "Email đăng nhập" },
    { id: "mat_khau_input", errId: "err_mat_khau", label: "Mật khẩu bảo mật" },
    { id: "nhap_lai_mat_khau_input", errId: "err_nhap_lai_mat_khau", label: "Nhập lại mật khẩu" },
    { id: "ngay_sinh", errId: "err_ngay_sinh", label: "Ngày sinh" },
    { id: "dia_chi", errId: "err_dia_chi", label: "Địa chỉ liên hệ" }
];

function kiemTraDoManhMatKhau(val) {
    const du8KyTu = val.length >= 8;
    const coChuHoa = /[A-Z]/.test(val);
    const coChuThuong = /[a-z]/.test(val);
    const coSo = /\d/.test(val);
    const coKyTuDacBiet = /[\W_]/.test(val);
    return du8KyTu && coChuHoa && coChuThuong && coSo && coKyTuDacBiet;
}

function xuLyNhapMatKhau() {
    const mkInput = document.getElementById("mat_khau_input");
    const nlMkInput = document.getElementById("nhap_lai_mat_khau_input");
    const thongBaoMk = document.getElementById("thong_bao_mk");
    const thongBaoNlMk = document.getElementById("thong_bao_nhap_lai_mk");

    const mkVal = mkInput.value.trim();
    const nlMkVal = nlMkInput.value.trim();

    // Kiểm tra độ mạnh mật khẩu
    if (mkVal === "") {
        thongBaoMk.style.color = "#6c757d";
        thongBaoMk.innerText = "Tối thiểu 8 ký tự, gồm chữ hoa, chữ thường, số và ký tự đặc biệt.";
        mkInput.classList.remove("is-valid", "is-invalid");
    } else if (!kiemTraDoManhMatKhau(mkVal)) {
        thongBaoMk.style.color = "#dc3545";
        thongBaoMk.innerText = "Cần tối thiểu 8 ký tự, có chữ hoa, chữ thường, số và ký tự đặc biệt.";
        mkInput.classList.remove("is-valid");
        mkInput.classList.add("is-invalid");
    } else {
        thongBaoMk.style.color = "#198754";
        thongBaoMk.innerText = "Mật khẩu hợp lệ!";
        mkInput.classList.remove("is-invalid");
        mkInput.classList.add("is-valid");
    }

    // Kiểm tra khớp mật khẩu nhập lại
    if (nlMkVal === "") {
        thongBaoNlMk.classList.add("d-none");
        thongBaoNlMk.innerText = "";
        nlMkInput.classList.remove("is-valid", "is-invalid");
    } else if (mkVal !== nlMkVal) {
        thongBaoNlMk.classList.remove("d-none");
        thongBaoNlMk.style.color = "#dc3545";
        thongBaoNlMk.innerText = "Mật khẩu nhập lại không khớp! Vui lòng nhập lại.";
        nlMkInput.classList.remove("is-valid");
        nlMkInput.classList.add("is-invalid");
    } else {
        thongBaoNlMk.classList.remove("d-none");
        thongBaoNlMk.style.color = "#198754";
        thongBaoNlMk.innerText = "Mật khẩu nhập lại khớp!";
        nlMkInput.classList.remove("is-invalid");
        nlMkInput.classList.add("is-valid");
    }
}

document.getElementById("form_dangky").addEventListener("submit", function (e) {
    let emptyLabels = [];
    let firstInvalidInput = null;

    // Reset lỗi từng ô trước khi kiểm tra lại
    requiredFields.forEach(item => {
        const inputEl = document.getElementById(item.id);
        const errEl = document.getElementById(item.errId);
        inputEl.classList.remove("is-invalid");
        if (errEl) {
            errEl.classList.add("d-none");
            errEl.innerText = "";
        }
    });

    // Kiểm tra ô nào đang trống
    requiredFields.forEach(item => {
        const inputEl = document.getElementById(item.id);
        const errEl = document.getElementById(item.errId);
        const val = inputEl.value.trim();

        if (val === "") {
            emptyLabels.push(item.label);
            inputEl.classList.add("is-invalid");
            if (errEl) {
                errEl.classList.remove("d-none");
                errEl.innerText = `Ô "${item.label}" đang trống, vui lòng nhập lại.`;
            }
            if (!firstInvalidInput) {
                firstInvalidInput = inputEl;
            }
        }
    });

    const alertBox = document.getElementById("alert_loi_tong");
    const alertText = document.getElementById("noi_dung_loi_tong");

    if (emptyLabels.length > 0) {
        e.preventDefault();
        alertBox.classList.remove("d-none");
        alertBox.classList.add("show");
        alertText.innerHTML = `Vui lòng nhập lại các ô đang bị trống: <strong>${emptyLabels.join(", ")}</strong>.`;
        if (firstInvalidInput) firstInvalidInput.focus();
        return;
    }

    const mkInput = document.getElementById("mat_khau_input");
    const nlMkInput = document.getElementById("nhap_lai_mat_khau_input");
    const mkVal = mkInput.value.trim();
    const nlMkVal = nlMkInput.value.trim();

    if (mkVal !== nlMkVal) {
        e.preventDefault();
        mkInput.classList.add("is-invalid");
        nlMkInput.classList.add("is-invalid");
        document.getElementById("err_nhap_lai_mat_khau").classList.remove("d-none");
        document.getElementById("err_nhap_lai_mat_khau").innerText = "2 mật khẩu khác nhau, vui lòng nhập lại.";

        alertBox.classList.remove("d-none");
        alertBox.classList.add("show");
        alertText.innerHTML = "Hai mật khẩu không giống nhau! Vui lòng nhập lại ô <strong>Mật khẩu bảo mật</strong> và <strong>Nhập lại mật khẩu</strong>.";
        nlMkInput.focus();
        return;
    }
});
</script>