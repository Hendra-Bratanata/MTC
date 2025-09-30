# Analisa Data WO Mesin

File: 08_WO_Mesin_Agustus.xlsx
Generated: 2025-09-25 10:13:28

## Daftar Sheet

1. Pinting 1 WDL
2. Pinting 2 WDL
3. Pinting 3 Bobst
4. Pinting 4 FUJI
5. Dry 1 WDL
6. Dry 2 WDL
7. Dry 3 Bobst
8. Dry 4 Bobst
9. Dry 5 OLY
10. Extrusion iMac
11. Inspection 1 iMac
12. Inspection 2 iMac
13. Bag Making 1 FBZ
14. Bag Making 2 FBZ
15. Bag Making 3 ZhouTai
16. Slitting 1 iMac
17. Slitting 2 iMac
18. Slitting 3 iMac
19. Slitting 4 iMac
20. Slitting 5 iMac
21. Slitting 6 iMac
22. Slitting 7 HGH
23. Rewind 1 iMac
24. Rewind 2 iMac
25. Rewind 3 iMac
26. Rewind 4 iMac
27. Lain - Lain

## Sheet: Pinting 1 WDL

### Informasi Header

- **Nama Mesin**: : Printing 1 Worldly
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45882.0 | Pindah Strobo dari P2 ke P1 | 0.5729166666666666 | 0.5763888888888888 | 0.5902777777777778 | 0.003472222222 | 20 |   |  | Pemindahan Strobo | Lepas dari P2 dan pasang di P1 | Sriyono | 1.0 |
| 2.0 | 45882.0 | Angin Rewinder bocor | 0.6770833333333334 | 0.6770833333333334 | 0.6805555555555556 |  | 5 | Berhenti | 5 | Selang pecah | Sambung dengan Fitting
  # Fitting 08 X 08 MM - TEE / T : 1 Pcs | Wardi | 2.0 |
| 3.0 | 45882.0 | Selang angin Unwinder bocor | 0.8715277777777778 | 0.8715277777777778 | 0.875 |  | 5 | Berhenti | 5 | Selang pecah | Sambung dengan Fitting
  # Fitting 08 X 08 MM - LURUS : 1 Pcs | Wardi | 2.0 |
| 4.0 | 45883.0 | Cek Unit 4, posisi luar oblak | 0.8125 | 0.8125 | 0.8229166666666666 |  | 15 | Persiapan |  | AS kendor | Cek Cones dan pengunci AS | Wardi | 2.0 |
| 5.0 | 45883.0 | Sidelay Unit 5 goyang | 0.9375 | 0.9375 | 0.9479166666666666 |  | 15 | Berhenti | 15 | Pengunci Sidelay kendor | Bongkar dan kencangkan instalasi | Wardi | 2.0 |
| 6.0 | 45883.0 | Pisau Unwinder tidak mau motong | 0.2847222222222222 | 0.2847222222222222 | 0.3194444444444444 |  | 50 | Berhenti | 50 | Pisau tidak mau motong | Cek Pneumatic, Solenoid dan Silencer | Suko Utomo | 3.0 |
| 7.0 | 45884.0 | Sidelay Unit 7 goyang | 0.3541666666666667 | 0.3541666666666667 | 0.375 |  | 30 | Persiapan |  | AS Sidelay aus |  | Sriyono | 1.0 |
| 8.0 | 45884.0 | Dancer Rewinder tidak berfungsi normal, pisau Splicing Rewinder error | 0.4166666666666667 | 0.4166666666666667 | 0.4305555555555556 |  | 20 | Berhenti | 20 | Pisau Unwinder error | Setting sensor Splicing dan cek Dancer Rewinder | Sriyono | 1.0 |
| 9.0 | 45884.0 | Cooling Roll Unit 2 seret/oblak | 0.9409722222222222 | 0.9409722222222222 | 1.0 |  | 85 | Berhenti | 85 | Bearing rusak | Ganti Bearing
  # Deep Groove Ball Bearing 61908-2RZ SKF : 1 Pcs | Wardi | 2.0 |
| 10.0 | 45884.0 |  | 0.0 | 0.0 | 0.013888888888888888 |  | 20 | Berhenti | 20 | Cooling Roll seret | Pasang Cooling Roll yang sudah diganti Bearing | Suko Utomo | 3.0 |
| 11.0 | 45885.0 |  | 0.375 | 0.375 | 0.4027777777777778 |  | 40 | Persiapan |  | Counter Meter error |  | Sriyono | 1.0 |
| 12.0 | 45885.0 | Heater Unit 4 error | 0.40625 | 0.40625 | 0.4166666666666667 |  | 15 | Berhenti | 15 | Temperature Control Heater error | Setting Temperature Digital | Sriyono | 1.0 |
| 13.0 | 45885.0 | Angin tekor | 0.5416666666666666 | 0.5416666666666666 | 0.5451388888888888 |  | 5 | Berhenti | 5 | Kompresor Overheat | Restart Kompresor | Wardi | 2.0 |
| 14.0 | 45885.0 | Selang angin Press Roll Unit 2 bocor | 0.6319444444444444 | 0.6319444444444444 | 0.6354166666666666 |  | 5 | Persiapan |  | Selang angin pecah | Ganti selang angin | Wardi | 2.0 |
| 15.0 | 45887.0 | Selang angin Rewinder bocor | 0.6840277777777778 | 0.6840277777777778 | 0.6944444444444444 |  | 15 | Berhenti | 15 | Selang bocor | Ganti selang dan Fitting
  # Selang Nylon 08 mm : 5 Meter
  # Fitting 08 X 08 MM - TEE / T : 1 Pcs | Sriyono | 2.0 |
| 16.0 | 45887.0 | Selang angin Rewinder bocor | 0.7673611111111112 | 0.7673611111111112 | 0.7708333333333334 |  | 5 | Berhenti | 5 | Selang bocor | Ganti selang angin
  # Selang Nylon 08 mm : 1 Meter | Sriyono | 2.0 |
| 17.0 | 45888.0 | Breaker Heater Unit 3 &amp; 4 error | 0.3611111111111111 | 0.3611111111111111 | 0.3819444444444444 |  | 30 | Persiapan |  |  | Ganti Contactor baru
  # Contactor LC1D 80 M7 3P SCHNEIDER - 80A : 1 Pcs | Suko Utomo | 1.0 |
| 18.0 | 45888.0 | Sidelay Unit 5 tidak bisa keluar | 0.5875 | 0.5875 | 0.59375 |  | 9 | Berhenti | 9 | AS Cylinder tidak bisa mundur saat di setting | Cek AS dan kabel motor Register | Suko Utomo | 1.0 |
| 19.0 | 45891.0 | Guide Roll Chamber Unit 1 oblak | 0.6041666666666666 | 0.6041666666666666 | 0.6111111111111112 |  | 10 | Berhenti | 10 | Guide Roller oblak ke kanan-kiri | Setting Guide Roll | Suko Utomo | 1.0 |
| 20.0 | 45894.0 | Selang angin Unwinder bocor | 0.34027777777737356 | 0.34027777777737356 | 0.34375 |  | 5 | Persiapan |  | Selang angin pecah | Ganti selang
  # Selang Nylon 08 mm : 1 Meter | Wardi | 1.0 |
| 21.0 | 45894.0 | Register error, grafik Unit 7 tidak mau mengunci | 0.8645833333333334 | 0.8645833333333334 | 0.8888888888888888 |  | 35 | Berhenti | 35 | Register error | Cek Roll dan motor Register | Suko Utomo | 2.0 |
| 22.0 | 45894.0 | Register tidak stabil | 0.90625 | 0.90625 | 0.9618055555555556 |  | 80 | Berhenti | 80 | Register error | Compensator ulang, reset dan cek Encoder Register, ganti join-an Encoder ke Pulley Vanbelt Register | Suko Utomo | 2.0 |
| 22.0 | 45894.0 | AS Unwinder oblak | 0.24305555555555555 | 0.24305555555555555 | 0.2534722222222222 |  | 15 | Berhenti | 15 | Baut Airshaft lepas | Pasang baut dan setting Dogpoint | Sriyono | 3.0 |
| 23.0 | 45895.0 | Press Unit 5 tidak mau naik | 0.020833333333333332 | 0.020833333333333332 | 0.034722222222222224 |  | 20 | Persiapan |  | Coil kotor | Bongkar dan bersihkan Coil | Sriyono | 3.0 |
| 24.0 | 45896.0 | Cooling Roll Unit 5-6-8 goyang | 0.5833333333333334 | 0.5833333333333334 | 0.6319444444444444 |  | 70 | Berhenti | 70 | Bearing rusak | AS Cooling Roll Unit 6 aus (pindah dari P1-U3), Bearing Cooling Roll Unit 5 &amp; 8 rusak (ganti Bearing baru)
  # Deep Groove Ball Bearing 61908-2RZ SKF : 2 Pcs | Wardi | 1.0 |
