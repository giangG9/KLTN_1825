<?php
//include_once("model/m_qlphkh.php");//
include_once(__DIR__ . "/../model/m_qlphkh.php");
class C_qlphkh {
   
   public function dangnhap($tendn = null, $mk = null) {
        return (new M_qlphkh())->dangnhap($tendn, $mk);
    }
    public function get_dangnhap($tendn, $mk) {
        $p = new M_qlphkh();
        return $p->dangnhap($tendn, $mk);
    }

    public function get_bacsi($nguoi_dung_id) { return (new M_qlphkh())->get_bacsi_by_user($nguoi_dung_id); }
    public function get_nhanvien($nguoi_dung_id) { return (new M_qlphkh())->get_nhanvien_by_user($nguoi_dung_id); }
    public function get_benhnhan($nguoi_dung_id) { return (new M_qlphkh())->get_benhnhan_by_user($nguoi_dung_id); }
    public function get_ds_taikhoan() { return (new M_qlphkh())->get_danhsachtaikhoan(); }
    public function them_taikhoan($h,$e,$m,$v,$s,$g,$c,$khoa_id = 1) { 
        return (new M_qlphkh())->insert_taikhoan($h,$e,$m,$v,$s,$g,$c,$khoa_id); 
    }
    public function sua_taikhoan($id, $h, $e, $v, $s, $g, $c, $tt, $khoa_id) { 
        return (new M_qlphkh())->update_taikhoan($id, $h, $e, $v, $s, $g, $c, $tt, $khoa_id); 
    }
    public function xoa_taikhoan($id) { return (new M_qlphkh())->delete_taikhoan($id); }

    public function get_ds_nhanvien() { return (new M_qlphkh())->get_danhsachnhanvien(); }
    public function get_ds_tk_chuacohn() { return (new M_qlphkh())->get_danhsachtaikhoan_chuacohn(); }
    public function them_nhanvien($u,$m,$c,$n,$t) { return (new M_qlphkh())->insert_nhanvien($u,$m,$c,$n,$t); }
    public function get_ds_benhnhan() { return (new M_qlphkh())->get_danhsachbenhnhan(); }
    public function get_ds_tk_chuacobn() { return (new M_qlphkh())->get_danhsachtaikhoan_chuacobn(); }
    public function them_benhnhan($u,$m,$n,$d,$t) { return (new M_qlphkh())->insert_benhnhan($u,$m,$n,$d,$t); }
    public function get_ds_lichkham() { return (new M_qlphkh())->get_danhsachlichkham(); }
    public function capnhat_trangthailichkham($i,$t) { return (new M_qlphkh())->update_trangthailichkham($i,$t); }
    public function get_ds_calamviec($b) { return (new M_qlphkh())->get_calamviec_by_bacsi($b); }
    public function them_calamviec($b,$n,$c,$gb,$gk,$g) { return (new M_qlphkh())->insert_calamviec($b,$n,$c,$gb,$gk,$g); }
    
    public function get_ds_bacsi_datlich() { return (new M_qlphkh())->get_danhsachbacsi_datlich(); }
    public function get_ds_bacsi_theo_ngay($ngay_kham) { return (new M_qlphkh())->get_ds_bacsi_theo_ngay($ngay_kham); }
    
    public function get_ds_khunggio($b,$n) { return (new M_qlphkh())->get_khunggiotrong_by_bacsi($b,$n); }
    public function dat_lich_kham($bn,$bs,$ca,$kg,$ngay,$lydo) { return (new M_qlphkh())->insert_lichkham($bn,$bs,$ca,$kg,$ngay,$lydo); }

    public function get_ds_calamviec_choduyet() { return (new M_qlphkh())->get_calamviec_choduyet(); }
    public function duyet_lichlamviec($ca_id) { return (new M_qlphkh())->duyet_calamviec($ca_id); }

    public function dangky_benhnhan($h, $e, $m, $s, $g, $c, $n, $d, $bh) { 
        return (new M_qlphkh())->insert_dangky_benhnhan($h, $e, $m, $s, $g, $c, $n, $d, $bh); 
    }

