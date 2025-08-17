<?php
// if (session_status() == PHP_SESSION_NONE) {
//     session_start();  // Start session
// }

// // Check if the admin is logged in by verifying the 'admin_id' in the session
// if (!isset($_SESSION['admin_id'])) {
//     header('Location: ../login.php');
//     exit();
// }

// // Your admin ID for the demo or actual use
// $admin_id = $_SESSION['admin_id'];  // Fetch the logged-in admin's ID
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }
        .navbar {
            background: #0d6efd;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.8rem;
            color: #ffffff !important;
        }
        .nav-link {
            color: #ffffff !important;
            font-size: 1rem;
            margin-right: 15px;
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            color: #d1ecf1 !important;
            text-decoration: underline;
        }
        .dropdown-menu {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }
        .dropdown-item {
            color: #212529;
            transition: background-color 0.3s ease;
        }
        .dropdown-item:hover {
            background-color: #f1f1f1;
        }
        .container {
            margin-top: 50px;
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }
        h2 {
            font-weight: 700;
            color: #0d6efd;
        }
        p {
            font-size: 1.1rem;
            color: #555;
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Admin Panel</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <!-- Company Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="companyDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Company
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="addcompanies.php">Add Company</a></li>
                        <li><a class="dropdown-item" href="viewcompany.php">Manage Company</a></li>
                    </ul>
                </li>

                <!-- Students Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="studentsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Students
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="viewstudents.php">View Students</a></li>
                        <li><a class="dropdown-item" href="companiesapplied.php">Companies Applied</a></li>
                        <li><a class="dropdown-item" href="selectedstudents.php">Selected Students</a></li>
                    </ul>
                </li>
            </ul>

            <ul class="navbar-nav mb-2 mb-lg-0">
                <!-- Admin Profile Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="adminProfileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Admin <?php //echo htmlspecialchars($admin_id); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="../changepass.php">Change Password</a></li>
                        <li><a class="dropdown-item" href="../help.php">Help</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="../index-main.php">Logout</a></li>
                    </ul>
                </li>
            </ul>

        </div>
    </div>
</nav>

<!-- Page Content -->

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
