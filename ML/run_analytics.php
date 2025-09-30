<?php
/**
 * Automated MTC Analytics Runner
 * Runs all analysis scripts in sequence and generates comprehensive reports
 */

class MTCAutomatedAnalytics {
    private $workDir;
    private $logFile;
    
    public function __construct() {
        $this->workDir = __DIR__;
        $this->logFile = $this->workDir . '/analytics_log.txt';
    }
    
    /**
     * Run complete analytics pipeline
     */
    public function runFullAnalysis() {
        $this->log("=== MTC Analytics Pipeline Started ===");
        $this->log("Start time: " . date('Y-m-d H:i:s'));
        
        try {
            // Step 1: Run JSON Rekap
            $this->log("Step 1: Running JSON Rekap...");
            $this->runScript('rekap_json_improved.php');
            
            // Step 2: Run ML Analytics
            $this->log("Step 2: Running ML Analytics...");
            $this->runScript('ml_analytics.php');
            
            // Step 3: Generate summary report
            $this->log("Step 3: Generating summary report...");
            $this->generateSummaryReport();
            
            // Step 4: Update dashboard data
            $this->log("Step 4: Updating dashboard data...");
            $this->updateDashboardData();
            
            $this->log("=== Analytics Pipeline Completed Successfully ===");
            $this->log("End time: " . date('Y-m-d H:i:s'));
            
            echo "✓ Full analytics pipeline completed successfully!\n";
            echo "✓ Check analytics_log.txt for detailed logs\n";
            echo "✓ Open dashboard.html to view results\n";
            
        } catch (Exception $e) {
            $this->log("ERROR: " . $e->getMessage());
            echo "❌ Analytics pipeline failed: " . $e->getMessage() . "\n";
        }
    }
    
    /**
     * Run individual PHP script
     */
    private function runScript($scriptName) {
        $scriptPath = $this->workDir . '/' . $scriptName;
        
        if (!file_exists($scriptPath)) {
            throw new Exception("Script not found: $scriptName");
        }
        
        $this->log("Running script: $scriptName");
        
        // Capture output
        ob_start();
        include $scriptPath;
        $output = ob_get_clean();
        
        $this->log("Script output: " . trim($output));
        $this->log("Script completed: $scriptName");
    }
    
