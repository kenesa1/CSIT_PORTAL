<?php
session_start();
include('db/config.php');

$success = $error = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $verification_code = mysqli_real_escape_string($conn, $_POST['verification_code']);

// Check if email exists in preapproved list with correct role and code
$checkCode = mysqli_query($conn, "SELECT * FROM preapproved_users WHERE email='$email' AND role='$role' AND verification_code='$verification_code'");

if (mysqli_num_rows($checkCode) === 0) {
    $error = "Verification failed! You are not authorized to register as '$role'.";
} else {
    // Check if email already exists in users
    $checkEmail = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($checkEmail) > 0) {
        $error = "Email already registered!";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $insert = mysqli_query($conn, "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashedPassword', '$role')");

        if ($insert) {
            $_SESSION['user_id'] = mysqli_insert_id($conn);
            $_SESSION['role'] = $role;

            // Optional: Remove used verification code
            mysqli_query($conn, "DELETE FROM preapproved_users WHERE email='$email'");

            // Redirect by role
            if ($role == 'admin') {
                header('Location: admin/dashboard.php');
            } elseif ($role == 'faculty') {
                header('Location: faculty/dashboard.php');
            } else {
                header('Location: student/dashboard.php');
            }
            exit();
        } else {
            $error = "Registration failed! Please try again.";
        }
    }
}
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register | CSIT Portal</title>
    <link link href="assets/Bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header text-center bg-primary text-white">
                    <h4>Registration Form</h4>
                </div>
                <div class="card-body">

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Role</label>
                            <select name="role" class="form-select" required>
                                <option value="">Select Role</option>
                                <option value="student">Student</option>
                                <option value="faculty">Faculty</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="mb-3">
    <label>Verification Code</label>
    <input type="text" name="verification_code" class="form-control" required>
</div>


                        <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
                    </form>

                    <p class="mt-3 text-center">
                        Already registered? <a href="login.php">Login Here</a>
                    </p>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
