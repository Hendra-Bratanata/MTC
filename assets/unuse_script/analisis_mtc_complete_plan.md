# SISTEM ANALISA WORK ORDER MTC - RENCANA LENGKAP

## 1. OVERVIEW SISTEM

### 1.1 Tujuan Sistem
Membuat sistem analisa lengkap untuk data Work Order (WO) mesin dari file Excel MTC dengan kemampuan:
- Analisa performa mesin per unit
- Analisa total downtime dan failure 
- Analisa performa teknisi
- Pelaporan dan presentasi data

### 1.2 Source Data
- **Path Utama**: `C:\xampp\htdocs\AN2024\FILE\MTC_2025\08_WO_Mesin_Agustus_(1).xlsx` (contoh)
- **Scope**: File di `C:\xampp\htdocs\AN2024\FILE` dan subfolder
- **Format**: Excel dengan multiple sheets

## 2. STRUKTUR DATA EXCEL

### 2.1 Lokasi Header
- **Nama Mesin**: Cell C10
- **Bulan & Tahun**: Cell C11
- **Header Data**: Baris 13-14 dengan struktur:
  - B13-B14: Nomor
  - C13-C14: Hari dan Tanggal
  - D13-D14: Jenis Kerusakan Mesin
  - E13-E14: Jam Lapor WO
  - F13: Waktu Pengerjaan, F14: Mulai Pengerjaan
  - G14: Selesai Pengerjaan
  - H14: Waktu Respon
  - I14: Lama Waktu
  - J14: Status Mesin
  - K14: Downtime
  - L13-L14: Keterangan Analisa Teknisi
  - M13-M14: Solusi/Perbaikan
  - N13-N14: Nama Teknisi
  - O13-O14: Shift

### 2.2 Struktur Data (Baris 15 ke bawah)
- **Kolom B**: Nomor Data
- **Kolom C**: Hari dan Tanggal (jumlah = total WO)
- **Kolom D**: Jenis Kerusakan Mesin
- **Kolom E**: Jam Lapor WO
- **Kolom F**: Waktu Mulai Pengerjaan
- **Kolom G**: Waktu Selesai Pengerjaan
- **Kolom H**: Waktu Respon
- **Kolom I**: Lama Waktu
- **Kolom J**: Status Mesin (Persiapan, Tetap Jalan, Berhenti)
- **Kolom K**: Downtime (jumlah data = DTC, total value = DT)
- **Kolom L**: Keterangan Analisa Teknisi
- **Kolom M**: Solusi/Perbaikan
- **Kolom N**: Nama Teknisi
- **Kolom O**: Shift (1, 2, 3)

### 2.3 Aturan Validasi
- Jika kolom C kosong, data DTC dan DT tidak dihitung

## 3. KOMPONEN ANALISA

### 3.1 Card Analisa per Mesin
```
WO/Mesin: [jumlah work order per mesin]
DTC/Mesin: [jumlah downtime cases per mesin]
DT/Mesin: [total downtime dalam menit per mesin]
DT Avg(DTC/DT)/Mesin: [rata-rata downtime per case]
OEE/Mesin: [Overall Equipment Effectiveness]
MTTR/Mesin: [Mean Time To Repair]
MBBR/Mesin: [Mean Time Between Failures]
```

### 3.2 Card Total Keseluruhan
```
Total DT semua Sheets: [total downtime semua sheet] 📊
Total DTC semua Sheets: [total downtime cases semua sheet] ⚠️
Total WO semua Sheets: [total work order semua sheet] 📋
```

### 3.3 Card Analisa Kerusakan per Kategori
```
MEKANIKAL: [jumlah kasus kerusakan mekanikal] 🔧
ELEKTRIKAL: [jumlah kasus kerusakan elektrikal] ⚡
PNEUMATIC: [jumlah kasus kerusakan pneumatic] 🌬️
```

### 3.4 Card Performa Teknisi
```
[Nama Teknisi]
- Persentase Perbaikan Berhasil: [X]%
- Indikator Kecepatan Penyelesaian: [cepat/sedang/lambat]
- Spesialisasi: [mekanikal/elektrikal/pneumatic]
- Kontribusi Perbaikan: [X]%
```

### 3.5 Card Kasus Berulang
```
Jumlah Case Berulang >3: [jumlah kasus yang terjadi lebih dari 3 kali] 🔄
```

## 4. FITUR SISTEM

### 4.1 File Selection System
- **Interface**: File picker dengan navigasi folder
- **Scope**: `C:\xampp\htdocs\AN2024\FILE` dan semua subfolder
- **Filter**: File .xlsx hanya
- **Multi-select**: Pilih multiple file untuk analisa gabungan

### 4.2 Export & Print Features
- **PDF Export**: Generate laporan dalam format PDF
- **Print**: Cetak langsung dari browser
- **Template**: Template report profesional dengan header/footer

