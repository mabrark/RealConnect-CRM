<?php
header("Content-Type: application/json");
require_once("../config/database.php");

$stmt = $db->query("SELECT * FROM leads ORDER BY created_at DESC");
$leads = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($leads);
?>
