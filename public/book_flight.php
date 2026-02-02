<?php include '../includes/header.php'; ?>
<?php
$csrf = generateCsrfToken();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!validateCsrfToken($_POST['csrf'])) die("Invalid CSRF");
    $flight_id = $_POST['flight_id'];
    $passenger_name = htmlspecialchars($_POST['passenger_name']);
    $stmt = $pdo->prepare("INSERT INTO bookings (flight_id, passenger_name) VALUES (?, ?)");
    $stmt->execute([$flight_id, $passenger_name]);
    echo "Booked!";
}
?>
<form method="POST">
    <input type="hidden" name="csrf" value="<?php echo $csrf; ?>">
    <select name="flight_id" required>
        <?php
        $stmt = $pdo->query("SELECT id, flight_number FROM flights");
        while ($row = $stmt->fetch()) echo "<option value='{$row['id']}'>" . htmlspecialchars($row['flight_number']) . "</option>";
        ?>
    </select>
    <input type="text" name="passenger_name" placeholder="Passenger Name" required>
    <button type="submit">Book</button>
</form>
<?php include '../includes/footer.php'; ?>