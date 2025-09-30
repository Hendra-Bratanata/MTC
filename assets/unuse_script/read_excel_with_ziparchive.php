<?php
// Script untuk membaca file Excel menggunakan ZipArchive
$excelFile = 'FILE/MTC_2025/08_WO_Mesin_Agustus_(1).xlsx';

echo "=== ANALISA FILE EXCEL DENGAN ZIPARCHIVE ===\n\n";
echo "File: " . $excelFile . "\n";
echo "Waktu: " . date('Y-m-d H:i:s') . "\n\n";

// Cek apakah file ada
if (!file_exists($excelFile)) {
    echo "ERROR: File tidak ditemukan!\n";
    exit(1);
}

// Buka file Excel sebagai ZIP archive
$zip = new ZipArchive();
if ($zip->open($excelFile) !== true) {
    echo "ERROR: Tidak bisa membuka file sebagai ZIP archive!\n";
    exit(1);
}

echo "✓ File Excel berhasil dibuka sebagai ZIP archive\n";
echo "✓ Jumlah file dalam archive: " . $zip->numFiles . "\n\n";

// List semua file dalam archive
echo "=== DAFTAR FILE DALAM ARCHIVE ===\n";
for ($i = 0; $i < $zip->numFiles; $i++) {
    $filename = $zip->getNameIndex($i);
    echo "[" . $i . "] " . $filename . "\n";
}
echo "\n";

// Baca shared strings
echo "=== SHARED STRINGS ===\n";
$sharedStrings = [];
if ($zip->locateName('xl/sharedStrings.xml') !== false) {
    $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');
    $xml = simplexml_load_string($sharedStringsXml);
    
    if ($xml) {
        foreach ($xml->si as $si) {
            $sharedStrings[] = (string)$si->t;
        }
        echo "✓ Jumlah shared strings: " . count($sharedStrings) . "\n";
        echo "✓ Sample shared strings (10 pertama):\n";
        for ($i = 0; $i < min(10, count($sharedStrings)); $i++) {
            echo "  [$i] '" . $sharedStrings[$i] . "'\n";
        }
    } else {
        echo "ERROR: Gagal parse sharedStrings.xml\n";
    }
} else {
    echo "WARNING: sharedStrings.xml tidak ditemukan\n";
}
echo "\n";

// Baca workbook untuk mendapatkan sheet names
echo "=== WORKBOOK & SHEETS ===\n";
$sheetNames = [];
if ($zip->locateName('xl/workbook.xml') !== false) {
    $workbookXml = $zip->getFromName('xl/workbook.xml');
    $xml = simplexml_load_string($workbookXml);
    
    if ($xml) {
        foreach ($xml->sheets->sheet as $sheet) {
            $sheetName = (string)$sheet['name'];
            $sheetId = (string)$sheet['sheetId'];
            $sheetNames[$sheetId] = $sheetName;
            echo "✓ Sheet ID $sheetId: '$sheetName'\n";
        }
    } else {
        echo "ERROR: Gagal parse workbook.xml\n";
    }
} else {
    echo "ERROR: workbook.xml tidak ditemukan\n";
}
echo "\n";

// Baca data dari setiap sheet
echo "=== DATA SHEET PER SHEET ===\n";
$allSheetData = [];

foreach ($sheetNames as $sheetId => $sheetName) {
    echo "\n--- SHEET: $sheetName (ID: $sheetId) ---\n";
    
    $sheetFile = "xl/worksheets/sheet$sheetId.xml";
    if ($zip->locateName($sheetFile) !== false) {
        $sheetXml = $zip->getFromName($sheetFile);
        $xml = simplexml_load_string($sheetXml);
        
        if ($xml) {
            $sheetData = [];
            
            // Baca data per baris
            foreach ($xml->sheetData->row as $row) {
                $rowData = [];
                $rowNum = (string)$row['r'];
                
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
                
                $sheetData[$rowNum] = $rowData;
            }
            
            $allSheetData[$sheetName] = $sheetData;
            echo "✓ Jumlah baris: " . count($sheetData) . "\n";
            
            // Tampilkan sample data (baris 10-15 untuk header dan beberapa data)
            echo "Sample data (baris 10-20):\n";
            for ($row = 10; $row <= 20; $row++) {
                if (isset($sheetData[$row])) {
                    echo "Baris $row: ";
                    foreach ($sheetData[$row] as $cellRef => $value) {
                        if (!empty($value)) {
                            echo "$cellRef='" . substr($value, 0, 30) . "' ";
                        }
                    }
                    echo "\n";
                }
            }
            
        } else {
            echo "ERROR: Gagal parse $sheetFile\n";
        }
    } else {
        echo "WARNING: $sheetFile tidak ditemukan\n";
    }
}

$zip->close();

echo "\n=== SELESAI ===\n";
echo "Total sheet yang diproses: " . count($allSheetData) . "\n";

// Simpan data untuk analisa selanjutnya
file_put_contents('MTC/extracted_excel_data.json', json_encode([
    'sheetNames' => $sheetNames,
    'sharedStrings' => $sharedStrings,
    'sheetData' => $allSheetData
], JSON_PRETTY_PRINT));

echo "✓ Data telah diekspor ke: MTC/extracted_excel_data.json\n";
?>
