<?php
// Set the content type to application/json
header('Content-Type: application/json');

// Get the raw POST data
$json_data = file_get_contents('php://input');

// Decode the JSON data into a PHP array
$data_array = json_decode($json_data, true);

// Check if the JSON decoding was successful
if (json_last_error() === JSON_ERROR_NONE) 
{
    // Define the file path where you want to save the data
    $file_path = 'attendance_data.json'; // Replace with your desired file path
    
    // Encode the PHP array back to JSON for saving
    $json_to_write = json_encode($data_array, JSON_PRETTY_PRINT);
    
    // Write the JSON data to the file
    if (file_put_contents($file_path, $json_to_write)) 
    {
        // Respond with success message
        echo json_encode(["message" => "Data successfully written to file."]);
    } 
    
    else 
    {
        // Respond with error message if writing to file failed
        http_response_code(500);
        echo json_encode(["message" => "Failed to write data to file."]);
    }

} 
else 
{
    // Respond with error message if JSON decoding failed
    http_response_code(400);
    echo json_encode(["message" => "Invalid JSON data."]);
}
?>
