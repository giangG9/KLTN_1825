<?php
// Kiểm tra nếu chưa có session thì mới gọi start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("control/c_qlphkh.php");
$p = new C_qlphkh();

// Nhận tham số lọc theo thời gian (định dạng Y-m-d từ input type="date")
$tu_ngay = isset($_GET['tu_ngay']) ? trim($_GET['tu_ngay']) : '';
$den_ngay = isset($_GET['den_ngay']) ? trim($_GET['den_ngay']) : '';

$ts_tu = !empty($tu_ngay) ? strtotime($tu_ngay . ' 00:00:00') : null;
$ts_den = !empty($den_ngay) ? strtotime($den_ngay . ' 23:59:59') : null;

// Nếu người dùng nhập ngược (từ ngày > đến ngày) thì tự đảo lại cho hợp lý
if ($ts_tu !== null && $ts_den !== null && $ts_tu > $ts_den) {
    [$tu_ngay, $den_ngay] = [$den_ngay, $tu_ngay];
    [$ts_tu, $ts_den] = [$ts_den, $ts_tu];
}

// Lấy danh sách hóa đơn từ CSDL
$ds_hd = $p->get_ds_hoadon();

$tong_doanh_thu = 0;
$so_don_thanh_toan = 0;
$doanh_thu_theo_ngay = [];

if ($ds_hd && $ds_hd->num_rows > 0) {
    while ($hd = $ds_hd->fetch_assoc()) {
        if ($hd['trang_thai_thanh_toan'] == 'da_thanh_toan') {
            $ts_hd = strtotime($hd['ngay_tao']);
            if ($ts_hd === false) {
                continue;
            }

            // Kiểm tra điều kiện lọc theo khoảng thời gian
            if ($ts_tu !== null && $ts_hd < $ts_tu) {
                continue;
            }
            if ($ts_den !== null && $ts_hd > $ts_den) {
                continue;
            }

            $tien = (float)$hd['tong_tien'];
            $tong_doanh_thu += $tien;
            $so_don_thanh_toan++;

            $key_ngay = date('Y-m-d', $ts_hd);
            $label_ngay = date('d/m/Y', $ts_hd);

            if (!isset($doanh_thu_theo_ngay[$key_ngay])) {
                $doanh_thu_theo_ngay[$key_ngay] = [
                    'label' => $label_ngay,
                    'total' => 0
                ];
            }
            $doanh_thu_theo_ngay[$key_ngay]['total'] += $tien;
        }
    }
}

ksort($doanh_thu_theo_ngay);

$chart_labels = [];
$chart_values = [];
foreach ($doanh_thu_theo_ngay as $item) {
    $chart_labels[] = $item['label'];
    $chart_values[] = $item['total'];
}

$labels = json_encode($chart_labels, JSON_UNESCAPED_UNICODE);
$data = json_encode($chart_values);

// Các mốc thời gian cho nút lọc nhanh
$today = date('Y-m-d');
$last_7_days = date('Y-m-d', strtotime('-6 days'));
$first_of_month = date('Y-m-01');
$end_of_month = date('Y-m-t');

// Xác định preset đang chọn để làm nổi bật nút
$active_preset = '';
if ($tu_ngay === $today && $den_ngay === $today) {
    $active_preset = 'today';
} elseif ($tu_ngay === $last_7_days && $den_ngay === $today) {
    $active_preset = '7days';
} elseif ($tu_ngay === $first_of_month && $den_ngay === $end_of_month) {
    $active_preset = 'month';
} elseif ($tu_ngay === '' && $den_ngay === '') {
    $active_preset = 'all';
}
?>

