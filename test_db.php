<?php
$host = '127.0.0.1';
$port = 3306;
$dbname = 'fms_db';
$username = 'root';
$password = '';

echo "Testing connection to $host:$port...\n";

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    echo "SUCCESS: Connected to database '$dbname'.\n";
} catch(PDOException $e) {
    echo "FAILURE: " . $e->getMessage() . "\n";
}

echo "\nTrying localhost...\n";
try {
    $pdo = new PDO("mysql:host=localhost;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    echo "SUCCESS: Connected to database '$dbname' via localhost.\n";
} catch(PDOException $e) {
    echo "FAILURE: " . $e->getMessage() . "\n";
}
?>
