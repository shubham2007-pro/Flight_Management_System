<?php
// public/book.php
require_once '../includes/functions.php';
require_once '../config/db.php';
requireLogin();

$flight_id = $_GET['flight_id'] ?? null;
if (!$flight_id) {
    header("Location: search.php");
    exit;
}

$stmt = $pdo->prepare("SELECT f.*, a.name as airline_name, src.city as src_city, dest.city as dest_city 
                       FROM flights f
                       JOIN airlines a ON f.airline_id = a.id
                       JOIN airports src ON f.source_id = src.id
                       JOIN airports dest ON f.destination_id = dest.id
                       WHERE f.id = ?");
$stmt->execute([$flight_id]);
$flight = $stmt->fetch();

if (!$flight) {
    die("Flight not found.");
}

// Handle Booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'])) {
        die("CSRF invalid");
    }

    $passenger_name = sanitize($_POST['passenger_name']);
    $seat_class = $_POST['seat_class'];
    $user_id = $_SESSION['user_id'];

    // Check availability (Basic check)
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE flight_id = ? AND status='Booked'");
    $countStmt->execute([$flight_id]);
    $booked_seats = $countStmt->fetchColumn();

    if ($booked_seats >= $flight['total_seats']) {
        setFlashMessage('error', 'Sorry, this flight is fully booked.');
    } else {
        $bookStmt = $pdo->prepare("INSERT INTO bookings (user_id, flight_id, passenger_name, seat_class) VALUES (?, ?, ?, ?)");
        $bookStmt->execute([$user_id, $flight_id, $passenger_name, $seat_class]);
        
        setFlashMessage('success', 'Flight booked successfully!');
        header("Location: profile.php");
        exit;
    }
}

include '../includes/header.php';
?>

<div class="container">
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h2 style="margin-bottom: 20px;">Confirm Booking</h2>
        
        <div style="background: #2c2c2c; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            <h3><?php echo htmlspecialchars($flight['airline_name']); ?> (<?php echo $flight['flight_number']; ?>)</h3>
            <p><?php echo $flight['src_city']; ?> ➝ <?php echo $flight['dest_city']; ?></p>
            <p>Date: <?php echo date('M d, Y H:i', strtotime($flight['departure_time'])); ?></p>
            <p>Status: <span style="color: <?php 
                echo $flight['status'] === 'Delayed' ? '#ffc107' : ($flight['status'] === 'Cancelled' ? '#dc3545' : '#28a745'); 
            ?>;"><?php echo $flight['status']; ?></span></p>
        </div>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            
            <div class="form-group">
                <label>Passenger Name</label>
                <input type="text" name="passenger_name" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" required>
            </div>

            <div class="form-group">
                <label>Class</label>
                <select name="seat_class">
                    <option value="Economy">Economy (Rs. <?php echo number_format($flight['price_economy']); ?>)</option>
                    <?php if ($flight['price_business']): ?>
                        <option value="Business">Business (Rs. <?php echo number_format($flight['price_business']); ?>)</option>
                    <?php endif; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Confirm Booking</button>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
