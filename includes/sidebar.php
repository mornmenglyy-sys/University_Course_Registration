   <style>
        body {
            background: #f4f7fc;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #172554;
            color: white;
            padding: 20px 15px;
        }

        .sidebar .brand {
            font-size: 21px;
            font-weight: bold;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            margin-bottom: 7px;
            text-decoration: none;
            color: #cbd5e1;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .main-content {
            margin-left: 0;
            padding: 25px;
        }

        .sidebar + .d-flex.flex-column {
            width: calc(100% - 250px);
            margin-left: 250px;
        }

        .topbar {
            background: white;
            padding: 15px 22px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 23px;
        }

        .content-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 15px 8px;
            }

            .sidebar .brand span,
            .sidebar a span {
                display: none;
            }

            .sidebar a {
                justify-content: center;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .sidebar + .d-flex.flex-column {
                width: calc(100% - 70px);
                margin-left: 70px;
            }
        }
    </style>
<!-- SIDEBAR -->
<div class="sidebar">

    <div class="brand">
        <i class="bi bi-mortarboard-fill text-info"></i>
        <span>UniManager</span>
    </div>

    <small class="text-secondary px-3">MAIN MENU</small>

    <a href="/Project_University_Course_Registration/admin/dashborad.php" >
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
    </a>

    <a href="/Project_University_Course_Registration/admin/departments/index.php">
        <i class="bi bi-building"></i>
        <span>Departments</span>
    </a>

    <a href="/Project_University_Course_Registration/admin/students/index.php">
        <i class="bi bi-people"></i>
        <span>Students</span>
    </a>

    <a href="/Project_University_Course_Registration/admin/lecturers/index.php">
        <i class="bi bi-person-badge"></i>
        <span>Lecturers</span>
    </a>

    <a href="/Project_University_Course_Registration/admin/courses/index.php">
        <i class="bi bi-book"></i>
        <span>Courses</span>
    </a>

    <a href="/Project_University_Course_Registration/admin/offerings/index.php">
        <i class="bi bi-calendar-week"></i>
        <span>Offerings</span>
    </a>

    <a href="/Project_University_Course_Registration/admin/enroments/index.php">
        <i class="bi bi-clipboard-check"></i>
        <span>Enrollments</span>
    </a>

    <hr class="border-secondary">

    <small class="text-secondary px-3">SYSTEM</small>

    <a href="/Project_University_Course_Registration/admin/users/index.php">
        <i class="bi bi-person-gear"></i>
        <span>Users</span>
    </a>

    <a href="/Project_University_Course_Registration/admin/dashborad.php#settings">
        <i class="bi bi-gear"></i>
        <span>Settings</span>
    </a>

    <a href="/Project_University_Course_Registration/auth/logout.php">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>

</div>