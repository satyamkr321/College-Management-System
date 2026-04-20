<?php

header('Content-Type: application/json');

$access_level = $_POST['accessLevel'];
$name = $_POST['name'];
$phone_number = $_POST['phone_number'];


$response = ['success' => false, 'message' => ''];


// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "students"; // Default database name


// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);



// Check connection
if ($conn->connect_error) 
{
    $response['message'] = "Connection failed: " . $conn->connect_error;
    echo json_encode($response);
    exit();
}

// If access_level is teacher, we have a different option to create the data in the database.
if ($access_level == "teacher") 
{
    $dbname = "students";
    echo "teachers access_level was triggered. ";
}

// Check if the same phone_number exists in the database, This line is universal for all memebers, that they can't have the same phone numbers.
$phone_number_check = "SELECT phone_number FROM data WHERE phone_number='$phone_number'";
$phone_number_result = $conn->query($phone_number_check);

if ($phone_number_result->num_rows > 0) 
{
    $response['message'] = "Error: User with this phone number already exists!";
    $conn->close();
    echo json_encode($response);
    exit();
}


if ($access_level == "student")
{
    // Create NID for the student.
    $NID = "NSB" . $_POST['course'];
    $unique = false;

    // Check if same NID is present in the ID
    $unique = false;
    $x = 1;

    while (!$unique && $x <= 50) 
    {
        // Append the numeric value to the NID
        $currentNID = $NID . '_' . $x;
        
        // Query to check if NID already exists
        $checkQuery = "SELECT COUNT(*) as count FROM data WHERE ID = '$currentNID'";
        $result = $conn->query($checkQuery);
        $row = $result->fetch_assoc();                

        if ($row['count'] == 0) 
        {
            $unique = true;

            // NID is unique
            $sql_insert_query = "INSERT INTO data (ID, name, password, course_name, academics_year, phone_number, access_level, current_semester)
            VALUES ('$currentNID', '$name', '$_POST[password]', '$_POST[course]', '$_POST[academicYear]', '$phone_number', 'student', '$_POST[currentSemester]')";         


            // Insert into the database.
            if ($conn -> query ($sql_insert_query) == True)
            {
                $response['success'] = true;
                $response['message'] = "Successfully added user $name to database with NID = ".$currentNID;
                $conn->close();
                echo json_encode($response);
                exit();
            }

            else
            {
                $response['message'] = "Error inserting user to database, Please contact your administrator!";
                $conn->close();
                echo json_encode($response);
                exit();
            }
        } 
        
        else
        {
            // NID already exists, increment and try again
            $x++;
        }
    }

    if (!$unique) 
    {
        echo "Failed to generate a unique NID within 50 attempts.";
    }
}


/*
// SQL query to insert data
$sql = ($access_level == "student") ?
    "INSERT INTO data (ID ,name, password, course_name, academics_year, phone_number, access_level, current_semester)
     VALUES ('$NID','$name', '$password', '$_POST[course]', '$_POST[academicYear]', '$phone_number', 'student', '$_POST[currentSemester]')" :
    "INSERT INTO data (name, password, phone_number, access_level)
     VALUES ('$name', '$password', '$phone_number', 'teacher')";

if ($conn->query($sql) === TRUE) 
{
    $response['success'] = true;
    $response['message'] = "Successfully added user to the database!";
} 

else 
{
    $response['message'] = "Error: Failed to add user to the database.";
}

$conn->close();

echo json_encode($response);
*/

?>
