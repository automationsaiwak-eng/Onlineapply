<?php
require_once 'config.php';

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    redirect('index.php');
}

$user_id = $_SESSION['user_id'];
$error = "";
$success = "";

// Check if already has a pending application
$stmt = $pdo->prepare("SELECT id FROM applications WHERE user_id = ? AND status IN ('Pending', 'Under Review')");
$stmt->execute([$user_id]);
if ($stmt->fetch()) {
    $error = "You already have an active application under process.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($error)) {
    $income = sanitize($_POST['income']);
    $employment = sanitize($_POST['employment_status']);
    
    // File Upload Handling
    $target_dir = "assets/uploads/";
    $file_name = time() . "_" . basename($_FILES["document"]["name"]);
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check file size (e.g., 5MB max)
    if ($_FILES["document"]["size"] > 5000000) {
        $error = "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats
    if($fileType != "pdf" && $fileType != "jpg" && $fileType != "png" && $fileType != "jpeg") {
        $error = "Only PDF, JPG, JPEG, & PNG files are allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["document"]["tmp_name"], $target_file)) {
            // Insert into Database
            $stmt = $pdo->prepare("INSERT INTO applications (user_id, income, employment_status, documents) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $income, $employment, $target_file])) {
                $success = "Your application has been submitted successfully!";
            } else {
                $error = "Database error. Please try again.";
            }
        } else {
            $error = "Sorry, there was an error uploading your file.";
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                <h4 class="fw-bold mb-0" style="color: var(--gov-blue);">Online Welfare Application</h4>
                <p class="text-muted small">Please fill in the correct information to avoid rejection.</p>
            </div>
            <div class="card-body p-4">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php else: ?>
                    <?php if (!$error || strpos($error, 'active application') === false): ?>
                    <form method="POST" action="apply.php" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        <div class="row">
                            <!-- Personal Info Summary (Read-only) -->
                            <div class="col-12 mb-4">
                                <h6 class="fw-bold text-uppercase small text-muted border-bottom pb-2">Part 1: Personal Details Confirmation</h6>
                                <p class="mb-0 small">Information will be fetched from your profile registration.</p>
                            </div>

                            <div class="col-12 mb-4">
                                <h6 class="fw-bold text-uppercase small text-muted border-bottom pb-2">Part 2: Socio-Economic Information</h6>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Total Monthly Family Income (PKR)</label>
                                        <input type="number" name="income" class="form-control" required placeholder="e.g. 25000">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Employment Status</label>
                                        <select name="employment_status" class="form-select" required>
                                            <option value="">Select Status</option>
                                            <option value="Unemployed">Unemployed</option>
                                            <option value="Daily Wager">Daily Wager</option>
                                            <option value="Private Job">Private Job</option>
                                            <option value="Self Employed">Self Employed</option>
                                            <option value="Others">Others</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 mb-4">
                                <h6 class="fw-bold text-uppercase small text-muted border-bottom pb-2">Part 3: Document Upload</h6>
                                <div class="mb-3">
                                    <label class="form-label">Income Certificate / Utility Bill (PDF or Image)</label>
                                    <input type="file" name="document" class="form-control" required>
                                    <div class="form-text">Proof of income or residency is required for verification.</div>
                                </div>
                            </div>

                            <div class="col-12 mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="declare" required>
                                    <label class="form-check-label small" for="declare">
                                        I hereby declare that all the information provided is correct to the best of my knowledge. I understand that providing false information will lead to legal action and rejection of application.
                                    </label>
                                </div>
                            </div>

                            <div class="col-12 d-grid">
                                <button type="submit" class="btn btn-success btn-lg fw-bold">SUBMIT APPLICATION</button>
                            </div>
                        </div>
                    </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
