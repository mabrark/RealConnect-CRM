<?php
header("Content-Type: application/json");
require_once("../config/database.php");

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? null;

try {
    $stmt = $db->prepare("DELETE FROM leads WHERE id=?");
    $stmt->execute([$id]);
    echo json_encode(["success" => true, "message" => "Lead deleted"]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
}
?>
