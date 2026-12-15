<?php
error_reporting(0);
ini_set('display_errors', 0);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once 'Class/Database.php';

$db = new Database();
$conn = $db->getConnection();

if (!$conn) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database connection error."]);
    exit();
}

// Read action from URL query parameter (e.g., index.php?action=get_items)
$action = $_GET['action'] ?? '';

if ($action === 'get_items') {
    $result = $conn->query("SELECT * FROM inventory_items");
    $items = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
    }
    echo json_encode($items);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid action or endpoint"]);
}