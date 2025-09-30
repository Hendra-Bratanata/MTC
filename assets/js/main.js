// Main JavaScript for Maintenance Analysis System

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize charts if data is available
    if (typeof machineNames !== 'undefined' && typeof downtimeData !== 'undefined') {
        initializeDowntimeChart();
        initializeFailureTypeChart();
    }

    // File selection enhancement
    enhanceFileSelection();
    
    // Print functionality
    setupPrintFunctionality();
    
    // Auto-refresh functionality (optional)
    setupAutoRefresh();
});

function initializeDowntimeChart() {
    const ctx = document.getElementById('downtimeChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: machineNames,
            datasets: [{
                label: 'Downtime (menit)',
                data: downtimeData,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.8)',
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(255, 205, 86, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(153, 102, 255, 0.8)',
                    'rgba(255, 159, 64, 0.8)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 205, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: 'Downtime per Mesin'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Menit'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Mesin'
                    }
                }
            },
            animation: {
                duration: 1000,
                easing: 'easeInOutQuart'
            }
        }
    });
}

function initializeFailureTypeChart() {
    const ctx = document.getElementById('failureTypeChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Mekanikal', 'Elektrikal', 'Pneumatik'],
            datasets: [{
                data: failureTypeData,
                backgroundColor: [
                    'rgba(102, 126, 234, 0.8)',
                    'rgba(240, 147, 251, 0.8)',
                    'rgba(79, 172, 254, 0.8)'
                ],
                borderColor: [
                    'rgba(102, 126, 234, 1)',
                    'rgba(240, 147, 251, 1)',
                    'rgba(79, 172, 254, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                },
                title: {
                    display: true,
                    text: 'Distribusi Jenis Kerusakan'
                }
            },
            animation: {
                animateRotate: true,
                duration: 1000
            }
        }
    });
}

function enhanceFileSelection() {
    const fileSelect = document.getElementById('fileSelect');
    if (!fileSelect) return;

    // Add search functionality
    const searchContainer = document.createElement('div');
    searchContainer.className = 'mb-2';
    searchContainer.innerHTML = `
        <input type="text" class="form-control" id="fileSearch" placeholder="Cari file...">
    `;
    
    fileSelect.parentNode.insertBefore(searchContainer, fileSelect);

    const searchInput = document.getElementById('fileSearch');
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const options = fileSelect.options;
        
        for (let option of options) {
            const text = option.text.toLowerCase();
            option.style.display = text.includes(searchTerm) ? '' : 'none';
        }
    });

    // Add file info display
    fileSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            showFileInfo(selectedOption.value, selectedOption.text);
        }
    });
}

function showFileInfo(filePath, fileName) {
    // Create or update file info display
    let fileInfo = document.getElementById('fileInfo');
    if (!fileInfo) {
        fileInfo = document.createElement('div');
        fileInfo.id = 'fileInfo';
        fileInfo.className = 'alert alert-info mt-2';
        fileSelect.parentNode.appendChild(fileInfo);
    }

    // Simulate file info (in real implementation, you might fetch this from server)
    const fileSize = 'Unknown'; // Would need server-side to get actual file size
    const lastModified = 'Unknown'; // Would need server-side to get actual modification time

    fileInfo.innerHTML = `
        <strong>File terpilih:</strong> ${fileName}<br>
        <small>Path: ${filePath}</small>
    `;
}

function setupPrintFunctionality() {
    // Add print-specific styles
    const printStyles = document.createElement('style');
    printStyles.textContent = `
        @media print {
            .no-print {
                display: none !important;
            }
            .card {
                break-inside: avoid;
                margin-bottom: 1rem;
            }
            .chart-container {
                break-inside: avoid;
                page-break-inside: avoid;
            }
        }
    `;
    document.head.appendChild(printStyles);

    // Enhance print button
    const printButtons = document.querySelectorAll('button[onclick*="window.print"]');
    printButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Add print preparation
            document.body.classList.add('printing');
            
            setTimeout(() => {
                window.print();
                document.body.classList.remove('printing');
            }, 100);
        });
    });
}

