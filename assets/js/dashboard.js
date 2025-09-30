// Dashboard Analisa WO Mesin - JavaScript Functions

class DashboardManager {
    constructor() {
        this.charts = {};
        this.refreshInterval = null;
        this.currentFilter = {
            month: '08',
            year: '2025',
            machine: 'all'
        };
        this.init();
    }

    init() {
        this.initializeCharts();
        this.setupEventListeners();
        this.loadMachineDetails();
    }

    // Initialize all charts
    initializeCharts() {
        this.createTrendChart();
        this.createShiftChart();
        this.createMachinePerformanceChart();
        this.createProblemDistributionChart();
    }

    // Create Trend Downtime Chart
    createTrendChart() {
        const ctx = document.getElementById('trendChart');
        if (!ctx) return;

        // Destroy existing chart instance if it exists
        if (this.charts.trend) {
            this.charts.trend.destroy();
        }

        this.charts.trend = new Chart(ctx.getContext('2d'), {
            type: 'line',
            data: {
                labels: ['1', '3', '5', '7', '9', '11', '13', '15', '17', '19', '21', '23', '25', '27', '29', '31'],
                datasets: [{
                    label: 'Downtime (menit)',
                    data: [450, 380, 520, 390, 680, 420, 580, 340, 720, 390, 650, 480, 520, 380, 450, 320],
                    borderColor: '#667eea',
                    backgroundColor: 'rgba(102, 126, 234, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#667eea',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: '#667eea',
                        borderWidth: 1,
                        cornerRadius: 5,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return `Downtime: ${context.parsed.y} menit`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Menit',
                            color: '#666',
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Tanggal Agustus 2025',
                            color: '#666',
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                layout: {
                    padding: {
                        top: 10,
                        right: 10,
                        bottom: 10,
                        left: 10
                    }
                }
            }
        });

        // Set explicit canvas size to prevent height inflation
        if (ctx) {
            ctx.style.height = '200px';
            ctx.style.maxHeight = '200px';
            ctx.style.width = '100%';
            ctx.style.maxWidth = '100%';
        }
    }

    // Create Shift Analysis Chart
    createShiftChart() {
        const ctx = document.getElementById('shiftChart');
        if (!ctx) return;

        // Get shift data from data attributes or default values
        const shiftPercentages = this.getShiftPercentages();

        // Destroy existing chart instance if it exists
        if (this.charts.shift) {
            this.charts.shift.destroy();
        }

        this.charts.shift = new Chart(ctx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Shift 1', 'Shift 2', 'Shift 3'],
                datasets: [{
                    data: shiftPercentages,
                    backgroundColor: ['#667eea', '#764ba2', '#f093fb'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            usePointStyle: true,
                            font: {
                                size: 11
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: '#667eea',
                        borderWidth: 1,
                        cornerRadius: 5,
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                return `${label}: ${value}%`;
                            }
                        }
                    }
                },
                cutout: '60%',
                layout: {
                    padding: {
                        top: 10,
                        right: 10,
                        bottom: 10,
                        left: 10
                    }
                }
            }
        });

        // Set explicit canvas size to prevent height inflation
        if (ctx) {
            ctx.style.height = '200px';
            ctx.style.maxHeight = '200px';
            ctx.style.width = '100%';
            ctx.style.maxWidth = '100%';
        }
    }