| 25.0 | 45896.0 | Guide Roll Chamber Unit 6 seret | 0.013888888888888888 | 0.013888888888888888 | 0.024305555555555556 |  | 15 | Berhenti | 15 | Bearing Guide Roll seret/macet | Bongkar dan ganti Bearing baru
  # Ball Bearing 6001 zz SKF : 1 Pcs | Sriyono | 3.0 |
| 26.0 | 45896.0 | AS Splicing Unwinder tidak bisa kebuka | 0.0798611111111111 | 0.0798611111111111 | 0.08680555555555555 |  | 10 | Tetap Jalan |  | Baut pengunci Airshaft kendor | Bongkar dan kencangkan baut | Sriyono | 3.0 |
| 27.0 | 45897.0 | Burner tidak mau panas | 0.3541666666666667 | 0.3541666666666667 | 0.3819444444444444 |  | 40 | Berhenti | 40 | V-Belt Blower rusak | Ganti V-Belt baru sementara running dengan Heater Electric
  # V Belt B-58 - MITSUBOSHI : 2 Pcs | Wardi | 1.0 |
| 28.0 | 45897.0 | EPC tidak berfungsi, manual tidak bergerak | 0.8125 | 0.8125 | 0.8541666666666666 |  | 60 | Berhenti | 60 | EPC tidak menyala | Cek elektrikal (kabel motor EPC putus), perbaiki sambungan kabel | Suko Utomo | 2.0 |
| 29.0 | 45897.0 | Guide Roll Chamber Unit 1 oblak | 0.0 | 0.0 | 0.010416666666666666 |  | 15 | Berhenti | 15 | Guide Roll goyang | Cek kondisi Guide Roll (OK), setting ulang posisi instalasi | Sriyono | 3.0 |
| 30.0 | 45898.0 | Airshaft Unwinder Side A oblak | 0.6666666666666666 | 0.6666666666666666 | 0.6875 |  | 30 | Berhenti | 30 | AS goyang | Cek putaran dan ganti Dogpoint | Suko Utomo | 2.0 |
| 31.0 | 45898.0 | Sidelay Unit 3 seret | 0.0798611111111111 | 0.0798611111111111 | 0.08680555555555555 |  | 10 | Berhenti | 10 | Bearing Sidelay kotor | Cek Bearing (OK) dan cleaning-pelumasan | Sriyono | 3.0 |
| 32.0 | 45898.0 | AS Unwinder oblak | 0.19444444444444445 | 0.19444444444444445 | 0.20833333333333334 |  | 20 | Berhenti | 20 | Spi AS Unwinder rusak | Buat Spi baru dan ganti Spi+Dogpoint, cek kondisi penguncian Airshaft (OK) | Sriyono | 3.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 34
- **Total DTC**: 24
- **Total DT**: 649
- **Rata-rata DT per DTC**: 27.04

---

## Sheet: Pinting 2 WDL

### Informasi Header

- **Nama Mesin**: : Printing 2 Worldly
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45870.0 | Angin turun | 0.5555555555555556 | 0.5597222222222222 | 0.5666666666666667 | 0.004166666667 | 10 | Berhenti | 16 | Angin tekor | Cek Unit dan temperature Kompresor, reset Kompresor | Suko Utomo | 1.0 |
| 2.0 | 45871.0 | Guide Roll Unwinder miring | 0.3506944444444444 | 0.3506944444444444 | 0.3576388888888889 |  | 10 | Tetap Jalan |  | Baut kendor | Setting balance kiri-kanan dan kencangkan | Suko Utomo | 1.0 |
| 3.0 | 45873.0 | Angin Touch Roll bocor | 0.6180555555555556 | 0.625 | 0.6944444444444444 | 0.006944444444 | 100 | Berhenti | 110 | Solenoid Touch Roll bocor | Ganti Solenoid dari Rewinder Printing 1 | Wardi | 1.0 |
| 4.0 | 45874.0 | Selang angin Unit 3 bocor | 0.3333333333333333 | 0.3333333333333333 | 0.3368055555555556 |  | 5 | Berhenti | 5 | Selang angin pecah | Ganti selang angin
  # Selang Nylon 08 mm : 3 Meter | Wardi | 1.0 |
| 5.0 | 45877.0 | Perbaikan EPC | 0.006944444444444444 | 0.006944444444444444 | 0.010416666666666666 |  | 5 | Berhenti | 5 | EPC error | Cek dan bersihkan kemudian reset sensor EPC | Sriyono | 3.0 |
| 6.0 | 45880.0 | Ganti Cones Unit 5 | 0.2986111111111111 | 0.2986111111111111 | 0.3159722222222222 |  | 25 | Persiapan |  | Ukuran Cones terlalu besar | Ganti Cones | Suko Utomo | 3.0 |
| 7.0 | 45881.0 | Dudukan bak tinta Unit 5 tidak bisa naik | 0.3333333333321207 | 0.3368055555547471 | 0.34375 | 0.003472222223 | 10 | Persiapan |  | Dudukan tinta tidak bisa naik | Cek dan kencangkan pengunci Gear AS | Sriyono | 1.0 |
| 8.0 | 45881.0 | Chamber Unit 3, 4 dan 7 | 0.017361111111111112 | 0.020833333333333332 | 0.041666666666666664 | 0.003472222222 | 30 | Berhenti | 35 | Mekanikal Gear lepas | Bongkar Stopper Gear dan setel balance | Suko Utomo | 3.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 9
- **Total DTC**: 5
- **Total DT**: 171
- **Rata-rata DT per DTC**: 34.2

---

## Sheet: Pinting 3 Bobst

### Informasi Header

- **Nama Mesin**: : Printing 3 Bobst
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45870.0 | Pompa Unit 2 mampet | 0.5486111111111112 | 0.5486111111111112 | 0.5625 |  | 20 | Tetap Jalan |  | Pompa mati | Bongkar dan bersihkan | Suko Utomo | 1.0 |
| 2.0 | 45870.0 | Angin Kompresor tekor | 0.5555555555555556 | 0.5597222222222222 | 0.5666666666666667 | 0.004166666667 | 10 | Berhenti | 16 | Angin tekor | Cek Unit dan temperature Kompresor, reset Kompresor | Suko Utomo | 1.0 |
| 3.0 | 45870.0 | Touch Roll Rewinder error, tekanan angin kosong | 0.6527777777777778 | 0.6527777777777778 | 0.6666666666666666 |  | 20 | Berhenti | 20 | Tekanan angin bocor | Bongkar Pneumatic, lanjut shift 2 | Suko Utomo | 1.0 |
| 4.0 | 45870.0 | Angin Touch Roll Rewinder error | 0.6666666666666666 | 0.6666666666666666 | 0.6805555555555556 |  | 20 | Berhenti | 20 | Pneumatic Touch Roll bocor | Bongkar Pneumatic dan ganti Seal, sementara pakai Seal O-Ring | Sriyono | 2.0 |
| 5.0 | 45873.0 | Guide Roll Unit 2 &amp; 3 oblak | 0.003472222222222222 | 0.003472222222222222 | 0.010416666666666666 |  | 10 | Berhenti | 10 | Baut Stopper Balance kendor (balance Guide Roll) | Setting dan kencangkan baut Stopper Balance | Sriyono | 3.0 |
| 6.0 | 45874.0 | AS Sidelay Unit 8 goyang | 0.3888888888888889 | 0.3888888888888889 | 0.4791666666666667 |  | 130 | Berhenti | 130 | AS bagian dalam goyang | Kencangkan baut pengunci AS dan dinamo, ganti Oil Seal dan Cones
  # Oil Seal TC 70-95-13 : 1 Pcs
  # Cones Printing Bobst : 1 Pcs | Wardi | 1.0 |
| 7.0 | 45874.0 | Cooling Roll Unit 2 macet | 0.14722222222222223 | 0.14930555555555555 | 0.17708333333333334 | 0.002083333333 | 40 | Berhenti | 43 | Bearing rusak | Bongkar dan ganti Bearing baru
  # Ball Bearing 61905-2RZ SKF : 1 Pcs | Sriyono | 3.0 |
