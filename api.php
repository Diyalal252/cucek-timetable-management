<?php
// Set headers so the frontend can easily communicate with this file
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); 
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests from the browser
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Get the JSON data sent from the frontend
$request_body = file_get_contents('php://input');
$data = json_decode($request_body, true);

if (!isset($data['action'])) {
    echo json_encode(["status" => "error", "message" => "No action specified"]);
    exit;
}

$action = $data['action'];
$file_path = 'data.json';

// Helper function to read the database safely
function getDB($path) {
    if (!file_exists($path)) {
        return ["admin" => [], "master" => [], "substitutions" => []];
    }
    return json_decode(file_get_contents($path), true);
}

// ==========================================
// 1. LOGIN LOGIC
// ==========================================
if ($action === 'login') {
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';
    
    $db = getDB($file_path);
    
    // Read the credentials directly from data.json
    $admin_email = isset($db['admin']['email']) ? $db['admin']['email'] : '';
    $admin_pass = isset($db['admin']['password']) ? $db['admin']['password'] : '';
    
    // Verify against JSON credentials
    if ($email === $admin_email && $password === $admin_pass) {
        echo json_encode(["status" => "success", "message" => "Login successful"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid email or password"]);
    }
    exit;
}

// ==========================================
// 2. GET TIMETABLE LOGIC
// ==========================================
if ($action === 'get_timetable') {
    $class_id = ($data['dept'] ?? '') . "_" . ($data['sem'] ?? '') . "_" . ($data['batch'] ?? '');
    $db = getDB($file_path);
    
    if (isset($db['master'][$class_id])) {
        echo json_encode([
            "status" => "success",
            "master" => $db['master'][$class_id],
            "substitutions" => $db['substitutions']
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Data not available for this class yet."]);
    }
    exit;
}

// ==========================================
// 3. UPDATE CELL LOGIC (Substitution)
// ==========================================
if ($action === 'update_cell') {
    $class_id = ($data['dept'] ?? '') . "_" . ($data['sem'] ?? '') . "_" . ($data['batch'] ?? '');
    $day_period = $data['day_period'] ?? '';
    $new_subject = $data['new_subject'] ?? '';
    $date = $data['date'] ?? date('Y-m-d'); // Uses current date if frontend forgets to send one
    
    $db = getDB($file_path);
    
    // Create the date and class entry if it doesn't exist
    if (!isset($db['substitutions'][$date])) {
        $db['substitutions'][$date] = [];
    }
    if (!isset($db['substitutions'][$date][$class_id])) {
        $db['substitutions'][$date][$class_id] = [];
    }
    
    // Save the temporary substitution
    $db['substitutions'][$date][$class_id][$day_period] = $new_subject . " (SUB)";
    
    // Save back to file
    if (file_put_contents($file_path, json_encode($db, JSON_PRETTY_PRINT))) {
        echo json_encode(["status" => "success", "message" => "Substitution saved!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to save data. Check folder permissions."]);
    }
    exit;
}

// Default error for unknown actions
echo json_encode(["status" => "error", "message" => "Unknown action"]);
?>