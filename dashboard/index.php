<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}
require_once __DIR__ . '/../connection.php';

// Helper: safely fetch a scalar count. Keep the dashboard available if a query fails.
function dashboardCount(mysqli $con, string $sql): int
{
    $result = mysqli_query($con, $sql);
    if (!$result) return 0;
    $row = mysqli_fetch_row($result);
    return (int)($row[0] ?? 0);
}
function dashboardDaily(mysqli $con, string $table, string $dateColumn, string $start, string $end): array
{
    $allowed = [
        'assignments' => ['created_date'],
        'user' => ['created_at'],
        'mahasiswa' => ['created_at']
    ];
    if (!isset($allowed[$table]) || !in_array($dateColumn, $allowed[$table], true)) return [];
    $sql = "SELECT DATE(`$dateColumn`) AS day_key, COUNT(*) AS total
            FROM `$table`
            WHERE `$dateColumn` >= ? AND `$dateColumn` < DATE_ADD(?, INTERVAL 1 DAY)
            GROUP BY DATE(`$dateColumn`)";
    $stmt = mysqli_prepare($con, $sql);
    if (!$stmt) return [];
    mysqli_stmt_bind_param($stmt, 'ss', $start, $end);
    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return [];
    }
    $result = mysqli_stmt_get_result($stmt);
    $values = [];
    while ($row = mysqli_fetch_assoc($result)) $values[$row['day_key']] = (int)$row['total'];
    mysqli_stmt_close($stmt);
    return $values;
}

$timezone = new DateTimeZone('Asia/Jakarta');
$today = new DateTimeImmutable('today', $timezone);
$weekStart = $today->modify('monday this week');
$monthStart = $today->modify('first day of this month');
$weekEnd = $today;
$monthEnd = $today;

$totalTasks = dashboardCount($con, 'SELECT COUNT(*) FROM assignments');
$totalStudents = dashboardCount($con, 'SELECT COUNT(*) FROM mahasiswa');
$totalPrograms = dashboardCount($con, 'SELECT COUNT(*) FROM prodi');
$totalUsers = dashboardCount($con, "SELECT COUNT(*) FROM `user`");

$taskMonth = dashboardDaily($con, 'assignments', 'created_date', $monthStart->format('Y-m-d'), $monthEnd->format('Y-m-d'));
$userMonth = dashboardDaily($con, 'user', 'created_at', $monthStart->format('Y-m-d'), $monthEnd->format('Y-m-d'));
$studentMonth = dashboardDaily($con, 'mahasiswa', 'created_at', $monthStart->format('Y-m-d'), $monthEnd->format('Y-m-d'));
$taskWeek = dashboardDaily($con, 'assignments', 'created_date', $weekStart->format('Y-m-d'), $weekEnd->format('Y-m-d'));
$userWeek = dashboardDaily($con, 'user', 'created_at', $weekStart->format('Y-m-d'), $weekEnd->format('Y-m-d'));
$studentWeek = dashboardDaily($con, 'mahasiswa', 'created_at', $weekStart->format('Y-m-d'), $weekEnd->format('Y-m-d'));

$monthLabels = $taskMonthValues = $userMonthValues = $studentMonthValues = [];
$period = new DatePeriod($monthStart, new DateInterval('P1D'), $today->modify('+1 day'));
foreach ($period as $day) {
    $key = $day->format('Y-m-d');
    $monthLabels[] = $day->format('d M');
    $taskMonthValues[] = $taskMonth[$key] ?? 0;
    $userMonthValues[] = $userMonth[$key] ?? 0;
    $studentMonthValues[] = $studentMonth[$key] ?? 0;
}
$weekLabels = $taskWeekValues = $userWeekValues = $studentWeekValues = [];
$period = new DatePeriod($weekStart, new DateInterval('P1D'), $weekEnd->modify('+1 day'));
foreach ($period as $day) {
    $key = $day->format('Y-m-d');
    $weekLabels[] = $day->format('D, d M');
    $taskWeekValues[] = $taskWeek[$key] ?? 0;
    $userWeekValues[] = $userWeek[$key] ?? 0;
    $studentWeekValues[] = $studentWeek[$key] ?? 0;
}
$weekTotal = array_sum($taskWeekValues) + array_sum($userWeekValues) + array_sum($studentWeekValues);