function setupAutoRefresh() {
    // Optional: Auto-refresh data every 5 minutes
    let autoRefreshInterval;
    
    function startAutoRefresh() {
        autoRefreshInterval = setInterval(() => {
            if (confirm('Data akan diperbarui secara otomatis. Lanjutkan?')) {
                location.reload();
            } else {
                stopAutoRefresh();
            }
        }, 300000); // 5 minutes
    }
    
    function stopAutoRefresh() {
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
        }
    }

    // Start auto-refresh if enabled (you can make this configurable)
    // startAutoRefresh();
}

// Utility functions
function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}

function formatMinutes(minutes) {
    if (minutes < 60) {
        return `${Math.round(minutes)} menit`;
    } else {
        const hours = Math.floor(minutes / 60);
        const remainingMinutes = Math.round(minutes % 60);
        return `${hours} jam ${remainingMinutes} menit`;
    }
}

function showLoading(element) {
    if (element) {
        element.disabled = true;
        element.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
    }
}

function hideLoading(element, originalText) {
    if (element) {
        element.disabled = false;
        element.innerHTML = originalText;
    }
}

// Chart utility functions
function createTechnicianPerformanceChart(canvasId, technicianData) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;

    const labels = Object.keys(technicianData);
    const mttrData = labels.map(name => technicianData[name].MTTR);
    const successRateData = labels.map(name => technicianData[name].successRate);

    new Chart(ctx, {
        type: 'radar',
        data: {
            labels: labels,
            datasets: [{
                label: 'MTTR (menit)',
                data: mttrData,
                borderColor: 'rgba(255, 99, 132, 1)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                yAxisID: 'y'
            }, {
                label: 'Success Rate (%)',
                data: successRateData,
                borderColor: 'rgba(54, 162, 235, 1)',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false,
                    },
                }
            }
        }
    });
}

// Export functions
function exportToCSV(data, filename) {
    let csvContent = "data:text/csv;charset=utf-8,";
    
    // Add headers
    const headers = Object.keys(data[0] || {});
    csvContent += headers.join(",") + "\r\n";
    
    // Add data rows
    data.forEach(row => {
        const values = headers.map(header => row[header] || '');
        csvContent += values.join(",") + "\r\n";
    });
    
    // Create download link
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", filename);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Error handling
function handleError(error, userMessage = 'Terjadi kesalahan') {
    console.error('Error:', error);
    
    // Show user-friendly error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'alert alert-danger alert-dismissible fade show';
    errorDiv.innerHTML = `
        <i class="fas fa-exclamation-triangle me-2"></i>
        ${userMessage}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container-fluid');
    if (container) {
        container.insertBefore(errorDiv, container.firstChild);
    }
    
    // Auto-hide after 5 seconds
    setTimeout(() => {
        errorDiv.remove();
    }, 5000);
}

// Performance monitoring
function logPerformance(metricName, duration) {
    if (window.performance && window.performance.mark) {
        performance.mark(`${metricName}-end`);
        performance.measure(metricName, `${metricName}-start`, `${metricName}-end`);
        const measures = performance.getEntriesByName(metricName);
        const duration = measures[0].duration;
        console.log(`${metricName} took ${duration.toFixed(2)}ms`);
    }
}

// Initialize performance monitoring
document.addEventListener('DOMContentLoaded', function() {
    if (window.performance && window.performance.mark) {
        performance.mark('app-start');
    }
});

window.addEventListener('load', function() {
    if (window.performance && window.performance.mark) {
        performance.mark('app-end');
        performance.measure('app-total', 'app-start', 'app-end');
        const measures = performance.getEntriesByName('app-total');
        const duration = measures[0].duration;
        console.log(`App initialization took ${duration.toFixed(2)}ms`);
    }
});
