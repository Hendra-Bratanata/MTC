<?php
// Function to get dashboard data from JSON
function getDashboardDataFromJson($dataFile = 'data.json') {
    $dashboardData = [];
    
    if (file_exists($dataFile)) {
        $jsonContent = file_get_contents($dataFile);
        $data = json_decode($jsonContent, true);
        
        if (isset($data['sheets']) && is_array($data['sheets'])) {
            foreach ($data['sheets'] as $sheet) {
                $sheetName = $sheet['name'];
                
                // Initialize sheet data
                $dashboardData[$sheetName] = [
                    'summary' => [
                        'totalWO' => $sheet['total_wo'],
                        'totalDTC' => $sheet['total_dtc'],
                        'totalDT' => $sheet['total_dt'],
                        'avgDT' => $sheet['avg_dt']
                    ],
                    'metadata' => [
                        'machineName' => $sheet['machine_name'],
                        'monthYear' => $sheet['month_year']
                    ],
                    'data' => []
                ];
                
                // Process individual work orders
                if (isset($sheet['data']) && is_array($sheet['data'])) {
                    foreach ($sheet['data'] as $row) {
                        // Skip summary rows
                        if (empty($row['no']) || $row['no'] === 'Cikande, Agustus 2025') {
                            continue;
                        }
                        
                        $dataRow = [
                            'no' => $row['no'],
                            'tanggal' => $row['tanggal'],
                            'jenisKerusakan' => $row['jenis_kerusakan'],
                            'jamLapor' => $row['jam_lapor'],
                            'mulai' => $row['mulai'],
                            'selesai' => $row['selesai'],
                            'respon' => $row['respon'],
                            'lamaWaktu' => $row['lama_waktu'],
                            'statusMesin' => $row['status_mesin'],
                            'downtime' => $row['downtime'],
                            'keterangan' => $row['keterangan'],
                            'solusi' => $row['solusi'],
                            'teknisi' => $row['teknisi'],
                            'shift' => $row['shift']
                        ];
                        
                        $dashboardData[$sheetName]['data'][] = $dataRow;
                    }
                }
            }
        }
    }
    
    return $dashboardData;
}

// Function to calculate totals from dashboard data
function calculateTotals($dashboardData) {
    $totalWO = 0;
    $totalDTC = 0;
    $totalDT = 0;
    $machineData = [];
    
    foreach ($dashboardData as $sheetName => $sheetData) {
        if (!empty($sheetData['summary'])) {
            $totalWO += $sheetData['summary']['totalWO'];
            $totalDTC += $sheetData['summary']['totalDTC'];
            $totalDT += $sheetData['summary']['totalDT'];
            
            $machineData[$sheetName] = [
                'wo' => $sheetData['summary']['totalWO'],
                'dtc' => $sheetData['summary']['totalDTC'],
                'dt' => $sheetData['summary']['totalDT'],
                'avgDT' => $sheetData['summary']['avgDT'],
                'machineName' => $sheetData['metadata']['machineName'],
                'monthYear' => $sheetData['metadata']['monthYear']
            ];
        }
    }
    
    $avgDTPerDTC = $totalDTC > 0 ? round($totalDT / $totalDTC, 2) : 0;
    
    return [
        'totalWO' => $totalWO,
        'totalDTC' => $totalDTC,
        'totalDT' => $totalDT,
        'avgDTPerDTC' => $avgDTPerDTC,
        'machineData' => $machineData
    ];
}

