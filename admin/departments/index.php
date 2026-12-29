
<?php
require_once __DIR__ . '/../../config/database.php';

$conn = connect_db();

// Search
$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $sql = "SELECT * FROM departments
            WHERE department_name LIKE ?
            OR description LIKE ?
            ORDER BY id DESC";

    $stmt = mysqli_prepare($conn, $sql);
    $keyword = "%{$search}%";
    mysqli_stmt_bind_param($stmt, "ss", $keyword, $keyword);
    mysqli_stmt_execute($stmt);
    $departments = mysqli_stmt_get_result($stmt);
} else {
    $sql = "SELECT * FROM departments ORDER BY id DESC";
    $departments = mysqli_query($conn, $sql);
}

// Count Departments
$departmentCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM departments")
)['total'];

// Count Students
$studentCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM students")
)['total'];

// Count Lecturers
$lecturerCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM lecturers")
)['total'];

// Count displayed departments
$displayCount = mysqli_num_rows($departments);

include __DIR__ . '/../../includes/header.php';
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

            <div class="container-fluid p-4">

                <!-- Page Header -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div>
                        <h3 class="fw-bold mb-1">Department Management</h3>
                        <p class="text-secondary mb-0">
                            Manage and view university departments.
                        </p>
                    </div>

                    <a href="create.php" class="btn btn-primary rounded-3 px-4">
                        <i class="bi bi-plus-circle me-2"></i>
                        Add Department
                    </a>
                </div>

                <!-- Statistics -->
                <div class="row g-3 mb-4">

                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body p-4">
                                <p class="text-secondary mb-2">Total Departments</p>
                                <h3 class="fw-bold mb-0">
                                    <?= $departmentCount; ?>
                                </h3>
                                <i class="bi bi-building fs-3 text-primary"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body p-4">
                                <p class="text-secondary mb-2">Total Students</p>
                                <h3 class="fw-bold mb-0">
                                    <?= $studentCount; ?>
                                </h3>
                                <i class="bi bi-people fs-3 text-success"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body p-4">
                                <p class="text-secondary mb-2">Total Lecturers</p>
                                <h3 class="fw-bold mb-0">
                                    <?= $lecturerCount; ?>
                                </h3>
                                <i class="bi bi-person-workspace fs-3 text-warning"></i>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Search -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-2">

                            <div class="col-md-10">
                                <input
                                    type="text"
                                    name="search"
                                    class="form-control"
                                    placeholder="Search department name or description..."
                                    value="<?= htmlspecialchars($search); ?>">
                            </div>

                            <div class="col-md-2">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-search me-1"></i>
                                    Search
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

                <!-- Department Table -->
                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-header bg-white border-0 p-4">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-list-ul text-primary me-2"></i>
                            Department List
                        </h5>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">

                            <table class="table table-hover align-middle mb-0">

                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4 py-3">#</th>
                                        <th>Department Name</th>
                                        <th>Description</th>
                                        <th>Created At</th>
                                        <th class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php if ($displayCount > 0): ?>

                                        <?php $i = 1; ?>

                                        <?php while ($department = mysqli_fetch_assoc($departments)): ?>

                                            <tr>

                                                <td class="ps-4">
                                                    <?= $i++; ?>
                                                </td>

                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div class="bg-primary-subtle text-primary rounded-3 p-2">
                                                            <i class="bi bi-building fs-5"></i>
                                                        </div>

                                                        <span class="fw-semibold">
                                                            <?= htmlspecialchars($department['department_name']); ?>
                                                        </span>
                                                    </div>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($department['description'] ?? ''); ?>
                                                </td>

                                                <td>
                                                    <?= htmlspecialchars($department['created_at'] ?? ''); ?>
                                                </td>

                                                <td class="text-end pe-4">

                                                    <a href="update.php?id=<?= (int)$department['id']; ?>"
                                                       class="btn btn-sm btn-outline-warning">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>

                                                    <form action="delete.php"
                                                          method="POST"
                                                          class="d-inline"
                                                          onsubmit="return confirm('Are you sure you want to delete this department?')">

                                                        <input type="hidden"
                                                               name="id"
                                                               value="<?= (int)$department['id']; ?>">

                                                        <button type="submit"
                                                                class="btn btn-sm btn-outline-danger">
                                                            <i class="bi bi-trash"></i>
                                                        </button>

                                                    </form>

                                                </td>

                                            </tr>

                                        <?php endwhile; ?>

                                    <?php else: ?>

                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-secondary">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                No departments found.
                                            </td>
                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="card-footer bg-white border-0 p-4">
                        <div class="d-flex justify-content-between align-items-center">

                            <small class="text-secondary">
                                Showing <?= $displayCount; ?> departments
                            </small>

                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                Academic Year 2026–2027
                            </span>

                        </div>
                    </div>

                </div>

            </div>

        </main>

    </div>

</div>

<?php
if (isset($stmt)) {
    mysqli_stmt_close($stmt);
}

mysqli_close($conn);

include __DIR__ . '/../../includes/footer.php';
?>
