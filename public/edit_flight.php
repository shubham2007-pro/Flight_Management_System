<?php include '../includes/header.php'; ?>
<?php
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM flights WHERE id = ?");
$stmt->execute([$id]);
$flight = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $airline = htmlspecialchars($_POST['airline']);
    $flight_number = htmlspecialchars($_POST['flight_number']);
    $departure_location = htmlspecialchars($_POST['departure_location']);
    $arrival_location = htmlspecialchars($_POST['arrival_location']);
    $departure_time = $_POST['departure_time'];
    $seats_available = $_POST['seats_available'];
    $stmt = $pdo->prepare("UPDATE flights SET airline = ?, flight_number = ?, departure_location = ?, arrival_location = ?, departure_time = ?, seats_available = ? WHERE id = ?");
    $stmt->execute([$airline, $flight_number, $departure_location, $arrival_location, $departure_time, $seats_available, $id]);
    header('Location: add_flight.php');
}
?>
<form method="POST">
    <input type="text" name="airline" value="<?php echo htmlspecialchars($flight['airline']); ?>" required>
    <input type="text" name="flight_number" value="<?php echo htmlspecialchars($flight['flight_number']); ?>" required>
    <input type="text" name="departure_location" value="<?php echo htmlspecialchars($flight['departure_location']); ?>" required>
    <input type="text" name="arrival_location" value="<?php echo htmlspecialchars($flight['arrival_location']); ?>" required>
    <input type="datetime-local" name="departure_time" value="<?php echo str_replace(' ', 'T', $flight['departure_time']); ?>" required>
    <input type="number" name="seats_available" value="<?php echo $flight['seats_available']; ?>" required>
    <button type="submit">Update</button>
</form>
<?php include '../includes/footer.php'; ?>