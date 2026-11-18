
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SkillBridge | Student Freelance Marketplace</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            SkillBridge
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Find Jobs</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Find Students</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Create a Team</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">About Us</a>
                </li>
            </ul>

            <a href="auth/login.php" class="btn btn-outline-primary me-2">
                Login
            </a>

            <a href="auth/register.php" class="btn btn-primary">
                Register
            </a>

        </div>
    </div>
</nav>


<!-- Hero Section -->
<section class="hero-section">

    <div class="container text-center">

        <h1>
            Your Skills. Your Opportunities.
            <br>
            Your Future.
        </h1>

        <p>
            Find freelance jobs, connect with clients
            and build your own project teams.
        </p>

        <div class="search-box">

            <input type="text"
                   class="form-control"
                   placeholder="What service are you looking for?">

            <button class="btn btn-primary">
                Search
            </button>

        </div>

        <div class="mt-4">
            <a href="auth/register.php"
               class="btn btn-light btn-lg">
                Get Started
            </a>
        </div>

    </div>

</section>


<!-- Categories -->
<section class="container py-5">

    <h2 class="section-title">Popular Categories</h2>

    <p class="text-center text-muted">
        Explore opportunities based on your skills.
    </p>

    <div class="row g-4 mt-3">

        <div class="col-md-3 col-6">
            <div class="category-card">
                <h5>Web Development</h5>
                <p>Build websites and applications.</p>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="category-card">
                <h5>Graphic Design</h5>
                <p>Create logos and designs.</p>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="category-card">
                <h5>Content Writing</h5>
                <p>Write articles and content.</p>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="category-card">
                <h5>Digital Marketing</h5>
                <p>Promote businesses online.</p>
            </div>
        </div>

    </div>

</section>


<!-- How It Works -->
<section class="how-section py-5">

    <div class="container">

        <h2 class="section-title">How SkillBridge Works</h2>

        <div class="row g-4 mt-3">

            <div class="col-md-4">
                <div class="step-card">
                    <h3>01</h3>
                    <h5>Create Your Profile</h5>
                    <p>
                        Students can register and
                        add their skills and portfolios.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="step-card">
                    <h3>02</h3>
                    <h5>Find Opportunities</h5>
                    <p>
                        Find freelance jobs or
                        suitable students for projects.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="step-card">
                    <h3>03</h3>
                    <h5>Work Together</h5>
                    <p>
                        Work individually or create
                        teams to complete projects.
                    </p>
                </div>
            </div>

        </div>

    </div>

</section>


<!-- Footer -->
<footer class="footer">

    <div class="container text-center">

        <h4>SkillBridge</h4>

        <p>
            Connecting student skills with
            freelance opportunities.
        </p>

        <p class="mb-0">
            &copy; 2026 SkillBridge. All rights reserved.
        </p>

    </div>

</footer>


<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

<script src="assets/js/script.js"></script>

</body>
</html>
