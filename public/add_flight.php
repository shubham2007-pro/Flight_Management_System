<?php include '../includes/header.php'; ?>

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $airline = htmlspecialchars($_POST['airline']);
    $flight_number = htmlspecialchars($_POST['flight_number']);
    $departure_location = htmlspecialchars($_POST['departure_location']);
    $arrival_location = htmlspecialchars($_POST['arrival_location']);
    $departure_time = $_POST['departure_time'];
    $seats_available = $_POST['seats_available'];
    $stmt = $pdo->prepare("INSERT INTO flights (airline, flight_number, departure_location, arrival_location, departure_time, seats_available) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$airline, $flight_number, $departure_location, $arrival_location, $departure_time, $seats_available]);
    echo "Flight added";
}
?>
<form method="POST">
    <input type="text" name="airline" placeholder="Airline" required>
    <input type="text" name="flight_number" placeholder="Flight Number" required>
    <input type="text" name="departure_location" placeholder="Departure Location" required>
    <input type="text" name="arrival_location" placeholder="Arrival Location" required>
    <input type="datetime-local" name="departure_time" required>
    <input type="number" name="seats_available" value="100" required>
    <button type="submit">Add</button>
</form>
<h2>Flights List</h2>
<?php
$stmt = $pdo->query("SELECT * FROM flights");
echo "<table><tr><th>ID</th><th>Airline</th><th>Flight No</th><th>From</th><th>To</th><th>Depart</th><th>Seats</th><th>Actions</th></tr>";
while ($row = $stmt->fetch()) {
    echo "<tr><td>{$row['id']}</td><td>" . htmlspecialchars($row['airline']) . "</td><td>" . htmlspecialchars($row['flight_number']) . "</td><td>" . htmlspecialchars($row['departure_location']) . "</td><td>" . htmlspecialchars($row['arrival_location']) . "</td><td>{$row['departure_time']}</td><td>{$row['seats_available']}</td><td><a href='edit_flight.php?id={$row['id']}'>Edit</a> | <a href='delete_flight.php?id={$row['id']}' onclick='return confirm(\"Delete?\")'>Delete</a></td></tr>";
}
echo "</table>";
?>
<?php include '../includes/footer.php'; ?>