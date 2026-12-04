<?php
include_once("control/c_qlphkh.php");
$p = new C_qlphkh();
$bac_si_id = $_SESSION["bac_si_id"] ?? 0;

if (isset($_POST["btn_luukhambenh"])) {
    $lich_kham_id = $_POST["lich_kham_id"];
    $benh_nhan_id = $_POST["benh_nhan_id"];
    
    // Lưu kết quả khám
    $ho_so_id = $p->khambenh($lich_kham_id, $benh_nhan_id, $bac_si_id, $_POST["chan_doan"], $_POST["trieu_chung"], $_POST["ket_luan"]);
    
    if ($ho_so_id) {
        // Kiểm tra nếu có tích chọn chuyển chuyên khoa và có chọn bác sĩ
        if (isset($_POST["co_chuyen_tuyen"]) && !empty($_POST["bac_si_chuyen_id"])) {
            $bac_si_chuyen_id = $_POST["bac_si_chuyen_id"];
            $ly_do_chuyen = $_POST["ly_do_chuyen"] ?? 'Chuyển khám chuyên khoa';
            $p->chuyen_tuyen_kham($lich_kham_id, $ho_so_id, $bac_si_chuyen_id, $ly_do_chuyen);
        }

        echo "<script>alert('Lưu kết quả khám và xử lý thành công!'); window.location.href='dashboard_bacsi.php?act=khambenh';</script>";
    } else {
        echo "<script>alert('Có lỗi xảy ra khi lưu bệnh án!');</script>";
    }
}

