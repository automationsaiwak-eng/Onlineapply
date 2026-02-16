<?php
require_once '../config.php';

// Auth Check
if (!isset($_SESSION['admin_id'])) {
    redirect('login.php');
}

// Fetch Stats
$stats = [];

// Total Users
$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$stats['users'] = $stmt->fetchColumn();

// Total Applications
$stmt = $pdo->query("SELECT COUNT(*) FROM applications");
$stats['total_apps'] = $stmt->fetchColumn();

// Specific Statuses
$stmt = $pdo->query("SELECT status, COUNT(*) as count FROM applications GROUP BY status");
$status_counts = $stmt->fetchAll();
$stats['pending'] = $stats['approved'] = $stats['rejected'] = $stats['review'] = 0;

foreach ($status_counts as $row) {
    if ($row['status'] == "Pending") $stats['pending'] = $row['count'];
    elseif ($row['status'] == "Approved") $stats['approved'] = $row['count'];
    elseif ($row['status'] == "Rejected") $stats['rejected'] = $row['count'];
    elseif ($row['status'] == "Under Review") $stats['review'] = $row['count'];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Welfare Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #343a40; color: white; width: 250px; position: fixed; }
        .content { margin-left: 250px; padding: 20px; }
        .stat-card { border-radius: 10px; border: none; transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
        .nav-link { color: #c2c7d0; }
        .nav-link:hover, .nav-link.active { color: #fff; background: rgba(255,255,255,0.1); }
    </style>
</head>
<body>

<div class="sidebar d-flex flex-column p-3">
    <h4 class="text-center mb-4 fw-bold text-white py-3 border-bottom border-secondary">ADMIN PANEL</h4>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link active mb-2">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="applications.php" class="nav-link mb-2">
                <i class="bi bi-file-earmark-text me-2"></i> Applications
            </a>
        </li>
        <li>
            <a href="../logout.php" class="nav-link text-danger mt-4">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </li>
    </ul>
    <div class="small text-white-50 text-center">v1.0 Internal Portal</div>
</div>

<div class="content">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 rounded-3 p-3">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Dashboard Overview</span>
            <div class="ms-auto d-flex align-items-center">
                <span class="text-muted small me-3"><?php echo date('l, d M Y'); ?></span>
                <span class="badge bg-primary">Admin Access</span>
            </div>
        </div>
    </nav>

    <div class="row">
        <!-- Stats Cards -->
        <div class="col-md-3 mb-4">
            <div class="card stat-card bg-primary text-white h-100 shadow">
                <div class="card-body p-4">
                    <h6 class="text-uppercase small">Total Users</h6>
                    <h2 class="fw-bold"><?php echo $stats['users']; ?></h2>
                    <i class="bi bi-people fs-1 opacity-25 position-absolute end-0 bottom-0 me-3 mb-2"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card stat-card bg-warning text-dark h-100 shadow">
                <div class="card-body p-4">
                    <h6 class="text-uppercase small">Pending Review</h6>
                    <h2 class="fw-bold"><?php echo $stats['pending']; ?></h2>
                    <i class="bi bi-clock-history fs-1 opacity-25 position-absolute end-0 bottom-0 me-3 mb-2"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card stat-card bg-success text-white h-100 shadow">
                <div class="card-body p-4">
                    <h6 class="text-uppercase small">Approved Apps</h6>
                    <h2 class="fw-bold"><?php echo $stats['approved']; ?></h2>
                    <i class="bi bi-check-circle fs-1 opacity-25 position-absolute end-0 bottom-0 me-3 mb-2"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card stat-card bg-danger text-white h-100 shadow">
                <div class="card-body p-4">
                    <h6 class="text-uppercase small">Rejected Apps</h6>
                    <h2 class="fw-bold"><?php echo $stats['rejected']; ?></h2>
                    <i class="bi bi-x-circle fs-1 opacity-25 position-absolute end-0 bottom-0 me-3 mb-2"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats for total apps -->
    <div class="alert alert-info border-0 shadow-sm d-flex justify-content-between align-items-center">
        <span>Total applications received to date: <strong><?php echo $stats['total_apps']; ?></strong></span>
        <a href="applications.php" class="btn btn-info btn-sm text-white fw-bold">Manage All Applications</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
