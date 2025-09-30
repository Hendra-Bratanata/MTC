<?php
// Script untuk menganalisis file Excel menggunakan ZipArchive
$excelFile = 'MTC/FILE/MTC_2025/08_WO_Mesin_Agustus_(1).xlsx';
$outputFile = 'data.md';

// Buat ZipArchive instance
$zip = new ZipArchive();

if ($zip->open($excelFile) === TRUE) {
    echo "File Excel berhasil dibuka dengan ZipArchive\n";
    
    // Baca shared strings (untuk nilai string di Excel)
    $sharedStrings = [];
    if ($zip->locateName('xl/sharedStrings.xml') !== false) {
        $sharedStringsXml = simplexml_load_string($zip->getFromName('xl/sharedStrings.xml'));
        foreach ($sharedStringsXml->si as $si) {
            $sharedStrings[] = (string)$si->t;
        }
    }
    
    // Baca workbook untuk mendapatkan daftar sheet
    $workbookXml = simplexml_load_string($zip->getFromName('xl/workbook.xml'));
    $sheets = [];
    foreach ($workbookXml->sheets->sheet as $sheet) {
        $sheetName = (string)$sheet['name'];
        $sheetId = (string)$sheet['sheetId'];
        $sheets[$sheetId] = $sheetName;
    }
    
    // Baca relasi untuk mendapatkan path file sheet
    $workbookRelsXml = simplexml_load_string($zip->getFromName('xl/_rels/workbook.xml.rels'));
    $sheetPaths = [];
    foreach ($workbookRelsXml->Relationship as $rel) {
        if ($rel['Type'] == 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet') {
            $sheetId = str_replace('rId', '', (string)$rel['Id']);
            $sheetPaths[$sheetId] = 'xl/' . (string)$rel['Target'];
        }
    }
    
    $analysisData = [];
    
    // Proses setiap sheet
    foreach ($sheetPaths as $sheetId => $sheetPath) {
        $sheetName = $sheets[$sheetId] ?? "Sheet_$sheetId";
        echo "Memproses sheet: $sheetName\n";
        
        $sheetXml = simplexml_load_string($zip->getFromName($sheetPath));
        $sheetData = processSheetData($sheetXml, $sharedStrings, $sheetName);
        
        if (!empty($sheetData)) {
            $analysisData[$sheetName] = $sheetData;
        }
    }
    
    $zip->close();
    
    // Generate Markdown analysis
    generateMarkdownAnalysis($analysisData, $outputFile);
    
    echo "Analisis selesai! Hasil disimpan di: $outputFile\n";
    
} else {
    echo "Gagal membuka file Excel\n";
}

