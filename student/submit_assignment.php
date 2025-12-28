<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Submit Assignment</title>
    <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">
</head>
<body>
<?php
$pageTitle = "Student Portal";
include('../includes/header.php');
include('../db/config.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: ../login.php');
    exit();
}

// Fetch all assignments from database for the dropdown
$assignments = mysqli_query($conn, "SELECT * FROM assignments");

$success = $error = "";

if (isset($_POST['submit'])) {
    $assignment_id = mysqli_real_escape_string($conn, $_POST['assignment_id']);
    $student_id = $_SESSION['user_id'];

    // Fetch the assignment's due date
    $sql = "SELECT due_date FROM assignments WHERE id = '$assignment_id'";
    $result = mysqli_query($conn, $sql);

    if (!$result || mysqli_num_rows($result) === 0) {
        $error = "Invalid assignment selected!";
    } else {
        $row = mysqli_fetch_assoc($result);
        $due_date = $row['due_date'];
        $current_date = date('Y-m-d');

        // Check if the due date has passed
        if (strtotime($current_date) > strtotime($due_date)) {
            $error = "Submission failed: The due date ($due_date) has passed.";
        } else {
            // File upload logic
            $file_name = basename($_FILES['file']['name']);
            $target_dir = "../uploads/";
            $target_file = $target_dir . $file_name;
            $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            $allowed_types = ['pdf', 'doc', 'docx', 'zip'];

            if (in_array($file_type, $allowed_types)) {
                if (move_uploaded_file($_FILES['file']['tmp_name'], $target_file)) {
                    $query = "INSERT INTO submissions (assignment_id, submitted_by, file_path)
                              VALUES ('$assignment_id', '$student_id', '$file_name')";
                    $insert = mysqli_query($conn, $query);

                    if ($insert) {
                        $success = "Assignment submitted successfully!";
                    } else {
                        $error = "Database error during submission.";
                    }
                } else {
                    $error = "Failed to upload file.";
                }
            } else {
                $error = "Only PDF, DOC, ZIP or DOCX files are allowed!";
            }
        }
    }
}

?>

<div class="container my-5">
    <h2 class="text-center mb-4">Submit Assignment</h2>

    <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        
        <div class="mb-3">
            <label>Select Assignment</label>
            <select name="assignment_id" class="form-select" required>
                <option value="">-- Select Assignment --</option>
                <?php while ($row = mysqli_fetch_assoc($assignments)) { ?>
                    <option value="<?php echo $row['id']; ?>">
                        <?php echo $row['title']; ?> (Due: <?php echo $row['due_date']; ?>)
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Upload File (PDF/DOC/DOCX)</label>
            <input type="file" name="file" class="form-control" required>
        </div>

        <button type="submit" name="submit" class="btn btn-success w-100">Submit Assignment</button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>

</body>
</html>
