
<?php
// Authentication (enable when ready)
// require_once __DIR__ . '/../auth/auth_check.php';

require_once __DIR__ . '/../../config/database.php';

$conn = connect_db();

// Get all students
$sql = "SELECT * FROM students ORDER BY id DESC";
$studentsResult = mysqli_query($conn, $sql);

if (!$studentsResult) {
    die("Query Failed: " . mysqli_error($conn));
}

$studentRows = mysqli_fetch_all($studentsResult, MYSQLI_ASSOC);

// Count students
$countResult = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM students"
);

$studentCount = 0;

if ($countResult) {
    $countRow = mysqli_fetch_assoc($countResult);
    $studentCount = (int) $countRow['total'];
}

// Check status column
$activeCount = 0;
$inactiveCount = 0;

$statusColumn = mysqli_query(
    $conn,
    "SHOW COLUMNS FROM students LIKE 'status'"
);

if ($statusColumn && mysqli_num_rows($statusColumn) > 0) {

    $statusResult = mysqli_query(
        $conn,
        "SELECT
            SUM(CASE WHEN LOWER(status) = 'active' THEN 1 ELSE 0 END) AS active_total,
            SUM(CASE WHEN LOWER(status) = 'inactive' THEN 1 ELSE 0 END) AS inactive_total
         FROM students"
    );

    if ($statusResult) {
        $statusRow = mysqli_fetch_assoc($statusResult);
        $activeCount = (int) ($statusRow['active_total'] ?? 0);
        $inactiveCount = (int) ($statusRow['inactive_total'] ?? 0);
    }

} else {
    $activeCount = $studentCount;
}

// Header
require_once __DIR__ . '/../../includes/header.php';
?>

