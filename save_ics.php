<?php
error_reporting(0);
ini_set('display_errors', 0);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include 'db_connect.php';

if (!$conn) {
    echo json_encode(["status" => "error", "message" => "May problema sa koneksyon sa database."]);
    exit();
}

$ics_number = $_POST['icsNumber'] ?? '';
$received_by = $_POST['receivedBy'] ?? '';
$department_or_grade = $_POST['departmentOrGrade'] ?? '';
$item_id = $_POST['itemId'] ?? '';
$issued_asset_tag = $_POST['issuedAssetTag'] ?? '';

if (empty($ics_number) || empty($received_by)) {
    echo json_encode(["status" => "error", "message" => "Kulang ang mga kinakailangang impormasyon."]);
    exit();
}

$sql = "INSERT INTO custodian_slips (ics_number, received_by, department_or_grade, item_id, issued_asset_tag, date_issued) VALUES (?, ?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "SQL Prepare Error: " . $conn->error]);
    exit();
}

$stmt->bind_param("sssss", $ics_number, $received_by, $department_or_grade, $item_id, $issued_asset_tag);

if ($stmt->execute()) {
    if (!empty($item_id)) {
        $update_sql = "UPDATE inventory_items SET quantity = quantity - 1 WHERE id = ?";
        $update_stmt = $conn->prepare($update_sql);
        if ($update_stmt) {
            $update_stmt->bind_param("i", $item_id);
            $update_stmt->execute();
        }
    }

    echo json_encode(["status" => "success", "message" => "Matagumpay na na-save ang ICS at na-update ang stock!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Nabigo sa pag-execute: " . $stmt->error]);
}
?>