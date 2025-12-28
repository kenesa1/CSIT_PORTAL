<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

include('../db/config.php');


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete']) && isset($_POST['delete_id'])) {
    $id = intval($_POST['delete_id']);
$result = mysqli_query($conn, "SELECT id FROM assignments WHERE id = $id");
while ($row = mysqli_fetch_assoc($result)) {
    $discussion_id = $row['id'];
    mysqli_query($conn, "DELETE FROM submissions WHERE assignment_id = $discussion_id");
}
$result = mysqli_query($conn, "SELECT id FROM courses WHERE id = $id");
while ($row = mysqli_fetch_assoc($result)) {
    $discussion_id = $row['id'];
    mysqli_query($conn, "DELETE FROM materials WHERE course_id = $discussion_id");
}
    // delete course
    mysqli_query($conn, "DELETE FROM courses WHERE id = $id");

    // Redirect back to avoid form resubmission
    header('Location: manage_courses.php');
    exit();
}


// Handle Edit
$editCourses = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM courses WHERE id = $id");
    $editCourses = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $course_code = $_POST['course_code'];
    $course_name = $_POST['course_name'];
    $description = $_POST['description'];

    mysqli_query($conn, "UPDATE courses SET course_code='$course_code', course_name='$course_name', description='$description' WHERE id=$id");
    header('Location: manage_courses.php');
    exit();
}

// Handle Search
$search = "";
$query = "SELECT * FROM courses";
if (isset($_POST['search'])) {
    $search = $_POST['search'];
    $query = "SELECT * FROM courses WHERE (course_code LIKE '%$search%' OR course_name LIKE '%$search%')";
}
$courses = mysqli_query($conn, $query);
//add course
if (isset($_POST['add_course'])) {
    $courseCode = $_POST['course_code']; 
    $courseName = $_POST['course_name']; 
    $description = $_POST['description']; 
    
    // Insert into the courses table
    $stmt = $conn->prepare("INSERT INTO courses (course_code, course_name, description) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $courseCode, $courseName, $description);
    
    if ($stmt->execute()) {
        $success = "course added successfully!";
    } else {
        $error = "Error adding course. Please try again.";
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
<h2 class="text-center mb-4">Add Course</h2>
<?php if (isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

<form method="POST" class="mb-4">
    <div class="mb-2">
        <input type="text" name="course_code" class="form-control" required placeholder="Course Code">
    </div>
    <div class="mb-2">
        <input type="text" name="course_name" class="form-control" required placeholder="Course Name">
    </div>
    <div class="mb-2">
        <input type="text" name="description" class="form-control" required placeholder="Description">
    </div>
    <button type="submit" name="add_course" class="btn btn-primary w-100">Add Course</button>
</form>
</div>
<div class="container mt-5">
    <h2 class="text-center mb-4">Course List</h2>

    <!-- Search Form -->
    <form method="POST" class="mb-3">
        <input type="text" name="search" placeholder="Search by course code or course name" class="form-control mb-2" value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <!-- Edit Form -->
    <?php if ($editCourses): ?>
        <h4>Edit Course</h4>
        <form method="POST" class="mb-4">
            <input type="hidden" name="id" value="<?php echo $editCourses['id']; ?>">
            <div class="mb-2">
                <input type="text" name="course_code" class="form-control" required value="<?php echo htmlspecialchars($editCourses['course_code']); ?>">
            </div>
            <div class="mb-2">
                <input type="text" name="course_name" class="form-control" required value="<?php echo htmlspecialchars($editCourses['course_name']); ?>">
            </div>
            <div class="mb-2">
                <input type="text" name="description" class="form-control" required value="<?php echo htmlspecialchars($editCourses['description']); ?>">
            </div>
            <button type="submit" name="update" class="btn btn-success">Update</button>
            <a href="manage_courses.php" class="btn btn-secondary">Cancel</a>
        </form>
    <?php endif; ?>

    <!-- Student Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Course Code</th>
                <th>Course Name</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($courses)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['course_code']); ?></td>
                <td><?php echo htmlspecialchars($row['course_name']); ?></td>
                <td><?php echo htmlspecialchars($row['description']); ?></td>
                <td>
                    <a href="manage_courses.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="#" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?php echo $row['id']; ?>">Delete</a>
                </td>
            </tr>
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="manage_courses.php">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="deleteModalLabel<?php echo $row['id']; ?>">Delete Course</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          Are you sure you want to delete <strong><?php echo htmlspecialchars($row['course_code']); ?></strong>?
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
