<?php
// Modal Components for Dashboard Analisa WO Mesin
?>

<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="filterModalLabel">
                    <i class="fas fa-filter me-2"></i>Filter Data
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="filterForm">
                    <div class="mb-3">
                        <label for="monthSelect" class="form-label">Bulan</label>
                        <select class="form-select" id="monthSelect" required>
                            <!-- Options will be populated by JavaScript -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="yearSelect" class="form-label">Tahun</label>
                        <select class="form-select" id="yearSelect" required>
                            <!-- Options will be populated by JavaScript -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="machineSelect" class="form-label">Mesin</label>
                        <select class="form-select" id="machineSelect">
                            <!-- Options will be populated by JavaScript -->
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="applyFilter">
                    <i class="fas fa-check me-1"></i>Terapkan Filter
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exportModalLabel">
                    <i class="fas fa-download me-2"></i>Export Data
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Pilih format export data:</p>
                <div class="export-options">
                    <button type="button" class="btn btn-success" id="exportExcel">
                        <i class="fas fa-file-excel me-2"></i>Excel
                    </button>
                    <button type="button" class="btn btn-danger" id="exportPdf">
                        <i class="fas fa-file-pdf me-2"></i>PDF
                    </button>
                    <button type="button" class="btn btn-info" id="exportCsv">
                        <i class="fas fa-file-csv me-2"></i>CSV
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Machine Details Modal -->
<div class="modal fade" id="machineDetailsModal" tabindex="-1" aria-labelledby="machineDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="machineDetailsModalLabel">
                    <i class="fas fa-industry me-2"></i>Detail Mesin
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="machineDetailsContent">
                    <!-- Machine details will be populated by JavaScript -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Help Modal -->
<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="helpModalLabel">
                    <i class="fas fa-question-circle me-2"></i>Bantuan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6><i class="fas fa-keyboard me-2"></i>Pintasan Keyboard</h6>
                <ul>
                    <li><kbd>Ctrl</kbd> + <kbd>R</kbd> atau <kbd>F5</kbd> - Refresh data</li>
                    <li><kbd>Ctrl</kbd> + <kbd>F</kbd> - Fokus pencarian</li>
                    <li><kbd>Esc</kbd> - Tutup modal</li>
                </ul>
                
                <h6><i class="fas fa-mouse-pointer me-2"></i>Fungsi Interaktif</h6>
                <ul>
                    <li>Klik kartu mesin untuk melihat detail</li>
                    <li>Klik tombol Refresh untuk memperbarui data</li>
                    <li>Klik tombol Filter untuk menyaring data</li>
                    <li>Klik tombol Export untuk mengunduh data</li>
                </ul>
                
                <h6><i class="fas fa-chart-line me-2"></i>Status Mesin</h6>
                <ul>
                    <li><span class="status-normal">Normal</span> - DT < 100 menit</li>
                    <li><span class="status-warning">Warning</span> - DT 100-500 menit</li>
                    <li><span class="status-danger">Danger</span> - DT > 500 menit</li>
                    <li><span class="status-idle">Idle</span> - DT = 0 menit</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Settings Modal -->
<div class="modal fade" id="settingsModal" tabindex="-1" aria-labelledby="settingsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="settingsModalLabel">
                    <i class="fas fa-cog me-2"></i>Pengaturan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="refreshInterval" class="form-label">Interval Refresh (detik)</label>
                    <select class="form-select" id="refreshInterval">
                        <option value="30">30 detik</option>
                        <option value="60" selected>60 detik</option>
                        <option value="120">2 menit</option>
                        <option value="300">5 menit</option>
                        <option value="0">Manual</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tema</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="theme" id="themeLight" value="light" checked>
                        <label class="form-check-label" for="themeLight">Terang</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="theme" id="themeDark" value="dark">
                        <label class="form-check-label" for="themeDark">Gelap</label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Notifikasi</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="enableNotifications" checked>
                        <label class="form-check-label" for="enableNotifications">Aktifkan notifikasi</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="saveSettings">
                    <i class="fas fa-save me-1"></i>Simpan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay" style="display: none;">
    <div class="loading-spinner">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2">Memuat data...</p>
    </div>
</div>

<style>
.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.loading-spinner {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}
</style>
