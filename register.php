<?php
require_once 'config.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = sanitize($_POST['full_name']);
    $cnic = sanitize($_POST['cnic']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $address = sanitize($_POST['address']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Basic Validation
    if (empty($full_name) || empty($cnic) || empty($phone) || empty($email) || empty($password) || empty($address)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($cnic) !== 13) {
        $error = "CNIC must be 13 digits.";
    } else {
        // Check if CNIC already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE cnic = ?");
        $stmt->execute([$cnic]);
        if ($stmt->fetch()) {
            $error = "This CNIC is already registered.";
        } else {
            // Hash password and insert
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, cnic, phone, email, password, address) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$full_name, $cnic, $phone, $email, $hashed_password, $address])) {
                $success = "Registration successful! You can now <a href='index.php'>login</a>.";
            } else {
                $error = "Something went wrong. Please try again.";
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-body p-5">
                <h3 class="card-title text-center fw-bold mb-4" style="color: var(--gov-blue);">Citizen Registration</h3>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" action="register.php" class="needs-validation" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" placeholder="Enter Full Name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">CNIC (National ID)</label>
                            <input type="text" name="cnic" class="form-control" placeholder="13 Digits without dashes" pattern="\d{13}" maxlength="13" required>
                            <div class="form-text">Format: 1234567890123</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" placeholder="03XXXXXXXXX" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="example@email.com" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Permanent Address</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Enter complete address" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required minlength="6">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-success btn-lg fw-bold">REGISTER NOW</button>
                    </div>

                    <div class="text-center mt-3">
                        <p class="small text-muted">Already have an account? <a href="index.php" class="text-decoration-none fw-bold">Login here</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// CNIC simple validation on frontend
document.querySelector('input[name="cnic"]').addEventListener('input', function(e) {
    this.value = this.value.replace(/[^0-9]/g, '');
});

// Bootstrap validation
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation')
  Array.prototype.slice.call(forms)
    .forEach(function (form) {
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        }
        form.classList.add('was-validated')
      }, false)
    })
})()
</script>

<?php include 'includes/footer.php'; ?>
