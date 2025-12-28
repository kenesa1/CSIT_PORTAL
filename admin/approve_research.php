<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

include('../db/config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle approve or reject action
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $status = ($_GET['action'] === 'approve') ? 'approved' : 'rejected';

    $update = mysqli_query($conn, "UPDATE research SET status='$status' WHERE id=$id");

    if ($update) {
        $_SESSION['msg'] = "Research has been $status.";
    } else {
        $_SESSION['msg'] = "Failed to update status.";
    }

    header("Location: approve_research.php");
    exit();
}


// Get all pending research
$result = mysqli_query($conn, "SELECT r.*, u.username FROM research r JOIN users u ON r.uploaded_by = u.id WHERE r.status = 'pending'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Approve Research</title>
    <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">
</head>
<body>
<?php
$pageTitle = "Admin Portal";
include('../includes/header.php');
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Pending Research Papers</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <div class="table-responsive">
        <?php if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-info"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
<?php endif; ?>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Abstract</th>
                        <th>Uploaded By</th>
                        <th>File</th>
                        <th>Actions</th>

                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['abstract']); ?></td>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td>
                                <?php if (!empty($row['file_path'])): ?>
        <a href="../<?php echo htmlspecialchars($row['file_path']); ?>" 
           class="btn btn-outline-primary btn-sm" 
           target="_blank" 
           download>
           Download
        </a>
    <?php else: ?>
        <span class="text-muted">No file</span>
    <?php endif; ?>
                            </td>
                            <td>
                                <a href="?action=approve&id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Approve</a>
                                <a href="?action=reject&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Reject</a>
                            </td>
                            

                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">No pending research papers.</div>
    <?php endif; ?>
</div>

<?php include('../includes/footer.php'); ?>

</body>
</html>
