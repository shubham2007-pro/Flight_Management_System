<?php
// public/profile.php
require_once '../includes/functions.php';
require_once '../config/db.php';
requireLogin();

$user_id = $_SESSION['user_id'];

// Handle Cancellation
if (isset($_GET['cancel_id'])) {
    $cancel_id = $_GET['cancel_id'];
    
    // Safety check: specific booking belongs to user and is NOT already cancelled
    $checkStmt = $pdo->prepare("SELECT id FROM bookings WHERE id = ? AND user_id = ? AND status = 'Booked'");
    $checkStmt->execute([$cancel_id, $user_id]);
    
    if ($checkStmt->rowCount() > 0) {
        $updateStmt = $pdo->prepare("UPDATE bookings SET status = 'Cancelled' WHERE id = ?");
        $updateStmt->execute([$cancel_id]);
        setFlashMessage('success', 'Booking #'. $cancel_id .' cancelled successfully.');
    } else {
        setFlashMessage('error', 'Unable to cancel booking.');
    }
    header("Location: profile.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT b.*, f.flight_number, f.departure_time, f.status as flight_status, src.city as src_city, dest.city as dest_city
    FROM bookings b
    JOIN flights f ON b.flight_id = f.id
    JOIN airports src ON f.source_id = src.id
    JOIN airports dest ON f.destination_id = dest.id
    WHERE b.user_id = ?
    ORDER BY b.booking_date DESC
");
$stmt->execute([$user_id]);
$my_bookings = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container">
    <h2>My Bookings</h2>
    <?php if (count($my_bookings) > 0): ?>
        <div class="card" style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Flight</th>
                        <th>Route</th>
                        <th>Departure</th>
                        <th>Passenger</th>
                        <th>Class</th>
                        <th>Booking Status</th>
                        <th>Flight Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($my_bookings as $b): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($b['flight_number']); ?></td>
                        <td><?php echo htmlspecialchars($b['src_city'] . ' ➝ ' . $b['dest_city']); ?></td>
                        <td><?php echo date('M d, H:i', strtotime($b['departure_time'])); ?></td>
                        <td><?php echo htmlspecialchars($b['passenger_name']); ?></td>
                        <td><?php echo $b['seat_class']; ?></td>
                        <td><?php echo $b['status']; ?></td>
                        <td>
                            <span style="color: <?php 
                                echo $b['flight_status'] === 'Delayed' ? '#ffc107' : ($b['flight_status'] === 'Cancelled' ? '#dc3545' : '#28a745'); 
                            ?>;">
                                <?php echo $b['flight_status']; ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($b['status'] === 'Booked'): ?>
                                <a href="profile.php?cancel_id=<?php echo $b['id']; ?>" 
                                   class="btn" 
                                   style="background:var(--danger); font-size: 0.8rem; padding: 5px 10px; color: white;"
                                   onclick="return confirm('Are you sure you want to cancel this booking?');">
                                   Cancel
                                </a>
                            <?php else: ?>
                                <span style="color: #666;">--</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p>You haven't booked any flights yet.</p>
        <a href="index.php" class="btn btn-primary">Search Flights</a>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
