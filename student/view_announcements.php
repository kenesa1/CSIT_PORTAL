<?php
session_start();
$pageTitle = "View Announcements";
include('../includes/header.php');
include('../db/config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit();
}

// Fetch announcements posted by admin
$announcements = mysqli_query($conn, "SELECT n.*, u.username 
    FROM news n 
    JOIN users u ON n.posted_by = u.id 
    ORDER BY n.post_date DESC");
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Latest Announcements</h2>

    <?php if (mysqli_num_rows($announcements) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($announcements)): ?>
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title text-primary"><?php echo htmlspecialchars($row['title']); ?></h5>
                    <p class="card-text"><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>
                    <p class="text-muted small">
                        Posted by: <?php echo htmlspecialchars($row['username']); ?> | 
                        Date: <?php echo htmlspecialchars($row['post_date']); ?>
                    </p>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info text-center">No announcements available.</div>
    <?php endif; ?>
</div>

<?php include('../includes/footer.php'); ?>
