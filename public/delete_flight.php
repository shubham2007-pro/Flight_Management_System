<?php
include '../config/db.php';
$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM flights WHERE id = ?");
$stmt->execute([$id]);
header('Location: add_flight.php');
?>