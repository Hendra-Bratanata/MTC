# Analisis Data JSON - Laporan Kerusakan Mesin Juli 2025

## Ringkasan Data

**Sumber File:** 07_WO_Mesin_Juli.xlsx  
**Tanggal Generate:** 2025-09-23 05:04:49  
**Total Sheet:** 27  
**Total Work Order:** 245  
**Total Downtime:** 5,753 menit  
**Rata-rata Downtime per DTC:** 49.17 menit  

## Temuan Utama

### 1. Kinerja Mesin Secara Keseluruhan

#### Mesin dengan Kinerja Terbaik (Availability Tertinggi):
- **Dry 4 Bobst**: 100% (MTBF: 41h 15j)
- **Slitting 7 HGH**: 100% (MTBF: 41h 15j)
- **Rewind 1 iMac**: 100% (MTBF: 41h 15j)
- **Rewind 2 iMac**: 100% (MTBF: 41h 15j)
- **Inspection 2 iMac**: 100% (MTBF: 41h 15j)

#### Mesin dengan Kinerja Terburuk (Availability Terendah):
- **Dry 3 Bobst**: 95.62% (MTBF: 2h 3j) - **KRITIS**
- **Bag Making 1 FBZ**: 98.49% (MTBF: 3h 8j)
- **Pinting 3 Bobst**: 98.56% (MTBF: 1h 16j) - **KRITIS**

### 2. Analisis Downtime

#### Total Downtime per Mesin (Top 5):
1. **Dry 3 Bobst**: 1,981 menit (33.0 jam)
2. **Bag Making 1 FBZ**: 661 menit (11.0 jam)
3. **Extrusion iMac**: 550 menit (9.2 jam)
4. **Pinting 3 Bobst**: 630 menit (10.5 jam)
5. **Dry 2 WDL**: 274 menit (4.6 jam)

#### Rata-rata Downtime per Kerusakan (Tertinggi):
1. **Bag Making 1 FBZ**: 73.44 menit
2. **Bag Making 3 ZhouTai**: 87.75 menit
3. **Extrusion iMac**: 68.75 menit
4. **Pinting 3 Bobst**: 35 menit
5. **Dry 5 OLY**: 39.63 menit

### 3. Pola Kerusakan yang Sering Terjadi

#### A. Kerusakan Bearing (Paling Dominan)
- **Frekuensi:** ~30% dari total kerusakan
- **Mesin terdampak:** Pinting 3 Bobst, Dry 2 WDL, Slitting machines
- **Contoh kasus:**
  - Bearing Guide Roll kering (Slitting 1 iMac)
  - Bearing AS Cooling Roll aus (Pinting 3 Bobst)
  - Bearing Roll backup macet (Dry 2 WDL)

#### B. Kebocoran Selang Angin
- **Frekuensi:** ~25% dari total kerusakan
- **Mesin terdampak:** Pinting 2 WDL, Dry 2 WDL, Slitting machines
- **Penyebab umum:** Selang rapuh, fitting rusak, clamp kendor

#### C. Masalah Kompresor/Angin Tekor
- **Frekuensi:** ~15% dari total kerusakan
- **Dampak:** Multi-mesin terpengaruh simultaneously
- **Penyebab:** Kompresor drop, overheat, motor temperature overload

#### D. Kerusakan Elektrikal/Sensor
- **Frekuensi:** ~20% dari total kerusakan
- **Mesin terdampak:** Bag Making machines, Dry 3 Bobst
- **Contoh:** Sensor EPC error, Contactor triped, Monitor mati

### 4. Analisis Teknisi

#### Distribusi Kerja per Teknisi:
1. **Suko Utomo:** ~40% dari total WO
2. **Sriyono:** ~35% dari total WO
3. **Wardi:** ~25% dari total WO

#### Waktu Respon Rata-rata:
- **Respon tercepat:** 0-5 menit (sebagian besar kasus)
- **Respon terlama:** 66.3 menit (kasus tertentu)

### 5. Masalah Kritis yang Memerlukan Perhatian Segera

#### A. Dry 3 Bobst (Status: KRITIS)
- **Masalah utama:** Mesin error berulang kali (480 menit downtime)
- **Penyebab:** Masalah elektrikal dan PLC system
- **Status:** Sedang pengajuan service Bobst
- **Dampak:** Produktivitas turun drastis

#### B. Pinting 3 Bobst (Status: KRITIS)
- **Masalah utama:** Kerusakan mechanical berulang
- **Penyebab:** Bearing aus, AS Sidelay goyang, Cooling Roll macet
- **Dampak:** Downtime tinggi, kualitas produk terpengaruh

#### C. Bag Making 1 FBZ (Status: WASPADA)
- **Masalah utama:** Error sistem servo dan tension control
- **Penyebab:** Motor servo error, Limit Switch bermasalah
- **Dampak:** Produksi terhambat, waste material meningkat

## Rekomendasi

### 1. Tindakan Segera (Prioritas Tinggi)

