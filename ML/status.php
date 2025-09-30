<?php
/**
 * Quick Status Display for MTC Analytics
 */

echo "\n";
echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║                    MTC ANALYTICS STATUS                     ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n";
echo "\n";

// Check if main files exist
$files = [
    'baseline_2024.json' => 'Baseline 2024 Data',
    'ytd_2025.json' => 'YTD 2025 Data', 
    'ml_analytics_report.json' => 'ML Analytics Report',
    'comprehensive_summary.json' => 'Executive Summary',
    'dashboard.html' => 'Dashboard Interface'
];

echo "📁 FILE STATUS:\n";
echo str_repeat("-", 50) . "\n";

foreach ($files as $file => $description) {
    $exists = file_exists(__DIR__ . '/' . $file);
    $status = $exists ? "✅ EXISTS" : "❌ MISSING";
    $size = $exists ? " (" . round(filesize(__DIR__ . '/' . $file) / 1024, 1) . " KB)" : "";
    echo sprintf("%-25s %s%s\n", $description, $status, $size);
}

echo "\n";

// Load and display key metrics if files exist
if (file_exists(__DIR__ . '/comprehensive_summary.json')) {
    $summary = json_decode(file_get_contents(__DIR__ . '/comprehensive_summary.json'), true);
    
    echo "📊 KEY METRICS (YTD 2025):\n";
    echo str_repeat("-", 50) . "\n";
    
    $metrics = $summary['executive_dashboard']['key_metrics'];
    echo sprintf("Total WO:              %s\n", number_format($metrics['total_wo_2025']));
    echo sprintf("Total DTC:             %s\n", number_format($metrics['total_dtc_2025']));
    echo sprintf("Avg DT per DTC:        %.2f hours\n", $metrics['avg_dt_per_dtc_2025']);
    echo sprintf("Data Completeness:     %s\n", $metrics['data_completeness']);
    echo sprintf("Forecast WO 2025:      %s\n", number_format($metrics['forecast_wo_2025']));
    
    echo "\n📈 PERFORMANCE STATUS:\n";
    echo str_repeat("-", 50) . "\n";
    
    $status = $summary['executive_dashboard']['performance_status'];
    $productivity_icon = $status['productivity'] === 'decreasing' ? '⬇️' : ($status['productivity'] === 'increasing' ? '⬆️' : '➡️');
    $quality_icon = $status['quality'] === 'declining' ? '⬇️' : ($status['quality'] === 'improving' ? '⬆️' : '➡️');
    $consistency_icon = $status['consistency'] === 'improving' ? '⬆️' : ($status['consistency'] === 'declining' ? '⬇️' : '➡️');
    
    echo sprintf("Productivity:          %s %s\n", $productivity_icon, ucfirst($status['productivity']));
    echo sprintf("Quality:               %s %s\n", $quality_icon, ucfirst($status['quality']));
    echo sprintf("Consistency:           %s %s\n", $consistency_icon, ucfirst($status['consistency']));
    
    echo "\n🚨 CRITICAL ALERTS:\n";
    echo str_repeat("-", 50) . "\n";
    
    $alerts = $summary['executive_dashboard']['critical_alerts'];
    foreach ($alerts as $alert => $status) {
        $icon = $status ? '🔴' : '🟢';
        $readable_alert = ucwords(str_replace('_', ' ', $alert));
        echo sprintf("%-20s %s\n", $readable_alert, $icon);
    }
    
    echo "\n💡 TOP RECOMMENDATIONS:\n";
    echo str_repeat("-", 50) . "\n";
    
    if (isset($summary['actionable_insights']['top_recommendations'])) {
        foreach ($summary['actionable_insights']['top_recommendations'] as $i => $rec) {
            $priority_icon = $rec['priority'] === 'high' ? '🔴' : ($rec['priority'] === 'medium' ? '🟡' : '🟢');
            echo sprintf("%d. %s [%s %s]\n", $i+1, $rec['recommendation'], $priority_icon, strtoupper($rec['priority']));
            echo sprintf("   Category: %s\n", ucfirst($rec['category']));
            echo "\n";
        }
    }
}

// Display recent log entries
if (file_exists(__DIR__ . '/analytics_log.txt')) {
    echo "📝 RECENT ACTIVITY:\n";
    echo str_repeat("-", 50) . "\n";
    
    $log_lines = file(__DIR__ . '/analytics_log.txt', FILE_IGNORE_NEW_LINES);
    $recent_logs = array_slice($log_lines, -10); // Last 10 entries
    
    foreach ($recent_logs as $line) {
        echo $line . "\n";
    }
}

echo "\n";
echo "🌐 ACCESS POINTS:\n";
echo str_repeat("-", 50) . "\n";
echo "Dashboard:   http://localhost/MTC/ML/dashboard.html\n";
echo "Run Analytics: http://localhost/MTC/ML/run_analytics.php?run=1\n";
echo "JSON Data:   /json_output/ folder\n";
echo "\n";

echo "💻 QUICK COMMANDS:\n";
echo str_repeat("-", 50) . "\n";
echo "Update Analysis:    php run_analytics.php\n";
echo "JSON Rekap Only:    php rekap_json_improved.php\n"; 
echo "ML Analysis Only:   php ml_analytics.php\n";
echo "View Status:        php status.php\n";
echo "\n";

echo "✅ System ready for operation!\n";
echo "📊 Last updated: " . date('Y-m-d H:i:s') . "\n";
echo "\n";
?>