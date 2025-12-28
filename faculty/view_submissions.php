<?php
session_start();
$pageTitle = "Student Submissions";
include('../includes/header.php');
include('../db/config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    header('Location: ../login.php');
    exit();
}

$submissions = mysqli_query($conn, "
    SELECT s.*, a.title AS assignment_title, u.username AS student_name 
    FROM submissions s
    JOIN assignments a ON s.assignment_id = a.id
    JOIN users u ON s.submitted_by = u.id
    ORDER BY s.submitted_at DESC
");
?>

<div class="container my-5">
    <h2 class="text-center mb-4">All Student Assignment Submissions</h2>

    <?php if (mysqli_num_rows($submissions) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Assignment</th>
                        <th>Student</th>
                        <th>File</th>
                        <th>Submitted At</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($submissions)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['assignment_title']); ?></td>
                            <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                            <td><a href="../uploads/<?php echo $row['file_path']; ?>" class="btn btn-outline-primary btn-sm" download>
                                    <i class="bi bi-download"></i> Download
                                </a></td>
                            <td><?php echo htmlspecialchars($row['submitted_at']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center">No submissions yet.</div>
    <?php endif; ?>
</div>

<?php include('../includes/footer.php'); ?>
