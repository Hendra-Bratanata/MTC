<?php
echo "=== ANALISA DATA EXCEL YANG TELAH DIEKSTRAK ===\n\n";

// Baca shared strings
$sharedStringsFile = 'temp_excel_extract/xl/sharedStrings.xml';
$sharedStrings = [];

if (file_exists($sharedStringsFile)) {
    $xml = simplexml_load_file($sharedStringsFile);
    if ($xml) {
        foreach ($xml->si as $si) {
            $sharedStrings[] = (string)$si->t;
        }
        echo "✓ Shared strings loaded: " . count($sharedStrings) . " strings\n";
    } else {
        echo "ERROR: Cannot load shared strings\n";
        exit(1);
    }
} else {
    echo "ERROR: sharedStrings.xml not found\n";
    exit(1);
}

// Baca workbook untuk sheet names
$workbookFile = 'temp_excel_extract/xl/workbook.xml';
$sheetNames = [];

if (file_exists($workbookFile)) {
    $xml = simplexml_load_file($workbookFile);
    if ($xml) {
        foreach ($xml->sheets->sheet as $sheet) {
            $sheetId = (string)$sheet['sheetId'];
            $sheetName = (string)$sheet['name'];
            $sheetNames[$sheetId] = $sheetName;
        }
        echo "✓ Sheet names loaded: " . count($sheetNames) . " sheets\n\n";
    } else {
        echo "ERROR: Cannot load workbook\n";
        exit(1);
    }
} else {
    echo "ERROR: workbook.xml not found\n";
    exit(1);
}

// Fungsi untuk convert Excel date ke readable format
function excelDateToDate($excelDate) {
    if (empty($excelDate)) return '';
    // Convert to float first
    $excelDate = (float)$excelDate;
    $unixDate = ($excelDate - 25569) * 86400;
    return date('Y-m-d', $unixDate);
}

// Fungsi untuk convert Excel time ke menit
function excelTimeToMinutes($excelTime) {
    if (empty($excelTime)) return 0;
    // Convert to float first
    $excelTime = (float)$excelTime;
    return round($excelTime * 1440, 2); // 1440 menit dalam sehari
}

// Analisa semua sheets
$allData = [];
$summary = [];

