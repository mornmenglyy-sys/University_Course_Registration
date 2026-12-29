
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

$conn = connect_db();

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: index.php");
    exit;
}

// Get Department Data
$sql = "SELECT * FROM students WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Check Department Exists
if (!$student) {
    header("Location: index.php");
    exit;
}


$errors = [];

$department_id = "";
$student_code = "";
$name = "";
$gender = "";
$dob = "";
$email = "";
$phone = "";
$address = "";
$profile = "";

// Get departments from database
$departmentSql = "SELECT id, department_name FROM departments ORDER BY department_name ASC";
$departmentResult = mysqli_query($conn, $departmentSql);

if (!$departmentResult) {
    die("Department Query Failed: " . mysqli_error($conn));
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === "POST") {

    $department_id = $_POST['department_id'] ?? "";
    $student_code = trim($_POST['student_code'] ?? "");
    $name = trim($_POST['name'] ?? "");
    $gender = $_POST['gender'] ?? "";
    $dob = $_POST['dob'] ?? "";
    $email = trim($_POST['email'] ?? "");
    $phone = trim($_POST['phone'] ?? "");
    $address = trim($_POST['address'] ?? "");

    // Validation
    if (empty($student_code)) {
        $errors[] = "Student code is required.";
    }

    if (empty($name)) {
        $errors[] = "Student name is required.";
    }

    if (!empty($gender) && !in_array($gender, ['Male', 'Female'], true)) {
        $errors[] = "Invalid gender.";
    }

    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if (!empty($department_id) && !filter_var($department_id, FILTER_VALIDATE_INT)) {
        $errors[] = "Invalid department.";
    }

    // Check duplicate student code
    if (empty($errors)) {

        $checkSql = "SELECT id FROM students WHERE student_code = ?";
        $checkStmt = mysqli_prepare($conn, $checkSql);

        mysqli_stmt_bind_param($checkStmt, "s", $student_code);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            $errors[] = "Student code already exists.";
        }

        mysqli_stmt_close($checkStmt);
    }

    // Upload Profile Image
    if (
        isset($_FILES['profile']) &&
        $_FILES['profile']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['profile']['error'] !== UPLOAD_ERR_OK) {

            $errors[] = "Image upload failed.";

        } else {

            $file = $_FILES['profile'];

            // Maximum 2MB
            if ($file['size'] > 2 * 1024 * 1024) {

                $errors[] = "Image size must not exceed 2MB.";

            } else {

                // Validate image MIME type
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);

                $allowed = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp'
                ];

                if (
                    !isset($allowed[$mime]) ||
                    getimagesize($file['tmp_name']) === false
                ) {

                    $errors[] = "Only JPG, PNG and WEBP images are allowed.";

                } else {

                    // Create upload directory
                    $uploadDir = __DIR__ . '/../../uploads/students/';

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    // Generate unique filename
                    $filename = uniqid('student_', true) . '.' . $allowed[$mime];

                    $destination = $uploadDir . $filename;

                    if (move_uploaded_file($file['tmp_name'], $destination)) {

                        $profile = 'uploads/students/' . $filename;

                    } else {

                        $errors[] = "Failed to save profile image.";

                    }
                }
            }
        }
    }

    // Insert student into database
    if (empty($errors)) {

        $departmentValue = ($department_id === "")
            ? null
            : (int)$department_id;

        $dobValue = ($dob === "") ? null : $dob;
        $emailValue = ($email === "") ? null : $email;
        $profileValue = ($profile === "") ? null : $profile;

        $sql = "INSERT INTO students
                (
                    department_id,
                    student_code,
                    name,
                    profile,
                    gender,
                    dob,
                    email,
                    phone,
                    address
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "issssssss",
                $departmentValue,
                $student_code,
                $name,
                $profileValue,
                $gender,
                $dobValue,
                $emailValue,
                $phone,
                $address
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                header("Location: index.php?success=1");
                exit;

            } else {

                $errors[] = "Failed to add student: " . mysqli_stmt_error($stmt);

                mysqli_stmt_close($stmt);
            }

        } else {

            $errors[] = "Database error: " . mysqli_error($conn);

        }
    }
}