### 4.3 Presentation Mode
- **Web Slides**: Mode presentasi HTML/PHP/JavaScript
- **Navigation**: Previous/Next slide controls
- **Full Screen**: Full screen presentation mode
- **Animation**: Smooth transitions antar slide

## 5. ARSITEKTUR TEKNIS

### 5.1 Technology Stack
- **Backend**: PHP 7.4+
- **Excel Processing**: PhpSpreadsheet (dengan ZipArchive)
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **PDF Generation**: TCPDF atau mPDF
- **Presentation**: Reveal.js atau custom JavaScript

### 5.2 Directory Structure
```
AN2024/MTC/
├── analisis_mtc_complete_plan.md      # File ini
├── config/
│   └── analysis_config.php            # Konfigurasi sistem
├── components/
│   ├── file_selector.php             # Komponen pemilih file
│   ├── analysis_cards.php            # Komponen card analisa
│   ├── export_handler.php            # Handler export PDF
│   └── presentation_mode.php         # Mode presentasi
├── includes/
│   ├── excel_reader.php              # Reader file Excel dengan ZipArchive
│   ├── calculations.php              # Perhitungan analisa
│   ├── data_processor.php             # Proses data mentah
│   └── technician_analytics.php      # Analisa performa teknisi
├── assets/
│   ├── css/
│   │   ├── main.css                  # CSS utama
│   │   ├── cards.css                 # CSS untuk cards
│   │   └── presentation.css          # CSS untuk presentasi
│   └── js/
│       ├── main.js                   # JavaScript utama
│       ├── file_selector.js          # JS untuk file picker
│       └── presentation.js           # JS untuk presentasi
├── templates/
│   ├── pdf_template.php              # Template PDF
│   └── presentation_template.php     # Template presentasi
└── api/
    ├── analyze_file.php              # API endpoint analisa file
    └── export_pdf.php                # API endpoint export PDF
```

### 5.3 Core Logic Flow

#### 5.3.1 File Processing Flow
1. **File Selection**: User memilih file Excel melalui file picker
2. **File Validation**: Validasi format Excel dan lokasi file
3. **Sheet Reading**: Gunakan ZipArchive untuk membaca semua sheets
4. **Data Extraction**: Extract data sesuai struktur yang didefinisikan
5. **Data Validation**: Skip baris dengan kolom C kosong
6. **Data Processing**: Proses data untuk analisa

#### 5.3.2 Analysis Calculation Flow
1. **Machine Analysis**: Hitung metrik per mesin (WO, DTC, DT, OEE, MTTR, MBBR)
2. **Total Analysis**: Hitung total semua sheets
3. **Failure Category Analysis**: Kelompokkan kerusakan berdasarkan kategori
4. **Technician Performance**: Analisa performa teknisi
5. **Recurring Cases**: Identifikasi kasus berulang >3 kali

#### 5.3.3 Presentation Flow
1. **Data Collection**: Kumpulkan semua hasil analisa
2. **Card Generation**: Generate card untuk setiap metrik
3. **Dashboard Display**: Tampilkan cards dalam dashboard layout
4. **Export Options**: Sediakan opsi export dan print
5. **Presentation Mode**: Generate slide presentation

## 6. FORMULA PERHITUNGAN

### 6.1 Machine Metrics
- **WO/Mesin**: Count distinct dates per machine
- **DTC/Mesin**: Count downtime cases per machine
- **DT/Mesin**: Sum of downtime values per machine (in minutes)
- **DT Avg**: DT/Mesin ÷ DTC/Mesin
- **OEE**: (Availability × Performance × Quality) × 100%
- **MTTR**: Total DT ÷ Number of failures
- **MBBR**: Total operating time ÷ Number of failures

### 6.2 Technician Performance
- **Success Rate**: (Successful repairs ÷ Total repairs) × 100%
- **Speed Indicator**: Based on average repair time vs target
- **Specialization**: Most common failure type handled
- **Contribution**: (Technician repairs ÷ Total repairs) × 100%

### 6.3 Failure Categorization
- **Mekanikal**: Keywords: "gear", "bearing", "shaft", "mechanical", etc.
- **Elektrikal**: Keywords: "motor", "cable", "sensor", "electrical", etc.
- **Pneumatic**: Keywords: "cylinder", "valve", "air", "pneumatic", etc.

## 7. USER INTERFACE DESIGN

