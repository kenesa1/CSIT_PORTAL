<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

include('../db/config.php');

// DELETE faculty
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete']) && isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);

    // Step 1: Find all assignment IDs uploaded by this faculty
$result = mysqli_query($conn, "SELECT id FROM assignments WHERE uploaded_by = $id");
while ($row = mysqli_fetch_assoc($result)) {
    $assignment_id = $row['id'];
    // Step 2: Delete related submissions
    mysqli_query($conn, "DELETE FROM submissions WHERE assignment_id = $assignment_id");
}

$result = mysqli_query($conn, "SELECT id FROM discussions WHERE created_by = $id");
while ($row = mysqli_fetch_assoc($result)) {
    $discussion_id = $row['id'];
    mysqli_query($conn, "DELETE FROM replies WHERE discussion_id = $discussion_id");
}
// Step 3: Delete assignments and research uploaded by faculty
mysqli_query($conn, "DELETE FROM assignments WHERE uploaded_by = $id");
mysqli_query($conn, "DELETE FROM research WHERE uploaded_by = $id");
mysqli_query($conn, "DELETE FROM discussions WHERE created_by = $id");
mysqli_query($conn, "DELETE FROM materials WHERE uploaded_by = $id");
// Step 4: Finally, delete the faculty user
mysqli_query($conn, "DELETE FROM users WHERE id = $id AND role = 'faculty'");

    // Redirect back to avoid form resubmission
    header('Location: manage_faculty.php');
    exit();
}

// UPDATE faculty
$editFaculty = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $id AND role='faculty'");
    $editFaculty = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $username = $_POST['username'];
    $email = $_POST['email'];

    mysqli_query($conn, "UPDATE users SET username='$username', email='$email' WHERE id=$id AND role='faculty'");
    header('Location: manage_faculty.php');
    exit();
}

// List all faculty
$faculties = mysqli_query($conn, "SELECT * FROM users WHERE role='faculty'");



// Handle Add Faculty
if (isset($_POST['add_faculty'])) {
    $faculty_email = $_POST['faculty_email'];
    $role = 'faculty';  // Define role as 'faculty'

    // Generate a random verification code
    $verification_code = bin2hex(random_bytes(16));  // 16 bytes = 32 characters
    
    // Insert into the approved_user table
    $stmt = $conn->prepare("INSERT INTO preapproved_users (email, role, verification_code) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $faculty_email, $role, $verification_code);
    
    if ($stmt->execute()) {
        $success = "Faculty added successfully!";
    } else {
        $error = "Error adding faculty. Please try again.";
    }
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Faculty</title>
    <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">
    
</head>
<body>
<?php
$pageTitle = "Admin Portal";
include('../includes/header.php');
?>
<div class="container mt-5">
<h2 class="text-center mb-4">Add Faculty</h2>
<?php if (isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST" class="mb-4">
    <div class="mb-2">
        <input type="email" name="faculty_email" class="form-control" required placeholder="Faculty Email">
    </div>
    <button type="submit" name="add_faculty" class="btn btn-primary w-100">Add Faculty</button>
</form>
</div>
<div class="container mt-5">
    <h2 class="text-center mb-4">Faculty List</h2>

    <?php if ($editFaculty): ?>
        <h4>Edit Faculty</h4>
        <form method="POST" class="mb-4">
            <input type="hidden" name="id" value="<?php echo $editFaculty['id']; ?>">
            <div class="mb-2">
                <input type="text" name="username" class="form-control" required value="<?php echo htmlspecialchars($editFaculty['username']); ?>">
            </div>
            <div class="mb-2">
                <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($editFaculty['email']); ?>">
            </div>
            <button type="submit" name="update" class="btn btn-success">Update</button>
            <a href="manage_faculty.php" class="btn btn-secondary">Cancel</a>
        </form>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Faculty Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($faculties)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td>
                    <a href="manage_faculty.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="#" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $row['id']; ?>">Delete</a>

                </td>
            </tr>
            <!-- Delete Modal for Faculty -->
<div class="modal fade" id="deleteModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="manage_faculty.php">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="deleteModalLabel<?php echo $row['id']; ?>">Delete Faculty</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to delete <strong><?php echo htmlspecialchars($row['username']); ?></strong>?
          <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
        </div>
        <div class="modal-footer">
          <button type="submit" name="delete" class="btn btn-danger">Yes, Delete</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </form>
    </div>
  </div>
</div>

            <?php } ?>
        </tbody>
    </table>
</div>

<?php include('../includes/footer.php'); ?>
</body>
</html>
