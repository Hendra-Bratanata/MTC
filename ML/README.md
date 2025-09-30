# MTC Analytics System - Dokumentasi

## Deskripsi Sistem

Sistem MTC Analytics adalah solusi lengkap untuk menganalisis data maintenance mesin yang secara otomatis:

1. **Merekap file JSON** dari folder `json_output`
2. **Menghasilkan baseline atau YTD data** berdasarkan jumlah bulan
3. **Melakukan analisis ML** untuk insights dan prediksi
4. **Menyediakan dashboard visual** untuk monitoring real-time

## Struktur File Sistem

```
C:\xampp\htdocs\MTC\ML\
├── json_output/              # Folder input dengan file JSON bulanan
├── rekap_json_improved.php   # Script rekap JSON utama
├── ml_analytics.php          # Engine analisis ML
├── run_analytics.php         # Script otomatis pipeline
├── dashboard.html            # Dashboard visual
├── baseline_2024.json       # Output: Data baseline lengkap
├── ytd_2025.json            # Output: Data YTD
├── ml_analytics_report.json # Output: Laporan ML
├── comprehensive_summary.json # Output: Ringkasan eksekutif
├── dashboard_data.js        # Data untuk dashboard
└── analytics_log.txt        # Log sistem
```

## Logika Sistem

### 1. Rekap JSON (`rekap_json_improved.php`)

**Kriteria:**
- **Baseline**: Jika tahun memiliki 12 bulan data → `baseline_YYYY.json`
- **YTD**: Jika tahun memiliki < 12 bulan data → `ytd_YYYY.json`

**Fitur:**
- Deteksi otomatis file JSON berdasarkan pattern `MTC_YYYY_MM_WO_Mesin_Bulan.json`
- Aggregasi data per tahun
- Analisis statistik dasar
- Deteksi bulan yang hilang
- Perhitungan metrics kualitas data

### 2. ML Analytics (`ml_analytics.php`)

**Analisis yang dilakukan:**
- **Year-over-Year Comparison**: Perbandingan performa antar tahun
- **Trend Analysis**: Analisis tren produktivitas, kualitas, konsistensi
- **Seasonal Patterns**: Pola musiman dan quarterly performance
- **Predictive Analysis**: Forecast akhir tahun menggunakan linear extrapolation
- **Efficiency Analysis**: Ranking efficiency per bulan
- **Anomaly Detection**: Deteksi outlier menggunakan statistical threshold
- **Recommendations**: Rekomendasi berdasarkan temuan analisis

### 3. Automated Pipeline (`run_analytics.php`)

**Proses otomatis:**
1. System requirements check
2. Jalankan rekap JSON
3. Jalankan ML analytics
4. Generate comprehensive summary
5. Update dashboard data
6. Logging semua proses

## Cara Penggunaan

### Opsi 1: Manual Step-by-Step

```bash
# 1. Rekap JSON
php rekap_json_improved.php

# 2. Analisis ML
php ml_analytics.php

# 3. Lihat dashboard
# Buka dashboard.html di browser
```

### Opsi 2: Automated Pipeline (Recommended)

```bash
# Jalankan semua proses sekaligus
php run_analytics.php
```

### Opsi 3: Via Web Browser

```
http://localhost/MTC/ML/run_analytics.php?run=1
```

## Output yang Dihasilkan

### 1. `baseline_YYYY.json`
- Data lengkap 12 bulan untuk tahun tertentu
- Aggregated metrics
- Monthly breakdown
- Statistical analysis
- Data quality assessment

### 2. `ytd_YYYY.json` 
- Data YTD (Year-to-Date) untuk tahun berjalan
- Missing months information
- Data completeness percentage
- Performance indicators

### 3. `ml_analytics_report.json`
- Executive summary
- Detailed insights dan analysis
- Predictions dan forecasting
- Anomaly detection results
- Recommendations

### 4. `comprehensive_summary.json`
- Executive dashboard metrics
- Performance status
- Critical alerts
- Priority actions
- Monitoring KPIs

## Key Metrics yang Dianalisis

