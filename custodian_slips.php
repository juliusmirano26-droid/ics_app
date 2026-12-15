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

$result = $conn->query("SELECT * FROM custodian_slips");
$slips = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $slips[] = $row;
    }
}

echo json_encode($slips);