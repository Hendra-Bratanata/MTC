<?php
/**
 * Improved Script to rekap JSON files and generate baseline or YTD data
 * - If a year has 12 months of data: generate baseline.json
 * - If a year has less than 12 months: generate ytd.json
 * - Enhanced with ML-style analysis and better data aggregation
 */

class JsonRekapImproved {
    private $jsonDir;
    private $outputDir;
    
    public function __construct() {
        $this->jsonDir = __DIR__ . '/json_output';
        $this->outputDir = __DIR__;
    }
    
    /**
     * Main function to process all JSON files
     */
    public function process() {
        echo "Starting Enhanced JSON rekap process...\n";
        echo str_repeat("=", 50) . "\n";
        
        // Get all JSON files
        $jsonFiles = $this->getJsonFiles();
        echo "Found " . count($jsonFiles) . " JSON files\n";
        
        // Group files by year
        $yearlyData = $this->groupFilesByYear($jsonFiles);
        echo "Found data for " . count($yearlyData) . " years: " . implode(", ", array_keys($yearlyData)) . "\n\n";
        
        // Process each year
        foreach ($yearlyData as $year => $files) {
            echo "Processing year $year with " . count($files) . " files...\n";
            $this->processYear($year, $files);
            echo str_repeat("-", 30) . "\n";
        }
        
        echo "Process completed successfully!\n";
    }
    
    /**
     * Get all JSON files from the json_output directory
     */
    private function getJsonFiles() {
        $files = [];
        
        if (!is_dir($this->jsonDir)) {
            throw new Exception("JSON output directory not found: " . $this->jsonDir);
        }
        
        $dirContents = scandir($this->jsonDir);
        
        foreach ($dirContents as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === 'json') {
                $files[] = $file;
            }
        }
        
