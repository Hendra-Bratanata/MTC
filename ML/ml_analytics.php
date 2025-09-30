<?php
/**
 * ML Analysis Script for MTC Data
 * Performs advanced analytics, predictions, and insights generation
 */

class MTCAnalytics {
    private $dataDir;
    
    public function __construct() {
        $this->dataDir = __DIR__;
    }
    
    /**
     * Main analysis function
     */
    public function performAnalysis() {
        echo "Starting ML Analytics for MTC Data...\n";
        echo str_repeat("=", 60) . "\n";
        
        // Load baseline and YTD data
        $baseline2024 = $this->loadJsonFile('baseline_2024.json');
        $ytd2025 = $this->loadJsonFile('ytd_2025.json');
        
        if (!$baseline2024 || !$ytd2025) {
            echo "Error: Could not load required data files\n";
            return;
        }
        
        // Perform various analyses
        $insights = [
            'comparison_analysis' => $this->compareYearOverYear($baseline2024, $ytd2025),
            'performance_trends' => $this->analyzePerfomanceTrends($baseline2024, $ytd2025),
            'seasonal_patterns' => $this->analyzeSeasonalPatterns($baseline2024, $ytd2025),
            'predictive_analysis' => $this->generatePredictions($baseline2024, $ytd2025),
            'efficiency_analysis' => $this->analyzeEfficiency($baseline2024, $ytd2025),
            'anomaly_detection' => $this->detectAnomalies($baseline2024, $ytd2025),
            'recommendations' => $this->generateRecommendations($baseline2024, $ytd2025)
        ];
        
        // Generate comprehensive report
        $report = [
            'metadata' => [
                'analysis_date' => date('Y-m-d H:i:s'),
                'analyst' => 'MTC ML Analytics Engine',
                'data_sources' => ['baseline_2024.json', 'ytd_2025.json'],
                'analysis_type' => 'comprehensive_ml_analytics'
            ],
            'executive_summary' => $this->generateExecutiveSummary($insights),
            'detailed_insights' => $insights,
            'visualizations' => $this->generateVisualizationData($baseline2024, $ytd2025)
        ];
        
        // Save report
        $reportPath = $this->dataDir . '/ml_analytics_report.json';
        file_put_contents($reportPath, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        echo "✓ ML Analytics completed!\n";
        echo "✓ Report saved to: ml_analytics_report.json\n";
        
        // Display summary
        $this->displaySummary($insights);
    }
    
    /**
     * Load JSON file
     */
    private function loadJsonFile($filename) {
        $filepath = $this->dataDir . '/' . $filename;
        if (!file_exists($filepath)) {
            echo "Warning: File not found: $filename\n";
            return null;
        }
        
        $content = file_get_contents($filepath);
        return json_decode($content, true);
    }
    
    /**
     * Compare year over year performance
     */
    private function compareYearOverYear($baseline2024, $ytd2025) {
        // Normalize YTD data to compare equivalent months
        $months2025 = count($ytd2025['metadata']['files_processed']);
        
        // Get equivalent months from 2024
        $baseline2024Months = array_slice($baseline2024['monthly_data'], 0, $months2025, true);
        
        $totalWO2024 = 0;
        $totalDTC2024 = 0;
        $totalDT2024 = 0;
        
        foreach ($baseline2024Months as $monthData) {
            if (isset($monthData['summary'])) {
                $totalWO2024 += $monthData['summary']['total_wo'];
                $totalDTC2024 += $monthData['summary']['total_dtc'];
                $totalDT2024 += $monthData['summary']['total_dt'];
            }
        }
        
        $analysis = [
            'period_comparison' => "Jan-" . date('M', mktime(0, 0, 0, $months2025, 1)),
            'wo_change' => [
                '2024' => $totalWO2024,
                '2025' => $ytd2025['analysis']['total_wo'],
                'change' => $ytd2025['analysis']['total_wo'] - $totalWO2024,
                'change_percent' => $totalWO2024 > 0 ? round((($ytd2025['analysis']['total_wo'] - $totalWO2024) / $totalWO2024) * 100, 2) : 0
            ],
            'dtc_change' => [
                '2024' => $totalDTC2024,
                '2025' => $ytd2025['analysis']['total_dtc'],
                'change' => $ytd2025['analysis']['total_dtc'] - $totalDTC2024,
                'change_percent' => $totalDTC2024 > 0 ? round((($ytd2025['analysis']['total_dtc'] - $totalDTC2024) / $totalDTC2024) * 100, 2) : 0
            ],
            'efficiency_change' => [
                '2024_avg_dt_per_dtc' => $totalDTC2024 > 0 ? round($totalDT2024 / $totalDTC2024, 2) : 0,
                '2025_avg_dt_per_dtc' => $ytd2025['analysis']['avg_dt_per_dtc'],
                'efficiency_improvement' => null
            ]
        ];
        
        $analysis['efficiency_change']['efficiency_improvement'] = 
            $analysis['efficiency_change']['2024_avg_dt_per_dtc'] > 0 ? 
            round((($analysis['efficiency_change']['2024_avg_dt_per_dtc'] - $analysis['efficiency_change']['2025_avg_dt_per_dtc']) / $analysis['efficiency_change']['2024_avg_dt_per_dtc']) * 100, 2) : 0;
        
        return $analysis;
    }
    
    /**
     * Analyze performance trends
     */
    private function analyzePerfomanceTrends($baseline2024, $ytd2025) {
        $trends = [
            'productivity_trend' => $this->calculateProductivityTrend($baseline2024, $ytd2025),
            'quality_trend' => $this->calculateQualityTrend($baseline2024, $ytd2025),
            'consistency_trend' => $this->calculateConsistencyTrend($baseline2024, $ytd2025)
        ];
        
        return $trends;
    }
    
    /**
     * Calculate productivity trend
     */
    private function calculateProductivityTrend($baseline2024, $ytd2025) {
        $trend = [
            'direction' => 'stable',
            'strength' => 'moderate',
            'confidence' => 'medium'
        ];
        
        // Compare average WO per month
        $avg2024 = $baseline2024['aggregated_metrics']['avg_wo_per_month'];
        $avg2025 = $ytd2025['aggregated_metrics']['avg_wo_per_month'];
        
        $changePercent = $avg2024 > 0 ? (($avg2025 - $avg2024) / $avg2024) * 100 : 0;
        
        if ($changePercent > 10) {
            $trend['direction'] = 'increasing';
            $trend['strength'] = $changePercent > 25 ? 'strong' : 'moderate';
        } elseif ($changePercent < -10) {
            $trend['direction'] = 'decreasing';
            $trend['strength'] = $changePercent < -25 ? 'strong' : 'moderate';
        }
        
        $trend['change_percent'] = round($changePercent, 2);
        $trend['avg_2024'] = $avg2024;
        $trend['avg_2025'] = $avg2025;
        
        return $trend;
    }
    
    /**
     * Calculate quality trend
     */
    private function calculateQualityTrend($baseline2024, $ytd2025) {
        // Quality measured by DT per DTC ratio (lower is better)
        $quality2024 = $baseline2024['analysis']['avg_dt_per_dtc'];
        $quality2025 = $ytd2025['analysis']['avg_dt_per_dtc'];
        
        $improvement = $quality2024 > 0 ? (($quality2024 - $quality2025) / $quality2024) * 100 : 0;
        
        $trend = [
            'direction' => 'stable',
            'improvement_percent' => round($improvement, 2),
            'quality_2024' => $quality2024,
            'quality_2025' => $quality2025
        ];
        
        if ($improvement > 5) {
            $trend['direction'] = 'improving';
        } elseif ($improvement < -5) {
            $trend['direction'] = 'declining';
        }
        
        return $trend;
    }
    
    /**
     * Calculate consistency trend
     */
    private function calculateConsistencyTrend($baseline2024, $ytd2025) {
        $consistency2024 = $baseline2024['analysis']['performance_indicators']['consistency_score'];
        $consistency2025 = $ytd2025['analysis']['performance_indicators']['consistency_score'];
        
        $change = $consistency2025 - $consistency2024;
        
        return [
            'direction' => $change > 5 ? 'improving' : ($change < -5 ? 'declining' : 'stable'),
            'change' => round($change, 2),
            'consistency_2024' => $consistency2024,
            'consistency_2025' => $consistency2025
        ];
    }
    
    /**
     * Analyze seasonal patterns
     */
    private function analyzeSeasonalPatterns($baseline2024, $ytd2025) {
        $seasonalData = [
            'monthly_patterns' => [],
            'seasonal_insights' => []
        ];
        
        // Define seasons
        $seasons = [
            'Q1' => [1, 2, 3],
            'Q2' => [4, 5, 6],
            'Q3' => [7, 8, 9],
            'Q4' => [10, 11, 12]
        ];
        
        // Analyze 2024 monthly patterns
        foreach ($baseline2024['monthly_data'] as $month => $data) {
            if (isset($data['summary'])) {
                $seasonalData['monthly_patterns'][$month] = [
                    'month' => $month,
                    'month_name' => $data['month_name'],
                    'wo_count' => $data['summary']['total_wo'],
                    'efficiency' => $data['summary']['avg_dt_per_dtc'],
                    'year' => 2024
                ];
            }
        }
        
        // Analyze seasonal trends
        foreach ($seasons as $quarter => $months) {
            $quarterData = array_filter($seasonalData['monthly_patterns'], function($item) use ($months) {
                return in_array($item['month'], $months);
            });
            
            if (!empty($quarterData)) {
                $totalWO = array_sum(array_column($quarterData, 'wo_count'));
                $avgEfficiency = array_sum(array_column($quarterData, 'efficiency')) / count($quarterData);
                
                $seasonalData['seasonal_insights'][$quarter] = [
                    'total_wo' => $totalWO,
                    'avg_efficiency' => round($avgEfficiency, 2),
                    'months_included' => count($quarterData)
                ];
            }
        }
        
        return $seasonalData;
    }
    
    /**
     * Generate predictions
     */
    private function generatePredictions($baseline2024, $ytd2025) {
        $predictions = [
            'year_end_2025_forecast' => $this->forecastYearEnd2025($ytd2025),
            'trend_extrapolation' => $this->extrapolateTrends($baseline2024, $ytd2025),
            'confidence_intervals' => $this->calculateConfidenceIntervals($ytd2025)
        ];
        
        return $predictions;
    }
    
    /**
     * Forecast year-end 2025
     */
    private function forecastYearEnd2025($ytd2025) {
        $currentMonths = count($ytd2025['metadata']['files_processed']);
        $remainingMonths = 12 - $currentMonths;
        
        $avgWOPerMonth = $ytd2025['aggregated_metrics']['avg_wo_per_month'];
        $avgDTCPerMonth = $ytd2025['aggregated_metrics']['avg_dtc_per_month'];
        
        $forecastWO = $ytd2025['analysis']['total_wo'] + ($avgWOPerMonth * $remainingMonths);
        $forecastDTC = $ytd2025['analysis']['total_dtc'] + ($avgDTCPerMonth * $remainingMonths);
        
        return [
            'current_months' => $currentMonths,
            'remaining_months' => $remainingMonths,
            'forecast_total_wo' => round($forecastWO),
            'forecast_total_dtc' => round($forecastDTC),
            'forecast_method' => 'linear_extrapolation',
            'assumptions' => [
                'avg_wo_per_month' => $avgWOPerMonth,
                'avg_dtc_per_month' => $avgDTCPerMonth
            ]
        ];
    }
    
    /**
     * Extrapolate trends
     */
    private function extrapolateTrends($baseline2024, $ytd2025) {
        // Simple linear trend analysis
        $monthlyWO2025 = [];
        foreach ($ytd2025['monthly_data'] as $data) {
            if (isset($data['summary'])) {
                $monthlyWO2025[] = $data['summary']['total_wo'];
            }
        }
        
        if (count($monthlyWO2025) >= 3) {
            $trend = $this->calculateLinearTrend($monthlyWO2025);
            return [
                'wo_monthly_trend' => $trend,
                'trend_direction' => $trend > 0 ? 'increasing' : ($trend < 0 ? 'decreasing' : 'stable'),
                'trend_strength' => abs($trend)
            ];
        }
        
        return ['insufficient_data' => true];
    }
    
    /**
     * Calculate linear trend
     */
    private function calculateLinearTrend($values) {
        $n = count($values);
        if ($n < 2) return 0;
        
        $sumX = $n * ($n + 1) / 2;
        $sumY = array_sum($values);
        $sumXY = 0;
        $sumXX = 0;
        
        for ($i = 0; $i < $n; $i++) {
            $x = $i + 1;
            $y = $values[$i];
            $sumXY += $x * $y;
            $sumXX += $x * $x;
        }
        
        $slope = ($n * $sumXY - $sumX * $sumY) / ($n * $sumXX - $sumX * $sumX);
        return round($slope, 2);
    }
    
    /**
     * Calculate confidence intervals
     */
    private function calculateConfidenceIntervals($ytd2025) {
        $woStats = $ytd2025['analysis']['statistics']['wo_stats'];
        
        // Simple confidence interval calculation (assuming normal distribution)
        $margin = 1.96 * $woStats['std_dev'] / sqrt($woStats['count']);
        
        return [
            'wo_confidence_95' => [
                'lower' => round($woStats['mean'] - $margin, 2),
                'upper' => round($woStats['mean'] + $margin, 2),
                'mean' => $woStats['mean']
            ]
        ];
    }
    
    /**
     * Analyze efficiency
     */
    private function analyzeEfficiency($baseline2024, $ytd2025) {
        return [
            'efficiency_comparison' => [
                '2024_avg_dt_per_dtc' => $baseline2024['analysis']['avg_dt_per_dtc'],
                '2025_avg_dt_per_dtc' => $ytd2025['analysis']['avg_dt_per_dtc'],
                'efficiency_change_percent' => $baseline2024['analysis']['avg_dt_per_dtc'] > 0 ? 
                    round((($baseline2024['analysis']['avg_dt_per_dtc'] - $ytd2025['analysis']['avg_dt_per_dtc']) / $baseline2024['analysis']['avg_dt_per_dtc']) * 100, 2) : 0
            ],
            'efficiency_ranking' => $this->rankEfficiencyByMonth($baseline2024, $ytd2025)
        ];
    }
    
    /**
     * Rank efficiency by month
     */
    private function rankEfficiencyByMonth($baseline2024, $ytd2025) {
        $allMonths = [];
        
        // Add 2024 data
        foreach ($baseline2024['monthly_data'] as $data) {
            if (isset($data['summary'])) {
                $allMonths[] = [
                    'month' => $data['month_name'],
                    'year' => 2024,
                    'efficiency' => $data['summary']['avg_dt_per_dtc']
                ];
            }
        }
        
        // Add 2025 data
        foreach ($ytd2025['monthly_data'] as $data) {
            if (isset($data['summary'])) {
                $allMonths[] = [
                    'month' => $data['month_name'],
                    'year' => 2025,
                    'efficiency' => $data['summary']['avg_dt_per_dtc']
                ];
            }
        }
        
        // Sort by efficiency (lower is better)
        usort($allMonths, function($a, $b) {
            return $a['efficiency'] <=> $b['efficiency'];
        });
        
        return array_slice($allMonths, 0, 10); // Top 10 most efficient months
    }
    
    /**
     * Detect anomalies
     */
    private function detectAnomalies($baseline2024, $ytd2025) {
        $anomalies = [];
        
        // Detect WO anomalies in 2025
        $woStats = $ytd2025['analysis']['statistics']['wo_stats'];
        $threshold = $woStats['mean'] + (2 * $woStats['std_dev']);
        
        foreach ($ytd2025['monthly_data'] as $data) {
            if (isset($data['summary']) && $data['summary']['total_wo'] > $threshold) {
                $anomalies[] = [
                    'type' => 'high_wo_volume',
                    'month' => $data['month_name'],
                    'year' => 2025,
                    'value' => $data['summary']['total_wo'],
                    'threshold' => round($threshold, 2),
                    'severity' => 'moderate'
                ];
            }
        }
        
        return $anomalies;
    }
    
    /**
     * Generate recommendations
     */
    private function generateRecommendations($baseline2024, $ytd2025) {
        $recommendations = [];
        
        // Efficiency recommendation
        if ($ytd2025['analysis']['avg_dt_per_dtc'] > $baseline2024['analysis']['avg_dt_per_dtc']) {
            $recommendations[] = [
                'category' => 'efficiency',
                'priority' => 'high',
                'recommendation' => 'Investigate increased downtime per DTC in 2025. Consider preventive maintenance optimization.',
                'metrics' => [
                    '2024_avg' => $baseline2024['analysis']['avg_dt_per_dtc'],
                    '2025_avg' => $ytd2025['analysis']['avg_dt_per_dtc']
                ]
            ];
        }
        
        // Productivity recommendation
        $prodChange = $ytd2025['aggregated_metrics']['avg_wo_per_month'] - $baseline2024['aggregated_metrics']['avg_wo_per_month'];
        if ($prodChange < 0) {
            $recommendations[] = [
                'category' => 'productivity',
                'priority' => 'medium',
                'recommendation' => 'Monthly WO average has decreased. Review capacity utilization and demand patterns.',
                'metrics' => [
                    'change' => round($prodChange, 2)
                ]
            ];
        }
        
        return $recommendations;
    }
    
    /**
     * Generate executive summary
     */
    private function generateExecutiveSummary($insights) {
        return [
            'key_findings' => [
                'Overall productivity trend: ' . $insights['performance_trends']['productivity_trend']['direction'],
                'Quality trend: ' . $insights['performance_trends']['quality_trend']['direction'],
                'Year-over-year WO change: ' . $insights['comparison_analysis']['wo_change']['change_percent'] . '%'
            ],
            'critical_metrics' => [
                'ytd_2025_total_wo' => $insights['comparison_analysis']['wo_change']['2025'],
                'efficiency_change' => $insights['comparison_analysis']['efficiency_change']['efficiency_improvement'] . '%',
                'anomalies_detected' => count($insights['anomaly_detection'])
            ],
            'top_recommendations' => array_slice($insights['recommendations'], 0, 3)
        ];
    }
    
    /**
     * Generate visualization data
     */
    private function generateVisualizationData($baseline2024, $ytd2025) {
        return [
            'monthly_wo_chart' => $this->prepareMonthlyWOChart($baseline2024, $ytd2025),
            'efficiency_trend_chart' => $this->prepareEfficiencyChart($baseline2024, $ytd2025),
            'comparison_dashboard' => $this->prepareComparisonData($baseline2024, $ytd2025)
        ];
    }
    
    private function prepareMonthlyWOChart($baseline2024, $ytd2025) {
        $chartData = [];
        
        // 2024 data
        foreach ($baseline2024['monthly_data'] as $data) {
            if (isset($data['summary'])) {
                $chartData[] = [
                    'month' => $data['month_number'],
                    'month_name' => $data['month_name'],
                    'year' => 2024,
                    'wo_count' => $data['summary']['total_wo']
                ];
            }
        }
        
        // 2025 data
        foreach ($ytd2025['monthly_data'] as $data) {
            if (isset($data['summary'])) {
                $chartData[] = [
                    'month' => $data['month_number'],
                    'month_name' => $data['month_name'],
                    'year' => 2025,
                    'wo_count' => $data['summary']['total_wo']
                ];
            }
        }
        
        return $chartData;
    }
    
    private function prepareEfficiencyChart($baseline2024, $ytd2025) {
        $chartData = [];
        
        // 2024 data
        foreach ($baseline2024['monthly_data'] as $data) {
            if (isset($data['summary'])) {
                $chartData[] = [
                    'month' => $data['month_number'],
                    'month_name' => $data['month_name'],
                    'year' => 2024,
                    'efficiency' => $data['summary']['avg_dt_per_dtc']
                ];
            }
        }
        
        // 2025 data
        foreach ($ytd2025['monthly_data'] as $data) {
            if (isset($data['summary'])) {
                $chartData[] = [
                    'month' => $data['month_number'],
                    'month_name' => $data['month_name'],
                    'year' => 2025,
                    'efficiency' => $data['summary']['avg_dt_per_dtc']
                ];
            }
        }
        
        return $chartData;
    }
    
    private function prepareComparisonData($baseline2024, $ytd2025) {
        return [
            'total_wo' => [
                '2024' => $baseline2024['analysis']['total_wo'],
                '2025_ytd' => $ytd2025['analysis']['total_wo']
            ],
            'efficiency' => [
                '2024' => $baseline2024['analysis']['avg_dt_per_dtc'],
                '2025_ytd' => $ytd2025['analysis']['avg_dt_per_dtc']
            ],
            'consistency' => [
                '2024' => $baseline2024['analysis']['performance_indicators']['consistency_score'],
                '2025_ytd' => $ytd2025['analysis']['performance_indicators']['consistency_score']
            ]
        ];
    }
    
    /**
     * Display summary to console
     */
    private function displaySummary($insights) {
        echo "\n" . str_repeat("=", 60) . "\n";
        echo "ML ANALYTICS SUMMARY\n";
        echo str_repeat("=", 60) . "\n";
        
        echo "YEAR-OVER-YEAR COMPARISON:\n";
        echo "- WO Change: " . $insights['comparison_analysis']['wo_change']['change_percent'] . "%\n";
        echo "- DTC Change: " . $insights['comparison_analysis']['dtc_change']['change_percent'] . "%\n";
        echo "- Efficiency Change: " . $insights['comparison_analysis']['efficiency_change']['efficiency_improvement'] . "%\n\n";
        
        echo "PERFORMANCE TRENDS:\n";
        echo "- Productivity: " . $insights['performance_trends']['productivity_trend']['direction'] . "\n";
        echo "- Quality: " . $insights['performance_trends']['quality_trend']['direction'] . "\n";
        echo "- Consistency: " . $insights['performance_trends']['consistency_trend']['direction'] . "\n\n";
        
        echo "PREDICTIONS:\n";
        echo "- Forecast Total WO 2025: " . $insights['predictive_analysis']['year_end_2025_forecast']['forecast_total_wo'] . "\n";
        echo "- Forecast Total DTC 2025: " . $insights['predictive_analysis']['year_end_2025_forecast']['forecast_total_dtc'] . "\n\n";
        
        echo "ANOMALIES DETECTED: " . count($insights['anomaly_detection']) . "\n";
        echo "RECOMMENDATIONS: " . count($insights['recommendations']) . "\n\n";
        
        echo "✓ Detailed report saved to: ml_analytics_report.json\n";
    }
}

// Run the ML analytics
try {
    $analytics = new MTCAnalytics();
    $analytics->performAnalysis();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>