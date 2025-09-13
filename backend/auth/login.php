<?php
session_start();
header("Content-Type: application/json");
require_once("../config/database.php");

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

$stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION["user"] = [
        "id" => $user["id"],
        "name" => $user["name"],
        "role" => $user["role"]
    ];
    echo json_encode(["success" => true, "user" => $_SESSION["user"]]);
} else {
    echo json_encode(["success" => false, "message" => "Invalid credentials"]);
}
?>
