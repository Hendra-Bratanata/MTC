<?php
/**
 * Script to rekap JSON files and generate baseline or YTD data
 * - If a year has 12 months of data: generate baseline.json
 * - If a year has less than 12 months: generate ytd.json
 */

class JsonRekap {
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
        echo "Starting JSON rekap process...\n";
        
        // Get all JSON files
        $jsonFiles = $this->getJsonFiles();
        echo "Found " . count($jsonFiles) . " JSON files\n";
        
        // Group files by year
        $yearlyData = $this->groupFilesByYear($jsonFiles);
        echo "Found data for " . count($yearlyData) . " years\n";
        
        // Process each year
        foreach ($yearlyData as $year => $files) {
            echo "Processing year $year with " . count($files) . " files\n";
            $this->processYear($year, $files);
        }
        
        echo "Process completed!\n";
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
     * Pattern: MTC_{YEAR}_{MONTH}_WO_Mesin_{MONTH_NAME}.json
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
        $mergedData = $this->mergeJsonData($files);
        
        // Add metadata
        $outputData = [
            'metadata' => [
                'year' => $year,
                'total_months' => $monthCount,
                'files_processed' => $files,
                'generated_at' => date('Y-m-d H:i:s'),
                'type' => $monthCount === 12 ? 'baseline' : 'ytd'
            ],
            'data' => $mergedData
        ];
        
        // Generate output filename
        $outputFilename = $monthCount === 12 ? 'baseline_' . $year . '.json' : 'ytd_' . $year . '.json';
        $outputPath = $this->outputDir . '/' . $outputFilename;
        
        // Write output file
        file_put_contents($outputPath, json_encode($outputData, JSON_PRETTY_PRINT));
        
        echo "Generated {$outputFilename} for year {$year} with {$monthCount} months of data\n";
        
        // Perform basic analysis
        $this->performAnalysis($outputData, $outputFilename);
    }
    
    /**
     * Merge data from multiple JSON files
     */
    private function mergeJsonData($files) {
        $mergedData = [];
        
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
            
            // Add file source information
            if (is_array($jsonData)) {
                foreach ($jsonData as $key => &$value) {
                    if (is_array($value)) {
                        $value['_source_file'] = $file;
                    }
                }
                $mergedData = array_merge($mergedData, $jsonData);
            } else {
                // If JSON is not an array, store it with file reference
                $mergedData[$file] = $jsonData;
            }
        }
        
        return $mergedData;
    }
    
    /**
     * Perform basic analysis on the merged data
     */
    private function performAnalysis($data, $filename) {
        echo "Performing analysis for {$filename}...\n";
        
        $analysis = [
            'total_records' => 0,
            'data_types' => [],
            'file_summary' => []
        ];
        
        if (isset($data['data']) && is_array($data['data'])) {
            $analysis['total_records'] = count($data['data']);
            
            // Analyze data types
            foreach ($data['data'] as $key => $value) {
                $type = gettype($value);
                $analysis['data_types'][$type] = ($analysis['data_types'][$type] ?? 0) + 1;
            }
            
            // File summary
            $fileCounts = [];
            foreach ($data['data'] as $item) {
                if (isset($item['_source_file'])) {
                    $fileCounts[$item['_source_file']] = ($fileCounts[$item['_source_file']] ?? 0) + 1;
                }
            }
            $analysis['file_summary'] = $fileCounts;
        }
        
        // Add analysis to metadata
        $data['metadata']['analysis'] = $analysis;
        
        // Update the file with analysis
        $outputPath = $this->outputDir . '/' . $filename;
        file_put_contents($outputPath, json_encode($data, JSON_PRETTY_PRINT));
        
        echo "Analysis completed for {$filename}:\n";
        echo "- Total records: {$analysis['total_records']}\n";
        echo "- Data types: " . json_encode($analysis['data_types']) . "\n";
        echo "- Files contributed: " . count($analysis['file_summary']) . "\n\n";
    }
}

// Run the script
try {
    $rekap = new JsonRekap();
    $rekap->process();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
