<?php

$host = 'localhost';
$dbname = 'students';
$username = 'root';
$password = '';

// Connect to the database
$conn = mysqli_connect($host, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get JSON data from the request
$jsonData = file_get_contents("php://input");

// Decode JSON string into an associative array
$data = json_decode($jsonData, true);

// Fetch student name
$studentName = $data['student'];

// Query database to get additional data
$sql = "SELECT course_name, current_semester, academics_year FROM data WHERE name = '$studentName' AND access_level = 'student'";

// Execute the query
$result = mysqli_query($conn, $sql);

// Check if the query was successful
if ($result) 
{
    // Check if any rows are returned
    if (mysqli_num_rows($result) > 0) 
    {
        // Fetch the row as an associative array
        $row = mysqli_fetch_assoc($result);

        // Extract course, current semester, and academic year
        $course = $row['course_name'];
        $currentSemester = $row['current_semester'];
        $academicYear = $row['academics_year'];

        // Add additional data to the existing data array
        $data['course'] = $course;
        $data['current_semester'] = $currentSemester;
        $data['academic_year'] = $academicYear;
    }
}

// Initialize variable to store file path
$filePath = 'internal_marks.json';

// Check if file exists
if (file_exists($filePath)) 
{
    // File exists, so we append the new data
    // Get existing data from file
    $existingData = file_get_contents($filePath);
    // Decode existing data into an array
    $existingArray = json_decode($existingData, true);
    
    // Check if data already exists
    if (in_array($data, $existingArray)) 
    {
        // Data already exists, print error message
        echo "Error: Duplicate data exists!";
    }
    
    
    else 
    {
        // Add new data to the existing array
        $existingArray[] = $data;
        // Encode the combined array back to JSON format
        $updatedJsonData = json_encode($existingArray, JSON_PRETTY_PRINT);
        // Write the updated JSON data to the file
        file_put_contents($filePath, $updatedJsonData);
        // Print the updated JSON data
        // echo $updatedJsonData;
        echo "Successfully added internal marks of student: $studentName";
    }
} 

else 
{
    // File doesn't exist, so we create a new file with the new data
    $updatedJsonData = json_encode([$data], JSON_PRETTY_PRINT);
    // Write the updated JSON data to the file
    file_put_contents($filePath, $updatedJsonData);
    // Print the updated JSON data
    echo "Successfully added internal marks of student: $studentName";
}

?>
