<?php
// admin/bookings.php
require_once '../includes/functions.php';
require_once '../config/db.php';
requireAdmin();

$bookings = $pdo->query("
    SELECT b.*, 
           f.flight_number, 
           src.city as src_city, 
           dest.city as dest_city,
           u.email as user_email
    FROM bookings b
    JOIN flights f ON b.flight_id = f.id
    JOIN airports src ON f.source_id = src.id
    JOIN airports dest ON f.destination_id = dest.id
    JOIN users u ON b.user_id = u.id
    ORDER BY b.booking_date DESC
")->fetchAll();

include '../includes/header.php';
?>

<h2>All Bookings</h2>

<div class="card" style="overflow-x: auto; margin-top: 20px;">
    <table>
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Passenger</th>
                <th>User Email</th>
                <th>Flight No</th>
                <th>Route</th>
                <th>Class</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $b): ?>
            <tr>
                <td>#<?php echo $b['id']; ?></td>
                <td><?php echo htmlspecialchars($b['passenger_name']); ?></td>
                <td><?php echo htmlspecialchars($b['user_email']); ?></td>
                <td><?php echo htmlspecialchars($b['flight_number']); ?></td>
                <td><?php echo htmlspecialchars($b['src_city'] . ' ➝ ' . $b['dest_city']); ?></td>
                <td><?php echo $b['seat_class']; ?></td>
                <td><?php echo date('Y-m-d H:i', strtotime($b['booking_date'])); ?></td>
                <td><?php echo $b['status']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