### 7.1 Dashboard Layout
```
┌─────────────────────────────────────────────────────────────┐
│                    MTC ANALYSIS DASHBOARD                   │
├─────────────────────────────────────────────────────────────┤
│ [File Selector] [Analyze] [Export PDF] [Print] [Present]   │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐         │
│  │   Total    │  │   Total    │  │   Total    │         │
│  │     DT     │  │    DTC     │  │     WO     │         │
│  │   [value]  │  │   [value]  │  │   [value]  │         │
│  │     📊     │  │     ⚠️     │  │     📋     │         │
│  └─────────────┘  └─────────────┘  └─────────────┘         │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │               MACHINE PERFORMANCE                    │   │
│  └─────────────────────────────────────────────────────┘   │
│                                                             │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐         │
│  │ Machine 1  │  │ Machine 2  │  │ Machine 3  │         │
│  │ WO: [val]  │  │ WO: [val]  │  │ WO: [val]  │         │
│  │ DTC: [val] │  │ DTC: [val] │  │ DTC: [val] │         │
│  │ DT: [val]  │  │ DT: [val]  │  │ DT: [val]  │         │
│  │ OEE: [val] │  │ OEE: [val] │  │ OEE: [val] │         │
│  └─────────────┘  └─────────────┘  └─────────────┘         │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │              FAILURE CATEGORIES                    │   │
│  └─────────────────────────────────────────────────────┘   │
│                                                             │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐         │
│  │ MEKANIKAL  │  │ ELEKTRIKAL │  │ PNEUMATIC  │         │
│  │   [val]    │  │   [val]    │  │   [val]    │         │
│  │     🔧     │  │     ⚡     │  │    🌬️     │         │
│  └─────────────┘  └─────────────┘  └─────────────┘         │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │            TECHNICIAN PERFORMANCE                   │   │
│  └─────────────────────────────────────────────────────┘   │
│                                                             │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐         │
│  │ Teknisi 1  │  │ Teknisi 2  │  │ Teknisi 3  │         │
│  │ Success: X%│  │ Success: X%│  │ Success: X%│         │
│  │ Speed: ★★★ │  │ Speed: ★★  │  │ Speed: ★★★★│         │
│  │ Spec: [typ]│  │ Spec: [typ]│  │ Spec: [typ]│         │
│  └─────────────┘  └─────────────┘  └─────────────┘         │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │               RECURRING CASES                       │   │
│  └─────────────────────────────────────────────────────┘   │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │ Cases >3: [value] 🔄                               │   │
│  └─────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
```

### 7.2 File Selector Interface
```
┌─────────────────────────────────────────────────────────────┐
│                    SELECT FILES TO ANALYZE                 │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│ 📁 AN2024/FILE/                                            │
│ ├─ 📁 MTC_2024/                                            │
│ │  ├─ 📄 1_WO_Mesin_Januari.xlsx                          │
│ │  ├─ 📄 2_WO_Mesin_Februari.xlsx                         │
│ │  └─ ...                                                  │
│ ├─ 📁 MTC_2025/                                            │
│ │  ├─ 📄 08_WO_Mesin_Agustus_(1).xlsx ⭐                  │
│ │  ├─ 📄 08_WO_Mesin_Agustus.xlsx                         │
│ │  └─ ...                                                  │
│                                                             │
│ [Select All] [Clear All] [Analyze Selected]                │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

## 8. IMPLEMENTATION PLAN

### 8.1 Phase 1: Core Data Processing
1. Setup directory structure
2. Implement Excel reader with ZipArchive
3. Create data extraction logic
4. Implement basic calculations

### 8.2 Phase 2: Analysis Engine
1. Implement machine metrics calculations
2. Create failure categorization system
3. Build technician performance analysis
4. Develop recurring case detection

### 8.3 Phase 3: User Interface
1. Create file selector component
2. Build dashboard with cards
3. Implement responsive design
4. Add icons and visual elements

### 8.4 Phase 4: Export & Presentation
1. Implement PDF export functionality
2. Create print-friendly layout
3. Build presentation mode
4. Add slide navigation controls

### 8.5 Phase 5: Testing & Optimization
1. Test with sample data files
2. Validate calculation accuracy
3. Optimize performance
4. User acceptance testing

## 9. DEPENDENCIES & REQUIREMENTS

### 9.1 PHP Dependencies
- PHP 7.4 or higher
- PhpSpreadsheet library
- ZipArchive extension
- TCPDF or mPDF for PDF generation

### 9.2 JavaScript Libraries
- Chart.js (optional for charts)
- Reveal.js (for presentation mode)

### 9.3 System Requirements
- Web server (Apache/Nginx)
- PHP with required extensions
- Sufficient memory for Excel processing
- Write permissions for temporary files

## 10. NEXT STEPS

Setelah rencana ini disetujui, langkah implementasi:
1. Setup struktur direktori
2. Install required dependencies
3. Implement core Excel reader
4. Build analysis calculations
5. Create user interface
6. Test dengan file contoh `08_WO_Mesin_Agustus_(1).xlsx`

---
*Document Version: 1.0*
*Created: 2025-09-21*
*Status: Planning Phase*
