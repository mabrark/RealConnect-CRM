<?php
header("Content-Type: application/json");
require_once("../config/database.php");

$stmt = $db->query("SELECT * FROM listings ORDER BY created_at DESC");
$listings = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($listings);
?>
