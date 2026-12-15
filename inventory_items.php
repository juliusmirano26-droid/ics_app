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
    echo json_encode([
        "status" => "error",
        "message" => "Database connection error: " . ($db->lastError ?: 'Unknown error')
    ]);
    exit();
}

$result = $conn->query("SELECT * FROM inventory_items");
$items = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    $result->free();
} else {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Query error: " . ($conn->error ?: 'Failed to fetch inventory items')
    ]);
    $conn->close();
    exit();
}

$conn->close();
echo json_encode($items);