// Function to get problem analysis from JSON data
function getProblemAnalysis($dataFile = 'data.json') {
    $problemCounts = [];
    $shiftCounts = ['1.0' => 0, '2.0' => 0, '3.0' => 0];
    $teknisiCounts = [];
    
    if (file_exists($dataFile)) {
        $jsonContent = file_get_contents($dataFile);
        $data = json_decode($jsonContent, true);
        
        if (isset($data['sheets']) && is_array($data['sheets'])) {
            foreach ($data['sheets'] as $sheet) {
                if (isset($sheet['data']) && is_array($sheet['data'])) {
                    foreach ($sheet['data'] as $row) {
                        // Skip summary rows
                        if (empty($row['no']) || $row['no'] === 'Cikande, Agustus 2025') {
                            continue;
                        }
                        
                        // Count problem types
                        $jenisKerusakan = trim($row['jenis_kerusakan']);
                        if (!empty($jenisKerusakan)) {
                            if (!isset($problemCounts[$jenisKerusakan])) {
                                $problemCounts[$jenisKerusakan] = 0;
                            }
                            $problemCounts[$jenisKerusakan]++;
                        }
                        
                        // Count shift distribution
                        if (isset($row['shift']) && isset($shiftCounts[$row['shift']])) {
                            $shiftCounts[$row['shift']]++;
                        }
                        
                        // Count teknisi distribution
                        $teknisi = trim($row['teknisi']);
                        if (!empty($teknisi)) {
                            if (!isset($teknisiCounts[$teknisi])) {
                                $teknisiCounts[$teknisi] = 0;
                            }
                            $teknisiCounts[$teknisi]++;
                        }
                    }
                }
            }
        }
    }
    
    // Sort problems by count (top 10)
    arsort($problemCounts);
    $topProblems = array_slice($problemCounts, 0, 10, true);
    
    // Calculate shift percentages
    $totalShifts = array_sum($shiftCounts);
    $shiftPercentages = [];
    foreach ($shiftCounts as $shift => $count) {
        $shiftPercentages[$shift] = $totalShifts > 0 ? round(($count / $totalShifts) * 100, 1) : 0;
    }
    
    return [
        'topProblems' => $topProblems,
        'shiftCounts' => $shiftCounts,
        'shiftPercentages' => $shiftPercentages,
        'teknisiCounts' => $teknisiCounts
    ];
}

// Load data from JSON
$dataFile = 'data.json';
$dashboardData = getDashboardDataFromJson($dataFile);
$totals = calculateTotals($dashboardData);
$problemAnalysis = getProblemAnalysis($dataFile);

