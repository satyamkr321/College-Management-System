<?php

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "students";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) 
{
    die("Connection failed: " . $conn->connect_error);
}

// Query to fetch all student records
$sql = "SELECT id, name, course_name, current_semester, academics_year, access_level FROM data";
$result = $conn->query($sql);

$attendance_data = [];
if ($result->num_rows > 0) 
{
    while ($row = $result->fetch_assoc()) 
    {
        $attendance_data[] = [
            "ID" => $row['id'],
            "name" => $row['name'],
            "course" => $row['course_name'],
            "current_semester" => $row['current_semester'],
            "academic_year" => $row['academics_year'],
            "date" => date('Y-m-d'), // Current date
            "status" => "Present", // Marking each record as present
            "user_type" => $row['access_level']
        ];
    }
}

$conn->close();

// Path to the JSON file
$json_file = 'attendance_data.json';

// Read existing data from the JSON file
$existing_data = [];
if (file_exists($json_file)) 
{
    $existing_data = json_decode(file_get_contents($json_file), true);
    if (!is_array($existing_data)) 
    {
        $existing_data = [];
    }
    // Check if today's date is already in the file
    foreach ($existing_data as $record) 
    {
        if ($record['date'] == date('Y-m-d')) 
        {
            echo "Attendance is already done for today!";
            exit;
        }
    }
}

// Merge existing data with new data
$attendance_data = array_merge($existing_data, $attendance_data);

// Write updated data back to the JSON file
if (file_put_contents($json_file, json_encode($attendance_data, JSON_PRETTY_PRINT))) 
{
    echo "Attendance is marked for today!";

} 

else 
{
    echo "Failed to update attendace for today!";
}
?>