| 8.0 | 45874.0 | Pompa Unit 9 mampet | 0.28125 | 0.28125 | 0.2881944444444444 |  | 10 | Tetap Jalan |  | Selang input mampet | Semprot selang dengan angin | Sriyono | 3.0 |
| 9.0 | 45877.0 | Furnisher Unit 5 macet | 0.7673611111111112 | 0.7673611111111112 | 0.7916666666666666 |  | 35 | Persiapan |  | Bearing macet/rusak | Pindah dari Unit 7 ke Unit 5 | Suko Utomo | 2.0 |
| 10.0 | 45877.0 | Stopper Press Roll Unit 2 tidak bisa masuk | 0.9236111111111112 | 0.9236111111111112 | 0.9305555555555556 |  | 10 | Berhenti | 10 | Baut Stopper terlalu panjang | Potong ukuran baut | Suko Utomo | 2.0 |
| 11.0 | 45880.0 | Furnisher Unit 5 macet | 0.35555555555555557 | 0.3576388888888889 | 0.3645833333333333 | 0.002083333333 | 10 | Persiapan |  | Furnisher macet | Cek dan kencangkan baut Couple Furnisher | Sriyono | 1.0 |
| 12.0 | 45881.0 | Regulator balance Unit 3 oblak | 0.28125 | 0.28125 | 0.2916666666666667 |  | 15 | Berhenti | 15 | Balance Unit 3 oblak | Setel putaran balance | Suko Utomo | 3.0 |
| 13.0 | 45882.0 | Sidelay Unit 1 &amp; 2 goyang | 0.3645833333333333 | 0.3680555555555556 | 0.3888888888888889 | 0.003472222222 | 30 | Berhenti | 35 | Sidelay goyang | Cek dan ganti Cones baru
  # Cones Printing Bobst : 2 Pcs | Sriyono | 1.0 |
| 14.0 | 45884.0 | Pompa Unit 9 macet | 0.1597222222222222 | 0.1597222222222222 | 0.16666666666666666 |  | 10 | Persiapan |  | Tidak ada saringan | Bersihkan sirkulasi | Suko Utomo | 3.0 |
| 15.0 | 45884.0 | Furnisher Unit 9 miring | 0.2048611111111111 | 0.20833333333333334 | 0.22916666666666666 | 0.003472222222 | 30 | Berhenti | 35 | AS Furnisher mentok, Bearing kotor | Setel AS Furnisher dan bersihkan Bearing | Suko Utomo | 3.0 |
| 16.0 | 45885.0 | Angin tekor | 0.5416666666666666 | 0.5416666666666666 | 0.5451388888888888 |  | 5 | Berhenti | 5 | Kompresor Overheat | Restart Kompresor | Wardi | 2.0 |
| 17.0 | 45887.0 | Furnisher Unit 1 macet | 0.7118055555555556 | 0.7118055555555556 | 0.71875 |  | 10 | Berhenti | 10 | Furnisher macet, tinta kering | Bersihkan tinta dan beri pelumas pada Furnisher | Sriyono | 2.0 |
| 18.0 | 45887.0 | Angin Cylinder tidak mengunci | 0.7361111111111112 | 0.7361111111111112 | 0.7395833333333334 |  | 5 | Berhenti | 5 | Cylinder tidak dapat mengunci | Setting tekanan angin Pneumatic Cylinder | Sriyono | 2.0 |
| 19.0 | 45888.0 | AS Cones Unit 2 susah masuk | 0.375 | 0.375 | 0.4166666666666667 |  | 60 | Persiapan |  | AS Cylinder tidak mengunci | Cek Pneumatic IN-OUT dan Solenoid, modifikasi instalasi selang | Suko Utomo | 1.0 |
| 20.0 | 45888.0 | Selang angin Doctor Blade Unit 2 bocor | 0.0 | 0.0 | 0.006944444444444444 |  | 10 | Persiapan |  | Selang angin DB bocor | Potong dan perbaiki sambungan selang | Wardi | 3.0 |
| 21.0 | 45888.0 | Axial Register Unit 2 error | 0.11458333333333333 | 0.11458333333333333 | 0.125 |  | 15 | Berhenti | 15 | Breaker Register triped | Cek Timing Belt Register dan reset Breaker | Wardi | 3.0 |
| 22.0 | 45889.0 | AS Cylinder Unit 3 &amp; 5 goyang | 0.06944444444444445 | 0.06944444444444445 | 0.11736111111111111 |  | 69 | Berhenti | 69 | Cones tidak presisi | Ganti Cones
  # Cones Printing Bobst : 3 Pcs | Wardi | 3.0 |
| 22.0 | 45889.0 | Pompa Unit 1 mampet, tidak bisa keluar | 0.1388888888888889 | 0.1388888888888889 | 0.14583333333333334 |  | 10 | Tetap Jalan |  | Pompa mampet | Sirkulasi ulang pompa | Wardi | 3.0 |
| 23.0 | 45895.0 | Trouble Turret Rewinder | 0.4201388888888889 | 0.4236111111111111 | 0.4444444444444444 | 0.003472222222 | 30 | Berhenti | 35 | Turret White bunyi kasar | Buka cover gearbox dan lubrikasi + setting | Wardi | 1.0 |
| 24.0 | 45895.0 | Perbaikan Chamber Unit 5, hisapan angin terlalu besar | 0.8541666666666666 | 0.8541666666666666 | 0.875 |  | 30 | Berhenti | 30 | Bandulan Damper terlalu menutup | Setel bandulan Dumper | Suko Utomo | 2.0 |
| 25.0 | 45896.0 | Angin Unit 2 bocor | 0.5763888888888888 | 0.5763888888888888 | 0.5833333333333334 |  | 10 | Persiapan |  | Pressure AS Sidelay turun | Setting ulang Regulator AS Sidelay | Wardi | 1.0 |
| 26.0 | 45896.0 | Ink Roller Unit 5 tidak bisa berputar | 0.5833333333333334 | 0.5833333333333334 | 0.625 |  | 60 | Berhenti | 60 | AS Couple Gearbox lepas | Pasang dan setting posisi AS pada Gearbox, kencangkan instalasi | Wardi | 1.0 |
| 27.0 | 45897.0 | Cylinder Unit 2 tidak bisa dilepas | 0.5 | 0.5104166666666666 | 0.5208333333333334 | 0.01041666667 | 15 | Persiapan |  | Solenoid Valve macet | Release angin dari Solenoid Valve dan tabung AS Sidelay | Wardi | 1.0 |
| 28.0 | 45897.0 | Angin tekor | 0.625 | 0.625 | 0.6284722222222222 |  | 5 | Berhenti | 5 | Kompresor Overheat | Restart Kompresor | Wardi | 1.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 30
- **Total DTC**: 19
- **Total DT**: 568
- **Rata-rata DT per DTC**: 29.89

---

## Sheet: Pinting 4 FUJI

### Informasi Header

- **Nama Mesin**: : Printing 4 FUJI
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45882.0 | Gas error | 0.8854166666666666 | 0.8958333333333334 | 1.0 | 0.01041666667 | 150 | Berhenti | 165 | Gas Burner error | Cek elektrikal, lanjut shift 3 | Wardi | 2.0 |
| 2.0 | 45882.0 | Gas error | 0.0 | 0.0 | 0.3333333333333333 |  | 480 | Berhenti | 480 | Analisa teknis, gas dari PGN tidak bisa supply | Follow up ke pihak PGN | Suko Utomo | 3.0 |
| 3.0 | 45883.0 | Gas bermasalah | 0.3333333333333333 | 0.3333333333333333 | 0.6666666666666666 |  | 480 | Berhenti | 480 | Supply gas dari PGN tidak berjalan | Mesin stop, komplain ke PGN | Sriyono | 1.0 |
| 4.0 | 45885.0 | Angin tekor | 0.5416666666666666 | 0.5416666666666666 | 0.5451388888888888 |  | 5 | Berhenti | 5 | Kompresor Overheat | Restart Kompresor | Wardi | 2.0 |
| 5.0 | 45897.0 | Pasang Strobo baru | 0.3506944444444444 | 0.3506944444444444 | 0.4166666666666667 |  | 95 | Tetap Jalan |  | Permintaan install Strobo baru | Pemasangan Bracket dan Unit Strobo | Wardi | 1.0 |
| 6.0 | 45897.0 | Angin tekor | 0.625 | 0.625 | 0.6284722222222222 |  | 5 | Berhenti | 5 | Kompresor Overheat | Restart Kompresor | Wardi | 1.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 7
- **Total DTC**: 5
- **Total DT**: 1135
- **Rata-rata DT per DTC**: 227

---

## Sheet: Dry 1 WDL

### Informasi Header

