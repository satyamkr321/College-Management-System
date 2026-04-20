<?php
// Set appropriate content type header
header('Content-Type: text/html; charset=utf-8');

// Read JSON file
$jsonData = file_get_contents('attendance_data.json');

// Check if JSON data is loaded successfully
if ($jsonData === false) {
    // Handle error
    echo "Error: Unable to load JSON data.";
    exit; // Stop further execution
}

// Decode JSON data
$attendanceRecords = json_decode($jsonData, true);

// Check if JSON data is valid
if ($attendanceRecords === null) {
    // Handle error
    echo "Error: Invalid JSON data.";
    exit; // Stop further execution
}

// Output attendance table
echo "<table>";
echo "<thead>";
echo "<tr>";
echo "<th>Name</th><th>Course</th><th>Current Semester</th><th>Academic Year</th><th>Date</th><th>Status</th>";
echo "</tr>";
echo "</thead>";
echo "<tbody>";

foreach ($attendanceRecords as $record) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($record['name']) . "</td>";
    echo "<td>" . htmlspecialchars($record['course']) . "</td>";
    echo "<td>" . htmlspecialchars($record['current_semester']) . "</td>";
    echo "<td>" . htmlspecialchars($record['academic_year']) . "</td>";
    echo "<td>" . htmlspecialchars($record['date']) . "</td>";
    echo "<td>" . htmlspecialchars($record['status']) . "</td>";
    echo "</tr>";
}

echo "</tbody>";
echo "</table>";
?>