    /**
     * Generate comprehensive summary report
     */
    private function generateSummaryReport() {
        // Load existing reports
        $baseline2024 = $this->loadJsonFile('baseline_2024.json');
        $ytd2025 = $this->loadJsonFile('ytd_2025.json');
        $mlReport = $this->loadJsonFile('ml_analytics_report.json');
        
        if (!$baseline2024 || !$ytd2025 || !$mlReport) {
            throw new Exception("Required data files not found");
        }
        
        // Create comprehensive summary
        $summary = [
            'report_metadata' => [
                'generated_at' => date('Y-m-d H:i:s'),
                'report_type' => 'comprehensive_summary',
                'data_period' => [
                    'baseline_year' => 2024,
                    'ytd_year' => 2025,
                    'ytd_months' => count($ytd2025['metadata']['files_processed'])
                ],
                'files_analyzed' => [
                    'total_json_files' => 20,
                    'baseline_files' => 12,
                    'ytd_files' => 8
                ]
            ],
            'executive_dashboard' => [
                'key_metrics' => [
                    'total_wo_2025' => $ytd2025['analysis']['total_wo'],
                    'total_dtc_2025' => $ytd2025['analysis']['total_dtc'],
                    'avg_dt_per_dtc_2025' => $ytd2025['analysis']['avg_dt_per_dtc'],
                    'data_completeness' => $ytd2025['metadata']['data_completeness'],
                    'forecast_wo_2025' => $mlReport['detailed_insights']['predictive_analysis']['year_end_2025_forecast']['forecast_total_wo']
                ],
                'performance_status' => [
                    'productivity' => $mlReport['detailed_insights']['performance_trends']['productivity_trend']['direction'],
                    'quality' => $mlReport['detailed_insights']['performance_trends']['quality_trend']['direction'],
                    'consistency' => $mlReport['detailed_insights']['performance_trends']['consistency_trend']['direction']
                ],
                'critical_alerts' => [
                    'efficiency_decline' => $mlReport['detailed_insights']['comparison_analysis']['efficiency_change']['efficiency_improvement'] < -100,
                    'productivity_decline' => $mlReport['detailed_insights']['performance_trends']['productivity_trend']['direction'] === 'decreasing',
                    'anomalies_detected' => count($mlReport['detailed_insights']['anomaly_detection']) > 0
                ]
            ],
            'detailed_analysis' => [
                'year_over_year_comparison' => $mlReport['detailed_insights']['comparison_analysis'],
                'trend_analysis' => $mlReport['detailed_insights']['performance_trends'],
                'seasonal_insights' => $mlReport['detailed_insights']['seasonal_patterns'],
                'predictions' => $mlReport['detailed_insights']['predictive_analysis']
            ],
            'actionable_insights' => [
                'top_recommendations' => $mlReport['detailed_insights']['recommendations'],
                'priority_actions' => $this->generatePriorityActions($mlReport),
                'monitoring_kpis' => $this->generateMonitoringKPIs($baseline2024, $ytd2025)
            ],
            'data_quality_assessment' => [
                'baseline_quality' => $baseline2024['analysis']['data_quality'],
                'ytd_quality' => $ytd2025['analysis']['data_quality'],
                'overall_score' => $this->calculateOverallDataQuality($baseline2024, $ytd2025)
            ]
        ];
        
        // Save summary report
        $summaryPath = $this->workDir . '/comprehensive_summary.json';
        file_put_contents($summaryPath, json_encode($summary, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        $this->log("Comprehensive summary saved to: comprehensive_summary.json");
    }
    
    /**
     * Generate priority actions
     */
    private function generatePriorityActions($mlReport) {
        $actions = [];
        
        // High priority actions based on analysis
        if (isset($mlReport['detailed_insights']['comparison_analysis']['efficiency_change']['efficiency_improvement'])) {
            $efficiencyChange = $mlReport['detailed_insights']['comparison_analysis']['efficiency_change']['efficiency_improvement'];
            
            if ($efficiencyChange < -100) {
                $actions[] = [
                    'priority' => 'CRITICAL',
                    'action' => 'Immediate maintenance process review required',
                    'description' => 'Efficiency has declined significantly. Implement emergency maintenance protocol.',
                    'timeline' => 'Within 24 hours',
                    'owner' => 'Maintenance Team Lead'
                ];
            }
        }
        
        // Productivity decline action
        if (isset($mlReport['detailed_insights']['performance_trends']['productivity_trend']['direction'])) {
            if ($mlReport['detailed_insights']['performance_trends']['productivity_trend']['direction'] === 'decreasing') {
                $actions[] = [
                    'priority' => 'HIGH',
                    'action' => 'Productivity analysis and optimization',
                    'description' => 'Analyze capacity utilization and implement improvement measures.',
                    'timeline' => 'Within 1 week',
                    'owner' => 'Operations Manager'
                ];
            }
        }
        
        return $actions;
    }
    
    /**
     * Generate monitoring KPIs
     */
    private function generateMonitoringKPIs($baseline2024, $ytd2025) {
        return [
            'primary_kpis' => [
                [
                    'name' => 'Monthly WO Target',
                    'current_avg' => $ytd2025['aggregated_metrics']['avg_wo_per_month'],
                    'target' => $baseline2024['aggregated_metrics']['avg_wo_per_month'],
                    'status' => $ytd2025['aggregated_metrics']['avg_wo_per_month'] >= $baseline2024['aggregated_metrics']['avg_wo_per_month'] ? 'on_track' : 'below_target'
                ],
                [
                    'name' => 'DT per DTC Efficiency',
                    'current' => $ytd2025['analysis']['avg_dt_per_dtc'],
                    'target' => $baseline2024['analysis']['avg_dt_per_dtc'],
                    'status' => $ytd2025['analysis']['avg_dt_per_dtc'] <= $baseline2024['analysis']['avg_dt_per_dtc'] ? 'on_track' : 'needs_attention'
                ]
            ],
            'secondary_kpis' => [
                [
                    'name' => 'Process Consistency',
                    'current' => $ytd2025['analysis']['performance_indicators']['consistency_score'],
                    'target' => 85,
                    'status' => $ytd2025['analysis']['performance_indicators']['consistency_score'] >= 85 ? 'excellent' : 'good'
                ]
            ]
        ];
    }
    
    /**
     * Calculate overall data quality score
     */
    private function calculateOverallDataQuality($baseline2024, $ytd2025) {
        $baseline_avg = ($baseline2024['analysis']['data_quality']['completeness'] + 
                        $baseline2024['analysis']['data_quality']['consistency'] + 
                        $baseline2024['analysis']['data_quality']['validity']) / 3;
        
        $ytd_avg = ($ytd2025['analysis']['data_quality']['completeness'] + 
                   $ytd2025['analysis']['data_quality']['consistency'] + 
                   $ytd2025['analysis']['data_quality']['validity']) / 3;
        
        return [
            'baseline_2024' => round($baseline_avg, 2),
            'ytd_2025' => round($ytd_avg, 2),
            'overall_trend' => $ytd_avg >= $baseline_avg ? 'improving' : 'declining'
        ];
    }
    
    /**
     * Update dashboard with latest data
     */
    private function updateDashboardData() {
        // Load latest data
        $ytd2025 = $this->loadJsonFile('ytd_2025.json');
        $mlReport = $this->loadJsonFile('ml_analytics_report.json');
        
        if (!$ytd2025 || !$mlReport) {
            throw new Exception("Required data files not found for dashboard update");
        }
        
        // Generate JavaScript data file
        $jsData = [
            'lastUpdate' => date('Y-m-d H:i:s'),
            'metrics' => [
                'totalWO' => $ytd2025['analysis']['total_wo'],
                'totalDTC' => $ytd2025['analysis']['total_dtc'],
                'avgDT' => $ytd2025['analysis']['avg_dt_per_dtc'],
                'consistency' => $ytd2025['analysis']['performance_indicators']['consistency_score'],
                'completeness' => $ytd2025['metadata']['data_completeness'],
                'forecast' => $mlReport['detailed_insights']['predictive_analysis']['year_end_2025_forecast']['forecast_total_wo']
            ],
            'trends' => [
                'woChange' => $mlReport['detailed_insights']['comparison_analysis']['wo_change']['change_percent'],
                'dtcChange' => $mlReport['detailed_insights']['comparison_analysis']['dtc_change']['change_percent'],
                'efficiencyChange' => $mlReport['detailed_insights']['comparison_analysis']['efficiency_change']['efficiency_improvement']
            ],
            'monthlyData' => $this->extractMonthlyDataForChart($ytd2025)
        ];
        
        // Save as JavaScript file
        $jsContent = "// Auto-generated dashboard data\n";
        $jsContent .= "const dashboardData = " . json_encode($jsData, JSON_PRETTY_PRINT) . ";\n";
        $jsContent .= "console.log('Dashboard data loaded:', dashboardData.lastUpdate);\n";
        
        file_put_contents($this->workDir . '/dashboard_data.js', $jsContent);
        
        $this->log("Dashboard data updated: dashboard_data.js");
    }
    
    /**
     * Extract monthly data for charts
     */
    private function extractMonthlyDataForChart($ytd2025) {
        $monthlyData = [];
        
        foreach ($ytd2025['monthly_data'] as $month => $data) {
            if (isset($data['summary'])) {
                $monthlyData[] = [
                    'month' => $month,
                    'monthName' => $data['month_name'],
                    'wo' => $data['summary']['total_wo'],
                    'dtc' => $data['summary']['total_dtc'],
                    'efficiency' => $data['summary']['avg_dt_per_dtc']
                ];
            }
        }
        
        return $monthlyData;
    }
    
    /**
     * Load JSON file
     */
    private function loadJsonFile($filename) {
        $filepath = $this->workDir . '/' . $filename;
        
        if (!file_exists($filepath)) {
            return null;
        }
        
        $content = file_get_contents($filepath);
        return json_decode($content, true);
    }
    
    /**
     * Log message to file and console
     */
    private function log($message) {
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[$timestamp] $message\n";
        
        // Append to log file
        file_put_contents($this->logFile, $logMessage, FILE_APPEND | LOCK_EX);
        
        // Echo to console
        echo $logMessage;
    }
    
    /**
     * Check system requirements
     */
    public function checkRequirements() {
        $this->log("Checking system requirements...");
        
        $requirements = [
            'PHP version >= 7.0' => version_compare(PHP_VERSION, '7.0.0', '>='),
            'JSON extension' => extension_loaded('json'),
            'File write permissions' => is_writable($this->workDir),
            'JSON output directory' => is_dir($this->workDir . '/json_output')
        ];
        
        $allOk = true;
        foreach ($requirements as $requirement => $status) {
            $statusText = $status ? '✓ OK' : '❌ FAIL';
            $this->log("$requirement: $statusText");
            if (!$status) $allOk = false;
        }
        
        if (!$allOk) {
            throw new Exception("System requirements not met");
        }
        
        $this->log("All system requirements satisfied");
        return true;
    }
}

// Command line interface
if (php_sapi_name() === 'cli' || isset($_GET['run'])) {
    try {
        $analytics = new MTCAutomatedAnalytics();
        
        // Check if requirements are met
        $analytics->checkRequirements();
        
        // Run full analysis
        $analytics->runFullAnalysis();
        
    } catch (Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
        exit(1);
    }
} else {
    echo "MTC Automated Analytics Runner\n";
    echo "Usage: php run_analytics.php\n";
    echo "Or visit: ?run=1 via web browser\n";
}
?>