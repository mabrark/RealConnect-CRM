<?php
header("Content-Type: application/json");
require_once("../config/database.php");

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? null;
$status = $data['status'] ?? 'new';
$notes = $data['notes'] ?? '';

try {
    $stmt = $db->prepare("UPDATE leads SET status=?, notes=? WHERE id=?");
    $stmt->execute([$status, $notes, $id]);
    echo json_encode(["success" => true, "message" => "Lead updated"]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>
