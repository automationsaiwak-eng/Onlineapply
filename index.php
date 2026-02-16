<?php
require_once 'config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    redirect('dashboard.php');
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cnic = sanitize($_POST['cnic']);
    $password = $_POST['password'];

    if (empty($cnic) || empty($password)) {
        $error = "Please enter both CNIC and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE cnic = ?");
        $stmt->execute([$cnic]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            redirect('dashboard.php');
        } else {
            $error = "Invalid CNIC or password.";
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <img src="https://img.icons8.com/color/96/000000/management.png" alt="Login Icon" class="mb-3" style="width: 80px;">
                    <h3 class="fw-bold" style="color: var(--gov-blue);">CITIZEN LOGIN</h3>
                    <p class="text-muted small">Access your welfare portal account</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="index.php">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">CNIC (National ID)</label>
                        <input type="text" name="cnic" class="form-control form-control-lg" placeholder="13 Digits (No dashes)" maxlength="13" required>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <label class="form-label fw-bold small">Password</label>
                            <a href="#" class="small text-decoration-none">Forgot?</a>
                        </div>
                        <input type="password" name="password" class="form-control form-control-lg" placeholder="••••••••" required>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold" style="background-color: var(--gov-blue); border: none;">SIGN IN</button>
                    </div>

                    <div class="text-center mt-4">
                        <p class="small text-muted">Don't have an account? <br> <a href="register.php" class="text-decoration-none fw-bold text-success">Register for New Account</a></p>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-light border-0 py-3 text-center">
                <a href="admin/login.php" class="small text-muted text-decoration-none">Admin Login</a>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelector('input[name="cnic"]').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '');
});
</script>

<?php include 'includes/footer.php'; ?>
