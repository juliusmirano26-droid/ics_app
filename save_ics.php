<?php
error_reporting(0);
ini_set('display_errors', 0);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

include 'db_connect.php';

if (!$conn) {
    echo json_encode(["status" => "error", "message" => "Database connection issue."]);
    exit();
}

$ics_number = trim($_POST['icsNumber'] ?? '');
$received_by = trim($_POST['receivedBy'] ?? '');
$department_or_grade = trim($_POST['departmentOrGrade'] ?? '');
$item_id = trim($_POST['itemId'] ?? '');
$issued_asset_tag = trim($_POST['issuedAssetTag'] ?? '');

if (empty($ics_number) || empty($received_by)) {
    echo json_encode(["status" => "error", "message" => "Missing required information."]);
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

    echo json_encode(["status" => "success", "message" => "ICS saved and stock updated successfully!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Execution failed: " . $stmt->error]);
}