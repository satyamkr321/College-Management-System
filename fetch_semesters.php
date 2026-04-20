<?php

// Database configuration
$host = 'localhost';
$db   = 'students';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

// Create a new PDO instance
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try 
{
    $pdo = new PDO($dsn, $user, $pass, $options);
}

catch (PDOException $e) 
{
    throw new PDOException($e->getMessage(), (int)$e->getCode());
}

// Check if the form is submitted and the course parameter is set
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course'])) 
{
    $course_name = $_POST['course'];
    
    // Fetch student semesters from the database using a prepared statement
    $stmt = $pdo->prepare('SELECT DISTINCT current_semester FROM data WHERE access_level = "student" AND course_name = :course_name');
    $stmt->execute(['course_name' => $course_name]);
    $semesters = $stmt->fetchAll();

    // Check if any semesters were found
    if (count($semesters) > 0) 
    {
        // Output semesters as options
        foreach ($semesters as $semester) 
        {
            echo '<option value="' . htmlspecialchars($semester['current_semester']) . '">' . htmlspecialchars($semester['current_semester']) . '</option>';
        }
    }

    else 
    {
        $not_found = 'No semesters found for the selected course.';
        echo '<option value="' . htmlspecialchars($not_found) . '">' . htmlspecialchars($not_found) . '</option>';

    }
} 

else 
{
    echo 'No course selected or invalid request method.';
}
?>
