<?php
require_once 'config.php';

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    redirect('index.php');
}

$user_id = $_SESSION['user_id'];

// Get All Applications
$stmt = $pdo->prepare("SELECT * FROM applications WHERE user_id = ? ORDER BY submitted_at DESC");
$stmt->execute([$user_id]);
$applications = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4 overflow-hidden">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold mb-0" style="color: var(--gov-blue);">My Applications</h4>
                        <p class="text-muted small">Track the history and status of your welfare requests.</p>
                    </div>
                    <a href="apply.php" class="btn btn-success btn-sm fw-bold">New Application</a>
                </div>
            </div>
            <div class="card-body p-4">
                <?php if (empty($applications)): ?>
                    <div class="text-center py-5">
                        <img src="https://img.icons8.com/color/96/000000/nothing-found.png" class="mb-3" style="width: 60px;">
                        <p class="text-muted">You haven't submitted any applications yet.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>App #</th>
                                    <th>Submitted On</th>
                                    <th>Income</th>
                                    <th>Employment</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($applications as $app): ?>
                                    <tr>
                                        <td class="fw-bold text-muted small">#WEL-<?php echo $app['id']; ?></td>
                                        <td class="small"><?php echo date('d M, Y', strtotime($app['submitted_at'])); ?></td>
                                        <td>PKR <?php echo number_format($app['income']); ?></td>
                                        <td><span class="badge bg-light text-dark border"><?php echo $app['employment_status']; ?></span></td>
                                        <td>
                                            <?php 
                                            $status_class = "bg-secondary";
                                            if ($app['status'] == "Pending") $status_class = "bg-warning text-dark";
                                            elseif ($app['status'] == "Under Review") $status_class = "bg-info text-white";
                                            elseif ($app['status'] == "Approved") $status_class = "bg-success";
                                            elseif ($app['status'] == "Rejected") $status_class = "bg-danger";
                                            ?>
                                            <span class="badge <?php echo $status_class; ?>"><?php echo $app['status']; ?></span>
                                        </td>
                                        <td class="small text-muted">
                                            <?php echo !empty($app['remarks']) ? $app['remarks'] : "No remarks yet"; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
