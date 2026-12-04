-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 04, 2026 lúc 06:08 AM
-- Phiên bản máy phục vụ: 10.11.16-MariaDB
-- Phiên bản PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `qlphongkham1`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bacsi`
--

CREATE TABLE `bacsi` (
  `bac_si_id` int(11) NOT NULL,
  `nguoi_dung_id` int(11) NOT NULL,
  `khoa_id` int(11) NOT NULL,
  `ma_bac_si` varchar(20) DEFAULT NULL,
  `ngay_sinh` date DEFAULT NULL,
  `dia_chi` varchar(255) DEFAULT NULL,
  `hinh_anh` varchar(255) DEFAULT NULL,
  `kinh_nghiem` int(11) DEFAULT 0,
  `hoc_vi` varchar(100) DEFAULT NULL,
  `gia_kham` decimal(12,2) DEFAULT 150000.00,
  `trang_thai_bs` enum('dang_lam','nghi_viec') DEFAULT 'dang_lam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `bacsi`
--

INSERT INTO `bacsi` (`bac_si_id`, `nguoi_dung_id`, `khoa_id`, `ma_bac_si`, `ngay_sinh`, `dia_chi`, `hinh_anh`, `kinh_nghiem`, `hoc_vi`, `gia_kham`, `trang_thai_bs`) VALUES
(1, 2, 1, 'BS001', '1985-05-15', 'Hà Nội', 'image/1794381957_2.jpg', 10, 'Thạc sĩ', 200000.00, 'dang_lam'),
(2, 6, 3, 'BS0006', NULL, '', 'image/1794382079_4.jpg', 10, 'tiến sĩ', 150000.00, 'dang_lam'),
(3, 11, 2, 'BS0011', '1985-11-07', 'Hà Nội', 'image/1794381982_3.jpg', 4, 'Thạc sĩ', 150000.00, 'dang_lam'),
(5, 13, 4, 'BS0013', '1996-11-09', 'binh định', NULL, 0, NULL, 150000.00, 'dang_lam'),
(6, 16, 5, 'BS0016', NULL, NULL, NULL, 0, NULL, 150000.00, 'dang_lam');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `benhnhan`
--

CREATE TABLE `benhnhan` (
  `benh_nhan_id` int(11) NOT NULL,
  `nguoi_dung_id` int(11) NOT NULL,
  `ma_benh_nhan` varchar(20) NOT NULL,
  `ngay_sinh` date DEFAULT NULL,
  `dia_chi` varchar(255) DEFAULT NULL,
  `trang_thai_bn` enum('hoat_dong','ngung_hoat_dong') DEFAULT 'hoat_dong',
  `ma_bhyt` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `benhnhan`
--

INSERT INTO `benhnhan` (`benh_nhan_id`, `nguoi_dung_id`, `ma_benh_nhan`, `ngay_sinh`, `dia_chi`, `trang_thai_bn`, `ma_bhyt`) VALUES
(1, 4, 'BN001', '1995-08-20', 'TP. Hồ Chí Minh', 'hoat_dong', 'DN4790120300001'),
(2, 8, 'BN0008', '2026-10-28', '4/7/1 đường số 3 khu phố 5 Phường Hiệp Bình Phước TP.HCM', 'hoat_dong', 'TE1790120300002'),
(3, 9, 'BN0009', '2003-10-16', 'etrhytjyk', 'hoat_dong', 'HT3790120300005'),
(5, 14, 'BN0014', '2026-11-12', 'Hà Nội', 'hoat_dong', 'HC4790120300004'),
(6, 15, 'BN0015', '2000-11-27', '4/7/1 đường số 3 khu phố 5 Phường Hiệp Bình Phước TP.HCM', 'hoat_dong', ''),
(7, 19, 'BN0019', '2026-12-05', '4/7/1 đường số 3 khu phố 5 Phường Hiệp Bình Phước TP.HCM', 'hoat_dong', 'TE1790120300069');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `calamviec`
--

CREATE TABLE `calamviec` (
  `ca_lam_viec_id` int(11) NOT NULL,
  `bac_si_id` int(11) NOT NULL,
  `ngay_lam_viec` date NOT NULL,
  `ca_lam_viec` enum('A','B','C') NOT NULL,
  `gio_bat_dau` time NOT NULL,
  `gio_ket_thuc` time NOT NULL,
  `trang_thai` varchar(50) DEFAULT 'cho_duyet',
  `ghi_chu` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `calamviec`
--

INSERT INTO `calamviec` (`ca_lam_viec_id`, `bac_si_id`, `ngay_lam_viec`, `ca_lam_viec`, `gio_bat_dau`, `gio_ket_thuc`, `trang_thai`, `ghi_chu`) VALUES
(1, 1, '2026-10-29', 'A', '08:00:00', '17:00:00', 'mo', '101'),
(2, 1, '2026-10-30', 'B', '13:00:00', '17:00:00', 'mo', '102'),
(3, 1, '2026-10-29', 'A', '08:00:00', '12:00:00', 'mo', '123'),
(4, 1, '2026-10-30', 'C', '17:30:00', '20:30:00', 'mo', '111'),
(5, 1, '2026-10-31', '', '08:09:00', '17:00:00', 'mo', '111'),
(9, 2, '2026-10-31', '', '09:09:00', '10:00:00', 'mo', ''),
(10, 1, '2026-11-04', '', '08:50:00', '00:00:00', 'mo', ''),
(11, 1, '2026-11-05', '', '09:00:00', '17:00:00', 'mo', ''),
(12, 1, '2026-11-06', '', '14:00:00', '16:30:00', 'mo', 'dừghj'),
(13, 1, '2026-11-07', '', '08:30:00', '11:30:00', 'mo', ''),
(14, 3, '2026-11-07', '', '14:00:00', '16:30:00', 'mo', ''),
(15, 1, '2026-11-07', '', '08:30:00', '11:30:00', 'mo', ''),
(16, 1, '2026-11-08', '', '14:00:00', '16:30:00', 'mo', ''),
(17, 1, '2026-11-09', '', '08:30:00', '11:30:00', 'mo', ''),
(18, 1, '2026-11-10', '', '14:00:00', '16:30:00', 'mo', ''),
(19, 3, '2026-11-08', '', '08:30:00', '11:30:00', 'mo', ''),
(20, 3, '2026-11-09', '', '14:00:00', '16:30:00', 'mo', ''),
(21, 3, '2026-11-11', '', '14:00:00', '16:30:00', 'mo', ''),
(23, 3, '2026-11-18', '', '08:30:00', '11:30:00', 'mo', ''),
(28, 1, '2026-11-21', '', '14:00:00', '16:30:00', 'da_huy', ''),
(29, 1, '2026-11-24', '', '14:00:00', '16:30:00', 'da_huy', '3444444'),
(30, 1, '2026-11-28', '', '08:30:00', '11:30:00', 'mo', ''),
(31, 1, '2026-11-21', '', '08:30:00', '11:30:00', 'mo', ''),
(32, 1, '2026-11-22', '', '14:00:00', '16:30:00', 'mo', ''),
(33, 1, '2026-11-23', '', '08:30:00', '11:30:00', 'mo', ''),
(34, 3, '2026-11-21', '', '08:30:00', '11:30:00', 'mo', ''),
(35, 3, '2026-11-23', '', '14:00:00', '16:30:00', 'mo', ''),
(36, 1, '2026-11-27', '', '14:00:00', '16:30:00', 'mo', '111'),
(37, 6, '2026-12-01', '', '08:30:00', '11:30:00', 'mo', '111'),
(38, 6, '2026-12-02', '', '08:30:00', '11:30:00', 'da_huy', 'dừghj'),
(39, 6, '2026-12-02', '', '14:00:00', '16:30:00', 'mo', 'dừghj'),
(40, 1, '2026-12-01', '', '08:30:00', '11:30:00', 'mo', 'tfhgj'),
(41, 1, '2026-12-01', '', '14:00:00', '16:30:00', 'mo', 'tfhgj'),
(42, 1, '2026-12-03', '', '14:00:00', '16:30:00', 'mo', 'test'),
(43, 1, '2026-12-04', '', '14:00:00', '16:30:00', 'mo', '111'),
(44, 2, '2026-12-04', '', '08:30:00', '11:30:00', 'mo', ''),
(45, 2, '2026-12-04', '', '14:00:00', '16:30:00', 'mo', ''),
(46, 2, '2026-12-05', '', '14:00:00', '16:30:00', 'mo', ''),
(47, 1, '2026-12-06', '', '08:30:00', '11:30:00', 'mo', 'test'),
(48, 1, '2026-12-06', '', '14:00:00', '16:30:00', 'mo', 'test');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietdichvu`
--

