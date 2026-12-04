<?php
include_once("ketnoi.php");

class M_qlphkh {
    public function dangnhap($tendn = null, $mk = null){
    $p = new Ketnoi();
    $con = $p->ketnoi();
    if ($con) {
        $con->set_charset("utf8mb4");
        if ($tendn !== null && $mk !== null) {
            // Mã hóa mật khẩu người dùng nhập để so sánh với database đã băm MD5
            $mk_md5 = md5($mk);
            $sql = "SELECT * FROM nguoidung WHERE email = ? AND mat_khau = ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("ss", $tendn, $mk_md5);
            $stmt->execute();
            $rs = $stmt->get_result();
            $stmt->close();
            $p->dongketnoi($con);
            return $rs;
        } else {
            $sql = "SELECT * FROM nguoidung";
            $rs = $con->query($sql);
            $p->dongketnoi($con);
            return $rs;
        }
    }
    return false;
    }

    public function get_bacsi_by_user($nguoi_dung_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        $con->set_charset("utf8mb4");
        $sql = "SELECT * FROM bacsi WHERE nguoi_dung_id = $nguoi_dung_id";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function get_nhanvien_by_user($nguoi_dung_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        $con->set_charset("utf8mb4");
        $sql = "SELECT * FROM nhanvien WHERE nguoi_dung_id = $nguoi_dung_id";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function get_benhnhan_by_user($nguoi_dung_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        $con->set_charset("utf8mb4");
        $sql = "SELECT * FROM benhnhan WHERE nguoi_dung_id = $nguoi_dung_id";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function get_danhsachtaikhoan() {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        $con->set_charset("utf8mb4");
        $sql = "SELECT * FROM nguoidung ORDER BY nguoi_dung_id DESC";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

   public function kiem_tra_do_manh_mat_khau($mat_khau) {
        $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
        return preg_match($pattern, $mat_khau);
    }

    public function insert_taikhoan($ho_ten, $email, $mat_khau, $vai_tro, $so_dien_thoai, $gioi_tinh, $cccd, $khoa_id = 1) {
        // 1. Kiểm tra quy định mật khẩu trước khi xử lý
        if (!$this->kiem_tra_do_manh_mat_khau($mat_khau)) {
            return "MAT_KHAU_YEU";
        }

        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");

        $con->begin_transaction();
        try {
            // 2. Mã hóa MD5 mật khẩu trước khi lưu vào database
            $mat_khau_md5 = md5($mat_khau);

            $sql = "INSERT INTO nguoidung (ho_ten, email, mat_khau, vai_tro, so_dien_thoai, gioi_tinh, cccd, trang_thai) VALUES (?, ?, ?, ?, ?, ?, ?, 'hoat_dong')";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("sssssss", $ho_ten, $email, $mat_khau_md5, $vai_tro, $so_dien_thoai, $gioi_tinh, $cccd);
            $stmt->execute();
            $nguoi_dung_id = $con->insert_id;
            $stmt->close();

            // 1. NẾU LÀ BÁC SĨ -> THÊM VÀO BẢNG BACSI VÀ ĐỒNG THỜI VÀO BẢNG NHANVIEN
            if ($vai_tro == 'bác sĩ') {
                $ma_bac_si = "BS" . str_pad($nguoi_dung_id, 4, "0", STR_PAD_LEFT);
                $trang_thai_bs = 'dang_lam';

                $sql_bs = "INSERT INTO bacsi (nguoi_dung_id, ma_bac_si, khoa_id, trang_thai_bs) VALUES (?, ?, ?, ?)";
                $stmt_bs = $con->prepare($sql_bs);
                $stmt_bs->bind_param("isis", $nguoi_dung_id, $ma_bac_si, $khoa_id, $trang_thai_bs);
                $stmt_bs->execute();
                $stmt_bs->close();

                $ma_nv = "NV" . str_pad($nguoi_dung_id, 4, "0", STR_PAD_LEFT);
                $chuc_vu = 'Bác sĩ';
                $ngay_vao_lam = date("Y-m-d");
                $trang_thai_nv = 'dang_lam';

                $sql_nv = "INSERT INTO nhanvien (nguoi_dung_id, ma_nhan_vien, chuc_vu, ngay_vao_lam, trang_thai_nv) VALUES (?, ?, ?, ?, ?)";
                $stmt_nv = $con->prepare($sql_nv);
                $stmt_nv->bind_param("issss", $nguoi_dung_id, $ma_nv, $chuc_vu, $ngay_vao_lam, $trang_thai_nv);
                $stmt_nv->execute();
                $stmt_nv->close();
            } 
            // 2. NẾU LÀ THU NGÂN HOẶC ADMIN / NHÂN VIÊN
            else if ($vai_tro == 'thu ngân' || $vai_tro == 'admin' || $vai_tro == 'nhân viên') {
                $ma_nv = "NV" . str_pad($nguoi_dung_id, 4, "0", STR_PAD_LEFT);
                $chuc_vu = ($vai_tro == 'thu ngân') ? 'Thu ngân' : ucfirst($vai_tro);
                $ngay_vao_lam = date("Y-m-d");
                $trang_thai_nv = 'dang_lam';

                $sql_nv = "INSERT INTO nhanvien (nguoi_dung_id, ma_nhan_vien, chuc_vu, ngay_vao_lam, trang_thai_nv) VALUES (?, ?, ?, ?, ?)";
                $stmt_nv = $con->prepare($sql_nv);
                $stmt_nv->bind_param("issss", $nguoi_dung_id, $ma_nv, $chuc_vu, $ngay_vao_lam, $trang_thai_nv);
                $stmt_nv->execute();
                $stmt_nv->close();
            }
            // 3. NẾU LÀ BỆNH NHÂN
            else if ($vai_tro == 'bệnh nhân') {
                $ma_bn = "BN" . str_pad($nguoi_dung_id, 4, "0", STR_PAD_LEFT);
                $ngay_sinh = date("Y-m-d");
                $dia_chi = "Chưa cập nhật";
                $trang_thai_bn = 'hoat_dong';

                $sql_bn = "INSERT INTO benhnhan (nguoi_dung_id, ma_benh_nhan, ngay_sinh, dia_chi, trang_thai_bn) VALUES (?, ?, ?, ?, ?)";
                $stmt_bn = $con->prepare($sql_bn);
                $stmt_bn->bind_param("issss", $nguoi_dung_id, $ma_bn, $ngay_sinh, $dia_chi, $trang_thai_bn);
                $stmt_bn->execute();
                $stmt_bn->close();
            }

            $con->commit();
            $p->dongketnoi($con);
            return true;
        } catch (Throwable $e) {
            $con->rollback();
            $p->dongketnoi($con);
            return false;
        }
    }
   
    public function update_taikhoan($nguoi_dung_id, $ho_ten, $email, $vai_tro, $so_dien_thoai, $gioi_tinh, $cccd, $trang_thai, $khoa_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");

        $con->begin_transaction();
        try {
            // 1. Cập nhật bảng nguoidung
            $sql = "UPDATE nguoidung SET ho_ten = ?, email = ?, vai_tro = ?, so_dien_thoai = ?, gioi_tinh = ?, cccd = ?, trang_thai = ? WHERE nguoi_dung_id = ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("sssssssi", $ho_ten, $email, $vai_tro, $so_dien_thoai, $gioi_tinh, $cccd, $trang_thai, $nguoi_dung_id);
            $stmt->execute();
            $stmt->close();

            // 2. Nếu vai trò là bác sĩ, cập nhật khoa_id vào bảng bacsi
            if ($vai_tro == 'bác sĩ') {
                $sql_check = "SELECT * FROM bacsi WHERE nguoi_dung_id = ?";
                $stmt_chk = $con->prepare($sql_check);
                $stmt_chk->bind_param("i", $nguoi_dung_id);
                $stmt_chk->execute();
                $rs_chk = $stmt_chk->get_result();
                $stmt_chk->close();

                if ($rs_chk->num_rows > 0) {
                    // Nếu đã có trong bảng bacsi thì tiến hành UPDATE khoa_id
                    $sql_up_bs = "UPDATE bacsi SET khoa_id = ? WHERE nguoi_dung_id = ?";
                    $stmt_bs = $con->prepare($sql_up_bs);
                    $stmt_bs->bind_param("ii", $khoa_id, $nguoi_dung_id);
                    $stmt_bs->execute();
                    $stmt_bs->close();
                } else {
                    // Nếu chưa có thì INSERT mới vào bảng bacsi
                    $ma_bac_si = "BS" . str_pad($nguoi_dung_id, 4, "0", STR_PAD_LEFT);
                    $sql_ins_bs = "INSERT INTO bacsi (nguoi_dung_id, ma_bac_si, khoa_id, trang_thai_bs) VALUES (?, ?, ?, 'dang_lam')";
                    $stmt_bs = $con->prepare($sql_ins_bs);
                    $stmt_bs->bind_param("isi", $nguoi_dung_id, $ma_bac_si, $khoa_id);
                    $stmt_bs->execute();
                    $stmt_bs->close();
                }
            }

            $con->commit();
            $p->dongketnoi($con);
            return true;
        } catch (Throwable $e) {
            $con->rollback();
            $p->dongketnoi($con);
            return false;
        }
    }

    public function delete_taikhoan($nguoi_dung_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");

        $con->begin_transaction();
        try {
            // 1. Kiểm tra xem tài khoản này có phải là Bệnh nhân không để xóa các bảng phụ thuộc trước
            $sql_bn = "SELECT benh_nhan_id FROM benhnhan WHERE nguoi_dung_id = ?";
            $stmt_bn = $con->prepare($sql_bn);
            $stmt_bn->bind_param("i", $nguoi_dung_id);
            $stmt_bn->execute();
            $rs_bn = $stmt_bn->get_result();
            
            if ($rs_bn->num_rows > 0) {
                $row_bn = $rs_bn->fetch_assoc();
                $benh_nhan_id = $row_bn['benh_nhan_id'];
                
                // Xóa các dữ liệu liên quan trong hóa đơn, hồ sơ bệnh án, lịch khám của bệnh nhân này
                $con->query("DELETE FROM hoadon WHERE benh_nhan_id = $benh_nhan_id");
                $con->query("DELETE FROM hosobenhan WHERE benh_nhan_id = $benh_nhan_id");
                $con->query("DELETE FROM lichkham WHERE benh_nhan_id = $benh_nhan_id");
            }
            $stmt_bn->close();

            // 2. Thực hiện xóa tài khoản chính trong bảng nguoidung 
            // (Bảng benhnhan, bacsi, nhanvien sẽ tự động xóa theo nhờ CASCADE)
            $sql = "DELETE FROM nguoidung WHERE nguoi_dung_id = ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("i", $nguoi_dung_id);
            $stmt->execute();
            $stmt->close();

            $con->commit();
            $p->dongketnoi($con);
            return true;
        } catch (Throwable $e) {
            $con->rollback();
            $p->dongketnoi($con);
            return false;
        }
    }

  public function get_danhsachnhanvien() {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        $con->set_charset("utf8mb4");
        
        $sql = "SELECT nd.*, 
                nv.ma_nhan_vien as ma_nv_chinh, nv.chuc_vu as cv_nhanvien, nv.ngay_vao_lam as ngay_lam_nv, nv.trang_thai_nv,
                bs.ma_bac_si as ma_bs_chinh, bs.khoa_id,
                CASE 
                    WHEN nd.vai_tro = 'bác sĩ' THEN bs.ma_bac_si 
                    ELSE nv.ma_nhan_vien 
                END AS ma_nhan_vien,
                CASE 
                    WHEN nd.vai_tro = 'bác sĩ' THEN 'Bác sĩ' 
                    ELSE nv.chuc_vu 
                END AS chuc_vu,
                CASE 
                    WHEN nd.vai_tro = 'bác sĩ' THEN nd.ngay_tao 
                    ELSE nv.ngay_vao_lam 
                END AS ngay_vao_lam,
                CASE 
                    WHEN nd.vai_tro = 'bác sĩ' THEN 'dang_lam' 
                    ELSE nv.trang_thai_nv 
                END AS trang_thai_nv
                FROM nguoidung nd 
                LEFT JOIN nhanvien nv ON nd.nguoi_dung_id = nv.nguoi_dung_id AND nd.vai_tro != 'bác sĩ'
                LEFT JOIN bacsi bs ON nd.nguoi_dung_id = bs.nguoi_dung_id AND nd.vai_tro = 'bác sĩ'
                WHERE nd.vai_tro != 'bệnh nhân' 
                ORDER BY nd.nguoi_dung_id DESC";
                
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function get_danhsachtaikhoan_chuacohn() {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        $con->set_charset("utf8mb4");
        $sql = "SELECT * FROM nguoidung WHERE vai_tro IN ('bác sĩ', 'thu ngân', 'admin') AND nguoi_dung_id NOT IN (SELECT nguoi_dung_id FROM nhanvien)";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function insert_nhanvien($nguoi_dung_id, $ma_nhan_vien, $chuc_vu, $ngay_vao_lam, $trang_thai_nv) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        $con->set_charset("utf8mb4");
        $sql = "INSERT INTO nhanvien (nguoi_dung_id, ma_nhan_vien, chuc_vu, ngay_vao_lam, trang_thai_nv) VALUES (?, ?, ?, ?, ?)";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("issss", $nguoi_dung_id, $ma_nhan_vien, $chuc_vu, $ngay_vao_lam, $trang_thai_nv);
        $res = $stmt->execute();
        $p->dongketnoi($con);
        return $res;
    }

    public function get_danhsachbenhnhan() {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        $con->set_charset("utf8mb4");
        $sql = "SELECT bn.*, nd.ho_ten, nd.email, nd.so_dien_thoai, nd.gioi_tinh FROM benhnhan bn JOIN nguoidung nd ON bn.nguoi_dung_id = nd.nguoi_dung_id ORDER BY bn.benh_nhan_id DESC";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function get_danhsachtaikhoan_chuacobn() {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        $con->set_charset("utf8mb4");
        $sql = "SELECT * FROM nguoidung WHERE vai_tro = 'bệnh nhân' AND nguoi_dung_id NOT IN (SELECT nguoi_dung_id FROM benhnhan)";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function insert_benhnhan($nguoi_dung_id, $ma_benh_nhan, $ngay_sinh, $dia_chi, $trang_thai_bn) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        $con->set_charset("utf8mb4");
        $sql = "INSERT INTO benhnhan (nguoi_dung_id, ma_benh_nhan, ngay_sinh, dia_chi, trang_thai_bn) VALUES (?, ?, ?, ?, ?)";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("issss", $nguoi_dung_id, $ma_benh_nhan, $ngay_sinh, $dia_chi, $trang_thai_bn);
        $res = $stmt->execute();
        $p->dongketnoi($con);
        return $res;
    }

    public function get_danhsachlichkham() {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        $sql = "SELECT lk.*, bn.ma_benh_nhan, nd_bn.ho_ten AS ten_benh_nhan, nd_bn.so_dien_thoai AS sdt_benh_nhan, bs.ma_bac_si, nd_bs.ho_ten AS ten_bac_si, k.ten_khoa 
                FROM lichkham lk 
                JOIN benhnhan bn ON lk.benh_nhan_id = bn.benh_nhan_id 
                JOIN nguoidung nd_bn ON bn.nguoi_dung_id = nd_bn.nguoi_dung_id 
                JOIN bacsi bs ON lk.bac_si_id = bs.bac_si_id 
                JOIN nguoidung nd_bs ON bs.nguoi_dung_id = nd_bs.nguoi_dung_id 
                JOIN khoa k ON bs.khoa_id = k.khoa_id 
                ORDER BY lk.lich_kham_id DESC";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function update_trangthailichkham($lich_kham_id, $trang_thai) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return "LOI_KET_NOI";
        $con->set_charset("utf8mb4");
        $sql = "UPDATE lichkham SET trang_thai_lich_kham = ? WHERE lich_kham_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("si", $trang_thai, $lich_kham_id);
        $res = $stmt->execute();
        $p->dongketnoi($con);
        return $res ? true : "LOI_HE_THONG";
    }

    public function get_calamviec_by_bacsi($bac_si_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        $con->set_charset("utf8mb4");
        $sql = "SELECT * FROM calamviec WHERE bac_si_id = ? ORDER BY ngay_lam_viec DESC";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $bac_si_id);
        $stmt->execute();
        $rs = $stmt->get_result();
        $p->dongketnoi($con);
        return $rs;
    }

    

    public function insert_lichkham($benh_nhan_id, $bac_si_id, $ca_lam_viec_id, $khung_gio_id, $ngay_gio_kham, $ly_do_kham) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return "LOI_KET_NOI";
        $con->set_charset("utf8mb4");

        // Kiểm tra xem ca làm việc này đã đạt tối đa 20 lượt khám chưa
        $sql_check = "SELECT COUNT(*) as tong FROM lichkham WHERE ca_lam_viec_id = ? AND trang_thai_lich_kham != 'da_huy'";
        $stmt_check = $con->prepare($sql_check);
        $stmt_check->bind_param("i", $ca_lam_viec_id);
        $stmt_check->execute();
        $row_cnt = $stmt_check->get_result()->fetch_assoc();
        $stmt_check->close();

        if ($row_cnt['tong'] >= 50) {
            $p->dongketnoi($con);
            return "CA_DA_HET_CHO";
        }

        $sql = "INSERT INTO lichkham (benh_nhan_id, bac_si_id, ca_lam_viec_id, khung_gio_id, ngay_gio_kham, ly_do_kham, trang_thai_lich_kham) VALUES (?, ?, ?, ?, ?, ?, 'cho_xac_nhan')";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("iiiiss", $benh_nhan_id, $bac_si_id, $ca_lam_viec_id, $khung_gio_id, $ngay_gio_kham, $ly_do_kham);
        $res = $stmt->execute();
        $p->dongketnoi($con);
        return $res ? true : "LOI_HE_THONG";
    }
    public function get_danhsachbacsi_datlich() {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        $con->set_charset("utf8mb4");
        $sql = "SELECT bs.*, nd.ho_ten, k.ten_khoa FROM bacsi bs JOIN nguoidung nd ON bs.nguoi_dung_id = nd.nguoi_dung_id JOIN khoa k ON bs.khoa_id = k.khoa_id WHERE bs.trang_thai_bs = 'dang_lam'";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function get_khunggiotrong_by_bacsi($bac_si_id, $ngay) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        $sql = "SELECT kg.*, clv.ca_lam_viec 
                FROM khunggio kg 
                JOIN calamviec clv ON kg.ca_lam_viec_id = clv.ca_lam_viec_id 
                WHERE clv.bac_si_id = ? AND clv.ngay_lam_viec = ? AND clv.trang_thai = 'mo' AND kg.trang_thai = 'trong'";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("is", $bac_si_id, $ngay);$stmt->execute();
        $rs =$stmt->get_result();
        $p->dongketnoi($con);
        return $rs;
    }

    public function get_calamviec_choduyet() {
        $p = new Ketnoi();
        $con =$p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        $sql = "SELECT clv.*, bs.ma_bac_si, nd.ho_ten AS ten_bac_si, k.ten_khoa 
                FROM calamviec clv 
                JOIN bacsi bs ON clv.bac_si_id = bs.bac_si_id 
                JOIN nguoidung nd ON bs.nguoi_dung_id = nd.nguoi_dung_id 
                JOIN khoa k ON bs.khoa_id = k.khoa_id 
                WHERE clv.trang_thai = 'cho_duyet' 
                ORDER BY clv.ngay_lam_viec ASC";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function duyet_calamviec($ca_lam_viec_id) {$p = new Ketnoi();
        $con =$p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");

        $con->begin_transaction();
        try {
            $sql1 = "UPDATE calamviec SET trang_thai = 'mo' WHERE ca_lam_viec_id = ?";
            $stmt1 = $con->prepare($sql1);
            $stmt1->bind_param("i", $ca_lam_viec_id);
            $stmt1->execute();$stmt1->close();

            $sql2 = "UPDATE khunggio SET trang_thai = 'trong' WHERE ca_lam_viec_id = ?";
            $stmt2 = $con->prepare($sql2);
            $stmt2->bind_param("i", $ca_lam_viec_id);
            $stmt2->execute();$stmt2->close();

            $con->commit();
            $p->dongketnoi($con);
            return true;
        } catch (Throwable $e) {$con->rollback();
            $p->dongketnoi($con);
            return false;
        }
    }

    

    public function get_danhsachthuoc() {
        $p = new Ketnoi();$con = $p->ketnoi();$con->set_charset("utf8mb4");
        $sql = "SELECT * FROM thuoc ORDER BY thuoc_id DESC";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function insert_thuoc($ten_thuoc, $don_vi_tinh,$gia, $so_luong_ton,$chi_dinh) {
        $p = new Ketnoi();$con = $p->ketnoi();$con->set_charset("utf8mb4");
        $ma_thuoc = "T" . rand(100, 999);
        $sql = "INSERT INTO thuoc (ma_thuoc, ten_thuoc, don_vi_tinh, gia, so_luong_ton, chi_dinh) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt =$con->prepare($sql);$stmt->bind_param("sssdis", $ma_thuoc,$ten_thuoc, $don_vi_tinh,$gia, $so_luong_ton,$chi_dinh);
        $res =$stmt->execute();
        $p->dongketnoi($con);
        return $res;
    }

    public function update_thuoc($thuoc_id, $ten_thuoc, $don_vi_tinh, $gia, $so_luong_ton, $chi_dinh) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        $sql = "UPDATE thuoc SET ten_thuoc = ?, don_vi_tinh = ?, gia = ?, so_luong_ton = ?, chi_dinh = ? WHERE thuoc_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("ssdiss", $ten_thuoc, $don_vi_tinh, $gia, $so_luong_ton, $chi_dinh, $thuoc_id);
        $res = $stmt->execute();
        $p->dongketnoi($con);
        return $res;
    }

    public function delete_thuoc($thuoc_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        $sql = "DELETE FROM thuoc WHERE thuoc_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $thuoc_id);
        $res = $stmt->execute();
        $p->dongketnoi($con);
        return $res;
    }

    public function get_danhsachhosobenhan() {
        $p = new Ketnoi();$con = $p->ketnoi();$con->set_charset("utf8mb4");
        $sql = "SELECT hs.*, bn.ma_benh_nhan, nd_bn.ho_ten AS ten_benh_nhan, nd_bs.ho_ten AS ten_bac_si 
                FROM hosobenhan hs 
                JOIN benhnhan bn ON hs.benh_nhan_id = bn.benh_nhan_id 
                JOIN nguoidung nd_bn ON bn.nguoi_dung_id = nd_bn.nguoi_dung_id 
                JOIN bacsi bs ON hs.bac_si_id = bs.bac_si_id 
                JOIN nguoidung nd_bs ON bs.nguoi_dung_id = nd_bs.nguoi_dung_id 
                ORDER BY hs.ho_so_id DESC";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function get_danhsachmaugiaykham() {
        $p = new Ketnoi();$con = $p->ketnoi();$con->set_charset("utf8mb4");
        $sql = "SELECT * FROM maugiaykham ORDER BY mau_id DESC";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function insert_maugiaykham($ten_mau, $loai_mau,$noi_dung_mau) {
        $p = new Ketnoi();$con = $p->ketnoi();$con->set_charset("utf8mb4");
        $sql = "INSERT INTO maugiaykham (ten_mau, loai_mau, noi_dung_mau) VALUES (?, ?, ?)";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("sss", $ten_mau, $loai_mau,$noi_dung_mau);
        $res =$stmt->execute();
        $p->dongketnoi($con);
        return $res;
    }

    public function get_danhsachhoado() {
        $p = new Ketnoi();$con = $p->ketnoi();$con->set_charset("utf8mb4");
        $sql = "SELECT hd.*, bn.ma_benh_nhan, nd.ho_ten AS ten_benh_nhan 
                FROM hoadon hd 
                JOIN benhnhan bn ON hd.benh_nhan_id = bn.benh_nhan_id 
                JOIN nguoidung nd ON bn.nguoi_dung_id = nd.nguoi_dung_id 
                ORDER BY hd.hoa_don_id DESC";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }public function get_danhsachhoadon() {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        $con->set_charset("utf8mb4");
        $sql = "SELECT hd.*, bn.ma_benh_nhan, bn.ma_bhyt, nd.ho_ten AS ten_benh_nhan 
                FROM hoadon hd 
                JOIN benhnhan bn ON hd.benh_nhan_id = bn.benh_nhan_id 
                JOIN nguoidung nd ON bn.nguoi_dung_id = nd.nguoi_dung_id 
                ORDER BY hd.hoa_don_id DESC";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }


    public function capnhat_thanhtoan_hoadon($hoa_don_id,$hinh_thuc) {
        $p = new Ketnoi();$con = $p->ketnoi();$con->set_charset("utf8mb4");
        $sql = "UPDATE hoadon SET trang_thai_thanh_toan = 'da_thanh_toan', hinh_thuc_thanh_toan = ? WHERE hoa_don_id = ?";
        $stmt =$con->prepare($sql);$stmt->bind_param("si", $hinh_thuc,$hoa_don_id);
        $res =$stmt->execute();
        $p->dongketnoi($con);
        return $res;
    }

  

   
    public function get_lichsu_by_benhnhan($benh_nhan_id) {
        $p = new Ketnoi();$con = $p->ketnoi();$con->set_charset("utf8mb4");
        $sql = "SELECT lk.*, bs.ma_bac_si, nd.ho_ten AS ten_bac_si, k.ten_khoa 
                FROM lichkham lk 
                JOIN bacsi bs ON lk.bac_si_id = bs.bac_si_id 
                JOIN nguoidung nd ON bs.nguoi_dung_id = nd.nguoi_dung_id 
                JOIN khoa k ON bs.khoa_id = k.khoa_id 
                WHERE lk.benh_nhan_id = ? ORDER BY lk.ngay_gio_kham DESC";
        $stmt =$con->prepare($sql);$stmt->bind_param("i", $benh_nhan_id);$stmt->execute();
        $rs =$stmt->get_result();
        $p->dongketnoi($con);
        return $rs;
    }

    public function get_thongbao_by_user($nguoi_dung_id) {
        $p = new Ketnoi();$con = $p->ketnoi();$con->set_charset("utf8mb4");
        $sql = "SELECT * FROM thongbao WHERE nguoi_dung_id = ? ORDER BY thong_bao_id DESC";
        $stmt =$con->prepare($sql);$stmt->bind_param("i", $nguoi_dung_id);$stmt->execute();
        $rs =$stmt->get_result();
        $p->dongketnoi($con);
        return $rs;
    }

    public function get_hoadon_by_benhnhan($benh_nhan_id) {
        $p = new Ketnoi();$con = $p->ketnoi();$con->set_charset("utf8mb4");
        $sql = "SELECT * FROM hoadon WHERE benh_nhan_id = ? ORDER BY hoa_don_id DESC";
        $stmt =$con->prepare($sql);$stmt->bind_param("i", $benh_nhan_id);$stmt->execute();
        $rs =$stmt->get_result();
        $p->dongketnoi($con);
        return $rs;
    }

    public function get_thuoc_kendon() {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        $sql = "SELECT * FROM thuoc WHERE so_luong_ton > 0 ORDER BY ten_thuoc ASC";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function insert_donthuoc($ho_so_id, $ghi_chu, $danh_sach_thuoc) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");

        $con->begin_transaction();
        try {
            $sql_dt = "INSERT INTO donthuoc (ho_so_id, ghi_chu) VALUES (?, ?)";
            $stmt = $con->prepare($sql_dt);
            $stmt->bind_param("is", $ho_so_id, $ghi_chu);
            $stmt->execute();
            $don_thuoc_id = $con->insert_id;
            $stmt->close();

            $tong_tien_thuoc = 0; 

            foreach ($danh_sach_thuoc as $item) {
                $thuoc_id = $item['thuoc_id'];
                $so_luong = $item['so_luong'];
                $lieu_dung = $item['lieu_dung'];
                $don_gia = $item['don_gia'];

                $tong_tien_thuoc += ($so_luong * $don_gia);

                $sql_ct = "INSERT INTO chitietdonthuoc (don_thuoc_id, thuoc_id, so_luong, lieu_dung, don_gia) VALUES (?, ?, ?, ?, ?)";
                $stmt_ct = $con->prepare($sql_ct);
                $stmt_ct->bind_param("iiisd", $don_thuoc_id, $thuoc_id, $so_luong, $lieu_dung, $don_gia);
                $stmt_ct->execute();
                $stmt_ct->close();

                $sql_kho = "UPDATE thuoc SET so_luong_ton = so_luong_ton - ? WHERE thuoc_id = ?";
                $stmt_kho = $con->prepare($sql_kho);
                $stmt_kho->bind_param("ii", $so_luong, $thuoc_id);
                $stmt_kho->execute();
                $stmt_kho->close();
            }

            $sql_up_hd = "UPDATE hoadon SET tong_tien = tong_tien + ? WHERE ho_so_id = ?";
            $stmt_hd = $con->prepare($sql_up_hd);
            $stmt_hd->bind_param("di", $tong_tien_thuoc, $ho_so_id);
            $stmt_hd->execute();
            $stmt_hd->close();

            $con->commit();
            $p->dongketnoi($con);
            return true;
        } catch (Throwable $e) {
            $con->rollback();
            $p->dongketnoi($con);
            return false;
        }
    }

    public function get_danhsachdonthuoc_bacsi() {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        $sql = "SELECT dt.*, hs.ho_so_id, bn.ma_benh_nhan, nd.ho_ten AS ten_benh_nhan, nd_bs.ho_ten AS ten_bac_si 
                FROM donthuoc dt 
                JOIN hosobenhan hs ON dt.ho_so_id = hs.ho_so_id 
                JOIN benhnhan bn ON hs.benh_nhan_id = bn.benh_nhan_id 
                JOIN nguoidung nd ON bn.nguoi_dung_id = nd.nguoi_dung_id 
                JOIN bacsi bs ON hs.bac_si_id = bs.bac_si_id 
                JOIN nguoidung nd_bs ON bs.nguoi_dung_id = nd_bs.nguoi_dung_id 
                ORDER BY dt.don_thuoc_id DESC";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function get_chitietdonthuoc_by_id($don_thuoc_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        $sql = "SELECT ct.*, t.ten_thuoc, t.don_vi_tinh 
                FROM chitietdonthuoc ct 
                JOIN thuoc t ON ct.thuoc_id = t.thuoc_id 
                WHERE ct.don_thuoc_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $don_thuoc_id);
        $stmt->execute();
        $rs = $stmt->get_result();
        $p->dongketnoi($con);
        return $rs;
    }

    public function benhnhan_chon_hinhthuc_thanhtoan($hoa_don_id, $hinh_thuc) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        
        $sql = "UPDATE hoadon SET hinh_thuc_thanh_toan = ? WHERE hoa_don_id = ? AND trang_thai_thanh_toan = 'chua_thanh_toan'";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("si", $hinh_thuc, $hoa_don_id);
        $res = $stmt->execute();
        $p->dongketnoi($con);
        return $res;
    }

    public function thungan_xacnhan_thanhtoan($hoa_don_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");

        $sql = "UPDATE hoadon SET trang_thai_thanh_toan = 'da_thanh_toan' WHERE hoa_don_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $hoa_don_id);
        $res = $stmt->execute();
        $p->dongketnoi($con);
        return $res;
    }

    public function get_chitiet_lichsu_benhnhan1($lich_kham_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");

        $data = [];

        $sql_lk = "SELECT lk.*, bs.ma_bac_si, nd.ho_ten AS ten_bac_si, k.ten_khoa 
                   FROM lichkham lk 
                   JOIN bacsi bs ON lk.bac_si_id = bs.bac_si_id 
                   JOIN nguoidung nd ON bs.nguoi_dung_id = nd.nguoi_dung_id 
                   JOIN khoa k ON bs.khoa_id = k.khoa_id 
                   WHERE lk.lich_kham_id = ?";
        $stmt = $con->prepare($sql_lk);
        $stmt->bind_param("i", $lich_kham_id);
        $stmt->execute();
        $data['lichkham'] = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $sql_hs = "SELECT * FROM hosobenhan WHERE lich_kham_id = ?";
        $stmt = $con->prepare($sql_hs);
        $stmt->bind_param("i", $lich_kham_id);
        $stmt->execute();
        $hs_rs = $stmt->get_result()->fetch_assoc();
        $data['hosobenhan'] = $hs_rs;
        $stmt->close();

        if ($hs_rs) {
            $ho_so_id = $hs_rs['ho_so_id'];
            $sql_dt = "SELECT * FROM donthuoc WHERE ho_so_id = ?";
            $stmt = $con->prepare($sql_dt);
            $stmt->bind_param("i", $ho_so_id);
            $stmt->execute();
            $dt_rs = $stmt->get_result()->fetch_assoc();
            $data['donthuoc'] = $dt_rs;
            $stmt->close();

            if ($dt_rs) {
                $don_thuoc_id = $dt_rs['don_thuoc_id'];
                $sql_ctdt = "SELECT ct.*, t.ten_thuoc, t.don_vi_tinh 
                             FROM chitietdonthuoc ct 
                             JOIN thuoc t ON ct.thuoc_id = t.thuoc_id 
                             WHERE ct.don_thuoc_id = ?";
                $stmt = $con->prepare($sql_ctdt);
                $stmt->bind_param("i", $don_thuoc_id);
                $stmt->execute();
                $data['chitietdonthuoc'] = $stmt->get_result();
                $stmt->close();
            }
        }

        $sql_hd = "SELECT * FROM hoadon WHERE lich_kham_id = ?";
        $stmt = $con->prepare($sql_hd);
        $stmt->bind_param("i", $lich_kham_id);
        $stmt->execute();
        $data['hoadon'] = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $p->dongketnoi($con);
        return $data;
    }
    public function update_nhanvien($nhan_vien_id, $chuc_vu, $ngay_vao_lam, $trang_thai_nv) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        $sql = "UPDATE nhanvien SET chuc_vu = ?, ngay_vao_lam = ?, trang_thai_nv = ? WHERE nhan_vien_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("sssi", $chuc_vu, $ngay_vao_lam, $trang_thai_nv, $nhan_vien_id);
        $res = $stmt->execute();
        $p->dongketnoi($con);
        return $res;
    }

    public function delete_nhanvien($nhan_vien_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        $sql = "DELETE FROM nhanvien WHERE nhan_vien_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $nhan_vien_id);
        $res = $stmt->execute();
        $p->dongketnoi($con);
        return $res;
    }

    public function insert_dangky_benhnhan($ho_ten, $email, $mat_khau, $sdt, $gioi_tinh, $cccd, $ngay_sinh, $dia_chi, $ma_bhyt) {
    // 1. Kiểm tra ràng buộc mật khẩu
    if (!$this->kiem_tra_do_manh_mat_khau($mat_khau)) {
        return "MAT_KHAU_YEU";
    }

    $p = new Ketnoi();
    $con = $p->ketnoi();
    if (!$con) return false;
    $con->set_charset("utf8mb4");
    $con->begin_transaction();
    try {
        // 2. Mã hóa MD5 mật khẩu trước khi lưu
        $mat_khau_md5 = md5($mat_khau);

        $sql_nd = "INSERT INTO nguoidung (ho_ten, email, mat_khau, vai_tro, so_dien_thoai, gioi_tinh, cccd, trang_thai) VALUES (?, ?, ?, 'bệnh nhân', ?, ?, ?, 'hoat_dong')";
        $stmt1 = $con->prepare($sql_nd);
        $stmt1->bind_param("ssssss", $ho_ten, $email, $mat_khau_md5, $sdt, $gioi_tinh, $cccd);
        $stmt1->execute();
        $nguoi_dung_id = $con->insert_id;
        $stmt1->close();

        $ma_bn = "BN" . str_pad($nguoi_dung_id, 4, "0", STR_PAD_LEFT);
        $sql_bn = "INSERT INTO benhnhan (nguoi_dung_id, ma_benh_nhan, ngay_sinh, dia_chi, ma_bhyt) VALUES (?, ?, ?, ?, ?)";
        $stmt2 = $con->prepare($sql_bn);
        $stmt2->bind_param("issss", $nguoi_dung_id, $ma_bn, $ngay_sinh, $dia_chi, $ma_bhyt);
        $stmt2->execute();
        $stmt2->close();

        $con->commit();
        $p->dongketnoi($con);
        return true;
    } catch (Throwable $e) {
        $con->rollback();
        $p->dongketnoi($con);
        return false;
    }
    }
    public function chuyen_chuyen_khoa($lich_kham_id, $ho_so_id, $bac_si_nhan_id, $ly_do_chuyen) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        
        $con->begin_transaction();
        try {
            // 1. Cập nhật hồ sơ bệnh án hiện tại ghi nhận trạng thái chuyển khoa
            $sql_up = "UPDATE hosobenhan SET trang_thai_chuyen_khoa = 'da_chuyen', bac_si_chuyen_id = ?, ly_do_chuyen = ? WHERE ho_so_id = ?";
            $stmt = $con->prepare($sql_up);
            $stmt->bind_param("isi", $bac_si_nhan_id, $ly_do_chuyen, $ho_so_id);
            $stmt->execute();
            $stmt->close();

            // 2. Lấy thông tin bệnh nhân từ lịch khám cũ
            $sql_get = "SELECT benh_nhan_id FROM lichkham WHERE lich_kham_id = ?";
            $stmt_g = $con->prepare($sql_get);
            $stmt_g->bind_param("i", $lich_kham_id);
            $stmt_g->execute();
            $bn = $stmt_g->get_result()->fetch_assoc();
            $benh_nhan_id = $bn['benh_nhan_id'];
            $stmt_g->close();

            // 3. Tự động tạo lịch khám chuyển tiếp cho bác sĩ chuyên khoa (Sửa thành 'da_xac_nhan' để bác sĩ khám ngay)
            $sql_new_lk = "INSERT INTO lichkham (benh_nhan_id, bac_si_id, ngay_gio_kham, ly_do_kham, trang_thai_lich_kham) VALUES (?, ?, NOW(), ?, 'da_xac_nhan')";
            $stmt_new = $con->prepare($sql_new_lk);
            $stmt_new->bind_param("iis", $benh_nhan_id, $bac_si_nhan_id, $ly_do_chuyen);
            $stmt_new->execute();
            $stmt_new->close();

            $con->commit();
            $p->dongketnoi($con);
            return true;
        } catch (Throwable $e) {
            $con->rollback();
            $p->dongketnoi($con);
            return false;
        }
    }
    public function get_ds_bacsi_theo_ngay($ngay_kham) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        
        $sql = "SELECT DISTINCT b.*, n.ho_ten, k.ten_khoa 
                FROM bacsi b 
                JOIN nguoidung n ON b.nguoi_dung_id = n.nguoi_dung_id
                JOIN khoa k ON b.khoa_id = k.khoa_id
                JOIN calamviec c ON b.bac_si_id = c.bac_si_id 
                WHERE c.ngay_lam_viec = '$ngay_kham'";
                
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }
    public function check_khunggio_da_dat($bac_si_id, $ngay_kham, $gio_bat_dau) {
    $p = new Ketnoi();
    $con = $p->ketnoi();
    if (!$con) return false;
    $con->set_charset("utf8mb4");
    $ngay_gio = $ngay_kham . ' ' . $gio_bat_dau;
    $sql = "SELECT * FROM lichkham WHERE bac_si_id = ? AND ngay_gio_kham = ? AND trang_thai_lich_kham != 'da_huy'";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("is", $bac_si_id, $ngay_gio);
    $stmt->execute();
    $rs = $stmt->get_result();
    $count = $rs->num_rows;
    
    $stmt->close();
    $p->dongketnoi($con);
    return $count > 0;
    }
    public function capnhat_thongtin_canhan($nguoi_dung_id, $vai_tro, $data) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");

        $con->begin_transaction();
        try {
            // 1. Cập nhật bảng nguoidung chung
            $sql_nd = "UPDATE nguoidung SET ho_ten = ?, so_dien_thoai = ?, gioi_tinh = ?, cccd = ? WHERE nguoi_dung_id = ?";
            $stmt1 = $con->prepare($sql_nd);
            $stmt1->bind_param("ssssi", $data['ho_ten'], $data['so_dien_thoai'], $data['gioi_tinh'], $data['cccd'], $nguoi_dung_id);
            $stmt1->execute();
            $stmt1->close();

            // 2. Cập nhật bảng riêng theo vai trò
            if ($vai_tro === 'bác sĩ') {
                if (!empty($data['hinh_anh'])) {
                    $sql_bs = "UPDATE bacsi SET ngay_sinh = ?, dia_chi = ?, hoc_vi = ?, kinh_nghiem = ?, hinh_anh = ? WHERE nguoi_dung_id = ?";
                    $stmt2 = $con->prepare($sql_bs);
                    $stmt2->bind_param("sssisi", $data['ngay_sinh'], $data['dia_chi'], $data['hoc_vi'], $data['kinh_nghiem'], $data['hinh_anh'], $nguoi_dung_id);
                } else {
                    $sql_bs = "UPDATE bacsi SET ngay_sinh = ?, dia_chi = ?, hoc_vi = ?, kinh_nghiem = ? WHERE nguoi_dung_id = ?";
                    $stmt2 = $con->prepare($sql_bs);
                    $stmt2->bind_param("sssii", $data['ngay_sinh'], $data['dia_chi'], $data['hoc_vi'], $data['kinh_nghiem'], $nguoi_dung_id);
                }
                $stmt2->execute();
                $stmt2->close();
            } else if ($vai_tro === 'bệnh nhân') {
                $sql_bn = "UPDATE benhnhan SET ngay_sinh = ?, dia_chi = ?, ma_bhyt = ? WHERE nguoi_dung_id = ?";
                $stmt2 = $con->prepare($sql_bn);
                $stmt2->bind_param("sssi", $data['ngay_sinh'], $data['dia_chi'], $data['ma_bhyt'], $nguoi_dung_id);
                $stmt2->execute();
                $stmt2->close();
            }

            $con->commit();
            $p->dongketnoi($con);
            return true;
        } catch (Throwable $e) {
            $con->rollback();
            $p->dongketnoi($con);
            return false;
        }
    }
    public function get_danhsachbacsi_trangchu() {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        
        $sql = "SELECT bs.*, nd.ho_ten, nd.so_dien_thoai, k.ten_khoa 
                FROM bacsi bs 
                JOIN nguoidung nd ON bs.nguoi_dung_id = nd.nguoi_dung_id 
                JOIN khoa k ON bs.khoa_id = k.khoa_id 
                WHERE bs.trang_thai_bs = 'dang_lam'";
                
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }
    public function sua_nhanvien($nhan_vien_id, $ma_nhan_vien, $chuc_vu, $ngay_vao_lam, $trang_thai_nv) {
    $p = new Ketnoi();
    $con = $p->ketnoi();
    if (!$con) return false;
    $con->set_charset("utf8mb4");
    $sql = "UPDATE nhanvien SET ma_nhan_vien='$ma_nhan_vien', chuc_vu='$chuc_vu', ngay_vao_lam='$ngay_vao_lam', trang_thai_nv='$trang_thai_nv' WHERE nhan_vien_id=$nhan_vien_id";
    $kq = $con->query($sql);
    $p->dongketnoi($con);
    return $kq;
    }

