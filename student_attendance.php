<?php
// Function to read JSON file
function readJsonFile($filename) 
{
    // Read JSON file
    $jsonString = file_get_contents($filename);
    // Decode JSON string
    $data = json_decode($jsonString, true);
    // Return decoded data
    return $data;
}

// Function to print table
function printTable($data, $filterID) 
{
    // Check if data is empty
    if(empty($data)) {
        echo "No records found.";
        return;
    }

    // Initialize variables for counting
    $totalDays = 0;
    $absentDays = 0;
    $presentDays = 0;

    // Start table with CSS styling
    echo "<table style='border-collapse: collapse; width: 100%;'>";
    // Table header with CSS styling
    echo "<tr style='background-color: #f2f2f2;'>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>ID</th>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Name</th>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Course</th>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Semester</th>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Academic Year</th>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Date</th>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Status</th>";
    echo "</tr>";
    
    // Loop through each record
    foreach($data as $record) {
        // Check if ID matches the filter ID
        if($record['ID'] === $filterID) {
            // Print table row with CSS styling
            echo "<tr style='border: 1px solid #ddd;'>";
            echo "<td style='padding: 8px; border: 1px solid #ddd;'>".$record['ID']."</td>";
            echo "<td style='padding: 8px; border: 1px solid #ddd;'>".$record['name']."</td>";
            echo "<td style='padding: 8px; border: 1px solid #ddd;'>".$record['course']."</td>";
            echo "<td style='padding: 8px; border: 1px solid #ddd;'>".$record['current_semester']."</td>";
            echo "<td style='padding: 8px; border: 1px solid #ddd;'>".$record['academic_year']."</td>";
            echo "<td style='padding: 8px; border: 1px solid #ddd;'>".$record['date']."</td>";
            echo "<td style='padding: 8px; border: 1px solid #ddd;'>".$record['status']."</td>";
            echo "</tr>";

            // Increment total days
            $totalDays++;

            // Check status for present or absent
            if($record['status'] === "Present") {
                $presentDays++;
            } else {
                $absentDays++;
            }
        }
    }

    // Calculate present day percentage
    $presentPercentage = number_format(($presentDays / $totalDays) * 100, 2);

    // Table footer with total days, absent days, present days, and present percentage
    echo "<tfoot>";
    echo "<tr>";
    echo "<td colspan='8' style='text-align: center; padding: 8px; border: 1px solid #ddd;'>";
    echo "Total Working Days: $totalDays | Absent Days: $absentDays | Present Days: $presentDays | Present Percentage: $presentPercentage%";
    echo "</td>";
    echo "</tr>";
    echo "</tfoot>";

    // End table
    echo "</table>";
}

// JSON file path
$jsonFile = 'attendance_data.json';
// ID to filter
$filterID = $_GET["ID"];

// Read JSON file
$data = readJsonFile($jsonFile);

// Print table with filtered records
printTable($data, $filterID);
?>
