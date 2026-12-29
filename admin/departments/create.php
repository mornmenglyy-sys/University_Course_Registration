
<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

$conn = connect_db();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_department'])) {

    $department_name = trim($_POST['department_name'] ?? "");
    $description = trim($_POST['description'] ?? "");

    // Validate
    if (empty($department_name)) {

        $error = "Department name is required.";

    } else {

        // Insert Department
        $sql = "INSERT INTO departments
                (department_name, description)
                VALUES (?, ?)";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            $error = "Prepare failed: " . $conn->error;
        } else {

            $stmt->bind_param(
                "ss",
                $department_name,
                $description
            );

            if ($stmt->execute()) {

                $stmt->close();
                $conn->close();

                header("Location: index.php?success=1");
                exit;

            } else {

                $error = "Error: " . $stmt->error;

            }

            $stmt->close();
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

        <!-- Main Content -->
        <main class="flex-grow-1 overflow-auto bg-body-tertiary p-3 p-md-4">

            <div class="container-fluid">

                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h3 class="fw-bold mb-1">Add Department</h3>
                        <p class="text-secondary mb-0">
                            Create a new university department.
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

                        <!-- Error Message -->
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger">
                                <i class="bi bi-exclamation-circle me-2"></i>
                                <?= htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST">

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
                                    placeholder="Enter department name"
                                    maxlength="150"
                                    value="<?= htmlspecialchars($_POST['department_name'] ?? ''); ?>"
                                    required>

                                <div class="form-text">
                                    Enter the full name of the department.
                                </div>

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
                                    placeholder="Enter department description..."><?= htmlspecialchars($_POST['description'] ?? ''); ?></textarea>

                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-end gap-2">

                                <a href="index.php" class="btn btn-light border px-4">
                                    Cancel
                                </a>

                                <button type="reset" class="btn btn-outline-secondary px-4">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                                    Reset
                                </button>

                                <button
                                    type="submit"
                                    name="add_department"
                                    class="btn btn-primary px-4">

                                    <i class="bi bi-save me-2"></i>
                                    Save Department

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
