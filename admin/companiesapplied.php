<?php
session_start(); // Start session

include_once __DIR__ . '/../config/db_connect.php'; // Include DB connection

// ✅ Redirect to login if admin is not logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Applied Companies</title>
    <?php include_once 'includes/header.php'; ?>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }

        h1 {
            text-align: center;
            margin-top: 30px;
            text-transform: uppercase;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 12px;
            text-align: center;
        }

        .table thead th {
            background-color: #333;
            color: white;
        }

        .table tbody td {
            background-color: #fff;
            color: #555;
        }

        .table-hover tbody tr:hover {
            background-color: #f2f2f2;
        }

        .table-borderless td,
        .table-borderless th {
            border: none;
        }

        .table-dark thead th {
            background-color: #212121;
        }

        .table-dark tbody td {
            background-color: #424242;
            color: white;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .text-center {
            text-align: center;
            font-size: 1.2rem;
            color: #888;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 1.8rem;
            }

            .table th,
            .table td {
                padding: 8px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Applied Companies</h1>
        <div class="table-responsive">
            <table class="table table-hover table-borderless table-dark">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Company Name</th>
                        <th>Student Name</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Fetch all applications with company and student info
                    $sql = "
                        SELECT a.application_id, c.company_name, s.name, a.application_status 
                        FROM applications a
                        JOIN companies c ON a.company_id = c.company_id
                        JOIN students s ON a.student_id = s.student_id
                    ";

                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . $row['application_id'] . '</td>';
                            echo '<td>' . htmlspecialchars($row['company_name']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['application_status']) . '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="4" class="text-center">No applications found.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php include_once 'includes/footer.php'; ?>

    <script>
        $(document).ready(function () {
            $("#home").removeClass("active");
            $("#view").addClass("active");
        });
    </script>
</body>

</html>
