
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

$conn = connect_db();

$errors = [];


$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: index.php");
    exit;
}

// Get Department Data
$sql = "SELECT * FROM lecturers WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$lecturer = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Check Department Exists
if (!$lecturer) {
    header("Location: index.php");
    exit;
}

// Default values
$lecturer_code = '';
$name = '';
$gender = '';
$email = '';
$phone = '';
$department_id = '';
$specialization = '';

// Get departments
$departmentSql = "SELECT id, department_name
                  FROM departments
                  ORDER BY department_name ASC";

$departmentResult = mysqli_query($conn, $departmentSql);

if (!$departmentResult) {
    die("Department Query Failed: " . mysqli_error($conn));
}

$departments = mysqli_fetch_all($departmentResult, MYSQLI_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get form data
    $lecturer_code = trim($_POST['lecturer_code'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $department_id = $_POST['department_id'] ?? '';
    $specialization = trim($_POST['specialization'] ?? '');

    // Validate required fields
    if ($lecturer_code === '') {
        $errors[] = "Lecturer Code is required.";
    }

    if ($name === '') {
        $errors[] = "Lecturer Name is required.";
    }

    // Validate gender
    if ($gender !== '' && !in_array($gender, ['Male', 'Female'], true)) {
        $errors[] = "Invalid gender selected.";
    }

    // Validate email
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    // Validate department
    if ($department_id !== '') {

        $department_id = filter_var(
            $department_id,
            FILTER_VALIDATE_INT
        );

        if (!$department_id || $department_id <= 0) {
            $errors[] = "Invalid department selected.";
        } else {

            $checkDepartment = mysqli_prepare(
                $conn,
                "SELECT id FROM departments WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $checkDepartment,
                "i",
                $department_id
            );

            mysqli_stmt_execute($checkDepartment);

            $departmentCheckResult = mysqli_stmt_get_result($checkDepartment);

            if (mysqli_num_rows($departmentCheckResult) === 0) {
                $errors[] = "Selected department does not exist.";
            }

            mysqli_stmt_close($checkDepartment);
        }

    } else {
        $department_id = null;
    }

    // Check duplicate lecturer code
    if ($lecturer_code !== '') {

        $checkSql = "SELECT id FROM lecturers WHERE lecturer_code = ?";

        $checkStmt = mysqli_prepare($conn, $checkSql);

        mysqli_stmt_bind_param(
            $checkStmt,
            "s",
            $lecturer_code
        );

        mysqli_stmt_execute($checkStmt);

        $checkResult = mysqli_stmt_get_result($checkStmt);

        if (mysqli_num_rows($checkResult) > 0) {
            $errors[] = "Lecturer Code already exists.";
        }

        mysqli_stmt_close($checkStmt);
    }

    // Profile image
    $profilePath = null;

    if (
        isset($_FILES['profile']) &&
        $_FILES['profile']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['profile']['error'] !== UPLOAD_ERR_OK) {

            $errors[] = "Profile image upload failed.";

        } elseif ($_FILES['profile']['size'] > 2 * 1024 * 1024) {

            $errors[] = "Profile image must not exceed 2MB.";

        } else {

            $tmpName = $_FILES['profile']['tmp_name'];

            // Check actual image MIME type
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($tmpName);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mimeType])) {

                $errors[] = "Only JPG, PNG and WEBP images are allowed.";

            } elseif (getimagesize($tmpName) === false) {

                $errors[] = "Invalid image file.";

            } else {

                $uploadDir = __DIR__ . '/../../uploads/lecturers/';

                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }

                $extension = $allowedTypes[$mimeType];

                $fileName = 'lecturer_' . bin2hex(random_bytes(8))
                          . '.' . $extension;

                $destination = $uploadDir . $fileName;

                if (move_uploaded_file($tmpName, $destination)) {

                    $profilePath = 'uploads/lecturers/' . $fileName;

                } else {

                    $errors[] = "Unable to save profile image.";

                }
            }
        }
    }

    // Insert into database
    if (empty($errors)) {

        $sql = "INSERT INTO lecturers (
                    department_id,
                    lecturer_code,
                    name,
                    profile,
                    gender,
                    email,
                    phone,
                    specialization
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "isssssss",
                $department_id,
                $lecturer_code,
                $name,
                $profilePath,
                $gender,
                $email,
                $phone,
                $specialization
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);
                mysqli_close($conn);

                header("Location: index.php?success=1");
                exit();

            } else {

                $errors[] = "Insert Failed: " . mysqli_stmt_error($stmt);

                // Remove uploaded image if insert fails
                if ($profilePath !== null) {
                    $uploadedFile = __DIR__ . '/../../' . $profilePath;

                    if (file_exists($uploadedFile)) {
                        unlink($uploadedFile);
                    }
                }

                mysqli_stmt_close($stmt);
            }

        } else {

            $errors[] = "Prepare Failed: " . mysqli_error($conn);
        }
    }
}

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
                        <h2 class="fw-bold">
                            <i class="bi bi-person-plus-fill"></i>
                            Add New Lecturer
                        </h2>

                        <p class="text-muted mb-0">
                            Register a new university lecturer
                        </p>
                    </div>

                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i>
                        Back
                    </a>

                </div>

                <!-- Error Messages -->
                <?php if (!empty($errors)): ?>

                    <div class="alert alert-danger alert-dismissible fade show">

                        <strong>
                            <i class="bi bi-exclamation-triangle"></i>
                            Please check the following:
                        </strong>

                        <ul class="mb-0 mt-2">

                            <?php foreach ($errors as $error): ?>

                                <li>
                                    <?= htmlspecialchars($error) ?>
                                </li>

                            <?php endforeach; ?>

                        </ul>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert">
                        </button>

                    </div>

                <?php endif; ?>

                <!-- Lecturer Form -->
                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white py-3">

                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-person-vcard"></i>
                            Lecturer Information
                        </h5>

                    </div>

                    <div class="card-body p-4">

                        <form method="POST"
                              action=""
                              enctype="multipart/form-data">

                            <div class="row g-4">

                                <!-- Profile Image -->
                                <div class="col-12 text-center">

                                    <label class="form-label fw-semibold">
                                        Profile Image
                                    </label>

                                    <div class="mb-3">

                                        <img
                                            id="profilePreview"
                                            src="../../assets/images/default-avatar.png"
                                            alt="Profile Preview"
                                            class="rounded-circle border shadow-sm"
                                            width="130"
                                            height="130"
                                            style="object-fit: cover;"
                                            onerror="this.src='https://placehold.co/130x130?text=Profile'">

                                    </div>

                                    <input
                                        type="file"
                                        name="profile"
                                        id="profile"
                                        class="form-control"
                                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                                    <small class="text-muted">
                                        JPG, PNG or WEBP. Maximum size 2MB.
                                    </small>

                                </div>

                                <hr>

                                <!-- Lecturer Code -->
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">
                                        Lecturer Code
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="lecturer_code"
                                        class="form-control"
                                        placeholder="Enter lecturer code"
                                        value="<?= htmlspecialchars($lecturer_code) ?>"
                                        required>

                                </div>

                                <!-- Name -->
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">
                                        Full Name
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        name="name"
                                        class="form-control"
                                        placeholder="Enter lecturer name"
                                        value="<?= htmlspecialchars($name) ?>"
                                        required>

                                </div>

                                <!-- Gender -->
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">
                                        Gender
                                    </label>

                                    <select name="gender" class="form-select">

                                        <option value="">
                                            Select Gender
                                        </option>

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

                                <!-- Email -->
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">
                                        Email
                                    </label>

                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control"
                                        placeholder="example@gmail.com"
                                        value="<?= htmlspecialchars($email) ?>">

                                </div>

                                <!-- Phone -->
                                <div class="col-md-6">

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

                                <!-- Department -->
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">
                                        Department
                                    </label>

                                    <select name="department_id" class="form-select">

                                        <option value="">
                                            Select Department
                                        </option>

                                        <?php foreach ($departments as $department): ?>

                                            <option
                                                value="<?= (int)$department['id'] ?>"
                                                <?= (string)$department_id === (string)$department['id'] ? 'selected' : '' ?>>

                                                <?= htmlspecialchars($department['department_name']) ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </div>

                                <!-- Specialization -->
                                <div class="col-12">

                                    <label class="form-label fw-semibold">
                                        Specialization
                                    </label>

                                    <input
                                        type="text"
                                        name="specialization"
                                        class="form-control"
                                        placeholder="Enter specialization"
                                        value="<?= htmlspecialchars($specialization) ?>">

                                </div>

                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-end gap-2 mt-4">

                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i>
                                    Cancel
                                </a>

                                <button type="reset" class="btn btn-outline-warning">
                                    <i class="bi bi-arrow-counterclockwise"></i>
                                    Reset
                                </button>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i>
                                    Save Lecturer
                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </main>

    </div>

</div>

<!-- Profile Image Preview -->
<script>
document.getElementById('profile').addEventListener('change', function(event) {

    const file = event.target.files[0];

    if (file) {

        document.getElementById('profilePreview').src =
            URL.createObjectURL(file);

    }

});
</script>

<?php
include __DIR__ . '/../../includes/footer.php';
?>