function processSheetData($sheetXml, $sharedStrings, $sheetName) {
    $data = [
        'machine_name' => '',
        'month_year' => '',
        'headers' => [],
        'records' => []
    ];
    
    $namespace = $sheetXml->getNamespaces(true);
    $sheetXml->registerXPathNamespace('default', $namespace['']);
    
    // Proses semua baris
    $rows = $sheetXml->xpath('//default:row');
    
    foreach ($rows as $row) {
        $rowNum = (int)$row['r'];
        
        // Baris 10: Nama mesin (kolom C)
        if ($rowNum == 10) {
            $cells = $row->xpath('default:c');
            foreach ($cells as $cell) {
                $cellRef = (string)$cell['r'];
                if (preg_match('/^C(\d+)$/', $cellRef, $matches)) {
                    $data['machine_name'] = getCellValue($cell, $sharedStrings);
                    break;
                }
            }
        }
        
        // Baris 11: Bulan dan tahun (kolom C)
        if ($rowNum == 11) {
            $cells = $row->xpath('default:c');
            foreach ($cells as $cell) {
                $cellRef = (string)$cell['r'];
                if (preg_match('/^C(\d+)$/', $cellRef, $matches)) {
                    $data['month_year'] = getCellValue($cell, $sharedStrings);
                    break;
                }
            }
        }
        
        // Baris 13-14: Header
        if ($rowNum == 13 || $rowNum == 14) {
            $cells = $row->xpath('default:c');
            $headerRow = [];
            
            foreach ($cells as $cell) {
                $cellRef = (string)$cell['r'];
                if (preg_match('/^([A-Z])(\d+)$/', $cellRef, $matches)) {
                    $col = $matches[1];
                    $value = getCellValue($cell, $sharedStrings);
                    
                    if ($col >= 'B' && $col <= 'O') {
                        if (!isset($headerRow[$col])) {
                            $headerRow[$col] = '';
                        }
                        if ($headerRow[$col]) {
                            $headerRow[$col] .= ' ' . $value;
                        } else {
                            $headerRow[$col] = $value;
                        }
                    }
                }
            }
            
            $data['headers'][$rowNum] = $headerRow;
        }
        
        // Data dimulai dari baris 15
        if ($rowNum >= 15) {
            $cells = $row->xpath('default:c');
            $record = [];
            
            foreach ($cells as $cell) {
                $cellRef = (string)$cell['r'];
                if (preg_match('/^([A-Z])(\d+)$/', $cellRef, $matches)) {
                    $col = $matches[1];
                    $value = getCellValue($cell, $sharedStrings);
                    
                    if ($col >= 'B' && $col <= 'O') {
                        $record[$col] = $value;
                    }
                }
            }
            
            // Hanya tambahkan record jika ada data di kolom B (nomor data)
            if (!empty($record['B'])) {
                $data['records'][] = $record;
            }
        }
    }
    
    return $data;
}

function getCellValue($cell, $sharedStrings) {
    $value = '';
    
    if (isset($cell->v)) {
        $cellValue = (string)$cell->v;
        
        if (isset($cell['t']) && $cell['t'] == 's') {
            // Shared string
            $value = $sharedStrings[$cellValue] ?? '';
        } else {
            // Numeric value
            $value = $cellValue;
        }
    }
    
    return $value;
}

