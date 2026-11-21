
<?php
session_start();

require_once "../config/database.php";

// Only students can view jobs
if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["user_role"] !== "student"
) {
    header("Location: ../auth/login.php");
    exit;
}

$message = "";

try {

    // Get all open jobs
    $sql = "SELECT
                jobs.*,
                users.full_name AS client_name
            FROM jobs
            INNER JOIN users
                ON jobs.client_id = users.id
            WHERE jobs.job_status = 'open'
            ORDER BY jobs.created_at DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log("Find Jobs Error: " . $e->getMessage());
    $jobs = [];
    $message = "Unable to load jobs. Please try again.";

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Find Jobs | SkillBridge</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="text-primary mb-2">
        Find Freelance Jobs
    </h2>

    <p>
        Explore available jobs and find opportunities.
    </p>

    <?php if ($message !== ""): ?>

        <div class="alert alert-danger">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>

    <div class="row mt-4">

        <?php if (count($jobs) > 0): ?>

            <?php foreach ($jobs as $job): ?>

                <div class="col-md-6 col-lg-4 mb-4">

                    <div class="card shadow h-100">

                        <div class="card-body">

                            <h5 class="card-title text-primary">

                                <?= htmlspecialchars($job["job_title"]) ?>

                            </h5>

                            <p class="text-muted">

                                <?= htmlspecialchars($job["job_category"]) ?>

                            </p>

                            <p>

                                <?= htmlspecialchars(
                                    substr($job["job_description"], 0, 120)
                                ) ?>...

                            </p>

                            <p>
                                <strong>Budget:</strong>

                                <?= htmlspecialchars($job["currency"]) ?>

                                <?= htmlspecialchars($job["budget"]) ?>

                            </p>

                            <p>
                                <strong>Client:</strong>

                                <?= htmlspecialchars($job["client_name"]) ?>

                            </p>

                            <p>
                                <strong>Deadline:</strong>

                                <?= !empty($job["deadline"])
                                    ? htmlspecialchars($job["deadline"])
                                    : "Not specified" ?>

                            </p>

                            <a href="job_details.php?id=<?= (int)$job["job_id"] ?>"
                               class="btn btn-primary w-100">

                                View Details

                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">

                <div class="alert alert-info">
                    No jobs are available at the moment.
                </div>

            </div>

        <?php endif; ?>

    </div>

    <a href="dashboard.php" class="btn btn-secondary mt-3">
        Back to Dashboard
    </a>

</div>

</body>
</html>
