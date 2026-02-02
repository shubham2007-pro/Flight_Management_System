<?php
// public/search.php
require_once '../includes/functions.php';
require_once '../config/db.php';

$source_id = $_GET['source_id'] ?? '';
$destination_id = $_GET['destination_id'] ?? '';
$date = $_GET['date'] ?? '';

// Basic validation or fallback if IDs are missing but names are present (advanced) 
// For now, assume IDs are populated via the autocomplete or form submission.

$sql = "SELECT f.*, a.name as airline_name, src.city as src_city, dest.city as dest_city, src.name as src_name, dest.name as dest_name
        FROM flights f
        JOIN airlines a ON f.airline_id = a.id
        JOIN airports src ON f.source_id = src.id
        JOIN airports dest ON f.destination_id = dest.id
        WHERE f.status != 'Cancelled'";

$params = [];

if ($source_id) {
    $sql .= " AND f.source_id = ?";
    $params[] = $source_id;
}
if ($destination_id) {
    $sql .= " AND f.destination_id = ?";
    $params[] = $destination_id;
}
if ($date) {
    // Check flight date part
    $sql .= " AND DATE(f.departure_time) = ?";
    $params[] = $date;
}

$sql .= " ORDER BY f.departure_time ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$flights = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container">
    <h2>Flight Search Results</h2>
    <p style="margin-bottom: 20px;">
        Showing flights for 
        <?php echo $date ? htmlspecialchars($date) : 'Any date'; ?>
    </p>

    <?php if (count($flights) > 0): ?>
        <div style="display: grid; gap: 20px;">
            <?php foreach($flights as $f): ?>
                <div class="card" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;">
                    
                    <div style="flex: 1; min-width: 200px;">
                        <h3 style="color: var(--secondary-color);"><?php echo htmlspecialchars($f['airline_name']); ?></h3>
                        <small><?php echo htmlspecialchars($f['flight_number']); ?></small>
                    </div>

                    <div style="flex: 2; min-width: 300px; text-align: center;">
                        <div style="font-size: 1.2rem; font-weight: bold;">
                            <?php echo date('H:i', strtotime($f['departure_time'])); ?> 
                            <span style="color: #666; margin: 0 10px;">➝</span> 
                            <?php echo date('H:i', strtotime($f['arrival_time'])); ?>
                        </div>
                        <div style="color: #aaa;">
                            <?php echo htmlspecialchars($f['src_city']); ?> to <?php echo htmlspecialchars($f['dest_city']); ?>
                        </div>
                        <div style="margin-top: 5px;">
                            <span class="status-badge <?php echo strtolower($f['status']); ?>" style="padding: 2px 8px; border-radius: 4px; font-size: 0.8rem; background: <?php 
                                echo $f['status'] === 'Delayed' ? '#ffc107' : ($f['status'] === 'Cancelled' ? '#dc3545' : '#28a745'); 
                            ?>; color: <?php echo $f['status'] === 'Delayed' ? 'black' : 'white'; ?>;">
                                <?php echo $f['status']; ?>
                            </span>
                        </div>
                    </div>

                    <div style="flex: 1; min-width: 150px; text-align: right;">
                        <h3 style="color: var(--accent-color);">Rs. <?php echo number_format($f['price_economy']); ?></h3>
                        <small>Economy</small>
                    </div>

                    <div style="margin-left: 20px;">
                        <a href="book.php?flight_id=<?php echo $f['id']; ?>" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-error">
            No flights found matching your criteria. Try different dates or airports.
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
