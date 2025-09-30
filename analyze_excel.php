<?php
// Excel file analyzer using ZipArchive
// Get file path from parameter or use default
$excelFile = isset($_GET['file']) ? $_GET['file'] : 'FILE/MTC_2025/08_WO_Mesin_Agustus_(1).xlsx';
$outputFile = 'data.md';
$csvOutputFile = 'data.csv';
$jsonOutputFile = 'data.json';

// Function to scan directory for Excel files
function scanExcelFiles($directory) {
    $excelFiles = [];
    if (is_dir($directory)) {
        $files = scandir($directory);
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') {
                $filePath = $directory . DIRECTORY_SEPARATOR . $file;
                if (is_file($filePath) && preg_match('/\.(xlsx|xls)$/i', $file)) {
                    $excelFiles[] = [
                        'path' => $filePath,
                        'name' => $file,
                        'relative_path' => $directory . '/' . $file
                    ];
                }
            }
        }
    }
    return $excelFiles;
}

// If this is called via AJAX for file scanning
if (isset($_GET['action']) && $_GET['action'] === 'scan_files') {
    $baseDir = 'FILE';
    $excelFiles = [];
    
    // Scan all subdirectories in FILE folder
    if (is_dir($baseDir)) {
        $items = scandir($baseDir);
        foreach ($items as $item) {
            if ($item !== '.' && $item !== '..' && is_dir($baseDir . DIRECTORY_SEPARATOR . $item)) {
                $subDirFiles = scanExcelFiles($baseDir . DIRECTORY_SEPARATOR . $item);
                $excelFiles = array_merge($excelFiles, $subDirFiles);
            }
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'files' => $excelFiles
    ]);
    exit;
}

// Create output file
$output = "# Analisa Data WO Mesin\n\n";
$output .= "File: " . basename($excelFile) . "\n";
$output .= "Generated: " . date('Y-m-d H:i:s') . "\n\n";

// CSV Header
$csvContent = "Sheet,No,Hari/Tanggal,Jenis Kerusakan,Jam Lapor,Mulai,Selesai,Respon,Lama Waktu,Status Mesin,Downtime,Keterangan,Solusi,Teknisi,Shift\n";

// Initialize JSON structure
$jsonData = [
    'metadata' => [
        'source_file' => basename($excelFile),
        'generated_at' => date('Y-m-d H:i:s'),
        'total_sheets' => 0,
        'total_rows' => 0,
        'total_wo' => 0,
        'total_dtc' => 0,
        'total_dt' => 0,
        'avg_dt_per_dtc' => 0
    ],
    'sheets' => []
];

// Check if file exists
if (!file_exists($excelFile)) {
    die("File tidak ditemukan: " . $excelFile . "\n");
}

// Open Excel file as ZIP
$zip = new ZipArchive;
if ($zip->open($excelFile) !== true) {
    die("Tidak dapat membuka file Excel sebagai ZIP\n");
}

// Get shared strings (for text values)
$sharedStrings = [];
if ($zip->locateName('xl/sharedStrings.xml') !== false) {
    $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
    $sharedStringsObj = simplexml_load_string($sharedStringsXml);
    foreach ($sharedStringsObj->si as $si) {
        $sharedStrings[] = (string)$si->t;
    }
}

// Get workbook to find sheets
$workbookXml = $zip->getFromName('xl/workbook.xml');
$workbookObj = simplexml_load_string($workbookXml);
$sheetNames = [];
foreach ($workbookObj->sheets->sheet as $sheet) {
    $sheetNames[] = (string)$sheet['name'];
}

$output .= "## Daftar Sheet\n\n";
foreach ($sheetNames as $index => $sheetName) {
    $output .= ($index + 1) . ". " . $sheetName . "\n";
}
$output .= "\n";

// Update JSON metadata
$jsonData['metadata']['total_sheets'] = count($sheetNames);

// Get cell values by coordinates
function getCellValue($sheetObj, $col, $row, $sharedStrings) {
    foreach ($sheetObj->sheetData->row as $r) {
        if ((int)$r['r'] == $row) {
            foreach ($r->c as $c) {
                if ($c['r'] == $col . $row) {
                    if (isset($c->v)) {
                        $value = (string)$c->v;
                        // Check if it's a shared string reference
                        if ($c['t'] == 's') {
                            return isset($sharedStrings[$value]) ? $sharedStrings[$value] : '';
                        }
                        return $value;
                    }
                }
            }
        }
    }
    return '';
}

// Convert hours to days and hours format
function convertHoursToDaysHours($hours) {
    if ($hours <= 0) return '0 jam';
    
    $days = floor($hours / 24);
    $remainingHours = $hours % 24;
    
    if ($days > 0 && $remainingHours > 0) {
        return $days . ' h ' . $remainingHours . ' j';
    } elseif ($days > 0) {
        return $days . ' h';
    } else {
        return $remainingHours . ' j';
    }
}

