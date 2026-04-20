<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (isset($data['id'])) {
        $assignmentId = $data['id'];
        $filePath = 'assignment_management.json';

        if (file_exists($filePath)) {
            $assignments = json_decode(file_get_contents($filePath), true);

            if ($assignmentId >= 0 && $assignmentId < count($assignments)) {
                // Remove the assignment from the array
                array_splice($assignments, $assignmentId, 1);

                // Write the updated assignments array back to the JSON file
                if (file_put_contents($filePath, json_encode($assignments, JSON_PRETTY_PRINT))) {
                    echo json_encode(['message' => 'Assignment deleted']);
                } else {
                    http_response_code(500);
                    echo json_encode(['error' => 'Error writing assignments file']);
                }
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Assignment not found']);
            }
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Assignments file not found']);
        }
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>