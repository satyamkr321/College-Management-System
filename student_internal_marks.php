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
    if(empty($data)) 
    {
        echo "No records found.";
        return;
    }

    // Start table with CSS styling
    echo "<table style='border-collapse: collapse; width: 100%;'>";
    // Table header with CSS styling
    echo "<tr style='background-color: #f2f2f2;'>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Student</th>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Term</th>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Subject Name</th>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Subject Marks</th>";

    echo "</tr>";

    // Loop through each record
    foreach($data as $record) {
        // Check if student ID matches the filter ID
        if($record['student'] === $filterID) {
            // Print student details
            echo "<tr style='border: 1px solid #ddd;'>";
            echo "<td rowspan='".(count($record['marks']) + 1)."' style='padding: 8px; border: 1px solid #ddd;'>".$record['student']."</td>";
            echo "<td rowspan='".(count($record['marks']) + 1)."' style='padding: 8px; border: 1px solid #ddd;'>".$record['term']."</td>";
            // Loop through subject marks
            foreach ($record['marks'] as $mark) 
            {
                echo "<td style='padding: 8px; border: 1px solid #ddd;'>".$mark['subjectName']."</td>";
                echo "<td style='padding: 8px; border: 1px solid #ddd;'>".$mark['subjectMarks']."</td>";
                echo "</tr><tr style='border: 1px solid #ddd;'>"; // Close current row and start a new one
            }

            echo "</tr>"; // Close the last row
        }
    }

    // End table
    echo "</table>";
}

// JSON file path
$jsonFile = 'internal_marks.json';
// ID to filter
$filterID = $_GET["ID"];

// Read JSON file
$data = readJsonFile($jsonFile);

// Print table with filtered records
printTable($data, $filterID);
?>
