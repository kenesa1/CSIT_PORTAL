<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CSIT Department</title>
    <link rel="icon" href="/CSIT_PORTAL/assets/images/logo.ico" type="image/png">

    
</head>
<body>

<?php 
$pageTitle = "Home page";
include('../includes/header.php');?>

<!-- Hero Section -->
<section class="text-white text-center py-5" id="scope">
    <div class="container">
        <h1 class="display-4">Welcome to the Computer Science and Information Technology Department</h1>
        <p class="lead">Empowering future innovators through knowledge and research.</p>
        <a href="../login.php" class="btn btn-light btn-lg mt-3">Login Now</a>
    </div>
</section>

<!-- About Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-4">About Our Department</h2>
        <p class="text-center">The Department of Computer Science and Information Technology (CSIT) at Kotebe University of Education is dedicated to providing a world-class education in computing, research, and innovation. We focus on fostering critical thinking, leadership skills, and real-world problem-solving abilities in our students.</p>
    </div>
</section>

<!-- News / Events Section -->
<section class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-4">Latest News & Events</h2>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Workshop on AI</h5>
                        <p class="card-text">Join our 2-day AI workshop to explore the latest trends and tools in Artificial Intelligence.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Annual Project Exhibition</h5>
                        <p class="card-text">Our students showcase their innovative final year projects at the annual exhibition.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Research Paper Submissions</h5>
                        <p class="card-text">Faculty members are invited to submit their research papers for departmental publication.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5 text-center">
    <div class="container">
        <h2 class="mb-4">Get in Touch</h2>
        
        <p>Have questions or inquiries? We would love to hear from you.</p>
        <a href="contact.php" class="btn btn-success btn-lg">Contact Us</a>
    </div>
</section>

<?php include('../includes/footer.php'); ?>
</body>
</html>
