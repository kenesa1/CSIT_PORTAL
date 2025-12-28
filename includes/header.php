<?php


// Set default page title if not set
if (!isset($pageTitle)) {
    $pageTitle = "CSIT Portal";
}

// Get the current filename
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href=" ../assets/Bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href=" ../assets/Bootstrap/bootstrap-icons-1.11.3/font/bootstrap-icons.css" rel="stylesheet">


    <!-- Custom CSS -->
     <link href=" ../assets/css/style.css" rel="stylesheet">

     <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">

</head>
<body>

<!-- Navbar Start -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
  <a class="navbar-brand align-items-center" href=" ../public/index.php">
    <i class="bi bi-mortarboard-fill me-2 fs-4 text-info"></i>
    <span class="fs-5">CSIT Department</span>
  </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

        <!-- Home Link -->
        <li class="nav-item">
            <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href=" ../public/index.php">
                <i class="bi bi-house-door-fill"></i> Home
            </a>
        </li>

        <?php if (isset($_SESSION['role'])): ?>

            <!-- Dashboard Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle <?php echo (in_array($current_page, ['dashboard.php', 'manage_faculty.php', 'manage_students.php', 'approve_research.php',
                 'upload_assignment.php', 'submit_assignment.php', 'submit_research.php', 'view_assignments.php', 
                 'view_courses.php', 'post_announcement.php', 'view_announcements.php', 'create_discussion.php', 'create_discussion.php', 
                 'view_submissions.php', 'view_inquiries.php', 'discussions.php', 'download_materials.php', 'upload_material.php', 'manage_courses.php'])) ? 'active' : ''; ?>" 
                    href="#" id="dashboardDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-person-workspace"></i>
                    Portal
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dashboardDropdown">
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <li><a class="dropdown-item" href=" ../admin/dashboard.php">Admin Portal</a></li>
                        <li><a class="dropdown-item" href=" ../admin/manage_faculty.php">Manage Faculty</a></li>
                        <li><a class="dropdown-item" href=" ../admin/manage_students.php">Manage Students</a></li>
                        <li><a class="dropdown-item" href=" ../admin/manage_courses.php">Manage Course</a></li>
                        <li><a class="dropdown-item" href=" ../admin/approve_research.php">Approve Research</a></li>
                        <li><a class="dropdown-item" href=" ../admin/post_announcement.php">Post Announcemt</a></li>
                        <li><a class="dropdown-item" href=" ../admin/view_submissions.php">View Submissions</a></li>
                        <li><a class="dropdown-item" href=" ../admin/view_inquiries.php">View Inquiries</a></li>
                    <?php elseif ($_SESSION['role'] == 'faculty'): ?>
                        <li><a class="dropdown-item" href=" ../faculty/dashboard.php">Faculty Portal</a></li>
                        <li><a class="dropdown-item" href=" ../faculty/upload_assignment.php">Upload Assignment</a></li>
                        <li><a class="dropdown-item" href=" ../faculty/submit_research.php">Submit Research</a></li>
                        <li><a class="dropdown-item" href=" ../faculty/create_discussion.php">Create Discussion</a></li>
                        <li><a class="dropdown-item" href=" ../faculty/upload_material.php">Upload Material</a></li>
                    <?php elseif ($_SESSION['role'] == 'student'): ?>
                        <li><a class="dropdown-item" href=" ../student/dashboard.php">Student Portal</a></li>
                        <li><a class="dropdown-item" href=" ../student/view_assignments.php">View Assignments</a></li>
                        <li><a class="dropdown-item" href=" ../student/submit_assignment.php">Submit Assignment</a></li>
                        <li><a class="dropdown-item" href=" ../student/view_courses.php">View My Courses</a></li>
                        <li><a class="dropdown-item" href=" ../student/view_announcements.php">View Announcements</a></li>
                        <li><a class="dropdown-item" href=" ../public/discussions.php">View Discussions</a></li>
                        <li><a class="dropdown-item" href=" ../student/download_materials.php">Download Materials</a></li>
                    <?php endif; ?>
                </ul>
            </li>
        <?php else: ?>

            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'login.php') ? 'active' : ''; ?>" href=" ../login.php">Login</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo ($current_page == 'register.php') ? 'active' : ''; ?>" href=" ../register.php">Register</a>
            </li>

        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<!-- Navbar End -->
