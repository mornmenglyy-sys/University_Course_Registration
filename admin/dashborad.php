<?php
include __DIR__ . '/../includes/header.php';

?>

<div class="d-flex vh-100 overflow-hidden">

    <!-- Sidebar -->
    <?php include __DIR__ . '/../includes/sidebar.php'; ?>

    <!-- Main Area -->
    <div class="d-flex flex-column flex-grow-1 overflow-hidden">

        <!-- Navbar -->
        <div class="sticky-top flex-shrink-0">
            <?php include __DIR__ . '/../includes/navbar.php'; ?>
        </div>
        <!-- MAIN CONTENT -->
        <main class="main-content">


            <!-- PAGE TITLE -->
            <div class="mb-4">
                <h4 class="fw-bold">Welcome Back, Admin 👋</h4>
                <p class="text-muted">Here is what's happening in your university today.</p>
            </div>


            <!-- STATISTICS CARDS -->
            <div class="row g-4 mb-4">

                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-2">Total Students</p>
                                <h3 class="fw-bold mb-1">1,250</h3>
                                <small class="text-success">
                                    <i class="bi bi-arrow-up"></i> 12% this month
                                </small>
                            </div>
                            <div class="stat-icon bg-primary-subtle text-primary">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-2">Total Lecturers</p>
                                <h3 class="fw-bold mb-1">85</h3>
                                <small class="text-success">
                                    <i class="bi bi-arrow-up"></i> 5% this month
                                </small>
                            </div>
                            <div class="stat-icon bg-success-subtle text-success">
                                <i class="bi bi-person-video3"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-2">Total Courses</p>
                                <h3 class="fw-bold mb-1">64</h3>
                                <small class="text-primary">
                                    <i class="bi bi-book"></i> Available courses
                                </small>
                            </div>
                            <div class="stat-icon bg-warning-subtle text-warning">
                                <i class="bi bi-book-half"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6">
                    <div class="card stat-card">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <p class="text-muted mb-2">Enrollments</p>
                                <h3 class="fw-bold mb-1">2,480</h3>
                                <small class="text-success">
                                    <i class="bi bi-arrow-up"></i> 8% this month
                                </small>
                            </div>
                            <div class="stat-icon bg-info-subtle text-info">
                                <i class="bi bi-clipboard-check-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>

            </div>


            <!-- CHART AND QUICK INFO -->
            <div class="row g-4 mb-4">

                <div class="col-lg-8">
                    <div class="card content-card">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Enrollment Overview</h5>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Semester 1</span>
                                <strong>75%</strong>
                            </div>
                            <div class="progress mb-3" style="height: 10px;">
                                <div class="progress-bar bg-primary" style="width: 75%"></div>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Semester 2</span>
                                <strong>60%</strong>
                            </div>
                            <div class="progress mb-3" style="height: 10px;">
                                <div class="progress-bar bg-success" style="width: 60%"></div>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Semester 3</span>
                                <strong>45%</strong>
                            </div>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-warning" style="width: 45%"></div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card content-card h-100">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Quick Information</h5>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Departments</span>
                                <strong>8</strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Active Offerings</span>
                                <strong>32</strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Active Users</span>
                                <strong>120</strong>
                            </div>

                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Pending Enrollment</span>
                                <strong class="text-warning">15</strong>
                            </div>
                        </div>
                    </div>
                </div>

            </div>


            <!-- RECENT ENROLLMENTS TABLE -->
            <div class="card content-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Recent Enrollments</h5>

                        <a href="#" class="btn btn-primary btn-sm">
                            View All
                        </a>
                    </div>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student Name</th>
                                    <th>Course</th>
                                    <th>Semester</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>

                                <tr>
                                    <td>01</td>
                                    <td>John Smith</td>
                                    <td>PHP Programming</td>
                                    <td>Semester 1</td>
                                    <td>2026-12-20</td>
                                    <td><span class="badge bg-success">Approved</span></td>
                                </tr>

                                <tr>
                                    <td>02</td>
                                    <td>Sarah Johnson</td>
                                    <td>Database Systems</td>
                                    <td>Semester 1</td>
                                    <td>2026-12-19</td>
                                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                                </tr>

                                <tr>
                                    <td>03</td>
                                    <td>David Brown</td>
                                    <td>Java Programming</td>
                                    <td>Semester 2</td>
                                    <td>2026-12-18</td>
                                    <td><span class="badge bg-success">Approved</span></td>
                                </tr>

                                <tr>
                                    <td>04</td>
                                    <td>Emily Wilson</td>
                                    <td>Web Development</td>
                                    <td>Semester 2</td>
                                    <td>2026-12-17</td>
                                    <td><span class="badge bg-danger">Rejected</span></td>
                                </tr>

                            </tbody>

                        </table>

                    </div>
                </div>
            </div>


        </main>

    </div>
</div>