    public function xoa_nhanvien($nhan_vien_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        $sql = "DELETE FROM nhanvien WHERE nhan_vien_id=$nhan_vien_id";
        $kq = $con->query($sql);
        $p->dongketnoi($con);
        return $kq;
    }
   public function get_lichsu_kham_benh_chi_tiet($benh_nhan_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        
        $sql = "SELECT lk.*, hs.chan_doan, hs.trieu_chung, hs.ket_luan, hs.ho_so_id, nd_bs.ho_ten AS ten_bac_si, k.ten_khoa 
                FROM lichkham lk 
                LEFT JOIN hosobenhan hs ON lk.lich_kham_id = hs.lich_kham_id 
                LEFT JOIN bacsi bs ON lk.bac_si_id = bs.bac_si_id 
                LEFT JOIN nguoidung nd_bs ON bs.nguoi_dung_id = nd_bs.nguoi_dung_id 
                LEFT JOIN khoa k ON bs.khoa_id = k.khoa_id 
                WHERE lk.benh_nhan_id = ? AND lk.trang_thai_lich_kham = 'hoan_thanh' 
                ORDER BY lk.ngay_gio_kham DESC";
                
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $benh_nhan_id);
        $stmt->execute();
        $rs = $stmt->get_result();
        $p->dongketnoi($con);
        return $rs;
    }

    // Hàm phụ trợ lấy danh sách thuốc theo ho_so_id
    public function get_thuoc_theo_hoso($ho_so_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        
        $sql = "SELECT t.ten_thuoc, ct.so_luong, t.don_vi_tinh, ct.lieu_dung 
                FROM chitietdonthuoc ct 
                JOIN donthuoc dt ON ct.don_thuoc_id = dt.don_thuoc_id 
                JOIN thuoc t ON ct.thuoc_id = t.thuoc_id 
                WHERE dt.ho_so_id = ?";
                
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $ho_so_id);
        $stmt->execute();
        $rs = $stmt->get_result();
        $p->dongketnoi($con);
        return $rs;
    }
    // Lấy danh sách dịch vụ kỹ thuật
    public function get_danhsachdichvu() {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        $sql = "SELECT * FROM dichvu ORDER BY dich_vu_id DESC";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    // Lưu danh sách dịch vụ bác sĩ chỉ định
    
    public function get_lichkham_by_bacsi($bac_si_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        
        // CHỈ LẤY CÁC BỆNH NHÂN ĐANG CHỜ CHẨN ĐOÁN (da_xac_nhan HOẶC dang_kham)
        $sql = "SELECT lk.*, bn.ma_benh_nhan, nd.ho_ten AS ten_benh_nhan, nd.so_dien_thoai 
                FROM lichkham lk 
                JOIN benhnhan bn ON lk.benh_nhan_id = bn.benh_nhan_id 
                JOIN nguoidung nd ON bn.nguoi_dung_id = nd.nguoi_dung_id 
                WHERE lk.bac_si_id = ? 
                AND lk.trang_thai_lich_kham IN ('da_xac_nhan', 'dang_kham') 
                ORDER BY lk.ngay_gio_kham ASC";
                
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $bac_si_id);
        $stmt->execute();
        $rs = $stmt->get_result();
        $p->dongketnoi($con);
        return $rs;
    }
    public function get_lichkham_dangcho_by_bacsi($bac_si_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");

        $sql = "SELECT lk.*, bn.benh_nhan_id, bn.ma_benh_nhan, nd.ho_ten AS ten_benh_nhan 
                FROM lichkham lk 
                JOIN benhnhan bn ON lk.benh_nhan_id = bn.benh_nhan_id 
                JOIN nguoidung nd ON bn.nguoi_dung_id = nd.nguoi_dung_id 
                WHERE lk.bac_si_id = ? 
                AND lk.trang_thai_lich_kham IN ('da_xac_nhan', 'dang_kham') 
                ORDER BY lk.ngay_gio_kham ASC";
        
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $bac_si_id);
        $stmt->execute();
        $rs = $stmt->get_result();
        $p->dongketnoi($con);
        return $rs;
    }
    
    public function insert_chidinh_dichvu($ho_so_id, $danh_sach_dich_vu) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return "Không thể kết nối cơ sở dữ liệu";
        $con->set_charset("utf8mb4");

        $con->begin_transaction();
        try {
            $tong_tien_dv = 0;
            foreach ($danh_sach_dich_vu as $item) {
                $dich_vu_id = $item['dich_vu_id'];
                $so_luong = $item['so_luong'];
                $don_gia = $item['don_gia'];

                $tong_tien_dv += ($so_luong * $don_gia);

                $sql_ct = "INSERT INTO chitietdichvu (ho_so_id, dich_vu_id, so_luong, don_gia, trang_thai_thuc_hien) VALUES (?, ?, ?, ?, 'cho_thuc_hien')";
                $stmt_ct = $con->prepare($sql_ct);
                if (!$stmt_ct) throw new Exception("Lỗi prepare chitietdichvu: " . $con->error);
                $stmt_ct->bind_param("iiid", $ho_so_id, $dich_vu_id, $so_luong, $don_gia);
                $stmt_ct->execute();
                $stmt_ct->close();
            }

            $sql_up_hd = "UPDATE hoadon SET tong_tien = tong_tien + ? WHERE ho_so_id = ?";
            $stmt_hd = $con->prepare($sql_up_hd);
            if (!$stmt_hd) throw new Exception("Lỗi prepare hoadon: " . $con->error);
            $stmt_hd->bind_param("di", $tong_tien_dv, $ho_so_id);
            $stmt_hd->execute();
            $stmt_hd->close();

            $con->commit();
            $p->dongketnoi($con);
            return true;
        } catch (Throwable $e) {
            $con->rollback();
            $p->dongketnoi($con);
            return $e->getMessage(); // Trả về nội dung lỗi cụ thể
        }
    }
   public function tao_hoso_tam_cho_chidinh($lich_kham_id, $benh_nhan_id, $bac_si_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        
        $con->begin_transaction();
        try {
            // Kiểm tra xem đã có hồ sơ bệnh án cho lịch khám này chưa
            $sql_chk = "SELECT ho_so_id FROM hosobenhan WHERE lich_kham_id = ?";
            $stmt_c = $con->prepare($sql_chk);
            $stmt_c->bind_param("i", $lich_kham_id);
            $stmt_c->execute();
            $rs_c = $stmt_c->get_result();
            if ($rs_c->num_rows > 0) {
                $row = $rs_c->fetch_assoc();
                $stmt_c->close();
                $p->dongketnoi($con);
                return $row['ho_so_id'];
            }
            $stmt_c->close();

            // Nếu chưa có, tạo hồ sơ bệnh án tạm thời
            $sql_hs = "INSERT INTO hosobenhan (lich_kham_id, benh_nhan_id, bac_si_id, chan_doan, trieu_chung, ket_luan) VALUES (?, ?, ?, 'Chờ kết quả cận lâm sàng', 'Đang khám', 'Chỉ định dịch vụ kỹ thuật')";
            $stmt = $con->prepare($sql_hs);
            $stmt->bind_param("iii", $lich_kham_id, $benh_nhan_id, $bac_si_id);
            $stmt->execute();
            $ho_so_id = $con->insert_id;
            $stmt->close();

            // Giữ nguyên lịch khám ở trạng thái 'dang_kham' để bệnh nhân không bị mất khỏi danh sách chờ
            $sql_lk = "UPDATE lichkham SET trang_thai_lich_kham = 'dang_kham' WHERE lich_kham_id = ?";
            $stmt2 = $con->prepare($sql_lk);
            $stmt2->bind_param("i", $lich_kham_id);
            $stmt2->execute();
            $stmt2->close();

            // Kiểm tra và tạo hóa đơn trống nếu chưa có
            $sql_hd_chk = "SELECT hoa_don_id FROM hoadon WHERE lich_kham_id = ?";
            $stmt_hdc = $con->prepare($sql_hd_chk);
            $stmt_hdc->bind_param("i", $lich_kham_id);
            $stmt_hdc->execute();
            if ($stmt_hdc->get_result()->num_rows == 0) {
                $sql_hd = "INSERT INTO hoadon (benh_nhan_id, lich_kham_id, ho_so_id, tong_tien, trang_thai_thanh_toan) VALUES (?, ?, ?, 0, 'chua_thanh_toan')";
                $stmt_hd = $con->prepare($sql_hd);
                $stmt_hd->bind_param("iii", $benh_nhan_id, $lich_kham_id, $ho_so_id);
                $stmt_hd->execute();
                $stmt_hd->close();
            }
            $stmt_hdc->close();

            $con->commit();
            $p->dongketnoi($con);
            return $ho_so_id;
        } catch (Throwable $e) {
            $con->rollback();
            $p->dongketnoi($con);
            return false;
        }
    }
    public function get_hosobenhan_chua_kedon_by_bacsi($bac_si_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        
        // Lấy danh sách hồ sơ bệnh án của bác sĩ chưa có đơn thuốc tương ứng
        $sql = "SELECT hs.*, bn.ma_benh_nhan, nd.ho_ten AS ten_benh_nhan, nd.so_dien_thoai 
                FROM hosobenhan hs 
                JOIN benhnhan bn ON hs.benh_nhan_id = bn.benh_nhan_id 
                JOIN nguoidung nd ON bn.nguoi_dung_id = nd.nguoi_dung_id 
                WHERE hs.bac_si_id = ? 
                AND hs.ho_so_id NOT IN (SELECT ho_so_id FROM donthuoc WHERE ho_so_id IS NOT NULL)
                ORDER BY hs.ho_so_id DESC";
                
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $bac_si_id);
        $stmt->execute();
        $rs = $stmt->get_result();
        $p->dongketnoi($con);
        return $rs;
    }
    public function get_hoadon_chuan_by_lichkham($lich_kham_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");

        // Lấy thông tin hóa đơn gốc
        $sql = "SELECT * FROM hoadon WHERE lich_kham_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $lich_kham_id);
        $stmt->execute();
        $hd = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($hd) {
            $ho_so_id = $hd['ho_so_id'];

            // Tính tổng tiền dịch vụ cận lâm sàng của hồ sơ này
            $sql_dv = "SELECT SUM(so_luong * don_gia) as tong_dv FROM chitietdichvu WHERE ho_so_id = ?";
            $stmt_dv = $con->prepare($sql_dv);
            $stmt_dv->bind_param("i", $ho_so_id);
            $stmt_dv->execute();
            $row_dv = $stmt_dv->get_result()->fetch_assoc();
            $tong_dv = $row_dv['tong_dv'] ?? 0;
            $stmt_dv->close();

            // Tính tổng tiền thuốc của hồ sơ này
            $sql_dt = "SELECT SUM(ct.so_luong * ct.don_gia) as tong_thuoc 
                       FROM chitietdonthuoc ct 
                       JOIN donthuoc dt ON ct.don_thuoc_id = dt.don_thuoc_id 
                       WHERE dt.ho_so_id = ?";
            $stmt_dt = $con->prepare($sql_dt);
            $stmt_dt->bind_param("i", $ho_so_id);
            $stmt_dt->execute();
            $row_dt = $stmt_dt->get_result()->fetch_assoc();
            $tong_thuoc = $row_dt['tong_thuoc'] ?? 0;
            $stmt_dt->close();

            // Tiền khám gốc (ví dụ cố định 200,000đ hoặc lấy từ cấu hình)
            $tien_kham_goc = 200000; 

            // Tổng tiền gộp chung 1 lần thanh toán duy nhất
            $hd['tong_tien_gom'] = $tien_kham_goc + $tong_dv + $tong_thuoc;
        }

        $p->dongketnoi($con);
        return $hd;
    }
    public function khambenh_chandoan($lich_kham_id, $benh_nhan_id, $bac_si_id, $chan_doan, $trieu_chung, $ket_luan, $dang_chuyen_tuyen = false) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        $con->begin_transaction();
        try {
            // KIỂM TRA XEM ĐÃ CÓ HỒ SƠ TẠM (TỪ BƯỚC CHỈ ĐỊNH DỊCH VỤ) CHƯA
            $sql_chk = "SELECT ho_so_id FROM hosobenhan WHERE lich_kham_id = ?";
            $stmt_c = $con->prepare($sql_chk);
            $stmt_c->bind_param("i", $lich_kham_id);
            $stmt_c->execute();
            $rs_c = $stmt_c->get_result();

            if ($rs_c->num_rows > 0) {
                // NẾU ĐÃ CÓ HỒ SƠ TẠM -> UPDATE ĐỂ GIỮ NGUYÊN LIÊN KẾT VỚI DỊCH VỤ KỸ THUẬT
                $row_hs = $rs_c->fetch_assoc();
                $ho_so_id = $row_hs['ho_so_id'];
                $stmt_c->close();

                $sql_up_hs = "UPDATE hosobenhan SET bac_si_id = ?, chan_doan = ?, trieu_chung = ?, ket_luan = ?, ngay_kham = NOW() WHERE ho_so_id = ?";
                $stmt = $con->prepare($sql_up_hs);
                $stmt->bind_param("isssi", $bac_si_id, $chan_doan, $trieu_chung, $ket_luan, $ho_so_id);
                $stmt->execute();
                $stmt->close();
            } else {
                // NẾU CHƯA CÓ -> MỚI TIẾN HÀNH INSERT MỚI
                $stmt_c->close();
                $sql_hs = "INSERT INTO hosobenhan (lich_kham_id, benh_nhan_id, bac_si_id, chan_doan, trieu_chung, ket_luan) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt = $con->prepare($sql_hs);
                $stmt->bind_param("iiisss", $lich_kham_id, $benh_nhan_id, $bac_si_id, $chan_doan, $trieu_chung, $ket_luan);
                $stmt->execute();
                $ho_so_id = $con->insert_id;
                $stmt->close();
            }

            // Cập nhật trạng thái lịch khám thành hoàn thành
            $sql_lk = "UPDATE lichkham SET trang_thai_lich_kham = 'hoan_thanh' WHERE lich_kham_id = ?";
            $stmt2 = $con->prepare($sql_lk);
            $stmt2->bind_param("i", $lich_kham_id);
            $stmt2->execute();
            $stmt2->close();

            // Chỉ tính tiền khám & xử lý hóa đơn khi KHÔNG đang chuyển sang bác sĩ khác
            if (!$dang_chuyen_tuyen) {
                $lich_kham_goc = $this->get_lich_kham_goc($con, $lich_kham_id);

                $sql_bh = "SELECT ma_bhyt FROM benhnhan WHERE benh_nhan_id = ?";
                $stmt_bh = $con->prepare($sql_bh);
                $stmt_bh->bind_param("i", $benh_nhan_id);
                $stmt_bh->execute();
                $rs_bh = $stmt_bh->get_result()->fetch_assoc();
                $ma_bhyt = $rs_bh['ma_bhyt'] ?? '';
                $stmt_bh->close();

                $phan_tram_bh = $this->tinh_muc_huong_bhyt($ma_bhyt);
                $tien_kham_goc = 200000.00;
                $tien_bh_chi_tra = $tien_kham_goc * $phan_tram_bh;
                $tien_benh_nhan_tra = $tien_kham_goc - $tien_bh_chi_tra;

                // TÌM HÓA ĐƠN THEO LỊCH KHÁM GỐC ĐỂ GỘP CHUNG 1 HÓA ĐƠN
                $sql_chk_hd = "SELECT hoa_don_id FROM hoadon WHERE lich_kham_id = ? ORDER BY hoa_don_id ASC LIMIT 1";
                $stmt_chk_hd = $con->prepare($sql_chk_hd);
                $stmt_chk_hd->bind_param("i", $lich_kham_goc);
                $stmt_chk_hd->execute();
                $rs_chk_hd = $stmt_chk_hd->get_result();

                if ($rs_chk_hd->num_rows > 0) {
                    $row_hd = $rs_chk_hd->fetch_assoc();
                    $hoa_don_id = $row_hd['hoa_don_id'];
                    $stmt_chk_hd->close();

                    $sql_up_hd = "UPDATE hoadon SET ho_so_id = ?, tong_tien = tong_tien + ? WHERE hoa_don_id = ?";
                    $stmt_up = $con->prepare($sql_up_hd);
                    $stmt_up->bind_param("idi", $ho_so_id, $tien_benh_nhan_tra, $hoa_don_id);
                    $stmt_up->execute();
                    $stmt_up->close();
                } else {
                    $stmt_chk_hd->close();
                    $sql_hd = "INSERT INTO hoadon (benh_nhan_id, lich_kham_id, ho_so_id, tong_tien, trang_thai_thanh_toan) VALUES (?, ?, ?, ?, 'chua_thanh_toan')";
                    $stmt3 = $con->prepare($sql_hd);
                    $stmt3->bind_param("iiid", $benh_nhan_id, $lich_kham_goc, $ho_so_id, $tien_benh_nhan_tra);
                    $stmt3->execute();
                    $stmt3->close();
                }
            }

            $con->commit();
            $p->dongketnoi($con);
            return $ho_so_id;
        } catch (Throwable $e) {
            $con->rollback();
            $p->dongketnoi($con);
            return false;
        }
    }
   
    public function get_chitiet_lichsu_benhnhan($lich_kham_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");

        $data = [];

        // 1. Lấy thông tin lịch khám, bác sĩ, khoa
        $sql_lk = "SELECT lk.*, bs.ma_bac_si, nd.ho_ten AS ten_bac_si, k.ten_khoa 
                   FROM lichkham lk 
                   JOIN bacsi bs ON lk.bac_si_id = bs.bac_si_id 
                   JOIN nguoidung nd ON bs.nguoi_dung_id = nd.nguoi_dung_id 
                   JOIN khoa k ON bs.khoa_id = k.khoa_id 
                   WHERE lk.lich_kham_id = ?";
        $stmt = $con->prepare($sql_lk);
        $stmt->bind_param("i", $lich_kham_id);
        $stmt->execute();
        $data['lichkham'] = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        // 2. Lấy thông tin hồ sơ bệnh án mới nhất của lịch khám này
        $sql_hs = "SELECT * FROM hosobenhan WHERE lich_kham_id = ? ORDER BY ho_so_id DESC LIMIT 1";
        $stmt = $con->prepare($sql_hs);
        $stmt->bind_param("i", $lich_kham_id);
        $stmt->execute();
        $hs_rs = $stmt->get_result()->fetch_assoc();
        $data['hosobenhan'] = $hs_rs;
        $stmt->close();

        $data['donthuoc'] = null;
        $data['chitietdonthuoc'] = null;
        $data['chitietdichvu'] = null;

        if ($hs_rs) {
            $ho_so_id = $hs_rs['ho_so_id'];

            // 3. Lấy thông tin đơn thuốc
            $sql_dt = "SELECT * FROM donthuoc WHERE ho_so_id = ?";
            $stmt = $con->prepare($sql_dt);
            $stmt->bind_param("i", $ho_so_id);
            $stmt->execute();
            $dt_rs = $stmt->get_result()->fetch_assoc();
            $data['donthuoc'] = $dt_rs;
            $stmt->close();

            if ($dt_rs) {
                $don_thuoc_id = $dt_rs['don_thuoc_id'];
                $sql_ctdt = "SELECT ct.*, t.ten_thuoc, t.don_vi_tinh 
                             FROM chitietdonthuoc ct 
                             JOIN thuoc t ON ct.thuoc_id = t.thuoc_id 
                             WHERE ct.don_thuoc_id = ?";
                $stmt = $con->prepare($sql_ctdt);
                $stmt->bind_param("i", $don_thuoc_id);
                $stmt->execute();
                $data['chitietdonthuoc'] = $stmt->get_result();
                $stmt->close();
            }

            // 4. Lấy danh sách dịch vụ kỹ thuật theo ho_so_id chính xác
            $sql_ctdv = "SELECT ctdv.*, dv.ten_dich_vu 
                         FROM chitietdichvu ctdv 
                         JOIN dichvu dv ON ctdv.dich_vu_id = dv.dich_vu_id 
                         WHERE ctdv.ho_so_id = ?";
            $stmt = $con->prepare($sql_ctdv);
            $stmt->bind_param("i", $ho_so_id);
            $stmt->execute();
            $data['chitietdichvu'] = $stmt->get_result();
            $stmt->close();
        }

        // 5. Lấy thông tin hóa đơn thanh toán
        $sql_hd = "SELECT * FROM hoadon WHERE lich_kham_id = ?";
        $stmt = $con->prepare($sql_hd);
        $stmt->bind_param("i", $lich_kham_id);
        $stmt->execute();
        $data['hoadon'] = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $p->dongketnoi($con);
        return $data;
    }
    public function insert_calamviec($bac_si_id, $ngay_lam_viec, $ca_lam_viec, $gio_bat_dau, $gio_ket_thuc, $ghi_chu) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return "LOI_KET_NOI";
        $con->set_charset("utf8mb4");

        // 1. Kiểm tra xem bác sĩ đã đăng ký ca làm trong cùng ngày với khung giờ này chưa
        $sql_check = "SELECT * FROM calamviec WHERE bac_si_id = ? AND ngay_lam_viec = ? AND gio_bat_dau = ?";
        $stmt_chk = $con->prepare($sql_check);
        $stmt_chk->bind_param("iss", $bac_si_id, $ngay_lam_viec, $gio_bat_dau);
        $stmt_chk->execute();
        $rs_chk = $stmt_chk->get_result();
        if ($rs_chk->num_rows > 0) {
            $stmt_chk->close();
            $p->dongketnoi($con);
            return "TRUNG_CA"; // Trả về thông báo trùng ca
        }
        $stmt_chk->close();

        $con->begin_transaction();
        try {
            // Thêm vào bảng calamviec
            $sql = "INSERT INTO calamviec (bac_si_id, ngay_lam_viec, ca_lam_viec, gio_bat_dau, gio_ket_thuc, trang_thai, ghi_chu) VALUES (?, ?, ?, ?, ?, 'cho_duyet', ?)";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("isssss", $bac_si_id, $ngay_lam_viec, $ca_lam_viec, $gio_bat_dau, $gio_ket_thuc, $ghi_chu);
            $stmt->execute();
            $ca_lam_viec_id = $con->insert_id;
            $stmt->close();

            // Tạo khung giờ đại diện cố định cho ca làm việc này
            $sql_kg = "INSERT INTO khunggio (ca_lam_viec_id, gio_bat_dau, gio_ket_thuc, trang_thai) VALUES (?, ?, ?, 'cho_duyet')";
            $stmt_kg = $con->prepare($sql_kg);
            $stmt_kg->bind_param("iss", $ca_lam_viec_id, $gio_bat_dau, $gio_ket_thuc);
            $stmt_kg->execute();
            $stmt_kg->close();

            $con->commit();
            $p->dongketnoi($con);
            return true;
        } catch (Throwable $e) {
            $con->rollback();
            $p->dongketnoi($con);
            return "LOI_HE_THONG";
        }
    }
    public function huy_calamviec($ca_lam_viec_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");

        $con->begin_transaction();
        try {
            // Cập nhật trạng thái khung giờ thành 'da_huy'
            $sql_kg = "UPDATE khunggio SET trang_thai = 'da_huy' WHERE ca_lam_viec_id = ?";
            $stmt_kg = $con->prepare($sql_kg);
            $stmt_kg->bind_param("i", $ca_lam_viec_id);
            $stmt_kg->execute();
            $stmt_kg->close();

            // Cập nhật trạng thái ca làm việc thành 'da_huy' thay vì xóa
            $sql_clv = "UPDATE calamviec SET trang_thai = 'da_huy' WHERE ca_lam_viec_id = ?";
            $stmt_clv = $con->prepare($sql_clv);
            $stmt_clv->bind_param("i", $ca_lam_viec_id);
            $stmt_clv->execute();
            $stmt_clv->close();

            $con->commit();
            $p->dongketnoi($con);
            return true;
        } catch (Throwable $e) {
            $con->rollback();
            $p->dongketnoi($con);
            return false;
        }
    }
    // Lấy danh sách dịch vụ chờ thực hiện cho bác sĩ CLS
    public function get_chitietdichvu_cho_thuc_hien() {
        $sql = "SELECT ctdv.*, dv.ten_dich_vu, bn.ma_benh_nhan, nd.ho_ten as ten_benh_nhan, hs.ngay_kham, hs.ho_so_id 
                FROM chitietdichvu ctdv
                JOIN dichvu dv ON ctdv.dich_vu_id = dv.dich_vu_id
                JOIN hosobenhan hs ON ctdv.ho_so_id = hs.ho_so_id
                JOIN benhnhan bn ON hs.benh_nhan_id = bn.benh_nhan_id
                JOIN nguoidung nd ON bn.nguoi_dung_id = nd.nguoi_dung_id
                WHERE ctdv.trang_thai_thuc_hien = 'cho_thuc_hien'";
        
    }

    // Cập nhật kết quả và file PDF vào bảng chitietdichvu
    public function update_ketqua_chitietdichvu($chi_tiet_dv_id, $ket_qua, $file_pdf_path) {
        $sql = "UPDATE chitietdichvu 
                SET ket_qua_thuc_hien = '$ket_qua', 
                    file_ket_qua = '$file_pdf_path', 
                    trang_thai_thuc_hien = 'da_hoan_thanh' 
                WHERE chi_tiet_dv_id = '$chi_tiet_dv_id'";
        // return mysqli_query($this->conn, $sql);
    }
    public function get_danhsachkhoa() {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");
        $sql = "SELECT * FROM khoa ORDER BY khoa_id ASC";
        $rs = $con->query($sql);
        $p->dongketnoi($con);
        return $rs;
    }

    public function tinh_muc_huong_bhyt($ma_bhyt) {
        if (empty(trim($ma_bhyt))) return 0.0; 
        
        $prefix = strtoupper(substr(trim($ma_bhyt), 0, 2));
        switch ($prefix) {
            case 'DN':
            case 'HC':
            case 'HS':
            case 'SV':
                return 0.80; 
            case 'HT':
                return 0.95; 
            case 'TE':
                return 1.00; 
            default:
                return 0.00; 
        }
    }
    private function get_lich_kham_goc($con, $lich_kham_id) {
        return (int)$lich_kham_id;
    }
    public function get_khoa_by_id($khoa_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return false;
        $con->set_charset("utf8mb4");

        $khoa_id = (int)$khoa_id;
        $sql = "SELECT khoa_id, ma_khoa, ten_khoa, mo_ta FROM khoa WHERE khoa_id = ? LIMIT 1";
        $stmt = $con->prepare($sql);
        if (!$stmt) {
            $p->dongketnoi($con);
            return false;
        }
        $stmt->bind_param("i", $khoa_id);
        $stmt->execute();
        $rs = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $p->dongketnoi($con);
        return $rs;
    }

    public function insert_khoa($ma_khoa, $ten_khoa, $mo_ta = null) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return "LOI_KET_NOI";
        $con->set_charset("utf8mb4");

        $ma_khoa = strtoupper(trim($ma_khoa));
        $ten_khoa = trim($ten_khoa);
        $mo_ta = ($mo_ta !== null && trim($mo_ta) !== '') ? trim($mo_ta) : null;

        if ($ma_khoa === '' || $ten_khoa === '') {
            $p->dongketnoi($con);
            return "THIEU_DU_LIEU";
        }

        // Kiểm tra trùng mã khoa
        $sql_chk = "SELECT khoa_id FROM khoa WHERE ma_khoa = ? LIMIT 1";
        $stmt_c = $con->prepare($sql_chk);
        if ($stmt_c) {
            $stmt_c->bind_param("s", $ma_khoa);
            $stmt_c->execute();
            if ($stmt_c->get_result()->num_rows > 0) {
                $stmt_c->close();
                $p->dongketnoi($con);
                return "TRUNG_MA_KHOA";
            }
            $stmt_c->close();
        }

        $sql = "INSERT INTO khoa (ma_khoa, ten_khoa, mo_ta) VALUES (?, ?, ?)";
        $stmt = $con->prepare($sql);
        if (!$stmt) {
            $p->dongketnoi($con);
            return false;
        }
        $stmt->bind_param("sss", $ma_khoa, $ten_khoa, $mo_ta);
        $res = $stmt->execute();
        $stmt->close();
        $p->dongketnoi($con);
        return $res;
    }

    public function update_khoa($khoa_id, $ma_khoa, $ten_khoa, $mo_ta = null) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return "LOI_KET_NOI";
        $con->set_charset("utf8mb4");

        $khoa_id = (int)$khoa_id;
        $ma_khoa = strtoupper(trim($ma_khoa));
        $ten_khoa = trim($ten_khoa);
        $mo_ta = ($mo_ta !== null && trim($mo_ta) !== '') ? trim($mo_ta) : null;

        if ($khoa_id <= 0 || $ma_khoa === '' || $ten_khoa === '') {
            $p->dongketnoi($con);
            return "THIEU_DU_LIEU";
        }

        // Kiểm tra trùng mã khoa với bản ghi khác
        $sql_chk = "SELECT khoa_id FROM khoa WHERE ma_khoa = ? AND khoa_id != ? LIMIT 1";
        $stmt_c = $con->prepare($sql_chk);
        if ($stmt_c) {
            $stmt_c->bind_param("si", $ma_khoa, $khoa_id);
            $stmt_c->execute();
            if ($stmt_c->get_result()->num_rows > 0) {
                $stmt_c->close();
                $p->dongketnoi($con);
                return "TRUNG_MA_KHOA";
            }
            $stmt_c->close();
        }

        $sql = "UPDATE khoa SET ma_khoa = ?, ten_khoa = ?, mo_ta = ? WHERE khoa_id = ?";
        $stmt = $con->prepare($sql);
        if (!$stmt) {
            $p->dongketnoi($con);
            return false;
        }
        $stmt->bind_param("sssi", $ma_khoa, $ten_khoa, $mo_ta, $khoa_id);
        $res = $stmt->execute();
        $stmt->close();
        $p->dongketnoi($con);
        return $res;
    }

    public function delete_khoa($khoa_id) {
        $p = new Ketnoi();
        $con = $p->ketnoi();
        if (!$con) return "LOI_KET_NOI";
        $con->set_charset("utf8mb4");

        $khoa_id = (int)$khoa_id;
        if ($khoa_id <= 0) {
            $p->dongketnoi($con);
            return false;
        }

        // Kiểm tra xem có bác sĩ nào đang dùng khoa này không
        $sql_chk = "SELECT COUNT(*) AS tong FROM bacsi WHERE khoa_id = ?";
        $stmt_c = $con->prepare($sql_chk);
        if ($stmt_c) {
            $stmt_c->bind_param("i", $khoa_id);
            $stmt_c->execute();
            $row_c = $stmt_c->get_result()->fetch_assoc();
            $stmt_c->close();

            if ((int)($row_c['tong'] ?? 0) > 0) {
                $p->dongketnoi($con);
                return "DANG_SU_DUNG";
            }
        }

        try {
            $sql = "DELETE FROM khoa WHERE khoa_id = ?";
            $stmt = $con->prepare($sql);
            if (!$stmt) {
                $p->dongketnoi($con);
                return false;
            }
            $stmt->bind_param("i", $khoa_id);
            $res = $stmt->execute();
            $stmt->close();
            $p->dongketnoi($con);
            return $res;
        } catch (Throwable $e) {
            $p->dongketnoi($con);
            return "LOI_RANG_BUOC";
        }
    }

}
?>