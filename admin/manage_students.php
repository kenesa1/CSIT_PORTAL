<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

include('../db/config.php');


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete']) && isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);

    // Delete from related tables first
    mysqli_query($conn, "DELETE FROM replies WHERE replied_by = $id");
    mysqli_query($conn, "DELETE FROM submissions WHERE submitted_by = $id");

    // Now delete from users
    mysqli_query($conn, "DELETE FROM users WHERE id = $id AND role = 'student'");

    // Redirect back to avoid form resubmission
    header('Location: manage_students.php');
    exit();
}



// Handle Edit
$editStudent = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $id AND role='student'");
    $editStudent = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $username = $_POST['username'];
    $email = $_POST['email'];

    mysqli_query($conn, "UPDATE users SET username='$username', email='$email' WHERE id=$id AND role='student'");
    header('Location: manage_students.php');
    exit();
}

// Handle Search
$search = "";
$query = "SELECT * FROM users WHERE role='student'";
if (isset($_POST['search'])) {
    $search = $_POST['search'];
    $query = "SELECT * FROM users WHERE role='student' AND (username LIKE '%$search%' OR email LIKE '%$search%')";
}
$students = mysqli_query($conn, $query);
//add student
if (isset($_POST['add_student'])) {
    $faculty_email = $_POST['student_email'];
    $role = 'student';  

    // Generate a random verification code
    $verification_code = bin2hex(random_bytes(16));  // 16 bytes = 32 characters
    
    // Insert into the approved_user table
    $stmt = $conn->prepare("INSERT INTO preapproved_users (email, role, verification_code) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $faculty_email, $role, $verification_code);
    
    if ($stmt->execute()) {
        $success = "Student added successfully!";
    } else {
        $error = "Error adding student. Please try again.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Students</title>
    <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">
</head>
<body>
<?php
$pageTitle = "Admin Portal";
include('../includes/header.php');

?>
<div class="container mt-5">
<h2 class="text-center mb-4">Add Student</h2>
<?php if (isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST" class="mb-4">
    <div class="mb-2">
        <input type="email" name="student_email" class="form-control" required placeholder="Student Email">
    </div>
    <button type="submit" name="add_student" class="btn btn-primary w-100">Add Student</button>
</form>
</div>
<div class="container mt-5">
    <h2 class="text-center mb-4">Student List</h2>

    <!-- Search Form -->
    <form method="POST" class="mb-3">
        <input type="text" name="search" placeholder="Search by name or email" class="form-control mb-2" value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <!-- Edit Form -->
    <?php if ($editStudent): ?>
        <h4>Edit Student</h4>
        <form method="POST" class="mb-4">
            <input type="hidden" name="id" value="<?php echo $editStudent['id']; ?>">
            <div class="mb-2">
                <input type="text" name="username" class="form-control" required value="<?php echo htmlspecialchars($editStudent['username']); ?>">
            </div>
            <div class="mb-2">
                <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($editStudent['email']); ?>">
            </div>
            <button type="submit" name="update" class="btn btn-success">Update</button>
            <a href="manage_students.php" class="btn btn-secondary">Cancel</a>
        </form>
    <?php endif; ?>

    <!-- Student Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($students)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td>
                    <a href="manage_students.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="#" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $row['id']; ?>">Delete</a>
                </td>
            </tr>
            <!-- Delete Confirmation Modal -->
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="manage_students.php">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="deleteModalLabel<?php echo $row['id']; ?>">Delete Student</h5>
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
<!-- Add these if not already present -->


</body>
</html>
