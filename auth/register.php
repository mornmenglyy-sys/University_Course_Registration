
<?php
session_start();

require_once __DIR__ . '/../config/database.php';

$conn = connect_db();
$errors = [];

// Check if user already logged in
if (!empty($_SESSION['user_id'])) {
    $role = strtolower($_SESSION['role'] ?? 'user');

    if ($role === 'admin') {
        header("Location: ../dashboard.php");
    } else {
        header("Location: ../user/index.php");
    }
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // 1. Validate empty fields
    if (
        empty($username) ||
        empty($email) ||
        empty($password) ||
        empty($confirm_password)
    ) {
        $errors[] = "All fields are required.";
    }

    // 2. Validate username
    if (!empty($username) && strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters.";
    }

    // 3. Validate email
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    // 4. Validate password match
    if ($password !== $confirm_password) {
        $errors[] = "Password and Confirm Password do not match.";
    }

    // 5. Validate password length
    if (!empty($password) && strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }

    // Continue if no errors
    if (empty($errors)) {

        // 6. Check duplicate email
        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ? LIMIT 1"
        );

        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "Email already registered.";
        }

        $stmt->close();

        // 7. Insert new user
        if (empty($errors)) {

            $hashedpassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Default role = user
            $role = "user";
            $status = "active";

            $sql = "INSERT INTO users
                    (username, email, password, role, status)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }

            $stmt->bind_param(
                "sssss",
                $username,
                $email,
                $hashedpassword,
                $role,
                $status
            );

            if ($stmt->execute()) {

                $stmt->close();
                $conn->close();

                header("Location: login.php?success=registered");
                exit;

            } else {
                $errors[] = "Registration failed. Please try again.";
            }

            $stmt->close();
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | UniManager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
        }

        .register-card {
            width: 100%;
            max-width: 480px;
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,.08);
        }

        .logo {
            width: 65px;
            height: 65px;
            background: #2563eb;
            color: white;
            border-radius: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            margin: auto;
        }

        .form-control {
            padding: 12px;
        }

        .btn-register {
            background: #2563eb;
            color: white;
            padding: 12px;
            border: none;
        }

        .btn-register:hover {
            background: #1d4ed8;
            color: white;
        }
    </style>

</head>

<body>

<div class="container">

    <div class="register-card mx-auto">

        <!-- Header -->
        <div class="text-center mb-4">

            <div class="logo mb-3">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <h3 class="fw-bold text-primary">UniManager</h3>

            <p class="text-muted">University Management System</p>

            <h4 class="fw-bold mt-3">Create Account</h4>

            <p class="text-muted">Register your new account</p>

        </div>

        <!-- Display Errors -->
        <?php if (!empty($errors)): ?>

            <div class="alert alert-danger">

                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li>
                            <?= htmlspecialchars($error) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

            </div>

        <?php endif; ?>

        <!-- Register Form -->
        <form method="POST" action="">

            <!-- Username -->
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Username
                </label>

                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="Enter username"
                       value="<?= htmlspecialchars($username ?? '') ?>"
                       required>

            </div>

            <!-- Email -->
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Email Address
                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Enter email address"
                       value="<?= htmlspecialchars($email ?? '') ?>"
                       required>

            </div>

            <!-- Password -->
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Password
                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter password"
                       minlength="8"
                       required>

            </div>

            <!-- Confirm Password -->
            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Confirm Password
                </label>

                <input type="password"
                       name="confirm_password"
                       class="form-control"
                       placeholder="Confirm password"
                       minlength="8"
                       required>

            </div>

            <!-- Submit -->
            <button type="submit"
                    class="btn btn-register w-100">

                <i class="bi bi-person-plus-fill me-2"></i>
                Register

            </button>

        </form>

        <!-- Login Link -->
        <div class="text-center mt-4">

            <span class="text-muted">
                Already have an account?
            </span>

            <a href="login.php"
               class="text-primary fw-semibold text-decoration-none">
                Login
            </a>

        </div>

        <hr>

        <p class="text-center text-muted small mb-0">
            © 2026 UniManager. All Rights Reserved.
        </p>

    </div>

</div>
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
