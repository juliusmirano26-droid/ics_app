<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once 'Class/Database.php';

$db = new Database();
$conn = $db->getConnection();

// Kunin ang action mula sa URL parameter (hal. index.php?action=get_items)
$action = $_GET['action'] ?? '';

if ($action === 'get_items') {
    $result = $conn->query("SELECT * FROM inventory_items"); // Palitan ng tamang table name kung kinakailangan
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }
    echo json_encode($items);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid action or endpoint"]);
}
?>