extract($totals);
extract($problemAnalysis);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Analisa WO Mesin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="assets/css/dashboard.css" rel="stylesheet">
</head>
<body>
    <!-- Header Section -->
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-0"><i class="fas fa-tachometer-alt me-2"></i>Dashboard Analisa WO Mesin</h1>
                    <p class="mb-0">PT. [Nama Perusahaan] - Agustus 2025</p>
                </div>
                <div class="col-md-6">
                    <!-- Data Source Info -->
                    <div class="data-source-info">
                        <div class="alert alert-info alert-sm mb-0">
                            <i class="fas fa-database me-2"></i>
                            <strong>Data Source:</strong> data.json 
                            <span class="ms-2">| Generated: <?php echo date('Y-m-d H:i:s'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- KPI Utama Section -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="kpi-card text-center">
                    <div class="kpi-value" id="totalWO"><?php echo number_format($totalWO); ?></div>
                    <div class="kpi-label">Total WO</div>
                    <small class="text-success"><i class="fas fa-arrow-up"></i> +12% vs bln lalu</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="kpi-card text-center">
                    <div class="kpi-value" id="totalDTC"><?php echo number_format($totalDTC); ?></div>
                    <div class="kpi-label">Total DTC</div>
                    <small class="text-danger"><i class="fas fa-arrow-down"></i> -5% vs bln lalu</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="kpi-card text-center">
                    <div class="kpi-value" id="totalDT"><?php echo number_format($totalDT); ?></div>
                    <div class="kpi-label">Total DT (menit)</div>
                    <small class="text-danger"><i class="fas fa-arrow-down"></i> -8% vs bln lalu</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="kpi-card text-center">
                    <div class="kpi-value" id="avgDTPerDTC"><?php echo number_format($avgDTPerDTC, 2); ?></div>
                    <div class="kpi-label">Rata-rata DT per DTC</div>
                    <small class="text-info"><i class="fas fa-minus"></i> Stabil</small>
                </div>
            </div>
        </div>

        <!-- Main Dashboard Grid -->
        <div class="row">
            <!-- Left Column -->
            <div class="col-md-8">
                <!-- Performansi Mesin Section -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="kpi-card text-center">
                            <div class="kpi-value">45.2</div>
                            <div class="kpi-label">MTBF (jam)</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="kpi-card text-center">
                            <div class="kpi-value" id="mttrValue"><?php echo number_format($avgDTPerDTC, 2); ?></div>
                            <div class="kpi-label">MTTR (menit)</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="kpi-card text-center">
                            <div class="kpi-value">Shift 2</div>
                            <div class="kpi-label">Shift Terbanyak (<?php echo $shiftPercentages['2.0']; ?>%)</div>
                        </div>
                    </div>
                </div>

                <!-- Analisa Per Mesin -->
                <div class="chart-container mb-4">
                    <h3 class="section-title"><i class="fas fa-industry me-2"></i>Analisa Per Mesin</h3>
                    <div class="status-legend"></div>
                    <div class="machine-grid" id="machineGrid">
                        <?php
                        $machineOrder = [
                            'Pinting 1 WDL', 'Pinting 2 WDL', 'Pinting 3 Bobst', 'Pinting 4 FUJI',
                            'Dry 1 WDL', 'Dry 2 WDL', 'Dry 3 Bobst', 'Dry 4 Bobst',
                            'Dry 5 OLY', 'Extrusion iMac', 'Inspection 1 iMac', 'Inspection 2 iMac',
                            'Slitting 1 iMac', 'Slitting 2 iMac', 'Slitting 3 iMac', 'Slitting 4 iMac',
                            'Slitting 5 iMac', 'Slitting 6 iMac', 'Slitting 7 HGH', 'Rewind 1 iMac',
                            'Rewind 2 iMac', 'Rewind 3 iMac', 'Rewind 4 iMac', 'Bag Making 1 FBZ',
                            'Bag Making 2 FBZ', 'Bag Making 3 ZhouTai', 'Lain - Lain'
                        ];
                        
                        foreach ($machineOrder as $machineName) {
                            if (isset($machineData[$machineName])) {
                                $data = $machineData[$machineName];
                                $dt = $data['dt'];
                                
                                // Determine status based on DT
                                if ($dt == 0) {
                                    $status = 'idle';
                                    $statusText = 'Idle';
                                    $statusClass = 'status-idle';
                                } elseif ($dt < 100) {
                                    $status = 'normal';
                                    $statusText = 'Normal';
                                    $statusClass = 'status-normal';
                                } elseif ($dt < 500) {
                                    $status = 'warning';
                                    $statusText = 'Warning';
                                    $statusClass = 'status-warning';
                                } else {
                                    $status = 'danger';
                                    $statusText = 'Danger';
                                    $statusClass = 'status-danger';
                                }
                                
                                echo '<div class="machine-card ' . $status . '" data-machine="' . htmlspecialchars($machineName) . '" data-wo="' . $data['wo'] . '" data-dt="' . $dt . '" data-status="' . $statusText . '">';
                                echo '<div class="machine-name">' . $machineName . '</div>';
                                echo '<div class="machine-stats">';
                                echo '<div class="stat-item">';
                                echo '<div class="stat-icon"><i class="fas fa-tools"></i></div>';
                                echo '<div class="stat-value">' . $data['wo'] . '</div>';
                                echo '<div class="stat-label">WO</div>';
                                echo '</div>';
                                echo '<div class="stat-item">';
                                echo '<div class="stat-icon"><i class="fas fa-exclamation-circle"></i></div>';
                                echo '<div class="stat-value">' . $data['dtc'] . '</div>';
                                echo '<div class="stat-label">DTC</div>';
                                echo '</div>';
                                echo '<div class="stat-item">';
                                echo '<div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>';
                                echo '<div class="stat-value">' . $dt . '</div>';
                                echo '<div class="stat-label">DT (menit)</div>';
                                echo '</div>';
                                echo '<div class="stat-item">';
                                echo '<div class="stat-icon"><i class="fas fa-chart-bar"></i></div>';
                                echo '<div class="stat-value">' . number_format($data['avgDT'], 1) . '</div>';
                                echo '<div class="stat-label">Avg DT</div>';
                                echo '</div>';
                                echo '<div class="stat-item status-item ' . $statusClass . '">';
                                echo '<div class="stat-icon"><i class="fas fa-info-circle"></i></div>';
                                echo '<div class="stat-value">' . $statusText . '</div>';
                                echo '<div class="stat-label">Status</div>';
                                echo '</div>';
                                echo '</div></div>';
                            }
                        }
                        ?>
                    </div>
                </div>

                <!-- Additional Charts Section -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="chart-container">
                            <h3 class="section-title"><i class="fas fa-chart-bar me-2"></i>Performansi Mesin</h3>
                            <canvas id="machinePerformanceChart" height="200"></canvas>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="chart-container">
                            <h3 class="section-title"><i class="fas fa-chart-pie me-2"></i>Distribusi Masalah</h3>
                            <canvas id="problemDistributionChart" height="200"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Trend Downtime Section -->
                <div class="chart-container mb-4">
                    <h3 class="section-title"><i class="fas fa-chart-line me-2"></i>Trend Downtime Harian</h3>
                    <canvas id="trendChart" height="100"></canvas>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-4">
                <!-- Top 10 Masalah Mesin -->
                <div class="top-problems mb-4">
                    <h3 class="section-title"><i class="fas fa-exclamation-triangle me-2"></i>Top 10 Jenis Kerusakan</h3>
                    <?php
                    $problemIcons = [
                        'Selang Angin Bocor' => 'fas fa-wind text-primary',
                        'Bearing Rusak' => 'fas fa-cog text-warning',
                        'EPC Error' => 'fas fa-microchip text-info',
                        'Dancer Coating Error' => 'fas fa-balance-scale text-success',
                        'Angin Tekor' => 'fas fa-compress-arrows-alt text-danger',
                        'Register Error' => 'fas fa-sync text-secondary',
                        'Rotary Joint Bocor' => 'fas fa-circle-notch text-dark',
                        'Contactor Rusak' => 'fas fa-bolt text-warning',
                        'Inverter Error' => 'fas fa-plug text-info',
                        'Pompa Macet' => 'fas fa-tint text-success'
                    ];
                    
                    $badgeColors = ['bg-primary', 'bg-warning', 'bg-info', 'bg-success', 'bg-danger', 'bg-secondary', 'bg-dark', 'bg-warning', 'bg-info', 'bg-success'];
                    
                    $index = 0;
                    foreach ($topProblems as $problem => $count) {
                        $iconClass = $problemIcons[$problem] ?? 'fas fa-tools text-muted';
                        $badgeColor = $badgeColors[$index] ?? 'bg-secondary';
                        
                        echo '<div class="problem-item">';
                        echo '<span><i class="' . $iconClass . ' me-2"></i>' . htmlspecialchars($problem) . '</span>';
                        echo '<span class="badge ' . $badgeColor . '">' . $count . ' WO</span>';
                        echo '</div>';
                        
                        $index++;
                    }
                    ?>
                </div>

                <!-- Shift Analysis Section -->
                <div class="chart-container">
                    <h3 class="section-title"><i class="fas fa-clock me-2"></i>Shift Analysis</h3>
                    <div class="shift-analysis mb-3">
                        <div class="shift-card">
                            <div class="kpi-value"><?php echo $shiftPercentages['1.0']; ?>%</div>
                            <div class="kpi-label">Shift 1</div>
                            <small><?php echo $shiftCounts['1.0']; ?> WO</small>
                        </div>
                        <div class="shift-card">
                            <div class="kpi-value"><?php echo $shiftPercentages['2.0']; ?>%</div>
                            <div class="kpi-label">Shift 2</div>
                            <small><?php echo $shiftCounts['2.0']; ?> WO</small>
                        </div>
                        <div class="shift-card">
                            <div class="kpi-value"><?php echo $shiftPercentages['3.0']; ?>%</div>
                            <div class="kpi-label">Shift 3</div>
                            <small><?php echo $shiftCounts['3.0']; ?> WO</small>
                        </div>
                    </div>
                    <canvas id="shiftChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Modal Components -->
    <?php require_once 'components/modals.php'; ?>

    <!-- Dashboard Footer -->
    <div class="dashboard-footer">
        <div class="container">
            <p>&copy; 2025 PT. [Nama Perusahaan] - Dashboard Analisa WO Mesin. All rights reserved.</p>
            <p class="small">Generated on <?php echo date('Y-m-d H:i:s'); ?> | Total Mesin: <?php echo count($machineData); ?> | Total WO: <span id="footerTotalWO"><?php echo $totalWO; ?></span> | Total DT: <span id="footerTotalDT"><?php echo $totalDT; ?></span> menit</p>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/dashboard.js"></script>
    
    <script>
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Bootstrap tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Add machine card hover effects
            document.querySelectorAll('.machine-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(5px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0) scale(1)';
                });
            });

            // Add click animation to buttons
            document.querySelectorAll('.btn').forEach(button => {
                button.addEventListener('click', function() {
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 100);
                });
            });

            // Print functionality
            document.getElementById('printButton')?.addEventListener('click', function() {
                window.print();
            });

            // Settings functionality
            document.getElementById('settingsButton')?.addEventListener('click', function() {
                alert('Settings panel will be implemented soon!');
            });

            // Help functionality
            document.getElementById('helpButton')?.addEventListener('click', function() {
                alert('Help documentation will be available soon!');
            });
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+R or F5 to refresh
            if ((e.ctrlKey && e.key === 'r') || e.key === 'F5') {
                e.preventDefault();
                if (window.dashboard) {
                    window.dashboard.refreshData();
                }
            }
            
            // Ctrl+F to focus search
            if (e.ctrlKey && e.key === 'f') {
                e.preventDefault();
                const searchInput = document.getElementById('searchInput');
                if (searchInput) {
                    searchInput.focus();
                }
            }
            
            // Escape to close modals
            if (e.key === 'Escape') {
                const modals = document.querySelectorAll('.modal.show');
                modals.forEach(modal => {
                    const modalInstance = bootstrap.Modal.getInstance(modal);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                });
            }
        });

        // Handle window resize for responsive charts
        let resizeTimeout;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(function() {
                if (window.dashboard && window.dashboard.charts) {
                    Object.values(window.dashboard.charts).forEach(chart => {
                        if (chart && typeof chart.resize === 'function') {
                            chart.resize();
                        }
                    });
                }
            }, 250);
        });

        // Add print styles
        const printStyles = document.createElement('style');
        printStyles.textContent = `
            @media print {
                .dashboard-header {
                    background: #667eea !important;
                    -webkit-print-color-adjust: exact;
                }
                
                .btn-group, .no-print {
                    display: none !important;
                }
                
                .kpi-card, .chart-container, .top-problems {
                    break-inside: avoid;
                    page-break-inside: avoid;
                }
                
                .machine-grid {
                    display: grid !important;
                    grid-template-columns: repeat(3, 1fr) !important;
                }
                
                body {
                    font-size: 12px;
                }
                
                .kpi-value {
                    font-size: 1.8rem !important;
                }
            }
        `;
        document.head.appendChild(printStyles);
    </script>
</body>
</html>