<style>
    .revenue-dashboard {
        --navy-primary: #0f294a;
        --navy-accent: #1d4ed8;
        --teal-accent: #0284c7;
        --emerald-accent: #059669;
        --surface-bg: #f4f7fb;
        --card-bg: #ffffff;
        --border-subtle: #e2e8f0;
        --text-main: #0f172a;
        --text-muted: #64748b;
        font-family: inherit;
        color: var(--text-main);
    }

    .revenue-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .revenue-title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
        font-size: 1.35rem;
        font-weight: 700;
        color: var(--navy-primary);
        letter-spacing: -0.01em;
    }

    .revenue-title-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: linear-gradient(135deg, #0f294a 0%, #1d4ed8 100%);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        box-shadow: 0 4px 10px rgba(15, 41, 74, 0.16);
    }

    .revenue-subtitle {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin: 2px 0 0 0;
    }

    .panel-card {
        background: var(--card-bg);
        border: 1px solid var(--border-subtle);
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        transition: box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .panel-card:hover {
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
    }

    .filter-card {
        padding: 18px 20px;
        margin-bottom: 20px;
    }

    .filter-label {
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--text-muted);
        margin-bottom: 6px;
        display: block;
    }

    .filter-input {
        height: 40px;
        border-radius: 9px;
        border: 1px solid #cbd5e1;
        font-size: 0.9rem;
        color: var(--text-main);
        padding: 6px 12px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .filter-input:focus {
        border-color: var(--navy-accent);
        box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.12);
    }

    .btn-filter-primary {
        height: 40px;
        padding: 0 18px;
        border-radius: 9px;
        background: var(--navy-primary);
        border: 1px solid var(--navy-primary);
        color: #fff;
        font-weight: 600;
        font-size: 0.88rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s ease;
    }

    .btn-filter-primary:hover {
        background: #163a66;
        border-color: #163a66;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-preset {
        height: 36px;
        padding: 0 13px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
        font-size: 0.83rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.15s ease;
    }

    .btn-preset:hover {
        background: #eff6ff;
        border-color: #93c5fd;
        color: var(--navy-accent);
    }

    .btn-preset.active {
        background: #e0f2fe;
        border-color: #38bdf8;
        color: #0369a1;
        font-weight: 600;
    }

    .btn-reset-filter {
        height: 36px;
        padding: 0 13px;
        border-radius: 8px;
        background: #fff5f5;
        border: 1px solid #fecaca;
        color: #dc2626;
        font-size: 0.83rem;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.15s ease;
    }

    .btn-reset-filter:hover {
        background: #fee2e2;
        border-color: #fca5a5;
        color: #b91c1c;
    }

    .filter-status-bar {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px dashed #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 0.84rem;
        color: var(--text-muted);
    }

    .filter-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        color: var(--navy-primary);
        padding: 4px 10px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .kpi-card {
        position: relative;
        overflow: hidden;
        padding: 20px 22px;
        border-radius: 14px;
        background: var(--card-bg);
        border: 1px solid var(--border-subtle);
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.07);
    }

    .kpi-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        width: 4px;
    }

    .kpi-card--revenue::before {
        background: var(--emerald-accent);
    }

    .kpi-card--invoices::before {
        background: var(--teal-accent);
    }

    .kpi-label {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-muted);
        margin-bottom: 6px;
    }

    .kpi-value {
        font-size: 1.65rem;
        font-weight: 800;
        color: var(--navy-primary);
        margin: 0;
        line-height: 1.2;
    }

    .kpi-value--revenue {
        color: var(--emerald-accent);
    }

    .kpi-value--invoices {
        color: var(--teal-accent);
    }

    .kpi-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .kpi-icon-box--revenue {
        background: #ecfdf5;
        color: var(--emerald-accent);
    }

    .kpi-icon-box--invoices {
        background: #f0f9ff;
        color: var(--teal-accent);
    }

    .chart-card {
        padding: 22px 24px;
    }

    .chart-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding-bottom: 14px;
        margin-bottom: 18px;
        border-bottom: 1px solid #f1f5f9;
    }

    .chart-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: var(--navy-primary);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .chart-canvas-wrap {
        position: relative;
        height: 360px;
        width: 100%;
    }

    .empty-chart-state {
        height: 360px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: var(--text-muted);
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        padding: 24px;
    }

    .empty-chart-state i {
        font-size: 2rem;
        color: #94a3b8;
        margin-bottom: 10px;
    }
