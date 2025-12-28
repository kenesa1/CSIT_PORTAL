<?php
session_start();
include('../includes/header.php');
include('../db/config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit();
}


$student_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "
    SELECT m.*, c.course_code, c.course_name
FROM materials m
JOIN courses c ON m.course_id = c.id
ORDER BY m.uploaded_at DESC;

");
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Download Course Materials</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <ul class="list-group">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><?= htmlspecialchars($row['course_code']) ?>:</strong>
                        <?= htmlspecialchars($row['file_name']) ?>
                    </div>
                    <a href="../uploads/materials/<?= $row['file_path'] ?>" download class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-download"></i> Download
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <div class="alert alert-info text-center">No materials available.</div>
    <?php endif; ?>
</div>

<?php include('../includes/footer.php'); ?>
