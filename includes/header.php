<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Citizen Welfare Application Portal</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        :root {
            --gov-blue: #003366;
            --gov-green: #2e7d32;
        }
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        .navbar-gov {
            background-color: var(--gov-blue);
            border-bottom: 4px solid var(--gov-green);
        }
        .navbar-gov .navbar-brand, .navbar-gov .nav-link {
            color: white !important;
        }
        .gov-header {
            background: #fff;
            padding: 20px 0;
            border-bottom: 1px solid #ddd;
        }
        .gov-header .logo {
            max-height: 80px;
        }
        .footer {
            background: #222;
            color: #ccc;
            padding: 40px 0;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <!-- Official Government Header -->
    <header class="gov-header bg-white">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="https://img.icons8.com/color/96/000000/government.png" alt="Gov Logo" class="logo me-3">
                <div>
                    <h2 class="mb-0 fw-bold" style="color: var(--gov-blue);">CITIZEN WELFARE</h2>
                    <p class="mb-0 text-muted small text-uppercase tracking-wider">Application Portal</p>
                </div>
            </div>
            <div class="text-end d-none d-md-block">
                <p class="mb-0 small fw-bold">Helping Citizens, Building Future</p>
                <span class="badge bg-success">Official Portal</span>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-gov sticky-top shadow-sm">
        <div class="container transition-all">
            <a class="navbar-brand fw-bold" href="index.php">HOME</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="apply.php">Apply Now</a></li>
                        <li class="nav-item"><a class="nav-link" href="status.php">Track Status</a></li>
                        <li class="nav-item"><a class="nav-link btn btn-danger btn-sm text-white ms-lg-3" href="logout.php">Logout</a></li>
                    <?php elseif (isset($_SESSION['admin_id'])): ?>
                        <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Admin Panel</a></li>
                        <li class="nav-item"><a class="nav-link btn btn-danger btn-sm text-white ms-lg-3" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="index.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-5 min-vh-100">
