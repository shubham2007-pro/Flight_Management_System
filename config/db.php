<?php
if (!defined('APP_ROOT')) {
    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://');
    $host = $_SERVER['HTTP_HOST'];
    
    $proj_root_phys = str_replace('\\', '/', dirname(__DIR__));
    
    $curr_script_phys = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME']);
    
    $curr_script_web = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);

    $diff = str_ireplace($proj_root_phys, '', $curr_script_phys);

    $web_root = substr($curr_script_web, 0, strlen($curr_script_web) - strlen($diff));
    
    $web_root = rtrim($web_root, '/') . '/';
    
    define('APP_ROOT', $protocol . $host . $web_root);
}

// $host = 'localhost'; // 
// $dbname = 'fms_db';
// $username = 'root';
// $password = ''; // Default XAMPP password

$host = 'localhost';
$dbname = 'np03cs4a240167';
$username = 'np03cs4a240167';
$password = 'kuSSGPgtlF';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Check if it's a connection refused error
    if (strpos($e->getMessage(), 'target machine actively refused') !== false) {
        die("<h1>Database Connection Error</h1>
             <p>Could not connect to MySQL. Please make sure <b>MySQL is running</b> in your XAMPP Control Panel.</p>
             <p>Error details: " . $e->getMessage() . "</p>");
    }
    die("ERROR: Could not connect. " . $e->getMessage());
}
?>
