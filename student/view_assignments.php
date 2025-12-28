<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit();
}
include('../db/config.php');

$assignments = mysqli_query($conn, "SELECT * FROM assignments ORDER BY due_date ASC");
?>

<?php 
$pageTitle = "Student Portal";
include('../includes/header.php'); ?>

<div class="container">
    <h2  class="text-center mb-4">Assignments</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Assignment Title</th>
                <th>Description</th>
                <th>Due Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($assignments)) { ?>
            <tr>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td><?php echo $row['due_date']; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include('../includes/footer.php'); ?>
