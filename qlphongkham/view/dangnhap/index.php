<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("control/c_qlphkh.php");
$p = new C_qlphkh();

$thong_bao_loi = "";
$tendn = "";

if (isset($_REQUEST["btndn"])) {
    $tendn = trim($_REQUEST["tendn"] ?? "");
    $mk = trim($_REQUEST["password"] ?? "");

    // Kiểm tra nhập đủ thông tin phía server
    if ($tendn === "" && $mk === "") {
        $thong_bao_loi = "Vui lòng nhập đầy đủ email và mật khẩu.";
    } elseif ($tendn === "") {
        $thong_bao_loi = "Vui lòng nhập email tài khoản.";
    } elseif (!filter_var($tendn, FILTER_VALIDATE_EMAIL)) {
        $thong_bao_loi = "Định dạng email không hợp lệ. Vui lòng kiểm tra lại.";
    } elseif ($mk === "") {
        $thong_bao_loi = "Vui lòng nhập mật khẩu.";
    } else {
        $con = $p->get_dangnhap($tendn, $mk);

        // Kiểm tra kết quả trả về có tồn tại hàng dữ liệu hay không trước khi fetch
        if ($con && $con !== 0 && $con->num_rows > 0) {
            $r = $con->fetch_assoc();
            if ($r) {
                $_SESSION["dn"] = 1;
                $_SESSION["nguoi_dung_id"] = $r["nguoi_dung_id"] ?? null;
                $_SESSION["ho_ten"] = $r["ho_ten"] ?? '';
                $_SESSION["vaitro"] = $r["vai_tro"] ?? '';

                $vai_tro = $r["vai_tro"] ?? '';
                $nguoi_dung_id = $r["nguoi_dung_id"] ?? 0;

                if ($vai_tro == 'admin') {
                    echo "<script>window.location.href='dashboard_admin.php';</script>";
                    exit();
                } elseif ($vai_tro == 'bệnh nhân') {
                    $bn_rs = $p->get_benhnhan($nguoi_dung_id);
                    if ($bn_rs && $bn_rs->num_rows > 0) {
                        $bn = $bn_rs->fetch_assoc();
                        $_SESSION["benh_nhan_id"] = $bn["benh_nhan_id"] ?? null;
                    }
                    echo "<script>window.location.href='dashboard_benhnhan.php';</script>";
                    exit();
                } elseif ($vai_tro == 'bác sĩ') {
                    $bs_rs = $p->get_bacsi($nguoi_dung_id);
                    $khoa_id = 1; // Mặc định
                    if ($bs_rs && $bs_rs->num_rows > 0) {
                        $bs = $bs_rs->fetch_assoc();
                        $_SESSION["bac_si_id"] = $bs["bac_si_id"] ?? null;
                        $khoa_id = $bs["khoa_id"] ?? 1;
                    }

                    // GỘP CHUNG HOẶC ĐIỀU HƯỚNG LINH HOẠT CHO BÁC SĨ XÉT NGHIỆM (KHOA 4)
                    if ($khoa_id == 4) {
                        if (file_exists('dashboard_bacsi_cls.php')) {
                            echo "<script>window.location.href='dashboard_bacsi_cls.php';</script>";
                        } else {
                            echo "<script>window.location.href='dashboard_bacsi.php?act=ketqua_dichvu';</script>";
                        }
                    } else {
                        echo "<script>window.location.href='dashboard_bacsi.php';</script>";
                    }
                    exit();
                } elseif ($vai_tro == 'thu ngân') {
                    $nv_rs = $p->get_nhanvien($nguoi_dung_id);
                    if ($nv_rs && $nv_rs->num_rows > 0) {
                        $nv = $nv_rs->fetch_assoc();
                        $_SESSION["nhan_vien_id"] = $nv["nhan_vien_id"] ?? null;
                    }
                    echo "<script>window.location.href='dashboard_thungan.php';</script>";
                    exit();
                }
            }
        } else {
            $thong_bao_loi = "Email hoặc mật khẩu không chính xác. Vui lòng kiểm tra lại!";
        }
    }
}
?>

