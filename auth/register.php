
<?php
include __DIR__ . '/../config/database.php';
include __DIR__ .'/../includes/header.php';

session_start();

$conn = connect_db();
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // 1. Check empty fields
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $errors[] = "All fields are required.";
    }

    // 2. Check password match
    if ($password !== $confirm_password) {
        $errors[] = "Password and Confirm Password do not match.";
    }

    // 3. Check password length
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }

    // 4. Check email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    // Continue only if there are no errors
    if (empty($errors)) {

        // 5. Check duplicate email
        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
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

        // 6. Insert user
        if (empty($errors)) {

            // Hash password
            $hashedpassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $sql = "INSERT INTO users (username, email, password)
                    VALUES (?, ?, ?)";

            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                die("Prepare failed: " . $conn->error);
            }

            $stmt->bind_param(
                "sss",
                $username,
                $email,
                $hashedpassword
            );

            if (!$stmt->execute()) {
                die("Registration failed: " . $stmt->error);
            }

            $stmt->close();
            $conn->close();

            // Redirect to login
            header("location: login.php");
            exit;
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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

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

        <div class="text-center mb-4">

            <div class="logo mb-3">
                <i class="bi bi-mortarboard-fill"></i>
            </div>

            <h3 class="fw-bold text-primary">UniManager</h3>

            <p class="text-muted">University Management System</p>

            <h4 class="fw-bold mt-3">Create Account</h4>

            <p class="text-muted">Register your new account</p>

        </div>

         

        <form method="POST" action="">

            <!-- Username -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>

                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="Enter username"
                       required>
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Email Address</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Enter email address"
                       required>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter password"
                       minlength="8"
                       required>
            </div>

            <!-- Confirm Password -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Confirm Password</label>

                <input type="password"
                       name="confirm_password"
                       class="form-control"
                       placeholder="Confirm password"
                       minlength="8"
                       required>
            </div>

            

            <!-- Submit -->
            <button type="submit" class="btn btn-register w-100">
                <i class="bi bi-person-plus-fill me-2"></i>
                Register
            </button>

        </form>

        <div class="text-center mt-4">
            <span class="text-muted">Already have an account?</span>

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

</body>
</html>
