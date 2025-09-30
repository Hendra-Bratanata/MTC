<?php
// Test script to verify dashboard functionality with JSON data

echo "<h1>Dashboard Test Results</h1>";

// Test 1: Check if data.json exists
echo "<h2>Test 1: Data File Existence</h2>";
if (file_exists('data.json')) {
    echo "<p style='color: green;'>✓ data.json file exists</p>";
    
    // Test 2: Check if JSON is valid
    echo "<h2>Test 2: JSON Validity</h2>";
    $jsonContent = file_get_contents('data.json');
    $data = json_decode($jsonContent, true);
    
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "<p style='color: green;'>✓ JSON is valid</p>";
        
        // Test 3: Check expected structure
        echo "<h2>Test 3: JSON Structure</h2>";
        if (isset($data['sheets']) && is_array($data['sheets'])) {
            echo "<p style='color: green;'>✓ 'sheets' array exists</p>";
            echo "<p>Number of sheets: " . count($data['sheets']) . "</p>";
            
            // Test 4: Check first sheet structure
            echo "<h2>Test 4: Sample Sheet Structure</h2>";
            $firstSheet = $data['sheets'][0];
            $requiredFields = ['name', 'machine_name', 'month_year', 'total_wo', 'total_dtc', 'total_dt', 'avg_dt', 'data'];
            
            $allFieldsExist = true;
            foreach ($requiredFields as $field) {
                if (isset($firstSheet[$field])) {
                    echo "<p style='color: green;'>✓ Field '{$field}' exists</p>";
                } else {
                    echo "<p style='color: red;'>✗ Field '{$field}' missing</p>";
                    $allFieldsExist = false;
                }
            }
            
            if ($allFieldsExist) {
                echo "<p style='color: green;'>✓ All required fields exist in first sheet</p>";
            }
            
            // Test 5: Display some sample data
            echo "<h2>Test 5: Sample Data Display</h2>";
            echo "<h3>First Sheet Info:</h3>";
            echo "<ul>";
            echo "<li>Name: " . htmlspecialchars($firstSheet['name']) . "</li>";
            echo "<li>Machine Name: " . htmlspecialchars($firstSheet['machine_name']) . "</li>";
            echo "<li>Month Year: " . htmlspecialchars($firstSheet['month_year']) . "</li>";
            echo "<li>Total WO: " . $firstSheet['total_wo'] . "</li>";
            echo "<li>Total DTC: " . $firstSheet['total_dtc'] . "</li>";
            echo "<li>Total DT: " . $firstSheet['total_dt'] . "</li>";
            echo "<li>Avg DT: " . $firstSheet['avg_dt'] . "</li>";
            echo "</ul>";
            
            if (isset($firstSheet['data']) && is_array($firstSheet['data'])) {
                echo "<h3>First Data Row:</h3>";
                $firstRow = $firstSheet['data'][0];
                echo "<ul>";
                foreach ($firstRow as $key => $value) {
                    echo "<li>" . htmlspecialchars($key) . ": " . htmlspecialchars($value) . "</li>";
                }
                echo "</ul>";
            }
            
        } else {
            echo "<p style='color: red;'>✗ 'sheets' array missing or not an array</p>";
        }
        
    } else {
        echo "<p style='color: red;'>✗ JSON is invalid: " . json_last_error_msg() . "</p>";
    }
    
} else {
    echo "<p style='color: red;'>✗ data.json file does not exist</p>";
}

// Test 6: Check if required files exist
echo "<h2>Test 6: Required Files</h2>";
$requiredFiles = [
    'index.php' => 'Main dashboard file',
    'assets/js/dashboard.js' => 'JavaScript dashboard functionality',
    'assets/css/dashboard.css' => 'CSS dashboard styling',
    'components/modals.php' => 'Modal components'
];

foreach ($requiredFiles as $file => $description) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✓ {$file} - {$description}</p>";
    } else {
        echo "<p style='color: red;'>✗ {$file} - {$description} (MISSING)</p>";
    }
}

// Test 7: Test PHP dashboard functions
echo "<h2>Test 7: PHP Dashboard Functions</h2>";
if (file_exists('index.php')) {
    // Include the dashboard functions
    include_once 'index.php';
    
    // Test the functions
    if (function_exists('getDashboardDataFromJson')) {
        echo "<p style='color: green;'>✓ getDashboardDataFromJson function exists</p>";
        
        $dashboardData = getDashboardDataFromJson();
        if (is_array($dashboardData) && !empty($dashboardData)) {
            echo "<p style='color: green;'>✓ getDashboardDataFromJson returns valid data</p>";
            echo "<p>Number of machines processed: " . count($dashboardData) . "</p>";
        } else {
            echo "<p style='color: red;'>✗ getDashboardDataFromJson returns invalid or empty data</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ getDashboardDataFromJson function missing</p>";
    }
    
    if (function_exists('calculateTotals')) {
        echo "<p style='color: green;'>✓ calculateTotals function exists</p>";
    } else {
        echo "<p style='color: red;'>✗ calculateTotals function missing</p>";
    }
    
    if (function_exists('getProblemAnalysis')) {
        echo "<p style='color: green;'>✓ getProblemAnalysis function exists</p>";
    } else {
        echo "<p style='color: red;'>✗ getProblemAnalysis function missing</p>";
    }
} else {
    echo "<p style='color: red;'>✗ index.php file missing</p>";
}

echo "<h2>Test Summary</h2>";
echo "<p>If all tests show green checkmarks, the dashboard should work correctly with the JSON data.</p>";
echo "<p>Open <a href='index.php'>index.php</a> to view the dashboard.</p>";

?>
