<?php
error_reporting(0);
ini_set('display_errors', 0);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

require_once 'Class/Database.php';

$db = new Database();
$conn = $db->getConnection();

if (!$conn) {
    echo json_encode(["status" => "error", "message" => "Database connection error."]);
    exit();
}

$item_code   = trim($_POST['itemCode'] ?? '');
$category    = trim($_POST['category'] ?? '');
$brand_model = trim($_POST['brandModel'] ?? '');
$quantity    = (int)($_POST['quantity'] ?? 0);

if (empty($category) || $quantity <= 0) {
    echo json_encode(["status" => "error", "message" => "Please enter a category and a valid quantity (greater than 0)."]);
    exit();
}

if ($item_code === '') {
    $item_code = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $category), 0, 3)) . '-' . rand(100, 999);
}

// If the item_code already exists, increment the quantity; otherwise, insert a new record
$checkSql = "SELECT id, quantity FROM inventory_items WHERE item_code = ? LIMIT 1";
$checkStmt = $conn->prepare($checkSql);

if ($checkStmt) {
    $checkStmt->bind_param("s", $item_code);
    $checkStmt->execute();
    $res = $checkStmt->get_result();

    if ($res && $res->num_rows > 0) {
        $existing = $res->fetch_assoc();
        $newQty = (int)$existing['quantity'] + $quantity;
        $updSql = "UPDATE inventory_items SET quantity = ?, category = ?, brand_model = ? WHERE id = ?";
        $updStmt = $conn->prepare($updSql);
        $updStmt->bind_param("issi", $newQty, $category, $brand_model, $existing['id']);

        if ($updStmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Device stock increased!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Failed to update stock: " . $updStmt->error]);
        }
        exit();
    }
}

$insSql = "INSERT INTO inventory_items (item_code, category, brand_model, quantity) VALUES (?, ?, ?, ?)";
$insStmt = $conn->prepare($insSql);

if (!$insStmt) {
    echo json_encode(["status" => "error", "message" => "SQL Prepare Error: " . $conn->error]);
    exit();
}

$insStmt->bind_param("sssi", $item_code, $category, $brand_model, $quantity);

if ($insStmt->execute()) {
    echo json_encode(["status" => "success", "message" => "New device added successfully!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to save device: " . $insStmt->error]);
}
?>