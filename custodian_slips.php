<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once 'Class/Database.php';

$db = new Database();
$conn = $db->getConnection();

$result = $conn->query("SELECT * FROM custodian_slips");
$slips = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $slips[] = $row;
    }
}

echo json_encode($slips);
?>