<!-- Dashboard Layout -->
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
        <main class="main-content flex-grow-1 overflow-auto bg-body-tertiary p-3 p-md-4">

            <!-- Page Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                <div>
                    <h3 class="fw-bold mb-1">Student List</h3>
                    <p class="text-body-secondary mb-0">
                        Manage and view student information.
                    </p>
                </div>

                <a href="create.php" class="btn btn-primary rounded-3 px-4">
                    <i class="bi bi-person-plus me-2"></i>
                    Add Student
                </a>

            </div>

            <div class="mb-4">
                <h4 class="fw-bold mb-1">Students Management</h4>
                <p class="text-muted mb-0">
                    Manage university students
                </p>
            </div>

            <!-- Statistics -->
            <div class="row g-3 mb-4">

                <!-- Total Students -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body d-flex justify-content-between">

                            <div>
                                <p class="text-muted mb-1">Total Students</p>
                                <h3 class="fw-bold">
                                    <?= number_format($studentCount) ?>
                                </h3>
                                <small class="text-primary">All students</small>
                            </div>

                            <i class="bi bi-people-fill fs-1 text-primary"></i>

                        </div>
                    </div>
                </div>

                <!-- Active Students -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body d-flex justify-content-between">

                            <div>
                                <p class="text-muted mb-1">Active Students</p>
                                <h3 class="fw-bold">
                                    <?= number_format($activeCount) ?>
                                </h3>
                                <small class="text-success">Active accounts</small>
                            </div>

                            <i class="bi bi-person-check-fill fs-1 text-success"></i>

                        </div>
                    </div>
                </div>

                <!-- Inactive Students -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body d-flex justify-content-between">

                            <div>
                                <p class="text-muted mb-1">Inactive Students</p>
                                <h3 class="fw-bold">
                                    <?= number_format($inactiveCount) ?>
                                </h3>
                                <small class="text-danger">Inactive accounts</small>
                            </div>

                            <i class="bi bi-person-x-fill fs-1 text-danger"></i>

                        </div>
                    </div>
                </div>

            </div>

            <!-- Student Table Card -->
            <div class="card border-0 shadow-sm rounded-4">

                <!-- Card Header -->
                <div class="card-header bg-white border-0 p-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                            <i class="bi bi-mortarboard me-1"></i>
                            Academic Year 2026–2027
                        </span>

                        <span class="text-muted">
                            Total: <?= number_format($studentCount) ?> Students
                        </span>

                    </div>

                </div>

                <!-- Table -->
                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3">#</th>
                                    <th>Profile</th>
                                    <th>Student Code</th>
                                    <th>Full Name</th>
                                    <th>Gender</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>DOB</th>
                                    <th>Address</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (!empty($studentRows)): ?>

                                    <?php $i = 1; ?>

                                    <?php foreach ($studentRows as $student): ?>

                                        <tr>

                                            <!-- Number -->
                                            <td class="ps-4">
                                                <?= $i++; ?>
                                            </td>

                                            <!-- Profile Image -->
                                            <td>

                                                <?php
                                                $profilePath = $student['profile'] ?? '';

                                                $profileFile = __DIR__ . '/../../' . $profilePath;

                                                $profileUrl = '/Project_University_Course_Registration/' . ltrim($profilePath, '/');
                                                ?>

                                                <?php if (
                                                    !empty($profilePath) &&
                                                    is_file($profileFile)
                                                ): ?>

                                                    <img
                                                        src="<?= htmlspecialchars($profileUrl) ?>"
                                                        alt="Student Profile"
                                                        class="rounded-circle border shadow-sm"
                                                        width="50"
                                                        height="50"
                                                        style="object-fit: cover;">

                                                <?php else: ?>

                                                    <div class="rounded-circle bg-primary-subtle text-primary d-flex justify-content-center align-items-center"
                                                         style="width:50px;height:50px;">

                                                        <i class="bi bi-person-fill fs-3"></i>

                                                    </div>

                                                <?php endif; ?>

                                            </td>

                                            <!-- Student Code -->
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    <?= htmlspecialchars($student['student_code'] ?? '') ?>
                                                </span>
                                            </td>

                                            <!-- Name -->
                                            <td>
                                                <span class="fw-semibold">
                                                    <?= htmlspecialchars($student['name'] ?? '') ?>
                                                </span>
                                            </td>

                                            <!-- Gender -->
                                            <td>
                                                <?= htmlspecialchars($student['gender'] ?? '') ?>
                                            </td>

                                            <!-- Email -->
                                            <td>
                                                <?= htmlspecialchars($student['email'] ?? '') ?>
                                            </td>

                                            <!-- Phone -->
                                            <td>
                                                <?= htmlspecialchars($student['phone'] ?? '') ?>
                                            </td>

                                            <!-- DOB -->
                                            <td>
                                                <?= htmlspecialchars($student['dob'] ?? '') ?>
                                            </td>

                                            <!-- Address -->
                                            <td>
                                                <?= htmlspecialchars($student['address'] ?? '') ?>
                                            </td>

                                            <!-- Actions -->
                                            <td class="text-end pe-4">

                                                <!-- View -->
                                                <a href="show.php?id=<?= (int)$student['id'] ?>"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="View Student">

                                                    <i class="bi bi-eye"></i>

                                                </a>

                                                <!-- Edit -->
                                                <a href="update.php?id=<?= (int)$student['id'] ?>"
                                                   class="btn btn-sm btn-outline-warning"
                                                   title="Edit Student">

                                                    <i class="bi bi-pencil-square"></i>

                                                </a>

                                                <!-- Delete -->
                                                <form action="delete.php"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this student?')">

                                                    <input type="hidden"
                                                           name="id"
                                                           value="<?= (int)$student['id'] ?>">

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Delete Student">

                                                        <i class="bi bi-trash"></i>

                                                    </button>

                                                </form>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="10" class="text-center py-5">

                                            <i class="bi bi-people fs-1 text-muted"></i>

                                            <h5 class="mt-3">No Students Found</h5>

                                            <p class="text-muted">
                                                Click Add Student to create a new student.
                                            </p>

                                        </td>
                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

                <!-- Table Footer -->
                <div class="card-footer bg-white border-0 p-4">

                    <div class="d-flex justify-content-between align-items-center">

                        <small class="text-body-secondary">

                            Showing <?= count($studentRows) ?>
                            of <?= number_format($studentCount) ?> students

                        </small>

                        <span class="badge bg-primary-subtle text-primary">
                            Total <?= number_format($studentCount) ?>
                        </span>

                    </div>

                </div>

            </div>

        </main>

    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
