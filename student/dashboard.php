<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal</title>
    <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background-color: #343a40;
        }
        .sidebar a {
            color: #fff;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        @keyframes slideFade {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .welcome-banner {
            animation: slideFade 1s ease;
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            color: #fff;
            padding: 30px;
            border-radius: 1rem;
            margin-bottom: 2rem;
        }
        .card-icon {
            font-size: 3rem;
        }
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 1rem;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        }
        .card-body {
            padding: 30px 20px;
        }
        .card-icon {
            font-size: 3rem;
            transition: color 0.3s ease;
        }
        .card:hover .card-icon {
            color: #0d6efd;
        }
        .card-title {
            font-weight: 600;
            font-size: 1.25rem;
        }
        .btn {
            width: 80%;
            font-weight: 500;
            border-radius: 30px;
        }
    </style>
</head>
<body>

<?php include('../includes/header.php'); ?>

<!-- Mobile Navbar Toggle -->
<nav class="navbar navbar-dark bg-dark d-md-none">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar" aria-controls="sidebar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <span class="navbar-brand mb-0 h1"></span>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav id="sidebar" class="col-md-2 bg-dark sidebar collapse d-md-block">
            <div class="pt-3">
                <h5 class="text-white px-3">Student Panel</h5>
                <a href="view_assignments.php"><i class="bi bi-book"></i> View Assignments</a>
                <a href="submit_assignment.php"><i class="bi bi-cloud-upload"></i> Submit Assignment</a>
                <a href="view_courses.php"><i class="bi bi-journal-text"></i> My Courses</a>
                <a href="view_announcements.php"><i class="bi bi-megaphone-fill"></i> Announcements</a>
                <a href="../public/discussions.php"><i class="bi bi-people"></i> Discussion Board</a>
                <a href="download_materials.php"><i class="bi bi-folder2-open"></i> Download Material</a>
                <a href="../logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
            <?php if (isset($_SESSION['login_success'])): ?>
                <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
                    <div class="toast show text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="d-flex">
                            <div class="toast-body">
                                <?php echo $_SESSION['login_success']; ?>
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    </div>
                </div>
                <?php unset($_SESSION['login_success']); ?>
            <?php endif; ?>

            <!-- Welcome Section -->
            <div class="welcome-banner">
                <h2 style="color: #fff;">Welcome, <?php echo $_SESSION['username'] ?? 'Student'; ?>!</h2>
                <p class="lead">Access your assignments, materials, and announcements all in one place.</p>
            </div>

            <!-- Dashboard Cards -->
            <div class="row g-4">
                <!-- Each card represents a dashboard function -->
                <div class="col-md-4">
                    <div class="card shadow border-0 text-center">
                        <div class="card-body">
                            <i class="bi bi-book card-icon text-primary"></i>
                            <h5 class="card-title mt-3">View Assignments</h5>
                            <a href="view_assignments.php" class="btn btn-primary mt-2">View</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow border-0 text-center">
                        <div class="card-body">
                            <i class="bi bi-cloud-upload card-icon text-success"></i>
                            <h5 class="card-title mt-3">Submit Assignment</h5>
                            <a href="submit_assignment.php" class="btn btn-success mt-2">Submit</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow border-0 text-center">
                        <div class="card-body">
                            <i class="bi bi-journal-text card-icon text-warning"></i>
                            <h5 class="card-title mt-3">View My Courses</h5>
                            <a href="view_courses.php" class="btn btn-warning mt-2">Courses</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow border-0 text-center">
                        <div class="card-body">
                            <i class="bi bi-megaphone-fill card-icon text-danger"></i>
                            <h5 class="card-title mt-3">Announcements</h5>
                            <a href="view_announcements.php" class="btn btn-danger mt-2">Check</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow border-0 text-center">
                        <div class="card-body">
                            <i class="bi bi-people card-icon text-info"></i>
                            <h5 class="card-title mt-3">Discussion Board</h5>
                            <a href="../public/discussions.php" class="btn btn-info mt-2">Join</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow border-0 text-center">
                        <div class="card-body">
                            <i class="bi bi-folder2-open card-icon text-secondary"></i>
                            <h5 class="card-title mt-3">Download Material</h5>
                            <a href="download_materials.php" class="btn btn-secondary mt-2">Download</a>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<?php include('../includes/footer.php'); ?>

</body>
</html>
