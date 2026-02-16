<?php
require_once 'config.php';

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    redirect('index.php');
}

$user_id = $_SESSION['user_id'];

// Get User Info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get Latest Application Status
$stmt = $pdo->prepare("SELECT status FROM applications WHERE user_id = ? ORDER BY submitted_at DESC LIMIT 1");
$stmt->execute([$user_id]);
$app = $stmt->fetch();
$app_status = $app ? $app['status'] : "No Application Submitted";

include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-4 mb-4">
        <!-- Profile Card -->
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <img src="https://img.icons8.com/color/96/000000/user-male-circle--v1.png" alt="User" style="width: 80px;">
                </div>
                <h4 class="fw-bold mb-1"><?php echo $user['full_name']; ?></h4>
                <p class="text-muted small mb-3">CNIC: <?php echo $user['cnic']; ?></p>
                <hr>
                <div class="text-start small">
                    <p class="mb-1"><strong>Email:</strong> <?php echo $user['email']; ?></p>
                    <p class="mb-1"><strong>Phone:</strong> <?php echo $user['phone']; ?></p>
                    <p class="mb-0"><strong>Address:</strong> <?php echo $user['address']; ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <!-- Welcome Messages -->
        <div class="alert alert-primary bg-white shadow-sm border-0 rounded-3 p-4 mb-4 d-flex align-items-center">
            <div class="me-4 d-none d-md-block">
                <img src="https://img.icons8.com/color/96/000000/diploma.png" style="width: 60px;">
            </div>
            <div>
                <h4 class="fw-bold text-primary mb-1">Welcome back, <?php echo explode(' ', $user['full_name'])[0]; ?>!</h4>
                <p class="text-muted mb-0">Manage your welfare applications and track your benefits here.</p>
            </div>
        </div>

        <div class="row">
            <!-- Status Card -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 rounded-3 h-100">
                    <div class="card-body p-4 text-center">
                        <h6 class="text-muted text-uppercase small fw-bold mb-3">Current Application Status</h6>
                        <div class="mb-3">
                            <?php 
                            $status_class = "bg-secondary";
                            if ($app_status == "Pending") $status_class = "bg-warning text-dark";
                            elseif ($app_status == "Under Review") $status_class = "bg-info text-white";
                            elseif ($app_status == "Approved") $status_class = "bg-success";
                            elseif ($app_status == "Rejected") $status_class = "bg-danger";
                            ?>
                            <span class="badge <?php echo $status_class; ?> fs-5 px-3 py-2"><?php echo $app_status; ?></span>
                        </div>
                        <a href="status.php" class="btn btn-outline-primary btn-sm">View Details</a>
                    </div>
                </div>
            </div>

            <!-- Quick Action Card -->
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm border-0 rounded-3 h-100 bg-success text-white">
                    <div class="card-body p-4 text-center d-flex flex-column justify-content-center align-items-center">
                        <h6 class="text-uppercase small fw-bold mb-3 text-white-50">New Opportunity</h6>
                        <h5 class="fw-bold mb-4">Submit Welfare Application</h5>
                        <a href="apply.php" class="btn btn-light fw-bold px-4">APPLY NOW</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