    public function get_ds_thuoc() { return (new M_qlphkh())->get_danhsachthuoc(); }
    public function them_thuoc($t,$d,$g,$s,$c) { return (new M_qlphkh())->insert_thuoc($t,$d,$g,$s,$c); }
    
    public function sua_thuoc($id, $t, $d, $g, $s, $c) { return (new M_qlphkh())->update_thuoc($id, $t, $d, $g, $s, $c); }
    public function xoa_thuoc($id) { return (new M_qlphkh())->delete_thuoc($id); }

    public function get_ds_hosobenhan() { return (new M_qlphkh())->get_danhsachhosobenhan(); }
    public function get_ds_maugiaykham() { return (new M_qlphkh())->get_danhsachmaugiaykham(); }
    public function them_maugiaykham($t,$l,$n) { return (new M_qlphkh())->insert_maugiaykham($t,$l,$n); }
    public function get_ds_hoadon() { return (new M_qlphkh())->get_danhsachhoadon(); }
    public function thanhtoan_hoadon($id,$hinhthuc) { return (new M_qlphkh())->capnhat_thanhtoan_hoadon($id,$hinhthuc); }
    public function get_lichkham_bacsi($bs_id) { return (new M_qlphkh())->get_lichkham_by_bacsi($bs_id); }
   public function khambenh($lk, $bn, $bs, $cd, $tc, $kl, $dang_chuyen_tuyen = false) {
        return (new M_qlphkh())->khambenh_chandoan($lk, $bn, $bs, $cd, $tc, $kl, $dang_chuyen_tuyen);
    }
    public function get_lichsu_benhnhan($bn_id) { return (new M_qlphkh())->get_lichsu_by_benhnhan($bn_id); }
    public function get_thongbao($u_id) { return (new M_qlphkh())->get_thongbao_by_user($u_id); }
    public function get_hoadon_benhnhan($bn_id) { return (new M_qlphkh())->get_hoadon_by_benhnhan($bn_id); }

    public function get_ds_thuoc_kendon() { 
        return (new M_qlphkh())->get_thuoc_kendon(); 
    }

    public function ke_don_thuoc($ho_so_id, $ghi_chu, $danh_sach_thuoc) { 
        return (new M_qlphkh())->insert_donthuoc($ho_so_id, $ghi_chu, $danh_sach_thuoc); 
    }
    public function get_ds_donthuoc() { 
        return (new M_qlphkh())->get_danhsachdonthuoc_bacsi(); 
    }
    public function chon_hinhthuc_thanhtoan($hoa_don_id, $hinh_thuc) { 
        return (new M_qlphkh())->benhnhan_chon_hinhthuc_thanhtoan($hoa_don_id, $hinh_thuc); 
    }

    public function xacnhan_thanhtoan_thungan($hoa_don_id) { 
        return (new M_qlphkh())->thungan_xacnhan_thanhtoan($hoa_don_id); 
    }
    public function get_chitiet_lichsu($lich_kham_id) { 
        return (new M_qlphkh())->get_chitiet_lichsu_benhnhan($lich_kham_id); 
    }
    public function get_ds_hoso_chua_kedon($bac_si_id) {
        return (new M_qlphkh())->get_hosobenhan_chua_kedon_by_bacsi($bac_si_id);
    }
    
    public function chuyen_tuyen_kham($lich_kham_id, $ho_so_id, $bac_si_nhan_id, $ly_do_chuyen) {
        return (new M_qlphkh())->chuyen_chuyen_khoa($lich_kham_id, $ho_so_id, $bac_si_nhan_id, $ly_do_chuyen);
    }
    public function check_khunggio_da_dat($bs, $ngay, $gio) { 
        return (new M_qlphkh())->check_khunggio_da_dat($bs, $ngay, $gio); 
    }
    public function capnhat_thongtin_canhan($nguoi_dung_id, $vai_tro, $data) {
        return (new M_qlphkh())->capnhat_thongtin_canhan($nguoi_dung_id, $vai_tro, $data);
    }
    // Lấy danh sách toàn bộ tài khoản/người dùng
    public function get_danhsachtaikhoan() {
        return (new M_qlphkh())->get_danhsachtaikhoan();
    }

    