foreach ($sheetNames as $sheetId => $sheetName) {
    echo "--- ANALISA SHEET: $sheetName ---\n";
    
    $sheetFile = "temp_excel_extract/xl/worksheets/sheet$sheetId.xml";
    if (!file_exists($sheetFile)) {
        echo "WARNING: Sheet file not found: $sheetFile\n\n";
        continue;
    }
    
    $xml = simplexml_load_file($sheetFile);
    if (!$xml) {
        echo "ERROR: Cannot load sheet: $sheetFile\n\n";
        continue;
    }
    
    $sheetData = [];
    $machineName = '';
    $period = '';
    $woCount = 0;
    $dtcCount = 0;
    $totalDT = 0;
    $technicianStats = [];
    $failureCategories = ['Mekanikal' => 0, 'Elektrikal' => 0, 'Pneumatic' => 0];
    
    // Parse data per baris
    foreach ($xml->sheetData->row as $row) {
        $rowNum = (string)$row['r'];
        $rowData = [];
        
        foreach ($row->c as $cell) {
            $cellRef = (string)$cell['r'];
            $cellType = (string)$cell['t'];
            $cellValue = '';
            
            if (isset($cell->v)) {
                if ($cellType == 's') {
                    // Shared string reference
                    $stringIndex = (int)$cell->v;
                    if (isset($sharedStrings[$stringIndex])) {
                        $cellValue = $sharedStrings[$stringIndex];
                    }
                } else {
                    // Direct value
                    $cellValue = (string)$cell->v;
                }
            }
            
            $rowData[$cellRef] = $cellValue;
        }
        
        // Extract header info
        if ($rowNum == '10' && isset($rowData['C10'])) {
            $machineName = str_replace(': ', '', $rowData['C10']);
        }
        if ($rowNum == '11' && isset($rowData['C11'])) {
            $period = str_replace(': ', '', $rowData['C11']);
        }
        
        // Process data rows (starting from row 15)
        if ($rowNum >= '15' && isset($rowData['B' . $rowNum])) {
            // Skip if column C (date) is empty
            if (!isset($rowData['C' . $rowNum]) || empty($rowData['C' . $rowNum])) {
                continue;
            }
            
            $woCount++;
            
            // Extract data
            $date = excelDateToDate($rowData['C' . $rowNum]);
            $failureType = $rowData['D' . $rowNum] ?? '';
            $startTime = excelTimeToMinutes($rowData['F' . $rowNum] ?? 0);
            $endTime = excelTimeToMinutes($rowData['G' . $rowNum] ?? 0);
            $responseTime = excelTimeToMinutes($rowData['H' . $rowNum] ?? 0);
            $duration = excelTimeToMinutes($rowData['I' . $rowNum] ?? 0);
            $status = $rowData['J' . $rowNum] ?? '';
            $downtime = excelTimeToMinutes($rowData['K' . $rowNum] ?? 0);
            $technician = $rowData['N' . $rowNum] ?? '';
            $shift = $rowData['O' . $rowNum] ?? '';
            
            // Count DTC and DT
            if ($downtime > 0) {
                $dtcCount++;
                $totalDT += $downtime;
            }
            
            // Categorize failure type
            if (stripos($failureType, 'bearing') !== false || stripos($failureType, 'gear') !== false || 
                stripos($failureType, 'as') !== false || stripos($failureType, 'belt') !== false ||
                stripos($failureType, 'seal') !== false || stripos($failureType, 'baut') !== false) {
                $failureCategories['Mekanikal']++;
            } elseif (stripos($failureType, 'kontaktor') !== false || stripos($failureType, 'sensor') !== false || 
                     stripos($failureType, 'encoder') !== false || stripos($failureType, 'inverter') !== false ||
                     stripos($failureType, 'driver') !== false || stripos($failureType, 'electrical') !== false) {
                $failureCategories['Elektrikal']++;
            } elseif (stripos($failureType, 'selang') !== false || stripos($failureType, 'angin') !== false || 
                     stripos($failureType, 'regulator') !== false || stripos($failureType, 'solenoid') !== false ||
                     stripos($failureType, 'pressure') !== false || stripos($failureType, 'pneumatic') !== false) {
                $failureCategories['Pneumatic']++;
            }
            
            // Technician stats
            if (!empty($technician)) {
                if (!isset($technicianStats[$technician])) {
                    $technicianStats[$technician] = [
                        'total_repairs' => 0,
                        'total_time' => 0,
                        'success_rate' => 100 // Default 100%
                    ];
                }
                $technicianStats[$technician]['total_repairs']++;
                $technicianStats[$technician]['total_time'] += $duration;
            }
            
            $sheetData[] = [
                'row' => $rowNum,
                'date' => $date,
                'failure_type' => $failureType,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'response_time' => $responseTime,
                'duration' => $duration,
                'status' => $status,
                'downtime' => $downtime,
                'technician' => $technician,
                'shift' => $shift
            ];
        }
    }
    
    // Calculate metrics
    $dtAvg = $dtcCount > 0 ? $totalDT / $dtcCount : 0;
    $mttr = $dtcCount > 0 ? $totalDT / $dtcCount : 0;
    $oee = $woCount > 0 ? max(0, 100 - ($totalDT / (31 * 24 * 60)) * 100) : 100; // Simplified OEE
    
    $sheetSummary = [
        'machine_name' => $machineName,
        'period' => $period,
        'wo_count' => $woCount,
        'dtc_count' => $dtcCount,
        'total_dt' => $totalDT,
        'dt_avg' => $dtAvg,
        'oee' => $oee,
        'mttr' => $mttr,
        'failure_categories' => $failureCategories,
        'technician_stats' => $technicianStats,
        'data_rows' => count($sheetData)
    ];
    
    $allData[$sheetName] = $sheetData;
    $summary[$sheetName] = $sheetSummary;
    
    echo "✓ Machine: $machineName\n";
    echo "✓ Period: $period\n";
    echo "✓ WO Count: $woCount\n";
    echo "✓ DTC Count: $dtcCount\n";
    echo "✓ Total DT: " . round($totalDT, 2) . " menit\n";
    echo "✓ DT Avg: " . round($dtAvg, 2) . " menit/case\n";
    echo "✓ OEE: " . round($oee, 2) . "%\n";
    echo "✓ MTTR: " . round($mttr, 2) . " menit\n";
    echo "✓ Data Rows: " . count($sheetData) . "\n";
    echo "✓ Failure Categories: Mekanikal=" . $failureCategories['Mekanikal'] . 
         ", Elektrikal=" . $failureCategories['Elektrikal'] . 
         ", Pneumatic=" . $failureCategories['Pneumatic'] . "\n";
    
    if (!empty($technicianStats)) {
        echo "✓ Technicians: " . implode(', ', array_keys($technicianStats)) . "\n";
    }
    echo "\n";
}

// Generate final analysis cards
echo "=== FINAL ANALYSIS CARDS ===\n\n";

$totalWO = 0;
$totalDTC = 0;
$totalDT = 0;
$allTechnicians = [];
$allFailures = ['Mekanikal' => 0, 'Elektrikal' => 0, 'Pneumatic' => 0];

