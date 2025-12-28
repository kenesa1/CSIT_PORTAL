<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    header('Location: ../login.php');
    exit();
}
include('../db/config.php');


if (isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $abstract = mysqli_real_escape_string($conn, $_POST['abstract']);
    $uploaded_by = $_SESSION['user_id'];

    // File Upload
    $target_dir = "../uploads/research/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

    $file_name = basename($_FILES["research_file"]["name"]);
    $file_path = $target_dir . $file_name;
    $allowed_types = ['pdf', 'doc', 'docx', 'txt'];
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (in_array($file_ext, $allowed_types)) {
        if (move_uploaded_file($_FILES["research_file"]["tmp_name"], $file_path)) {
            $relative_path = "uploads/research/" . $file_name;
            $query = mysqli_query($conn, "
                INSERT INTO research (title, abstract, file_path, uploaded_by)
                VALUES ('$title', '$abstract', '$relative_path', '$uploaded_by')
            ");
            $success = $query ? "Research Submitted with file!" : "Failed to save to database.";
        } else {
            $error = "File upload failed.";
        }
    } else {
        $error = "Invalid file type. Only PDF, DOC, DOCX, TXT are allowed.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Submit Research</title>
    <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">
    
</head>
<body>
<?php 
$pageTitle = "Faculty Portal";
include('../includes/header.php'); ?>
<div class="container mt-5">
    <h2  class="text-center mb-4">Submit Your Research</h2>

    <?php if (isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Research Title</label>
            <input type="text" name="title" required class="form-control">
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="abstract" rows="5" required class="form-control"></textarea>
        </div>
        <div class="mb-3">
    <label>Upload Research File</label>
    <input type="file" name="research_file" class="form-control" required>
    <small class="form-text text-muted">Allowed: PDF, DOC, DOCX, TXT</small>
</div>

        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
    </form>
    
<h2  class="text-center mb-4">Your Submitted Research</h2>

<?php
$faculty_id = $_SESSION['user_id'];
$result = mysqli_query($conn, "SELECT * FROM research WHERE uploaded_by = '$faculty_id' ORDER BY created_at DESC");

if (mysqli_num_rows($result) > 0): ?>
    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Submitted On</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($r = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($r['title']) ?></td>
                    <td><?= htmlspecialchars($r['abstract']) ?></td>

                    <td>
                        <?php
                        $status = $r['status'];
                        $badgeClass = match($status) {
                            'approved' => 'success',
                            'rejected' => 'danger',
                            default    => 'secondary'
                        };
                        ?>
                        <span class="badge bg-<?= $badgeClass ?>"><?= $status ?></span>
                    </td>
                    <td><?= date('Y-m-d H:i', strtotime($r['created_at'])) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <div class="alert alert-info mt-3">No research submissions yet.</div>
<?php endif; ?>

</div>
<hr class="my-5">
<?php include('../includes/footer.php'); ?>
</body>
</html>
