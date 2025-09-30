<?php
// Excel file analyzer using ZipArchive - Automatic processing version
// Processes all Excel files in FILE folder and subfolders, generates JSON files with proper naming

// Function to scan directory for Excel files recursively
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
                        'relative_path' => $directory . '/' . $file,
                        'folder_name' => basename($directory)
                    ];
                } elseif (is_dir($filePath)) {
                    // Recursively scan subdirectories
                    $subDirFiles = scanExcelFiles($filePath);
                    $excelFiles = array_merge($excelFiles, $subDirFiles);
                }
            }
        }
    }
    return $excelFiles;
}

// Function to generate JSON filename based on folder and Excel file name
function generateJsonFileName($folderName, $excelFileName) {
    // Remove extension from Excel file
    $excelNameWithoutExt = preg_replace('/\.(xlsx|xls)$/i', '', $excelFileName);
    // Clean folder name and Excel name for safe filename
    $cleanFolder = preg_replace('/[^a-zA-Z0-9\-_]/', '_', $folderName);
    $cleanExcel = preg_replace('/[^a-zA-Z0-9\-_]/', '_', $excelNameWithoutExt);
    return $cleanFolder . '_' . $cleanExcel . '.json';
}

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

// Function to process a single Excel file and return JSON data
function processExcelFile($excelFile, $folderName) {
    // Initialize JSON structure
    $jsonData = [
        'metadata' => [
            'source_file' => basename($excelFile),
            'folder_name' => $folderName,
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
        return ['error' => "File tidak ditemukan: " . $excelFile];
    }

    // Open Excel file as ZIP
    $zip = new ZipArchive;
    if ($zip->open($excelFile) !== true) {
        return ['error' => "Tidak dapat membuka file Excel sebagai ZIP: " . $excelFile];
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

    // Update JSON metadata
    $jsonData['metadata']['total_sheets'] = count($sheetNames);

    // Process each sheet
    foreach ($sheetNames as $sheetIndex => $sheetName) {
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
            continue; // Skip if sheet not found
        }
        
        $sheetXml = $zip->getFromName($sheetPath);
        $sheetObj = simplexml_load_string($sheetXml);
        
        // Extract header information
        $machineName = getCellValue($sheetObj, 'C', 10, $sharedStrings);
        $monthYear = getCellValue($sheetObj, 'C', 11, $sharedStrings);
        
        $sheetData['machine_name'] = $machineName;
        $sheetData['month_year'] = $monthYear;
        
        // Extract data starting from row 15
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
        $totalOperatingTime = 720 * 60; // 720 hours in minutes (fixed total operation time)
        $numberOfFailures = $sheetTotalDTC; // DTC count represents number of failures
        
        // Calculate MTBF
        if ($numberOfFailures > 0) {
            $mtbfMinutes = $totalOperatingTime / $numberOfFailures;
            $mtbfHours = round($mtbfMinutes / 60, 2); // Convert to hours
            $sheetData['mtbf'] = $mtbfHours;
            $sheetData['mtbf_formatted'] = convertHoursToDaysHours($mtbfHours);
            
            // Calculate availability
            $totalDowntime = $sheetTotalDT; // Total downtime in minutes
            $totalTime = $totalOperatingTime + $totalDowntime;
            $sheetData['availability'] = $totalTime > 0 ? round(($totalOperatingTime / $totalTime) * 100, 2) : 100;
        } else {
            $sheetData['mtbf'] = 999.99;
            $sheetData['mtbf_formatted'] = convertHoursToDaysHours(999.99);
            $sheetData['availability'] = 100;
        }
        
        // Add sheet data to JSON
        $jsonData['sheets'][] = $sheetData;
        
        // Update global totals
        $jsonData['metadata']['total_wo'] += $dataCount;
        $jsonData['metadata']['total_dtc'] += $sheetTotalDTC;
        $jsonData['metadata']['total_dt'] += $sheetTotalDT;
    }

    // Calculate overall average DT
    $jsonData['metadata']['avg_dt_per_dtc'] = $jsonData['metadata']['total_dtc'] > 0 ? 
        round($jsonData['metadata']['total_dt'] / $jsonData['metadata']['total_dtc'], 2) : 0;

    $jsonData['metadata']['total_rows'] = $jsonData['metadata']['total_wo'];

    $zip->close();

    return $jsonData;
}

// Main execution
$baseDir = 'FILE';
$outputDir = 'ML/json_output'; // Directory to store JSON files

// Create output directory if it doesn't exist
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0777, true);
}

// Scan for all Excel files
echo "Memindai folder FILE untuk file Excel...\n";
$excelFiles = scanExcelFiles($baseDir);

if (empty($excelFiles)) {
    echo "Tidak ditemukan file Excel di folder " . $baseDir . " dan subfoldernya.\n";
    exit;
}

echo "Ditemukan " . count($excelFiles) . " file Excel.\n\n";

$processedFiles = 0;
$failedFiles = [];

// Process each Excel file
foreach ($excelFiles as $excelFile) {
    echo "Memproses: " . $excelFile['relative_path'] . "\n";
    
    // Process the Excel file
    $result = processExcelFile($excelFile['path'], $excelFile['folder_name']);
    
    if (isset($result['error'])) {
        echo "  ERROR: " . $result['error'] . "\n";
        $failedFiles[] = $excelFile['relative_path'];
        continue;
    }
    
    // Generate JSON filename
    $jsonFileName = generateJsonFileName($excelFile['folder_name'], $excelFile['name']);
    $jsonFilePath = $outputDir . '/' . $jsonFileName;
    
    // Save JSON file
    file_put_contents($jsonFilePath, json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    echo "  Berhasil! File JSON disimpan: " . $jsonFilePath . "\n";
    echo "  - Total sheet: " . $result['metadata']['total_sheets'] . "\n";
    echo "  - Total WO: " . $result['metadata']['total_wo'] . "\n";
    echo "  - Total DTC: " . $result['metadata']['total_dtc'] . "\n";
    echo "  - Total DT: " . $result['metadata']['total_dt'] . "\n";
    echo "  - Rata-rata DT per DTC: " . $result['metadata']['avg_dt_per_dtc'] . "\n\n";
    
    $processedFiles++;
}

// Summary
echo "=== PROSES SELESAI ===\n";
echo "Total file Excel diproses: " . $processedFiles . "\n";
echo "Total file gagal: " . count($failedFiles) . "\n";

if (!empty($failedFiles)) {
    echo "\nFile yang gagal diproses:\n";
    foreach ($failedFiles as $failedFile) {
        echo "- " . $failedFile . "\n";
    }
}

echo "\nSemua file JSON berhasil disimpan di folder: " . $outputDir . "\n";

// If called via AJAX, return JSON response
if (isset($_GET['ajax']) && $_GET['ajax'] === 'true') {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Proses analisa Excel selesai!',
        'processed_files' => $processedFiles,
        'failed_files' => count($failedFiles),
        'failed_files_list' => $failedFiles,
        'output_directory' => $outputDir
    ]);
    exit;
}

// If this is called via AJAX for file scanning
if (isset($_GET['action']) && $_GET['action'] === 'scan_files') {
    $excelFiles = scanExcelFiles($baseDir);
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'files' => $excelFiles,
        'total_files' => count($excelFiles)
    ]);
    exit;
}
?>
