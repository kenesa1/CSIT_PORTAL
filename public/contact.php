<?php
$pageTitle = "Student Dashboard";
include('../db/config.php');

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $query = mysqli_query($conn, "INSERT INTO contact_inquiries (name, email, message) VALUES ('$name', '$email', '$message')");

    if ($query) {
        $success = "Inquiry Submitted Successfully!";
    } else {
        $error = "Submission Failed!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>
    <link href=" ../bootstrap/bootstrap-5.3.5-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">
</head>
<body>
<?php
include('../includes/header.php');
include('../db/config.php');

$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $query = "INSERT INTO contact (name, email, subject, message) 
              VALUES ('$name', '$email', '$subject', '$message')";

    if (mysqli_query($conn, $query)) {
        $success = "Your message was sent successfully!";
    } else {
        $error = "Something went wrong. Please try again.";
    }
}
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Contact Us</h2>

    <?php if ($success) echo "<div class='alert alert-success'>$success</div>"; ?>
    <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Your Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Your Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Subject</label>
            <input type="text" name="subject" class="form-control">
        </div>
        <div class="mb-3">
            <label>Message</label>
            <textarea name="message" rows="5" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary w-100">Send Message</button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>

</body>
</html>