- **Nama Mesin**: : Dry 1 Worldly
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45871.0 | Pentil Airshaft bocor | 0.3506944444444444 | 0.3506944444444444 | 0.3576388888888889 |  | 10 | Tetap Jalan |  | Pentin input Airshaft kotor | Bersihkan pentil | Suko Utomo | 1.0 |
| 2.0 | 45873.0 | Dancer Coating narik | 0.3993055555555556 | 0.3993055555555556 | 0.40625 |  | 10 | Tetap Jalan |  | Pressure Dancer tidak stabil | Release dan set ulang Pneumatic Pressure | Wardi | 1.0 |
| 3.0 | 45873.0 | Temperature Chiller mati, minta dianalisa | 0.4152777777777778 | 0.4152777777777778 | 0.4166666666666667 |  | 2 | Tetap Jalan |  | MCB triped | Reset MCB | Wardi | 1.0 |
| 4.0 | 45874.0 | Baut Pneumatic patah | 0.5486111111111112 | 0.5486111111111112 | 0.625 |  | 110 | Berhenti | 110 | Baut pengunci Pneumatic patah | Bongkar pengunci dan lepaskan patahan baut, ganti baut baru dan pasang kembali | Wardi | 1.0 |
| 5.0 | 45875.0 | Mixer jebol | 0.3909722222222222 | 0.4166666666666667 | 0.5 | 0.02569444444 | 120 | Tetap Jalan |  | AS Mixer patah | Las AS yang patah | Wardi | 1.0 |
| 6.0 | 45875.0 | Mixer Adhesive rusak | 0.7222222222222222 | 0.7222222222222222 | 0.7361111111111112 |  | 20 | Tetap Jalan |  | AS Mixer patah | Perbaiki dengan las listrik | Suko Utomo | 2.0 |
| 7.0 | 45880.0 | Mixer Adhesive patah | 0.5881944444444445 | 0.5902777777777778 | 0.6006944444444444 | 0.002083333333 | 15 | Tetap Jalan |  | Mixer patah | Perbaiki shaft Mixer dengan pengelasan | Sriyono | 1.0 |
| 8.0 | 45880.0 | Sensor EPC error | 0.22916666666666666 | 0.22916666666666666 | 0.23958333333333334 |  | 15 | Berhenti | 15 | Sensor EPC Unwinder 1 error |  | Suko Utomo | 3.0 |
| 9.0 | 45881.0 | Nepel pompa EA bocor | 0.3541666666678793 | 0.3541666666678793 | 0.36111111110949423 |  | 10 | Tetap Jalan |  | Nepel Speed jebol | Ganti Nepel Speed
  # Fitting Speed 1/4&quot; X 16 MM : 1 Pcs | Sriyono | 1.0 |
| 10.0 | 45881.0 | Smoothing goyang | 0.5833333333321207 | 0.5833333333321207 | 0.59375 |  | 15 | Persiapan |  | Roll Smoothing geser | Setting Roll Smoothing | Sriyono | 1.0 |
| 11.0 | 45881.0 | Pompa Adhesive macet | 0.08333333333333333 | 0.08333333333333333 | 0.09722222222222222 |  | 20 | Tetap Jalan |  | Selang pompa mampet | Ganti selang baru
  # Selang PU 10 mm : 150 Cm | Suko Utomo | 3.0 |
| 12.0 | 45882.0 | Bearing Hot Drum pecah | 0.6736111111111112 | 0.6736111111111112 | 1.0 |  | 470 | Berhenti | 470 | Bearing pecah | Keluarkan Hot Drom dan oli, ganti Bearing
  # Spherical Roller Bearing 22216 EK-SKF : 1 Pcs | Wardi | 2.0 |
| 13.0 | 45882.0 | Bearing Hot Drum pecah | 0.0 | 0.0 | 0.3333333333333333 |  | 480 | Berhenti | 480 | AS dudukan Bearing aus dan Bearing rusak |  | Suko Utomo | 3.0 |
| 14.0 | 45888.0 | Rumah Airshaft Unwinder 1 tidak berputar/macet | 0.7013888888888888 | 0.7013888888888888 | 0.7083333333333334 |  | 10 | Berhenti | 10 | Baut pengunci Gear motor kendor | Setting Gear motor Airshaft dan kencangkan baut | Sriyono | 2.0 |
| 15.0 | 45890.0 | Mesin error, tidak bisa narik | 0.5659722222226264 | 0.5659722222226264 | 0.59375 |  | 40 | Berhenti | 40 | Vanbelt lepas dari Pulley | Cek Pulley Vanbelt dan setting instalasi Vanbelt | Suko Utomo | 1.0 |
| 16.0 | 45896.0 | Static mati | 0.6805555555555556 | 0.6805555555555556 | 0.75 |  | 100 | Berhenti | 100 | Inverter Static rusak | Ganti set Static baru
  # Anti Static Bonato EX ABSL-RC 1300MM : 2 Pcs
  # Power Supply APSX2 - (In : 230V-0,3A max) - (Out : 7kV-3mA) : 1 Pcs | Suko Utomo | 2.0 |
| 17.0 | 45899.0 | Dancer Coating tidak main | 0.4027777777777778 | 0.4027777777777778 | 0.4166666666666667 |  | 20 | Berhenti | 20 | Dancer error | Setting rasio, Tension dan Pneumatic | Wardi | 1.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 18
- **Total DTC**: 8
- **Total DT**: 1245
- **Rata-rata DT per DTC**: 155.63

---

## Sheet: Dry 2 WDL

### Informasi Header

- **Nama Mesin**: : Dry 2 Worldly
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45870.0 | Panel dekat Laminate berasap | 0.6527777777777778 | 0.6527777777777778 | 0.6666666666666666 |  | 20 | Berhenti | 20 | Contactor lemah/rusak | Ganti Contactor baru, lanjut shift 2 | Suko Utomo | 1.0 |
| 2.0 | 45870.0 | Contactor Chamber korslet | 0.6666666666666666 | 0.6666666666666666 | 0.6770833333333334 |  | 15 | Berhenti | 15 | Contactor terbakar | Ganti Contactor baru
  # Contactor CU 18 TECO : 1 Pcs | Sriyono | 2.0 |