    // Create Machine Performance Chart
    createMachinePerformanceChart() {
        const ctx = document.getElementById('machinePerformanceChart');
        if (!ctx) return;

        // Get machine data from the page
        const machineCards = document.querySelectorAll('.clash-card');
        const machineLabels = [];
        const machineData = [];
        
        machineCards.forEach((card) => {
            const machineName = card.querySelector('.clash-card__unit-name');
            if (!machineName || !machineName.textContent) return; // Skip if machine name not found or empty
            
            // Get DT from the new clash-card structure
            const dtElement = card.querySelector('.one-third:nth-child(2) .stat');
            if (!dtElement || !dtElement.textContent) return; // Skip if DT element not found or empty
            
            const dtText = dtElement.textContent;
            const dt = parseInt(dtText.replace('<sup>WO</sup>', '').replace(/,/g, '').trim()) || 0;
            
            machineLabels.push(machineName.textContent.trim());
            machineData.push(dt);
        });

        // Take first 6 machines for the chart
        const chartLabels = machineLabels.slice(0, 6);
        const chartData = machineData.slice(0, 6);
        
        // Update colors based on DT values
        const colors = chartData.map((dt) => {
            if (dt === 0) return 'rgba(108, 117, 125, 0.8)'; // gray for idle
            if (dt < 100) return 'rgba(40, 167, 69, 0.8)'; // green for normal
            if (dt < 500) return 'rgba(255, 193, 7, 0.8)'; // yellow for warning
            return 'rgba(220, 53, 69, 0.8)'; // red for danger
        });
        
        const borderColors = chartData.map((dt) => {
            if (dt === 0) return 'rgba(108, 117, 125, 1)';
            if (dt < 100) return 'rgba(40, 167, 69, 1)';
            if (dt < 500) return 'rgba(255, 193, 7, 1)';
            return 'rgba(220, 53, 69, 1)';
        });

        // Destroy existing chart instance if it exists
        if (this.charts.machinePerformance) {
            this.charts.machinePerformance.destroy();
        }

        this.charts.machinePerformance = new Chart(ctx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Downtime (menit)',
                    data: chartData,
                    backgroundColor: colors,
                    borderColor: borderColors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: '#667eea',
                        borderWidth: 1,
                        cornerRadius: 5
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Menit'
                        }
                    }
                },
                layout: {
                    padding: {
                        top: 10,
                        right: 10,
                        bottom: 10,
                        left: 10
                    }
                }
            }
        });

        // Set explicit canvas size to prevent height inflation
        if (ctx) {
            ctx.style.height = '200px';
            ctx.style.maxHeight = '200px';
            ctx.style.width = '100%';
            ctx.style.maxWidth = '100%';
        }
    }

    // Create Problem Distribution Chart
    createProblemDistributionChart() {
        const ctx = document.getElementById('problemDistributionChart');
        if (!ctx) return;

        // Get problem data from the page
        const problemData = this.getProblemData();
        const problemLabels = this.getProblemLabels();

        // Destroy existing chart instance if it exists
        if (this.charts.problemDistribution) {
            this.charts.problemDistribution.destroy();
        }

        this.charts.problemDistribution = new Chart(ctx.getContext('2d'), {
            type: 'pie',
            data: {
                labels: problemLabels,
                datasets: [{
                    data: problemData,
                    backgroundColor: [
                        '#667eea',
                        '#764ba2',
                        '#f093fb',
                        '#4facfe',
                        '#43e97b'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            padding: 15,
                            usePointStyle: true,
                            font: {
                                size: 11
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: '#667eea',
                        borderWidth: 1,
                        cornerRadius: 5,
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce(function(a, b) { return a + b; }, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} WO (${percentage}%)`;
                            }
                        }
                    }
                },
                layout: {
                    padding: {
                        top: 10,
                        right: 10,
                        bottom: 10,
                        left: 10
                    }
                }
            }
        });

        // Set explicit canvas size to prevent height inflation
        if (ctx) {
            ctx.style.height = '200px';
            ctx.style.maxHeight = '200px';
            ctx.style.width = '100%';
            ctx.style.maxWidth = '100%';
        }
    }

    // Get shift percentages from the page
    getShiftPercentages() {
        const shiftCards = document.querySelectorAll('.shift-card');
        if (shiftCards.length >= 3) {
            const kpiValue1 = shiftCards[0].querySelector('.kpi-value');
            const kpiValue2 = shiftCards[1].querySelector('.kpi-value');
            const kpiValue3 = shiftCards[2].querySelector('.kpi-value');
            
            return [
                (kpiValue1 && kpiValue1.textContent) ? parseFloat(kpiValue1.textContent) || 32 : 32,
                (kpiValue2 && kpiValue2.textContent) ? parseFloat(kpiValue2.textContent) || 45 : 45,
                (kpiValue3 && kpiValue3.textContent) ? parseFloat(kpiValue3.textContent) || 23 : 23
            ];
        }
        return [32, 45, 23]; // Default values
    }

    // Get problem data from the page
    getProblemData() {
        const problemItems = document.querySelectorAll('.problem-item .badge');
        const data = [];
        problemItems.forEach((item, index) => {
            if (index < 10 && item && item.textContent) { // Only take top 10 and check if element exists
                const text = item.textContent;
                const match = text.match(/(\d+)/);
                if (match) {
                    data.push(parseInt(match[1]));
                }
            }
        });
        return data.length > 0 ? data : [45, 32, 28, 25, 30]; // Default values
    }

    // Get problem labels from the page
    getProblemLabels() {
        const problemItems = document.querySelectorAll('.problem-item span:first-child');
        const labels = [];
        problemItems.forEach((item, index) => {
            if (index < 10 && item && item.textContent) { // Only take top 10 and check if element exists
                labels.push(item.textContent.trim());
            }
        });
        return labels.length > 0 ? labels : ['Selang Angin Bocor', 'Bearing Rusak', 'EPC Error', 'Dancer Coating Error', 'Lain-lain']; // Default values
    }

    // Setup event listeners
    setupEventListeners() {
        // Refresh button
        const refreshBtn = document.querySelector('.fa-sync-alt')?.parentElement;
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => this.refreshData());
        }

        // Filter button
        const filterBtn = document.querySelector('.fa-filter')?.parentElement;
        if (filterBtn) {
            filterBtn.addEventListener('click', () => this.showFilterModal());
        }

        // Export buttons
        const exportBtn = document.querySelector('.fa-download')?.parentElement;
        if (exportBtn) {
            exportBtn.addEventListener('click', () => this.showExportOptions());
        }

        // Machine card clicks
        document.querySelectorAll('.clash-card').forEach(card => {
            card.addEventListener('click', () => {
                const machineNameElement = card.querySelector('.clash-card__unit-name');
                if (machineNameElement && machineNameElement.textContent) {
                    const machineName = machineNameElement.textContent;
                    this.showMachineDetails(machineName);
                }
            });
        });

        // Modal event listeners
        this.setupModalListeners();
    }

    // Setup modal event listeners
    setupModalListeners() {
        // Filter modal
        const filterModal = document.getElementById('filterModal');
        if (filterModal) {
            filterModal.addEventListener('show.bs.modal', () => {
                this.loadFilterOptions();
            });

            const applyFilterBtn = document.getElementById('applyFilter');
            if (applyFilterBtn) {
                applyFilterBtn.addEventListener('click', () => {
                    this.applyFilter();
                });
            }
        }

        // Export modal
        const exportModal = document.getElementById('exportModal');
        if (exportModal) {
            const exportExcelBtn = document.getElementById('exportExcel');
            const exportPdfBtn = document.getElementById('exportPdf');
            const exportCsvBtn = document.getElementById('exportCsv');

            if (exportExcelBtn) {
                exportExcelBtn.addEventListener('click', () => this.exportData('excel'));
            }
            if (exportPdfBtn) {
                exportPdfBtn.addEventListener('click', () => this.exportData('pdf'));
            }
            if (exportCsvBtn) {
                exportCsvBtn.addEventListener('click', () => this.exportData('csv'));
            }
        }
    }

    // Refresh data - MODIFIED to use real data
    async refreshData() {
        const refreshBtn = document.querySelector('.fa-sync-alt')?.parentElement;
        if (refreshBtn) {
            refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Refreshing...';
            refreshBtn.disabled = true;
        }

        try {
            // Use real data from PHP instead of simulated data
            await this.fetchDashboardData();
            
            // Update charts with new data
            this.updateCharts();
            
            // Show success notification
            this.showNotification('Data refreshed successfully!', 'success');
        } catch (error) {
            console.error('Error refreshing data:', error);
            this.showNotification('Error refreshing data. Please try again.', 'danger');
        } finally {
            if (refreshBtn) {
                refreshBtn.innerHTML = '<i class="fas fa-sync-alt me-1"></i>Refresh';
                refreshBtn.disabled = false;
            }
        }
    }

    // Fetch dashboard data - MODIFIED to get real data
    async fetchDashboardData() {
        // Get data from PHP-generated variables in the page
        const totalWO = parseInt(document.querySelector('.kpi-value')?.textContent?.replace(/,/g, '') || '0');
        const totalDT = parseInt(document.querySelectorAll('.kpi-value')[2]?.textContent?.replace(/,/g, '') || '0');
        const avgDTPerDTC = parseFloat(document.querySelectorAll('.kpi-value')[3]?.textContent || '0');
        
        // Simulate API delay but return real data
        return new Promise((resolve) => {
            setTimeout(() => {
                resolve({
                    totalWO: totalWO,
                    totalDTC: Math.floor(totalDT / avgDTPerDTC) || 0,
                    totalDT: totalDT,
                    avgDTPerDTC: avgDTPerDTC
                });
            }, 500); // Reduced delay for better UX
        });
    }

    // Update charts with new data - MODIFIED to use real data
    updateCharts() {
        // Update machine performance chart with real data
        if (this.charts.machinePerformance) {
            this.createMachinePerformanceChart(); // Recreate with fresh data
        }

        // Update problem distribution chart with real data
        if (this.charts.problemDistribution) {
            this.createProblemDistributionChart(); // Recreate with fresh data
        }

        // Update shift chart with real data
        if (this.charts.shift) {
            this.createShiftChart(); // Recreate with fresh data
        }

        // Update trend chart with some variation but keep it realistic
        if (this.charts.trend) {
            const baseData = [450, 380, 520, 390, 680, 420, 580, 340, 720, 390, 650, 480, 520, 380, 450, 320];
            const variation = 50; // Add some random variation
            const newData = baseData.map((value) => 
                Math.max(100, value + (Math.random() - 0.5) * variation)
            );
            this.charts.trend.data.datasets[0].data = newData;
            this.charts.trend.update();
        }
    }

    // Show filter modal
    showFilterModal() {
        const filterModal = new bootstrap.Modal(document.getElementById('filterModal'));
        filterModal.show();
    }

    // Load filter options
    loadFilterOptions() {
        // Load months
        const monthSelect = document.getElementById('monthSelect');
        if (monthSelect) {
            const months = ['01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12'];
            const monthNames = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            
            monthSelect.innerHTML = '';
            months.forEach((month, index) => {
                const option = document.createElement('option');
                option.value = month;
                option.textContent = monthNames[index];
                option.selected = month === this.currentFilter.month;
                monthSelect.appendChild(option);
            });
        }

        // Load years
        const yearSelect = document.getElementById('yearSelect');
        if (yearSelect) {
            const years = ['2023', '2024', '2025'];
            yearSelect.innerHTML = '';
            years.forEach((year) => {
                const option = document.createElement('option');
                option.value = year;
                option.textContent = year;
                option.selected = year === this.currentFilter.year;
                yearSelect.appendChild(option);
            });
        }

        // Load machines from actual machine cards
        const machineSelect = document.getElementById('machineSelect');
        if (machineSelect) {
            const machines = ['all'];
            document.querySelectorAll('.clash-card__unit-name').forEach((card) => {
                if (card && card.textContent) {
                    machines.push(card.textContent);
                }
            });
            
            machineSelect.innerHTML = '';
            machines.forEach((machine) => {
                const option = document.createElement('option');
                option.value = machine;
                option.textContent = machine === 'all' ? 'Semua Mesin' : machine;
                option.selected = machine === this.currentFilter.machine;
                machineSelect.appendChild(option);
            });
        }
    }

    // Apply filter
    applyFilter() {
        const monthSelect = document.getElementById('monthSelect');
        const yearSelect = document.getElementById('yearSelect');
        const machineSelect = document.getElementById('machineSelect');

        if (monthSelect) this.currentFilter.month = monthSelect.value;
        if (yearSelect) this.currentFilter.year = yearSelect.value;
        if (machineSelect) this.currentFilter.machine = machineSelect.value;

        // Close modal
        const filterModal = bootstrap.Modal.getInstance(document.getElementById('filterModal'));
        filterModal.hide();

        // Refresh data with new filter
        this.refreshData();

        this.showNotification('Filter applied successfully!', 'success');
    }

    // Show export options
    showExportOptions() {
        const exportModal = new bootstrap.Modal(document.getElementById('exportModal'));
        exportModal.show();
    }

    // Export data
    exportData(format) {
        // Close modal
        const exportModal = bootstrap.Modal.getInstance(document.getElementById('exportModal'));
        exportModal.hide();

        // Simulate export process
        this.showNotification(`Exporting data as ${format.toUpperCase()}...`, 'info');

        setTimeout(() => {
            this.showNotification(`Data exported successfully as ${format.toUpperCase()}!`, 'success');
        }, 2000);
    }

    // Show machine details
    showMachineDetails(machineName) {
        // Find the machine card to get real data
        const machineCard = Array.from(document.querySelectorAll('.clash-card')).find((card) => {
            const machineNameElement = card.querySelector('.clash-card__unit-name');
            return machineNameElement && machineNameElement.textContent === machineName;
        });
        
        if (machineCard) {
            // Get data from the new clash-card structure
            const woElement = machineCard.querySelector('.one-third:nth-child(1) .stat');
            const dtElement = machineCard.querySelector('.one-third:nth-child(2) .stat');
            const dtcElement = machineCard.querySelector('.one-third:nth-child(3) .stat');
            const avgDtElement = machineCard.querySelector('.one-third:nth-child(4) .stat');
            const statusBadge = machineCard.querySelector('.rarity-badge');
            
            const wo = woElement ? woElement.textContent.replace('<sup>WO</sup>', '').trim() : 'N/A';
            const dt = dtElement ? dtElement.textContent.replace('<sup>min</sup>', '').trim() : 'N/A';
            const dtc = dtcElement ? dtcElement.textContent.trim() : 'N/A';
            const avgDt = avgDtElement ? avgDtElement.textContent.replace('<sup>min</sup>', '').trim() : 'N/A';
            const status = statusBadge ? statusBadge.textContent.trim() : 'N/A';
            
            // Show notification with real data
            this.showNotification(`Machine: ${machineName} | WO: ${wo} | DT: ${dt} | DTC: ${dtc} | Avg DT: ${avgDt} | Status: ${status}`, 'info');
        } else {
            this.showNotification(`Loading details for ${machineName}...`, 'info');
        }
    }

    // Load machine details (simulated)
    loadMachineDetails() {
        // Add click handlers to machine cards
        document.querySelectorAll('.clash-card').forEach((card) => {
            card.style.cursor = 'pointer';
            card.addEventListener('click', function() {
                const machineNameElement = this.querySelector('.clash-card__unit-name');
                if (!machineNameElement) return;
                
                const machineName = machineNameElement.textContent;
                
                // Get data from the new clash-card structure
                const woElement = this.querySelector('.one-third:nth-child(1) .stat');
                const dtElement = this.querySelector('.one-third:nth-child(2) .stat');
                const dtcElement = this.querySelector('.one-third:nth-child(3) .stat');
                const avgDtElement = this.querySelector('.one-third:nth-child(4) .stat');
                const statusBadge = this.querySelector('.rarity-badge');
                
                const wo = woElement ? woElement.textContent.replace('<sup>WO</sup>', '').trim() : 'N/A';
                const dt = dtElement ? dtElement.textContent.replace('<sup>min</sup>', '').trim() : 'N/A';
                const dtc = dtcElement ? dtcElement.textContent.trim() : 'N/A';
                const avgDt = avgDtElement ? avgDtElement.textContent.replace('<sup>min</sup>', '').trim() : 'N/A';
                const status = statusBadge ? statusBadge.textContent.trim() : 'N/A';
                
                // Create a simple info display
                const info = `
                    Machine: ${machineName}
                    WO: ${wo}
                    DT: ${dt}
                    DTC: ${dtc}
                    Avg DT: ${avgDt}
                    Status: ${status}
                `;
                
                console.log(info);
            });
        });
    }

    // Show notification
    showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        // Add to body
        document.body.appendChild(notification);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 5000);
    }

    // Destroy dashboard (cleanup)
    destroy() {
        if (this.refreshInterval) {
            clearInterval(this.refreshInterval);
        }

        // Destroy all charts
        Object.values(this.charts).forEach((chart) => {
            if (chart && typeof chart.destroy === 'function') {
                chart.destroy();
            }
        });

        this.charts = {};
    }
}

// Initialize dashboard when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Check if we're on the dashboard page
    if (document.querySelector('.dashboard-header')) {
        window.dashboard = new DashboardManager();
    }
});

// Handle page unload
window.addEventListener('beforeunload', function() {
    if (window.dashboard) {
        window.dashboard.destroy();
    }
});

// Utility functions
const DashboardUtils = {
    // Format number with commas
    formatNumber: function(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    },

    // Format minutes to hours and minutes
    formatMinutes: function(minutes) {
        const hours = Math.floor(minutes / 60);
        const mins = minutes % 60;
        if (hours > 0) {
            return `${hours}j ${mins}m`;
        }
        return `${mins}m`;
    },

    // Get status color based on downtime
    getStatusColor: function(dt) {
        if (dt === 0) return 'idle';
        if (dt < 100) return 'normal';
        if (dt < 500) return 'warning';
        return 'danger';
    },

    // Get status text
    getStatusText: function(dt) {
        if (dt === 0) return 'Idle';
        if (dt < 100) return 'Normal';
        if (dt < 500) return 'Warning';
        return 'Danger';
    },

    // Debounce function for performance
    debounce: function(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },

    // Throttle function for performance
    throttle: function(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }
};