// Process each sheet
foreach ($sheetNames as $sheetIndex => $sheetName) {
    $output .= "## Sheet: " . $sheetName . "\n\n";
    
    // Initialize sheet data for JSON
    $sheetData = [
        'name' => $sheetName,
        'machine_name' => '',
        'month_year' => '',
        'total_wo' => 0,
        'total_dtc' => 0,
        'total_dt' => 0,
        'avg_dt' => 0,
        'data' => []
    ];
    
    // Get sheet XML
    $sheetPath = 'xl/worksheets/sheet' . ($sheetIndex + 1) . '.xml';
    if ($zip->locateName($sheetPath) === false) {
        $output .= "Sheet tidak ditemukan: " . $sheetPath . "\n\n";
        continue;
    }
    
    $sheetXml = $zip->getFromName($sheetPath);
    $sheetObj = simplexml_load_string($sheetXml);
    
    // Extract header information
    $output .= "### Informasi Header\n\n";
    
    // Extract header information
    $machineName = getCellValue($sheetObj, 'C', 10, $sharedStrings);
    $monthYear = getCellValue($sheetObj, 'C', 11, $sharedStrings);
    
    $sheetData['machine_name'] = $machineName;
    $sheetData['month_year'] = $monthYear;
    
    $output .= "- **Nama Mesin**: " . $machineName . "\n";
    $output .= "- **Bulan/Tahun**: " . $monthYear . "\n\n";
    
    $output .= "### Struktur Header\n\n";
    $output .= "| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |\n";
    $output .= "|-------|-----------------|-----------------|-----------|\n";
    $output .= "| B | Nomor | Nomor | Nomor data |\n";
    $output .= "| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |\n";
    $output .= "| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |\n";
    $output .= "| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |\n";
    $output .= "| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |\n";
    $output .= "| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |\n";
    $output .= "| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |\n";
    $output .= "| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |\n";
    $output .= "| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |\n";
    $output .= "| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |\n";
    $output .= "| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |\n";
    $output .= "| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |\n";
    $output .= "| N | Nama Teknisi | Nama Teknisi | Nama teknisi |\n";
    $output .= "| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |\n\n";
    
    // Extract data starting from row 15
    $output .= "### Data WO (Mulai Baris 15)\n\n";
    $output .= "| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |\n";
    $output .= "|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|\n";
    
    $dataCount = 0;
    $sheetTotalDTC = 0;
    $sheetTotalDT = 0;
    
    foreach ($sheetObj->sheetData->row as $row) {
        $rowNum = (int)$row['r'];
        if ($rowNum >= 15) {
            $data = [];
            $columns = ['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O'];
            
            foreach ($columns as $col) {
                $value = getCellValue($sheetObj, $col, $rowNum, $sharedStrings);
                $data[] = $value;
            }
            
            // Check if we have data (at least first column has value)
            if (!empty($data[0])) {
                $dataCount++;
                
                // Calculate totals for DTC and DT
                $dtValue = 0;
                if (!empty($data[9])) { // Column K (Downtime)
                    $sheetTotalDTC++;
                    $dtValue = round((float)$data[9] * 1440, 2); // Convert to minutes and round
                    $sheetTotalDT += $dtValue;
                }
                
                // Convert time values to minutes for display and round to 2 decimal places
                $convertedData = $data;
                $timeColumns = [7, 8, 9]; // Columns H, I, K (Response, Lama Waktu, DT)
                foreach ($timeColumns as $colIndex) {
                    if (!empty($convertedData[$colIndex]) && is_numeric($convertedData[$colIndex])) {
                        $convertedData[$colIndex] = round((float)$convertedData[$colIndex] * 1440, 2);
                    }
                }
                
                $output .= "| " . implode(" | ", array_map(function($val) {
                    return empty($val) ? '' : htmlspecialchars($val);
                }, $convertedData)) . " |\n";
                
                // Add to CSV content
                $csvRow = [
                    $sheetName,
                    $convertedData[0], // No
                    $convertedData[1], // Hari/Tanggal
                    $convertedData[2], // Jenis Kerusakan
                    $convertedData[3], // Jam Lapor
                    $convertedData[4], // Mulai
                    $convertedData[5], // Selesai
                    $convertedData[6], // Respon
                    $convertedData[7], // Lama Waktu
                    $convertedData[8], // Status Mesin
                    $convertedData[9], // Downtime
                    $convertedData[10], // Keterangan
                    $convertedData[11], // Solusi
                    $convertedData[12], // Teknisi
                    $convertedData[13]  // Shift
                ];
                
                // Escape CSV values
                $csvRow = array_map(function($val) {
                    if (empty($val)) return '';
                    // Escape quotes and wrap in quotes if contains comma, quote, or newline
                    if (strpos($val, ',') !== false || strpos($val, '"') !== false || strpos($val, "\n") !== false) {
                        return '"' . str_replace('"', '""', $val) . '"';
                    }
                    return $val;
                }, $csvRow);
                
                $csvContent .= implode(",", $csvRow) . "\n";
                
                // Add to JSON data
                $jsonRow = [
                    'no' => $convertedData[0],
                    'tanggal' => $convertedData[1],
                    'jenis_kerusakan' => $convertedData[2],
                    'jam_lapor' => $convertedData[3],
                    'mulai' => $convertedData[4],
                    'selesai' => $convertedData[5],
                    'respon' => $convertedData[6],
                    'lama_waktu' => $convertedData[7],
                    'status_mesin' => $convertedData[8],
                    'downtime' => $dtValue,
                    'keterangan' => $convertedData[10],
                    'solusi' => $convertedData[11],
                    'teknisi' => $convertedData[12],
                    'shift' => $convertedData[13]
                ];
                
                $sheetData['data'][] = $jsonRow;
            }
        }
    }
    
    // Calculate average DT for this sheet
    $sheetData['avg_dt'] = $sheetTotalDTC > 0 ? round($sheetTotalDT / $sheetTotalDTC, 2) : 0;
    $sheetData['total_wo'] = $dataCount;
    $sheetData['total_dtc'] = $sheetTotalDTC;
    $sheetData['total_dt'] = $sheetTotalDT;
    
    // Calculate MTBF (Mean Time Between Failures)
    // MTBF = Total Operating Time / Number of Failures
    
    $totalOperatingTime = 720 * 60; // 720 hours in minutes (fixed total operation time)
    $numberOfFailures = $sheetTotalDTC; // DTC count represents number of failures
    
    // Calculate MTBF
    if ($numberOfFailures > 0) {
        // MTBF in minutes (convert to hours for display)
        $mtbfMinutes = $totalOperatingTime / $numberOfFailures;
        $mtbfHours = round($mtbfMinutes / 60, 2); // Convert to hours
        $sheetData['mtbf'] = $mtbfHours;
        
        // Add MTBF in days-hours format
        $sheetData['mtbf_formatted'] = convertHoursToDaysHours($mtbfHours);
        
        // Calculate availability (based on total operating time vs total time including downtime)
        $totalDowntime = $sheetTotalDT; // Total downtime in minutes
        $totalTime = $totalOperatingTime + $totalDowntime;
        $sheetData['availability'] = $totalTime > 0 ? round(($totalOperatingTime / $totalTime) * 100, 2) : 100;
    } else {
        // No failures - set high MTBF, 100% availability
        $sheetData['mtbf'] = 999.99; // Very high MTBF (no failures)
        $sheetData['mtbf_formatted'] = convertHoursToDaysHours(999.99);
        $sheetData['availability'] = 100; // 100% available
    }
    
    // Add sheet data to JSON
    $jsonData['sheets'][] = $sheetData;
    
    // Update global totals
    $jsonData['metadata']['total_wo'] += $dataCount;
    $jsonData['metadata']['total_dtc'] += $sheetTotalDTC;
    $jsonData['metadata']['total_dt'] += $sheetTotalDT;
    
    $output .= "\n### Ringkasan Data\n\n";
    $output .= "- **Total WO**: " . $dataCount . "\n";
    $output .= "- **Total DTC**: " . $sheetTotalDTC . "\n";
    $output .= "- **Total DT**: " . $sheetTotalDT . "\n";
    $output .= "- **Rata-rata DT per DTC**: " . ($sheetTotalDTC > 0 ? round($sheetTotalDT / $sheetTotalDTC, 2) : 0) . "\n\n";
    
    $output .= "---\n\n";
}

