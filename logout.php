<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Logged Out | CSIT Portal</title>
    <link link href="assets/Bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-5">
    <div class="text-center">
        <h2 class="text-success">You have been logged out successfully!</h2>
        <p class="mt-3">Thank you for visiting the CSIT Department Portal.</p>
        <a href="login.php" class="btn btn-primary mt-3">Login Again</a>
        <a href="public/index.php" class="btn btn-primary mt-3">Go to Home</a>
    </div>
</div>

</body>
</html>