<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-lg p-4 border-0 rounded-4 bg-white">
            <!-- Header Logo / Icon y tế -->
            <div class="text-center mb-4">
                <div class="rounded-circle text-white d-inline-flex align-items-center justify-content-center shadow-sm mb-3" style="width: 65px; height: 65px; background: linear-gradient(135deg, #005f6b 0%, #007687 100%);">
                    <i class="fas fa-clinic-medical fa-2x"></i>
                </div>
                <h3 class="fw-bold text-uppercase" style="color: #007687; letter-spacing: 0.5px;">Đăng Nhập Hệ Thống</h3>
                <p class="text-muted small">Cổng thông tin y khoa Đa khoa Diamond</p>
            </div>

            <?php if (!empty($thong_bao_loi)): ?>
                <div class="alert alert-danger alert-dismissible fade show py-2 small" role="alert" id="loginAlert">
                    <i class="fas fa-exclamation-circle me-1"></i> <?php echo htmlspecialchars($thong_bao_loi, ENT_QUOTES, 'UTF-8'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="post" id="loginForm" novalidate>
                <div class="mb-3">
                    <label for="tendn" class="form-label fw-semibold text-secondary small text-uppercase">
                        Email tài khoản <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-envelope"></i></span>
                        <input type="email" id="tendn" name="tendn"
                               value="<?php echo htmlspecialchars($tendn, ENT_QUOTES, 'UTF-8'); ?>"
                               class="form-control border-start-0 bg-light py-2"
                               placeholder="name@phongkham.com" required>
                    </div>
                    <div class="invalid-feedback d-block small text-danger mt-1" id="errTendn"></div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold text-secondary small text-uppercase">
                        Mật khẩu <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-lock"></i></span>
                        <input type="password" id="password" name="password"
                               class="form-control border-start-0 border-end-0 bg-light py-2"
                               placeholder="Mật khẩu của bạn..." required>
                        <button type="button" class="input-group-text bg-light border-start-0 text-muted"
                                onclick="togglePassword()" title="Hiện/ẩn mật khẩu">
                            <i class="fas fa-eye" id="toggleEyeIcon"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback d-block small text-danger mt-1" id="errPassword"></div>
                </div>

                <button type="submit" name="btndn" class="btn w-100 py-2.5 fw-bold text-white shadow-sm rounded-pill" style="background: linear-gradient(135deg, #005f6b 0%, #007687 100%); border: none; transition: opacity 0.2s;">
                    <i class="fas fa-sign-in-alt me-2"></i> Đăng Nhập
                </button>
            </form>

            <hr class="my-4 text-muted opacity-25">

            <div class="text-center">
                <p class="text-muted small mb-0">Bạn chưa có tài khoản bệnh nhân?</p>
                <a href="index.php?dangky" class="fw-semibold text-decoration-none" style="color: #007687;">
                    <i class="fas fa-user-plus me-1"></i> Đăng ký tài khoản mới ngay
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const pwdInput = document.getElementById('password');
        const eyeIcon = document.getElementById('toggleEyeIcon');
        if (pwdInput.type === 'password') {
            pwdInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            pwdInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }

    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const tendnInput = document.getElementById('tendn');
        const pwdInput = document.getElementById('password');
        const errTendn = document.getElementById('errTendn');
        const errPassword = document.getElementById('errPassword');

        const tendnVal = tendnInput.value.trim();
        const pwdVal = pwdInput.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        let valid = true;
        errTendn.textContent = '';
        errPassword.textContent = '';
        tendnInput.classList.remove('is-invalid');
        pwdInput.classList.remove('is-invalid');

        if (!tendnVal) {
            errTendn.textContent = 'Vui lòng nhập email tài khoản.';
            tendnInput.classList.add('is-invalid');
            valid = false;
        } else if (!emailRegex.test(tendnVal)) {
            errTendn.textContent = 'Email không đúng định dạng.';
            tendnInput.classList.add('is-invalid');
            valid = false;
        }

        if (!pwdVal) {
            errPassword.textContent = 'Vui lòng nhập mật khẩu.';
            pwdInput.classList.add('is-invalid');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
        }
    });
</script>