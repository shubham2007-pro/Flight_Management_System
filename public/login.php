<?php
// public/login.php
require_once '../includes/functions.php';
require_once '../config/db.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    // Hardcoded Admin Check
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['user_id'] = 'admin'; // String ID for hardcoded admin
        $_SESSION['username'] = 'Admin';
        $_SESSION['role'] = 'admin';
        
        setFlashMessage('success', 'Welcome back, Admin');
        header("Location: ../admin/index.php");
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        setFlashMessage('success', 'Welcome back, ' . $user['username']);
        
        // If a normal user somehow has admin role in DB, we still allow it, but primarily users are normal.
        header("Location: index.php");
        exit;
    } else {
        setFlashMessage('error', 'Invalid credentials');
    }
}

include '../includes/header.php';
?>

<div class="card" style="max-width: 400px; margin: 40px auto;">
    <h2 style="text-align: center; margin-bottom: 20px;">Login</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
    </form>
    <p style="text-align: center; margin-top: 15px;">
        Don't have an account? <a href="register.php">Register here</a>
    </p>
</div>

<?php include '../includes/footer.php'; ?>
