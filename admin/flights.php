<?php
// admin/flights.php
require_once '../includes/functions.php';
require_once '../config/db.php';
requireAdmin();

$action = $_GET['action'] ?? 'list';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'])) {
        die("CSRF validation failed");
    }

    $airline_id = $_POST['airline_id'];
    $flight_number = sanitize($_POST['flight_number']);
    $source_id = $_POST['source_id'];
    $destination_id = $_POST['destination_id'];
    $departure_time = $_POST['departure_time'];
    $arrival_time = $_POST['arrival_time'];
    $price_economy = $_POST['price_economy'];
    $price_business = $_POST['price_business'];
    $status = $_POST['status'];
    $total_seats = $_POST['total_seats'];
    $id = $_POST['id'] ?? null;

    if ($id) {
        $sql = "UPDATE flights SET airline_id=?, flight_number=?, source_id=?, destination_id=?, departure_time=?, arrival_time=?, price_economy=?, price_business=?, status=?, total_seats=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$airline_id, $flight_number, $source_id, $destination_id, $departure_time, $arrival_time, $price_economy, $price_business, $status, $total_seats, $id]);
        setFlashMessage('success', 'Flight updated');
    } else {
        $sql = "INSERT INTO flights (airline_id, flight_number, source_id, destination_id, departure_time, arrival_time, price_economy, price_business, status, total_seats) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$airline_id, $flight_number, $source_id, $destination_id, $departure_time, $arrival_time, $price_economy, $price_business, $status, $total_seats]);
        setFlashMessage('success', 'Flight added');
    }
    header("Location: flights.php");
    exit;
}

if ($action === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM flights WHERE id=?");
    try {
        $stmt->execute([$_GET['id']]);
        setFlashMessage('success', 'Flight deleted');
    } catch(Exception $e) {
        setFlashMessage('error', 'Cannot delete flight. Existing bookings may exist.');
    }
    header("Location: flights.php");
    exit;
}

// Data for Dropdowns
$airlines = $pdo->query("SELECT * FROM airlines ORDER BY name")->fetchAll();
$airports = $pdo->query("SELECT * FROM airports ORDER BY name")->fetchAll();

include '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Manage Flights</h2>
    <?php if ($action === 'list'): ?>
        <a href="flights.php?action=create" class="btn btn-primary">Scheduled Flight</a>
    <?php else: ?>
        <a href="flights.php" class="btn btn-primary">Back to List</a>
    <?php endif; ?>
</div>

<?php if ($action === 'create' || $action === 'edit'): 
    $flight = null;
    if ($action === 'edit' && isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM flights WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $flight = $stmt->fetch();
    }
?>
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <h3><?php echo $action === 'create' ? 'Add Flight' : 'Edit Flight'; ?></h3>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <?php if ($flight): ?>
                <input type="hidden" name="id" value="<?php echo $flight['id']; ?>">
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Airline</label>
                    <select name="airline_id" required>
                        <?php foreach($airlines as $a): ?>
                            <option value="<?php echo $a['id']; ?>" <?php echo ($flight && $flight['airline_id'] == $a['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($a['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Flight Number</label>
                    <input type="text" name="flight_number" value="<?php echo $flight['flight_number'] ?? ''; ?>" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Source</label>
                    <select name="source_id" required>
                        <?php foreach($airports as $a): ?>
                            <option value="<?php echo $a['id']; ?>" <?php echo ($flight && $flight['source_id'] == $a['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($a['name'] . ' (' . $a['city'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Destination</label>
                    <select name="destination_id" required>
                        <?php foreach($airports as $a): ?>
                            <option value="<?php echo $a['id']; ?>" <?php echo ($flight && $flight['destination_id'] == $a['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($a['name'] . ' (' . $a['city'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Departure</label>
                    <input type="datetime-local" name="departure_time" value="<?php echo $flight ? date('Y-m-d\TH:i', strtotime($flight['departure_time'])) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Arrival</label>
                    <input type="datetime-local" name="arrival_time" value="<?php echo $flight ? date('Y-m-d\TH:i', strtotime($flight['arrival_time'])) : ''; ?>" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Price (Economy)</label>
                    <input type="number" step="0.01" name="price_economy" value="<?php echo $flight['price_economy'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Price (Business)</label>
                    <input type="number" step="0.01" name="price_business" value="<?php echo $flight['price_business'] ?? ''; ?>">
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option <?php echo ($flight && $flight['status'] == 'Scheduled') ? 'selected' : ''; ?>>Scheduled</option>
                        <option <?php echo ($flight && $flight['status'] == 'Delayed') ? 'selected' : ''; ?>>Delayed</option>
                        <option <?php echo ($flight && $flight['status'] == 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Total Seats</label>
                    <input type="number" name="total_seats" value="<?php echo $flight['total_seats'] ?? '100'; ?>" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 20px;">Save Flight</button>
        </form>
    </div>

<?php else: 
    $flights = $pdo->query("
        SELECT f.*, 
               a.name as airline_name, 
               src.city as src_city, 
               dest.city as dest_city 
        FROM flights f
        JOIN airlines a ON f.airline_id = a.id
        JOIN airports src ON f.source_id = src.id
        JOIN airports dest ON f.destination_id = dest.id
        ORDER BY f.departure_time DESC
    ")->fetchAll();
?>
    <div class="card" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Airline</th>
                    <th>No.</th>
                    <th>Route</th>
                    <th>Dep. Time</th>
                    <th>Status</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($flights as $f): ?>
                <tr>
                    <td><?php echo htmlspecialchars($f['airline_name']); ?></td>
                    <td><?php echo htmlspecialchars($f['flight_number']); ?></td>
                    <td><?php echo htmlspecialchars($f['src_city'] . ' ➝ ' . $f['dest_city']); ?></td>
                    <td><?php echo date('M d, H:i', strtotime($f['departure_time'])); ?></td>
                    <td>
                        <span class="<?php echo $f['status'] === 'Cancelled' ? 'text-danger' : ($f['status'] === 'Delayed' ? 'text-warning' : 'text-success'); ?>">
                            <?php echo $f['status']; ?>
                        </span>
                    </td>
                    <td>Rs. <?php echo number_format($f['price_economy']); ?></td>
                    <td>
                        <a href="flights.php?action=edit&id=<?php echo $f['id']; ?>">Edit</a>
                        <a href="flights.php?action=delete&id=<?php echo $f['id']; ?>" style="color: var(--danger); margin-left:10px;" onclick="return confirm('Delete?');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
