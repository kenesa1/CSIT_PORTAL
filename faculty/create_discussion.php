<?php
session_start();

include('../includes/header.php');
include('../db/config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    header('Location: ../login.php');
    exit();
}

$success = $error = "";

if (isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $user_id = $_SESSION['user_id'];

    $insert = mysqli_query($conn, "INSERT INTO discussions (title, content, created_by) 
                                   VALUES ('$title', '$content', '$user_id')");

    $success = $insert ? "Discussion created successfully!" : "Failed to post.";
}
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Create Discussion</h2>
    <?php if (isset($_SESSION['reply_success'])): ?>
    <div class="alert alert-success text-center">
        <?= $_SESSION['reply_success']; ?>
    </div>
    <?php unset($_SESSION['reply_success']); ?>
<?php endif; ?>


    <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Topic Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Question / Content</label>
            <textarea name="content" rows="5" class="form-control" required></textarea>
        </div>
        <button type="submit" name="submit" class="btn btn-primary w-100">Post</button>
    </form>
</div>

<?php
$discussions = mysqli_query($conn, "SELECT d.*, u.username FROM discussions d JOIN users u ON d.created_by = u.id ORDER BY d.created_at DESC");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $discussion_id = intval($_POST['discussion_id']);
    $reply_text = mysqli_real_escape_string($conn, $_POST['reply']);
    $user_id = $_SESSION['user_id'];

   if (mysqli_query($conn, "INSERT INTO replies (discussion_id, reply_text, replied_by) 
                         VALUES ('$discussion_id', '$reply_text', '$user_id')")) {
    $_SESSION['reply_success'] = "Reply submitted successfully!";
}
header("Location: create_discussion.php");
exit();

}
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Discussion Board</h2>

    <?php while ($d = mysqli_fetch_assoc($discussions)): ?>
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($d['title']); ?></h5>
                <p class="card-text"><?php echo nl2br(htmlspecialchars($d['content'])); ?></p>
                <small class="text-muted">Posted by: <?php echo $d['username']; ?> on <?php echo $d['created_at']; ?></small>
            </div>

            <!-- Replies -->
            <div class="card-footer">
                <?php
                $did = $d['id'];
                $replies = mysqli_query($conn, "SELECT r.*, u.username FROM replies r JOIN users u ON r.replied_by = u.id WHERE r.discussion_id=$did ORDER BY r.replied_at ASC");
                ?>
                <?php while ($r = mysqli_fetch_assoc($replies)): ?>
                    <div class="border-start ps-3 mb-2">
                        <p class="mb-0"><?php echo htmlspecialchars($r['reply_text']); ?></p>
                        <small class="text-muted">By <?php echo $r['username']; ?> at <?php echo $r['replied_at']; ?></small>
                    </div>
                <?php endwhile; ?>

                <!-- Reply Form (if logged in) -->
                <?php if (isset($_SESSION['user_id'])): ?>
                    <form method="POST" class="mt-3">
                        <input type="hidden" name="discussion_id" value="<?php echo $d['id']; ?>">
                        <textarea name="reply" rows="2" class="form-control mb-2" placeholder="Write your reply..." required></textarea>
                        <button type="submit" class="btn btn-sm btn-success">Reply</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endwhile; ?>
</div>


<?php include('../includes/footer.php'); ?>