| 3.0 | 45870.0 | Roll Smoothing mati | 0.7520833333333333 | 0.7534722222222222 | 0.7638888888888888 | 0.001388888889 | 15 | Berhenti | 17 | Inverter Smoothing Overload | Cek Roll Smoothing (pelumasan &amp; grease) dan reset Inverter | Sriyono | 2.0 |
| 4.0 | 45873.0 | Temperature Chiller mati, minta dianalisa | 0.4152777777777778 | 0.4152777777777778 | 0.4166666666666667 |  | 2 | Tetap Jalan |  | MCB triped | Reset MCB | Wardi | 1.0 |
| 5.0 | 45873.0 | Dancer Coating error | 0.4305555555555556 | 0.4305555555555556 | 0.4375 |  | 10 | Berhenti | 10 | Dancer Roll tidak stabil | Setting ulang Pneumatic Dancer | Wardi | 1.0 |
| 6.0 | 45873.0 | Sensor EPC Unwinder 2 error | 0.4875 | 0.4875 | 0.4930555555555556 |  | 8 | Berhenti | 8 | EPC error | Cleaning sensor &amp; reflektor, restart dan set ulang sensitifitas EPC | Wardi | 1.0 |
| 7.0 | 45873.0 | Rotary Chill Drum dan selang Splicing Rewinder bocor | 0.68125 | 0.7083333333333334 | 0.7361111111111112 | 0.02708333333 | 40 | Persiapan |  | Rotary bocor | Ganti Rotary Joint | Suko Utomo | 2.0 |
| 8.0 | 45873.0 | Chill Drum tidak dingin, motor Unwinder 2 Unit A mati dan Inverter error | 0.9375 | 0.9375 | 0.9583333333333334 |  | 30 | Berhenti | 30 | Cek Valve Chill Drum (kurang dingin) dan Inverter error | Cek Rotary Joint dan pipa Cooling Roll, cek dan reset Inverter | Suko Utomo | 2.0 |
| 9.0 | 45873.0 | EPC Unwinder 2 error | 0.2986111111111111 | 0.2986111111111111 | 0.3333333333333333 |  | 50 | Berhenti | 50 | EPC error | Cek dan bersihkan sensor EPC, cek koneksi elektrikal dan setting sensor EPC | Sriyono | 3.0 |
| 10.0 | 45874.0 | Sensor EPC Unwinder 2 error | 0.3333333333333333 | 0.3333333333333333 | 0.3819444444444444 |  | 70 | Berhenti | 70 | EPC error | Pengecekan Switch Stopper dan koneksi kabel, setting ulang posisi Switch Stopper | Wardi | 1.0 |
| 11.0 | 45874.0 | Dancer Coating tidak narik (error) dan Cylinder Coating error | 0.5673611111111111 | 0.5694444444444444 | 0.6354166666666666 | 0.002083333333 | 95 | Berhenti | 98 | Rotary Encoder Motor Coating tidak berfungsi normal | Pindah Encoder dari Unwinder 2 dan cek-perbaikan Encoder yang bermasalah | Wardi | 1.0 |
| 12.0 | 45874.0 | Dancer Coating error | 0.6701388888888888 | 0.6701388888888888 | 1.0 |  | 475 | Berhenti | 475 | Dancer Coating error | Cek Dancer dan Encoder, tukar Dancer | Suko Utomo | 2.0 |
| 13.0 | 45874.0 | Dancer Coating error | 0.0 | 0.0 | 0.0625 |  | 90 | Berhenti | 90 | Dancer Coating error | Cek elektrikal dan semua posisi Pneumatic Dancer, bongkar Pneumatic Dancer Unwinder 2 dan ganti Seal, set rasio dan Tension Coating | Sriyono | 3.0 |
| 14.0 | 45874.0 | Pompa mampet | 0.12152777777777778 | 0.125 | 0.14583333333333334 | 0.003472222222 | 30 | Tetap Jalan |  | Pompa mati | Bongkar pompa, bersihkan dan ganti membran | Sriyono | 3.0 |
| 15.0 | 45875.0 | Dancer Coating error, bahan terlipat | 0.39375 | 0.39375 | 0.4027777777777778 |  | 13 | Berhenti | 13 | Dancer error | Set ulang Heater, pengecekan tekanan angin Pneumatic dan setting ulang Tension | Wardi | 1.0 |
| 16.0 | 45875.0 |  | 0.78125 | 0.7916666666666666 | 0.8125 | 0.01041666667 | 30 | Persiapan |  | Ganti order | Ganti Laminate Roll | Suko Utomo | 2.0 |
| 17.0 | 45880.0 | Pengunci Airshaft Rewinder | 0.6048611111111111 | 0.6076388888888888 | 0.625 | 0.002777777778 | 25 | Berhenti | 29 | Dudukan Airshaft aus | Bongkar dan tambah daging (las listrik) | Sriyono | 1.0 |
| 18.0 | 45880.0 | Dancer Coating error | 0.6458333333333334 | 0.6458333333333334 | 0.6527777777777778 |  | 10 | Berhenti | 10 | Dancer Coating error | Cek rasio Dancer dan setting tension | Sriyono | 1.0 |
| 19.0 | 45881.0 | Minta setting Dancer Coating | 0.3506944444452529 | 0.3506944444452529 | 0.36111111110949423 |  | 15 | Tetap Jalan |  | Setting-an Dancer Coating kurang | Set rasio Coating (36,80 &gt; 36,00) | Sriyono | 1.0 |
| 20.0 | 45881.0 | Cooling Roll tidak dingin | 0.0125 | 0.013888888888888888 | 0.041666666666666664 | 0.001388888889 | 40 | Persiapan |  | Pipa Rotary Joint lepas | Keluarkan Rotary Joint dan pasang dengan Seal Tape | Suko Utomo | 3.0 |
| 21.0 | 45882.0 | Rotary Joint Chiller Laminate bocor, minta diperbaiki | 0.4979166666666667 | 0.4979166666666667 | 0.5069444444444444 |  | 13 | Berhenti | 13 | Rotary Joint bocor | Ganti Rotary Joint | Sriyono | 1.0 |
| 22.0 | 45882.0 | Pipa Cooling Roll copot | 0.6944444444444444 | 0.6944444444444444 | 0.7451388888888889 |  | 73 | Berhenti | 73 | Pipa Rotary Joint lepas | Lepas Rotary Joint dan pemasangan pipa Cooling Roll | Wardi | 2.0 |
| 22.0 | 45882.0 | Bearing Guide Roll bawah Cooling roll jebol | 0.3125 | 0.3125 | 0.3333333333333333 |  | 30 | Berhenti | 30 |  |  | Suko Utomo | 3.0 |
| 23.0 | 45883.0 | Bearing Guide Roll jebol | 0.3333333333333333 | 0.3333333333333333 | 0.3576388888888889 |  | 35 | Berhenti | 35 | Bearing rusak | Bongkar dan ganti Bearing
  # Ball Bearing 6002 zz SKF : 1 Pcs | Sriyono | 1.0 |
| 24.0 | 45883.0 | Dancer Coating error | 0.4236111111111111 | 0.4236111111111111 | 0.4722222222222222 |  | 70 | Berhenti | 70 | Dancer Coating error | Cek Pneumatic Dancer dan set rasio (36,00 &gt; 32,50) set Tension dan trial dengan bahan tarikan | Sriyono | 1.0 |
| 25.0 | 45885.0 | Counter Meter tidak sama | 0.3645833333333333 | 0.3645833333333333 | 0.375 |  | 15 | Berhenti | 15 | Speed Counter Meter error | Setting potensio Counter Meter | Sriyono | 1.0 |
| 26.0 | 45885.0 | Splicing Rewinder sering error | 0.375 | 0.3819444444444444 | 0.4305555555555556 | 0.006944444444 | 70 | Berhenti | 80 | Splicing Rewinder error |  | Sriyono | 1.0 |
| 27.0 | 45887.0 | Dancer Roll error | 0.47847222222222224 | 0.4791666666666667 | 0.625 | 0.0006944444444 | 210 | Berhenti | 211 | Dancer error | Cek setting-an Dancer dan Tension, cek Encoder Unwinder 2 dan motor Coating | Suko Utomo | 1.0 |
| 28.0 | 45888.0 | Dancer Coating error | 0.1111111111111111 | 0.1111111111111111 | 0.22916666666666666 |  | 170 | Berhenti | 170 | Tension Coating error | Set ulang parameter Tension Coating, ganti dudukan Encoder Coating yang patah | Wardi | 3.0 |
| 29.0 | 45889.0 | Dancer Coating error, WIP terlipat | 0.3333333333333333 | 0.3333333333333333 | 0.375 |  | 60 | Persiapan |  | Encoder Dancer Laminate error | Setting Balance dan cek elektrikal | Suko Utomo | 1.0 |
| 30.0 | 45894.0 | Counter Meter error | 0.9375 | 0.9375 | 0.9583333333333334 |  | 30 | Berhenti | 30 | Baut roda Counter kendor | Setel roda Counter | Suko Utomo | 2.0 |
| 31.0 | 45898.0 | Sering ada Adhesive di area Chamber | 0.8715277777777778 | 0.8715277777777778 | 0.8923611111111112 |  | 30 | Berhenti | 30 | Bahan bersentuhan dengan Chamber saat Exhaust dinyalakan | Cek Chamber dan Exhaust, ganjal dengan Vanbelt | Suko Utomo | 2.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 33
- **Total DTC**: 25
- **Total DT**: 1692
- **Rata-rata DT per DTC**: 67.68

---

## Sheet: Dry 3 Bobst

### Informasi Header

- **Nama Mesin**: : Dry 3 Bobst
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45900.0 |  |  |  |  |  |  |  |  |  |  |  |  |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 2
- **Total DTC**: 0
- **Total DT**: 0
- **Rata-rata DT per DTC**: 0

---

## Sheet: Dry 4 Bobst

### Informasi Header

- **Nama Mesin**: : Dry 4 Bobst
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45900.0 |  | 0.0 | 0.0 | 0.0 |  |  |  |  |  |  |  |  |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 2
- **Total DTC**: 0
- **Total DT**: 0
- **Rata-rata DT per DTC**: 0

---

## Sheet: Dry 5 OLY

### Informasi Header

- **Nama Mesin**: : Dry 5 Olympia
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45870.0 | Angin tekor | 0.5555555555555556 | 0.5597222222222222 | 0.5666666666666667 | 0.004166666667 | 10 | Berhenti | 16 | Angin tekor | Cek Unit dan temperature Kompresor, reset Kompresor | Suko Utomo | 1.0 |
| 2.0 | 45871.0 | Treker penahan Nozzle Adhesive patah, minta di las | 0.3402777777777778 | 0.3402777777777778 | 0.3506944444444444 |  | 15 | Tetap Jalan |  | Treker patah | Perbaiki dengan las listrik | Suko Utomo | 1.0 |
| 3.0 | 45885.0 | Angin tekor | 0.5416666666666666 | 0.5416666666666666 | 0.5451388888888888 |  | 5 | Berhenti | 5 | Kompresor Overheat | Restart Kompresor | Wardi | 2.0 |
| 4.0 | 45887.0 | Ganti Laminate | 0.3333333333333333 | 0.3333333333333333 | 0.3472222222222222 |  | 20 | Persiapan |  | Permintaan ganti Laminate | Bongkar pasang Laminate | Suko Utomo | 1.0 |
| 5.0 | 45889.0 | Mixer error (triped Inverter Catalyst) | 0.1527777777777778 | 0.1527777777777778 | 0.1909722222222222 |  | 55 | Berhenti | 55 | Pressure angin drop, Inverter Overload | Perbaiki instalasi selang angin, reset Driver Catalyst dan Glue, sirkulasi ulang selang Catalyst dan Glue | Wardi | 3.0 |
| 6.0 | 45890.0 | Low Pressure Glue (mixing unit error, angin tekor) | 0.5034722222226264 | 0.5034722222226264 | 0.5104166666678793 |  | 10 | Berhenti | 10 | Pressure low, mixing error | Cek temperature, nilai RPM dan cek Nozzle | Suko Utomo | 1.0 |
| 7.0 | 45895.0 | Baut pengunci Cones Unwinder A patah, Guide Roll aus/oblak | 0.6944444444444444 | 0.7083333333333334 | 0.7430555555555556 | 0.01388888889 | 50 | Berhenti | 70 | Baut setelan Cones patah dan rumah Bearing oblak | Setting Cones, lepas Guide Roll dan pindah Guide Roll atas, lanjutkan rekondisi di Workshop | Suko Utomo | 2.0 |
| 8.0 | 45897.0 | Pemasangan Guide Roll | 0.5729166666666666 | 0.5729166666666666 | 0.6284722222222222 |  | 80 | Berhenti | 80 | Pemasangan Guide Roll hasil Rekondisi Workshop | Pasang Guide Roll pada mesin | Wardi | 1.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 9
- **Total DTC**: 6
- **Total DT**: 236
- **Rata-rata DT per DTC**: 39.33