    public function get_bacsi_by_user($nguoi_dung_id) {
        return (new M_qlphkh())->get_bacsi_by_user($nguoi_dung_id);
    }

    // Lấy thông tin chi tiết bệnh nhân theo user id
    public function get_benhnhan_by_user($nguoi_dung_id) {
        return (new M_qlphkh())->get_benhnhan_by_user($nguoi_dung_id);
    }
    public function get_danhsachbacsi_trangchu() {
        return (new M_qlphkh())->get_danhsachbacsi_trangchu();
    }
    public function sua_nhanvien($nhan_vien_id, $ma_nhan_vien, $chuc_vu, $ngay_vao_lam, $trang_thai_nv) {
    return (new M_qlphkh())->sua_nhanvien($nhan_vien_id, $ma_nhan_vien, $chuc_vu, $ngay_vao_lam, $trang_thai_nv);
    }

    public function xoa_nhanvien($nhan_vien_id) {
        return (new M_qlphkh())->xoa_nhanvien($nhan_vien_id);
    }
    public function get_lichsu_kham_benh_chi_tiet($benh_nhan_id) { 
        return (new M_qlphkh())->get_lichsu_kham_benh_chi_tiet($benh_nhan_id); 
    }
    public function get_thuoc_theo_hoso($ho_so_id) { 
        return (new M_qlphkh())->get_thuoc_theo_hoso($ho_so_id); 
    }
    public function get_danhsachdichvu() { 
        return (new M_qlphkh())->get_danhsachdichvu(); 
    }

    public function insert_chidinh_dichvu($ho_so_id, $danh_sach_dich_vu) { 
        return (new M_qlphkh())->insert_chidinh_dichvu($ho_so_id, $danh_sach_dich_vu); 
    }
    public function get_lichkham_dangcho_by_bacsi($bac_si_id) {
        return (new M_qlphkh())->get_lichkham_dangcho_by_bacsi($bac_si_id);
    }
    public function tao_hoso_tam_cho_chidinh($lich_kham_id, $benh_nhan_id, $bac_si_id) {
        $m = new M_qlphkh();
        return $m->tao_hoso_tam_cho_chidinh($lich_kham_id, $benh_nhan_id, $bac_si_id);
    }
    public function huy_calamviec($ca_id) { 
        return (new M_qlphkh())->huy_calamviec($ca_id); 
    }
    // Lấy danh sách các dịch vụ cận lâm sàng đang chờ thực hiện
    public function get_ds_chitietdichvu_cho() {
        return (new M_qlphkh())->get_chitietdichvu_cho_thuc_hien();
    }

    // Cập nhật kết quả cận lâm sàng và đường dẫn file PDF
    public function capnhat_ketqua_cls($chi_tiet_dv_id, $ket_qua, $file_pdf_path) {
        return (new M_qlphkh())->update_ketqua_chitietdichvu($chi_tiet_dv_id, $ket_qua, $file_pdf_path);
    }
    public function get_ds_khoa() {
        return (new M_qlphkh())->get_danhsachkhoa();
    }
  
    public function tinh_muc_huong_bhyt($ma_bhyt) {
        return (new M_qlphkh())->tinh_muc_huong_bhyt($ma_bhyt);
    }
    public function them_khoa($ma_khoa, $ten_khoa, $mo_ta = null) {
        return (new M_qlphkh())->insert_khoa($ma_khoa, $ten_khoa, $mo_ta);
    }

    public function sua_khoa($khoa_id, $ma_khoa, $ten_khoa, $mo_ta = null) {
        return (new M_qlphkh())->update_khoa($khoa_id, $ma_khoa, $ten_khoa, $mo_ta);
    }
    

    public function get_chitiet_khoa($khoa_id) {
        return (new M_qlphkh())->get_khoa_by_id($khoa_id);
    }

    public function xoa_khoa($khoa_id) {
        return (new M_qlphkh())->delete_khoa($khoa_id);
    }
    


}
?>