<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    header('Location: ../login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faculty Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #198754;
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
            color: #198754;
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
            <h4 class="mb-4">Faculty Menu</h4>
            <a href="upload_assignment.php"><i class="bi bi-upload me-2"></i>Upload Assignment</a>
            <a href="submit_research.php"><i class="bi bi-file-earmark-text me-2"></i>Submit Research</a>
            <a href="create_discussion.php"><i class="bi bi-chat-dots me-2"></i>Create Discussion</a>
            <a href="upload_material.php"><i class="bi bi-folder-plus me-2"></i>Upload Materials</a>
            <a href="view_submissions.php"><i class="bi bi-clipboard-data me-2"></i>View Submissions</a>
            <a href="../logout.php"><i class="bi bi-box-arrow-right"></i>Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 main-content">
            <h2 class="text-center mb-4">Welcome, Faculty</h2>
            <div class="row g-4">

                <?php
                $cards = [
                    ['Upload Assignment', 'upload_assignment.php', 'bi-upload', 'primary'],
                    ['Submit Research', 'submit_research.php', 'bi-file-earmark-text', 'success'],
                    ['Create Discussion', 'create_discussion.php', 'bi-chat-dots', 'warning'],
                    ['Upload Materials', 'upload_material.php', 'bi-folder-plus', 'info'],
                    ['View Submissions', 'view_submissions.php', 'bi-clipboard-data', 'secondary'],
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
