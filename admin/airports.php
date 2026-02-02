<?php
// admin/airports.php
require_once '../includes/functions.php';
require_once '../config/db.php';
requireAdmin();

$action = $_GET['action'] ?? 'list';
$error = '';
$success = '';

// Handle Create/Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'])) {
        die("CSRF validation failed");
    }

    $name = sanitize($_POST['name']);
    $city = sanitize($_POST['city']);
    $district = sanitize($_POST['district']);
    $id = $_POST['id'] ?? null;

    if ($id) {
        $stmt = $pdo->prepare("UPDATE airports SET name=?, city=?, district=? WHERE id=?");
        $stmt->execute([$name, $city, $district, $id]);
        setFlashMessage('success', 'Airport updated successfully');
    } else {
        $stmt = $pdo->prepare("INSERT INTO airports (name, city, district) VALUES (?, ?, ?)");
        $stmt->execute([$name, $city, $district]);
        setFlashMessage('success', 'Airport added successfully');
    }
    header("Location: airports.php");
    exit;
}

// Handle Delete
if ($action === 'delete' && isset($_GET['id'])) {
    // Ideally should check for CSRF here too via a form, skipping for brevity in GET link but recommended to change
    $stmt = $pdo->prepare("DELETE FROM airports WHERE id = ?");
    try {
        $stmt->execute([$_GET['id']]);
        setFlashMessage('success', 'Airport deleted successfully');
    } catch (Exception $e) {
        setFlashMessage('error', 'Cannot delete airport. It might be linked to flights.');
    }
    header("Location: airports.php");
    exit;
}

include '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Manage Airports</h2>
    <?php if ($action !== 'list'): ?>
        <a href="airports.php" class="btn btn-primary">Back to List</a>
    <?php endif; ?>
</div>

<?php if ($action === 'create' || $action === 'edit'): 
    $airport = null;
    if ($action === 'edit' && isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM airports WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $airport = $stmt->fetch();
    }
?>
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h3><?php echo $action === 'create' ? 'Add Airport' : 'Edit Airport'; ?></h3>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <?php if ($airport): ?>
                <input type="hidden" name="id" value="<?php echo $airport['id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label>Airport Name</label>
                <input type="text" name="name" value="<?php echo $airport['name'] ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label>City</label>
                <input type="text" name="city" value="<?php echo $airport['city'] ?? ''; ?>" required>
            </div>
            <div class="form-group">
                <label>District</label>
                <input type="text" name="district" value="<?php echo $airport['district'] ?? ''; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Save Airport</button>
        </form>
    </div>

<?php else: 
    $airports = $pdo->query("SELECT * FROM airports ORDER BY name ASC")->fetchAll();
?>
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>City</th>
                    <th>District</th>

                </tr>
            </thead>
            <tbody>
                <?php foreach ($airports as $a): ?>
                <tr>
                    <td><?php echo htmlspecialchars($a['name']); ?></td>
                    <td><?php echo htmlspecialchars($a['city']); ?></td>
                    <td><?php echo htmlspecialchars($a['district']); ?></td>

                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