CREATE TABLE `chitietdichvu` (
  `chi_tiet_dv_id` int(11) NOT NULL,
  `ho_so_id` int(11) NOT NULL,
  `dich_vu_id` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL DEFAULT 1,
  `don_gia` decimal(12,2) NOT NULL,
  `ket_qua_thuc_hien` text DEFAULT NULL,
  `file_ket_qua` varchar(255) DEFAULT NULL,
  `trang_thai_thuc_hien` enum('cho_thuc_hien','da_hoan_thanh') DEFAULT 'cho_thuc_hien'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chitietdichvu`
--

INSERT INTO `chitietdichvu` (`chi_tiet_dv_id`, `ho_so_id`, `dich_vu_id`, `so_luong`, `don_gia`, `ket_qua_thuc_hien`, `file_ket_qua`, `trang_thai_thuc_hien`) VALUES
(14, 25, 4, 1, 300000.00, 'SINH HIỆU: Mạch: 99 l/p, Huyết áp: 120/80 mmHg, SpO2: 98%, Chiều cao: 198 cm, Cân nặng: 69 kg. | TIỀN SỬ DỊ ỨNG: Không | BỆNH KẾT HỢP: Không | THUỐC CHỐNG ĐÔNG: Không | KỸ THUẬT: Xét nghiệm / Nội soi tiêu chuẩn | VÔ CẢM: Không / Gây tê tại chỗ | TÌNH TRẠNG SAU: Cần theo dõi thêm. GHI CHÚ CHI TIẾT: stdgyhf', 'uploads/pdf/PhieuCLS_14_1794367262.html', 'da_hoan_thanh'),
(15, 25, 3, 1, 80000.00, 'SINH HIỆU: Mạch: 99 l/p, Huyết áp: 120/80 mmHg, SpO2: 98%, Chiều cao: 198 cm, Cân nặng: 69 kg. | TIỀN SỬ DỊ ỨNG: Có | BỆNH KẾT HỢP: Không | THUỐC CHỐNG ĐÔNG: Có | KỸ THUẬT: Xét nghiệm / Nội soi tiêu chuẩn | VÔ CẢM: Không / Gây tê tại chỗ | TÌNH TRẠNG SAU: Bất thường nhẹ. GHI CHÚ CHI TIẾT: XZCvx', 'uploads/pdf/PhieuCLS_15_1794367550.html', 'da_hoan_thanh'),
(16, 25, 2, 1, 120000.00, NULL, NULL, 'cho_thuc_hien'),
(17, 25, 2, 1, 120000.00, 'SINH HIỆU: Mạch: 99 l/p, Huyết áp: 120/80 mmHg, SpO2: 98%, Chiều cao: 198 cm, Cân nặng: 69 kg. | TIỀN SỬ DỊ ỨNG: Không | BỆNH KẾT HỢP: Không | THUỐC CHỐNG ĐÔNG: Không | KỸ THUẬT: Xét nghiệm / Nội soi tiêu chuẩn | VÔ CẢM: Không / Gây tê tại chỗ | TÌNH TRẠNG SAU: An toàn. GHI CHÚ CHI TIẾT: [[[', 'uploads/pdf/PhieuCLS_17_1794368496.html', 'da_hoan_thanh'),
(18, 26, 10, 1, 130000.00, NULL, NULL, 'cho_thuc_hien'),
(19, 26, 9, 1, 150000.00, NULL, NULL, 'cho_thuc_hien'),
(20, 26, 8, 1, 60000.00, NULL, NULL, 'cho_thuc_hien'),
(21, 26, 7, 1, 180000.00, NULL, NULL, 'cho_thuc_hien'),
(22, 26, 6, 1, 250000.00, NULL, NULL, 'cho_thuc_hien'),
(23, 26, 5, 1, 100000.00, NULL, NULL, 'cho_thuc_hien'),
(24, 26, 4, 1, 300000.00, NULL, NULL, 'cho_thuc_hien'),
(25, 26, 3, 1, 80000.00, NULL, NULL, 'cho_thuc_hien'),
(26, 26, 2, 1, 120000.00, NULL, NULL, 'cho_thuc_hien'),
(27, 26, 1, 1, 150000.00, NULL, NULL, 'cho_thuc_hien'),
(28, 27, 3, 1, 80000.00, 'SINH HIỆU: Mạch: 99 l/p, Huyết áp: 80/120 mmHg, SpO2: 98%, Chiều cao: 198 cm, Cân nặng: 80 kg. | TIỀN SỬ DỊ ỨNG: Có | BỆNH KẾT HỢP: Không | THUỐC CHỐNG ĐÔNG: Có | KỸ THUẬT: Xét nghiệm | VÔ CẢM: Không  | TÌNH TRẠNG SAU: An toàn. GHI CHÚ CHI TIẾT: hihi', 'uploads/pdf/PhieuCLS_28_1795141254.html', 'da_hoan_thanh'),
(29, 28, 3, 1, 80000.00, 'SINH HIỆU: Mạch: 99 l/p, Huyết áp: 80/120 mmHg, SpO2: 98%, Chiều cao: 198 cm, Cân nặng: 80 kg. | TIỀN SỬ DỊ ỨNG: Không | BỆNH KẾT HỢP: Không | THUỐC CHỐNG ĐÔNG: Có | KỸ THUẬT: Xét nghiệm  | VÔ CẢM: có | TÌNH TRẠNG SAU: An toàn. GHI CHÚ CHI TIẾT: 555', 'uploads/pdf/PhieuCLS_29_1795628684.html', 'da_hoan_thanh'),
(30, 29, 3, 1, 80000.00, 'SINH HIỆU: Mạch: 99 l/p, Huyết áp: 120/80 mmHg, SpO2: 98%, Chiều cao: 100 cm, Cân nặng: 20 kg. | TIỀN SỬ DỊ ỨNG: Có | BỆNH KẾT HỢP: Không | THUỐC CHỐNG ĐÔNG: Không | KỸ THUẬT: Xét nghiệm | VÔ CẢM: Không  | TÌNH TRẠNG SAU: An toàn. GHI CHÚ CHI TIẾT: ổn định', 'uploads/pdf/PhieuCLS_30_1795629219.html', 'da_hoan_thanh'),
(31, 32, 5, 1, 100000.00, 'SINH HIỆU: Mạch: 45 l/p, Huyết áp: 55/120 mmHg, SpO2: 98%, Chiều cao: 198 cm, Cân nặng: 80 kg. | TIỀN SỬ DỊ ỨNG: Có | BỆNH KẾT HỢP: Không | THUỐC CHỐNG ĐÔNG: Không | KỸ THUẬT: Xét nghiệm / Nội soi tiêu chuẩn | VÔ CẢM: Không / Gây tê tại chỗ | TÌNH TRẠNG SAU: An toàn. GHI CHÚ CHI TIẾT: \r\n\r\n\r\n\r\n\r\ndgf', 'uploads/pdf/PhieuCLS_31_1795631604.html', 'da_hoan_thanh'),
(32, 32, 3, 1, 80000.00, 'SINH HIỆU: Mạch: 45 l/p, Huyết áp: 55/120 mmHg, SpO2: 98%, Chiều cao: 198 cm, Cân nặng: 80 kg. | TIỀN SỬ DỊ ỨNG: Có | BỆNH KẾT HỢP: Không | THUỐC CHỐNG ĐÔNG: Không | KỸ THUẬT: Xét nghiệm / Nội soi tiêu chuẩn | VÔ CẢM: Không / Gây tê tại chỗ | TÌNH TRẠNG SAU: An toàn. GHI CHÚ CHI TIẾT: dsfzdvxbg', 'uploads/pdf/PhieuCLS_32_1795631622.html', 'da_hoan_thanh'),
(33, 35, 8, 1, 60000.00, 'TỔNG PHÂN TÍCH NƯỚC TIỂU: Glucose NT: NỎM mg/dL, Bilirubin: NEL mg/dL, Ketone: 5MG/ mg/dL, SG: 1.0, Blood: 25/ul Ery/uL, pH: 10, Protein: 25 md/dl mg/dL, Urobilinogen: NỎM mg/dL, Nitrite: NEG mg/dL, Leukocytes: 120/ul Leu/ul', 'uploads/pdf/PhieuCLS_33_1795663879.html', 'da_hoan_thanh'),
(34, 35, 3, 1, 80000.00, 'CHỈ SỐ XN: Glucose:  mmol/L, Glucose:  mg/dL, Ure:  mmol/L, Ure:  mg/dL, Creatinine:  umol/L, Creatinine:  mg/dL, eGFR (CKD-EPI 2021):  mL/phút, Cholesterol:  mmol/L, Cholesterol:  mg/dL, HDL Cholesterol:  mmol/L, HDL Cholesterol:  mg/dL, Non - HDL Cholesterol:  mmol/L, Non - HDL Cholesterol:  mg/dL, LDL Cholesterol:  mmol/L, LDL Cholesterol:  mg/dL, Natri:  mmol/L, Kali:  mmol/L, Định lượng Clo:  mmol/L, Calci ion hoá:  mmol/L | SINH HIỆU: Mạch: 45 l/p, Huyết áp: 80/120 mmHg, SpO2: 98%, Chiều cao: 100 cm, Cân nặng: 80 kg. | TIỀN SỬ DỊ ỨNG: Có | BỆNH KẾT HỢP: Không | THUỐC CHỐNG ĐÔNG: Không | KỸ THUẬT: Xét nghiệm / Nội soi tiêu chuẩn | VÔ CẢM: Không / Gây tê tại chỗ | TÌNH TRẠNG SAU: An toàn. GHI CHÚ CHI TIẾT: 44', 'uploads/pdf/PhieuCLS_34_1795663930.html', 'da_hoan_thanh'),
(35, 37, 3, 1, 80000.00, 'CHỈ SỐ XN: Glucose:  mmol/L, Glucose:  mg/dL, Ure:  mmol/L, Ure:  mg/dL, Creatinine:  umol/L, Creatinine:  mg/dL, eGFR (CKD-EPI 2021):  mL/phút, Cholesterol:  mmol/L, Cholesterol:  mg/dL, HDL Cholesterol:  mmol/L, HDL Cholesterol:  mg/dL, Non - HDL Cholesterol:  mmol/L, Non - HDL Cholesterol:  mg/dL, LDL Cholesterol:  mmol/L, LDL Cholesterol:  mg/dL, Natri:  mmol/L, Kali:  mmol/L, Định lượng Clo:  mmol/L, Calci ion hoá:  mmol/L | SINH HIỆU: Mạch: 99 l/p, Huyết áp: 120/80 mmHg, SpO2: 98%, Chiều cao: 100 cm, Cân nặng: 20 kg. | TIỀN SỬ DỊ ỨNG: Không | BỆNH KẾT HỢP: Không | THUỐC CHỐNG ĐÔNG: Không | KỸ THUẬT: Xét nghiệm | VÔ CẢM: Không  | TÌNH TRẠNG SAU: An toàn. GHI CHÚ CHI TIẾT: test', 'uploads/pdf/PhieuCLS_35_1795720100.html', 'da_hoan_thanh'),
(36, 44, 3, 1, 80000.00, 'CHỈ SỐ XN: Glucose:  mmol/L, Glucose:  mg/dL, Ure:  mmol/L, Ure:  mg/dL, Creatinine:  umol/L, Creatinine:  mg/dL, eGFR (CKD-EPI 2021):  mL/phút, Cholesterol:  mmol/L, Cholesterol:  mg/dL, HDL Cholesterol:  mmol/L, HDL Cholesterol:  mg/dL, Non - HDL Cholesterol:  mmol/L, Non - HDL Cholesterol:  mg/dL, LDL Cholesterol:  mmol/L, LDL Cholesterol:  mg/dL, Natri:  mmol/L, Kali:  mmol/L, Định lượng Clo:  mmol/L, Calci ion hoá:  mmol/L | SINH HIỆU: Mạch: 99 l/p, Huyết áp: 120/80 mmHg, SpO2: 98%, Chiều cao: 100 cm, Cân nặng: 80 kg. | TIỀN SỬ DỊ ỨNG: Có | BỆNH KẾT HỢP: Không | THUỐC CHỐNG ĐÔNG: Không | KỸ THUẬT: Xét nghiệm | VÔ CẢM: Không  | TÌNH TRẠNG SAU: An toàn. GHI CHÚ CHI TIẾT: gyhuij', 'uploads/pdf/PhieuCLS_36_1796026323.html', 'da_hoan_thanh'),
(37, 45, 8, 1, 60000.00, 'TỔNG PHÂN TÍCH NƯỚC TIỂU: Glucose NT: NoRm mg/dL, Bilirubin: NEG mg/dL, Ketone: 5 mg/dl mg/dL, SG: 1.10, Blood: 25/ul Ery/uL, pH: 4, Protein: 25mg/dl mg/dL, Urobilinogen: Norm mg/dL, Nitrite: neg mg/dL, Leukocytes: 100/ul Leu/ul | Chẩn đoán: Chờ kết quả cận lâm sàng', 'uploads/pdf/PhieuCLS_37_1796359852.html', 'da_hoan_thanh'),
(38, 45, 3, 1, 80000.00, 'CHỈ SỐ XN: Glucose:  mmol/L, Glucose:  mg/dL, Ure:  mmol/L, Ure:  mg/dL, Creatinine:  umol/L, Creatinine:  mg/dL, eGFR (CKD-EPI 2021):  mL/phút, Cholesterol:  mmol/L, Cholesterol:  mg/dL, HDL Cholesterol:  mmol/L, HDL Cholesterol:  mg/dL, Non - HDL Cholesterol:  mmol/L, Non - HDL Cholesterol:  mg/dL, LDL Cholesterol:  mmol/L, LDL Cholesterol:  mg/dL, Natri:  mmol/L, Kali:  mmol/L, Định lượng Clo:  mmol/L, Calci ion hoá:  mmol/L | SINH HIỆU: Mạch: 45 l/p, Huyết áp: 55/120 mmHg, SpO2: 98%, Chiều cao: 50 cm, Cân nặng: 20 kg. | TIỀN SỬ DỊ ỨNG: Không | BỆNH KẾT HỢP: Không | THUỐC CHỐNG ĐÔNG: Không | KỸ THUẬT: Xét nghiệm  | VÔ CẢM: Không | TÌNH TRẠNG SAU: An toàn. GHI CHÚ CHI TIẾT: test', 'uploads/pdf/PhieuCLS_38_1796359950.html', 'da_hoan_thanh');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chitietdonthuoc`
--

CREATE TABLE `chitietdonthuoc` (
  `chi_tiet_id` int(11) NOT NULL,
  `don_thuoc_id` int(11) NOT NULL,
  `thuoc_id` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `lieu_dung` varchar(255) DEFAULT NULL,
  `don_gia` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chitietdonthuoc`
--

INSERT INTO `chitietdonthuoc` (`chi_tiet_id`, `don_thuoc_id`, `thuoc_id`, `so_luong`, `lieu_dung`, `don_gia`) VALUES
(1, 1, 2, 1, 'sang1', 5000.00),
(2, 2, 2, 3, 'chiêu 2 viên', 5000.00),
(3, 2, 1, 2, 'sáng 1', 2000.00),
(4, 3, 1, 7, 'sáng 1 viên', 2000.00),
(5, 4, 3, 1, 'sang1', 45000.00),
(6, 5, 3, 1, 'sang1', 45000.00),
(7, 5, 2, 1, 'sáng 1 viên', 5000.00),
(9, 7, 2, 1, 'sang1', 5000.00),
(10, 8, 2, 1, 'sang1', 5000.00),
(11, 9, 2, 1999, 'sang1', 5000.00),
(12, 10, 1, 114, 'mỗi bữa 1 viên', 2000.00),
(13, 10, 3, 7, '1 ngày 1 viên', 45000.00),
(14, 11, 1, 1, 'sang1', 2000.00),
(15, 12, 1, 1, 'sang1', 2000.00),
(16, 13, 20, 1, 'sang1', 600.00),
(17, 13, 21, 1, 'sáng 1 viên', 500.00),
(18, 14, 14, 20, 'sang1', 2000.00),
(19, 15, 10, 8, 'mỗi bữa 1 viên', 3500.00),
(20, 16, 20, 1, 'sang1', 600.00),
(21, 17, 17, 1, 'sang1', 5000.00),
(22, 18, 20, 1, 'sang1', 600.00),
(23, 19, 19, 2, 'mỗi bữa 1 viên', 1500.00),
(24, 19, 10, 1, 'mỗi bữa 1 viên', 3500.00),
(25, 20, 20, 100, 'sang1', 600.00),
(26, 21, 2, 8, 'sang1', 5000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dichvu`
--

CREATE TABLE `dichvu` (
  `dich_vu_id` int(11) NOT NULL,
  `ma_dich_vu` varchar(20) NOT NULL,
  `ten_dich_vu` varchar(150) NOT NULL,
  `gia_dich_vu` decimal(12,2) NOT NULL DEFAULT 0.00,
  `mo_ta` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `dichvu`
--

INSERT INTO `dichvu` (`dich_vu_id`, `ma_dich_vu`, `ten_dich_vu`, `gia_dich_vu`, `mo_ta`) VALUES
(1, 'DV01', 'Siêu âm tổng quát', 150000.00, 'Siêu âm ổ bụng, tim, tuyến giáp...'),
(2, 'DV02', 'Chụp X-Quang', 120000.00, 'X-Quang phổi, xương khớp kỹ thuật số'),
(3, 'DV03', 'Lấy máu xét nghiệm', 80000.00, 'Xét nghiệm máu tổng quát, sinh hóa'),
(4, 'DV04', 'Nội soi tiêu hóa', 300000.00, 'Nội soi dạ dày, đại tràng'),
(5, 'DV05', 'Đo điện tâm đồ (ECG)', 100000.00, 'Ghi điện tim phát hiện rối loạn nhịp tim, bệnh tim thiếu máu cục bộ'),
(6, 'DV06', 'Siêu âm tim màu', 250000.00, 'Đánh giá cấu trúc van tim, chức năng co bóp cơ tim'),
(7, 'DV07', 'Đo loãng xương bằng siêu âm', 180000.00, 'Kiểm tra mật độ xương, tầm soát loãng xương'),
(8, 'DV08', 'Xét nghiệm tổng phân tích nước tiểu', 60000.00, 'Tầm soát bệnh lý đường tiết niệu, thận và đái tháo đường'),
(9, 'DV09', 'Nội soi tai mũi họng kỹ thuật số', 150000.00, 'Khám chi tiết tai, mũi, họng bằng ống soi mềm gắn camera HD'),
(10, 'DV10', 'Chụp X-Quang cột sống thắt lưng', 130000.00, 'Chẩn đoán thoái hóa, thoát vị và tổn thương cột sống');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donthuoc`
--

CREATE TABLE `donthuoc` (
  `don_thuoc_id` int(11) NOT NULL,
  `ho_so_id` int(11) NOT NULL,
  `ngay_ke` datetime DEFAULT current_timestamp(),
  `ghi_chu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `donthuoc`
--

INSERT INTO `donthuoc` (`don_thuoc_id`, `ho_so_id`, `ngay_ke`, `ghi_chu`) VALUES
(1, 1, '2026-10-29 01:28:00', ''),
(2, 2, '2026-10-29 01:55:36', ''),
(3, 3, '2026-10-30 00:14:20', 'uống'),
(4, 4, '2026-10-30 01:12:28', 'yhtjuk'),
(5, 5, '2026-10-30 01:22:30', 'dfgrhjk'),
(7, 14, '2026-11-06 16:06:12', ''),
(8, 16, '2026-11-06 16:10:35', ''),
(9, 18, '2026-11-06 16:15:21', ''),
(10, 20, '2026-11-07 08:43:13', ''),
(11, 22, '2026-11-07 09:01:22', ''),
(12, 24, '2026-11-07 11:12:25', ''),
(13, 27, '2026-11-20 09:22:15', ''),
(14, 28, '2026-11-26 00:45:57', ''),
(15, 29, '2026-11-26 00:54:56', 'uống sau khi ăn'),
(16, 30, '2026-11-26 01:17:28', ''),
(17, 31, '2026-11-26 01:28:15', 'adsfd'),
(18, 34, '2026-11-26 01:38:59', ''),
(19, 37, '2026-11-27 02:09:31', 'test'),
(20, 44, '2026-11-30 15:13:03', ''),
(21, 45, '2026-12-04 11:53:53', 'tesst');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hoadon`
--

CREATE TABLE `hoadon` (
  `hoa_don_id` int(11) NOT NULL,
  `benh_nhan_id` int(11) NOT NULL,
  `lich_kham_id` int(11) DEFAULT NULL,
  `ho_so_id` int(11) DEFAULT NULL,
  `tong_tien` decimal(12,2) NOT NULL DEFAULT 0.00,
  `trang_thai_thanh_toan` enum('chua_thanh_toan','da_thanh_toan','da_huy') DEFAULT 'chua_thanh_toan',
  `hinh_thuc_thanh_toan` enum('tien_mat','chuyen_khoan','the') DEFAULT 'tien_mat',
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `hoadon`
--

INSERT INTO `hoadon` (`hoa_don_id`, `benh_nhan_id`, `lich_kham_id`, `ho_so_id`, `tong_tien`, `trang_thai_thanh_toan`, `hinh_thuc_thanh_toan`, `ngay_tao`) VALUES
(1, 1, 1, 1, 500000.00, 'da_thanh_toan', 'tien_mat', '2026-10-29 00:19:08'),
(2, 2, 2, 2, 219000.00, 'da_thanh_toan', 'chuyen_khoan', '2026-10-29 01:54:56'),
(3, 1, 3, 3, 214000.00, 'da_thanh_toan', 'chuyen_khoan', '2026-10-30 00:13:52'),
(4, 1, 4, 4, 245000.00, 'da_thanh_toan', 'chuyen_khoan', '2026-10-30 01:11:47'),
(5, 1, 5, 5, 250000.00, 'da_thanh_toan', 'chuyen_khoan', '2026-10-30 01:22:12'),
(7, 1, 7, 7, 200000.00, 'da_thanh_toan', 'tien_mat', '2026-11-04 05:53:43'),
(8, 1, 9, 8, 200000.00, 'da_thanh_toan', 'tien_mat', '2026-11-06 09:23:22'),
(9, 1, 11, 9, 200000.00, 'da_thanh_toan', 'tien_mat', '2026-11-06 09:41:39'),
(10, 1, 13, 10, 200000.00, 'da_thanh_toan', 'tien_mat', '2026-11-06 15:38:58'),
(11, 1, 14, 11, 200000.00, 'da_thanh_toan', 'tien_mat', '2026-11-06 15:41:12'),
(12, 1, 15, 12, 500000.00, 'da_thanh_toan', 'tien_mat', '2026-11-06 15:53:05'),
(13, 1, 16, 13, 120000.00, 'da_thanh_toan', 'tien_mat', '2026-11-06 16:04:48'),
(14, 1, 16, 14, 205000.00, 'da_thanh_toan', 'tien_mat', '2026-11-06 16:04:59'),
(15, 1, 17, 15, 80000.00, 'da_thanh_toan', 'tien_mat', '2026-11-06 16:10:00'),
(16, 1, 17, 16, 205000.00, 'da_thanh_toan', 'tien_mat', '2026-11-06 16:10:13'),
(17, 1, 18, 18, 10725000.00, 'da_thanh_toan', 'tien_mat', '2026-11-06 16:15:01'),
(18, 1, 21, 20, 823000.00, 'da_thanh_toan', 'tien_mat', '2026-11-07 08:41:47'),
(19, 1, 20, 22, 282000.00, 'da_thanh_toan', 'tien_mat', '2026-11-07 09:00:49'),
(20, 1, 22, 23, 200000.00, 'da_thanh_toan', 'tien_mat', '2026-11-07 11:11:25'),
(21, 1, 23, 24, 282000.00, 'da_thanh_toan', 'tien_mat', '2026-11-07 11:11:51'),
(22, 1, 26, 25, 970000.00, 'da_thanh_toan', 'tien_mat', '2026-11-11 10:03:04'),
(23, 1, 25, 26, 1560000.00, 'da_thanh_toan', 'tien_mat', '2026-11-11 14:49:45'),
(24, 5, 27, 27, 121100.00, 'da_thanh_toan', 'tien_mat', '2026-11-20 09:19:45'),
(25, 6, 28, 28, 320000.00, 'da_thanh_toan', 'tien_mat', '2026-11-26 00:43:59'),
(26, 2, 29, 29, 108000.00, 'da_thanh_toan', 'chuyen_khoan', '2026-11-26 00:52:24'),
(27, 2, 30, 30, 600.00, 'da_thanh_toan', 'tien_mat', '2026-11-26 01:17:14'),
(28, 2, 31, 31, 5000.00, 'da_thanh_toan', 'chuyen_khoan', '2026-11-26 01:28:03'),
(29, 3, 32, 32, 190000.00, 'da_thanh_toan', 'tien_mat', '2026-11-26 01:31:04'),
(30, 3, 33, 33, 10000.00, 'da_thanh_toan', 'tien_mat', '2026-11-26 01:34:32'),
(31, 3, 34, 34, 10600.00, 'da_thanh_toan', 'tien_mat', '2026-11-26 01:38:50'),
(32, 6, 35, 35, 340000.00, 'da_thanh_toan', 'tien_mat', '2026-11-26 10:26:39'),
(33, 2, 36, 36, 0.00, 'da_thanh_toan', 'tien_mat', '2026-11-27 02:06:20'),
(34, 2, 37, 37, 86500.00, 'da_thanh_toan', 'tien_mat', '2026-11-27 02:07:18'),
(35, 2, 39, 42, 0.00, 'da_thanh_toan', 'tien_mat', '2026-11-30 15:07:00'),
(36, 2, 40, 43, 0.00, 'da_thanh_toan', 'tien_mat', '2026-11-30 15:08:40'),
(37, 2, 41, 44, 140000.00, 'da_thanh_toan', 'tien_mat', '2026-11-30 15:09:40'),
(38, 2, 44, 45, 180000.00, 'da_thanh_toan', 'tien_mat', '2026-12-04 11:48:06');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hosobenhan`
--

CREATE TABLE `hosobenhan` (
  `ho_so_id` int(11) NOT NULL,
  `lich_kham_id` int(11) NOT NULL,
  `benh_nhan_id` int(11) NOT NULL,
  `bac_si_id` int(11) NOT NULL,
  `chan_doan` text NOT NULL,
  `trieu_chung` text DEFAULT NULL,
  `ket_luan` text DEFAULT NULL,
  `ngay_kham` datetime DEFAULT current_timestamp(),
  `trang_thai_chuyen_khoa` varchar(50) DEFAULT 'khong',
  `bac_si_chuyen_id` int(11) DEFAULT NULL,
  `ly_do_chuyen` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `hosobenhan`
--

INSERT INTO `hosobenhan` (`ho_so_id`, `lich_kham_id`, `benh_nhan_id`, `bac_si_id`, `chan_doan`, `trieu_chung`, `ket_luan`, `ngay_kham`, `trang_thai_chuyen_khoa`, `bac_si_chuyen_id`, `ly_do_chuyen`) VALUES
(1, 1, 1, 1, 'sốt', 'ho', 'uống thốc', '2026-10-29 00:19:08', 'khong', NULL, NULL),
(2, 2, 2, 1, 'sốt', 'ho quá', 'uống thuốc', '2026-10-29 01:54:56', 'khong', NULL, NULL),
(3, 3, 1, 2, 'sốt', 'ho nặng', 'dùng thuốc 7 ngày', '2026-10-30 00:13:52', 'khong', NULL, NULL),
(4, 4, 1, 2, 'ưaedgsrfdhtjkj', 'egsrdhfjk', 'safdhk,j', '2026-10-30 01:11:47', 'khong', NULL, NULL),
(5, 5, 1, 1, 'sưaedgrhfyjk', 'dsfhjk', 'sdfghjk', '2026-10-30 01:22:12', 'khong', NULL, NULL),
(7, 7, 1, 1, 'rtyrt', 'trỷt', 'rtyry', '2026-11-04 05:53:43', 'da_chuyen', 2, 'ù tai'),
(8, 9, 1, 1, 'tai', 'nhứt', 'chuyển ', '2026-11-06 09:23:22', 'da_chuyen', 2, 'nghi bị đau tai'),
(9, 11, 1, 3, 'sf', 'sf', 'sf', '2026-11-06 09:41:39', 'da_chuyen', 2, 'sfdg'),
(10, 13, 1, 1, 'Chờ kết quả cận lâm sàng', 'Đang khám', 'Chỉ định dịch vụ kỹ thuật', '2026-11-06 15:38:58', 'khong', NULL, NULL),
(11, 14, 1, 1, 'Chờ kết quả cận lâm sàng', 'Đang khám', 'Chỉ định dịch vụ kỹ thuật', '2026-11-06 15:41:12', 'khong', NULL, NULL),
(12, 15, 1, 1, 'Chờ kết quả cận lâm sàng', 'Đang khám', 'Chỉ định dịch vụ kỹ thuật', '2026-11-06 15:53:05', 'khong', NULL, NULL),
(13, 16, 1, 1, 'Chờ kết quả cận lâm sàng', 'Đang khám', 'Chỉ định dịch vụ kỹ thuật', '2026-11-06 16:04:48', 'khong', NULL, NULL),
(14, 16, 1, 1, 'fdgf', 'fgh', 'dfgf', '2026-11-06 16:04:59', 'khong', NULL, NULL),
(15, 17, 1, 1, 'Chờ kết quả cận lâm sàng', 'Đang khám', 'Chỉ định dịch vụ kỹ thuật', '2026-11-06 16:10:00', 'khong', NULL, NULL),
(16, 17, 1, 1, 'gd', 'rf', '1111123444', '2026-11-06 16:10:13', 'khong', NULL, NULL),
(17, 18, 1, 1, 'Chờ kết quả cận lâm sàng', 'Đang khám', 'Chỉ định dịch vụ kỹ thuật', '2026-11-06 16:15:01', 'khong', NULL, NULL),
(18, 18, 1, 1, 'sdv', 'xsc', 'sf', '2026-11-06 16:15:10', 'khong', NULL, NULL),
(19, 21, 1, 1, 'Chờ kết quả cận lâm sàng', 'Đang khám', 'Chỉ định dịch vụ kỹ thuật', '2026-11-07 08:41:47', 'khong', NULL, NULL),
(20, 21, 1, 1, 'sốt', 'hoa', 'uống thuốc tạm 7 ngày', '2026-11-07 08:42:17', 'khong', NULL, NULL),
(21, 20, 1, 1, 'Chờ kết quả cận lâm sàng', 'Đang khám', 'Chỉ định dịch vụ kỹ thuật', '2026-11-07 09:00:49', 'khong', NULL, NULL),
(22, 20, 1, 1, 'ho56575757', 'hoa', '6566565656', '2026-11-07 09:01:09', 'khong', NULL, NULL),
(23, 22, 1, 1, 'sốt', 'ho', 'chuyển khoa nhi', '2026-11-07 11:11:25', 'da_chuyen', 3, 'ù tai'),
(24, 23, 1, 3, 'tot', 'hoa', 'uống thuốc', '2026-11-07 11:12:12', 'khong', NULL, NULL),
(25, 26, 1, 3, 'Chờ kết quả cận lâm sàng', 'Đang khám', 'Chỉ định dịch vụ kỹ thuật - [Đã có kết quả Cận lâm sàng hoàn tất] - [Đã có kết quả Cận lâm sàng hoàn tất] - [Đã có kết quả Cận lâm sàng hoàn tất] - [Đã có kết quả Cận lâm sàng hoàn tất]', '2026-11-11 10:03:04', 'khong', NULL, NULL),
(26, 25, 1, 1, 'fgf', 'gf', 'fgf', '2026-11-20 09:19:30', 'khong', NULL, NULL),
(27, 27, 5, 1, 'sốt', 'ho', 'su dung thuoc', '2026-11-20 09:21:50', 'khong', NULL, NULL),
(28, 28, 6, 1, 'f', 'ho', 'kkkk', '2026-11-26 00:45:30', 'khong', NULL, NULL),
(29, 29, 2, 1, 'sốt nhẹ ', 'hoa', 'uống thuốc theo dõi', '2026-11-26 00:54:27', 'khong', NULL, NULL),
(30, 30, 2, 1, 'r', 'è', 'r', '2026-11-26 01:17:14', 'khong', NULL, NULL),
(31, 31, 2, 1, 'ừae', 'dfe', 'fea', '2026-11-26 01:28:03', 'khong', NULL, NULL),
(32, 32, 3, 1, 'sfdgf', 'df', 'fgdfhg - [Đã có kết quả Cận lâm sàng hoàn tất]', '2026-11-26 01:31:23', 'da_chuyen', 2, 'ù tai'),
(33, 33, 3, 2, 'sf', 'ds', 'sf', '2026-11-26 01:34:32', 'da_chuyen', 1, 'sf'),
(34, 34, 3, 1, 'dsfdg', 'dfb', 'adsf', '2026-11-26 01:38:50', 'khong', NULL, NULL),
(35, 35, 6, 1, 'bth', 'bth', 'bth', '2026-11-26 10:39:02', 'khong', NULL, NULL),
(36, 36, 2, 1, 'test', 'sot', 'test', '2026-11-27 02:06:20', 'da_chuyen', 3, 'test'),
(37, 37, 2, 3, 'test', 'sốt', 'test', '2026-11-27 02:09:01', 'khong', NULL, NULL),
(42, 39, 2, 1, 'fg', 'gdf', 'fg', '2026-11-30 15:07:00', 'da_chuyen', 3, 'df'),
(43, 40, 2, 3, 'sf', 'df', 'sf', '2026-11-30 15:08:40', 'da_chuyen', 6, 'adad'),
(44, 41, 2, 6, 'sf', 'xc', 'sffssff', '2026-11-30 15:12:47', 'khong', NULL, NULL),
(45, 44, 2, 1, 'oonr', 'tesst', 'tesst', '2026-12-04 11:53:28', 'khong', NULL, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khoa`
--

CREATE TABLE `khoa` (
  `khoa_id` int(11) NOT NULL,
  `ma_khoa` varchar(20) NOT NULL,
  `ten_khoa` varchar(100) NOT NULL,
  `mo_ta` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `khoa`
--

INSERT INTO `khoa` (`khoa_id`, `ma_khoa`, `ten_khoa`, `mo_ta`) VALUES
(1, 'K01', 'Khoa Nội Tổng Hop', 'Khám và điều trị bệnh lý nội khoa'),
(2, 'K02', 'Khoa Nhi', 'Khám chữa bệnh trẻ em'),
(3, 'K03', 'Khoa Tai Mũi Họng', 'Bệnh lý Tai Mũi Họng'),
(4, 'K04', 'Xét Nghiệm', 'dịch vụ'),
(5, 'K05', 'Khoa Răng Hàm Mặt', 'Khám và điều trị các bệnh lý về răng, hàm, mặt'),
(6, 'K06', 'Khoa Mắt', 'Khám và điều trị các bệnh lý về mắt, đo thị lực'),
(7, 'K07', 'Khoa Da Liễu', 'Khám và điều trị các bệnh lý ngoài da'),
(8, 'K08', 'Khoa Sản Phụ Khoa', 'Khám thai, chăm sóc sức khỏe sinh sản và phụ khoa'),
(9, 'K09', 'Khoa Ngoại Tổng Hợp', 'Khám, tiểu phẫu và điều trị ngoại khoa'),
(10, 'K10', 'Khoa Chẩn Đoán Hình Ảnh', 'Siêu âm, X-quang và chẩn đoán hình ảnh');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khunggio`
--

CREATE TABLE `khunggio` (
  `khung_gio_id` int(11) NOT NULL,
  `ca_lam_viec_id` int(11) NOT NULL,
  `gio_bat_dau` time NOT NULL,
  `gio_ket_thuc` time NOT NULL,
  `trang_thai` varchar(50) DEFAULT 'cho_duyet'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `khunggio`
--

INSERT INTO `khunggio` (`khung_gio_id`, `ca_lam_viec_id`, `gio_bat_dau`, `gio_ket_thuc`, `trang_thai`) VALUES
(1, 1, '08:00:00', '09:00:00', 'trong'),
(2, 1, '09:00:00', '10:00:00', 'trong'),
(3, 1, '10:00:00', '11:00:00', 'trong'),
(4, 1, '13:30:00', '14:30:00', 'trong'),
(5, 1, '14:30:00', '15:30:00', 'trong'),
(6, 2, '13:00:00', '14:00:00', 'trong'),
(7, 2, '14:00:00', '15:00:00', 'trong'),
(8, 3, '08:00:00', '09:00:00', 'trong'),
(9, 3, '09:00:00', '10:00:00', 'trong'),
(10, 3, '10:00:00', '11:00:00', 'trong'),
(11, 3, '11:00:00', '12:00:00', 'trong'),
(12, 4, '17:30:00', '18:30:00', 'trong'),
(13, 4, '18:30:00', '19:30:00', 'trong'),
(14, 4, '19:30:00', '20:30:00', 'trong'),
(15, 5, '08:09:00', '09:09:00', 'trong'),
(16, 5, '09:09:00', '10:09:00', 'trong'),
(17, 5, '10:09:00', '11:09:00', 'trong'),
(18, 5, '11:09:00', '12:09:00', 'trong'),
(19, 5, '12:09:00', '13:09:00', 'trong'),
(20, 5, '13:09:00', '14:09:00', 'trong'),
(21, 5, '14:09:00', '15:09:00', 'trong'),
(22, 5, '15:09:00', '16:09:00', 'trong'),
(23, 5, '16:09:00', '17:00:00', 'trong'),
(24, 9, '09:09:00', '10:00:00', 'trong'),
(25, 11, '09:00:00', '10:00:00', 'trong'),
(26, 11, '10:00:00', '11:00:00', 'trong'),
(27, 11, '11:00:00', '12:00:00', 'trong'),
(28, 11, '12:00:00', '13:00:00', 'trong'),
(29, 11, '13:00:00', '14:00:00', 'trong'),
(30, 11, '14:00:00', '15:00:00', 'trong'),
(31, 11, '15:00:00', '16:00:00', 'trong'),
(32, 11, '16:00:00', '17:00:00', 'trong'),
(33, 12, '14:00:00', '15:00:00', 'trong'),
(34, 12, '15:00:00', '16:00:00', 'trong'),
(35, 12, '16:00:00', '16:30:00', 'trong'),
(36, 13, '08:30:00', '11:30:00', 'trong'),
(37, 14, '14:00:00', '16:30:00', 'trong'),
(38, 15, '08:30:00', '11:30:00', 'trong'),
(39, 16, '14:00:00', '16:30:00', 'trong'),
(40, 17, '08:30:00', '11:30:00', 'trong'),
(41, 18, '14:00:00', '16:30:00', 'trong'),
(42, 19, '08:30:00', '11:30:00', 'trong'),
(43, 20, '14:00:00', '16:30:00', 'trong'),
(44, 21, '14:00:00', '16:30:00', 'trong'),
(46, 23, '08:30:00', '11:30:00', 'trong'),
(51, 28, '14:00:00', '16:30:00', 'da_huy'),
(52, 29, '14:00:00', '16:30:00', 'da_huy'),
(53, 30, '08:30:00', '11:30:00', 'trong'),
(54, 31, '08:30:00', '11:30:00', 'trong'),
(55, 32, '14:00:00', '16:30:00', 'trong'),
(56, 33, '08:30:00', '11:30:00', 'trong'),
(57, 34, '08:30:00', '11:30:00', 'trong'),
(58, 35, '14:00:00', '16:30:00', 'trong'),
(59, 36, '14:00:00', '16:30:00', 'trong'),
(60, 37, '08:30:00', '11:30:00', 'trong'),
(61, 38, '08:30:00', '11:30:00', 'da_huy'),
(62, 39, '14:00:00', '16:30:00', 'trong'),
(63, 40, '08:30:00', '11:30:00', 'trong'),
(64, 41, '14:00:00', '16:30:00', 'trong'),
(65, 42, '14:00:00', '16:30:00', 'trong'),
(66, 43, '14:00:00', '16:30:00', 'trong'),
(67, 44, '08:30:00', '11:30:00', 'trong'),
(68, 45, '14:00:00', '16:30:00', 'trong'),
(69, 46, '14:00:00', '16:30:00', 'trong'),
(70, 47, '08:30:00', '11:30:00', 'trong'),
(71, 48, '14:00:00', '16:30:00', 'trong');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lichkham`
--

CREATE TABLE `lichkham` (
  `lich_kham_id` int(11) NOT NULL,
  `benh_nhan_id` int(11) NOT NULL,
  `bac_si_id` int(11) NOT NULL,
  `ca_lam_viec_id` int(11) DEFAULT NULL,
  `khung_gio_id` int(11) DEFAULT NULL,
  `ngay_gio_kham` datetime NOT NULL,
  `ngay_dang_ky_kham` datetime DEFAULT current_timestamp(),
  `ly_do_kham` text DEFAULT NULL,
  `trang_thai_lich_kham` enum('cho_xac_nhan','da_xac_nhan','dang_kham','hoan_thanh','da_huy','vang_mat') DEFAULT 'cho_xac_nhan'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `lichkham`
--

INSERT INTO `lichkham` (`lich_kham_id`, `benh_nhan_id`, `bac_si_id`, `ca_lam_viec_id`, `khung_gio_id`, `ngay_gio_kham`, `ngay_dang_ky_kham`, `ly_do_kham`, `trang_thai_lich_kham`) VALUES
(1, 1, 1, 1, 1, '2026-10-29 08:00:00', '2026-10-28 23:40:24', 'h', 'hoan_thanh'),
(2, 2, 1, 2, 7, '2026-10-30 14:00:00', '2026-10-29 00:58:20', 'ho', 'hoan_thanh'),
(3, 1, 2, 9, 24, '2026-10-31 09:09:00', '2026-10-30 00:12:02', 'ho', 'hoan_thanh'),
(4, 1, 2, 9, 24, '2026-10-31 09:09:00', '2026-10-30 00:12:09', 'ho', 'hoan_thanh'),
(5, 1, 1, 2, 7, '2026-10-30 14:00:00', '2026-10-30 01:21:20', 'WEDFHJKL;', 'hoan_thanh'),
(7, 1, 1, 12, 33, '2026-11-06 14:00:00', '2026-11-04 03:57:03', 'ảgthj', 'hoan_thanh'),
(8, 1, 2, NULL, NULL, '2026-11-04 05:53:43', '2026-11-04 05:53:43', 'ù tai', 'da_huy'),
(9, 1, 1, 13, 36, '2026-11-07 09:00:00', '2026-11-06 09:15:14', 'dau', 'hoan_thanh'),
(10, 1, 2, NULL, NULL, '2026-11-06 09:23:22', '2026-11-06 09:23:22', 'nghi bị đau tai', 'da_huy'),
(11, 1, 3, 14, 37, '2026-11-07 14:00:00', '2026-11-06 09:40:30', 'qght', 'hoan_thanh'),
(12, 1, 2, NULL, NULL, '2026-11-06 09:41:39', '2026-11-06 09:41:39', 'sfdg', 'da_huy'),
(13, 1, 1, 12, 34, '2026-11-06 15:00:00', '2026-11-06 13:58:11', 'ho', 'hoan_thanh'),
(14, 1, 1, 13, 36, '2026-11-07 09:30:00', '2026-11-06 15:40:01', '1', 'hoan_thanh'),
(15, 1, 1, 13, 36, '2026-11-07 11:00:00', '2026-11-06 15:52:27', 'dvfbn', 'hoan_thanh'),
(16, 1, 1, 12, 35, '2026-11-06 16:00:00', '2026-11-06 16:01:50', 'fsd', 'hoan_thanh'),
(17, 1, 1, 13, 36, '2026-11-07 10:00:00', '2026-11-06 16:09:20', 'ưad', 'hoan_thanh'),
(18, 1, 1, 12, 33, '2026-11-06 14:30:00', '2026-11-06 16:14:23', 'sda', 'hoan_thanh'),
(19, 1, 1, 13, 36, '2026-11-07 08:30:00', '2026-11-07 08:38:01', 'ho', 'da_huy'),
(20, 1, 1, 16, 39, '2026-11-08 14:30:00', '2026-11-07 08:38:32', 'ho2', 'hoan_thanh'),
(21, 1, 1, 15, 38, '2026-11-07 10:30:00', '2026-11-07 08:39:08', 'ho4', 'hoan_thanh'),
(22, 1, 1, 13, 36, '2026-11-07 08:30:00', '2026-11-07 11:10:14', '2', 'hoan_thanh'),
(23, 1, 3, NULL, NULL, '2026-11-07 11:11:25', '2026-11-07 11:11:25', 'ù tai', 'hoan_thanh'),
(24, 1, 3, 14, 37, '2026-11-07 14:30:00', '2026-11-07 13:49:29', '23', 'da_huy'),
(25, 1, 1, 17, 40, '2026-11-09 08:30:00', '2026-11-09 13:35:10', '55', 'hoan_thanh'),
(26, 1, 3, 21, 44, '2026-11-11 14:00:00', '2026-11-11 10:01:44', '566', 'dang_kham'),
(27, 5, 1, 31, 54, '2026-11-21 08:30:00', '2026-11-20 09:18:40', 'ho', 'hoan_thanh'),
(28, 6, 1, 30, 53, '2026-11-28 08:30:00', '2026-11-26 00:43:00', 'hhh', 'hoan_thanh'),
(29, 2, 1, 30, 53, '2026-11-28 09:30:00', '2026-11-26 00:51:31', 'ho sốt', 'hoan_thanh'),
(30, 2, 1, 30, 53, '2026-11-28 10:00:00', '2026-11-26 01:15:04', 'dfg', 'hoan_thanh'),
(31, 2, 1, 30, 53, '2026-11-28 11:00:00', '2026-11-26 01:27:31', 'ưefrgtdhj', 'hoan_thanh'),
(32, 3, 1, 30, 53, '2026-11-28 09:00:00', '2026-11-26 01:30:14', 'SQWDFVBGNH', 'hoan_thanh'),
(33, 3, 2, NULL, NULL, '2026-11-26 01:31:23', '2026-11-26 01:31:23', 'ù tai', 'hoan_thanh'),
(34, 3, 1, NULL, NULL, '2026-11-26 01:34:32', '2026-11-26 01:34:32', 'sf', 'hoan_thanh'),
(35, 6, 1, 30, 53, '2026-11-28 10:30:00', '2026-11-26 10:25:49', '555', 'hoan_thanh'),
(36, 2, 1, 36, 59, '2026-11-27 14:00:00', '2026-11-27 02:05:11', 'sot', 'hoan_thanh'),
(37, 2, 3, NULL, NULL, '2026-11-27 02:06:20', '2026-11-27 02:06:20', 'test', 'hoan_thanh'),
(38, 1, 6, 37, 60, '2026-12-01 08:30:00', '2026-11-30 14:51:24', '444445555', 'da_xac_nhan'),
(39, 2, 1, 40, 63, '2026-12-01 09:00:00', '2026-11-30 14:56:34', 'sdfbg', 'hoan_thanh'),
(40, 2, 3, NULL, NULL, '2026-11-30 15:07:00', '2026-11-30 15:07:00', 'df', 'hoan_thanh'),
(41, 2, 6, NULL, NULL, '2026-11-30 15:08:40', '2026-11-30 15:08:40', 'adad', 'hoan_thanh'),
(42, 3, 1, 42, 65, '2026-12-03 14:30:00', '2026-12-02 09:46:19', '1', 'da_huy'),
(43, 3, 1, 42, 65, '2026-12-03 14:00:00', '2026-12-02 10:06:47', '2222', 'da_huy'),
(44, 2, 1, 43, 66, '2026-12-04 14:00:00', '2026-12-04 11:46:43', 'tesst', 'hoan_thanh');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `maugiaykham`
--

CREATE TABLE `maugiaykham` (
  `mau_id` int(11) NOT NULL,
  `ten_mau` varchar(150) NOT NULL,
  `loai_mau` varchar(100) NOT NULL,
  `noi_dung_mau` text NOT NULL,
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `maugiaykham`
--

INSERT INTO `maugiaykham` (`mau_id`, `ten_mau`, `loai_mau`, `noi_dung_mau`, `ngay_tao`) VALUES
(1, 'Mẫu giấy khám sức khỏe tổng quát', 'Khám tổng quát', 'Căn cứ kết quả khám lâm sàng và xét nghiệm: Đủ sức khỏe làm việc.', '2026-10-28 06:10:38'),
(2, 'Mẫu giấy chẩn đoán nghỉ bệnh', 'Giấy nghỉ bệnh', 'Bệnh nhân cần nghỉ ngơi 03 ngày kể từ ngày khám.', '2026-10-28 06:10:38');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoidung`
--

CREATE TABLE `nguoidung` (
  `nguoi_dung_id` int(11) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `vai_tro` enum('admin','bác sĩ','thu ngân','bệnh nhân') NOT NULL DEFAULT 'bệnh nhân',
  `so_dien_thoai` varchar(20) DEFAULT NULL,
  `gioi_tinh` enum('nam','nữ','khác') DEFAULT 'nam',
  `cccd` varchar(20) DEFAULT NULL,
  `trang_thai` enum('hoat_dong','khoa') DEFAULT 'hoat_dong',
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nguoidung`
--

INSERT INTO `nguoidung` (`nguoi_dung_id`, `ho_ten`, `email`, `mat_khau`, `vai_tro`, `so_dien_thoai`, `gioi_tinh`, `cccd`, `trang_thai`, `ngay_tao`) VALUES
(1, 'lê văn vinhh', 'admin@phongkham.com', '81dc246dd2be7e3251074915a613f148', 'admin', '0901234567', 'nam', '001099123456', 'hoat_dong', '2026-10-28 06:10:38'),
(2, 'Hồ tấn an', 'bs.an@phongkham.com', '81dc246dd2be7e3251074915a613f148', 'bác sĩ', '0912345678', 'nam', '001099123457', 'hoat_dong', '2026-10-28 06:10:38'),
(3, 'Thu Ngân Trần Thị B', 'thungan@phongkham.com', '81dc246dd2be7e3251074915a613f148', 'thu ngân', '0923456789', 'nữ', '001099123458', 'hoat_dong', '2026-10-28 06:10:38'),
(4, 'lê văn vinh 45', 'laodong@gmail.com', '81dc246dd2be7e3251074915a613f148', 'bệnh nhân', '0934567890', 'nam', '001099123459', 'hoat_dong', '2026-10-28 06:10:38'),
(6, 'lê văn vinh', 'vinhbacsi@phongkham.com', '81dc246dd2be7e3251074915a613f148', 'bác sĩ', '0383485805', 'nam', '454545', 'hoat_dong', '2026-10-29 00:38:03'),
(8, 'Vũ Thị Nhi', 'treem123@gmail.com', '81dc246dd2be7e3251074915a613f148', 'bệnh nhân', '0383485805', 'nam', 'fhgjh', 'hoat_dong', '2026-10-29 00:56:49'),
(9, 'Lê Văn AN', 'huutri123@gmail.com', '81dc246dd2be7e3251074915a613f148', 'bệnh nhân', '0383485805', 'nam', '34354657687', 'hoat_dong', '2026-10-30 01:16:20'),
(11, 'Nguyễn Trường Giang', 'bsvinhpro@phongkham.com', '81dc246dd2be7e3251074915a613f148', 'bác sĩ', '0383485805', 'nam', '02555662', 'hoat_dong', '2026-11-04 05:23:24'),
(13, 'hai an', 'xetnghiem@phongkham.com', '81dc246dd2be7e3251074915a613f148', 'bác sĩ', '54454', 'nam', 'adssfsd', 'hoat_dong', '2026-11-09 14:52:45'),
(14, 'Hồ Tấn An', 'tanan@gmailcom', '81dc246dd2be7e3251074915a613f148', 'bệnh nhân', '0383485805', 'nam', '001099123456', 'hoat_dong', '2026-11-16 15:06:33'),
(15, 'Lê Văn Bảo', 'bao1234@gmail.com', '81dc246dd2be7e3251074915a613f148', 'bệnh nhân', '0934567890', 'nữ', '001099123456', 'hoat_dong', '2026-11-26 00:42:39'),
(16, 'văn vinh', 'vanvinh@gmail.com', '81dc246dd2be7e3251074915a613f148', 'bác sĩ', '0383485805', 'nam', '001099123459', 'hoat_dong', '2026-11-30 14:09:08'),
(19, 'Hồ tấn an', 'test@gmail.com', '81dc246dd2be7e3251074915a613f148', 'bệnh nhân', '', 'nam', '001099123456', 'hoat_dong', '2026-12-04 08:14:05');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhanvien`
--

CREATE TABLE `nhanvien` (
  `nhan_vien_id` int(11) NOT NULL,
  `nguoi_dung_id` int(11) NOT NULL,
  `ma_nhan_vien` varchar(20) NOT NULL,
  `chuc_vu` varchar(100) DEFAULT NULL,
  `ngay_vao_lam` date DEFAULT NULL,
  `trang_thai_nv` enum('dang_lam','nghi_viec') DEFAULT 'dang_lam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nhanvien`
--

INSERT INTO `nhanvien` (`nhan_vien_id`, `nguoi_dung_id`, `ma_nhan_vien`, `chuc_vu`, `ngay_vao_lam`, `trang_thai_nv`) VALUES
(1, 3, 'NV001', 'Thu ngân chính', '2022-01-10', 'dang_lam'),
(2, 2, 'NV002', 'Bác Sĩ', '2026-10-28', 'dang_lam'),
(3, 6, 'NV007', 'Bác Sĩ', '2026-11-03', 'dang_lam'),
(4, 11, 'NV0011', 'Bác sĩ', '2026-11-09', 'dang_lam'),
(5, 13, 'NV0013', 'Bác sĩ', '2026-11-09', 'dang_lam'),
(6, 16, 'NV0016', 'Bác sĩ', '2026-11-30', 'dang_lam');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thongbao`
--

CREATE TABLE `thongbao` (
  `thong_bao_id` int(11) NOT NULL,
  `nguoi_dung_id` int(11) NOT NULL,
  `lich_kham_id` int(11) DEFAULT NULL,
  `tieu_de` varchar(255) NOT NULL,
  `noi_dung` text NOT NULL,
  `loai_thong_bao` varchar(50) DEFAULT 'he_thong',
  `trang_thai` enum('chua_doc','da_doc') DEFAULT 'chua_doc',
  `ngay_tao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thuoc`
--

CREATE TABLE `thuoc` (
  `thuoc_id` int(11) NOT NULL,
  `ma_thuoc` varchar(20) DEFAULT NULL,
  `ten_thuoc` varchar(150) NOT NULL,
  `don_vi_tinh` varchar(50) NOT NULL,
  `gia` decimal(12,2) NOT NULL DEFAULT 0.00,
  `so_luong_ton` int(11) NOT NULL DEFAULT 0,
  `chi_dinh` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `thuoc`
--

INSERT INTO `thuoc` (`thuoc_id`, `ma_thuoc`, `ten_thuoc`, `don_vi_tinh`, `gia`, `so_luong_ton`, `chi_dinh`) VALUES
(1, 'T01', 'Paracetamol 500mg', 'Viên', 2000.00, 375, 'Giảm đau hạ sốt'),
(2, 'T02', 'Amoxicillin 500mg', 'Viên', 5000.00, 91, 'Kháng sinh điều trị nhiễm khuẩn'),
(3, 'T03', 'Siro Ho Astex', 'Chai', 45000.00, 91, 'Giảm ho, long đờm'),
(5, 'T138', 'Siro Ho Astex345', 'Chai', 200000.00, 9999, 'ho ,long đờm'),
(6, 'T006', 'Paracetamol 500mg', 'Viên', 500.00, 5000, 'Hạ sốt, giảm đau nhẹ đến vừa (đau đầu, đau răng, đau cơ).'),
(7, 'T007', 'Amoxicillin 500mg', 'Viên', 1200.00, 2000, 'Kháng sinh điều trị nhiễm khuẩn đường hô hấp, tai mũi họng.'),
(8, 'T008', 'Ibuprofen 400mg', 'Viên', 800.00, 1500, 'Giảm đau, kháng viêm, hạ sốt trong viêm xương khớp.'),
(9, 'T009', 'Aspirin 81mg', 'Viên', 400.00, 3000, 'Chống kết tập tiểu cầu, dự phòng huyết khối, nhồi máu cơ tim.'),
(10, 'T010', 'Cefixim 200mg', 'Viên', 3500.00, 791, 'Kháng sinh thế hệ 3 trị nhiễm khuẩn đường tiết niệu, hô hấp.'),
(11, 'T011', 'Omeprazol 20mg', 'Viên', 1500.00, 2500, 'Ức chế bơm proton, điều trị viêm loét dạ dày, trào ngược.'),
(12, 'T012', 'Berberin 100mg', 'Viên', 300.00, 4000, 'Trị tiêu chảy, rối loạn tiêu hóa, lỵ trực trùng.'),
(13, 'T013', 'Smecta', 'Gói', 4000.00, 1200, 'Hấp phụ độc tố đường tiêu hóa, điều trị tiêu chảy cấp và mạn.'),
(14, 'T014', 'Alverin citrat 40mg', 'Viên', 2000.00, 980, 'Giảm đau thắt cơ trơn đường tiêu hóa và tử cung.'),
(15, 'T015', 'Vitamin C 500mg', 'Viên', 300.00, 6000, 'Tăng sức đề kháng, hỗ trợ làm bền thành mạch, chống oxy hóa.'),
(16, 'T016', 'Multivitamin', 'Viên', 2500.00, 1500, 'Bổ sung vitamin tổng hợp cho cơ thể suy nhược, mới ốm dậy.'),
(17, 'T017', 'Calcium Corbiere 10ml', 'Ống', 5000.00, 899, 'Bổ sung calci và vitamin D cho trẻ còi xương hoặc người lớn loãng xương.'),
(18, 'T018', 'Salbutamol 2mg', 'Viên', 200.00, 3000, 'Giãn phế quản, điều trị hen suyễn, viêm phế quản mạn tính.'),
(19, 'T019', 'Acetylcystein 200mg', 'Gói', 1500.00, 1998, 'Thuốc tiêu chất nhầy đường hô hấp trong ho có đờm.'),
(20, 'T020', 'Loratadin 10mg', 'Viên', 600.00, 2397, 'Kháng histamin H1, điều trị viêm mũi dị ứng, mề đay.'),
(21, 'T021', 'Cetirizin 10mg', 'Viên', 500.00, 2999, 'Trị triệu chứng dị ứng ngoài da, viêm kết mạc dị ứng.'),
(22, 'T022', 'Amlodipin 5mg', 'Viên', 1000.00, 1800, 'Điều trị tăng huyết áp và đau thắt ngực ổn định.'),
(23, 'T023', 'Losartan 50mg', 'Viên', 1800.00, 1600, 'Điều trị tăng huyết áp và bảo vệ thận ở bệnh nhân đái tháo đường.'),
(24, 'T024', 'Metformin 850mg', 'Viên', 1100.00, 2200, 'Kiểm soát đường huyết ở bệnh nhân đái tháo đường tuýp 2.');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `bacsi`
--
ALTER TABLE `bacsi`
  ADD PRIMARY KEY (`bac_si_id`),
  ADD UNIQUE KEY `ma_bac_si` (`ma_bac_si`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`),
  ADD KEY `khoa_id` (`khoa_id`);

--
-- Chỉ mục cho bảng `benhnhan`
--
ALTER TABLE `benhnhan`
  ADD PRIMARY KEY (`benh_nhan_id`),
  ADD UNIQUE KEY `ma_benh_nhan` (`ma_benh_nhan`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`);

--
-- Chỉ mục cho bảng `calamviec`
--
ALTER TABLE `calamviec`
  ADD PRIMARY KEY (`ca_lam_viec_id`),
  ADD KEY `bac_si_id` (`bac_si_id`);

--
-- Chỉ mục cho bảng `chitietdichvu`
--
ALTER TABLE `chitietdichvu`
  ADD PRIMARY KEY (`chi_tiet_dv_id`),
  ADD KEY `ho_so_id` (`ho_so_id`),
  ADD KEY `dich_vu_id` (`dich_vu_id`);

--
-- Chỉ mục cho bảng `chitietdonthuoc`
--
ALTER TABLE `chitietdonthuoc`
  ADD PRIMARY KEY (`chi_tiet_id`),
  ADD KEY `don_thuoc_id` (`don_thuoc_id`),
  ADD KEY `thuoc_id` (`thuoc_id`);

--
-- Chỉ mục cho bảng `dichvu`
--
ALTER TABLE `dichvu`
  ADD PRIMARY KEY (`dich_vu_id`),
  ADD UNIQUE KEY `ma_dich_vu` (`ma_dich_vu`);

--
-- Chỉ mục cho bảng `donthuoc`
--
ALTER TABLE `donthuoc`
  ADD PRIMARY KEY (`don_thuoc_id`),
  ADD KEY `ho_so_id` (`ho_so_id`);

--
-- Chỉ mục cho bảng `hoadon`
--
ALTER TABLE `hoadon`
  ADD PRIMARY KEY (`hoa_don_id`),
  ADD KEY `benh_nhan_id` (`benh_nhan_id`);

--
-- Chỉ mục cho bảng `hosobenhan`
--
ALTER TABLE `hosobenhan`
  ADD PRIMARY KEY (`ho_so_id`),
  ADD KEY `lich_kham_id` (`lich_kham_id`),
  ADD KEY `benh_nhan_id` (`benh_nhan_id`),
  ADD KEY `bac_si_id` (`bac_si_id`);

--
-- Chỉ mục cho bảng `khoa`
--
ALTER TABLE `khoa`
  ADD PRIMARY KEY (`khoa_id`),
  ADD UNIQUE KEY `ma_khoa` (`ma_khoa`);

--
-- Chỉ mục cho bảng `khunggio`
--
ALTER TABLE `khunggio`
  ADD PRIMARY KEY (`khung_gio_id`),
  ADD KEY `ca_lam_viec_id` (`ca_lam_viec_id`);

--
-- Chỉ mục cho bảng `lichkham`
--
ALTER TABLE `lichkham`
  ADD PRIMARY KEY (`lich_kham_id`),
  ADD KEY `benh_nhan_id` (`benh_nhan_id`),
  ADD KEY `bac_si_id` (`bac_si_id`);

--
-- Chỉ mục cho bảng `maugiaykham`
--
ALTER TABLE `maugiaykham`
  ADD PRIMARY KEY (`mau_id`);

--
-- Chỉ mục cho bảng `nguoidung`
--
ALTER TABLE `nguoidung`
  ADD PRIMARY KEY (`nguoi_dung_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Chỉ mục cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD PRIMARY KEY (`nhan_vien_id`),
  ADD UNIQUE KEY `ma_nhan_vien` (`ma_nhan_vien`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`);

--
-- Chỉ mục cho bảng `thongbao`
--
ALTER TABLE `thongbao`
  ADD PRIMARY KEY (`thong_bao_id`),
  ADD KEY `nguoi_dung_id` (`nguoi_dung_id`);

--
-- Chỉ mục cho bảng `thuoc`
--
ALTER TABLE `thuoc`
  ADD PRIMARY KEY (`thuoc_id`),
  ADD UNIQUE KEY `ma_thuoc` (`ma_thuoc`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `bacsi`
--
ALTER TABLE `bacsi`
  MODIFY `bac_si_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `benhnhan`
--
ALTER TABLE `benhnhan`
  MODIFY `benh_nhan_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT cho bảng `calamviec`
--
ALTER TABLE `calamviec`
  MODIFY `ca_lam_viec_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT cho bảng `chitietdichvu`
--
ALTER TABLE `chitietdichvu`
  MODIFY `chi_tiet_dv_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT cho bảng `chitietdonthuoc`
--
ALTER TABLE `chitietdonthuoc`
  MODIFY `chi_tiet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT cho bảng `dichvu`
--
ALTER TABLE `dichvu`
  MODIFY `dich_vu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT cho bảng `donthuoc`
--
ALTER TABLE `donthuoc`
  MODIFY `don_thuoc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT cho bảng `hoadon`
--
ALTER TABLE `hoadon`
  MODIFY `hoa_don_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT cho bảng `hosobenhan`
--
ALTER TABLE `hosobenhan`
  MODIFY `ho_so_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT cho bảng `khoa`
--
ALTER TABLE `khoa`
  MODIFY `khoa_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `khunggio`
--
ALTER TABLE `khunggio`
  MODIFY `khung_gio_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT cho bảng `lichkham`
--
ALTER TABLE `lichkham`
  MODIFY `lich_kham_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT cho bảng `maugiaykham`
--
ALTER TABLE `maugiaykham`
  MODIFY `mau_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `nguoidung`
--
ALTER TABLE `nguoidung`
  MODIFY `nguoi_dung_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  MODIFY `nhan_vien_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `thongbao`
--
ALTER TABLE `thongbao`
  MODIFY `thong_bao_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `thuoc`
--
ALTER TABLE `thuoc`
  MODIFY `thuoc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `bacsi`
--
ALTER TABLE `bacsi`
  ADD CONSTRAINT `bacsi_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoidung` (`nguoi_dung_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bacsi_ibfk_2` FOREIGN KEY (`khoa_id`) REFERENCES `khoa` (`khoa_id`);

--
-- Ràng buộc cho bảng `benhnhan`
--
ALTER TABLE `benhnhan`
  ADD CONSTRAINT `benhnhan_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoidung` (`nguoi_dung_id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `calamviec`
--
ALTER TABLE `calamviec`
  ADD CONSTRAINT `calamviec_ibfk_1` FOREIGN KEY (`bac_si_id`) REFERENCES `bacsi` (`bac_si_id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `chitietdonthuoc`
--
ALTER TABLE `chitietdonthuoc`
  ADD CONSTRAINT `chitietdonthuoc_ibfk_1` FOREIGN KEY (`don_thuoc_id`) REFERENCES `donthuoc` (`don_thuoc_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chitietdonthuoc_ibfk_2` FOREIGN KEY (`thuoc_id`) REFERENCES `thuoc` (`thuoc_id`);

--
-- Ràng buộc cho bảng `donthuoc`
--
ALTER TABLE `donthuoc`
  ADD CONSTRAINT `donthuoc_ibfk_1` FOREIGN KEY (`ho_so_id`) REFERENCES `hosobenhan` (`ho_so_id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `hoadon`
--
ALTER TABLE `hoadon`
  ADD CONSTRAINT `hoadon_ibfk_1` FOREIGN KEY (`benh_nhan_id`) REFERENCES `benhnhan` (`benh_nhan_id`);

--
-- Ràng buộc cho bảng `hosobenhan`
--
ALTER TABLE `hosobenhan`
  ADD CONSTRAINT `hosobenhan_ibfk_1` FOREIGN KEY (`lich_kham_id`) REFERENCES `lichkham` (`lich_kham_id`),
  ADD CONSTRAINT `hosobenhan_ibfk_2` FOREIGN KEY (`benh_nhan_id`) REFERENCES `benhnhan` (`benh_nhan_id`),
  ADD CONSTRAINT `hosobenhan_ibfk_3` FOREIGN KEY (`bac_si_id`) REFERENCES `bacsi` (`bac_si_id`);

--
-- Ràng buộc cho bảng `khunggio`
--
ALTER TABLE `khunggio`
  ADD CONSTRAINT `khunggio_ibfk_1` FOREIGN KEY (`ca_lam_viec_id`) REFERENCES `calamviec` (`ca_lam_viec_id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `lichkham`
--
ALTER TABLE `lichkham`
  ADD CONSTRAINT `lichkham_ibfk_1` FOREIGN KEY (`benh_nhan_id`) REFERENCES `benhnhan` (`benh_nhan_id`),
  ADD CONSTRAINT `lichkham_ibfk_2` FOREIGN KEY (`bac_si_id`) REFERENCES `bacsi` (`bac_si_id`);

--
-- Ràng buộc cho bảng `nhanvien`
--
ALTER TABLE `nhanvien`
  ADD CONSTRAINT `nhanvien_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoidung` (`nguoi_dung_id`) ON DELETE CASCADE;

--
-- Ràng buộc cho bảng `thongbao`
--
ALTER TABLE `thongbao`
  ADD CONSTRAINT `thongbao_ibfk_1` FOREIGN KEY (`nguoi_dung_id`) REFERENCES `nguoidung` (`nguoi_dung_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
