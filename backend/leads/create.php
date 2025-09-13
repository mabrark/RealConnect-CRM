<?php
header("Content-Type: application/json");
require_once("../config/database.php");

$data = json_decode(file_get_contents("php://input"), true);
$user_id = $data['user_id'] ?? null;
$name = $data['name'] ?? '';
$email = $data['email'] ?? '';
$phone = $data['phone'] ?? '';
$notes = $data['notes'] ?? '';

try {
    $stmt = $db->prepare("INSERT INTO leads (user_id, name, email, phone, notes) VALUES (?,?,?,?,?)");
    $stmt->execute([$user_id, $name, $email, $phone, $notes]);
    echo json_encode(["success" => true, "message" => "Lead created successfully"]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>
