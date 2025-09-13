<?php
header("Content-Type: application/json");
require_once("../config/database.php");

$data = json_decode(file_get_contents("php://input"), true);
$type = $data['type'] ?? null;
$location = $data['location'] ?? null;
$min_price = $data['min_price'] ?? 0;
$max_price = $data['max_price'] ?? 999999999;

$query = "SELECT * FROM listings WHERE price BETWEEN ? AND ?";
$params = [$min_price, $max_price];

if ($type) {
    $query .= " AND type = ?";
    $params[] = $type;
}
if ($location) {
    $query .= " AND location LIKE ?";
    $params[] = "%$location%";
}

$stmt = $db->prepare($query);
$stmt->execute($params);
$listings = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($listings);
?>