function generateMarkdownAnalysis($analysisData, $outputFile) {
    $markdown = "# Analisis Data MTC - Work Order Mesin\n\n";
    $markdown .= "Dibuat pada: " . date('Y-m-d H:i:s') . "\n\n";
    
    foreach ($analysisData as $sheetName => $sheetData) {
        $markdown .= "## Sheet: $sheetName\n\n";
        
        // Informasi Umum
        $markdown .= "### Informasi Umum\n\n";
        $markdown .= "- **Nama Mesin**: " . ($sheetData['machine_name'] ?: 'N/A') . "\n";
        $markdown .= "- **Bulan/Tahun**: " . ($sheetData['month_year'] ?: 'N/A') . "\n";
        $markdown .= "- **Total Record**: " . count($sheetData['records']) . "\n\n";
        
        // Header Structure
        $markdown .= "### Struktur Header\n\n";
        $markdown .= "| Kolom | Header Baris 13 | Header Baris 14 | Keterangan |\n";
        $markdown .= "|-------|-----------------|-----------------|------------|\n";
        
        $columnDescriptions = [
            'B' => 'Nomor Data',
            'C' => 'Hari dan Tanggal (Total = Jumlah WO)',
            'D' => 'Jenis Kerusakan Mesin',
            'E' => 'Jam Lapor WO',
            'F' => 'Waktu Mulai Pengerjaan',
            'G' => 'Waktu Selesai Pengerjaan',
            'H' => 'Waktu Respon',
            'I' => 'Lama Waktu',
            'J' => 'Status Mesin (Persiapan, Tetap Jalan, Berhenti)',
            'K' => 'Downtime Waktu (Total = Jumlah DTC, Total Value = DT)',
            'L' => 'Keterangan Analisa Teknisi',
            'M' => 'Solusi/Perbaikan dari Teknisi',
            'N' => 'Nama Teknisi',
            'O' => 'Terjadi Ketika di Shift (1, 2, 3)'
        ];
        
        foreach ($columnDescriptions as $col => $desc) {
            $header13 = $sheetData['headers'][13][$col] ?? '';
            $header14 = $sheetData['headers'][14][$col] ?? '';
            $markdown .= "| $col | $header13 | $header14 | $desc |\n";
        }
        $markdown .= "\n";
        
        // Data Records
        if (!empty($sheetData['records'])) {
            $markdown .= "### Data Records\n\n";
            $markdown .= "| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status | Downtime | Keterangan | Solusi | Teknisi | Shift |\n";
            $markdown .= "|----|--------------|-----------------|-----------|-------|---------|--------|------------|--------|----------|------------|---------|---------|-------|\n";
            
            foreach ($sheetData['records'] as $record) {
                $markdown .= sprintf(
                    "| %s | %s | %s | %s | %s | %s | %s | %s | %s | %s | %s | %s | %s | %s |\n",
                    $record['B'] ?? '',
                    $record['C'] ?? '',
                    $record['D'] ?? '',
                    $record['E'] ?? '',
                    $record['F'] ?? '',
                    $record['G'] ?? '',
                    $record['H'] ?? '',
                    $record['I'] ?? '',
                    $record['J'] ?? '',
                    $record['K'] ?? '',
                    $record['L'] ?? '',
                    $record['M'] ?? '',
                    $record['N'] ?? '',
                    $record['O'] ?? ''
                );
            }
            $markdown .= "\n";
        }
        
        // Analisis Statistik
        $markdown .= "### Analisis Statistik\n\n";
        
        if (!empty($sheetData['records'])) {
            // Hitung statistik berdasarkan shift
            $shiftStats = [];
            $damageTypes = [];
            $technicians = [];
            $statusStats = [];
            $totalDowntime = 0;
            
            foreach ($sheetData['records'] as $record) {
                // Shift statistics
                $shift = $record['O'] ?? 'Unknown';
                $shiftStats[$shift] = ($shiftStats[$shift] ?? 0) + 1;
                
                // Damage types
                $damage = $record['D'] ?? 'Unknown';
                $damageTypes[$damage] = ($damageTypes[$damage] ?? 0) + 1;
                
                // Technicians
                $tech = $record['N'] ?? 'Unknown';
                $technicians[$tech] = ($technicians[$tech] ?? 0) + 1;
                
                // Status
                $status = $record['J'] ?? 'Unknown';
                $statusStats[$status] = ($statusStats[$status] ?? 0) + 1;
                
                // Downtime
                $downtime = floatval($record['K'] ?? 0);
                $totalDowntime += $downtime;
            }
            
            $markdown .= "#### Statistik berdasarkan Shift\n\n";
            foreach ($shiftStats as $shift => $count) {
                $markdown .= "- **Shift $shift**: $count WO\n";
            }
            $markdown .= "\n";
            
            $markdown .= "#### Statistik Jenis Kerusakan\n\n";
            foreach ($damageTypes as $damage => $count) {
                $markdown .= "- **$damage**: $count kali\n";
            }
            $markdown .= "\n";
            
            $markdown .= "#### Statistik Teknisi\n\n";
            foreach ($technicians as $tech => $count) {
                $markdown .= "- **$tech**: $count WO\n";
            }
            $markdown .= "\n";
            
            $markdown .= "#### Statistik Status Mesin\n\n";
            foreach ($statusStats as $status => $count) {
                $markdown .= "- **$status**: $count kali\n";
            }
            $markdown .= "\n";
            
            $markdown .= "#### Total Downtime\n\n";
            $markdown .= "- **Total Downtime**: $totalDowntime\n";
            $markdown .= "\n";
        }
        
        $markdown .= "---\n\n";
    }
    
    // Simpan ke file
    file_put_contents($outputFile, $markdown);
}
?>
