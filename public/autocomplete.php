<?php
include '../config/db.php';
$query = $_GET['query'];
$stmt = $pdo->prepare("SELECT DISTINCT departure_location AS location FROM flights WHERE departure_location LIKE ? 
                      UNION SELECT DISTINCT arrival_location FROM flights WHERE arrival_location LIKE ? LIMIT 5");
$stmt->execute(["%$query%", "%$query%"]);
$results = $stmt->fetchAll(PDO::FETCH_COLUMN);
header('Content-Type: application/json');
echo json_encode($results);
?>