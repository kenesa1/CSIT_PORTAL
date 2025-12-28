<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #0d6efd;
            color: white;
            padding: 1.5rem 1rem;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            margin: 1rem 0;
            font-weight: 500;
        }

        .sidebar a:hover {
            text-decoration: underline;
        }

        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 1rem;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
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

        .btn {
            width: 80%;
            border-radius: 25px;
        }

        .main-content {
            padding: 2rem;
        }
    </style>
</head>
<body>
<?php include('../includes/header.php'); ?>

<?php if (isset($_SESSION['login_success'])): ?>
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
        <div class="toast show align-items-center text-bg-success border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body"><?php echo $_SESSION['login_success']; ?></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['login_success']); ?>
<?php endif; ?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 sidebar">
            <h4 class="mb-4">Admin Menu</h4>
            <a href="manage_faculty.php"><i class="bi bi-people-fill me-2"></i>Manage Faculty</a>
            <a href="manage_students.php"><i class="bi bi-person-lines-fill me-2"></i>Manage Students</a>
            <a href="manage_courses.php"><i class="bi bi-book me-2"></i>Manage Courses</a>
            <a href="approve_research.php"><i class="bi bi-journal-check me-2"></i>Approve Research</a>
            <a href="post_announcement.php"><i class="bi bi-megaphone me-2"></i>Post Announcement</a>
            <a href="view_submissions.php"><i class="bi bi-archive me-2"></i>View Submissions</a>
            <a href="view_inquiries.php"><i class="bi bi-envelope me-2"></i>Contact Inquiries</a>
            <a href="../logout.php"><i class="bi bi-box-arrow-right"></i>Logout</a>
        </div>

        <!-- Main -->
        <div class="col-md-9 main-content">
            <h2 class="text-center mb-4">Welcome, Admin</h2>
            <div class="row g-4">

                <!-- Card Examples -->
                <?php
                $cards = [
                    ['Manage Faculty', 'manage_faculty.php', 'bi-people-fill', 'primary'],
                    ['Manage Students', 'manage_students.php', 'bi-person-lines-fill', 'success'],
                    ['Manage Courses', 'manage_courses.php', 'bi-book', 'primary'],
                    ['Approve Research', 'approve_research.php', 'bi-journal-check', 'warning'],
                    ['Post Announcement', 'post_announcement.php', 'bi-megaphone', 'warning'],
                    ['View Submissions', 'view_submissions.php', 'bi-archive', 'info'],
                    ['View Inquiries', 'view_inquiries.php', 'bi-envelope-fill', 'danger'],
                ];

                foreach ($cards as $card):
                ?>
                    <div class="col-md-4">
                        <div class="card shadow border-0 text-center">
                            <div class="card-body">
                                <i class="bi <?= $card[2] ?> card-icon text-<?= $card[3] ?>"></i>
                                <h5 class="card-title mt-3"><?= $card[0] ?></h5>
                                <a href="<?= $card[1] ?>" class="btn btn-<?= $card[3] ?> mt-3">Go</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
</body>
</html>
