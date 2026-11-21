
<?php
session_start();

require_once "../config/database.php";

// Only students can view job details
if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["user_role"] !== "student"
) {
    header("Location: ../auth/login.php");
    exit;
}

$jobId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$jobId || $jobId <= 0) {
    die("Invalid job ID.");
}

try {

    // Get selected job and client details
    $sql = "SELECT
                jobs.*,
                users.full_name AS client_name
            FROM jobs
            INNER JOIN users
                ON jobs.client_id = users.id
            WHERE jobs.job_id = ?
            AND jobs.job_status = 'open'";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$jobId]);

    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$job) {
        die("Job not found or no longer available.");
    }

} catch (PDOException $e) {

    error_log("Job Details Error: " . $e->getMessage());
    die("Unable to load job details. Please try again.");

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Job Details | SkillBridge</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow mx-auto"
         style="max-width: 750px;">

        <div class="card-body p-4">

            <h2 class="text-primary mb-3">

                <?= htmlspecialchars($job["job_title"]) ?>

            </h2>

            <span class="badge bg-primary mb-3">

                <?= htmlspecialchars($job["job_category"]) ?>

            </span>

            <hr>

            <h5>Job Description</h5>

            <p>
                <?= nl2br(htmlspecialchars($job["job_description"])) ?>
            </p>

            <hr>

            <h5>Required Skills</h5>

            <p>
                <?= !empty($job["required_skills"])
                    ? htmlspecialchars($job["required_skills"])
                    : "Not specified" ?>
            </p>

            <hr>

            <h5>Budget</h5>

            <p>
                <?= htmlspecialchars($job["currency"]) ?>

                <?= htmlspecialchars($job["budget"]) ?>
            </p>

            <hr>

            <h5>Deadline</h5>

            <p>
                <?= !empty($job["deadline"])
                    ? htmlspecialchars($job["deadline"])
                    : "Not specified" ?>
            </p>

            <hr>

            <h5>Client Information</h5>

            <p>
                <?= htmlspecialchars($job["client_name"]) ?>
            </p>

            <p class="text-muted">

                Posted on:

                <?= htmlspecialchars($job["created_at"]) ?>

            </p>

            <a href="find_jobs.php"
               class="btn btn-secondary w-100 mt-3">

                Back to Find Jobs

            </a>

        </div>

    </div>

</div>

</body>
</html>
