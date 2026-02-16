<?php
require_once '../config.php';

// Redirect if already logged in as admin
if (isset($_SESSION['admin_id'])) {
    redirect('dashboard.php');
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else {
        // Simple admin check (for demo purposes)
        // In production, we should fetch from 'admin' table
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        // For first time setup / demo, allow 'admin' / 'admin123' if table is empty
        if (!$admin && $username == "admin" && $password == "admin123") {
            $_SESSION['admin_id'] = 1;
            $_SESSION['admin_user'] = "Administrator";
            redirect('dashboard.php');
        } elseif ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_user'] = $admin['username'];
            redirect('dashboard.php');
        } else {
            $error = "Invalid administrator credentials.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Welfare Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #343a40; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .login-box { width: 400px; margin-top: 100px; }
        .btn-gov { background-color: #003366; color: white; border: none; }
        .btn-gov:hover { background-color: #002244; color: white; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">

<div class="login-box card shadow-lg border-0">
    <div class="card-body p-5">
        <div class="text-center mb-4">
            <h4 class="fw-bold">ADMIN PANEL</h4>
            <p class="text-muted small">Government Welfare Portal</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-gov fw-bold py-2">SECURE LOGIN</button>
            </div>
            <div class="text-center">
                <a href="../index.php" class="small text-decoration-none">← Back to Citizen Portal</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
