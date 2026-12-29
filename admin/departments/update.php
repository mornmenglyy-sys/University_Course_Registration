
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

$conn = connect_db();

$error = "";

// Get Department ID
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header("Location: index.php");
    exit;
}

// Get Department Data
$sql = "SELECT * FROM departments WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$department = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Check Department Exists
if (!$department) {
    header("Location: index.php");
    exit;
}

// Update Department
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_department'])) {

    $department_name = trim($_POST['department_name'] ?? "");
    $description = trim($_POST['description'] ?? "");

    if (empty($department_name)) {

        $error = "Department name is required.";

    } else {

        $sql = "UPDATE departments
                SET department_name = ?, description = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            $error = "Prepare failed: " . $conn->error;
        } else {

            mysqli_stmt_bind_param(
                $stmt,
                "ssi",
                $department_name,
                $description,
                $id
            );

            if (mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);
                mysqli_close($conn);

                header("Location: index.php?updated=1");
                exit;

            } else {

                $error = "Update failed: " . mysqli_stmt_error($stmt);

            }

            mysqli_stmt_close($stmt);
        }
    }

    // Keep submitted values after validation error
    $department['department_name'] = $department_name;
    $department['description'] = $description;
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

        <main class="flex-grow-1 overflow-auto bg-body-tertiary p-3 p-md-4">

            <div class="container-fluid">

                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h3 class="fw-bold mb-1">Edit Department</h3>
                        <p class="text-secondary mb-0">
                            Update university department information.
                        </p>
                    </div>

                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>
                        Back
                    </a>

                </div>

                <!-- Form Card -->
                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-header bg-white border-0 p-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-building text-primary me-2"></i>
                            Department Information
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">

                            <!-- Department Name -->
                            <div class="mb-4">

                                <label for="department_name" class="form-label fw-semibold">
                                    Department Name
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    class="form-control form-control-lg"
                                    id="department_name"
                                    name="department_name"
                                    value="<?= htmlspecialchars($department['department_name']); ?>"
                                    placeholder="Enter department name"
                                    maxlength="150"
                                    required>

                            </div>

                            <!-- Description -->
                            <div class="mb-4">

                                <label for="description" class="form-label fw-semibold">
                                    Description
                                </label>

                                <textarea
                                    class="form-control"
                                    id="description"
                                    name="description"
                                    rows="5"
                                    placeholder="Enter department description..."><?= htmlspecialchars($department['description'] ?? ''); ?></textarea>

                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-end gap-2">

                                <a href="index.php" class="btn btn-light border px-4">
                                    Cancel
                                </a>

                                <button
                                    type="submit"
                                    name="update_department"
                                    class="btn btn-primary px-4">

                                    <i class="bi bi-save me-2"></i>
                                    Update Department

                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>

        </main>

    </div>

</div>

<?php
$conn->close();
?>