// Calculate overall average DT
$jsonData['metadata']['avg_dt_per_dtc'] = $jsonData['metadata']['total_dtc'] > 0 ? 
    round($jsonData['metadata']['total_dt'] / $jsonData['metadata']['total_dtc'], 2) : 0;

$jsonData['metadata']['total_rows'] = $jsonData['metadata']['total_wo'];

$zip->close();

// Save to files
file_put_contents($outputFile, $output);
file_put_contents($csvOutputFile, $csvContent);
file_put_contents($jsonOutputFile, json_encode($jsonData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Return JSON response if called via AJAX
if (isset($_GET['ajax']) && $_GET['ajax'] === 'true') {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Analisa selesai!',
        'output_file' => $outputFile,
        'csv_file' => $csvOutputFile,
        'json_file' => $jsonOutputFile,
        'total_sheets' => count($sheetNames),
        'total_rows' => $jsonData['metadata']['total_rows']
    ]);
    exit;
}

echo "Analisa selesai! Hasil disimpan di:\n";
echo "- Markdown file: " . $outputFile . "\n";
echo "- CSV file: " . $csvOutputFile . "\n";
echo "- JSON file: " . $jsonOutputFile . "\n";
echo "Total sheet yang diproses: " . count($sheetNames) . "\n";

// Display file info
$csvLines = count(explode("\n", $csvContent)) - 1; // Subtract header
echo "Total data rows in CSV: " . $csvLines . "\n";
echo "Total data rows in JSON: " . $jsonData['metadata']['total_rows'] . "\n";
echo "Total WO: " . $jsonData['metadata']['total_wo'] . "\n";
echo "Total DTC: " . $jsonData['metadata']['total_dtc'] . "\n";
echo "Total DT: " . $jsonData['metadata']['total_dt'] . "\n";
echo "Rata-rata DT per DTC: " . $jsonData['metadata']['avg_dt_per_dtc'] . "\n";
?>
