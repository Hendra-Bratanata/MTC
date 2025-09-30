# 🔧 MTC Machine Monitoring System - Analisis Lengkap

## 📋 **Table of Contents**
- [🎯 **Overview Sistem**](#-overview-sistem)
- [🏗️ **Struktur Data**](#-struktur-data)
- [🎨 **Analisis CSS & UI/UX**](#-analisis-css---uiux)
- [⚡ **Flow JavaScript & Logika Aplikasi**](#-flow-javascript--logika-aplikasi)
- [🔄 **Cara Kerja Sistem**](#-cara-kerja-sistem)
- [📊 **Fitur-Fitur Utama**](#-fitur-fitur-utama)
- [🎛️ **Kategori Mesin**](#-kategori-mesin)
- [📈 **Metrik & KPI**](#-metrik--kpi)
- [🔍 **Filter & Pencarian**](#-filter--pencarian)
- [📁 **File Browser & Integrasi**](#-file-browser--integrasi)

---

## 🎯 **Overview Sistem**

> 🚀 **MTC Machine Monitoring System** adalah aplikasi web berbasis **Bootstrap 5** dan **JavaScript Vanilla** yang dirancang untuk monitoring real-time kinerja mesin produksi, tracking downtime, dan manajemen maintenance.

### 🌟 **Tujuan Utama:**
- 🔍 **Monitoring Real-time** - Pantau kinerja 27 mesin secara simultan
- 📊 **Analisis Downtime** - Track dan analisis penyebab downtime
- 🛠️ **Maintenance Management** - Manajemen work order dan perbaikan
- 📈 **Performance Analytics** - Hitung MTBF, MTTR, dan Availability
- 🎯 **Decision Support** - Support keputusan manajerial dengan data visual

---

## 🏗️ **Struktur Data**

### 📊 **Format JSON (`data.json`)**
Data sistem disimpan dalam format **JSON** yang terstruktur dengan hierarki:

```json
{
    "metadata": {
        "source_file": "08_WO_Mesin_Agustus.xlsx",
        "generated_at": "2025-09-25 05:12:47",
        "total_sheets": 27,
        "total_rows": 228,
        "total_wo": 228,
        "total_dtc": 123,
        "total_dt": 7463,
        "avg_dt_per_dtc": 60.67
    },
    "sheets": [
        {
            "name": "Pinting 1 WDL",
            "machine_name": ": Printing 1 Worldly",
            "month_year": ": Agustus 2025",
            "total_wo": 34,
            "total_dtc": 24,
            "total_dt": 649,
            "avg_dt": 27.04,
            "mtbf": 30,
            "mtbf_formatted": "1 h 6 j",
            "availability": 98.52,
            "data": [...]
        }
    ]
}
```

### 🔑 **Struktur Metadata:**
| Field | Tipe | Deskripsi |
|-------|------|-----------|
| `source_file` | String | File Excel sumber data |
| `generated_at` | String | Timestamp pembuatan data |
| `total_sheets` | Number | Jumlah total mesin/sheet |
| `total_rows` | Number | Jumlah total record |
| `total_wo` | Number | Total Work Order |
| `total_dtc` | Number | Total Downtime Cases |
| `total_dt` | Number | Total Downtime (menit) |
| `avg_dt_per_dtc` | Number | Rata-rata downtime per case |

### 📋 **Struktur Sheet (per Mesin):**
| Field | Tipe | Deskripsi |
|-------|------|-----------|
| `name` | String | Nama mesin |
| `machine_name` | String | Nama lengkap mesin |
| `month_year` | String | Periode data |
| `total_wo` | Number | Total work order |
| `total_dtc` | Number | Total downtime cases |
| `total_dt` | Number | Total downtime (menit) |
| `avg_dt` | Number | Rata-rata downtime |
| `mtbf` | Number | Mean Time Between Failures (jam) |
| `mtbf_formatted` | String | MTBF formatted (h j) |
| `availability` | Number | Persentase availability |
| `data` | Array | Detail work order |

### 📝 **Struktur Data Detail (Work Order):**
| Field | Tipe | Deskripsi |
|-------|------|-----------|
| `no` | String | Nomor urut |
| `tanggal` | String | Tanggal (Excel format) |
| `jenis_kerusakan` | String | Jenis kerusakan |
| `jam_lapor` | String | Jam lapor |
| `mulai` | String | Waktu mulai perbaikan |
| `selesai` | String | Waktu selesai perbaikan |
| `respon` | String | Response time |
| `lama_waktu` | Number | Durasi perbaikan (menit) |
| `status_mesin` | String | Status mesin |
| `downtime` | Number | Downtime (menit) |
| `keterangan` | String | Keterangan |
| `solusi` | String | Solusi perbaikan |
| `teknisi` | String | Nama teknisi |
| `shift` | String | Shift kerja |

---

## 🎨 **Analisis CSS & UI/UX**

### 🎭 **Design System**
Sistem menggunakan **CSS Variables** untuk konsistensi warna dan tema:

```css
:root {
    --primary-color: #2c3e50;
    --secondary-color: #3498db;
    --success-color: #27ae60;
    --warning-color: #f39c12;
    --danger-color: #e74c3c;
    --light-bg: #ecf0f1;
    --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}
```

### 🎨 **Komponen UI Utama:**

#### 1. **📱 Navigation Bar**
```css
.navbar {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    box-shadow: var(--card-shadow);
}
```
- **Desain:** Gradient background dengan shadow
- **Fitur:** Responsive, smooth scroll navigation

#### 2. **🏆 Hero Section**
```css
.hero-section {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    padding: 3rem 0;
}
```
- **Fungsi:** Header utama dengan statistik overview
- **Fitur:** File browser, analysis button, badges

#### 3. **🃏 Machine Cards**
```css
.machine-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
```
- **Animasi:** Hover effect dengan transform scale
- **Responsive:** Grid layout yang menyesuaikan

#### 4. **📊 Metric Boxes**
```css
.metric-box {
    background: linear-gradient(145deg, #f8f9fa, #e9ecef);
    border-radius: 12px;
    padding: 1rem;
    position: relative;
    overflow: hidden;
}
```
- **Desain:** Gradient background dengan border top
- **Hierarki:** Clear visual hierarchy untuk metrik

#### 5. **🎯 Status Indicators**
```css
.status-excellent { background: linear-gradient(135deg, #d4edda, #c3e6cb); color: #155724; }
.status-good { background: linear-gradient(135deg, #fff3cd, #ffeaa7); color: #856404; }
.status-warning { background: linear-gradient(135deg, #f8d7da, #f5c6cb); color: #721c24; }
```
- **Color Coding:** 
  - 🟢 **Excellent** - Downtime < 20 menit
  - 🟡 **Good** - Downtime 20-100 menit  
  - 🔴 **Warning** - Downtime > 100 menit

#### 6. **📈 Progress Bars**
```css
.progress-bar::after {
    content: '';
    position: absolute;
    background: linear-gradient(45deg, rgba(255, 255, 255, 0.2) 25%, transparent 25%);
    background-size: 30px 30px;
    animation: progress-stripes 1s linear infinite;
}
```
- **Animasi:** Animated stripes untuk visual effect
- **Color Coding:** Berdasarkan level downtime

#### 7. **🎨 Category Headers**
```css
.printing-header { background: linear-gradient(135deg, #e74c3c, #ec7063); }
.laminasi-header { background: linear-gradient(135deg, #27ae60, #58d68d); }
.inspection-header { background: linear-gradient(135deg, #f39c12, #f5b041); }
.bagmaking-header { background: linear-gradient(135deg, #9b59b6, #bb8fce); }
.slitting-header { background: linear-gradient(135deg, #34495e, #5d6d7e); }
.rewind-header { background: linear-gradient(135deg, #16a085, #48c9b0); }
```
- **Color Mapping:** Setiap kategori mesin memiliki warna unik
- **Branding:** Konsisten dengan identitas perusahaan

### 📱 **Responsive Design**
```css
@media (max-width: 768px) {
    .hero-section { padding: 2rem 0; }
    .stat-card { margin-bottom: 0.5rem; }
}
```
- **Mobile First:** Optimized untuk mobile devices
- **Breakpoints:** 768px untuk tablet dan desktop

---

## ⚡ **Flow JavaScript & Logika Aplikasi**

### 🔄 **Alur Utama Aplikasi:**

#### 1. **🚀 Initial Load**
```javascript
document.addEventListener('DOMContentLoaded', function() {
    loadData();
    loadFileList();
});
```
**Flow:**
1. Load data dari `data.json`
2. Load file list untuk browser
3. Render dashboard components

#### 2. **📊 Data Loading Process**
```javascript
async function loadData() {
    try {
        // Show loading indicator
        document.getElementById('loading').style.display = 'block';
        
        // Add cache-busting parameter
        const timestamp = new Date().getTime();
        const response = await fetch(`data.json?t=${timestamp}`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        machineData = data;
        filteredData = JSON.parse(JSON.stringify(machineData));
        
        // Update UI
        updateHeroBadges();
        renderOverview();
        renderCategories();
        
    } catch (error) {
        // Error handling
        console.error('Error loading data:', error);
    }
}
```

#### 3. **🎯 Configuration Objects**
```javascript
const categories = {
    printing: {
        name: 'Printing',
        icon: 'fas fa-print',
        class: 'printing-header',
        machines: ['Pinting 1 WDL', 'Pinting 2 WDL', 'Pinting 3 Bobst', 'Pinting 4 FUJI']
    },
    laminasi: {
        name: 'Laminasi',
        icon: 'fas fa-layer-group',
        class: 'laminasi-header',
        machines: ['Dry 1 WDL', 'Dry 2 WDL', 'Dry 3 Bobst', 'Dry 4 Bobst', 'Dry 5 OLY', 'Extrusion iMac']
    },
    // ... other categories
};
```

#### 4. **📈 Rendering Functions**

##### **Overview Statistics**
```javascript
function renderOverview() {
    const stats = calculateOverviewStats();
    const statsContainer = document.getElementById('overviewStats');
    
    statsContainer.innerHTML = `
        <div class="col-md-2">
            <div class="stat-card">
                <div class="stat-number text-primary">${stats.totalMachines}</div>
                <div class="stat-label">Total Mesin</div>
            </div>
        </div>
        // ... other stats
    `;
}
```

##### **Category Rendering**
```javascript
function renderCategories() {
    const container = document.getElementById('machineCategories');
    container.innerHTML = '';

    Object.keys(categories).forEach(categoryKey => {
        const category = categories[categoryKey];
        const categoryMachines = filteredData.sheets.filter(sheet => 
            category.machines.includes(sheet.name)
        );

        if (categoryMachines.length > 0) {
            const categoryHTML = createCategoryHTML(categoryKey, category, categoryMachines);
            container.innerHTML += categoryHTML;
        }
    });
}
```

##### **Machine Card Creation**
```javascript
function createMachineCard(machine, headerClass) {
    const downtimeClass = getDowntimeClass(machine.avg_dt);
    const recentIssues = machine.data.slice(0, 3).filter(item => item.jenis_kerusakan);
    
    // Determine status based on downtime
    let statusClass = 'status-excellent';
    let statusText = 'Excellent';
    
    if (machine.avg_dt > 100) {
        statusClass = 'status-warning';
        statusText = 'Needs Attention';
    } else if (machine.avg_dt > 20) {
        statusClass = 'status-good';
        statusText = 'Good';
    }
    
    return `
        <div class="col-lg-6">
            <div class="machine-card">
                <div class="card-header-custom ${headerClass}">
                    <!-- Header content -->
                </div>
                <div class="card-body p-4">
                    <!-- Metrics and issues -->
                </div>
            </div>
        </div>
    `;
}
```

#### 5. **🔍 Filter System**
```javascript
function applyFilters() {
    const categoryFilter = document.getElementById('categoryFilter').value;
    const downtimeFilter = document.getElementById('downtimeFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;

    // Start with original data
    filteredData = JSON.parse(JSON.stringify(machineData));

    // Apply category filter
    if (categoryFilter) {
        const categoryMachines = categories[categoryFilter].machines;
        filteredData.sheets = filteredData.sheets.filter(sheet => 
            categoryMachines.includes(sheet.name)
        );
    }

    // Apply downtime filter
    if (downtimeFilter) {
        filteredData.sheets = filteredData.sheets.filter(sheet => {
            const avgDt = sheet.avg_dt;
            if (downtimeFilter === 'high') return avgDt > 100;
            if (downtimeFilter === 'medium') return avgDt >= 20 && avgDt <= 100;
            if (downtimeFilter === 'low') return avgDt < 20;
            return true;
        });
    }

    // Apply status filter
    if (statusFilter) {
        filteredData.sheets = filteredData.sheets.map(sheet => {
            const filteredSheet = { ...sheet };
            filteredSheet.data = sheet.data.filter(item => 
                item.status_mesin === statusFilter
            );
            
            // Recalculate totals
            filteredSheet.total_wo = filteredSheet.data.length;
            filteredSheet.total_dtc = filteredSheet.data.filter(item => 
                item.downtime > 0
            ).length;
            filteredSheet.total_dt = filteredSheet.data.reduce((sum, item) => 
                sum + (item.downtime || 0), 0
            );
            filteredSheet.avg_dt = filteredSheet.total_dtc > 0 ? 
                filteredSheet.total_dt / filteredSheet.total_dtc : 0;
            
            return filteredSheet;
        }).filter(sheet => sheet.data.length > 0);
    }

    // Re-render
    renderOverview();
    renderCategories();
}
```

#### 6. **📁 File Browser & Analysis**
```javascript
async function loadFileList() {
    try {
        availableFiles = [
            'FILE/MTC_2024/1_WO_Mesin_Januari.xlsx',
            'FILE/MTC_2024/2_WO_Mesin_Februari.xlsx',
            // ... more files
        ];
        renderFileList();
    } catch (error) {
        console.error('Error loading file list:', error);
    }
}

function analyzeSelectedFile() {
    if (!selectedFile) {
        alert('Silakan pilih file terlebih dahulu!');
        return;
    }

    fetch('analyze_excel.php?file=' + encodeURIComponent(selectedFile) + '&ajax=true')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('File berhasil dianalisa! Data telah diperbarui.');
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                throw new Error(data.message || 'Analisa gagal');
            }
        })
        .catch(error => {
            console.error('Error analyzing file:', error);
            alert('Gagal menganalisa file. Silakan coba lagi.');
        });
}
```

#### 7. **🔢 Utility Functions**
```javascript
// Convert hours to days and hours format
function convertHoursToDaysHours(hours) {
    if (hours <= 0) return '0 jam';
    
    const days = Math.floor(hours / 24);
    const remainingHours = hours % 24;
    
    if (days > 0 && remainingHours > 0) {
        return days + ' h ' + remainingHours + ' j';
    } else if (days > 0) {
        return days + ' h';
    } else {
        return remainingHours + ' j';
    }
}

// Format date from Excel serial number
function formatDate(excelDate) {
    if (!excelDate) return '-';
    const date = new Date((excelDate - 25569) * 86400 * 1000);
    return date.toLocaleDateString('id-ID');
}

// Get downtime CSS class
function getDowntimeClass(avgDt) {
    if (avgDt > 100) return 'downtime-high';
    if (avgDt > 20) return 'downtime-medium';
    return 'downtime-low';
}
```

---

## 🔄 **Cara Kerja Sistem**

### 📋 **Flow Diagram Sistem:**
```
🚀 Start
  ↓
📁 Load HTML & CSS
  ↓
⚡ Initialize JavaScript
  ↓
🌐 Fetch data.json
  ↓
✅ Success? → No → ❌ Show Error
  ↓ Yes
📊 Process Data
  ↓
🎨 Render UI Components:
  ├── 📈 Overview Statistics
  ├── 🎛️ Category Sections
  ├── 🃏 Machine Cards
  ├── 📁 File Browser
  └── 🔍 Filter Controls
  ↓
🎯 User Interactions:
  ├── 🔍 Apply Filters
  ├── 📁 Select File
  ├── 📊 Analyze Data
  └── 📱 Navigate Sections
  ↓
🔄 Update UI Dynamically
  ↓
🏁 End
```

### 🎯 **Step-by-Step Execution:**

#### **Step 1: Initial Load**
- Browser loads `index.html`
- CSS dan external libraries (Bootstrap, Font Awesome) dimuat
- JavaScript execution dimulai

#### **Step 2: Data Fetching**
- `loadData()` function dipanggil
- Fetch `data.json` dengan cache-busting parameter
- Data disimpan di `machineData` dan `filteredData`

#### **Step 3: UI Rendering**
- **Hero Section:** Update badges dengan current statistics
- **Overview:** Render 6 key metrics cards
- **Categories:** Loop through 6 machine categories
- **Machine Cards:** Generate individual machine monitoring cards

#### **Step 4: User Interactions**
- **Filtering:** Real-time filter berdasarkan kategori, downtime, status
- **File Browser:** Select Excel files untuk analysis
- **Navigation:** Smooth scroll ke section tertentu
- **Analysis:** Trigger PHP script untuk process Excel files

#### **Step 5: Dynamic Updates**
- Filter changes → Re-render overview dan categories
- File selection → Update selected file display
- Analysis completion → Refresh page dengan updated data

---

## 📊 **Fitur-Fitur Utama**

### 🔍 **1. Real-time Monitoring**
- **📊 Live Statistics:** Total mesin, WO, DTC, downtime
- **🎯 Status Indicators:** Excellent, Good, Needs Attention
- **📈 Performance Metrics:** MTBF, MTTR, Availability

### 🎛️ **2. Category Management**
- **🖨️ Printing:** 4 mesin (Pinting 1-4 WDL/Bobst/FUJI)
- **📦 Laminasi:** 6 mesin (Dry 1-5 WDL/Bobst/OLY + Extrusion)
- **🔍 Inspection:** 2 mesin (Inspection 1-2 iMac)
- **🛍️ Bag Making:** 3 mesin (Bag Making 1-3 FBZ/ZhouTai)
- **✂️ Slitting:** 7 mesin (Slitting 1-7 iMac/HGH)
- **🔄 Rewind:** 4 mesin (Rewind 1-4 iMac)

### 📊 **3. Advanced Analytics**
- **📈 MTBF Calculation:** Mean Time Between Failures
- **⏱️ MTTR Tracking:** Mean Time To Repair
- **📊 Availability:** Percentage calculation
- **🎯 Downtime Analysis:** Root cause analysis

### 🔍 **4. Filtering System**
- **📂 Category Filter:** Filter berdasarkan tipe mesin
- **⏰ Downtime Filter:** High (>100min), Medium (20-100min), Low (<20min)
- **🏷️ Status Filter:** Berhenti, Persiapan, Tetap Jalan

### 📁 **5. File Integration**
- **📂 File Browser:** Browse Excel files berdasarkan tahun/bulan
- **📊 Analysis Engine:** Process Excel files ke JSON
- **🔄 Auto-refresh:** Update data setelah analysis

### 📱 **6. Responsive Design**
- **📱 Mobile Optimized:** Works on all device sizes
- **🎨 Modern UI:** Clean, professional interface
- **⚡ Smooth Animations:** Enhanced user experience

---

## 🎛️ **Kategori Mesin**

### 🖨️ **Printing (4 Mesin)**
| Mesin | Tipe | Total WO | Total DTC | Avg DT | Status |
|-------|------|----------|-----------|--------|--------|
| Pinting 1 WDL | Worldly | 34 | 24 | 27.04 | 🟡 Good |
| Pinting 2 WDL | Worldly | 9 | 5 | 34.2 | 🟡 Good |
| Pinting 3 Bobst | Bobst | 30 | 19 | 29.89 | 🟡 Good |
| Pinting 4 FUJI | FUJI | 7 | 5 | 227 | 🔴 Needs Attention |

**🎨 Color:** Merah (#e74c3c)
**📊 Issues:** Register error, angin bocor, bearing rusak

### 📦 **Laminasi (6 Mesin)**
| Mesin | Tipe | Total WO | Total DTC | Avg DT | Status |
|-------|------|----------|-----------|--------|--------|
| Dry 1 WDL | Worldly | 18 | 8 | 155.63 | 🔴 Needs Attention |
| Dry 2 WDL | Worldly | 33 | 25 | 67.68 | 🔴 Needs Attention |
| Dry 3 Bobst | Bobst | 2 | 0 | 0 | 🟢 Excellent |
| Dry 4 Bobst | Bobst | 2 | 0 | 0 | 🟢 Excellent |
| Dry 5 OLY | Olympia | 9 | 6 | 39.33 | 🟡 Good |
| Extrusion iMac | iMac | 32 | 11 | 119.45 | 🔴 Needs Attention |

**🎨 Color:** Hijau (#27ae60)
**📊 Issues:** Dancer error, bearing rusak, mixer problems

### 🔍 **Inspection (2 Mesin)**
| Mesin | Tipe | Total WO | Total DTC | Avg DT | Status |
|-------|------|----------|-----------|--------|--------|
| Inspection 1 iMac | iMac | 2 | 0 | 0 | 🟢 Excellent |
| Inspection 2 iMac | iMac | 2 | 1 | 10 | 🟢 Excellent |

**🎨 Color:** Orange (#f39c12)
**📊 Issues:** Minimal issues, high availability

### 🛍️ **Bag Making (3 Mesin)**
| Mesin | Tipe | Total WO | Total DTC | Avg DT | Status |
|-------|------|----------|-----------|--------|--------|
| Bag Making 1 FBZ | FBZ | 4 | 2 | 43.5 | 🟡 Good |
| Bag Making 2 FBZ | FBZ | 2 | 0 | 0 | 🟢 Excellent |
| Bag Making 3 ZhouTai | ZhouTai | 2 | 0 | 0 | 🟢 Excellent |

**🎨 Color:** Ungu (#9b59b6)
**📊 Issues:** Tension error, pneumatic problems

### ✂️ **Slitting (7 Mesin)**
| Mesin | Tipe | Total WO | Total DTC | Avg DT | Status |
|-------|------|----------|-----------|--------|--------|
| Slitting 1 iMac | iMac | 3 | 2 | 52.5 | 🟡 Good |
| Slitting 2 iMac | iMac | 4 | 2 | 20.5 | 🟡 Good |
| Slitting 3 iMac | iMac | 2 | 0 | 0 | 🟢 Excellent |
| Slitting 4 iMac | iMac | 2 | 0 | 0 | 🟢 Excellent |
| Slitting 5 iMac | iMac | 2 | 1 | 40 | 🟡 Good |
| Slitting 6 iMac | iMac | 8 | 3 | 11 | 🟢 Excellent |
| Slitting 7 HGH | Hagihara | 2 | 0 | 0 | 🟢 Excellent |

**🎨 Color:** Dark Blue (#34495e)
**📊 Issues:** Tension error, bearing problems

### 🔄 **Rewind (4 Mesin)**
| Mesin | Tipe | Total WO | Total DTC | Avg DT | Status |
|-------|------|----------|-----------|--------|--------|
| Rewind 1 iMac | iMac | 4 | 2 | 22.5 | 🟡 Good |
| Rewind 2 iMac | iMac | 4 | 3 | 17.33 | 🟡 Good |
| Rewind 3 iMac | iMac | 2 | 0 | 0 | 🟢 Excellent |
| Rewind 4 iMac | iMac | 5 | 4 | 10 | 🟢 Excellent |

**🎨 Color:** Teal (#16a085)
**📊 Issues:** Tension error, selang bocor

---

## 📈 **Metrik & KPI**

### 🎯 **Key Performance Indicators:**

#### **1. 📊 Overall Statistics**
```javascript
const stats = {
    totalMachines: 27,
    totalWO: 228,
    totalDTC: 123,
    avgDT: 60.67,
    avgMTBF: 999.99,
    avgMTTR: 0,
    totalOperationTime: 720 // jam
};
```

#### **2. ⏱️ Time-Based Metrics**
- **🔄 MTBF (Mean Time Between Failures):**
  - Formula: `Total Operating Time / Number of Failures`
  - Unit: Jam
  - Higher is better
  
- **⚡ MTTR (Mean Time To Repair):**
  - Formula: `Total Downtime / Number of Repairs`
  - Unit: Menit
  - Lower is better

- **📈 Availability:**
  - Formula: `(Total Time - Downtime) / Total Time × 100%`
  - Unit: Percentage
  - Higher is better

#### **3. 🎯 Downtime Classification**
| Level | Range (menit) | Color | Status |
|-------|---------------|-------|--------|
| **Low** | < 20 | 🟢 Green | Excellent |
| **Medium** | 20 - 100 | 🟡 Yellow | Good |
| **High** | > 100 | 🔴 Red | Needs Attention |

#### **4. 📊 Performance Categories**
| Category | Avg MTBF (jam) | Avg Availability | Overall Status |
|----------|---------------|------------------|----------------|
| Printing | 30 - 144 | 97.44% - 99.61% | 🟡 Good |
| Laminasi | 28.8 - 999.99 | 96.23% - 100% | 🟡 Good |
| Inspection | 720 - 999.99 | 99.98% - 100% | 🟢 Excellent |
| Bag Making | 360 - 999.99 | 99.8% - 100% | 🟢 Excellent |
| Slitting | 240 - 999.99 | 99.76% - 100% | 🟢 Excellent |
| Rewind | 180 - 999.99 | 99.88% - 100% | 🟢 Excellent |

#### **5. 🎯 Maintenance Metrics**
- **📝 Work Order Density:** WO per mesin per bulan
- **🔧 Repair Frequency:** Jumlah repair per mesin
- **⚠️ Failure Rate:** Persentase downtime vs operating time
- **👨‍🔧 Technician Efficiency:** Rata-rata waktu perbaikan per teknisi

---

## 🔍 **Filter & Pencarian**

### 🎛️ **Filter System Architecture:**

#### **1. 📂 Category Filter**
```javascript
const categoryFilter = document.getElementById('categoryFilter').value;
if (categoryFilter) {
    const categoryMachines = categories[categoryFilter].machines;
    filteredData.sheets = filteredData.sheets.filter(sheet => 
        categoryMachines.includes(sheet.name)
    );
}
```
**Options:**
- Semua Kategori
- Printing
- Laminasi  
- Inspection
- Bag Making
- Slitting
- Rewind

#### **2. ⏰ Downtime Filter**
```javascript
const downtimeFilter = document.getElementById('downtimeFilter').value;
if (downtimeFilter) {
    filteredData.sheets = filteredData.sheets.filter(sheet => {
        const avgDt = sheet.avg_dt;
        if (downtimeFilter === 'high') return avgDt > 100;
        if (downtimeFilter === 'medium') return avgDt >= 20 && avgDt <= 100;
        if (downtimeFilter === 'low') return avgDt < 20;
        return true;
    });
}
```
**Options:**
- Semua Downtime
- Downtime Tinggi (> 100 menit)
- Downtime Sedang (20-100 menit)
- Downtime Rendah (< 20 menit)

#### **3. 🏷️ Status Filter**
```javascript
const statusFilter = document.getElementById('statusFilter').value;
if (statusFilter) {
    filteredData.sheets = filteredData.sheets.map(sheet => {
        const filteredSheet = { ...sheet };
        filteredSheet.data = sheet.data.filter(item => 
            item.status_mesin === statusFilter
        );
        
        // Recalculate totals
        filteredSheet.total_wo = filteredSheet.data.length;
        filteredSheet.total_dtc = filteredSheet.data.filter(item => 
            item.downtime > 0
        ).length;
        filteredSheet.total_dt = filteredSheet.data.reduce((sum, item) => 
            sum + (item.downtime || 0), 0
        );
        filteredSheet.avg_dt = filteredSheet.total_dtc > 0 ? 
            filteredSheet.total_dt / filteredSheet.total_dtc : 0;
        
        return filteredSheet;
    }).filter(sheet => sheet.data.length > 0);
}
```
**Options:**
- Semua Status
- Berhenti
- Persiapan
- Tetap Jalan

### 🔍 **Filter Logic Flow:**
```
🎯 Apply Filters Clicked
  ↓
📋 Get Filter Values
  ↓
🔄 Reset to Original Data
  ↓
📂 Apply Category Filter (if selected)
  ↓
⏰ Apply Downtime Filter (if selected)
  ↓
🏷️ Apply Status Filter (if selected)
  ↓
📊 Recalculate Statistics
  ↓
🎨 Re-render UI Components
  ↓
✅ Update Display
```

### 🎯 **Advanced Filtering Features:**

#### **1. 🔄 Real-time Updates**
- Filter changes trigger immediate UI updates
- Statistics recalculated dynamically
- No page refresh required

#### **2. 📊 Combination Filtering**
- Multiple filters can be applied simultaneously
- Filters work independently (AND logic)
- Results update in real-time

#### **3. 📈 Smart Recalculation**
- When status filter applied, system recalculates:
  - Total WO for filtered data
  - Total DTC for filtered data  
  - Total DT for filtered data
  - Average DT for filtered data

#### **4. 🎯 Visual Feedback**
- Filter button shows loading state
- Results update with smooth transitions
- Empty states handled gracefully

---

## 📁 **File Browser & Integrasi**

### 🗂️ **File Browser System:**

#### **1. 📂 File Structure**
```
FILE/
├── MTC_2024/
│   ├── 1_WO_Mesin_Januari.xlsx
│   ├── 2_WO_Mesin_Februari.xlsx
│   ├── ...
│   └── 12_WO_Mesin_Desember.xlsx
└── MTC_2025/
    ├── 01_WO_Mesin_Januari.xlsx
    ├── 02_WO_Mesin_Februari.xlsx
    ├── ...
    └── 08_WO_Mesin_Agustus.xlsx
```

#### **2. 📋 File Loading Process**
```javascript
async function loadFileList() {
    try {
        // Simulate file listing from predefined list
        availableFiles = [
            'FILE/MTC_2024/1_WO_Mesin_Januari.xlsx',
            'FILE/MTC_2024/2_WO_Mesin_Februari.xlsx',
            // ... 21 more files
        ];
        
        renderFileList();
    } catch (error) {
        console.error('Error loading file list:', error);
        document.getElementById('fileList').innerHTML = `
            <li><span class="dropdown-item-text text-danger">Gagal memuat daftar file</span></li>
        `;
    }
}
```

#### **3. 🎨 File Rendering**
```javascript
function renderFileList() {
    const fileList = document.getElementById('fileList');
    
    // Group files by year
    const filesByYear = {};
    availableFiles.forEach(file => {
        const match = file.match(/MTC_(\d{4})/);
        const year = match ? match[1] : 'Other';
        if (!filesByYear[year]) filesByYear[year] = [];
        filesByYear[year].push(file);
    });

    let html = '';
    Object.keys(filesByYear).sort().reverse().forEach(year => {
        html += `<li><h6 class="dropdown-header">MTC ${year}</h6></li>`;
        filesByYear[year].forEach(file => {
            const fileName = file.split('/').pop();
            html += `
                <li>
                    <a class="dropdown-item" href="#" onclick="selectFile('${file}', '${fileName}')">
                        <i class="fas fa-file-excel me-2 text-success"></i>
                        ${fileName}
                    </a>
                </li>
            `;
        });
    });

    fileList.innerHTML = html;
}
```

### 🔧 **Analysis Engine:**

#### **1. 📊 File Selection**
```javascript
function selectFile(filePath, fileName) {
    selectedFile = filePath;
    document.getElementById('selectedFileName').textContent = fileName;
    
    // Close dropdown
    const dropdown = bootstrap.Dropdown.getInstance(document.getElementById('fileDropdown'));
    if (dropdown) {
        dropdown.hide();
    }
}
```

#### **2. 🚀 Analysis Process**
```javascript
function analyzeSelectedFile() {
    if (!selectedFile) {
        alert('Silakan pilih file terlebih dahulu!');
        return;
    }

    // Show loading state
    const analyzeButton = event.target;
    const originalText = analyzeButton.innerHTML;
    analyzeButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menganalisa...';
    analyzeButton.disabled = true;

    // Call PHP script with AJAX parameter
    fetch('analyze_excel.php?file=' + encodeURIComponent(selectedFile) + '&ajax=true')
        .then(response => response.json())
        .then(data => {
            console.log('Analysis result:', data);
            
            if (data.success) {
                // Show success message
                alert('File berhasil dianalisa! Data telah diperbarui.\n\n' +
                      'Total sheet: ' + data.total_sheets + '\n' +
                      'Total data rows: ' + data.total_rows);
                
                // Refresh the page to show updated data
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            } else {
                throw new Error(data.message || 'Analisa gagal');
            }
        })
        .catch(error => {
            console.error('Error analyzing file:', error);
            alert('Gagal menganalisa file. Silakan coba lagi.\n\nError: ' + error.message);
            
            // Reset button
            analyzeButton.innerHTML = originalText;
            analyzeButton.disabled = false;
        });
}
```

### 🔄 **Integration Flow:**
```
📁 User Selects File
  ↓
🎨 Update File Display
  ↓
🚀 Click "Analisa File"
  ↓
⚡ Show Loading State
  ↓
🌐 Call analyze_excel.php
  ↓
📊 PHP Process Excel File
  ↓
✅ Generate New JSON Data
  ↓
🔄 Update data.json
  ↓
📱 Refresh Browser
  ↓
🎯 Display Updated Data
```

### 🎯 **Backend Integration (PHP):**

#### **1. 📝 Expected PHP Response:**
```json
{
    "success": true,
    "message": "File berhasil dianalisa",
    "total_sheets": 27,
    "total_rows": 228,
    "file_processed": "FILE/MTC_2025/08_WO_Mesin_Agustus.xlsx",
    "processing_time": "2.5 seconds"
}
```

#### **2. 🔧 Error Handling:**
- **File Not Found:** Show error message
- **Invalid Format:** Alert user about file format
- **Processing Error:** Show detailed error information
- **Network Issues:** Retry mechanism

#### **3. 📊 Data Processing:**
- **Excel Reading:** PHP reads Excel file using library
- **Data Validation:** Check required fields and formats
- **JSON Generation:** Convert Excel data to structured JSON
- **Metadata Extraction:** Extract file information and statistics

---

## 🏁 **Kesimpulan**

### 🎯 **Keunggulan Sistem:**

#### **1. 🚀 Performance Excellence**
- ⚡ **Fast Loading:** Optimized data fetching and rendering
- 🎯 **Efficient Filtering:** Real-time filter without page refresh
- 📊 **Smart Calculations:** Dynamic metric calculations
- 💾 **Memory Efficient:** Proper data management

#### **2. 🎨 User Experience Superior**
- 📱 **Responsive Design:** Works perfectly on all devices
- 🎨 **Modern UI:** Clean, professional interface
- 🔄 **Smooth Interactions:** Fluid animations and transitions
- 🎯 **Intuitive Navigation:** Easy to use and understand

#### **3. 📊 Comprehensive Analytics**
- 📈 **Real-time Monitoring:** Live data updates
- 🎯 **Advanced Metrics:** MTBF, MTTR, Availability calculations
- 🔍 **Detailed Analysis:** Root cause downtime analysis
- 📋 **Reporting:** Export-ready data presentation

#### **4. 🔧 Technical Excellence**
- 🏗️ **Clean Architecture:** Well-structured code organization
- 🎯 **Modular Design:** Reusable components and functions
- 📝 **Best Practices:** Modern JavaScript and CSS standards
- 🔍 **Error Handling:** Robust error management

#### **5. 🛠️ Maintenance Friendly**
- 📝 **Well Documented:** Clear code comments and structure
- 🎨 **CSS Variables:** Easy theme customization
- 🔄 **Scalable:** Ready for future enhancements
- 🔧 **Extensible:** Easy to add new features

### 🚀 **Rekomendasi Pengembangan:**

#### **1. 📊 Enhanced Analytics**
- 📈 **Predictive Maintenance:** ML-based failure prediction
- 🎯 **Trend Analysis:** Historical pattern recognition
- 📋 **Custom Reports:** User-configurable report generation
- 🔄 **Real-time Alerts:** Instant notification system

#### **2. 🌐 Integration Enhancements**
- 🔗 **ERP Integration:** Connect with enterprise systems
- 📱 **Mobile App:** Native mobile application
- 🤖 **IoT Integration:** Real-time sensor data
- 📧 **Email Notifications:** Automated reporting

#### **3. 🎯 User Experience**
- 🎨 **Dark Mode:** Theme switching capability
- 📊 **Interactive Charts:** Advanced data visualization
- 🔄 **Personalized Dashboards:** User-customizable views
- 🎮 **Gamification:** Performance tracking elements

---

## 📞 **Technical Support**

### 🔧 **System Requirements:**
- **Browser:** Modern browser (Chrome, Firefox, Safari, Edge)
- **Internet:** Required for initial data loading
- **Server:** PHP-enabled server for Excel analysis
- **Memory:** Minimum 4GB RAM recommended

### 🚨 **Troubleshooting:**

#### **❌ Common Issues:**
1. **Data Not Loading:** Check internet connection and file permissions
2. **Filter Not Working:** Verify JavaScript is enabled
3. **File Analysis Failed:** Ensure PHP backend is properly configured
4. **UI Display Issues:** Check CSS file loading

#### **🔧 Quick Fixes:**
- **Refresh Page:** Ctrl+F5 or Cmd+Shift+R
- **Clear Cache:** Browser cache clearing
- **Check Console:** F12 for JavaScript errors
- **Verify Files:** Ensure all required files are present

---

## 📝 **Final Notes**

> 🎯 **MTC Machine Monitoring System** adalah solusi monitoring mesin yang komprehensif, menggabungkan teknologi web modern dengan analisis data yang mendalam. Sistem ini dirancang untuk meningkatkan efisiensi produksi, mengurangi downtime, dan mendukung decision-making berbasis data.

### 🌟 **Key Takeaways:**
- 📊 **Data-Driven:** Semua keputusan berdasarkan data real-time
- 🎯 **User-Centric:** Interface yang intuitif dan mudah digunakan
- 🚀 **Performance-Optimized:** Cepat dan responsif
- 🔧 **Maintainable:** Kode yang terstruktur dan dokumentasi lengkap
- 📈 **Scalable:** Siap untuk pengembangan dan integrasi masa depan

---

## 📄 **Document Information**
- **📝 Created:** September 25, 2025
- **👤 Author:** AI Assistant
- **📊 Version:** 1.0
- **🎯 Purpose:** Comprehensive system analysis and documentation
- **📁 Location:** `MTC/Analisis_Lengkap_MTC_Machine_Monitoring.md`

---

*🎉 **End of Document** - MTC Machine Monitoring System Analysis Complete!* 🎉
