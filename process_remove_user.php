<?php
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";  // Fill this with your actual database password
$dbname = "students";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Gather form data
$access_level = $_POST['accessLevel'] ?? '';
$name = $_POST['name'] ?? '';
$phone_number = $_POST['phone_number'] ?? '';
$course = $_POST['course'] ?? '';
$academicYear = $_POST['academicYear'] ?? '';
$currentSemester = $_POST['currentSemester'] ?? '';

// Construct the SQL query with prepared statements
$sql = "SELECT ID, name, phone_number, course_name, academics_year, current_semester FROM data WHERE access_level = ?";
$params = array($access_level);
$types = "s";

if (!empty($name)) {
    $sql .= " AND name LIKE ?";
    $params[] = "%" . $name . "%";
    $types .= "s";
}

if (!empty($phone_number)) {
    $sql .= " AND phone_number LIKE ?";
    $params[] = "%" . $phone_number . "%";
    $types .= "s";
}

if (!empty($course)) {
    $sql .= " AND course_name = ?";
    $params[] = $course;
    $types .= "s";
}

if (!empty($academicYear)) {
    $sql .= " AND academics_year = ?";
    $params[] = $academicYear;
    $types .= "s";
}

if (!empty($currentSemester)) {
    $sql .= " AND current_semester = ?";
    $params[] = $currentSemester;
    $types .= "s";
}

// Prepare and execute the query
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// Check if any records found
if ($result->num_rows > 0) {
    // Prepare an array to hold the table rows
    $rows = array();

    // Loop through each record and add it to the array
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    // Return the array as JSON
    echo json_encode($rows);
} else {
    // No records found
    echo json_encode(array("message" => "No records found."));
}

// Close the connection
$conn->close();
?>
