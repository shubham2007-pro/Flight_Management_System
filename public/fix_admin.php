<?php
require_once '../config/db.php';

$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    // strict check for username 'admin'
    $stmt = $pdo->prepare("UPDATE users SET password = :pass WHERE username = 'admin'");
    $stmt->execute(['pass' => $hash]);

    if ($stmt->rowCount() > 0) {
        echo "Admin password updated successfully to: " . $password . "<br>";
        echo "Hash: " . $hash;
    } else {
        // If rowCount is 0, maybe the user doesn't exist or password was same.
        // Let's try to insert if not exists just in case.
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = 'admin'");
        $stmt->execute();
        if ($stmt->rowCount() == 0) {
           $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES ('admin', 'admin@fms.com', :pass, 'admin')");
           $stmt->execute(['pass' => $hash]);
           echo "Admin user created with password: " . $password;
        } else {
           echo "Admin password was already set to this, or could not be updated.";
        }
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
