<?php
// admin/airlines.php
require_once '../includes/functions.php';
require_once '../config/db.php';
requireAdmin();

$action = $_GET['action'] ?? 'list';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'])) {
        die("CSRF validation failed");
    }

    $name = sanitize($_POST['name']);
    $id = $_POST['id'] ?? null;

    if ($id) {
        $stmt = $pdo->prepare("UPDATE airlines SET name=? WHERE id=?");
        $stmt->execute([$name, $id]);
        setFlashMessage('success', 'Airline updated');
    } else {
        $stmt = $pdo->prepare("INSERT INTO airlines (name) VALUES (?)");
        $stmt->execute([$name]);
        setFlashMessage('success', 'Airline added');
    }
    header("Location: airlines.php");
    exit;
}

if ($action === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM airlines WHERE id = ?");
    try {
        $stmt->execute([$_GET['id']]);
        setFlashMessage('success', 'Airline deleted');
    } catch(Exception $e) {
        setFlashMessage('error', 'Cannot delete airline. It has associated flights.');
    }
    header("Location: airlines.php");
    exit;
}

include '../includes/header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Manage Airlines</h2>
    <?php if ($action === 'list'): ?>
        <a href="airlines.php?action=create" class="btn btn-primary">Add New Airline</a>
    <?php else: ?>
        <a href="airlines.php" class="btn btn-primary">Back to List</a>
    <?php endif; ?>
</div>

<?php if ($action === 'create' || $action === 'edit'): 
    $airline = null;
    if ($action === 'edit' && isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM airlines WHERE id = ?");
        $stmt->execute([$_GET['id']]);
        $airline = $stmt->fetch();
    }
?>
    <div class="card" style="max-width: 500px; margin: 0 auto;">
        <h3><?php echo $action === 'create' ? 'Add Airline' : 'Edit Airline'; ?></h3>
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <?php if ($airline): ?>
                <input type="hidden" name="id" value="<?php echo $airline['id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label>Airline Name</label>
                <input type="text" name="name" value="<?php echo $airline['name'] ?? ''; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Save Airline</button>
        </form>
    </div>

<?php else:
    $airlines = $pdo->query("SELECT * FROM airlines ORDER BY name ASC")->fetchAll();
?>
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($airlines as $a): ?>
                <tr>
                    <td><?php echo htmlspecialchars($a['name']); ?></td>
                    <td>
                        <a href="airlines.php?action=edit&id=<?php echo $a['id']; ?>">Edit</a>
                        <a href="airlines.php?action=delete&id=<?php echo $a['id']; ?>" style="color: var(--danger); margin-left: 10px;" onclick="return confirm('Delete this airline?');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