---

## Sheet: Extrusion iMac

### Informasi Header

- **Nama Mesin**: : Extrusion iMac
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45870.0 | Angin tekor | 0.5555555555555556 | 0.5597222222222222 | 0.5666666666666667 | 0.004166666667 | 10 | Berhenti | 16 | Angin tekor | Cek Unit dan temperature Kompresor, reset Kompresor | Suko Utomo | 1.0 |
| 2.0 | 45873.0 | Ganti Chill Drum, Matte ke Mirror | 0.3576388888888889 | 0.3576388888888889 | 0.3784722222222222 |  | 30 | Persiapan |  | Ganti order | Ganti Chill Drum dari Mirror ke Matte | Wardi | 1.0 |
| 3.0 | 45873.0 | Ganti Chill Drum, Mirror ke Matte | 0.6875 | 0.6875 | 0.7083333333333334 |  | 30 | Persiapan |  | Ganti order | Ganti Chill Drum dari Matte ke Mirror | Suko Utomo | 2.0 |
| 4.0 | 45874.0 | Rotary Joint Silicone Roll bocor | 0.3611111111111111 | 0.3611111111111111 | 0.4791666666666667 |  | 170 | Berhenti | 170 | Rotary Joint rusak |  | Wardi | 1.0 |
| 5.0 | 45877.0 | Rewinder A tidak bisa berputar | 0.08541666666666667 | 0.08680555555555555 | 0.09375 | 0.001388888889 | 10 | Berhenti | 12 |  | Cek dan reset Inverter, cek gear motor Rewinder dan set ulang pemasangan gear | Sriyono | 3.0 |
| 6.0 | 45877.0 | Ganti Silicone Roll | 0.14027777777777778 | 0.1423611111111111 | 0.16666666666666666 | 0.002083333333 | 35 | Berhenti | 38 | Ganti Silicone Roll | Bongkar pasang Silicone Roll | Sriyono | 3.0 |
| 7.0 | 45878.0 | Ganti Silicone Roll | 0.3611111111111111 | 0.3611111111111111 | 0.40625 |  | 65 | Persiapan |  | Ganti Roll Silicone, ganti order | Bongkar pasang Silicone Roll | Wardi | 1.0 |
| 8.0 | 45880.0 | Kabel Heater putus | 0.4027777777777778 | 0.4027777777777778 | 0.4131944444444444 |  | 15 | Persiapan |  | Baut pengunci Heater kendor | Set ulang posisi Heater dan kencangkan pengunci | Sriyono | 1.0 |
| 9.0 | 45882.0 | Ganti Silicone Roll | 0.4444444444444444 | 0.4479166666666667 | 0.46875 | 0.003472222222 | 30 | Persiapan |  | Ganti order | Bongkar pasang Silicone Roll | Sriyono | 1.0 |
| 10.0 | 45883.0 | Pompa macet dan selang penyedot resin potong | 0.7986111111111112 | 0.7986111111111112 | 0.8090277777777778 |  | 15 | Persiapan |  | Selang resin putus | Ganti posisi sambungan selang resin dan bersihkan nozzle pompa | Wardi | 2.0 |
| 11.0 | 45883.0 | Selang penyedot resin lepas/putus, pompa Adhesive macet | 0.7986111111111112 | 0.7986111111111112 | 0.8125 |  | 20 | Berhenti | 20 | Selang resin putus | Pasang kembali dan ubah arah selang | Wardi | 2.0 |
| 12.0 | 45885.0 | Ganti Silicone Roll | 0.3333333333333333 | 0.3333333333333333 | 0.3506944444444444 |  | 25 | Persiapan |  | Ganti Silicone Roll | Bongkar pasang Silicone Roll | Wardi | 1.0 |
| 13.0 | 45885.0 | Angin tekor | 0.5416666666666666 | 0.5416666666666666 | 0.5451388888888888 |  | 5 | Berhenti | 5 | Kompresor Overheat | Restart Kompresor | Wardi | 2.0 |
| 14.0 | 45887.0 | Ganti Chill Drum, Matte ke Mirror | 0.3506944444444444 | 0.3506944444444444 | 0.375 |  | 35 | Persiapan |  | Ganti Chill Drum | Bongkar pasang Chill Drum | Suko Utomo | 1.0 |
| 15.0 | 45887.0 | Ganti Chill Drum | 0.6180555555555556 | 0.6180555555555556 | 0.6319444444444444 |  | 20 | Persiapan |  | Ganti Chill Drum | Bongkar pasang Chill Drum | Suko Utomo | 1.0 |
| 16.0 | 45889.0 | Ganti Silicone Roll | 0.71875 | 0.71875 | 0.7326388888888888 |  | 20 | Persiapan |  | Ganti order | Bongkar pasang Silicone Roll | Sriyono | 2.0 |
| 17.0 | 45889.0 | EPC error | 0.7881944444444444 | 0.7916666666666666 | 0.8541666666666666 | 0.003472222222 | 90 | Persiapan |  | EPC error | Cek elektrikal (OK), cek motor EPC (OK), kalibrasi EPC | Sriyono | 2.0 |
| 18.0 | 45890.0 | Ganti Roll Silicone dan Chill Drum, Matte ke Mirror | 0.010416666666666666 | 0.010416666666666666 | 0.041666666666666664 |  | 45 | Persiapan |  | Ganti Roll Silicone dan Chill Drum | Bongkar pasang Roll Silicone dan Chill Drum | Wardi | 3.0 |
| 19.0 | 45891.0 | Mesin Trimming rusak | 0.3402777777777778 | 0.3402777777777778 | 0.5 |  | 230 | Tetap Jalan |  | Motor Trimming-an macet karena AS dan Bearing aus |  | Suko Utomo | 1.0 |
| 20.0 | 45891.0 | Ganti Chill Drum, Mirror ke Matte | 0.2638888888888889 | 0.2708333333333333 | 0.2916666666666667 | 0.006944444444 | 30 | Persiapan |  | Ganti Chill Drum | Bongkar pasang Chill Drum | Wardi | 3.0 |
| 21.0 | 45892.0 | Ganti Chill Drum, Matte ke Mirror | 0.4375 | 0.4375 | 0.4583333333333333 |  | 30 | Persiapan |  | Ganti order | Bongkar pasang Chill Drum | Suko Utomo | 1.0 |
| 22.0 | 45892.0 | Bearing pisau Trimming oblak | 0.5520833333333334 | 0.5520833333333334 | 0.5902777777777778 |  | 55 | Persiapan |  | AS pisau Trimming aus, pisau Trimming oblak |  | Sriyono | 2.0 |
| 22.0 | 45892.0 | Ganti Roll Silicone dan Chill Drum | 0.8333333333333334 | 0.8333333333333334 | 0.8645833333333334 |  | 45 | Persiapan |  | Ganti order | Bongkar pasang Roll Silicone dan Chill Drum | Wardi | 3.0 |
| 23.0 | 45894.0 | EPC error | 0.42013888889050577 | 0.42013888889050577 | 0.6666666666678793 |  | 355 | Berhenti | 355 | EPC error | Cek dinamo EPC, koneksi controller-sensor-actuator, kalibrasi EPC (hasil kalibrasi tidak dapat auto) | Wardi | 1.0 |
| 24.0 | 45894.0 | EPC error | 0.6666666666666666 | 0.6666666666666666 | 1.0 |  | 480 | Berhenti | 480 | EPC tidak bisa auto | Cek EPC dan elektrikal | Suko Utomo | 2.0 |
| 25.0 | 45894.0 | EPC error | 0.0 | 0.0 | 0.125 |  | 180 | Berhenti | 180 | EPC error | Cek sensor dan Actuator EPC (OK), cek elektrikal dan kalibrasi EPC | Sriyono | 3.0 |
| 26.0 | 45895.0 | Ganti Chill Drum, Matte ke Mirror | 0.6666666666666666 | 0.6666666666666666 | 0.6875 |  | 30 | Persiapan |  | Ganti order | Ganti Chill Drum dari Matte ke Mirror | Suko Utomo | 2.0 |
| 27.0 | 45895.0 | Ganti Roll Silicone dan Chill Drum, Mirror ke Matte | 0.08680555555555555 | 0.08680555555555555 | 0.125 |  | 55 | Persiapan |  | Ganti order | Ganti Roll Silicone dan Chill Drum dari Mirror ke Matte, ganti Solenoid Press Coating
  # Solenoid Valve SMC SY7120-5LZD-02 : 1 Pcs | Sriyono | 3.0 |
