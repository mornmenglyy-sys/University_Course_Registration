    <?php
    include __DIR__ . '/../../includes/header.php';
    include __DIR__ . '/../../config/database.php';


    $conn = connect_db();

    $sql = "SELECT * FROM departments order by id desc";
    $departments = mysqli_query($conn, $sql);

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

            <main class=" main-content  flex-grow-1 overflow-auto bg-body-tertiary p-3 p-md-4">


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

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>
                                            <p class="text-secondary mb-2">
                                                Total Departments
                                            </p>

                                            <h3 class="fw-bold mb-0">
                                                <?= $departmentCount; ?>
                                            </h3>
                                        </div>

                                        <div class="bg-primary-subtle text-primary rounded-3 p-3">
                                            <i class="bi bi-building fs-3"></i>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-body p-4">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>
                                            <p class="text-secondary mb-2">
                                                Total Students
                                            </p>

                                            <h3 class="fw-bold mb-0">
                                                <?php $studentCount ?>
                                            </h3>
                                        </div>

                                        <div class="bg-success-subtle text-success rounded-3 p-3">
                                            <i class="bi bi-people fs-3"></i>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-body p-4">

                                    <div class="d-flex justify-content-between align-items-center">

                                        <div>
                                            <p class="text-secondary mb-2">
                                                Total Lecturers
                                            </p>

                                            <h3 class="fw-bold mb-0">
                                                <?php $lecturerCount ?>
                                            </h3>
                                        </div>

                                        <div class="bg-warning-subtle text-warning rounded-3 p-3">
                                            <i class="bi bi-person-workspace fs-3"></i>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Department Table Card -->
                    <div class="card border-0 shadow-sm rounded-4">

                        <!-- Card Header -->
                        <div class="card-header bg-white border-0 p-4">

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                                <h5 class="fw-bold mb-0">
                                    <i class="bi bi-list-ul text-primary me-2"></i>
                                    Department List
                                </h5>

                                <!-- Search -->
                                <div class="input-group" style="max-width: 300px;">
                                    <span class="input-group-text bg-white">
                                        <i class="bi bi-search"></i>
                                    </span>

                                    <input type="search"
                                        id="searchDepartment"
                                        class="form-control"
                                        placeholder="Search department...">
                                </div>

                            </div>

                        </div>

                        <!-- Table -->
                        <div class="card-body p-0">

                            <div class="table-responsive">

                                <table class="table table-hover align-middle mb-0">

                                    <thead class="table-light">

                                        <tr>
                                            <th class="ps-4 py-3">#</th>
                                            <th>Department Name</th>
                                            <th>Description</th>

                                            <th class="text-end pe-4">Actions</th>
                                        </tr>

                                    </thead>


                                    <tbody id="departmentTable">



                                        <?php while ($department = mysqli_fetch_assoc($departments)): ?>

                                            <tr>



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


                                                    <!-- Edit -->
                                                    <a href="update.php?id=<?= $department['id']; ?>"
                                                        class="btn btn-sm btn-outline-warning">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>

                                                    <!-- Delete -->
                                                    <form action="delete.php"
                                                        method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Are you sure you want to delete this department?')">

                                                        <input type="hidden"
                                                            name="id"
                                                            value="<?= (int)$department['id']; ?>">

                                                        <button type="submit"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Delete">
                                                            <i class="bi bi-trash"></i>
                                                        </button>

                                                    </form>

                                                </td>

                                            </tr>

                                        <?php endwhile; ?>


                                    </tbody>


                                </table>

                            </div>

                        </div>

                        <!-- Footer -->
                        <div class="card-footer bg-white border-0 p-4">

                            <div class="d-flex justify-content-between align-items-center">

                                <small class="text-secondary" id="totalCount">
                                    Showing 4 departments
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