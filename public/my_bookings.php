<?php include '../includes/header.php'; ?>
<?php
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->execute([$id]);
    echo "Booking deleted";
}

$stmt = $pdo->query("SELECT b.*, f.flight_number FROM bookings b JOIN flights f ON b.flight_id = f.id");
echo "<table><tr><th>Flight No</th><th>Passenger</th><th>Actions</th></tr>";
while ($row = $stmt->fetch()) {
    echo "<tr><td>" . htmlspecialchars($row['flight_number']) . "</td><td>" . htmlspecialchars($row['passenger_name']) . "</td><td><a href='my_bookings.php?delete_id={$row['id']}' onclick='return confirm(\"Delete?\")'>Delete</a></td></tr>";
}
echo "</table>";
?>
<?php include '../includes/footer.php'; ?>