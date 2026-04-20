<?php
// Database connection code
$host = 'localhost';
$dbname = 'students';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET NAMES 'utf8'");
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit(); // Exit the script if the connection fails
}

// Assuming you have a database connection established

// Retrieve the selected user IDs from the AJAX request
$userIds = json_decode(file_get_contents('php://input'), true)['user_ids'];

// Check if any user IDs were received
if (!empty($userIds)) {
    // Create a placeholder string for the user IDs to use in the SQL query
    $placeholders = implode(',', array_fill(0, count($userIds), '?'));

    // Prepare the DELETE statement
    $stmt = $pdo->prepare("DELETE FROM data WHERE ID IN ($placeholders)");

    try {
        // Execute the DELETE statement with the user IDs
        $stmt->execute($userIds);

        // Check if any rows were affected (users deleted)
        $affectedRows = $stmt->rowCount();
        if ($affectedRows > 0) {
            // Send a success response back to the client-side JavaScript
            $response = array(
                'success' => true,
                'message' => 'Selected users have been successfully removed.'
            );
            echo json_encode($response);
        } else {
            // Send an error response if no users were deleted
            $response = array(
                'success' => false,
                'message' => 'No users were deleted. Please try again.'
            );
            echo json_encode($response);
        }
    } catch (PDOException $e) {
        // Handle any database errors
        $response = array(
            'success' => false,
            'message' => 'An error occurred while deleting users: ' . $e->getMessage()
        );
        echo json_encode($response);
    }
} 

else 
{
    // Send an error response if no user IDs were received
    $response = array(
        'success' => false,
        'message' => 'No user IDs received for deletion.'
    );
    echo json_encode($response);
}
?>
