<?php
require_once '../config.php';

// Auth Check
if (!isset($_SESSION['admin_id'])) {
    redirect('login.php');
}

// Handle Status Update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $id = $_POST['app_id'];
    $status = $_POST['status'];
    $remarks = sanitize($_POST['remarks']);

    $stmt = $pdo->prepare("UPDATE applications SET status = ?, remarks = ? WHERE id = ?");
    $stmt->execute([$status, $remarks, $id]);
    $success_msg = "Application #$id updated successfully.";
}

// Filter and Search
$search = isset($_GET['search']) ? sanitize($_GET['search']) : "";
$filter = isset($_GET['filter']) ? sanitize($_GET['filter']) : "";

$query = "SELECT a.*, u.full_name, u.cnic, u.phone FROM applications a JOIN users u ON a.user_id = u.id WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (u.cnic LIKE ? OR u.full_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($filter)) {
    $query .= " AND a.status = ?";
    $params[] = $filter;
}

$query .= " ORDER BY a.submitted_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$applications = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Applications - Admin Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #343a40; color: white; width: 250px; position: fixed; }
        .content { margin-left: 250px; padding: 20px; }
        .nav-link { color: #c2c7d0; }
        .nav-link:hover, .nav-link.active { color: #fff; background: rgba(255,255,255,0.1); }
    </style>
</head>
<body>

<div class="sidebar d-flex flex-column p-3">
    <h4 class="text-center mb-4 fw-bold text-white py-3 border-bottom border-secondary">ADMIN PANEL</h4>
    <ul class="nav nav-pills flex-column mb-auto">
        <li><a href="dashboard.php" class="nav-link mb-2"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
        <li><a href="applications.php" class="nav-link active mb-2"><i class="bi bi-file-earmark-text me-2"></i> Applications</a></li>
        <li><a href="../logout.php" class="nav-link text-danger mt-4"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
    </ul>
</div>

<div class="content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Manage Welfare Applications</h3>
        <a href="dashboard.php" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Back to Stats</a>
    </div>

    <?php if (isset($success_msg)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $success_msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Search & Filter -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="applications.php" class="row g-3">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Search by CNIC or Name..." value="<?php echo $search; ?>">
                </div>
                <div class="col-md-3">
                    <select name="filter" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="Pending" <?php if($filter=="Pending") echo "selected"; ?>>Pending</option>
                        <option value="Under Review" <?php if($filter=="Under Review") echo "selected"; ?>>Under Review</option>
                        <option value="Approved" <?php if($filter=="Approved") echo "selected"; ?>>Approved</option>
                        <option value="Rejected" <?php if($filter=="Rejected") echo "selected"; ?>>Rejected</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
                <div class="col-md-2 d-grid">
                    <a href="applications.php" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Applications Table -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-3">CNIC / Name</th>
                            <th>Submitted</th>
                            <th>Income</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $app): ?>
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-bold"><?php echo $app['cnic']; ?></div>
                                    <div class="small text-muted"><?php echo $app['full_name']; ?></div>
                                </td>
                                <td class="small"><?php echo date('d M Y', strtotime($app['submitted_at'])); ?></td>
                                <td>PKR <?php echo number_format($app['income']); ?></td>
                                <td>
                                    <?php 
                                    $s_class = "bg-secondary";
                                    if ($app['status'] == "Pending") $s_class = "bg-warning text-dark";
                                    elseif ($app['status'] == "Under Review") $s_class = "bg-info";
                                    elseif ($app['status'] == "Approved") $s_class = "bg-success";
                                    elseif ($app['status'] == "Rejected") $s_class = "bg-danger";
                                    ?>
                                    <span class="badge <?php echo $s_class; ?>"><?php echo $app['status']; ?></span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#reviewModal<?php echo $app['id']; ?>">
                                        Review
                                    </button>

                                    <!-- Review Modal -->
                                    <div class="modal fade" id="reviewModal<?php echo $app['id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Review Application #<?php echo $app['id']; ?></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body text-start">
                                                        <p><strong>Applicant:</strong> <?php echo $app['full_name']; ?></p>
                                                        <p><strong>CNIC:</strong> <?php echo $app['cnic']; ?></p>
                                                        <p><strong>Employment:</strong> <?php echo $app['employment_status']; ?></p>
                                                        <p><strong>Document:</strong> <a href="../<?php echo $app['documents']; ?>" target="_blank">View File</a></p>
                                                        
                                                        <hr>
                                                        
                                                        <input type="hidden" name="app_id" value="<?php echo $app['id']; ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Update Status</label>
                                                            <select name="status" class="form-select" required>
                                                                <option value="Pending" <?php if($app['status']=="Pending") echo "selected"; ?>>Pending</option>
                                                                <option value="Under Review" <?php if($app['status']=="Under Review") echo "selected"; ?>>Under Review</option>
                                                                <option value="Approved" <?php if($app['status']=="Approved") echo "selected"; ?>>Approved</option>
                                                                <option value="Rejected" <?php if($app['status']=="Rejected") echo "selected"; ?>>Rejected</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Official Remarks</label>
                                                            <textarea name="remarks" class="form-control" rows="3"><?php echo $app['remarks']; ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" name="update_status" class="btn btn-primary">Save Changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($applications)): ?>
                            <tr><td colspan="5" class="text-center p-4 text-muted">No applications found matching criteria.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
