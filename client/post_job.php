
<?php
session_start();

require_once "../config/database.php";

// Only clients can post jobs
if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["user_role"] !== "client"
) {
    header("Location: ../auth/login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["job_title"] ?? "");
    $category = trim($_POST["job_category"] ?? "");
    $description = trim($_POST["job_description"] ?? "");
    $skills = trim($_POST["required_skills"] ?? "");
    $budget = $_POST["budget"] ?? "";
    $currency = $_POST["currency"] ?? "LKR";
    $deadline = $_POST["deadline"] ?? "";

    if (
        $title === "" ||
        $category === "" ||
        $description === "" ||
        $budget === "" ||
        !is_numeric($budget) ||
        (float)$budget <= 0 ||
        !in_array($currency, ["LKR", "USD"], true)
    ) {
        $message = "Please enter valid job details.";

    } else {

        try {

            $sql = "INSERT INTO jobs
                (client_id, job_title, job_category,
                 job_description, required_skills,
                 budget, currency, deadline)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $_SESSION["user_id"],
                $title,
                $category,
                $description,
                $skills,
                $budget,
                $currency,
                $deadline !== "" ? $deadline : null
            ]);

            $message = "Job posted successfully!";

        } catch (PDOException $e) {

            error_log("Job Posting Error: " . $e->getMessage());
            $message = "Unable to post job. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Post a Job | SkillBridge</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow mx-auto"
         style="max-width: 700px;">

        <div class="card-body p-4">

            <h2 class="text-primary text-center mb-4">
                Post a New Job
            </h2>

            <?php if ($message !== ""): ?>

                <div class="alert alert-info">
                    <?= htmlspecialchars($message) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <label class="form-label">
                    Job Title
                </label>

                <input type="text"
                       name="job_title"
                       class="form-control mb-3"
                       maxlength="150"
                       required>


                <label class="form-label">
                    Job Category
                </label>

                <select name="job_category"
                        class="form-select mb-3"
                        required>

                    <option value="">Select Category</option>
                    <option value="Web Development">Web Development</option>
                    <option value="Graphic Design">Graphic Design</option>
                    <option value="Content Writing">Content Writing</option>
                    <option value="Digital Marketing">Digital Marketing</option>
                    <option value="Data Entry">Data Entry</option>
                    <option value="Video Editing">Video Editing</option>
                    <option value="Other">Other</option>

                </select>


                <label class="form-label">
                    Job Description
                </label>

                <textarea name="job_description"
                          class="form-control mb-3"
                          rows="5"
                          required></textarea>


                <label class="form-label">
                    Required Skills
                </label>

                <input type="text"
                       name="required_skills"
                       class="form-control mb-3"
                       placeholder="PHP, HTML, CSS, JavaScript">


                <label class="form-label">
                    Budget
                </label>

                <input type="number"
                       name="budget"
                       class="form-control mb-3"
                       min="0.01"
                       step="0.01"
                       required>


                <label class="form-label">
                    Currency
                </label>

                <select name="currency"
                        class="form-select mb-3"
                        required>

                    <option value="LKR">LKR</option>
                    <option value="USD">USD</option>

                </select>


                <label class="form-label">
                    Deadline
                </label>

                <input type="date"
                       name="deadline"
                       class="form-control mb-4">


                <button type="submit"
                        class="btn btn-primary w-100">

                    Post Job

                </button>

            </form>

            <a href="dashboard.php"
               class="btn btn-secondary w-100 mt-3">

                Back to Dashboard

            </a>

        </div>

    </div>

</div>

</body>
</html>
