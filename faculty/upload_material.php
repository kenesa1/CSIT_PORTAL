<?php
session_start();
include('../includes/header.php');
include('../db/config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    header('Location: ../login.php');
    exit();
}

$success = $error = "";

$courses = mysqli_query($conn, "SELECT * FROM courses");

if (isset($_POST['upload'])) {
    $course_id = intval($_POST['course_id']);
    $file = $_FILES['material'];
    $filename = basename($file['name']);
    $target = "../uploads/materials/" . $filename;

    if (move_uploaded_file($file['tmp_name'], $target)) {
        $insert = mysqli_query($conn, "
            INSERT INTO materials (course_id, file_name, file_path, uploaded_by)
            VALUES ('$course_id', '$filename', '$filename', '{$_SESSION['user_id']}')
        ");
        $success = $insert ? "Material uploaded!" : "Database error.";
    } else {
        $error = "Upload failed.";
    }
}
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Upload Course Material</h2>
    <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Course</label>
            <select name="course_id" class="form-select" required>
                <option value="">Select Course</option>
                <?php while ($c = mysqli_fetch_assoc($courses)): ?>
                    <option value="<?= $c['id'] ?>"><?= $c['course_code'] ?> - <?= $c['course_name'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Upload File</label>
            <input type="file" name="material" class="form-control" required>
        </div>
        <button type="submit" name="upload" class="btn btn-primary w-100">Upload</button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
