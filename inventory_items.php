<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once 'Class/Database.php';

$db = new Database();
$conn = $db->getConnection();

$result = $conn->query("SELECT * FROM inventory_items");
$items = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $items[] = $row; // Dito pinalitan ang minus ng equals sign
    }
}

echo json_encode($items);
?>