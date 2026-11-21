
<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["user_role"] !== "student"
) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard | SkillBridge</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="text-primary">
        Student Dashboard
    </h2>

    <h4 class="mt-3">
        Welcome, <?= htmlspecialchars($_SESSION["user_name"]) ?>!
    </h4>

    <p>You are successfully logged in to SkillBridge.</p>

    <div class="row mt-4">

        <div class="col-md-4 mb-3">

            <div class="card shadow p-3">
                <h5>Find Jobs</h5>
                <p>Explore available freelance jobs.</p>
            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card shadow p-3">
                <h5>My Applications</h5>
                <p>View your job applications.</p>
            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card shadow p-3">
                <h5>My Teams</h5>
                <p>Manage your project teams.</p>
            </div>

        </div>

    </div>

    <a href="../auth/logout.php"
       class="btn btn-danger mt-3">
        Logout
    </a>

</div>

<div class="card shadow p-3">
    <h5>Find Jobs</h5>
    <p>Explore available freelance jobs.</p>

    <a href="find_jobs.php" class="btn btn-primary">
        Find Jobs
    </a>
</div>

</body>
</html>