$recentTasks = [];
$recentResult = mysqli_query($con, "SELECT id, title, created_date, deadline FROM assignments ORDER BY created_date DESC LIMIT 8");
if ($recentResult) while ($row = mysqli_fetch_assoc($recentResult)) $recentTasks[] = $row;

$chartData = [
    'month' => ['labels' => $monthLabels, 'tasks' => $taskMonthValues, 'users' => $userMonthValues, 'students' => $studentMonthValues],
    'week' => ['labels' => $weekLabels, 'tasks' => $taskWeekValues, 'users' => $userWeekValues, 'students' => $studentWeekValues]
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <title>Dashboard | EEPISubmit</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../assets/images/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="../assets/fonts/tabler-icons.min.css">
    <link rel="stylesheet" href="../assets/fonts/feather.css">
    <link rel="stylesheet" href="../assets/fonts/fontawesome.css">
    <link rel="stylesheet" href="../assets/fonts/material.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/style-preset.css">
</head>

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">
    <?php include __DIR__ . '/../components.php'; ?>
    <div class="pc-container">
        <div class="pc-content">
            <div class="page-header">
                <div class="page-block">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <div class="page-header-title">
                                <h5 class="m-b-10">Dashboard</h5>
                            </div>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Dashboard</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-2 f-w-400 text-muted">Total Page Views</h6>
                            <h3 class="mb-1"><?= number_format($totalTasks) ?></h3>
                            <p class="mb-0 text-muted text-sm">Total task yang tersimpan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-2 f-w-400 text-muted">Total Users</h6>

                            <h3 class="mb-1">
                                <?= number_format($totalUsers) ?>
                            </h3>

                            <p class="mb-0 text-muted text-sm">
                                Total akun pengguna terdaftar
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-2 f-w-400 text-muted">Total Order</h6>
                            <h3 class="mb-1"><?= number_format($totalStudents) ?></h3>
                            <p class="mb-0 text-muted text-sm">Total data mahasiswa</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-2 f-w-400 text-muted">Total Sales</h6>
                            <h3 class="mb-1"><?= number_format($totalPrograms) ?></h3>
                            <p class="mb-0 text-muted text-sm">Total program studi</p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-8 col-md-12">
                    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                        <h5 class="mb-0">Unique Visitor</h5>
                        <ul class="nav nav-pills" id="visitor-tabs" role="tablist">
                            <li class="nav-item"><button class="nav-link" id="month-tab" data-bs-toggle="pill" data-bs-target="#month-panel" type="button" role="tab">Month</button></li>
                            <li class="nav-item"><button class="nav-link active" id="week-tab" data-bs-toggle="pill" data-bs-target="#week-panel" type="button" role="tab">Week</button></li>
                        </ul>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="tab-pane fade" id="month-panel" role="tabpanel">
                                    <div id="visitor-month-chart"></div>
                                </div>
                                <div class="tab-pane fade show active" id="week-panel" role="tabpanel">
                                    <div id="visitor-week-chart"></div>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-3 mt-3 text-muted small"><span><i class="ti ti-circle-filled text-primary me-1"></i>Task</span><span><i class="ti ti-circle-filled text-info me-1"></i>User</span><span><i class="ti ti-circle-filled text-warning me-1"></i>Student</span></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-md-12">
                    <h5 class="mb-3">Income Overview</h5>
                    <div class="card">
                        <div class="card-body">
                            <h6 class="mb-2 text-muted">Penambahan data minggu ini</h6>
                            <h3 class="mb-1"><?= number_format($weekTotal) ?></h3>
                            <p class="text-muted small">Total task, user, dan student baru per hari</p>
                            <div id="income-overview-chart"></div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <h5 class="mb-3">Recent Tasks</h5>
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead>
                                        <tr>
                                            <th>Task</th>
                                            <th>Tanggal dibuat</th>
                                            <th>Deadline</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!$recentTasks): ?><tr>
                                                <td colspan="4" class="text-center text-muted py-4">Belum ada data task.</td>
                                            </tr><?php else: foreach ($recentTasks as $task): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars(date('d M Y', strtotime($task['created_date'])), ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><?= htmlspecialchars(date('d M Y H:i', strtotime($task['deadline'])), ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td class="text-end"><a class="btn btn-sm btn-light-primary" href="../assignments/preview.php?id=<?= (int)$task['id'] ?>">Detail</a></td>
                                                </tr>
                                        <?php endforeach;
                                                endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="pc-footer">
        <div class="footer-wrapper container-fluid">
            <div class="row">
                <div class="col-sm my-1">
                    <p class="m-0">EEPISubmit</p>
                </div>
            </div>
        </div>
    </footer>
    <script src="../assets/js/plugins/apexcharts.min.js"></script>
    <script src="../assets/js/plugins/popper.min.js"></script>
    <script src="../assets/js/plugins/simplebar.min.js"></script>
    <script src="../assets/js/plugins/bootstrap.min.js"></script>
    <script src="../assets/js/fonts/custom-font.js"></script>
    <script src="../assets/js/pcoded.js"></script>
    <script src="../assets/js/plugins/feather.min.js"></script>
    <script>
        const dashboardSeries = <?= json_encode($chartData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

        function renderDashboardChart(selector, period, height) {
            const data = dashboardSeries[period];
            const node = document.querySelector(selector);
            if (!node || node.dataset.rendered === '1') return;
            node.dataset.rendered = '1';
            new ApexCharts(node, {
                chart: {
                    type: 'area',
                    height,
                    toolbar: {
                        show: false
                    },
                    animations: {
                        enabled: true
                    }
                },
                series: [{
                        name: 'Task',
                        data: data.tasks
                    },
                    {
                        name: 'User',
                        data: data.users
                    },
                    {
                        name: 'Student',
                        data: data.students
                    }
                ],
                colors: ['#1890ff', '#13c2c2', '#faad14'],
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth',
                    width: 2
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        opacityFrom: 0.28,
                        opacityTo: 0.04
                    }
                },
                xaxis: {
                    categories: data.labels,
                    labels: {
                        rotate: -35,
                        trim: true
                    }
                },
                yaxis: {
                    min: 0,
                    forceNiceScale: true,
                    labels: {
                        formatter: value => Math.round(value)
                    }
                },
                tooltip: {
                    shared: true,
                    intersect: false
                },
                legend: {
                    position: 'top'
                },
                noData: {
                    text: 'Belum ada data pada periode ini'
                },
                grid: {
                    strokeDashArray: 4
                }
            }).render();
        }

        function renderIncomeChart() {
            const node = document.querySelector('#income-overview-chart');
            if (!node || node.dataset.rendered === '1') return;
            node.dataset.rendered = '1';
            const data = dashboardSeries.week;
            new ApexCharts(node, {
                chart: {
                    type: 'bar',
                    height: 270,
                    stacked: true,
                    toolbar: {
                        show: false
                    }
                },
                series: [{
                        name: 'Task',
                        data: data.tasks
                    },
                    {
                        name: 'User',
                        data: data.users
                    },
                    {
                        name: 'Student',
                        data: data.students
                    }
                ],
                colors: ['#1890ff', '#13c2c2', '#faad14'],
                plotOptions: {
                    bar: {
                        columnWidth: '48%',
                        borderRadius: 4
                    }
                },
                dataLabels: {
                    enabled: false
                },
                xaxis: {
                    categories: data.labels
                },
                yaxis: {
                    min: 0,
                    forceNiceScale: true,
                    labels: {
                        formatter: value => Math.round(value)
                    }
                },
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    shared: true
                },
                grid: {
                    strokeDashArray: 4
                }
            }).render();
        }
        document.addEventListener('DOMContentLoaded', () => {
            renderDashboardChart('#visitor-week-chart', 'week', 350);
            renderIncomeChart();
            document.getElementById('month-tab')?.addEventListener('shown.bs.tab', () => renderDashboardChart('#visitor-month-chart', 'month', 350));
        });
    </script>
    <script>
        layout_change('light');
        change_box_container('false');
        layout_rtl_change('false');
        preset_change('preset-1');
        font_change('Public-Sans');
    </script>
</body>

</html>