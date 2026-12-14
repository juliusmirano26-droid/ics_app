<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require_once 'Class/Database.php';

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->username) && !empty($data->password)) {
    $db = new Database();
    $conn = $db->getConnection();

    $username = $conn->real_escape_string($data->username);
    $password = $conn->real_escape_string($data->password);

    $sql = "SELECT id, username, role FROM users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo json_encode([
            "status" => "success",
            "message" => "Login successful",
            "user" => $user
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid username or password!"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Please fill in all fields."
    ]);
}
?>