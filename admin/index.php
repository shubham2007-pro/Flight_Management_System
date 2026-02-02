<?php
// admin/index.php
require_once '../includes/functions.php';
require_once '../config/db.php';
requireAdmin();

// Fetch stats
$stats = [];
$stats['flights'] = $pdo->query("SELECT COUNT(*) FROM flights")->fetchColumn();
$stats['airports'] = $pdo->query("SELECT COUNT(*) FROM airports")->fetchColumn();
$stats['airlines'] = $pdo->query("SELECT COUNT(*) FROM airlines")->fetchColumn();
$stats['bookings'] = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();

include '../includes/header.php';
?>

<div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Admin Dashboard</h2>
    <div style="font-size: 0.9rem; color: #888;">Welcome, Admin</div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
    <div class="card" style="text-align: center;">
        <h3><?php echo $stats['flights']; ?></h3>
        <p>Scheduled Flights</p>
        <a href="flights.php" class="btn btn-primary" style="margin-top: 10px; font-size: 0.8rem;">Manage Flights</a>
    </div>
    <div class="card" style="text-align: center;">
        <h3><?php echo $stats['airports']; ?></h3>
        <p>Airports</p>
        <a href="airports.php" class="btn btn-primary" style="margin-top: 10px; font-size: 0.8rem;">Manage Airports</a>
    </div>
    <div class="card" style="text-align: center;">
        <h3><?php echo $stats['airlines']; ?></h3>
        <p>Airlines</p>
        <a href="airlines.php" class="btn btn-primary" style="margin-top: 10px; font-size: 0.8rem;">Manage Airlines</a>
    </div>
    <div class="card" style="text-align: center;">
        <h3><?php echo $stats['bookings']; ?></h3>
        <p>Total Bookings</p>
        <a href="bookings.php" class="btn btn-primary" style="margin-top: 10px; font-size: 0.8rem;">View Bookings</a>
    </div>
</div>

<div class="card">
    <h3>Quick Actions</h3>
    <ul style="list-style: none; margin-top: 10px;">
        <li style="margin-bottom: 10px;"><a href="flights.php?action=create">➕ Scheduled Flight</a></li>
    </ul>
</div>

<?php include '../includes/footer.php'; ?>