</style>

<div class="container-fluid revenue-dashboard py-2">
    <!-- Tiêu đề trang -->
    <div class="revenue-header">
        <div>
            <h3 class="revenue-title">
                <span class="revenue-title-icon">
                    <i class="fas fa-chart-bar"></i>
                </span>
                Thống Kê &amp; Biểu Đồ Doanh Thu Viện Phí
            </h3>
            <p class="revenue-subtitle">Theo dõi doanh thu đã thanh toán và lưu lượng hóa đơn hoàn tất theo thời gian</p>
        </div>
    </div>

    <!-- Bộ lọc theo thời gian -->
    <div class="panel-card filter-card">
        <form method="GET" id="filterForm" class="row g-3 align-items-end">
            <?php
            foreach ($_GET as $k => $v) {
                if (!in_array($k, ['tu_ngay', 'den_ngay']) && is_scalar($v)) {
                    echo '<input type="hidden" name="' . htmlspecialchars($k, ENT_QUOTES) . '" value="' . htmlspecialchars($v, ENT_QUOTES) . '">';
                }
            }
            ?>
            <div class="col-sm-6 col-lg-3">
                <label for="tu_ngay" class="filter-label">Từ ngày</label>
                <input type="date" id="tu_ngay" name="tu_ngay" class="form-control filter-input"
                       value="<?php echo htmlspecialchars($tu_ngay, ENT_QUOTES); ?>">
            </div>
            <div class="col-sm-6 col-lg-3">
                <label for="den_ngay" class="filter-label">Đến ngày</label>
                <input type="date" id="den_ngay" name="den_ngay" class="form-control filter-input"
                       value="<?php echo htmlspecialchars($den_ngay, ENT_QUOTES); ?>">
            </div>
            <div class="col-lg-6">
                <label class="filter-label d-none d-lg-block">Thao tác &amp; mốc nhanh</label>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <button type="submit" class="btn btn-filter-primary">
                        <i class="fas fa-filter"></i> Lọc dữ liệu
                    </button>
                    <button type="button" class="btn btn-preset <?php echo $active_preset === 'today' ? 'active' : ''; ?>"
                            onclick="setDateRange('<?php echo $today; ?>', '<?php echo $today; ?>')">
                        Hôm nay
                    </button>
                    <button type="button" class="btn btn-preset <?php echo $active_preset === '7days' ? 'active' : ''; ?>"
                            onclick="setDateRange('<?php echo $last_7_days; ?>', '<?php echo $today; ?>')">
                        7 ngày qua
                    </button>
                    <button type="button" class="btn btn-preset <?php echo $active_preset === 'month' ? 'active' : ''; ?>"
                            onclick="setDateRange('<?php echo $first_of_month; ?>', '<?php echo $end_of_month; ?>')">
                        Tháng này
                    </button>
                    <button type="button" class="btn btn-reset-filter"
                            onclick="setDateRange('', '')">
                        <i class="fas fa-rotate-left"></i> Đặt lại
                    </button>
                </div>
            </div>
        </form>

        <div class="filter-status-bar">
            <span>
                <i class="far fa-calendar-check me-1 text-primary"></i>
                Kỳ thống kê:
                <strong class="text-dark">
                    <?php
                    if ($tu_ngay === '' && $den_ngay === '') {
                        echo 'Tất cả thời gian';
                    } else {
                        $from_txt = $tu_ngay !== '' ? date('d/m/Y', strtotime($tu_ngay)) : 'Từ đầu';
                        $to_txt = $den_ngay !== '' ? date('d/m/Y', strtotime($den_ngay)) : 'Hiện tại';
                        echo $from_txt . ' &rarr; ' . $to_txt;
                    }
                    ?>
                </strong>
            </span>
            <span class="filter-badge">
                <i class="fas fa-check-circle text-success"></i> Trạng thái: Đã thanh toán
            </span>
        </div>
    </div>

    <!-- Thẻ KPI -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="kpi-card kpi-card--revenue">
                <div class="d-flex justify-content-between align-items-center gap-3">
                    <div>
                        <div class="kpi-label">Tổng Doanh Thu Đã Thu</div>
                        <h3 class="kpi-value kpi-value--revenue">
                            <?php echo number_format($tong_doanh_thu, 0, ',', '.'); ?> <span class="fs-6 fw-semibold">VNĐ</span>
                        </h3>
                    </div>
                    <div class="kpi-icon-box kpi-icon-box--revenue">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="kpi-card kpi-card--invoices">
                <div class="d-flex justify-content-between align-items-center gap-3">
                    <div>
                        <div class="kpi-label">Số Hóa Đơn Hoàn Tất</div>
                        <h3 class="kpi-value kpi-value--invoices">
                            <?php echo number_format($so_don_thanh_toan, 0, ',', '.'); ?> <span class="fs-6 fw-semibold">Hóa đơn</span>
                        </h3>
                    </div>
                    <div class="kpi-icon-box kpi-icon-box--invoices">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ doanh thu -->
    <div class="panel-card chart-card">
        <div class="chart-header">
            <h5 class="chart-title">
                <i class="fas fa-chart-line text-primary"></i>
                Biểu đồ tăng trưởng doanh thu theo ngày
            </h5>
            <span class="badge bg-light text-secondary border fw-normal px-3 py-2 rounded-pill">
                Đơn vị: VNĐ
            </span>
        </div>

        <?php if (count($chart_values) > 0): ?>
            <div class="chart-canvas-wrap">
                <canvas id="revenueChart"></canvas>
            </div>
        <?php else: ?>
            <div class="empty-chart-state">
                <i class="fas fa-chart-column"></i>
                <div class="fw-semibold text-secondary mb-1">Không có dữ liệu doanh thu trong khoảng thời gian đã chọn</div>
                <div class="small">Hãy thử đổi khoảng ngày hoặc bấm <strong>Đặt lại</strong> để xem toàn bộ dữ liệu.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function setDateRange(fromDate, toDate) {
        document.getElementById('tu_ngay').value = fromDate;
        document.getElementById('den_ngay').value = toDate;
        document.getElementById('filterForm').submit();
    }

    const chartCanvas = document.getElementById('revenueChart');
    if (chartCanvas) {
        const ctx = chartCanvas.getContext('2d');
        const gradientFill = ctx.createLinearGradient(0, 0, 0, 350);
        gradientFill.addColorStop(0, 'rgba(15, 41, 74, 0.82)');
        gradientFill.addColorStop(1, 'rgba(2, 132, 199, 0.45)');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo $labels; ?>,
                datasets: [{
                    label: 'Doanh thu (VNĐ)',
                    data: <?php echo $data; ?>,
                    backgroundColor: gradientFill,
                    hoverBackgroundColor: '#0f294a',
                    borderColor: '#0f294a',
                    borderWidth: 1,
                    borderRadius: 6,
                    maxBarThickness: 48
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#f8fafc',
                        bodyColor: '#e2e8f0',
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            title: function(items) {
                                return 'Ngày: ' + items[0].label;
                            },
                            label: function(context) {
                                return 'Doanh thu: ' + Number(context.raw || 0).toLocaleString('vi-VN') + ' VNĐ';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#475569',
                            font: {
                                size: 12
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: {
                            dash: [4, 4]
                        },
                        grid: {
                            color: '#e2e8f0'
                        },
                        ticks: {
                            color: '#475569',
                            font: {
                                size: 12
                            },
                            callback: function(value) {
                                return Number(value).toLocaleString('vi-VN') + ' đ';
                            }
                        }
                    }
                }
            }
        });
    }
</script>