        return $files;
    }
    
    /**
     * Group files by year based on filename pattern
     */
    private function groupFilesByYear($files) {
        $yearlyData = [];
        
        foreach ($files as $file) {
            // Extract year from filename using regex
            if (preg_match('/MTC_(\d{4})_\d+_WO_Mesin_\w+\.json/', $file, $matches)) {
                $year = $matches[1];
                
                if (!isset($yearlyData[$year])) {
                    $yearlyData[$year] = [];
                }
                
                $yearlyData[$year][] = $file;
            }
        }
        
        // Sort files within each year by month number
        foreach ($yearlyData as $year => &$files) {
            usort($files, function($a, $b) {
                $monthA = $this->extractMonthNumber($a);
                $monthB = $this->extractMonthNumber($b);
                return $monthA <=> $monthB;
            });
        }
        
        return $yearlyData;
    }
    
    /**
     * Extract month number from filename
     */
    private function extractMonthNumber($filename) {
        if (preg_match('/MTC_\d{4}_(\d+)_WO_Mesin_\w+\.json/', $filename, $matches)) {
            return (int)$matches[1];
        }
        return 0;
    }
    
    /**
     * Process files for a specific year
     */
    private function processYear($year, $files) {
        $monthCount = count($files);
        
        // Read and merge all JSON data for this year
        $aggregatedData = $this->aggregateJsonData($files);
        
        // Perform advanced analysis
        $analysis = $this->performAdvancedAnalysis($aggregatedData, $files);
        
        // Add comprehensive metadata
        $outputData = [
            'metadata' => [
                'year' => (int)$year,
                'total_months' => $monthCount,
                'files_processed' => $files,
                'generated_at' => date('Y-m-d H:i:s'),
                'type' => $monthCount === 12 ? 'baseline' : 'ytd',
                'data_completeness' => round(($monthCount / 12) * 100, 2) . '%',
                'missing_months' => $monthCount < 12 ? $this->getMissingMonths($files, $year) : []
            ],
            'analysis' => $analysis,
            'monthly_data' => $aggregatedData['monthly_breakdown'],
            'aggregated_metrics' => $aggregatedData['aggregated_metrics'],
            'raw_data' => $aggregatedData['raw_data']
        ];
        
        // Generate output filename
        $outputFilename = $monthCount === 12 ? 'baseline_' . $year . '.json' : 'ytd_' . $year . '.json';
        $outputPath = $this->outputDir . '/' . $outputFilename;
        
        // Write output file
        file_put_contents($outputPath, json_encode($outputData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        echo "✓ Generated {$outputFilename}\n";
        echo "  - Type: " . ($monthCount === 12 ? 'BASELINE' : 'YTD') . "\n";
        echo "  - Months: {$monthCount}/12 (" . round(($monthCount/12)*100, 1) . "%)\n";
        echo "  - Total WO: " . $analysis['total_wo'] . "\n";
        echo "  - Total DTC: " . $analysis['total_dtc'] . "\n";
        echo "  - Avg DT per DTC: " . $analysis['avg_dt_per_dtc'] . "\n";
    }
    
    /**
     * Get missing months for incomplete years
     */
    private function getMissingMonths($files, $year) {
        $existingMonths = [];
        foreach ($files as $file) {
            $month = $this->extractMonthNumber($file);
            $existingMonths[] = $month;
        }
        
        $allMonths = range(1, 12);
        $missingMonths = array_diff($allMonths, $existingMonths);
        
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        $missing = [];
        foreach ($missingMonths as $month) {
            $missing[] = [
                'month_number' => $month,
                'month_name' => $monthNames[$month]
            ];
        }
        
        return $missing;
    }
    
    /**
     * Aggregate data from multiple JSON files with proper structure
     */
    private function aggregateJsonData($files) {
        $monthlyBreakdown = [];
        $aggregatedMetrics = [
            'total_wo' => 0,
            'total_dtc' => 0,
            'total_dt' => 0,
            'total_sheets' => 0,
            'total_rows' => 0
        ];
        $rawData = [];
        
        foreach ($files as $file) {
            $filePath = $this->jsonDir . '/' . $file;
            
            if (!file_exists($filePath)) {
                echo "Warning: File not found: {$file}\n";
                continue;
            }
            
            $fileContent = file_get_contents($filePath);
            $jsonData = json_decode($fileContent, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                echo "Warning: Invalid JSON in file: {$file}\n";
                continue;
            }
            
            // Extract month info
            $monthNum = $this->extractMonthNumber($file);
            $monthNames = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            
            // Process monthly breakdown
            $monthlyData = [
                'month_number' => $monthNum,
                'month_name' => $monthNames[$monthNum] ?? 'Unknown',
                'source_file' => $file,
                'metadata' => $jsonData['metadata'] ?? [],
                'summary' => []
            ];
            
            // Aggregate metrics from metadata
            if (isset($jsonData['metadata'])) {
                $meta = $jsonData['metadata'];
                $aggregatedMetrics['total_wo'] += $meta['total_wo'] ?? 0;
                $aggregatedMetrics['total_dtc'] += $meta['total_dtc'] ?? 0;
                $aggregatedMetrics['total_dt'] += $meta['total_dt'] ?? 0;
                $aggregatedMetrics['total_sheets'] += $meta['total_sheets'] ?? 0;
                $aggregatedMetrics['total_rows'] += $meta['total_rows'] ?? 0;
                
                $monthlyData['summary'] = [
                    'total_wo' => $meta['total_wo'] ?? 0,
                    'total_dtc' => $meta['total_dtc'] ?? 0,
                    'total_dt' => $meta['total_dt'] ?? 0,
                    'total_sheets' => $meta['total_sheets'] ?? 0,
                    'total_rows' => $meta['total_rows'] ?? 0,
                    'avg_dt_per_dtc' => $meta['avg_dt_per_dtc'] ?? 0
                ];
            }
            
            $monthlyBreakdown[$monthNum] = $monthlyData;
            
            // Store raw data with source reference
            $rawData[$file] = $jsonData;
        }
        
        // Calculate additional aggregated metrics
        $aggregatedMetrics['avg_dt_per_dtc'] = $aggregatedMetrics['total_dtc'] > 0 
            ? round($aggregatedMetrics['total_dt'] / $aggregatedMetrics['total_dtc'], 2) 
            : 0;
        $aggregatedMetrics['avg_wo_per_month'] = count($files) > 0 
            ? round($aggregatedMetrics['total_wo'] / count($files), 2) 
            : 0;
        $aggregatedMetrics['avg_dtc_per_month'] = count($files) > 0 
            ? round($aggregatedMetrics['total_dtc'] / count($files), 2) 
            : 0;
        
        return [
            'monthly_breakdown' => $monthlyBreakdown,
            'aggregated_metrics' => $aggregatedMetrics,
            'raw_data' => $rawData
        ];
    }
    
    /**
     * Perform advanced ML-style analysis
     */
    private function performAdvancedAnalysis($aggregatedData, $files) {
        $metrics = $aggregatedData['aggregated_metrics'];
        $monthlyData = $aggregatedData['monthly_breakdown'];
        
        // Basic statistics
        $woPerMonth = [];
        $dtcPerMonth = [];
        $dtPerMonth = [];
        
        foreach ($monthlyData as $month => $data) {
            if (isset($data['summary'])) {
                $woPerMonth[] = $data['summary']['total_wo'];
                $dtcPerMonth[] = $data['summary']['total_dtc'];
                $dtPerMonth[] = $data['summary']['total_dt'];
            }
        }
        
        // Calculate statistical measures
        $analysis = [
            'total_files_processed' => count($files),
            'total_wo' => $metrics['total_wo'],
            'total_dtc' => $metrics['total_dtc'],
            'total_dt' => $metrics['total_dt'],
            'avg_dt_per_dtc' => $metrics['avg_dt_per_dtc'],
            'statistics' => [
                'wo_stats' => $this->calculateStats($woPerMonth),
                'dtc_stats' => $this->calculateStats($dtcPerMonth),
                'dt_stats' => $this->calculateStats($dtPerMonth)
            ],
            'trends' => $this->calculateTrends($monthlyData),
            'performance_indicators' => $this->calculatePerformanceIndicators($monthlyData),
            'data_quality' => $this->assessDataQuality($aggregatedData['raw_data'])
        ];
        
        return $analysis;
    }
    
    /**
     * Calculate basic statistics for an array of values
     */
    private function calculateStats($values) {
        if (empty($values)) {
            return ['mean' => 0, 'median' => 0, 'std_dev' => 0, 'min' => 0, 'max' => 0];
        }
        
        $count = count($values);
        $sum = array_sum($values);
        $mean = $sum / $count;
        
        sort($values);
        $median = $count % 2 == 0 
            ? ($values[$count/2 - 1] + $values[$count/2]) / 2 
            : $values[floor($count/2)];
        
        $variance = 0;
        foreach ($values as $value) {
            $variance += pow($value - $mean, 2);
        }
        $stdDev = sqrt($variance / $count);
        
        return [
            'mean' => round($mean, 2),
            'median' => $median,
            'std_dev' => round($stdDev, 2),
            'min' => min($values),
            'max' => max($values),
            'count' => $count
        ];
    }
    
    /**
     * Calculate trends in the data
     */
    private function calculateTrends($monthlyData) {
        $trends = [
            'wo_trend' => 'stable',
            'dtc_trend' => 'stable',
            'efficiency_trend' => 'stable'
        ];
        
        if (count($monthlyData) < 2) {
            return $trends;
        }
        
        $months = array_keys($monthlyData);
        sort($months);
        
        $firstMonth = $monthlyData[$months[0]]['summary'] ?? [];
        $lastMonth = $monthlyData[end($months)]['summary'] ?? [];
        
        if (!empty($firstMonth) && !empty($lastMonth)) {
            // WO Trend
            if ($lastMonth['total_wo'] > $firstMonth['total_wo'] * 1.1) {
                $trends['wo_trend'] = 'increasing';
            } elseif ($lastMonth['total_wo'] < $firstMonth['total_wo'] * 0.9) {
                $trends['wo_trend'] = 'decreasing';
            }
            
            // DTC Trend
            if ($lastMonth['total_dtc'] > $firstMonth['total_dtc'] * 1.1) {
                $trends['dtc_trend'] = 'increasing';
            } elseif ($lastMonth['total_dtc'] < $firstMonth['total_dtc'] * 0.9) {
                $trends['dtc_trend'] = 'decreasing';
            }
            
            // Efficiency (DT per DTC)
            $firstEfficiency = $firstMonth['avg_dt_per_dtc'] ?? 0;
            $lastEfficiency = $lastMonth['avg_dt_per_dtc'] ?? 0;
            
            if ($lastEfficiency > $firstEfficiency * 1.1) {
                $trends['efficiency_trend'] = 'improving';
            } elseif ($lastEfficiency < $firstEfficiency * 0.9) {
                $trends['efficiency_trend'] = 'declining';
            }
        }
        
        return $trends;
    }
    
    /**
     * Calculate performance indicators
     */
    private function calculatePerformanceIndicators($monthlyData) {
        $indicators = [
            'consistency_score' => 0,
            'productivity_score' => 0,
            'efficiency_score' => 0
        ];
        
        if (empty($monthlyData)) {
            return $indicators;
        }
        
        $woValues = [];
        $dtcValues = [];
        $efficiencyValues = [];
        
        foreach ($monthlyData as $data) {
            if (isset($data['summary'])) {
                $woValues[] = $data['summary']['total_wo'];
                $dtcValues[] = $data['summary']['total_dtc'];
                $efficiencyValues[] = $data['summary']['avg_dt_per_dtc'];
            }
        }
        
        // Consistency Score (lower coefficient of variation = higher consistency)
        $woStats = $this->calculateStats($woValues);
        $indicators['consistency_score'] = $woStats['mean'] > 0 
            ? round(max(0, 100 - ($woStats['std_dev'] / $woStats['mean'] * 100)), 2)
            : 0;
        
        // Productivity Score (based on average WO per month)
        $avgWO = $woStats['mean'];
        $indicators['productivity_score'] = min(100, round($avgWO * 2, 2)); // Arbitrary scaling
        
        // Efficiency Score (inverse of average DT per DTC)
        $avgEfficiency = array_sum($efficiencyValues) / count($efficiencyValues);
        $indicators['efficiency_score'] = $avgEfficiency > 0 
            ? round(max(0, 100 - $avgEfficiency * 10), 2) // Arbitrary scaling
            : 100;
        
        return $indicators;
    }
    
    /**
     * Assess data quality
     */
    private function assessDataQuality($rawData) {
        $quality = [
            'completeness' => 0,
            'consistency' => 0,
            'validity' => 0,
            'issues' => []
        ];
        
        $totalFiles = count($rawData);
        $validFiles = 0;
        $consistentStructures = 0;
        $completeFiles = 0;
        
        $firstStructure = null;
        
        foreach ($rawData as $filename => $data) {
            // Validity check
            if (is_array($data) && isset($data['metadata'])) {
                $validFiles++;
                
                // Completeness check
                $meta = $data['metadata'];
                if (isset($meta['total_wo'], $meta['total_dtc'], $meta['total_sheets'])) {
                    $completeFiles++;
                }
                
                // Consistency check
                $currentStructure = array_keys($data);
                if ($firstStructure === null) {
                    $firstStructure = $currentStructure;
                    $consistentStructures++;
                } elseif ($currentStructure === $firstStructure) {
                    $consistentStructures++;
                } else {
                    $quality['issues'][] = "Structure inconsistency in $filename";
                }
            } else {
                $quality['issues'][] = "Invalid structure in $filename";
            }
        }
        
        $quality['completeness'] = $totalFiles > 0 ? round(($completeFiles / $totalFiles) * 100, 2) : 0;
        $quality['consistency'] = $totalFiles > 0 ? round(($consistentStructures / $totalFiles) * 100, 2) : 0;
        $quality['validity'] = $totalFiles > 0 ? round(($validFiles / $totalFiles) * 100, 2) : 0;
        
        return $quality;
    }
}

// Run the improved script
try {
    $rekap = new JsonRekapImproved();
    $rekap->process();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>