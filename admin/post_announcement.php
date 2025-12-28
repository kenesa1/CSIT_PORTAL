<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}
$pageTitle = "Admin Portal";
include('../includes/header.php');
include('../db/config.php');


$success = $error = "";

if (isset($_POST['post'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $date = date("Y-m-d");

    $insert = mysqli_query($conn, "INSERT INTO news (title, content, post_date, posted_by) 
                                   VALUES ('$title', '$content', '$date', '{$_SESSION['user_id']}')");

    if ($insert) {
        $success = "Announcement posted successfully!";
    } else {
        $error = "Failed to post announcement.";
    }
}
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Post Announcement / Event</h2>

    <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Content</label>
            <textarea name="content" rows="5" class="form-control" required></textarea>
        </div>

        <button type="submit" name="post" class="btn btn-primary w-100">Post Now</button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
