<?php
session_start();
include('db/config.php');


$error = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['login_success'] = true;
        $_SESSION['login_success'] = "Welcome back, " . $user['username'] . "!";

        // Role-based redirect
        if ($user['role'] == 'admin') {
            header('Location: admin/dashboard.php');
        } elseif ($user['role'] == 'faculty') {
            header('Location: faculty/dashboard.php');
        } else {
            header('Location: student/dashboard.php');
        }
        exit();
    } else {
        $error = "Invalid Email or Password!";
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login | CSIT Portal</title>
    <link link href="assets/Bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">
</head>
<body class="bg-light">
    
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header text-center bg-success text-white">
                    <h4>Welcome Back!</h4>
                </div>
                <div class="card-body">

                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" name="login" class="btn btn-success w-100">Login</button>
                    </form>

                    <p class="mt-3 text-center">
                        Don't registered? <a href="register.php">Register Now</a>
                    </p>
                    <p class="mt-3 text-center">
                        <a href="public/index.php">Back to Home</a>
                    </p>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