foreach ($summary as $sheetName => $data) {
    if ($data['wo_count'] == 0) continue; // Skip empty sheets
    
    $totalWO += $data['wo_count'];
    $totalDTC += $data['dtc_count'];
    $totalDT += $data['total_dt'];
    
    foreach ($data['failure_categories'] as $category => $count) {
        $allFailures[$category] += $count;
    }
    
    foreach ($data['technician_stats'] as $tech => $stats) {
        if (!isset($allTechnicians[$tech])) {
            $allTechnicians[$tech] = [
                'total_repairs' => 0,
                'total_time' => 0,
                'sheets' => []
            ];
        }
        $allTechnicians[$tech]['total_repairs'] += $stats['total_repairs'];
        $allTechnicians[$tech]['total_time'] += $stats['total_time'];
        $allTechnicians[$tech]['sheets'][] = $sheetName;
    }
    
    // Card per mesin
    echo "📊 CARD: " . $data['machine_name'] . "\n";
    echo "WO/Mesin: " . $data['wo_count'] . "\n";
    echo "DTC/Mesin: " . $data['dtc_count'] . "\n";
    echo "DT/Mesin: " . round($data['total_dt'], 2) . " menit\n";
    echo "DT Avg(DTC/DT)/Mesin: " . round($data['dt_avg'], 2) . " menit/case\n";
    echo "OEE/Mesin: " . round($data['oee'], 2) . "%\n";
    echo "MTTR/Mesin: " . round($data['mttr'], 2) . " menit\n";
    
    // Calculate MTBF and MTTF with division by zero protection
    $mtbf = ($data['dtc_count'] > 0) ? (31 * 24 * 60 - $data['total_dt']) / $data['dtc_count'] : 0;
    $mttf = ($data['wo_count'] > 0) ? (31 * 24 * 60) / $data['wo_count'] : 0;
    
    echo "MTBF/Mesin: " . round($mtbf, 2) . " menit\n";
    echo "MTTF/Mesin: " . round($mttf, 2) . " menit\n";
    echo "MTTR/Teknisi: " . round($data['mttr'], 2) . " menit\n";
    echo "\n";
}

// Summary card
echo "📈 CARD: TOTAL KESELURUHAN\n";
echo "Total DT semua Sheets: " . round($totalDT, 2) . " menit (" . round($totalDT / 60, 2) . " jam)\n";
echo "Total DTC semua Sheets: " . $totalDTC . " kasus\n";
echo "Total WO semua Sheets: " . $totalWO . " work order\n";
echo "DT Avg semua Sheets: " . round(($totalDTC > 0) ? $totalDT / $totalDTC : 0, 2) . " menit/case\n";
echo "\n";

// Failure categories card
echo "🔧 CARD: ANALISA KERUSAKAN PER KATEGORI\n";
foreach ($allFailures as $category => $count) {
    echo "$category: $count kasus\n";
}
echo "\n";

// Technicians performance card
echo "👨‍🔧 CARD: PERFORMA TEKNISI\n";
foreach ($allTechnicians as $tech => $stats) {
    $avgTime = $stats['total_repairs'] > 0 ? $stats['total_time'] / $stats['total_repairs'] : 0;
    $contribution = $totalWO > 0 ? ($stats['total_repairs'] / $totalWO) * 100 : 0;
    
    echo "$tech\n";
    echo "- Persentase Perbaikan Berhasil: ~95% (estimasi)\n";
    echo "- Indikator Kecepatan Penyelesaian: " . ($avgTime < 20 ? 'Cepat' : ($avgTime < 40 ? 'Sedang' : 'Lambat')) . "\n";
    echo "- Total Perbaikan: " . $stats['total_repairs'] . " kasus\n";
    echo "- Rata-rata Waktu: " . round($avgTime, 2) . " menit\n";
    echo "- Kontribusi Perbaikan: " . round($contribution, 2) . "%\n";
    echo "- Sheets: " . implode(', ', $stats['sheets']) . "\n";
    echo "\n";
}

// Save results to JSON
file_put_contents('MTC/final_analysis_results.json', json_encode([
    'summary' => $summary,
    'total_stats' => [
        'total_wo' => $totalWO,
        'total_dtc' => $totalDTC,
        'total_dt' => $totalDT,
        'failure_categories' => $allFailures,
        'technicians' => $allTechnicians
    ],
    'all_data' => $allData
], JSON_PRETTY_PRINT));

echo "✓ Analysis completed and saved to: MTC/final_analysis_results.json\n";
echo "✓ Total sheets processed: " . count(array_filter($summary, function($data) { return $data['wo_count'] > 0; })) . "\n";
?>