### Primary KPIs:
- **Total WO (Work Orders)**: Jumlah work order
- **Total DTC**: Data tidak tersedia/corrupt
- **Avg DT per DTC**: Rata-rata downtime per DTC (indikator efficiency)
- **Consistency Score**: Skor konsistensi proses
- **Data Completeness**: Kelengkapan data dalam persen

### Performance Indicators:
- **Productivity Trend**: Tren produktivitas
- **Quality Trend**: Tren kualitas (berdasarkan efficiency)
- **Consistency Trend**: Tren konsistensi proses

## Dashboard Features

Dashboard HTML menyediakan:
- **Real-time Metrics**: Key performance indicators
- **Interactive Charts**: Line charts, bar charts, radar charts
- **Trend Visualization**: Comparison 2024 vs 2025
- **Alert System**: Color-coded status indicators
- **Responsive Design**: Mobile-friendly interface

## Machine Learning Features

### 1. Statistical Analysis
- Mean, median, standard deviation
- Min/max values
- Confidence intervals

### 2. Trend Detection
- Linear trend calculation
- Direction classification (increasing/decreasing/stable)
- Strength assessment

### 3. Anomaly Detection
- Statistical threshold-based detection
- Z-score analysis
- Outlier identification

### 4. Predictive Analytics
- Linear extrapolation for year-end forecast
- Confidence interval calculation
- Trend extrapolation

### 5. Performance Scoring
- Consistency scoring algorithm
- Productivity scoring
- Efficiency scoring

## Automatisasi dan Scheduling

### Cron Job Setup (Linux/Unix):
```bash
# Jalankan setiap hari jam 6 pagi
0 6 * * * cd /path/to/MTC/ML && php run_analytics.php

# Jalankan setiap Senin jam 8 pagi
0 8 * * 1 cd /path/to/MTC/ML && php run_analytics.php
```

### Windows Task Scheduler:
1. Buka Task Scheduler
2. Create Basic Task
3. Set trigger (Daily/Weekly)
4. Action: Start a program
5. Program: `php.exe`
6. Arguments: `C:\xampp\htdocs\MTC\ML\run_analytics.php`

## Troubleshooting

### Common Issues:

1. **File tidak ditemukan**
   ```
   Error: JSON output directory not found
   ```
   **Solution**: Pastikan folder `json_output` ada dan berisi file JSON

2. **Permission denied**
   ```
   Error: File write permissions
   ```
   **Solution**: Set write permission pada folder MTC/ML

3. **Invalid JSON**
   ```
   Warning: Invalid JSON in file
   ```
   **Solution**: Check format file JSON, pastikan valid

4. **Memory limit**
   ```
   Fatal error: Allowed memory size exhausted
   ```
   **Solution**: Increase PHP memory_limit di php.ini

### Log Files:
- `analytics_log.txt`: Log semua proses
- PHP error log untuk debug lebih lanjut

## Pengembangan Lanjutan

### Fitur yang Bisa Ditambahkan:
1. **Real-time Data Streaming**: WebSocket untuk update real-time
2. **Advanced ML Models**: Prophet untuk time series forecasting
3. **API Endpoints**: RESTful API untuk integrasi eksternal
4. **Email Alerts**: Notifikasi otomatis untuk anomali
5. **Database Integration**: Simpan hasil ke database
6. **Advanced Visualization**: Chart.js interactive charts
7. **Mobile App**: React Native atau Flutter app

### Integrasi Database:
```sql
-- Contoh struktur tabel untuk menyimpan hasil analisis
CREATE TABLE mtc_analytics (
    id INT PRIMARY KEY AUTO_INCREMENT,
    analysis_date DATE,
    year INT,
    type ENUM('baseline', 'ytd'),
    total_wo INT,
    total_dtc INT,
    avg_dt_per_dtc DECIMAL(10,2),
    consistency_score DECIMAL(5,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Kontribusi dan Support

Untuk pengembangan lebih lanjut:
1. Dokumentasikan perubahan pada file ini
2. Test semua functionality sebelum deployment
3. Backup data sebelum menjalankan script baru
4. Monitor log files untuk error detection

---

**Dibuat oleh**: MTC Analytics Team  
**Tanggal**: September 2025  
**Versi**: 1.0