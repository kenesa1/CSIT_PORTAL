<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    header('Location: ../login.php');
    exit();
}
include('../db/config.php');

$courses = mysqli_query($conn, "SELECT * FROM courses");

$success = $error = "";

if (isset($_POST['upload'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $due_date = $_POST['due_date'];
    $faculty_id = $_SESSION['user_id'];
    $course_id = 1; // (Temporary — you can make course dropdown later)

    $query = mysqli_query($conn, "INSERT INTO assignments (title, description, due_date, course_id, uploaded_by) 
        VALUES ('$title', '$description', '$due_date', '$course_id', '$faculty_id')");

    if ($query) {
        $success = "Assignment Uploaded!";
    } else {
        $error = "Failed to Upload!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Upload Assignment</title>
    <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">
    
</head>
<body>

<?php
$pageTitle = "Faculty Portal";
include('../includes/header.php');
include('../db/config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'faculty') {
    header('Location: ../login.php');
    exit();
}

?>

<div class="container my-5">
    <h2 class="text-center mb-4">Upload Assignment</h2>

    <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        
        <div class="mb-3">
            <label>Assignment Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="4" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label>Due Date</label>
            <input type="date" name="due_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Select Course</label>
            <select name="course_id" class="form-select" required>
                <option value="">-- Select Course --</option>
                <?php while ($row = mysqli_fetch_assoc($courses)) { ?>
                    <option value="<?php echo $row['id']; ?>">
                        <?php echo $row['course_code'] . " - " . $row['course_name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <button type="submit" name="upload" class="btn btn-primary w-100">Upload Assignment</button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>


</body>
</html>
