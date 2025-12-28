<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit();
}
$pageTitle = "Student Portal";
include('../includes/header.php');
include('../db/config.php');

// Fetch all courses
$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY course_code ASC");
?>

<div class="container my-5">
    <h2 class="text-center mb-4">My Courses</h2>

    <div class="row g-4">
        <?php if (mysqli_num_rows($courses) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($courses)): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title text-primary"><?php echo htmlspecialchars($row['course_code']); ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($row['course_name']); ?></h6>
                            <p class="card-text mt-3"><?php echo htmlspecialchars($row['description']); ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center">No courses available at the moment.</p>
        <?php endif; ?>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
