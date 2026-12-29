
<?php
require_once __DIR__ . '/../../config/database.php';

$conn = connect_db();

// Search
$search = trim($_GET['search'] ?? '');

if ($search !== '') {

    $sql = "SELECT
                lecturers.*,
                departments.department_name
            FROM lecturers
            LEFT JOIN departments
                ON lecturers.department_id = departments.id
            WHERE lecturers.name LIKE ?
                OR lecturers.lecturer_code LIKE ?
                OR lecturers.email LIKE ?
            ORDER BY lecturers.id DESC";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Prepare Failed: " . mysqli_error($conn));
    }

    $searchValue = "%{$search}%";

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $searchValue,
        $searchValue,
        $searchValue
    );

    mysqli_stmt_execute($stmt);

    $lecturersResult = mysqli_stmt_get_result($stmt);

} else {

    $sql = "SELECT
                lecturers.*,
                departments.department_name
            FROM lecturers
            LEFT JOIN departments
                ON lecturers.department_id = departments.id
            ORDER BY lecturers.id DESC";

    $lecturersResult = mysqli_query($conn, $sql);
}

// Check query
if (!$lecturersResult) {
    die("Query Failed: " . mysqli_error($conn));
}

// Get all lecturers
$lecturerRows = mysqli_fetch_all($lecturersResult, MYSQLI_ASSOC);

// Count lecturers
$lecturerCount = count($lecturerRows);

