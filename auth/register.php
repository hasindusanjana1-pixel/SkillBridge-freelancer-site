
<?php
session_start();
require_once "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form data
    $name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $role = $_POST["role"] ?? "";
    $password = $_POST["password"] ?? "";

    $education = $_POST["education_level"] ?? "";
    $business = trim($_POST["business_name"] ?? "");
    $workPreference = $_POST["work_preference"] ?? "";

    // Validate data
    if (
        $name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !in_array($role, ["student", "client"], true) ||
        strlen($password) < 8 ||
        ($role === "student" && (
            !in_array($education, ["School", "College", "University"], true) ||
            !in_array($workPreference, ["individual", "team", "both"], true)
        ))
    ) {
        $message = "Please enter valid details and complete all required fields.";

    } else {

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        try {

            // Insert user into database
            $sql = "INSERT INTO users
                (full_name, email, password, phone, role,
                 education_level, business_name, work_preference)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $name,
                $email,
                $hashedPassword,
                $phone,
                $role,
                $role === "student" ? $education : null,
                $role === "client" ? $business : null,
                $role === "student" ? $workPreference : null
            ]);

            $message = "Registration successful! You can now log in.";

} catch (PDOException $e) {

    if ($e->getCode() === "23000") {
        $message = "This email is already registered.";
    } else {
        $message = "Database Error: " . $e->getMessage();
    }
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

    <title>Register | SkillBridge</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow mx-auto" style="max-width:550px;">

        <div class="card-body p-4">

            <h2 class="text-center text-primary mb-4">
                Join SkillBridge
            </h2>

            <?php if ($message !== ""): ?>

                <div class="alert alert-info">
                    <?= htmlspecialchars($message) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <!-- Full Name -->
                <label class="form-label">Full Name</label>

                <input type="text"
                       name="full_name"
                       class="form-control mb-3"
                       required>


                <!-- Email -->
                <label class="form-label">Email</label>

                <input type="email"
                       name="email"
                       class="form-control mb-3"
                       required>


                <!-- Phone -->
                <label class="form-label">Phone Number</label>

                <input type="tel"
                       name="phone"
                       class="form-control mb-3">


                <!-- Account Type -->
                <label class="form-label">Account Type</label>

                <select name="role"
                        id="role"
                        class="form-select mb-3"
                        required>

                    <option value="">Select account type</option>

                    <option value="student">Student</option>

                    <option value="client">Client</option>

                </select>


                <!-- Student Fields -->
                <div id="studentFields" hidden>

                    <!-- Education Level -->
                    <div class="mb-3">

                        <label class="form-label">
                            Education Level
                        </label>

                        <select name="education_level"
                                id="education_level"
                                class="form-select">

                            <option value="">Select education</option>

                            <option value="School">School</option>

                            <option value="College">College</option>

                            <option value="University">University</option>

                        </select>

                    </div>


                    <!-- Work Preference -->
                    <div class="mb-3">

                        <label class="form-label">
                            Work Preference
                        </label>

                        <select name="work_preference"
                                id="work_preference"
                                class="form-select">

                            <option value="">Select your preference</option>

                            <option value="individual">
                                Individual Work
                            </option>

                            <option value="team">
                                Team Work
                            </option>

                            <option value="both">
                                Both Individual and Team Work
                            </option>

                        </select>

                    </div>

                </div>


                <!-- Client Fields -->
                <div id="businessField" hidden>

                    <label class="form-label">
                        Business Name (Optional)
                    </label>

                    <input type="text"
                           name="business_name"
                           class="form-control mb-3">

                </div>


                <!-- Password -->
                <label class="form-label">Password</label>

                <input type="password"
                       name="password"
                       class="form-control mb-3"
                       minlength="8"
                       required>


                <!-- Register Button -->
                <button type="submit"
                        class="btn btn-primary w-100">

                    Register

                </button>

            </form>


            <p class="text-center mt-3">

                Already have an account?

                <a href="login.php">Login</a>

            </p>

        </div>

    </div>

</div>


<!-- JavaScript -->
<script>

const role = document.getElementById("role");

const studentFields = document.getElementById("studentFields");

const business = document.getElementById("businessField");

const educationLevel = document.getElementById("education_level");

const workPreference = document.getElementById("work_preference");


function updateFields() {

    const isStudent = role.value === "student";

    const isClient = role.value === "client";

    studentFields.hidden = !isStudent;

    business.hidden = !isClient;

    educationLevel.required = isStudent;

    workPreference.required = isStudent;

}


role.addEventListener("change", updateFields);

updateFields();

</script>

</body>
</html>