$ds_lk = $p->get_lichkham_bacsi($bac_si_id);
$arr_lich = [];
if ($ds_lk && $ds_lk !== 0) {
    while ($lk = $ds_lk->fetch_assoc()) {
        $arr_lich[] = $lk;
    }
}
?>
<div class="container-fluid py-2">
    <h3 class="mb-4 fw-bold" style="color: #007687;"><i class="fas fa-stethoscope me-2"></i> Danh Sách Bệnh Nhân Khám</h3>
    <div class="table-responsive bg-white p-3 shadow-sm rounded-4 border-0">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-dark text-center">
                <tr>
                    <th>Mã Lịch</th>
                    <th>Mã BN</th>
                    <th>Bệnh Nhân</th>
                    <th>SĐT</th>
                    <th>Thời Gian Khám</th>
                    <th>Lý Do Khám</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (!empty($arr_lich)): 
                    foreach($arr_lich as $lk): 
                ?>
                <tr>
                    <td class="text-center fw-bold text-primary">LK<?php echo str_pad($lk['lich_kham_id'], 4, "0", STR_PAD_LEFT); ?></td>
                    
                    <!-- Cột Mã Bệnh Nhân: Nhấn vào sẽ mở Modal xem lịch sử chẩn đoán và thuốc -->
                    <td class="text-center fw-bold">
                        <a href="#" class="text-decoration-none" style="color: #007687;" data-bs-toggle="modal" data-bs-target="#modalLichSuBN<?php echo $lk['benh_nhan_id']; ?>" title="Xem lịch sử chẩn đoán và thuốc">
                            <?php echo htmlspecialchars($lk['ma_benh_nhan']); ?>
                        </a>
                    </td>

                    <td><b><?php echo htmlspecialchars($lk['ten_benh_nhan']); ?></b></td>
                    <td class="text-center"><?php echo htmlspecialchars($lk['so_dien_thoai']); ?></td>
                    <td class="text-center"><?php echo date("d/m/Y H:i", strtotime($lk['ngay_gio_kham'])); ?></td>
                    <td><?php echo htmlspecialchars($lk['ly_do_kham']); ?></td>
                    <td class="text-center">
                        <?php 
                        $bg = 'primary';
                        if ($lk['trang_thai_lich_kham'] == 'hoan_thanh') $bg = 'success';
                        elseif ($lk['trang_thai_lich_kham'] == 'dang_kham') $bg = 'warning text-dark';
                        ?>
                        <span class="badge bg-<?php echo $bg; ?> px-2 py-1"><?php echo $lk['trang_thai_lich_kham']; ?></span>
                    </td>
                    <td class="text-center">
                        <?php if ($lk['trang_thai_lich_kham'] == 'hoan_thanh'): ?>
                            <span class="badge bg-secondary">Đã hoàn thành</span>
                        <?php else: ?>
                            <button class="btn btn-success btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalKham<?php echo $lk['lich_kham_id']; ?>"><i class="fas fa-edit me-1"></i> Khám & Kết quả</button>
                        <?php endif; ?>
                    </td>
                </tr>

                <!-- Modal Khám bệnh -->
                <?php if ($lk['trang_thai_lich_kham'] != 'hoan_thanh'): ?>
                <div class="modal fade" id="modalKham<?php echo $lk['lich_kham_id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content rounded-4 border-0 shadow-lg">
                            <form method="POST">
                                <div class="modal-header text-white" style="background-color: #007687;">
                                    <h5 class="modal-title fw-bold">Khám Bệnh: <?php echo htmlspecialchars($lk['ten_benh_nhan']); ?> (<?php echo htmlspecialchars($lk['ma_benh_nhan']); ?>)</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <input type="hidden" name="lich_kham_id" value="<?php echo $lk['lich_kham_id']; ?>">
                                    <input type="hidden" name="benh_nhan_id" value="<?php echo $lk['benh_nhan_id']; ?>">
                                    
                                    <!-- HIỂN THỊ DANH SÁCH DỊCH VỤ CẬN LÂM SÀNG DẠNG GỌN GÀNG (BẤM MỚI HIỆN PHIẾU) -->
                                    <?php
                                    $conn_local = mysqli_connect("localhost", "root", "", "qlphongkham1");
                                    if ($conn_local) {
                                        mysqli_set_charset($conn_local, "utf8");
                                        $sql_hs_hien_tai = "SELECT ho_so_id FROM hosobenhan WHERE lich_kham_id = '".$lk['lich_kham_id']."' LIMIT 1";
                                        $res_hs_ht = mysqli_query($conn_local, $sql_hs_hien_tai);
                                        if ($res_hs_ht && mysqli_num_rows($res_hs_ht) > 0) {
                                            $row_hs = mysqli_fetch_assoc($res_hs_ht);
                                            $current_ho_so_id = $row_hs['ho_so_id'];

                                            $sql_cls_hien = "SELECT ctdv.*, dv.ten_dich_vu 
                                                             FROM chitietdichvu ctdv 
                                                             JOIN dichvu dv ON ctdv.dich_vu_id = dv.dich_vu_id 
                                                             WHERE ctdv.ho_so_id = '$current_ho_so_id' AND ctdv.trang_thai_thuc_hien = 'da_hoan_thanh'";
                                            $res_cls_hien = mysqli_query($conn_local, $sql_cls_hien);

                                            if ($res_cls_hien && mysqli_num_rows($res_cls_hien) > 0) {
                                                echo '<div class="mb-3 p-3 border border-primary rounded bg-white shadow-sm">
                                                        <label class="form-label fw-bold text-primary mb-2">
                                                            <i class="fas fa-file-medical-alt me-1"></i> Kết Quả Cận Lâm Sàng Đã Trả Về (Khoa K04):
                                                        </label>
                                                        <ul class="list-group list-group-flush">';
                                                while ($cls_item = mysqli_fetch_assoc($res_cls_hien)) {
                                                    echo '<li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                                            <div>
                                                                <i class="fas fa-check-circle text-success me-2"></i>
                                                                <strong class="text-dark">' . htmlspecialchars($cls_item['ten_dich_vu']) . '</strong>
                                                            </div>';
                                                    if (!empty($cls_item['file_ket_qua'])) {
                                                        echo '<a href="' . $cls_item['file_ket_qua'] . '" target="_blank" class="btn btn-sm btn-outline-danger fw-bold px-3 rounded-pill">
                                                                <i class="fas fa-file-pdf me-1"></i> Xem Phiếu
                                                              </a>';
                                                    } else {
                                                        echo '<span class="badge bg-secondary">Chưa có file</span>';
                                                    }
                                                    echo '</li>';
                                                }
                                                echo '</ul></div>';
                                            }
                                        }
                                        mysqli_close($conn_local);
                                    }
                                    ?>

                                    <div class="mb-3">
                                        <label class="fw-bold">Triệu chứng lâm sàng</label>
                                        <textarea class="form-control" name="trieu_chung" required rows="2"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="fw-bold">Chẩn đoán bệnh</label>
                                        <input type="text" class="form-control" name="chan_doan" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="fw-bold">Kết luận & Hướng điều trị</label>
                                        <textarea class="form-control" name="ket_luan" required rows="2"></textarea>
                                    </div>

                                    <!-- Nút Checkbox chọn chuyển tuyến -->
                                    <div class="form-check mb-3 p-2 bg-light border rounded">
                                        <input class="form-check-input ms-1" type="checkbox" name="co_chuyen_tuyen" id="chkChuyenTuyen<?php echo $lk['lich_kham_id']; ?>" onchange="toggleChuyenTuyen(<?php echo $lk['lich_kham_id']; ?>)">
                                        <label class="form-check-label fw-bold text-danger ms-2" for="chkChuyenTuyen<?php echo $lk['lich_kham_id']; ?>">
                                            <i class="fas fa-exchange-alt me-1"></i> Cần chuyển tuyến / chuyển chuyên khoa nội bộ
                                        </label>
                                    </div>

                                    <!-- Khung danh sách chọn bác sĩ -->
                                    <div class="card border-danger mb-3" id="khungChuyenTuyen<?php echo $lk['lich_kham_id']; ?>" style="display: none;">
                                        <div class="card-header bg-danger text-white py-2">
                                            <i class="fas fa-user-md me-1"></i> Thông tin chuyển chuyên khoa
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-2">
                                                <label class="form-label fw-bold">Chọn Bác sĩ / Khoa chuyên sâu tiếp nhận:</label>
                                                <select class="form-select" name="bac_si_chuyen_id">
                                                    <option value="">-- Chọn bác sĩ chuyên khoa --</option>
                                                    <?php
                                                    $ds_bs = $p->get_ds_bacsi_datlich();
                                                    if ($ds_bs && $ds_bs !== 0) {
                                                        while ($bs = $ds_bs->fetch_assoc()) {
                                                            if ($bs['bac_si_id'] != $bac_si_id) {
                                                                echo "<option value='".$bs["bac_si_id"]."'>BS. ".$bs["ho_ten"]." - Khoa: ".$bs["ten_khoa"]."</option>";
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="form-label fw-bold">Lý do / Triệu chứng chuyển tuyến:</label>
                                                <input type="text" class="form-control" name="ly_do_chuyen" placeholder="Ví dụ: Nghi ngờ bệnh lý tim mạch...">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="modal-footer bg-light">
                                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Đóng</button>
                                    <button type="submit" name="btn_luukhambenh" class="btn text-white rounded-pill px-4" style="background-color: #007687;">Lưu Bệnh Án & Hoàn Thành</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php endforeach; else: ?>
                <tr><td colspan="8" class="text-center text-muted py-4">Chưa có lịch khám được phân công.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- KHU VỰC MODAL HIỂN THỊ LỊCH SỬ CHẨN ĐOÁN VÀ THUỐC ĐÃ UỐNG (ĐẶT NGOÀI BẢNG) -->
<?php if (!empty($arr_lich)): 
    $ds_bn_modal = [];
    foreach ($arr_lich as $item) {
        $ds_bn_modal[$item["benh_nhan_id"]] = $item;
    }
    foreach ($ds_bn_modal as $bn_id => $row):
?>
<div class="modal fade" id="modalLichSuBN<?php echo $bn_id; ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header text-white" style="background-color: #007687;">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-history me-2"></i> Lịch Sử Chẩn Đoán & Thuốc Đã Uống - <?php echo htmlspecialchars($row["ten_benh_nhan"]); ?> (Mã: <?php echo htmlspecialchars($row["ma_benh_nhan"]); ?>)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <div class="table-responsive bg-white p-3 rounded-3 shadow-sm">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Mã Lịch</th>
                                <th>Ngày giờ khám</th>
                                <th>Bác sĩ khám</th>
                                <th>Chẩn đoán & Kết luận</th>
                                <th>Danh sách thuốc đã uống trước đó</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $lichsu = $p->get_lichsu_kham_benh_chi_tiet($bn_id);
                            if ($lichsu && $lichsu->num_rows > 0) {
                                while ($ls = $lichsu->fetch_assoc()) {
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-primary">LK<?php echo str_pad($ls["lich_kham_id"], 4, "0", STR_PAD_LEFT); ?></td>
                                <td class="text-center"><?php echo $ls["ngay_gio_kham"]; ?></td>
                                <td><?php echo htmlspecialchars($ls["ten_bac_si"] ?? 'Chưa cập nhật'); ?></td>
                                <td>
                                    <strong class="text-danger">Chẩn đoán:</strong> <?php echo htmlspecialchars($ls["chan_doan"] ?? 'Chưa có'); ?><br>
                                    <strong>Triệu chứng:</strong> <?php echo htmlspecialchars($ls["trieu_chung"] ?? 'Không có'); ?><br>
                                    <small class="text-muted"><strong>Kết luận:</strong> <?php echo htmlspecialchars($ls["ket_luan"] ?? 'Không có'); ?></small>
                                </td>
                                <td>
                                    <?php 
                                    if (!empty($ls["ho_so_id"])) {
                                        $ds_thuoc = $p->get_thuoc_theo_hoso($ls["ho_so_id"]);
                                        if ($ds_thuoc && $ds_thuoc->num_rows > 0) {
                                            echo "<ul class='mb-0 ps-3'>";
                                            while ($t = $ds_thuoc->fetch_assoc()) {
                                                echo "<li><strong>{$t['ten_thuoc']}</strong>: {$t['so_luong']} {$t['don_vi_tinh']} <i>({$t['lieu_dung']})</i></li>";
                                            }
                                            echo "</ul>";
                                        } else {
                                            echo "<span class='text-muted fst-italic'>Không có đơn thuốc</span>";
                                        }
                                    } else {
                                        echo "<span class='text-muted fst-italic'>Chưa có hồ sơ khám</span>";
                                    }
                                    ?>
                                </td>
                            </tr>
                            <?php 
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted py-4'>Bệnh nhân này chưa có lịch sử chẩn đoán hoặc kê đơn nào hoàn thành.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer bg-white">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
<?php endif; ?>

<script>
function toggleChuyenTuyen(id) {
    var chk = document.getElementById('chkChuyenTuyen' + id);
    var khung = document.getElementById('khungChuyenTuyen' + id);
    if (chk.checked) {
        khung.style.display = 'block';
    } else {
        khung.style.display = 'none';
    }
}
</script>