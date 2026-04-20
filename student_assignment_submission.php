<?php
session_start();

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
function printTable($data, $filterCourse, $filterSemester, $filterID) 
{
    // Check if data is empty
    if (empty($data)) 
    {
        echo "No records found.";
        return;
    }

    // Start table with CSS styling
    echo "<table style='border-collapse: collapse; width: 100%;'>";
    // Table header with CSS styling
    echo "<tr style='background-color: #f2f2f2;'>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Title</th>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Assignment Description</th>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Course</th>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Semester</th>";
    echo "<th style='padding: 8px; border: 1px solid #ddd;'>Upload</th>";
    echo "</tr>";

    // Loop through each record
    foreach ($data as $record) 
    {
        // Check if course and semester match the filter criteria
        if ($record['course'] === $filterCourse && $record['semester'] === $filterSemester) 
        {
            $shouldSkip = false;

            // Check if the file is submitted.
            foreach ($record['std_completed'] as $x) 
            {
                if ($x === $filterID) 
                {
                    $shouldSkip = true;
                    break; // Exit the inner loop as we found a match
                }
            }

            // Skip printing the table data if the record should be skipped
            if ($shouldSkip) 
            {
                continue; // Skip to the next record
            }

            // Print record details
            echo "<tr style='border: 1px solid #ddd;'>";
            echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . $record['title'] . "</td>";
            echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . $record['Assignment_body'] . "</td>";
            echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . $record['course'] . "</td>";
            echo "<td style='padding: 8px; border: 1px solid #ddd;'>" . $record['semester'] . "</td>";
            echo "<td style='padding: 8px; border: 1px solid #ddd;'>
                    <form action='' method='post' enctype='multipart/form-data'>
                        <input type='hidden' name='title' value='" . $record['title'] . "'>
                        <input type='hidden' name='course' value='" . $record['course'] . "'>
                        <input type='hidden' name='semester' value='" . $record['semester'] . "'>
                        <input type='file' name='file' accept='.zip' required>
                        <button type='submit' name='submit'>Upload</button>
                    </form>
                  </td>";
            echo "</tr>";
        }
    }
    // End table
    echo "</table>";
}

// JSON file path
$jsonFile = 'assignment_management.json';
// Filters
$filterCourse = $_GET["course"] ?? '';
$filterSemester = $_GET["current_semester"] ?? '';
$filterID = $_GET['ID'] ?? '';

// Read JSON file
$data = readJsonFile($jsonFile);

// Print table with filtered records
printTable($data, $filterCourse, $filterSemester, $filterID);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) 
{
    if (isset($_POST['title']) && isset($_POST['course']) && isset($_POST['semester'])) 
    {
        // Set session variable
        $_SESSION['title'] = $_POST['title'];

        // upload directory of the file/
        $uploadDir = 'student_assignments/' . $_POST["course"] . '/' . $_POST["semester"] . '/' . $_POST["title"] . '/' . $_GET["ID"];

        // Check if the directory exists, if not create it
        if (!is_dir($uploadDir)) 
        {
            mkdir($uploadDir, 0777, true);
            echo "Upload Directory > " . $uploadDir;
        }

        $uploadFile = $uploadDir . '/' . basename($_FILES['file']['name']);

        // Move the uploaded file to the specified directory
        if (move_uploaded_file($_FILES['file']['tmp_name'], $uploadFile)) 
        {
            echo "File has been uploaded successfully.";

            // If the file is successfully uploaded, add the ID of the student in the list of std_completed array in json.
            $jsonFile = 'assignment_management.json';

            $data = readJsonFile($jsonFile);

            foreach ($data as &$edit)
            {
                // Check if the title matches the one from the form
                if ($edit['title'] == $_POST['title'])
                {
                    // Append the ID to the std_completed record
                    $edit['std_completed'][] = $_GET['ID'];
                
                    // Logic for if the data has been already feeded in the program.
                
                }



            }
            
            // Write the updated array back to the JSON file
            if (file_put_contents($jsonFile, json_encode($data, JSON_PRETTY_PRINT)) !== false)
            {
                echo " Data written to file successfully.";
            }
            else
            {
                echo "Error writing data to file.";
            }
        }
        else 
        {
            echo "Failed to upload the file.";
        }
    }    
    else 
    {
        echo "Error: Missing required POST data.";
    }
}

?>