// Close statement if searching
if (isset($stmt)) {
    mysqli_stmt_close($stmt);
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

            <div class="container-fluid p-4">

                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h2 class="fw-bold">
                            <i class="bi bi-person-workspace"></i>
                            Lecturers Management
                        </h2>

                        <p class="text-muted">
                            Manage all university lecturers
                        </p>
                    </div>

                    <a href="create.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i>
                        Add Lecturer
                    </a>

                </div>

                <!-- Statistics -->
                <div class="row mb-4">

                    <div class="col-md-4">

                        <div class="card border-0 shadow-sm">

                            <div class="card-body d-flex justify-content-between">

                                <div>
                                    <p class="text-muted mb-1">
                                        Total Lecturers
                                    </p>

                                    <h3 class="fw-bold mb-0">
                                        <?= number_format($lecturerCount) ?>
                                    </h3>
                                </div>

                                <i class="bi bi-people-fill fs-1 text-primary"></i>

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
                                    placeholder="Search by name, code or email..."
                                    value="<?= htmlspecialchars($search) ?>">

                            </div>

                            <div class="col-md-2">

                                <button type="submit" class="btn btn-success w-100">

                                    <i class="bi bi-search"></i>
                                    Search

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

                <!-- Lecturer Table -->
                <div class="card shadow-sm border-0">

                    <div class="card-header bg-white py-3">

                        <div class="d-flex justify-content-between align-items-center">

                            <h5 class="mb-0 fw-bold">
                                Lecturer List
                            </h5>

                            <span class="badge bg-primary">
                                <?= number_format($lecturerCount) ?> Lecturers
                            </span>

                        </div>

                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-hover table-bordered align-middle">

                                <thead class="table-dark">

                                    <tr>
                                        <th>#</th>
                                        <th>Profile</th>
                                        <th>Lecturer Code</th>
                                        <th>Name</th>
                                        <th>Gender</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Department</th>
                                        <th>Specialization</th>
                                        <th>Action</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    <?php if (!empty($lecturerRows)): ?>

                                        <?php $i = 1; ?>

                                        <?php foreach ($lecturerRows as $lecturer): ?>

                                            <tr>

                                                <!-- Number -->
                                                <td>
                                                    <?= $i++ ?>
                                                </td>

                                                <!-- Profile Image -->
                                                <td class="text-center">

                                                    <?php
                                                    $profile = $lecturer['profile'] ?? '';

                                                    $profileFile = __DIR__ . '/../../' . $profile;

                                                    $profileUrl = '../../' . $profile;
                                                    ?>

                                                    <?php if (
                                                        !empty($profile) &&
                                                        file_exists($profileFile)
                                                    ): ?>

                                                        <img
                                                            src="<?= htmlspecialchars($profileUrl) ?>"
                                                            alt="Lecturer Profile"
                                                            width="50"
                                                            height="50"
                                                            class="rounded-circle border shadow-sm"
                                                            style="object-fit: cover;">

                                                    <?php else: ?>

                                                        <div
                                                            class="rounded-circle bg-light border d-inline-flex justify-content-center align-items-center"
                                                            style="width: 50px; height: 50px;">

                                                            <i class="bi bi-person-fill fs-4 text-secondary"></i>

                                                        </div>

                                                    <?php endif; ?>

                                                </td>

                                                <!-- Lecturer Code -->
                                                <td>
                                                    <?= htmlspecialchars($lecturer['lecturer_code'] ?? '') ?>
                                                </td>

                                                <!-- Name -->
                                                <td>
                                                    <span class="fw-semibold">
                                                        <?= htmlspecialchars($lecturer['name'] ?? '') ?>
                                                    </span>
                                                </td>

                                                <!-- Gender -->
                                                <td>
                                                    <?= htmlspecialchars($lecturer['gender'] ?? '') ?>
                                                </td>

                                                <!-- Email -->
                                                <td>
                                                    <?= htmlspecialchars($lecturer['email'] ?? '') ?>
                                                </td>

                                                <!-- Phone -->
                                                <td>
                                                    <?= htmlspecialchars($lecturer['phone'] ?? '') ?>
                                                </td>

                                                <!-- Department -->
                                                <td>
                                                    <?= htmlspecialchars($lecturer['department_name'] ?? 'N/A') ?>
                                                </td>

                                                <!-- Specialization -->
                                                <td>
                                                    <?= htmlspecialchars($lecturer['specialization'] ?? '') ?>
                                                </td>

                                                <!-- Action -->
                                                <td class="text-nowrap">

                                                    <!-- View -->
                                                    <a
                                                        href="show.php?id=<?= (int)$lecturer['id'] ?>"
                                                        class="btn btn-sm btn-outline-primary"
                                                        title="View">

                                                        <i class="bi bi-eye"></i>

                                                    </a>

                                                    <!-- Edit -->
                                                    <a
                                                        href="update.php?id=<?= (int)$lecturer['id'] ?>"
                                                        class="btn btn-sm btn-outline-warning"
                                                        title="Edit">

                                                        <i class="bi bi-pencil-square"></i>

                                                    </a>

                                                    <!-- Delete -->
                                                    <form
                                                        action="delete.php"
                                                        method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Are you sure you want to delete this lecturer?')">

                                                        <input
                                                            type="hidden"
                                                            name="id"
                                                            value="<?= (int)$lecturer['id'] ?>">

                                                        <button
                                                            type="submit"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Delete">

                                                            <i class="bi bi-trash"></i>

                                                        </button>

                                                    </form>

                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        <tr>

                                            <td colspan="10" class="text-center py-5">

                                                <i class="bi bi-person-workspace fs-1 text-muted"></i>

                                                <h5 class="mt-3">
                                                    No Lecturers Found
                                                </h5>

                                                <p class="text-muted">
                                                    No lecturer records available.
                                                </p>

                                                <?php if ($search !== ''): ?>

                                                    <a href="index.php" class="btn btn-sm btn-secondary">
                                                        Clear Search
                                                    </a>

                                                <?php endif; ?>

                                            </td>

                                        </tr>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                    <!-- Footer -->
                    <div class="card-footer bg-white">

                        <small class="text-muted">
                            Showing <?= number_format($lecturerCount) ?> lecturers
                        </small>

                    </div>

                </div>

            </div>

        </main>

    </div>

</div>

<?php
mysqli_free_result($lecturersResult);
mysqli_close($conn);

include __DIR__ . '/../../includes/footer.php';
?>
