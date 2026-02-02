<?php
// public/ajax_search_airports.php
require_once '../config/db.php';

if (isset($_GET['term'])) {
    $term = $_GET['term'] . '%';
    $stmt = $pdo->prepare("SELECT id, name, city, code FROM airports WHERE name LIKE ? OR city LIKE ? LIMIT 10");
    $stmt->execute([$term, $term]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Return simple JSON
    echo json_encode($results);
}
?>