| 28.0 | 45896.0 | Pisau Unwinder tidak naik | 0.5138888888888888 | 0.5138888888888888 | 0.5277777777777778 |  | 20 | Berhenti | 20 | Selang angin pecah | Potong dan ganti sambungan selang, cek pressure Splicing (OK)
  # Fitting 08 X 08 MM - TEE / T : 2 Pcs | Wardi | 1.0 |
| 29.0 | 45896.0 | Ganti Silicone Roll | 0.90625 | 0.9097222222222222 | 0.9444444444444444 | 0.003472222222 | 50 | Persiapan |  | Ganti Silicone Roll | Bongkar pasang Silicone Roll | Suko Utomo | 2.0 |
| 30.0 | 45897.0 | Rantai Rewinder B lepas | 0.5604166666666667 | 0.5625 | 0.5729166666666666 | 0.002083333333 | 15 | Berhenti | 18 | Pengunci Leveler rantai lepas | Pasang pengunci dan instalasi ulang rantai Rewinder B | Wardi | 1.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 32
- **Total DTC**: 11
- **Total DT**: 1314
- **Rata-rata DT per DTC**: 119.45

---

## Sheet: Inspection 1 iMac

### Informasi Header

- **Nama Mesin**: : Inspection 1 iMac
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45900.0 |  |  |  |  |  |  |  |  |  |  |  |  |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 2
- **Total DTC**: 0
- **Total DT**: 0
- **Rata-rata DT per DTC**: 0

---

## Sheet: Inspection 2 iMac

### Informasi Header

- **Nama Mesin**: : Inspection 2 iMac
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45899.0 | Bearing Press berisik | 0.5277777777777778 | 0.5277777777777778 | 0.5347222222222222 |  | 10 | Berhenti | 10 | Bearing rusak | Ganti Bearing baru
  # Bearing 1203 SKF : 1 Pcs | Suko Utomo | 2.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 2
- **Total DTC**: 1
- **Total DT**: 10
- **Rata-rata DT per DTC**: 10

---

## Sheet: Bag Making 1 FBZ

### Informasi Header

- **Nama Mesin**: : Bag Making 1 FBZ
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45873.0 | Tension Dancer Roll bagian belakang tidak mau turun | 0.40625 | 0.40625 | 0.4166666666666667 |  | 15 | Berhenti | 15 | Dancer Roll overturn | Setting ulang Limit Switch | Wardi | 1.0 |
| 2.0 | 45880.0 | Panel listrik mati | 0.34375 | 0.34375 | 0.3506944444444444 |  | 10 | Persiapan |  | Panel MCB triped | Cek elektrikal dan reset MCB (OK) | Sriyono | 1.0 |
| 3.0 | 45888.0 | Pisau tidak narik, per rusak | 0.5576388888888889 | 0.5590277777777778 | 0.6076388888888888 | 0.001388888889 | 70 | Berhenti | 72 | Pisau tidak dapat motong, Pneumatic rusak | Ganti Pneumatic pisau
  # Air Cylinder MA6432 40x50 : 1 Pcs | Suko Utomo | 1.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 4
- **Total DTC**: 2
- **Total DT**: 87
- **Rata-rata DT per DTC**: 43.5

---

## Sheet: Bag Making 2 FBZ

### Informasi Header

- **Nama Mesin**: : Bag Making 2 FBZ
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45900.0 |  |  |  |  |  |  |  |  |  |  |  |  |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 2
- **Total DTC**: 0
- **Total DT**: 0
- **Rata-rata DT per DTC**: 0

---

## Sheet: Bag Making 3 ZhouTai

### Informasi Header

- **Nama Mesin**: : Bag Making 3 ZhouTai
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45887.0 | Selang angin pecah | 0.3416666666666667 | 0.34375 | 0.3541666666666667 | 0.002083333333 | 15 | Persiapan |  | Selang angin boor | Ganti selang baru
  # Selang Nylon 08 mm : 1 Meter | Suko Utomo | 1.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 2
- **Total DTC**: 0
- **Total DT**: 0
- **Rata-rata DT per DTC**: 0

---

## Sheet: Slitting 1 iMac

### Informasi Header

- **Nama Mesin**: : Slitting 1 iMac
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45883.0 | AS Rewinder bawah tidak mau narik | 0.6979166666666666 | 0.6979166666666666 | 0.7430555555555556 |  | 65 | Berhenti | 65 | Tension B error | Perbaikan karet Friction, restart Regulator Tension dan set ulang Tension | Wardi | 2.0 |
| 2.0 | 45884.0 | Touch Roll mati dan Tension error | 0.05555555555555555 | 0.0625 | 0.08333333333333333 | 0.006944444444 | 30 | Berhenti | 40 | Solenoid kotor dan setting-an Regulator Friction | Bersihkan Solenoid dan setting Regulator Friction | Suko Utomo | 3.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 3
- **Total DTC**: 2
- **Total DT**: 105
- **Rata-rata DT per DTC**: 52.5

---

## Sheet: Slitting 2 iMac

### Informasi Header

- **Nama Mesin**: : Slitting 2 iMac
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45871.0 | AS Rewinder kendor | 0.5930555555555556 | 0.59375 | 0.6006944444444444 | 0.0006944444444 | 10 | Berhenti | 11 | Baut AS Friction kendor | Kencangkan baut | Sriyono | 2.0 |
| 2.0 | 45873.0 | Sensor tidak berfungsi normal, tidak bergerak | 0.3333333333333333 | 0.3333333333333333 | 0.3541666666666667 |  | 30 | Persiapan |  | Oli EPC kurang | Tambah oli dan setting EPC
  # Richfield OL1016 GT ISO VG.32 - SAE 10 : 2 Liter | Wardi | 1.0 |
| 3.0 | 45887.0 | Press Roll oblak | 0.7152777777777778 | 0.71875 | 0.7361111111111112 | 0.003472222222 | 25 | Berhenti | 30 | Bearing Press/Touch Roll bagian bawah rusak | Bongkar Press dan ganti Bearing baru
  # Bearing 1203 SKF : 1 Pcs | Sriyono | 2.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 4
- **Total DTC**: 2
- **Total DT**: 41
- **Rata-rata DT per DTC**: 20.5

---

## Sheet: Slitting 3 iMac

### Informasi Header

- **Nama Mesin**: : Slitting 3 iMac
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45900.0 |  |  |  |  |  |  |  |  |  |  |  |  |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 2
- **Total DTC**: 0
- **Total DT**: 0
- **Rata-rata DT per DTC**: 0

---

## Sheet: Slitting 4 iMac

### Informasi Header

- **Nama Mesin**: : Slitting 4 iMac
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45900.0 |  |  |  |  |  |  |  |  |  |  |  |  |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 2
- **Total DTC**: 0
- **Total DT**: 0
- **Rata-rata DT per DTC**: 0

---

## Sheet: Slitting 5 iMac

### Informasi Header

- **Nama Mesin**: : Slitting 5 iMac
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45895.0 | Tension tidak mau narik | 0.8472222222222222 | 0.8541666666666666 | 0.875 | 0.006944444444 | 30 | Berhenti | 40 | Supply angin metal Work pecah | Ganti setelan inpu ke Shaft Friction | Suko Utomo | 2.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 2
- **Total DTC**: 1
- **Total DT**: 40
- **Rata-rata DT per DTC**: 40

---

## Sheet: Slitting 6 iMac

### Informasi Header

- **Nama Mesin**: : Slitting 6 iMac
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45870.0 | Selang angin bocor | 0.4409722222222222 | 0.4409722222222222 | 0.4479166666666667 |  | 10 | Berhenti | 10 | Selang Press Arm bocor | Ganti selang
  # Selang PU 06 mm : 50 Cm | Suko Utomo | 1.0 |
