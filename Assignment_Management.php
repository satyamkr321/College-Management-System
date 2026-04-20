<?php
// Define the path to the JSON file
$file_path = 'assignment_management.json';

// Check if the JSON file exists, if not, create it with initial data
if (!file_exists($file_path)) 
{
    $initial_data = [];
    file_put_contents($file_path, json_encode($initial_data, JSON_PRETTY_PRINT));
}

// Load existing data from the JSON file
$assignments = json_decode(file_get_contents($file_path), true);

// Normalize function to lowercase, remove spaces and dots
function normalize($string) 
{
    return str_replace([' ', '.'], '', strtolower($string));
}

// Get new assignment data from POST request
$new_assignment = [
    "title" => $_POST['title'],
    "Assignment_body" => $_POST['Assignment_body'],
    "course" => $_POST['course'],
    "semester" => $_POST['semester'],
    "std_completed" => [],
    "review_pending" => [],
    "submission_date" => $_POST['date']
];

// Normalize new assignment title
$normalized_new_title = normalize($new_assignment["title"]);

// Check if the new assignment data is a duplicate
$is_duplicate = false;
$is_duplicate_name = false;

// Check if the whole assignment is duplicate.
foreach ($assignments as $assignment) 
{
    // Normalize existing assignment title
    $normalized_existing_title = normalize($assignment["title"]);
    
    if ($normalized_existing_title === $normalized_new_title && 
        normalize($assignment["Assignment_body"]) === normalize($new_assignment["Assignment_body"]) && 
        $assignment["course"] === $new_assignment["course"] && 
        $assignment["semester"] === $new_assignment["semester"] && 
        $assignment["submission_date"] === $new_assignment["submission_date"]) {
        $is_duplicate = true;
        break;
    }

    // Check if the name is duplicate.
    if ($normalized_existing_title === $normalized_new_title) 
    {
        $is_duplicate_name = true;
        break;
    }

}

// Output appropriate error message if a duplicate is found
if ($is_duplicate) 
{
    echo "Error Duplicate Data: Assignment with same data already exists.";
} 

elseif ($is_duplicate_name) 
{
    echo "Error: Assignment with the same name exists.";
} 

else 
{
    // Add the new assignment to the array of assignments
    $assignments[] = $new_assignment;

    // Save updated data back to the JSON file
    file_put_contents($file_path, json_encode($assignments, JSON_PRETTY_PRINT));

    echo "New assignment added successfully.";
}
?>
