<?php
include 'config.php';
$result = $conn->query("SELECT * FROM jobs");

// Set website name
$websiteName = "JAMS";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $websiteName; ?> | Home</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Welcome to <?php echo $websiteName; ?> – Find your dream job from trusted companies.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { padding-top: 80px; background: #f4f6f8; }

        /* Header */
        header { position: fixed; top:0; width:100%; background:#2c3e50; padding:14px 40px; z-index:1000; }
        header nav { display:flex; justify-content:flex-end; gap:25px; align-items:center; }
        header nav a { color:#fff; text-decoration:none; font-weight:500; }
        header nav a:hover { color:#FFD700; }
        .login-btn { background:#FFD700; border:none; padding:8px 20px; border-radius:25px; font-weight:600; color:#2c3e50; }

        /* Hero */
        .hero { height:320px; background: linear-gradient(rgba(0,0,0,.6), rgba(0,0,0,.6)), url('https://i.pinimg.com/1200x/95/8c/20/958c20c7d82325ea5ae05ec1b5ae4160.jpg') center/cover; color:#fff; display:flex; align-items:center; justify-content:center; text-align:center; }

        /* Job Cards */
        .job-card { background:#fff; border-radius:10px; padding:20px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }
        .job-title { font-size:1.2rem; font-weight:700; }
        .job-info { font-size:0.95rem; color:#555; }
        .job-info i { margin-right:6px; color:#1c80e4; }
        .btn-apply { background:#28a745; color:#fff; padding:7px 14px; border-radius:5px; text-decoration:none; margin-right:8px; }
        .btn-detail { background:#1c80e4; color:#fff; padding:7px 14px; border-radius:5px; text-decoration:none; }

        /* Sections */
        .section-title { text-align:center; font-weight:700; margin-bottom:30px; }

        /* Testimonials */
        .testimonial-card { background:#fff; border-radius:10px; padding:20px; box-shadow:0 4px 10px rgba(0,0,0,0.1); }

        /* FAQ */
        .faq-question { cursor:pointer; font-weight:600; }

        /* Footer */
        footer { background:#2c3e50; color:#ccc; padding:40px 20px 20px; }
        footer h5 { color:#fff; }
        footer a { color:#ccc; text-decoration:none; display:block; }
        footer a:hover { color:#FFD700; }
        .footer-bottom { text-align:center; font-size:0.9rem; margin-top:20px; color:#aaa; }
    </style>
</head>
<body>

<header>
    <nav>
        <a href="index.php" class="fw-bold fs-4"><?php echo $websiteName; ?></a>
        <a href="index.php">Home</a>
        <a href="contact.php">Contact</a>
        <a href="submit_application.php">Application</a>
        <form action="login.php" method="get"><button class="login-btn">Login</button></form>
    </nav>
</header>

<!-- Hero -->
<div class="hero">
    <div>
        <h1>Welcome to <?php echo $websiteName; ?></h1>
        <p>Find your dream job from trusted companies</p>
    </div>
</div>

<!-- Latest Jobs -->
<div class="container my-5">
    <h2 class="section-title">Latest Job Openings </h2>
    <div class="row g-4">
        <?php
        if ($result->num_rows > 0) {
            while ($job = $result->fetch_assoc()) {
                echo "<div class='col-md-4'>";
                echo "<div class='job-card'>";
                echo "<div class='job-title'>{$job['title']}</div>";
                echo "<div class='job-info'><i class='bi bi-geo-alt'></i>{$job['location']}</div>";
                echo "<div class='job-info'><i class='bi bi-calendar-event'></i>{$job['deadline']}</div>";
                echo "<div class='job-info'><i class='bi bi-cash'></i>\${$job['salary']}</div>";
                echo "<div class='mt-3'>";
                echo "<a href='apply.php?job_id={$job['job_id']}' class='btn-apply'>Apply</a>";
                echo "<a href='detail.php?job_id={$job['job_id']}' class='btn-detail'>Details</a>";
                echo "</div></div></div>";
            }
        } else {
            echo "<p class='text-center text-muted'>No jobs available.</p>";
        }
        ?>
    </div>
</div>

<!-- How It Works -->
<div class="container my-5">
    <h2 class="section-title">How It Works at <?php echo $websiteName; ?></h2>
    <div class="row text-center g-4">
        <div class="col-md-4">
            <i class="bi bi-person-plus fs-1 text-primary"></i>
            <h5 class="mt-3">Create Account</h5>
            <p class="text-muted">Register and complete your profile.</p>
        </div>
        <div class="col-md-4">
            <i class="bi bi-search fs-1 text-success"></i>
            <h5 class="mt-3">Find Jobs</h5>
            <p class="text-muted">Search and explore job opportunities.</p>
        </div>
        <div class="col-md-4">
            <i class="bi bi-send fs-1 text-warning"></i>
            <h5 class="mt-3">Apply Easily</h5>
            <p class="text-muted">Submit applications in just one click.</p>
        </div>
    </div>
</div>

<!-- Testimonials -->
<div class="container my-5">
    <h2 class="section-title">What Our Users Say about <?php echo $websiteName; ?></h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="testimonial-card text-center">
                <p>"I found my dream job within a week! The portal is amazing."</p>
                <h6 class="mt-3 fw-bold">- Sarah J.</h6>
            </div>
        </div>
        <div class="col-md-4">
            <div class="testimonial-card text-center">
                <p>"Easy to use and full of verified job listings. Highly recommended!"</p>
                <h6 class="mt-3 fw-bold">- Mark T.</h6>
            </div>
        </div>
        <div class="col-md-4">
            <div class="testimonial-card text-center">
                <p>"A great platform connecting talented candidates with top companies."</p>
                <h6 class="mt-3 fw-bold">- Priya S.</h6>
            </div>
        </div>
    </div>
</div>

<!-- FAQ -->
<div class="container my-5">
    <h2 class="section-title">Frequently Asked Questions</h2>
    <div class="accordion" id="faqAccordion">
        <div class="accordion-item">
            <h2 class="accordion-header" id="faq1">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">How do I apply for a job?</button>
            </h2>
            <div id="collapse1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">Click the Apply button on the job listing and fill out your details. You can also upload your resume.</div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="faq2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">Is registration free?</button>
            </h2>
            <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">Yes, creating an account and applying for jobs is completely free.</div>
            </div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header" id="faq3">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">Can I track my applications?</button>
            </h2>
            <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                <div class="accordion-body">Yes, you can view the status of all your applications in your dashboard.</div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5><?php echo $websiteName; ?></h5>
                <p>Helping job seekers connect with companies.</p>
            </div>
            <div class="col-md-2">
                <h5>Links</h5>
                <a href="index.php">Home</a>
                <a href="contact.php">Contact</a>
            </div>
            <div class="col-md-3">
                <h5>Resources</h5>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms</a>
            </div>
            <div class="col-md-3">
                <h5>Contact</h5>
                <p>Email: info@jobportalpro.com</p>
                <p>Phone: +1 234 567 890</p>
            </div>
        </div>
        <div class="footer-bottom">
            © 2026 <?php echo $websiteName; ?>. All rights reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