#### A. Untuk Dry 3 Bobst:
- **Segera** follow-up pengajuan service ke Bobst
- **Siapkan** rencana backup production jika mesin tidak dapat diperbaiki
- **Evaluasi** kemungkinan rental mesin sementara
- **Dokumentasikan** semua error code dan pola kerusakan untuk technician support

#### B. Untuk Pinting 3 Bobst:
- **Lakukan** comprehensive bearing replacement program
- **Ganti** semua AS Sidelay yang menunjukkan tanda-tanda keausan
- **Implementasikan** predictive maintenance untuk vibration monitoring
- **Stock** spare parts critical (Bearing 6214 zz, 61905-2RSI)

#### C. Untuk Bag Making 1 FBZ:
- **Kalibrasi ulang** semua sensor dan limit switch
- **Cek** sistem servo drive dan motor
- **Training** operator untuk proper handling
- **Siapkan** spare parts servo system

### 2. Program Pemeliharaan Preventif

#### A. Program Bearing Management:
- **Schedule:** Penggantian bearing setiap 3,000 jam operasi
- **Lubrication:** Program pelumasan bearing setiap 500 jam
- **Monitoring:** Implement vibration analysis system
- **Spare parts:** Stock minimum 2 unit untuk setiap tipe bearing kritis

#### B. Program Selang dan Fitting Management:
- **Inspeksi visual:** Mingguan untuk semua selang angin
- **Penggantian:** Selang angin setiap 6 bulan atau jika terlihat retak
- **Quality control:** Gunakan selang dengan grade industrial
- **Training:** Operator untuk melaporkan kebocoran segera

#### C. Program Kompresor Maintenance:
- **Daily check:** Pressure level, temperature, oil level
- **Weekly maintenance:** Drain air tank, check filter
- **Monthly service:** Professional maintenance service
- **Backup system:** Siapkan kompresor cadangan

### 3. Improvement Sistem

#### A. Implementasi Predictive Maintenance:
- **Vibration monitoring:** Untuk mesin kritis
- **Temperature monitoring:** Untuk motor dan bearing
- **Pressure monitoring:** Untuk sistem pneumatic
- **Oil analysis:** Untuk gearbox dan hydraulic system

#### B. Digitalisasi Maintenance:
- **CMMS system:** Computerized Maintenance Management System
- **Mobile reporting:** Aplikasi mobile untuk laporan kerusakan
- **Real-time monitoring:** Dashboard untuk kinerja mesin
- **Historical data:** Analisis trend kerusakan

#### C. Training dan Development:
- **Technical training:** Untuk teknisi maintenance
- **Operator training:** Basic troubleshooting dan proper handling
- **Safety training:** Prosedur maintenance yang aman
- **Documentation:** Standard Operating Procedure (SOP)

### 4. Manajemen Spare Parts

#### A. Critical Spare Parts List:
1. **Bearing:** Berbagai ukuran (6001, 6005, 6006, 6009, 61905, 6214)
2. **Selang angin:** Nylon 08mm, 10mm, PU 10mm
3. **Fitting:** Berbagai ukuran dan tipe
4. **Sensor:** EPC, Encoder, Limit Switch
5. **Electrical:** Contactor, MCB, Fuse

#### B. Inventory Management:
- **Minimum stock:** 2 unit untuk spare parts kritis
- **Maximum stock:** 5 unit untuk fast-moving items
- **Lead time:** Pertimbangkan lead time procurement
- **Supplier:** Develop multiple supplier untuk critical items

### 5. Monitoring dan KPI

#### A. Key Performance Indicators:
- **OEE (Overall Equipment Effectiveness):** Target >85%
- **MTBF (Mean Time Between Failures):** Target improvement 20%
- **MTTR (Mean Time To Repair):** Target <30 menit
- **Availability:** Target >95% untuk semua mesin

#### B. Reporting:
- **Daily report:** Downtime dan kerusakan hari ini
- **Weekly report:** Trend analisis dan action plan
- **Monthly report:** Comprehensive performance analysis
- **Quarterly review:** Strategic planning dan budgeting

## Kesimpulan

Data menunjukkan bahwa **Dry 3 Bobst** dan **Pinting 3 Bobst** memerlukan perhatian segera karena downtime yang sangat tinggi. Masalah bearing dan kebocoran selang angin adalah penyebab utama kerusakan di sebagian besar mesin.

Dengan implementasi program pemeliharaan preventif yang terstruktur, digitalisasi sistem maintenance, dan training yang memadai, diharapkan dapat meningkatkan availability mesin dan mengurangi downtime hingga 30-40% dalam 6 bulan ke depan.

**Action items prioritas:**
1. Service Dry 3 Bobst (segera)
2. Bearing replacement program Pinting 3 Bobst
3. Implementasi predictive maintenance
4. Development spare parts inventory system
5. Training program untuk teknisi dan operator

---
*Laporan ini dibuat berdasarkan analisis data JSON per tanggal 23 September 2025*