// Include header after PHP processing
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex vh-100 overflow-hidden">

    <!-- Sidebar -->
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>

    <!-- Main Area -->
    <div class="d-flex flex-column flex-grow-1 overflow-hidden">

        <!-- Navbar -->
        <div class="sticky-top flex-shrink-0">
            <?php include __DIR__ . '/../../includes/navbar.php'; ?>
        </div>

        <main class="main-content flex-grow-1 overflow-auto bg-body-tertiary p-3 p-md-4">

            <div class="container-fluid">

                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h3 class="fw-bold mb-1">Add New Student</h3>
                        <p class="text-muted mb-0">
                            Create a new student record
                        </p>
                    </div>

                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>

                </div>

                <!-- Error Messages -->
                <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                <?php endif; ?>

                <!-- Student Form -->
                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-person-plus"></i>
                            Student Information
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <form action="" method="POST" enctype="multipart/form-data">

                            <div class="row">

                                <!-- Department -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Department
                                    </label>

                                    <select name="department_id" class="form-select">

                                        <option value="">Select Department</option>

                                        <?php while ($department = mysqli_fetch_assoc($departmentResult)): ?>

                                            <option
                                                value="<?= (int)$department['id'] ?>"
                                                <?= (string)$department_id === (string)$department['id'] ? 'selected' : '' ?>>

                                                <?= htmlspecialchars($department['department_name']) ?>

                                            </option>

                                        <?php endwhile; ?>

                                    </select>

                                </div>

                                <!-- Student Code -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Student Code *
                                    </label>

                                    <input
                                        type="text"
                                        name="student_code"
                                        class="form-control"
                                        placeholder="Enter student code"
                                        value="<?= htmlspecialchars($student_code) ?>"
                                        required>

                                </div>

                                <!-- Name -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Full Name *
                                    </label>

                                    <input
                                        type="text"
                                        name="name"
                                        class="form-control"
                                        placeholder="Enter full name"
                                        value="<?= htmlspecialchars($name) ?>"
                                        required>

                                </div>

                                <!-- Gender -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Gender
                                    </label>

                                    <select name="gender" class="form-select">

                                        <option value="">Select Gender</option>

                                        <option value="Male"
                                            <?= $gender === 'Male' ? 'selected' : '' ?>>
                                            Male
                                        </option>

                                        <option value="Female"
                                            <?= $gender === 'Female' ? 'selected' : '' ?>>
                                            Female
                                        </option>

                                    </select>

                                </div>

                                <!-- DOB -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Date of Birth
                                    </label>

                                    <input
                                        type="date"
                                        name="dob"
                                        class="form-control"
                                        value="<?= htmlspecialchars($dob) ?>">

                                </div>

                                <!-- Email -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Email Address
                                    </label>

                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control"
                                        placeholder="example@gmail.com"
                                        value="<?= htmlspecialchars($email) ?>">

                                </div>

                                <!-- Phone -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Phone Number
                                    </label>

                                    <input
                                        type="text"
                                        name="phone"
                                        class="form-control"
                                        placeholder="Enter phone number"
                                        value="<?= htmlspecialchars($phone) ?>">

                                </div>

                                <!-- Address -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Address
                                    </label>

                                    <textarea
                                        name="address"
                                        class="form-control"
                                        rows="3"
                                        placeholder="Enter address"><?= htmlspecialchars($address) ?></textarea>

                                </div>

                                <!-- Profile Image -->
                                <div class="col-md-6 mb-3">

                                    <label for="profile" class="form-label fw-semibold">
                                        Student Profile Image
                                    </label>

                                    <input
                                        type="file"
                                        name="profile"
                                        id="profile"
                                        class="form-control"
                                        accept="image/png, image/jpeg, image/webp">

                                    <small class="text-muted">
                                        JPG, PNG, WEBP. Maximum size: 2MB.
                                    </small>

                                    <!-- Image Preview -->
                                    <div class="mt-3">

                                        <img
                                            id="profilePreview"
                                            src="https://placehold.co/100x100?text=Profile"
                                            alt="Profile Preview"
                                            class="rounded-circle border"
                                            width="100"
                                            height="100"
                                            style="object-fit: cover;">

                                    </div>

                                </div>

                            </div>

                            <hr>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-end gap-2">

                                <a href="index.php" class="btn btn-light border">
                                    Cancel
                                </a>

                                <button type="reset" class="btn btn-outline-warning">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Reset
                                </button>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i>
                                    Add Student
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>

        </main>

    </div>

</div>

<!-- Profile Preview Script -->
<script>
document.getElementById('profile').addEventListener('change', function(event) {

    const file = event.target.files[0];

    if (file) {
        document.getElementById('profilePreview').src =
            URL.createObjectURL(file);
    }

});
</script>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
