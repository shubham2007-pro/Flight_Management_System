<?php
include '../includes/header.php';
include '../includes/functions.php';
if (!isAdmin()) header('Location: index.php');

$name = $_GET['name'] ?? '';
$flight_number = $_GET['flight_number'] ?? '';
$booking_date = $_GET['booking_date'] ?? '';  // Assume added timestamp to bookings table if needed

$query = "SELECT b.*, u.username, f.flight_number FROM bookings b JOIN users u ON b.user_id = u.id JOIN flights f ON b.flight_id = f.id WHERE 1=1";
$params = [];
if ($name) { $query .= " AND b.passenger_name LIKE ?"; $params[] = "%$name%"; }
if ($flight_number) { $query .= " AND f.flight_number LIKE ?"; $params[] = "%$flight_number%"; }
if ($booking_date) { $query .= " AND DATE(b.created_at) = ?"; $params[] = $booking_date; }  // Add created_at column to bookings if not there

$stmt = $pdo->prepare($query);
$stmt->execute($params);
echo "<form method='GET'><input type='text' name='name' placeholder='Passenger Name'><input type='text' name='flight_number' placeholder='Flight Number'><input type='date' name='booking_date'><button>Search</button></form>";
echo "<table><tr><th>Passenger</th><th>User</th><th>Flight</th><th>Class</th><th>Status</th></tr>";
while ($row = $stmt->fetch()) {
    echo "<tr><td>" . htmlspecialchars($row['passenger_name']) . "</td><td>" . htmlspecialchars($row['username']) . "</td><td>" . htmlspecialchars($row['flight_number']) . "</td><td>" . $row['class'] . "</td><td>" . $row['status'] . "</td></tr>";
}
echo "</table>";
?>
<?php include '../includes/footer.php'; ?>