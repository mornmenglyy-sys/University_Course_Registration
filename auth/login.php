

<?php
session_start();

include __DIR__ . '/../config/database.php';

$conn = connect_db();
$error = "";

// Check if already logged in
if (isset($_SESSION['user_id'])) {

    header("Location:/Project_University_Course_Registration/admin/dashborad.php");
    exit;

    // $role = strtolower($_SESSION['role'] ?? '');

    // if ($role === 'admin') {
    //     header("Location: /Project_University_Course_Registration/admin/dashborad.php");
    //     exit;

    // } elseif ($role === 'student') {
    //     header("location: index.php");
    //     exit;
    // }

    // // Invalid role
    // session_unset();
    // session_destroy();

    // header("Location: /Project_University_Course_Registration/auth/login.php");
    // exit;
}

// Login process
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {

        $error = "All fields are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Invalid email address.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, username, email, password, role, status
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {

            if ($user['status'] !== 'active') {

                $error = "Your account is not active.";

            } else {

                $role = strtolower($user['role']);

                // Allow only admin and user
                if (!in_array($role, ['admin', 'user'], true)) {

                    $error = "Invalid user role.";

                } else {

                    // Create session
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $role;

                    $stmt->close();
                    $conn->close();

                    // Redirect by role
                    if ($role === 'admin') {

                        header("Location: /Project_University_Course_Registration/admin/dashborad.php");

                    } else {

                        header("Location: /Project_University_Course_Registration/index.php");
                    }

                    exit;
                }
            }

        } else {

            $error = "Invalid email or password.";
        }

        $stmt->close();
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UniManager</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 35px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .08);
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

        .btn-login {
            background: #2563eb;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
        }

        .btn-login:hover {
            background: #1d4ed8;
            color: white;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="login-card mx-auto">

            <div class="text-center mb-4">

                <div class="logo mb-3">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>

                <h3 class="fw-bold text-primary">UniManager</h3>

                <p class="text-muted">
                    University Management System
                </p>

            </div>

            <h4 class="fw-bold mb-2">Welcome Back!</h4>

            <p class="text-muted mb-4">
                Please login to your account.
            </p>

            <form action="#" method="POST">

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email Address</label>

                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-envelope"></i>
                        </span>

                        <input type="email"
                            name="email"
                            class="form-control"
                            placeholder="Enter your email"
                            required>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>

                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Enter your password"
                            required>

                        <button type="button"
                            class="btn btn-outline-secondary"
                            onclick="togglePassword()">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember -->
                <div class="d-flex justify-content-between mb-4">

                    <div class="form-check">
                        <input type="checkbox"
                            class="form-check-input"
                            id="remember">

                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>

                    <a href="#" class="text-primary text-decoration-none">
                        Forgot Password?
                    </a>

                </div>

                <!-- Login -->
                <button type="submit" class="btn btn-login w-100">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Login
                </button>

                <div class="text-center mt-4">
                    <span class="text-muted">your can register?</span>

                    <a href="register.php"
                        class="text-primary fw-semibold text-decoration-none">
                        Register
                    </a>
                </div>

            </form>

            <hr class="my-4">

            <p class="text-center text-muted small mb-0">
                © 2026 UniManager. All Rights Reserved.
            </p>

        </div>

    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>