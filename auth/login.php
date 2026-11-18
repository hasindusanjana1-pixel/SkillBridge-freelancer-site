
<?php
session_start();

require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get login details
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Validate input
    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        $password === ""
    ) {
        $message = "Please enter a valid email and password.";

    } else {

        try {

            // Find user by email
            $sql = "SELECT id, full_name, email, password, role
                    FROM users
                    WHERE email = ?";

            $stmt = $conn->prepare($sql);

            $stmt->execute([$email]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Check password
            if (
                $user &&
                password_verify($password, $user["password"])
            ) {

                // Create a new session ID
                session_regenerate_id(true);

                // Save user details in session
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["full_name"];
                $_SESSION["user_role"] = $user["role"];

                // Redirect according to account type
                if ($user["role"] === "student") {

                    header("Location: ../student/dashboard.php");
                    exit;

                } elseif ($user["role"] === "client") {

                    header("Location: ../client/dashboard.php");
                    exit;

                } elseif ($user["role"] === "admin") {

                    header("Location: ../admin/dashboard.php");
                    exit;
                }

            } else {

                $message = "Incorrect email or password.";

            }

        } catch (PDOException $e) {

            $message = "Something went wrong. Please try again.";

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

    <title>Login | SkillBridge</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow mx-auto"
         style="max-width: 450px;">

        <div class="card-body p-4">

            <h2 class="text-center text-primary mb-4">
                SkillBridge Login
            </h2>

            <?php if ($message !== ""): ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars($message) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <label class="form-label">
                    Email Address
                </label>

                <input type="email"
                       name="email"
                       class="form-control mb-3"
                       required>


                <label class="form-label">
                    Password
                </label>

                <input type="password"
                       name="password"
                       class="form-control mb-3"
                       required>


                <button type="submit"
                        class="btn btn-primary w-100">

                    Login

                </button>

            </form>

            <p class="text-center mt-3">

                Don't have an account?

                <a href="register.php">Register</a>

            </p>

            <p class="text-center">

                <a href="../index.php">Back to Home</a>

            </p>

        </div>

    </div>

</div>

</body>
</html>
