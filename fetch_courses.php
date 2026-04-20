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

// Fetch student IDs and names from the database
$stmt = $pdo->query('SELECT DISTINCT course_name FROM data WHERE access_level = "student"');
$students = $stmt->fetchAll();

// Output student names as options
foreach ($students as $student) 
{
    echo '<option value="' . htmlspecialchars($student['course_name']) . '">' . htmlspecialchars($student['course_name']) . '</option>';
}
?>