| 2.0 | 45882.0 | Oli bocor | 0.75 | 0.75 | 0.7569444444444444 |  | 10 | Berhenti | 10 | Selang Hydraulic kendor | Kencangkan selang Hydraulic | Wardi | 2.0 |
| 3.0 | 45887.0 | Penggantian AS 6&quot; Inch | 0.5451388888888888 | 0.5625 | 0.5833333333333334 | 0.01736111111 | 30 | Persiapan |  | Ganti AS Airshaft 6&quot; Inch | Bongkar pasang AS Airshaft | Suko Utomo | 1.0 |
| 4.0 | 45887.0 | Ganti Airshaft 6&quot; ke 3&quot; | 0.005555555555555556 | 0.005555555555555556 | 0.020833333333333332 |  | 22 | Persiapan |  | Ganti order | Ganti Airshaft dari ukuran 6&quot; Inch ke ukuran 3&quot; Inch | Wardi | 3.0 |
| 5.0 | 45887.0 | Mesin error | 0.06041666666666667 | 0.06041666666666667 | 0.06944444444444445 |  | 13 | Berhenti | 13 | Airshaft tidak presisi | Ganti dengan Airshaft cadangan | Wardi | 3.0 |
| 6.0 | 45888.0 | Ganti Airshaft 3&quot; ke 6&quot; | 0.4305555555555556 | 0.4305555555555556 | 0.4375 |  | 10 | Persiapan |  | Ganti Airshaft 3&quot; | Bongkar pasang Airshaft | Suko Utomo | 1.0 |
| 7.0 | 45889.0 | Ganti Airshaft 6&quot; ke 3&quot; | 0.8819444444444444 | 0.8819444444444444 | 0.8993055555555556 |  | 25 | Persiapan |  | Ganti order | Ganti Airshaft dari ukuran 6&quot; Inch ke ukuran 3&quot; Inch | Sriyono | 2.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 8
- **Total DTC**: 3
- **Total DT**: 33
- **Rata-rata DT per DTC**: 11

---

## Sheet: Slitting 7 HGH

### Informasi Header

- **Nama Mesin**: : Slitting 7 Hagihara
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45900.0 |  |  |  |  |  |  |  |  |  |  |  |  |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 2
- **Total DTC**: 0
- **Total DT**: 0
- **Rata-rata DT per DTC**: 0

---

## Sheet: Rewind 1 iMac

### Informasi Header

- **Nama Mesin**: : Rewind 1 iMac
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45875.0 | Press Roll rusak | 0.3888888888888889 | 0.3888888888888889 | 0.3958333333333333 |  | 10 | Berhenti | 10 | Press Roll macet | Release Pressure Pneumatic, set ulang Nepel Speed | Wardi | 1.0 |
| 2.0 | 45882.0 | Dudukan sensor kendor | 0.24305555555555555 | 0.25 | 0.2673611111111111 | 0.006944444444 | 25 | Berhenti | 35 | Rumahan drat slack | Tap ulang instalasi baut | Suko Utomo | 3.0 |
| 3.0 | 45892.0 | Selang bocor | 0.3506944444444444 | 0.3506944444444444 | 0.3611111111111111 |  | 15 | Persiapan |  | Selang angin bocor dan drat Nepel rusak | Ganti selang dan Nepel Speed
  # Selang PU 06 mm : 1 Meter
  # Fitting Speed 1/4&quot; X 06 MM : 1 Pcs | Suko Utomo | 1.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 4
- **Total DTC**: 2
- **Total DT**: 45
- **Rata-rata DT per DTC**: 22.5

---

## Sheet: Rewind 2 iMac

### Informasi Header

- **Nama Mesin**: : Rewind 2 iMac
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45870.0 | Tombol run error/mati | 0.6180555555555556 | 0.6180555555555556 | 0.6229166666666667 |  | 7 | Berhenti | 7 | Inverter error | Reset Inverter (Fandi) | Suko Utomo | 1.0 |
| 2.0 | 45876.0 | Airshaft bocor | 0.7430555555555556 | 0.7465277777777778 | 0.7708333333333334 | 0.003472222222 | 35 | Berhenti | 40 | Pentil input Airshaft bocor | Lepas dan perbaiki pentil | Suko Utomo | 2.0 |
| 3.0 | 45892.0 | Tombol START mati | 0.7638888888888888 | 0.7638888888888888 | 0.7673611111111112 |  | 5 | Berhenti | 5 | Inverter triped | Reset Inverter | Wardi | 3.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 4
- **Total DTC**: 3
- **Total DT**: 52
- **Rata-rata DT per DTC**: 17.33

---

## Sheet: Rewind 3 iMac

### Informasi Header

- **Nama Mesin**: : Rewind 3 iMac
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45900.0 |  |  |  |  |  |  |  |  |  |  |  |  |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 2
- **Total DTC**: 0
- **Total DT**: 0
- **Rata-rata DT per DTC**: 0

---

## Sheet: Rewind 4 iMac

### Informasi Header

- **Nama Mesin**: : Rewind 4 iMac
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45878.0 | Tension error | 0.6041666666666666 | 0.6041666666666666 | 0.6145833333333334 |  | 15 | Berhenti | 15 | Tension error | Cek Inverter, oli EPC dan Pressure angin | Suko Utomo | 2.0 |
| 2.0 | 45880.0 | Selang angin bocor | 0.006944444444444444 | 0.006944444444444444 | 0.013888888888888888 |  | 10 | Berhenti | 10 | Selang angin Press belakang bocor | Ganti selang baru
  # Selang PU 06 mm : 1 Meter | Suko Utomo | 3.0 |
| 3.0 | 45887.0 | Selang angin bocor | 0.034722222222222224 | 0.034722222222222224 | 0.041666666666666664 |  | 10 | Berhenti | 10 | Selang angin pecah | Potong dan perbaiki sambungan selang | Wardi | 3.0 |
| 4.0 | 45891.0 | Selang angin bocor | 0.8472222222222222 | 0.8472222222222222 | 0.8506944444444444 |  | 5 | Berhenti | 5 | Selang angin pecah | Potong dan perbaiki sambungan selang | Sriyono | 2.0 |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 5
- **Total DTC**: 4
- **Total DT**: 40
- **Rata-rata DT per DTC**: 10

---

## Sheet: Lain - Lain

### Informasi Header

- **Nama Mesin**: : Lain - Lain
- **Bulan/Tahun**: : Agustus 2025

### Struktur Header

| Kolom | Header Baris 13 | Header Baris 14 | Deskripsi |
|-------|-----------------|-----------------|-----------|
| B | Nomor | Nomor | Nomor data |
| C | Hari dan Tanggal | Hari dan Tanggal | Hari dan tanggal (total = jumlah WO) |
| D | Jenis Kerusakan Mesin | Jenis Kerusakan Mesin | Jenis kerusakan mesin |
| E | Jam Lapor WO | Jam Lapor WO | Jam lapor WO |
| F | Waktu Pengerjaan | Mulai Pengerjaan | Waktu mulai pengerjaan |
| G | Waktu Pengerjaan | Selesai Pengerjaan | Waktu selesai pengerjaan |
| H | Waktu Pengerjaan | Waktu Respon | Waktu respon |
| I | Waktu Pengerjaan | Lama Waktu | Lama waktu |
| J | Waktu Pengerjaan | Status Mesin | Status mesin (Persiapan, tetap jalan, Berhenti) |
| K | Waktu Pengerjaan | Downtime | Downtime waktu (total = jumlah DTC, total value = DT) |
| L | Keterangan Analisa Teknisi | Keterangan Analisa Teknisi | Keterangan analisa teknisi |
| M | Solusi/Perbaikan | Solusi/Perbaikan | Solusi/perbaikan dari teknisi |
| N | Nama Teknisi | Nama Teknisi | Nama teknisi |
| O | Shift | Shift | Terjadi ketika di shift ke (1, 2, 3) |

### Data WO (Mulai Baris 15)

| No | Hari/Tanggal | Jenis Kerusakan | Jam Lapor | Mulai | Selesai | Respon | Lama Waktu | Status Mesin | Downtime | Keterangan | Solusi | Teknisi | Shift |
|----|-------------|----------------|-----------|-------|---------|--------|------------|-------------|----------|------------|---------|---------|-------|
| 1.0 | 45900.0 |  |  |  |  |  |  |  |  |  |  |  |  |
| Cikande, Agustus 2025 |  |  |  |  |  |  |  |  |  |  |  |  |  |

### Ringkasan Data

- **Total WO**: 2
- **Total DTC**: 0
- **Total DT**: 0
- **Rata-rata DT per DTC**: 0

---

